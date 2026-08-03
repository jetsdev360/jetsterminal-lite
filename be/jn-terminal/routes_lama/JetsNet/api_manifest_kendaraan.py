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
def apiManifestKendaraan():

    # #print(query)
    where = ""
    if request.args.get('where') is not None:
        where = " AND "+request.args.get('where')
    query = getManifestKendaraan(where)
    #print(query)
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
                'id': str(row['id']),
                'depot': str(row['depot']),
                'no_polisi': str(row['no_polisi']),
                'tahun_kendaraan': str(row['tahun_kendaraan']),
                'jenis_kendaraan': str(row['jenis_kendaraan']),
                'tgl_akhir_stnk': str(row['tgl_akhir_stnk']),
                'image_kendaraan': str(row['image_kendaraan']),
                'status_kendaraan': str(row['status_kendaraan'])
            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/manifest_kendaraan/detail
# ============================================================================


@api_manifest_kendaraan.route("/api/v1/com/manifest_kendaraan/detail", methods=["POST"])
def apiManifestKendaraanDetail():
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id
    }
    where = " and id = %(_id)s"
    query = getManifestKendaraan(where)
    #print(query)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    #print(mycursor._executed)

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
                'id': str(row['id']),
                'depot': str(row['depot']),
                'no_polisi': str(row['no_polisi']),
                'tahun_kendaraan': str(row['tahun_kendaraan']),
                'jenis_kendaraan': str(row['jenis_kendaraan']),
                'tgl_akhir_stnk': str(row['tgl_akhir_stnk']),
                'image_kendaraan': str(row['image_kendaraan']),
                'status_kendaraan': str(row['status_kendaraan'])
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
    depot = ""
    no_polisi = ""
    tahun_kendaraan = ""
    jenis_kendaraan = ""
    tgl_akhir_stnk = ""
    image_kendaraan = ""
    status_kendaraan = ""

    if request.form.get('depot') is not None:
        depot = request.form.get('depot')
    if request.form.get('no_polisi') is not None:
        no_polisi = request.form.get('no_polisi')
    if request.form.get('tahun_kendaraan') is not None:
        tahun_kendaraan = request.form.get('tahun_kendaraan')
    if request.form.get('jenis_kendaraan') is not None:
        jenis_kendaraan = request.form.get('jenis_kendaraan')
    if request.form.get('tgl_akhir_stnk') is not None:
        tgl_akhir_stnk = request.form.get('tgl_akhir_stnk')
    if request.form.get('image_kendaraan') is not None:
        image_kendaraan = request.form.get('image_kendaraan')
    if request.form.get('status_kendaraan') is not None:
        status_kendaraan = request.form.get('status_kendaraan')

    params = {
        '_depot': depot,
        '_no_polisi': no_polisi,
        '_tahun_kendaraan': tahun_kendaraan,
        '_jenis_kendaraan': jenis_kendaraan,
        '_tgl_akhir_stnk': tgl_akhir_stnk,
        '_image_kendaraan': image_kendaraan,
        '_status_kendaraan': status_kendaraan
    }
    query = """insert into tbl_manifest_kendaraan (
        depot,
        no_polisi,
        tahun_kendaraan,
        jenis_kendaraan,
        tgl_akhir_stnk,
        image_kendaraan,
        status_kendaraan
        )
        values (
        %(_depot)s,
        %(_no_polisi)s,
        %(_tahun_kendaraan)s,
        %(_jenis_kendaraan)s,
        %(_tgl_akhir_stnk)s,
        %(_image_kendaraan)s,
        %(_status_kendaraan)s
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
# 4. /api/v1/com/manifest_kendaraan/update
# ============================================================================


@api_manifest_kendaraan.route("/api/v1/com/manifest_kendaraan/update", methods=["POST"])
def apiManifestKendaraanUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    depot = ""
    no_polisi = ""
    id = ""
    tahun_kendaraan = ""
    jenis_kendaraan = ""
    tgl_akhir_stnk = ""
    image_kendaraan = ""
    status_kendaraan = ""

    if request.form.get('depot') is not None:
        depot = request.form.get('depot')
    if request.form.get('no_polisi') is not None:
        no_polisi = request.form.get('no_polisi')
    if request.form.get('id') is not None:
        id = request.form.get('id')
    if request.form.get('tahun_kendaraan') is not None:
        tahun_kendaraan = request.form.get('tahun_kendaraan')
    if request.form.get('jenis_kendaraan') is not None:
        jenis_kendaraan = request.form.get('jenis_kendaraan')
    if request.form.get('tgl_akhir_stnk') is not None:
        tgl_akhir_stnk = request.form.get('tgl_akhir_stnk')
    if request.form.get('image_kendaraan') is not None:
        image_kendaraan = request.form.get('image_kendaraan')
    if request.form.get('status_kendaraan') is not None:
        status_kendaraan = request.form.get('status_kendaraan')

    params = {
        '_depot': depot,
        '_no_polisi': no_polisi,
        '_id': id,
        '_tahun_kendaraan': tahun_kendaraan,
        '_jenis_kendaraan': jenis_kendaraan,
        '_tgl_akhir_stnk': tgl_akhir_stnk,
        '_image_kendaraan': image_kendaraan,
        '_status_kendaraan': status_kendaraan
    }
    query = """update tbl_manifest_kendaraan set
            depot = %(_depot)s,
            no_polisi = %(_no_polisi)s,
            tahun_kendaraan = %(_tahun_kendaraan)s,
            jenis_kendaraan = %(_jenis_kendaraan)s,
            tgl_akhir_stnk = %(_tgl_akhir_stnk)s,
            image_kendaraan = %(_image_kendaraan)s,
            status_kendaraan = %(_status_kendaraan)s
            where id = %(_id)s"""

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
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id
    }
    query = """
        delete from tbl_manifest_kendaraan where id = %(_id)s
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
