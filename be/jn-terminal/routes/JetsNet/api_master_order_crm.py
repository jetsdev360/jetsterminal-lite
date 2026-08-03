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
from model.model_master import *
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_master_order_crm = Blueprint(
    'master_order_crm', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/master_order_crm/list
# ============================================================================


@api_master_order_crm.route("/api/v1/com/master_order_crm/list", methods=["GET"])
def apiMasterOrderCrmList():

    query = getMasterOrderCrm()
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
                'mesin_id': row['Mesin_Id'],
                'order_date': str(row['Order_Date']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'nama_bank': row['Nama_Bank'],
                'jenis': row['Jenis'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'mata_uang': row['Mata_Uang'],
                'depot_id': row['DEPOT_ID'],
                'nama_pjpur': row['Nama_Pjpur'],
                'denom1': row['Denom1'],
                'denom2': row['Denom2'],
                'denom3': row['Denom3'],
                'denom4': row['Denom4'],
                'lembar1': row['Lembar1'],
                'lembar2': row['Lembar2'],
                'lembar3': row['Lembar3'],
                'lembar4': row['Lembar4'],
                'nominal_order1': row['Nominal_Order1'],
                'nominal_order2': row['Nominal_Order2'],
                'nominal_order3': row['Nominal_Order3'],
                'nominal_order4': row['Nominal_Order4'],
                'nominal_setuju1': row['Nominal_Setuju1'],
                'nominal_setuju2': row['Nominal_Setuju2'],
                'nominal_setuju3': row['Nominal_Setuju3'],
                'nominal_setuju4': row['Nominal_Setuju4'],
                'kode_rcc': row['Kode_Rcc'],
                'kode_depo': row['Kode_Depo'],
                'status_order': row['Status_Order'],
                'status': row['Status'],
                'userid': row['Userid'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['Pjpur_Approved'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/master_order_crm/detail
# ============================================================================


@api_master_order_crm.route("/api/v1/com/master_order_crm/detail", methods=["POST"])
def apiMasterOrderCrmDetails():
    Mesin_Id = ""
    Ref_Order = ""
    Depot_Id = ""
    
    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')    
        
    params = {
        '_Mesin_Id': Mesin_Id,
        '_Ref_Order': Ref_Order,
        '_Depot_Id': Depot_Id,
    }
    where = " where Ref_Order =  %(_Ref_Order)s"
    query = getMasterOrderCrm(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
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
                'mesin_id': row['Mesin_Id'],
                'order_date': str(row['Order_Date']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'nama_bank': row['Nama_Bank'],
                'jenis': row['Jenis'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'mata_uang': row['Mata_Uang'],
                'depot_id': row['DEPOT_ID'],
                'nama_pjpur': row['Nama_Pjpur'],
                'denom1': row['Denom1'],
                'denom2': row['Denom2'],
                'denom3': row['Denom3'],
                'denom4': row['Denom4'],
                'lembar1': row['Lembar1'],
                'lembar2': row['Lembar2'],
                'lembar3': row['Lembar3'],
                'lembar4': row['Lembar4'],
                'nominal_order1': row['Nominal_Order1'],
                'nominal_order2': row['Nominal_Order2'],
                'nominal_order3': row['Nominal_Order3'],
                'nominal_order4': row['Nominal_Order4'],
                'nominal_setuju1': row['Nominal_Setuju1'],
                'nominal_setuju2': row['Nominal_Setuju2'],
                'nominal_setuju3': row['Nominal_Setuju3'],
                'nominal_setuju4': row['Nominal_Setuju4'],
                'nominal_order1': row['Nominal_Order1'],
                'nominal_order2': row['Nominal_Order2'],
                'nominal_order3': row['Nominal_Order3'],
                'nominal_order4': row['Nominal_Order4'],
                'kode_rcc': row['Kode_Rcc'],
                'kode_depo': row['Kode_Depo'],
                'status_order': row['Status_Order'],
                'status': row['Status'],
                'userid': row['Userid'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['Pjpur_Approved'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/master_order_crm/insert
# ============================================================================


@api_master_order_crm.route("/api/v1/com/master_order_crm/insert", methods=["POST"])
def apiMasterOrderCrmInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Mesin_Id = ""
    Order_Date = ""
    Due_date = ""
    Ref_Order = ""
    Nama_Bank = ""
    Jenis = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Mata_Uang = ""
    Denom1 = ""
    Denom2 = ""
    Denom3 = ""
    Denom4 = ""
    DEPOT_ID = ""
    Nama_Pjpur = ""
    Rekomendasi = ""
    Alasan = ""
    Nominal_Order1 = ""
    Nominal_Order2 = ""
    Nominal_Order3 = ""
    Nominal_Order4 = ""
    Nominal_Setuju1 = ""
    Nominal_Setuju2 = ""
    Nominal_Setuju3 = ""
    Nominal_Setuju4 = ""
    Kode_Rcc = ""
    Kode_Depo = ""
    Status_Order = ""
    Status = ""
    Userid = ""
    Bank_Approved = ""
    Pjpur_Approved = ""
    Keterangan = ""
    Lembar1 = ""
    Lembar2 = ""
    Lembar3 = ""
    Lembar4 = ""
    Lembar_Setuju1 = ""
    Lembar_Setuju2 = ""
    Lembar_Setuju3 = ""
    Lembar_Setuju4 = ""
    Sumber_Dana = ""
    Status_isi = ""
    keterangan_batal = ""
    servicer = ""

    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('mata_uang') is not None:
        Mata_Uang = request.form.get('mata_uang')
    if request.form.get('denom1') is not None:
        Denom1 = request.form.get('denom1')
    if request.form.get('denom2') is not None:
        Denom2 = request.form.get('denom2')
    if request.form.get('denom3') is not None:
        Denom3 = request.form.get('denom3')
    if request.form.get('denom4') is not None:
        Denom4 = request.form.get('denom4')        
    if request.form.get('depot_id') is not None:
        DEPOT_ID = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('rekomendasi') is not None:
        Rekomendasi = request.form.get('rekomendasi')
    if request.form.get('alasan') is not None:
        Alasan = request.form.get('alasan')
    if request.form.get('nominal_order1') is not None:
        Nominal_Order1 = request.form.get('nominal_order1')
    if request.form.get('nominal_order2') is not None:
        Nominal_Order2 = request.form.get('nominal_order2')
    if request.form.get('nominal_order3') is not None:
        Nominal_Order3 = request.form.get('nominal_order3')
    if request.form.get('nominal_order4') is not None:
        Nominal_Order4 = request.form.get('nominal_order4')        
    if request.form.get('nominal_setuju1') is not None:
        Nominal_Setuju1 = request.form.get('nominal_setuju1')
    if request.form.get('nominal_setuju2') is not None:
        Nominal_Setuju2 = request.form.get('nominal_setuju2')
    if request.form.get('nominal_setuju3') is not None:
        Nominal_Setuju3 = request.form.get('nominal_setuju3')
    if request.form.get('nominal_setuju4') is not None:
        Nominal_Setuju4 = request.form.get('nominal_setuju4')        
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        Pjpur_Approved = request.form.get('pjpur_approved')
    if request.form.get('keterangan') is not None:
        Keterangan = request.form.get('keterangan')
    if request.form.get('lembar1') is not None:
        Lembar1 = request.form.get('lembar1')
    if request.form.get('lembar2') is not None:
        Lembar2 = request.form.get('lembar2')
    if request.form.get('lembar3') is not None:
        Lembar3 = request.form.get('lembar3')
    if request.form.get('lembar4') is not None:
        Lembar4 = request.form.get('lembar4')        
    if request.form.get('lembar_setuju1') is not None:
        Lembar_Setuju1 = request.form.get('lembar_setuju1') 
    if request.form.get('lembar_setuju2') is not None:
        Lembar_Setuju2 = request.form.get('lembar_setuju2')
    if request.form.get('lembar_setuju3') is not None:
        Lembar_Setuju3 = request.form.get('lembar_setuju3')
    if request.form.get('lembar_setuju4') is not None:
        Lembar_Setuju4 = request.form.get('lembar_setuju4')        
    if request.form.get('sumber_dana') is not None:
        Sumber_Dana = request.form.get('sumber_dana')       
    if request.form.get('status_isi') is not None:
        Status_isi = request.form.get('status_isi')
    if request.form.get('keterangan_batal') is not None:
        keterangan_batal = request.form.get('keterangan_batal')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')    



    params = {
        '_Mesin_Id': Mesin_Id,
        '_Order_Date': Order_Date,
        '_Due_date': Due_date,
        '_Ref_Order': Ref_Order,
        '_Nama_Bank': Nama_Bank,
        '_Jenis': Jenis,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Mata_Uang': Mata_Uang,
        '_Denom1': Denom1,
        '_Denom2': Denom2,
        '_Denom3': Denom3,
        '_Denom4': Denom4,
        '_DEPOT_ID': DEPOT_ID,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Rekomendasi': Rekomendasi,
        '_Alasan': Alasan,
        '_Nominal_Order1': Nominal_Order1,
        '_Nominal_Order2': Nominal_Order2,
        '_Nominal_Order3': Nominal_Order3,
        '_Nominal_Order4': Nominal_Order4,
        '_Nominal_Setuju1': Nominal_Setuju1,
        '_Nominal_Setuju2': Nominal_Setuju2,
        '_Nominal_Setuju3': Nominal_Setuju3,
        '_Nominal_Setuju4': Nominal_Setuju4,
        '_Kode_Rcc': Kode_Rcc,
        '_Kode_Depo': Kode_Depo,
        '_Status_Order': Status_Order,
        '_Status': Status,
        '_Userid': Userid,
        '_Bank_Approved': Bank_Approved,
        '_Pjpur_Approved': Pjpur_Approved,
        '_Keterangan': Keterangan,
        '_Lembar1': Lembar1,
        '_Lembar2': Lembar2,
        '_Lembar3': Lembar3,
        '_Lembar4': Lembar4,
        '_Lembar_Setuju1': Lembar_Setuju1,
        '_Lembar_Setuju2': Lembar_Setuju2,
        '_Lembar_Setuju3': Lembar_Setuju3,
        '_Lembar_Setuju4': Lembar_Setuju4,
        '_Sumber_Dana': Sumber_Dana,
        '_Status_isi': Status_isi,
        '_keterangan_batal': keterangan_batal,
        '_servicer': servicer,
    }
    query = """insert into tbl_master_order_crm (
        Mesin_Id,
        Order_Date,
        Due_date,
        Ref_Order,
        Nama_Bank,
        Jenis,
        Alamat1,
        Alamat2,
        Alamat3,
        Kode_Pos,
        Mata_Uang,
        Denom1,
        Denom2,
        Denom3,
        Denom4,
        DEPOT_ID,
        Nama_Pjpur,
        Rekomendasi,
        Alasan,
        Nominal_Order1,
        Nominal_Order2,
        Nominal_Order3,
        Nominal_Order4,
        Nominal_Setuju1,
        Nominal_Setuju2,
        Nominal_Setuju3,
        Nominal_Setuju4,
        Kode_Rcc,
        Kode_Depo,
        Status_Order,
        Status,
        Userid,
        Bank_Approved,
        Pjpur_Approved,
        Keterangan,
        Lembar1,
        Lembar2,
        Lembar3,
        Lembar4,
        Lembar_Setuju1,
        Lembar_Setuju2,
        Lembar_Setuju3,
        Lembar_Setuju4,
        Sumber_Dana,
        Status_isi,
        keterangan_batal,
        servicer

        )
        values (
        %(_Mesin_Id)s,
        %(_Order_Date)s,
        %(_Due_date)s,
        %(_Ref_Order)s,
        %(_Nama_Bank)s,
        %(_Jenis)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_Kode_Pos)s,
        %(_Mata_Uang)s,
        %(_Denom1)s,
        %(_Denom2)s,
        %(_Denom3)s,
        %(_Denom4)s,
        %(_DEPOT_ID)s,
        %(_Nama_Pjpur)s,
        %(_Rekomendasi)s,
        %(_Alasan)s,
        %(_Nominal_Order1)s,
        %(_Nominal_Order2)s,
        %(_Nominal_Order3)s,
        %(_Nominal_Order4)s,
        %(_Nominal_Setuju1)s,
        %(_Nominal_Setuju2)s,
        %(_Nominal_Setuju3)s,
        %(_Nominal_Setuju4)s,
        %(_Kode_Rcc)s,
        %(_Kode_Depo)s,
        %(_Status_Order)s,
        %(_Status)s,
        %(_Userid)s,
        %(_Bank_Approved)s,
        %(_Pjpur_Approved)s,
        %(_Keterangan)s,
        %(_Lembar1)s,
        %(_Lembar2)s,
        %(_Lembar3)s,
        %(_Lembar4)s,
        %(_Lembar_Setuju1)s,
        %(_Lembar_Setuju2)s,
        %(_Lembar_Setuju3)s,
        %(_Lembar_Setuju4)s,
        %(_Sumber_Dana)s,
        %(_Status_isi)s,
        %(_keterangan_batal)s,
        %(_servicer)s
            )"""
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
# 4. /api/v1/com/master_order_crm/update
# ============================================================================


@api_master_order_crm.route("/api/v1/com/master_order_crm/update", methods=["POST"])
def apiMasterOrderCrmUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Mesin_Id = ""
    Order_Date = ""
    Due_date = ""
    Ref_Order = ""
    Nama_Bank = ""
    Jenis = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Mata_Uang = ""
    DEPOT_ID = ""
    Nama_Pjpur = ""
    Denom1 = ""
    Denom2 = ""
    Denom3 = ""
    Denom4 = ""
    Lembar1 = ""
    Lembar2 = ""
    Lembar3 = ""
    Lembar4 = ""
    Nominal1 = ""
    Nominal2 = ""
    Nominal3 = ""
    Nominal4 = ""
    Setuju1 = ""
    Setuju2 = ""
    Setuju3 = ""
    Setuju4 = ""
    Nominal_Order = ""
    Nominal_Order1 = ""
    Kode_Rcc = ""
    Kode_Depo = ""
    Status_Order = ""
    Status = ""
    Userid = ""
    Bank_Approved = ""
    Pjpur_Approved = ""

    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('mata_uang') is not None:
        Mata_Uang = request.form.get('mata_uang')
    if request.form.get('depot_id') is not None:
        DEPOT_ID = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('denom1') is not None:
        Denom1 = request.form.get('denom1')
    if request.form.get('denom2') is not None:
        Denom2 = request.form.get('denom2')
    if request.form.get('denom3') is not None:
        Denom3 = request.form.get('denom3')
    if request.form.get('denom4') is not None:
        Denom4 = request.form.get('denom4')
    if request.form.get('lembar1') is not None:
        Lembar1 = request.form.get('lembar1')
    if request.form.get('lembar2') is not None:
        Lembar2 = request.form.get('lembar2')
    if request.form.get('lembar3') is not None:
        Lembar3 = request.form.get('lembar3')
    if request.form.get('lembar4') is not None:
        Lembar4 = request.form.get('lembar4')
    if request.form.get('nominal1') is not None:
        Nominal1 = request.form.get('nominal1')
    if request.form.get('nominal2') is not None:
        Nominal2 = request.form.get('nominal2')
    if request.form.get('nominal3') is not None:
        Nominal3 = request.form.get('nominal3')
    if request.form.get('nominal4') is not None:
        Nominal4 = request.form.get('nominal4')
    if request.form.get('setuju1') is not None:
        Setuju1 = request.form.get('setuju1')
    if request.form.get('setuju2') is not None:
        Setuju2 = request.form.get('setuju2')
    if request.form.get('setuju3') is not None:
        Setuju3 = request.form.get('setuju3')
    if request.form.get('setuju4') is not None:
        Setuju4 = request.form.get('setuju4')
    if request.form.get('nominal_order') is not None:
        Nominal_Order = request.form.get('nominal_order')
    if request.form.get('nominal_order1') is not None:
        Nominal_Order1 = request.form.get('nominal_order1')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        Pjpur_Approved = request.form.get('pjpur_approved')

    params = {
        '_Mesin_Id': Mesin_Id,
        '_Order_Date': Order_Date,
        '_Due_date': Due_date,
        '_Ref_Order': Ref_Order,
        '_Nama_Bank': Nama_Bank,
        '_Jenis': Jenis,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Mata_Uang': Mata_Uang,
        '_DEPOT_ID': DEPOT_ID,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Denom1': Denom1,
        '_Denom2': Denom2,
        '_Denom3': Denom3,
        '_Denom4': Denom4,
        '_Lembar1': Lembar1,
        '_Lembar2': Lembar2,
        '_Lembar3': Lembar3,
        '_Lembar4': Lembar4,
        '_Nominal1': Nominal1,
        '_Nominal2': Nominal2,
        '_Nominal3': Nominal3,
        '_Nominal4': Nominal4,
        '_Setuju1': Setuju1,
        '_Setuju2': Setuju2,
        '_Setuju3': Setuju3,
        '_Setuju4': Setuju4,
        '_Nominal_Order': Nominal_Order,
        '_Nominal_Order1': Nominal_Order1,
        '_Kode_Rcc': Kode_Rcc,
        '_Kode_Depo': Kode_Depo,
        '_Status_Order': Status_Order,
        '_Status': Status,
        '_Userid': Userid,
        '_Bank_Approved': Bank_Approved,
        '_Pjpur_Approved': Pjpur_Approved
    }
    query = """update tbl_master_order_crm set
        Mesin_Id=%(_Mesin_Id)s,
        Order_Date=%(_Order_Date)s,
        Due_date=%(_Due_date)s,
        Ref_Order=%(_Ref_Order)s,
        Nama_Bank=%(_Nama_Bank)s,
        Jenis=%(_Jenis)s,
        Alamat1=%(_Alamat1)s,
        Alamat2=%(_Alamat2)s,
        Alamat3=%(_Alamat3)s,
        Kode_Pos=%(_Kode_Pos)s,
        Mata_Uang=%(_Mata_Uang)s,
        DEPOT_ID=%(_DEPOT_ID)s,
        Nama_Pjpur=%(_Nama_Pjpur)s,
        Denom1=%(_Denom1)s,
        Denom2=%(_Denom2)s,
        Denom3=%(_Denom3)s,
        Denom4=%(_Denom4)s,
        Lembar1=%(_Lembar1)s,
        Lembar2=%(_Lembar2)s,
        Lembar3=%(_Lembar3)s,
        Lembar4=%(_Lembar4)s,
        Nominal1=%(_Nominal1)s,
        Nominal2=%(_Nominal2)s,
        Nominal3=%(_Nominal3)s,
        Nominal4=%(_Nominal4)s,
        Setuju1=%(_Setuju1)s,
        Setuju2=%(_Setuju2)s,
        Setuju3=%(_Setuju3)s,
        Setuju4=%(_Setuju4)s,
        Nominal_Order=%(_Nominal_Order)s,
        Nominal_Order1=%(_Nominal_Order1)s,
        Kode_Rcc=%(_Kode_Rcc)s,
        Kode_Depo=%(_Kode_Depo)s,
        Status_Order=%(_Status_Order)s,
        Status=%(_Status)s,
        Userid=%(_Userid)s,
        Bank_Approved=%(_Bank_Approved)s,
        Pjpur_Approved=%(_Pjpur_Approved)s

    
        WHERE Mesin_Id = %(_Mesin_Id)s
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
# 5. /api/v1/com/master_order_crm/delete
# ============================================================================


@api_master_order_crm.route("/api/v1/com/master_order_crm/delete", methods=["POST"])
def apiMasterOrderCrmDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Mesin_Id = ""
    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    params = {
        'Mesin_Id': Mesin_Id
    }
    query = """
        Delete FROM tbl_master_order_crm where Mesin_Id = %(Mesin_Id)s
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
    
#============================================================================
# 1. /api/v1/com/master_order_crm/search

#============================================================================
@api_master_order_crm.route('/api/v1/com/master_order_crm/search', methods=["GET"])
def search_atm():
    
    due_date= ""
    depot_id= ""

    if request.args.get('due_date') is not None:
        due_date = request.args.get('due_date')
    if request.args.get('depot_id') is not None:
        depot_id = request.args.get('depot_id')

    queryWhere = " AND a.due_date like '%"+due_date+"%'  AND a.depot_id like '%"+depot_id+"%'"
    queryWhereb = " AND b.due_date like '%"+due_date+"%'  AND b.depot_id like '%"+depot_id+"%'"




    query = """
       SELECT 
            a.due_date,
            a.mesin_id,
            a.ref_order,
            a.mata_uang,
            a.jenis,
            a.denom1,
            a.nominal_order1,
	        a.nominal_setuju1,
            a.status_order,
            a.depot_id,
	        a.keterangan,
            a.lembar1,
            a.order_date,
            a.lembar_setuju1,
            a.sumber_dana,
            a.rekomendasi,
            
           


           (select sum(b.Nominal_Order1) as total from tbl_master_order_crm b WHERE
			1=1
            """+queryWhereb+""") as total,
            (select sum(b.Nominal_Setuju1) as total_setuju from tbl_master_order_crm b WHERE
			1=1
            """+queryWhereb+""") as total_setuju,
            a.Keterangan,
            a.id,
            a.denom2,
            a.denom3,
            a.denom4,
            a.nominal_order2,
            a.nominal_order3,
            a.nominal_order4,
            a.nominal_setuju2,
            a.nominal_setuju3,
            a.nominal_setuju4
        FROM 
            tbl_master_order_crm a
	WHERE
			1=1
            """+queryWhere+""" ORDER BY a.id DESC
        """

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'Due_date' : row[0].strftime("%Y-%m-%d")
            ,'mesin_id' : str(row[1])
            ,'ref_order' : str(row[2])
            ,'mata_uang' : str(row[3])
            ,'jenis' : str(row[4])
            ,'denom1' : str(row[5])
            ,'nominal_order1' : row[6]
            ,'nominal_setuju1' : row[7]
            ,'status_order' : str(row[8])
            ,'depot_id' : row[9]
            ,'keterangan' : row[10]
            ,'lembar1' : row[11]
	        ,'order_date' : row[12].strftime("%Y-%m-%d")
            ,'lembar_setuju1' : row[13]
            ,'sumber_dana' : row[14]
            ,'rekomendasi' : row[15]
            ,'total' : row[16]
            ,'total_setuju' : row[17]
            ,'keterangan': row[18]
            ,'id': row[19]
            ,'denom2': row[20]
            ,'denom3': row[21]
            ,'denom4': row[22]
            ,'nominal_order2' : row[23]
            ,'nominal_order3' : row[24]
            ,'nominal_order4' : row[25]
            ,'nominal_setuju2' : row[26]
            ,'nominal_setuju3' : row[27]
            ,'nominal_setuju4' : row[28]



            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 4. /api/v1/com/master_order_crm/approveAll
# ============================================================================
@api_master_order_crm.route("/api/v1/com/master_order_crm/approvalAll", methods=["GET"])
def apiMasterOrderCRMApprovalAllb():
    from flask import jsonify
    # Koneksi database
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Ambil parameter 'ref_order'
    ref_order = request.args.get('ref_order', '')

    # Validasi input
    if not ref_order:
        return jsonify({'status': 'failed', 'message': 'Invalid ref_order parameter'}), 400

    # Ubah ref_order menjadi daftar
    ref_order_list = ref_order.split(',')

    # Validasi list
    if not ref_order_list:
        return jsonify({'status': 'failed', 'message': 'Empty ref_order list'}), 400

    # Dynamically construct placeholders for the query
    placeholders = ','.join(['%s'] * len(ref_order_list))

    # Parameterized query
    query = f"""
        UPDATE tbl_master_order_crm
        SET status_order = 'Ordered', status = '1' 
        WHERE ref_order IN ({placeholders})
    """

    try:
        # Eksekusi query dengan parameter
        mycursor.execute(query, ref_order_list)
        mydb.commit()
        rc = mycursor.rowcount
        status = 'success' if rc > 0 else 'failed'
    except Exception as e:
        # Tangani kesalahan dan rollback
        mydb.rollback()
        return jsonify({'status': 'failed', 'message': str(e)}), 500
    finally:
        # Tutup koneksi database
        mycursor.close()
        mydb.close()

    # Kembalikan respons
    res = {'status': status, 'updated_rows': rc}
    return jsonify(res)
    
# ============================================================================
# 4. /api/v1/com/master_order_crm/approveAllDepo
# ============================================================================
@api_master_order_crm.route("/api/v1/com/master_order_crm/approvalAllDepo", methods=["GET"])
def apiMasterOrderCRMApprovalAllbDepo():
    from flask import jsonify
    # Koneksi database
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Ambil parameter 'ref_order'
    ref_order = request.args.get('ref_order', '')

    # Validasi input
    if not ref_order:
        return jsonify({'status': 'failed', 'message': 'Invalid ref_order parameter'}), 400

    # Ubah ref_order menjadi daftar
    ref_order_list = ref_order.split(',')

    # Validasi list
    if not ref_order_list:
        return jsonify({'status': 'failed', 'message': 'Empty ref_order list'}), 400

    # Dynamically construct placeholders for the query
    placeholders = ','.join(['%s'] * len(ref_order_list))

    # Parameterized query
    query = f"""
        UPDATE tbl_master_order_crm 
        SET status_order = 'Approved', status = '2' 
        WHERE ref_order IN ({placeholders})
    """

    try:
        # Eksekusi query dengan parameter
        mycursor.execute(query, ref_order_list)
        mydb.commit()
        rc = mycursor.rowcount
        status = 'success' if rc > 0 else 'failed'
    except Exception as e:
        # Tangani kesalahan dan rollback
        mydb.rollback()
        return jsonify({'status': 'failed', 'message': str(e)}), 500
    finally:
        # Tutup koneksi database
        mycursor.close()
        mydb.close()

    # Kembalikan respons
    res = {'status': status, 'updated_rows': rc}
    return jsonify(res)

# ============================================================================
# 4. /api/v1/com/master_order_crm/rejectAll
# ============================================================================
@api_master_order_crm.route("/api/v1/com/master_order_crm/rejectAll", methods=["GET"])
def apiMasterOrderCRMRejectAll():
    from flask import jsonify
    # Koneksi database
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Ambil parameter 'ref_order'
    ref_order = request.args.get('ref_order', '')

    # Validasi input
    if not ref_order:
        return jsonify({'status': 'failed', 'message': 'Invalid ref_order parameter'}), 400

    # Ubah ref_order menjadi daftar
    ref_order_list = ref_order.split(',')

    # Validasi list
    if not ref_order_list:
        return jsonify({'status': 'failed', 'message': 'Empty ref_order list'}), 400

    # Dynamically construct placeholders for the query
    placeholders = ','.join(['%s'] * len(ref_order_list))

    # Parameterized query
    query = f"""
        UPDATE tbl_master_order_crm 
        SET status_order = 'Rejected', status = '0' 
        WHERE ref_order IN ({placeholders})
    """

    try:
        # Eksekusi query dengan parameter
        mycursor.execute(query, ref_order_list)
        mydb.commit()
        rc = mycursor.rowcount
        status = 'success' if rc > 0 else 'failed'
    except Exception as e:
        # Tangani kesalahan dan rollback
        mydb.rollback()
        return jsonify({'status': 'failed', 'message': str(e)}), 500
    finally:
        # Tutup koneksi database
        mycursor.close()
        mydb.close()

    # Kembalikan respons
    res = {'status': status, 'updated_rows': rc}
    return jsonify(res)
    
# ============================================================================
# 4. /api/v1/com/master_order_crm/rejectAllDepo
# ============================================================================
@api_master_order_crm.route("/api/v1/com/master_order_crm/rejectAllDepo", methods=["GET"])
def apiMasterOrderCRMRejectAllDepo():
    from flask import jsonify
    # Koneksi database
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Ambil parameter 'ref_order'
    ref_order = request.args.get('ref_order', '')

    # Validasi input
    if not ref_order:
        return jsonify({'status': 'failed', 'message': 'Invalid ref_order parameter'}), 400

    # Ubah ref_order menjadi daftar
    ref_order_list = ref_order.split(',')

    # Validasi list
    if not ref_order_list:
        return jsonify({'status': 'failed', 'message': 'Empty ref_order list'}), 400

    # Dynamically construct placeholders for the query
    placeholders = ','.join(['%s'] * len(ref_order_list))

    # Parameterized query
    query = f"""
        UPDATE tbl_master_order_crm 
        SET status_order = 'Rejected', status = '0' 
        WHERE ref_order IN ({placeholders})
    """

    try:
        # Eksekusi query dengan parameter
        mycursor.execute(query, ref_order_list)
        mydb.commit()
        rc = mycursor.rowcount
        status = 'success' if rc > 0 else 'failed'
    except Exception as e:
        # Tangani kesalahan dan rollback
        mydb.rollback()
        return jsonify({'status': 'failed', 'message': str(e)}), 500
    finally:
        # Tutup koneksi database
        mycursor.close()
        mydb.close()

    # Kembalikan respons
    res = {'status': status, 'updated_rows': rc}
    return jsonify(res)

# ============================================================================
# 1. /api/v1/com/master_order_crm/listIsiCRM
# ============================================================================


@api_master_order_crm.route("/api/v1/com/master_order_crm/listIsiCRM", methods=["GET"])
def apiMasterOrderAtmListIsiCRM():

    query = getIsiCRM()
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
                'referenc_master': row['Referenc_Master'],
                'lembar1': row['lembar1'],
                'lembar2': row['lembar2'],
                'lembar3': row['lembar3'],
                'lembar4': row['lembar4'],
                'nominal_order1': row['nominal_order1'],
                'nominal_order2': row['nominal_order2'],
                'nominal_order3': row['nominal_order3'],
                'nominal_order4': row['nominal_order4'],
                'nominal_setuju1': row['nominal_setuju1'],
                'nominal_setuju2': row['nominal_setuju2'],
                'nominal_setuju3': row['nominal_setuju3'],
                'nominal_setuju4': row['nominal_setuju4'],
                'order_date': str(row['Order_Date']),
                'ref_order': row['Ref_Order'],
                'mata_uang': row['Mata_Uang'],
                'denom': row['Denom'],
                'status_isi': row['status_isi'],
                'status_order': row['Status_Order'],
                'status': row['Status'],
                'depot_id': row['DEPOT_ID']


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_order_crm/listManifest
# ============================================================================


@api_master_order_crm.route("/api/v1/com/master_order_crm/listManifest", methods=["GET"])
def apiMasterOrderCrmListManifest():

    query = getMasterOrderCrmManifest()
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
                'tanggal': str(row['Tanggal']),
                'due_date': str(row['Due_date']),
                'jenis_order': row['Jenis_Order'],
                'pegawai': row['Pegawai'],
                'driver': row['Driver'],
                'security': row['Security'],
                'nip_pegawai': row['NIP_Pegawai'],
                'sim_driver': row['SIM_Driver'],
                'no_kta': row['No_Kta'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['PJPUR_Approved'],
                'ref_order': row['Ref_Order'],
                'ref_mnf_order': row['Ref_Mnf_Order'],
                'cashp_id': row['Cashp_id'],
                'sts_confirmed': row['Sts_Confirmed'],
                'sts_check_in_base': row['Sts_Check_in_Base'],
                'sts_check_in_client': row['Sts_Check in Client'],
                'sts_check_out_client': row['Sts_Check Out Client'],
                'sts_check_out_base': row['Sts_Check Out Base'],
                'sts_check_in_bank': row['Sts_Check_In_Bank'],
                'sts_check_out_bank': row['Sts_Check_Out_Bank'],
                'jam_confirmed': str(row['Jam_Confirmed']),
                'jam_check_in_base': str(row['Jam_Check_in_Base']),
                'jam_check_in_client': str(row['Jam_Check_In_Client']),
                'jam_check_out_client': str(row['Jam_Check_Out_Client']),
                'jam_check_out_base': str(row['Jam_Check_Out_Base']),
                'jam_check_in_bank': str(row['Jam_Check_In_Bank']),
                'jam_check_out_bank': str(row['Jam_Check_Out_Bank']),
                'nama': row['Nama'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'no_polisi': row['No_Polisi'],
                'sts_manifest': row['Sts_Manifest'],
                'status_order': row['Status_Order'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
    
# ============================================================================
# 2. /api/v1/com/master_order_crm/sentrakas
# ============================================================================


@api_master_order_crm.route("/api/v1/com/master_order_crm/sentrakas", methods=["POST"])
def apiMasterOrderCrmSentrakas():
    
    Depot_Id = ""
    where = ""
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')   
        
        where += " AND Depot_Id =  %(_Depot_Id)s"
    params = {
        '_Depot_Id': Depot_Id,
    }
    query = getSentraKasCRM(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_order_crm/cashpoint
# ============================================================================


@api_master_order_crm.route("/api/v1/com/master_order_crm/cashpoint", methods=["POST"])
def apiMasterOrderCrmCashpoint():
    
    Ref_Order = ""
    where = ""
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')   
        
        where += " AND Ref_Order =  %(_Ref_Order)s"
    params = {
        '_Ref_Order': Ref_Order,
    }
    query = getCashpointCRM(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)