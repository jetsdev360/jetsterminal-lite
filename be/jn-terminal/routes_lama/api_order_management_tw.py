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
api_order_management_warkat = Blueprint(
    'order_management_warkat', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/order_warkat/list
# ============================================================================


@api_order_management_warkat.route("/api/v1/com/order_warkat/list", methods=["GET"])
def apiOrderManagemenWarkat():

    query = getManagementWarkat()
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
                'Tanggal': str(row['Tanggal']),
                'Cashp_id': row['Cashp_id'],
                'Ref_Order': row['Ref_Order'],
                'Sub_Corporate_Name': row['Sub_Corporate_Name'],
                'WL_Hari_Kerja': row['WL_Hari_Kerja'],
                'WL_Sabtu_Minggu': row['WL_Sabtu_Minggu'],
                'WL_Hari_Libur': row['WL_Hari_Libur'],
                'Bank_Nasabah': row['Bank_Nasabah'],
                'Rekening_Kredit': row['Rekening_Kredit'],
                'PJPUR': row['PJPUR'],
                'Jenis_warkat': row['Jenis_warkat'],
                'No_warkat': row['No_warkat'],
                'Tempat_Penarikan': row['Tempat_Penarikan'],
                'Tanggal_Penarikan': str(row['Tanggal_Penarikan']),
                'Tanggal_Efektif': str(row['Tanggal_Efektif']),
                'Bank_Penerbit': row['Bank_Penerbit'],
                'Currency': row['Currency'],
                'Nominal': row['Nominal'],
                'Tanggal_Kadaluarsa': str(row['Tanggal_Kadaluarsa']),
                'Status': row['Status'],
                'Bank_Approved': row['Bank_Approved'],
                'PJPUR_Approved': row['PJPUR_Approved'],
                'UserId': row['UserId'],
                'Kode_Depo': row['Kode_Depo'],
                'Kode_RCC': row['Kode_RCC'],
                'Over_Time': row['Over_Time'],
                'Batas_Jam_Operasional': row['Batas_Jam_Operasional'],
                'Sts_Over_Time': row['Sts_Over_Time'],
                'Email_Bank': row['Email_Bank'],
                'Email_Pjpur': row['Email_Pjpur'],
                'Status_Order': row['Status_Order'],
            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/order_warkat/detail
# ============================================================================


@api_order_management_warkat.route("/api/v1/com/order_warkat/detail", methods=["POST"])
def apiOrderManagementWarkatDetail():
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
    query = getManagementWarkat(where)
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
                'Tanggal': str(row['Tanggal']),
                'Cashp_id': row['Cashp_id'],
                'Ref_Order': row['Ref_Order'],
                'Sub_Corporate_Name': row['Sub_Corporate_Name'],
                'WL_Hari_Kerja': row['WL_Hari_Kerja'],
                'WL_Sabtu_Minggu': row['WL_Sabtu_Minggu'],
                'WL_Hari_Libur': row['WL_Hari_Libur'],
                'Bank_Nasabah': row['Bank_Nasabah'],
                'Rekening_Kredit': row['Rekening_Kredit'],
                'PJPUR': row['PJPUR'],
                'Jenis_warkat': row['Jenis_warkat'],
                'No_warkat': row['No_warkat'],
                'Tempat_Penarikan': row['Tempat_Penarikan'],
                'Tanggal_Penarikan': str(row['Tanggal_Penarikan']),
                'Tanggal_Efektif': str(row['Tanggal_Efektif']),
                'Bank_Penerbit': row['Bank_Penerbit'],
                'Currency': row['Currency'],
                'Nominal': row['Nominal'],
                'Tanggal_Kadaluarsa': str(row['Tanggal_Kadaluarsa']),
                'Status': row['Status'],
                'Bank_Approved': row['Bank_Approved'],
                'PJPUR_Approved': row['PJPUR_Approved'],
                'UserId': row['UserId'],
                'Kode_Depo': row['Kode_Depo'],
                'Kode_RCC': row['Kode_RCC'],
                'Over_Time': row['Over_Time'],
                'Batas_Jam_Operasional': row['Batas_Jam_Operasional'],
                'Sts_Over_Time': row['Sts_Over_Time'],
                'Email_Bank': row['Email_Bank'],
                'Email_Pjpur': row['Email_Pjpur'],
                'Status_Order': row['Status_Order'],
            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/order_warkat/insert
# ============================================================================


@api_order_management_warkat.route("/api/v1/com/order_warkat/insert", methods=["POST"])
def apiOrderManagementWarkatInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal = ""
    Cashp_id = ""
    Ref_Order = ""
    Sub_Corporate_Name = ""
    WL_Hari_Kerja = ""
    WL_Sabtu_Minggu = ""
    WL_Hari_Libur = ""
    Bank_Nasabah = ""
    Rekening_Kredit = ""
    PJPUR = ""
    Nama_Pjpur = ""
    Due_date = ""
    Currency = ""
    Denom = ""
    Lembar = ""
    Nominal = ""
    Status = ""
    Bank_Approved = ""
    PJPUR_Approved = ""
    UserId = ""
    Kode_Depo = ""
    Kode_RCC = ""
    Over_Time = ""
    Batas_Jam_Operasional = ""
    Real_Time_Credit = ""
    Sts_Over_Time = ""
    Email_Bank = ""
    Email_Pjpur = ""
    Status_Order = ""

    if request.form.get('Tanggal') is not None:
        Tanggal = request.form.get('Tanggal')
    if request.form.get('Cashp_id') is not None:
        Cashp_id = request.form.get('Cashp_id')
    if request.form.get('Ref_Order') is not None:
        Ref_Order = request.form.get('Ref_Order')
    if request.form.get('Sub_Corporate_Name') is not None:
        Sub_Corporate_Name = request.form.get('Sub_Corporate_Name')
    if request.form.get('WL_Hari_Kerja') is not None:
        WL_Hari_Kerja = request.form.get('WL_Hari_Kerja')
    if request.form.get('WL_Sabtu_Minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('WL_Sabtu_Minggu')
    if request.form.get('WL_Hari_Libur') is not None:
        WL_Hari_Libur = request.form.get('WL_Hari_Libur')
    if request.form.get('Bank_Nasabah') is not None:
        Bank_Nasabah = request.form.get('Bank_Nasabah')
    if request.form.get('Rekening_Kredit') is not None:
        Rekening_Kredit = request.form.get('Rekening_Kredit')
    if request.form.get('PJPUR') is not None:
        PJPUR = request.form.get('PJPUR')
    if request.form.get('Nama_Pjpur') is not None:
        Nama_Pjpur = request.form.get('Nama_Pjpur')
    if request.form.get('Due_date') is not None:
        Due_date = request.form.get('Due_date')
    if request.form.get('Currency') is not None:
        Currency = request.form.get('Currency')
    if request.form.get('Denom') is not None:
        Denom = request.form.get('Denom')
    if request.form.get('Lembar') is not None:
        Lembar = request.form.get('Lembar')
    if request.form.get('Nominal') is not None:
        Nominal = request.form.get('Nominal')
    if request.form.get('Status') is not None:
        Status = request.form.get('Status')
    if request.form.get('Bank_Approved') is not None:
        Bank_Approved = request.form.get('Bank_Approved')
    if request.form.get('PJPUR_Approved') is not None:
        PJPUR_Approved = request.form.get('PJPUR_Approved')
    if request.form.get('UserId') is not None:
        UserId = request.form.get('UserId')
    if request.form.get('Kode_Depo') is not None:
        Kode_Depo = request.form.get('Kode_Depo')
    if request.form.get('Kode_RCC') is not None:
        Kode_RCC = request.form.get('Kode_RCC')
    if request.form.get('Over_Time') is not None:
        Over_Time = request.form.get('Over_Time')
    if request.form.get('Batas_Jam_Operasional') is not None:
        Batas_Jam_Operasional = request.form.get('Batas_Jam_Operasional')
    if request.form.get('Real_Time_Credit') is not None:
        Real_Time_Credit = request.form.get('Real_Time_Credit')
    if request.form.get('Sts_Over_Time') is not None:
        Sts_Over_Time = request.form.get('Sts_Over_Time')
    if request.form.get('Email_Bank') is not None:
        Email_Bank = request.form.get('Email_Bank')
    if request.form.get('Email_Pjpur') is not None:
        Email_Pjpur = request.form.get('Email_Pjpur')
    if request.form.get('Status_Order') is not None:
        Status_Order = request.form.get('Status_Order')

    params = {
        '_Tanggal': Tanggal,
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order,
        '_Sub_Corporate_Name': Sub_Corporate_Name,
        '_WL_Hari_Kerja': WL_Hari_Kerja,
        '_WL_Sabtu_Minggu': WL_Sabtu_Minggu,
        '_WL_Hari_Libur': WL_Hari_Libur,
        '_Bank_Nasabah': Bank_Nasabah,
        '_Rekening_Kredit': Rekening_Kredit,
        '_PJPUR': PJPUR,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Due_date': Due_date,
        '_Currency': Currency,
        '_Denom': Denom,
        '_Lembar': Lembar,
        '_Nominal': Nominal,
        '_Status': Status,
        '_Bank_Approved': Bank_Approved,
        '_PJPUR_Approved': PJPUR_Approved,
        '_UserId': UserId,
        '_Kode_Depo': Kode_Depo,
        '_Kode_RCC': Kode_RCC,
        '_Over_Time': Over_Time,
        '_Batas_Jam_Operasional': Batas_Jam_Operasional,
        '_Real_Time_Credit': Real_Time_Credit,
        '_Sts_Over_Time': Sts_Over_Time,
        '_Email_Bank': Email_Bank,
        '_Email_Pjpur': Email_Pjpur,
        '_Status_Order': Status_Order

    }
    query = """insert into tbl_om_cpu (
        Tanggal,
        Cashp_id,
        Ref_Order,
        Sub_Corporate_Name,
        WL_Hari_Kerja,
        WL_Sabtu_Minggu,
        WL_Hari_Libur,
        Bank_Nasabah,
        Rekening_Kredit,
        PJPUR,
        Nama_Pjpur,
        Due_date,
        Currency,
        Denom,
        Lembar,
        Nominal,
        Status,
        Bank_Approved,
        PJPUR_Approved,
        UserId,
        Kode_Depo,
        Kode_RCC,
        Over_Time,
        Batas_Jam_Operasional,
        Real_Time_Credit,
        Sts_Over_Time,
        Email_Bank,
        Email_Pjpur,
        Status_Order
        )
        values (
        %(_Tanggal)s,
        %(_Cashp_id)s,
        %(_Ref_Order)s,
        %(_Sub_Corporate_Name)s,
        %(_WL_Hari_Kerja)s,
        %(_WL_Sabtu_Minggu)s,
        %(_WL_Hari_Libur)s,
        %(_Bank_Nasabah)s,
        %(_Rekening_Kredit)s,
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
        %(_UserId)s,
        %(_Kode_Depo)s,
        %(_Kode_RCC)s,
        %(_Over_Time)s,
        %(_Batas_Jam_Operasional)s,
        %(_Real_Time_Credit)s,
        %(_Sts_Over_Time)s,
        %(_Email_Bank)s,
        %(_Email_Pjpur)s,
        %(_Status_Order)s
            )"""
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
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 4. /api/v1/com/order_warkat/update
# ============================================================================


@api_order_management_warkat.route("/api/v1/com/order_warkat/update", methods=["POST"])
def apiOrderManagementWarkatUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Tanggal = ""
    Cashp_id = ""
    Ref_Order = ""
    Sub_Corporate_Name = ""
    WL_Hari_Kerja = ""
    WL_Sabtu_Minggu = ""
    WL_Hari_Libur = ""
    Bank_Nasabah = ""
    Rekening_Kredit = ""
    PJPUR = ""
    Jenis_warkat = ""
    No_warkat = ""
    Tempat_Penarikan = ""
    Tanggal_Penarikan = ""
    Tanggal_Efektif = ""
    Bank_Penerbit = ""
    Currency = ""
    Nominal = ""
    Tanggal_Kadaluarsa = ""
    Status = ""
    Bank_Approved = ""
    PJPUR_Approved = ""
    UserId = ""
    Kode_Depo = ""
    Kode_RCC = ""
    Over_Time = ""
    Batas_Jam_Operasional = ""
    Sts_Over_Time = ""
    Email_Bank = ""
    Email_Pjpur = ""
    Status_Order = ""

    if request.form.get('Tanggal') is not None:
        Tanggal = request.form.get('Tanggal')
    if request.form.get('Cashp_id') is not None:
        Cashp_id = request.form.get('Cashp_id')
    if request.form.get('Ref_Order') is not None:
        Ref_Order = request.form.get('Ref_Order')
    if request.form.get('Sub_Corporate_Name') is not None:
        Sub_Corporate_Name = request.form.get('Sub_Corporate_Name')
    if request.form.get('WL_Hari_Kerja') is not None:
        WL_Hari_Kerja = request.form.get('WL_Hari_Kerja')
    if request.form.get('WL_Sabtu_Minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('WL_Sabtu_Minggu')
    if request.form.get('WL_Hari_Libur') is not None:
        WL_Hari_Libur = request.form.get('WL_Hari_Libur')
    if request.form.get('Bank_Nasabah') is not None:
        Bank_Nasabah = request.form.get('Bank_Nasabah')
    if request.form.get('Rekening_Kredit') is not None:
        Rekening_Kredit = request.form.get('Rekening_Kredit')
    if request.form.get('PJPUR') is not None:
        PJPUR = request.form.get('PJPUR')
    if request.form.get('Jenis_warkat') is not None:
        Jenis_warkat = request.form.get('Jenis_warkat')
    if request.form.get('No_warkat') is not None:
        No_warkat = request.form.get('No_warkat')
    if request.form.get('Tempat_Penarikan') is not None:
        Tempat_Penarikan = request.form.get('Tempat_Penarikan')
    if request.form.get('Tanggal_Penarikan') is not None:
        Tanggal_Penarikan = request.form.get('Tanggal_Penarikan')
    if request.form.get('Tanggal_Efektif') is not None:
        Tanggal_Efektif = request.form.get('Tanggal_Efektif')
    if request.form.get('Bank_Penerbit') is not None:
        Bank_Penerbit = request.form.get('Bank_Penerbit')
    if request.form.get('Currency') is not None:
        Currency = request.form.get('Currency')
    if request.form.get('Nominal') is not None:
        Nominal = request.form.get('Nominal')
    if request.form.get('Tanggal_Kadaluarsa') is not None:
        Tanggal_Kadaluarsa = request.form.get('Tanggal_Kadaluarsa')
    if request.form.get('Status') is not None:
        Status = request.form.get('Status')
    if request.form.get('Bank_Approved') is not None:
        Bank_Approved = request.form.get('Bank_Approved')
    if request.form.get('PJPUR_Approved') is not None:
        PJPUR_Approved = request.form.get('PJPUR_Approved')
    if request.form.get('UserId') is not None:
        UserId = request.form.get('UserId')
    if request.form.get('Kode_Depo') is not None:
        Kode_Depo = request.form.get('Kode_Depo')
    if request.form.get('Kode_RCC') is not None:
        Kode_RCC = request.form.get('Kode_RCC')
    if request.form.get('Over_Time') is not None:
        Over_Time = request.form.get('Over_Time')
    if request.form.get('Batas_Jam_Operasional') is not None:
        Batas_Jam_Operasional = request.form.get('Batas_Jam_Operasional')
    if request.form.get('Sts_Over_Time') is not None:
        Sts_Over_Time = request.form.get('Sts_Over_Time')
    if request.form.get('Email_Bank') is not None:
        Email_Bank = request.form.get('Email_Bank')
    if request.form.get('Email_Pjpur') is not None:
        Email_Pjpur = request.form.get('Email_Pjpur')
    if request.form.get('Status_Order') is not None:
        Status_Order = request.form.get('Status_Order')

    params = {
        '_Tanggal': Tanggal,
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order,
        '_Sub_Corporate_Name': Sub_Corporate_Name,
        '_WL_Hari_Kerja': WL_Hari_Kerja,
        '_WL_Sabtu_Minggu': WL_Sabtu_Minggu,
        '_WL_Hari_Libur': WL_Hari_Libur,
        '_Bank_Nasabah': Bank_Nasabah,
        '_Rekening_Kredit': Rekening_Kredit,
        '_PJPUR': PJPUR,
        '_Jenis_warkat': Jenis_warkat,
        '_No_warkat': No_warkat,
        '_Tempat_Penarikan': Tempat_Penarikan,
        '_Tanggal_Penarikan': Tanggal_Penarikan,
        '_Tanggal_Efektif': Tanggal_Efektif,
        '_Bank_Penerbit': Bank_Penerbit,
        '_Currency': Currency,
        '_Nominal': Nominal,
        '_Tanggal_Kadaluarsa': Tanggal_Kadaluarsa,
        '_Status': Status,
        '_Bank_Approved': Bank_Approved,
        '_PJPUR_Approved': PJPUR_Approved,
        '_UserId': UserId,
        '_Kode_Depo': Kode_Depo,
        '_Kode_RCC': Kode_RCC,
        '_Over_Time': Over_Time,
        '_Batas_Jam_Operasional': Batas_Jam_Operasional,
        '_Sts_Over_Time': Sts_Over_Time,
        '_Email_Bank': Email_Bank,
        '_Email_Pjpur': Email_Pjpur,
        '_Status_Order': Status_Order
    }
    query = """Update  tbl_om_tw set
        Tanggal=%(_Tanggal)s,
        Cashp_id=%(_Cashp_id)s,
        Ref_Order=%(_Ref_Order)s,
        Sub_Corporate_Name=%(_Sub_Corporate_Name)s,
        WL_Hari_Kerja=%(_WL_Hari_Kerja)s,
        WL_Sabtu_Minggu=%(_WL_Sabtu_Minggu)s,
        WL_Hari_Libur=%(_WL_Hari_Libur)s,
        Bank_Nasabah=%(_Bank_Nasabah)s,
        Rekening_Kredit=%(_Rekening_Kredit)s,
        PJPUR=%(_PJPUR)s,
        Jenis_warkat=%(_Jenis_warkat)s,
        No_warkat=%(_No_warkat)s,
        Tempat_Penarikan=%(_Tempat_Penarikan)s,
        Tanggal_Penarikan=%(_Tanggal_Penarikan)s,
        Tanggal_Efektif=%(_Tanggal_Efektif)s,
        Bank_Penerbit=%(_Bank_Penerbit)s,
        Currency=%(_Currency)s,
        Nominal=%(_Nominal)s,
        Tanggal_Kadaluarsa=%(_Tanggal_Kadaluarsa)s,
        Status=%(_Status)s,
        Bank_Approved=%(_Bank_Approved)s,
        PJPUR_Approved=%(_PJPUR_Approved)s,
        UserId=%(_UserId)s,
        Kode_Depo=%(_Kode_Depo)s,
        Kode_RCC=%(_Kode_RCC)s,
        Over_Time=%(_Over_Time)s,
        Batas_Jam_Operasional=%(_Batas_Jam_Operasional)s,
        Sts_Over_Time=%(_Sts_Over_Time)s,
        Email_Bank=%(_Email_Bank)s,
        Email_Pjpur=%(_Email_Pjpur)s,
        Status_Order=%(_Status_Order)s

        Where Cashp_id =%(_Cashp_id)s and Ref_Order =%(_Ref_Order)s"""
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
# 5. /api/v1/com/order_warkat/delete
# ============================================================================


@api_order_management_warkat.route("/api/v1/com/order_warkat/delete", methods=["POST"])
def apiOrderManagementWarkatDelete():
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
        '_Ref_Order': Ref_Order,
    }
    query = """
        Delete FROM tbl_om_tw where Cashp_id = %(_Cashp_id)s and Ref_order = %(_Ref_Order)s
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
    res = {'Status': stat}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 6. /api/v1/com/order_warkat/done
# ============================================================================


@api_order_management_warkat.route("/api/v1/com/order_warkat/done", methods=["POST"])
def apiOrderManagementWarkatDone():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Status = ""
    Cashp_id = ""
    Ref_Order = ""
    if request.form.get('Cashp_id') is not None:
        Cashp_id = request.form.get('Cashp_id')
    if request.form.get('Ref_Order') is not None:
        Ref_Order = request.form.get('Ref_Order')
    if request.form.get('Status') is not None:
        Status = request.form.get('Status')
    params = {
        '_Status': Status,
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order,
    }
    query = """
        Update tbl_om_tw set Status = %(_Status)s  where Cashp_id = %(_Cashp_id)s and Ref_order = %(_Ref_Order)s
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
