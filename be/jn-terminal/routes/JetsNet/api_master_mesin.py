from flask import Blueprint, redirect, render_template, url_for, session, request
from functools import wraps
from sqlalchemy import text
# from db_config import get_db_ops, SessionOps
from db_config import DB_CONFIG
# from db_config import SessionProc, SessionDoj
from config import Config
from datetime import datetime
import os
import re
import secrets
# import psycopg2
import json
from datetime import datetime
from model.model_master import *
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_master_mesin = Blueprint(
    'master_mesin', __name__)

MASTER_MESIN_FIELDS = (
    'Cashpoint_id', 'Cashpoint_Name', 'Bank', 'Merk', 'Jenis', 'Denom', 'Lembar',
    'Max_Nominal', 'Alamat1', 'Alamat2', 'Alamat3', 'Kode_Pos', 'Depot_Id',
    'Date_status', 'Status', 'Id_atm_lama', 'Info1', 'Info2', 'Info3', 'Info4',
    'Info5', 'Servicer', 'Sentra_kas', 'Tipe_merk', 'Depot'
)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None


def _normalize_denom(value):
    if value is None or value == '':
        return ''
    try:
        return str(int(float(value)))
    except (TypeError, ValueError):
        return str(value).strip()


def _serialize_mesin_row(row):
    return {
        'id': row.get('id'),
        'cashpoint_id': row['Cashpoint_id'],
        'cashpoint_name': row['Cashpoint_Name'],
        'bank': row['Bank'],
        'merk': row['Merk'],
        'jenis': row['Jenis'],
        'denom': row['Denom'],
        'lembar': row['Lembar'],
        'max_nominal': row['Max_Nominal'],
        'alamat1': row['Alamat1'],
        'alamat2': row['Alamat2'],
        'alamat3': row['Alamat3'],
        'kode_pos': row['Kode_Pos'],
        'depot_id': row['Depot_Id'],
        'date_status': str(row['Date_status']) if row.get('Date_status') else None,
        'status': row['Status'],
        'id_atm_lama': row['Id_atm_lama'],
        'info1': row['Info1'],
        'info2': row['Info2'],
        'info3': row['Info3'],
        'info4': row['Info4'],
        'info5': row['Info5'],
        'servicer': row['Servicer'],
        'sentra_kas': row['Sentra_kas'],
        'tipe_merk': row['Tipe_merk'],
        'depot': row['Depot'],
        'expired': str(row['expired']) if row.get('expired') else None,
        'start_date': str(row['Date_status']) if row.get('Date_status') else None,
        'end_date': str(row['expired'])[:10] if row.get('expired') else None,
    }


def _kode_pos_error(value):
    s = (value or '').strip()
    if not re.fullmatch(r'\d{5}', s):
        return 'Kode pos harus 5 digit angka'
    return None


def _parse_mesin_form():
    form_map = {
        'cashpoint_id': 'Cashpoint_id',
        'cashpoint_name': 'Cashpoint_Name',
        'bank': 'Bank',
        'merk': 'Merk',
        'jenis': 'Jenis',
        'denom': 'Denom',
        'lembar': 'Lembar',
        'max_nominal': 'Max_Nominal',
        'alamat1': 'Alamat1',
        'alamat2': 'Alamat2',
        'alamat3': 'Alamat3',
        'kode_pos': 'Kode_Pos',
        'depot_id': 'Depot_Id',
        'date_status': 'Date_status',
        'status': 'Status',
        'id_atm_lama': 'Id_atm_lama',
        'info1': 'Info1',
        'info2': 'Info2',
        'info3': 'Info3',
        'info4': 'Info4',
        'info5': 'Info5',
        'servicer': 'Servicer',
        'sentra_kas': 'Sentra_kas',
        'tipe_merk': 'Tipe_merk',
        'depot': 'Depot',
    }
    return {col: request.form.get(form_key) if request.form.get(form_key) is not None else ''
            for form_key, col in form_map.items()}


def _mesin_params_from_row(row, prefix='_'):
    return {f'{prefix}{col}': row.get(col, '') for col in MASTER_MESIN_FIELDS}


def _history_fields_changed(old_row, new_row):
    return (
        str(old_row.get('Merk') or '').strip() != str(new_row.get('Merk') or '').strip()
        or _normalize_denom(old_row.get('Denom')) != _normalize_denom(new_row.get('Denom'))
        or str(old_row.get('Cashpoint_id') or '').strip() != str(new_row.get('Cashpoint_id') or '').strip()
    )


def _fetch_active_mesin(mycursor, record_id=None, cashpoint_id=None):
    if record_id:
        query = getMasterMesin(" WHERE id = %(record_id)s")
        mycursor.execute(query, {'record_id': record_id})
    elif cashpoint_id:
        query = getMasterMesin(" WHERE Cashpoint_id = %(Cashpoint_id)s")
        mycursor.execute(query, {'Cashpoint_id': cashpoint_id})
    else:
        return None
    rows = mycursor.fetchall()
    return rows[0] if rows else None


