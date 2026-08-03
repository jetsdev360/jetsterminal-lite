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
api_manifest_order = Blueprint(
    'manifest_order', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/manifest_order/list
# ============================================================================


@api_manifest_order.route("/api/v1/com/manifest_order/list", methods=["GET"])
def apiManifestOrder():

    query = getManifestOrder()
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
                'Tanggal':row['Tanggal'],
                'Due_date':row['Due_date'],
                'Jenis_Order':row['Jenis_Order'],
                'Pegawai':row['Pegawai'],
                'Driver':row['Driver'],
                'Security':row['Security'],
                'NIP_Pegawai':row['NIP_Pegawai'],
                'SIM_Driver':row['SIM_Driver'],
                'No_Kta':row['No_Kta'],
                'Jenis_Kendaraan':row['Jenis_Kendaraan'],
                'Bank_Approved':row['Bank_Approved'],
                'PJPUR_Approved':row['PJPUR_Approved'],
                'Ref_Order':row['Ref_Order'],
                'Ref_Mnf_Order':row['Ref_Mnf_Order'],
                'Cashp_id':row['Cashp_id'],
                'Sts_Confirmed':row['Sts_Confirmed'],
                'Sts_Check_in_Base':row['Sts_Check_in_Base'],
                'Sts_Check_in_Client':row['Sts_Check in Client'],
                'Sts_Check_Out_Client':row['Sts_Check Out Client'],
                'Sts_Check_Out_Base':row['Sts_Check Out Base'],
                'Jam_Confirmed':row['Jam_Confirmed'],
                'Jam_Check_in_Base':row['Jam_Check_in_Base'],
                'Jam_Check_In_Client':row['Jam_Check_In_Client'],
                'Jam_Check_Out_Client':row['Jam_Check_Out_Client'],
                'Jam_Check_Out_Base':row['Jam_Check_Out_Base'],
                'Nama':row['Nama'],
                'Alamat1':row['Alamat1'],
                'Alamat2':row['Alamat2'],
                'Alamat3':row['Alamat3'],
                'No_Polisi':row['No_Polisi'],
                'Sts_Manifest':row['Sts_Manifest'],
                'Status_Order':row['Status_Order']

            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/manifest_order/detail
# ============================================================================


@api_manifest_order.route("/api/v1/com/manifest_order/detail", methods=["POST"])
def apiManifestOrderDetail():
    Cashp_id = ""
    Ref_Order = ""
    if request.form.get('Cashp_id') is not None:
        Cashp_id = request.form.get('Cashp_id')
    if request.form.get('Ref_Order') is not None:
        Ref_Order = request.form.get('Ref_Order')
    params = {
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order
    }
    where = " WHERE Cashp_id = %(_Cashp_id)s and Ref_Order = %(_Ref_Order)s"
    query = getManifestOrder(where)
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
                'Tanggal':row['Tanggal'],
                'Due_date':row['Due_date'],
                'Jenis_Order':row['Jenis_Order'],
                'Pegawai':row['Pegawai'],
                'Driver':row['Driver'],
                'Security':row['Security'],
                'NIP_Pegawai':row['NIP_Pegawai'],
                'SIM_Driver':row['SIM_Driver'],
                'No_Kta':row['No_Kta'],
                'Jenis_Kendaraan':row['Jenis_Kendaraan'],
                'Bank_Approved':row['Bank_Approved'],
                'PJPUR_Approved':row['PJPUR_Approved'],
                'Ref_Order':row['Ref_Order'],
                'Ref_Mnf_Order':row['Ref_Mnf_Order'],
                'Cashp_id':row['Cashp_id'],
                'Sts_Confirmed':row['Sts_Confirmed'],
                'Sts_Check_in_Base':row['Sts_Check_in_Base'],
                'Sts_Check_in_Client':row['Sts_Check in Client'],
                'Sts_Check_Out_Client':row['Sts_Check Out Client'],
                'Sts_Check_Out_Base':row['Sts_Check Out Base'],
                'Jam_Confirmed':row['Jam_Confirmed'],
                'Jam_Check_in_Base':row['Jam_Check_in_Base'],
                'Jam_Check_In_Client':row['Jam_Check_In_Client'],
                'Jam_Check_Out_Client':row['Jam_Check_Out_Client'],
                'Jam_Check_Out_Base':row['Jam_Check_Out_Base'],
                'Nama':row['Nama'],
                'Alamat1':row['Alamat1'],
                'Alamat2':row['Alamat2'],
                'Alamat3':row['Alamat3'],
                'No_Polisi':row['No_Polisi'],
                'Sts_Manifest':row['Sts_Manifest'],
                'Status_Order':row['Status_Order']

            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/manifest_order/insert
# ============================================================================


@api_manifest_order.route("/api/v1/com/manifest_order/insert", methods=["POST"])
def apiManifestOrderInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal=""
    Due_date=""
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
    Jam_Confirmed=""
    Jam_Check_in_Base=""
    Jam_Check_In_Client=""
    Jam_Check_Out_Client=""
    Jam_Check_Out_Base=""
    Nama=""
    Alamat1=""
    Alamat2=""
    Alamat3=""
    No_Polisi=""
    Sts_Manifest=""
    Status_Order=""


    if request.form.get('Tanggal') is not None:
        Tanggal= request.form.get('Tanggal')
    if request.form.get('Due_date') is not None:
        Due_date= request.form.get('Due_date')
    if request.form.get('Jenis_Order') is not None:
        Jenis_Order= request.form.get('Jenis_Order')
    if request.form.get('Pegawai') is not None:
        Pegawai= request.form.get('Pegawai')
    if request.form.get('Driver') is not None:
        Driver= request.form.get('Driver')
    if request.form.get('Security') is not None:
        Security= request.form.get('Security')
    if request.form.get('NIP_Pegawai') is not None:
        NIP_Pegawai= request.form.get('NIP_Pegawai')
    if request.form.get('SIM_Driver') is not None:
        SIM_Driver= request.form.get('SIM_Driver')
    if request.form.get('No_Kta') is not None:
        No_Kta= request.form.get('No_Kta')
    if request.form.get('Jenis_Kendaraan') is not None:
        Jenis_Kendaraan= request.form.get('Jenis_Kendaraan')
    if request.form.get('Bank_Approved') is not None:
        Bank_Approved= request.form.get('Bank_Approved')
    if request.form.get('PJPUR_Approved') is not None:
        PJPUR_Approved= request.form.get('PJPUR_Approved')
    if request.form.get('Ref_Order') is not None:
        Ref_Order= request.form.get('Ref_Order')
    if request.form.get('Ref_Mnf_Order') is not None:
        Ref_Mnf_Order= request.form.get('Ref_Mnf_Order')
    if request.form.get('Cashp_id') is not None:
        Cashp_id= request.form.get('Cashp_id')
    if request.form.get('Sts_Confirmed') is not None:
        Sts_Confirmed= request.form.get('Sts_Confirmed')
    if request.form.get('Sts_Check_in_Base') is not None:
        Sts_Check_in_Base= request.form.get('Sts_Check_in_Base')
    if request.form.get('Sts_Check in Client') is not None:
        Sts_Check_in_Client= request.form.get('Sts_Check in Client')
    if request.form.get('Sts_Check Out Client') is not None:
        Sts_Check_Out_Client= request.form.get('Sts_Check Out Client')
    if request.form.get('Sts_Check Out Base') is not None:
        Sts_Check_Out_Base= request.form.get('Sts_Check Out Base')
    if request.form.get('Jam_Confirmed') is not None:
        Jam_Confirmed= request.form.get('Jam_Confirmed')
    if request.form.get('Jam_Check_in_Base') is not None:
        Jam_Check_in_Base= request.form.get('Jam_Check_in_Base')
    if request.form.get('Jam_Check_In_Client') is not None:
        Jam_Check_In_Client= request.form.get('Jam_Check_In_Client')
    if request.form.get('Jam_Check_Out_Client') is not None:
        Jam_Check_Out_Client= request.form.get('Jam_Check_Out_Client')
    if request.form.get('Jam_Check_Out_Base') is not None:
        Jam_Check_Out_Base= request.form.get('Jam_Check_Out_Base')
    if request.form.get('Nama') is not None:
        Nama= request.form.get('Nama')
    if request.form.get('Alamat1') is not None:
        Alamat1= request.form.get('Alamat1')
    if request.form.get('Alamat2') is not None:
        Alamat2= request.form.get('Alamat2')
    if request.form.get('Alamat3') is not None:
        Alamat3= request.form.get('Alamat3')
    if request.form.get('No_Polisi') is not None:
        No_Polisi= request.form.get('No_Polisi')
    if request.form.get('Sts_Manifest') is not None:
        Sts_Manifest= request.form.get('Sts_Manifest')
    if request.form.get('Status_Order') is not None:
        Status_Order= request.form.get('Status_Order')



    params = {
        '_Tanggal':Tanggal,
        '_Due_date':Due_date,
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
        '_Jam_Confirmed':Jam_Confirmed,
        '_Jam_Check_in_Base':Jam_Check_in_Base,
        '_Jam_Check_In_Client':Jam_Check_In_Client,
        '_Jam_Check_Out_Client':Jam_Check_Out_Client,
        '_Jam_Check_Out_Base':Jam_Check_Out_Base,
        '_Nama':Nama,
        '_Alamat1':Alamat1,
        '_Alamat2':Alamat2,
        '_Alamat3':Alamat3,
        '_No_Polisi':No_Polisi,
        '_Sts_Manifest':Sts_Manifest,
        '_Status_Order':Status_Order

    }
    print(params)
    query = """insert into tbl_manifest_order (
        Tanggal,
        Due_date,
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
        Sts_Check in Client,
        Sts_Check Out Client,
        Sts_Check Out Base,
        Jam_Confirmed,
        Jam_Check_in_Base,
        Jam_Check_In_Client,
        Jam_Check_Out_Client,
        Jam_Check_Out_Base,
        Nama,
        Alamat1,
        Alamat2,
        Alamat3,
        No_Polisi,
        Sts_Manifest,
        Status_Order

        )
        values (
        %(_Tanggal)s,
        %(_Due_date)s,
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
        %(_Jam_Confirmed)s,
        %(_Jam_Check_in_Base)s,
        %(_Jam_Check_In_Client)s,
        %(_Jam_Check_Out_Client)s,
        %(_Jam_Check_Out_Base)s,
        %(_Nama)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_No_Polisi)s,
        %(_Sts_Manifest)s,
        %(_Status_Order)s

            )"""
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = '_failed'
    else:
        stat = '_success'
    res = {'Status': stat}
    item_json = json.dumps(res)
    return (item_json)


# ============================================================================
# 4. /api/v1/com/manifest_order/update
# ============================================================================


@api_manifest_order.route("/api/v1/com/manifest_order/update", methods=["POST"])
def apiManifestOrderUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal=""
    Due_date=""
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
    Jam_Confirmed=""
    Jam_Check_in_Base=""
    Jam_Check_In_Client=""
    Jam_Check_Out_Client=""
    Jam_Check_Out_Base=""
    Nama=""
    Alamat1=""
    Alamat2=""
    Alamat3=""
    No_Polisi=""
    Sts_Manifest=""
    Status_Order=""


    if request.form.get('Tanggal') is not None:
        Tanggal= request.form.get('Tanggal')
    if request.form.get('Due_date') is not None:
        Due_date= request.form.get('Due_date')
    if request.form.get('Jenis_Order') is not None:
        Jenis_Order= request.form.get('Jenis_Order')
    if request.form.get('Pegawai') is not None:
        Pegawai= request.form.get('Pegawai')
    if request.form.get('Driver') is not None:
        Driver= request.form.get('Driver')
    if request.form.get('Security') is not None:
        Security= request.form.get('Security')
    if request.form.get('NIP_Pegawai') is not None:
        NIP_Pegawai= request.form.get('NIP_Pegawai')
    if request.form.get('SIM_Driver') is not None:
        SIM_Driver= request.form.get('SIM_Driver')
    if request.form.get('No_Kta') is not None:
        No_Kta= request.form.get('No_Kta')
    if request.form.get('Jenis_Kendaraan') is not None:
        Jenis_Kendaraan= request.form.get('Jenis_Kendaraan')
    if request.form.get('Bank_Approved') is not None:
        Bank_Approved= request.form.get('Bank_Approved')
    if request.form.get('PJPUR_Approved') is not None:
        PJPUR_Approved= request.form.get('PJPUR_Approved')
    if request.form.get('Ref_Order') is not None:
        Ref_Order= request.form.get('Ref_Order')
    if request.form.get('Ref_Mnf_Order') is not None:
        Ref_Mnf_Order= request.form.get('Ref_Mnf_Order')
    if request.form.get('Cashp_id') is not None:
        Cashp_id= request.form.get('Cashp_id')
    if request.form.get('Sts_Confirmed') is not None:
        Sts_Confirmed= request.form.get('Sts_Confirmed')
    if request.form.get('Sts_Check_in_Base') is not None:
        Sts_Check_in_Base= request.form.get('Sts_Check_in_Base')
    if request.form.get('Sts_Check in Client') is not None:
        Sts_Check_in_Client= request.form.get('Sts_Check in Client')
    if request.form.get('Sts_Check Out Client') is not None:
        Sts_Check_Out_Client= request.form.get('Sts_Check Out Client')
    if request.form.get('Sts_Check Out Base') is not None:
        Sts_Check_Out_Base= request.form.get('Sts_Check Out Base')
    if request.form.get('Jam_Confirmed') is not None:
        Jam_Confirmed= request.form.get('Jam_Confirmed')
    if request.form.get('Jam_Check_in_Base') is not None:
        Jam_Check_in_Base= request.form.get('Jam_Check_in_Base')
    if request.form.get('Jam_Check_In_Client') is not None:
        Jam_Check_In_Client= request.form.get('Jam_Check_In_Client')
    if request.form.get('Jam_Check_Out_Client') is not None:
        Jam_Check_Out_Client= request.form.get('Jam_Check_Out_Client')
    if request.form.get('Jam_Check_Out_Base') is not None:
        Jam_Check_Out_Base= request.form.get('Jam_Check_Out_Base')
    if request.form.get('Nama') is not None:
        Nama= request.form.get('Nama')
    if request.form.get('Alamat1') is not None:
        Alamat1= request.form.get('Alamat1')
    if request.form.get('Alamat2') is not None:
        Alamat2= request.form.get('Alamat2')
    if request.form.get('Alamat3') is not None:
        Alamat3= request.form.get('Alamat3')
    if request.form.get('No_Polisi') is not None:
        No_Polisi= request.form.get('No_Polisi')
    if request.form.get('Sts_Manifest') is not None:
        Sts_Manifest= request.form.get('Sts_Manifest')
    if request.form.get('Status_Order') is not None:
        Status_Order= request.form.get('Status_Order')



    params = {
        '_Tanggal':Tanggal,
        '_Due_date':Due_date,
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
        '_Jam_Confirmed':Jam_Confirmed,
        '_Jam_Check_in_Base':Jam_Check_in_Base,
        '_Jam_Check_In_Client':Jam_Check_In_Client,
        '_Jam_Check_Out_Client':Jam_Check_Out_Client,
        '_Jam_Check_Out_Base':Jam_Check_Out_Base,
        '_Nama':Nama,
        '_Alamat1':Alamat1,
        '_Alamat2':Alamat2,
        '_Alamat3':Alamat3,
        '_No_Polisi':No_Polisi,
        '_Sts_Manifest':Sts_Manifest,
        '_Status_Order':Status_Order

    }
    print(params)
    query = """UPDATE tbl_manifest_order SET
        Tanggal = %(_Tanggal)s,
        Due_date = %(_Due_date)s,
        Jenis_Order = %(_Jenis_Order)s,
        Pegawai = %(_Pegawai)s,
        Driver = %(_Driver)s,
        Security = %(_Security)s,
        NIP_Pegawai = %(_NIP_Pegawai)s,
        SIM_Driver = %(_SIM_Driver)s,
        No_Kta = %(_No_Kta)s,
        Jenis_Kendaraan = %(_Jenis_Kendaraan)s,
        Bank_Approved = %(_Bank_Approved)s,
        PJPUR_Approved = %(_PJPUR_Approved)s,
        Ref_Order = %(_Ref_Order)s,
        Ref_Mnf_Order = %(_Ref_Mnf_Order)s,
        Cashp_id = %(_Cashp_id)s,
        Sts_Confirmed = %(_Sts_Confirmed)s,
        Sts_Check_in_Base = %(_Sts_Check_in_Base)s,
        Sts_Check in Client = %(_Sts_Check_in_Client)s,
        Sts_Check Out Client = %(_Sts_Check_Out_Client)s,
        Sts_Check Out Base = %(_Sts_Check_Out_Base)s,
        Jam_Confirmed = %(_Jam_Confirmed)s,
        Jam_Check_in_Base = %(_Jam_Check_in_Base)s,
        Jam_Check_In_Client = %(_Jam_Check_In_Client)s,
        Jam_Check_Out_Client = %(_Jam_Check_Out_Client)s,
        Jam_Check_Out_Base = %(_Jam_Check_Out_Base)s,
        Nama = %(_Nama)s,
        Alamat1 = %(_Alamat1)s,
        Alamat2 = %(_Alamat2)s,
        Alamat3 = %(_Alamat3)s,
        No_Polisi = %(_No_Polisi)s,
        Sts_Manifest = %(_Sts_Manifest)s,
        Status_Order = %(_Status_Order)s
        WHERE Cashp_id = %(_Cashp_id)s and Ref_Order = %(_Ref_Order)s
            )"""
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat}
    item_json = json.dumps(res)
    return (item_json)


# ============================================================================
# 5. /api/v1/com/manifest_order/delete
# ============================================================================


@api_manifest_order.route("/api/v1/com/manifest_order/delete", methods=["POST"])
def apiManifestOrderDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_id = ""
    Ref_Order = ""
    if request.form.get('Cashp_id') is not None:
        Cashp_id = request.form.get('Cashp_id')
    if request.form.get('Ref_Order') is not None:
        Ref_Order = request.form.get('Ref_Order')
    params = {
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order
    }
    query = """
        Delete FROM tbl_manifest_order where Cashp_id = %(_Cashp_id)s and Ref_Order = %(_Ref_Order)s
    """
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat}
    item_json = json.dumps(res)
    return (item_json)