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
api_vault_pegawai = Blueprint(
    'vault_pegawai', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/vault_pegawai/list
# ============================================================================


@api_vault_pegawai.route("/api/v1/com/vault_pegawai/list", methods=["GET"])
def apiVaultPegawai():

    query = getVaultPegawai()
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
                'kode_cabang': str(row['Kode_Cabang']),
                'nama_cabang': str(row['Nama_Cabang']),
                'nik': str(row['NIK']),
                'nama_pegawai': str(row['Nama_Pegawai']),
                'jabatan': str(row['Jabatan']),
                'status_pegawai': str(row['Status_Pegawai']),
                'kehadiran': str(row['Kehadiran']),
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/vault_pegawai/detail
# ============================================================================


@api_vault_pegawai.route("/api/v1/com/vault_pegawai/detail", methods=["POST"])
def apiVaultPegawaiDetail():
    Kode_Cabang = ""
    NIK = ""
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nik') is not None:
        NIK = request.form.get('nik')
    params = {
        '_Kode_Cabang': Kode_Cabang,
        '_NIK': NIK
    }
    where = " WHERE Kode_Cabang = %(_Kode_Cabang)s and NIK = %(_NIK)s"
    query = getVaultPegawai(where)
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
                'kode_cabang': str(row['Kode_Cabang']),
                'nama_cabang': str(row['Nama_Cabang']),
                'nik': str(row['NIK']),
                'nama_pegawai': str(row['Nama_Pegawai']),
                'jabatan': str(row['Jabatan']),
                'status_pegawai': str(row['Status_Pegawai']),
                'kehadiran': str(row['Kehadiran']),
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/vault_pegawai/delete
# ============================================================================


@api_vault_pegawai.route("/api/v1/com/vault_pegawai/delete", methods=["POST"])
def apiVaultPegawaiDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kode_Cabang = ""
    NIK = ""
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nik') is not None:
        NIK = request.form.get('nik')
    params = {
        '_Kode_Cabang': Kode_Cabang,
        '_NIK': NIK
    }
    query = """
        Delete FROM tbl_br_db_peg WHERE Kode_Cabang = %(_Kode_Cabang)s and NIK = %(_NIK)s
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
# 4. /api/v1/com/vault_pegawai/insert
# ============================================================================


@api_vault_pegawai.route("/api/v1/com/vault_pegawai/insert", methods=["POST"])
def apiVaultPegawaiInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kode_Cabang=""
    Nama_Cabang=""
    NIK=""
    Nama_Pegawai=""
    Jabatan=""
    Status_Pegawai=""
    Kehadiran=""


    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('nik') is not None:
        NIK = request.form.get('nik')
    if request.form.get('nama_pegawai') is not None:
        Nama_Pegawai = request.form.get('nama_pegawai')
    if request.form.get('jabatan') is not None:
        Jabatan = request.form.get('jabatan')
    if request.form.get('status_pegawai') is not None:
        Status_Pegawai = request.form.get('status_pegawai')
    if request.form.get('kehadiran') is not None:
        Kehadiran = request.form.get('kehadiran')


    params = {
        '_Kode_Cabang':Kode_Cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_NIK':NIK,
        '_Nama_Pegawai':Nama_Pegawai,
        '_Jabatan':Jabatan,
        '_Status_Pegawai':Status_Pegawai,
        '_Kehadiran':Kehadiran
    }
    print(params)
    query = """insert into tbl_br_db_peg (
        Kode_Cabang,
        Nama_Cabang,
        NIK,
        Nama_Pegawai,
        Jabatan,
        Status_Pegawai,
        Kehadiran
        )
        values (
        %(_Kode_Cabang)s,
        %(_Nama_Cabang)s,
        %(_NIK)s,
        %(_Nama_Pegawai)s,
        %(_Jabatan)s,
        %(_Status_Pegawai)s,
        %(_Kehadiran)s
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
# 5. /api/v1/com/vault_pegawai/update
# ============================================================================


@api_vault_pegawai.route("/api/v1/com/vault_pegawai/update", methods=["POST"])
def apiVaultPegawaiUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kode_Cabang=""
    Nama_Cabang=""
    NIK=""
    Nama_Pegawai=""
    Jabatan=""
    Status_Pegawai=""
    Kehadiran=""


    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('nik') is not None:
        NIK = request.form.get('nik')
    if request.form.get('nama_pegawai') is not None:
        Nama_Pegawai = request.form.get('nama_pegawai')
    if request.form.get('jabatan') is not None:
        Jabatan = request.form.get('jabatan')
    if request.form.get('status_pegawai') is not None:
        Status_Pegawai = request.form.get('status_pegawai')
    if request.form.get('kehadiran') is not None:
        Kehadiran = request.form.get('kehadiran')


    params = {
        '_Kode_Cabang':Kode_Cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_NIK':NIK,
        '_Nama_Pegawai':Nama_Pegawai,
        '_Jabatan':Jabatan,
        '_Status_Pegawai':Status_Pegawai,
        '_Kehadiran':Kehadiran
    }
    query = """UPDATE tbl_br_db_peg SET
        Kode_Cabang=%(_Kode_Cabang)s,
        Nama_Cabang=%(_Nama_Cabang)s,
        NIK=%(_NIK)s,
        Nama_Pegawai=%(_Nama_Pegawai)s,
        Jabatan=%(_Jabatan)s,
        Status_Pegawai=%(_Status_Pegawai)s,
        Kehadiran=%(_Kehadiran)s
        WHERE Kode_Cabang = %(_Kode_Cabang)s and NIK = %(_NIK)s"""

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