def _insert_mesin_row(mycursor, row):
    params = _mesin_params_from_row(row)
    query = """INSERT INTO tbl_master_mesin
        (Cashpoint_id, Cashpoint_Name, Bank, Merk, Jenis, Denom, Lembar, Max_Nominal,
        Alamat1, Alamat2, Alamat3, Kode_Pos, Depot_Id, Date_status, Status, Id_atm_lama,
        Info1, Info2, Info3, Info4, Info5, Servicer, Sentra_kas, Tipe_merk, Depot, expired)
        VALUES (
        %(_Cashpoint_id)s, %(_Cashpoint_Name)s, %(_Bank)s, %(_Merk)s, %(_Jenis)s,
        %(_Denom)s, %(_Lembar)s, %(_Max_Nominal)s, %(_Alamat1)s, %(_Alamat2)s,
        %(_Alamat3)s, %(_Kode_Pos)s, %(_Depot_Id)s, %(_Date_status)s, %(_Status)s,
        %(_Id_atm_lama)s, %(_Info1)s, %(_Info2)s, %(_Info3)s, %(_Info4)s, %(_Info5)s,
        %(_Servicer)s, %(_Sentra_kas)s, %(_Tipe_merk)s, %(_Depot)s, NULL)"""
    mycursor.execute(query, params)


# ============================================================================
# 1. /api/v1/com/master_mesin/list
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/list", methods=["GET"])
def apidMasterMesin():

    # #region agent log
    __dbg_t0 = datetime.now().timestamp()
    # #endregion
    query = getMasterMesin()
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [_serialize_mesin_row(row) for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    # #region agent log
    try:
        with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-e38fe2.log', 'a') as __f:
            __f.write(json.dumps({
                'sessionId': 'e38fe2',
                'runId': 'mastermesin-debug',
                'hypothesisId': 'B',
                'location': 'api_master_mesin.py:list',
                'message': 'master_mesin_list_complete',
                'data': {
                    'ms': round((datetime.now().timestamp() - __dbg_t0) * 1000, 2),
                    'rows': len(item_data),
                    'bytes': len(item_json),
                },
                'timestamp': round(datetime.now().timestamp() * 1000),
            }) + '\n')
    except Exception:
        pass
    # #endregion
    return (item_json)


@api_master_mesin.route("/api/v1/com/master_mesin/history", methods=["POST"])
def apidMasterMesinHistory():
    cashpoint_id = request.form.get('cashpoint_id') or ''
    where = """ WHERE Cashpoint_id = %(cashpoint_id)s
        OR Id_atm_lama = %(cashpoint_id)s
        OR Cashpoint_id IN (
            SELECT Id_atm_lama FROM tbl_master_mesin
            WHERE Cashpoint_id = %(cashpoint_id)s AND Id_atm_lama IS NOT NULL AND Id_atm_lama != ''
        )"""
    query = getMasterMesinHistory(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, {'cashpoint_id': cashpoint_id})
    myresult = mycursor.fetchall()
    mydb.close()
    stat = 'success'
    item_data = [_serialize_mesin_row(row) for row in myresult]
    return json.dumps({'status': stat, 'data': item_data})
    
# ============================================================================
# 1. /api/v1/com/master_mesin_crmnew/list
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin_crmnew/list", methods=["GET"])
def apidMasterMesinCRM():

    query = getMasterMesinCRM()
    print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'cashpoint_id': row['Cashpoint_id'],
		        'cashpoint_name': row['Cashpoint_Name'],
                'bank': row['Bank'],
                'merk': row['Merk'],
                'jenis': row['Jenis'],
                'denom1': row['Denom1'],
                'denom2': row['Denom2'],
                'denom3': row['Denom3'],
                'denom4': row['Denom4'],
                'denom5': row['Denom5'],
                'lembar1': row['Lembar1'],
                'lembar2': row['Lembar2'],
                'lembar3': row['Lembar3'],
                'lembar4': row['Lembar4'],
                'lembar5': row['Lembar5'],
                'max_nominal1': row['Max_Nominal1'],
                'max_nominal2': row['Max_Nominal2'],
                'max_nominal3': row['Max_Nominal3'],
                'max_nominal4': row['Max_Nominal4'],
                'max_nominal5': row['Max_Nominal5'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'depot_id': row['Depot_Id'],
                'date_status': str(row['Date_status']),
                'status': row['Status'],
                'id_atm_lama': row['Id_atm_lama'],
                'info1': row['Info1'],
                'info2': row['Info2'],
                'info3': row['Info3'],
                'info4': row['Info4'],
                'info5': row['Info5'],
                'servicer': row['Servicer'],
                'sentra_kas': row['Sentra_kas'],
                'tipe_merk': row['Tipe_merk'],
                'depot': row['Depot']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_mesin/listLock
# ============================================================================    
@api_master_mesin.route("/api/v1/com/master_mesin/listLock", methods=["POST"])
def apidMasterMesinLock():
    Depot_Id = ""
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    params = {
        '_Depot_Id': Depot_Id
    }
    where = "where Depot_Id =  %(_Depot_Id)s"
    query = getMasterMesinLock(where)
    print(query, params)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)
    return (item_json)


@api_master_mesin.route("/api/v1/com/master_mesin/listLockSearch", methods=["POST"])
def apidMasterMesinLockSearch():
    depot_id = request.form.get('depot_id') or ''
    keyword = (request.form.get('keyword') or '').strip()
    try:
        limit = min(int(request.form.get('limit') or 20), 50)
    except (TypeError, ValueError):
        limit = 20

    if len(keyword) < 2:
        return json.dumps({'status': 'success', 'data': []})

    params = {
        '_Depot_Id': depot_id,
        '_keyword': '%' + keyword + '%',
    }
    where = (
        " WHERE Depot_Id = %(_Depot_Id)s AND ("
        "Cashpoint_id LIKE %(_keyword)s OR "
        "Cashpoint_Name LIKE %(_keyword)s OR "
        "Merk LIKE %(_keyword)s)"
    )
    query = getMasterMesinLock(where) + f" LIMIT {limit}"
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    mydb.close()
    stat = 'success' if myresult else 'failed'
    return json.dumps({'status': stat, 'data': myresult}, default=str)
    
# ============================================================================
# 2. /api/v1/com/master_mesin_crmnew/listLock
# ============================================================================    
@api_master_mesin.route("/api/v1/com/master_mesin_crmnew/listLock", methods=["POST"])
def apidMasterMesinCRMLock():
    Depot_Id = ""
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    params = {
        '_Depot_Id': Depot_Id
    }
    where = "where Depot_Id =  %(_Depot_Id)s"
    query = getMasterMesinCRMLock(where)
    print(query, params)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)
    return (item_json)
    

