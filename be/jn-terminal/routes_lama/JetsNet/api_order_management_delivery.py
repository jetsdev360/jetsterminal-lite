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
api_order_management_delivery = Blueprint(
    'order_management_delivery', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/order_delivery/list
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/list", methods=["GET"])
def apiOrderManagementDelivery():

    query = getManagementDelivery()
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
    res = {'Status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)
    return (item_json)


# ============================================================================
# 2. /api/v1/com/order_delivery/detail
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/detail", methods=["POST"])
def apiOrderManagementDeliveryDetails():
    Cashp_id = ""
    Ref_Order = ""
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    params = {
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order
    }
    where = "where Ref_Order =  %(_Ref_Order)s"
    query = getManagementDelivery(where)
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)
    return (item_json)

# ============================================================================
# 3. /api/v1/com/order_delivery/insert
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/insert", methods=["POST"])
def apiOrderManagementDeliveryInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    tanggal = ""
    cashp_id = ""
    ref_order = ""
    kode_depo = ""
    due_date = ""
    currency = ""
    type = ""
    denom = ""
    lembar = ""
    nominal = ""
    status = ""
    depot_id = None
    userid = ""
    kode_rcc = ""
    batas_jam_operasional = ""
    over_time = ""
    sts_over_time = ""
    status_order = ""

    if request.form.get('tanggal') is not None:
        tanggal = request.form.get('tanggal')
    if request.form.get('cashp_id') is not None:
        cashp_id = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        ref_order = request.form.get('ref_order')
    if request.form.get('kode_depo') is not None:
        kode_depo = request.form.get('kode_depo')
    if request.form.get('due_date') is not None:
        due_date = request.form.get('due_date')
    if request.form.get('currency') is not None:
        currency = request.form.get('currency')
    if request.form.get('type') is not None:
        type = request.form.get('type')
    if request.form.get('denom') is not None:
        denom = request.form.get('denom')
    if request.form.get('lembar') is not None:
        lembar = request.form.get('lembar')
    if request.form.get('nominal') is not None:
        nominal = request.form.get('nominal')
    if request.form.get('status') is not None:
        status = request.form.get('status')
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('userid') is not None:
        userid = request.form.get('userid')
    if request.form.get('kode_rcc') is not None:
        kode_rcc = request.form.get('kode_rcc')
    if request.form.get('over_time') is not None:
        over_time = request.form.get('over_time')
    if request.form.get('sts_over_time') is not None:
        sts_over_time = request.form.get('sts_over_time')
    if request.form.get('status_order') is not None:
        status_order = request.form.get('status_order')
    if request.form.get('batas_jam_operasional') is not None:
        batas_jam_operasional = request.form.get('batas_jam_operasional')

    params = {
        '_tanggal': tanggal,
        '_cashp_id': cashp_id,
        '_ref_order': ref_order,
        '_userid': userid,
        '_kode_rcc': kode_rcc,
        '_depot_id': depot_id,
        '_over_time': over_time,
        '_sts_over_time': sts_over_time,
        '_status_order': status_order,
        '_kode_depo': kode_depo,
        '_due_date': due_date,
        '_currency': currency,
        '_type': type,
        '_denom': denom,
        '_lembar': lembar,
        '_nominal': nominal,
        '_status': status,
        '_batas_jam_operasional': batas_jam_operasional
    }
    query = """insert into tbl_om_cd (
        tanggal,
        cashp_id,
        ref_order,
        depot_id,
        due_date,
        currency,
        type,
        denom,
        lembar,
        nominal,
        status,
        userid,
        kode_depo,
        kode_rcc,
        over_time,
        batas_jam_operasional,
        sts_over_time,
        status_order)
        values (
        %(_tanggal)s,
        %(_cashp_id)s,
        %(_ref_order)s,
        %(_depot_id)s,
        %(_due_date)s,
        %(_currency)s,
        %(_type)s,
        %(_denom)s,
        %(_lembar)s,
        %(_nominal)s,
        %(_status)s,
        %(_userid)s,
        %(_kode_depo)s,
        %(_kode_rcc)s,
        %(_over_time)s,
        %(_batas_jam_operasional)s,
        %(_sts_over_time)s,
        %(_status_order)s
            )"""
    #print(query)
    mycursor.execute(query, params)
    mydb.commit()

    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'kode_bank': row[0],
                'nama_bank': row[1]
            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 4. /api/v1/com/order_delivery/update
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/update", methods=["PUT"])
def apiOrderManagementDeliveryUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    tanggal = ""
    id = ""
    cashp_id = ""
    ref_order = ""
    kode_depo = ""
    due_date = ""
    currency = ""
    type = ""
    denom = ""
    lembar = ""
    nominal = ""
    status = ""
    depot_id = None
    userid = ""
    kode_rcc = ""
    batas_jam_operasional = ""
    over_time = ""
    sts_over_time = ""
    status_order = ""

    if request.form.get('tanggal') is not None:
        tanggal = request.form.get('tanggal')
    if request.form.get('id') is not None:
        id = request.form.get('id')
    if request.form.get('cashp_id') is not None:
        cashp_id = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        ref_order = request.form.get('ref_order')
    if request.form.get('kode_depo') is not None:
        kode_depo = request.form.get('kode_depo')
    if request.form.get('due_date') is not None:
        due_date = request.form.get('due_date')
    if request.form.get('currency') is not None:
        currency = request.form.get('currency')
    if request.form.get('type') is not None:
        type = request.form.get('type')
    if request.form.get('denom') is not None:
        denom = request.form.get('denom')
    if request.form.get('lembar') is not None:
        lembar = request.form.get('lembar')
    if request.form.get('nominal') is not None:
        nominal = request.form.get('nominal')
    if request.form.get('status') is not None:
        status = request.form.get('status')
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('userid') is not None:
        userid = request.form.get('userid')
    if request.form.get('kode_rcc') is not None:
        kode_rcc = request.form.get('kode_rcc')
    if request.form.get('over_time') is not None:
        over_time = request.form.get('over_time')
    if request.form.get('sts_over_time') is not None:
        sts_over_time = request.form.get('sts_over_time')
    if request.form.get('status_order') is not None:
        status_order = request.form.get('status_order')
    if request.form.get('batas_jam_operasional') is not None:
        batas_jam_operasional = request.form.get('batas_jam_operasional')

    params = {
        '_tanggal': tanggal,
        '_id': id,
        '_cashp_id': cashp_id,
        '_ref_order': ref_order,
        '_userid': userid,
        '_kode_rcc': kode_rcc,
        '_depot_id': depot_id,
        '_over_time': over_time,
        '_sts_over_time': sts_over_time,
        '_status_order': status_order,
        '_kode_depo': kode_depo,
        '_due_date': due_date,
        '_currency': currency,
        '_type': type,
        '_denom': denom,
        '_lembar': lembar,
        '_nominal': nominal,
        '_status': status,
        '_batas_jam_operasional': batas_jam_operasional
    }
    query = """
    update tbl_om_cd set
        tanggal= %(_tanggal)s,
        cashp_id= %(_cashp_id)s,
        ref_order= %(_ref_order)s,
        depot_id= %(_depot_id)s,
        due_date= %(_due_date)s,
        currency= %(_currency)s,
        type= %(_type)s,
        denom= %(_denom)s,
        lembar= %(_lembar)s,
        nominal= %(_nominal)s,
        status= %(_status)s,
        userid= %(_userid)s,
        kode_depo= %(_kode_depo)s,
        kode_rcc= %(_kode_rcc)s,
        over_time= %(_over_time)s,
        batas_jam_operasional= %(_batas_jam_operasional)s,
        sts_over_time= %(_sts_over_time)s,
        status_order= %(_status_order)s
    where id=%(_id)s
    """
    print(params)
    print(query)
    mycursor.execute(query, params)
    print(mycursor._executed)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
	#current_datetime = datetime.now().strftime('%Y-%m-%d %H:%M:%S')  # Current date and time
        # Update the login table with the new session token and current date/time
        mydb = connect_to_database()
        mycursor = mydb.cursor()

        ref_order = ""
        date_create = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
        denom = ""
        type = ""
        lembarold = ""
        nominalold = ""
        userid = ""

        if request.form.get('ref_order') is not None:
            ref_order = request.form.get('ref_order')
        if request.form.get('denom') is not None:
            denom = request.form.get('denom')    
        if request.form.get('type') is not None:
            type = request.form.get('type')  
        if request.form.get('lembarold ') is not None:
            lembarold = request.form.get('lembarold ')     
        if request.form.get('nominalold ') is not None:
            nominalold = request.form.get('nominalold ')   
        if request.form.get('userid') is not None:
            userid = request.form.get('userid')      

        paramsHistory = {
        '_ref_order': ref_order,
        '_date_create': date_create,
        '_denom': denom,
        '_type': type,
        '_lembar': lembarold,
        '_nominal': nominalold,
        '_userid': userid
    }
        queryHistory = """insert into history_transaction (
        ref_order,
        date_create,
        denom,
        type,
        lembar,
        nominal,
        userid)
        values (
        %(_ref_order)s,
        %(_date_create)s,
        %(_denom)s,
        %(_type)s,
        %(_lembar)s,
        %(_nominal)s,
        %(_userid)s
            )"""
        mycursor.execute(queryHistory, paramsHistory)
        print(mycursor._executed)
        mydb.commit()
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        mydb.close()
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 5. /api/v1/com/order_delivery/delete
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/delete", methods=["POST"])
def apiOrderManagementDeliveryDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    ref_order = ""
    where = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
        where += " AND id=%(_id)s"
    if request.form.get('ref_order') is not None:
        ref_order = request.form.get('ref_order')
        where += " AND ref_order=%(_ref_order)s"
    params = {
        '_id': id,
        '_ref_order': ref_order,
    }
    query = """
        delete from tbl_om_cd where 1=1 
    """+ where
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
# 6. /api/v1/com/order_delivery/done
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/done", methods=["POST"])
def apiOrderManagementDeliveryDone():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Status = ""
    Cashp_id = ""
    Ref_Order = ""
    if request.form.get('cashp_id') is not None:
        Cashp_id = request.form.get('cashp_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    params = {
        '_Status': Status,
        '_Cashp_id': Cashp_id,
        '_Ref_Order': Ref_Order,
    }
    query = """
        Update tbl_om_cd set Status = %(_Status)s  where Cashp_id = %(_Cashp_id)s and Ref_order = %(_Ref_Order)s
    """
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
# 1. /api/v1/com/order_delivery/search
# ============================================================================


@api_order_management_delivery.route("/api/v1/com/order_delivery/search", methods=["GET"])
def apiOrderManagementDeliverySearch():

    tanggal= datetime.today().strftime('%Y-%m-%d')

    if request.args.get('tanggal') is not None:
        tanggal = request.args.get('tanggal')

    queryWhere = " AND oc.tanggal like '%"+tanggal+"%' "
    




    query = """
      SELECT * FROM tbl_om_cd oc 
    LEFT JOIN tbl_cash_delivery cd ON 
    cd.Cashp_ID = oc.cashp_id 
    JOIN v_cashpoint vc on vc.cashp_id = oc.cashp_id
    """+queryWhere+""" ORDER BY oc.ref_order DESC, oc.type DESC, oc.denom DESC"""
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
    res = {'Status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)
    return (item_json)
