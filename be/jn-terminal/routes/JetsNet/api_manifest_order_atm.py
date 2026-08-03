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
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_manifest_order_atm = Blueprint(
    'manifest_order_atm', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/manifest_order_atm/list
# ============================================================================
@api_manifest_order_atm.route("/api/v1/com/manifest_order_atm/list", methods=["GET"])
def apiManifestOrderATM():
    Bank = None
    PJPUR = None
    where = ""
    if request.form.get('bank') is not None:
        Bank= request.form.get('bank')
        where = " Bank = %(_Bank)s"
    if request.form.get('pjpur') is not None:
        where = " PJPUR = %(_PJPUR)s"
        PJPUR= request.form.get('pjpur')
    if Bank is not None and PJPUR is not None:
        where = " Bank = %(_Bank)s AND PJPUR = %(_PJPUR)s"

    params = {
        '_Bank':Bank,
        '_PJPUR':PJPUR,
    }
    query = getManifestOrderATM(where)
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
                'id':str(row['id']),
                'tanggal':str(row['Tanggal']),
                'bank':str(row['Bank']),
                'pjpur':str(row['PJPUR']),
                'due_date':str(row['Due_date']),
                'referenc_master':str(row['Referenc_Master']),
                'state_id':str(row['State_ID']),
                'cashp_id':str(row['CASHP_ID']),
                'nominal':str(row['Nominal']),
                'lembar':str(row['Lembar']),
                'denom_id':str(row['Denom_id']),
                'kode_cassette':str(row['Kode_Cassette']),
                'user_id':str(row['User_id']),
                'sts_cassette':str(row['Sts_Cassette']),
                'user_svr':str(row['User_svr']),
                'type_cassette':str(row['Type_Cassette']),
                'sts_isi':str(row['sts_isi']),
                'emisi':str(row['Emisi']),
                'kualitas':str(row['Kualitas'])

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/manifest_order_atm/detail
# ============================================================================


@api_manifest_order_atm.route("/api/v1/com/manifest_order_atm/detail", methods=["POST"])
def apiManifestOrderATMDetail():
    id = None
    if request.form.get('id') is not None:
        id= request.form.get('id')

    where = " WHERE id = %(_id)s"
    query = getManifestOrderATM(where)
    params = {
        '_id':id,
    }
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
                'id':str(row['id']),
                'tanggal':str(row['Tanggal']),
                'bank':str(row['Bank']),
                'pjpur':str(row['PJPUR']),
                'due_date':str(row['Due_date']),
                'referenc_master':str(row['Referenc_Master']),
                'state_id':str(row['State_ID']),
                'cashp_id':str(row['CASHP_ID']),
                'nominal':str(row['Nominal']),
                'lembar':str(row['Lembar']),
                'denom_id':str(row['Denom_id']),
                'kode_cassette':str(row['Kode_Cassette']),
                'user_id':str(row['User_id']),
                'sts_cassette':str(row['Sts_Cassette']),
                'user_svr':str(row['User_svr']),
                'type_cassette':str(row['Type_Cassette']),
                'sts_isi':str(row['sts_isi']),
                'emisi':str(row['Emisi']),
                'kualitas':str(row['Kualitas'])

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/manifest_order_atm/insert
# ============================================================================


@api_manifest_order_atm.route("/api/v1/com/manifest_order_atm/insert", methods=["POST"])
def apiManifestOrderATMInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal = ""
    Due_date = ""
    Jenis_Order = ""
    Pegawai = ""
    Pegawai2 = ""
    Driver = ""
    Security = ""
    NIP_Pegawai = ""
    SIM_Driver = ""
    No_Kta = ""
    Jenis_Kendaraan = ""
    Bank_Approved = ""
    PJPUR_Approved = ""
    Ref_Order = ""
    Ref_Mnf_Order = ""
    Cashp_id = ""
    Sts_Confirmed = ""
    Jam_Confirmed = ""
    Nama = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    No_Polisi = ""
    Sts_Manifest = ""
    Status_Order = ""
    Route = ""

    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('jenis_order') is not None:
        Jenis_Order = request.form.get('jenis_order')
    if request.form.get('pegawai') is not None:
        Pegawai = request.form.get('pegawai')
    if request.form.get('pegawai2') is not None:
        Pegawai2 = request.form.get('pegawai2')    
    if request.form.get('driver') is not None:
        Driver = request.form.get('driver')
    if request.form.get('security') is not None:
        Security = request.form.get('security')
    if request.form.get('nip_pegawai') is not None:
        NIP_Pegawai = request.form.get('nip_pegawai')
    if request.form.get('nip_pegawai2') is not None:
        NIP_Pegawai2 = request.form.get('nip_pegawai2')    
    if request.form.get('sim_driver') is not None:
        SIM_Driver = request.form.get('sim_driver')
    if request.form.get('jam_confirmed') is not None:
        Jam_Confirmed = request.form.get('jam_confirmed')
    if request.form.get('no_kta') is not None:
        No_Kta = request.form.get('no_kta')
    if request.form.get('jenis_kendaraan') is not None:
        Jenis_Kendaraan = request.form.get('jenis_kendaraan')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        PJPUR_Approved = request.form.get('pjpur_approved')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('ref_mnf_order') is not None:
        Ref_Mnf_Order = request.form.get('ref_mnf_order')
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('sts_confirmed') is not None:
        Sts_Confirmed = request.form.get('sts_confirmed')
    if request.form.get('nama') is not None:
        Nama = request.form.get('nama')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('no_polisi') is not None:
        No_Polisi = request.form.get('no_polisi')
    if request.form.get('sts_manifest') is not None:
        Sts_Manifest = request.form.get('sts_manifest')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('route') is not None:
        Route = request.form.get('route')    

    params = {
        '_Tanggal':Tanggal,
        '_Due_date':Due_date,
        '_Jenis_Order':Jenis_Order,
        '_Pegawai':Pegawai,
        '_Pegawai2':Pegawai2,
        '_Driver':Driver,
        '_Security':Security,
        '_NIP_Pegawai':NIP_Pegawai,
        '_NIP_Pegawai2':NIP_Pegawai2,
        '_SIM_Driver':SIM_Driver,
        '_No_Kta':No_Kta,
        '_Jenis_Kendaraan':Jenis_Kendaraan,
        '_Bank_Approved':Bank_Approved,
        '_PJPUR_Approved':PJPUR_Approved,
        '_Ref_Order':Ref_Order,
        '_Ref_Mnf_Order':Ref_Mnf_Order,
        '_Cashp_id':Cashp_id,
        '_Sts_Confirmed':Sts_Confirmed,
        '_Jam_Confirmed':Jam_Confirmed,
        '_Nama':Nama,
        '_Alamat1':Alamat1,
        '_Alamat2':Alamat2,
        '_Alamat3':Alamat3,
        '_No_Polisi':No_Polisi,
        '_Sts_Manifest':Sts_Manifest,
        '_Status_Order':Status_Order,
        '_Route':Route,


    }
    query = """insert into tbl_manifest_order_alokasi (
        Tanggal,
        Due_date,
        Jenis_Order,
        Pegawai,
        Pegawai2,
        Driver,
        Security,
        NIP_Pegawai,
        NIP_Pegawai2,
        SIM_Driver,
        No_Kta,
        Jenis_Kendaraan,
        Bank_Approved,
        PJPUR_Approved,
        Ref_Order,
        Ref_Mnf_Order,
        Cashp_id,
        Sts_Confirmed,
        Jam_Confirmed,
        Nama,
        Alamat1,
        Alamat2,
        Alamat3,
        No_Polisi,
        Sts_Manifest,
        Status_Order,
        Route
        )
        values (
        %(_Tanggal)s,
        %(_Due_date)s,
        %(_Jenis_Order)s,
        %(_Pegawai)s,
        %(_Pegawai2)s,
        %(_Driver)s,
        %(_Security)s,
        %(_NIP_Pegawai)s,
        %(_NIP_Pegawai2)s,
        %(_SIM_Driver)s,
        %(_No_Kta)s,
        %(_Jenis_Kendaraan)s,
        %(_Bank_Approved)s,
        %(_PJPUR_Approved)s,
        %(_Ref_Order)s,
        %(_Ref_Mnf_Order)s,
        %(_Cashp_id)s,
        %(_Sts_Confirmed)s,
        %(_Jam_Confirmed)s,
        %(_Nama)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_No_Polisi)s,
        %(_Sts_Manifest)s,
        %(_Status_Order)s,
        %(_Route)s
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
# 3. /api/v1/com/manifest_order_atm/insertpengisianatm
# ============================================================================


@api_manifest_order_atm.route("/api/v1/com/manifest_order_atm/insertpengisianatm", methods=["POST"])
def apiManifestOrderATMInsertpengisianatm():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal = ""
    Due_date = ""
    Jenis_Order = ""
    Pegawai = ""
    Pegawai2 = ""
    Driver = ""
    Security = ""
    NIP_Pegawai = ""
    NIP_Pegawai2 = ""
    SIM_Driver = ""
    No_Kta = ""
    Jenis_Kendaraan = ""
    Bank_Approved = ""
    PJPUR_Approved = ""
    Ref_Order = ""
    Ref_Mnf_Order = ""
    Cashp_id = ""
    Sts_Confirmed = ""
    Jam_Confirmed = ""
    Nama = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    No_Polisi = ""
    Sts_Manifest = ""
    Status_Order = ""
    kode_rcc = ""
    servicer = ""
    route = ""
    nomor_surat = ""

    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('jenis_order') is not None:
        Jenis_Order = request.form.get('jenis_order')
    if request.form.get('pegawai') is not None:
        Pegawai = request.form.get('pegawai')
    if request.form.get('pegawai2') is not None:
        Pegawai2 = request.form.get('pegawai2')
    if request.form.get('driver') is not None:
        Driver = request.form.get('driver')
    if request.form.get('security') is not None:
        Security = request.form.get('security')
    if request.form.get('nip_pegawai') is not None:
        NIP_Pegawai = request.form.get('nip_pegawai')
    if request.form.get('nip_pegawai2') is not None:
        NIP_Pegawai2 = request.form.get('nip_pegawai2')    
    if request.form.get('sim_driver') is not None:
        SIM_Driver = request.form.get('sim_driver')
    if request.form.get('jam_confirmed') is not None:
        Jam_Confirmed = request.form.get('jam_confirmed')
    if request.form.get('no_kta') is not None:
        No_Kta = request.form.get('no_kta')
    if request.form.get('jenis_kendaraan') is not None:
        Jenis_Kendaraan = request.form.get('jenis_kendaraan')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        PJPUR_Approved = request.form.get('pjpur_approved')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('ref_mnf_order') is not None:
        Ref_Mnf_Order = request.form.get('ref_mnf_order')
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('sts_confirmed') is not None:
        Sts_Confirmed = request.form.get('sts_confirmed')
    if request.form.get('nama') is not None:
        Nama = request.form.get('nama')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('no_polisi') is not None:
        No_Polisi = request.form.get('no_polisi')
    if request.form.get('sts_manifest') is not None:
        Sts_Manifest = request.form.get('sts_manifest')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('kode_rcc') is not None:
        kode_rcc = request.form.get('kode_rcc')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')
    if request.form.get('route') is not None:
        route = request.form.get('route')
    if request.form.get('nomor_surat') is not None:
        nomor_surat = request.form.get('nomor_surat')        

    params = {
        '_Tanggal':Tanggal,
        '_Due_date':Due_date,
        '_Jenis_Order':Jenis_Order,
        '_Pegawai':Pegawai,
        '_Pegawai2':Pegawai2,
        '_Driver':Driver,
        '_Security':Security,
        '_NIP_Pegawai':NIP_Pegawai,
        '_NIP_Pegawai2':NIP_Pegawai2,
        '_SIM_Driver':SIM_Driver,
        '_No_Kta':No_Kta,
        '_Jenis_Kendaraan':Jenis_Kendaraan,
        '_Bank_Approved':Bank_Approved,
        '_PJPUR_Approved':PJPUR_Approved,
        '_Ref_Order':Ref_Order,
        '_Ref_Mnf_Order':Ref_Mnf_Order,
        '_Cashp_id':Cashp_id,
        '_Sts_Confirmed':Sts_Confirmed,
        '_Jam_Confirmed':Jam_Confirmed,
        '_Nama':Nama,
        '_Alamat1':Alamat1,
        '_Alamat2':Alamat2,
        '_Alamat3':Alamat3,
        '_No_Polisi':No_Polisi,
        '_Sts_Manifest':Sts_Manifest,
        '_Status_Order':Status_Order,
        '_kode_rcc':kode_rcc,
        '_servicer':servicer,
        '_route':route,
        '_nomor_surat':nomor_surat,


    }
    query = """insert into tbl_manifest_order_atm (
        Tanggal,
        Due_date,
        Jenis_Order,
        Pegawai,
        Pegawai2,
        Driver,
        Security,
        NIP_Pegawai,
        NIP_Pegawai2,
        SIM_Driver,
        No_Kta,
        Jenis_Kendaraan,
        Bank_Approved,
        PJPUR_Approved,
        Ref_Order,
        Ref_Mnf_Order,
        Cashp_id,
        Sts_Confirmed,
        Jam_Confirmed,
        Nama,
        Alamat1,
        Alamat2,
        Alamat3,
        No_Polisi,
        Sts_Manifest,
        Status_Order,
        kode_rcc,
        servicer,
        route,
        nomor_surat
        )
        values (
        %(_Tanggal)s,
        %(_Due_date)s,
        %(_Jenis_Order)s,
        %(_Pegawai)s,
        %(_Pegawai2)s,
        %(_Driver)s,
        %(_Security)s,
        %(_NIP_Pegawai)s,
        %(_NIP_Pegawai2)s,
        %(_SIM_Driver)s,
        %(_No_Kta)s,
        %(_Jenis_Kendaraan)s,
        %(_Bank_Approved)s,
        %(_PJPUR_Approved)s,
        %(_Ref_Order)s,
        %(_Ref_Mnf_Order)s,
        %(_Cashp_id)s,
        %(_Sts_Confirmed)s,
        %(_Jam_Confirmed)s,
        %(_Nama)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_No_Polisi)s,
        %(_Sts_Manifest)s,
        %(_Status_Order)s,
        %(_kode_rcc)s,
        %(_servicer)s,
        %(_route)s,
        %(_nomor_surat)s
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
# 3. /api/v1/com/manifest_order_atm/insertKasKeluar
# ============================================================================


@api_manifest_order_atm.route("/api/v1/com/manifest_order_atm/insertKasKeluar", methods=["POST"])
def apiManifestOrderATMInsertKasKeluar():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal = ""
    Due_date = ""
    Jenis_Order = ""
    Pegawai = ""
    Pegawai2 = ""
    Driver = ""
    Security = ""
    NIP_Pegawai = ""
    NIP_Pegawai2 = ""
    SIM_Driver = ""
    No_Kta = ""
    Jenis_Kendaraan = ""
    Bank_Approved = ""
    PJPUR_Approved = ""
    Ref_Order = ""
    Ref_Mnf_Order = ""
    Cashp_id = ""
    Sts_Confirmed = ""
    Jam_Confirmed = ""
    Nama = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    No_Polisi = ""
    Sts_Manifest = ""
    Status_Order = ""
    Route = ""

    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('jenis_order') is not None:
        Jenis_Order = request.form.get('jenis_order')
    if request.form.get('pegawai') is not None:
        Pegawai = request.form.get('pegawai')
    if request.form.get('pegawai2') is not None:
        Pegawai2 = request.form.get('pegawai2')    
    if request.form.get('driver') is not None:
        Driver = request.form.get('driver')
    if request.form.get('security') is not None:
        Security = request.form.get('security')
    if request.form.get('nip_pegawai') is not None:
        NIP_Pegawai = request.form.get('nip_pegawai')
    if request.form.get('nip_pegawai2') is not None:
        NIP_Pegawai2 = request.form.get('nip_pegawai2')    
    if request.form.get('sim_driver') is not None:
        SIM_Driver = request.form.get('sim_driver')
    if request.form.get('jam_confirmed') is not None:
        Jam_Confirmed = request.form.get('jam_confirmed')
    if request.form.get('no_kta') is not None:
        No_Kta = request.form.get('no_kta')
    if request.form.get('jenis_kendaraan') is not None:
        Jenis_Kendaraan = request.form.get('jenis_kendaraan')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        PJPUR_Approved = request.form.get('pjpur_approved')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('ref_mnf_order') is not None:
        Ref_Mnf_Order = request.form.get('ref_mnf_order')
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('sts_confirmed') is not None:
        Sts_Confirmed = request.form.get('sts_confirmed')
    if request.form.get('nama') is not None:
        Nama = request.form.get('nama')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('no_polisi') is not None:
        No_Polisi = request.form.get('no_polisi')
    if request.form.get('sts_manifest') is not None:
        Sts_Manifest = request.form.get('sts_manifest')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('route') is not None:
        Route = request.form.get('route')    

    params = {
        '_Tanggal':Tanggal,
        '_Due_date':Due_date,
        '_Jenis_Order':Jenis_Order,
        '_Pegawai':Pegawai,
        '_Pegawai2':Pegawai2,
        '_Driver':Driver,
        '_Security':Security,
        '_NIP_Pegawai':NIP_Pegawai,
        '_NIP_Pegawai2':NIP_Pegawai2,
        '_SIM_Driver':SIM_Driver,
        '_No_Kta':No_Kta,
        '_Jenis_Kendaraan':Jenis_Kendaraan,
        '_Bank_Approved':Bank_Approved,
        '_PJPUR_Approved':PJPUR_Approved,
        '_Ref_Order':Ref_Order,
        '_Ref_Mnf_Order':Ref_Mnf_Order,
        '_Cashp_id':Cashp_id,
        '_Sts_Confirmed':Sts_Confirmed,
        '_Jam_Confirmed':Jam_Confirmed,
        '_Nama':Nama,
        '_Alamat1':Alamat1,
        '_Alamat2':Alamat2,
        '_Alamat3':Alamat3,
        '_No_Polisi':No_Polisi,
        '_Sts_Manifest':Sts_Manifest,
        '_Status_Order':Status_Order,
        '_Route':Route,


    }
    query = """insert into tbl_manifest_order_kas_keluar_pjpur (
        Tanggal,
        Due_date,
        Jenis_Order,
        Pegawai,
        Pegawai2,
        Driver,
        Security,
        NIP_Pegawai,
        NIP_Pegawai2,
        SIM_Driver,
        No_Kta,
        Jenis_Kendaraan,
        Bank_Approved,
        PJPUR_Approved,
        Ref_Order,
        Ref_Mnf_Order,
        Cashp_id,
        Sts_Confirmed,
        Jam_Confirmed,
        Nama,
        Alamat1,
        Alamat2,
        Alamat3,
        No_Polisi,
        Sts_Manifest,
        Status_Order,
        Route
        )
        values (
        %(_Tanggal)s,
        %(_Due_date)s,
        %(_Jenis_Order)s,
        %(_Pegawai)s,
        %(_Pegawai2)s,
        %(_Driver)s,
        %(_Security)s,
        %(_NIP_Pegawai)s,
        %(_NIP_Pegawai2)s,
        %(_SIM_Driver)s,
        %(_No_Kta)s,
        %(_Jenis_Kendaraan)s,
        %(_Bank_Approved)s,
        %(_PJPUR_Approved)s,
        %(_Ref_Order)s,
        %(_Ref_Mnf_Order)s,
        %(_Cashp_id)s,
        %(_Sts_Confirmed)s,
        %(_Jam_Confirmed)s,
        %(_Nama)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_No_Polisi)s,
        %(_Sts_Manifest)s,
        %(_Status_Order)s,
        %(_Route)s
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
# 4. /api/v1/com/manifest_order_atm/update
# ============================================================================


@api_manifest_order_atm.route("/api/v1/com/manifest_order_atm/update", methods=["POST"])
def apiManifestOrderATMUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id= ""
    Tanggal = ""
    Bank = ""
    PJPUR = ""
    Due_date = ""
    Referenc_Master = ""
    State_ID = ""
    CASHP_ID = ""
    Nominal = ""
    Lembar = ""
    Denom_id = ""
    Kode_Cassette = ""
    User_id = ""
    Sts_Cassette = ""
    User_svr = ""
    Type_Cassette = ""
    sts_isi = ""
    Emisi = ""
    Kualitas = ""

    if request.form.get('id') is not None:
        id= request.form.get('id')
    if request.form.get('tanggal') is not None:
        Tanggal= request.form.get('tanggal')
    if request.form.get('bank') is not None:
        Bank= request.form.get('bank')
    if request.form.get('pjpur') is not None:
        PJPUR= request.form.get('pjpur')
    if request.form.get('due_date') is not None:
        Due_date= request.form.get('due_date')
    if request.form.get('referenc_master') is not None:
        Referenc_Master= request.form.get('referenc_master')
    if request.form.get('state_id') is not None:
        State_ID= request.form.get('state_id')
    if request.form.get('cashp_id') is not None:
        CASHP_ID= request.form.get('cashp_id')
    if request.form.get('nominal') is not None:
        Nominal= request.form.get('nominal')
    if request.form.get('lembar') is not None:
        Lembar= request.form.get('lembar')
    if request.form.get('denom_id') is not None:
        Denom_id= request.form.get('denom_id')
    if request.form.get('kode_cassette') is not None:
        Kode_Cassette= request.form.get('kode_cassette')
    if request.form.get('user_id') is not None:
        User_id= request.form.get('user_id')
    if request.form.get('sts_cassette') is not None:
        Sts_Cassette= request.form.get('sts_cassette')
    if request.form.get('user_svr') is not None:
        User_svr= request.form.get('user_svr')
    if request.form.get('type_cassette') is not None:
        Type_Cassette= request.form.get('type_cassette')
    if request.form.get('sts_isi') is not None:
        sts_isi= request.form.get('sts_isi')
    if request.form.get('emisi') is not None:
        Emisi= request.form.get('emisi')
    if request.form.get('kualitas') is not None:
        Kualitas= request.form.get('kualitas')

    params = {
        '_id':id,
        '_Tanggal':Tanggal,
        '_Bank':Bank,
        '_PJPUR':PJPUR,
        '_Due_date':Due_date,
        '_Referenc_Master':Referenc_Master,
        '_State_ID':State_ID,
        '_CASHP_ID':CASHP_ID,
        '_Nominal':Nominal,
        '_Lembar':Lembar,
        '_Denom_id':Denom_id,
        '_Kode_Cassette':Kode_Cassette,
        '_User_id':User_id,
        '_Sts_Cassette':Sts_Cassette,
        '_User_svr':User_svr,
        '_Type_Cassette':Type_Cassette,
        '_sts_isi':sts_isi,
        '_Emisi':Emisi,
        '_Kualitas':Kualitas
    }
    query = """
        UPDATE tbl_isi_atm_c SET
        Tanggal=%(_Tanggal)s,
        Bank=%(_Bank)s,
        PJPUR=%(_PJPUR)s,
        Due_date=%(_Due_date)s,
        Referenc_Master=%(_Referenc_Master)s,
        State_ID=%(_State_ID)s,
        CASHP_ID=%(_CASHP_ID)s,
        Nominal=%(_Nominal)s,
        Lembar=%(_Lembar)s,
        Denom_id=%(_Denom_id)s,
        Kode_Cassette=%(_Kode_Cassette)s,
        User_id=%(_User_id)s,
        Sts_Cassette=%(_Sts_Cassette)s,
        User_svr=%(_User_svr)s,
        Type_Cassette=%(_Type_Cassette)s,
        sts_isi=%(_sts_isi)s,
        Emisi=%(_Emisi)s,
        Kualitas=%(_Kualitas)s
        WHERE id = %(_id)s"""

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
# 5. /api/v1/com/manifest_order_atm/delete
# ============================================================================


@api_manifest_order_atm.route("/api/v1/com/manifest_order_atm/delete", methods=["POST"])
def apiManifestOrderATMDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        '_id': id
    }
    query = """
        Delete FROM tbl_isi_atm_c where id = %(_id)s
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
# 5. /api/v1/com/manifest_order_atm/insertKasKeluarAll
# ============================================================================
from flask import request, jsonify
import json

@api_manifest_order_atm.route("/api/v1/com/manifest_order_atm/insertKasKeluarAll", methods=["POST"])
def apiManifestOrderATMInsertKasKeluarALL():
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Ambil array Ref_Order dari request
    ref_order_list = request.form.getlist('ref_order[]')

    # Jika tidak ada Ref_Order yang dikirim, kembalikan respons gagal
    if not ref_order_list:
        return jsonify({'status': 'failed', 'message': 'No Ref_Order provided'}), 400

    # Ambil nilai lainnya dari request
    Tanggal = request.form.get('tanggal', '')
    Due_date = request.form.get('due_date', '')
    Jenis_Order = request.form.get('jenis_order', '')
    Pegawai = request.form.get('pegawai', '')
    Driver = request.form.get('driver', '')
    Security = request.form.get('security', '')
    NIP_Pegawai = request.form.get('nip_pegawai', '')
    SIM_Driver = request.form.get('sim_driver', '')
    Jam_Confirmed = request.form.get('jam_confirmed', '')
    No_Kta = request.form.get('no_kta', '')
    Jenis_Kendaraan = request.form.get('jenis_kendaraan', '')
    Bank_Approved = request.form.get('bank_approved', '')
    PJPUR_Approved = request.form.get('pjpur_approved', '')
    Ref_Mnf_Order = request.form.get('ref_mnf_order', '')
    Cashp_id = request.form.get('cashp_id', '')
    Sts_Confirmed = request.form.get('sts_confirmed', '')
    Nama = request.form.get('nama', '')
    Alamat1 = request.form.get('alamat1', '')
    Alamat2 = request.form.get('alamat2', '')
    Alamat3 = request.form.get('alamat3', '')
    No_Polisi = request.form.get('no_polisi', '')
    Sts_Manifest = request.form.get('sts_manifest', '')
    Status_Order = request.form.get('status_order', '')

    # Query untuk insert data
    query = """
    INSERT INTO tbl_manifest_order_kas_keluar_pjpur (
        Tanggal, Due_date, Jenis_Order, Pegawai, Driver, Security,
        NIP_Pegawai, SIM_Driver, No_Kta, Jenis_Kendaraan, Bank_Approved,
        PJPUR_Approved, Ref_Order, Ref_Mnf_Order, Cashp_id, Sts_Confirmed,
        Jam_Confirmed, Nama, Alamat1, Alamat2, Alamat3, No_Polisi,
        Sts_Manifest, Status_Order
    ) VALUES (
        %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s, %s
    )
    """

    # Loop melalui setiap Ref_Order dan lakukan insert
    for Ref_Order in ref_order_list:
        params = (
            Tanggal, Due_date, Jenis_Order, Pegawai, Driver, Security,
            NIP_Pegawai, SIM_Driver, No_Kta, Jenis_Kendaraan, Bank_Approved,
            PJPUR_Approved, Ref_Order, Ref_Mnf_Order, Cashp_id, Sts_Confirmed,
            Jam_Confirmed, Nama, Alamat1, Alamat2, Alamat3, No_Polisi,
            Sts_Manifest, Status_Order
        )
        mycursor.execute(query, params)
        print(mycursor._executed)
    # Commit perubahan ke database
    mydb.commit()

    # Hitung total baris yang berhasil diinsert
    rc = mycursor.rowcount
    mydb.close()

    # Berikan respons berdasarkan hasil insert
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'

    res = {'status': stat, 'rows_inserted': rc}
    item_json = json.dumps(res)
    return item_json