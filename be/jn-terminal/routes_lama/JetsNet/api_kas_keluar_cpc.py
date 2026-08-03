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
api_kas_keluar_cpc = Blueprint(
    'kas_keluar_cpc', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/kas_keluar_cpc/list
# ============================================================================


@api_kas_keluar_cpc.route("/api/v1/com/kas_keluar_cpc/list", methods=["GET"])
def apiKasKeluarCPCList():
    field = None
    content = ""
    operator = ""
    where = ""
    if request.args.get('field') is not None:
        field = request.args.get('field')
        content = request.args.get('content')
        operator = request.args.get('operator')
        where = " where {} {} '{}'".format(field, operator, content)
    query = getKasKeluarCPC(where)
    #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    #print(mycursor._executed)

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
                'id': str(row['id']),
                'order_date': str(row['Order_Date']),
                'due_date': str(row['Due_Date']),
                'ref_order': str(row['Ref_Order']),
                'cit_by': str(row['CIT_BY']),
                'depot_id': str(row['Depot_ID']),
                'pjpur': str(row['Pjpur']),
                'denom': str(row['Denom']),
                'currency': str(row['Currency']),
                'type': str(row['Type']),
                'emisi': str(row['Emisi']),
                'lembar': str(row['Lembar']),
                'nominal': str(row['Nominal']),
                'nominal_setuju': str(row['nominal_setuju']),
                'kualitas': str(row['Kualitas']),
                'total_order': str(row['Total_Order']),
                'userid': str(row['UserId']),
                'bank_approved': str(row['Bank_Approved']),
                'status': str(row['Status']),
                'status_order': str(row['Status_Order']),
                'kode_rcc': str(row['Kode_Rcc']),
                'kode_depo': str(row['Kode_Depo']),
                'atas_beban': str(row['Atas_Beban']),

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/kas_keluar_cpc/detail
# ============================================================================


@api_kas_keluar_cpc.route("/api/v1/com/kas_keluar_cpc/detail", methods=["POST"])
def apiKasKeluarCPCDetails():
    Ref_Order = ""
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    params = {
        '_Ref_Order': Ref_Order,
    }
    where = " where Ref_Order =  %(_Ref_Order)s"
    query = getKasKeluarCPC(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    #print(mycursor._executed)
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
                'id': str(row['id']),
                'order_date': str(row['Order_Date']),
                'due_date': str(row['Due_Date']),
                'ref_order': str(row['Ref_Order']),
                'cit_by': str(row['CIT_BY']),
                'depot_id': str(row['Depot_ID']),
                'pjpur': str(row['Pjpur']),
                'denom': str(row['Denom']),
                'currency': str(row['Currency']),
                'type': str(row['Type']),
                'emisi': str(row['Emisi']),
                'lembar': str(row['Lembar']),
                'nominal': str(row['Nominal']),
                'nominal_setuju': str(row['nominal_setuju']),
                'kualitas': str(row['Kualitas']),
                'total_order': str(row['Total_Order']),
                'userid': str(row['UserId']),
                'bank_approved': str(row['Bank_Approved']),
                'status': str(row['Status']),
                'status_order': str(row['Status_Order']),
                'kode_rcc': str(row['Kode_Rcc']),
                'kode_depo': str(row['Kode_Depo']),
                'atas_beban': str(row['Atas_Beban']),

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/kas_keluar_cpc/insert
# ============================================================================


@api_kas_keluar_cpc.route("/api/v1/com/kas_keluar_cpc/insert", methods=["POST"])
def apiKasKeluarCPCInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Order_Date = None
    Due_Date = None
    Ref_Order = ""
    CIT_BY = ""
    Depot_ID = ""
    Pjpur = ""
    Denom = ""
    Currency = ""
    Type = ""
    Emisi = ""
    Lembar = ""
    Nominal = ""
    nominal_setuju = 0
    Kualitas = ""
    Total_Order = 0
    UserId = ""
    Bank_Approved = ""
    Status = ""
    Status_Order = ""
    Kode_Rcc = ""
    Kode_Depo = ""
    Atas_Beban = ""
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    if request.form.get('emisi') is not None:
        Emisi = request.form.get('emisi')
    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_Date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('cit_by') is not None:
        CIT_BY = request.form.get('cit_by')
    if request.form.get('depot_id') is not None:
        Depot_ID = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('currency') is not None:
        Currency = request.form.get('currency')
    if request.form.get('type') is not None:
        Type = request.form.get('type')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')
    if request.form.get('nominal_setuju') is not None:
        nominal_setuju = request.form.get('nominal_setuju')
    if request.form.get('kualitas') is not None:
        Kualitas = request.form.get('kualitas')
    if request.form.get('total_order') is not None:
        Total_Order = request.form.get('total_order')
    if request.form.get('userid') is not None:
        UserId = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('atas_beban') is not None:
        Atas_Beban = request.form.get('atas_beban')

    params = {
        '_id':	id,
        '_Order_Date':	Order_Date,
        '_Due_Date':	Due_Date,
        '_Ref_Order':	Ref_Order,
        '_CIT_BY': CIT_BY,
        '_Depot_ID':	Depot_ID,
        '_Pjpur':	Pjpur,
        '_Denom':	Denom,
        '_Currency':	Currency,
        '_Type':	Type,
        '_Emisi':	Emisi,
        '_Lembar':	Lembar,
        '_Nominal':	Nominal,
        '_nominal_setuju':	nominal_setuju,
        '_Kualitas':	Kualitas,
        '_Total_Order':	Total_Order,
        '_UserId':	UserId,
        '_Bank_Approved':	Bank_Approved,
        '_Status':	Status,
        '_Status_Order':	Status_Order,
        '_Kode_Rcc':	Kode_Rcc,
        '_Kode_Depo':	Kode_Depo,
        '_Atas_Beban':	Atas_Beban,
    }
    query = """insert into tbl_br_kas_keluar_delivery (
        Order_Date,
        Due_Date,
        Ref_Order,
        CIT_BY,
        Depot_ID,
        Pjpur,
        Denom,
        Currency,
        Type,
        Emisi,
        Lembar,
        Nominal,
        nominal_setuju,
        Kualitas,
        Total_Order,
        UserId,
        Bank_Approved,
        Status,
        Status_Order,
        Kode_Rcc,
        Kode_Depo,
        Atas_Beban
        )
        values (
        %(_Order_Date)s,
        %(_Due_Date)s,
        %(_Ref_Order)s,
        %(_CIT_BY)s,
        %(_Depot_ID)s,
        %(_Pjpur)s,
        %(_Denom)s,
        %(_Currency)s,
        %(_Type)s,
        %(_Emisi)s,
        %(_Lembar)s,
        %(_Nominal)s,
        %(_nominal_setuju)s,
        %(_Kualitas)s,
        %(_Total_Order)s,
        %(_UserId)s,
        %(_Bank_Approved)s,
        %(_Status)s,
        %(_Status_Order)s,
        %(_Kode_Rcc)s,
        %(_Kode_Depo)s,
        %(_Atas_Beban)s
            )"""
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
# 4. /api/v1/com/kas_keluar_cpc/update
# ============================================================================


@api_kas_keluar_cpc.route("/api/v1/com/kas_keluar_cpc/update", methods=["POST"])
def apiKasKeluarCPCUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Order_Date = None
    Due_Date = None
    Ref_Order = ""
    CIT_BY = ""
    Depot_ID = ""
    Pjpur = ""
    Denom = ""
    Currency = ""
    Type = ""
    Emisi = ""
    Lembar = ""
    Nominal = ""
    nominal_setuju = 0
    Kualitas = ""
    Total_Order = 0
    UserId = ""
    Bank_Approved = ""
    Status = ""
    Status_Order = ""
    Kode_Rcc = ""
    Kode_Depo = ""
    Atas_Beban = ""
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    if request.form.get('emisi') is not None:
        Emisi = request.form.get('emisi')
    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_Date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('cit_by') is not None:
        CIT_BY = request.form.get('cit_by')
    if request.form.get('depot_id') is not None:
        Depot_ID = request.form.get('depot_id')
    if request.form.get('pjpur') is not None:
        Pjpur = request.form.get('pjpur')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('currency') is not None:
        Currency = request.form.get('currency')
    if request.form.get('type') is not None:
        Type = request.form.get('type')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('nominal') is not None:
        Nominal = request.form.get('nominal')
    if request.form.get('nominal_setuju') is not None:
        nominal_setuju = request.form.get('nominal_setuju')
    if request.form.get('kualitas') is not None:
        Kualitas = request.form.get('kualitas')
    if request.form.get('total_order') is not None:
        Total_Order = request.form.get('total_order')
    if request.form.get('userid') is not None:
        UserId = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('atas_beban') is not None:
        Atas_Beban = request.form.get('atas_beban')

    params = {
        '_id':	id,
        '_Order_Date':	Order_Date,
        '_Due_Date':	Due_Date,
        '_Ref_Order':	Ref_Order,
        '_CIT_BY': CIT_BY,
        '_Depot_ID':	Depot_ID,
        '_Pjpur':	Pjpur,
        '_Denom':	Denom,
        '_Currency':	Currency,
        '_Type':	Type,
        '_Emisi':	Emisi,
        '_Lembar':	Lembar,
        '_Nominal':	Nominal,
        '_nominal_setuju':	nominal_setuju,
        '_Kualitas':	Kualitas,
        '_Total_Order':	Total_Order,
        '_UserId':	UserId,
        '_Bank_Approved':	Bank_Approved,
        '_Status':	Status,
        '_Status_Order':	Status_Order,
        '_Kode_Rcc':	Kode_Rcc,
        '_Kode_Depo':	Kode_Depo,
        '_Atas_Beban':	Atas_Beban,
    }
    query = """update tbl_br_kas_keluar_delivery set
        Order_Date =%(_Order_Date)s,
        Due_Date =%(_Due_Date)s,
        Ref_Order =%(_Ref_Order)s,
        CIT_BY =%(_CIT_BY)s,
        Depot_ID =%(_Depot_ID)s,
        Pjpur =%(_Pjpur)s,
        Denom =%(_Denom)s,
        Currency =%(_Currency)s,
        Type =%(_Type)s,
        Emisi =%(_Emisi)s,
        Lembar =%(_Lembar)s,
        Nominal =%(_Nominal)s,
        nominal_setuju =%(_nominal_setuju)s,
        Kualitas =%(_Kualitas)s,
        Total_Order =%(_Total_Order)s,
        UserId =%(_UserId)s,
        Bank_Approved =%(_Bank_Approved)s,
        Status =%(_Status)s,
        Status_Order =%(_Status_Order)s,
        Kode_Rcc =%(_Kode_Rcc)s,
        Kode_Depo =%(_Kode_Depo)s,
        Atas_Beban =%(_Atas_Beban)s
        WHERE id = %(_id)s
        """
    mycursor.execute(query, params)
    #print(mycursor._executed)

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
# 5. /api/v1/com/kas_keluar_cpc/delete
# ============================================================================


@api_kas_keluar_cpc.route("/api/v1/com/kas_keluar_cpc/delete", methods=["POST"])
def apiKasKeluarCPCDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = None
    Ref_Order = None
    where = ""
    params = {}
    if request.form.get('id') is not None:
        id = request.form.get('id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')

    if id is not None:
        where = " id = %(id)s"
        params = {
            'id': id
        }
    if Ref_Order is not None:
        where = " Ref_Order = %(Ref_Order)s"
        params = {
            'Ref_Order': Ref_Order
        }
    if id is not None and Ref_Order is not None:
        where = " Ref_Order =  %(Ref_Order)s and id = %(id)s"
        params = {
            'id': id,
            'Ref_Order': Ref_Order
        }
    query = """
        Delete FROM tbl_br_kas_keluar_delivery where
    """+where
    mycursor.execute(query, params)
    #print(mycursor._executed)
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
# 6. /api/v1/com/kas_keluar_cpc/done
# ============================================================================


@api_kas_keluar_cpc.route("/api/v1/com/kas_keluar_cpc/done", methods=["POST"])
def apiKasKeluarCPCDone():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Ref_Order = ""
    Status_Order = ""
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    params = {
        '_Ref_Order': Ref_Order,
        '_Status_Order': Status_Order
    }
    query = """
        UPDATE tbl_br_kas_keluar_delivery SET 
        Status_Order=%(_Status_Order)s
        WHERE Ref_Order = %(_Ref_Order)s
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
# 7. /api/v1/com/kas_keluar_cpc/vault
# ============================================================================


@api_kas_keluar_cpc.route("/api/v1/com/kas_keluar_cpc/vault", methods=["POST"])
def apiKasKeluarCPCVault():
    pjpur = ""
    bank = ""
    denom = ""
    emisi = ""
    kualitas = ""
    where = ""
    if request.form.get('pjpur') is not None:
        pjpur = request.form.get('pjpur')
        where += " AND pjpur= %(_pjpur)s"
    if request.form.get('bank') is not None:
        bank = request.form.get('bank')
        where += " AND bank= %(_bank)s"
    if request.form.get('denom') is not None:
        denom = request.form.get('denom')
        where += " AND denom= %(_denom)s"
    if request.form.get('emisi') is not None:
        emisi = request.form.get('emisi')
        where += " AND emisi= %(_emisi)s"
    if request.form.get('kualitas') is not None:
        kualitas = request.form.get('kualitas')
        where += " AND kualitas= %(_kualitas)s"

    params = {
        '_pjpur': pjpur,
        '_bank': bank,
        '_denom': denom,
        '_emisi': emisi,
        '_kualitas': kualitas
    }

    query = getVaultCPC(where)
    #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    #print(mycursor._executed)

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
                'pjpur': row['pjpur'],
                'bank': row['bank'],
                'denom': row['denom'],
                'emisi': row['emisi'],
                'kualitas': row['kualitas'],
                'pcs': row['pcs'],
                'amount': row['amount'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
