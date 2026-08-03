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


def _validate_master_bank_fields(kode_pos, telepon, email):
    kp = (kode_pos or '').strip()
    if not re.fullmatch(r'\d{5}', kp):
        return 'Kode pos harus 5 digit angka'

    tel = re.sub(r'[\s\-()]', '', (telepon or '').strip())
    if tel.startswith('+'):
        tel_digits = tel[1:]
        if not tel_digits.isdigit() or not (8 <= len(tel_digits) <= 15):
            return 'Telepon harus berupa angka (8-15 digit)'
    elif not tel.isdigit() or not (8 <= len(tel) <= 15):
        return 'Telepon harus berupa angka (8-15 digit)'

    em = (email or '').strip()
    if not re.fullmatch(r'^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$', em):
        return 'Format email tidak valid'

    return None

# ============================================================================
# 1. /api/v1/com/master_bank/list
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/list", methods=["GET"])
def apiMasterBank():

    query = getMasterBank()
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
                'kode_bank': row['kode_bank'],
                'nama_bank': row['nama_bank'],
                'kode_cabang': row['kode_cabang'],
                'singkatan': row['singkatan'],
                'nama_cabang': row['nama_cabang'],
                'alamat1': row['alamat1'],
                'alamat2': row['alamat2'],
                'alamat3': row['alamat3'],
                'kode_pos': row['kode_pos'],
                'telepon': row['telepon'],
                'email': row['email'],
                'tipe': row['tipe'],
                'id': row['id']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_bank/listBank
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/listBank", methods=["GET"])
def apiMasterBankBank():

    query = getMasterBankBank()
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
                'kode_bank': row['kode_bank'],
                'nama_bank': row['nama_bank'],
                'kode_cabang': row['kode_cabang'],
                'singkatan': row['singkatan'],
                'nama_cabang': row['nama_cabang'],
                'alamat1': row['alamat1'],
                'alamat2': row['alamat2'],
                'alamat3': row['alamat3'],
                'kode_pos': row['kode_pos'],
                'telepon': row['telepon'],
                'email': row['email'],
                'tipe': row['tipe']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# bankLock
# ============================================================================
@api_master_bank.route("/api/v1/com/master_bank/listLock", methods=["POST"])
def apidMasterBankLock():
    kode_bank = ""
    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')
    params = {
        '_kode_bank': kode_bank
    }
    where = "where kode_bank =  %(_kode_bank)s"
    query = getMasterBankLock(where)
    print(query, params)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    print(myresult)
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)
    return (item_json)


