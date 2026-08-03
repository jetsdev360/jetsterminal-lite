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
api_manifest_kendaraan = Blueprint(
    'manifest_kendaraan', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/manifest_kendaraan/list
# ============================================================================


@api_manifest_kendaraan.route("/api/v1/com/manifest_kendaraan/list", methods=["GET"])
def apiManifestKendaraanList():

    query = getManifestKendaraan()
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
                'depot': row['Depot'],
                'no_polisi': row['No_Polisi'],
                'tahun_kendaraan': row['Tahun_Kendaraan'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'tgl_akhir_stnk': str(row['Tgl_akhir_STNK']),
                'image_kendaraan': str(row['Image_Kendaraan']),
                'status_kendaraan': row['Status_Kendaraan']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/manifest_kendaraan/detail
# ============================================================================


@api_manifest_kendaraan.route("/api/v1/com/manifest_kendaraan/detail", methods=["POST"])
def apiManifestKendaraanDetails():
    Depot = ""
    if request.form.get('depot') is not None:
        Depot_Id = request.form.get('depot')
    params = {
        '_Depot': Depot,
    }
    where = " where Depot =  %(_Depot)s"
    query = getManifestKendaraan(where)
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
                'depot': row['Depot'],
                'no_polisi': row['No_Polisi'],
                'tahun_kendaraan': row['Tahun_Kendaraan'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'tgl_akhir_stnk': str(row['Tgl_akhir_STNK']),
                'image_kendaraan': str(row['Image_Kendaraan']),
                'status_kendaraan': row['Status_Kendaraan']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/manifest_kendaraan/insert
# ============================================================================


@api_manifest_kendaraan.route("/api/v1/com/manifest_kendaraan/insert", methods=["POST"])
def apiManifestKendaraanInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot = ""
    No_Polisi = ""
    Tahun_Kendaraan = ""
    Jenis_Kendaraan = ""
    Tgl_akhir_STNK = ""
    Image_Kendaraan = ""
    Status_Kendaraan = ""

    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    if request.form.get('no_polisi') is not None:
        No_Polisi = request.form.get('no_polisi')
    if request.form.get('tahun_kendaraan') is not None:
        Tahun_Kendaraan = request.form.get('tahun_kendaraan')
    if request.form.get('jenis_kendaraan') is not None:
        Jenis_Kendaraan = request.form.get('jenis_kendaraan')
    if request.form.get('tgl_akhir_stnk') is not None:
        Tgl_akhir_STNK = request.form.get('tgl_akhir_stnk')
    if request.form.get('image_kendaraan') is not None:
        Image_Kendaraan = request.form.get('image_kendaraan')
    if request.form.get('status_kendaraan') is not None:
        Status_Kendaraan = request.form.get('status_kendaraan')
   

    params = {
        '_Depot':	Depot,
        '_No_Polisi':	No_Polisi,
        '_Tahun_Kendaraan':	Tahun_Kendaraan,
        '_Jenis_Kendaraan':	Jenis_Kendaraan,
        '_Tgl_akhir_STNK':	Tgl_akhir_STNK,
        '_Image_Kendaraan':	Image_Kendaraan,
        '_Status_Kendaraan': Status_Kendaraan,
    }
    query = """insert into tbl_manifest_kendaraan (
        Depot,
        No_Polisi,
        Tahun_Kendaraan,
        Jenis_Kendaraan,
        Tgl_akhir_STNK,
        Image_Kendaraan,
        Status_Kendaraan
        )
        values (
        %(_Depot)s,
        %(_No_Polisi)s,
        %(_Tahun_Kendaraan)s,
        %(_Jenis_Kendaraan)s,
        %(_Tgl_akhir_STNK)s,
        %(_Image_Kendaraan)s,
        %(_Status_Kendaraan)s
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
# 4. /api/v1/com/manifest_kendaraan/update
# ============================================================================


@api_manifest_kendaraan.route("/api/v1/com/manifest_kendaraan/update", methods=["POST"])
def apiManifestKendaraanUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot = ""
    No_Polisi = ""
    Tahun_Kendaraan = ""
    Jenis_Kendaraan = ""
    Tgl_akhir_STNK = ""
    Image_Kendaraan = ""
    Status_Kendaraan = ""

    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    if request.form.get('no_polisi') is not None:
        No_Polisi = request.form.get('no_polisi')
    if request.form.get('tahun_kendaraan') is not None:
        Tahun_Kendaraan = request.form.get('tahun_kendaraan')
    if request.form.get('jenis_kendaraan') is not None:
        Jenis_Kendaraan = request.form.get('jenis_kendaraan')
    if request.form.get('tgl_akhir_stnk') is not None:
        Tgl_akhir_STNK = request.form.get('tgl_akhir_stnk')
    if request.form.get('image_kendaraan') is not None:
        Image_Kendaraan = request.form.get('image_kendaraan')
    if request.form.get('status_kendaraan') is not None:
        Status_Kendaraan = request.form.get('status_kendaraan')
   

    params = {
        '_Depot':	Depot,
        '_No_Polisi':	No_Polisi,
        '_Tahun_Kendaraan':	Tahun_Kendaraan,
        '_Jenis_Kendaraan':	Jenis_Kendaraan,
        '_Tgl_akhir_STNK':	Tgl_akhir_STNK,
        '_Image_Kendaraan':	Image_Kendaraan,
        '_Status_Kendaraan': Status_Kendaraan,
    }
    query = """update tbl_manifest_kendaraan set
        Depot =%(_Depot)s,
        No_Polisi =%(_No_Polisi)s,
        Tahun_Kendaraan =%(_Tahun_Kendaraan)s,
        Jenis_Kendaraan =%(_Jenis_Kendaraan)s,
        Tgl_akhir_STNK =%(_Tgl_akhir_STNK)s,
        Image_Kendaraan =%(_Image_Kendaraan)s,
        Status_Kendaraan =%(_Status_Kendaraan)s
        
        WHERE Depot = %(_Depot)s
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
# 5. /api/v1/com/manifest_kendaraan/delete
# ============================================================================


@api_manifest_kendaraan.route("/api/v1/com/manifest_kendaraan/delete", methods=["POST"])
def apiManifestKendaraanDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot = ""
    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    params = {
        'Depot': Depot
    }
    query = """
        Delete FROM tbl_manifest_kendaraan where Depot = %(Depot)s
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