# ============================================================================
# 2. /api/v1/com/master_mesin/detail
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/detail", methods=["POST"])
def apidMasterMesinDetail():
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')

    params = {
        'Cashpoint_id': Cashpoint_id
    }
    where = " WHERE Cashpoint_id = %(Cashpoint_id)s"
    query = getMasterMesin(where)
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [_serialize_mesin_row(row) for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_mesin_crmnew/detail
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin_crmnew/detail", methods=["POST"])
def apidMasterMesinCRMDetail():
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')

    params = {
        'Cashpoint_id': Cashpoint_id
    }
    where = " WHERE Cashpoint_id = %(Cashpoint_id)s"
    query = getMasterMesinCRM(where)
    print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'cashpoint_id': row['Cashpoint_id'],
		        'cashpoint_name': row['Cashpoint_Name'],
                'bank': row['Bank'],
                'merk': row['Merk'],
                'jenis': row['Jenis'],
                'denom1': row['Denom1'],
                'denom2': row['Denom2'],
                'denom3': row['Denom3'],
                'denom4': row['Denom4'],
                'denom5': row['Denom5'],
                'lembar1': row['Lembar1'],
                'lembar2': row['Lembar2'],
                'lembar3': row['Lembar3'],
                'lembar4': row['Lembar4'],
                'lembar5': row['Lembar5'],
                'max_nominal1': row['Max_Nominal1'],
                'max_nominal2': row['Max_Nominal2'],
                'max_nominal3': row['Max_Nominal3'],
                'max_nominal4': row['Max_Nominal4'],
                'max_nominal5': row['Max_Nominal5'],
                'total': row['Total'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'depot_id': row['Depot_Id'],
                'date_status': str(row['Date_status']),
                'status': row['Status'],
                'id_atm_lama': row['Id_atm_lama'],
                'info1': row['Info1'],
                'info2': row['Info2'],
                'info3': row['Info3'],
                'info4': row['Info4'],
                'info5': row['Info5'],
                'servicer': row['Servicer'],
                'sentra_kas': row['Sentra_kas'],
                'tipe_merk': row['Tipe_merk'],
                'depot': row['Depot']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/master_mesin/insert
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/insert", methods=["POST"])
def apidMasterMesinInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    Cashpoint_Name = ""
    Bank = ""
    Merk = ""
    Jenis = ""
    Denom = ""
    Lembar = ""
    Max_Nominal = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Depot_Id = ""
    Date_status = ""
    Status = ""
    Id_atm_lama = ""
    Info1 = ""
    Info2 = ""
    Info3 = ""
    Info4 = ""
    Info5 = ""
    Servicer = ""
    Sentra_kas = ""
    Tipe_merk = ""
    Depot = ""


    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    if request.form.get('cashpoint_name') is not None:
        Cashpoint_Name = request.form.get('cashpoint_name')
    if request.form.get('bank') is not None:
        Bank = request.form.get('bank')
    if request.form.get('merk') is not None:
        Merk = request.form.get('merk')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('max_nominal') is not None:
        Max_Nominal = request.form.get('max_nominal')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('date_status') is not None:
        Date_status = request.form.get('date_status')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('id_atm_lama') is not None:
        Id_atm_lama = request.form.get('id_atm_lama')
    if request.form.get('info1') is not None:
        Info1 = request.form.get('info1')
    if request.form.get('info2') is not None:
        Info2 = request.form.get('info2')
    if request.form.get('info3') is not None:
        Info3 = request.form.get('info3')
    if request.form.get('info4') is not None:
        Info4 = request.form.get('info4')
    if request.form.get('info5') is not None:
        Info5 = request.form.get('info5')
    if request.form.get('servicer') is not None:
        Servicer = request.form.get('servicer')
    if request.form.get('sentra_kas') is not None:
        Sentra_kas = request.form.get('sentra_kas')
    if request.form.get('tipe_merk') is not None:
        Tipe_merk = request.form.get('tipe_merk')
    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')

    kode_pos_err = _kode_pos_error(Kode_Pos)
    if kode_pos_err:
        mydb.close()
        return json.dumps({'status': 'failed', 'message': kode_pos_err})

    params = {
        '_Cashpoint_id': Cashpoint_id,
	    '_Cashpoint_Name': Cashpoint_Name,
        '_Bank': Bank,
        '_Merk': Merk,
        '_Jenis': Jenis,
        '_Denom': Denom,
        '_Lembar': Lembar,
        '_Max_Nominal': Max_Nominal,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos.strip(),
        '_Depot_Id': Depot_Id,
        '_Date_status': Date_status,
        '_Status': Status,
        '_Id_atm_lama': Id_atm_lama,
        '_Info1': Info1,
        '_Info2': Info2,
        '_Info3': Info3,
        '_Info4': Info4,
        '_Info5': Info5,
        '_Servicer': Servicer,
        '_Sentra_kas': Sentra_kas,
        '_Tipe_merk': Tipe_merk,
        '_Depot': Depot

    }
    query = """insert into tbl_master_mesin
        (Cashpoint_id,
	    Cashpoint_Name,
        Bank,
        Merk,
        Jenis,
        Denom,
        Lembar,
        Max_Nominal,
        Alamat1,
        Alamat2,
        Alamat3,
        Kode_Pos,
        Depot_Id,
        Date_status,
        Status,
        Id_atm_lama,
        Info1,
        Info2,
        Info3,
        Info4,
        Info5,
        Servicer,
        Sentra_kas,
        Tipe_merk,
        Depot) Values (
        %(_Cashpoint_id)s,
        %(_Cashpoint_Name)s,
        %(_Bank)s,
        %(_Merk)s,
        %(_Jenis)s,
        %(_Denom)s,
        %(_Lembar)s,
        %(_Max_Nominal)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_Kode_Pos)s,
        %(_Depot_Id)s,
        %(_Date_status)s,
        %(_Status)s,
        %(_Id_atm_lama)s,
        %(_Info1)s,
        %(_Info2)s,
        %(_Info3)s,
        %(_Info4)s,
        %(_Info5)s,
        %(_Servicer)s,
        %(_Sentra_kas)s,
        %(_Tipe_merk)s,
        %(_Depot)s)
        """
    mycursor.execute(query, params)
    print(query, params)
    print(mycursor._executed)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 3. /api/v1/com/master_mesin_crmnew/insert
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin_crmnew/insert", methods=["POST"])
def apidMasterMesinCRMInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    Cashpoint_Name = ""
    Bank = ""
    Merk = ""
    Jenis = ""
    Denom1 = ""
    Denom2 = ""
    Denom3 = ""
    Denom4 = ""
    Lembar1 = ""
    Lembar2 = ""
    Lembar3 = ""
    Lembar4 = ""
    Max_Nominal1 = ""
    Max_Nominal2 = ""
    Max_Nominal3 = ""
    Max_Nominal4 = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Depot_Id = ""
    Date_status = ""
    Status = ""
    Id_atm_lama = ""
    Info1 = ""
    Info2 = ""
    Info3 = ""
    Info4 = ""
    Info5 = ""
    Servicer = ""
    Sentra_kas = ""
    Tipe_merk = ""
    Depot = ""
    Total = ""


    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    if request.form.get('cashpoint_name') is not None:
        Cashpoint_Name = request.form.get('cashpoint_name')
    if request.form.get('bank') is not None:
        Bank = request.form.get('bank')
    if request.form.get('merk') is not None:
        Merk = request.form.get('merk')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('denom1') is not None:
        Denom1 = request.form.get('denom1')
    if request.form.get('denom2') is not None:
        Denom2 = request.form.get('denom2')
    if request.form.get('denom3') is not None:
        Denom3 = request.form.get('denom3')
    if request.form.get('denom4') is not None:
        Denom4 = request.form.get('denom4')    
    if request.form.get('lembar1') is not None:
        Lembar1 = request.form.get('lembar1')
    if request.form.get('lembar2') is not None:
        Lembar2 = request.form.get('lembar2')
    if request.form.get('lembar3') is not None:
        Lembar3 = request.form.get('lembar3')
    if request.form.get('lembar4') is not None:
        Lembar4 = request.form.get('lembar4')        
    if request.form.get('max_nominal1') is not None:
        Max_Nominal1 = request.form.get('max_nominal1')
    if request.form.get('max_nominal2') is not None:
        Max_Nominal2 = request.form.get('max_nominal2')
    if request.form.get('max_nominal3') is not None:
        Max_Nominal3 = request.form.get('max_nominal3')
    if request.form.get('max_nominal4') is not None:
        Max_Nominal4 = request.form.get('max_nominal4')        
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('date_status') is not None:
        Date_status = request.form.get('date_status')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('id_atm_lama') is not None:
        Id_atm_lama = request.form.get('id_atm_lama')
    if request.form.get('info1') is not None:
        Info1 = request.form.get('info1')
    if request.form.get('info2') is not None:
        Info2 = request.form.get('info2')
    if request.form.get('info3') is not None:
        Info3 = request.form.get('info3')
    if request.form.get('info4') is not None:
        Info4 = request.form.get('info4')
    if request.form.get('info5') is not None:
        Info5 = request.form.get('info5')
    if request.form.get('servicer') is not None:
        Servicer = request.form.get('servicer')
    if request.form.get('sentra_kas') is not None:
        Sentra_kas = request.form.get('sentra_kas')
    if request.form.get('tipe_merk') is not None:
        Tipe_merk = request.form.get('tipe_merk')
    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    if request.form.get('total') is not None:
        Total = request.form.get('total')    
        

    params = {
        '_Cashpoint_id': Cashpoint_id,
	    '_Cashpoint_Name': Cashpoint_Name,
        '_Bank': Bank,
        '_Merk': Merk,
        '_Jenis': Jenis,
        '_Denom1': Denom1,
        '_Denom2': Denom2,
        '_Denom3': Denom3,
        '_Denom4': Denom4,
        '_Lembar1': Lembar1,
        '_Lembar2': Lembar2,
        '_Lembar3': Lembar3,
        '_Lembar4': Lembar4,
        '_Max_Nominal1': Max_Nominal1,
        '_Max_Nominal2': Max_Nominal2,
        '_Max_Nominal3': Max_Nominal3,
        '_Max_Nominal4': Max_Nominal4,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Depot_Id': Depot_Id,
        '_Date_status': Date_status,
        '_Status': Status,
        '_Id_atm_lama': Id_atm_lama,
        '_Info1': Info1,
        '_Info2': Info2,
        '_Info3': Info3,
        '_Info4': Info4,
        '_Info5': Info5,
        '_Servicer': Servicer,
        '_Sentra_kas': Sentra_kas,
        '_Tipe_merk': Tipe_merk,
        '_Depot': Depot,
        '_Total': Total

    }
    query = """insert into tbl_master_mesin_crm
        (Cashpoint_id,
	    Cashpoint_Name,
        Bank,
        Merk,
        Jenis,
        Denom1,
        Denom2,
        Denom3,
        Denom4,
        Lembar1,
        Lembar2,
        Lembar3,
        Lembar4,
        Max_Nominal1,
        Max_Nominal2,
        Max_Nominal3,
        Max_Nominal4,
        Alamat1,
        Alamat2,
        Alamat3,
        Kode_Pos,
        Depot_Id,
        Date_status,
        Status,
        Id_atm_lama,
        Info1,
        Info2,
        Info3,
        Info4,
        Info5,
        Servicer,
        Sentra_kas,
        Tipe_merk,
        Depot,
        Total) Values (
        %(_Cashpoint_id)s,
        %(_Cashpoint_Name)s,
        %(_Bank)s,
        %(_Merk)s,
        %(_Jenis)s,
        %(_Denom1)s,
        %(_Denom2)s,
        %(_Denom3)s,
        %(_Denom4)s,
        %(_Lembar1)s,
        %(_Lembar2)s,
        %(_Lembar3)s,
        %(_Lembar4)s,
        %(_Max_Nominal1)s,
        %(_Max_Nominal2)s,
        %(_Max_Nominal3)s,
        %(_Max_Nominal4)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_Kode_Pos)s,
        %(_Depot_Id)s,
        %(_Date_status)s,
        %(_Status)s,
        %(_Id_atm_lama)s,
        %(_Info1)s,
        %(_Info2)s,
        %(_Info3)s,
        %(_Info4)s,
        %(_Info5)s,
        %(_Servicer)s,
        %(_Sentra_kas)s,
        %(_Tipe_merk)s,
        %(_Depot)s,
        %(_Total)s)
        """
    mycursor.execute(query, params)
    print(query, params)
    print(mycursor._executed)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)


# ============================================================================
# 4. /api/v1/com/master_mesin/update
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/update", methods=["POST"])
def apidMasterMesinUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)

    new_row = _parse_mesin_form()
    kode_pos_err = _kode_pos_error(new_row.get('Kode_Pos', ''))
    if kode_pos_err:
        mydb.close()
        return json.dumps({'status': 'failed', 'message': kode_pos_err})
    new_row['Kode_Pos'] = (new_row.get('Kode_Pos') or '').strip()

    record_id = request.form.get('record_id')
    original_cashpoint_id = request.form.get('original_cashpoint_id') or new_row.get('Cashpoint_id')

    old_row = _fetch_active_mesin(
        mycursor,
        record_id=record_id or None,
        cashpoint_id=None if record_id else original_cashpoint_id
    )

    if not old_row:
        mydb.close()
        return json.dumps({'status': 'failed', 'message': 'Active master mesin not found'})

    now = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
    stat = 'failed'

    try:
        if _history_fields_changed(old_row, new_row):
            expire_query = """
                UPDATE tbl_master_mesin
                SET Status = 'Inactive', expired = %(expired)s
                WHERE id = %(record_id)s
            """
            mycursor.execute(expire_query, {'expired': now, 'record_id': old_row['id']})

            insert_row = dict(new_row)
            insert_row['Status'] = 'Active'
            if str(insert_row.get('Cashpoint_id') or '').strip() != str(old_row.get('Cashpoint_id') or '').strip():
                if not str(insert_row.get('Id_atm_lama') or '').strip():
                    insert_row['Id_atm_lama'] = old_row.get('Cashpoint_id')
            if not str(insert_row.get('Date_status') or '').strip():
                insert_row['Date_status'] = datetime.now().strftime('%Y-%m-%d')

            _insert_mesin_row(mycursor, insert_row)
            stat = 'success'
        else:
            params = _mesin_params_from_row(new_row)
            params['_record_id'] = old_row['id']
            update_query = """UPDATE tbl_master_mesin SET
                Cashpoint_id=%(_Cashpoint_id)s,
                Cashpoint_Name=%(_Cashpoint_Name)s,
                Bank=%(_Bank)s,
                Merk=%(_Merk)s,
                Jenis=%(_Jenis)s,
                Denom=%(_Denom)s,
                Lembar=%(_Lembar)s,
                Max_Nominal=%(_Max_Nominal)s,
                Alamat1=%(_Alamat1)s,
                Alamat2=%(_Alamat2)s,
                Alamat3=%(_Alamat3)s,
                Kode_Pos=%(_Kode_Pos)s,
                Depot_Id=%(_Depot_Id)s,
                Date_status=%(_Date_status)s,
                Status=%(_Status)s,
                Id_atm_lama=%(_Id_atm_lama)s,
                Info1=%(_Info1)s,
                Info2=%(_Info2)s,
                Info3=%(_Info3)s,
                Info4=%(_Info4)s,
                Info5=%(_Info5)s,
                Servicer=%(_Servicer)s,
                Sentra_kas=%(_Sentra_kas)s,
                Tipe_merk=%(_Tipe_merk)s,
                Depot=%(_Depot)s
                WHERE id = %(_record_id)s"""
            mycursor.execute(update_query, params)
            stat = 'success' if mycursor.rowcount else 'failed'

        mydb.commit()
    except mysql.connector.Error as err:
        mydb.rollback()
        mydb.close()
        return json.dumps({'status': 'failed', 'message': str(err)})

    mydb.close()
    return json.dumps({'status': stat})

    
