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
api_titipan_warkat = Blueprint(
    'titipan_warkat', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/warkat/list
# ============================================================================


@api_titipan_warkat.route("/api/v1/com/warkat/list", methods=["GET"])
def apiTitipanWarkat():

    query = getTitipanWarkat()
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
                'cashp_id': row['Cashp_id'],
                'bank_nasabah': row['Bank_Nasabah'],
                'spk_bank': row['SPK_Bank'],
                'rekening_kredit': row['Rekening_Kredit'],
                'kode_cabang': row['Kode_cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'lama_penitipan': row['Lama_Penitipan'],
                'tarif': row['Tarif'],
                'pjpur': row['PJPUR'],
                'nama_pjpur': row['Nama_PJPUR'],
                'pembebanan_invoice': row['Pembebanan_Invoice'],
                'sub_corporate_name': row['Sub_Corporate_Name'],
                'no_spk': row['No_Spk'],
                'wl_hari_kerja': row['WL_Hari_Kerja'],
                'wl_sabtu_minggu': row['WL_Sabtu_Minggu'],
                'wl_hari_libur': row['WL_Hari_Libur'],
                'batas_jam_operasional': row['Batas_Jam_Operasional'],
                'email_bank': row['Email_BANK'],
                'email_pjpur': row['Email_PJPUR']
            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/warkat/detail
# ============================================================================


@api_titipan_warkat.route("/api/v1/com/warkat/detail", methods=["POST"])
def apiTitipanWarkatDetail():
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
    query = getTitipanWarkat(where)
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
                'cashp_id': row['Cashp_id'],
                'bank_nasabah': row['Bank_Nasabah'],
                'spk_bank': row['SPK_Bank'],
                'rekening_kredit': row['Rekening_Kredit'],
                'kode_cabang': row['Kode_cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'lama_penitipan': row['Lama_Penitipan'],
                'tarif': row['Tarif'],
                'pjpur': row['PJPUR'],
                'nama_pjpur': row['Nama_PJPUR'],
                'pembebanan_invoice': row['Pembebanan_Invoice'],
                'sub_corporate_name': row['Sub_Corporate_Name'],
                'no_spk': row['No_Spk'],
                'wl_hari_kerja': row['WL_Hari_Kerja'],
                'wl_sabtu_minggu': row['WL_Sabtu_Minggu'],
                'wl_hari_libur': row['WL_Hari_Libur'],
                'batas_jam_operasional': row['Batas_Jam_Operasional'],
                'email_bank': row['Email_BANK'],
                'email_pjpur': row['Email_PJPUR']
            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/warkat/insert
# ============================================================================


@api_titipan_warkat.route("/api/v1/com/warkat/insert", methods=["POST"])
def apiTitipanWarkatInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_id = ""
    Bank_Nasabah = ""
    SPK_Bank = ""
    Rekening_Kredit = ""
    Kode_cabang = ""
    Nama_Cabang = ""
    Lama_Penitipan = ""
    Tarif = ""
    PJPUR = ""
    Nama_PJPUR = ""
    Pembebanan_Invoice = ""
    Sub_Corporate_Name = ""
    No_Spk = ""
    WL_Hari_Kerja = ""
    WL_Sabtu_Minggu = ""
    WL_Hari_Libur = ""
    Batas_Jam_Operasional = ""
    Email_BANK = ""
    Email_PJPUR = ""


    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('bank_nasabah') is not None:
        Bank_Nasabah = request.form.get('bank_nasabah')
    if request.form.get('spk_bank') is not None:
        SPK_Bank = request.form.get('spk_bank')
    if request.form.get('rekening_kredit') is not None:
        Rekening_Kredit = request.form.get('rekening_kredit')
    if request.form.get('kode_cabang') is not None:
        Kode_cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('lama_penitipan') is not None:
        Lama_Penitipan = request.form.get('lama_penitipan')
    if request.form.get('tarif') is not None:
        Tarif = request.form.get('tarif')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('nama_pjpur') is not None:
        Nama_PJPUR = request.form.get('nama_pjpur')
    if request.form.get('pembebanan_invoice') is not None:
        Pembebanan_Invoice = request.form.get('pembebanan_invoice')
    if request.form.get('sub_corporate_name') is not None:
        Sub_Corporate_Name = request.form.get('sub_corporate_name')
    if request.form.get('no_spk') is not None:
        No_Spk = request.form.get('no_spk')
    if request.form.get('wl_hari_kerja') is not None:
        WL_Hari_Kerja = request.form.get('wl_hari_kerja')
    if request.form.get('wl_sabtu_minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('wl_sabtu_minggu')
    if request.form.get('wl_hari_libur') is not None:
        WL_Hari_Libur = request.form.get('wl_hari_libur')
    if request.form.get('batas_jam_operasional') is not None:
        Batas_Jam_Operasional = request.form.get('batas_jam_operasional')
    if request.form.get('email_bank') is not None:
        Email_BANK = request.form.get('email_bank')
    if request.form.get('email_pjpur') is not None:
        Email_PJPUR = request.form.get('email_pjpur')



    params = {
        '_Cashp_id':Cashp_id,
        '_Bank_Nasabah':Bank_Nasabah,
        '_SPK_Bank':SPK_Bank,
        '_Rekening_Kredit':Rekening_Kredit,
        '_Kode_cabang':Kode_cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_Lama_Penitipan':Lama_Penitipan,
        '_Tarif':Tarif,
        '_PJPUR':PJPUR,
        '_Nama_PJPUR':Nama_PJPUR,
        '_Pembebanan_Invoice':Pembebanan_Invoice,
        '_Sub_Corporate_Name':Sub_Corporate_Name,
        '_No_Spk':No_Spk,
        '_WL_Hari_Kerja':WL_Hari_Kerja,
        '_WL_Sabtu_Minggu':WL_Sabtu_Minggu,
        '_WL_Hari_Libur':WL_Hari_Libur,
        '_Batas_Jam_Operasional':Batas_Jam_Operasional,
        '_Email_BANK':Email_BANK,
        '_Email_PJPUR':Email_PJPUR

    }
    #print(params)
    query = """insert into tbl_titipan_warkat (
        Cashp_id,
        Bank_Nasabah,
        SPK_Bank,
        Rekening_Kredit,
        Kode_cabang,
        Nama_Cabang,
        Lama_Penitipan,
        Tarif,
        PJPUR,
        Nama_PJPUR,
        Pembebanan_Invoice,
        Sub_Corporate_Name,
        No_Spk,
        WL_Hari_Kerja,
        WL_Sabtu_Minggu,
        WL_Hari_Libur,
        Batas_Jam_Operasional,
        Email_BANK,
        Email_PJPUR

        )
        values (
        %(_Cashp_id)s,
        %(_Bank_Nasabah)s,
        %(_SPK_Bank)s,
        %(_Rekening_Kredit)s,
        %(_Kode_cabang)s,
        %(_Nama_Cabang)s,
        %(_Lama_Penitipan)s,
        %(_Tarif)s,
        %(_PJPUR)s,
        %(_Nama_PJPUR)s,
        %(_Pembebanan_Invoice)s,
        %(_Sub_Corporate_Name)s,
        %(_No_Spk)s,
        %(_WL_Hari_Kerja)s,
        %(_WL_Sabtu_Minggu)s,
        %(_WL_Hari_Libur)s,
        %(_Batas_Jam_Operasional)s,
        %(_Email_BANK)s,
        %(_Email_PJPUR)s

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
# 4. /api/v1/com/warkat/update
# ============================================================================


@api_titipan_warkat.route("/api/v1/com/warkat/update", methods=["POST"])
def apiTitipanWarkatUpdate():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashp_id = ""
    Bank_Nasabah = ""
    SPK_Bank = ""
    Rekening_Kredit = ""
    Kode_cabang = ""
    Nama_Cabang = ""
    Lama_Penitipan = ""
    Tarif = ""
    PJPUR = ""
    Nama_PJPUR = ""
    Pembebanan_Invoice = ""
    Sub_Corporate_Name = ""
    No_Spk = ""
    WL_Hari_Kerja = ""
    WL_Sabtu_Minggu = ""
    WL_Hari_Libur = ""
    Batas_Jam_Operasional = ""
    Email_BANK = ""
    Email_PJPUR = ""


    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('bank_nasabah') is not None:
        Bank_Nasabah = request.form.get('bank_nasabah')
    if request.form.get('spk_bank') is not None:
        SPK_Bank = request.form.get('spk_bank')
    if request.form.get('rekening_kredit') is not None:
        Rekening_Kredit = request.form.get('rekening_kredit')
    if request.form.get('kode_cabang') is not None:
        Kode_cabang = request.form.get('kode_cabang')
    if request.form.get('nama_cabang') is not None:
        Nama_Cabang = request.form.get('nama_cabang')
    if request.form.get('lama_penitipan') is not None:
        Lama_Penitipan = request.form.get('lama_penitipan')
    if request.form.get('tarif') is not None:
        Tarif = request.form.get('tarif')
    if request.form.get('pjpur') is not None:
        PJPUR = request.form.get('pjpur')
    if request.form.get('nama_pjpur') is not None:
        Nama_PJPUR = request.form.get('nama_pjpur')
    if request.form.get('pembebanan_invoice') is not None:
        Pembebanan_Invoice = request.form.get('pembebanan_invoice')
    if request.form.get('sub_corporate_name') is not None:
        Sub_Corporate_Name = request.form.get('sub_corporate_name')
    if request.form.get('no_spk') is not None:
        No_Spk = request.form.get('no_spk')
    if request.form.get('wl_hari_kerja') is not None:
        WL_Hari_Kerja = request.form.get('wl_hari_kerja')
    if request.form.get('wl_sabtu_minggu') is not None:
        WL_Sabtu_Minggu = request.form.get('wl_sabtu_minggu')
    if request.form.get('wl_hari_libur') is not None:
        WL_Hari_Libur = request.form.get('wl_hari_libur')
    if request.form.get('batas_jam_operasional') is not None:
        Batas_Jam_Operasional = request.form.get('batas_jam_operasional')
    if request.form.get('email_bank') is not None:
        Email_BANK = request.form.get('email_bank')
    if request.form.get('email_pjpur') is not None:
        Email_PJPUR = request.form.get('email_pjpur')



    params = {
        '_Cashp_id':Cashp_id,
        '_Bank_Nasabah':Bank_Nasabah,
        '_SPK_Bank':SPK_Bank,
        '_Rekening_Kredit':Rekening_Kredit,
        '_Kode_cabang':Kode_cabang,
        '_Nama_Cabang':Nama_Cabang,
        '_Lama_Penitipan':Lama_Penitipan,
        '_Tarif':Tarif,
        '_PJPUR':PJPUR,
        '_Nama_PJPUR':Nama_PJPUR,
        '_Pembebanan_Invoice':Pembebanan_Invoice,
        '_Sub_Corporate_Name':Sub_Corporate_Name,
        '_No_Spk':No_Spk,
        '_WL_Hari_Kerja':WL_Hari_Kerja,
        '_WL_Sabtu_Minggu':WL_Sabtu_Minggu,
        '_WL_Hari_Libur':WL_Hari_Libur,
        '_Batas_Jam_Operasional':Batas_Jam_Operasional,
        '_Email_BANK':Email_BANK,
        '_Email_PJPUR':Email_PJPUR

    }
    #print(params)
    query = """UPDATE tbl_titipan_warkat SET
        Cashp_id=%(_Cashp_id)s,
        Bank_Nasabah=%(_Bank_Nasabah)s,
        SPK_Bank=%(_SPK_Bank)s,
        Rekening_Kredit=%(_Rekening_Kredit)s,
        Kode_cabang=%(_Kode_cabang)s,
        Nama_Cabang=%(_Nama_Cabang)s,
        Lama_Penitipan=%(_Lama_Penitipan)s,
        Tarif=%(_Tarif)s,
        PJPUR=%(_PJPUR)s,
        Nama_PJPUR=%(_Nama_PJPUR)s,
        Pembebanan_Invoice=%(_Pembebanan_Invoice)s,
        Sub_Corporate_Name=%(_Sub_Corporate_Name)s,
        No_Spk=%(_No_Spk)s,
        WL_Hari_Kerja=%(_WL_Hari_Kerja)s,
        WL_Sabtu_Minggu=%(_WL_Sabtu_Minggu)s,
        WL_Hari_Libur=%(_WL_Hari_Libur)s,
        Batas_Jam_Operasional=%(_Batas_Jam_Operasional)s,
        Email_BANK=%(_Email_BANK)s,
        Email_PJPUR=%(_Email_PJPUR)s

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
# 5. /api/v1/com/warkat/delete
# ============================================================================


@api_titipan_warkat.route("/api/v1/com/warkat/delete", methods=["POST"])
def apiTitipanWarkatDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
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
    query = """
        Delete FROM tbl_titipan_warkat where Cashp_id = %(_Cashp_id)s and No_Spk = %(_No_Spk)s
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
    res = {'Status': stat}
    item_json = json.dumps(res)
    return (item_json)
