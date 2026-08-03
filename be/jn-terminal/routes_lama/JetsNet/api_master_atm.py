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
api_master_atm = Blueprint(
    'master_atm', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/master_atm/list
# ============================================================================


@api_master_atm.route("/api/v1/com/master_atm/list", methods=["GET"])
def apiMasterAtm():

    query = getMasterAtm()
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
                'cashpoint_id': row['Cashpoint_id'],
                'alamatb1': row['AlamatB1'],
                'kode_bank': row['Kode_Bank'],
                'nama_bank': row['Nama_Bank'],
                'kode_cabang': row['Kode_Cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'singkatan': row['Singkatan'],
                'alamatb2': row['AlamatB2'],
                'alamatb3': row['AlamatB3'],
                'merk': row['Merk'],
                'jenis': row['Jenis'],
                'denom': row['Denom'],
                'lembar': row['Lembar'],
                'max_nominal': row['Max_Nominal'],
                'alamata1': row['AlamatA1'],
                'alamata2': row['AlamatA2'],
                'alamata3': row['AlamatA3'],
                'kodeposa': row['KodePosA'],
                'depot_id': row['Depot_Id'],
                'nama_pjpur': row['Nama_Pjpur'],
                'pjpur': row['Pjpur'],
                'alamatp1': row['AlamatP1'],
                'alamatp2': row['AlamatP2'],
                'alamatp3': row['AlamatP3'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/master_atm/detail
# ============================================================================


@api_master_atm.route("/api/v1/com/master_atm/detail", methods=["POST"])
def apiMasterAtmDetail():
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')

    params = {
        'Cashpoint_id': Cashpoint_id
    }
    logging.fatal(params)
    where = " WHERE Cashpoint_id = %(Cashpoint_id)s"
    query = getMasterAtm(where)
    logging.fatal(query)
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
                'cashpoint_id': row['Cashpoint_id'],
                'alamatb1': row['AlamatB1'],
                'kode_bank': row['Kode_Bank'],
                'nama_bank': row['Nama_Bank'],
                'kode_cabang': row['Kode_Cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'singkatan': row['Singkatan'],
                'alamatb2': row['AlamatB2'],
                'alamatb3': row['AlamatB3'],
                'merk': row['Merk'],
                'jenis': row['Jenis'],
                'denom': row['Denom'],
                'lembar': row['Lembar'],
                'max_nominal': row['Max_Nominal'],
                'alamata1': row['AlamatA1'],
                'alamata2': row['AlamatA2'],
                'alamata3': row['AlamatA3'],
                'kodeposa': row['KodePosA'],
                'depot_id': row['Depot_Id'],
                'nama_pjpur': row['Nama_Pjpur'],
                'pjpur': row['Pjpur'],
                'alamatp1': row['AlamatP1'],
                'alamatp2': row['AlamatP2'],
                'alamatp3': row['AlamatP3'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/master_atm/insert
# ============================================================================


@api_master_atm.route("/api/v1/com/master_atm/insert", methods=["POST"])
def apiMasterAtmInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    AlamatB1 = ""
    Kode_Bank = ""
    Nama_Bank = ""
    Kode_Cabang = ""
    Nama_Cabang = ""
    Singkatan = ""
    AlamatB2 = ""
    AlamatB3 = ""
    Merk = ""
    Jenis = ""
    Denom = ""
    Lembar = ""
    Max_Nominal = ""
    AlamatA1 = ""
    AlamatA2 = ""
    AlamatA3 = ""
    KodePosA = ""
    Depot_Id = ""
    Nama_Pjpur = ""
    Pjpur = ""
    AlamatP1 = ""
    AlamatP2 = ""
    AlamatP3 = ""

    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    if request.form.get('alamatb1') is not None:
        AlamatB1 = request.form.get('alamatb1')
    if request.form.get('kode_bank') is not None:
        Kode_Bank = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('singkatan') is not None:
        Singkatan = request.form.get('singkatan')
    if request.form.get('alamatb2') is not None:
        AlamatB2 = request.form.get('alamatb2')
    if request.form.get('alamatb3') is not None:
        AlamatB3 = request.form.get('alamatb3')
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
    if request.form.get('alamata1') is not None:
        AlamatA1 = request.form.get('alamata1')
    if request.form.get('alamata2') is not None:
        AlamatA2 = request.form.get('alamata2')
    if request.form.get('alamata3') is not None:
        AlamatA3 = request.form.get('alamata3')
    if request.form.get('kodeposa') is not None:
        KodePosA = request.form.get('kodeposa')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('alamatp1') is not None:
        AlamatP1 = request.form.get('alamatp1')
    if request.form.get('alamatp2') is not None:
        AlamatP2 = request.form.get('alamatp2')
    if request.form.get('alamatp3') is not None:
        AlamatP3 = request.form.get('alamatp3')

    params = {
        '_Cashpoint_id': Cashpoint_id,
        '_AlamatB1': AlamatB1,
        '_Kode_Bank': Kode_Bank,
        '_Nama_Bank': Nama_Bank,
        '_Kode_Cabang': Kode_Cabang,
        '_Nama_Cabang': Nama_Cabang,
        '_Singkatan': Singkatan,
        '_AlamatB2': AlamatB2,
        '_AlamatB3': AlamatB3,
        '_Merk': Merk,
        '_Jenis': Jenis,
        '_Denom': Denom,
        '_Lembar': Lembar,
        '_Max_Nominal': Max_Nominal,
        '_AlamatA1': AlamatA1,
        '_AlamatA2': AlamatA2,
        '_AlamatA3': AlamatA3,
        '_KodePosA': KodePosA,
        '_Depot_Id': Depot_Id,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Pjpur': Pjpur,
        '_AlamatP1': AlamatP1,
        '_AlamatP2': AlamatP2,
        '_AlamatP3': AlamatP3

    }
    #print(params)
    query = """insert into tbl_master_atm
        (Cashpoint_id,
        AlamatB1,
        Kode_Bank,
        Nama_Bank,
        Kode_Cabang,
        Nama_Cabang,
        Singkatan,
        AlamatB2,
        AlamatB3,
        Merk,
        Jenis,
        Denom,
        Lembar,
        Max_Nominal,
        AlamatA1,
        AlamatA2,
        AlamatA3,
        KodePosA,
        Depot_Id,
        Nama_Pjpur,
        Pjpur,
        AlamatP1,
        AlamatP2,
        AlamatP3) Values (

        %(_Cashpoint_id)s,
        %(_AlamatB1)s,
        %(_Kode_Bank)s,
        %(_Nama_Bank)s,
        %(_Kode_Cabang)s,
        %(_Nama_Cabang)s,
        %(_Singkatan)s,
        %(_AlamatB2)s,
        %(_AlamatB3)s,
        %(_Merk)s,
        %(_Jenis)s,
        %(_Denom)s,
        %(_Lembar)s,
        %(_Max_Nominal)s,
        %(_AlamatA1)s,
        %(_AlamatA2)s,
        %(_AlamatA3)s,
        %(_KodePosA)s,
        %(_Depot_Id)s,
        %(_Nama_Pjpur)s,
        %(_Pjpur)s,
        %(_AlamatP1)s,
        %(_AlamatP2)s,
        %(_AlamatP3)s)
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
# 4. /api/v1/com/master_atm/update
# ============================================================================


@api_master_atm.route("/api/v1/com/master_atm/update", methods=["POST"])
def apiMasterAtmUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    AlamatB1 = ""
    Kode_Bank = ""
    Nama_Bank = ""
    Kode_Cabang = ""
    Nama_Cabang = ""
    Singkatan = ""
    AlamatB2 = ""
    AlamatB3 = ""
    Merk = ""
    Jenis = ""
    Denom = ""
    Lembar = ""
    Max_Nominal = ""
    AlamatA1 = ""
    AlamatA2 = ""
    AlamatA3 = ""
    KodePosA = ""
    Depot_Id = ""
    Nama_Pjpur = ""
    Pjpur = ""
    AlamatP1 = ""
    AlamatP2 = ""
    AlamatP3 = ""

    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    if request.form.get('alamatb1') is not None:
        AlamatB1 = request.form.get('alamatb1')
    if request.form.get('kode_bank') is not None:
        Kode_Bank = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('singkatan') is not None:
        Singkatan = request.form.get('singkatan')
    if request.form.get('alamatb2') is not None:
        AlamatB2 = request.form.get('alamatb2')
    if request.form.get('alamatb3') is not None:
        AlamatB3 = request.form.get('alamatb3')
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
    if request.form.get('alamata1') is not None:
        AlamatA1 = request.form.get('alamata1')
    if request.form.get('alamata2') is not None:
        AlamatA2 = request.form.get('alamata2')
    if request.form.get('alamata3') is not None:
        AlamatA3 = request.form.get('alamata3')
    if request.form.get('kodeposa') is not None:
        KodePosA = request.form.get('kodeposa')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('alamatp1') is not None:
        AlamatP1 = request.form.get('alamatp1')
    if request.form.get('alamatp2') is not None:
        AlamatP2 = request.form.get('alamatp2')
    if request.form.get('alamatp3') is not None:
        AlamatP3 = request.form.get('alamatp3')

    params = {
        '_Cashpoint_id': Cashpoint_id,
        '_AlamatB1': AlamatB1,
        '_Kode_Bank': Kode_Bank,
        '_Nama_Bank': Nama_Bank,
        '_Kode_Cabang': Kode_Cabang,
        '_Nama_Cabang': Nama_Cabang,
        '_Singkatan': Singkatan,
        '_AlamatB2': AlamatB2,
        '_AlamatB3': AlamatB3,
        '_Merk': Merk,
        '_Jenis': Jenis,
        '_Denom': Denom,
        '_Lembar': Lembar,
        '_Max_Nominal': Max_Nominal,
        '_AlamatA1': AlamatA1,
        '_AlamatA2': AlamatA2,
        '_AlamatA3': AlamatA3,
        '_KodePosA': KodePosA,
        '_Depot_Id': Depot_Id,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Pjpur': Pjpur,
        '_AlamatP1': AlamatP1,
        '_AlamatP2': AlamatP2,
        '_AlamatP3': AlamatP3

    }
    query = """UPDATE tbl_master_atm SET
        Cashpoint_id=%(_Cashpoint_id)s,
        AlamatB1=%(_AlamatB1)s,
        Kode_Bank=%(_Kode_Bank)s,
        Nama_Bank=%(_Nama_Bank)s,
        Kode_Cabang=%(_Kode_Cabang)s,
        Nama_Cabang=%(_Nama_Cabang)s,
        Singkatan=%(_Singkatan)s,
        AlamatB2=%(_AlamatB2)s,
        AlamatB3=%(_AlamatB3)s,
        Merk=%(_Merk)s,
        Jenis=%(_Jenis)s,
        Denom=%(_Denom)s,
        Lembar=%(_Lembar)s,
        Max_Nominal=%(_Max_Nominal)s,
        AlamatA1=%(_AlamatA1)s,
        AlamatA2=%(_AlamatA2)s,
        AlamatA3=%(_AlamatA3)s,
        KodePosA=%(_KodePosA)s,
        Depot_Id=%(_Depot_Id)s,
        Nama_Pjpur=%(_Nama_Pjpur)s,
        Pjpur=%(_Pjpur)s,
        AlamatP1=%(_AlamatP1)s,
        AlamatP2=%(_AlamatP2)s,
        AlamatP3=%(_AlamatP3)s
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
# 5. /api/v1/com/master_atm/delete
# ============================================================================


@api_master_atm.route("/api/v1/com/master_atm/delete", methods=["POST"])
def apiMasterAtmDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    params = {
        '_Cashpoint_id': Cashpoint_id
    }
    query = """
        Delete FROM tbl_master_atm where Cashpoint_id = %(_Cashpoint_id)s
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
