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
api_history = Blueprint(
    'history_status', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/history_status/insert
# ============================================================================


@api_history.route("/api/v1/com/history_status/insert", methods=["POST"])
def apiHistoryStatusInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    # #print(query)
    ref_order = None
    status_id = None
    status = None
    if request.form.get('status_id') is not None:
        status_id = request.form.get('status_id')
    if request.form.get('ref_order') is not None:
        ref_order = request.form.get('ref_order')
    if request.form.get('status') is not None:
        status = request.form.get('status')
    params = {
        'status_id': status_id,
        'ref_order': ref_order,
        'status': status
    }
    query = """insert into history_status (
        status_id,
        status,
        ref_order
        )
        values (
        %(status_id)s,
        %(status)s,
        %(ref_order)s
            )"""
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
