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
from model.model_master import *
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_master_bank = Blueprint(
    'master_bank', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/master_bank/list
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/list", methods=["GET"])
def apiMasterBank():

    query = getMasterBank()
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
                'kode_bank': row['Kode_Bank'],
                'nama_bank': row['Nama_Bank'],
                'kode_cabang': row['Kode_Cabang'],
                'singkatan': row['Singkatan'],
                'nama_cabang': row['Nama_Cabang'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'telepon': row['Telepon'],
                'email': row['Email']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/master_bank/detail
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/detail", methods=["POST"])
def apiMasterBankDetail():
    Kode_Bank = ""
    Kode_Cabang = ""
    if request.form.get('kode_bank') is not None:
        Kode_Bank = request.form.get('kode_bank')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')

    params = {
        'Kode_Bank': Kode_Bank,
        'Kode_Cabang': Kode_Cabang
    }
    where = " WHERE Kode_Bank = %(Kode_Bank)s and Kode_Cabang = %(Kode_Cabang)s"
    query = getMasterBank(where)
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
                'kode_bank': row['Kode_Bank'],
                'nama_bank': row['Nama_Bank'],
                'kode_cabang': row['Kode_Cabang'],
                'singkatan': row['Singkatan'],
                'nama_cabang': row['Nama_Cabang'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'telepon': row['Telepon'],
                'email': row['Email']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/master_bank/insert
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/insert", methods=["POST"])
def apiMasterBankInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kode_Bank=""
    Nama_Bank=""
    Kode_Cabang=""
    Singkatan=""
    Nama_Cabang=""
    Alamat1=""
    Alamat2=""
    Alamat3=""
    Kode_Pos=""
    Telepon=""
    Email=""


    if request.form.get('kode_bank') is not None:
        Kode_Bank = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('singkatan') is not None:
        Singkatan = request.form.get('singkatan')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('telepon') is not None:
        Telepon = request.form.get('telepon')
    if request.form.get('email') is not None:
        Email = request.form.get('email')


    params = {
        '_Kode_Bank':Kode_Bank,
        '_Nama_Bank':Nama_Bank,
        '_Kode_Cabang':Kode_Cabang,
        '_Singkatan':Singkatan,
        '_Nama_Cabang':Nama_Cabang,
        '_Alamat1':Alamat1,
        '_Alamat2':Alamat2,
        '_Alamat3':Alamat3,
        '_Kode_Pos':Kode_Pos,
        '_Telepon':Telepon,
        '_Email':Email
    }
    query = """insert into tbl_master_bank 
        (Kode_Bank,
        Nama_Bank,
        Kode_Cabang,
        Singkatan,
        Nama_Cabang,
        Alamat1,
        Alamat2,
        Alamat3,
        Kode_Pos,
        Telepon,
        Email) Values (
        %(_Kode_Bank)s,
        %(_Nama_Bank)s,
        %(_Kode_Cabang)s,
        %(_Singkatan)s,
        %(_Nama_Cabang)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_Kode_Pos)s,
        %(_Telepon)s,
        %(_Email)s)
    """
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
# 4. /api/v1/com/master_bank/update
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/update", methods=["POST"])
def apiMasterBankUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kode_Bank=""
    Nama_Bank=""
    Kode_Cabang=""
    Singkatan=""
    Nama_Cabang=""
    Alamat1=""
    Alamat2=""
    Alamat3=""
    Kode_Pos=""
    Telepon=""
    Email=""


    if request.form.get('kode_bank') is not None:
        Kode_Bank = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('singkatan') is not None:
        Singkatan = request.form.get('singkatan')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('telepon') is not None:
        Telepon = request.form.get('telepon')
    if request.form.get('email') is not None:
        Email = request.form.get('email')


    params = {
        '_Kode_Bank':Kode_Bank,
        '_Nama_Bank':Nama_Bank,
        '_Kode_Cabang':Kode_Cabang,
        '_Singkatan':Singkatan,
        '_Nama_Cabang':Nama_Cabang,
        '_Alamat1':Alamat1,
        '_Alamat2':Alamat2,
        '_Alamat3':Alamat3,
        '_Kode_Pos':Kode_Pos,
        '_Telepon':Telepon,
        '_Email':Email
    }
    query = """UPDATE tbl_master_bank SET
        Kode_Bank=%(_Kode_Bank)s,
        Nama_Bank=%(_Nama_Bank)s,
        Kode_Cabang=%(_Kode_Cabang)s,
        Singkatan=%(_Singkatan)s,
        Nama_Cabang=%(_Nama_Cabang)s,
        Alamat1=%(_Alamat1)s,
        Alamat2=%(_Alamat2)s,
        Alamat3=%(_Alamat3)s,
        Kode_Pos=%(_Kode_Pos)s,
        Telepon=%(_Telepon)s,
        Email=%(_Email)s

        WHERE Kode_Bank = %(_Kode_Bank)s and Kode_Cabang = %(_Kode_Cabang)s"""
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
# 5. /api/v1/com/master_bank/delete
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/delete", methods=["POST"])
def apiMasterBankDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Kode_Bank = ""
    Kode_Cabang = ""
    if request.form.get('kode_bank') is not None:
        Kode_Bank = request.form.get('kode_bank')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')

    params = {
        'Kode_Bank': Kode_Bank,
        'Kode_Cabang': Kode_Cabang
    }
    query = """
        Delete FROM tbl_master_bank where Kode_Bank = %(Kode_Bank)s and Kode_Cabang = %(Kode_Cabang)s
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
