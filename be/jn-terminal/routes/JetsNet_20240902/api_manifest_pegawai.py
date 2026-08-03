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
api_pegawai = Blueprint(
    'pegawai', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/pegawai/list
# ============================================================================


@api_pegawai.route("/api/v1/com/pegawai/list", methods=["GET"])
def apiManifestPegawai():

    query = getManifestPegawai()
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
                'depot': row['Depot'],
                'nama': row['Nama'],
                'nip': row['NIP'],
                'handphone': row['HandPhone'],
                'jabatan': row['Jabatan'],
                'identitas': row['Identitas'],
                'no_kartu_identitas': row['No_Kartu_Identitas'],
                'image_data': str(row['Image_Data']),
                'image_iden': str(row['Image_Iden']),
                'status_petugas': row['Status_Petugas'],
                'email': row['email'],
                'pass': row['pass'],
                'last_login': str(row['last_login']),
                'ip': row['ip']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/pegawai/detail
# ============================================================================


@api_pegawai.route("/api/v1/com/pegawai/detail", methods=["POST"])
def apiManifestPegawaiDetail():
    No_Kartu_Identitas = ""
    if request.form.get('no_kartu_identitas') is not None:
        No_Kartu_Identitas = request.form.get('no_kartu_identitas')
    params = {
        '_No_Kartu_Identitas': No_Kartu_Identitas
    }
    where = " WHERE No_Kartu_Identitas = %(_No_Kartu_Identitas)s"
    query = getManifestPegawai(where)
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
                'depot': row['Depot'],
                'nama': row['Nama'],
                'nip': row['NIP'],
                'handphone': row['HandPhone'],
                'jabatan': row['Jabatan'],
                'identitas': row['Identitas'],
                'no_kartu_identitas': row['No_Kartu_Identitas'],
                'image_data': str(row['Image_Data']),
                'image_iden': str(row['Image_Iden']),
                'status_petugas': row['Status_Petugas'],
                'email': row['email'],
                'pass': row['pass'],
                'last_login': str(row['last_login']),
                'ip': row['ip']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/pegawai/insert
# ============================================================================


@api_pegawai.route("/api/v1/com/pegawai/insert", methods=["POST"])
def apiManifestPegawaiInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot = ""
    Nama = ""
    NIP = ""
    HandPhone = ""
    Jabatan = ""
    Identitas = ""
    No_Kartu_Identitas = ""
    Image_Data = ""
    Image_Iden = ""
    Status_Petugas = ""
    email = ""
    _pass = ""
    last_login = ""
    ip = ""

    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    if request.form.get('nama') is not None:
        Nama = request.form.get('nama')
    if request.form.get('nip') is not None:
        NIP = request.form.get('nip')
    if request.form.get('handphone') is not None:
        HandPhone = request.form.get('handphone')
    if request.form.get('jabatan') is not None:
        Jabatan = request.form.get('jabatan')
    if request.form.get('identitas') is not None:
        Identitas = request.form.get('identitas')
    if request.form.get('no_kartu_identitas') is not None:
        No_Kartu_Identitas = request.form.get('no_kartu_identitas')
    if request.form.get('image_data') is not None:
        Image_Data = request.form.get('image_data')
    if request.form.get('image_iden') is not None:
        Image_Iden = request.form.get('image_iden')
    if request.form.get('status_petugas') is not None:
        Status_Petugas = request.form.get('status_petugas')
    if request.form.get('email') is not None:
        email = request.form.get('email')
    if request.form.get('pass') is not None:
        _pass = request.form.get('pass')
    if request.form.get('last_login') is not None:
        last_login = request.form.get('last_login')
    if request.form.get('ip') is not None:
        ip = request.form.get('ip')

    params = {
        '_Depot': Depot,
        '_Nama': Nama,
        '_NIP': NIP,
        '_HandPhone': HandPhone,
        '_Jabatan': Jabatan,
        '_Identitas': Identitas,
        '_No_Kartu_Identitas': No_Kartu_Identitas,
        '_Image_Data': Image_Data,
        '_Image_Iden': Image_Iden,
        '_Status_Petugas': Status_Petugas,
        '_email': email,
        '_pass': _pass,
        '_last_login': last_login,
        '_ip': ip

    }
    query = """insert into tbl_manifest_peg (
        Depot,
        Nama,
        NIP,
        HandPhone,
        Jabatan,
        Identitas,
        No_Kartu_Identitas,
        Image_Data,
        Image_Iden,
        Status_Petugas,
        email,
        pass,
        last_login,
        ip
        )
        values (
        %(_Depot)s,
        %(_Nama)s,
        %(_NIP)s,
        %(_HandPhone)s,
        %(_Jabatan)s,
        %(_Identitas)s,
        %(_No_Kartu_Identitas)s,
        %(_Image_Data)s,
        %(_Image_Iden)s,
        %(_Status_Petugas)s,
        %(_email)s,
        %(_pass)s,
        %(_last_login)s,
        %(_ip)s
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
# 4. /api/v1/com/pegawai/update
# ============================================================================


@api_pegawai.route("/api/v1/com/pegawai/update", methods=["POST"])
def apiManifestPegawaiUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot = ""
    Nama = ""
    NIP = ""
    HandPhone = ""
    Jabatan = ""
    Identitas = ""
    No_Kartu_Identitas = ""
    Image_Data = ""
    Image_Iden = ""
    Status_Petugas = ""
    email = ""
    _pass = ""
    last_login = ""
    ip = ""

    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    if request.form.get('nama') is not None:
        Nama = request.form.get('nama')
    if request.form.get('nip') is not None:
        NIP = request.form.get('nip')
    if request.form.get('handphone') is not None:
        HandPhone = request.form.get('handphone')
    if request.form.get('jabatan') is not None:
        Jabatan = request.form.get('jabatan')
    if request.form.get('identitas') is not None:
        Identitas = request.form.get('identitas')
    if request.form.get('no_kartu_identitas') is not None:
        No_Kartu_Identitas = request.form.get('no_kartu_identitas')
    if request.form.get('image_data') is not None:
        Image_Data = request.form.get('image_data')
    if request.form.get('image_iden') is not None:
        Image_Iden = request.form.get('image_iden')
    if request.form.get('status_petugas') is not None:
        Status_Petugas = request.form.get('status_petugas')
    if request.form.get('email') is not None:
        email = request.form.get('email')
    if request.form.get('pass') is not None:
        _pass = request.form.get('pass')
    if request.form.get('last_login') is not None:
        last_login = request.form.get('last_login')
    if request.form.get('ip') is not None:
        ip = request.form.get('ip')

    params = {
        '_Depot': Depot,
        '_Nama': Nama,
        '_NIP': NIP,
        '_HandPhone': HandPhone,
        '_Jabatan': Jabatan,
        '_Identitas': Identitas,
        '_No_Kartu_Identitas': No_Kartu_Identitas,
        '_Image_Data': Image_Data,
        '_Image_Iden': Image_Iden,
        '_Status_Petugas': Status_Petugas,
        '_email': email,
        '_pass': _pass,
        '_last_login': last_login,
        '_ip': ip

    }
    query = """UPDATE tbl_manifest_peg SET
        Depot=%(_Depot)s,
        Nama=%(_Nama)s,
        NIP=%(_NIP)s,
        HandPhone=%(_HandPhone)s,
        Jabatan=%(_Jabatan)s,
        Identitas=%(_Identitas)s,
        No_Kartu_Identitas=%(_No_Kartu_Identitas)s,
        Image_Data=%(_Image_Data)s,
        Image_Iden=%(_Image_Iden)s,
        Status_Petugas=%(_Status_Petugas)s,
        email=%(_email)s,
        pass=%(_pass)s,
        last_login=%(_last_login)s,
        ip=%(_ip)s
        WHERE No_Kartu_Identitas = %(_No_Kartu_Identitas)s"""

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
# 5. /api/v1/com/pegawai/delete
# ============================================================================


@api_pegawai.route("/api/v1/com/pegawai/delete", methods=["POST"])
def apiManifestPegawaiDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    No_Kartu_Identitas = ""
    if request.form.get('no_kartu_identitas') is not None:
        No_Kartu_Identitas = request.form.get('no_kartu_identitas')
    params = {
        '_No_Kartu_Identitas': No_Kartu_Identitas
    }

    query = """
        Delete FROM tbl_manifest_peg where No_Kartu_Identitas = %(_No_Kartu_Identitas)s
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
