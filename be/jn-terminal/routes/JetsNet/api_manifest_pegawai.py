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

    where = ""
    if request.args.get('where') is not None:
        where = " AND "+request.args.get('where')
    query = getManifestPegawai(where)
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
                'nama': str(row['nama']),
                'nip': str(row['nip']),
                'handphone': str(row['handphone']),
                'jabatan': str(row['jabatan']),
                'identitas': str(row['identitas']),
                'no_kartu_identitas': str(row['no_kartu_identitas']),
                'image_data': str(row['image_data']),
                'image_iden': str(row['image_iden']),
                'status_petugas': str(row['status_petugas']),
                'email': str(row['email']),
                'pass': str(row['pass']),
                'last_login': str(row['last_login']),
                'ip': str(row['ip']),
                'role': str(row['role']),
                'xpassword': str(row['xpassword'])
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/pegawai/detail
# ============================================================================


@api_pegawai.route("/api/v1/com/pegawai/detail", methods=["POST"])
def apiManifestPegawaiDetail():
    no_kartu_identitas = ""
    if request.form.get('no_kartu_identitas') is not None:
        no_kartu_identitas = request.form.get('no_kartu_identitas')
    params = {
        '_no_kartu_identitas': no_kartu_identitas
    }
    where = " and no_kartu_identitas = %(_no_kartu_identitas)s"
    query = getManifestPegawai(where)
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
                'depot': str(row['depot']),
                'nama': str(row['nama']),
                'nip': str(row['nip']),
                'handphone': str(row['handphone']),
                'jabatan': str(row['jabatan']),
                'identitas': str(row['identitas']),
                'no_kartu_identitas': str(row['no_kartu_identitas']),
                'image_data': str(row['image_data']),
                'image_iden': str(row['image_iden']),
                'status_petugas': str(row['status_petugas']),
                'email': str(row['email']),
                'pass': str(row['pass']),
                'last_login': str(row['last_login']),
                'ip': str(row['ip']),
                'role': str(row['role']),
                'xpassword': str(row['xpassword'])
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
    depot = ""
    nama = ""
    nip = ""
    handphone = ""
    jabatan = ""
    identitas = ""
    no_kartu_identitas = ""
    image_data = ""
    image_iden = ""
    status_petugas = ""
    email = ""
    _pass = ""
    role = ""
    xpassword = ""

    if request.form.get('depot') is not None:
        depot = request.form.get('depot')
    if request.form.get('nama') is not None:
        nama = request.form.get('nama')
    if request.form.get('nip') is not None:
        nip = request.form.get('nip')
    if request.form.get('handphone') is not None:
        handphone = request.form.get('handphone')
    if request.form.get('jabatan') is not None:
        jabatan = request.form.get('jabatan')
    if request.form.get('identitas') is not None:
        identitas = request.form.get('identitas')
    if request.form.get('no_kartu_identitas') is not None:
        no_kartu_identitas = request.form.get('no_kartu_identitas')
    if request.form.get('image_data') is not None:
        image_data = request.form.get('image_data')
    if request.form.get('image_iden') is not None:
        image_iden = request.form.get('image_iden')
    if request.form.get('status_petugas') is not None:
        status_petugas = request.form.get('status_petugas')
    if request.form.get('email') is not None:
        email = request.form.get('email')
    if request.form.get('pass') is not None:
        _pass = request.form.get('pass')
    if request.form.get('role') is not None:
        role = request.form.get('role')
    if request.form.get('xpassword') is not None:
        xpassword = request.form.get('xpassword')        

    params = {
        '_depot': depot,
        '_nama': nama,
        '_nip': nip,
        '_handphone': handphone,
        '_jabatan': jabatan,
        '_identitas': identitas,
        '_no_kartu_identitas': no_kartu_identitas,
        '_image_data': image_data,
        '_image_iden': image_iden,
        '_status_petugas': status_petugas,
        '_email': email,
        '_pass': _pass,
        '_role': role,
        '_xpassword': xpassword

    }
    query = """insert into tbl_manifest_peg (
        depot,
        nama,
        nip,
        handphone,
        jabatan,
        identitas,
        no_kartu_identitas,
        image_data,
        image_iden,
        status_petugas,
        email,
        pass,
        role,
        xpassword
        )
        values (
        %(_depot)s,
        %(_nama)s,
        %(_nip)s,
        %(_handphone)s,
        %(_jabatan)s,
        %(_identitas)s,
        %(_no_kartu_identitas)s,
        %(_image_data)s,
        %(_image_iden)s,
        %(_status_petugas)s,
        %(_email)s,
        %(_pass)s,
        %(_role)s,
        %(_xpassword)s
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
    depot = ""
    nama = ""
    nip = ""
    handphone = ""
    jabatan = ""
    identitas = ""
    no_kartu_identitas = ""
    image_data = ""
    image_iden = ""
    status_petugas = ""
    email = ""
    _pass = ""
    role = ""

    if request.form.get('depot') is not None:
        depot = request.form.get('depot')
    if request.form.get('nama') is not None:
        nama = request.form.get('nama')
    if request.form.get('nip') is not None:
        nip = request.form.get('nip')
    if request.form.get('handphone') is not None:
        handphone = request.form.get('handphone')
    if request.form.get('jabatan') is not None:
        jabatan = request.form.get('jabatan')
    if request.form.get('identitas') is not None:
        identitas = request.form.get('identitas')
    if request.form.get('no_kartu_identitas') is not None:
        no_kartu_identitas = request.form.get('no_kartu_identitas')
    if request.form.get('image_data') is not None:
        image_data = request.form.get('image_data')
    if request.form.get('image_iden') is not None:
        image_iden = request.form.get('image_iden')
    if request.form.get('status_petugas') is not None:
        status_petugas = request.form.get('status_petugas')
    if request.form.get('email') is not None:
        email = request.form.get('email')
    if request.form.get('xpassword') is not None:
        _pass = request.form.get('xpassword')
    if request.form.get('role') is not None:
        role = request.form.get('role')    

    params = {
        '_depot': depot,
        '_nama': nama,
        '_nip': nip,
        '_handphone': handphone,
        '_jabatan': jabatan,
        '_identitas': identitas,
        '_no_kartu_identitas': no_kartu_identitas,
        '_image_data': image_data,
        '_image_iden': image_iden,
        '_status_petugas': status_petugas,
        '_email': email,
        '_pass': _pass,
        '_role': role

    }
    query = """update tbl_manifest_peg set
        depot=%(_depot)s,
        nama=%(_nama)s,
        nip=%(_nip)s,
        handphone=%(_handphone)s,
        jabatan=%(_jabatan)s,
        identitas=%(_identitas)s,
        no_kartu_identitas=%(_no_kartu_identitas)s,
        image_data=%(_image_data)s,
        image_iden=%(_image_iden)s,
        status_petugas=%(_status_petugas)s,
        email=%(_email)s,
        xpassword=%(_pass)s,
        role=%(_role)s
        where no_kartu_identitas = %(_no_kartu_identitas)s"""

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
    no_kartu_identitas = ""
    if request.form.get('no_kartu_identitas') is not None:
        no_kartu_identitas = request.form.get('no_kartu_identitas')
    params = {
        '_no_kartu_identitas': no_kartu_identitas
    }

    query = """
        delete from tbl_manifest_peg where no_kartu_identitas = %(_no_kartu_identitas)s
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
# 1. /api/v1/com/pegawai/listPegawai
# ============================================================================


@api_pegawai.route("/api/v1/com/pegawai/listPegawai", methods=["GET"])
def apiManifestPegawaiListPegawai():

    where = ""
    if request.args.get('where') is not None:
        where = " AND "+request.args.get('where')
    query = getManifestPegawai(where)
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
                'nama': str(row['nama']),
                'nip': str(row['nip']),
                'handphone': str(row['handphone']),
                'jabatan': str(row['jabatan']),
                'identitas': str(row['identitas']),
                'no_kartu_identitas': str(row['no_kartu_identitas']),
                'image_data': str(row['image_data']),
                'image_iden': str(row['image_iden']),
                'status_petugas': str(row['status_petugas']),
                'email': str(row['email']),
                'pass': str(row['pass']),
                'last_login': str(row['last_login']),
                'ip': str(row['ip']),
                'role': str(row['role'])
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
