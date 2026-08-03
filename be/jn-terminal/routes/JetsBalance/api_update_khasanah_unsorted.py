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
api_update_unsorted = Blueprint(
    'update_unsorted', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/update_unsorted/list
# ============================================================================


@api_update_unsorted.route("/api/v1/com/update_unsorted/insert", methods=["POST"])
def apiUpdateUnsortedInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    bank = ""
    pjpur = ""
    vault = ""
    source = ""
    ref = ""
    denom = ""
    emisi = ""
    kualitas = ""
    pcs = ""
    denom = ""
    amount = ""
    if request.form.get('bank') is not None:
        bank = request.form.get('bank')
    if request.form.get('pjpur') is not None:
        pjpur = request.form.get('pjpur')
    if request.form.get('vault') is not None:
        vault = request.form.get('vault')
    if request.form.get('source') is not None:
        source = request.form.get('source')
    if request.form.get('ref') is not None:
        ref = request.form.get('ref')
    if request.form.get('denom') is not None:
        denom = request.form.get('denom')
    if request.form.get('kualitas') is not None:
        kualitas = request.form.get('kualitas')
    if request.form.get('emisi') is not None:
        emisi = request.form.get('emisi')
    if request.form.get('pcs') is not None:
        pcs = request.form.get('pcs')
    if request.form.get('amount') is not None:
        amount = request.form.get('amount')

    params = {
        '_bank' : bank,
        '_pjpur' : pjpur,
        '_vault' : vault,
        '_source' : source,
        '_ref' : ref,
        '_denom' : denom,
        '_emisi' : emisi,
        '_kualitas' : kualitas,
        '_pcs' : pcs,
        '_denom' : denom,
        '_amount' : amount,
    }
    query = """insert into tbl_saldo_khasanah_unsorted_branch_trx (
        bank,
        pjpur,
        vault,
        source,
        ref,
        denom,
        emisi,
        kualitas,
        pcs,
        amount
        )
        values (
        %(_bank)s,
        %(_pjpur)s,
        %(_vault)s,
        %(_source)s,
        %(_ref)s,
        %(_denom)s,
        %(_emisi)s,
        %(_kualitas)s,
        %(_pcs)s,
        %(_amount)s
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
# 2. /api/v1/com/update_aut/list
# ============================================================================


@api_update_unsorted.route("/api/v1/com/update_aut/insert", methods=["POST"])
def apiUpdateAutInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Due_Date = None
    Tanggal = None
    Cust_ID = None
    FS_DEPOT_ID = None
    CRNCY_ID = None
    ACTN_ID = None
    TOTAL_AMOUNT = None
    Denom_Id = None
    Kode_RCC = None
    Kode_Depo = None
    Jets_sts = None
    Alokasi = None
    funding_source = None
    Ref_ATM = None
    ref_order = None
    Pemenuhan = None
    Uang_Angkut = None
    Kurang_angkut = None
    sts_sortasi = None
    Sts_Terima = None
    if request.form.get('due_date') is not None:
        Due_Date = request.form.get('due_date')
    if request.form.get('tanggal') is not None:
        Tanggal = request.form.get('tanggal')
    if request.form.get('cust_id') is not None:
        Cust_ID = request.form.get('cust_id')
    if request.form.get('fs_depot_id') is not None:
        FS_DEPOT_ID = request.form.get('fs_depot_id')
    if request.form.get('crncy_id') is not None:
        CRNCY_ID = request.form.get('crncy_id')
    if request.form.get('actn_id') is not None:
        ACTN_ID = request.form.get('actn_id')
    if request.form.get('total_amount') is not None:
        TOTAL_AMOUNT = request.form.get('total_amount')
    if request.form.get('denom_id') is not None:
        Denom_Id = request.form.get('denom_id')
    if request.form.get('kode_rcc') is not None:
        Kode_RCC = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('jets_sts') is not None:
        Jets_sts = request.form.get('jets_sts')
    if request.form.get('alokasi') is not None:
        Alokasi = request.form.get('alokasi')
    if request.form.get('funding_source') is not None:
        funding_source = request.form.get('funding_source')
    if request.form.get('ref_atm') is not None:
        Ref_ATM = request.form.get('ref_atm')
    if request.form.get('ref_order') is not None:
        ref_order = request.form.get('ref_order')
    if request.form.get('pemenuhan') is not None:
        Pemenuhan = request.form.get('pemenuhan')
    if request.form.get('uang_angkut') is not None:
        Uang_Angkut = request.form.get('uang_angkut')
    if request.form.get('kurang_angkut') is not None:
        Kurang_angkut = request.form.get('kurang_angkut')
    if request.form.get('sts_sortasi') is not None:
        sts_sortasi = request.form.get('sts_sortasi')
    if request.form.get('sts_terima') is not None:
        Sts_Terima = request.form.get('sts_terima')


    params = {
        '_Due_Date':Due_Date,
        '_Tanggal':Tanggal,
        '_Cust_ID':Cust_ID,
        '_FS_DEPOT_ID':FS_DEPOT_ID,
        '_CRNCY_ID':CRNCY_ID,
        '_ACTN_ID':ACTN_ID,
        '_TOTAL_AMOUNT':TOTAL_AMOUNT,
        '_Denom_Id':Denom_Id,
        '_Kode_RCC':Kode_RCC,
        '_Kode_Depo':Kode_Depo,
        '_Jets_sts':Jets_sts,
        '_Alokasi':Alokasi,
        '_funding_source':funding_source,
        '_Ref_ATM':Ref_ATM,
        '_ref_order':ref_order,
        '_Pemenuhan':Pemenuhan,
        '_Uang_Angkut':Uang_Angkut,
        '_Kurang_angkut':Kurang_angkut,
        '_sts_sortasi':sts_sortasi,
        '_Sts_Terima':Sts_Terima,

    }
    query = """insert into tbl_grp_aut_atm_dev (
        Due_Date,
        Tanggal,
        Cust_ID,
        FS_DEPOT_ID,
        CRNCY_ID,
        ACTN_ID,
        TOTAL_AMOUNT,
        Denom_Id,
        Kode_RCC,
        Kode_Depo,
        Jets_sts,
        Alokasi,
        funding_source,
        Ref_ATM,
        ref_order,
        Pemenuhan,
        Uang_Angkut,
        Kurang_angkut,
        sts_sortasi,
        Sts_Terima
        )
        values (
        %(_Due_Date)s,
        %(_Tanggal)s,
        %(_Cust_ID)s,
        %(_FS_DEPOT_ID)s,
        %(_CRNCY_ID)s,
        %(_ACTN_ID)s,
        %(_TOTAL_AMOUNT)s,
        %(_Denom_Id)s,
        %(_Kode_RCC)s,
        %(_Kode_Depo)s,
        %(_Jets_sts)s,
        %(_Alokasi)s,
        %(_funding_source)s,
        %(_Ref_ATM)s,
        %(_ref_order)s,
        %(_Pemenuhan)s,
        %(_Uang_Angkut)s,
        %(_Kurang_angkut)s,
        %(_sts_sortasi)s,
        %(_Sts_Terima)s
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
# 1. /api/v1/com/update_unsorted/list
# ============================================================================


@api_update_unsorted.route("/api/v1/com/update_sorted/insert", methods=["POST"])
def apiUpdateSortedInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    bank = ""
    pjpur = ""
    vault = ""
    source = ""
    ref = ""
    denom = ""
    emisi = ""
    kualitas = ""
    pcs = ""
    denom = ""
    amount = ""
    if request.form.get('bank') is not None:
        bank = request.form.get('bank')
    if request.form.get('pjpur') is not None:
        pjpur = request.form.get('pjpur')
    if request.form.get('vault') is not None:
        vault = request.form.get('vault')
    if request.form.get('source') is not None:
        source = request.form.get('source')
    if request.form.get('ref') is not None:
        ref = request.form.get('ref')
    if request.form.get('denom') is not None:
        denom = request.form.get('denom')
    if request.form.get('kualitas') is not None:
        kualitas = request.form.get('kualitas')
    if request.form.get('emisi') is not None:
        emisi = request.form.get('emisi')
    if request.form.get('pcs') is not None:
        pcs = request.form.get('pcs')
    if request.form.get('amount') is not None:
        amount = request.form.get('amount')

    params = {
        '_bank' : bank,
        '_pjpur' : pjpur,
        '_vault' : vault,
        '_source' : source,
        '_ref' : ref,
        '_denom' : denom,
        '_emisi' : emisi,
        '_kualitas' : kualitas,
        '_pcs' : pcs,
        '_denom' : denom,
        '_amount' : amount,
    }
    query = """insert into tbl_saldo_khasanah_sorted_branch_trx (
        bank,
        pjpur,
        vault,
        source,
        ref,
        denom,
        emisi,
        kualitas,
        pcs,
        amount
        )
        values (
        %(_bank)s,
        %(_pjpur)s,
        %(_vault)s,
        %(_source)s,
        %(_ref)s,
        %(_denom)s,
        %(_emisi)s,
        %(_kualitas)s,
        %(_pcs)s,
        %(_amount)s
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