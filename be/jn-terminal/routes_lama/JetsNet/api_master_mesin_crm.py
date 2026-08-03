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
api_master_mesin_crm = Blueprint(
    'master_mesin_crm', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/master_mesin_crm/list
# ============================================================================


@api_master_mesin_crm.route("/api/v1/com/master_mesin_crm/list", methods=["GET"])
def apiMasterMesinCrmList():

    query = getMasterMesinCrm()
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
                'cashpoint_id': row['Cashpoint_id'],
                'bank': row['Bank'],
                'merk': row['Merk'],
                'jenis': row['Jenis'],
                'denom1': row['Denom1'],
                'denom2': row['Denom2'],
                'denom3': row['Denom3'],
                'denom4': row['Denom4'],
                'denom5': row['Denom5'],
                'lembar1': row['Lembar1'],
                'lembar2': row['Lembar2'],
                'lembar3': row['Lembar3'],
                'lembar4': row['Lembar4'],
                'lembar5': row['Lembar5'],
                'nominal1': row['Nominal1'],
                'nominal2': row['Nominal2'],
                'nominal3': row['Nominal3'],
                'nominal4': row['Nominal4'],
                'nominal5': row['Nominal5'],
                'depot_id': row['Depot_Id'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/master_mesin_crm/detail
# ============================================================================


@api_master_mesin_crm.route("/api/v1/com/master_mesin_crm/detail", methods=["POST"])
def apiMasterMesinCrmDetails():
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    params = {
        '_Cashpoint_id': Cashpoint_id,
    }
    where = " where Cashpoint_id =  %(_Cashpoint_id)s"
    query = getMasterMesinCrm(where)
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
                'cashpoint_id': row['Cashpoint_id'],
                'bank': row['Bank'],
                'merk': row['Merk'],
                'jenis': row['Jenis'],
                'denom1': row['Denom1'],
                'denom2': row['Denom2'],
                'denom3': row['Denom3'],
                'denom4': row['Denom4'],
                'denom5': row['Denom5'],
                'lembar1': row['Lembar1'],
                'lembar2': row['Lembar2'],
                'lembar3': row['Lembar3'],
                'lembar4': row['Lembar4'],
                'lembar5': row['Lembar5'],
                'nominal1': row['Nominal1'],
                'nominal2': row['Nominal2'],
                'nominal3': row['Nominal3'],
                'nominal4': row['Nominal4'],
                'nominal5': row['Nominal5'],
                'depot_id': row['Depot_Id'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos']
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/master_mesin_crm/insert
# ============================================================================


@api_master_mesin_crm.route("/api/v1/com/master_mesin_crm/insert", methods=["POST"])
def apiMasterMesinCrmInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    Bank = ""
    Merk = ""
    Jenis = ""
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
    Depot_Id = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
   

    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    if request.form.get('bank') is not None:
        Bank = request.form.get('bank')
    if request.form.get('merk') is not None:
        Merk = request.form.get('merk')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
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
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    
   

    params = {
        '_Cashpoint_id':	Cashpoint_id,
        '_Bank':	Bank,
        '_Merk':	Merk,
        '_Jenis':	Jenis,
        '_Denom1':	Denom1,
        '_Denom2':	Denom2,
        '_Denom3':	Denom3,
        '_Denom4':	Denom4,
        '_Lembar1':	Lembar1,
        '_Lembar2':	Lembar2,
        '_Lembar3':	Lembar3,
        '_Lembar4':	Lembar4,
        '_Nominal1':	Nominal1,
        '_Nominal2':	Nominal2,
        '_Nominal3':	Nominal3,
        '_Nominal4':	Nominal4,
        '_Alamat1':	Alamat1,
        '_Alamat2':	Alamat2,
        '_Alamat3':	Alamat3,
        '_Depot_Id':	Depot_Id,
        '_Kode_Pos': Kode_Pos,
        
    }
    query = """insert into tbl_master_mesin_crm (
        Cashpoint_id,
        Bank,
        Merk,
        Jenis,
        Denom1,
        Denom2,
        Denom3,
        Denom4,
        Lembar1,
        Lembar2,
        Lembar3,
        Lembar4,
        Nominal1,
        Nominal2,
        Nominal3,
        Nominal4,
        Alamat1,
        Alamat2,
        Alamat3,
        Depot_Id,
        Kode_Pos
        
        )
        values (
        %(_Cashpoint_id)s,
        %(_Bank)s,
        %(_Merk)s,
        %(_Jenis)s,
        %(_Denom1)s,
        %(_Denom2)s,
        %(_Denom3)s,
        %(_Denom4)s,
        %(_Lembar1)s,
        %(_Lembar2)s,
        %(_Lembar3)s,
        %(_Lembar4)s,
        %(_Nominal1)s,
        %(_Nominal2)s,
        %(_Nominal3)s,
        %(_Nominal4)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_Depot_Id)s,
        %(_Kode_Pos)s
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
# 4. /api/v1/com/master_mesin_crm/update
# ============================================================================


@api_master_mesin_crm.route("/api/v1/com/master_mesin_crm/update", methods=["POST"])
def apiMasterMesinCrmUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    Bank = ""
    Merk = ""
    Jenis = ""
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
    Depot_Id = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""

    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    if request.form.get('bank') is not None:
        Bank = request.form.get('bank')
    if request.form.get('merk') is not None:
        Merk = request.form.get('merk')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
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
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')

    params = {
          '_Cashpoint_id':	Cashpoint_id,
        '_Bank':	Bank,
        '_Merk':	Merk,
        '_Jenis':	Jenis,
        '_Denom1':	Denom1,
        '_Denom2':	Denom2,
        '_Denom3':	Denom3,
        '_Denom4':	Denom4,
        '_Lembar1':	Lembar1,
        '_Lembar2':	Lembar2,
        '_Lembar3':	Lembar3,
        '_Lembar4':	Lembar4,
        '_Nominal1':	Nominal1,
        '_Nominal2':	Nominal2,
        '_Nominal3':	Nominal3,
        '_Nominal4':	Nominal4,
        '_Alamat1':	Alamat1,
        '_Alamat2':	Alamat2,
        '_Alamat3':	Alamat3,
        '_Depot_Id':	Depot_Id,
        '_Kode_Pos': Kode_Pos,
    }
    query = """update tbl_master_mesin_crm set
        Cashpoint_id =%(_Cashpoint_id)s,
        Bank =%(_Bank)s,
        Merk =%(_Merk)s,
        Jenis =%(_Jenis)s,
        Denom1 =%(_Denom1)s,
        Denom2 =%(_Denom2)s,
        Denom3 =%(_Denom3)s,
        Denom4 =%(_Denom4)s,
        Lembar1 =%(_Lembar1)s,
        Lembar2 =%(_Lembar2)s,
        Lembar3 =%(_Lembar3)s,
        Lembar4 =%(_Lembar4)s,
        Nominal1 =%(_Nominal1)s,
        Nominal2 =%(_Nominal2)s,
        Nominal3 =%(_Nominal3)s,
        Nominal4 =%(_Nominal4)s,
        Alamat1 =%(_Alamat1)s,
        Alamat2 =%(_Alamat2)s,
        Alamat3 =%(_Alamat3)s,
        Depot_Id =%(_Depot_Id)s,
        Kode_Pos =%(_Kode_Pos)s
        
        
        WHERE Cashpoint_id = %(_Cashpoint_id)s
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
# 5. /api/v1/com/master_mesin_crm/delete
# ============================================================================


@api_master_mesin_crm.route("/api/v1/com/master_mesin_crm/delete", methods=["POST"])
def apiMasterMesinCrmDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Cashpoint_id = ""
    if request.form.get('cashpoint_id') is not None:
        Cashpoint_id = request.form.get('cashpoint_id')
    params = {
        'Cashpoint_id': Cashpoint_id
    }
    query = """
        Delete FROM tbl_master_mesin_crm where Cashpoint_id = %(Cashpoint_id)s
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
