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
api_head_to_teller = Blueprint(
    'head_to_teller', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/head_to_teller/list
# ============================================================================


@api_head_to_teller.route("/api/v1/com/head_to_teller/list", methods=["GET"])
def apiHeadtoTeller():

    query = getHeadtoTeller()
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
                'tanggal':str(row['Tanggal']),
                'ref_order':str(row['Ref_Order']),
                'kode_cabang':str(row['Kode_Cabang']),
                'nama_cabang':str(row['Nama_Cabang']),
                'nama_head_teller':str(row['Nama_Head_Teller']),
                'nama_teller':str(row['Nama_Teller']),
                'currency':str(row['Currency']),
                'denom':str(row['Denom']),
                'type':str(row['Type']),
                'lembar':str(row['Lembar']),
                'nominal':str(row['Nominal']),
                'kualitas':str(row['Kualitas']),
                'userid':str(row['Userid']),
                'status':str(row['Status']),
                'status_order':str(row['Status_Order']),
                'bank_approved':str(row['Bank_Approved']),

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/head_to_teller/detail
# ============================================================================


@api_head_to_teller.route("/api/v1/com/head_to_teller/detail", methods=["POST"])
def apiHeadtoTellerDetail():
    Kode_Cabang = ""
    Ref_Order = ""
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    params = {
        '_Kode_Cabang': Kode_Cabang,
        '_Ref_Order': Ref_Order
    }
    where = " WHERE Kode_Cabang = %(_Kode_Cabang)s and Ref_Order = %(_Ref_Order)s"
    query = getHeadtoTeller(where)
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
                'tanggal':str(row['Tanggal']),
                'ref_order':str(row['Ref_Order']),
                'kode_cabang':str(row['Kode_Cabang']),
                'nama_cabang':str(row['Nama_Cabang']),
                'nama_head_teller':str(row['Nama_Head_Teller']),
                'nama_teller':str(row['Nama_Teller']),
                'currency':str(row['Currency']),
                'denom':str(row['Denom']),
                'type':str(row['Type']),
                'lembar':str(row['Lembar']),
                'nominal':str(row['Nominal']),
                'kualitas':str(row['Kualitas']),
                'userid':str(row['Userid']),
                'status':str(row['Status']),
                'status_order':str(row['Status_Order']),
                'bank_approved':str(row['Bank_Approved']),

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/head_to_teller/delete
# ============================================================================


@api_head_to_teller.route("/api/v1/com/head_to_teller/delete", methods=["POST"])
def apiHeadtoTellerDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kode_Cabang = ""
    Ref_Order = ""
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    params = {
        '_Kode_Cabang': Kode_Cabang,
        '_Ref_Order': Ref_Order
    }
    query = """
        Delete FROM tbl_br_ht2t WHERE Kode_Cabang = %(_Kode_Cabang)s and Ref_Order = %(_Ref_Order)s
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
# 4. /api/v1/com/head_to_teller/insert
# ============================================================================


@api_head_to_teller.route("/api/v1/com/head_to_teller/insert", methods=["POST"])
def apiHeadtoTellerInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal=""
    Ref_Order=""
    Kode_Cabang=""
    Nama_Cabang=""
    Nama_Head_Teller=""
    Nama_Teller=""
    Currency=""
    Denom=""
    Type=""
    Lembar=""
    Nominal=""
    Kualitas=""
    Userid=""
    Status=""
    Status_Order=""
    Bank_Approved=""

    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('nama_head_teller') is not None:
        Nama_Head_Teller = request.form.get('nama_head_teller')
    if request.form.get('nama_teller') is not None:
        Nama_Teller = request.form.get('nama_teller')
    if request.form.get('currency') is not None:
        Currency = request.form.get('currency')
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
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')



    params = {
        '_Tanggal':Tanggal,
        '_Ref_Order':Ref_Order,
        '_Kode_Cabang':Kode_Cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_Nama_Head_Teller':Nama_Head_Teller,
        '_Nama_Teller':Nama_Teller,
        '_Currency':Currency,
        '_Denom':Denom,
        '_Type':Type,
        '_Lembar':Lembar,
        '_Nominal':Nominal,
        '_Kualitas':Kualitas,
        '_Userid':Userid,
        '_Status':Status,
        '_Status_Order':Status_Order,
        '_Bank_Approved':Bank_Approved
    }
    print(params)
    query = """insert into tbl_br_ht2t (
        Tanggal,
        Ref_Order,
        Kode_Cabang,
        Nama_Cabang,
        Nama_Head_Teller,
        Nama_Teller,
        Currency,
        Denom,
        Type,
        Lembar,
        Nominal,
        Kualitas,
        Userid,
        Status,
        Status_Order,
        Bank_Approved
        )
        values (
        %(_Tanggal)s,
        %(_Ref_Order)s,
        %(_Kode_Cabang)s,
        %(_Nama_Cabang)s,
        %(_Nama_Head_Teller)s,
        %(_Nama_Teller)s,
        %(_Currency)s,
        %(_Denom)s,
        %(_Type)s,
        %(_Lembar)s,
        %(_Nominal)s,
        %(_Kualitas)s,
        %(_Userid)s,
        %(_Status)s,
        %(_Status_Order)s,
        %(_Bank_Approved)s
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
# 5. /api/v1/com/head_to_teller/update
# ============================================================================


@api_head_to_teller.route("/api/v1/com/head_to_teller/update", methods=["POST"])
def apiHeadtoTellerUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal=""
    Ref_Order=""
    Kode_Cabang=""
    Nama_Cabang=""
    Nama_Head_Teller=""
    Nama_Teller=""
    Currency=""
    Denom=""
    Type=""
    Lembar=""
    Nominal=""
    Kualitas=""
    Userid=""
    Status=""
    Status_Order=""
    Bank_Approved=""

    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('nama_head_teller') is not None:
        Nama_Head_Teller = request.form.get('nama_head_teller')
    if request.form.get('nama_teller') is not None:
        Nama_Teller = request.form.get('nama_teller')
    if request.form.get('currency') is not None:
        Currency = request.form.get('currency')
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
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')



    params = {
        '_Tanggal':Tanggal,
        '_Ref_Order':Ref_Order,
        '_Kode_Cabang':Kode_Cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_Nama_Head_Teller':Nama_Head_Teller,
        '_Nama_Teller':Nama_Teller,
        '_Currency':Currency,
        '_Denom':Denom,
        '_Type':Type,
        '_Lembar':Lembar,
        '_Nominal':Nominal,
        '_Kualitas':Kualitas,
        '_Userid':Userid,
        '_Status':Status,
        '_Status_Order':Status_Order,
        '_Bank_Approved':Bank_Approved
    }
    query = """UPDATE tbl_br_ht2t SET
        Tanggal=%(_Tanggal)s,
        Ref_Order=%(_Ref_Order)s,
        Kode_Cabang=%(_Kode_Cabang)s,
        Nama_Cabang=%(_Nama_Cabang)s,
        Nama_Head_Teller=%(_Nama_Head_Teller)s,
        Nama_Teller=%(_Nama_Teller)s,
        Currency=%(_Currency)s,
        Denom=%(_Denom)s,
        Type=%(_Type)s,
        Lembar=%(_Lembar)s,
        Nominal=%(_Nominal)s,
        Kualitas=%(_Kualitas)s,
        Userid=%(_Userid)s,
        Status=%(_Status)s,
        Status_Order=%(_Status_Order)s,
        Bank_Approved=%(_Bank_Approved)s
        WHERE Kode_Cabang = %(_Kode_Cabang)s and Ref_Order = %(_Ref_Order)s"""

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
# 6. /api/v1/com/head_to_teller/done
# ============================================================================

@api_head_to_teller.route("/api/v1/com/head_to_teller/done", methods=["POST"])
def apiHeadtoTellerDone():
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
        UPDATE tbl_br_ht2t SET 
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