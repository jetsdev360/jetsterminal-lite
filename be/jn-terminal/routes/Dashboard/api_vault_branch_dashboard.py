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
from model.model_dashboard_branch import *
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_vault_branch_dashboard = Blueprint(
    'vault_branch_dashboard', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/vault_branch/list
# ============================================================================

@api_vault_branch_dashboard.route("/api/v1/com/vault_branch/list", methods=["GET"])
def apiVaultBranch():
    Cust_ID = None
    Dept1_ID = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')
    where = ""
    params = {}
    if Cust_ID is not None:
        where = " WHERE bank = %(_Cust_ID)s"
        params = {
            '_Cust_ID': Cust_ID
        }
        group = " GROUP BY bank"
    if Dept1_ID is not None:
        where = " WHERE pjpur = %(_Dept1_ID)s"
        params = {
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY pjpur"
    if Cust_ID is not None and Dept1_ID is not None:
        where = " WHERE bank = %(_Cust_ID)s and pjpur = %(_Dept1_ID)s"
        params = {
            '_Cust_ID': Cust_ID,
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY bank, pjpur"
    print("where: "+where)

    query = getVaultBranch(where, group)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    print(mycursor._executed)
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'bank': row['bank'],
                'pjpur': row['pjpur'],
                'total_amount': str(row['total_amount']),
                'total_trx': row['total_trx'],
                'total_pcs': row['total_pcs'],
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
@api_vault_branch_dashboard.route("/api/v1/com/vault_branch_unsorted/list", methods=["GET"])
def apiVaultBranchUnsorted():
    Cust_ID = None
    Dept1_ID = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')
    where = ""
    params = {}
    if Cust_ID is not None:
        where = " WHERE bank = %(_Cust_ID)s"
        params = {
            '_Cust_ID': Cust_ID
        }
        group = " GROUP BY bank"
    if Dept1_ID is not None:
        where = " WHERE pjpur = %(_Dept1_ID)s"
        params = {
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY pjpur"
    if Cust_ID is not None and Dept1_ID is not None:
        where = " WHERE bank = %(_Cust_ID)s and pjpur = %(_Dept1_ID)s"
        params = {
            '_Cust_ID': Cust_ID,
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY bank, pjpur"
    print("where: "+where)

    query = getVaultBranchUnsorted(where, group)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    print(mycursor._executed)
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'bank': row['bank'],
                'pjpur': row['pjpur'],
                'total_amount': str(row['total_amount']),
                'total_trx': row['total_trx'],
                'total_pcs': row['total_pcs'],
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
@api_vault_branch_dashboard.route("/api/v1/com/vault_branch_sorted/list", methods=["GET"])
def apiVaultBranchSorted():
    Cust_ID = None
    Dept1_ID = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')
    where = ""
    params = {}
    if Cust_ID is not None:
        where = " WHERE bank = %(_Cust_ID)s"
        params = {
            '_Cust_ID': Cust_ID
        }
        group = " GROUP BY bank"
    if Dept1_ID is not None:
        where = " WHERE pjpur = %(_Dept1_ID)s"
        params = {
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY pjpur"
    if Cust_ID is not None and Dept1_ID is not None:
        where = " WHERE bank = %(_Cust_ID)s and pjpur = %(_Dept1_ID)s"
        params = {
            '_Cust_ID': Cust_ID,
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY bank, pjpur"
    print("where: "+where)

    query = getVaultBranchSorted(where, group)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    print(mycursor._executed)
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'bank': row['bank'],
                'pjpur': row['pjpur'],
                'total_amount': str(row['total_amount']),
                'total_trx': row['total_trx'],
                'total_pcs': row['total_pcs'],
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

@api_vault_branch_dashboard.route("/api/v1/com/kas_keluar_branch/list", methods=["GET"])
def apiKasKeluarddBranch():
    Cust_ID = None
    Dept1_ID = None
    funding_source = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')
    if request.args.get('funding_source') is not None:
        funding_source = request.args.get('funding_source')
    where = ""
    params = {}
    if Cust_ID is not None:
        where = " WHERE Bank = %(_Cust_ID)s"
        params = {
            '_Cust_ID': Cust_ID
        }
        group = " GROUP BY Bank"
    if Dept1_ID is not None:
        where = " WHERE PJPUR = %(_Dept1_ID)s"
        params = {
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY PJPUR"
    if Cust_ID is not None and Dept1_ID is not None:
        where = " WHERE Bank = %(_Cust_ID)s and PJPUR = %(_Dept1_ID)s"
        params = {
            '_Cust_ID': Cust_ID,
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY Bank, PJPUR"
    if funding_source is not None:
        params['_funding_source'] = funding_source
        where += " AND funding_source = %(_funding_source)s"

    print("where: "+where)

    query = getKasKeluarBranch(where, group)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    print(mycursor._executed)
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'Bank': row['Bank'],
                'pjpur': row['PJPUR'],
                'total_amount': str(row['total_amount']),
                'total_trx': row['total_trx'],
                'total_lembar': row['total_lembar'],
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

@api_vault_branch_dashboard.route("/api/v1/com/vault_selisih_branch/list", methods=["GET"])
def apiVaultSelisih():
    Cust_ID = None
    Dept1_ID = None
    selisih = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')
    if request.args.get('selisih') is not None:
        selisih = request.args.get('selisih')
    where = ""
    params = {}
    if Cust_ID is not None:
        where = " WHERE Cust_ID = %(_Cust_ID)s"
        params = {
            '_Cust_ID': Cust_ID
        }
        group = " GROUP BY Cust_ID"
    if Dept1_ID is not None:
        where = " WHERE Dept1_ID = %(_Dept1_ID)s"
        params = {
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY Dept1_ID"
    if Cust_ID is not None and Dept1_ID is not None:
        where = " WHERE Cust_ID = %(_Cust_ID)s and Dept1_ID = %(_Dept1_ID)s"
        params = {
            '_Cust_ID': Cust_ID,
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY Cust_ID, Dept1_ID"
    if selisih is not None:
        params['_selisih'] = selisih
        where += " AND selisih = %(_selisih)s"

    print("where: "+where)

    query = getVaultSelisihBranch(where, group)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    print(mycursor._executed)
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'Cust_ID': row['Cust_ID'],
                'Dept1_ID': row['Dept1_ID'],
                'total_amount': str(row['total_amount']),
                'total_trx': row['total_trx'],
                'total_pcs': row['total_pcs'],
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

@api_vault_branch_dashboard.route("/api/v1/com/kas_masuk_branch/list", methods=["GET"])
def apiKasMasukddBranch():
    Cust_ID = None
    Dept1_ID = None
    funding_source = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')
    if request.args.get('funding_source') is not None:
        funding_source = request.args.get('funding_source')
    where = ""
    params = {}
    #WHERE mb.Singkatan = "BNI" AND gc.FS_DEPOT_ID = "SSI_JKT2_BNI" GROUP BY mb.Singkatan, gc.FS_DEPOT_ID
    if Cust_ID is not None:
        where = " WHERE mb.Singkatan = %(_Cust_ID)s"
        params = {
            '_Cust_ID': Cust_ID
        }
        group = " GROUP BY mb.Singkatan"
    if Dept1_ID is not None:
        where = " WHERE gc.FS_DEPOT_ID = %(_Dept1_ID)s"
        params = {
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY gc.FS_DEPOT_ID"
    if Cust_ID is not None and Dept1_ID is not None:
        where = " WHERE mb.Singkatan = %(_Cust_ID)s and gc.FS_DEPOT_ID = %(_Dept1_ID)s"
        params = {
            '_Cust_ID': Cust_ID,
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY mb.Singkatan, gc.FS_DEPOT_ID"
    if funding_source is not None:
        params['_funding_source'] = funding_source
        where += " AND funding_source = %(_funding_source)s"

    print("where: "+where)
    query = getKasMasukBranch(where, group)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    print(mycursor._executed)
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'bank': row['Bank'],
                'pjpur': row['depot_id'],
                'total_amount': str(row['total_amount']),
                'total_trx': row['total_trx'],
                'total_lembar': str(row['total_lembar']),
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

@api_vault_branch_dashboard.route("/api/v1/com/sortasi_branch/list", methods=["GET"])
def apiSortasiBranch():
    Cust_ID = None
    Dept1_ID = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')
    where = ""
    params = {}
    if Cust_ID is not None:
        where = " WHERE Cust_ID = %(_Cust_ID)s"
        params = {
            '_Cust_ID': Cust_ID
        }
        group = " GROUP BY Cust_ID"
    if Dept1_ID is not None:
        where = " WHERE DEPT1_ID = %(_Dept1_ID)s"
        params = {
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY Dept1_ID"
    if Cust_ID is not None and Dept1_ID is not None:
        where = " WHERE Cust_ID = %(_Cust_ID)s and DEPT1_ID = %(_Dept1_ID)s"
        params = {
            '_Cust_ID': Cust_ID,
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY Cust_ID, DEPT1_ID"

    print("where: "+where)

    query = getSortasi(where, group)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    print(mycursor._executed)
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'Cust_ID': row['Cust_Id'],
                'pjpur': row['pjpur'],
                'total_amount': str(row['total_amount']),
                'total_trx': row['total_trx'],
                'total_pcs': row['total_pcs'],
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

@api_vault_branch_dashboard.route("/api/v1/com/pindah_vault_branch/list", methods=["GET"])
def apiPindahVaultBranch():
    Cust_ID = None
    Dept1_ID = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')

    where = ""
    params = {}
    if Cust_ID is not None:
        where = " WHERE BANK = %(_Cust_ID)s AND VAULTID2 LIKE '%-02'"
        params = {
            '_Cust_ID': Cust_ID
        }
        group = " GROUP BY BANK"
    if Dept1_ID is not None:
        where = " WHERE DEPO = %(_Dept1_ID)s AND VAULTID2 LIKE '%-02''"
        params = {
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY DEPO"
    if Cust_ID is not None and Dept1_ID is not None:
        where = " WHERE BANK = %(_Cust_ID)s and DEPO = %(_Dept1_ID)s AND VAULTID2 LIKE '%-02'"
        params = {
            '_Cust_ID': Cust_ID,
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY BANK, DEPO"

    print("where: "+where)

    query = getPindahVault(where, group)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    print(mycursor._executed)
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'Cust_ID': row['Cust_Id'],
                'pjpur': row['pjpur'],
                'total_amount': str(row['total_amount']),
                'total_trx': row['total_trx'],
                'total_pcs': row['total_lembar'],
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)