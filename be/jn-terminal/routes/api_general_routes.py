from flask import Blueprint, redirect, render_template, url_for, session, request, make_response, jsonify
from functools import wraps
from sqlalchemy import text
from db_config import DB_CONFIG, DB_CONFIG_EFTS, DB_CONFIG_DWH
from config import Config

import os
import re
import secrets
import psycopg2
import json
from datetime import datetime, timedelta
import sys

from werkzeug.utils import secure_filename
import logging
import os
import csv
import io
import paramiko
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector

from services.admin_online_service import (
    enqueue_admin_online,
    get_jobs_status,
    process_admin_online_sync,
)
from services.email_service import send_user_activation_email
from services.user_activation_service import build_activation_url, validate_user_email


from flask_jwt_extended import JWTManager, jwt_required, create_access_token, get_jwt_identity


load_dotenv()

api_general_routes = Blueprint('api_general_routes', __name__)


def print_flush(*args, **kwargs):
    print(*args, **kwargs)
    sys.stdout.flush()


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

def connect_to_database_dwh():
    try:
        conn = psycopg2.connect(**DB_CONFIG_DWH)
        # Set schema search path ke dwh_jets
        cursor = conn.cursor()
        cursor.execute("SET search_path TO dwh_jets")
        conn.commit()
        cursor.close()
        print("Database connection successful (schema: dwh_jets)")
        return conn
    except psycopg2.Error as err:
        print(f"Error: {err}")
        return None


@api_general_routes.route('/api/v1/admin_online_insert', methods=["POST"])
def admin_online_insert():
    try:
        var_ref_order_raw = request.form.get('ref_order') or request.args.get('ref_order', '')
        var_ref_order = var_ref_order_raw.strip().strip("'").strip('"')
        background = (request.form.get('background') or request.args.get('background', '1')).strip().lower()
        use_background = background not in ('0', 'false', 'no', 'sync')
        created_by = request.form.get('created_by') or request.args.get('created_by')

        print_flush(f"admin_online_insert ref_order={var_ref_order} background={use_background}")

        if not var_ref_order:
            return json.dumps({"status": "failed", "error": "ref_order parameter is required"})

        if use_background:
            result = enqueue_admin_online(var_ref_order, created_by=created_by)
            return json.dumps(result)

        result = process_admin_online_sync(var_ref_order)
        if result.get('status') == 'success':
            return json.dumps({
                "status": "success",
                "message": result.get('message'),
                "filename": result.get('filename'),
                "rows_count": result.get('rows_count'),
                "timing": {
                    "db_ms": result.get('db_ms'),
                    "csv_ms": result.get('csv_ms'),
                    "sftp_ms": result.get('sftp_ms'),
                    "total_ms": result.get('total_ms'),
                },
            })
        if result.get('status') == 'skipped':
            return json.dumps({
                "status": "skipped",
                "message": result.get('message'),
                "ref_order": var_ref_order,
            })
        return json.dumps({
            "status": "failed",
            "error": result.get('message', 'Admin online failed'),
            "timing": {
                "db_ms": result.get('db_ms'),
                "csv_ms": result.get('csv_ms'),
                "sftp_ms": result.get('sftp_ms'),
                "total_ms": result.get('total_ms'),
            },
        })

    except Exception as e:
        print_flush(f"❌ Error in admin_online_insert: {str(e)}")
        import traceback, sys
        traceback.print_exc(file=sys.stdout)
        sys.stdout.flush()
        return json.dumps({"status": "failed", "error": str(e)})


@api_general_routes.route('/api/v1/admin_online_status', methods=["GET"])
def admin_online_status():
    try:
        job_ids = request.args.get('job_ids') or request.args.get('job_id', '')
        ref_orders = request.args.get('ref_orders') or request.args.get('ref_order', '')
        result = get_jobs_status(
            job_ids=job_ids if job_ids else None,
            ref_orders=ref_orders if ref_orders else None,
        )
        return json.dumps(result)
    except Exception as e:
        return json.dumps({"status": "failed", "error": str(e), "data": []})


@api_general_routes.route('/api/v1/admin_online_insert_legacy', methods=["POST"])
def admin_online_insert_legacy():
    try:
        print_flush("🚀 ===== START admin_online_csv (legacy sync) =====")
        
        # Debug request data
        print_flush("📋 Request method:", request.method)
        print_flush("📋 Request form data:", dict(request.form))
        print_flush("📋 Request args:", dict(request.args))
        
        # koneksi ke database utama
        print_flush("🔗 Connecting to main database...")
        mydb = connect_to_database()
        if not mydb:
            print_flush("❌ Main database connection failed")
            return json.dumps({"status": "failed", "error": "main_db connection failed"})
        print_flush("✅ Main database connected successfully")
        
        mycursor = mydb.cursor(dictionary=True)

        # Ambil parameter ref_order (bisa dari form atau args)
        var_ref_order_raw = request.form.get('ref_order') or request.args.get('ref_order', '')
        print_flush(f"📝 var_ref_order_raw: '{var_ref_order_raw}'")
        var_ref_order = var_ref_order_raw.strip().strip("'").strip('"')
        print_flush(f"📝 var_ref_order cleaned: '{var_ref_order}'")

        if not var_ref_order:
            print_flush("❌ ref_order parameter is required")
            mydb.close()
            return json.dumps({"status": "failed", "error": "ref_order parameter is required"})

        # Ambil tanggal dan waktu saat ini
        current_date = datetime.now().strftime("%d%m%Y")   # contoh: 29102025
        current_time = datetime.now().strftime("%H:%M")    # contoh: 14:30

        # Step 1: SELECT data dari DB utama
        print_flush("🔍 Step 1: Executing SELECT query from main DB...")
        select_query = f"""
            SELECT
                 B.id as atm_id
                ,CAST(A.Due_date AS DATETIME) as date_from
                ,CAST(A.Due_date AS DATETIME) as date_from2
                ,CONCAT(A.Due_date, ' 23:59:59') as date_to
                ,'0000-00-00 00:00:00' as date_done
                ,A.Nominal_Setuju as amount
                ,1 as type
                ,CONCAT(
                  '<ORD_DATE>','{current_date}','</ORD_DATE>',
                  '<ORD_TIME>','{current_time}','</ORD_TIME>',
                  '<USERNAME1>',A.Userid ,'</USERNAME1>',
                  '<USERNAME2></USERNAME2>',
                  '<CASHP_ID>',A.Mesin_Id ,'</CASHP_ID>',
                  '<CASHP_TYP>ATM</CASHP_TYP>',
                  '<P_NAME>',C.Cashpoint_Name ,'</P_NAME>',
                  '<REFERENC>',A.Ref_Order,'</REFERENC>',
                  '<OWNER_ID></OWNER_ID>',
                  '<DEPT1_ID>',C.Bank,'</DEPT1_ID>',
                  '<DUE_DATE>',DATE_FORMAT(A.Due_date, '%d%m%Y'),'</DUE_DATE>',
                  '<DUE_TIME>23:59</DUE_TIME>',
                  '<DENOM_ID>',A.Denom,'</DENOM_ID>',
                  '<ACT_AMT>',A.Nominal_Setuju,'</ACT_AMT>',
                  '<ACTN_ID>2</ACTN_ID>',
                  '<SCHED_ID>2</SCHED_ID>',
                  '<STATUS>Approved2</STATUS>',
                  '<BALANCE_ID></BALANCE_ID>',
                  '<CUSTOM01>',D.kode_bank,'</CUSTOM01>',
                  '<CUSTOM02>',A.Keterangan,'</CUSTOM02>',
                  '<CUSTOM03></CUSTOM03>',
                  '<CUSTOM04></CUSTOM04>',
                  '<CUSTOM05></CUSTOM05>',
                  '<CUSTOM06></CUSTOM06>',
                  '<CUSTOM07></CUSTOM07>',
                  '<CUSTOM08></CUSTOM08>',
                  '<CUSTOM09></CUSTOM09>',
                  '<CUSTOM10></CUSTOM10>',
                  '<OVERRWF>0</OVERRWF>'
                ) as params
            FROM tbl_master_order_atm A
            LEFT JOIN atm B ON B.tid  = A.Mesin_Id
            LEFT JOIN tbl_master_mesin C ON C.Cashpoint_id  = A.Mesin_Id
            LEFT JOIN (SELECT distinct singkatan, kode_bank FROM tbl_master_bank) D
                   ON D.singkatan  = C.Bank
            WHERE A.ref_order = %s
        """
        
        print_flush(f"🔍 SELECT query executed with parameter: {var_ref_order}")
        
        mycursor.execute(select_query, (var_ref_order,))
        rows = mycursor.fetchall()
        print_flush(f"📊 Rows found: {len(rows)}")
        
        mydb.close()
        print_flush("✅ Main database connection closed")

        if not rows:
            print_flush("⚠️ No rows found in main database")
            return json.dumps({"status": "failed", "error": "No data found for this ref_order"})

        # #region agent log
        try:
            import json as _json
            _nominal = rows[0].get('amount', 0) if rows else 0
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', 'a') as _dbg:
                _dbg.write(_json.dumps({'sessionId': '549cc7', 'timestamp': round(__import__('time').time() * 1000), 'location': 'api_general_routes.py:admin_online_insert', 'message': 'admin online read nominal_setuju from DB', 'data': {'ref_order': var_ref_order, 'nominal_setuju': _nominal}, 'hypothesisId': 'H4', 'runId': 'pre-fix'}) + '\n')
        except Exception:
            pass
        # #endregion

        # Step 2: Parsing and generate CSV
        print_flush("📝 Step 2: Parsing data and generating CSV...")
        
        def extract_xml_value(params_str, tag_name):
            start_tag = f'<{tag_name}>'
            end_tag = f'</{tag_name}>'
            start = params_str.find(start_tag)
            if start == -1:
                return ''
            start += len(start_tag)
            end = params_str.find(end_tag, start)
            if end == -1:
                return ''
            return params_str[start:end].strip()
        
        csv_header = [
            'ORD_DATE', 'ORD_TIME', 'USERNAME1', 'USERNAME2', 'CASHP_ID', 'CASHP_TYP',
            'P_NAME', 'REFERENC', 'OWNER_ID', 'DEPT1_ID', 'DUE_DATE', 'DUE_TIME',
            'DENOM_ID', 'ACT_AMT', 'ACTN_ID', 'SCHED_ID', 'STATUS', 'BALANCE_ID',
            'CUSTOM01', 'CUSTOM02', 'CUSTOM03', 'CUSTOM04', 'CUSTOM05',
            'CUSTOM06', 'CUSTOM07', 'CUSTOM08', 'CUSTOM09', 'CUSTOM10', 'OVERRWF'
        ]
        
        csv_rows = []
        for row in rows:
            params_str = row.get('params', '')
            csv_row = [
                extract_xml_value(params_str, 'ORD_DATE'),
                extract_xml_value(params_str, 'ORD_TIME'),
                extract_xml_value(params_str, 'USERNAME1'),
                extract_xml_value(params_str, 'USERNAME2'),
                extract_xml_value(params_str, 'CASHP_ID'),
                extract_xml_value(params_str, 'CASHP_TYP'),
                extract_xml_value(params_str, 'P_NAME'),
                extract_xml_value(params_str, 'REFERENC'),
                extract_xml_value(params_str, 'OWNER_ID'),
                extract_xml_value(params_str, 'DEPT1_ID'),
                extract_xml_value(params_str, 'DUE_DATE'),
                extract_xml_value(params_str, 'DUE_TIME'),
                extract_xml_value(params_str, 'DENOM_ID'),
                extract_xml_value(params_str, 'ACT_AMT'),
                extract_xml_value(params_str, 'ACTN_ID'),
                extract_xml_value(params_str, 'SCHED_ID'),
                extract_xml_value(params_str, 'STATUS'),
                extract_xml_value(params_str, 'BALANCE_ID'),
                extract_xml_value(params_str, 'CUSTOM01'),
                extract_xml_value(params_str, 'CUSTOM02'),
                extract_xml_value(params_str, 'CUSTOM03'),
                extract_xml_value(params_str, 'CUSTOM04'),
                extract_xml_value(params_str, 'CUSTOM05'),
                extract_xml_value(params_str, 'CUSTOM06'),
                extract_xml_value(params_str, 'CUSTOM07'),
                extract_xml_value(params_str, 'CUSTOM08'),
                extract_xml_value(params_str, 'CUSTOM09'),
                extract_xml_value(params_str, 'CUSTOM10'),
                extract_xml_value(params_str, 'OVERRWF'),
            ]
            csv_rows.append(csv_row)
        
        output = io.StringIO()
        writer = csv.writer(output)
        writer.writerow(csv_header)
        writer.writerows(csv_rows)
        csv_content = output.getvalue()
        output.close()
        
        print_flush(f"✅ CSV generated with {len(csv_rows)} rows")
        
        timestamp = datetime.now().strftime("%Y-%m-%d.%H%M%S")
        filename = f"batchadmin_ORDERS_{timestamp}_jets.csv"
        
        csv_folder = os.path.join(os.getcwd(), 'admin_online')

        if not os.path.exists(csv_folder):
            os.makedirs(csv_folder)
            print_flush(f"📁 Created CSV folder: {csv_folder}")
        
        csv_file_path = os.path.join(csv_folder, filename)
        
        try:
            with open(csv_file_path, 'w', encoding='utf-8') as f:
                f.write(csv_content)
            print_flush(f"💾 CSV file saved to server: {csv_file_path}")
        except Exception as save_error:
            print_flush(f"⚠️ Warning: Failed to save CSV: {save_error}")
        
        # === FILE RESPONSE
        response = make_response(csv_content)
        response.headers['Content-Type'] = 'text/csv; charset=utf-8'
        response.headers['Content-Disposition'] = f'attachment; filename={filename}'

        print_flush(f"📁 File location: {csv_file_path}")

        # ============================================================
        # 🚀 SFTP UPLOAD STARTS HERE 
        # ============================================================
        sftp_success = False
        sftp_error = None
        try:
            print_flush("🚀 Starting SFTP upload process... ")

            sftp_host = "10.131.12.87"
            sftp_port = 22
            sftp_username = "jetsfam"
            sftp_password = "J3ts@2026123"
            sftp_path = "/cms/ncr-app/ecp/order"

            transport = paramiko.Transport((sftp_host, sftp_port))
            transport.connect(username=sftp_username, password=sftp_password)
            sftp = paramiko.SFTPClient.from_transport(transport)

            remote_file = f"{sftp_path}/{filename}"

            print_flush(f"⬆️ Uploading CSV to SFTP: {remote_file}")
            sftp.put(csv_file_path, remote_file)

            print_flush("✅ SFTP upload completed successfully")
            sftp_success = True

            sftp.close()
            transport.close()

        except Exception as e:
            sftp_error = str(e)
            print_flush(f"❌ SFTP upload failed: {sftp_error}")
        # ============================================================

        print_flush("🏁 ===== END admin_online_csv =====")
        
        # Return JSON response untuk frontend (bukan file CSV)
        # File CSV sudah dibuat dan di-upload ke SFTP
        if sftp_success:
            return json.dumps({
                "status": "success",
                "message": f"CSV file generated and uploaded successfully",
                "filename": filename,
                "rows_count": len(csv_rows)
            })
        else:
            return json.dumps({
                "status": "failed",
                "error": f"CSV file generated but SFTP upload failed: {sftp_error}" if sftp_error else "SFTP upload failed",
                "filename": filename,
                "rows_count": len(csv_rows)
            })
        
    except Exception as e:
        print_flush(f"❌ Error in admin_online_csv: {str(e)}")
        import traceback, sys
        traceback.print_exc(file=sys.stdout)
        sys.stdout.flush()
        return json.dumps({"status": "failed", "error": str(e)})
    

    
