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
api_order_atm = Blueprint(
    'order_atm', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/order_atm/list
# ============================================================================


@api_order_atm.route("/api/v1/com/order_atm/list", methods=["GET"])
def apiOrderAtmList():

    query = getOrderAtm()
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
                'tanggal': str(row['Tanggal']),
                'bank': row['Bank'],
                'pjpur': row['PJPUR'],
                'due_date': str(row['Due_date']),
                'referenc_master': row['Referenc_Master'],
                'state_id': row['State_ID'],
                'cashp_id': row['CASHP_ID'],
                'nominal': row['Nominal'],
                'lembar': row['Lembar'],
                'denom_id': row['Denom_id'],
                'kode_cassette': row['Kode_Cassette'],
                'user_id': row['User_id'],
                'sts_cassette': row['Sts_Cassette'],
                'user_svr': row['User_svr'],
                'type_cassette': row['Type_Cassette'],
                'sts_isi': row['sts_isi'],
                'emisi': row['Emisi'],
                'kualitas': row['Kualitas']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/order_atm/detail
# ============================================================================


@api_order_atm.route("/api/v1/com/order_atm/detail", methods=["POST"])
def apiOrderAtmDetails():
    CASHP_ID = ""
    if request.form.get('cashp_id') is not None:
        CASHP_ID = request.form.get('cashp_id')
    params = {
        '_CASHP_ID': CASHP_ID,
    }
    where = " where CASHP_ID =  %(_CASHP_ID)s"
    query = getOrderAtm(where)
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
            
                'tanggal': str(row['Tanggal']),
                'bank': row['Bank'],
                'pjpur': row['PJPUR'],
                'due_date': str(row['Due_date']),
                'referenc_master': row['Referenc_Master'],
                'state_id': row['State_ID'],
                'cashp_id': row['CASHP_ID'],
                'nominal': row['Nominal'],
                'lembar': row['Lembar'],
                'denom_id': row['Denom_id'],
                'kode_cassette': row['Kode_Cassette'],
                'user_id': row['User_id'],
                'sts_cassette': row['Sts_Cassette'],
                'user_svr': row['User_svr'],
                'type_cassette': row['Type_Cassette'],
                'sts_isi': row['sts_isi'],
                'emisi': row['Emisi'],
                'kualitas': row['Kualitas']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/order_atm/insert
# ============================================================================


@api_order_atm.route("/api/v1/com/order_atm/insert", methods=["POST"])
def apiOrderAtmInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal = ""
    Bank = ""
    PJPUR = ""
    Due_date = ""
    Referenc_Master = ""
    State_ID = ""
    CASHP_ID = ""
    Nominal = ""
    Lembar = ""
    Denom_id = ""
    Kode_Cassette = ""
    User_id = ""
    Sts_Cassette = ""
    User_svr = ""
    Type_Cassette = ""
    sts_isi = ""
    Emisi = ""
    Kualitas = ""

    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('bank') is not None:
        Bank = request.form.get('bank')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('referenc_master') is not None:
        Referenc_Master = request.form.get('referenc_master')
    if request.form.get('state_id') is not None:
        State_ID = request.form.get('state_id')
    if request.form.get('cashp_id') is not None:
        CASHP_ID = request.form.get('cashp_id')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('denom_id') is not None:
        Denom_id = request.form.get('denom_id')
    if request.form.get('kode_cassette') is not None:
        Kode_Cassette = request.form.get('kode_cassette')
    if request.form.get('user_id') is not None:
        User_id = request.form.get('user_id')
    if request.form.get('sts_cassette') is not None:
        Sts_Cassette = request.form.get('sts_cassette')
    if request.form.get('user_svr') is not None:
        User_svr = request.form.get('user_svr')
    if request.form.get('type_cassette') is not None:
        Type_Cassette = request.form.get('type_cassette')
    if request.form.get('sts_isi') is not None:
        sts_isi = request.form.get('sts_isi')
    if request.form.get('emisi') is not None:
        Emisi = request.form.get('emisi')
    if request.form.get('kualitas') is not None:
        Kualitas = request.form.get('kualitas')
    

    params = {
        '_Tanggal': Tanggal,
        '_Bank': Bank,
        '_PJPUR': PJPUR,
        '_Due_date': Due_date,
        '_Referenc_Master': Referenc_Master,
        '_State_ID': State_ID,
        '_CASHP_ID': CASHP_ID,
        '_Nominal': Nominal,
        '_Lembar': Lembar,
        '_Denom_id': Denom_id,
        '_Kode_Cassette': Kode_Cassette,
        '_User_id': User_id,
        '_Sts_Cassette': Sts_Cassette,
        '_User_svr': User_svr,
        '_Type_Cassette': Type_Cassette,
        '_sts_isi': sts_isi,
        '_Emisi': Emisi,
        '_Kualitas': Kualitas,
    }
    query = """insert into tbl_isi_atm_c (
        Tanggal,
        Bank,
        PJPUR,
        Due_date,
        Referenc_Master,
        State_ID,
        CASHP_ID,
        Nominal,
        Lembar,
        Denom_id,
        Kode_Cassette,
        User_id,
        Sts_Cassette,
        User_svr,
        Type_Cassette,
        sts_isi,
        Emisi,
        Kualitas
        )
        values (
        %(_Tanggal)s,
        %(_Bank)s,
        %(_PJPUR)s,
        %(_Due_date)s,
        %(_Referenc_Master)s,
        %(_State_ID)s,
        %(_CASHP_ID)s,
        %(_Nominal)s,
        %(_Lembar)s,
        %(_Denom_id)s,
        %(_Kode_Cassette)s,
        %(_User_id)s,
        %(_Sts_Cassette)s,
        %(_User_svr)s,
        %(_Type_Cassette)s,
        %(_sts_isi)s,
        %(_Emisi)s,
        %(_Kualitas)s
            )"""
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
# 4. /api/v1/com/order_atm/update
# ============================================================================


@api_order_atm.route("/api/v1/com/order_atm/update", methods=["POST"])
def apiOrderAtmUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal = ""
    Bank = ""
    PJPUR = ""
    Due_date = ""
    Referenc_Master = ""
    State_ID = ""
    CASHP_ID = ""
    Nominal = ""
    Lembar = ""
    Denom_id = ""
    Kode_Cassette = ""
    User_id = ""
    Sts_Cassette = ""
    User_svr = ""
    Type_Cassette = ""
    sts_isi = ""
    Emisi = ""
    Kualitas = ""

    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('bank') is not None:
        Bank = request.form.get('bank')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('referenc_master') is not None:
        Referenc_Master = request.form.get('referenc_master')
    if request.form.get('state_id') is not None:
        State_ID = request.form.get('state_id')
    if request.form.get('cashp_id') is not None:
        CASHP_ID = request.form.get('cashp_id')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('denom_id') is not None:
        Denom_id = request.form.get('denom_id')
    if request.form.get('kode_cassette') is not None:
        Kode_Cassette = request.form.get('kode_cassette')
    if request.form.get('user_id') is not None:
        User_id = request.form.get('user_id')
    if request.form.get('sts_cassette') is not None:
        Sts_Cassette = request.form.get('sts_cassette')
    if request.form.get('user_svr') is not None:
        User_svr = request.form.get('user_svr')
    if request.form.get('type_cassette') is not None:
        Type_Cassette = request.form.get('type_cassette')
    if request.form.get('sts_isi') is not None:
        sts_isi = request.form.get('sts_isi')
    if request.form.get('emisi') is not None:
        Emisi = request.form.get('emisi')
    if request.form.get('kualitas') is not None:
        Kualitas = request.form.get('kualitas')

    params = {
         '_Tanggal': Tanggal,
        '_Bank': Bank,
        '_PJPUR': PJPUR,
        '_Due_date': Due_date,
        '_Referenc_Master': Referenc_Master,
        '_State_ID': State_ID,
        '_CASHP_ID': CASHP_ID,
        '_Nominal': Nominal,
        '_Lembar': Lembar,
        '_Denom_id': Denom_id,
        '_Kode_Cassette': Kode_Cassette,
        '_User_id': User_id,
        '_Sts_Cassette': Sts_Cassette,
        '_User_svr': User_svr,
        '_Type_Cassette': Type_Cassette,
        '_sts_isi': sts_isi,
        '_Emisi': Emisi,
        '_Kualitas': Kualitas,
    }
    query = """update tbl_isi_atm_c set
        Tanggal =%(_Tanggal)s,
        Bank =%(_Bank)s,
        PJPUR =%(_PJPUR)s,
        Due_date =%(_Due_date)s,
        Referenc_Master =%(_Referenc_Master)s,
        State_ID =%(_State_ID)s,
        CASHP_ID =%(_CASHP_ID)s,
        Nominal =%(_Nominal)s,
        Lembar =%(_Lembar)s,
        Denom_id =%(_Denom_id)s,
        Kode_Cassette =%(_Kode_Cassette)s,
        User_id =%(_User_id)s,
        Sts_Cassette =%(_Sts_Cassette)s,
        User_svr =%(_User_svr)s,
        Type_Cassette =%(_Type_Cassette)s,
        sts_isi =%(_sts_isi)s,
        Emisi =%(_Emisi)s,
        Kualitas =%(_Kualitas)s
        
        
    
        WHERE CASHP_ID = %(_CASHP_ID)s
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
# 5. /api/v1/com/order_atm/delete
# ============================================================================


@api_order_atm.route("/api/v1/com/order_atm/delete", methods=["POST"])
def apiOrderAtmDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    CASHP_ID = ""
    if request.form.get('cashp_id') is not None:
        CASHP_ID = request.form.get('cashp_id')
    params = {
        'CASHP_ID': CASHP_ID
    }
    query = """
        Delete FROM tbl_isi_atm_c where CASHP_ID = %(CASHP_ID)s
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
