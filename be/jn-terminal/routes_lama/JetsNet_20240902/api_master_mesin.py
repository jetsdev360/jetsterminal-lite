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
api_master_mesin = Blueprint(
    'master_mesin', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/master_mesin/list
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/list", methods=["GET"])
def apidMasterMesin():

    query = getMasterMesin()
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
                'cashpoint_id': row['Cashpoint_id'],
                'bank': row['Bank'],
                'merk': row['Merk'],
                'jenis': row['Jenis'],
                'denom': row['Denom'],
                'lembar': row['Lembar'],
                'max_nominal': row['Max_Nominal'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'depot_id': row['Depot_Id']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/master_mesin/detail
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/detail", methods=["POST"])
def apidMasterMesinDetail():
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')

    params = {
        'Cashpoint_id': Cashpoint_id
    }
    where = " WHERE Cashpoint_id = %(Cashpoint_id)s"
    query = getMasterMesin(where)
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
                'cashpoint_id': row['Cashpoint_id'],
                'bank': row['Bank'],
                'merk': row['Merk'],
                'jenis': row['Jenis'],
                'denom': row['Denom'],
                'lembar': row['Lembar'],
                'max_nominal': row['Max_Nominal'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'depot_id': row['Depot_Id']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/master_mesin/insert
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/insert", methods=["POST"])
def apidMasterMesinInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    Bank = ""
    Merk = ""
    Jenis = ""
    Denom = ""
    Lembar = ""
    Max_Nominal = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Depot_Id = ""


    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    if request.form.get('bank') is not None:
        Bank = request.form.get('bank')
    if request.form.get('merk') is not None:
        Merk = request.form.get('merk')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('max_nominal') is not None:
        Max_Nominal = request.form.get('max_nominal')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')

    params = {
        '_Cashpoint_id': Cashpoint_id,
        '_Bank': Bank,
        '_Merk': Merk,
        '_Jenis': Jenis,
        '_Denom': Denom,
        '_Lembar': Lembar,
        '_Max_Nominal': Max_Nominal,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Depot_Id': Depot_Id

    }
    query = """insert into tbl_master_mesin
        (Cashpoint_id,
        Bank,
        Merk,
        Jenis,
        Denom,
        Lembar,
        Max_Nominal,
        Alamat1,
        Alamat2,
        Alamat3,
        Kode_Pos,
        Depot_Id) Values (
        %(_Cashpoint_id)s,
        %(_Bank)s,
        %(_Merk)s,
        %(_Jenis)s,
        %(_Denom)s,
        %(_Lembar)s,
        %(_Max_Nominal)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_Kode_Pos)s,
        %(_Depot_Id)s) 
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
# 4. /api/v1/com/master_mesin/update
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/update", methods=["POST"])
def apidMasterMesinUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    Bank = ""
    Merk = ""
    Jenis = ""
    Denom = ""
    Lembar = ""
    Max_Nominal = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Depot_Id = ""


    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    if request.form.get('bank') is not None:
        Bank = request.form.get('bank')
    if request.form.get('merk') is not None:
        Merk = request.form.get('merk')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('max_nominal') is not None:
        Max_Nominal = request.form.get('max_nominal')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')

    params = {
        '_Cashpoint_id': Cashpoint_id,
        '_Bank': Bank,
        '_Merk': Merk,
        '_Jenis': Jenis,
        '_Denom': Denom,
        '_Lembar': Lembar,
        '_Max_Nominal': Max_Nominal,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Depot_Id': Depot_Id

    }
    query = """UPDATE tbl_master_mesin SET
        Cashpoint_id=%(_Cashpoint_id)s,
        Bank=%(_Bank)s,
        Merk=%(_Merk)s,
        Jenis=%(_Jenis)s,
        Denom=%(_Denom)s,
        Lembar=%(_Lembar)s,
        Max_Nominal=%(_Max_Nominal)s,
        Alamat1=%(_Alamat1)s,
        Alamat2=%(_Alamat2)s,
        Alamat3=%(_Alamat3)s,
        Kode_Pos=%(_Kode_Pos)s,
        Depot_Id=%(_Depot_Id)s
        WHERE Cashpoint_id = %(_Cashpoint_id)s"""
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
# 5. /api/v1/com/master_mesin/delete
# ============================================================================


@api_master_mesin.route("/api/v1/com/master_mesin/delete", methods=["POST"])
def apidMasterMesinDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    params = {
        '_Cashpoint_id': Cashpoint_id
    }
    query = """
        Delete FROM tbl_master_mesin where Cashpoint_id = %(_Cashpoint_id)s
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
