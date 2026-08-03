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
from model.model_jets_vault import *
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_br_kas_keluar_pool = Blueprint(
    'kas_keluar_pool', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/kas_keluar_pool/list
# ============================================================================


@api_br_kas_keluar_pool.route("/api/v1/com/kas_keluar_pool/list", methods=["GET"])
def apiKasKeluarPool():

    query = getKasKeluarPool()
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
                'order_date': str(row['Order_Date']),
                'ref_order': str(row['Ref_Order']),
                'kode_cabang_asal': str(row['Kode_Cabang_Asal']),
                'nama_cabang_asal': str(row['Nama_Cabang_Asal']),
                'kode_cabang_pooling': str(row['Kode_Cabang_Pooling']),
                'nama_cabang_pooling': str(row['Nama_Cabang_Pooling']),
                'cit_by': str(row['CIT_BY']),
                'depot_id': str(row['Depot_ID']),
                'pjpur': str(row['Pjpur']),
                'denom': str(row['Denom']),
                'currency': str(row['Currency']),
                'type': str(row['Type']),
                'lembar': str(row['Lembar']),
                'nominal': str(row['Nominal']),
                'kualitas': str(row['Kualitas']),
                'total_order': str(row['Total_Order']),
                'userid': str(row['UserId']),
                'bank_approved': str(row['Bank_Approved']),
                'status': str(row['Status']),
                'status_order': str(row['Status_Order']),
                'kode_rcc': str(row['Kode_Rcc']),
                'kode_depo': str(row['Kode_Depo']),
                'atas_beban': str(row['Atas_Beban'])
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/kas_keluar_pool/detail
# ============================================================================


@api_br_kas_keluar_pool.route("/api/v1/com/kas_keluar_pool/detail", methods=["POST"])
def apiKasKeluarPoolDetail():
    Depot_ID = ""
    Ref_Order = ""
    if request.form.get('cashp_id') is not None:
        Depot_ID = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    params = {
        '_Depot_ID': Depot_ID,
        '_Ref_Order': Ref_Order
    }
    where = " WHERE Depot_ID = %(_Depot_ID)s and Ref_Order = %(_Ref_Order)s"
    query = getKasKeluarPool(where)
    # print(query)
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
                'order_date': str(row['Order_Date']),
                'ref_order': str(row['Ref_Order']),
                'kode_cabang_asal': str(row['Kode_Cabang_Asal']),
                'nama_cabang_asal': str(row['Nama_Cabang_Asal']),
                'kode_cabang_pooling': str(row['Kode_Cabang_Pooling']),
                'nama_cabang_pooling': str(row['Nama_Cabang_Pooling']),
                'cit_by': str(row['CIT_BY']),
                'depot_id': str(row['Depot_ID']),
                'pjpur': str(row['Pjpur']),
                'denom': str(row['Denom']),
                'currency': str(row['Currency']),
                'type': str(row['Type']),
                'lembar': str(row['Lembar']),
                'nominal': str(row['Nominal']),
                'kualitas': str(row['Kualitas']),
                'total_order': str(row['Total_Order']),
                'userid': str(row['UserId']),
                'bank_approved': str(row['Bank_Approved']),
                'status': str(row['Status']),
                'status_order': str(row['Status_Order']),
                'kode_rcc': str(row['Kode_Rcc']),
                'kode_depo': str(row['Kode_Depo']),
                'atas_beban': str(row['Atas_Beban'])
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/kas_keluar_pool/delete
# ============================================================================


@api_br_kas_keluar_pool.route("/api/v1/com/kas_keluar_pool/delete", methods=["POST"])
def apiKasKeluarPoolDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot_ID = ""
    Ref_Order = ""
    if request.form.get('cashp_id') is not None:
        Depot_ID = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    params = {
        '_Depot_ID': Depot_ID,
        '_Ref_Order': Ref_Order
    }
    where = " WHERE Depot_ID = %(_Depot_ID)s and Ref_Order = %(_Ref_Order)s"
    query = """
        Delete FROM tbl_br_kas_keluar_pool 
    """ + where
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
# 4. /api/v1/com/kas_keluar_pool/insert
# ============================================================================


@api_br_kas_keluar_pool.route("/api/v1/com/kas_keluar_pool/insert", methods=["POST"])
def apiKasKeluarPoolInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Order_Date=""
    Ref_Order=""
    Kode_Cabang_Asal=""
    Nama_Cabang_Asal=""
    Kode_Cabang_Pooling=""
    Nama_Cabang_Pooling=""
    CIT_BY=""
    Depot_ID=""
    Pjpur=""
    Denom=""
    Currency=""
    Type=""
    Lembar=""
    Nominal=""
    Kualitas=""
    Total_Order=""
    UserId=""
    Bank_Approved=""
    Status=""
    Status_Order=""
    Kode_Rcc=""
    Kode_Depo=""
    Atas_Beban=""


    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('kode_cabang_asal') is not None:
        Kode_Cabang_Asal = request.form.get('kode_cabang_asal')
    if request.form.get('nama_cabang_asal') is not None:
        Nama_Cabang_Asal = request.form.get('nama_cabang_asal')
    if request.form.get('kode_cabang_pooling') is not None:
        Kode_Cabang_Pooling = request.form.get('kode_cabang_pooling')
    if request.form.get('nama_cabang_pooling') is not None:
        Nama_Cabang_Pooling = request.form.get('nama_cabang_pooling')
    if request.form.get('cit_by') is not None:
        CIT_BY = request.form.get('cit_by')
    if request.form.get('depot_id') is not None:
        Depot_ID = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('currency') is not None:
        Currency = request.form.get('currency')
    if request.form.get('type') is not None:
        Type = request.form.get('type')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')
    if request.form.get('kualitas') is not None:
        Kualitas = request.form.get('kualitas')
    if request.form.get('total_order') is not None:
        Total_Order = request.form.get('total_order')
    if request.form.get('userid') is not None:
        UserId = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('atas_beban') is not None:
        Atas_Beban = request.form.get('atas_beban')

    params = {
        '_Order_Date':Order_Date,
        '_Ref_Order':Ref_Order,
        '_Kode_Cabang_Asal':Kode_Cabang_Asal,
        '_Nama_Cabang_Asal':Nama_Cabang_Asal,
        '_Kode_Cabang_Pooling':Kode_Cabang_Pooling,
        '_Nama_Cabang_Pooling':Nama_Cabang_Pooling,
        '_CIT_BY':CIT_BY,
        '_Depot_ID':Depot_ID,
        '_Pjpur':Pjpur,
        '_Denom':Denom,
        '_Currency':Currency,
        '_Type':Type,
        '_Lembar':Lembar,
        '_Nominal':Nominal,
        '_Kualitas':Kualitas,
        '_Total_Order':Total_Order,
        '_UserId':UserId,
        '_Bank_Approved':Bank_Approved,
        '_Status':Status,
        '_Status_Order':Status_Order,
        '_Kode_Rcc':Kode_Rcc,
        '_Kode_Depo':Kode_Depo,
        '_Atas_Beban':Atas_Beban
    }
    query = """insert into tbl_br_kas_keluar_pool (
        Order_Date,
        Ref_Order,
        Kode_Cabang_Asal,
        Nama_Cabang_Asal,
        Kode_Cabang_Pooling,
        Nama_Cabang_Pooling,
        CIT_BY,
        Depot_ID,
        Pjpur,
        Denom,
        Currency,
        Type,
        Lembar,
        Nominal,
        Kualitas,
        Total_Order,
        UserId,
        Bank_Approved,
        Status,
        Status_Order,
        Kode_Rcc,
        Kode_Depo,
        Atas_Beban
        )
        values (
        %(_Order_Date)s,
        %(_Ref_Order)s,
        %(_Kode_Cabang_Asal)s,
        %(_Nama_Cabang_Asal)s,
        %(_Kode_Cabang_Pooling)s,
        %(_Nama_Cabang_Pooling)s,
        %(_CIT_BY)s,
        %(_Depot_ID)s,
        %(_Pjpur)s,
        %(_Denom)s,
        %(_Currency)s,
        %(_Type)s,
        %(_Lembar)s,
        %(_Nominal)s,
        %(_Kualitas)s,
        %(_Total_Order)s,
        %(_UserId)s,
        %(_Bank_Approved)s,
        %(_Status)s,
        %(_Status_Order)s,
        %(_Kode_Rcc)s,
        %(_Kode_Depo)s,
        %(_Atas_Beban)s
            )"""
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
# 5. /api/v1/com/kas_keluar_pool/update
# ============================================================================


@api_br_kas_keluar_pool.route("/api/v1/com/kas_keluar_pool/update", methods=["POST"])
def apiKasKeluarPoolUpdate():
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Order_Date=""
    Ref_Order=""
    Kode_Cabang_Asal=""
    Nama_Cabang_Asal=""
    Kode_Cabang_Pooling=""
    Nama_Cabang_Pooling=""
    CIT_BY=""
    Depot_ID=""
    Pjpur=""
    Denom=""
    Currency=""
    Type=""
    Lembar=""
    Nominal=""
    Kualitas=""
    Total_Order=""
    UserId=""
    Bank_Approved=""
    Status=""
    Status_Order=""
    Kode_Rcc=""
    Kode_Depo=""
    Atas_Beban=""


    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('kode_cabang_asal') is not None:
        Kode_Cabang_Asal = request.form.get('kode_cabang_asal')
    if request.form.get('nama_cabang_asal') is not None:
        Nama_Cabang_Asal = request.form.get('nama_cabang_asal')
    if request.form.get('kode_cabang_pooling') is not None:
        Kode_Cabang_Pooling = request.form.get('kode_cabang_pooling')
    if request.form.get('nama_cabang_pooling') is not None:
        Nama_Cabang_Pooling = request.form.get('nama_cabang_pooling')
    if request.form.get('cit_by') is not None:
        CIT_BY = request.form.get('cit_by')
    if request.form.get('depot_id') is not None:
        Depot_ID = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('currency') is not None:
        Currency = request.form.get('currency')
    if request.form.get('type') is not None:
        Type = request.form.get('type')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')
    if request.form.get('kualitas') is not None:
        Kualitas = request.form.get('kualitas')
    if request.form.get('total_order') is not None:
        Total_Order = request.form.get('total_order')
    if request.form.get('userid') is not None:
        UserId = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('atas_beban') is not None:
        Atas_Beban = request.form.get('atas_beban')


    params = {
        '_Order_Date':Order_Date,
        '_Ref_Order':Ref_Order,
        '_Kode_Cabang_Asal':Kode_Cabang_Asal,
        '_Nama_Cabang_Asal':Nama_Cabang_Asal,
        '_Kode_Cabang_Pooling':Kode_Cabang_Pooling,
        '_Nama_Cabang_Pooling':Nama_Cabang_Pooling,
        '_CIT_BY':CIT_BY,
        '_Depot_ID':Depot_ID,
        '_Pjpur':Pjpur,
        '_Denom':Denom,
        '_Currency':Currency,
        '_Type':Type,
        '_Lembar':Lembar,
        '_Nominal':Nominal,
        '_Kualitas':Kualitas,
        '_Total_Order':Total_Order,
        '_UserId':UserId,
        '_Bank_Approved':Bank_Approved,
        '_Status':Status,
        '_Status_Order':Status_Order,
        '_Kode_Rcc':Kode_Rcc,
        '_Kode_Depo':Kode_Depo,
        '_Atas_Beban':Atas_Beban
    }
    
    where = " WHERE Depot_ID = %(_Depot_ID)s and Ref_Order = %(_Ref_Order)s"
    query = """UPDATE tbl_br_kas_keluar_pool SET
        Order_Date=%(_Order_Date)s,
        Ref_Order=%(_Ref_Order)s,
        Kode_Cabang_Asal=%(_Kode_Cabang_Asal)s,
        Nama_Cabang_Asal=%(_Nama_Cabang_Asal)s,
        Kode_Cabang_Pooling=%(_Kode_Cabang_Pooling)s,
        Nama_Cabang_Pooling=%(_Nama_Cabang_Pooling)s,
        CIT_BY=%(_CIT_BY)s,
        Depot_ID=%(_Depot_ID)s,
        Pjpur=%(_Pjpur)s,
        Denom=%(_Denom)s,
        Currency=%(_Currency)s,
        Type=%(_Type)s,
        Lembar=%(_Lembar)s,
        Nominal=%(_Nominal)s,
        Kualitas=%(_Kualitas)s,
        Total_Order=%(_Total_Order)s,
        UserId=%(_UserId)s,
        Bank_Approved=%(_Bank_Approved)s,
        Status=%(_Status)s,
        Status_Order=%(_Status_Order)s,
        Kode_Rcc=%(_Kode_Rcc)s,
        Kode_Depo=%(_Kode_Depo)s,
        Atas_Beban=%(_Atas_Beban)s
 """+where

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