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
api_order_management_delivery = Blueprint(
    'order_management_delivery', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/order_delivery/list
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/list", methods=["GET"])
def apiOrderManagementDelivery():

    query = getManagementDelivery()
    # print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor()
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
                'tanggal': str(row[0]),
                'cashp_id': row[1],
                'ref_order': row[2],
                'sub_corporate_name': row[3],
                'wl_hari_kerja': row[4],
                'wl_sabtu_minggu': row[5],
                'wl_hari_libur': row[6],
                'bank_nasabah': row[7],
                'rekening_debit': row[8],
                'pjpur': row[9],
                'nama_pjpur': row[10],
                'due_date': str(row[11]),
                'currency': row[12],
                'denom': row[13],
                'lembar': row[14],
                'nominal': row[15],
                'status': row[16],
                'bank_approved': row[17],
                'pjpur_approved': row[18],
                'user_id': row[19],
                'kode_depo': row[20],
                'kode_rcc': row[21],
                'over_time': row[22],
                'batas_jam_operasional': row[23],
                'sts_over_time': row[24],
                'email_pjpur_bank': row[25],
                'email_pjpur_pjpur': row[26],
                'status_order': row[27],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/order_delivery/detail
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/detail", methods=["POST"])
def apiOrderManagementDeliveryDetails():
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
    where = "where Cashp_id =  %(_Cashp_id)s and Ref_Order =  %(_Ref_Order)s"
    query = getManagementDelivery(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor()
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
                'tanggal': str(row[0]),
                'cashp_id': row[1],
                'ref_order': row[2],
                'sub_corporate_name': row[3],
                'wl_hari_kerja': row[4],
                'wl_sabtu_minggu': row[5],
                'wl_hari_libur': row[6],
                'bank_nasabah': row[7],
                'rekening_debit': row[8],
                'pjpur': row[9],
                'nama_pjpur': row[10],
                'due_date': str(row[11]),
                'currency': row[12],
                'denom': row[13],
                'lembar': row[14],
                'nominal': row[15],
                'status': row[16],
                'bank_approved': row[17],
                'pjpur_approved': row[18],
                'user_id': row[19],
                'kode_depo': row[20],
                'kode_rcc': row[21],
                'over_time': row[22],
                'batas_jam_operasional': row[23],
                'sts_over_time': row[24],
                'email_pjpur_bank': row[25],
                'email_pjpur_pjpur': row[26],
                'status_order': row[27],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/order_delivery/insert
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/insert", methods=["POST"])
def apiOrderManagementDeliveryInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal = ""
    Cashp_id = ""
    Sub_Corporate_Name = ""
    Ref_Order = ""
    Batas_Jam_Operasional = ""
    WL_Hari_Kerja = ""
    WL_Sabtu_Minggu = ""
    WL_Hari_Libur = ""
    Kode_Depo = ""
    Bank_Nasabah = ""
    Rekening_Debet = ""
    Due_date = ""
    Currency = ""
    Denom = ""
    Lembar = ""
    Nominal = ""
    Status = ""
    Email_Pjpur = ""
    PJPUR = ""
    Nama_Pjpur = ""
    Bank_Approved = ""
    PJPUR_Approved = ""
    Userid = ""
    Kode_RCC = ""
    Over_Time = ""
    Sts_Over_Time = ""
    Email_Bank = ""
    Status_Order = ""

    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('sub_corporate_name') is not None:
        Sub_Corporate_Name = request.form.get('sub_corporate_name')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('batas_jam_operasional') is not None:
        Batas_Jam_Operasional = request.form.get('batas_jam_operasional')
    if request.form.get('wl_hari_kerja') is not None:
        WL_Hari_Kerja = request.form.get('wl_hari_kerja')
    if request.form.get('wl_sabtu_minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('wl_sabtu_minggu')
    if request.form.get('wl_hari_libur') is not None:
        WL_Hari_Libur = request.form.get('wl_hari_libur')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('bank_nasabah') is not None:
        Bank_Nasabah = request.form.get('bank_nasabah')
    if request.form.get('rekening_debet') is not None:
        Rekening_Debet = request.form.get('rekening_debet')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('currency') is not None:
        Currency = request.form.get('currency')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('email_pjpur') is not None:
        Email_Pjpur = request.form.get('email_pjpur')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        PJPUR_Approved = request.form.get('pjpur_approved')
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('kode_rcc') is not None:
        Kode_RCC = request.form.get('kode_rcc')
    if request.form.get('over_time') is not None:
        Over_Time = request.form.get('over_time')
    if request.form.get('sts_over_time') is not None:
        Sts_Over_Time = request.form.get('sts_over_time')
    if request.form.get('email_bank') is not None:
        Email_Bank = request.form.get('email_bank')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')

    params = {
        '_Tanggal': Tanggal,
        '_Cashp_id': Cashp_id,
        '_Sub_Corporate_Name': Sub_Corporate_Name,
        '_Ref_Order': Ref_Order,
        '_Batas_Jam_Operasional': Batas_Jam_Operasional,
        '_WL_Hari_Kerja': WL_Hari_Kerja,
        '_WL_Sabtu_Minggu': WL_Sabtu_Minggu,
        '_WL_Hari_Libur': WL_Hari_Libur,
        '_Bank_Nasabah': Bank_Nasabah,
        '_Bank_Approved': Bank_Approved,
        '_PJPUR_Approved': PJPUR_Approved,
        '_Userid': Userid,
        '_Kode_RCC': Kode_RCC,
        '_Over_Time': Over_Time,
        '_Sts_Over_Time': Sts_Over_Time,
        '_Email_Bank': Email_Bank,
        '_Status_Order': Status_Order,
        '_Rekening_Debet': Rekening_Debet,
        '_PJPUR': PJPUR,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Kode_Depo': Kode_Depo,
        '_Due_date': Due_date,
        '_Currency': Currency,
        '_Denom': Denom,
        '_Lembar': Lembar,
        '_Nominal': Nominal,
        '_Status': Status,
        '_Email_Pjpur': Email_Pjpur
    }
    query = """insert into tbl_om_cd (
        Tanggal,
        Cashp_id,
        Ref_Order,
        Sub_Corporate_Name,
        WL_Hari_Kerja,
        WL_Sabtu_Minggu,
        WL_Hari_Libur,
        Bank_Nasabah,
        Rekening_Debet,
        PJPUR,
        Nama_PJPUR,
        Due_date,
        Currency,
        Denom,
        Lembar,
        Nominal,
        Status,
        Bank_Approved,
        PJPUR_Approved,
        Userid,
        Kode_Depo,
        Kode_RCC,
        Over_Time,
        Batas_Jam_Operasional,
        Sts_Over_Time,
        Email_Pjpur_Bank,
        Email_Pjpur_PJPUR,
        Status_Order)
        values (
        %(_Tanggal)s,
        %(_Cashp_id)s,
        %(_Ref_Order)s,
        %(_Sub_Corporate_Name)s,
        %(_WL_Hari_Kerja)s,
        %(_WL_Sabtu_Minggu)s,
        %(_WL_Hari_Libur)s,
        %(_Bank_Nasabah)s,
        %(_Rekening_Debet)s,
        %(_PJPUR)s,
        %(_Nama_Pjpur)s,
        %(_Due_date)s,
        %(_Currency)s,
        %(_Denom)s,
        %(_Lembar)s,
        %(_Nominal)s,
        %(_Status)s,
        %(_Bank_Approved)s,
        %(_PJPUR_Approved)s,
        %(_Userid)s,
        %(_Kode_Depo)s,
        %(_Kode_RCC)s,
        %(_Over_Time)s,
        %(_Batas_Jam_Operasional)s,
        %(_Sts_Over_Time)s,
        %(_Email_Bank)s,
        %(_Email_Pjpur)s,
        %(_Status_Order)s
            )"""
    print(query)
    mycursor.execute(query, params)
    mydb.commit()

    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'kode_bank': row[0],
                'nama_bank': row[1]
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 4. /api/v1/com/order_delivery/update
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/update", methods=["POST"])
def apiOrderManagementDeliveryUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal = ""
    Cashp_id = ""
    Sub_Corporate_Name = ""
    Ref_Order = ""
    Batas_Jam_Operasional = ""
    WL_Hari_Kerja = ""
    WL_Sabtu_Minggu = ""
    WL_Hari_Libur = ""
    Kode_Depo = ""
    Bank_Nasabah = ""
    Rekening_Debet = ""
    Due_date = ""
    Currency = ""
    Denom = ""
    Lembar = ""
    Nominal = ""
    Status = ""
    Email_Pjpur = ""
    PJPUR = ""
    Nama_Pjpur = ""
    Bank_Approved = ""
    PJPUR_Approved = ""
    Userid = ""
    Kode_RCC = ""
    Over_Time = ""
    Sts_Over_Time = ""
    Email_Bank = ""
    Status_Order = ""

    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('sub_corporate_name') is not None:
        Sub_Corporate_Name = request.form.get('sub_corporate_name')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('batas_jam_operasional') is not None:
        Batas_Jam_Operasional = request.form.get('batas_jam_operasional')
    if request.form.get('wl_hari_kerja') is not None:
        WL_Hari_Kerja = request.form.get('wl_hari_kerja')
    if request.form.get('wl_sabtu_minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('wl_sabtu_minggu')
    if request.form.get('wl_hari_libur') is not None:
        WL_Hari_Libur = request.form.get('wl_hari_libur')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('bank_nasabah') is not None:
        Bank_Nasabah = request.form.get('bank_nasabah')
    if request.form.get('rekening_debet') is not None:
        Rekening_Debet = request.form.get('rekening_debet')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('currency') is not None:
        Currency = request.form.get('currency')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('email_pjpur') is not None:
        Email_Pjpur = request.form.get('email_pjpur')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        PJPUR_Approved = request.form.get('pjpur_approved')
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('kode_rcc') is not None:
        Kode_RCC = request.form.get('kode_rcc')
    if request.form.get('over_time') is not None:
        Over_Time = request.form.get('over_time')
    if request.form.get('sts_over_time') is not None:
        Sts_Over_Time = request.form.get('sts_over_time')
    if request.form.get('email_bank') is not None:
        Email_Bank = request.form.get('email_bank')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')

    params = {
        '_Tanggal': Tanggal,
        '_Cashp_id': Cashp_id,
        '_Sub_Corporate_Name': Sub_Corporate_Name,
        '_Ref_Order': Ref_Order,
        '_Batas_Jam_Operasional': Batas_Jam_Operasional,
        '_WL_Hari_Kerja': WL_Hari_Kerja,
        '_WL_Sabtu_Minggu': WL_Sabtu_Minggu,
        '_WL_Hari_Libur': WL_Hari_Libur,
        '_Bank_Nasabah': Bank_Nasabah,
        '_Bank_Approved': Bank_Approved,
        '_PJPUR_Approved': PJPUR_Approved,
        '_Userid': Userid,
        '_Kode_RCC': Kode_RCC,
        '_Over_Time': Over_Time,
        '_Sts_Over_Time': Sts_Over_Time,
        '_Email_Bank': Email_Bank,
        '_Status_Order': Status_Order,
        '_Rekening_Debet': Rekening_Debet,
        '_PJPUR': PJPUR,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Kode_Depo': Kode_Depo,
        '_Due_date': Due_date,
        '_Currency': Currency,
        '_Denom': Denom,
        '_Lembar': Lembar,
        '_Nominal': Nominal,
        '_Status': Status,
        '_Email_Pjpur': Email_Pjpur
    }
    query = """
    update tbl_om_cd set
    Tanggal = %(_Tanggal)s,
    Cashp_id = %(_Cashp_id)s,
    Ref_Order = %(_Ref_Order)s,
    Sub_Corporate_Name = %(_Sub_Corporate_Name)s,
    WL_Hari_Kerja = %(_WL_Hari_Kerja)s,
    WL_Sabtu_Minggu = %(_WL_Sabtu_Minggu)s,
    WL_Hari_Libur = %(_WL_Hari_Libur)s,
    Bank_Nasabah = %(_Bank_Nasabah)s,
    Rekening_Debet = %(_Rekening_Debet)s,
    PJPUR = %(_PJPUR)s,
    Nama_PJPUR = %(_Nama_Pjpur)s,
    Due_date = %(_Due_date)s,
    Currency = %(_Currency)s,
    Denom = %(_Denom)s,
    Lembar = %(_Lembar)s,
    Nominal = %(_Nominal)s,
    Status = %(_Status)s,
    Bank_Approved = %(_Bank_Approved)s,
    PJPUR_Approved = %(_PJPUR_Approved)s,
    Userid = %(_Userid)s,
    Kode_Depo = %(_Kode_Depo)s,
    Kode_RCC = %(_Kode_RCC)s,
    Over_Time = %(_Over_Time)s,
    Batas_Jam_Operasional = %(_Batas_Jam_Operasional)s,
    Sts_Over_Time = %(_Sts_Over_Time)s,
    Email_Pjpur_Bank = %(_Email_Bank)s,
    Email_Pjpur_PJPUR = %(_Email_Pjpur)s,
    Status_Order = %(_Status_Order)s
    where Cashp_id=%(_Cashp_id)s and Ref_Order = %(_Ref_Order)s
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
# 5. /api/v1/com/order_delivery/delete
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/delete", methods=["POST"])
def apiOrderManagementDeliveryDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_id ="" 
    Ref_Order = ""
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    params = {
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order,
    }
    query = """
        Delete FROM tbl_om_cd where Cashp_id = %(_Cashp_id)s and Ref_order = %(_Ref_Order)s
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

# ============================================================================
# 6. /api/v1/com/order_delivery/done
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/done", methods=["POST"])
def apiOrderManagementDeliveryDone():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Status = ""
    Cashp_id = ""
    Ref_Order = ""
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    params = {
        '_Status': Status,
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order,
    }
    query = """
        Update tbl_om_cd set Status = %(_Status)s  where Cashp_id = %(_Cashp_id)s and Ref_order = %(_Ref_Order)s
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
