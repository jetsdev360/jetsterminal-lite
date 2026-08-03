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
api_master_order_atm = Blueprint(
    'master_order_atm', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/master_order_atm/list
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/list", methods=["GET"])
def apiMasterOrderAtmList():

    query = getMasterOrderAtm()
    # print(query)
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
                'mesin_id': row['Mesin_Id'],
                'order_date': str(row['Order_Date']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'nama_bank': row['Nama_Bank'],
                'jenis': row['Jenis'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'mata_uang': row['Mata_Uang'],
                'denom': row['Denom'],
                'depot_id': row['DEPOT_ID'],
                'nama_pjpur': row['Nama_Pjpur'],
                'rekomendasi': row['Rekomendasi'],
                'alasan': row['Alasan'],
                'nominal_order': row['Nominal_Order'],
                'nominal_setuju': row['Nominal_Setuju'],
                'kode_rcc': row['Kode_Rcc'],
                'kode_depo': row['Kode_Depo'],
                'status_order': row['Status_Order'],
                'status': row['Status'],
                'userid': row['Userid'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['Pjpur_Approved']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/master_order_atm/detail
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detail", methods=["POST"])
def apiMasterOrderAtmDetails():
    Mesin_Id = ""
    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    params = {
        '_Mesin_Id': Mesin_Id,
    }
    where = " where Mesin_Id =  %(_Mesin_Id)s"
    query = getMasterOrderAtm(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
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
                'mesin_id': row['Mesin_Id'],
                'order_date': str(row['Order_Date']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'nama_bank': row['Nama_Bank'],
                'jenis': row['Jenis'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'mata_uang': row['Mata_Uang'],
                'denom': row['Denom'],
                'depot_id': row['DEPOT_ID'],
                'nama_pjpur': row['Nama_Pjpur'],
                'rekomendasi': row['Rekomendasi'],
                'alasan': row['Alasan'],
                'nominal_order': row['Nominal_Order'],
                'nominal_setuju': row['Nominal_Setuju'],
                'kode_rcc': row['Kode_Rcc'],
                'kode_depo': row['Kode_Depo'],
                'status_order': row['Status_Order'],
                'status': row['Status'],
                'userid': row['Userid'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['Pjpur_Approved']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/master_order_atm/insert
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/insert", methods=["POST"])
def apiMasterOrderAtmInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Mesin_Id = ""
    Order_Date = ""
    Due_date = ""
    Ref_Order = ""
    Nama_Bank = ""
    Jenis = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Mata_Uang = ""
    Denom = ""
    DEPOT_ID = ""
    Nama_Pjpur = ""
    Rekomendasi = ""
    Alasan = ""
    Nominal_Order = ""
    Nominal_Setuju = ""
    Kode_Rcc = ""
    Kode_Depo = ""
    Status_Order = ""
    Status = ""
    Userid = ""
    Bank_Approved = ""
    Pjpur_Approved = ""

    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('mata_uang') is not None:
        Mata_Uang = request.form.get('mata_uang')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('depot_id') is not None:
        DEPOT_ID = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('rekomendasi') is not None:
        Rekomendasi = request.form.get('rekomendasi')
    if request.form.get('alasan') is not None:
        Alasan = request.form.get('alasan')
    if request.form.get('nominal_order') is not None:
        Nominal_Order = request.form.get('nominal_order')
    if request.form.get('nominal_setuju') is not None:
        Nominal_Setuju = request.form.get('nominal_setuju')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        Pjpur_Approved = request.form.get('pjpur_approved')

    params = {
        '_Mesin_Id': Mesin_Id,
        '_Order_Date': Order_Date,
        '_Due_date': Due_date,
        '_Ref_Order': Ref_Order,
        '_Nama_Bank': Nama_Bank,
        '_Jenis': Jenis,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Mata_Uang': Mata_Uang,
        '_Denom': Denom,
        '_DEPOT_ID': DEPOT_ID,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Rekomendasi': Rekomendasi,
        '_Alasan': Alasan,
        '_Nominal_Order': Nominal_Order,
        '_Nominal_Setuju': Nominal_Setuju,
        '_Kode_Rcc': Kode_Rcc,
        '_Kode_Depo': Kode_Depo,
        '_Status_Order': Status_Order,
        '_Status': Status,
        '_Userid': Userid,
        '_Bank_Approved': Bank_Approved,
        '_Pjpur_Approved': Pjpur_Approved,
    }
    query = """insert into tbl_master_order_atm (
        Mesin_Id,
        Order_Date,
        Due_date,
        Ref_Order,
        Nama_Bank,
        Jenis,
        Alamat1,
        Alamat2,
        Alamat3,
        Kode_Pos,
        Mata_Uang,
        Denom,
        DEPOT_ID,
        Nama_Pjpur,
        Rekomendasi,
        Alasan,
        Nominal_Order,
        Nominal_Setuju,
        Kode_Rcc,
        Kode_Depo,
        Status_Order,
        Status,
        Userid,
        Bank_Approved,
        Pjpur_Approved
        )
        values (
        %(_Mesin_Id)s,
        %(_Order_Date)s,
        %(_Due_date)s,
        %(_Ref_Order)s,
        %(_Nama_Bank)s,
        %(_Jenis)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_Kode_Pos)s,
        %(_Mata_Uang)s,
        %(_Denom)s,
        %(_DEPOT_ID)s,
        %(_Nama_Pjpur)s,
        %(_Rekomendasi)s,
        %(_Alasan)s,
        %(_Nominal_Order)s,
        %(_Nominal_Setuju)s,
        %(_Kode_Rcc)s,
        %(_Kode_Depo)s,
        %(_Status_Order)s,
        %(_Status)s,
        %(_Userid)s,
        %(_Bank_Approved)s,
        %(_Pjpur_Approved)s
            )"""
    print(query)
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
# 4. /api/v1/com/master_order_atm/update
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/update", methods=["POST"])
def apiMasterOrderAtmUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Mesin_Id = ""
    Order_Date = ""
    Due_date = ""
    Ref_Order = ""
    Nama_Bank = ""
    Jenis = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Mata_Uang = ""
    Denom = ""
    DEPOT_ID = ""
    Nama_Pjpur = ""
    Rekomendasi = ""
    Alasan = ""
    Nominal_Order = ""
    Nominal_Setuju = ""
    Kode_Rcc = ""
    Kode_Depo = ""
    Status_Order = ""
    Status = ""
    Userid = ""
    Bank_Approved = ""
    Pjpur_Approved = ""

    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('mata_uang') is not None:
        Mata_Uang = request.form.get('mata_uang')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('depot_id') is not None:
        DEPOT_ID = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('rekomendasi') is not None:
        Rekomendasi = request.form.get('rekomendasi')
    if request.form.get('alasan') is not None:
        Alasan = request.form.get('alasan')
    if request.form.get('nominal_order') is not None:
        Nominal_Order = request.form.get('nominal_order')
    if request.form.get('nominal_setuju') is not None:
        Nominal_Setuju = request.form.get('nominal_setuju')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        Pjpur_Approved = request.form.get('pjpur_approved')

    params = {
        '_Mesin_Id': Mesin_Id,
        '_Order_Date': Order_Date,
        '_Due_date': Due_date,
        '_Ref_Order': Ref_Order,
        '_Nama_Bank': Nama_Bank,
        '_Jenis': Jenis,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Mata_Uang': Mata_Uang,
        '_Denom': Denom,
        '_DEPOT_ID': DEPOT_ID,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Rekomendasi': Rekomendasi,
        '_Alasan': Alasan,
        '_Nominal_Order': Nominal_Order,
        '_Nominal_Setuju': Nominal_Setuju,
        '_Kode_Rcc': Kode_Rcc,
        '_Kode_Depo': Kode_Depo,
        '_Status_Order': Status_Order,
        '_Status': Status,
        '_Userid': Userid,
        '_Bank_Approved': Bank_Approved,
        '_Pjpur_Approved': Pjpur_Approved,
    }
    query = """update tbl_master_order_atm set
        Mesin_Id =%(_Mesin_Id)s,
        Order_Date =%(_Order_Date)s,
        Due_date =%(_Due_date)s,
        Ref_Order =%(_Ref_Order)s,
        Nama_Bank =%(_Nama_Bank)s,
        Jenis =%(_Jenis)s,
        Alamat1 =%(_Alamat1)s,
        Alamat2 =%(_Alamat2)s,
        Alamat3 =%(_Alamat3)s,
        Kode_Pos =%(_Kode_Pos)s,
        Mata_Uang =%(_Mata_Uang)s,
        Denom =%(_Denom)s,
        DEPOT_ID =%(_DEPOT_ID)s,
        Nama_Pjpur =%(_Nama_Pjpur)s,
        Rekomendasi =%(_Rekomendasi)s,
        Alasan =%(_Alasan)s,
        Nominal_Order =%(_Nominal_Order)s,
        Nominal_Setuju =%(_Nominal_Setuju)s,
        Kode_Rcc =%(_Kode_Rcc)s,
        Kode_Depo =%(_Kode_Depo)s,
        Status_Order =%(_Status_Order)s,
        Status =%(_Status)s,
        Userid =%(_Userid)s,
        Bank_Approved =%(_Bank_Approved)s,
        Pjpur_Approved =%(_Pjpur_Approved)s
    
        WHERE Mesin_Id = %(_Mesin_Id)s
        """
    print(query)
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
# 5. /api/v1/com/master_order_atm/delete
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/delete", methods=["POST"])
def apiMasterOrderAtmDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Mesin_Id = ""
    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    params = {
        'Mesin_Id': Mesin_Id
    }
    query = """
        Delete FROM tbl_master_order_atm where Mesin_Id = %(Mesin_Id)s
    """
    print(query)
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
# 4. /api/v1/com/master_order_atm/approve_all
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/approve_all", methods=["POST"])
def apiMasterOrderAtmUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Mesin_Id = ""
    Order_Date = ""
    Due_date = ""
    Ref_Order = ""
    Nama_Bank = ""
    Jenis = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Mata_Uang = ""
    Denom = ""
    DEPOT_ID = ""
    Nama_Pjpur = ""
    Rekomendasi = ""
    Alasan = ""
    Nominal_Order = ""
    Nominal_Setuju = ""
    Kode_Rcc = ""
    Kode_Depo = ""
    Status_Order = ""
    Status = ""
    Userid = ""
    Bank_Approved = ""
    Pjpur_Approved = ""

    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('mata_uang') is not None:
        Mata_Uang = request.form.get('mata_uang')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('depot_id') is not None:
        DEPOT_ID = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('rekomendasi') is not None:
        Rekomendasi = request.form.get('rekomendasi')
    if request.form.get('alasan') is not None:
        Alasan = request.form.get('alasan')
    if request.form.get('nominal_order') is not None:
        Nominal_Order = request.form.get('nominal_order')
    if request.form.get('nominal_setuju') is not None:
        Nominal_Setuju = request.form.get('nominal_setuju')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        Pjpur_Approved = request.form.get('pjpur_approved')

    params = {
        '_Mesin_Id': Mesin_Id,
        '_Order_Date': Order_Date,
        '_Due_date': Due_date,
        '_Ref_Order': Ref_Order,
        '_Nama_Bank': Nama_Bank,
        '_Jenis': Jenis,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Mata_Uang': Mata_Uang,
        '_Denom': Denom,
        '_DEPOT_ID': DEPOT_ID,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Rekomendasi': Rekomendasi,
        '_Alasan': Alasan,
        '_Nominal_Order': Nominal_Order,
        '_Nominal_Setuju': Nominal_Setuju,
        '_Kode_Rcc': Kode_Rcc,
        '_Kode_Depo': Kode_Depo,
        '_Status_Order': Status_Order,
        '_Status': Status,
        '_Userid': Userid,
        '_Bank_Approved': Bank_Approved,
        '_Pjpur_Approved': Pjpur_Approved,
    }
    query = """update tbl_master_order_atm set
        Mesin_Id =%(_Mesin_Id)s,
        Order_Date =%(_Order_Date)s,
        Due_date =%(_Due_date)s,
        Ref_Order =%(_Ref_Order)s,
        Nama_Bank =%(_Nama_Bank)s,
        Jenis =%(_Jenis)s,
        Alamat1 =%(_Alamat1)s,
        Alamat2 =%(_Alamat2)s,
        Alamat3 =%(_Alamat3)s,
        Kode_Pos =%(_Kode_Pos)s,
        Mata_Uang =%(_Mata_Uang)s,
        Denom =%(_Denom)s,
        DEPOT_ID =%(_DEPOT_ID)s,
        Nama_Pjpur =%(_Nama_Pjpur)s,
        Rekomendasi =%(_Rekomendasi)s,
        Alasan =%(_Alasan)s,
        Nominal_Order =%(_Nominal_Order)s,
        Nominal_Setuju =%(_Nominal_Setuju)s,
        Kode_Rcc =%(_Kode_Rcc)s,
        Kode_Depo =%(_Kode_Depo)s,
        Status_Order =%(_Status_Order)s,
        Status =%(_Status)s,
        Userid =%(_Userid)s,
        Bank_Approved =%(_Bank_Approved)s,
        Pjpur_Approved =%(_Pjpur_Approved)s
    
        WHERE Mesin_Id = %(_Mesin_Id)s
        """
    print(query)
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

