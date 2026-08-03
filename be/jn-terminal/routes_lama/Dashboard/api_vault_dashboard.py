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
from model.model_dashboard import *
from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_vault_dashboard = Blueprint(
    'vault_dashboard', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/kas_keluar_retail/list
# ============================================================================


@api_vault_dashboard.route("/api/v1/com/kas_keluar_retail/list", methods=["GET"])
def apiKasKeluarRetail():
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

    query = getKasKeluarRetail(where, group)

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


@api_vault_dashboard.route("/api/v1/com/vault_selisih/list", methods=["GET"])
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

    query = getVaultSelisih(where, group)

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


@api_vault_dashboard.route("/api/v1/com/vault_retail/list", methods=["GET"])
def apiVaultRetail():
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

    query = getVaultRetail(where, group)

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

@api_vault_dashboard.route("/api/v1/com/vault_retail_unsorted/list", methods=["GET"])
def apiVaultRetailUnsorted():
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

    query = getVaultRetailUnsorted(where, group)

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

@api_vault_dashboard.route("/api/v1/com/vault_retail_sorted/list", methods=["GET"])
def apiVaultRetailSorted():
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

    query = getVaultRetailSorted(where, group)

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


@api_vault_dashboard.route("/api/v1/com/kas_masuk_retail/list", methods=["GET"])
def apiKasMasukRetail():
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

    query = getKasMasuk(where, group)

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

@api_vault_dashboard.route("/api/v1/com/sortasi_retail/list", methods=["GET"])
def apiSortasiRetail():
    Cust_ID = None
    Dept1_ID = None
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

@api_vault_dashboard.route("/api/v1/com/pindah_vault_retail/list", methods=["GET"])
def apiPindahVaultRetail():
    Cust_ID = None
    Dept1_ID = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')

    where = ""
    params = {}
    if Cust_ID is not None:
        where = " WHERE BANK = %(_Cust_ID)s AND VAULTID2 LIKE '%-07'"
        params = {
            '_Cust_ID': Cust_ID
        }
        group = " GROUP BY BANK"
    if Dept1_ID is not None:
        where = " WHERE DEPO = %(_Dept1_ID)s AND VAULTID2 LIKE '%-07''"
        params = {
            '_Dept1_ID': Dept1_ID
        }
        group = " GROUP BY DEPO"
    if Cust_ID is not None and Dept1_ID is not None:
        where = " WHERE BANK = %(_Cust_ID)s and DEPO = %(_Dept1_ID)s AND VAULTID2 LIKE '%-07'"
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




@api_vault_dashboard.route("/api/v1/com/dashboardData", methods=["GET"])
def apiGetDashboardData():
    Cust_ID = None
    Dept1_ID = None
    depot_id = None
    posisi = None
    if request.args.get('cust_id') is not None:
        Cust_ID = request.args.get('cust_id')
    if request.args.get('dept1_id') is not None:
        Dept1_ID = request.args.get('dept1_id')
    if request.args.get('depot_id') is not None:
        depot_id = request.args.get('depot_id')
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')

    where = ""
    params = {
        '_Jenis_Order': 'CASH PICKUP'
    }
    
    dep = depot_id
    pos = posisi
    
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)

    # Counting cash pickup
    # tbl_manifest_order_cpu
    
    query = getDashboardPengisianATM(where, dep, pos)
    mycursor.execute(query, params)
    pengisianATMResult = mycursor.fetchone()

    query = getDashboardAlokasiUangTunai(where, dep, pos)
    mycursor.execute(query, params)
    alokasiUangTunaiResult = mycursor.fetchone()

    query = getDashboardKasKeluar(where, dep, pos)
    mycursor.execute(query, params)
    kasKeluarResult = mycursor.fetchone()
    
    query = getDashboardPengisianCRM(where, dep, pos)
    mycursor.execute(query, params)
    pengisianCRMResult = mycursor.fetchone()
    

    mydb.close()
    
    # print(mycursor._executed)
    pengisian_atm = {
                'order_pengisian_atm':pengisianATMResult['order_pengisian_atm'],
                'persetujuan_bank':pengisianATMResult['persetujuan_bank'],
                'terima_order':pengisianATMResult['terima_order'],
                'manifest':pengisianATMResult['manifest'],
                'check_out_base':pengisianATMResult['check_out_base'],
                'check_in_atm':pengisianATMResult['check_in_atm'],
                'check_out_atm':pengisianATMResult['check_out_atm'],
                'in_transit':pengisianATMResult['in_transit'],
                'check_in_base':pengisianATMResult['check_in_base'],
                }

    alokasi_uang_tunai = {
                'terima_order':alokasiUangTunaiResult['terima_order'],
                'manifest':alokasiUangTunaiResult['manifest'],
                'check_out_base':alokasiUangTunaiResult['check_out_base'],
                'check_in_bank':alokasiUangTunaiResult['check_in_bank'],
                'check_out_bank':alokasiUangTunaiResult['check_out_bank'],
                'in_transit':alokasiUangTunaiResult['in_transit'],
                'check_in_base':alokasiUangTunaiResult['check_in_base'],
    }
    
    kas_keluar = {
                'terima_order':kasKeluarResult['terima_order'],
                'manifest':kasKeluarResult['manifest'],
                'check_out_base':kasKeluarResult['check_out_base'],
                'check_in_bank':kasKeluarResult['check_in_bank'],
                'check_out_bank':kasKeluarResult['check_out_bank'],
                'in_transit':kasKeluarResult['in_transit'],
                'check_in_base':kasKeluarResult['check_in_base'],
    }
    pengisian_crm = {
                'order_pengisian_crm':pengisianCRMResult['order_pengisian_crm'],
                'persetujuan_bank_crm':pengisianCRMResult['persetujuan_bank_crm'],
                'terima_order_crm':pengisianCRMResult['terima_order_crm'],
                'manifest_crm':pengisianCRMResult['manifest_crm'],
                'check_out_base_crm':pengisianCRMResult['check_out_base_crm'],
                'check_in_crm':pengisianCRMResult['check_in_crm'],
                'check_out_crm':pengisianCRMResult['check_out_crm'],
                'in_transit_crm':pengisianCRMResult['in_transit_crm'],
                'check_in_base_crm':pengisianCRMResult['check_in_base_crm'],
                }


    # if rc == 0:
    #     stat = 'failed'
    #     item_data = []
    # else:
    stat = 'success'
    item_data = [
        {'pengisian_atm':pengisian_atm},
        {'alokasi_uang_tunai':alokasi_uang_tunai},
        {'kas_keluar':kas_keluar},
        {'pengisian_crm':pengisian_crm}
        ]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

