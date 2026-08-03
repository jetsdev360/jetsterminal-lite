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
api_cif_corp = Blueprint(
    'cif_corp', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/cif/list
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/list", methods=["GET"])
def apiOrderManagementDelivery():

    query = getCIFCorp()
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
                'Corporate_ID': row['Corporate_ID'],
                'Corporate_Name': row['Corporate_Name'],
                'Group_id': row['Group_id'],
                'Group_Name': row['Group_Name'],
                'Cashp_id': row['Cashp_id'],
                'Sts_Corporate': row['Sts_Corporate'],
                'Sub_Corporate_Name': row['Sub_Corporate_Name'],
                'Contact_Name': row['Contact_Name'],
                'Telepon': row['Telepon'],
                'Alamat1': row['Alamat1'],
                'Alamat2': row['Alamat2'],
                'Alamat3': row['Alamat3'],
                'Email': row['Email'],
                'Layanan': row['Layanan']
            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/cif/detail
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/detail", methods=["POST"])
def apiOrderManagementDeliveryDetails():
    Corporate_ID = ""
    if request.form.get('Corporate_ID') is not None:
        Corporate_ID = request.form.get('Corporate_ID')
    params = {
        '_Corporate_ID': Corporate_ID,
    }
    where = " where Corporate_ID =  %(_Corporate_ID)s"
    query = getCIFCorp(where)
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
                'Corporate_ID': row['Corporate_ID'],
                'Corporate_Name': row['Corporate_Name'],
                'Group_id': row['Group_id'],
                'Group_Name': row['Group_Name'],
                'Cashp_id': row['Cashp_id'],
                'Sts_Corporate': row['Sts_Corporate'],
                'Sub_Corporate_Name': row['Sub_Corporate_Name'],
                'Contact_Name': row['Contact_Name'],
                'Telepon': row['Telepon'],
                'Alamat1': row['Alamat1'],
                'Alamat2': row['Alamat2'],
                'Alamat3': row['Alamat3'],
                'Email': row['Email'],
                'Layanan': row['Layanan']
            } for row in myresult]
    res = {'Status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/cif/detailPATM
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/detailPATM", methods=["POST"])
def apiOrderManagementPengisianAtmDetails():
    corporate_id = ""
    cashp_id = ""
    group_id = ""
    where = ""
    if request.form.get('corporate_id') is not None:
        corporate_id = request.form.get('corporate_id')
        where += " AND vc.corporate_id =  %(_corporate_id)s"
    if request.form.get('cashp_id') is not None:
        cashp_id = request.form.get('cashp_id')
        where += " AND vc.cashp_id =  %(_cashp_id)s"
    if request.form.get('group_id') is not None:
        group_id = request.form.get('group_id')
        where += " AND vc.group_id =  %(_group_id)s"
    params = {
        '_cashp_id': cashp_id,
        '_group_id': group_id,
        '_corporate_id': corporate_id,
    }
    query = getCIFCorpPATM(where)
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
# 3. /api/v1/com/cif/insert
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/insert", methods=["POST"])
def apiOrderManagementDeliveryInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Corporate_ID = ""
    Corporate_Name = ""
    Group_id = ""
    Group_Name = ""
    Cashp_id = ""
    Sts_Corporate = ""
    Sub_Corporate_Name = ""
    Contact_Name = ""
    Telepon = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Email = ""
    Layanan = ""

    if request.form.get('Corporate_ID') is not None:
        Corporate_ID = request.form.get('Corporate_ID')
    if request.form.get('Corporate_Name') is not None:
        Corporate_Name = request.form.get('Corporate_Name')
    if request.form.get('Group_id') is not None:
        Group_id = request.form.get('Group_id')
    if request.form.get('Group_Name') is not None:
        Group_Name = request.form.get('Group_Name')
    if request.form.get('Cashp_id') is not None:
        Cashp_id = request.form.get('Cashp_id')
    if request.form.get('Sts_Corporate') is not None:
        Sts_Corporate = request.form.get('Sts_Corporate')
    if request.form.get('Sub_Corporate_Name') is not None:
        Sub_Corporate_Name = request.form.get('Sub_Corporate_Name')
    if request.form.get('Contact_Name') is not None:
        Contact_Name = request.form.get('Contact_Name')
    if request.form.get('Telepon') is not None:
        Telepon = request.form.get('Telepon')
    if request.form.get('Alamat1') is not None:
        Alamat1 = request.form.get('Alamat1')
    if request.form.get('Alamat2') is not None:
        Alamat2 = request.form.get('Alamat2')
    if request.form.get('Alamat3') is not None:
        Alamat3 = request.form.get('Alamat3')
    if request.form.get('Email') is not None:
        Email = request.form.get('Email')
    if request.form.get('Layanan') is not None:
        Layanan = request.form.get('Layanan')

    params = {
        '_Corporate_ID':	Corporate_ID,
        '_Corporate_Name':	Corporate_Name,
        '_Group_id':	Group_id,
        '_Group_Name':	Group_Name,
        '_Cashp_id':	Cashp_id,
        '_Sts_Corporate':	Sts_Corporate,
        '_Sub_Corporate_Name':	Sub_Corporate_Name,
        '_Contact_Name':	Contact_Name,
        '_Telepon':	Telepon,
        '_Alamat1':	Alamat1,
        '_Alamat2':	Alamat2,
        '_Alamat3':	Alamat3,
        '_Email':	Email,
        '_Layanan':	Layanan,
    }
    query = """insert into tbl_cif_corp (
        Corporate_ID,
        Corporate_Name,
        Group_id,
        Group_Name,
        Cashp_id,
        Sts_Corporate,
        Sub_Corporate_Name,
        Contact_Name,
        Telepon,
        Alamat1,
        Alamat2,
        Alamat3,
        Email,
        Layanan
        )
        values (
        %(_Corporate_ID)s,
        %(_Corporate_Name)s,
        %(_Group_id)s,
        %(_Group_Name)s,
        %(_Cashp_id)s,
        %(_Sts_Corporate)s,
        %(_Sub_Corporate_Name)s,
        %(_Contact_Name)s,
        %(_Telepon)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_Email)s,
        %(_Layanan)s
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
    res = {'Status': stat}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 4. /api/v1/com/cif/update
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/update", methods=["POST"])
def apiOrderManagementDeliveryUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Corporate_ID = ""
    Corporate_Name = ""
    Group_id = ""
    Group_Name = ""
    Cashp_id = ""
    Sts_Corporate = ""
    Sub_Corporate_Name = ""
    Contact_Name = ""
    Telepon = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Email = ""
    Layanan = ""

    if request.form.get('Corporate_ID') is not None:
        Corporate_ID = request.form.get('Corporate_ID')
    if request.form.get('Corporate_Name') is not None:
        Corporate_Name = request.form.get('Corporate_Name')
    if request.form.get('Group_id') is not None:
        Group_id = request.form.get('Group_id')
    if request.form.get('Group_Name') is not None:
        Group_Name = request.form.get('Group_Name')
    if request.form.get('Cashp_id') is not None:
        Cashp_id = request.form.get('Cashp_id')
    if request.form.get('Sts_Corporate') is not None:
        Sts_Corporate = request.form.get('Sts_Corporate')
    if request.form.get('Sub_Corporate_Name') is not None:
        Sub_Corporate_Name = request.form.get('Sub_Corporate_Name')
    if request.form.get('Contact_Name') is not None:
        Contact_Name = request.form.get('Contact_Name')
    if request.form.get('Telepon') is not None:
        Telepon = request.form.get('Telepon')
    if request.form.get('Alamat1') is not None:
        Alamat1 = request.form.get('Alamat1')
    if request.form.get('Alamat2') is not None:
        Alamat2 = request.form.get('Alamat2')
    if request.form.get('Alamat3') is not None:
        Alamat3 = request.form.get('Alamat3')
    if request.form.get('Email') is not None:
        Email = request.form.get('Email')
    if request.form.get('Layanan') is not None:
        Layanan = request.form.get('Layanan')

    params = {
        '_Corporate_ID':	Corporate_ID,
        '_Corporate_Name':	Corporate_Name,
        '_Group_id':	Group_id,
        '_Group_Name':	Group_Name,
        '_Cashp_id':	Cashp_id,
        '_Sts_Corporate':	Sts_Corporate,
        '_Sub_Corporate_Name':	Sub_Corporate_Name,
        '_Contact_Name':	Contact_Name,
        '_Telepon':	Telepon,
        '_Alamat1':	Alamat1,
        '_Alamat2':	Alamat2,
        '_Alamat3':	Alamat3,
        '_Email':	Email,
        '_Layanan':	Layanan,
    }
    query = """update tbl_cif_corp set
        Corporate_ID =%(_Corporate_ID)s,
        Corporate_Name =%(_Corporate_Name)s,
        Group_id =%(_Group_id)s,
        Group_Name =%(_Group_Name)s,
        Cashp_id =%(_Cashp_id)s,
        Sts_Corporate =%(_Sts_Corporate)s,
        Sub_Corporate_Name =%(_Sub_Corporate_Name)s,
        Contact_Name =%(_Contact_Name)s,
        Telepon =%(_Telepon)s,
        Alamat1 =%(_Alamat1)s,
        Alamat2 =%(_Alamat2)s,
        Alamat3 =%(_Alamat3)s,
        Email =%(_Email)s,
        Layanan =%(_Layanan)s
        
        WHERE Corporate_ID = %(_Corporate_ID)s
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
# 5. /api/v1/com/cif/delete
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/delete", methods=["POST"])
def apiOrderManagementDeliveryDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Corporate_ID = ""
    if request.form.get('Corporate_ID') is not None:
        Corporate_ID = request.form.get('Corporate_ID')
    params = {
        'Corporate_ID': Corporate_ID
    }
    query = """
        Delete FROM tbl_cif_corp where Corporate_ID = %(Corporate_ID)s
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