@api_general_routes.route('/api/v1/admin_online_insert130626', methods=["POST"])
def admin_online_insert130626():
    try:
        print_flush("🚀 ===== START admin_online_insert =====")
        
        # Debug request data
        print_flush("📋 Request method:", request.method)
        print_flush("📋 Request form data:", dict(request.form))
        print_flush("📋 Request args:", dict(request.args))
        
        # koneksi ke database utama
        print_flush("🔗 Connecting to main database...")
        mydb = connect_to_database()
        if not mydb:
            print_flush("❌ Main database connection failed")
            return json.dumps({"status": "failed", "error": "main_db connection failed"})
        print_flush("✅ Main database connected successfully")
        
        mycursor = mydb.cursor(dictionary=True)

        # Ambil parameter ref_order (bisa dari form atau args)
        var_ref_order_raw = request.form.get('ref_order') or request.args.get('ref_order', '')
        print_flush(f"📝 var_ref_order_raw: '{var_ref_order_raw}'")
        var_ref_order = var_ref_order_raw.strip().strip("'").strip('"')
        print_flush(f"📝 var_ref_order cleaned: '{var_ref_order}'")

        if not var_ref_order:
            print_flush("❌ ref_order parameter is required")
            mydb.close()
            return json.dumps({"status": "failed", "error": "ref_order parameter is required"})

        # Ambil tanggal dan waktu saat ini
        current_date = datetime.now().strftime("%d%m%Y")   # contoh: 29102025
        current_time = datetime.now().strftime("%H:%M")    # contoh: 14:30

        # Step 1: SELECT data dari DB utama
        print_flush("🔍 Step 1: Executing SELECT query from main DB...")
        select_query = f"""
            SELECT
                 B.id as atm_id
                ,CAST(A.Due_date AS DATETIME) as date_from
                ,CAST(A.Due_date AS DATETIME) as date_from2
                ,CONCAT(A.Due_date, ' 23:59:59') as date_to
                ,'0000-00-00 00:00:00' as date_done
                ,A.Nominal_Setuju as amount
                ,1 as type
                ,CONCAT(
                  '<ORD_DATE>','{current_date}','</ORD_DATE>',
                  '<ORD_TIME>','{current_time}','</ORD_TIME>',
                  '<USERNAME1>',A.Userid ,'</USERNAME1>',
                  '<USERNAME2></USERNAME2>',
                  '<CASHP_ID>',A.Mesin_Id ,'</CASHP_ID>',
                  '<CASHP_TYP>ATM</CASHP_TYP>',
                  '<P_NAME>',C.Cashpoint_Name ,'</P_NAME>',
                  '<REFERENC>',A.Ref_Order,'</REFERENC>',
                  '<OWNER_ID></OWNER_ID>',
                  '<DEPT1_ID>',C.Bank,'</DEPT1_ID>',
                  '<DUE_DATE>',DATE_FORMAT(A.Due_date, '%d%m%Y'),'</DUE_DATE>',
                  '<DUE_TIME>23:59</DUE_TIME>',
                  '<DENOM_ID>',A.Denom,'</DENOM_ID>',
                  '<ACT_AMT>',A.Nominal_Setuju,'</ACT_AMT>',
                  '<ACTN_ID>2</ACTN_ID>',
                  '<SCHED_ID>2</SCHED_ID>',
                  '<STATUS>Approved2</STATUS>',
                  '<BALANCE_ID></BALANCE_ID>',
                  '<CUSTOM01>',D.kode_bank,'</CUSTOM01>',
                  '<CUSTOM02>',A.Keterangan,'</CUSTOM02>',
                  '<CUSTOM03></CUSTOM03>',
                  '<CUSTOM04></CUSTOM04>',
                  '<CUSTOM05></CUSTOM05>',
                  '<CUSTOM06></CUSTOM06>',
                  '<CUSTOM07></CUSTOM07>',
                  '<CUSTOM08></CUSTOM08>',
                  '<CUSTOM09></CUSTOM09>',
                  '<CUSTOM10></CUSTOM10>',
                  '<OVERRWF>0</OVERRWF>'
                ) as params
            FROM tbl_master_order_atm A
            LEFT JOIN atm B ON B.tid  = A.Mesin_Id
            LEFT JOIN tbl_master_mesin C ON C.Cashpoint_id  = A.Mesin_Id
            LEFT JOIN (SELECT distinct singkatan, kode_bank FROM tbl_master_bank) D
                   ON D.singkatan  = C.Bank
            WHERE A.ref_order = %s
        """
        
        print_flush(f"🔍 SELECT query executed with parameter: {var_ref_order}")
        
        mycursor.execute(select_query, (var_ref_order,))
        rows = mycursor.fetchall()
        print_flush(f"📊 Rows found: {len(rows)}")
        
        mydb.close()
        print_flush("✅ Main database connection closed")

        if not rows:
            print_flush("⚠️ No rows found in main database")
            return json.dumps({"status": "failed", "error": "No data found for this ref_order"})

        # Step 2: Parsing and generate CSV
        print_flush("📝 Step 2: Parsing data and generating CSV...")
        
        def extract_xml_value(params_str, tag_name):
            start_tag = f'<{tag_name}>'
            end_tag = f'</{tag_name}>'
            start = params_str.find(start_tag)
            if start == -1:
                return ''
            start += len(start_tag)
            end = params_str.find(end_tag, start)
            if end == -1:
                return ''
            return params_str[start:end].strip()
        
        csv_header = [
            'ORD_DATE', 'ORD_TIME', 'USERNAME1', 'USERNAME2', 'CASHP_ID', 'CASHP_TYP',
            'P_NAME', 'REFERENC', 'OWNER_ID', 'DEPT1_ID', 'DUE_DATE', 'DUE_TIME',
            'DENOM_ID', 'ACT_AMT', 'ACTN_ID', 'SCHED_ID', 'STATUS', 'BALANCE_ID',
            'CUSTOM01', 'CUSTOM02', 'CUSTOM03', 'CUSTOM04', 'CUSTOM05',
            'CUSTOM06', 'CUSTOM07', 'CUSTOM08', 'CUSTOM09', 'CUSTOM10', 'OVERRWF'
        ]
        
        csv_rows = []
        for row in rows:
            params_str = row.get('params', '')
            csv_row = [
                extract_xml_value(params_str, 'ORD_DATE'),
                extract_xml_value(params_str, 'ORD_TIME'),
                extract_xml_value(params_str, 'USERNAME1'),
                extract_xml_value(params_str, 'USERNAME2'),
                extract_xml_value(params_str, 'CASHP_ID'),
                extract_xml_value(params_str, 'CASHP_TYP'),
                extract_xml_value(params_str, 'P_NAME'),
                extract_xml_value(params_str, 'REFERENC'),
                extract_xml_value(params_str, 'OWNER_ID'),
                extract_xml_value(params_str, 'DEPT1_ID'),
                extract_xml_value(params_str, 'DUE_DATE'),
                extract_xml_value(params_str, 'DUE_TIME'),
                extract_xml_value(params_str, 'DENOM_ID'),
                extract_xml_value(params_str, 'ACT_AMT'),
                extract_xml_value(params_str, 'ACTN_ID'),
                extract_xml_value(params_str, 'SCHED_ID'),
                extract_xml_value(params_str, 'STATUS'),
                extract_xml_value(params_str, 'BALANCE_ID'),
                extract_xml_value(params_str, 'CUSTOM01'),
                extract_xml_value(params_str, 'CUSTOM02'),
                extract_xml_value(params_str, 'CUSTOM03'),
                extract_xml_value(params_str, 'CUSTOM04'),
                extract_xml_value(params_str, 'CUSTOM05'),
                extract_xml_value(params_str, 'CUSTOM06'),
                extract_xml_value(params_str, 'CUSTOM07'),
                extract_xml_value(params_str, 'CUSTOM08'),
                extract_xml_value(params_str, 'CUSTOM09'),
                extract_xml_value(params_str, 'CUSTOM10'),
                extract_xml_value(params_str, 'OVERRWF'),
            ]
            csv_rows.append(csv_row)
        
        output = io.StringIO()
        writer = csv.writer(output)
        writer.writerow(csv_header)
        writer.writerows(csv_rows)
        csv_content = output.getvalue()
        output.close()
        
        print_flush(f"✅ CSV generated with {len(csv_rows)} rows")
        
        timestamp = datetime.now().strftime("%Y-%m-%d.%H%M%S")
        filename = f"batchadmin_ORDERS_{timestamp}_jets.csv"
        
        csv_folder = os.path.join(os.getcwd(), 'admin_online')

        if not os.path.exists(csv_folder):
            os.makedirs(csv_folder)
            print_flush(f"📁 Created CSV folder: {csv_folder}")
        
        csv_file_path = os.path.join(csv_folder, filename)
        
        try:
            with open(csv_file_path, 'w', encoding='utf-8') as f:
                f.write(csv_content)
            print_flush(f"💾 CSV file saved to server: {csv_file_path}")
        except Exception as save_error:
            print_flush(f"⚠️ Warning: Failed to save CSV: {save_error}")
        
        # === FILE RESPONSE
        response = make_response(csv_content)
        response.headers['Content-Type'] = 'text/csv; charset=utf-8'
        response.headers['Content-Disposition'] = f'attachment; filename={filename}'

        print_flush(f"📤 Returning CSV file: {filename}")
        print_flush(f"📁 File location: {csv_file_path}")

        # ============================================================
        # 🚀 SFTP UPLOAD STARTS HERE 
        # ============================================================
        try:
            print_flush("🚀 Starting SFTP upload process...")

            sftp_host = "10.131.12.87"
            sftp_port = 22
            sftp_username = "jetsfam"
            sftp_password = "J3ts@2026123"
            sftp_path = "/cms/ncr-app/ecp/order"

            transport = paramiko.Transport((sftp_host, sftp_port))
            transport.connect(username=sftp_username, password=sftp_password)
            sftp = paramiko.SFTPClient.from_transport(transport)

            remote_file = f"{sftp_path}/{filename}"

            print_flush(f"⬆️ Uploading CSV to SFTP: {remote_file}")
            sftp.put(csv_file_path, remote_file)

            print_flush("✅ SFTP upload completed successfully")

            sftp.close()
            transport.close()

        except Exception as e:
            print_flush(f"❌ SFTP upload failed: {str(e)}")
        # ============================================================

        print_flush("🏁 ===== END admin_online_insert =====")
        return response
        
    except Exception as e:
        print_flush(f"❌ Error in admin_online_insert: {str(e)}")
        import traceback, sys
        traceback.print_exc(file=sys.stdout)
        sys.stdout.flush()
        return json.dumps({"status": "failed", "error": str(e)})
    
    
    


#============================================================================
# 8. /api/v1/report/pooling/cabang/manifest_transaksi_detail
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_general_routes.route('/api/v1/notif/count', methods=["GET"])
def notif_count():
    
    table_query   = ''

    if request.args.get('q') is not None:
        table_query = request.args.get('q')
 

    #query = """ SELECT COUNT(*) FROM '"""+target_table+"""'
    #WHERE Status_Order = ''"""+status+"""'' AND (Kode_Rcc = '"""+kode_rcc+"""' OR Kode_Depo = '"""+kode_depo+"""' OR Depot_ID = '"""+depot_id+"""')"""
    
    query = """ """ + table_query + """ """
    
    # WHERE tanggal user dkk
 
    
    
    
    #print(query)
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
           'total' : str(row[0])
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)


@api_general_routes.route('/api/v1/notif/count/batch', methods=["POST"])
def notif_count_batch():
    try:
        payload = request.get_json(silent=True) or {}
        queries = payload.get('queries') or []
        if not isinstance(queries, list) or not queries:
            return jsonify({'status': 'failed', 'error': 'queries required'}), 400

        mydb = connect_to_database()
        if not mydb:
            return jsonify({'status': 'failed', 'error': 'database unavailable'}), 500

        mycursor = mydb.cursor()
        item_data = {}

        for item in queries:
            qid = item.get('id')
            table_query = item.get('q', '')
            if not qid or not table_query:
                continue
            try:
                mycursor.execute(table_query)
                row = mycursor.fetchone()
                item_data[qid] = str(row[0]) if row else '0'
            except Exception:
                item_data[qid] = '0'

        return jsonify({'status': 'success', 'data': item_data})
    except Exception as e:
        return jsonify({'status': 'failed', 'error': str(e)}), 500
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()


#============================================================================
# 1.1 API_LOGIN
#============================================================================
@api_general_routes.route('/api/v2/login', methods=["POST"])
def api_v2_login():

    
    get_user_id = request.form.get('user_id')
    get_password = request.form.get('password')
    query = """ SELECT *
from login WHERE userid = '"""+str(get_user_id)+"""' and xpassword = '"""+str(get_password)+"""' """
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        token = create_access_token(identity=get_user_id)
        # print (token)
        for item in myresult:
            item['access_token'] = token
            
    
            
    res = {'status':stat, 'data':myresult}
    item_json = json.dumps(res, default=str)
        

    #print ("id_task : " + str(id_task) )

    
    return (item_json)
#============================================================================
# 1. API_LOGIN
#============================================================================
@api_general_routes.route('/api/v1/login', methods=["POST"])
def api_login():

    get_user_id = request.form.get('user_id')
    get_password = request.form.get('password')
    query = """select 
userid
, nama
, xpassword
, edt
, inputx
, inps
, edps
, tbl
, approved
, atm
, branch
, commercial
, tgl_buka
, tgl_aktif
, aktif_ps
, status_ps
, access
, posisi
, depot_comm
, nama_dpt_comm
, depot_atm
, nama_dpt_atm
, rcc
, nama_rcc
, kd_depo
, nama_depo
, depo
, kd_rcc
, kd_cashpoint
, kd_corporate
, kd_group
, aut
, kode_bank
, nama_bank
, limmit
, id
from login WHERE userid = '"""+str(get_user_id)+"""' and xpassword = '"""+str(get_password)+"""' """
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mycursor.execute(query)
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [
            {            
            'userid' : row[0]
            ,'nama' : row[1]
            ,'edt' : row[3]
            ,'inputx' : row[4]
            ,'inps' : row[5]
            ,'edps' : row[6]
            ,'tbl' : row[7]
            ,'approved' : row[8]
            ,'atm' : row[9]
            ,'branch' : row[10]
            ,'commercial' : row[11]
            ,'tgl_buka' : row[12]
            ,'tgl_aktif' : row[13]
            ,'aktif_ps' : row[14]
            ,'status_ps' : row[15]
            ,'access' : row[16]
            ,'posisi' : row[17]
            ,'depot_comm' : row[18]
            ,'nama_dpt_comm' : row[19]
            ,'depot_atm' : row[20]
            ,'nama_dpt_atm' : row[21]
            ,'rcc' : row[22]
            ,'nama_rcc' : row[23]
            ,'kd_depo' : row[24]
            ,'nama_depo' : row[25]
            ,'depo' : row[26]
            ,'kd_rcc' : row[27]
            ,'aut' : row[28]
            ,'kode_bank' : row[29]
            ,'nama_bank' : row[30]
            ,'limmit' : row[31]
            , 'id' : row[32]
            } for row in myresult]
        
        # Konversi list menjadi JSON
        
    
    
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)
        

    #print ("id_task : " + str(id_task) )

    
    return (item_json)

#============================================================================
# 1.1 API_LOGIN V3
#============================================================================
import uuid
@api_general_routes.route('/api/v3/login', methods=["POST"])
def api_v3_login():
    get_user_id = request.form.get('user_id')
    get_password = request.form.get('password')
    query = """ 
        SELECT * 
        FROM login 
        WHERE userid = %s AND xpassword = %s
    """
    
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, (get_user_id, get_password))
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()

    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        token = create_access_token(identity=get_user_id)
        session_token = str(uuid.uuid4())  # Unique session token
        current_datetime = datetime.now().strftime('%Y-%m-%d %H:%M:%S')  # Current date and time
        update_session = False
        for item in myresult:
            item['access_token'] = token
            item['session_token'] = session_token

            now_srv = datetime.now()
            ls = item.get("last_session")
            if ls is not None and str(ls).strip().lower() not in ("null", "none", ""):
                s = str(ls).strip().replace("T", " ").split(".", 1)[0]
                try:
                    dt = datetime.strptime(s, "%Y-%m-%d %H:%M:%S")
                except ValueError:
                    dt = None  # tidak parseable, abaikan
                    update_session = True

                if dt and dt + timedelta(minutes=30) < now_srv: # hard code 30 min
                    item["last_session"] = None
                    update_session = True
            else:  
                update_session = True

        if(update_session):# last session perlu isi baru
        # Update the login table with the new session token and current date/time
            mydb = connect_to_database()
            mycursor = mydb.cursor()
            update_query = """
                UPDATE login
                SET session_token = %s, last_session = %s
                WHERE userid = %s
            """
            mycursor.execute(update_query, (session_token, current_datetime, get_user_id))
            print(mycursor._executed)
            mydb.commit()
            mydb.close()
            for item in myresult:
                item['last_session'] = None
    
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)

    return item_json

#============================================================================
# 1.1 API_LOGOUT
#============================================================================
import uuid
@api_general_routes.route('/api/v3/logout', methods=["POST"])
def api_v3_logout():
    get_user_id = request.form.get('user_id')
    get_password = request.form.get('password')
    query = """ 
        SELECT * 
        FROM login 
        WHERE userid = %s AND xpassword = %s
    """
    
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, (get_user_id, get_password))
    print(mycursor._executed)
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()

    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        token = create_access_token(identity=get_user_id)
        session_token = None  # Unique session token
        current_datetime = None  # Current date and time

        # Update the login table with the new session token and current date/time
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        update_query = """
            UPDATE login
            SET session_token = %s, last_session = %s
            WHERE userid = %s
        """
        mycursor.execute(update_query, (session_token, current_datetime, get_user_id))
        print(mycursor._executed)
        mydb.commit()
        mydb.close()

        # Add session token and access token to the result
        for item in myresult:
            item['access_token'] = token
            item['session_token'] = session_token
    
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)

    return item_json


#============================================================================
# 5. GET_DEPT1_ID_LIST
#============================================================================
@api_general_routes.route('/api/v1/pjpur', methods=["GET"])
def pjpur():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    kd_rcc = ''
    kd_depo = ''
    
    if request.args.get('kd_depo') is not None:
        kd_depo = request.args.get('kd_depo')
    
    if request.args.get('kd_rcc') is not None:
        kd_rcc = request.args.get('kd_rcc')
    
    
    #query = """select distinct FS_DEPOT_ID FROM F_JB_ATM_DATA"""
    query = """select * from tbl_mapping where kode_rcc = '"""+kd_rcc+"""' OR kode_depo='"""+kd_depo+"""'"""
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'FS_DEPOT_ID'  : row[0]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
    
    
    
    
    
 

#============================================================================
# 13. /api/v1/setting/mapping
#============================================================================
@api_general_routes.route('/api/v1/mapping', methods=["GET"])
def get_setting_mapping():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
      pjpur, nama_pjpur, rcc, kode_rcc, nama_rcc, depo, kode_depo, nama_depo, bank, nama_bank,email_pjpur, email_rcc, email_depo
