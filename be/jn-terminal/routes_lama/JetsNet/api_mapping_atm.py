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
api_mapping_atm = Blueprint(
    'mapping_atm', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/mapping_atm/list
# ============================================================================


@api_mapping_atm.route("/api/v1/com/mapping_atm/list", methods=["GET"])
def apiMappingAtm():

    query = getMappingAtm()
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
                'tid': row['tid'],
                'bank': row['bank'],
                'denom': row['denom'],
                'max_nominal': row['max_nominal'],
                'merk': row['merk'],
                'kode_cabang': row['kode_cabang'],
                'nama_cabang': row['nama_cabang'],
                'depot_id': row['depot_id']
                
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)        



# ============================================================================
# 2. /api/v1/com/mapping_atm/detail
# ============================================================================


@api_mapping_atm.route("/api/v1/com/mapping_atm/detail", methods=["POST"])
def apiMappingAtmDetail():
    id = ""
    where = ""
    params = {}
    if request.form.get('id') is not None:
        id = request.form.get('id')
        where += " and id = %(_id)s"
        params.update({"_id":id})
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
        where += " and depot_id = %(_depot_id)s"
        params.update({"_depot_id":depot_id})
   

    query = getMappingAtm(where)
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
                'tid': row['tid'],
                'bank': row['bank'],
                'denom': row['denom'],
                'max_nominal': row['max_nominal'],
                'merk': row['merk'],
                'kode_cabang': row['kode_cabang'],
                'nama_cabang': row['nama_cabang'],
                'depot_id': row['depot_id']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/mapping_atm/insert
# ============================================================================


@api_mapping_atm.route("/api/v1/com/mapping_atm/insert", methods=["POST"])
def apiMappingAtmInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    tid = ""
    bank = ""
    denom = ""
    max_nominal = ""
    merk = ""
    kode_cabang = ""
    nama_cabang = ""
    depot_id = ""
   

    if request.form.get('tid') is not None:
        tid = request.form.get('tid')
    if request.form.get('bank') is not None:
        bank = request.form.get('bank')
    if request.form.get('denom') is not None:
        denom = request.form.get('denom')
    if request.form.get('max_nominal') is not None:
        max_nominal = request.form.get('max_nominal')
    if request.form.get('merk') is not None:
        merk = request.form.get('merk')
    if request.form.get('kode_cabang') is not None:
        kode_cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        nama_cabang = request.form.get('nama_cabang')
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
   

    params = {
        '_tid': tid,
        '_bank': bank,
        '_denom': denom,
        '_max_nominal': max_nominal,
        '_merk': merk,
        '_kode_cabang': kode_cabang,
        '_nama_cabang': nama_cabang,
        '_depot_id': depot_id
    }
    #print(params)
    query = """insert into tbl_mapping_atm (
        tid,
        bank,
        denom,
        max_nominal,
        merk,
        kode_cabang,
        nama_cabang,
        depot_id
        )
        values (
        %(_tid)s,
        %(_bank)s,
        %(_denom)s,
        %(_max_nominal)s,
        %(_merk)s,
        %(_kode_cabang)s,
        %(_nama_cabang)s,
        %(_depot_id)s
            )"""
            
    try:
        mycursor.execute(query, params)
        #print(mycursor._executed)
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
# 4. /api/v1/com/mapping_atm/update
# ============================================================================


@api_mapping_atm.route("/api/v1/com/mapping_atm/update", methods=["POST"])
def apiMappingAtmUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    
    tid = ""
    bank = ""
    denom = ""
    max_nominal = ""
    merk = ""
    kode_cabang = ""
    nama_cabang = ""
    depot_id = ""
   

    if request.form.get('tid') is not None:
        tid = request.form.get('tid')
    if request.form.get('bank') is not None:
        bank = request.form.get('bank')
    if request.form.get('denom') is not None:
        denom = request.form.get('denom')
    if request.form.get('max_nominal') is not None:
        max_nominal = request.form.get('max_nominal')
    if request.form.get('merk') is not None:
        merk = request.form.get('merk')
    if request.form.get('kode_cabang') is not None:
        kode_cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        nama_cabang = request.form.get('nama_cabang')
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id,
        '_tid': tid,
        '_bank': bank,
        '_denom': denom,
        '_max_nominal': max_nominal,
        '_merk': merk,
        '_kode_cabang': kode_cabang,
        '_nama_cabang': nama_cabang,
        '_depot_id': depot_id
    }
    query = """update tbl_mapping_atm set
        tid=%(_tid)s,
        bank=%(_bank)s,
        denom=%(_denom)s,
        max_nominal=%(_max_nominal)s,
        merk=%(_merk)s,
        kode_cabang=%(_kode_cabang)s,
        nama_cabang=%(_nama_cabang)s,
        depot_id=%(_depot_id)s
        where id = %(_id)s """

    mycursor.execute(query, params)
    #print(mycursor._executed)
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
# 5. /api/v1/com/mapping_atm/delete
# ============================================================================


@api_mapping_atm.route("/api/v1/com/mapping_atm/delete", methods=["post"])
def apiMappingAtmdelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id
    }
    query = """
        delete from tbl_mapping_atm where id = %(_id)s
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

