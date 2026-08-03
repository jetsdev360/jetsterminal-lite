"""Admin online CSV generation + SFTP upload with background job tracking."""
import csv
import io
import json
import os
import threading
import time
import uuid
from datetime import datetime

import mysql.connector
import paramiko

from db_config import DB_CONFIG

DEBUG_LOG_PATH = '/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log'
SESSION_ID = '549cc7'

SFTP_HOST = os.getenv('ADMIN_ONLINE_SFTP_HOST', '10.131.12.87')
SFTP_PORT = int(os.getenv('ADMIN_ONLINE_SFTP_PORT', '22'))
SFTP_USER = os.getenv('ADMIN_ONLINE_SFTP_USER', 'jetsfam')
SFTP_PASS = os.getenv('ADMIN_ONLINE_SFTP_PASSWORD', 'J3ts@2026123')
SFTP_PATH = os.getenv('ADMIN_ONLINE_SFTP_PATH', '/cms/ncr-app/ecp/order')
SFTP_TIMEOUT = int(os.getenv('ADMIN_ONLINE_SFTP_TIMEOUT', '30'))

_table_ready = False
_table_lock = threading.Lock()


def _debug_log(location, message, data=None, hypothesis_id='BG'):
    try:
        entry = json.dumps({
            'sessionId': SESSION_ID,
            'timestamp': round(time.time() * 1000),
            'location': location,
            'message': message,
            'data': data or {},
            'hypothesisId': hypothesis_id,
            'runId': 'bg-optimize',
        })
        with open(DEBUG_LOG_PATH, 'a', encoding='utf-8') as fh:
            fh.write(entry + '\n')
    except Exception:
        pass


def connect_to_database():
    try:
        return mysql.connector.connect(**DB_CONFIG)
    except mysql.connector.Error:
        return None


def ensure_job_table():
    global _table_ready
    if _table_ready:
        return True
    with _table_lock:
        if _table_ready:
            return True
        mydb = connect_to_database()
        if not mydb:
            return False
        try:
            cur = mydb.cursor()
            cur.execute("""
                CREATE TABLE IF NOT EXISTS tbl_admin_online_job (
                    id BIGINT AUTO_INCREMENT PRIMARY KEY,
                    job_id VARCHAR(36) NOT NULL,
                    ref_order VARCHAR(100) NOT NULL,
                    status VARCHAR(20) NOT NULL DEFAULT 'queued',
                    filename VARCHAR(255) NULL,
                    error_message TEXT NULL,
                    db_ms INT NULL,
                    csv_ms INT NULL,
                    sftp_ms INT NULL,
                    total_ms INT NULL,
                    created_by VARCHAR(100) NULL,
                    created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                    updated_at DATETIME DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
                    UNIQUE KEY uk_job_id (job_id),
                    KEY idx_ref_order (ref_order),
                    KEY idx_status (status)
                ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4
            """)
            mydb.commit()
            _table_ready = True
            return True
        finally:
            cur.close()
            mydb.close()


def _update_job(job_id, **fields):
    ensure_job_table()
    mydb = connect_to_database()
    if not mydb:
        return
    allowed = {'status', 'filename', 'error_message', 'db_ms', 'csv_ms', 'sftp_ms', 'total_ms'}
    sets = []
    values = []
    for key, val in fields.items():
        if key in allowed:
            sets.append(f"{key} = %s")
            values.append(val)
    if not sets:
        mydb.close()
        return
    values.append(job_id)
    try:
        cur = mydb.cursor()
        cur.execute(
            f"UPDATE tbl_admin_online_job SET {', '.join(sets)} WHERE job_id = %s",
            tuple(values),
        )
        mydb.commit()
    finally:
        cur.close()
        mydb.close()


def _create_job(ref_order, created_by=None):
    ensure_job_table()
    job_id = str(uuid.uuid4())
    mydb = connect_to_database()
    if not mydb:
        return None
    try:
        cur = mydb.cursor()
        cur.execute(
            """INSERT INTO tbl_admin_online_job (job_id, ref_order, status, created_by)
               VALUES (%s, %s, 'queued', %s)""",
            (job_id, ref_order, created_by),
        )
        mydb.commit()
        return job_id
    finally:
        cur.close()
        mydb.close()


def get_order_nominal_setuju(ref_order):
    mydb = connect_to_database()
    if not mydb:
        return 0
    try:
        cur = mydb.cursor(dictionary=True)
        cur.execute(
            "SELECT Nominal_Setuju AS nominal_setuju FROM tbl_master_order_atm WHERE ref_order = %s LIMIT 1",
            (ref_order,),
        )
        row = cur.fetchone()
        if row and row.get('nominal_setuju'):
            return int(float(row['nominal_setuju']))
        return 0
    finally:
        cur.close()
        mydb.close()