FROM tbl_mapping 
where 1=1 """+var+""" """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'PJPUR' : row[0]
            ,'NAMA_PJPUR' : row[1]
            ,'RCC' : row[2]
            ,'KODE_RCC' : row[3]
            ,'NAMA_RCC' : row[4]
            ,'DEPO' : row[5]
            ,'KODE_DEPO' : row[6]
            ,'NAMA_DEPO' : row[7]
            ,'BANK' : row[8]
            ,'NAMA_BANK' : row[9]
            ,'EMAIL_PJPUR' : row[10]
            ,'EMAIL_RCC' : row[11]
            ,'EMAIL_DEPO' : row[12]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    
    
 
#============================================================================
# 10. /api/v1/mapping_insert
#============================================================================
@api_general_routes.route('/api/v1/mapping_insert', methods=["POST"])
def mapping_insert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()

    if request.form.get('pjpur') is not None:
        pjpur        = request.form.get('pjpur')
    
    if request.form.get('nama_pjpur') is not None:
        nama_pjpur   = request.form.get('nama_pjpur')
    
    if request.form.get('rcc') is not None:
        rcc          = request.form.get('rcc')
    
    if request.form.get('kode_rcc') is not None:
        kode_rcc     = request.form.get('kode_rcc')
    
    if request.form.get('pjpur') is not None:
        nama_rcc     = request.form.get('nama_rcc')
    
    if request.form.get('depo') is not None:
        depo         = request.form.get('depo')
    
    if request.form.get('kode_depo') is not None:
        kode_depo    = request.form.get('kode_depo')
    
    if request.form.get('nama_depo') is not None:
        nama_depo    = request.form.get('nama_depo')
    
    if request.form.get('bank') is not None:
        bank         = request.form.get('bank')
    
    if request.form.get('nama_bank') is not None:
        nama_bank    = request.form.get('nama_bank')
    
    if request.form.get('email_pjpur') is not None:
        email_pjpur  = request.form.get('email_pjpur')
    
    if request.form.get('email_rcc') is not None:
        email_rcc    = request.form.get('email_rcc')
    
    if request.form.get('email_depo') is not None:
        email_depo   = request.form.get('email_depo')

    query = "insert into tbl_mapping values("\
            "'"+str(pjpur)+"', "\
            "'"+str(nama_pjpur)+"', "\
            "'"+str(rcc)+"', "\
            "'"+str(kode_rcc)+"', "\
            "'"+str(nama_rcc)+"', "\
            "'"+str(depo)+"', "\
            "'"+str(kode_depo)+"', "\
            "'"+str(nama_depo)+"', "\
            "'"+str(bank)+"', "\
            "'"+str(nama_bank)+"', "\
            "'"+str(email_pjpur)+"', "\
            "'"+str(email_rcc)+"', "\
            "'"+str(email_depo)+"'"\
            ")"
    mycursor.execute(query)
    mydb.commit()
    
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
             'PJPUR' : row[0]
            ,'NAMA_PJPUR' : row[1]
            ,'RCC' : row[2]
            ,'KODE_RCC' : row[3]
            ,'NAMA_RCC' : row[4]
            ,'DEPO' : row[5]
            ,'KODE_DEPO' : row[6]
            ,'NAMA_DEPO' : row[7]
            ,'BANK' : row[8]
            ,'NAMA_BANK' : row[9]
            ,'EMAIL_PJPUR' : row[10]
            ,'EMAIL_RCC' : row[11]
            ,'EMAIL_DEPO' : row[12]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 11. /api/v1/mapping_update
#============================================================================
@api_general_routes.route('/api/v1/mapping_update', methods=["POST"])
def mapping_update():

    mydb = connect_to_database()
    mycursor = mydb.cursor()

    pjpur        = request.args.get('pjpur')
    nama_pjpur   = request.form.get('nama_pjpur')
    rcc          = request.form.get('rcc')
    kode_rcc     = request.form.get('kode_rcc')
    nama_rcc     = request.form.get('nama_rcc')
    depo         = request.form.get('depo')
    kode_depo    = request.form.get('kode_depo')
    nama_depo    = request.form.get('nama_depo')
    bank         = request.form.get('bank')
    nama_bank    = request.form.get('nama_bank')
    email_pjpur  = request.form.get('email_pjpur')
    email_rcc    = request.form.get('email_rcc')
    email_depo   = request.form.get('email_depo')

    query = """update tbl_mapping set 
            NAMA_PJPUR  = '"""+nama_pjpur+"""' 
            ,RCC  = '"""+rcc+"""' 
            ,KODE_RCC  = '"""+kode_rcc+"""' 
            ,NAMA_RCC  = '"""+nama_rcc+"""' 
            ,DEPO  = '"""+depo+"""' 
            ,KODE_DEPO  = '"""+kode_depo+"""' 
            ,NAMA_DEPO  = '"""+nama_depo+"""' 
            ,BANK  = '"""+bank+"""' 
            ,NAMA_BANK  = '"""+nama_bank+"""' 
            ,EMAIL_PJPUR  = '"""+email_pjpur+"""' 
            ,EMAIL_RCC  = '"""+email_rcc+"""' 
            ,EMAIL_DEPO  = '"""+email_depo+"""'
            where PJPUR = '"""+pjpur+"""'
            """

    mycursor.execute(query)
    mydb.commit()
    
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
             'PJPUR' : row[0]
            ,'NAMA_PJPUR' : row[1]
            ,'RCC' : row[2]
            ,'KODE_RCC' : row[3]
            ,'NAMA_RCC' : row[4]
            ,'DEPO' : row[5]
            ,'KODE_DEPO' : row[6]
            ,'NAMA_DEPO' : row[7]
            ,'BANK' : row[8]
            ,'NAMA_BANK' : row[9]
            ,'EMAIL_PJPUR' : row[10]
            ,'EMAIL_RCC' : row[11]
            ,'EMAIL_DEPO' : row[12]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 12. /api/v1/mapping_delete
#============================================================================
@api_general_routes.route('/api/v1/mapping_delete', methods=["POST"])
def mapping_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    pjpur       = request.args.get('pjpur')

    query       = """delete from tbl_mapping where PJPUR = '"""+pjpur+"""'"""

    mycursor.execute(query)
    mydb.commit()
    
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Konversi list menjadi JSON
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)
















#============================================================================
# 13. /api/v1/setting/user
#============================================================================
@api_general_routes.route('/api/v1/user', methods=["GET"])
def get_user():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
    if request.args.get('kode_bank'):
        var = var + " AND kode_bank ='"+request.args.get('kode_bank')+"'"

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    query = """Select * FROM login 
where 1=1 """+var+""" ORDER BY id DESC"""
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':myresult}
    item_json = json.dumps(res, default=str)

    return (item_json) 


    
    

#============================================================================
# 13. /api/v2/user_insert
#============================================================================
@api_general_routes.route('/api/v2/user_insert', methods=["POST"])
def user_insert_v2():

    #print(request.form.get());
    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    userid = ''
    xpassword = ''
    nama = ''
    tgl_aktif = ''
    aktif_ps = ''
    status_ps = ''
    posisi = ''
    depot_comm = ''
    depot_atm = ''
    kd_depo = ''
    kd_rcc = ''
    kd_group = None
    kd_cashpoint = None
    kd_corporate = None
    kode_bank = ''
 
    nama_dpt_comm = ''
    
    
    nama_dpt_atm = ''
    rcc = ''
    nama_rcc = ''
    
    nama_depo = ''
    depo = ''
    
    aut = ''
    
    nama_bank = ''
    limit = ''
    email = ''
    email_verified = 'N'


    if request.form.get('limit') is not None:
        limit          = str(request.form.get('limit')).replace('.', '')
    if request.form.get('userid') is not None:
        userid          = request.form.get('userid')
    if request.form.get('xpassword') is not None:
        xpassword       = request.form.get('xpassword')
    if request.form.get('nama') is not None:
        nama            = request.form.get('nama')
    edt             = '' #request.form.get('edt')
    inputx          = '' #request.form.get('inputx')
    inps            = '' #request.form.get('inps')
    edps            = '' #request.form.get('edps')
    tbl             = '' #request.form.get('tbl')
    approved        = '' #request.form.get('approved')
    atm             = '' #request.form.get('atm')
    branch          = '' #request.form.get('branch')
    commercial      = '' #request.form.get('commercial')
    tgl_buka        = '' #request.form.get('tgl_buka')
    access          = ''
    if request.form.get('tgl_aktif') is not None:
        tgl_aktif       = request.form.get('tgl_aktif')
    if request.form.get('aktif_ps') is not None:
        aktif_ps        = request.form.get('aktif_ps')
    if request.form.get('status_ps') is not None:
        status_ps       = request.form.get('status_ps')
    if request.form.get('posisi') is not None:
        posisi          = request.form.get('posisi')
    if request.form.get('depot_comm') is not None:
        depot_comm      = request.form.get('depot_comm')
    if request.form.get('nama_dpt_comm') is not None:
        nama_dpt_comm   = request.form.get('nama_dpt_comm')
    if request.form.get('depot_atm') is not None:
        depot_atm       = request.form.get('depot_atm')
    if request.form.get('nama_dpt_atm') is not None:
        nama_dpt_atm    = request.form.get('nama_dpt_atm')
    if request.form.get('rcc') is not None:
        rcc             = request.form.get('rcc')
    if request.form.get('nama_rcc') is not None:
        nama_rcc        = request.form.get('nama_rcc')
    if request.form.get('kd_depo') is not None:
        kd_depo         = request.form.get('kd_depo')
    if request.form.get('nama_depo') is not None:
        nama_depo       = request.form.get('nama_depo')
    if request.form.get('depo') is not None:
        depo            = request.form.get('depo')
    if request.form.get('kd_rcc') is not None:
        kd_rcc          = request.form.get('kd_rcc')
    if request.form.get('kd_group') is not None:
        kd_group          = request.form.get('kd_group')
    if request.form.get('kd_corporate') is not None:
        kd_corporate          = request.form.get('kd_corporate')
    if request.form.get('kd_cashpoint') is not None:
        kd_cashpoint          = request.form.get('kd_cashpoint')
    if request.form.get('aut') is not None:
        aut             = request.form.get('aut')
    if request.form.get('kode_bank') is not None:
        kode_bank       = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        nama_bank       = request.form.get('nama_bank')
    if request.form.get('email') is not None:
        email           = request.form.get('email')
    if request.form.get('email_verified') is not None:
        email_verified  = str(request.form.get('email_verified')).strip().upper()
    if email_verified not in ('Y', 'N'):
        email_verified = 'N'

    email_err = validate_user_email(email)
    if email_err:
        mydb.close()
        return json.dumps({'status': 'failed', 'message': email_err})

    email = email.strip()

    param = {
        'userid' : userid
        ,'xpassword' : xpassword
        ,'nama' : nama
        ,'edt' : edt
        ,'inputx' : inputx
        ,'inps' : inps
        ,'edps' : edps
        ,'tbl' : tbl
        ,'approved' : approved
        ,'atm' : atm
        ,'branch' : branch
        ,'commercial' : commercial
        ,'tgl_buka' : tgl_buka
        ,'tgl_aktif' : tgl_aktif
        ,'aktif_ps' : aktif_ps
        ,'status_ps' : status_ps
        ,'access' : access
        ,'posisi' : posisi
        ,'depot_comm' : depot_comm
        ,'nama_dpt_comm' : nama_dpt_comm
        ,'depot_atm' : depot_atm
        ,'nama_dpt_atm' : nama_dpt_atm
        ,'rcc' : rcc
        ,'nama_rcc' : nama_rcc
        ,'kd_depo' : kd_depo
        ,'nama_depo' : nama_depo
        ,'depo' : depo
        ,'kd_rcc' : kd_rcc
        ,'kd_group' : kd_group
        ,'kd_corporate' : kd_corporate
        ,'kd_cashpoint' : kd_cashpoint
        ,'aut' : aut
        ,'kode_bank' : kode_bank
        ,'nama_bank' : nama_bank
        ,'limit' : limit
        ,'email' : email
        ,'email_verified' : email_verified
    }
    query = """insert into login ( 
        userid,
        xpassword,
        nama,
        edt,
        inputx,
        inps,
        edps,
        tbl,
        approved,
        atm,
        branch,
        commercial,
        tgl_buka,
        tgl_aktif,
        aktif_ps,
        status_ps,
        access,
        posisi,
        depot_comm,
        nama_dpt_comm,
        depot_atm,
        nama_dpt_atm,
        rcc,
        nama_rcc,
        kd_depo,
        nama_depo,
        depo,
        kd_rcc,
        kd_group,
        kd_corporate,
        kd_cashpoint,
        aut,
        kode_bank,
        nama_bank,
        limmit,
        email,
        email_verified
        ) values(
        %(userid)s
        ,%(xpassword)s
        ,%(nama)s
        ,%(edt)s
        ,%(inputx)s
        ,%(inps)s
        ,%(edps)s
        ,%(tbl)s
        ,%(approved)s
        ,%(atm)s
        ,%(branch)s
        ,%(commercial)s
        ,%(tgl_buka)s
        ,%(tgl_aktif)s
        ,%(aktif_ps)s
        ,%(status_ps)s
        ,%(access)s
        ,%(posisi)s
        ,%(depot_comm)s
        ,%(nama_dpt_comm)s
        ,%(depot_atm)s
        ,%(nama_dpt_atm)s
        ,%(rcc)s
        ,%(nama_rcc)s
        ,%(kd_depo)s
        ,%(nama_depo)s
        ,%(depo)s
        ,%(kd_rcc)s
        ,%(kd_group)s
        ,%(kd_corporate)s
        ,%(kd_cashpoint)s
        ,%(aut)s
        ,%(kode_bank)s
        ,%(nama_bank)s
        ,%(limit)s
        ,%(email)s
        ,%(email_verified)s
    )"""

    print(query)
    
    try:
        mycursor.execute(query, param)
        print(mycursor._executed)
        mydb.commit()
        rc = mycursor.rowcount
        # #region agent log
        import json as _json, time as _time
        _log_payload = {
            'sessionId': '549cc7',
            'runId': 'user-insert',
            'hypothesisId': 'H2',
            'location': 'api_general_routes.py:user_insert_v2',
            'message': 'user_insert_success',
            'data': {'userid': userid, 'email_set': bool(email), 'email_verified': email_verified, 'rowcount': rc},
            'timestamp': int(_time.time() * 1000),
        }
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', 'a') as _f:
                _f.write(_json.dumps(_log_payload) + '\n')
        except Exception:
            pass
        # #endregion
    except Exception as e:
        mydb.rollback()
        mydb.close()
        # #region agent log
        import json as _json, time as _time
        _log_payload = {
            'sessionId': '549cc7',
            'runId': 'user-insert',
            'hypothesisId': 'H1',
            'location': 'api_general_routes.py:user_insert_v2',
            'message': 'user_insert_sql_error',
            'data': {'error': str(e), 'userid': userid},
            'timestamp': int(_time.time() * 1000),
        }
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', 'a') as _f:
                _f.write(_json.dumps(_log_payload) + '\n')
        except Exception:
            pass
        # #endregion
        return jsonify({'status': 'failed', 'error': str(e)}), 500
    
    #myresult = mycursor.fetchall()
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'
        if email and email_verified == 'N':
            try:
                activation_url = build_activation_url(userid, email)
                send_user_activation_email(email, userid, activation_url)
            except Exception:
                pass

    # Konversi list menjadi JSON
    res = {'status':stat}
    item_json = json.dumps(res)
    
    return (item_json)

#============================================================================
# 13. /api/v1/user_insert
#============================================================================
@api_general_routes.route('/api/v1/user_insert', methods=["POST"])
def user_insert():

    #print(request.form.get());
    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    userid = ''
    xpassword = ''
    nama = ''
    tgl_aktif = ''
    aktif_ps = ''
    status_ps = ''
    posisi = ''
    depot_comm = ''
    depot_atm = ''
    kd_depo = ''
    kd_rcc = ''
    kode_bank = ''
 
    nama_dpt_comm = ''
    
    
    nama_dpt_atm = ''
    rcc = ''
    nama_rcc = ''
    
    nama_depo = ''
    depo = ''
    
    aut = ''
    
    nama_bank = ''
    limit = ''


    if request.form.get('limit') is not None:
        limit          = str(request.form.get('limit')).replace('.', '')
    
    
    if request.form.get('userid') is not None:
        userid          = request.form.get('userid')
    
    if request.form.get('xpassword') is not None:
        xpassword       = request.form.get('xpassword')
    
    if request.form.get('nama') is not None:
        nama            = request.form.get('nama')
    
    edt             = '' #request.form.get('edt')
    inputx          = '' #request.form.get('inputx')
    inps            = '' #request.form.get('inps')
    edps            = '' #request.form.get('edps')
    tbl             = '' #request.form.get('tbl')
    approved        = '' #request.form.get('approved')
    atm             = '' #request.form.get('atm')
    branch          = '' #request.form.get('branch')
    commercial      = '' #request.form.get('commercial')
    tgl_buka        = '' #request.form.get('tgl_buka')
    
    access          = ''
    
    if request.form.get('tgl_aktif') is not None:
        tgl_aktif       = request.form.get('tgl_aktif')
    
    if request.form.get('aktif_ps') is not None:
        aktif_ps        = request.form.get('aktif_ps')
    
    if request.form.get('status_ps') is not None:
        status_ps       = request.form.get('status_ps')
    
  
    if request.form.get('posisi') is not None:
        posisi          = request.form.get('posisi')
    
    if request.form.get('depot_comm') is not None:
        depot_comm      = request.form.get('depot_comm')
    
    if request.form.get('nama_dpt_comm') is not None:
        nama_dpt_comm   = request.form.get('nama_dpt_comm')
    
    if request.form.get('depot_atm') is not None:
        depot_atm       = request.form.get('depot_atm')
    
    if request.form.get('nama_dpt_atm') is not None:
        nama_dpt_atm    = request.form.get('nama_dpt_atm')
    
    if request.form.get('rcc') is not None:
        rcc             = request.form.get('rcc')
    
    if request.form.get('nama_rcc') is not None:
        nama_rcc        = request.form.get('nama_rcc')
    
    if request.form.get('kd_depo') is not None:
        kd_depo         = request.form.get('kd_depo')
    
    if request.form.get('nama_depo') is not None:
        nama_depo       = request.form.get('nama_depo')
    
    if request.form.get('depo') is not None:
        depo            = request.form.get('depo')
    
    if request.form.get('kd_rcc') is not None:
        kd_rcc          = request.form.get('kd_rcc')
    
    if request.form.get('aut') is not None:
        aut             = request.form.get('aut')
    
    if request.form.get('kode_bank') is not None:
        kode_bank       = request.form.get('kode_bank')
    
    if request.form.get('nama_bank') is not None:
        nama_bank       = request.form.get('nama_bank')
    
   
    
    query = """insert into login ( 
        userid,
        xpassword,
        nama,
        edt,
        inputx,
        inps,
        edps,
        tbl,
        approved,
        atm,
        branch,
        commercial,
        tgl_buka,
        tgl_aktif,
        aktif_ps,
        status_ps,
        access,
        posisi,
        depot_comm,
        nama_dpt_comm,
        depot_atm,
        nama_dpt_atm,
        rcc,
        nama_rcc,
        kd_depo,
        nama_depo,
        depo,
        kd_rcc,
        aut,
        kode_bank,
        nama_bank,
        limmit 
        ) values(
        '"""+userid+"""'
        ,'"""+xpassword+"""'
        ,'"""+nama+"""'
        ,'"""+edt+"""'
        ,'"""+inputx+"""'
        ,'"""+inps+"""'
        ,'"""+edps+"""'
        ,'"""+tbl+"""'
        ,'"""+approved+"""'
        ,'"""+atm+"""'
        ,'"""+branch+"""'
        ,'"""+commercial+"""'
        ,'"""+tgl_buka+"""'
        ,'"""+tgl_aktif+"""'
        ,'"""+aktif_ps+"""'
        ,'"""+status_ps+"""'
        ,'"""+access+"""'
        ,'"""+posisi+"""'
        ,'"""+depot_comm+"""'
        ,'"""+nama_dpt_comm+"""'
        ,'"""+depot_atm+"""'
        ,'"""+nama_dpt_atm+"""'
        ,'"""+rcc+"""'
        ,'"""+nama_rcc+"""'
        ,'"""+kd_depo+"""'
        ,'"""+nama_depo+"""'
        ,'"""+depo+"""'
        ,'"""+kd_rcc+"""'
        ,'"""+aut+"""'
        ,'"""+kode_bank+"""'
        ,'"""+nama_bank+"""'
        ,'"""+limit+"""'
    )"""

    print(query)
    
    mycursor.execute(query)
    mydb.commit()
    
    #myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Konversi list menjadi JSON
    res = {'status':stat}
    item_json = json.dumps(res)
    
    return (item_json)

#============================================================================
# 14. /api/v1/user_update
#============================================================================
@api_general_routes.route('/api/v1/user_update', methods=["POST"])
def user_update():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    password = ""

    userid          = request.form.get('userid')
    xpassword       = request.form.get('xpassword')
    nama            = request.form.get('nama')
#    edt             = request.form.get('edt')
#    inputx          = request.form.get('inputx')
#    inps            = request.form.get('inps')
#    edps            = request.form.get('edps')
#    tbl             = request.form.get('tbl')
#    approved        = request.form.get('approved')
#    atm             = request.form.get('atm')
#    branch          = request.form.get('branch')
#    commercial      = request.form.get('commercial')
#    tgl_buka        = request.form.get('tgl_buka')
    tgl_aktif       = request.form.get('tgl_aktif')
    aktif_ps        = request.form.get('aktif_ps')
    status_ps       = request.form.get('status_ps')
#    access          = request.form.get('access')
    posisi          = request.form.get('posisi')
    depot_comm      = request.form.get('depot_comm')
#    nama_dpt_comm   = request.form.get('nama_dpt_comm')
    depot_atm       = request.form.get('depot_atm')
#    nama_dpt_atm    = request.form.get('nama_dpt_atm')
#    rcc             = request.form.get('rcc')
#    nama_rcc        = request.form.get('nama_rcc')
    kd_depo         = request.form.get('kd_depo')
#    nama_depo       = request.form.get('nama_depo')
    depo            = request.form.get('depo')
    kd_rcc          = request.form.get('kd_rcc')
    last_session          = request.form.get('last_session')
    limit           = request.form.get('limit')
    email           = request.form.get('email')
    email_verified  = str(request.form.get('email_verified') or 'N').strip().upper()
    if email_verified not in ('Y', 'N'):
        email_verified = 'N'
    if limit is not None:
        limit = str(limit).replace('.', '')

    email_err = validate_user_email(email)
    if email_err:
        mydb.close()
        return json.dumps({'status': 'failed', 'message': email_err})

    email = (email or '').strip()

    if (xpassword != ""): 
        password = "xpassword = '"+str(xpassword or "")+"',"
    
    query = f"""
    UPDATE login SET 
        {password}
        nama        = '{str(nama or "")}',
        tgl_aktif   = '{str(tgl_aktif or "")}',
        aktif_ps    = '{str(aktif_ps or "")}',
        status_ps   = '{str(status_ps or "")}',
        posisi      = '{str(posisi or "")}',
        depot_comm  = '{str(depot_comm or "")}',
        depot_atm   = '{str(depot_atm or "")}',
        kd_depo     = '{str(kd_depo or "")}',
        depo        = '{str(depo or "")}',
        kd_rcc      = '{str(kd_rcc or "")}',
        last_session      = '{str(last_session or "")}',
        limmit      = '{str(limit or "")}',
        email       = '{str(email or "")}',
        email_verified = '{str(email_verified or "N")}'
    WHERE userid = '{str(userid or "")}'