# ============================================================================
# 4. /api/v1/com/master_mesin_crmnew/update
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin_crmnew/update", methods=["POST"])
def apidMasterMesinCRMUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    Cashpoint_Name = ""
    Bank = ""
    Merk = ""
    Jenis = ""
    Denom1 = ""
    Denom2 = ""
    Denom3 = ""
    Denom4 = ""
    Lembar1 = ""
    Lembar2 = ""
    Lembar3 = ""
    Lembar4 = ""
    Max_Nominal1 = ""
    Max_Nominal2 = ""
    Max_Nominal3 = ""
    Max_Nominal4 = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Depot_Id = ""
    Date_status = ""
    Status = ""
    Id_atm_lama = ""
    Info1 = ""
    Info2 = ""
    Info3 = ""
    Info4 = ""
    Info5 = ""
    Servicer = ""
    Sentra_kas = ""
    Tipe_merk = ""
    Depot = ""


    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    if request.form.get('cashpoint_name') is not None:
        Cashpoint_Name = request.form.get('cashpoint_name')
    if request.form.get('bank') is not None:
        Bank = request.form.get('bank')
    if request.form.get('merk') is not None:
        Merk = request.form.get('merk')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('denom1') is not None:
        Denom1 = request.form.get('denom1')
    if request.form.get('denom2') is not None:
        Denom2 = request.form.get('denom2')
    if request.form.get('denom3') is not None:
        Denom3 = request.form.get('denom3')
    if request.form.get('denom4') is not None:
        Denom4 = request.form.get('denom4')        
    if request.form.get('lembar1') is not None:
        Lembar1 = request.form.get('lembar1')
    if request.form.get('lembar2') is not None:
        Lembar2 = request.form.get('lembar2')
    if request.form.get('lembar3') is not None:
        Lembar3 = request.form.get('lembar3')
    if request.form.get('lembar4') is not None:
        Lembar4 = request.form.get('lembar4')        
    if request.form.get('max_nominal1') is not None:
        Max_Nominal1 = request.form.get('max_nominal1')
    if request.form.get('max_nominal2') is not None:
        Max_Nominal2 = request.form.get('max_nominal2')
    if request.form.get('max_nominal3') is not None:
        Max_Nominal3 = request.form.get('max_nominal3')
    if request.form.get('max_nominal4') is not None:
        Max_Nominal4 = request.form.get('max_nominal4')        
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('date_status') is not None:
        Date_status = request.form.get('date_status')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('id_atm_lama') is not None:
        Id_atm_lama = request.form.get('id_atm_lama')
    if request.form.get('info1') is not None:
        Info1 = request.form.get('info1')
    if request.form.get('info2') is not None:
        Info2 = request.form.get('info2')
    if request.form.get('info3') is not None:
        Info3 = request.form.get('info3')
    if request.form.get('info4') is not None:
        Info4 = request.form.get('info4')
    if request.form.get('info5') is not None:
        Info5 = request.form.get('info5')    
    if request.form.get('servicer') is not None:
        Servicer = request.form.get('servicer')
    if request.form.get('sentra_kas') is not None:
        Sentra_kas = request.form.get('sentra_kas')
    if request.form.get('tipe_merk') is not None:
        Tipe_merk = request.form.get('tipe_merk')
    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')

    params = {
        '_Cashpoint_id': Cashpoint_id,
        '_Cashpoint_Name': Cashpoint_Name,
        '_Bank': Bank,
        '_Merk': Merk,
        '_Jenis': Jenis,
        '_Denom1': Denom1,
        '_Denom2': Denom2,
        '_Denom3': Denom3,
        '_Denom4': Denom4,
        '_Lembar1': Lembar1,
        '_Lembar2': Lembar2,
        '_Lembar3': Lembar3,
        '_Lembar4': Lembar4,
        '_Max_Nominal1': Max_Nominal1,
        '_Max_Nominal2': Max_Nominal2,
        '_Max_Nominal3': Max_Nominal3,
        '_Max_Nominal4': Max_Nominal4,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Depot_Id': Depot_Id,
        '_Date_status': Date_status,
        '_Status': Status,
        '_Id_atm_lama': Id_atm_lama,
        '_Info1': Info1,
        '_Info2': Info2,
        '_Info3': Info3,
        '_Info4': Info4,
        '_Info5': Info5,
        '_Servicer': Servicer,
        '_Sentra_kas': Sentra_kas,
        '_Tipe_merk': Tipe_merk,
        '_Depot': Depot

    }
    query = """UPDATE tbl_master_mesin_crm SET
        Cashpoint_id=%(_Cashpoint_id)s,
        Cashpoint_Name=%(_Cashpoint_Name)s,
        Bank=%(_Bank)s,
        Merk=%(_Merk)s,
        Jenis=%(_Jenis)s,
        Denom1=%(_Denom1)s,
        Denom2=%(_Denom2)s,
        Denom3=%(_Denom3)s,
        Denom4=%(_Denom4)s,
        Lembar1=%(_Lembar1)s,
        Lembar2=%(_Lembar2)s,
        Lembar3=%(_Lembar3)s,
        Lembar4=%(_Lembar4)s,
        Max_Nominal1=%(_Max_Nominal1)s,
        Max_Nominal2=%(_Max_Nominal2)s,
        Max_Nominal3=%(_Max_Nominal3)s,
        Max_Nominal4=%(_Max_Nominal4)s,
        Alamat1=%(_Alamat1)s,
        Alamat2=%(_Alamat2)s,
        Alamat3=%(_Alamat3)s,
        Kode_Pos=%(_Kode_Pos)s,
        Depot_Id=%(_Depot_Id)s,
        Date_status=%(_Date_status)s,
        Status=%(_Status)s,
        Id_atm_lama=%(_Id_atm_lama)s,
        Info1=%(_Info1)s,
        Info2=%(_Info2)s,
        Info3=%(_Info3)s,
        Info4=%(_Info4)s,
        Info5=%(_Info5)s,
        Servicer=%(_Servicer)s,
        Sentra_kas=%(_Sentra_kas)s,
        Tipe_merk=%(_Tipe_merk)s,
        Depot=%(_Depot)s
        WHERE Cashpoint_id = %(_Cashpoint_id)s"""
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 5. /api/v1/com/master_mesin/delete
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/delete", methods=["POST"])
def apidMasterMesinDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = request.form.get('cashpoint_id') or ''
    record_id = request.form.get('record_id')
    now = datetime.now().strftime('%Y-%m-%d %H:%M:%S')

    if record_id:
        query = """
            UPDATE tbl_master_mesin
            SET Status = 'Inactive', expired = %s
            WHERE id = %s AND expired IS NULL
        """
        mycursor.execute(query, (now, record_id))
    else:
        query = """
            UPDATE tbl_master_mesin
            SET Status = 'Inactive', expired = %s
            WHERE Cashpoint_id = %s AND expired IS NULL
        """
        mycursor.execute(query, (now, Cashpoint_id))

    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    stat = 'success' if rc else 'failed'
    return json.dumps({'status': stat})
    

