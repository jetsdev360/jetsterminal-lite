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
api_cabang_pooling = Blueprint(
    'cabang_pooling', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/cabang_pooling/list
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/list", methods=["GET"])
def apiCabangPooling():

    query = getCabangPooling()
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
                'kocab_pooling': row['kocab_pooling'],
                'nama_cabang_pooling': row['nama_cabang_pooling'],
                'kode_cabang': row['kode_cabang'],
                'nama_cabang': row['nama_cabang'],
                'depot_id': row['depot_id'],
                'pjpur': row['pjpur'],
                'cut_off_time': row['cut_off_time'],
                'kd_rcc': row['kd_rcc'],
                'nama_rcc': row['nama_rcc'],
                'kd_depo': row['kd_depo'],
                'nama_depo': row['nama_depo']


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/cabang_pooling/detail
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/detail", methods=["POST"])
def apiCabangPoolingDetail():
    id = ""
    where = ""
    params = {}
    if request.form.get('id') is not None:
        id = request.form.get('id')
        where += " and id = %(_id)s"
        params.update({"_id":id})
    if request.form.get('kd_rcc') is not None:
        kd_rcc = request.form.get('kd_rcc')
        where += " and kd_rcc = %(_kd_rcc)s"
        params.update({"_kd_rcc":kd_rcc})
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
        where += " and depot_id = %(_depot_id)s"
        params.update({"_depot_id":depot_id})
    if request.form.get('kd_depo') is not None:
        kd_depo = request.form.get('kd_depo')
        where += " and kd_depo = %(_kd_depo)s"
        params.update({"_kd_depo":kd_depo})
    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')
        where += " and kode_bank = %(_kode_bank)s"
        params.update({"_kode_bank":kode_bank})

    query = getCabangPooling(where)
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
                'kocab_pooling': row['kocab_pooling'],
                'nama_cabang_pooling': row['nama_cabang_pooling'],
                'kode_cabang': row['kode_cabang'],
                'nama_cabang': row['nama_cabang'],
                'depot_id': row['depot_id'],
                'pjpur': row['pjpur'],
                'cut_off_time': row['cut_off_time'],
                'kd_rcc': row['kd_rcc'],
                'nama_rcc': row['nama_rcc'],
                'kd_depo': row['kd_depo'],
                'nama_depo': row['nama_depo']


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/cabang_pooling/insert
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/insert", methods=["POST"])
def apiCabangPoolingInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    kocab_pooling = ""
    nama_cabang_pooling = ""
    kode_cabang = ""
    nama_cabang = ""
    depot_id = ""
    pjpur = ""
    cut_off_time = ""
    kd_rcc = ""
    nama_rcc = ""
    kd_depo = ""
    nama_depo = ""

    if request.form.get('kocab_pooling') is not None:
        kocab_pooling = request.form.get('kocab_pooling')
    if request.form.get('nama_cabang_pooling') is not None:
        nama_cabang_pooling = request.form.get('nama_cabang_pooling')
    if request.form.get('kode_cabang') is not None:
        kode_cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        nama_cabang = request.form.get('nama_cabang')
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        pjpur = request.form.get('pjpur')
    if request.form.get('cut_off_time') is not None:
        cut_off_time = request.form.get('cut_off_time')
    if request.form.get('kd_rcc') is not None:
        kd_rcc = request.form.get('kd_rcc')
    if request.form.get('nama_rcc') is not None:
        nama_rcc = request.form.get('nama_rcc')
    if request.form.get('kd_depo') is not None:
        kd_depo = request.form.get('kd_depo')
    if request.form.get('nama_depo') is not None:
        nama_depo = request.form.get('nama_depo')

    params = {
        '_kocab_pooling': kocab_pooling,
        '_nama_cabang_pooling': nama_cabang_pooling,
        '_kode_cabang': kode_cabang,
        '_nama_cabang': nama_cabang,
        '_depot_id': depot_id,
        '_pjpur': pjpur,
        '_cut_off_time': cut_off_time,
        '_kd_rcc': kd_rcc,
        '_nama_rcc': nama_rcc,
        '_kd_depo': kd_depo,
        '_nama_depo': nama_depo
    }
    #print(params)
    query = """insert into tbl_cabang_pooling (
        kocab_pooling,
        nama_cabang_pooling,
        kode_cabang,
        nama_cabang,
        depot_id,
        pjpur,
        cut_off_time,
        kd_rcc,
        nama_rcc,
        kd_depo,
        nama_depo
        )
        values (
        %(_kocab_pooling)s,
        %(_nama_cabang_pooling)s,
        %(_kode_cabang)s,
        %(_nama_cabang)s,
        %(_depot_id)s,
        %(_pjpur)s,
        %(_cut_off_time)s,
        %(_kd_rcc)s,
        %(_nama_rcc)s,
        %(_kd_depo)s,
        %(_nama_depo)s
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
# 4. /api/v1/com/cabang_pooling/update
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/update", methods=["POST"])
def apiCabangPoolingUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    
    kocab_pooling = ""
    nama_cabang_pooling = ""
    kode_cabang = ""
    nama_cabang = ""
    depot_id = ""
    pjpur = ""
    cut_off_time = ""
    kd_rcc = ""
    nama_rcc = ""
    kd_depo = ""
    nama_depo = ""

    if request.form.get('kocab_pooling') is not None:
        kocab_pooling = request.form.get('kocab_pooling')
    if request.form.get('nama_cabang_pooling') is not None:
        nama_cabang_pooling = request.form.get('nama_cabang_pooling')
    if request.form.get('kode_cabang') is not None:
        kode_cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        nama_cabang = request.form.get('nama_cabang')
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        pjpur = request.form.get('pjpur')
    if request.form.get('cut_off_time') is not None:
        cut_off_time = request.form.get('cut_off_time')
    if request.form.get('kd_rcc') is not None:
        kd_rcc = request.form.get('kd_rcc')
    if request.form.get('nama_rcc') is not None:
        nama_rcc = request.form.get('nama_rcc')
    if request.form.get('kd_depo') is not None:
        kd_depo = request.form.get('kd_depo')
    if request.form.get('nama_depo') is not None:
        nama_depo = request.form.get('nama_depo')
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id,
        '_kocab_pooling': kocab_pooling,
        '_nama_cabang_pooling': nama_cabang_pooling,
        '_kode_cabang': kode_cabang,
        '_nama_cabang': nama_cabang,
        '_depot_id': depot_id,
        '_pjpur': pjpur,
        '_cut_off_time': cut_off_time,
        '_kd_rcc': kd_rcc,
        '_nama_rcc': nama_rcc,
        '_kd_depo': kd_depo,
        '_nama_depo': nama_depo
    }
    query = """update tbl_cabang_pooling set
        kocab_pooling=%(_kocab_pooling)s,
        nama_cabang_pooling=%(_nama_cabang_pooling)s,
        kode_cabang=%(_kode_cabang)s,
        nama_cabang=%(_nama_cabang)s,
        depot_id=%(_depot_id)s,
        pjpur=%(_pjpur)s,
        cut_off_time=%(_cut_off_time)s,
        kd_rcc=%(_kd_rcc)s,
        nama_rcc=%(_nama_rcc)s,
        kd_depo=%(_kd_depo)s,
        nama_depo=%(_nama_depo)s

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
# 5. /api/v1/com/cabang_pooling/delete
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/cabang_pooling/delete", methods=["post"])
def apicabangpoolingdelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id
    }
    query = """
        delete from tbl_cabang_pooling where id = %(_id)s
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
# 2. /api/v1/com/master_cabang_pooling/detail
# ============================================================================


@api_cabang_pooling.route("/api/v1/com/master_cabang_pooling/master", methods=["POST"])
def apiMasterCabangPooling():
    where = ""
    params = {}

    if request.form.get('kd_rcc') is not None:
        kd_rcc = request.form.get('kd_rcc')
        where += " and cp.kd_rcc = %(_kd_rcc)s"
        params.update({"_kd_rcc":kd_rcc})
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
        where += " and cp.depot_id = %(_depot_id)s"
        params.update({"_depot_id":depot_id})
    if request.form.get('kd_depo') is not None:
        kd_depo = request.form.get('kd_depo')
        where += " and cp.kd_depo = %(_kd_depo)s"
        params.update({"_kd_depo":kd_depo})
    if request.form.get('kode_bank') is not None:
        kode_bank = request.form.get('kode_bank')
        where += " and mb.kode_bank = %(_kode_bank)s"
        params.update({"_kode_bank":kode_bank})

    query = getMasterCabangPooling(where)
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
                'kode_bank': row['kode_bank'],
                'nama_bank': row['nama_bank'],
                'kd_rcc': row['kd_rcc'],
                'nama_cabang_pooling': row['nama_cabang_pooling'],
                'kd_depo': row['kd_depo'],
                'nama_cabang': row['nama_cabang'],
                'depot_id': row['depot_id'],
                'nama_pjpur': row['nama_pjpur'],
                'pjpur': row['pjpur']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)