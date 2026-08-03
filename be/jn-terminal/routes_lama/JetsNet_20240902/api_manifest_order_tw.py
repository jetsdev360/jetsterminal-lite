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
api_manifest_order_tw = Blueprint(
    'manifest_order_tw', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/manifest_titipan_warkat/list
# ============================================================================


@api_manifest_order_tw.route("/api/v1/com/manifest_titipan_warkat/list", methods=["GET"])
def apiManifestTitipanWarkat():

    query = getManifestTitipanWarkat()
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
                'tanggal':str(row['Tanggal']),
                'jenis_order':row['Jenis_Order'],
                'pegawai':row['Pegawai'],
                'driver':row['Driver'],
                'security':row['Security'],
                'nip_pegawai':row['NIP_Pegawai'],
                'sim_driver':row['SIM_Driver'],
                'no_kta':row['No_Kta'],
                'jenis_kendaraan':row['Jenis_Kendaraan'],
                'bank_approved':row['Bank_Approved'],
                'pjpur_approved':row['PJPUR_Approved'],
                'ref_order':row['Ref_Order'],
                'ref_mnf_order':row['Ref_Mnf_Order'],
                'cashp_id':row['Cashp_id'],
                'sts_confirmed':row['Sts_Confirmed'],
                'sts_check_in_base':row['Sts_Check_in_Base'],
                'sts_check_in_client':row['Sts_Check_in_Client'],
                'sts_check_out_client':row['Sts_Check_Out_Client'],
                'sts_intransit':row['Sts_Intransit'],
                'sts_check_out_base':row['Sts_Check_Out_Base'],
                'sts_check_in_bank':row['Sts_Check_In_Bank'],
                'sts_check_out_bank':row['Sts_Check_Out_Bank'],
                'jam_confirmed':row['Jam_Confirmed'],
                'jam_check_in_base':row['Jam_Check_in_Base'],
                'jam_check_in_client':row['Jam_Check_In_Client'],
                'jam_check_out_client':row['Jam_Check_Out_Client'],
                'jam_intransit':row['Jam_Intransit'],
                'jam_check_out_base':row['Jam_Check_Out_Base'],
                'jam_check_in_bank':row['Jam_Check_In_Bank'],
                'jam_check_out_bank':row['Jam_Check_Out_Bank'],
                'nama':row['Nama'],
                'alamat1':row['Alamat1'],
                'alamat2':row['Alamat2'],
                'alamat3':row['Alamat3'],
                'no_polisi':row['No_Polisi'],
                'sts_manifest':row['Sts_Manifest'],
                'status_order':row['Status_Order'],
                'jenis_warkat':row['Jenis_Warkat'],
                'no_warkat':row['No_Warkat'],
                'tanggal_penarikan':str(row['Tanggal_Penarikan']),
                'tanggal_efektif':str(row['Tanggal_Efektif']),
                'bank_penerbit':row['Bank_Penerbit'],
                'nominal':row['Nominal'],




            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/manifest_titipan_warkat/detail
# ============================================================================


@api_manifest_order_tw.route("/api/v1/com/manifest_titipan_warkat/detail", methods=["POST"])
def apiManifestTitipanWarkatDetail():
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
    where = " WHERE Cashp_id = %(_Cashp_id)s AND  Ref_Order = %(_Ref_Order)s"
    query = getManifestTitipanWarkat(where)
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
                'tanggal':str(row['Tanggal']),
                'jenis_order':row['Jenis_Order'],
                'pegawai':row['Pegawai'],
                'driver':row['Driver'],
                'security':row['Security'],
                'nip_pegawai':row['NIP_Pegawai'],
                'sim_driver':row['SIM_Driver'],
                'no_kta':row['No_Kta'],
                'jenis_kendaraan':row['Jenis_Kendaraan'],
                'bank_approved':row['Bank_Approved'],
                'pjpur_approved':row['PJPUR_Approved'],
                'ref_order':row['Ref_Order'],
                'ref_mnf_order':row['Ref_Mnf_Order'],
                'cashp_id':row['Cashp_id'],
                'sts_confirmed':row['Sts_Confirmed'],
                'sts_check_in_base':row['Sts_Check_in_Base'],
                'sts_check_in_client':row['Sts_Check_in_Client'],
                'sts_check_out_client':row['Sts_Check_Out_Client'],
                'sts_intransit':row['Sts_Intransit'],
                'sts_check_out_base':row['Sts_Check_Out_Base'],
                'sts_check_in_bank':row['Sts_Check_In_Bank'],
                'sts_check_out_bank':row['Sts_Check_Out_Bank'],
                'jam_confirmed':row['Jam_Confirmed'],
                'jam_check_in_base':row['Jam_Check_in_Base'],
                'jam_check_in_client':row['Jam_Check_In_Client'],
                'jam_check_out_client':row['Jam_Check_Out_Client'],
                'jam_intransit':row['Jam_Intransit'],
                'jam_check_out_base':row['Jam_Check_Out_Base'],
                'jam_check_in_bank':row['Jam_Check_In_Bank'],
                'jam_check_out_bank':row['Jam_Check_Out_Bank'],
                'nama':row['Nama'],
                'alamat1':row['Alamat1'],
                'alamat2':row['Alamat2'],
                'alamat3':row['Alamat3'],
                'no_polisi':row['No_Polisi'],
                'sts_manifest':row['Sts_Manifest'],
                'status_order':row['Status_Order'],
                'jenis_warkat':row['Jenis_Warkat'],
                'no_warkat':row['No_Warkat'],
                'tanggal_penarikan':str(row['Tanggal_Penarikan']),
                'tanggal_efektif':str(row['Tanggal_Efektif']),
                'bank_penerbit':row['Bank_Penerbit'],
                'nominal':row['Nominal']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/manifest_titipan_warkat/insert
# ============================================================================


@api_manifest_order_tw.route("/api/v1/com/manifest_titipan_warkat/insert", methods=["POST"])
def apiManifestTitipanWarkatInsert():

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
    Sts_Intransit=""
    Sts_Check_Out_Base=""
    Sts_Check_In_Bank=""
    Sts_Check_Out_Bank=""
    Jam_Confirmed=""
    Jam_Check_in_Base=""
    Jam_Check_In_Client=""
    Jam_Check_Out_Client=""
    Jam_Intransit=""
    Jam_Check_Out_Base=""
    Jam_Check_In_Bank=""
    Jam_Check_Out_Bank=""
    Nama=""
    Alamat1=""
    Alamat2=""
    Alamat3=""
    No_Polisi=""
    Sts_Manifest=""
    Status_Order=""
    Jenis_Warkat=""
    No_Warkat=""
    Tanggal_Penarikan=""
    Tanggal_Efektif=""
    Bank_Penerbit=""
    Nominal=""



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
    if request.form.get('sts_check_in_client') is not None:
        Sts_Check_in_Client = request.form.get('sts_check_in_client')
    if request.form.get('sts_check_out_client') is not None:
        Sts_Check_Out_Client = request.form.get('sts_check_out_client')
    if request.form.get('sts_intransit') is not None:
        Sts_Intransit = request.form.get('sts_intransit')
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
    if request.form.get('jam_intransit') is not None:
        Jam_Intransit = request.form.get('jam_intransit')
    if request.form.get('jam_check_out_base') is not None:
        Jam_Check_Out_Base = request.form.get('jam_check_out_base')
    if request.form.get('jam_check_in_bank') is not None:
        Jam_Check_In_Bank = request.form.get('jam_check_in_bank')
    if request.form.get('jam_check_out_bank') is not None:
        Jam_Check_Out_Bank = request.form.get('jam_check_out_bank')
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
    if request.form.get('jenis_warkat') is not None:
        Jenis_Warkat = request.form.get('jenis_warkat')
    if request.form.get('no_warkat') is not None:
        No_Warkat = request.form.get('no_warkat')
    if request.form.get('tanggal_penarikan') is not None:
        Tanggal_Penarikan = request.form.get('tanggal_penarikan')
    if request.form.get('tanggal_efektif') is not None:
        Tanggal_Efektif = request.form.get('tanggal_efektif')
    if request.form.get('bank_penerbit') is not None:
        Bank_Penerbit = request.form.get('bank_penerbit')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')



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
        '_Sts_Intransit':Sts_Intransit,
        '_Sts_Check_Out_Base':Sts_Check_Out_Base,
        '_Sts_Check_In_Bank':Sts_Check_In_Bank,
        '_Sts_Check_Out_Bank':Sts_Check_Out_Bank,
        '_Jam_Confirmed':Jam_Confirmed,
        '_Jam_Check_in_Base':Jam_Check_in_Base,
        '_Jam_Check_In_Client':Jam_Check_In_Client,
        '_Jam_Check_Out_Client':Jam_Check_Out_Client,
        '_Jam_Intransit':Jam_Intransit,
        '_Jam_Check_Out_Base':Jam_Check_Out_Base,
        '_Jam_Check_In_Bank':Jam_Check_In_Bank,
        '_Jam_Check_Out_Bank':Jam_Check_Out_Bank,
        '_Nama':Nama,
        '_Alamat1':Alamat1,
        '_Alamat2':Alamat2,
        '_Alamat3':Alamat3,
        '_No_Polisi':No_Polisi,
        '_Sts_Manifest':Sts_Manifest,
        '_Status_Order':Status_Order,
        '_Jenis_Warkat':Jenis_Warkat,
        '_No_Warkat':No_Warkat,
        '_Tanggal_Penarikan':Tanggal_Penarikan,
        '_Tanggal_Efektif':Tanggal_Efektif,
        '_Bank_Penerbit':Bank_Penerbit,
        '_Nominal':Nominal
    }
    query = """insert into tbl_manifest_order_tw (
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
        Sts_Check_in_Client,
        Sts_Check_Out_Client,
        Sts_Intransit,
        Sts_Check_Out_Base,
        Sts_Check_In_Bank,
        Sts_Check_Out_Bank,
        Jam_Confirmed,
        Jam_Check_in_Base,
        Jam_Check_In_Client,
        Jam_Check_Out_Client,
        Jam_Intransit,
        Jam_Check_Out_Base,
        Jam_Check_In_Bank,
        Jam_Check_Out_Bank,
        Nama,
        Alamat1,
        Alamat2,
        Alamat3,
        No_Polisi,
        Sts_Manifest,
        Status_Order,
        Jenis_Warkat,
        No_Warkat,
        Tanggal_Penarikan,
        Tanggal_Efektif,
        Bank_Penerbit,
        Nominal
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
        %(_Sts_Intransit)s,
        %(_Sts_Check_Out_Base)s,
        %(_Sts_Check_In_Bank)s,
        %(_Sts_Check_Out_Bank)s,
        %(_Jam_Confirmed)s,
        %(_Jam_Check_in_Base)s,
        %(_Jam_Check_In_Client)s,
        %(_Jam_Check_Out_Client)s,
        %(_Jam_Intransit)s,
        %(_Jam_Check_Out_Base)s,
        %(_Jam_Check_In_Bank)s,
        %(_Jam_Check_Out_Bank)s,
        %(_Nama)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_No_Polisi)s,
        %(_Sts_Manifest)s,
        %(_Status_Order)s,
        %(_Jenis_Warkat)s,
        %(_No_Warkat)s,
        %(_Tanggal_Penarikan)s,
        %(_Tanggal_Efektif)s,
        %(_Bank_Penerbit)s,
        %(_Nominal)s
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
# 4. /api/v1/com/manifest_titipan_warkat/update
# ============================================================================


@api_manifest_order_tw.route("/api/v1/com/manifest_titipan_warkat/update", methods=["POST"])
def apiManifestTitipanWarkatUpdate():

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
    Sts_Intransit=""
    Sts_Check_Out_Base=""
    Sts_Check_In_Bank=""
    Sts_Check_Out_Bank=""
    Jam_Confirmed=""
    Jam_Check_in_Base=""
    Jam_Check_In_Client=""
    Jam_Check_Out_Client=""
    Jam_Intransit=""
    Jam_Check_Out_Base=""
    Jam_Check_In_Bank=""
    Jam_Check_Out_Bank=""
    Nama=""
    Alamat1=""
    Alamat2=""
    Alamat3=""
    No_Polisi=""
    Sts_Manifest=""
    Status_Order=""
    Jenis_Warkat=""
    No_Warkat=""
    Tanggal_Penarikan=""
    Tanggal_Efektif=""
    Bank_Penerbit=""
    Nominal=""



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
    if request.form.get('sts_check_in_client') is not None:
        Sts_Check_in_Client = request.form.get('sts_check_in_client')
    if request.form.get('sts_check_out_client') is not None:
        Sts_Check_Out_Client = request.form.get('sts_check_out_client')
    if request.form.get('sts_intransit') is not None:
        Sts_Intransit = request.form.get('sts_intransit')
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
    if request.form.get('jam_intransit') is not None:
        Jam_Intransit = request.form.get('jam_intransit')
    if request.form.get('jam_check_out_base') is not None:
        Jam_Check_Out_Base = request.form.get('jam_check_out_base')
    if request.form.get('jam_check_in_bank') is not None:
        Jam_Check_In_Bank = request.form.get('jam_check_in_bank')
    if request.form.get('jam_check_out_bank') is not None:
        Jam_Check_Out_Bank = request.form.get('jam_check_out_bank')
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
    if request.form.get('jenis_warkat') is not None:
        Jenis_Warkat = request.form.get('jenis_warkat')
    if request.form.get('no_warkat') is not None:
        No_Warkat = request.form.get('no_warkat')
    if request.form.get('tanggal_penarikan') is not None:
        Tanggal_Penarikan = request.form.get('tanggal_penarikan')
    if request.form.get('tanggal_efektif') is not None:
        Tanggal_Efektif = request.form.get('tanggal_efektif')
    if request.form.get('bank_penerbit') is not None:
        Bank_Penerbit = request.form.get('bank_penerbit')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')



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
        '_Sts_Intransit':Sts_Intransit,
        '_Sts_Check_Out_Base':Sts_Check_Out_Base,
        '_Sts_Check_In_Bank':Sts_Check_In_Bank,
        '_Sts_Check_Out_Bank':Sts_Check_Out_Bank,
        '_Jam_Confirmed':Jam_Confirmed,
        '_Jam_Check_in_Base':Jam_Check_in_Base,
        '_Jam_Check_In_Client':Jam_Check_In_Client,
        '_Jam_Check_Out_Client':Jam_Check_Out_Client,
        '_Jam_Intransit':Jam_Intransit,
        '_Jam_Check_Out_Base':Jam_Check_Out_Base,
        '_Jam_Check_In_Bank':Jam_Check_In_Bank,
        '_Jam_Check_Out_Bank':Jam_Check_Out_Bank,
        '_Nama':Nama,
        '_Alamat1':Alamat1,
        '_Alamat2':Alamat2,
        '_Alamat3':Alamat3,
        '_No_Polisi':No_Polisi,
        '_Sts_Manifest':Sts_Manifest,
        '_Status_Order':Status_Order,
        '_Jenis_Warkat':Jenis_Warkat,
        '_No_Warkat':No_Warkat,
        '_Tanggal_Penarikan':Tanggal_Penarikan,
        '_Tanggal_Efektif':Tanggal_Efektif,
        '_Bank_Penerbit':Bank_Penerbit,
        '_Nominal':Nominal
    }
    query = """UPDATE tbl_manifest_order_tw SET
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
        Sts_Check_in_Client=%(_Sts_Check_in_Client)s,
        Sts_Check_Out_Client=%(_Sts_Check_Out_Client)s,
        Sts_Intransit=%(_Sts_Intransit)s,
        Sts_Check_Out_Base=%(_Sts_Check_Out_Base)s,
        Sts_Check_In_Bank=%(_Sts_Check_In_Bank)s,
        Sts_Check_Out_Bank=%(_Sts_Check_Out_Bank)s,
        Jam_Confirmed=%(_Jam_Confirmed)s,
        Jam_Check_in_Base=%(_Jam_Check_in_Base)s,
        Jam_Check_In_Client=%(_Jam_Check_In_Client)s,
        Jam_Check_Out_Client=%(_Jam_Check_Out_Client)s,
        Jam_Intransit=%(_Jam_Intransit)s,
        Jam_Check_Out_Base=%(_Jam_Check_Out_Base)s,
        Jam_Check_In_Bank=%(_Jam_Check_In_Bank)s,
        Jam_Check_Out_Bank=%(_Jam_Check_Out_Bank)s,
        Nama=%(_Nama)s,
        Alamat1=%(_Alamat1)s,
        Alamat2=%(_Alamat2)s,
        Alamat3=%(_Alamat3)s,
        No_Polisi=%(_No_Polisi)s,
        Sts_Manifest=%(_Sts_Manifest)s,
        Status_Order=%(_Status_Order)s,
        Jenis_Warkat=%(_Jenis_Warkat)s,
        No_Warkat=%(_No_Warkat)s,
        Tanggal_Penarikan=%(_Tanggal_Penarikan)s,
        Tanggal_Efektif=%(_Tanggal_Efektif)s,
        Bank_Penerbit=%(_Bank_Penerbit)s,
        Nominal=%(_Nominal)s
        WHERE Cashp_id = %(_Cashp_id)s AND  Ref_Order = %(_Ref_Order)s"""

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
# 5. /api/v1/com/manifest_titipan_warkat/delete
# ============================================================================


@api_manifest_order_tw.route("/api/v1/com/manifest_titipan_warkat/delete", methods=["POST"])
def apiManifestTitipanWarkatDelete():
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
    query = """
        Delete FROM tbl_manifest_order_tw where Cashp_id = %(_Cashp_id)s AND  Ref_Order = %(_Ref_Order)s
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
