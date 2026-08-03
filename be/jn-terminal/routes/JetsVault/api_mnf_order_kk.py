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
api_manifest_order_vault = Blueprint(
    'manifest_order_vault', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/manifest_order_vault/list
# ============================================================================


@api_manifest_order_vault.route("/api/v1/com/manifest_order_vault/list", methods=["GET"])
def apiMnfOrderKK():

    query = getMnfOrderKK()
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
                'tanggal': str(row['Tanggal']),
                'jenis_order': str(row['Jenis_Order']),
                'pegawai': str(row['Pegawai']),
                'driver': str(row['Driver']),
                'security': str(row['Security']),
                'nip_pegawai': str(row['NIP_Pegawai']),
                'sim_driver': str(row['SIM_Driver']),
                'no_kta': str(row['No_Kta']),
                'jenis_kendaraan': str(row['Jenis_Kendaraan']),
                'bank_approved': str(row['Bank_Approved']),
                'pjpur_approved': str(row['PJPUR_Approved']),
                'ref_order': str(row['Ref_Order']),
                'ref_mnf_order': str(row['Ref_Mnf_Order']),
                'cashp_id': str(row['Cashp_id']),
                'sts_confirmed': str(row['Sts_Confirmed']),
                'sts_check_in_base': str(row['Sts_Check_in_Base']),
                'Sts_Check_in_Client': str(row['Sts_Check in Client']),
                'Sts_Check_Out_Client': str(row['Sts_Check Out Client']),
                'sts_check_out_base': str(row['Sts_Check_Out_Base']),
                'sts_check_in_bank': str(row['Sts_Check_In_Bank']),
                'sts_check_out_bank': str(row['Sts_Check_Out_Bank']),
                'jam_confirmed': str(row['Jam_Confirmed']),
                'jam_check_in_base': str(row['Jam_Check_in_Base']),
                'jam_check_in_client': str(row['Jam_Check_In_Client']),
                'jam_check_out_client': str(row['Jam_Check_Out_Client']),
                'jam_check_out_base': str(row['Jam_Check_Out_Base']),
                'jam_check_in_bank': str(row['Jam_Check_In_Bank']),
                'jam_check_out_bank': str(row['Jam_Check_Out_Bank']),
                'no_polisi': str(row['No_Polisi']),
                'sts_manifest': str(row['Sts_Manifest']),
                'status_order': str(row['Status_Order']),
                'kode_cabang_asal': str(row['Kode_Cabang_Asal']),
                'nama_cabang_asal': str(row['Nama_Cabang_Asal']),
                'kode_cabang_tujuan': str(row['Kode_Cabang_Tujuan']),
                'nama_cabang_tujuan': str(row['Nama_Cabang_Tujuan']),
                'depot_id': str(row['Depot_Id']),
                'pjpur': str(row['Pjpur']),


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/manifest_order_vault/detail
# ============================================================================


@api_manifest_order_vault.route("/api/v1/com/manifest_order_vault/detail", methods=["POST"])
def apiMnfOrderKKDetail():
    Cashp_id = ""
    Ref_Order = ""
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    params = {
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order
    }
    where = " WHERE Cashp_id = %(_Cashp_id)s and Ref_Order = %(_Ref_Order)s"
    query = getMnfOrderKK(where)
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
                'tanggal': str(row['Tanggal']),
                'jenis_order': str(row['Jenis_Order']),
                'pegawai': str(row['Pegawai']),
                'driver': str(row['Driver']),
                'security': str(row['Security']),
                'nip_pegawai': str(row['NIP_Pegawai']),
                'sim_driver': str(row['SIM_Driver']),
                'no_kta': str(row['No_Kta']),
                'jenis_kendaraan': str(row['Jenis_Kendaraan']),
                'bank_approved': str(row['Bank_Approved']),
                'pjpur_approved': str(row['PJPUR_Approved']),
                'ref_order': str(row['Ref_Order']),
                'ref_mnf_order': str(row['Ref_Mnf_Order']),
                'cashp_id': str(row['Cashp_id']),
                'sts_confirmed': str(row['Sts_Confirmed']),
                'sts_check_in_base': str(row['Sts_Check_in_Base']),
                'Sts_Check_in_Client': str(row['Sts_Check in Client']),
                'Sts_Check_Out_Client': str(row['Sts_Check Out Client']),
                'sts_check_out_base': str(row['Sts_Check_Out_Base']),
                'sts_check_in_bank': str(row['Sts_Check_In_Bank']),
                'sts_check_out_bank': str(row['Sts_Check_Out_Bank']),
                'jam_confirmed': str(row['Jam_Confirmed']),
                'jam_check_in_base': str(row['Jam_Check_in_Base']),
                'jam_check_in_client': str(row['Jam_Check_In_Client']),
                'jam_check_out_client': str(row['Jam_Check_Out_Client']),
                'jam_check_out_base': str(row['Jam_Check_Out_Base']),
                'jam_check_in_bank': str(row['Jam_Check_In_Bank']),
                'jam_check_out_bank': str(row['Jam_Check_Out_Bank']),
                'no_polisi': str(row['No_Polisi']),
                'sts_manifest': str(row['Sts_Manifest']),
                'status_order': str(row['Status_Order']),
                'kode_cabang_asal': str(row['Kode_Cabang_Asal']),
                'nama_cabang_asal': str(row['Nama_Cabang_Asal']),
                'kode_cabang_tujuan': str(row['Kode_Cabang_Tujuan']),
                'nama_cabang_tujuan': str(row['Nama_Cabang_Tujuan']),
                'depot_id': str(row['Depot_Id']),
                'pjpur': str(row['Pjpur']),


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/manifest_order_vault/delete
# ============================================================================


@api_manifest_order_vault.route("/api/v1/com/manifest_order_vault/delete", methods=["POST"])
def apiMnfOrderKKDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_id = ""
    Ref_Order = ""
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    params = {
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order
    }
    where = " WHERE Cashp_id = %(_Cashp_id)s and Ref_Order = %(_Ref_Order)s"
    query = """
        Delete FROM tbl_br_mnf_order_kk 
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
# 4. /api/v1/com/manifest_order_vault/insert
# ============================================================================


@api_manifest_order_vault.route("/api/v1/com/manifest_order_vault/insert", methods=["POST"])
def apiMnfOrderKKInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal=""
    Jenis_Order=""
    Pegawai=""
    Driver=""
    Security=""
    NIP_Pegawai=""
    SIM_Driver=""
    No_Kta=""
    Jenis_Kendaraan=""
    Bank_Approved=""
    PJPUR_Approved=""
    Ref_Order=""
    Ref_Mnf_Order=""
    Cashp_id=""
    Sts_Confirmed=""
    Sts_Check_in_Base=""
    Sts_Check_in_Client=""
    Sts_Check_Out_Client=""
    Sts_Check_Out_Base=""
    Sts_Check_In_Bank=""
    Sts_Check_Out_Bank=""
    Jam_Confirmed=""
    Jam_Check_in_Base=""
    Jam_Check_In_Client=""
    Jam_Check_Out_Client=""
    Jam_Check_Out_Base=""
    Jam_Check_In_Bank=""
    Jam_Check_Out_Bank=""
    No_Polisi=""
    Sts_Manifest=""
    Status_Order=""
    Kode_Cabang_Asal=""
    Nama_Cabang_Asal=""
    Kode_Cabang_Tujuan=""
    Nama_Cabang_Tujuan=""
    Depot_Id=""
    Pjpur=""


    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('jenis_order') is not None:
        Jenis_Order = request.form.get('jenis_order')
    if request.form.get('pegawai') is not None:
        Pegawai = request.form.get('pegawai')
    if request.form.get('driver') is not None:
        Driver = request.form.get('driver')
    if request.form.get('security') is not None:
        Security = request.form.get('security')
    if request.form.get('nip_pegawai') is not None:
        NIP_Pegawai = request.form.get('nip_pegawai')
    if request.form.get('sim_driver') is not None:
        SIM_Driver = request.form.get('sim_driver')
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
    if request.form.get('sts_check_in_base') is not None:
        Sts_Check_in_Base = request.form.get('sts_check_in_base')
    if request.form.get('sts_check in Client') is not None:
        Sts_Check_in_Client = request.form.get('sts_check_in_client')
    if request.form.get('sts_check Out Client') is not None:
        Sts_Check_Out_Client = request.form.get('sts_check_out_client')
    if request.form.get('sts_check_out_base') is not None:
        Sts_Check_Out_Base = request.form.get('sts_check_out_base')
    if request.form.get('sts_check_in_bank') is not None:
        Sts_Check_In_Bank = request.form.get('sts_check_in_bank')
    if request.form.get('sts_check_out_bank') is not None:
        Sts_Check_Out_Bank = request.form.get('sts_check_out_bank')
    if request.form.get('jam_confirmed') is not None:
        Jam_Confirmed = request.form.get('jam_confirmed')
    if request.form.get('jam_check_in_base') is not None:
        Jam_Check_in_Base = request.form.get('jam_check_in_base')
    if request.form.get('jam_check_in_client') is not None:
        Jam_Check_In_Client = request.form.get('jam_check_in_client')
    if request.form.get('jam_check_out_client') is not None:
        Jam_Check_Out_Client = request.form.get('jam_check_out_client')
    if request.form.get('jam_check_out_base') is not None:
        Jam_Check_Out_Base = request.form.get('jam_check_out_base')
    if request.form.get('jam_check_in_bank') is not None:
        Jam_Check_In_Bank = request.form.get('jam_check_in_bank')
    if request.form.get('jam_check_out_bank') is not None:
        Jam_Check_Out_Bank = request.form.get('jam_check_out_bank')
    if request.form.get('no_polisi') is not None:
        No_Polisi = request.form.get('no_polisi')
    if request.form.get('sts_manifest') is not None:
        Sts_Manifest = request.form.get('sts_manifest')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('kode_cabang_asal') is not None:
        Kode_Cabang_Asal = request.form.get('kode_cabang_asal')
    if request.form.get('nama_cabang_asal') is not None:
        Nama_Cabang_Asal = request.form.get('nama_cabang_asal')
    if request.form.get('kode_cabang_tujuan') is not None:
        Kode_Cabang_Tujuan = request.form.get('kode_cabang_tujuan')
    if request.form.get('nama_cabang_tujuan') is not None:
        Nama_Cabang_Tujuan = request.form.get('nama_cabang_tujuan')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')


    params = {
        '_Tanggal':Tanggal,
        '_Jenis_Order':Jenis_Order,
        '_Pegawai':Pegawai,
        '_Driver':Driver,
        '_Security':Security,
        '_NIP_Pegawai':NIP_Pegawai,
        '_SIM_Driver':SIM_Driver,
        '_No_Kta':No_Kta,
        '_Jenis_Kendaraan':Jenis_Kendaraan,
        '_Bank_Approved':Bank_Approved,
        '_PJPUR_Approved':PJPUR_Approved,
        '_Ref_Order':Ref_Order,
        '_Ref_Mnf_Order':Ref_Mnf_Order,
        '_Cashp_id':Cashp_id,
        '_Sts_Confirmed':Sts_Confirmed,
        '_Sts_Check_in_Base':Sts_Check_in_Base,
        '_Sts_Check_in_Client':Sts_Check_in_Client,
        '_Sts_Check_Out_Client':Sts_Check_Out_Client,
        '_Sts_Check_Out_Base':Sts_Check_Out_Base,
        '_Sts_Check_In_Bank':Sts_Check_In_Bank,
        '_Sts_Check_Out_Bank':Sts_Check_Out_Bank,
        '_Jam_Confirmed':Jam_Confirmed,
        '_Jam_Check_in_Base':Jam_Check_in_Base,
        '_Jam_Check_In_Client':Jam_Check_In_Client,
        '_Jam_Check_Out_Client':Jam_Check_Out_Client,
        '_Jam_Check_Out_Base':Jam_Check_Out_Base,
        '_Jam_Check_In_Bank':Jam_Check_In_Bank,
        '_Jam_Check_Out_Bank':Jam_Check_Out_Bank,
        '_No_Polisi':No_Polisi,
        '_Sts_Manifest':Sts_Manifest,
        '_Status_Order':Status_Order,
        '_Kode_Cabang_Asal':Kode_Cabang_Asal,
        '_Nama_Cabang_Asal':Nama_Cabang_Asal,
        '_Kode_Cabang_Tujuan':Kode_Cabang_Tujuan,
        '_Nama_Cabang_Tujuan':Nama_Cabang_Tujuan,
        '_Depot_Id':Depot_Id,
        '_Pjpur':Pjpur,


    }
    query = """insert into tbl_br_mnf_order_kk (
        Tanggal,
        Jenis_Order,
        Pegawai,
        Driver,
        Security,
        NIP_Pegawai,
        SIM_Driver,
        No_Kta,
        Jenis_Kendaraan,
        Bank_Approved,
        PJPUR_Approved,
        Ref_Order,
        Ref_Mnf_Order,
        Cashp_id,
        Sts_Confirmed,
        Sts_Check_in_Base,
        `Sts_Check in Client`,
        `Sts_Check Out Client`,
        Sts_Check_Out_Base,
        Sts_Check_In_Bank,
        Sts_Check_Out_Bank,
        Jam_Confirmed,
        Jam_Check_in_Base,
        Jam_Check_In_Client,
        Jam_Check_Out_Client,
        Jam_Check_Out_Base,
        Jam_Check_In_Bank,
        Jam_Check_Out_Bank,
        No_Polisi,
        Sts_Manifest,
        Status_Order,
        Kode_Cabang_Asal,
        Nama_Cabang_Asal,
        Kode_Cabang_Tujuan,
        Nama_Cabang_Tujuan,
        Depot_Id,
        Pjpur
        )
        values (
        %(_Tanggal)s,
        %(_Jenis_Order)s,
        %(_Pegawai)s,
        %(_Driver)s,
        %(_Security)s,
        %(_NIP_Pegawai)s,
        %(_SIM_Driver)s,
        %(_No_Kta)s,
        %(_Jenis_Kendaraan)s,
        %(_Bank_Approved)s,
        %(_PJPUR_Approved)s,
        %(_Ref_Order)s,
        %(_Ref_Mnf_Order)s,
        %(_Cashp_id)s,
        %(_Sts_Confirmed)s,
        %(_Sts_Check_in_Base)s,
        %(_Sts_Check_in_Client)s,
        %(_Sts_Check_Out_Client)s,
        %(_Sts_Check_Out_Base)s,
        %(_Sts_Check_In_Bank)s,
        %(_Sts_Check_Out_Bank)s,
        %(_Jam_Confirmed)s,
        %(_Jam_Check_in_Base)s,
        %(_Jam_Check_In_Client)s,
        %(_Jam_Check_Out_Client)s,
        %(_Jam_Check_Out_Base)s,
        %(_Jam_Check_In_Bank)s,
        %(_Jam_Check_Out_Bank)s,
        %(_No_Polisi)s,
        %(_Sts_Manifest)s,
        %(_Status_Order)s,
        %(_Kode_Cabang_Asal)s,
        %(_Nama_Cabang_Asal)s,
        %(_Kode_Cabang_Tujuan)s,
        %(_Nama_Cabang_Tujuan)s,
        %(_Depot_Id)s,
        %(_Pjpur)s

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
# 5. /api/v1/com/manifest_order_vault/update
# ============================================================================


@api_manifest_order_vault.route("/api/v1/com/manifest_order_vault/update", methods=["POST"])
def apiMnfOrderKKUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal=""
    Jenis_Order=""
    Pegawai=""
    Driver=""
    Security=""
    NIP_Pegawai=""
    SIM_Driver=""
    No_Kta=""
    Jenis_Kendaraan=""
    Bank_Approved=""
    PJPUR_Approved=""
    Ref_Order=""
    Ref_Mnf_Order=""
    Cashp_id=""
    Sts_Confirmed=""
    Sts_Check_in_Base=""
    Sts_Check_in_Client=""
    Sts_Check_Out_Client=""
    Sts_Check_Out_Base=""
    Sts_Check_In_Bank=""
    Sts_Check_Out_Bank=""
    Jam_Confirmed=""
    Jam_Check_in_Base=""
    Jam_Check_In_Client=""
    Jam_Check_Out_Client=""
    Jam_Check_Out_Base=""
    Jam_Check_In_Bank=""
    Jam_Check_Out_Bank=""
    No_Polisi=""
    Sts_Manifest=""
    Status_Order=""
    Kode_Cabang_Asal=""
    Nama_Cabang_Asal=""
    Kode_Cabang_Tujuan=""
    Nama_Cabang_Tujuan=""
    Depot_Id=""
    Pjpur=""


    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('jenis_order') is not None:
        Jenis_Order = request.form.get('jenis_order')
    if request.form.get('pegawai') is not None:
        Pegawai = request.form.get('pegawai')
    if request.form.get('driver') is not None:
        Driver = request.form.get('driver')
    if request.form.get('security') is not None:
        Security = request.form.get('security')
    if request.form.get('nip_pegawai') is not None:
        NIP_Pegawai = request.form.get('nip_pegawai')
    if request.form.get('sim_driver') is not None:
        SIM_Driver = request.form.get('sim_driver')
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
    if request.form.get('sts_check_in_base') is not None:
        Sts_Check_in_Base = request.form.get('sts_check_in_base')
    if request.form.get('sts_check in Client') is not None:
        Sts_Check_in_Client = request.form.get('sts_check_in_client')
    if request.form.get('sts_check Out Client') is not None:
        Sts_Check_Out_Client = request.form.get('sts_check_out_client')
    if request.form.get('sts_check_out_base') is not None:
        Sts_Check_Out_Base = request.form.get('sts_check_out_base')
    if request.form.get('sts_check_in_bank') is not None:
        Sts_Check_In_Bank = request.form.get('sts_check_in_bank')
    if request.form.get('sts_check_out_bank') is not None:
        Sts_Check_Out_Bank = request.form.get('sts_check_out_bank')
    if request.form.get('jam_confirmed') is not None:
        Jam_Confirmed = request.form.get('jam_confirmed')
    if request.form.get('jam_check_in_base') is not None:
        Jam_Check_in_Base = request.form.get('jam_check_in_base')
    if request.form.get('jam_check_in_client') is not None:
        Jam_Check_In_Client = request.form.get('jam_check_in_client')
    if request.form.get('jam_check_out_client') is not None:
        Jam_Check_Out_Client = request.form.get('jam_check_out_client')
    if request.form.get('jam_check_out_base') is not None:
        Jam_Check_Out_Base = request.form.get('jam_check_out_base')
    if request.form.get('jam_check_in_bank') is not None:
        Jam_Check_In_Bank = request.form.get('jam_check_in_bank')
    if request.form.get('jam_check_out_bank') is not None:
        Jam_Check_Out_Bank = request.form.get('jam_check_out_bank')
    if request.form.get('no_polisi') is not None:
        No_Polisi = request.form.get('no_polisi')
    if request.form.get('sts_manifest') is not None:
        Sts_Manifest = request.form.get('sts_manifest')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('kode_cabang_asal') is not None:
        Kode_Cabang_Asal = request.form.get('kode_cabang_asal')
    if request.form.get('nama_cabang_asal') is not None:
        Nama_Cabang_Asal = request.form.get('nama_cabang_asal')
    if request.form.get('kode_cabang_tujuan') is not None:
        Kode_Cabang_Tujuan = request.form.get('kode_cabang_tujuan')
    if request.form.get('nama_cabang_tujuan') is not None:
        Nama_Cabang_Tujuan = request.form.get('nama_cabang_tujuan')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')


    params = {
        '_Tanggal':Tanggal,
        '_Jenis_Order':Jenis_Order,
        '_Pegawai':Pegawai,
        '_Driver':Driver,
        '_Security':Security,
        '_NIP_Pegawai':NIP_Pegawai,
        '_SIM_Driver':SIM_Driver,
        '_No_Kta':No_Kta,
        '_Jenis_Kendaraan':Jenis_Kendaraan,
        '_Bank_Approved':Bank_Approved,
        '_PJPUR_Approved':PJPUR_Approved,
        '_Ref_Order':Ref_Order,
        '_Ref_Mnf_Order':Ref_Mnf_Order,
        '_Cashp_id':Cashp_id,
        '_Sts_Confirmed':Sts_Confirmed,
        '_Sts_Check_in_Base':Sts_Check_in_Base,
        '_Sts_Check_in_Client':Sts_Check_in_Client,
        '_Sts_Check_Out_Client':Sts_Check_Out_Client,
        '_Sts_Check_Out_Base':Sts_Check_Out_Base,
        '_Sts_Check_In_Bank':Sts_Check_In_Bank,
        '_Sts_Check_Out_Bank':Sts_Check_Out_Bank,
        '_Jam_Confirmed':Jam_Confirmed,
        '_Jam_Check_in_Base':Jam_Check_in_Base,
        '_Jam_Check_In_Client':Jam_Check_In_Client,
        '_Jam_Check_Out_Client':Jam_Check_Out_Client,
        '_Jam_Check_Out_Base':Jam_Check_Out_Base,
        '_Jam_Check_In_Bank':Jam_Check_In_Bank,
        '_Jam_Check_Out_Bank':Jam_Check_Out_Bank,
        '_No_Polisi':No_Polisi,
        '_Sts_Manifest':Sts_Manifest,
        '_Status_Order':Status_Order,
        '_Kode_Cabang_Asal':Kode_Cabang_Asal,
        '_Nama_Cabang_Asal':Nama_Cabang_Asal,
        '_Kode_Cabang_Tujuan':Kode_Cabang_Tujuan,
        '_Nama_Cabang_Tujuan':Nama_Cabang_Tujuan,
        '_Depot_Id':Depot_Id,
        '_Pjpur':Pjpur

    }
    where = " WHERE Cashp_id = %(_Cashp_id)s and Ref_Order = %(_Ref_Order)s"
    query = """UPDATE tbl_br_mnf_order_kk SET
        Tanggal=%(_Tanggal)s,
        Jenis_Order=%(_Jenis_Order)s,
        Pegawai=%(_Pegawai)s,
        Driver=%(_Driver)s,
        Security=%(_Security)s,
        NIP_Pegawai=%(_NIP_Pegawai)s,
        SIM_Driver=%(_SIM_Driver)s,
        No_Kta=%(_No_Kta)s,
        Jenis_Kendaraan=%(_Jenis_Kendaraan)s,
        Bank_Approved=%(_Bank_Approved)s,
        PJPUR_Approved=%(_PJPUR_Approved)s,
        Ref_Order=%(_Ref_Order)s,
        Ref_Mnf_Order=%(_Ref_Mnf_Order)s,
        Cashp_id=%(_Cashp_id)s,
        Sts_Confirmed=%(_Sts_Confirmed)s,
        Sts_Check_in_Base=%(_Sts_Check_in_Base)s,
        `Sts_Check in Client`=%(_Sts_Check_in_Client)s,
        `Sts_Check Out Client`=%(_Sts_Check_Out_Client)s,
        Sts_Check_Out_Base=%(_Sts_Check_Out_Base)s,
        Sts_Check_In_Bank=%(_Sts_Check_In_Bank)s,
        Sts_Check_Out_Bank=%(_Sts_Check_Out_Bank)s,
        Jam_Confirmed=%(_Jam_Confirmed)s,
        Jam_Check_in_Base=%(_Jam_Check_in_Base)s,
        Jam_Check_In_Client=%(_Jam_Check_In_Client)s,
        Jam_Check_Out_Client=%(_Jam_Check_Out_Client)s,
        Jam_Check_Out_Base=%(_Jam_Check_Out_Base)s,
        Jam_Check_In_Bank=%(_Jam_Check_In_Bank)s,
        Jam_Check_Out_Bank=%(_Jam_Check_Out_Bank)s,
        No_Polisi=%(_No_Polisi)s,
        Sts_Manifest=%(_Sts_Manifest)s,
        Status_Order=%(_Status_Order)s,
        Kode_Cabang_Asal=%(_Kode_Cabang_Asal)s,
        Nama_Cabang_Asal=%(_Nama_Cabang_Asal)s,
        Kode_Cabang_Tujuan=%(_Kode_Cabang_Tujuan)s,
        Nama_Cabang_Tujuan=%(_Nama_Cabang_Tujuan)s,
        Depot_Id=%(_Depot_Id)s,
        Pjpur=%(_Pjpur)s
 """+where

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