# ============================================================================
# 2. /api/v1/com/master_bank/detail
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/detail", methods=["POST"])
def apiMasterBankDetail():
    kode_bank = ""
    kode_cabang = ""
    id = ""
    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')
    if request.form.get('kode_cabang') is not None:
        kode_cabang = request.form.get('kode_cabang')
    if request.form.get('id') is not None:
        id = request.form.get('id')    

    params = {
        'kode_bank': kode_bank,
        'kode_cabang': kode_cabang,
        'id': id
    }
    #where = " where kode_bank = %(kode_bank)s and kode_cabang = %(kode_cabang)s"
    where = " where id = %(id)s "
    query = getMasterBank(where)
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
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
                'kode_bank': row['kode_bank'],
                'nama_bank': row['nama_bank'],
                'kode_cabang': row['kode_cabang'],
                'singkatan': row['singkatan'],
                'nama_cabang': row['nama_cabang'],
                'alamat1': row['alamat1'],
                'alamat2': row['alamat2'],
                'alamat3': row['alamat3'],
                'kode_pos': row['kode_pos'],
                'telepon': row['telepon'],
                'email': row['email'],
                'tipe': row['tipe'],
                'id': row['id']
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
    kode_bank=""
    nama_bank=""
    kode_cabang=""
    singkatan=""
    nama_cabang=""
    alamat1=""
    alamat2=""
    alamat3=""
    kode_pos=""
    telepon=""
    email=""
    tipe=""


    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        nama_bank = request.form.get('nama_bank')
    if request.form.get('kode_cabang') is not None:
        kode_cabang = request.form.get('kode_cabang')
    if request.form.get('singkatan') is not None:
        singkatan = request.form.get('singkatan')
    if request.form.get('nama_cabang') is not None:
        nama_cabang = request.form.get('nama_cabang')
    if request.form.get('alamat1') is not None:
        alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        kode_pos = request.form.get('kode_pos')
    if request.form.get('telepon') is not None:
        telepon = request.form.get('telepon')
    if request.form.get('email') is not None:
        email = request.form.get('email')
    if request.form.get('tipe') is not None:
        tipe = request.form.get('tipe')

    field_err = _validate_master_bank_fields(kode_pos, telepon, email)
    if field_err:
        mydb.close()
        return json.dumps({'status': 'failed', 'message': field_err})

    kode_pos = kode_pos.strip()
    telepon = re.sub(r'[\s\-()]', '', telepon.strip())
    email = email.strip()

    params = {
        '_kode_bank':kode_bank,
        '_nama_bank':nama_bank,
        '_kode_cabang':kode_cabang,
        '_singkatan':singkatan,
        '_nama_cabang':nama_cabang,
        '_alamat1':alamat1,
        '_alamat2':alamat2,
        '_alamat3':alamat3,
        '_kode_pos':kode_pos,
        '_telepon':telepon,
        '_tipe':tipe,
        '_email':email,
    }
    query = """insert into tbl_master_bank
        (kode_bank,
        nama_bank,
        kode_cabang,
        singkatan,
        nama_cabang,
        alamat1,
        alamat2,
        alamat3,
        kode_pos,
        telepon,
        email,
        tipe
        ) values (
        %(_kode_bank)s,
        %(_nama_bank)s,
        %(_kode_cabang)s,
        %(_singkatan)s,
        %(_nama_cabang)s,
        %(_alamat1)s,
        %(_alamat2)s,
        %(_alamat3)s,
        %(_kode_pos)s,
        %(_telepon)s,
        %(_email)s,
        %(_tipe)s
        
        )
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
    kode_bank=""
    nama_bank=""
    kode_cabang=""
    singkatan=""
    nama_cabang=""
    alamat1=""
    alamat2=""
    alamat3=""
    kode_pos=""
    telepon=""
    email=""
    tipe=""
    id=""


    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        nama_bank = request.form.get('nama_bank')
    if request.form.get('kode_cabang') is not None:
        kode_cabang = request.form.get('kode_cabang')
    if request.form.get('singkatan') is not None:
        singkatan = request.form.get('singkatan')
    if request.form.get('nama_cabang') is not None:
        nama_cabang = request.form.get('nama_cabang')
    if request.form.get('alamat1') is not None:
        alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        kode_pos = request.form.get('kode_pos')
    if request.form.get('telepon') is not None:
        telepon = request.form.get('telepon')
    if request.form.get('email') is not None:
        email = request.form.get('email')
    if request.form.get('tipe') is not None:
        tipe = request.form.get('tipe')
    if request.form.get('id') is not None:
        id = request.form.get('id')

    field_err = _validate_master_bank_fields(kode_pos, telepon, email)
    if field_err:
        mydb.close()
        return json.dumps({'status': 'failed', 'message': field_err})

    kode_pos = kode_pos.strip()
    telepon = re.sub(r'[\s\-()]', '', telepon.strip())
    email = email.strip()

    params = {
        '_kode_bank':kode_bank,
        '_nama_bank':nama_bank,
        '_kode_cabang':kode_cabang,
        '_singkatan':singkatan,
        '_nama_cabang':nama_cabang,
        '_alamat1':alamat1,
        '_alamat2':alamat2,
        '_alamat3':alamat3,
        '_kode_pos':kode_pos,
        '_telepon':telepon,
        '_tipe':tipe,
        '_email':email,
        '_id':id,
    }
    query = """update tbl_master_bank set
        kode_bank=%(_kode_bank)s,
        nama_bank=%(_nama_bank)s,
        kode_cabang=%(_kode_cabang)s,
        singkatan=%(_singkatan)s,
        nama_cabang=%(_nama_cabang)s,
        alamat1=%(_alamat1)s,
        alamat2=%(_alamat2)s,
        alamat3=%(_alamat3)s,
        kode_pos=%(_kode_pos)s,
        telepon=%(_telepon)s,
        email=%(_email)s,
        tipe=%(_tipe)s

        where id = %(_id)s"""
    mycursor.execute(query, params)
    print(mycursor._executed)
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
    kode_bank = ""
    kode_cabang = ""
    id = ""
    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')
    if request.form.get('kode_cabang') is not None:
        kode_cabang = request.form.get('kode_cabang')
    if request.form.get('id') is not None:
        id = request.form.get('id')

    params = {
        '_kode_bank': kode_bank,
        '_kode_cabang': kode_cabang,
        '_id': id
    }
    query = """
        delete from tbl_master_bank where id = %(_id)s
    """
   
    mycursor.execute(query, params)
    mydb.commit()
    print(mycursor._executed)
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
# 1. /api/v1/com/master_bank/daftar_bank
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/daftar_bank", methods=["GET"])
def apiMasterDaftarBank():

    query = getMasterDaftarBank()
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
                'kode_bank': row['Kode_Bank'],
                'nama_bank': row['Nama_Bank'],
                'kode_kliring': row['Kode_Kliring']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_bank/detaildaftarbank
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/detaildaftarbank", methods=["POST"])
def apiMasterDaftarBankDetail():
    kode_bank = ""
    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')

    params = {
        'kode_bank': kode_bank
    }
    #where = " where kode_bank = %(kode_bank)s and kode_cabang = %(kode_cabang)s"
    where = " where kode_bank = %(kode_bank)s "
    query = getMasterDaftarBank(where)
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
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
                'kode_kliring': row['Kode_Kliring']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)    
    
# ============================================================================
# 3. /api/v1/com/master_bank/insertdaftarbank
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/insertdaftarbank", methods=["POST"])
def apiMasterDaftarBankInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    kode_bank=""
    nama_bank=""
    kode_kliring=""


    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        nama_bank = request.form.get('nama_bank')
    if request.form.get('kode_kliring') is not None:
        kode_kliring = request.form.get('kode_kliring')
   


    params = {
        '_kode_bank':kode_bank,
        '_nama_bank':nama_bank,
        '_kode_kliring':kode_kliring,
    }
    query = """insert into tbl_bank 
        (kode_bank,
        nama_bank,
        kode_kliring
        ) values (
        %(_kode_bank)s,
        %(_nama_bank)s,
        %(_kode_kliring)s
        
        )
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
# 4. /api/v1/com/master_bank/updatedaftarbank
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/updatedaftarbank", methods=["POST"])
def apiMasterDaftarBankUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    kode_bank=""
    nama_bank=""
    kode_kliring=""


    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        nama_bank = request.form.get('nama_bank')
    if request.form.get('kode_kliring') is not None:
        kode_kliring = request.form.get('kode_kliring')
   


    params = {
        '_kode_bank':kode_bank,
        '_nama_bank':nama_bank,
        '_kode_kliring':kode_kliring,
    }
    query = """update tbl_bank set
        kode_bank=%(_kode_bank)s,
        nama_bank=%(_nama_bank)s,
        kode_kliring=%(_kode_kliring)s

        where kode_bank = %(_kode_bank)s"""
    mycursor.execute(query, params)
    print(mycursor._executed)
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
# 5. /api/v1/com/master_bank/deletedaftarbank
# ============================================================================


@api_master_bank.route("/api/v1/com/master_bank/deletedaftarbank", methods=["POST"])
def apiMasterDaftarBankDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    kode_bank = ""
    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')

    params = {
        '_kode_bank': kode_bank
    }
    query = """
        delete from tbl_bank where kode_bank = %(_kode_bank)s
    """
   
    mycursor.execute(query, params)
    mydb.commit()
    print(mycursor._executed)
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)    