@api_vault_dashboard.route("/api/v1/com/dashboardData/detail", methods=["GET"])
def apiGetDashboardDataDetail():
    where = ""
    status_order = None
    type_order = None
    sts_terima = ""
    status = ""
    depot_id = ""
    posisi = ""
    
    if request.args.get('status_order') is not None:
        status_order = request.args.get('status_order')
        
    if request.args.get('type_order') is not None:
        type_order = request.args.get('type_order')
        
    if request.args.get('depot_id') is not None:
        depot_id = request.args.get('depot_id')

    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')
    
    params = {
        'status_order' : status_order,
        'type_order' : type_order,
        'depot_id' : depot_id,
        'posisi' : posisi
    }

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)

    # Counting cash pickup
    # tbl_manifest_order_cpu
    #PENGISIAN ATM
    if type_order == 'PENGISIAN_ATM':
        if status_order == 'ORDERED' :
            if posisi == 'PJPUR':
                params['posisi'] = 'PJPUR'
                where += " AND moa.status = '1' AND lg.depot_atm = %(depot_id)s AND lg.posisi = %(posisi)s"
            else:
                params['posisi'] = 'PJPUR'
                where += " AND moa.status = '1'" 
            query = getDashbordPengisianATMDetailManifest(where)
            mycursor.execute(query, params)
            myresult = mycursor.fetchall()
            
        elif status_order == 'APPROVED' :
            if posisi == 'PJPUR':
                params['posisi'] = 'PJPUR'
                where += " AND  moa.status IN ('2','3') AND lg.depot_atm = %(depot_id)s AND lg.posisi = %(posisi)s  AND moa.status_isi = '0'"
            else:
                params['posisi'] = 'PJPUR'
                where += "AND moa.status IN ('2','3') AND moa.status_isi = '0' "
            query = getDashbordPengisianATMDetailManifest(where)
            mycursor.execute(query, params)
            print(mycursor._executed)
            myresult = mycursor.fetchall()
            
        elif status_order == 'APPROVED2' or status_order == 'RECEIVED' :
            if status_order == 'APPROVED2':
                print('APPROVED ----------------------') 
                params['status_order'] = 'APPROVED'
                where += "AND moa.status_order = 'APPROVED' AND moa.status_isi = '1' "
            
            elif status_order == 'RECEIVED':
                print('CONFIRMED ----------------------') 
                params['status_order'] = 'CONFIRMED'
                where += "AND (moa.status = '4' OR moa.status = '5') AND moa.status_isi = '1' AND (manoa.Sts_Manifest IS NULL or manoa.sts_manifest = 'OPEN') "
            
            if posisi == 'PJPUR': 
                params['posisi'] = 'PJPUR'
                where += " AND moa.depot_id = %(depot_id)s"
            
            
            #else:
            #    params['posisi'] = 'PJPUR'
            #    where += "AND moa.status = '2' AND moa.status_isi = '1'  AND moa.depot_id = %(depot_id)s "
              
            query = getDashbordPengisianATMDetailManifest(where)
            mycursor.execute(query, params)
            print(mycursor._executed)
            myresult = mycursor.fetchall()
            
        else:
            if posisi == 'PJPUR':
                print('PJPUR ----------------------')
                where += "AND manoa.sts_manifest = %(status_order)s AND moa.depot_id = %(depot_id)s"
            else: 
                print('NON PJPUR ----------------------')
                where += "AND manoa.sts_manifest = %(status_order)s "
                
            query = getDashbordPengisianATMDetailManifest(where)
            mycursor.execute(query, params)
            myresult = mycursor.fetchall()
            
    #PENGISIAN CRM
    elif type_order == 'PENGISIAN_CRM':
        if status_order == 'ORDERED' :
            if posisi == 'PJPUR':
                params['posisi'] = 'PJPUR'
                where += " AND moa.status = '1' AND lg.depot_atm = %(depot_id)s AND lg.posisi = %(posisi)s"
            else:
                params['posisi'] = 'PJPUR'
                where += " AND moa.status = '1'" 
            query = getDashbordPengisianCRMDetailManifest(where)
            mycursor.execute(query, params)
            myresult = mycursor.fetchall()
            
        elif status_order == 'APPROVED' :
            if posisi == 'PJPUR':
                params['posisi'] = 'PJPUR'
                where += " AND  moa.status IN ('2','3') AND lg.depot_atm = %(depot_id)s AND lg.posisi = %(posisi)s  AND moa.status_isi = '0'"
            else:
                params['posisi'] = 'PJPUR'
                where += "AND moa.status IN ('2','3') AND moa.status_isi = '0' "
            query = getDashbordPengisianCRMDetailManifest(where)
            mycursor.execute(query, params)
            print(mycursor._executed)
            myresult = mycursor.fetchall()
            
        elif status_order == 'APPROVED2' or status_order == 'RECEIVED' :
            if status_order == 'APPROVED2':
                print('APPROVED ----------------------') 
                params['status_order'] = 'APPROVED'
                where += "AND moa.status_order = 'APPROVED' AND moa.status_isi = '1' "
            
            elif status_order == 'RECEIVED':
                print('CONFIRMED ----------------------') 
                params['status_order'] = 'CONFIRMED'
                where += "AND (moa.status = '4' OR moa.status = '5') AND moa.status_isi = '1' AND (manoa.Sts_Manifest IS NULL or manoa.sts_manifest = 'OPEN') "
            
            if posisi == 'PJPUR': 
                params['posisi'] = 'PJPUR'
                where += " AND moa.depot_id = %(depot_id)s"
            
            
            #else:
            #    params['posisi'] = 'PJPUR'
            #    where += "AND moa.status = '2' AND moa.status_isi = '1'  AND moa.depot_id = %(depot_id)s "
              
            query = getDashbordPengisianCRMDetailManifest(where)
            mycursor.execute(query, params)
            print(mycursor._executed)
            myresult = mycursor.fetchall()
            
        else:
            if posisi == 'PJPUR':
                print('PJPUR ----------------------')
                where += "AND manoa.sts_manifest = %(status_order)s AND moa.depot_id = %(depot_id)s"
            else: 
                print('NON PJPUR ----------------------')
                where += "AND manoa.sts_manifest = %(status_order)s "
                
            query = getDashbordPengisianCRMDetailManifest(where)
            mycursor.execute(query, params)
            myresult = mycursor.fetchall()        
    # ALOKASI UANG TUNAI        
    elif type_order == 'ALOKASI_UANG_TUNAI':
        if status_order == 'TERIMA_ORDER' or status_order == 'MANIFEST':
            if status_order == 'TERIMA_ORDER':
            #    sts_terima = 1
                where += "AND gaa.Sts_Terima = '1'"
            elif status_order == 'MANIFEST':
            #    sts_terima = 4
            #    sts_terima in ('4','5')
            #params['sts_terima'] = sts_terima
                where += "AND gaa.Sts_Terima in ('4','5') AND (tmoa.Sts_Manifest is null OR tmoa.Sts_Manifest = 'OPEN') "
            
            if posisi == 'PJPUR':
                params['posisi'] = 'PJPUR'
                where += " AND gaa.FS_DEPOT_ID = %(depot_id)s "
            #else:
            #    params['posisi'] = 'PJPUR'
            #    where += "AND gaa.Sts_Terima = %(sts_terima)s"
            query = getDashbordAlokasiAtmDetail(where)
            mycursor.execute(query, params)
            myresult = mycursor.fetchall()
            
        else:
            if posisi == 'PJPUR':
                params['posisi'] = 'PJPUR'
                where += " AND moa.sts_manifest = %(status_order)s AND gaa.FS_DEPOT_ID = %(depot_id)s "
            else:
                params['posisi'] = 'PJPUR'
                where += "AND moa.sts_manifest = %(status_order)s"
            query = getDashbordAlokasiAtmDetailManifest(where)
            mycursor.execute(query, params)
            print(mycursor._executed)
            myresult = mycursor.fetchall()

    #KAS KELUAR        
    else:
        if status_order == 'TERIMA_ORDER' or status_order == 'MANIFEST':
            if status_order == 'TERIMA_ORDER':
                sts_kas = 2
                params['sts_kas'] = sts_kas 
                where += "AND kka.Sts_Kas = 2 "
            else:
                sts_kas = 4
            #    sts_kas in ('4','5')
                params['sts_kas'] = sts_kas 
                where += "AND kka.Sts_Kas IN ('4','5') AND (mokkp.Sts_Manifest is null OR mokkp.Sts_Manifest = 'OPEN') "
            
            
            if posisi == 'PJPUR':
                params['posisi'] = 'PJPUR'
                where += " AND kka.PJPUR = %(depot_id)s "
            #else:
            #    params['posisi'] = 'PJPUR'
            #    where += "AND kka.Sts_Kas = %(sts_kas)s"
            query = getDashbordKasKeluarDetail(where)
            mycursor.execute(query, params)
            myresult = mycursor.fetchall()
        else:
            if posisi == 'PJPUR':
                params['posisi'] = 'PJPUR'
                where += " AND mokkp.sts_manifest = %(status_order)s AND kka.PJPUR = %(depot_id)s "
            else:
                params['posisi'] = 'PJPUR'
                where += "AND mokkp.sts_manifest = %(status_order)s "
            query = getDashbordKasKeluarManifest(where)
            mycursor.execute(query, params)
            print(mycursor._executed)
            myresult = mycursor.fetchall()
    
    
    
    # counting Cash delivery 
    # params["_Jenis_Order"]='CASH DELIVERY'

    

    mydb.close()
    
    print(mycursor._executed)

    # if rc == 0:
    #     stat = 'failed'
    #     item_data = []
    # else:
    stat = 'success'
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)
    return (item_json)
