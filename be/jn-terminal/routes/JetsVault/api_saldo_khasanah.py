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
api_saldo_khasanah = Blueprint(
    'saldo_khasanah', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/saldo_khasanah/list
# ============================================================================


@api_saldo_khasanah.route("/api/v1/com/saldo_khasanah/list", methods=["GET"])
def apiSaldoKhasanah():

    query = getSaldoKhasanah()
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
                'denom':str(row['DENOM']),
                'type':str(row['TYPE']),
                'good':str(row['GOOD']),
                'pcs_g':str(row['PCS_G']),
                'medium':str(row['MEDIUM']),
                'pcs_m':str(row['PCS_M']),
                'bad':str(row['BAD']),
                'pcs_b':str(row['PCS_B']),
                'dept1_id':str(row['DEPT1_ID']),
                'crncy_id':str(row['CRNCY_ID']),
                'vault_id':str(row['VAULT_ID']),
                'tanggal':str(row['TANGGAL']),
                'kd_regional':str(row['KD_REGIONAL']),
                'kd_kancako':str(row['KD_KANCAKO']),



            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/saldo_khasanah/detail
# ============================================================================


@api_saldo_khasanah.route("/api/v1/com/saldo_khasanah/detail", methods=["POST"])
def apiSaldoKhasanahDetail():
    DEPT1_ID = ""
    VAULT_ID = ""
    if request.form.get('dept1_id') is not None:
        DEPT1_ID = request.form.get('dept1_id')
    if request.form.get('vault_id') is not None:
        VAULT_ID = request.form.get('vault_id')
    params = {
        '_DEPT1_ID': DEPT1_ID,
        '_VAULT_ID': VAULT_ID
    }
    where = " WHERE DEPT1_ID = %(_DEPT1_ID)s and VAULT_ID = %(_VAULT_ID)s"
    query = getSaldoKhasanah(where)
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
                'denom':str(row['DENOM']),
                'type':str(row['TYPE']),
                'good':str(row['GOOD']),
                'pcs_g':str(row['PCS_G']),
                'medium':str(row['MEDIUM']),
                'pcs_m':str(row['PCS_M']),
                'bad':str(row['BAD']),
                'pcs_b':str(row['PCS_B']),
                'dept1_id':str(row['DEPT1_ID']),
                'crncy_id':str(row['CRNCY_ID']),
                'vault_id':str(row['VAULT_ID']),
                'tanggal':str(row['TANGGAL']),
                'kd_regional':str(row['KD_REGIONAL']),
                'kd_kancako':str(row['KD_KANCAKO']),



            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/saldo_khasanah/insert
# ============================================================================


@api_saldo_khasanah.route("/api/v1/com/saldo_khasanah/insert", methods=["POST"])
def apiSaldoKhasanahInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    DENOM = ""
    TYPE = ""
    GOOD = ""
    PCS_G = ""
    MEDIUM = ""
    PCS_M = ""
    BAD = ""
    PCS_B = ""
    DEPT1_ID = ""
    CRNCY_ID = ""
    VAULT_ID = ""
    TANGGAL = ""
    KD_REGIONAL = ""
    KD_KANCAKO = ""

    if request.form.get('denom') is not None:
        DENOM = request.form.get('denom')
    if request.form.get('type') is not None:
        TYPE = request.form.get('type')
    if request.form.get('good') is not None:
        GOOD = request.form.get('good')
    if request.form.get('pcs_g') is not None:
        PCS_G = request.form.get('pcs_g')
    if request.form.get('medium') is not None:
        MEDIUM = request.form.get('medium')
    if request.form.get('pcs_m') is not None:
        PCS_M = request.form.get('pcs_m')
    if request.form.get('bad') is not None:
        BAD = request.form.get('bad')
    if request.form.get('pcs_b') is not None:
        PCS_B = request.form.get('pcs_b')
    if request.form.get('dept1_id') is not None:
        DEPT1_ID = request.form.get('dept1_id')
    if request.form.get('crncy_id') is not None:
        CRNCY_ID = request.form.get('crncy_id')
    if request.form.get('vault_id') is not None:
        VAULT_ID = request.form.get('vault_id')
    if request.form.get('tanggal') is not None:
        TANGGAL = request.form.get('tanggal')
    if request.form.get('kd_regional') is not None:
        KD_REGIONAL = request.form.get('kd_regional')
    if request.form.get('kd_kancako') is not None:
        KD_KANCAKO = request.form.get('kd_kancako')


    params = {
        '_DENOM':DENOM,
        '_TYPE':TYPE,
        '_GOOD':GOOD,
        '_PCS_G':PCS_G,
        '_MEDIUM':MEDIUM,
        '_PCS_M':PCS_M,
        '_BAD':BAD,
        '_PCS_B':PCS_B,
        '_DEPT1_ID':DEPT1_ID,
        '_CRNCY_ID':CRNCY_ID,
        '_VAULT_ID':VAULT_ID,
        '_TANGGAL':TANGGAL,
        '_KD_REGIONAL':KD_REGIONAL,
        '_KD_KANCAKO':KD_KANCAKO

    }
    print(params)
    query = """insert into tbl_saldo_khasanah (
        DENOM,
        TYPE,
        GOOD,
        PCS_G,
        MEDIUM,
        PCS_M,
        BAD,
        PCS_B,
        DEPT1_ID,
        CRNCY_ID,
        VAULT_ID,
        TANGGAL,
        KD_REGIONAL,
        KD_KANCAKO
        )
        values (
        %(_DENOM)s,
        %(_TYPE)s,
        %(_GOOD)s,
        %(_PCS_G)s,
        %(_MEDIUM)s,
        %(_PCS_M)s,
        %(_BAD)s,
        %(_PCS_B)s,
        %(_DEPT1_ID)s,
        %(_CRNCY_ID)s,
        %(_VAULT_ID)s,
        %(_TANGGAL)s,
        %(_KD_REGIONAL)s,
        %(_KD_KANCAKO)s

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
# 4. /api/v1/com/saldo_khasanah/update
# ============================================================================


@api_saldo_khasanah.route("/api/v1/com/saldo_khasanah/update", methods=["POST"])
def apiSaldoKhasanahUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    DENOM = ""
    TYPE = ""
    GOOD = ""
    PCS_G = ""
    MEDIUM = ""
    PCS_M = ""
    BAD = ""
    PCS_B = ""
    DEPT1_ID = ""
    CRNCY_ID = ""
    VAULT_ID = ""
    TANGGAL = ""
    KD_REGIONAL = ""
    KD_KANCAKO = ""

    if request.form.get('denom') is not None:
        DENOM = request.form.get('denom')
    if request.form.get('type') is not None:
        TYPE = request.form.get('type')
    if request.form.get('good') is not None:
        GOOD = request.form.get('good')
    if request.form.get('pcs_g') is not None:
        PCS_G = request.form.get('pcs_g')
    if request.form.get('medium') is not None:
        MEDIUM = request.form.get('medium')
    if request.form.get('pcs_m') is not None:
        PCS_M = request.form.get('pcs_m')
    if request.form.get('bad') is not None:
        BAD = request.form.get('bad')
    if request.form.get('pcs_b') is not None:
        PCS_B = request.form.get('pcs_b')
    if request.form.get('dept1_id') is not None:
        DEPT1_ID = request.form.get('dept1_id')
    if request.form.get('crncy_id') is not None:
        CRNCY_ID = request.form.get('crncy_id')
    if request.form.get('vault_id') is not None:
        VAULT_ID = request.form.get('vault_id')
    if request.form.get('tanggal') is not None:
        TANGGAL = request.form.get('tanggal')
    if request.form.get('kd_regional') is not None:
        KD_REGIONAL = request.form.get('kd_regional')
    if request.form.get('kd_kancako') is not None:
        KD_KANCAKO = request.form.get('kd_kancako')


    params = {
        '_DENOM':DENOM,
        '_TYPE':TYPE,
        '_GOOD':GOOD,
        '_PCS_G':PCS_G,
        '_MEDIUM':MEDIUM,
        '_PCS_M':PCS_M,
        '_BAD':BAD,
        '_PCS_B':PCS_B,
        '_DEPT1_ID':DEPT1_ID,
        '_CRNCY_ID':CRNCY_ID,
        '_VAULT_ID':VAULT_ID,
        '_TANGGAL':TANGGAL,
        '_KD_REGIONAL':KD_REGIONAL,
        '_KD_KANCAKO':KD_KANCAKO

    }
    query = """UPDATE tbl_saldo_khasanah SET
        DENOM=%(_DENOM)s,
        TYPE=%(_TYPE)s,
        GOOD=%(_GOOD)s,
        PCS_G=%(_PCS_G)s,
        MEDIUM=%(_MEDIUM)s,
        PCS_M=%(_PCS_M)s,
        BAD=%(_BAD)s,
        PCS_B=%(_PCS_B)s,
        DEPT1_ID=%(_DEPT1_ID)s,
        CRNCY_ID=%(_CRNCY_ID)s,
        VAULT_ID=%(_VAULT_ID)s,
        TANGGAL=%(_TANGGAL)s,
        KD_REGIONAL=%(_KD_REGIONAL)s,
        KD_KANCAKO=%(_KD_KANCAKO)s


        WHERE DEPT1_ID = %(_DEPT1_ID)s and VAULT_ID = %(_VAULT_ID)s"""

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
# 5. /api/v1/com/saldo_khasanah/delete
# ============================================================================


@api_saldo_khasanah.route("/api/v1/com/saldo_khasanah/delete", methods=["POST"])
def apiSaldoKhasanahDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    DEPT1_ID = ""
    VAULT_ID = ""
    if request.form.get('dept1_id') is not None:
        DEPT1_ID = request.form.get('dept1_id')
    if request.form.get('vault_id') is not None:
        VAULT_ID = request.form.get('vault_id')
    params = {
        '_DEPT1_ID': DEPT1_ID,
        '_VAULT_ID': VAULT_ID
    }
    query = """
        Delete FROM tbl_saldo_khasanah WHERE DEPT1_ID = %(_DEPT1_ID)s and VAULT_ID = %(_VAULT_ID)s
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