"""
    print("============================================= UPDATE ")
    print(query)
    mycursor.execute(query)
    mydb.commit()
    
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    # #region agent log
    import json as _json, time as _time
    _log_payload = {
        'sessionId': '549cc7',
        'runId': 'user-update',
        'hypothesisId': 'H3',
        'location': 'api_general_routes.py:user_update',
        'message': 'user_update_executed',
        'data': {'userid': userid, 'email_set': bool(email), 'email_verified': email_verified, 'rowcount': rc},
        'timestamp': int(_time.time() * 1000),
    }
    try:
        with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', 'a') as _f:
            _f.write(_json.dumps(_log_payload) + '\n')
    except Exception:
        pass
    # #endregion
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Konversi list menjadi JSON
    res = {'status':stat}
    item_json = json.dumps(res)
    print(item_json)
    return (item_json)

#============================================================================
# 15. /api/v1/user_delete
#============================================================================
@api_general_routes.route("/api/v1/user_delete", methods=["POST"])
def user_delete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    userid = ""
    if request.form.get('userid') is not None:
        userid = request.form.get('userid')

    params = {
        '_userid': userid
    }
    query = """
        delete from login where userid = %(_userid)s
    """
   
    mycursor.execute(query, params)
    mydb.commit()
    #print(mycursor._executed)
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
# 2. /api/v1/user_detail
#============================================================================
@api_general_routes.route('/api/v1/user_detail', methods=["GET"])
def userDetail():
    
    userid   = ""

    if request.args.get('userid') is not None:
        userid = request.args.get('userid')
    

    queryWhere = " AND us.userid = '"+userid+"'"

    query = """
        SELECT 
        us.userid,
        us.xpassword,
        us.nama,
        us.edt,
        us.inputx,
        us.inps,
        us.edps,
        us.tbl,
        us.approved,
        us.atm,
        us.branch,
        us.commercial,
        us.tgl_buka,
        us.tgl_aktif,
        us.aktif_ps,
        us.status_ps,
        us.access,
        us.posisi,
        us.depot_comm,
        us.nama_dpt_comm,
        us.depot_atm,
        us.nama_dpt_atm,
        us.rcc,
        us.nama_rcc,
        us.kd_depo,
        us.nama_depo,
        us.depo,
        us.kd_rcc,
        us.aut,
        us.kode_bank,
        us.nama_bank,
        us.limmit ,
        us.last_session,
        us.email,
        us.email_verified

        FROM 
            login us
        
        WHERE
			1=1
            """+queryWhere+""" 
        """
            # WHERE tanggal user dkk
    

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mycursor.execute(query)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'userid' : str(row[0])
            ,'xpassword' : str(row[1])
            ,'nama' : str(row[2])
            ,'edt' : str(row[3])
            ,'inputx' : str(row[4])
            ,'inps' : str(row[5])
            ,'edps' : str(row[6])
            ,'tbl' : str(row[7])
            ,'approved' : str(row[8])
            ,'atm' : str(row[9])
            ,'branch' : str(row[10])
            ,'commercial' : str(row[11])
            ,'tgl_buka' : str(row[12])
            ,'tgl_aktif' : str(row[13])
            ,'aktif_ps' : str(row[14])
            ,'status_ps' : str(row[15])
            ,'access' : str(row[16])
            ,'posisi' : str(row[17])
            ,'depot_comm' : str(row[18])
            ,'nama_dpt_comm' : str(row[19])
            ,'depot_atm' : str(row[20])
            ,'nama_dpt_atm' : str(row[21])
            ,'rcc' : str(row[22])
            ,'nama_rcc' : str(row[23])
            ,'kd_depo' : str(row[24])
            ,'nama_depo' : str(row[25])
            ,'depo' : str(row[26])
            ,'kd_rcc' : str(row[27])
            ,'aut' : str(row[28])
            ,'kode_bank' : str(row[29])
            ,'nama_bank' : str(row[20])
            ,'limmit' : str(row[31])
            ,'last_session' : None if row[32] is None else str(row[32])
            ,'email' : '' if row[33] is None else str(row[33])
            ,'email_verified' : '' if row[34] is None else str(row[34])
            
            
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)    
    
#============================================================================
# 13. /api/v1/setting/denom_emisi
#============================================================================
@api_general_routes.route('/api/v1/denom_emisi', methods=["GET"])
def get_denom_emisi():

    var = ''
    print(request.args.get('denom'))
    print(request.args.get('type'))
     
    if request.args.get('denom') is not None:
        var = var + " AND denom='"+request.args.get('denom')+"'"
        
    if request.args.get('type') is not None:
        var = var + " AND type='"+request.args.get('type')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select tahun FROM tbl_denom 
where 1=1 """+var+""" """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'tahun' : row[0]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    
    
    


#============================================================================
# 13. /api/v1/setting/denom_emisi
#============================================================================
@api_general_routes.route('/api/v1/vault_unsorted', methods=["GET"])
def get_vault_unsorted():

    var = ''
    
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var_fs_depot_id = request.args.get('fs_depot_id') 
        #var = var + " AND FS_DEPOT_ID='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('fs_depot_id') is not None:
        var_pjpur = request.args.get('fs_depot_id')
        
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
        
        
        
        
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom_id=" + request.args.get('denom')
    
 
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mydb.commit()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ SELECT cust_id, fs_depot_id,denom_id, sum(lembar) as lembar, sum(total_angkut) as total_angkut FROM 
    
    (
        
        select 
            a.Cust_ID
            , a.FS_DEPOT_ID
            , a.Denom_Id
            , a.Uang_Angkut/a.Denom_Id as lembar 
            , a.Uang_Angkut as total_angkut 
               from  tbl_grp_aut_atm_dev a 
                LEFT JOIN tbl_mapping b 
                ON b.PJPUR = a.FS_DEPOT_ID
    where a.sts_sortasi is null and a.sts_terima = 2 AND (b.KODE_RCC = '"""+var_kd_rcc+"""' OR b.KODE_DEPO= '"""+var_kd_depo+"""') 
    
     
    
    UNION 
    SELECT 
     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,Denom_Id
                    ,PCS as lembar
                    ,AMOUNT as Uang_Angkut
                    FROM tbl_hasil_selisih_atm b 
                    LEFT JOIN tbl_mapping c 
                ON c.PJPUR = b.Dept1_ID 
                 WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') AND (c.KODE_RCC = '"""+var_kd_rcc+"""' OR c.KODE_DEPO= '"""+var_kd_depo+"""') 
     
     
    
                 
    ) X               
    WHERE 1=1 """+var+"""
    group by X.Cust_ID, X.FS_DEPOT_ID, X.Denom_Id 
    
    
     """
    elif var_posisi == 'BANK' : 
        query = """SELECT cust_id, fs_depot_id,denom_id, sum(lembar) as lembar, sum(total_angkut) as total_angkut FROM 
    
    (
    select Cust_ID, FS_DEPOT_ID, Denom_Id, Uang_Angkut/Denom_Id as lembar , Uang_Angkut as total_angkut from  tbl_grp_aut_atm_dev
    where sts_sortasi is null and sts_terima = 2 AND cust_id = '"""+var_kode_bank+"""'
    UNION 
     SELECT  
                     
                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,Denom_Id
                    ,PCS as lembar
                    ,AMOUNT as Uang_Angkut
                    FROM tbl_hasil_selisih_atm
                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') AND cust_id =  '"""+var_kode_bank+"""'
    ) X               
    group by X.Cust_ID, X.FS_DEPOT_ID, X.Denom_Id 
     """
    
    elif var_posisi == 'PJPUR' : 
        query = """
        SELECT cust_id, fs_depot_id,denom_id, sum(lembar) as lembar, sum(total_angkut) as total_angkut FROM 
    
    (
    select Cust_ID, FS_DEPOT_ID, Denom_Id, Uang_Angkut/Denom_Id as lembar , Uang_Angkut as total_angkut from  tbl_grp_aut_atm_dev
    where sts_sortasi is null and sts_terima = 2 AND fs_depot_id = '"""+var_pjpur+"""'
    UNION 
     SELECT  
                     
                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,Denom_Id
                    ,PCS as lembar
                    ,AMOUNT as Uang_Angkut
                    FROM tbl_hasil_selisih_atm
                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') AND dept1_id =  '"""+var_pjpur+"""'
    ) X               
    group by X.Cust_ID, X.FS_DEPOT_ID, X.Denom_Id 
        
     """

    
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'LEMBAR' : row[3]
            ,'UNSORTED' : row[4]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   







#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sorted', methods=["GET"])
def get_vault_sorted():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    #if request.args.get('fs_depot_id') is not None:
    #    var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
    
    
    #print('>>>>',request.args.get('emisi'), request.args.get('kd_rcc'))
    
    
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom=" + request.args.get('denom')
    
    if request.args.get('kualitas') is not None:
        if request.args.get('kualitas') != 'all':
            var = var + " and kualitas='" + request.args.get('kualitas') + "'"
    
    if request.args.get('emisi') is not None:
        if request.args.get('emisi') != 'all':
            var = var + " and emisi=" + request.args.get('emisi')
    
    if request.args.get('modul') is not None:   
        var_modul = request.args.get('modul')
  
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ 
                SELECT * FROM (
                select 
                    a.bank
                    , a.pjpur
                    ,denom
                    , 'Notes'
                    , a.emisi
                    , a.kualitas
                    ,SUM(a.pcs) as pcs
                    ,SUM(a.amount) as amount
                from """+var_modul+""" a 
                LEFT JOIN tbl_mapping b
                ON b.PJPUR = a.PJPUR
  
                WHERE 1=1 AND (b.KODE_RCC =  '"""+var_kd_rcc+"""' OR b.KODE_DEPO =  '"""+var_kd_depo+"""')
                group by a.bank, a.pjpur,a.denom,a.emisi, a.kualitas  
                ORDER BY a.DENOM ASC) X WHERE X.pcs !=0 """+var+"""
                 """
    elif var_posisi == 'BANK' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  AND bank = '"""+var_kode_bank+"""'
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """

    elif var_posisi == 'PJPUR' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  """+var+"""
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """
    
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    




