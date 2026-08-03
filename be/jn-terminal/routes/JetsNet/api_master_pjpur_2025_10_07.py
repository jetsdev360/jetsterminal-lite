from flask import Blueprint, redirect, render_template, url_for, session, request, jsonify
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
api_master_pjpur = Blueprint(
    'master_pjpur', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/master_pjpur/list
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur/list", methods=["GET"])
def apidMasterPjpur():

    query = getMasterPjpur()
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
                'depot_id': row['depot_id'],
                'nama_pjpur': row['nama_pjpur'],
                'pjpur': row['pjpur'],
                'alamat1': row['alamat1'],
                'alamat2': row['alamat2'],
                'alamat3': row['alamat3'],
                'telepon': row['telepon'],
                'email': row['email'],
                'depot': row['depot'],
                'bank': row['bank'],
                'sentra_kas': row['sentra_kas'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_pjpur_pusat/list
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur_pusat/list", methods=["GET"])
def apidMasterPjpurPusat():

    query = getMasterPjpurPusat()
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
                'servicer': row['servicer'],
                'servicer_name': row['servicer_name'],
                'depot': row['depot'],
                'depot_name': row['depot_name'],
                'alamat': row['alamat'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_pjpur_pusat/listServicer
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur_pusat/listServicer", methods=["GET"])
def apidMasterPjpurPusatServicer():

    query = getMasterPjpurPusatServicer()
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
                'servicer': row['servicer'],
                'servicer_name': row['servicer_name'],
                'depot': row['depot'],
                'depot_name': row['depot_name'],
                'alamat': row['alamat'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# depotLock
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur_pusat/listLock", methods=["POST"])
def apidMasterPjpurPusatServicerLock():
    Servicer = ""
    if request.form.get('servicer') is not None:
        Servicer = request.form.get('servicer')
    params = {
        '_Servicer': Servicer
    }
    where = "where Servicer =  %(_Servicer)s"
    query = getMasterPjpurPusat(where)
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
# 2. /api/v1/com/master_pjpur/detail
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur/detail", methods=["POST"])
def apidMasterPjpurDetail():
    depot_id = ""
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')

    params = {
        'depot_id': depot_id
    }
    where = " where depot_id = %(depot_id)s"
    query = getMasterPjpur(where)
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
                'depot_id': row['depot_id'],
                'nama_pjpur': row['nama_pjpur'],
                'pjpur': row['pjpur'],
                'alamat1': row['alamat1'],
                'alamat2': row['alamat2'],
                'alamat3': row['alamat3'],
                'telepon': row['telepon'],
                'email': row['email'],
                'depot': row['depot'],
                'bank': row['bank'],
                'sentra_kas': row['sentra_kas'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/master_pjpur/insert
# ============================================================================
@api_master_pjpur.route("/api/v1/com/master_pjpur/insert", methods=["POST"])
def apidMasterPjpurInsert():
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    data = request.form.to_dict()
    params = {
        '_depot_id': data.get('depot_id', ''),
        '_nama_pjpur': data.get('nama_pjpur', ''),
        '_pjpur': data.get('pjpur', ''),
        '_alamat1': data.get('alamat1', ''),
        '_alamat2': data.get('alamat2', ''),
        '_alamat3': data.get('alamat3', ''),
        '_telepon': data.get('telepon', ''),
        '_email': data.get('email', ''),
        '_depot': data.get('depot', ''),
        '_bank': data.get('bank', ''),
        '_sentra_kas': data.get('sentra_kas', '')
    }

    query = """
    INSERT INTO tbl_master_pjpur
    (depot_id, nama_pjpur, pjpur, alamat1, alamat2, alamat3, telepon, email, depot, bank, sentra_kas)
    VALUES
    (%(_depot_id)s, %(_nama_pjpur)s, %(_pjpur)s, %(_alamat1)s, %(_alamat2)s, %(_alamat3)s, %(_telepon)s, %(_email)s, %(_depot)s, %(_bank)s, %(_sentra_kas)s)
    """
    print(query,params)
    try:
        mycursor.execute(query, params)
        mydb.commit()
        rc = mycursor.rowcount
        stat = 'success' if rc > 0 else 'failed'
    except Exception as e:
        mydb.rollback()
        stat = 'failed'
        print(f"Error: {e}")

    mydb.close()
    res = {'status': stat}
    return jsonify(res)


# ============================================================================
# 4. /api/v1/com/master_pjpur/update
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur/update", methods=["POST"])
def apidMasterPjpurUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    depot_id = ""
    nama_pjpur = ""
    pjpur = ""
    alamat1 = ""
    alamat2 = ""
    alamat3 = ""
    telepon = ""
    email = ""
    depot = ""
    bank = ""
    sentra_kas = ""

    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        nama_pjpur = request.form.get('nama_pjpur')
    if request.form.get('pjpur') is not None:
        pjpur = request.form.get('pjpur')
    if request.form.get('alamat1') is not None:
        alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        alamat3 = request.form.get('alamat3')
    if request.form.get('telepon') is not None:
        telepon = request.form.get('telepon')
    if request.form.get('email') is not None:
        email = request.form.get('email')
    if request.form.get('depot') is not None:
        depot = request.form.get('depot')
    if request.form.get('bank') is not None:
        bank = request.form.get('bank')
    if request.form.get('sentra_kas') is not None:
        sentra_kas = request.form.get('sentra_kas')    

    params = {
        '_depot_id': depot_id,
        '_nama_pjpur': nama_pjpur,
        '_pjpur': pjpur,
        '_alamat1': alamat1,
        '_alamat2': alamat2,
        '_alamat3': alamat3,
        '_telepon': telepon,
        '_email': email,
        '_depot': depot,
        '_bank': bank,
        '_sentra_kas': sentra_kas
    }
    query = """update tbl_master_pjpur set
        depot_id=%(_depot_id)s,
        nama_pjpur=%(_nama_pjpur)s,
        pjpur=%(_pjpur)s,
        alamat1=%(_alamat1)s,
        alamat2=%(_alamat2)s,
        alamat3=%(_alamat3)s,
        telepon=%(_telepon)s,
        email=%(_email)s,
        depot=%(_depot)s,
        bank=%(_bank)s,
        sentra_kas=%(_sentra_kas)s
        where depot_id = %(_depot_id)s"""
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
# 5. /api/v1/com/master_pjpur/delete
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur/delete", methods=["POST"])
def apidMasterPjpurDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    depot_id = ""
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')

    params = {
        '_depot_id': depot_id
    }
    query = """
        delete from tbl_master_pjpur where depot_id = %(_depot_id)s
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
    
#=======================================================================================================================
# ============================================================================
# 2. /api/v1/com/master_pjpur_pusat/detail
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur_pusat/detail", methods=["POST"])
def apidMasterPjpurDetailPusat():
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')

    params = {
        'id': id
    }
    where = " where id = %(id)s"
    query = getMasterPjpurPusat(where)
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
                'id': row['id'],
                'servicer': row['servicer'],
                'servicer_name': row['servicer_name'],
                'depot': row['depot'],
                'depot_name': row['depot_name'],
                'alamat': row['alamat'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/master_pjpur_pusat/insert
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur_pusat/insert", methods=["POST"])
def apidMasterPjpurInsertPusat():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    servicer = ""
    servicer_name = ""
    depot = ""
    depot_name = ""
    alamat = ""

    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')    
    if request.form.get('servicer_name') is not None:
        servicer_name = request.form.get('servicer_name')
    if request.form.get('depot') is not None:
        depot = request.form.get('depot')
    if request.form.get('depot_name') is not None:
        depot_name = request.form.get('depot_name')
    if request.form.get('alamat') is not None:
        alamat = request.form.get('alamat')

    params = {
        '_servicer': servicer,
        '_servicer_name': servicer_name,
        '_depot': depot,
        '_depot_name': depot_name,
        '_alamat': alamat

    }
    query = """insert into tbl_master_pjpur_pusat
        (servicer,
        servicer_name,
        depot,
        depot_name,
        alamat) values (
        %(_servicer)s,
        %(_servicer_name)s,
        %(_depot)s,
        %(_depot_name)s,
        %(_alamat)s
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
# 4. /api/v1/com/master_pjpur_pusat/update
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur_pusat/update", methods=["POST"])
def apidMasterPjpurUpdatePusat():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    servicer = ""
    servicer_name = ""
    depot = ""
    depot_name = ""
    alamat = ""

    if request.form.get('id') is not None:
        id = request.form.get('id')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')    
    if request.form.get('servicer_name') is not None:
        servicer_name = request.form.get('servicer_name')
    if request.form.get('depot') is not None:
        depot = request.form.get('depot')
    if request.form.get('depot_name') is not None:
        depot_name = request.form.get('depot_name')
    if request.form.get('alamat') is not None:
        alamat = request.form.get('alamat')

    params = {
        '_id': id,
        '_servicer': servicer,
        '_servicer_name': servicer_name,
        '_depot': depot,
        '_depot_name': depot_name,
        '_alamat': alamat
    }
    query = """update tbl_master_pjpur_pusat set
        servicer=%(_servicer)s,
        servicer_name=%(_servicer_name)s,
        depot=%(_depot)s,
        depot_name=%(_depot_name)s,
        alamat=%(_alamat)s
        where id = %(_id)s"""
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    print(mycursor._executed)
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 5. /api/v1/com/master_pjpur_pusat/delete
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur_pusat/delete", methods=["POST"])
def apidMasterPjpurDeletePusat():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')

    params = {
        '_id': id
    }
    query = """
        delete from tbl_master_pjpur_pusat where id = %(_id)s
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
