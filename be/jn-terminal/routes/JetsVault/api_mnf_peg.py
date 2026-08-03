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
from model.model_jets_vault import *
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_manifes_pegawai_vault = Blueprint(
    'manifest_pegawai_vault', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/manifest_pegawai_vault/list
# ============================================================================


@api_manifes_pegawai_vault.route("/api/v1/com/manifest_pegawai_vault/list", methods=["GET"])
def apiMnfPeg():

    query = getMnfPeg()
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
                'depot':str(row['Depot']),
                'nama':str(row['Nama']),
                'nip':str(row['NIP']),
                'handphone':str(row['HandPhone']),
                'jabatan':str(row['Jabatan']),
                'identitas':str(row['Identitas']),
                'no_kartu_identitas':str(row['No_Kartu_Identitas']),
                'image_data':str(row['Image_Data']),
                'image_iden':str(row['Image_Iden']),
                'aktivitas':str(row['Aktivitas']),
                'status_peg':str(row['Status_Peg']),

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/manifest_pegawai_vault/detail
# ============================================================================


@api_manifes_pegawai_vault.route("/api/v1/com/manifest_pegawai_vault/detail", methods=["POST"])
def apiMnfPegDetail():
    Depot = ""
    No_Kartu_Identitas = ""
    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    if request.form.get('no_kartu_identitas') is not None:
        No_Kartu_Identitas = request.form.get('no_kartu_identitas')
    params = {
        '_Depot': Depot,
        '_No_Kartu_Identitas': No_Kartu_Identitas
    }
    where = " WHERE Depot = %(_Depot)s and No_Kartu_Identitas = %(_No_Kartu_Identitas)s"
    query = getMnfPeg(where)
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
                'depot':str(row['Depot']),
                'nama':str(row['Nama']),
                'nip':str(row['NIP']),
                'handphone':str(row['HandPhone']),
                'jabatan':str(row['Jabatan']),
                'identitas':str(row['Identitas']),
                'no_kartu_identitas':str(row['No_Kartu_Identitas']),
                'image_data':str(row['Image_Data']),
                'image_iden':str(row['Image_Iden']),
                'aktivitas':str(row['Aktivitas']),
                'status_peg':str(row['Status_Peg']),

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/manifest_pegawai_vault/delete
# ============================================================================


@api_manifes_pegawai_vault.route("/api/v1/com/manifest_pegawai_vault/delete", methods=["POST"])
def apiMnfPegDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot = ""
    No_Kartu_Identitas = ""
    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    if request.form.get('no_kartu_identitas') is not None:
        No_Kartu_Identitas = request.form.get('no_kartu_identitas')
    params = {
        '_Depot': Depot,
        '_No_Kartu_Identitas': No_Kartu_Identitas
    }
    where = " WHERE Depot = %(_Depot)s and No_Kartu_Identitas = %(_No_Kartu_Identitas)s"
    query = """
        Delete FROM tbl_br_mnf_peg 
    """ + where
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

# ============================================================================
# 4. /api/v1/com/manifest_pegawai_vault/insert
# ============================================================================


@api_manifes_pegawai_vault.route("/api/v1/com/manifest_pegawai_vault/insert", methods=["POST"])
def apiMnfPegInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot=""
    Nama=""
    NIP=""
    HandPhone=""
    Jabatan=""
    Identitas=""
    No_Kartu_Identitas=""
    Image_Data=""
    Image_Iden=""
    Aktivitas=""
    Status_Peg=""


    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    if request.form.get('nama') is not None:
        Nama = request.form.get('nama')
    if request.form.get('nip') is not None:
        NIP = request.form.get('nip')
    if request.form.get('handphone') is not None:
        HandPhone = request.form.get('handphone')
    if request.form.get('jabatan') is not None:
        Jabatan = request.form.get('jabatan')
    if request.form.get('identitas') is not None:
        Identitas = request.form.get('identitas')
    if request.form.get('no_kartu_identitas') is not None:
        No_Kartu_Identitas = request.form.get('no_kartu_identitas')
    if request.form.get('image_data') is not None:
        Image_Data = request.form.get('image_data')
    if request.form.get('image_iden') is not None:
        Image_Iden = request.form.get('image_iden')
    if request.form.get('aktivitas') is not None:
        Aktivitas = request.form.get('aktivitas')
    if request.form.get('status_peg') is not None:
        Status_Peg = request.form.get('status_peg')


    params = {
        '_Depot':Depot,
        '_Nama':Nama,
        '_NIP':NIP,
        '_HandPhone':HandPhone,
        '_Jabatan':Jabatan,
        '_Identitas':Identitas,
        '_No_Kartu_Identitas':No_Kartu_Identitas,
        '_Image_Data':Image_Data,
        '_Image_Iden':Image_Iden,
        '_Aktivitas':Aktivitas,
        '_Status_Peg':Status_Peg

    }
    query = """insert into tbl_br_mnf_peg (
        Depot,
        Nama,
        NIP,
        HandPhone,
        Jabatan,
        Identitas,
        No_Kartu_Identitas,
        Image_Data,
        Image_Iden,
        Aktivitas,
        Status_Peg
        )
        values (
        %(_Depot)s,
        %(_Nama)s,
        %(_NIP)s,
        %(_HandPhone)s,
        %(_Jabatan)s,
        %(_Identitas)s,
        %(_No_Kartu_Identitas)s,
        %(_Image_Data)s,
        %(_Image_Iden)s,
        %(_Aktivitas)s,
        %(_Status_Peg)s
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
# 5. /api/v1/com/manifest_pegawai_vault/update
# ============================================================================


@api_manifes_pegawai_vault.route("/api/v1/com/manifest_pegawai_vault/update", methods=["POST"])
def apiMnfPegUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Depot=""
    Nama=""
    NIP=""
    HandPhone=""
    Jabatan=""
    Identitas=""
    No_Kartu_Identitas=""
    Image_Data=""
    Image_Iden=""
    Aktivitas=""
    Status_Peg=""


    if request.form.get('depot') is not None:
        Depot = request.form.get('depot')
    if request.form.get('nama') is not None:
        Nama = request.form.get('nama')
    if request.form.get('nip') is not None:
        NIP = request.form.get('nip')
    if request.form.get('handphone') is not None:
        HandPhone = request.form.get('handphone')
    if request.form.get('jabatan') is not None:
        Jabatan = request.form.get('jabatan')
    if request.form.get('identitas') is not None:
        Identitas = request.form.get('identitas')
    if request.form.get('no_kartu_identitas') is not None:
        No_Kartu_Identitas = request.form.get('no_kartu_identitas')
    if request.form.get('image_data') is not None:
        Image_Data = request.form.get('image_data')
    if request.form.get('image_iden') is not None:
        Image_Iden = request.form.get('image_iden')
    if request.form.get('aktivitas') is not None:
        Aktivitas = request.form.get('aktivitas')
    if request.form.get('status_peg') is not None:
        Status_Peg = request.form.get('status_peg')


    params = {
        '_Depot':Depot,
        '_Nama':Nama,
        '_NIP':NIP,
        '_HandPhone':HandPhone,
        '_Jabatan':Jabatan,
        '_Identitas':Identitas,
        '_No_Kartu_Identitas':No_Kartu_Identitas,
        '_Image_Data':Image_Data,
        '_Image_Iden':Image_Iden,
        '_Aktivitas':Aktivitas,
        '_Status_Peg':Status_Peg

    }
    where = " WHERE Depot = %(_Depot)s and No_Kartu_Identitas = %(_No_Kartu_Identitas)s"
    query = """UPDATE tbl_br_mnf_peg SET
        Depot=%(_Depot)s,
        Nama=%(_Nama)s,
        NIP=%(_NIP)s,
        HandPhone=%(_HandPhone)s,
        Jabatan=%(_Jabatan)s,
        Identitas=%(_Identitas)s,
        No_Kartu_Identitas=%(_No_Kartu_Identitas)s,
        Image_Data=%(_Image_Data)s,
        Image_Iden=%(_Image_Iden)s,
        Aktivitas=%(_Aktivitas)s,
        Status_Peg=%(_Status_Peg)s """+where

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