#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sorted_v2', methods=["GET"])
def get_vault_sorted_v2():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND DEPT1_ID='"+request.args.get('fs_depot_id')+"'"
        
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select 
            CUST_ID 
            , DEPT1_ID 
            , DENOM
            , type
            , EMISI
            , KUALITAS
            , PCS
            , AMOUNT
            from tbl_saldo_khasanah_atm tska 
            WHERE 1=1  """+var+""" 
            ORDER BY DENOM ASC
             """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   





 

             

#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sisa_atm', methods=["GET"])
def get_vault_sisa_atm():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ 
            select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
            from tbl_saldo_sisa_kas_atm_trx
            WHERE 1=1 and pcs != 0  """+var+""" 
            group by bank, pjpur,denom,emisi, kualitas  
            ORDER BY DENOM ASC
            """
             
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   


     
#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sisa_atm_v2', methods=["GET"])
def get_vault_sisa_atm_v2():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND DEPT1_ID='"+request.args.get('fs_depot_id')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select 
                CUST_ID 
                , DEPT1_ID 
                , DENOM
                , type
                , EMISI
                , KUALITAS
                , PCS
                , AMOUNT
                from tbl_saldo_sisa_kas_atm 
                WHERE 1=1  """+var+""" 
                ORDER BY DENOM ASC
                 """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   













#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sorted_denom', methods=["GET"])
def get_vault_sorted_denom():

    var = ''
    query = ''
    print(request.args.get('fs_depot_id'))
    print('=====================> VAULT : '+request.args.get('vault'))
    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('vault') is not None:
        post_vault = request.args.get('vault')
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if post_vault == '3':
        query = """
        select
                    a.bank
                    , a.pjpur
                    , a.DENOM
                    , 'Notes' as notes
                    , a.EMISI
                    , a.KUALITAS
                    , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
                    , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
                    from 
                    (
                    select bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount from 
                    tbl_saldo_khasanah_atm_trx 
                     WHERE 1=1 and pcs!=0
                        and pjpur = '"""+post_fs_depot_id+"""'
                        and denom = '"""+post_denom_id+"""'
                    group by bank, pjpur, denom,emisi, kualitas
                    )a
                    left join (
                        select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm
                        where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
                        and denom_id = '"""+post_denom_id+"""'
                        GROUP by pjpur, denom_id, emisi, kualitas
                    ) b
                    on a.pjpur = b.pjpur
                    and a.denom = b.denom_id
                    and a.emisi = b.emisi
                    and a.kualitas = b.kualitas
                    ORDER BY a.DENOM ASC
                    """
    elif post_vault == '4':
        query = """
        select
                    a.bank
                    , a.pjpur
                    , a.DENOM
                    , 'Notes' as notes
                    , a.EMISI
                    , a.KUALITAS
                    , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
                    , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
                    from 
                    (
                    select bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount from 
                    tbl_saldo_sisa_kas_atm_trx 
                     WHERE 1=1 and pcs!=0
                        and pjpur = '"""+post_fs_depot_id+"""'
                        and denom = '"""+post_denom_id+"""'
                    group by bank, pjpur, denom,emisi, kualitas
                    )a
                    left join (
                        select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm
                        where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
                        and denom_id = '"""+post_denom_id+"""'
                        GROUP by pjpur, denom_id, emisi, kualitas
                    ) b
                    on a.pjpur = b.pjpur
                    and a.denom = b.denom_id
                    and a.emisi = b.emisi
                    and a.kualitas = b.kualitas
                    ORDER BY a.DENOM ASC
                    """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   





#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sorted_denom_kancako', methods=["GET"])
def get_vault_sorted_denom_kancako():

    var = ''
    query = ''
    print(request.args.get('fs_depot_id'))
    print('=====================> VAULT : '+request.args.get('vault'))
    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('vault') is not None:
        post_vault = request.args.get('vault')
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if post_vault == '3':
        query = """
        
        
 select
                    a.bank
                    , a.pjpur
                    , a.DENOM
                    , 'Notes' as notes
                    , a.EMISI
                    , a.KUALITAS
                    , a.PCS - (IFNULL(a.HOLD,0)/a.denom)- (IFNULL(a.HOLD2,0)/a.denom) as pcs
                    , a.AMOUNT - IFNULL( a.HOLD,0) - IFNULL( a.HOLD2,0) as amount
                    from 
                    (
                    
                    select b.bank, b.pjpur, b.denom, b.emisi, b.kualitas, SUM(b.pcs) as pcs, SUM(b.amount) as amount, SUM(c.nominal) as hold, SUM(d.nominal) as hold2  from 
                    (SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_khasanah_atm_trx  GROUP BY bank, pjpur, denom, emisi, kualitas  ) b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '03' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
    
    
    
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
    
    
                     WHERE 1=1 and pcs!=0
                   and b.pjpur = '"""+post_fs_depot_id+"""'
                        and b.denom = '"""+post_denom_id+"""'
                    group by b.bank, b.pjpur, b.denom,b.emisi, b.kualitas
                    )a
                    ORDER BY a.DENOM ASC """
                    
    elif post_vault == '4':
        query = """
        select
                    a.bank
                    , a.pjpur
                    , a.DENOM
                    , 'Notes' as notes
                    , a.EMISI
                    , a.KUALITAS
                    , a.PCS - (IFNULL(a.HOLD,0)/a.denom) - (IFNULL(a.HOLD2,0)/a.denom) as pcs
                    , a.AMOUNT - IFNULL( a.HOLD,0) - IFNULL( a.HOLD2,0) as amount
                    from 
                    (
                    select b.bank, b.pjpur, b.denom, b.emisi, b.kualitas, SUM(b.pcs) as pcs, SUM(b.amount) as amount, SUM(c.nominal) as hold, SUM(d.nominal) as hold2 from 
                    (SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_sisa_kas_atm_trx  GROUP BY bank, pjpur, denom, emisi, kualitas   ) b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
    
    
    
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
    
                     WHERE 1=1 and pcs!=0
                         and b.pjpur = '"""+post_fs_depot_id+"""'
                        and b.denom = '"""+post_denom_id+"""'
                    group by b.bank, b.pjpur, b.denom,b.emisi, b.kualitas
                    )a
                    ORDER BY a.DENOM ASC 
                    """
                    
    elif post_vault == 'BATAL ISI ATM':
        query = """
               
        SELECT 
        
        '' as bank
                    , A.DEPOT_ID
                    , A.DENOM_ID
                    , 'Notes' as notes
                    , '' AS EMISI
                    , '' AS KUALITAS
                    , (A.BATAL_ISI - IFNULL(B.BATAL_ISI, 0)) / A.DENOM_ID as pcs
                    , (A.BATAL_ISI - IFNULL(B.BATAL_ISI, 0))  as amount
       
        FROM 
        (
        #TOTAL BATAL ISI
        SELECT DEPOT_ID , DENOM AS DENOM_ID, SUM(Nominal_Setuju) AS BATAL_ISI  FROM 
        tbl_master_order_atm 
        WHERE Status_Order = 'Rejected2'
        GROUP BY DEPOT_ID, DENOM
        ) A 
        LEFT JOIN 
        (
        #PENGISIAN BATAL ISI 
        SELECT X.PJPUR , DENOM_ID, SUM(X.Nominal) AS BATAL_ISI  FROM 
        (SELECT PJPUR,DENOM_ID, NOMINAL FROM tbl_isi_atm_c WHERE sumber = 'BATAL ISI ATM'
        ) X 
        GROUP BY PJPUR, DENOM_ID -- SELECT  * FROM tbl_isi_atm_c
        ) B 
        ON B.PJPUR = A.DEPOT_ID AND B.DENOM_ID = A.DENOM_ID 
        LEFT JOIN (select servicer,depot_id,KODE_RCC, KODE_DEPO from tbl_mapping_pjpur ) T
        ON T.depot_id = A.DEPOT_ID
        WHERE 1=1 
        AND A.DEPOT_ID = '"""+post_fs_depot_id+"""'
                    """
    elif post_vault == 'IDLE VAULT SORTED': 
        query = """
               
        SELECT 
        			'' as bank
                    , A.DEPOT_ID
                    , A.DENOM
                    , 'Notes' as notes
                    , '' AS EMISI
                    , '' AS KUALITAS
                    , (Y.VAULT - (A.BATAL_ISI - IFNULL(B.BATAL_ISI, 0))) / A.DENOM as pcs
                    , Y.VAULT - (A.BATAL_ISI - IFNULL(B.BATAL_ISI, 0))  as amount
		  FROM 
	    
	    (
	    	SELECT pjpur, denom, SUM(amount) VAULT FROM tbl_saldo_khasanah_atm_trx 
	    	GROUP BY pjpur, denom
	    ) Y
	    
	    LEFT JOIN 
        (
        #TOTAL BATAL ISI
        SELECT DEPOT_ID ,DENOM,  SUM(Nominal_Setuju) AS BATAL_ISI  FROM 
        tbl_master_order_atm 
        WHERE Status_Order = 'Rejected2'
        GROUP BY DEPOT_ID, DENOM 
        ) A 
        ON Y.pjpur = A.DEPOT_ID AND Y.denom = A.DENOM
        LEFT JOIN 
        (
        #PENGISIAN BATAL ISI 
        SELECT X.PJPUR , X.DENOM_ID, SUM(X.Nominal) AS BATAL_ISI  FROM 
        (SELECT PJPUR, DENOM_ID, NOMINAL FROM tbl_isi_atm_c WHERE sumber = 'BATAL ISI ATM'
        ) X 
        GROUP BY PJPUR , DENOM_ID
        ) B 
        ON B.PJPUR = A.DEPOT_ID AND B.DENOM_ID  = A.DENOM 
        LEFT JOIN (select servicer,depot_id,KODE_RCC, KODE_DEPO from tbl_mapping_pjpur ) T
        ON T.depot_id = A.DEPOT_ID
        WHERE 1=1 
        AND Y.pjpur = '"""+post_fs_depot_id+"""'
                    """
                    
                    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   










#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sorted_denom_v2', methods=["GET"])
def get_vault_sorted_denom_v2():

    var = ''
    query = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('vault'))
    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('vault') is not None:
        post_vault = request.args.get('vault')
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    query = """ select 
                a.CUST_ID 
                , a.DEPT1_ID 
                , a.DENOM
                , a.type
                , a.EMISI
                , a.KUALITAS
                , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
                , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
                from tbl_saldo_khasanah_atm a 
                left join (
                    select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm 
                    where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
                    and denom_id = '"""+post_denom_id+"""'
                    GROUP by pjpur, denom_id, emisi, kualitas
                ) b 
                on a.DEPT1_ID = b.pjpur
                and a.denom = b.denom_id
                and a.emisi = b.emisi
                and a.kualitas = b.kualitas
                
                WHERE 1=1 
                    and a.dept1_id = '"""+post_fs_depot_id+"""'
                    and a.denom = '"""+post_denom_id+"""'

                ORDER BY a.DENOM ASC
                 """
                 
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   





#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sorted_denom_emisi', methods=["GET"])
def get_vault_sorted_denom_emisi():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('emisi') is not None:
        post_emisi = request.args.get('emisi')
      
    if request.args.get('kualitas') is not None:
        post_kualitas = request.args.get('kualitas')
    
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    
    query = """
     
            select
            a.bank
            , a.pjpur
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
            , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
            , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
            from (
            select bank, pjpur, denom, 'Notes' as type ,emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount from tbl_saldo_khasanah_atm_trx
            WHERE pcs != 0
            group by bank, pjpur, denom,emisi, kualitas
            )a
                left join (
                select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm
                where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
                and denom_id = '"""+post_denom_id+"""'
                and emisi = '"""+post_emisi+"""'
                and kualitas = '"""+post_kualitas+"""'
            ) b
            on a.pjpur = b.pjpur
            and a.denom = b.denom_id
            and a.emisi = b.emisi
            and a.kualitas = b.kualitas

            WHERE 1=1
                and a.pjpur = '"""+post_fs_depot_id+"""'
                and a.denom = '"""+post_denom_id+"""'
                and a.emisi = '"""+post_emisi+"""'
                and a.kualitas = '"""+post_kualitas+"""'
            ORDER BY a.DENOM ASC
    """
    
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   







#============================================================================
# 13. /api/v1/rekomendasi
#============================================================================
@api_general_routes.route('/api/v1/rekomendasi', methods=["GET"])
def get_rekomendasi():

    var = ''
    cashp_id = ''
    due_date = ''
    

    if request.args.get('cashp_id') is not None:
        cashp_id = request.args.get('cashp_id')
    
    if request.args.get('due_date') is not None:
        due_date = request.args.get('due_date')
      

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    
    query = """SELECT cashp_id, due_date, rec_date, total_amount  FROM joc_recomtot 
            WHERE cashp_id  = '"""+cashp_id+"""' AND due_date  = '"""+due_date+"""' """
    
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CASHP_ID' : row[0]
            ,'DUE_DATE' : row[1]
            ,'REC_DATE' : row[2]
            ,'TOTAL_AMOUNT' : row[3]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)  







#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sorted_denom_emisi_kancako', methods=["GET"])
def get_vault_sorted_denom_emisi_kancako():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('emisi') is not None:
        post_emisi = request.args.get('emisi')
      
    if request.args.get('kualitas') is not None:
        post_kualitas = request.args.get('kualitas')
        
    if request.args.get('bank') is not None:
        post_bank = request.args.get('bank')
    
    if request.args.get('vault') is not None:
        post_vault = request.args.get('vault')
    
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if post_vault == '3':
        query = """
        
        
                    
 select
            a.bank
            , a.pjpur
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
			 , a.PCS - (IFNULL(a.HOLD,0)/a.denom) - (IFNULL(a.HOLD2,0)/a.denom)as pcs
            , a.AMOUNT - IFNULL( a.HOLD,0) - IFNULL(a.HOLD2,0) as amount
            from (
            
            
            
            select b.bank, b.pjpur, b.denom,'Notes' as type, b.emisi, b.kualitas, SUM(b.pcs) as pcs, SUM(b.amount) as amount, SUM(c.nominal) as hold, SUM(d.nominal) as hold2 from 
                    (SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_khasanah_atm_trx  GROUP BY bank, pjpur, denom, emisi, kualitas  ) b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '03' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
                
	
	     
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
	WHERE 1=1 and pcs!=0
                    group by b.bank, b.pjpur, b.denom,b.emisi, b.kualitas
                    
                    
            )a
            WHERE 1=1
                and a.pjpur = '"""+post_fs_depot_id+"""'
                and a.denom = '"""+post_denom_id+"""'
                and a.emisi = '"""+post_emisi+"""'
                and a.kualitas = '"""+post_kualitas+"""'
                
                
            ORDER BY a.DENOM ASC
            
            
    """
    #and a.bank = '"""+post_bank+"""'
    
    elif post_vault == '4':
        query = """
     
                  
 select
            a.bank
            , a.pjpur
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
			 , a.PCS - (IFNULL(a.HOLD,0)/a.denom) - (IFNULL(a.HOLD2,0)/a.denom)as pcs
            , a.AMOUNT - IFNULL( a.HOLD,0)- IFNULL(a.HOLD2,0) as amount
            from (
            
            
           select b.bank, b.pjpur, b.denom,'Notes' as type, b.emisi, b.kualitas, b.pcs as pcs, b.amount as amount, c.nominal as hold, d.nominal as hold2 from 
                    (
                    SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_sisa_kas_atm_trx GROUP BY bank, pjpur, denom, emisi, kualitas  )b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '03' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
    
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
                     WHERE 1=1 and pcs!=0
                    
            )a
            WHERE 1=1
                and a.pjpur = '"""+post_fs_depot_id+"""'
                and a.denom = '"""+post_denom_id+"""'
                and a.emisi = '"""+post_emisi+"""'
                and a.kualitas = '"""+post_kualitas+"""'
                
                
            ORDER BY a.DENOM ASC
            
            
    """
    #and a.bank = '"""+post_bank+"""'
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()


 
    
    
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   







#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sorted_denom_emisi_v2', methods=["GET"])
def get_vault_sorted_denom_emisi_v2():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('emisi') is not None:
        post_emisi = request.args.get('emisi')
      
    if request.args.get('kualitas') is not None:
        post_kualitas = request.args.get('kualitas')
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ 
    
        select 
            a.CUST_ID 
            , a.DEPT1_ID 
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
            , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
            , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
            from tbl_saldo_khasanah_atm a 
      		left join (
            	select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm 
            	where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
            	and denom_id = '"""+post_denom_id+"""'
            	and emisi = '"""+post_emisi+"""'
            	and kualitas = '"""+post_kualitas+"""'
            ) b 
            on a.DEPT1_ID = b.pjpur
            and a.denom = b.denom_id
            and a.emisi = b.emisi
            and a.kualitas = b.kualitas
            
            WHERE 1=1 
            	and a.dept1_id = '"""+post_fs_depot_id+"""'
            	and a.denom = '"""+post_denom_id+"""'
            	and a.emisi = '"""+post_emisi+"""'
            	and a.kualitas = '"""+post_kualitas+"""'
            ORDER BY a.DENOM ASC
            
             """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   





