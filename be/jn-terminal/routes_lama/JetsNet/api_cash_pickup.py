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
api_pickup_delivery = Blueprint(
    'cash_pickup', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/cash_pickup/list
# ============================================================================


@api_pickup_delivery.route("/api/v1/com/cash_pickup/list", methods=["GET"])
def apiCashPickup():

    query = getCashPickup()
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
                'cashp_id': row['Cashp_ID'],
                'no_spk': row['No_Spk'],
                'tanggal_spk': row['tanggal_spk'],
                'expired_date': row['expired_date'],
                'pjpur': row['PJPUR'],
                'real_time_credit': row['Real_Time_Credit'],
                'jenis_pick_up':row['Jenis_Pick_Up'],
                'nama_pjpur': row['Nama_PJPUR'],
                'wl_sabtu_minggu': row['WL_Sabtu_Minggu'],
                'wl_hari_kerja': row['WL_Hari_Kerja'],
                'wl_hari_libur': row['WL_Hari_Libur'],
                'tarif': row['Tarif'],
                'pembebanan_invoice': row['Pembebanan_Invoice'],
                'limit_cash_pick_up': row['Limit_Cash_Pick_Up'],
                'vaulting_pjpur': row['Vaulting_Pjpur'],
                'bank_nasabah': row['Bank_Nasabah'],
                'rekening_kredit': row['Rekening_Kredit'],
                'kode_cabang': row['Kode_Cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'sub_corporate_name': row['Sub_Corporate_Name'],
                'batas_jam_operasional': row['Batas_Jam_Operasional'],
                'email_bank': row['Email_Bank'],
                'email_pjpur': row['Email_Pjpur'],
                'depot_id': row['depot_id']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res, default=str)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/cash_pickup/detail
# ============================================================================


@api_pickup_delivery.route("/api/v1/com/cash_pickup/detail", methods=["POST"])
def apiCashPickupDetail():
    Cashp_id = ""
    No_Spk = ""
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('no_spk') is not None:
        No_Spk = request.form.get('no_spk')
    params = {
        '_Cashp_id': Cashp_id,
        '_No_Spk': No_Spk
    }
    where = " WHERE Cashp_id = %(_Cashp_id)s and No_Spk = %(_No_Spk)s"
    query = getCashPickup(where)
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
                'cashp_id': row['Cashp_ID'],
                'no_spk': row['No_Spk'],
                'tanggal_spk': row['tanggal_spk'],
                'expired_date': row['expired_date'],
                'pjpur': row['PJPUR'],
                'real_time_credit': row['Real_Time_Credit'],
                'jenis_pick_up':row['Jenis_Pick_Up'],
                'nama_pjpur': row['Nama_PJPUR'],
                'wl_sabtu_minggu': row['WL_Sabtu_Minggu'],
                'wl_hari_kerja': row['WL_Hari_Kerja'],
                'wl_hari_libur': row['WL_Hari_Libur'],
                'tarif': row['Tarif'],
                'pembebanan_invoice': row['Pembebanan_Invoice'],
                'limit_cash_pick_up': row['Limit_Cash_Pick_Up'],
                'vaulting_pjpur': row['Vaulting_Pjpur'],
                'bank_nasabah': row['Bank_Nasabah'],
                'rekening_kredit': row['Rekening_Kredit'],
                'kode_cabang': row['Kode_Cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'sub_corporate_name': row['Sub_Corporate_Name'],
                'batas_jam_operasional': row['Batas_Jam_Operasional'],
                'email_bank': row['Email_Bank'],
                'email_pjpur': row['Email_Pjpur'],
                'depot_id': row['depot_id']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res, default=str)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/cash_pickup/insert
# ============================================================================


@api_pickup_delivery.route("/api/v1/com/cash_pickup/insert", methods=["POST"])
def apiCashPickupInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_ID = ""
    No_Spk = ""
    PJPUR = ""
    Nama_PJPUR = ""
    WL_Sabtu_Minggu = ""
    WL_Hari_Kerja = ""
    WL_Hari_Libur = ""
    Tarif = ""
    Pembebanan_Invoice = ""
    Limit_Cash_Pick_Up = ""
    Vaulting_Pjpur = ""
    Bank_Nasabah = ""
    Rekening_Kredit = ""
    jenis_pick_up = ""
    Kode_Cabang = ""
    Nama_Cabang = ""
    Sub_Corporate_Name = ""
    Batas_Jam_Operasional = ""
    Email_Bank = ""
    Email_Pjpur = ""
    tanggal_spk = ""
    expired_date = ""
    depot_id = ""

    if request.form.get('cashp_id') is not None:
        Cashp_ID = request.form.get('cashp_id')
    if request.form.get('no_spk') is not None:
        No_Spk = request.form.get('no_spk')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('nama_pjpur') is not None:
        Nama_PJPUR = request.form.get('nama_pjpur')
    if request.form.get('wl_sabtu_minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('wl_sabtu_minggu')
    if request.form.get('wl_hari_kerja') is not None:
        WL_Hari_Kerja = request.form.get('wl_hari_kerja')
    if request.form.get('wl_hari_libur') is not None:
        WL_Hari_Libur = request.form.get('wl_hari_libur')
    if request.form.get('tarif') is not None:
        Tarif = request.form.get('tarif')
    if request.form.get('pembebanan_invoice') is not None:
        Pembebanan_Invoice = request.form.get('pembebanan_invoice')
    if request.form.get('jenis_pick_up') is not None:
        jenis_pick_up = request.form.get('jenis_pick_up')
    if request.form.get('limit_cash_pick_up') is not None:
        Limit_Cash_Pick_Up = request.form.get('limit_cash_pick_up')
    if request.form.get('vaulting_pjpur') is not None:
        Vaulting_Pjpur = request.form.get('vaulting_pjpur')
    if request.form.get('bank_nasabah') is not None:
        Bank_Nasabah = request.form.get('bank_nasabah')
    if request.form.get('rekening_kredit') is not None:
        Rekening_Kredit = request.form.get('rekening_kredit')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('sub_corporate_name') is not None:
        Sub_Corporate_Name = request.form.get('sub_corporate_name')
    if request.form.get('batas_jam_operasional') is not None:
        Batas_Jam_Operasional = request.form.get('batas_jam_operasional')
    if request.form.get('email_bank') is not None:
        Email_Bank = request.form.get('email_bank')
    if request.form.get('email_pjpur') is not None:
        Email_Pjpur = request.form.get('email_pjpur')
    if request.form.get('tanggal_spk') is not None:
        tanggal_spk = request.form.get('tanggal_spk')
    if request.form.get('expired_date') is not None:
        expired_date = request.form.get('expired_date')
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    params = {
        '_Cashp_ID': Cashp_ID,
        '_No_Spk': No_Spk,
        '_PJPUR': PJPUR,
        '_Nama_PJPUR': Nama_PJPUR,
        '_WL_Sabtu_Minggu': WL_Sabtu_Minggu,
        '_WL_Hari_Kerja': WL_Hari_Kerja,
        '_WL_Hari_Libur': WL_Hari_Libur,
        '_Tarif': Tarif,
        '_Pembebanan_Invoice': Pembebanan_Invoice,
        '_jenis_pick_up': jenis_pick_up,
        '_Limit_Cash_Pick_Up': Limit_Cash_Pick_Up,
        '_Vaulting_Pjpur': Vaulting_Pjpur,
        '_Bank_Nasabah': Bank_Nasabah,
        '_Rekening_Kredit': Rekening_Kredit,
        '_Kode_Cabang': Kode_Cabang,
        '_Nama_Cabang': Nama_Cabang,
        '_Sub_Corporate_Name': Sub_Corporate_Name,
        '_Batas_Jam_Operasional': Batas_Jam_Operasional,
        '_Email_Bank': Email_Bank,
        '_Email_Pjpur': Email_Pjpur,
        '_tanggal_spk': tanggal_spk,
        '_expired_date': expired_date,
        '_depot_id': depot_id,
    }
    #print(params)
    query = """insert into tbl_cash_pick_up (
        Cashp_ID,
        No_Spk,
        PJPUR,
        Nama_PJPUR,
        WL_Sabtu_Minggu,
        WL_Hari_Kerja,
        WL_Hari_Libur,
        Tarif,
        Pembebanan_Invoice,
        Jenis_Pick_Up,
        Limit_Cash_Pick_Up,
        Vaulting_Pjpur,
        Bank_Nasabah,
        Rekening_Kredit,
        Kode_Cabang,
        Nama_Cabang,
        Sub_Corporate_Name,
        Batas_Jam_Operasional,
        Email_Bank,
        Email_Pjpur,
        tanggal_spk,
        expired_date,
        depot_id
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
        %(_jenis_pick_up)s,
        %(_Limit_Cash_Pick_Up)s,
        %(_Vaulting_Pjpur)s,
        %(_Bank_Nasabah)s,
        %(_Rekening_Kredit)s,
        %(_Kode_Cabang)s,
        %(_Nama_Cabang)s,
        %(_Sub_Corporate_Name)s,
        %(_Batas_Jam_Operasional)s,
        %(_Email_Bank)s,
        %(_Email_Pjpur)s,
        %(_tanggal_spk)s,
        %(_expired_date)s,
        %(_depot_id)s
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
# 4. /api/v1/com/cash_pickup/update
# ============================================================================


@api_pickup_delivery.route("/api/v1/com/cash_pickup/update", methods=["POST"])
def apiCashPickupUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_ID = ""
    No_Spk = ""
    PJPUR = ""
    Nama_PJPUR = ""
    WL_Sabtu_Minggu = ""
    WL_Hari_Kerja = ""
    WL_Hari_Libur = ""
    Tarif = ""
    Pembebanan_Invoice = ""
    Limit_Cash_Pick_Up = ""
    Vaulting_Pjpur = ""
    Bank_Nasabah = ""
    Rekening_Kredit = ""
    jenis_pick_up = ""
    Kode_Cabang = ""
    Nama_Cabang = ""
    Sub_Corporate_Name = ""
    Batas_Jam_Operasional = ""
    Email_Bank = ""
    Email_Pjpur = ""
    tanggal_spk = ""
    expired_date = ""

    if request.form.get('cashp_id') is not None:
        Cashp_ID = request.form.get('cashp_id')
    if request.form.get('no_spk') is not None:
        No_Spk = request.form.get('no_spk')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('nama_pjpur') is not None:
        Nama_PJPUR = request.form.get('nama_pjpur')
    if request.form.get('wl_sabtu_minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('wl_sabtu_minggu')
    if request.form.get('wl_hari_kerja') is not None:
        WL_Hari_Kerja = request.form.get('wl_hari_kerja')
    if request.form.get('wl_hari_libur') is not None:
        WL_Hari_Libur = request.form.get('wl_hari_libur')
    if request.form.get('tarif') is not None:
        Tarif = request.form.get('tarif')
    if request.form.get('pembebanan_invoice') is not None:
        Pembebanan_Invoice = request.form.get('pembebanan_invoice')
    if request.form.get('jenis_pick_up') is not None:
        jenis_pick_up = request.form.get('jenis_pick_up')
    if request.form.get('limit_cash_pick_up') is not None:
        Limit_Cash_Pick_Up = request.form.get('limit_cash_pick_up')
    if request.form.get('vaulting_pjpur') is not None:
        Vaulting_Pjpur = request.form.get('vaulting_pjpur')
    if request.form.get('bank_nasabah') is not None:
        Bank_Nasabah = request.form.get('bank_nasabah')
    if request.form.get('rekening_kredit') is not None:
        Rekening_Kredit = request.form.get('rekening_kredit')
    if request.form.get('kode_cabang') is not None:
        Kode_Cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('sub_corporate_name') is not None:
        Sub_Corporate_Name = request.form.get('sub_corporate_name')
    if request.form.get('batas_jam_operasional') is not None:
        Batas_Jam_Operasional = request.form.get('batas_jam_operasional')
    if request.form.get('email_bank') is not None:
        Email_Bank = request.form.get('email_bank')
    if request.form.get('email_pjpur') is not None:
        Email_Pjpur = request.form.get('email_pjpur')
    if request.form.get('tanggal_spk') is not None:
        tanggal_spk = request.form.get('tanggal_spk')
    if request.form.get('expired_date') is not None:
        expired_date = request.form.get('expired_date')

    params = {
        '_Cashp_ID': Cashp_ID,
        '_No_Spk': No_Spk,
        '_PJPUR': PJPUR,
        '_Nama_PJPUR': Nama_PJPUR,
        '_WL_Sabtu_Minggu': WL_Sabtu_Minggu,
        '_WL_Hari_Kerja': WL_Hari_Kerja,
        '_WL_Hari_Libur': WL_Hari_Libur,
        '_Tarif': Tarif,
        '_Pembebanan_Invoice': Pembebanan_Invoice,
        '_jenis_pick_up': jenis_pick_up,
        '_Limit_Cash_Pick_Up': Limit_Cash_Pick_Up,
        '_Vaulting_Pjpur': Vaulting_Pjpur,
        '_Bank_Nasabah': Bank_Nasabah,
        '_Rekening_Kredit': Rekening_Kredit,
        '_Kode_Cabang': Kode_Cabang,
        '_Nama_Cabang': Nama_Cabang,
        '_Sub_Corporate_Name': Sub_Corporate_Name,
        '_Batas_Jam_Operasional': Batas_Jam_Operasional,
        '_Email_Bank': Email_Bank,
        '_Email_Pjpur': Email_Pjpur,
        '_tanggal_spk': tanggal_spk,
        '_expired_date': expired_date,
    }
    #print(params)
    query = """UPDATE tbl_cash_pick_up SET
        Cashp_ID=%(_Cashp_ID)s,
        No_Spk=%(_No_Spk)s,
        PJPUR=%(_PJPUR)s,
        Nama_PJPUR=%(_Nama_PJPUR)s,
        WL_Sabtu_Minggu=%(_WL_Sabtu_Minggu)s,
        WL_Hari_Kerja=%(_WL_Hari_Kerja)s,
        WL_Hari_Libur=%(_WL_Hari_Libur)s,
        Tarif=%(_Tarif)s,
        Pembebanan_Invoice=%(_Pembebanan_Invoice)s,
        Jenis_Pick_Up=%(_jenis_pick_up)s,
        Limit_Cash_Pick_Up=%(_Limit_Cash_Pick_Up)s,
        Vaulting_Pjpur=%(_Vaulting_Pjpur)s,
        Bank_Nasabah=%(_Bank_Nasabah)s,
        Rekening_Kredit=%(_Rekening_Kredit)s,
        Kode_Cabang=%(_Kode_Cabang)s,
        Nama_Cabang=%(_Nama_Cabang)s,
        Sub_Corporate_Name=%(_Sub_Corporate_Name)s,
        Batas_Jam_Operasional=%(_Batas_Jam_Operasional)s,
        Email_Bank=%(_Email_Bank)s,
        Email_Pjpur=%(_Email_Pjpur)s
        WHERE Cashp_ID = %(_Cashp_ID)s and No_Spk = %(_No_Spk)s"""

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
# 5. /api/v1/com/cash_pickup/delete
# ============================================================================


@api_pickup_delivery.route("/api/v1/com/cash_pickup/delete", methods=["POST"])
def apiCashPickupDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_ID = ""
    No_Spk = ""
    if request.form.get('cashp_id') is not None:
        Cashp_ID = request.form.get('cashp_id')
    if request.form.get('no_spk') is not None:
        No_Spk = request.form.get('no_spk')
    params = {
        'Cashp_ID': Cashp_ID,
        '_No_Spk': No_Spk
    }
    query = """
        Delete FROM tbl_cash_pick_up where Cashp_ID = %(Cashp_ID)s and No_Spk = %(_No_Spk)s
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
