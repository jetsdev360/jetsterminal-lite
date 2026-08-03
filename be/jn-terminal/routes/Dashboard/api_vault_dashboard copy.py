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
# 1. /api/v1/com/vault_selisih/list
# ============================================================================


@api_vault_dashboard.route("/api/v1/com/vault_selisih/list", methods=["GET"])
def apiVaultSelisih():
    Cust_ID = None
    Dept1_ID = None
    if request.form.get('cust_id') is not None:
        Cust_ID = request.form.get('cust_id')
    if request.form.get('dept1_id') is not None:
        Dept1_ID = request.form.get('dept1_id')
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