#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/check_reject', methods=["GET"])
def get_check_reject():

    var = ''
    print(request.args.get('referenc_master'))

    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
    

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select Kode_Cassette 
            from tbl_isi_atm tska 
            WHERE 1=1 AND Type_Cassette='Cassette Reject' """+var+""" 
             """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'kode_cassette' : row[0]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   








#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/check_reject_crm', methods=["GET"])
def get_check_reject_crm():

    var = ''
    print(request.args.get('referenc_master'))

    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
    

    mydb = connect_to_database()
    mycursor = mydb.cursor()
     
    query = """ select Kode_Cassette 
            from tbl_isi_crm tska  
            WHERE 1=1 AND Type_Cassette='Cassette Reject' """+var+""" 
             """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'kode_cassette' : row[0]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   







#============================================================================
# 13. /api/v1/setting/dashboard
#============================================================================
@api_general_routes.route('/api/v1/dashboard', methods=["GET"])
def get_dashboard():

    print(request.args.get('fs_depot_id'))
    
    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''

    if request.args.get('fs_depot_id') is not None:
        var_pjpur = request.args.get('fs_depot_id')
        
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mydb.commit()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """
    select
        IFNULL(TX.bank,0)
        , IFNULL(TX.kode_depo,0)
        , IFNULL(T1.vault_unsorted,0)
        , IFNULL(T2.vault_sorted,0)
        , IFNULL(T3.vault_sisa_kas,0)
        , IFNULL(T4.nominal_selisih_lebih,0)
        , IFNULL(T4.trx_selisih_lebih,0)
    , IFNULL(T5.nominal_selisih_kurang,0)
    , IFNULL(T5.trx_selisih_kurang,0)
    , IFNULL(T6.nominal_pengisian,0)
    , IFNULL(T7.nominal_sisa_kas,0)
    , IFNULL(T8.nominal_kas_keluar,0)
    , IFNULL(T9.nominal_pindah_vault,0)
    from
     (select 'BNI' as bank,  '"""+var_kd_rcc+"""' as kode_rcc,'"""+var_kd_depo+"""' as kode_depo) TX

    left join
    -- VAULT UNSORTED
    (

    select x.kode_depo, x.kode_rcc,x.cust_id as bank, SUM(x.uang_angkut) as vault_unsorted
    from
    (
    select a.Cust_ID, a.FS_DEPOT_ID,a.Uang_Angkut, b.kode_rcc, b.kode_depo from
    tbl_grp_aut_atm_dev a left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.FS_DEPOT_ID
    where a.sts_sortasi is null and a.sts_terima = 2

    UNION

      SELECT

                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,AMOUNT as Uang_Angkut
                    ,b.kode_rcc
                    ,b.kode_depo
                    FROM tbl_hasil_selisih_atm a
                    left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.Dept1_id

                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak')


    ) x
    group by x.kode_depo, x.kode_rcc,x.cust_id
    ) T1
    on T1.kode_depo = TX.KODE_DEPO OR  T1.kode_depo = TX.KODE_RCC

    left join
    (
    SELECT x.kode_depo, x.kode_rcc,x.bank,SUM(x.amount) as vault_sorted FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_khasanah_atm_trx a left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur
    ) x
    group by x.kode_depo, x.kode_rcc,x.bank
    ) T2
    on T2.kode_depo = TX.KODE_DEPO OR  T2.kode_rcc = TX.KODE_RCC

    left join
    (
    -- VAULT SISA KAS ATM
    SELECT x.kode_depo, x.kode_rcc, x.bank, SUM(x.amount) as vault_sisa_kas FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_sisa_kas_atm_trx a left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur
    ) x
    group by x.kode_depo, x.kode_rcc, x.bank
    ) T3
    on T3.kode_depo = TX.KODE_DEPO OR  T3.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Selisih lebih
    select b.KODE_DEPO, b.KODE_RCC, cust_id as bank, SUM(amount) as nominal_selisih_lebih, COUNT(amount) as trx_selisih_lebih
    from tbl_hasil_selisih_atm a
    left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.dept1_id
    where sts_kirim  = '1' and Selisih  = 'Selisih Lebih'
    group by  KODE_DEPO, KODE_RCC,cust_id
    -- SELECT * FROM tbl_hasil_selisih_atm
    ) T4
    on T4.kode_depo = TX.KODE_DEPO OR  T4.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Selisih Kurang
    select KODE_DEPO, KODE_RCC,cust_id as bank, SUM(amount) as nominal_selisih_kurang, COUNT(amount) as trx_selisih_kurang from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  IN ( 'Selisih Kurang','Uang Mutilasi','Uang Rusak','Uang Palsu')
    group by KODE_DEPO, KODE_RCC,cust_id
    -- SELECT * FROM tbl_hasil_selisih_atm
    ) T5
    on T5.kode_depo = TX.KODE_DEPO OR  T5.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Total Pengisian ATM
    select b.kode_depo, b.kode_rcc, a.bank, SUM(a.nominal) as nominal_pengisian from tbl_isi_atm_c a
    LEFT JOIN
     (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur
    where a.sts_isi = 1
    group by b.kode_depo, b.kode_rcc, a.bank
    -- SELECT * FROM tbl_isi_atm_c
    ) T6
    on T6.kode_depo = TX.KODE_DEPO OR  T6.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Total Sisa Kas ATM
    select b.kode_depo, b.kode_rcc, a.bank, SUM(a.nominal) as nominal_sisa_kas from tbl_sisa_kas_atm_c a
    LEFT JOIN
     (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur
    where a.sts_isi = 1
    group by b.kode_depo, b.kode_rcc, a.bank
    -- SELECT * FROM tbl_sisa_kas_atm_c
    ) T7
    on T7.kode_depo = TX.KODE_DEPO OR  T7.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Total TRX Pindah Vault -- SELECT * FROM tbl_kas_keluar_atm
    select b.kode_depo, b.kode_rcc, a.bank, SUM(a.nominal) as nominal_kas_keluar from tbl_kas_keluar_atm a
    LEFT JOIN
     (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur

    where sts_kas = 2
    group by b.kode_depo, b.kode_rcc, a.bank, a.pjpur
    -- SELECT * FROM tbl_kas_keluar_atm
    ) T8
    on T8.kode_depo = TX.KODE_DEPO OR  T8.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Total Kas Keluar -- SELECT * FROM tbl_pindah_vault_atm
    select b.kode_depo, b.kode_rcc, a.bank, SUM(a.nominal) as nominal_pindah_vault from tbl_pindah_vault_atm a
       LEFT JOIN
     (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.depo

    where a.UserSvr != '' 
    group by b.kode_depo, b.kode_rcc,  a.bank, a.depo
    ) T9
    on T9.kode_depo = TX.KODE_DEPO OR  T9.kode_rcc = TX.KODE_RCC


     """
    
    elif var_posisi == 'BANK' : 
        query = """
    select 
        IFNULL(TX.bank,0)
        , IFNULL(TX.pjpur,0)
        , IFNULL(T1.vault_unsorted,0)
        , IFNULL(T2.vault_sorted,0)
        , IFNULL(T3.vault_sisa_kas,0)
        , IFNULL(T4.nominal_selisih_lebih,0)
        , IFNULL(T4.trx_selisih_lebih,0)
    , IFNULL(T5.nominal_selisih_kurang,0)
    , IFNULL(T5.trx_selisih_kurang,0)
    , IFNULL(T6.nominal_pengisian,0)
    , IFNULL(T7.nominal_sisa_kas,0)
    , IFNULL(T8.nominal_kas_keluar,0)
    , IFNULL(T9.nominal_pindah_vault,0)
    from 
    (select '"""+var_kode_bank+"""' as bank,'"""+var_pjpur+"""' as pjpur) TX

    left join 
    -- VAULT UNSORTED
    (
    
    select x.cust_id as bank, x.fs_depot_id as pjpur, SUM(x.uang_angkut) as vault_unsorted
    from 
    (
    select a.Cust_ID, a.FS_DEPOT_ID,a.Uang_Angkut, b.kode_rcc, b.kode_depo from  
    tbl_grp_aut_atm_dev a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.FS_DEPOT_ID 
    where a.sts_sortasi is null and a.sts_terima = 2  
    
    UNION  
    
      SELECT  
                     
                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,AMOUNT as Uang_Angkut
                    ,b.kode_rcc 
                    ,b.kode_depo
                    FROM tbl_hasil_selisih_atm a
                    left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.Dept1_id 
    
                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') 
                    
                    
    ) x 
    group by x.cust_id, x.fs_depot_id 
    ) T1
    on T1.bank = TX.bank 

    left join 
    (
    SELECT x.bank,x.pjpur, SUM(x.amount) as vault_sorted FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_khasanah_atm_trx a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.pjpur
    ) x  
    group by x.bank, x.pjpur
    ) T2 
    on T2.bank = TX.bank
       
    left join 
    (
    -- VAULT SISA KAS ATM
    SELECT x.bank,x.pjpur, SUM(x.amount) as vault_sisa_kas FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_sisa_kas_atm_trx a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.pjpur
    ) x  
    group by x.bank, x.pjpur
    ) T3
    on T3.bank = TX.bank

    left join 
    (
    -- Selisih lebih
    select cust_id as bank, dept1_id as pjpur, SUM(amount) as nominal_selisih_lebih, COUNT(amount) as trx_selisih_lebih from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  = 'Selisih Lebih'
    group by cust_id, Dept1_ID 
    -- SELECT * FROM tbl_hasil_selisih_atm
    ) T4
    on T4.bank = TX.bank

    left join 
    (
    -- Selisih Kurang
    select cust_id as bank, dept1_id as pjpur, SUM(amount) as nominal_selisih_kurang, COUNT(amount) as trx_selisih_kurang from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  IN ( 'Selisih Kurang','Uang Mutilasi','Uang Rusak','Uang Palsu')
    group by cust_id, Dept1_ID 
    ) T5
    on T5.bank = TX.bank

    left join 
    (
    -- Total Pengisian ATM
    select bank, pjpur as pjpur, SUM(nominal) as nominal_pengisian from tbl_isi_atm_c 
    where sts_isi = 1
    group by bank, pjpur 
    -- SELECT * FROM tbl_isi_atm_c
    ) T6
    on T6.bank = TX.bank 

    left join 
    (
    -- Total Sisa Kas ATM
    select bank, pjpur as pjpur, SUM(nominal) as nominal_sisa_kas from tbl_sisa_kas_atm_c  
    where sts_isi = 1
    group by bank, pjpur 
    ) T7
    on T7.bank = TX.bank

    left join 
    (
    -- Total TRX Pindah Vault -- SELECT * FROM tbl_kas_keluar_atm
    select bank, pjpur as pjpur, SUM(nominal) as nominal_kas_keluar from tbl_kas_keluar_atm  
    where sts_kas = 2
    group by bank, pjpur 
    ) T8
    on T8.bank = TX.bank

    left join 
    (
    -- Total Kas Keluar -- SELECT * FROM tbl_pindah_vault_atm
    select bank,  depo, SUM(nominal) as nominal_pindah_vault from tbl_pindah_vault_atm 
    where UserSvr is not null 
    group by bank, depo 
    ) T9
    on T9.bank = TX.bank



     """
    
    elif var_posisi == 'PJPUR' : 
        query = """
    select 
        IFNULL(TX.bank,0)
        , IFNULL(TX.pjpur,0)
        , IFNULL(T1.vault_unsorted,0)
        , IFNULL(T2.vault_sorted,0)
        , IFNULL(T3.vault_sisa_kas,0)
        , IFNULL(T4.nominal_selisih_lebih,0)
        , IFNULL(T4.trx_selisih_lebih,0)
    , IFNULL(T5.nominal_selisih_kurang,0)
    , IFNULL(T5.trx_selisih_kurang,0)
    , IFNULL(T6.nominal_pengisian,0)
    , IFNULL(T7.nominal_sisa_kas,0)
    , IFNULL(T8.nominal_kas_keluar,0)
    , IFNULL(T9.nominal_pindah_vault,0)
    from 
    (select '"""+var_kode_bank+"""' as bank,'"""+var_pjpur+"""' as pjpur) TX

    left join 
    -- VAULT UNSORTED
    (
    
    select x.cust_id as bank, x.fs_depot_id as pjpur, SUM(x.uang_angkut) as vault_unsorted
    from 
    (
    select a.Cust_ID, a.FS_DEPOT_ID,a.Uang_Angkut, b.kode_rcc, b.kode_depo from  
    tbl_grp_aut_atm_dev a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.FS_DEPOT_ID 
    where a.sts_sortasi is null and a.sts_terima = 2  
    
    UNION  ALL
    
      SELECT  
                     
                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,AMOUNT as Uang_Angkut
                    ,b.kode_rcc 
                    ,b.kode_depo
                    FROM tbl_hasil_selisih_atm a
                    left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.Dept1_id 
    
                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') 
                    
                    
    ) x 
    group by x.cust_id, x.fs_depot_id 
    ) T1
    on T1.pjpur = TX.pjpur 

    left join 
    (
    SELECT x.bank,x.pjpur, SUM(x.amount) as vault_sorted FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_khasanah_atm_trx a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.pjpur
    ) x  
    group by x.bank, x.pjpur
    ) T2 
    on T2.pjpur = TX.pjpur
       
    left join 
    (
    -- VAULT SISA KAS ATM
    SELECT x.bank,x.pjpur, SUM(x.amount) as vault_sisa_kas FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_sisa_kas_atm_trx a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.pjpur
    ) x  
    group by x.bank, x.pjpur
    ) T3
    on T3.pjpur = TX.pjpur

    left join 
    (
    -- Selisih lebih
    select cust_id as bank, dept1_id as pjpur, SUM(amount) as nominal_selisih_lebih, COUNT(amount) as trx_selisih_lebih from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  = 'Selisih Lebih'
    group by cust_id, Dept1_ID 
    -- SELECT * FROM tbl_hasil_selisih_atm
    ) T4
    on T4.pjpur = TX.pjpur

    left join 
    (
    -- Selisih Kurang
    select cust_id as bank, dept1_id as pjpur, SUM(amount) as nominal_selisih_kurang, COUNT(amount) as trx_selisih_kurang from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  IN ( 'Selisih Kurang','Uang Mutilasi','Uang Rusak','Uang Palsu')
    group by cust_id, Dept1_ID 
    ) T5
    on T5.pjpur = TX.pjpur

    left join 
    (
    -- Total Pengisian ATM
    select bank, pjpur as pjpur, SUM(nominal) as nominal_pengisian from tbl_isi_atm_c 
    where sts_isi = 1
    group by bank, pjpur 
    -- SELECT * FROM tbl_isi_atm_c
    ) T6
    on T6.pjpur = TX.pjpur 

    left join 
    (
    -- Total Sisa Kas ATM
    select bank, pjpur as pjpur, SUM(nominal) as nominal_sisa_kas from tbl_sisa_kas_atm_c  
    where sts_isi = 1
    group by bank, pjpur 
    ) T7
    on T7.pjpur = TX.pjpur

    left join 
    (
    -- Total TRX Pindah Vault -- SELECT * FROM tbl_kas_keluar_atm
    select bank, pjpur as pjpur, SUM(nominal) as nominal_kas_keluar from tbl_kas_keluar_atm  
    where sts_kas = 2
    group by bank, pjpur 
    ) T8
    on T8.pjpur = TX.pjpur

    left join 
    (
    -- Total Kas Keluar -- SELECT * FROM tbl_pindah_vault_atm
    select bank,  depo, SUM(nominal) as nominal_pindah_vault from tbl_pindah_vault_atm 
    where UserSvr != ''  
    group by bank, depo 
    ) T9
    on T9.depo = TX.pjpur



    """
     
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'PJPUR' : row[1]
            ,'VAULT_UNSORTED' : str(row[2])
            ,'VAULT_SORTED' : str(row[3])
            ,'VAULT_SISA_KAS' : str(row[4])
            ,'NOMINAL_SELISIH_LEBIH' : str(row[5])
            ,'TRX_SELISIH_LEBIH' : str(row[6])
            ,'NOMINAL_SELISIH_KURANG' : str(row[7])
            ,'TRX_SELISIH_KURANG' : str(row[8])
            ,'NOMINAL_PENGISIAN' : str(row[9])
            ,'NOMINAL_SISA_KAS' : str(row[10])
            ,'NOMINAL_KAS_KELUAR' : str(row[11])
            ,'NOMINAL_PINDAH_VAULT' : str(row[12])
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   








 
 
 
 
 
 
 
#============================================================================
# 13. /api/v1/setting/dashboard
#============================================================================
@api_general_routes.route('/api/v1/dashboard2', methods=["GET"])
def get_dashboard2():

    print(request.args.get('fs_depot_id'))
    
    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''

    if request.args.get('fs_depot_id') is not None:
        var_pjpur = request.args.get('fs_depot_id')
        
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mydb.commit()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """
    
        
    SELECT 
    	TX.bank
    	, TX.pjpur
    	, T1.total as retail_vault
    	, T2.total as retail_selisih
    	, T3.total as retail_kas_keluar
    	, T4.total as retail_kas_masuk
    	
    	, T5.total as branch_vault
    	, T6.total as branch_selisih
    	, T7.total as branch_kas_keluar
    	, T8.total as branch_kas_masuk
   FROM
    (select 'BNI' as bank,'SSI_JKT2_BNI' as pjpur) TX
   LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_retail_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_retail_trx) x 
	   GROUP by bank, pjpur
   ) T1 
   ON TX.bank = T1.bank and TX.pjpur = T1.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T2 
    ON TX.bank = T2.bank and TX.pjpur = T2.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_retail GROUP BY bank , pjpur 

   ) T3
    ON TX.bank = T3.bank and TX.pjpur = T3.pjpur
   
    LEFT JOIN 
   (
   	 SELECT bank, pjpur, SUM(amount) as total FROM tbl_saldo_khasanah_unsorted_retail_trx GROUP BY bank , pjpur 

   ) T4
    ON TX.bank = T4.bank and TX.pjpur = T4.pjpur
   
    
    
    
   
    
     LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_branch_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_branch_trx) x 
	   GROUP by bank, pjpur
   ) T5
   ON TX.bank = T5.bank and TX.pjpur = T5.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T6
    ON TX.bank = T6.bank and TX.pjpur = T6.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_branch GROUP BY bank , pjpur 

   ) T7
    ON TX.bank = T7.bank and TX.pjpur = T7.pjpur
   
    LEFT JOIN 
   (
   	 SELECT Cust_ID as bank, FS_DEPOT_ID as pjpur, SUM(TOTAL_AMOUNT) as total FROM tbl_grp_aut_branch_c GROUP BY Cust_ID  , FS_DEPOT_ID  
    
   ) T8
    ON TX.bank = T8.bank and TX.pjpur = T8.pjpur
   
   

     """
    
    elif var_posisi == 'BANK' : 
        query = """
    
        
    SELECT 
    	TX.bank
    	, TX.pjpur
    	, T1.total as retail_vault
    	, T2.total as retail_selisih
    	, T3.total as retail_kas_keluar
    	, T4.total as retail_kas_masuk
    	
    	, T5.total as branch_vault
    	, T6.total as branch_selisih
    	, T7.total as branch_kas_keluar
    	, T8.total as branch_kas_masuk
   FROM
    (select '"""+var_kode_bank+"""' as bank,'"""+var_pjpur+"""' as pjpur) TX
   LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_retail_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_retail_trx) x 
	   GROUP by bank, pjpur
   ) T1 
   ON TX.bank = T1.bank and TX.pjpur = T1.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T2 
    ON TX.bank = T2.bank and TX.pjpur = T2.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_retail GROUP BY bank , pjpur 

   ) T3
    ON TX.bank = T3.bank and TX.pjpur = T3.pjpur
   
    LEFT JOIN 
   (
   	 SELECT bank, pjpur, SUM(amount) as total FROM tbl_saldo_khasanah_unsorted_retail_trx GROUP BY bank , pjpur 

   ) T4
    ON TX.bank = T4.bank and TX.pjpur = T4.pjpur
   
    
    
    
   
    
     LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_branch_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_branch_trx) x 
	   GROUP by bank, pjpur
   ) T5
   ON TX.bank = T5.bank and TX.pjpur = T5.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T6
    ON TX.bank = T6.bank and TX.pjpur = T6.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_branch GROUP BY bank , pjpur 

   ) T7
    ON TX.bank = T7.bank and TX.pjpur = T7.pjpur
   
    LEFT JOIN 
   (
   	 SELECT bank, pjpur, SUM(amount) as total FROM tbl_saldo_khasanah_unsorted_branch_trx GROUP BY bank , pjpur 

   ) T8
    ON TX.bank = T8.bank and TX.pjpur = T8.pjpur
   
   
     """
    
    elif var_posisi == 'PJPUR' : 
        query = """

        
    SELECT 
    	TX.bank
    	, TX.pjpur
    	, T1.total as retail_vault
    	, T2.total as retail_selisih
    	, T3.total as retail_kas_keluar
    	, T4.total as retail_kas_masuk
    	
    	, T5.total as branch_vault
    	, T6.total as branch_selisih
    	, T7.total as branch_kas_keluar
    	, T8.total as branch_kas_masuk
   FROM
    (select '"""+var_kode_bank+"""' as bank,'"""+var_pjpur+"""' as pjpur) TX
   LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_retail_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_retail_trx) x 
	   GROUP by bank, pjpur
   ) T1 
   ON TX.bank = T1.bank and TX.pjpur = T1.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T2 
    ON TX.bank = T2.bank and TX.pjpur = T2.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_retail GROUP BY bank , pjpur 

   ) T3
    ON TX.bank = T3.bank and TX.pjpur = T3.pjpur
   
    LEFT JOIN 
   (
   	 SELECT bank, pjpur, SUM(amount) as total FROM tbl_saldo_khasanah_unsorted_retail_trx GROUP BY bank , pjpur 

   ) T4
    ON TX.bank = T4.bank and TX.pjpur = T4.pjpur
   
    
    
    
   
    
     LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_branch_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_branch_trx) x 
	   GROUP by bank, pjpur
   ) T5
   ON TX.bank = T5.bank and TX.pjpur = T5.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T6
    ON TX.bank = T6.bank and TX.pjpur = T6.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_branch GROUP BY bank , pjpur 

   ) T7
    ON TX.bank = T7.bank and TX.pjpur = T7.pjpur
   
    LEFT JOIN 
   (
   	 SELECT Cust_ID as bank, FS_DEPOT_ID as pjpur, SUM(TOTAL_AMOUNT) as total FROM tbl_grp_aut_branch_c GROUP BY Cust_ID  , FS_DEPOT_ID  
    
   ) T8
    ON TX.bank = T8.bank and TX.pjpur = T8.pjpur
   
   


    """
     
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'PJPUR' : row[1]
            ,'RETAIL_VAULT' : str(row[2])
            ,'RETAIL_SELISIH' : str(row[3])
            ,'RETAIL_KAS_KELUAR' : str(row[4])
            ,'RETAIL_KAS_MASUK' : str(row[5])
            ,'BRANCH_VAULT' : str(row[6])
            ,'BRANCH_SELISIH' : str(row[7])
            ,'BRANCH_KAS_KELUAR' : str(row[8])
            ,'BRANCH_KAS_MASUK' : str(row[9])
       
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   








#============================================================================
# 13. /api/v1/setting/user
#============================================================================
@api_general_routes.route('/api/v1/master_vault', methods=["GET"])
def master_vault():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select * FROM tbl_vault_id 
where 1=1 """+var+""" """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'dept1_id' : row[0]
            ,'vault_id' : row[1]
            ,'definisi' : row[2]
            

            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    
    



