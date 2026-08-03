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
api_alokasi_jetsnet = Blueprint(
    'alokasi_jetsnet', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/alokasi_jetsnet/list
# ============================================================================


@api_alokasi_jetsnet.route("/api/v1/com/alokasi_jetsnet/list", methods=["GET"])
def apiAlokasiJetsNetList():

    query = getAlokasiJetsNet()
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
                'due_date':str(row['Due_Date']),
                'tanggal':str(row['Tanggal']),
                'cust_id':str(row['Cust_ID']),
                'fs_depot_id':str(row['FS_DEPOT_ID']),
                'crncy_id':str(row['CRNCY_ID']),
                'actn_id':str(row['ACTN_ID']),
                'total_amount':str(row['TOTAL_AMOUNT']),
                'denom_id':str(row['Denom_Id']),
                'kode_rcc':str(row['Kode_RCC']),
                'kode_depo':str(row['Kode_Depo']),
                'jets_sts':str(row['Jets_sts']),
                'alokasi':str(row['Alokasi']),
                'funding_source':str(row['funding_source']),
                'ref_atm':str(row['Ref_ATM']),
                'pemenuhan':str(row['Pemenuhan']),
                'uang_angkut':str(row['Uang_Angkut']),
                'kurang_angkut':str(row['Kurang_angkut'])
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/alokasi_jetsnet/detail
# ============================================================================


@api_alokasi_jetsnet.route("/api/v1/com/alokasi_jetsnet/detail", methods=["POST"])
def apiAlokasiJetsNetDetails():
    Ref_ATM = ""
    FS_DEPOT_ID =""
    if request.form.get('ref_atm') is not None:
        Ref_ATM = request.form.get('ref_atm')
    if request.form.get('fs_depot_id') is not None:
        FS_DEPOT_ID = request.form.get('fs_depot_id')
    params = {
        '_Ref_ATM': Ref_ATM,
        '_FS_DEPOT_ID':FS_DEPOT_ID
    }
    where = " where Ref_ATM =  %(_Ref_ATM)s AND FS_DEPOT_ID =  %(_FS_DEPOT_ID)s"
    query = getAlokasiJetsNet(where)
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
                'due_date':str(row['Due_Date']),
                'tanggal':str(row['Tanggal']),
                'cust_id':str(row['Cust_ID']),
                'fs_depot_id':str(row['FS_DEPOT_ID']),
                'crncy_id':str(row['CRNCY_ID']),
                'actn_id':str(row['ACTN_ID']),
                'total_amount':str(row['TOTAL_AMOUNT']),
                'denom_id':str(row['Denom_Id']),
                'kode_rcc':str(row['Kode_RCC']),
                'kode_depo':str(row['Kode_Depo']),
                'jets_sts':str(row['Jets_sts']),
                'alokasi':str(row['Alokasi']),
                'funding_source':str(row['funding_source']),
                'ref_atm':str(row['Ref_ATM']),
                'pemenuhan':str(row['Pemenuhan']),
                'uang_angkut':str(row['Uang_Angkut']),
                'kurang_angkut':str(row['Kurang_angkut'])

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)


# ============================================================================
# 6. /api/v1/com/alokasi_jetsnet/confirm
# ============================================================================

@api_alokasi_jetsnet.route("/api/v1/com/alokasi_jetsnet/done", methods=["POST"])
def apiAlokasiJetsNetDone():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Ref_ATM = ""
    FS_DEPOT_ID =""
    Status = ""
    if request.form.get('ref_atm') is not None:
        Ref_ATM = request.form.get('ref_atm')
    if request.form.get('fs_depot_id') is not None:
        FS_DEPOT_ID = request.form.get('fs_depot_id')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    params = {
        '_Ref_ATM': Ref_ATM,
        '_FS_DEPOT_ID':FS_DEPOT_ID,
        '_Status':Status,
    }
    where = " where Ref_ATM =  %(_Ref_ATM)s AND FS_DEPOT_ID =  %(_FS_DEPOT_ID)s"
    query = """
        UPDATE tbl_grp_aut_atm SET
        Jets_sts=%(_Status)s
    """+where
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
# 7. /api/v1/com/alokasi_data_manifest/detail
# ============================================================================


@api_alokasi_jetsnet.route("/api/v1/com/alokasi_data_manifest/detail", methods=["POST"])
def apiAlokasiManifestJetsNetDetails():
    Due_Date = ""
    FS_DEPOT_ID =""
    RCC = None
    if request.form.get('due_date') is not None:
        Due_Date = request.form.get('due_date')
    if request.form.get('fs_depot_id') is not None:
        FS_DEPOT_ID = request.form.get('fs_depot_id')
    if request.form.get('rcc') is not None:
        RCC = request.form.get('rcc')

    params = {
        '_Due_Date': Due_Date,
        '_FS_DEPOT_ID':FS_DEPOT_ID
    }
    where = " where ga.Due_Date =  %(_Due_Date)s AND ga.FS_DEPOT_ID =  %(_FS_DEPOT_ID)s"
    query = getDataManifestAlokasi(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
        #print(mycursor._executed)
    else:
        stat = 'success'
        item_data = [
            {
                'mesin_id':str(row['Mesin_Id']),
                'alamat1':str(row['Alamat1']),
                'alamat2':str(row['Alamat2']),
                'alamat3':str(row['Alamat3']),
                'due_date':str(row['Due_Date']),
                'depot_id':str(row['FS_DEPOT_ID'])

            } for row in myresult]
    depotManifest = getDepotDetail(RCC)
    dtall = {
        'mesin':item_data,
        'depot':depotManifest
    }
    res = {'status': stat, 'data': dtall}
    item_json = json.dumps(res)
    return (item_json)

def getDepotDetail(rcc):
    params = {
        '_rcc': rcc,
    }
    where = " where cp.KD_RCC = %(_rcc)s;"
    query = getDataCabangManifest(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        item_data = []
        #print(mycursor._executed)
    else:
        item_data = [
            {
                'kode_cabang':str(row['Kode_Cabang']),
                'nama_cabang':str(row['Nama_Cabang']),
                'alamat2':str(row['Alamat2']),
                'alamat3':str(row['Alamat3']),
                'alamat1':str(row['Alamat1']),
                'depot_id':str(row['Depot_Id'])

            } for row in myresult]
    return item_data