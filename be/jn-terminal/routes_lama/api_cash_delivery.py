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
api_cash_delivery = Blueprint(
    'cash_delivery', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/cash_delivery/list
# ============================================================================


@api_cash_delivery.route("/api/v1/com/cash_delivery/list", methods=["GET"])
def apiCashDelivery():

    query = getCashDelivery()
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
                'Cashp_ID': row['Cashp_ID'],
                'No_Spk': row['No_Spk'],
                'PJPUR': row['PJPUR'],
                'Nama_PJPUR': row['Nama_PJPUR'],
                'WL_Sabtu_Minggu': row['WL_Sabtu_Minggu'],
                'WL_Hari_Kerja': row['WL_Hari_Kerja'],
                'WL_Hari_Libur': row['WL_Hari_Libur'],
                'Tarif': row['Tarif'],
                'Pembebanan_Invoice': row['Pembebanan_Invoice'],
                'Limit_Cash_Pick_Up': row['Limit_Cash_Pick_Up'],
                'Vaulting_Pjpur': row['Vaulting_Pjpur'],
                'Bank_Nasabah': row['Bank_Nasabah'],
                'Rekening_Debet': row['Rekening_Debet'],
                'Kode_Cabang': row['Kode_Cabang'],
                'Nama_Cabang': row['Nama_Cabang'],
                'Sub_Corporate_Name': row['Sub_Corporate_Name'],
                'Batas_Jam_Operasional': row['Batas_Jam_Operasional'],
                'Email_Bank': row['Email_Bank'],
                'Email_Pjpur': row['Email_Pjpur']

            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/cash_delivery/detail
# ============================================================================


@api_cash_delivery.route("/api/v1/com/cash_delivery/detail", methods=["POST"])
def apiCashDeliveryDetail():
    Cashp_id = ""
    No_Spk = ""
    if request.form.get('Cashp_id') is not None:
        Cashp_id = request.form.get('Cashp_id')
    if request.form.get('No_Spk') is not None:
        No_Spk = request.form.get('No_Spk')
    params = {
        '_Cashp_id': Cashp_id,
        '_No_Spk': No_Spk
    }
    where = " WHERE Cashp_id = %(_Cashp_id)s and No_Spk = %(_No_Spk)s"
    query = getCashDelivery(where)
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
                'Cashp_ID': row['Cashp_ID'],
                'No_Spk': row['No_Spk'],
                'PJPUR': row['PJPUR'],
                'Nama_PJPUR': row['Nama_PJPUR'],
                'WL_Sabtu_Minggu': row['WL_Sabtu_Minggu'],
                'WL_Hari_Kerja': row['WL_Hari_Kerja'],
                'WL_Hari_Libur': row['WL_Hari_Libur'],
                'Tarif': row['Tarif'],
                'Pembebanan_Invoice': row['Pembebanan_Invoice'],
                'Limit_Cash_Pick_Up': row['Limit_Cash_Pick_Up'],
                'Vaulting_Pjpur': row['Vaulting_Pjpur'],
                'Bank_Nasabah': row['Bank_Nasabah'],
                'Rekening_Debet': row['Rekening_Debet'],
                'Kode_Cabang': row['Kode_Cabang'],
                'Nama_Cabang': row['Nama_Cabang'],
                'Sub_Corporate_Name': row['Sub_Corporate_Name'],
                'Batas_Jam_Operasional': row['Batas_Jam_Operasional'],
                'Email_Bank': row['Email_Bank'],
                'Email_Pjpur': row['Email_Pjpur']

            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/cash_delivery/insert
# ============================================================================


@api_cash_delivery.route("/api/v1/com/cash_delivery/insert", methods=["POST"])
def apiCashDeliveryInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_ID=""
    No_Spk=""
    PJPUR=""
    Nama_PJPUR=""
    WL_Sabtu_Minggu=""
    WL_Hari_Kerja=""
    WL_Hari_Libur=""
    Tarif=""
    Pembebanan_Invoice=""
    Limit_Cash_Pick_Up=""
    Vaulting_Pjpur=""
    Bank_Nasabah=""
    Rekening_Debet=""
    Kode_Cabang=""
    Nama_Cabang=""
    Sub_Corporate_Name=""
    Batas_Jam_Operasional=""
    Email_Bank=""
    Email_Pjpur=""

    if request.form.get('Cashp_ID') is not None:
        Cashp_ID = request.form.get('Cashp_ID')
    if request.form.get('No_Spk') is not None:
        No_Spk = request.form.get('No_Spk')
    if request.form.get('PJPUR') is not None:
        PJPUR = request.form.get('PJPUR')
    if request.form.get('Nama_PJPUR') is not None:
        Nama_PJPUR = request.form.get('Nama_PJPUR')
    if request.form.get('WL_Sabtu_Minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('WL_Sabtu_Minggu')
    if request.form.get('WL_Hari_Kerja') is not None:
        WL_Hari_Kerja = request.form.get('WL_Hari_Kerja')
    if request.form.get('WL_Hari_Libur') is not None:
        WL_Hari_Libur = request.form.get('WL_Hari_Libur')
    if request.form.get('Tarif') is not None:
        Tarif = request.form.get('Tarif')
    if request.form.get('Pembebanan_Invoice') is not None:
        Pembebanan_Invoice = request.form.get('Pembebanan_Invoice')
    if request.form.get('Limit_Cash_Pick_Up') is not None:
        Limit_Cash_Pick_Up = request.form.get('Limit_Cash_Pick_Up')
    if request.form.get('Vaulting_Pjpur') is not None:
        Vaulting_Pjpur = request.form.get('Vaulting_Pjpur')
    if request.form.get('Bank_Nasabah') is not None:
        Bank_Nasabah = request.form.get('Bank_Nasabah')
    if request.form.get('Rekening_Debet') is not None:
        Rekening_Debet = request.form.get('Rekening_Debet')
    if request.form.get('Kode_Cabang') is not None:
        Kode_Cabang = request.form.get('Kode_Cabang')
    if request.form.get('Nama_Cabang') is not None:
        Nama_Cabang = request.form.get('Nama_Cabang')
    if request.form.get('Sub_Corporate_Name') is not None:
        Sub_Corporate_Name = request.form.get('Sub_Corporate_Name')
    if request.form.get('Batas_Jam_Operasional') is not None:
        Batas_Jam_Operasional = request.form.get('Batas_Jam_Operasional')
    if request.form.get('Email_Bank') is not None:
        Email_Bank = request.form.get('Email_Bank')
    if request.form.get('Email_Pjpur') is not None:
        Email_Pjpur = request.form.get('Email_Pjpur')


    params = {
        '_Cashp_ID':Cashp_ID,
        '_No_Spk':No_Spk,
        '_PJPUR':PJPUR,
        '_Nama_PJPUR':Nama_PJPUR,
        '_WL_Sabtu_Minggu':WL_Sabtu_Minggu,
        '_WL_Hari_Kerja':WL_Hari_Kerja,
        '_WL_Hari_Libur':WL_Hari_Libur,
        '_Tarif':Tarif,
        '_Pembebanan_Invoice':Pembebanan_Invoice,
        '_Limit_Cash_Pick_Up':Limit_Cash_Pick_Up,
        '_Vaulting_Pjpur':Vaulting_Pjpur,
        '_Bank_Nasabah':Bank_Nasabah,
        '_Rekening_Debet':Rekening_Debet,
        '_Kode_Cabang':Kode_Cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_Sub_Corporate_Name':Sub_Corporate_Name,
        '_Batas_Jam_Operasional':Batas_Jam_Operasional,
        '_Email_Bank':Email_Bank,
        '_Email_Pjpur':Email_Pjpur,
    }
    print(params)
    query = """insert into tbl_cash_delivery (
        Cashp_ID,
        No_Spk,
        PJPUR,
        Nama_PJPUR,
        WL_Sabtu_Minggu,
        WL_Hari_Kerja,
        WL_Hari_Libur,
        Tarif,
        Pembebanan_Invoice,
        Limit_Cash_Pick_Up,
        Vaulting_Pjpur,
        Bank_Nasabah,
        Rekening_Debet,
        Kode_Cabang,
        Nama_Cabang,
        Sub_Corporate_Name,
        Batas_Jam_Operasional,
        Email_Bank,
        Email_Pjpur
        )
        values (
        %(_Cashp_ID)s,
        %(_No_Spk)s,
        %(_PJPUR)s,
        %(_Nama_PJPUR)s,
        %(_WL_Sabtu_Minggu)s,
        %(_WL_Hari_Kerja)s,
        %(_WL_Hari_Libur)s,
        %(_Tarif)s,
        %(_Pembebanan_Invoice)s,
        %(_Limit_Cash_Pick_Up)s,
        %(_Vaulting_Pjpur)s,
        %(_Bank_Nasabah)s,
        %(_Rekening_Debet)s,
        %(_Kode_Cabang)s,
        %(_Nama_Cabang)s,
        %(_Sub_Corporate_Name)s,
        %(_Batas_Jam_Operasional)s,
        %(_Email_Bank)s,
        %(_Email_Pjpur)s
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
# 4. /api/v1/com/cash_delivery/update
# ============================================================================


@api_cash_delivery.route("/api/v1/com/cash_delivery/update", methods=["POST"])
def apiCashDeliveryUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_ID=""
    No_Spk=""
    PJPUR=""
    Nama_PJPUR=""
    WL_Sabtu_Minggu=""
    WL_Hari_Kerja=""
    WL_Hari_Libur=""
    Tarif=""
    Pembebanan_Invoice=""
    Limit_Cash_Pick_Up=""
    Vaulting_Pjpur=""
    Bank_Nasabah=""
    Rekening_Debet=""
    Kode_Cabang=""
    Nama_Cabang=""
    Sub_Corporate_Name=""
    Batas_Jam_Operasional=""
    Email_Bank=""
    Email_Pjpur=""

    if request.form.get('Cashp_ID') is not None:
        Cashp_ID = request.form.get('Cashp_ID'),
    if request.form.get('No_Spk') is not None:
        No_Spk = request.form.get('No_Spk'),
    if request.form.get('PJPUR') is not None:
        PJPUR = request.form.get('PJPUR'),
    if request.form.get('Nama_PJPUR') is not None:
        Nama_PJPUR = request.form.get('Nama_PJPUR'),
    if request.form.get('WL_Sabtu_Minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('WL_Sabtu_Minggu'),
    if request.form.get('WL_Hari_Kerja') is not None:
        WL_Hari_Kerja = request.form.get('WL_Hari_Kerja'),
    if request.form.get('WL_Hari_Libur') is not None:
        WL_Hari_Libur = request.form.get('WL_Hari_Libur'),
    if request.form.get('Tarif') is not None:
        Tarif = request.form.get('Tarif'),
    if request.form.get('Pembebanan_Invoice') is not None:
        Pembebanan_Invoice = request.form.get('Pembebanan_Invoice'),
    if request.form.get('Limit_Cash_Pick_Up') is not None:
        Limit_Cash_Pick_Up = request.form.get('Limit_Cash_Pick_Up'),
    if request.form.get('Vaulting_Pjpur') is not None:
        Vaulting_Pjpur = request.form.get('Vaulting_Pjpur'),
    if request.form.get('Bank_Nasabah') is not None:
        Bank_Nasabah = request.form.get('Bank_Nasabah'),
    if request.form.get('Rekening_Debet') is not None:
        Rekening_Debet = request.form.get('Rekening_Debet'),
    if request.form.get('Kode_Cabang') is not None:
        Kode_Cabang = request.form.get('Kode_Cabang'),
    if request.form.get('Nama_Cabang') is not None:
        Nama_Cabang = request.form.get('Nama_Cabang'),
    if request.form.get('Sub_Corporate_Name') is not None:
        Sub_Corporate_Name = request.form.get('Sub_Corporate_Name'),
    if request.form.get('Batas_Jam_Operasional') is not None:
        Batas_Jam_Operasional = request.form.get('Batas_Jam_Operasional'),
    if request.form.get('Email_Bank') is not None:
        Email_Bank = request.form.get('Email_Bank'),
    if request.form.get('Email_Pjpur') is not None:
        Email_Pjpur = request.form.get('Email_Pjpur')


    params = {
        '_Cashp_ID':Cashp_ID,
        '_No_Spk':No_Spk,
        '_PJPUR':PJPUR,
        '_Nama_PJPUR':Nama_PJPUR,
        '_WL_Sabtu_Minggu':WL_Sabtu_Minggu,
        '_WL_Hari_Kerja':WL_Hari_Kerja,
        '_WL_Hari_Libur':WL_Hari_Libur,
        '_Tarif':Tarif,
        '_Pembebanan_Invoice':Pembebanan_Invoice,
        '_Limit_Cash_Pick_Up':Limit_Cash_Pick_Up,
        '_Vaulting_Pjpur':Vaulting_Pjpur,
        '_Bank_Nasabah':Bank_Nasabah,
        '_Rekening_Debet':Rekening_Debet,
        '_Kode_Cabang':Kode_Cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_Sub_Corporate_Name':Sub_Corporate_Name,
        '_Batas_Jam_Operasional':Batas_Jam_Operasional,
        '_Email_Bank':Email_Bank,
        '_Email_Pjpur':Email_Pjpur,
    }
    query = """UPDATE into tbl_cash_delivery SET
        Cashp_ID=%(_Cashp_ID)s,
        No_Spk=%(_No_Spk)s,
        PJPUR=%(_PJPUR)s,
        Nama_PJPUR=%(_Nama_PJPUR)s,
        WL_Sabtu_Minggu=%(_WL_Sabtu_Minggu)s,
        WL_Hari_Kerja=%(_WL_Hari_Kerja)s,
        WL_Hari_Libur=%(_WL_Hari_Libur)s,
        Tarif=%(_Tarif)s,
        Pembebanan_Invoice=%(_Pembebanan_Invoice)s,
        Limit_Cash_Pick_Up=%(_Limit_Cash_Pick_Up)s,
        Vaulting_Pjpur=%(_Vaulting_Pjpur)s,
        Bank_Nasabah=%(_Bank_Nasabah)s,
        Rekening_Debet=%(_Rekening_Debet)s,
        Kode_Cabang=%(_Kode_Cabang)s,
        Nama_Cabang=%(_Nama_Cabang)s,
        Sub_Corporate_Name=%(_Sub_Corporate_Name)s,
        Batas_Jam_Operasional=%(_Batas_Jam_Operasional)s,
        Email_Bank=%(_Email_Bank)s,
        Email_Pjpur=%(_Email_Pjpur)s
        WHERE Cashp_id = %(_Cashp_id)s and No_Spk = %(_No_Spk)s)"""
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
# 5. /api/v1/com/cash_delivery/delete
# ============================================================================


@api_cash_delivery.route("/api/v1/com/cash_delivery/delete", methods=["POST"])
def apiCashDeliveryDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_id = ""
    No_Spk = ""
    if request.form.get('Cashp_id') is not None:
        Cashp_id = request.form.get('Cashp_id')
    if request.form.get('No_Spk') is not None:
        No_Spk = request.form.get('No_Spk')
    params = {
        '_Cashp_id': Cashp_id,
        '_No_Spk': No_Spk
    }
    query = """
        Delete FROM tbl_cash_delivery where Cashp_id = %(_Cashp_id)s and No_Spk = %(_No_Spk)s
    """
    # print(query)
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