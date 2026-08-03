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
                'depot_id': row['Depot_Id'],
                'nama_pjpur': row['Nama_Pjpur'],
                'pjpur': row['Pjpur'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'telepon': row['Telepon'],
                'email': row['Email']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/master_pjpur/detail
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur/detail", methods=["POST"])
def apidMasterPjpurDetail():
    Depot_Id = ""
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')

    params = {
        'Depot_Id': Depot_Id
    }
    where = " WHERE Depot_Id = %(Depot_Id)s"
    query = getMasterPjpur(where)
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
                'depot_id': row['Depot_Id'],
                'nama_pjpur': row['Nama_Pjpur'],
                'pjpur': row['Pjpur'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'telepon': row['Telepon'],
                'email': row['Email']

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
    Depot_Id = ""
    Nama_Pjpur = ""
    Pjpur = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Telepon = ""
    Email = ""

    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('telepon') is not None:
        Telepon = request.form.get('telepon')
    if request.form.get('email') is not None:
        Email = request.form.get('email')

    params = {
        '_Depot_Id': Depot_Id,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Pjpur': Pjpur,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Telepon': Telepon,
        '_Email': Email

    }
    query = """insert into tbl_master_pjpur
        (Depot_Id,
        Nama_Pjpur,
        Pjpur,
        Alamat1,
        Alamat2,
        Alamat3,
        Telepon,
        Email) Values (
        %(_Depot_Id)s,
        %(_Nama_Pjpur)s,
        %(_Pjpur)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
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
# 4. /api/v1/com/master_pjpur/update
# ============================================================================


@api_master_pjpur.route("/api/v1/com/master_pjpur/update", methods=["POST"])
def apidMasterPjpurUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot_Id = ""
    Nama_Pjpur = ""
    Pjpur = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Telepon = ""
    Email = ""

    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('telepon') is not None:
        Telepon = request.form.get('telepon')
    if request.form.get('email') is not None:
        Email = request.form.get('email')

    params = {
        '_Depot_Id': Depot_Id,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Pjpur': Pjpur,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Telepon': Telepon,
        '_Email': Email
    }
    query = """UPDATE tbl_master_pjpur SET
        Depot_Id=%(_Depot_Id)s,
        Nama_Pjpur=%(_Nama_Pjpur)s,
        Pjpur=%(_Pjpur)s,
        Alamat1=%(_Alamat1)s,
        Alamat2=%(_Alamat2)s,
        Alamat3=%(_Alamat3)s,
        Telepon=%(_Telepon)s,
        Email=%(_Email)s
        WHERE Depot_Id = %(_Depot_Id)s"""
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
    Depot_Id = ""
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')

    params = {
        '_Depot_Id': Depot_Id
    }
    query = """
        Delete FROM tbl_master_pjpur where Depot_Id = %(_Depot_Id)s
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