def _fetch_order_rows(ref_order):
    current_date = datetime.now().strftime("%d%m%Y")
    current_time = datetime.now().strftime("%H:%M")
    mydb = connect_to_database()
    if not mydb:
        return None, 'Database connection failed'
    try:
        cur = mydb.cursor(dictionary=True)
        select_query = """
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
                  '<DUE_DATE>',DATE_FORMAT(A.Due_date, '%%d%%m%%Y'),'</DUE_DATE>',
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
        """.format(current_date=current_date, current_time=current_time)
        cur.execute(select_query, (ref_order,))
        rows = cur.fetchall()
        return rows, None
    finally:
        cur.close()
        mydb.close()


def _extract_xml_value(params_str, tag_name):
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


def _build_csv(rows):
    csv_header = [
        'ORD_DATE', 'ORD_TIME', 'USERNAME1', 'USERNAME2', 'CASHP_ID', 'CASHP_TYP',
        'P_NAME', 'REFERENC', 'OWNER_ID', 'DEPT1_ID', 'DUE_DATE', 'DUE_TIME',
        'DENOM_ID', 'ACT_AMT', 'ACTN_ID', 'SCHED_ID', 'STATUS', 'BALANCE_ID',
        'CUSTOM01', 'CUSTOM02', 'CUSTOM03', 'CUSTOM04', 'CUSTOM05',
        'CUSTOM06', 'CUSTOM07', 'CUSTOM08', 'CUSTOM09', 'CUSTOM10', 'OVERRWF',
    ]
    csv_rows = []
    for row in rows:
        params_str = row.get('params', '')
        csv_rows.append([
            _extract_xml_value(params_str, tag) for tag in csv_header
        ])
    output = io.StringIO()
    writer = csv.writer(output)
    writer.writerow(csv_header)
    writer.writerows(csv_rows)
    csv_content = output.getvalue()
    output.close()
    return csv_content, len(csv_rows)


def _upload_sftp(csv_file_path, filename):
    import socket
    sock = socket.create_connection((SFTP_HOST, SFTP_PORT), timeout=SFTP_TIMEOUT)
    transport = paramiko.Transport(sock)
    transport.connect(username=SFTP_USER, password=SFTP_PASS)
    sftp = paramiko.SFTPClient.from_transport(transport)
    try:
        remote_file = f"{SFTP_PATH}/{filename}"
        sftp.put(csv_file_path, remote_file)
    finally:
        sftp.close()
        transport.close()


def process_admin_online_sync(ref_order):
    """Synchronous processing — used by background worker and sync API mode."""
    t0 = time.time()
    nominal = get_order_nominal_setuju(ref_order)
    if nominal <= 0:
        return {
            'status': 'skipped',
            'ref_order': ref_order,
            'message': 'nominal_setuju kosong, admin online dilewati',
        }

    t_db = time.time()
    rows, err = _fetch_order_rows(ref_order)
    db_ms = round((time.time() - t_db) * 1000)
    if err:
        return {'status': 'failed', 'ref_order': ref_order, 'message': err, 'db_ms': db_ms}
    if not rows:
        return {'status': 'failed', 'ref_order': ref_order, 'message': 'No data found for this ref_order', 'db_ms': db_ms}

    t_csv = time.time()
    csv_content, row_count = _build_csv(rows)
    timestamp = datetime.now().strftime("%Y-%m-%d.%H%M%S")
    filename = f"batchadmin_ORDERS_{timestamp}_jets.csv"
    csv_folder = os.path.join(os.getcwd(), 'admin_online')
    os.makedirs(csv_folder, exist_ok=True)
    csv_file_path = os.path.join(csv_folder, filename)
    with open(csv_file_path, 'w', encoding='utf-8') as fh:
        fh.write(csv_content)
    csv_ms = round((time.time() - t_csv) * 1000)

    t_sftp = time.time()
    try:
        _upload_sftp(csv_file_path, filename)
        sftp_ms = round((time.time() - t_sftp) * 1000)
        total_ms = round((time.time() - t0) * 1000)
        # #region agent log
        _debug_log('admin_online_service:sync_success', 'admin online completed', {
            'ref_order': ref_order,
            'db_ms': db_ms,
            'csv_ms': csv_ms,
            'sftp_ms': sftp_ms,
            'total_ms': total_ms,
            'filename': filename,
        }, 'H-SFTP')
        # #endregion
        return {
            'status': 'success',
            'ref_order': ref_order,
            'message': 'CSV file generated and uploaded successfully',
            'filename': filename,
            'rows_count': row_count,
            'db_ms': db_ms,
            'csv_ms': csv_ms,
            'sftp_ms': sftp_ms,
            'total_ms': total_ms,
        }
    except Exception as exc:
        sftp_ms = round((time.time() - t_sftp) * 1000)
        total_ms = round((time.time() - t0) * 1000)
        # #region agent log
        _debug_log('admin_online_service:sync_failed', 'admin online SFTP failed', {
            'ref_order': ref_order,
            'db_ms': db_ms,
            'csv_ms': csv_ms,
            'sftp_ms': sftp_ms,
            'total_ms': total_ms,
            'error': str(exc),
        }, 'H-SFTP')
        # #endregion
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'message': f'SFTP upload failed: {exc}',
            'filename': filename,
            'rows_count': row_count,
            'db_ms': db_ms,
            'csv_ms': csv_ms,
            'sftp_ms': sftp_ms,
            'total_ms': total_ms,
        }


