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
api_mapping_pjpur = Blueprint(
    'mapping_pjpur', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/mapping_pjpur/list
# ============================================================================


@api_mapping_pjpur.route("/api/v1/com/mapping_pjpur/list", methods=["GET"])
def apiMappingPJPUR():

    query = getMappingPjpur()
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
                'depot_id': row['DEPOT_ID'],
                'kode_rcc': row['KODE_RCC'],
                'kode_depo': row['KODE_DEPO'],
                'bank': row['BANK'],
                'servicer': row['SERVICER']
                
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)        



# ============================================================================
# 2. /api/v1/com/mapping_pjpur/detail
# ============================================================================


@api_mapping_pjpur.route("/api/v1/com/mapping_pjpur/detail", methods=["POST"])
def apiMappingPJPURDetail():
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
   

    query = getMappingPjpur(where)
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
                'depot_id': row['DEPOT_ID'],
                'kode_rcc': row['KODE_RCC'],
                'kode_depo': row['KODE_DEPO'],
                'bank': row['BANK'],
                'servicer': row['SERVICER']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/mapping_pjpur/insert
# ============================================================================


@api_mapping_pjpur.route("/api/v1/com/mapping_pjpur/insert", methods=["POST"])
def apiMappingPJPURInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    depot_id = ""
    kode_rcc = ""
    kode_depo = ""
    bank = ""
    servicer = ""
   

    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('kode_rcc') is not None:
        kode_rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        kode_depo = request.form.get('kode_depo')
    if request.form.get('bank') is not None:
        bank = request.form.get('bank')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')
   

    params = {
        '_depot_id': depot_id,
        '_kode_rcc': kode_rcc,
        '_kode_depo': kode_depo,
        '_bank': bank,
        '_servicer': servicer
    }
    #print(params)
    query = """insert into tbl_mapping_pjpur (
        depot_id,
        kode_rcc,
        kode_depo,
        bank,
        servicer
        )
        values (
        %(_depot_id)s,
        %(_kode_rcc)s,
        %(_kode_depo)s,
        %(_bank)s,
        %(_servicer)s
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
# 4. /api/v1/com/mapping_pjpur/update
# ============================================================================


@api_mapping_pjpur.route("/api/v1/com/mapping_pjpur/update", methods=["POST"])
def apiMappingPJPURUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    
    depot_id = ""
    kode_rcc = ""
    kode_depo = ""
    bank = ""
    servicer = ""
   

    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('kode_rcc') is not None:
        kode_rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        kode_depo = request.form.get('kode_depo')
    if request.form.get('bank') is not None:
        bank = request.form.get('bank')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id,
        '_depot_id': depot_id,
        '_kode_rcc': kode_rcc,
        '_kode_depo': kode_depo,
        '_bank': bank,
        '_servicer': servicer
    }
    query = """update tbl_mapping_pjpur set
        depot_id=%(_depot_id)s,
        kode_rcc=%(_kode_rcc)s,
        kode_depo=%(_kode_depo)s,
        bank=%(_bank)s,
        servicer=%(_servicer)s 
        where id = %(_id)s and depot_id = %(_depot_id)s"""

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
# 5. /api/v1/com/mapping_pjpur/delete
# ============================================================================


@api_mapping_pjpur.route("/api/v1/com/mapping_pjpur/delete", methods=["post"])
def apiMappingPJPURdelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id
    }
    query = """
        delete from tbl_mapping_pjpur where id = %(_id)s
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