# ============================================================================
# /api/v1/com/master_mesin/ganti_mesin
# ============================================================================


def _parse_denom_value(value):
    if value is None:
        return None
    cleaned = str(value).strip().replace('.', '').replace(',', '')
    if cleaned == '':
        return None
    return float(cleaned)


@api_master_mesin.route("/api/v1/com/master_mesin/ganti_mesin", methods=["POST"])
def apidMasterMesinGantiMesin():
    Cashpoint_id = request.form.get('cashpoint_id', '')
    Tipe_merk = request.form.get('tipe_merk', '')
    Merk = request.form.get('merk', '')
    Denom = request.form.get('denom_baru') or request.form.get('denom', '')
    start_date = request.form.get('start_date', '')
    if not start_date:
        start_date = datetime.now().strftime('%Y-%m-%d')

    if not Cashpoint_id or not Tipe_merk:
        return json.dumps({
            'status': 'failed',
            'message': 'cashpoint_id dan tipe_merk wajib diisi'
        })

    parsed_denom = _parse_denom_value(Denom)
    if parsed_denom is None or parsed_denom not in (50000.0, 100000.0):
        return json.dumps({
            'status': 'failed',
            'message': 'denom_baru wajib diisi (50000 atau 100000)'
        })

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(
        """SELECT * FROM tbl_master_mesin
           WHERE Cashpoint_id = %(cid)s AND expired IS NULL
           AND UPPER(COALESCE(Status, '')) NOT IN ('INACTIVE', 'EXPIRED', 'TIDAK AKTIF')
           ORDER BY id DESC LIMIT 1""",
        {'cid': Cashpoint_id}
    )
    old = mycursor.fetchone()
    if not old:
        mydb.close()
        return json.dumps({'status': 'failed', 'message': 'Mesin aktif tidak ditemukan'})

    old_tipe = (old.get('Tipe_merk') or '').strip()
    new_tipe = Tipe_merk.strip() if Tipe_merk else old_tipe
    old_denom = float(old.get('Denom') or 0)
    new_denom = parsed_denom
    if old_tipe == new_tipe and old_denom == new_denom:
        mydb.close()
        return json.dumps({
            'status': 'failed',
            'message': 'Tidak ada perubahan tipe merk atau denom'
        })

    expired_at = start_date + ' 00:00:00'
    new_merk = Merk.strip() if Merk else old.get('Merk')
    new_lembar = float(old.get('Lembar') or 0)
    new_max_nominal = new_denom * new_lembar if new_lembar else float(old.get('Max_Nominal') or 0)

    try:
        mycursor = mydb.cursor()
        mycursor.execute(
            """UPDATE tbl_master_mesin SET
               Status = 'Inactive',
               expired = %(expired)s
               WHERE id = %(id)s""",
            {'id': old['id'], 'expired': expired_at}
        )

        insert_row = {
            'Cashpoint_id': old['Cashpoint_id'],
            'Cashpoint_Name': old['Cashpoint_Name'],
            'Bank': old['Bank'],
            'Merk': new_merk,
            'Jenis': old['Jenis'],
            'Denom': new_denom,
            'Lembar': new_lembar,
            'Max_Nominal': new_max_nominal,
            'Alamat1': old['Alamat1'],
            'Alamat2': old['Alamat2'],
            'Alamat3': old['Alamat3'],
            'Kode_Pos': old['Kode_Pos'],
            'Depot_Id': old['Depot_Id'],
            'Date_status': start_date,
            'Status': 'Active',
            'Id_atm_lama': old.get('Id_atm_lama') or old['Cashpoint_id'],
            'Info1': old['Info1'],
            'Info2': old['Info2'],
            'Info3': old['Info3'],
            'Info4': old['Info4'],
            'Info5': old['Info5'],
            'Servicer': old['Servicer'],
            'Sentra_kas': old['Sentra_kas'],
            'Tipe_merk': new_tipe,
            'Depot': old['Depot'],
        }
        _insert_mesin_row(mycursor, insert_row)
        mydb.commit()
        stat = 'success'
        message = 'Ganti mesin berhasil. Denom baru: %d' % int(new_denom)
    except mysql.connector.Error as err:
        mydb.rollback()
        stat = 'failed'
        message = str(err)
    finally:
        mydb.close()

    return json.dumps({'status': stat, 'message': message})