#============================================================================
# 13. /api/v1/master_vault_insert
#============================================================================
@api_general_routes.route('/api/v1/master_vault_insert', methods=["POST"])
def master_vault_insert():

    #print(request.form.get());
    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    dept1_id = ''
    vault_id = ''
    definisi = ''

    if request.form.get('dept1_id') is not None:
        dept1_id       = request.form.get('dept1_id')
    
    if request.form.get(vault_id) is not None:
        vault_id        = request.form.get('vault_id')
    
    if request.form.get('definisi') is not None:
        definisi       = request.form.get('definisi')
    
    
    query = """insert into tbl_vault_id values(
         '"""+dept1_id+"""'
        , '"""+vault_id+"""'
        , '"""+definisi+"""'
    
    )"""

    print(query)
    
    mycursor.execute(query)
    mydb.commit()
    
    #myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Konversi list menjadi JSON
    res = {'status':stat}
    item_json = json.dumps(res)
    
    return (item_json)

#============================================================================
# 14. /api/v1/user_update
#============================================================================
@api_general_routes.route('/api/v1/master_vault_update', methods=["POST"])
def master_vault_update():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    dept1_id          = request.args.get('dept1_id')
    vault_id       = request.form.get('vault_id')
    definisi            = request.form.get('definisi')

    query = """update tbl_vault_id set 
        dept1_id = '"""+dept1_id+"""'
        ,vault_id = '"""+vault_id+"""'
        ,definisi = '"""+definisi+"""'
        """

    mycursor.execute(query)
    mydb.commit()
    
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Konversi list menjadi JSON
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 15. /api/v1/user_delete
#============================================================================
@api_general_routes.route('/api/v1/master_vault_delete', methods=["POST"])
def master_vault_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    vault_id        = request.form.get('vault_id')

    query = """delete from tbl_vault_id where vault_id = '"""+vault_id+"""'"""
    print(query)
    mycursor.execute(query)
    mydb.commit()
    
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Konversi list menjadi JSON
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
    
    
    
    
    
    
#============================================================================
# 16. /api/v1/cabang
#============================================================================
@api_general_routes.route('/api/v1/cabang', methods=["GET"])
def master_list_cabang():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    vault_id        = request.form.get('vault_id')

    query = """delete from tbl_vault_id where vault_id = '"""+vault_id+"""'"""
    print(query)
    mycursor.execute(query)
    mydb.commit()
    
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Konversi list menjadi JSON
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)
    

#============================================================================
# 16. /api/v1/nasabah
#============================================================================
@api_general_routes.route('/api/v1/nasabah', methods=["GET"])
def master_list_nasabah():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    query = """
                SELECT 
                corporate_id
                , corporate_name
                , group_id
                , group_name
                , cashp_id
                , sts_corporate
                , sub_corporate_name
                , contact_name
                , telepon
                , alamat1
                , alamat2
                , alamat3
                , email
                , layanan
                FROM tbl_cif_corp 

            where 1=1 """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
               'corporate_name': row['corporate_name'],
                'group_id': row['group_id'],
                'group_name': row['group_name'],
                'cashp_id': row['cashp_id'],
                'sts_corporate': row['sts_corporate'],
                'sub_corporate_name': row['sub_corporate_name'],
                'contact_name': row['contact_name'],
                'telepon': row['telepon'],
                'alamat1': row['alamat1'],
                'alamat2': row['alamat2'],
                'alamat3': row['alamat3'],
                'email': row['email'],
                'layanan': row['layanan'],

            

            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
 
    

#============================================================================
# 16. /api/v1/bank
#============================================================================
@api_general_routes.route('/api/v1/bank', methods=["GET"])
def master_list_bank():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    query = """Select 
             kocab_Pooling
            ,Nama_Cabang_Pooling
            ,Kode_Cabang
            ,Nama_Cabang
            ,Depot_Id
            ,PJPUR
            ,Cut_off_time
            ,kd_rcc
            ,kd_depo
            ,nama_depo
                FROM tbl_cabang_pooling   
            where 1=1 """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
                'kocab_pooling': row['kocab_Pooling'],
                'nama_cabang_poling': row['Nama_Cabang_Pooling'],
                'kode_cabang': row['Kode_Cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'depot_Id': row['Depot_Id'],
                'pjpur': row['PJPUR'],
                'cut_off_time': row['Cut_off_time'],
                'kd_rcc': row['kd_rcc'],
                'kd_depo': row['kd_depo'],
                'nama_depo': row['nama_depo'],
            

            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   

#============================================================================
# 13. /api/v1/audit_trail
#============================================================================
# @api_general_routes.route('/api/v1/audit_trail', methods=["POST"])
# def auditTrail():
#     user_id = ""
#     activities = ""
#     apps = ""
#     module = ""
    
#     if request.form.get('user_id') is not None:
#         user_id = request.form.get('user_id')
#     if request.form.get('activities') is not None:
#         activities = request.form.get('activities')
#     if request.form.get('apps') is not None:
#         apps = request.form.get('apps')
#     if request.form.get('module') is not None:
#         module = request.form.get('module')

#     params = {
#         '_user_id':	user_id,
#         '_activities':	activities,
#         '_apps':	apps,
#         '_module':	module,
#     }
#     query = """insert into audit_trail (
#         user_id,
#         activities,
#         apps,
#         module
#         )
#         values (
#         '"""+user_id+"""',
#         '"""+activities+"""',
#         '"""+apps+"""',
#         '"""+module+"""'
#             )"""  
#     mydb = connect_to_database()
#     mycursor = mydb.cursor(dictionary=True)

#     print(query)
#     print(params)
    
#     mycursor.execute(query, params)
#     rc = mycursor.rowcount
#     mydb.commit()
     
#     if rc == 0:
#         stat = 'failed'
#     else:
#         stat = 'success'
#     mydb.close()
#     res = {'status': stat}
#     item_json = json.dumps(res)
#     return (item_json)

#============================================================================
# 13. /api/v1/audit_trail
#============================================================================
@api_general_routes.route('/api/v1/audit_trail', methods=["POST"])
def auditTrail():
    user_id = ""
    activities = ""
    apps = ""
    module = ""
    
    if request.form.get('user_id') is not None:
        user_id = request.form.get('user_id')
    if request.form.get('activities') is not None:
        activities = request.form.get('activities')
    if request.form.get('apps') is not None:
        apps = request.form.get('apps')
    if request.form.get('module') is not None:
        module = request.form.get('module')

    params = {
        '_user_id':	user_id,
        '_activities':	activities,
        '_apps':	apps,
        '_module':	module,
    }
    query = """insert into audit_trail (
        user_id,
        activities,
        apps,
        module
        )
        values (
        %(_user_id)s,
        %(_activities)s,
        %(_apps)s,
        %(_module)s
            )"""
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query, params)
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
# 13. /api/v1/denom
#============================================================================
@api_general_routes.route('/api/v1/denom', methods=["GET"])
def getDenom():

    # print(request.args.get('fs_depot_id'))
    
    query = """
    SELECT * FROM tbl_denom where emisi is not null 
    """

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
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
                'denom': row['Denom'],
                'tahun': row['Tahun'],
                'currency': row['Currency'],
                'kode_denom': row['Kode_denom'],
                'type': row['Type'],
                'emisi': row['Emisi'],
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 13. /api/v1/lastref
#============================================================================
@api_general_routes.route('/api/v1/lastref', methods=["POST"])
def getLastRef():
    table = ""
    field = ""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')

    params ={
        "_table": table,
        "_field": field
    }
    query = """
        SELECT  max({}) as lastref FROM  {}
    """.format(field, table)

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
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)
    
#============================================================================
# 13. /api/v1/lastref_order_atm
#============================================================================
@api_general_routes.route('/api/v1/lastref_order_atm', methods=["POST"])
def getLastRefOrderAtm():
    table = ""
    field = ""
    dep = ""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('dep') is not None:
        dep = request.form.get('dep')    

    params ={
        "_table": table,
        "_field": field,
        "_dep": dep
    }
    query = """
        SELECT  max({}) as lastref FROM {} WHERE depot_id = '{}'
    """.format(field, table, dep)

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
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)
    
#============================================================================
# 166. /api/v1/lastref_order_crm
#============================================================================
@api_general_routes.route('/api/v1/lastref_order_crm', methods=["POST"])
def getLastRefOrderCrm():
    table = ""
    field = ""
    dep = ""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('dep') is not None:
        dep = request.form.get('dep')    

    params ={
        "_table": table,
        "_field": field,
        "_dep": dep
    }
    query = """
        SELECT  max({}) as lastref FROM {} WHERE depot_id = '{}'
    """.format(field, table, dep)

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
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 14. /api/v1/changestatus
#============================================================================
@api_general_routes.route('/api/v1/change_status', methods=["POST"])
def updateStatusAll():
    table = ""
    field = ""
    status = ""
    status_order = ""
    field_content=""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('status') is not None:
        status = request.form.get('status')
    if request.form.get('field_content') is not None:
        field_content = request.form.get('field_content')
    if request.form.get('status_order') is not None:
        status_order = request.form.get('status_order')
    query = """
        update  {} set Status = '{}', Status_Order = '{}' where {} =  '{}'
    """.format(table, status, status_order, field, field_content)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(mycursor._executed)
    mydb.commit()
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
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 14. /api/v1/changestatus pengisian atm
#============================================================================
@api_general_routes.route('/api/v1/change_status_atm', methods=["POST"])
def updateStatusAllatm():
    table = ""
    field = ""
    sts_terima = ""

    field_content=""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('sts_terima') is not None:
        sts_terima = request.form.get('sts_terima')
    if request.form.get('field_content') is not None:
        field_content = request.form.get('field_content')
    query = """
        update  {} set Sts_Terima = '{}' where {} =  '{}'
    """.format(table, sts_terima, field, field_content)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(mycursor._executed)
    mydb.commit()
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
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)
    
#============================================================================
# 14. /api/v1/changestatus pengisian atm
#============================================================================
@api_general_routes.route('/api/v1/change_status_atm_terima', methods=["POST"])
def updateStatusAllatmterima():
    table = ""
    field = ""
    status = ""
    status_order = ""
    status_isi = ""
    field_content=""
    
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('status') is not None:
        status = request.form.get('status')
    if request.form.get('status_order') is not None:
        status_order = request.form.get('status_order')  
    if request.form.get('status_isi') is not None:
        status_isi = request.form.get('status_isi')         
    if request.form.get('field_content') is not None:
        field_content = request.form.get('field_content')
    query = """
        update  {} set Status = '{}', status_Order = '{}', status_isi = '{}' where {} =  '{}'
    """.format(table, status, status_order, status_isi, field, field_content)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(query)
    print(mycursor._executed)
    mydb.commit()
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
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)


#============================================================================
# 14. /api/v1/changestatus kas Keluar
#============================================================================
@api_general_routes.route('/api/v1/change_status_kaskeluar', methods=["POST"])
def updateStatusKasKeluar():
    table = ""
    field = ""
    sts_kas = ""

    field_content=""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('sts_kas') is not None:
        sts_kas = request.form.get('sts_kas')
    if request.form.get('field_content') is not None:
        field_content = request.form.get('field_content')
    query = """
        update  {} set Sts_Kas = '{}' where {} =  '{}'
    """.format(table, sts_kas, field, field_content)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(mycursor._executed)
    mydb.commit()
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
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 15 /api/v1/changestatusbal
#============================================================================
@api_general_routes.route('/api/v1/change_status_bal', methods=["POST"])
def updateStatusAllBal():
    table = ""
    where = ""
    set = ""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('where') is not None:
        where = request.form.get('where')
    if request.form.get('set') is not None:
        set = request.form.get('set')
        
    query = """
        update  {} set {} where {}
    """.format(table, set, where )

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(mycursor._executed)
    mydb.commit()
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
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)




# Dropdown filter report
#============================================================================
# 1. /api/v1/get_servicer
#============================================================================
@api_general_routes.route('/api/v1/get_servicer', methods=["GET"])
def notif_get_servicer():
    
    table_query   = ''

    var_f_servicer = ''
    
    if request.args.get('f_servicer') not in (None , '','-'):
        var_f_servicer = "AND servicer = '" +  request.args.get('f_servicer') + "'"

    query = """SELECT distinct servicer  FROM tbl_master_pjpur_pusat WHERE 1=1 """ + var_f_servicer

    print(query)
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
           'id' : str(row[0]),
           'val' : str(row[0]) 
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)



#============================================================================
# 2. /api/v1/get_rcc
#============================================================================
@api_general_routes.route('/api/v1/get_rcc', methods=["GET"])
def notif_get_rcc():
    
    table_query   = ''

    var_f_rcc = ''
    
    if request.args.get('f_rcc') not in (None , '','-'):
        var_f_rcc = "AND B.KODE_RCC = '" +  request.args.get('f_rcc') + "'"

    query = """SELECT distinct kode_cabang, nama_cabang FROM tbl_master_bank A 
    LEFT JOIN tbl_mapping_pjpur B 
    ON B.KODE_RCC = A.kode_cabang WHERE 1=1 """ + var_f_rcc

    print(query)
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
           'id' : str(row[0]),
           'val' : str(row[1]) 
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 3. /api/v1/get_depot
#============================================================================
@api_general_routes.route('/api/v1/get_depot', methods=["GET"])
def notif_get_depot():
    
    table_query   = ''

    var_f_depot= ''
    
    if request.args.get('f_depot') not in (None , '','-'):
        var_f_depot = "AND DEPOT_ID = '" +  request.args.get('f_depot') + "'"

    query = """SELECT depot_id , pjpur FROM tbl_master_pjpur WHERE 1=1 """ + var_f_depot

    print(query)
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
           'id' : str(row[0]),
           'val' : str(row[0]) 
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)
    
#============================================================================
# limit batal isi 
#============================================================================
@api_general_routes.route('/api/v1/atm/limit_batal_isi', methods=["GET"])
def get_limit_batal_isi():
    print(request.args.get('fs_depot_id'))
    
    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    
    var_servicer = ''
    var_t_servicer = ''
    var_kode_rcc = ''
    var_t_kode_rcc = ''

    var_fs_depot_id = ''
    var_depot_id = ''
    var_dept1_id = ''
    var_pjpur = ''
    var_pjpur2 = ''
    var_depo = ''
    var_t_depot_id = ''

    if request.args.get('fs_depot_id') is not None:
        var_pjpur = request.args.get('fs_depot_id')
        var_t_depot_id = "AND T.depot_id = '"+request.args.get('fs_depot_id')+"'"
        
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        var_n_kd_depo = "AND servicer = '"+request.args.get('kd_depo')+"'"
        var_t_kd_depo = "AND T.servicer = '"+request.args.get('kd_depo')+"'"
        
    
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
        var_t_kode_rcc = "AND T.kode_rcc = '"+request.args.get('kd_rcc')+"'"

    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
        
    
    

        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mydb.commit()

    if var_posisi in ['DEPO','KANCAKO','BANK','PJPUR']:
        query = """
  
        SELECT T.servicer, T.kode_rcc, '008' AS CUST_ID, A.DEPOT_ID, (A.BATAL_ISI - IFNULL(B.BATAL_ISI, 0)) AS nominal_batal_isi FROM 
        (
        #TOTAL BATAL ISI
        SELECT DEPOT_ID , SUM(Nominal_Setuju) AS BATAL_ISI  FROM 
        tbl_master_order_atm 
        WHERE Status_Order = 'Rejected2'
        GROUP BY DEPOT_ID 
        ) A 
        LEFT JOIN 
        (
        #PENGISIAN BATAL ISI 
        SELECT X.PJPUR , SUM(X.Nominal) AS BATAL_ISI  FROM 
        (SELECT PJPUR, NOMINAL FROM tbl_isi_atm_c WHERE sumber = 'BATAL ISI ATM'
        ) X 
        GROUP BY PJPUR 
        ) B 
        ON B.PJPUR = A.DEPOT_ID
        LEFT JOIN (select servicer,depot_id,KODE_RCC, KODE_DEPO from tbl_mapping_pjpur ) T
        ON T.depot_id = A.DEPOT_ID
        WHERE 1=1 
         """+var_t_depot_id+""" 

    """
    print(query)

    print(request.form)
    

    mycursor.execute(query)

    
    myresult = mycursor.fetchall()
    
    rc = mycursor.rowcount
 
    
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else :
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'PJPUR' : row[1]
            ,'NOMINAL_BATAL_ISI' : row[4]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)





#============================================================================
# limit idle vault
#============================================================================
@api_general_routes.route('/api/v1/atm/limit_idle', methods=["GET"])
def get_limit_idle():
    print(request.args.get('fs_depot_id'))
    
    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    
    var_servicer = ''
    var_t_servicer = ''
    var_kode_rcc = ''
    var_t_kode_rcc = ''

    var_fs_depot_id = ''
    var_depot_id = ''
    var_dept1_id = ''
    var_pjpur = ''
    var_pjpur2 = ''
    var_depo = ''
    var_t_depot_id = ''

    if request.args.get('fs_depot_id') is not None:
        var_pjpur = request.args.get('fs_depot_id')
        var_t_depot_id = "AND T.depot_id = '"+request.args.get('fs_depot_id')+"'"
        
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        var_n_kd_depo = "AND servicer = '"+request.args.get('kd_depo')+"'"
        var_t_kd_depo = "AND T.servicer = '"+request.args.get('kd_depo')+"'"
        
    
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
        var_t_kode_rcc = "AND T.kode_rcc = '"+request.args.get('kd_rcc')+"'"

    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
        
    
    

        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mydb.commit()

    if var_posisi in ['DEPO','KANCAKO','BANK','PJPUR']:
        query = """
  
        SELECT T.servicer, T.kode_rcc, '008' AS CUST_ID, A.DEPOT_ID
	    , X.VAULT - (A.BATAL_ISI - IFNULL(B.BATAL_ISI, 0)) AS nominal_batal_isi FROM 
	    
	    (
	    	SELECT pjpur, SUM(amount) VAULT FROM tbl_saldo_khasanah_atm_trx 
	    	GROUP BY pjpur 
	    ) X 
	    
	    LEFT JOIN 
	    
        (
        #TOTAL BATAL ISI
        SELECT DEPOT_ID , SUM(Nominal_Setuju) AS BATAL_ISI  FROM 
        tbl_master_order_atm 
        WHERE Status_Order = 'Rejected2'
        GROUP BY DEPOT_ID 
        ) A 
        ON X.pjpur = A.DEPOT_ID
        LEFT JOIN 
        (
        #PENGISIAN BATAL ISI 
        SELECT X.PJPUR , SUM(X.Nominal) AS BATAL_ISI  FROM 
        (SELECT PJPUR, NOMINAL FROM tbl_isi_atm_c WHERE sumber = 'BATAL ISI ATM'
        ) X 
        GROUP BY PJPUR 
        ) B 
        ON B.PJPUR = A.DEPOT_ID
        LEFT JOIN (select servicer,depot_id,KODE_RCC, KODE_DEPO from tbl_mapping_pjpur ) T
        ON T.depot_id = A.DEPOT_ID
        WHERE 1=1 
         """+var_t_depot_id+""" 

    """
    print(query)

    print(request.form)
    

    mycursor.execute(query)

    
    myresult = mycursor.fetchall()
    
    rc = mycursor.rowcount
 
    
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else :
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'PJPUR' : row[1]
            ,'NOMINAL_IDLE' : row[4]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)