def _run_job(job_id, ref_order):
    t0 = time.time()
    try:
        _update_job(job_id, status='processing')
        # #region agent log
        _debug_log('admin_online_service:job_start', 'background job started', {
            'job_id': job_id,
            'ref_order': ref_order,
        }, 'H-BG')
        # #endregion

        nominal = get_order_nominal_setuju(ref_order)
        if nominal <= 0:
            _update_job(job_id, status='skipped', error_message='nominal_setuju kosong', total_ms=round((time.time() - t0) * 1000))
            return

        result = process_admin_online_sync(ref_order)
        _update_job(
            job_id,
            status=result.get('status', 'failed'),
            filename=result.get('filename'),
            error_message=result.get('message') if result.get('status') != 'success' else None,
            db_ms=result.get('db_ms'),
            csv_ms=result.get('csv_ms'),
            sftp_ms=result.get('sftp_ms'),
            total_ms=result.get('total_ms'),
        )
        # #region agent log
        _debug_log('admin_online_service:job_end', 'background job finished', {
            'job_id': job_id,
            'ref_order': ref_order,
            'status': result.get('status'),
            'total_ms': result.get('total_ms'),
        }, 'H-BG')
        # #endregion
    except Exception as exc:
        _update_job(
            job_id,
            status='failed',
            error_message=str(exc),
            total_ms=round((time.time() - t0) * 1000),
        )
        # #region agent log
        _debug_log('admin_online_service:job_error', 'background job exception', {
            'job_id': job_id,
            'ref_order': ref_order,
            'error': str(exc),
        }, 'H-BG')
        # #endregion


def enqueue_admin_online(ref_order, created_by=None):
    """Queue admin online job; returns immediately with job_id."""
    t0 = time.time()
    if not ref_order:
        return {'status': 'failed', 'error': 'ref_order parameter is required'}

    job_id = _create_job(ref_order, created_by)
    if not job_id:
        return {'status': 'failed', 'error': 'Failed to create job record'}

    thread = threading.Thread(target=_run_job, args=(job_id, ref_order), daemon=True)
    thread.start()

    enqueue_ms = round((time.time() - t0) * 1000)
    # #region agent log
    _debug_log('admin_online_service:enqueue', 'job enqueued', {
        'job_id': job_id,
        'ref_order': ref_order,
        'enqueue_ms': enqueue_ms,
    }, 'H-BG')
    # #endregion

    return {
        'status': 'queued',
        'job_id': job_id,
        'ref_order': ref_order,
        'message': 'Admin online diproses di background',
        'enqueue_ms': enqueue_ms,
    }


def get_jobs_status(job_ids=None, ref_orders=None):
    ensure_job_table()
    mydb = connect_to_database()
    if not mydb:
        return {'status': 'failed', 'error': 'Database connection failed', 'data': []}
    try:
        cur = mydb.cursor(dictionary=True)
        if job_ids:
            ids = [j.strip() for j in job_ids.split(',') if j.strip()]
            if not ids:
                return {'status': 'failed', 'error': 'job_ids empty', 'data': []}
            placeholders = ','.join(['%s'] * len(ids))
            cur.execute(
                f"""SELECT job_id, ref_order, status, filename, error_message,
                           db_ms, csv_ms, sftp_ms, total_ms, created_at, updated_at
                    FROM tbl_admin_online_job WHERE job_id IN ({placeholders})
                    ORDER BY created_at DESC""",
                tuple(ids),
            )
        elif ref_orders:
            refs = [r.strip() for r in ref_orders.split(',') if r.strip()]
            if not refs:
                return {'status': 'failed', 'error': 'ref_orders empty', 'data': []}
            placeholders = ','.join(['%s'] * len(refs))
            cur.execute(
                f"""SELECT job_id, ref_order, status, filename, error_message,
                           db_ms, csv_ms, sftp_ms, total_ms, created_at, updated_at
                    FROM tbl_admin_online_job WHERE ref_order IN ({placeholders})
                    ORDER BY created_at DESC LIMIT 50""",
                tuple(refs),
            )
        else:
            cur.execute(
                """SELECT job_id, ref_order, status, filename, error_message,
                          db_ms, csv_ms, sftp_ms, total_ms, created_at, updated_at
                   FROM tbl_admin_online_job
                   WHERE status IN ('queued', 'processing')
                   ORDER BY created_at DESC LIMIT 20"""
            )
        rows = cur.fetchall()
        for row in rows:
            for key in ('created_at', 'updated_at'):
                if row.get(key) and hasattr(row[key], 'strftime'):
                    row[key] = row[key].strftime('%Y-%m-%d %H:%M:%S')
        pending = sum(1 for r in rows if r.get('status') in ('queued', 'processing'))
        return {
            'status': 'success',
            'data': rows,
            'pending_count': pending,
            'all_done': pending == 0,
        }
    finally:
        cur.close()
        mydb.close()
