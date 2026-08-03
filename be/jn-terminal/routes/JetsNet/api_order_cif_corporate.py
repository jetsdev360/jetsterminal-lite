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
# 0.1. /api/v1/com/group/list
# ============================================================================


@api_cif_corp.route("/api/v1/com/group/list", methods=["GET"])
def query_db():
    query = getGroupList()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    # mycursor.connection.close()
    print(myresult)
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)

# ============================================================================
# 0.2. /api/v1/com/group/list
# ============================================================================


@api_cif_corp.route("/api/v1/com/corporate/list", methods=["GET"])
def query_db_corp():
    query = getCorporateList()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    # mycursor.connection.close()
    print(myresult)
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)

# ============================================================================
# 1. /api/v1/com/cif/list
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/list", methods=["GET"])
def apiOrderManagementDelivery():

    query = getCIFCorp()
    # #print(query)
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    # mycursor.connection.close()
    print(myresult)
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)

# ============================================================================
# 1.1 /api/v1/com/cif/list
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/list_cp", methods=["GET"])
def apiOrderManagementDeliveryCP():

    query = getCIFCorpCP()
    # #print(query)
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    # mycursor.connection.close()
    print(myresult)
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)

# ============================================================================
# 2.0 /api/v1/com/cif/detail_cp
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/detail_cp", methods=["POST"])
def apiOrderManagementPickupDetails():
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
    query = getCIFCorpCP(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    #print(mycursor._executed)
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
# 2. /api/v1/com/cif/detail
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/detail", methods=["POST"])
def apiOrderManagementDeliveryDetails():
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
    query = getCIFCorp(where)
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
    corporate_id = ""
    cashp_id = ""
    cashpoint_name = ""
    contact_name = ""
    phone = ""
    address1 = ""
    address2 = ""
    address3 = ""
    email = ""
    layanan = ""

    if request.form.get('corporate_id') is not None:
        corporate_id = request.form.get('corporate_id')
    if request.form.get('cashp_id') is not None:
        cashp_id = request.form.get('cashp_id')
    if request.form.get('cashpoint_name') is not None:
        cashpoint_name = request.form.get('cashpoint_name')
    if request.form.get('contact_name') is not None:
        contact_name = request.form.get('contact_name')
    if request.form.get('phone') is not None:
        phone = request.form.get('phone')
    if request.form.get('address1') is not None:
        address1 = request.form.get('address1')
    if request.form.get('address2') is not None:
        address2 = request.form.get('address2')
    if request.form.get('address3') is not None:
        address3 = request.form.get('address3')
    if request.form.get('email') is not None:
        email = request.form.get('email')
    if request.form.get('layanan') is not None:
        layanan = request.form.get('layanan')

    params = {
        '_corporate_id':	corporate_id,
        '_cashp_id':	cashp_id,
        '_cashpoint_name':	cashpoint_name,
        '_contact_name':	contact_name,
        '_phone':	phone,
        '_address1':	address1,
        '_address2':	address2,
        '_address3':	address3,
        '_email':	email,
        '_layanan':	layanan,
    }
    query = """insert into tbl_cashpoint (
        corporate_id,
        cashp_id,
        cashpoint_name,
        contact_name,
        phone,
        address1,
        address2,
        address3,
        email,
        services
        )
        values (
        %(_corporate_id)s,
        %(_cashp_id)s,
        %(_cashpoint_name)s,
        %(_contact_name)s,
        %(_phone)s,
        %(_address1)s,
        %(_address2)s,
        %(_address3)s,
        %(_email)s,
        %(_layanan)s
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
    res = {'Status': stat}
    item_json = json.dumps(res,default = str)
    return (item_json)

# ============================================================================
# 4. /api/v1/com/cif/insert_grup
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/insert_grup", methods=["POST"])
def insertCifGroup():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    group_id = ""
    name = ""
    if request.form.get('group_id') is not None:
        group_id = request.form.get('group_id')
    if request.form.get('name') is not None:
        name = request.form.get('name')
    params = {
        '_group_id': group_id,
        '_name': name,
    }
    query = """insert into tbl_cif_group (
        id,
        name
        )
        values (
        %(_group_id)s,
        %(_name)s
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
    res = {'Status': stat}
    item_json = json.dumps(res,default = str)
    return (item_json)


# ============================================================================
# 5. /api/v1/com/cif/insert_corporate
# ============================================================================
@api_cif_corp.route("/api/v1/com/cif/insert_corporate", methods=["POST"])
def insertCifCorp():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    corporate_id = None
    group_id = None
    corporate_name = ""
    sts_corporate = ""
    if request.form.get('corporate_id') is not None:
        corporate_id = request.form.get('corporate_id')
    if request.form.get('group_id') is not None:
        group_id = request.form.get('group_id')
    if request.form.get('corporate_name') is not None:
        corporate_name = request.form.get('corporate_name')
    if request.form.get('sts_corporate') is not None:
        sts_corporate = request.form.get('sts_corporate')
    params = {
        '_corporate_id': corporate_id,
        '_corporate_name': corporate_name,
        '_group_id': group_id,
        '_sts_corporate': sts_corporate,
    }
    query = """insert into tbl_cif_corp (
        corporate_id,
        corporate_name,
        group_id,
        sts_corporate
        )
        values (
        %(_corporate_id)s,
        %(_corporate_name)s,
        %(_group_id)s,
        %(_sts_corporate)s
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
    res = {'Status': stat}
    item_json = json.dumps(res,default = str)
    return (item_json)

# ============================================================================
# 6. /api/v1/com/cif/update_grup
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/update_grup", methods=["PUT"])
def updateCifGrup():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    group_id = None
    name = ""
    if request.form.get('group_id') is not None:
        group_id = request.form.get('group_id')
    if request.form.get('name') is not None:
        name = request.form.get('name')
    params = {
        '_group_id': group_id,
        '_name': name,
    }
    query = """UPDATE tbl_cif_group SET 
        name = %(_name)s 
        WHERE id = %(_group_id)s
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
    res = {'Status': stat}
    item_json = json.dumps(res,default = str)
    return (item_json)

# ============================================================================
# 7. /api/v1/com/cif/update_corporate
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/update_corporate", methods=["PUT"])
def updateCifCorp():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    corporate_id = None
    group_id = None
    corporate_name = ""
    sts_corporate = ""
    if request.form.get('corporate_id') is not None:
        corporate_id = request.form.get('corporate_id')
    if request.form.get('group_id') is not None:
        group_id = request.form.get('group_id')
    if request.form.get('corporate_name') is not None:
        corporate_name = request.form.get('corporate_name')
    if request.form.get('sts_corporate') is not None:
        sts_corporate = request.form.get('sts_corporate')
    params = {
        '_corporate_id': corporate_id,
        '_corporate_name': corporate_name,
        '_group_id': group_id,
        '_sts_corporate': sts_corporate,
    }
    query = """UPDATE tbl_cif_corp SET
        corporate_name =  %(_corporate_name)s,
        group_id = %(_group_id)s,
        sts_corporate = %(_sts_corporate)s 
        WHERE corporate_id = %(_corporate_id)s
        """
    #print(query)

    mycursor.execute(query, params)
    #print(mycursor._executed)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat}
    item_json = json.dumps(res,default = str)
    return (item_json)

# ============================================================================
# 8. /api/v1/com/cif/update_corporate
# ============================================================================


@api_cif_corp.route("/api/v1/com/cif/update", methods=["PUT"])
def updateCifCashpoint():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    corporate_id = ""
    cashp_id = ""
    cashpoint_name = ""
    contact_name = ""
    phone = ""
    address1 = ""
    address2 = ""
    address3 = ""
    email = ""
    layanan = ""

    if request.form.get('corporate_id') is not None:
        corporate_id = request.form.get('corporate_id')
    if request.form.get('cashp_id') is not None:
        cashp_id = request.form.get('cashp_id')
    if request.form.get('cashpoint_name') is not None:
        cashpoint_name = request.form.get('cashpoint_name')
    if request.form.get('contact_name') is not None:
        contact_name = request.form.get('contact_name')
    if request.form.get('phone') is not None:
        phone = request.form.get('phone')
    if request.form.get('address1') is not None:
        address1 = request.form.get('address1')
    if request.form.get('address2') is not None:
        address2 = request.form.get('address2')
    if request.form.get('address3') is not None:
        address3 = request.form.get('address3')
    if request.form.get('email') is not None:
        email = request.form.get('email')
    if request.form.get('layanan') is not None:
        layanan = request.form.get('layanan')

    params = {
        '_corporate_id':	corporate_id,
        '_cashp_id':	cashp_id,
        '_cashpoint_name':	cashpoint_name,
        '_contact_name':	contact_name,
        '_phone':	phone,
        '_address1':	address1,
        '_address2':	address2,
        '_address3':	address3,
        '_email':	email,
        '_layanan':	layanan,
    }
    query = """UPDATE tbl_cashpoint SET
        corporate_id=%(_corporate_id)s,
        cashpoint_name= %(_cashpoint_name)s,
        contact_name= %(_contact_name)s,
        phone= %(_phone)s,
        address1= %(_address1)s,
        address2= %(_address2)s,
        address3= %(_address3)s,
        email= %(_email)s,
        services=  %(_layanan)s
        WHERE cashp_id= %(_cashp_id)s """

    mycursor.execute(query, params)
    #print(mycursor._executed)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat}
    item_json = json.dumps(res,default = str)
    return (item_json)


# ============================================================================
# 8. /api/v1/com/cif/delete
# ============================================================================    

@api_cif_corp.route("/api/v1/com/cif/delete", methods=["POST"])
def deleteCifCashpoint():
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    cashp_id = ""

    # Ambil parameter cashp_id dari request
    if request.form.get('cashp_id') is not None:
        cashp_id = request.form.get('cashp_id')
    elif request.args.get('cashp_id') is not None:
        cashp_id = request.args.get('cashp_id')

    # Validasi input
    if cashp_id == "":
        res = {'Status': 'failed', 'Message': 'cashp_id is required'}
        return json.dumps(res, default=str)

    # Query DELETE
    query = """DELETE FROM tbl_cashpoint WHERE cashp_id = %s"""
    mycursor.execute(query, (cashp_id,))

    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()

    if rc == 0:
        stat = 'failed'
        msg = 'No record found with the given cashp_id'
    else:
        stat = 'success'
        msg = f'{rc} record(s) deleted successfully'

    res = {'Status': stat, 'Message': msg}
    item_json = json.dumps(res, default=str)
    return item_json