#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/vault_sorted_denom_emisi_kancakonew', methods=["GET"])
def get_vault_sorted_denom_emisi_kancakonew():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('emisi') is not None:
        post_emisi = request.args.get('emisi')
      
    if request.args.get('kualitas') is not None:
        post_kualitas = request.args.get('kualitas')
        
    if request.args.get('bank') is not None:
        post_bank = request.args.get('bank')
    
    if request.args.get('vault') is not None:
        post_vault = request.args.get('vault')
    
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if post_vault == '3':
        query = """
        
        
                    
 select
            a.bank
            , a.pjpur
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
			 , a.PCS - (IFNULL(a.HOLD,0)/a.denom) - (IFNULL(a.HOLD2,0)/a.denom)as pcs
            , a.AMOUNT - IFNULL( a.HOLD,0) - IFNULL(a.HOLD2,0) as amount
            from (
            
            
            
            select b.bank, b.pjpur, b.denom,'Notes' as type, b.emisi, b.kualitas, SUM(b.pcs) as pcs, SUM(b.amount) as amount, SUM(c.nominal) as hold, SUM(d.nominal) as hold2 from 
                    (SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_khasanah_atm_trx  GROUP BY bank, pjpur, denom, emisi, kualitas  ) b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '03' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
                
	
	     
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
	WHERE 1=1 and pcs!=0
                    group by b.bank, b.pjpur, b.denom,b.emisi, b.kualitas
                    
                    
            )a
            WHERE 1=1
                and a.pjpur = '"""+post_fs_depot_id+"""'
                and a.denom = '"""+post_denom_id+"""'
                and a.emisi = '"""+post_emisi+"""'
                and a.kualitas = '"""+post_kualitas+"""'
                
                
            ORDER BY a.DENOM ASC
            
            
    """
    #and a.bank = '"""+post_bank+"""'
    
    elif post_vault == '4':
        query = """
     
                  
 select
            a.bank
            , a.pjpur
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
			 , a.PCS - (IFNULL(a.HOLD,0)/a.denom) - (IFNULL(a.HOLD2,0)/a.denom)as pcs
            , a.AMOUNT - IFNULL( a.HOLD,0)- IFNULL(a.HOLD2,0) as amount
            from (
            
            
           select b.bank, b.pjpur, b.denom,'Notes' as type, b.emisi, b.kualitas, b.pcs as pcs, b.amount as amount, c.nominal as hold, d.nominal as hold2 from 
                    (
                    SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_sisa_kas_atm_trx GROUP BY bank, pjpur, denom, emisi, kualitas  )b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '03' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
    
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
                     WHERE 1=1 and pcs!=0
                    
            )a
            WHERE 1=1
                and a.pjpur = '"""+post_fs_depot_id+"""'
                and a.denom = '"""+post_denom_id+"""'
                and a.emisi = '"""+post_emisi+"""'
                and a.kualitas = '"""+post_kualitas+"""'
                
                
            ORDER BY a.DENOM ASC
            
            
    """
    #and a.bank = '"""+post_bank+"""'
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()


 
    
    
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    
#============================================================================
# 13. /api/v1/cron_pengisian_expired
#============================================================================
@api_general_routes.route('/api/v1/cron_pengisian_expired', methods=["GET"])
def cron_pengisian_expired():

    #print(request.form.get());
    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    
    
    query2 = """UPDATE tbl_grp_aut_atm_dev 
SET sts_terima = '8' 
WHERE sts_terima IN ('1','2','3','4','5') AND tanggal_pengambilan < DATE(NOW())
"""

    print(query2)
    
    mycursor.execute(query2)
    print(mycursor._executed)
    
   
    query = """UPDATE tbl_master_order_atm 
SET Status_Order = 'Expired' 
WHERE Status_Order IN ('Confirmed','','Ordered','Approved') AND due_date < DATE(NOW())
"""

    print(query)
    
    mycursor.execute(query)
    print(mycursor._executed)
    mydb.commit()
    
    
    
    #myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Konversi list menjadi JSON
    res = {'status':stat}
    item_json = json.dumps(res)
    
    return (item_json)


#============================================================================
# 14. /api/v1/cron_received_to_confirmed
# Auto-update Received -> Confirmed when Due_date = today (for cron job)
#============================================================================
@api_general_routes.route('/api/v1/cron_received_to_confirmed', methods=["GET"])
def cron_received_to_confirmed():
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # #region agent log
    try:
        with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', 'a') as _dbg:
            _dbg.write(json.dumps({'sessionId': '549cc7', 'timestamp': round(__import__('time').time() * 1000), 'location': 'api_general_routes.py:cron_received_to_confirmed', 'message': 'cron started', 'data': {'today': datetime.now().strftime('%Y-%m-%d')}, 'hypothesisId': 'H1', 'runId': 'pre-fix'}) + '\n')
    except Exception:
        pass
    # #endregion

    select_query = """
        SELECT Ref_Order, Status_Order, Status, Due_date
        FROM tbl_master_order_atm
        WHERE Status_Order = 'Received'
          AND DATE(Due_date) = CURDATE()
    """
    mycursor.execute(select_query)
    candidates = mycursor.fetchall()

    # #region agent log
    try:
        with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', 'a') as _dbg:
            _dbg.write(json.dumps({'sessionId': '549cc7', 'timestamp': round(__import__('time').time() * 1000), 'location': 'api_general_routes.py:cron_received_to_confirmed', 'message': 'candidates found', 'data': {'count': len(candidates)}, 'hypothesisId': 'H2', 'runId': 'pre-fix'}) + '\n')
    except Exception:
        pass
    # #endregion

    update_query = """
        UPDATE tbl_master_order_atm
        SET Status_Order = 'Confirmed', Status = '5'
        WHERE Status_Order = 'Received'
          AND DATE(Due_date) = CURDATE()
    """
    mycursor.execute(update_query)
    updated_rows = mycursor.rowcount
    mydb.commit()
    mydb.close()

    stat = 'success' if updated_rows >= 0 else 'failed'
    res = {
        'status': stat,
        'updated_rows': updated_rows,
        'due_date': datetime.now().strftime('%Y-%m-%d')
    }

    # #region agent log
    try:
        with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', 'a') as _dbg:
            _dbg.write(json.dumps({'sessionId': '549cc7', 'timestamp': round(__import__('time').time() * 1000), 'location': 'api_general_routes.py:cron_received_to_confirmed', 'message': 'cron finished', 'data': res, 'hypothesisId': 'H3', 'runId': 'pre-fix'}) + '\n')
    except Exception:
        pass
    # #endregion

    return json.dumps(res)


def _insert_autoreceived_audit(audit_status, message, detail_dict=None):
    detail = json.dumps(detail_dict or {}, default=str)
    activities = f"AUTO_RECEIVED {audit_status.upper()} | {message} | detail={detail}"
    try:
        audit_db = connect_to_database()
        audit_cursor = audit_db.cursor()
        audit_cursor.execute(
            """INSERT INTO audit_trail (user_id, activities, apps, module)
               VALUES (%s, %s, %s, %s)""",
            ('SYSTEM', activities, 'JetsNet Terminal', 'autoreceived'),
        )
        audit_db.commit()
        audit_db.close()
    except Exception as audit_err:
        logging.error(
            "autoreceived audit trail insert failed: %s",
            audit_err,
            exc_info=True,
        )


#============================================================================
# 15. /api/v1/autoreceived
# Auto PBK->TOD, then TOD->MNF when Due_date is today
#============================================================================
@api_general_routes.route('/api/v1/autoreceived', methods=['GET'])
def autoreceived():
    tz = timezone('Asia/Jakarta')
    executed_at = datetime.now(tz).isoformat()
    due_date = datetime.now(tz).strftime('%Y-%m-%d')
    failed_step = None

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)

    try:
        failed_step = 'pbk_to_tod'
        pbk_where = """
            status IN ('2', '3')
              AND status_isi = '0'
              AND Status_Order IN ('Approved', 'APPROVED')
              AND Status_Order NOT IN ('Rejected', 'Rejected2', 'Expired')
        """
        mycursor.execute(f"""
            SELECT Ref_Order, Status_Order, status, status_isi
            FROM tbl_master_order_atm
            WHERE {pbk_where}
        """)
        pbk_candidates = mycursor.fetchall()
        pbk_ref_orders = [row['Ref_Order'] for row in pbk_candidates]

        # #region agent log
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', 'a') as _dbg:
                _dbg.write(json.dumps({
                    'sessionId': 'fb0872',
                    'runId': 'autoreceived-pre-fix',
                    'hypothesisId': 'H1',
                    'location': 'api_general_routes.py:autoreceived:pbk_to_tod',
                    'message': 'pbk_candidates_before_update',
                    'data': {
                        'count': len(pbk_candidates),
                        'sample': pbk_candidates[:5],
                        'due_date': due_date,
                    },
                    'timestamp': round(__import__('time').time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion

        mycursor.execute(f"""
            UPDATE tbl_master_order_atm
            SET status_isi = '1',
                Status_Order = 'Received'
            WHERE {pbk_where}
        """)
        pbk_updated = mycursor.rowcount

        failed_step = 'tod_to_confirmed'
        tod_where = """
            status_isi = '1'
              AND Status_Order = 'Received'
              AND Status_Order NOT IN ('Rejected', 'Rejected2', 'Expired')
              AND DATE(Due_date) = CURDATE()
        """
        mycursor.execute(f"""
            SELECT Ref_Order, Status_Order, status, status_isi, Due_date
            FROM tbl_master_order_atm
            WHERE {tod_where}
        """)
        tod_candidates = mycursor.fetchall()
        tod_ref_orders = [row['Ref_Order'] for row in tod_candidates]

        mycursor.execute(f"""
            UPDATE tbl_master_order_atm
            SET Status = '5',
                status_isi = '1',
                Status_Order = 'Confirmed'
            WHERE {tod_where}
        """)
        tod_updated = mycursor.rowcount

        mydb.commit()

        res = {
            'status': 'success',
            'executed_at': executed_at,
            'due_date': due_date,
            'pbk_to_tod': {
                'updated_rows': pbk_updated,
                'ref_orders': pbk_ref_orders,
            },
            'tod_to_confirmed': {
                'updated_rows': tod_updated,
                'ref_orders': tod_ref_orders,
            },
        }

        # #region agent log
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-4b53eb.log', 'a') as _dbg:
                _dbg.write(json.dumps({
                    'sessionId': '4b53eb',
                    'runId': 'autoreceived-confirmed-fix',
                    'hypothesisId': 'H1',
                    'location': 'api_general_routes.py:autoreceived:complete',
                    'message': 'autoreceived_success',
                    'data': res,
                    'timestamp': round(__import__('time').time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion

        _insert_autoreceived_audit(
            'SUCCESS',
            f"pbk_to_tod={pbk_updated} | tod_to_confirmed={tod_updated} | due_date={due_date}",
            res,
        )

        return json.dumps(res)

    except Exception as e:
        mydb.rollback()
        logging.error(
            "autoreceived FAILED step=%s error=%s",
            failed_step,
            str(e),
            exc_info=True,
        )

        error_res = {
            'status': 'failed',
            'error': str(e),
            'failed_step': failed_step,
        }

        # #region agent log
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', 'a') as _dbg:
                _dbg.write(json.dumps({
                    'sessionId': 'fb0872',
                    'runId': 'autoreceived-pre-fix',
                    'hypothesisId': 'H3',
                    'location': 'api_general_routes.py:autoreceived:error',
                    'message': 'autoreceived_failed',
                    'data': error_res,
                    'timestamp': round(__import__('time').time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion

        _insert_autoreceived_audit(
            'FAILED',
            f"step={failed_step} | error={str(e)}",
            error_res,
        )

        return jsonify(error_res), 500

    finally:
        try:
            mycursor.close()
            mydb.close()
        except Exception:
            pass


def _insert_autoexpired_audit(audit_status, message, detail_dict=None):
    detail = json.dumps(detail_dict or {}, default=str)
    activities = f"AUTO_EXPIRED {audit_status.upper()} | {message} | detail={detail}"
    try:
        audit_db = connect_to_database()
        audit_cursor = audit_db.cursor()
        audit_cursor.execute(
            """INSERT INTO audit_trail (user_id, activities, apps, module)
               VALUES (%s, %s, %s, %s)""",
            ('SYSTEM', activities, 'JetsNet Terminal', 'autoexpired'),
        )
        audit_db.commit()
        audit_db.close()
    except Exception as audit_err:
        logging.error(
            "autoexpired audit trail insert failed: %s",
            audit_err,
            exc_info=True,
        )


def _autoexpired_due_date_clause():
    return "due_date < CURDATE()"


def _autoexpired_terminal_exclude_clause():
    return """
        Status_Order NOT IN (
            'REJECTED', 'Rejected', 'Rejected2',
            'CANCEL', 'Cancel',
            'Expired'
        )
    """


def _autoexpired_run_step(mycursor, step_key, where_clause, new_status_order):
    due_clause = _autoexpired_due_date_clause()
    terminal_clause = _autoexpired_terminal_exclude_clause()
    full_where = f"""
        {due_clause}
          AND {terminal_clause}
          AND {where_clause}
    """
    mycursor.execute(f"""
        SELECT Ref_Order, status, status_isi, Status_Order, due_date
        FROM tbl_master_order_atm
        WHERE {full_where}
    """)
    candidates = mycursor.fetchall()
    ref_orders = [row['Ref_Order'] for row in candidates]

    mycursor.execute(f"""
        UPDATE tbl_master_order_atm
        SET Status_Order = %s
        WHERE {full_where}
    """, (new_status_order,))

    return {
        'updated_rows': mycursor.rowcount,
        'ref_orders': ref_orders,
    }


#============================================================================
# 16. /api/v1/autoexpired
# Auto-update overdue orders based on status / Status_Order
#============================================================================
@api_general_routes.route('/api/v1/autoexpired', methods=['GET'])
def autoexpired():
    tz = timezone('Asia/Jakarta')
    executed_at = datetime.now(tz).isoformat()
    due_date_cutoff = datetime.now(tz).strftime('%Y-%m-%d')
    failed_step = None

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)

    steps = [
        (
            'opa_to_rejected',
            """
                status = '1'
                  AND (Status_Order = 'Ordered' OR Status_Order = '' OR Status_Order IS NULL)
            """,
            'REJECTED',
        ),
        (
            'pbk_to_rejected',
            """
                status = '2'
                  AND status_isi = '0'
                  AND Status_Order IN ('Approved', 'APPROVED')
            """,
            'REJECTED',
        ),
        (
            'received_to_cancel',
            """
                status_isi = '1'
                  AND Status_Order = 'Received'
            """,
            'CANCEL',
        ),
        (
            'confirmed_to_cancel',
            """
                status_isi = '1'
                  AND Status_Order = 'Confirmed'
            """,
            'CANCEL',
        ),
    ]

    try:
        results = {}
        for step_key, where_clause, new_status_order in steps:
            failed_step = step_key
            results[step_key] = _autoexpired_run_step(
                mycursor,
                step_key,
                where_clause,
                new_status_order,
            )

        mydb.commit()

        res = {
            'status': 'success',
            'executed_at': executed_at,
            'due_date_cutoff': due_date_cutoff,
            **results,
        }

        # #region agent log
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log', 'a') as _dbg:
                _dbg.write(json.dumps({
                    'sessionId': '70fab4',
                    'runId': 'autoexpired-post-fix',
                    'hypothesisId': 'H1',
                    'location': 'api_general_routes.py:autoexpired:complete',
                    'message': 'autoexpired_success',
                    'data': res,
                    'timestamp': round(__import__('time').time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion

        total_updated = sum(step['updated_rows'] for step in results.values())
        _insert_autoexpired_audit(
            'SUCCESS',
            (
                f"opa_to_rejected={results['opa_to_rejected']['updated_rows']} | "
                f"pbk_to_rejected={results['pbk_to_rejected']['updated_rows']} | "
                f"received_to_cancel={results['received_to_cancel']['updated_rows']} | "
                f"confirmed_to_cancel={results['confirmed_to_cancel']['updated_rows']} | "
                f"total={total_updated} | cutoff={due_date_cutoff}"
            ),
            res,
        )

        return json.dumps(res)

    except Exception as e:
        mydb.rollback()
        logging.error(
            "autoexpired FAILED step=%s error=%s",
            failed_step,
            str(e),
            exc_info=True,
        )

        error_res = {
            'status': 'failed',
            'error': str(e),
            'failed_step': failed_step,
        }

        # #region agent log
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log', 'a') as _dbg:
                _dbg.write(json.dumps({
                    'sessionId': '70fab4',
                    'runId': 'autoexpired-post-fix',
                    'hypothesisId': 'H2',
                    'location': 'api_general_routes.py:autoexpired:error',
                    'message': 'autoexpired_failed',
                    'data': error_res,
                    'timestamp': round(__import__('time').time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion

        _insert_autoexpired_audit(
            'FAILED',
            f"step={failed_step} | error={str(e)}",
            error_res,
        )

        return jsonify(error_res), 500

    finally:
        try:
            mycursor.close()
            mydb.close()
        except Exception:
            pass