# ============================================================================
# 5. /api/v1/com/master_mesin_crmnew/delete
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin_crmnew/delete", methods=["POST"])
def apidMasterMesinCRMDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    params = {
        '_Cashpoint_id': Cashpoint_id
    }
    query = """
        Delete FROM tbl_master_mesin_crm where Cashpoint_id = %(_Cashpoint_id)s
    """
    #print(query)
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_mesin/tipe_merk
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/tipe_merk", methods=["GET"])
def apidMasterMesinTipeMerk():

    query = getMasterMesinTipeMerk()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'id': row['id'],
                'tipe_merk': row['tipe_merk']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)


# # ============================================================================
# # 2. /api/v1/com/master_mesin/detail
# # ============================================================================


# @api_master_mesin.route("/api/v1/com/master_mesin/detail", methods=["POST"])
# def apidMasterMesinDetail():
#     Cashpoint_id = ""
#     if request.form.get('cashpoint_id') is not None:
#         Cashpoint_id = request.form.get('cashpoint_id')

#     params = {
#         'Cashpoint_id': Cashpoint_id
#     }
#     where = " WHERE Cashpoint_id = %(Cashpoint_id)s"
#     query = getMasterMesin(where)
#     # #print(query)
#     mydb = connect_to_database()
#     mycursor = mydb.cursor(dictionary=True)
#     mycursor.execute(query, params)
#     myresult = mycursor.fetchall()
#     rc = mycursor.rowcount
#     mydb.close()
#     if rc == 0:
#         stat = 'failed'
#         item_data = []
#     else:
#         stat = 'success'
#         item_data = [
#             {
#                 'cashpoint_id': row['Cashpoint_id'],
#		  'cashpoint_name': row['Cashpoint_Name'],		
#                 'bank': row['Bank'],
#                 'merk': row['Merk'],
#                 'jenis': row['Jenis'],
#                 'denom': row['Denom'],
#                 'lembar': row['Lembar'],
#                 'max_nominal': row['Max_Nominal'],
#                 'alamat1': row['Alamat1'],
#                 'alamat2': row['Alamat2'],
#                 'alamat3': row['Alamat3'],
#                 'kode_pos': row['Kode_Pos'],
#                 'depot_id': row['Depot_Id']
#             } for row in myresult]
#     res = {'status': stat, 'data': item_data}
#     item_json = json.dumps(res)
#     return (item_json)