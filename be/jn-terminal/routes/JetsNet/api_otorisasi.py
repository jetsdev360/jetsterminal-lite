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
from model.model_master import *
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_otorisasi = Blueprint(
    'otorisasi', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/otorisasi/list
# ============================================================================


@api_otorisasi.route("/api/v1/com/otorisasi/list", methods=["GET"])
def apiOtorisasi():

    query = getOtorisasi()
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
                'id': row['id'],
                'menu': row['menu'],
                'status': row['status'],
                'deskripsi': row['deskripsi'],
                'servicer': row['servicer'],
                'depot': row['depot'],
                'date_start': str(row['date_start']),
                'date_end': str(row['date_end'])
                
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)        



# ============================================================================
# 2. /api/v1/com/otorisasi/detail
# ============================================================================


@api_otorisasi.route("/api/v1/com/otorisasi/detail", methods=["POST"])
def apiOtorisasiDetail():
    id = ""
    where = ""
    params = {}
    if request.form.get('id') is not None:
        id = request.form.get('id')
        where += " and id = %(_id)s"
        params.update({"_id":id})
    if request.form.get('menu') is not None:
        menu = request.form.get('menu')
        where += " and menu = %(_menu)s"
        params.update({"_menu":menu})
   

    query = getOtorisasi(where)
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
                'id': row['id'],
                'menu': row['menu'],
                'status': row['status'],
                'deskripsi': row['deskripsi'],
                'servicer': row['servicer'],
                'depot': row['depot'],
                'date_start': str(row['date_start']),
                'date_end': str(row['date_end'])

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/otorisasi/insert
# ============================================================================


@api_otorisasi.route("/api/v1/com/otorisasi/insert", methods=["POST"])
def apiOtorisasiInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    menu = ""
    status = ""
    deskripsi = ""
    servicer = ""
    depot = ""
    date_start = ""
    date_end = ""
   

    if request.form.get('menu') is not None:
        menu = request.form.get('menu')
    if request.form.get('status') is not None:
        status = request.form.get('status')
    if request.form.get('deskripsi') is not None:
        deskripsi = request.form.get('deskripsi')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')
    if request.form.get('depot') is not None:
        depot = request.form.get('depot')
    if request.form.get('date_start') is not None:
        date_start = request.form.get('date_start')
    if request.form.get('date_end') is not None:
        date_end = request.form.get('date_end')

    params = {
        '_menu': menu,
        '_status': status,
        '_deskripsi': deskripsi,
        '_servicer': servicer,
        '_depot': depot,
        '_date_start': date_start,
        '_date_end': date_end
    }
    #print(params)
    query = """insert into tbl_master_setting (
        menu,
        status,
        deskripsi,
        servicer,
        depot,
        date_start,
        date_end
        )
        values (
        %(_menu)s,
        %(_status)s,
        %(_deskripsi)s,
        %(_servicer)s,
        %(_depot)s,
        %(_date_start)s,
        %(_date_end)s
            )"""
            
    try:
        mycursor.execute(query, params)
        print(mycursor._executed)
        mydb.commit()
        rc = mycursor.rowcount
        if rc == 0:
            stat = 'failed'
        else:
            stat = 'success'
    except :
        stat = 'failed'
    finally:
        mydb.close()
    
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)


# ============================================================================
# 4. /api/v1/com/otorisasi/update
# ============================================================================


