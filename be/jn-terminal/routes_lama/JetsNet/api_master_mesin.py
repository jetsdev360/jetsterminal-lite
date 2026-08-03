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


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/master_mesin/list
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/list", methods=["GET"])
def apidMasterMesin():

    query = getMasterMesin()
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
        item_data = [
            {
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
    query = """UPDATE tbl_master_mesin SET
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
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    params = {
        '_Cashpoint_id': Cashpoint_id
    }
    query = """
        Delete FROM tbl_master_mesin where Cashpoint_id = %(_Cashpoint_id)s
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