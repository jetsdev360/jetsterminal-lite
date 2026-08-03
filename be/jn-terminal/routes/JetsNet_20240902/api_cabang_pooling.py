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
from model.model_order_management import *
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_cabang_pooling = Blueprint(
    'cabang_pooling', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/cabang_pooling/list
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/list", methods=["GET"])
def apiCabangPooling():

    query = getCabangPooling()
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
                'kocab_pooling': row['Kocab_Pooling'],
                'nama_cabang_pooling': row['Nama_Cabang_Pooling'],
                'kode_cabang': row['Kode_Cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'depot_id': row['Depot_Id'],
                'pjpur': row['PJPUR'],
                'cut_off_time': row['Cut_Off_time'],
                'kd_rcc': row['KD_RCC'],
                'nama_rcc': row['Nama_RCC'],
                'kd_depo': row['Kd_Depo'],
                'nama_depo': row['Nama_Depo']


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/cabang_pooling/detail
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/detail", methods=["POST"])
def apiCabangPoolingDetail():
    Kocab_Pooling = ""
    Kode_Cabang = ""
    if request.form.get('kocab_pooling') is not None:
        Kocab_Pooling = request.form.get('kocab_pooling')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    params = {
        '_Kocab_Pooling': Kocab_Pooling,
        '_Kode_Cabang': Kode_Cabang
    }
    where = " WHERE Kocab_Pooling = %(_Kocab_Pooling)s and Kode_Cabang = %(_Kode_Cabang)s"
    query = getCabangPooling(where)
    # #print(query)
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
                'kocab_pooling': row['Kocab_Pooling'],
                'nama_cabang_pooling': row['Nama_Cabang_Pooling'],
                'kode_cabang': row['Kode_Cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'depot_id': row['Depot_Id'],
                'pjpur': row['PJPUR'],
                'cut_off_time': row['Cut_Off_time'],
                'kd_rcc': row['KD_RCC'],
                'nama_rcc': row['Nama_RCC'],
                'kd_depo': row['Kd_Depo'],
                'nama_depo': row['Nama_Depo']


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/cabang_pooling/insert
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/insert", methods=["POST"])
def apiCabangPoolingInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kocab_Pooling = ""
    Nama_Cabang_Pooling = ""
    Kode_Cabang = ""
    Nama_Cabang = ""
    Depot_Id = ""
    PJPUR = ""
    Cut_Off_time = ""
    KD_RCC = ""
    Nama_RCC = ""
    Kd_Depo = ""
    Nama_Depo = ""

    if request.form.get('kocab_pooling') is not None:
        Kocab_Pooling = request.form.get('kocab_pooling')
    if request.form.get('nama_cabang_pooling') is not None:
        Nama_Cabang_Pooling = request.form.get('nama_cabang_pooling')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('cut_off_time') is not None:
        Cut_Off_time = request.form.get('cut_off_time')
    if request.form.get('kd_rcc') is not None:
        KD_RCC = request.form.get('kd_rcc')
    if request.form.get('nama_rcc') is not None:
        Nama_RCC = request.form.get('nama_rcc')
    if request.form.get('kd_depo') is not None:
        Kd_Depo = request.form.get('kd_depo')
    if request.form.get('nama_depo') is not None:
        Nama_Depo = request.form.get('nama_depo')

    params = {
        '_Kocab_Pooling': Kocab_Pooling,
        '_Nama_Cabang_Pooling': Nama_Cabang_Pooling,
        '_Kode_Cabang': Kode_Cabang,
        '_Nama_Cabang': Nama_Cabang,
        '_Depot_Id': Depot_Id,
        '_PJPUR': PJPUR,
        '_Cut_Off_time': Cut_Off_time,
        '_KD_RCC': KD_RCC,
        '_Nama_RCC': Nama_RCC,
        '_Kd_Depo': Kd_Depo,
        '_Nama_Depo': Nama_Depo
    }
    print(params)
    query = """insert into tbl_cabang_pooling (
        Kocab_Pooling,
        Nama_Cabang_Pooling,
        Kode_Cabang,
        Nama_Cabang,
        Depot_Id,
        PJPUR,
        Cut_Off_time,
        KD_RCC,
        Nama_RCC,
        Kd_Depo,
        Nama_Depo
        )
        values (
        %(_Kocab_Pooling)s,
        %(_Nama_Cabang_Pooling)s,
        %(_Kode_Cabang)s,
        %(_Nama_Cabang)s,
        %(_Depot_Id)s,
        %(_PJPUR)s,
        %(_Cut_Off_time)s,
        %(_KD_RCC)s,
        %(_Nama_RCC)s,
        %(_Kd_Depo)s,
        %(_Nama_Depo)s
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
# 4. /api/v1/com/cabang_pooling/update
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/update", methods=["POST"])
def apiCabangPoolingUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kocab_Pooling = ""
    Nama_Cabang_Pooling = ""
    Kode_Cabang = ""
    Nama_Cabang = ""
    Depot_Id = ""
    PJPUR = ""
    Cut_Off_time = ""
    KD_RCC = ""
    Nama_RCC = ""
    Kd_Depo = ""
    Nama_Depo = ""

    if request.form.get('kocab_pooling') is not None:
        Kocab_Pooling = request.form.get('kocab_pooling')
    if request.form.get('nama_cabang_pooling') is not None:
        Nama_Cabang_Pooling = request.form.get('nama_cabang_pooling')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('cut_off_time') is not None:
        Cut_Off_time = request.form.get('cut_off_time')
    if request.form.get('kd_rcc') is not None:
        KD_RCC = request.form.get('kd_rcc')
    if request.form.get('nama_rcc') is not None:
        Nama_RCC = request.form.get('nama_rcc')
    if request.form.get('kd_depo') is not None:
        Kd_Depo = request.form.get('kd_depo')
    if request.form.get('nama_depo') is not None:
        Nama_Depo = request.form.get('nama_depo')

    params = {
        '_Kocab_Pooling': Kocab_Pooling,
        '_Nama_Cabang_Pooling': Nama_Cabang_Pooling,
        '_Kode_Cabang': Kode_Cabang,
        '_Nama_Cabang': Nama_Cabang,
        '_Depot_Id': Depot_Id,
        '_PJPUR': PJPUR,
        '_Cut_Off_time': Cut_Off_time,
        '_KD_RCC': KD_RCC,
        '_Nama_RCC': Nama_RCC,
        '_Kd_Depo': Kd_Depo,
        '_Nama_Depo': Nama_Depo
    }
    query = """UPDATE tbl_cabang_pooling SET
        Kocab_Pooling=%(_Kocab_Pooling)s,
        Nama_Cabang_Pooling=%(_Nama_Cabang_Pooling)s,
        Kode_Cabang=%(_Kode_Cabang)s,
        Nama_Cabang=%(_Nama_Cabang)s,
        Depot_Id=%(_Depot_Id)s,
        PJPUR=%(_PJPUR)s,
        Cut_Off_time=%(_Cut_Off_time)s,
        KD_RCC=%(_KD_RCC)s,
        Nama_RCC=%(_Nama_RCC)s,
        Kd_Depo=%(_Kd_Depo)s,
        Nama_Depo=%(_Nama_Depo)s

        WHERE Kocab_Pooling = %(_Kocab_Pooling)s and Kode_Cabang = %(_Kode_Cabang)s"""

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
# 5. /api/v1/com/cabang_pooling/delete
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/delete", methods=["POST"])
def apiCabangPoolingDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kocab_Pooling = ""
    Kode_Cabang = ""
    if request.form.get('kocab_pooling') is not None:
        Kocab_Pooling = request.form.get('kocab_pooling')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    params = {
        '_Kocab_Pooling': Kocab_Pooling,
        '_Kode_Cabang': Kode_Cabang
    }
    query = """
        Delete FROM tbl_cabang_pooling where Kocab_Pooling = %(_Kocab_Pooling)s and Kode_Cabang = %(_Kode_Cabang)s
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