@api_otorisasi.route("/api/v1/com/otorisasi/update", methods=["POST"])
def apiOtorisasiUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    
    menu = ""
    status = ""
    deskripsi = ""
    servicer = ""
    depot = ""
    date_start = ""
    date_end = ""
   

    if request.form.get('id') is not None:
        id = request.form.get('id')
    if request.form.get('menu') is not None:
        menu = request.form.get('menu')     
    if request.form.get('status') is not None:
        status = request.form.get('status')
    if request.form.get('deskripsi') is not None:
        deskripsi = request.form.get('deskripsi')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')
    if request.form.get('depot') is not None:
        depot = request.form.get('depot')
    if request.form.get('date_start') is not None:
        date_start = request.form.get('date_start')
    if request.form.get('date_end') is not None:
        date_end = request.form.get('date_end')    
        
   
    params = {
        '_id': id,
        '_menu': menu,
        '_status': status,
        '_deskripsi': deskripsi,
        '_servicer': servicer,
        '_depot': depot,
        '_date_start': date_start,
        '_date_end': date_end
    }
    query = """update tbl_master_setting set
        menu=%(_menu)s,
        status=%(_status)s,
        deskripsi=%(_deskripsi)s,
        servicer=%(_servicer)s,
        depot=%(_depot)s,
        date_start=%(_date_start)s,
        date_end=%(_date_end)s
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
# 5. /api/v1/com/otorisasi/delete
# ============================================================================


@api_otorisasi.route("/api/v1/com/otorisasi/delete", methods=["post"])
def apiOtorisasidelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id
    }
    query = """
        delete from tbl_master_setting where id = %(_id)s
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
# 1. /api/v1/com/otorisasi_kordinator/list
# ============================================================================


@api_otorisasi.route("/api/v1/com/otorisasi_kordinator/list", methods=["GET"])
def apiOtorisasiKordinator():

    query = getOtorisasiKordinator()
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
                'id': row['id'],
                'kordinator_id': row['kordinator_id'],
                'anggota_id': row['anggota_id'],
                'role': row['role'],
                'kordinator_name': row['kordinator_name'],
                'anggota_name': row['anggota_name'],
                'nama_cabang': row['nama_cabang'],
                'kode_cabang': row['kode_cabang'],
                'servicer': row['servicer'],
                'servicer_name': row['servicer_name']
                
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
    
    
# ============================================================================
# 3. /api/v1/com/otorisasi_kordinator/insert
# ============================================================================


@api_otorisasi.route("/api/v1/com/otorisasi_kordinator/insert", methods=["POST"])
def apiOtorisasiKordinatorInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    role = ""
    kordinator_id = ""
    anggota_id = ""
   

    if request.form.get('role') is not None:
        role = request.form.get('role')
    if request.form.get('kordinator_id') is not None:
        kordinator_id = request.form.get('kordinator_id')
    if request.form.get('anggota_id') is not None:
        anggota_id = request.form.get('anggota_id')
  

    params = {
        '_role': role,
        '_kordinator_id': kordinator_id,
        '_anggota_id': anggota_id
    }
    #print(params)
    query = """insert into tbl_kordinator (
        role,
        kordinator_id,
        anggota_id
        )
        values (
        %(_role)s,
        %(_kordinator_id)s,
        %(_anggota_id)s
            )"""
            
    try:
        mycursor.execute(query, params)
        print(mycursor._executed)
        mydb.commit()
        rc = mycursor.rowcount
        if rc == 0:
            stat = 'failed'
        else:
            stat = 'success'
    except :
        stat = 'failed'
    finally:
        mydb.close()
    
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)
    
    
# ============================================================================
# 2. /api/v1/com/otorisasi_kordinator/detail
# ============================================================================


@api_otorisasi.route("/api/v1/com/otorisasi_kordinator/detail", methods=["POST"])
def apiOtorisasiKordinatorDetail():
    id = ""
    where = ""
    params = {}
    if request.form.get('id') is not None:
        id = request.form.get('id')
        where += " and id = %(_id)s"
        params.update({"_id":id})
   

    query = getOtorisasiKordinator(where)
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
                'id': row['id'],
                'role': row['role'],
                'kordinator_id': row['kordinator_id'],
                'anggota_id': row['anggota_id'],
                'kordinator_name': row['kordinator_name'],
                'anggota_name': row['anggota_name'],
                'servicer': row['servicer'],
                'servicer_name': row['servicer_name'],
                'kode_cabang': row['kode_cabang'],
                'nama_cabang': row['nama_cabang']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)    
    
    
# ============================================================================
# 5. /api/v1/com/otorisasi_kordinator/delete
# ============================================================================


@api_otorisasi.route("/api/v1/com/otorisasi_kordinator/delete", methods=["post"])
def apiOtorisasiKordinatordelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id
    }
    query = """
        delete from tbl_kordinator where id = %(_id)s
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