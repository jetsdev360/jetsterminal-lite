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
api_tarik_uang_tunai = Blueprint(
    'tarik_uang_tunai', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/tarik_uang_tunai/list
# ============================================================================


@api_tarik_uang_tunai.route("/api/v1/com/tarik_uang_tunai/list", methods=["GET"])
def apiTarikUangTunai():

    query = getTarikUangTunai()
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
                'order_date':str(row['Order_Date']),
                'due_date':str(row['Due_Date']),
                'ref_order':str(row['Ref_Order']),
                'kode_mata_uang':str(row['Kode_Mata_Uang']),
                'kocab_pooling':str(row['Kocab_Pooling']),
                'nama_cab_pooling':str(row['Nama_Cab_Pooling']),
                'kode_cabang':str(row['Kode_Cabang']),
                'nama_cabang':str(row['Nama_Cabang']),
                'denom':str(row['Denom']),
                'type':str(row['Type']),
                'lembar':str(row['Lembar']),
                'nominal':str(row['Nominal']),
                'kualitas':str(row['Kualitas']),
                'total_order':str(row['Total_Order']),
                'status_tarik':str(row['Status_Tarik']),
                'userid':str(row['UserId']),
                'status':str(row['Status']),
                'status_order':str(row['Status_Order']),
                'pc_approved':str(row['PC_Approved']),
                'kode_rcc':str(row['Kode_Rcc']),
                'kode_depo':str(row['Kode_Depo']),
                'cut_off_time':str(row['Cut_Off_Time']),
                'cit_by':str(row['CIT_BY']),
                'depot_id':str(row['Depot_ID']),
                'pjpur':str(row['Pjpur']),
                'atas_beban':str(row['Atas_Beban']),


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/tarik_uang_tunai/detail
# ============================================================================


@api_tarik_uang_tunai.route("/api/v1/com/tarik_uang_tunai/detail", methods=["POST"])
def apiTarikUangTunaiDetail():
    Kode_Cabang = ""
    Ref_Order = ""
    Depot_ID = ""
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('depot_id') is not None:
        Depot_ID = request.form.get('depot_id')
    params = {
        '_Kode_Cabang': Kode_Cabang,
        '_Ref_Order': Ref_Order,
        '_Depot_ID': Depot_ID
    }
    where = " WHERE Kode_Cabang = %(_Kode_Cabang)s and Ref_Order = %(_Ref_Order)s and Depot_ID = %(_Depot_ID)s"
    query = getTarikUangTunai(where)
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
                'order_date':str(row['Order_Date']),
                'due_date':str(row['Due_Date']),
                'ref_order':str(row['Ref_Order']),
                'kode_mata_uang':str(row['Kode_Mata_Uang']),
                'kocab_pooling':str(row['Kocab_Pooling']),
                'nama_cab_pooling':str(row['Nama_Cab_Pooling']),
                'kode_cabang':str(row['Kode_Cabang']),
                'nama_cabang':str(row['Nama_Cabang']),
                'denom':str(row['Denom']),
                'type':str(row['Type']),
                'lembar':str(row['Lembar']),
                'nominal':str(row['Nominal']),
                'kualitas':str(row['Kualitas']),
                'total_order':str(row['Total_Order']),
                'status_tarik':str(row['Status_Tarik']),
                'userid':str(row['UserId']),
                'status':str(row['Status']),
                'status_order':str(row['Status_Order']),
                'pc_approved':str(row['PC_Approved']),
                'kode_rcc':str(row['Kode_Rcc']),
                'kode_depo':str(row['Kode_Depo']),
                'cut_off_time':str(row['Cut_Off_Time']),
                'cit_by':str(row['CIT_BY']),
                'depot_id':str(row['Depot_ID']),
                'pjpur':str(row['Pjpur']),
                'atas_beban':str(row['Atas_Beban']),


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/tarik_uang_tunai/delete
# ============================================================================


@api_tarik_uang_tunai.route("/api/v1/com/tarik_uang_tunai/delete", methods=["POST"])
def apiTarikUangTunaiDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kode_Cabang = ""
    Ref_Order = ""
    Depot_ID = ""
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('depot_id') is not None:
        Depot_ID = request.form.get('depot_id')
    params = {
        '_Kode_Cabang': Kode_Cabang,
        '_Ref_Order': Ref_Order,
        '_Depot_ID': Depot_ID
    }
    where = " WHERE Kode_Cabang = %(_Kode_Cabang)s and Ref_Order = %(_Ref_Order)s and Depot_ID = %(_Depot_ID)s"
    query = """
        Delete FROM tbl_br_tarik_uang_tunai 
    """+ where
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
# 4. /api/v1/com/tarik_uang_tunai/insert
# ============================================================================


@api_tarik_uang_tunai.route("/api/v1/com/tarik_uang_tunai/insert", methods=["POST"])
def apiTarikUangTunaiInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Order_Date=""
    Due_Date=""
    Ref_Order=""
    Kode_Mata_Uang=""
    Kocab_Pooling=""
    Nama_Cab_Pooling=""
    Kode_Cabang=""
    Nama_Cabang=""
    Denom=""
    Type=""
    Lembar=""
    Nominal=""
    Kualitas=""
    Total_Order=""
    Status_Tarik=""
    UserId=""
    Status=""
    Status_Order=""
    PC_Approved=""
    Kode_Rcc=""
    Kode_Depo=""
    Cut_Off_Time=""
    CIT_BY=""
    Depot_ID=""
    Pjpur=""
    Atas_Beban=""


    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_Date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('kode_mata_uang') is not None:
        Kode_Mata_Uang = request.form.get('kode_mata_uang')
    if request.form.get('kocab_pooling') is not None:
        Kocab_Pooling = request.form.get('kocab_pooling')
    if request.form.get('nama_cab_pooling') is not None:
        Nama_Cab_Pooling = request.form.get('nama_cab_pooling')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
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
    if request.form.get('status_tarik') is not None:
        Status_Tarik = request.form.get('status_tarik')
    if request.form.get('userid') is not None:
        UserId = request.form.get('userid')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('pc_approved') is not None:
        PC_Approved = request.form.get('pc_approved')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('cut_off_time') is not None:
        Cut_Off_Time = request.form.get('cut_off_time')
    if request.form.get('cit_by') is not None:
        CIT_BY = request.form.get('cit_by')
    if request.form.get('depot_id') is not None:
        Depot_ID = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('atas_beban') is not None:
        Atas_Beban = request.form.get('atas_beban')




    params = {
        '_Order_Date':Order_Date,
        '_Due_Date':Due_Date,
        '_Ref_Order':Ref_Order,
        '_Kode_Mata_Uang':Kode_Mata_Uang,
        '_Kocab_Pooling':Kocab_Pooling,
        '_Nama_Cab_Pooling':Nama_Cab_Pooling,
        '_Kode_Cabang':Kode_Cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_Denom':Denom,
        '_Type':Type,
        '_Lembar':Lembar,
        '_Nominal':Nominal,
        '_Kualitas':Kualitas,
        '_Total_Order':Total_Order,
        '_Status_Tarik':Status_Tarik,
        '_UserId':UserId,
        '_Status':Status,
        '_Status_Order':Status_Order,
        '_PC_Approved':PC_Approved,
        '_Kode_Rcc':Kode_Rcc,
        '_Kode_Depo':Kode_Depo,
        '_Cut_Off_Time':Cut_Off_Time,
        '_CIT_BY':CIT_BY,
        '_Depot_ID':Depot_ID,
        '_Pjpur':Pjpur,
        '_Atas_Beban':Atas_Beban

    }
    print(params)
    query = """insert into tbl_br_tarik_uang_tunai (
        Order_Date,
        Due_Date,
        Ref_Order,
        Kode_Mata_Uang,
        Kocab_Pooling,
        Nama_Cab_Pooling,
        Kode_Cabang,
        Nama_Cabang,
        Denom,
        Type,
        Lembar,
        Nominal,
        Kualitas,
        Total_Order,
        Status_Tarik,
        UserId,
        Status,
        Status_Order,
        PC_Approved,
        Kode_Rcc,
        Kode_Depo,
        Cut_Off_Time,
        CIT_BY,
        Depot_ID,
        Pjpur,
        Atas_Beban
        )
        values (
        %(_Order_Date)s,
        %(_Due_Date)s,
        %(_Ref_Order)s,
        %(_Kode_Mata_Uang)s,
        %(_Kocab_Pooling)s,
        %(_Nama_Cab_Pooling)s,
        %(_Kode_Cabang)s,
        %(_Nama_Cabang)s,
        %(_Denom)s,
        %(_Type)s,
        %(_Lembar)s,
        %(_Nominal)s,
        %(_Kualitas)s,
        %(_Total_Order)s,
        %(_Status_Tarik)s,
        %(_UserId)s,
        %(_Status)s,
        %(_Status_Order)s,
        %(_PC_Approved)s,
        %(_Kode_Rcc)s,
        %(_Kode_Depo)s,
        %(_Cut_Off_Time)s,
        %(_CIT_BY)s,
        %(_)s,
        %(_Pjpur)s,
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
# 5. /api/v1/com/tarik_uang_tunai/update
# ============================================================================


@api_tarik_uang_tunai.route("/api/v1/com/tarik_uang_tunai/update", methods=["POST"])
def apiTarikUangTunaiUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Order_Date=""
    Due_Date=""
    Ref_Order=""
    Kode_Mata_Uang=""
    Kocab_Pooling=""
    Nama_Cab_Pooling=""
    Kode_Cabang=""
    Nama_Cabang=""
    Denom=""
    Type=""
    Lembar=""
    Nominal=""
    Kualitas=""
    Total_Order=""
    Status_Tarik=""
    UserId=""
    Status=""
    Status_Order=""
    PC_Approved=""
    Kode_Rcc=""
    Kode_Depo=""
    Cut_Off_Time=""
    CIT_BY=""
    Depot_ID=""
    Pjpur=""
    Atas_Beban=""


    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_Date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('kode_mata_uang') is not None:
        Kode_Mata_Uang = request.form.get('kode_mata_uang')
    if request.form.get('kocab_pooling') is not None:
        Kocab_Pooling = request.form.get('kocab_pooling')
    if request.form.get('nama_cab_pooling') is not None:
        Nama_Cab_Pooling = request.form.get('nama_cab_pooling')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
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
    if request.form.get('status_tarik') is not None:
        Status_Tarik = request.form.get('status_tarik')
    if request.form.get('userid') is not None:
        UserId = request.form.get('userid')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('pc_approved') is not None:
        PC_Approved = request.form.get('pc_approved')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('cut_off_time') is not None:
        Cut_Off_Time = request.form.get('cut_off_time')
    if request.form.get('cit_by') is not None:
        CIT_BY = request.form.get('cit_by')
    if request.form.get('depot_id') is not None:
        Depot_ID = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('atas_beban') is not None:
        Atas_Beban = request.form.get('atas_beban')




    params = {
        '_Order_Date':Order_Date,
        '_Due_Date':Due_Date,
        '_Ref_Order':Ref_Order,
        '_Kode_Mata_Uang':Kode_Mata_Uang,
        '_Kocab_Pooling':Kocab_Pooling,
        '_Nama_Cab_Pooling':Nama_Cab_Pooling,
        '_Kode_Cabang':Kode_Cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_Denom':Denom,
        '_Type':Type,
        '_Lembar':Lembar,
        '_Nominal':Nominal,
        '_Kualitas':Kualitas,
        '_Total_Order':Total_Order,
        '_Status_Tarik':Status_Tarik,
        '_UserId':UserId,
        '_Status':Status,
        '_Status_Order':Status_Order,
        '_PC_Approved':PC_Approved,
        '_Kode_Rcc':Kode_Rcc,
        '_Kode_Depo':Kode_Depo,
        '_Cut_Off_Time':Cut_Off_Time,
        '_CIT_BY':CIT_BY,
        '_Depot_ID':Depot_ID,
        '_Pjpur':Pjpur,
        '_Atas_Beban':Atas_Beban

    }
    query = """UPDATE tbl_br_tarik_uang_tunai SET
        Order_Date=%(_Order_Date)s,
        Due_Date=%(_Due_Date)s,
        Ref_Order=%(_Ref_Order)s,
        Kode_Mata_Uang=%(_Kode_Mata_Uang)s,
        Kocab_Pooling=%(_Kocab_Pooling)s,
        Nama_Cab_Pooling=%(_Nama_Cab_Pooling)s,
        Kode_Cabang=%(_Kode_Cabang)s,
        Nama_Cabang=%(_Nama_Cabang)s,
        Denom=%(_Denom)s,
        Type=%(_Type)s,
        Lembar=%(_Lembar)s,
        Nominal=%(_Nominal)s,
        Kualitas=%(_Kualitas)s,
        Total_Order=%(_Total_Order)s,
        Status_Tarik=%(_Status_Tarik)s,
        UserId=%(_UserId)s,
        Status=%(_Status)s,
        Status_Order=%(_Status_Order)s,
        PC_Approved=%(_PC_Approved)s,
        Kode_Rcc=%(_Kode_Rcc)s,
        Kode_Depo=%(_Kode_Depo)s,
        Cut_Off_Time=%(_Cut_Off_Time)s,
        CIT_BY=%(_CIT_BY)s,
        Depot_ID=%(_Depot_ID)s,
        Pjpur=%(_Pjpur)s,
        Atas_Beban=%(_Atas_Beban)s
        WHERE Kode_Cabang = %(_Kode_Cabang)s and Ref_Order = %(_Ref_Order)s and Depot_ID = %(_Depot_ID)s"""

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
# 6. /api/v1/com/tarik_uang_tunai/done
# ============================================================================

@api_tarik_uang_tunai.route("/api/v1/com/tarik_uang_tunai/done", methods=["POST"])
def apiTarikUangTunaiDone():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kode_Cabang = ""
    Ref_Order = ""
    Status=""
    Status_Order=""
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')

    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    params = {
        '_Kode_Cabang': Kode_Cabang,
        '_Ref_Order': Ref_Order,
        '_Status':Status,
        '_Status_Order':Status_Order
    }
    query = """
        UPDATE tbl_br_tarik_uang_tunai SET 
        Status=%(_Status)s,
        Status_Order=%(_Status_Order)s
        WHERE Kode_Cabang = %(_Kode_Cabang)s and Ref_Order = %(_Ref_Order)s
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