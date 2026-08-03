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
api_manifest_order_kkpjpur = Blueprint(
    'manifest_order_kkpjpur', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/manifest_order_kkpjpur/list
# ============================================================================


@api_manifest_order_kkpjpur.route("/api/v1/com/manifest_order_kkpjpur/list", methods=["GET"])
def apiManifestOrderKasKeluarPJPURList():
    where = " "
    if request.args.get('adds') is not None:
        where +=  " AND "+request.args.get('adds')
    query = getManifestOrderKasKeluarPJPUR(where)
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
                'id': str(row['id']),
                'tanggal': str(row['tanggal']),
                'due_date': str(row['due_date']),
                'jenis_order': str(row['jenis_order']),
                'pegawai': str(row['pegawai']),
                'driver': str(row['driver']),
                'security': str(row['security']),
                'nip_pegawai': str(row['nip_pegawai']),
                'sim_driver': str(row['sim_driver']),
                'no_kta': str(row['no_kta']),
                'jenis_kendaraan': str(row['jenis_kendaraan']),
                'bank_approved': str(row['bank_approved']),
                'pjpur_approved': str(row['pjpur_approved']),
                'ref_order': str(row['ref_order']),
                'ref_mnf_order': str(row['ref_mnf_order']),
                'cashp_id': str(row['cashp_id']),
                'sts_confirmed': str(row['sts_confirmed']),
                'sts_check_in_base': str(row['sts_check_in_base']),
                'sts_check_in_client': str(row['sts_check_in_client']),
                'sts_check_out_client': str(row['sts_check_out_client']),
                'sts_check_out_base': str(row['sts_check_out_base']),
                'sts_check_in_bank': str(row['sts_check_in_bank']),
                'sts_check_out_bank': str(row['sts_check_out_bank']),
                'jam_confirmed': str(row['jam_confirmed']),
                'jam_check_in_base': str(row['jam_check_in_base']),
                'jam_check_in_client': str(row['jam_check_in_client']),
                'jam_check_out_client': str(row['jam_check_out_client']),
                'jam_check_out_base': str(row['jam_check_out_base']),
                'jam_check_in_bank': str(row['jam_check_in_bank']),
                'jam_check_out_bank': str(row['jam_check_out_bank']),
                'nama': str(row['nama']),
                'alamat1': str(row['alamat1']),
                'alamat2': str(row['alamat2']),
                'alamat3': str(row['alamat3']),
                'no_polisi': str(row['no_polisi']),
                'sts_manifest': str(row['sts_manifest']),
                'status_order': str(row['status_order'])

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/manifest_order_kkpjpur/detail
# ============================================================================


@api_manifest_order_kkpjpur.route("/api/v1/com/manifest_order_kkpjpur/detail", methods=["POST"])
def apiManifestOrderKasKeluarPJPURDetails():
    ref_mnf_order = None
    ref_order = None
    jenis_order = None
    if request.form.get('ref_mnf_order') is not None:
        ref_mnf_order = request.form.get('ref_mnf_order')
    if request.form.get('ref_order') is not None:
        ref_order = request.form.get('ref_order')
    if request.form.get('jenis_order') is not None:
        jenis_order = request.form.get('jenis_order')
    where = ""
    params = {}
    if ref_mnf_order is not None:
        where = " AND ref_mnf_order =  %(_ref_mnf_order)s"
        params = {
            '_ref_mnf_order': ref_mnf_order,
        }
    if ref_order is not None:
        where = " AND ref_order =  %(_ref_order)s"
        params = {
            '_ref_order': ref_order,
        }
    if ref_mnf_order and ref_order is not None:
        where = " AND ref_mnf_order =  %(_ref_mnf_order)s and ref_order =  %(_ref_order)s"
    if jenis_order is not None:
        where += " AND jenis_order = %(_jenis_order)s"
        
    params = {
        '_ref_mnf_order': ref_mnf_order,
        '_ref_order': ref_order,
        '_jenis_order': jenis_order,
    }
    query = getManifestOrderKasKeluarPJPUR(where)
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
                'id': str(row['id']),
                'tanggal': str(row['tanggal']),
                'due_date': str(row['due_date']),
                'jenis_order': str(row['jenis_order']),
                'pegawai': str(row['pegawai']),
                'driver': str(row['driver']),
                'security': str(row['security']),
                'nip_pegawai': str(row['nip_pegawai']),
                'sim_driver': str(row['sim_driver']),
                'no_kta': str(row['no_kta']),
                'jenis_kendaraan': str(row['jenis_kendaraan']),
                'bank_approved': str(row['bank_approved']),
                'pjpur_approved': str(row['pjpur_approved']),
                'ref_order': str(row['ref_order']),
                'ref_mnf_order': str(row['ref_mnf_order']),
                'cashp_id': str(row['cashp_id']),
                'sts_confirmed': str(row['sts_confirmed']),
                'sts_check_in_base': str(row['sts_check_in_base']),
                'sts_check_in_client': str(row['sts_check_in_client']),
                'sts_check_out_client': str(row['sts_check_out_client']),
                'sts_check_out_base': str(row['sts_check_out_base']),
                'sts_check_in_bank': str(row['sts_check_in_bank']),
                'sts_check_out_bank': str(row['sts_check_out_bank']),
                'jam_confirmed': str(row['jam_confirmed']),
                'jam_check_in_base': str(row['jam_check_in_base']),
                'jam_check_in_client': str(row['jam_check_in_client']),
                'jam_check_out_client': str(row['jam_check_out_client']),
                'jam_check_out_base': str(row['jam_check_out_base']),
                'jam_check_in_bank': str(row['jam_check_in_bank']),
                'jam_check_out_bank': str(row['jam_check_out_bank']),
                'nama': str(row['nama']),
                'alamat1': str(row['alamat1']),
                'alamat2': str(row['alamat2']),
                'alamat3': str(row['alamat3']),
                'no_polisi': str(row['no_polisi']),
                'sts_manifest': str(row['sts_manifest']),
                'status_order': str(row['status_order'])

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/manifest_order_kkpjpur/insert
# ============================================================================


@api_manifest_order_kkpjpur.route("/api/v1/com/manifest_order_kkpjpur/insert", methods=["POST"])
def apiManifestOrderKasKeluarPJPURInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    tanggal = ""
    due_date = ""
    jenis_order = ""
    pegawai = ""
    driver = ""
    security = ""
    nip_pegawai = ""
    sim_driver = ""
    no_kta = ""
    jenis_kendaraan = ""
    bank_approved = ""
    pjpur_approved = ""
    ref_order = ""
    ref_mnf_order = ""
    cashp_id = ""
    sts_confirmed = ""
    sts_check_in_base = ""
    sts_check_in_client = ""
    sts_check_out_client = ""
    sts_check_out_base = ""
    sts_check_in_bank = ""
    sts_check_out_bank = ""
    jam_confirmed = None
    jam_check_in_base = None
    jam_check_in_client = None
    jam_check_out_client = None
    jam_check_out_base = None
    jam_check_in_bank = None
    jam_check_out_bank = None
    nama = ""
    alamat1 = ""
    alamat2 = ""
    alamat3 = ""
    no_polisi = ""
    sts_manifest = ""
    status_order = ""

    if request.form.get('tanggal') is not None:
        tanggal = request.form.get('tanggal')
    if request.form.get('due_date') is not None:
        due_date = request.form.get('due_date')
    if request.form.get('jenis_order') is not None:
        jenis_order = request.form.get('jenis_order')
    if request.form.get('pegawai') is not None:
        pegawai = request.form.get('pegawai')
    if request.form.get('driver') is not None:
        driver = request.form.get('driver')
    if request.form.get('security') is not None:
        security = request.form.get('security')
    if request.form.get('nip_pegawai') is not None:
        nip_pegawai = request.form.get('nip_pegawai')
    if request.form.get('sim_driver') is not None:
        sim_driver = request.form.get('sim_driver')
    if request.form.get('no_kta') is not None:
        no_kta = request.form.get('no_kta')
    if request.form.get('jenis_kendaraan') is not None:
        jenis_kendaraan = request.form.get('jenis_kendaraan')
    if request.form.get('bank_approved') is not None:
        bank_approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        pjpur_approved = request.form.get('pjpur_approved')
    if request.form.get('ref_order') is not None:
        ref_order = request.form.get('ref_order')
    if request.form.get('ref_mnf_order') is not None:
        ref_mnf_order = request.form.get('ref_mnf_order')
    if request.form.get('cashp_id') is not None:
        cashp_id = request.form.get('cashp_id')
    if request.form.get('sts_confirmed') is not None:
        sts_confirmed = request.form.get('sts_confirmed')
    if request.form.get('sts_check_in_base') is not None:
        sts_check_in_base = request.form.get('sts_check_in_base')
    if request.form.get('sts_check_in_client') is not None:
        sts_check_in_client = request.form.get('sts_check_in_client')
    if request.form.get('sts_check_out_client') is not None:
        sts_check_out_client = request.form.get('sts_check_out_client')
    if request.form.get('sts_check_out_base') is not None:
        sts_check_out_base = request.form.get('sts_check_out_base')
    if request.form.get('sts_check_in_bank') is not None:
        sts_check_in_bank = request.form.get('sts_check_in_bank')
    if request.form.get('sts_check_out_bank') is not None:
        sts_check_out_bank = request.form.get('sts_check_out_bank')
    if request.form.get('jam_confirmed') is not None:
        jam_confirmed = request.form.get('jam_confirmed')
    if request.form.get('jam_check_in_base') is not None:
        jam_check_in_base = request.form.get('jam_check_in_base')
    if request.form.get('jam_check_in_client') is not None:
        jam_check_in_client = request.form.get('jam_check_in_client')
    if request.form.get('jam_check_out_client') is not None:
        jam_check_out_client = request.form.get('jam_check_out_client')
    if request.form.get('jam_check_out_base') is not None:
        jam_check_out_base = request.form.get('jam_check_out_base')
    if request.form.get('jam_check_in_bank') is not None:
        jam_check_in_bank = request.form.get('jam_check_in_bank')
    if request.form.get('jam_check_out_bank') is not None:
        jam_check_out_bank = request.form.get('jam_check_out_bank')
    if request.form.get('nama') is not None:
        nama = request.form.get('nama')
    if request.form.get('alamat1') is not None:
        alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        alamat3 = request.form.get('alamat3')
    if request.form.get('no_polisi') is not None:
        no_polisi = request.form.get('no_polisi')
    if request.form.get('sts_manifest') is not None:
        sts_manifest = request.form.get('sts_manifest')
    if request.form.get('status_order') is not None:
        status_order = request.form.get('status_order')

    params = {
        '_tanggal': tanggal,
        '_due_date': due_date,
        '_jenis_order': jenis_order,
        '_pegawai': pegawai,
        '_driver': driver,
        '_security': security,
        '_nip_pegawai': nip_pegawai,
        '_sim_driver': sim_driver,
        '_no_kta': no_kta,
        '_jenis_kendaraan': jenis_kendaraan,
        '_bank_approved': bank_approved,
        '_pjpur_approved': pjpur_approved,
        '_ref_order': ref_order,
        '_ref_mnf_order': ref_mnf_order,
        '_cashp_id': cashp_id,
        '_sts_confirmed': sts_confirmed,
        '_sts_check_in_base': sts_check_in_base,
        '_sts_check_in_client': sts_check_in_client,
        '_sts_check_out_client': sts_check_out_client,
        '_sts_check_out_base': sts_check_out_base,
        '_sts_check_in_bank': sts_check_in_bank,
        '_sts_check_out_bank': sts_check_out_bank,
        '_jam_confirmed': jam_confirmed,
        '_jam_check_in_base': jam_check_in_base,
        '_jam_check_in_client': jam_check_in_client,
        '_jam_check_out_client': jam_check_out_client,
        '_jam_check_out_base': jam_check_out_base,
        '_jam_check_in_bank': jam_check_in_bank,
        '_jam_check_out_bank': jam_check_out_bank,
        '_nama': nama,
        '_alamat1': alamat1,
        '_alamat2': alamat2,
        '_alamat3': alamat3,
        '_no_polisi': no_polisi,
        '_sts_manifest': sts_manifest,
        '_status_order': status_order
    }
    query = """insert into tbl_manifest_order_kas_keluar_pjpur (
        tanggal,
        due_date,
        jenis_order,
        pegawai,
        driver,
        security,
        nip_pegawai,
        sim_driver,
        no_kta,
        jenis_kendaraan,
        bank_approved,
        pjpur_approved,
        ref_order,
        ref_mnf_order,
        cashp_id,
        sts_confirmed,
        sts_check_in_base,
        sts_check_in_client,
        sts_check_out_client,
        sts_check_out_base,
        sts_check_in_bank,
        sts_check_out_bank,
        jam_confirmed,
        jam_check_in_base,
        jam_check_in_client,
        jam_check_out_client,
        jam_check_out_base,
        jam_check_in_bank,
        jam_check_out_bank,
        nama,
        alamat1,
        alamat2,
        alamat3,
        no_polisi,
        sts_manifest,
        status_order
        )
        values (
        %(_tanggal)s,
        %(_due_date)s,
        %(_jenis_order)s,
        %(_pegawai)s,
        %(_driver)s,
        %(_security)s,
        %(_nip_pegawai)s,
        %(_sim_driver)s,
        %(_no_kta)s,
        %(_jenis_kendaraan)s,
        %(_bank_approved)s,
        %(_pjpur_approved)s,
        %(_ref_order)s,
        %(_ref_mnf_order)s,
        %(_cashp_id)s,
        %(_sts_confirmed)s,
        %(_sts_check_in_base)s,
        %(_sts_check_in_client)s,
        %(_sts_check_out_client)s,
        %(_sts_check_out_base)s,
        %(_sts_check_in_bank)s,
        %(_sts_check_out_bank)s,
        %(_jam_confirmed)s,
        %(_jam_check_in_base)s,
        %(_jam_check_in_client)s,
        %(_jam_check_out_client)s,
        %(_jam_check_out_base)s,
        %(_jam_check_in_bank)s,
        %(_jam_check_out_bank)s,
        %(_nama)s,
        %(_alamat1)s,
        %(_alamat2)s,
        %(_alamat3)s,
        %(_no_polisi)s,
        %(_sts_manifest)s,
        %(_status_order)s
            )"""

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
# 4. /api/v1/com/manifest_order_kkpjpur/update
# ============================================================================


@api_manifest_order_kkpjpur.route("/api/v1/com/manifest_order_kkpjpur/update", methods=["POST"])
def apiManifestOrderKasKeluarPJPURUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = None
    tanggal = ""
    due_date = ""
    jenis_order = ""
    pegawai = ""
    driver = ""
    security = ""
    nip_pegawai = ""
    sim_driver = ""
    no_kta = ""
    jenis_kendaraan = ""
    bank_approved = ""
    pjpur_approved = ""
    ref_order = None
    ref_mnf_order = None
    cashp_id = ""
    sts_confirmed = ""
    sts_check_in_base = ""
    sts_check_in_client = ""
    sts_check_out_client = ""
    sts_check_out_base = ""
    sts_check_in_bank = ""
    sts_check_out_bank = ""
    jam_confirmed = ""
    jam_check_in_base = ""
    jam_check_in_client = ""
    jam_check_out_client = ""
    jam_check_out_base = ""
    jam_check_in_bank = ""
    jam_check_out_bank = ""
    nama = ""
    alamat1 = ""
    alamat2 = ""
    alamat3 = ""
    no_polisi = ""
    sts_manifest = ""
    status_order = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    if request.form.get('tanggal') is not None:
        tanggal = request.form.get('tanggal')
    if request.form.get('due_date') is not None:
        due_date = request.form.get('due_date')
    if request.form.get('jenis_order') is not None:
        jenis_order = request.form.get('jenis_order')
    if request.form.get('pegawai') is not None:
        pegawai = request.form.get('pegawai')
    if request.form.get('driver') is not None:
        driver = request.form.get('driver')
    if request.form.get('security') is not None:
        security = request.form.get('security')
    if request.form.get('nip_pegawai') is not None:
        nip_pegawai = request.form.get('nip_pegawai')
    if request.form.get('sim_driver') is not None:
        sim_driver = request.form.get('sim_driver')
    if request.form.get('no_kta') is not None:
        no_kta = request.form.get('no_kta')
    if request.form.get('jenis_kendaraan') is not None:
        jenis_kendaraan = request.form.get('jenis_kendaraan')
    if request.form.get('bank_approved') is not None:
        bank_approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        pjpur_approved = request.form.get('pjpur_approved')
    if request.form.get('ref_order') is not None:
        ref_order = request.form.get('ref_order')
    if request.form.get('ref_mnf_order') is not None:
        ref_mnf_order = request.form.get('ref_mnf_order')
    if request.form.get('cashp_id') is not None:
        cashp_id = request.form.get('cashp_id')
    if request.form.get('sts_confirmed') is not None:
        sts_confirmed = request.form.get('sts_confirmed')
    if request.form.get('sts_check_in_base') is not None:
        sts_check_in_base = request.form.get('sts_check_in_base')
    if request.form.get('sts_check_in_client') is not None:
        sts_check_in_client = request.form.get('sts_check_in_client')
    if request.form.get('sts_check_out_client') is not None:
        sts_check_out_client = request.form.get('sts_check_out_client')
    if request.form.get('sts_check_out_base') is not None:
        sts_check_out_base = request.form.get('sts_check_out_base')
    if request.form.get('sts_check_in_bank') is not None:
        sts_check_in_bank = request.form.get('sts_check_in_bank')
    if request.form.get('sts_check_out_bank') is not None:
        sts_check_out_bank = request.form.get('sts_check_out_bank')
    if request.form.get('jam_confirmed') is not None:
        jam_confirmed = request.form.get('jam_confirmed')
    if request.form.get('jam_check_in_base') is not None:
        jam_check_in_base = request.form.get('jam_check_in_base')
    if request.form.get('jam_check_in_client') is not None:
        jam_check_in_client = request.form.get('jam_check_in_client')
    if request.form.get('jam_check_out_client') is not None:
        jam_check_out_client = request.form.get('jam_check_out_client')
    if request.form.get('jam_check_out_base') is not None:
        jam_check_out_base = request.form.get('jam_check_out_base')
    if request.form.get('jam_check_in_bank') is not None:
        jam_check_in_bank = request.form.get('jam_check_in_bank')
    if request.form.get('jam_check_out_bank') is not None:
        jam_check_out_bank = request.form.get('jam_check_out_bank')
    if request.form.get('nama') is not None:
        nama = request.form.get('nama')
    if request.form.get('alamat1') is not None:
        alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        alamat3 = request.form.get('alamat3')
    if request.form.get('no_polisi') is not None:
        no_polisi = request.form.get('no_polisi')
    if request.form.get('sts_manifest') is not None:
        sts_manifest = request.form.get('sts_manifest')
    if request.form.get('status_order') is not None:
        status_order = request.form.get('status_order')

    where = ""
    params = {}
    if ref_mnf_order is not None:
        where = " where ref_mnf_order =  %(_ref_mnf_order)s"
    if id is not None:
        where = " where id =  %(_id)s"
    if ref_mnf_order and id is not None:
        where = " where ref_mnf_order =  %(_ref_mnf_order)s and id =  %(_id)s"

    params = {
        '_id': id,
        '_tanggal': tanggal,
        '_due_date': due_date,
        '_jenis_order': jenis_order,
        '_pegawai': pegawai,
        '_driver': driver,
        '_security': security,
        '_nip_pegawai': nip_pegawai,
        '_sim_driver': sim_driver,
        '_no_kta': no_kta,
        '_jenis_kendaraan': jenis_kendaraan,
        '_bank_approved': bank_approved,
        '_pjpur_approved': pjpur_approved,
        '_ref_order': ref_order,
        '_ref_mnf_order': ref_mnf_order,
        '_cashp_id': cashp_id,
        '_sts_confirmed': sts_confirmed,
        '_sts_check_in_base': sts_check_in_base,
        '_sts_check_in_client': sts_check_in_client,
        '_sts_check_out_client': sts_check_out_client,
        '_sts_check_out_base': sts_check_out_base,
        '_sts_check_in_bank': sts_check_in_bank,
        '_sts_check_out_bank': sts_check_out_bank,
        '_jam_confirmed': jam_confirmed,
        '_jam_check_in_base': jam_check_in_base,
        '_jam_check_in_client': jam_check_in_client,
        '_jam_check_out_client': jam_check_out_client,
        '_jam_check_out_base': jam_check_out_base,
        '_jam_check_in_bank': jam_check_in_bank,
        '_jam_check_out_bank': jam_check_out_bank,
        '_nama': nama,
        '_alamat1': alamat1,
        '_alamat2': alamat2,
        '_alamat3': alamat3,
        '_no_polisi': no_polisi,
        '_sts_manifest': sts_manifest,
        '_status_order': status_order
    }
    where = ""
    query = """update tbl_manifest_order_kas_keluar_pjpur set
        tanggal=%(_tanggal)s,
        due_date=%(_due_date)s,
        jenis_order=%(_jenis_order)s,
        pegawai=%(_pegawai)s,
        driver=%(_driver)s,
        security=%(_security)s,
        nip_pegawai=%(_nip_pegawai)s,
        sim_driver=%(_sim_driver)s,
        no_kta=%(_no_kta)s,
        jenis_kendaraan=%(_jenis_kendaraan)s,
        bank_approved=%(_bank_approved)s,
        pjpur_approved=%(_pjpur_approved)s,
        ref_order=%(_ref_order)s,
        ref_mnf_order=%(_ref_mnf_order)s,
        cashp_id=%(_cashp_id)s,
        sts_confirmed=%(_sts_confirmed)s,
        sts_check_in_base=%(_sts_check_in_base)s,
        sts_check_in_client=%(_sts_check_in_client)s,
        sts_check_out_client_%(_sts_check_out_client)s,
        sts_check_out_base_%(_sts_check_out_base)s,
        sts_check_in_bank=%(_sts_check_in_bank)s,
        sts_check_out_bank=%(_sts_check_out_bank)s,
        jam_confirmed=%(_jam_confirmed)s,
        jam_check_in_base=%(_jam_check_in_base)s,
        jam_check_in_client=%(_jam_check_in_client)s,
        jam_check_out_client=%(_jam_check_out_client)s,
        jam_check_out_base=%(_jam_check_out_base)s,
        jam_check_in_bank=%(_jam_check_in_bank)s,
        jam_check_out_bank=%(_jam_check_out_bank)s,
        nama=%(_nama)s,
        alamat1=%(_alamat1)s,
        alamat2=%(_alamat2)s,
        alamat3=%(_alamat3)s,
        no_polisi=%(_no_polisi)s,
        sts_manifest=%(_sts_manifest)s,
        status_order=%(_status_order)s
        
        """+where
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
# 5. /api/v1/com/manifest_order_kkpjpur/delete
# ============================================================================


@api_manifest_order_kkpjpur.route("/api/v1/com/manifest_order_kkpjpur/delete", methods=["POST"])
def apiManifestOrderKasKeluarPJPURDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Ref_Mnf_Order = None
    Ref_Order = None
    if request.form.get('ref_mnf_order') is not None:
        Ref_Mnf_Order = request.form.get('ref_mnf_order')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    where = ""
    params = {}
    if Ref_Mnf_Order is not None:
        where = " where Ref_Mnf_Order =  %(_Ref_Mnf_Order)s"
        params = {
            '_Ref_Mnf_Order': Ref_Mnf_Order,
        }
    if Ref_Order is not None:
        where = " where Ref_Order =  %(_Ref_Order)s"
        params = {
            '_Ref_Order': Ref_Order,
        }
    if Ref_Mnf_Order and Ref_Order is not None:
        where = " where Ref_Mnf_Order =  %(_Ref_Mnf_Order)s AND Ref_Order =  %(_Ref_Order)s"
        params = {
            '_Ref_Mnf_Order': Ref_Mnf_Order,
            '_Ref_Order': Ref_Order
        }
    query = """
        Delete FROM tbl_manifest_order_kas_keluar_pjpur 
    """+where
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
# 6. /api/v1/com/manifest_order_kkpjpur/statu
# ============================================================================


@api_manifest_order_kkpjpur.route("/api/v1/com/manifest_order_kkpjpur/status", methods=["POST"])
def apiManifestOrderKasKeluarPJPURDone():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Ref_Mnf_Order = None
    Ref_Order = None
    Sts_Manifest = None
    if request.form.get('ref_mnf_order') is not None:
        Ref_Mnf_Order = request.form.get('ref_mnf_order')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('sts_manifest') is not None:
        Sts_Manifest = request.form.get('sts_manifest')
    where = ""
    params = {}
    if Ref_Mnf_Order is not None:
        where = " where Ref_Mnf_Order =  %(_Ref_Mnf_Order)s"
        params = {
            '_Ref_Mnf_Order': Ref_Mnf_Order,
            '_Sts_Manifest': Sts_Manifest
        }
    if Ref_Order is not None:
        where = " where Ref_Order =  %(_Ref_Order)s"
        params = {
            '_Ref_Order': Ref_Order,
            '_Sts_Manifest': Sts_Manifest
        }
    if Ref_Mnf_Order and Ref_Order is not None:
        where = " where Ref_Mnf_Order =  %(_Ref_Mnf_Order)s AND Ref_Order =  %(_Ref_Order)s"
        params = {
            '_Ref_Mnf_Order': Ref_Mnf_Order,
            '_Ref_Order': Ref_Order,
            '_Sts_Manifest': Sts_Manifest
        }
    query = """
        UPDATE tbl_manifest_order_kas_keluar_pjpur SET
        Sts_Manifest=%(_Sts_Manifest)s
    """+where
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
