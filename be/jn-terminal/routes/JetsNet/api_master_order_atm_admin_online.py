from flask import Blueprint, request
from db_config import DB_CONFIG
from datetime import datetime, timedelta
import os
import json
import logging
import glob
import csv
import time
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
import paramiko
from model.model_master import getMasterOrderAtmAdminOnline

load_dotenv()

api_master_order_atm_admin_online = Blueprint(
    'master_order_atm_admin_online', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# Admin Online - List order Confirmed / Approved / Received
# ============================================================================

@api_master_order_atm_admin_online.route("/api/v1/com/master_order_atm/listAdminOnline", methods=["GET"])
def apiMasterOrderAtmListAdminOnline():
    def _empty(val):
        return val in (None, '', 'all')

    mesin_id = request.args.get('mesin_id')
    ref_order = request.args.get('ref_order')
    order_date_from = request.args.get('order_date_from')
    order_date_to = request.args.get('order_date_to')
    due_date_from = request.args.get('due_date_from')
    due_date_to = request.args.get('due_date_to')
    status_order = request.args.get('status_order')

    where_clauses = []
    params = []

    if not _empty(status_order):
        where_clauses.append("Status_Order = %s")
        params.append(status_order)
    else:
        where_clauses.append("Status_Order IN ('Confirmed', 'Approved', 'Received')")

    if not _empty(mesin_id):
        where_clauses.append("Mesin_Id LIKE %s")
        params.append("%" + str(mesin_id).strip() + "%")

    if not _empty(ref_order):
        where_clauses.append("Ref_Order LIKE %s")
        params.append("%" + str(ref_order).strip() + "%")

    if not _empty(order_date_from):
        where_clauses.append("DATE(Order_Date) >= %s")
        params.append(order_date_from)

    if not _empty(order_date_to):
        where_clauses.append("DATE(Order_Date) <= %s")
        params.append(order_date_to)

    if not _empty(due_date_from):
        where_clauses.append("DATE(Due_date) >= %s")
        params.append(due_date_from)

    if not _empty(due_date_to):
        where_clauses.append("DATE(Due_date) <= %s")
        params.append(due_date_to)

    where_suffix = " AND ".join(where_clauses[1:]) if len(where_clauses) > 1 else ""
    base_status_clause = where_clauses[0] if where_clauses else "Status_Order IN ('Confirmed', 'Approved', 'Received')"

    query = getMasterOrderAtmAdminOnline(where_suffix, base_status_clause=base_status_clause)
    mydb = connect_to_database()
    if not mydb:
        return json.dumps({'status': 'failed', 'message': 'Database connection failed', 'data': []})

    mycursor = mydb.cursor(dictionary=True)
    if params:
        mycursor.execute(query, tuple(params))
    else:
        mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = len(myresult)
    mydb.close()

    status_counts = {}
    for row in myresult:
        s = row.get('Status_Order') or ''
        status_counts[s] = status_counts.get(s, 0) + 1

    # #region agent log
    try:
        with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-d10515.log', 'a') as _dbg:
            _dbg.write(json.dumps({
                'sessionId': 'd10515',
                'runId': 'admin-online-list',
                'hypothesisId': 'H2',
                'location': 'api_master_order_atm_admin_online.py:listAdminOnline',
                'message': 'listAdminOnline_result',
                'data': {
                    'rowCount': rc,
                    'mesin_id': mesin_id or None,
                    'ref_order': ref_order or None,
                    'order_date_from': order_date_from or None,
                    'order_date_to': order_date_to or None,
                    'due_date_from': due_date_from or None,
                    'due_date_to': due_date_to or None,
                    'status_order': status_order or None,
                    'statusCounts': status_counts,
                },
                'timestamp': round(time.time() * 1000),
            }) + '\n')
    except Exception:
        pass
    # #endregion

    if rc == 0:
        stat = 'success'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'mesin_id': row['Mesin_Id'],
                'order_date': str(row['Order_Date']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'nama_bank': row['Nama_Bank'],
                'jenis': row['Jenis'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'mata_uang': row['Mata_Uang'],
                'denom': row['Denom'],
                'depot_id': row['DEPOT_ID'],
                'nama_pjpur': row['Nama_Pjpur'],
                'rekomendasi': row['Rekomendasi'],
                'alasan': row['Alasan'],
                'nominal_order': row['Nominal_Order'],
                'nominal_setuju': row['Nominal_Setuju'],
                'kode_rcc': row['Kode_Rcc'],
                'kode_depo': row['Kode_Depo'],
                'status_order': row['Status_Order'],
                'status': row['Status'],
                'userid': row['Userid'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['Pjpur_Approved'],
                'keterangan': row['Keterangan'],
                'lembar': row['Lembar'],
                'lembar_setuju': row['Lembar_Setuju'],
                'sumber_dana': row['Sumber_Dana'],
                'status_isi': row['status_isi'],
                'keterangan_batal': row['keterangan_batal'],
                'servicer': row['servicer'],
                'id': row['id'],
            } for row in myresult
        ]

    return json.dumps({'status': stat, 'data': item_data})


# ============================================================================
# Residual Daily - List summary per tanggal dari tbl_sisa_kas_atm_c
# ============================================================================

@api_master_order_atm_admin_online.route("/api/v1/com/master_order_atm/listResidualDaily", methods=["GET"])
def apiMasterOrderAtmListResidualDaily():
    """Summary residual harian dari tbl_sisa_kas_atm_c (30 hari terakhir)."""
    try:
        conn = connect_to_database()
        if not conn:
            return json.dumps({'status': 'failed', 'message': 'Database connection failed', 'data': []})

        cursor = conn.cursor(dictionary=True)
        query = """
            SELECT 
                DATE(Tanggal) AS tanggal,
                COUNT(DISTINCT Referenc_Master) AS total_ref,
                COALESCE(SUM(Nominal), 0) AS total_nominal
            FROM tbl_sisa_kas_atm_c
            GROUP BY DATE(Tanggal)
            ORDER BY tanggal DESC
            LIMIT 30
        """
        cursor.execute(query)
        rows = cursor.fetchall()
        cursor.close()
        conn.close()

        for r in rows:
            if isinstance(r['tanggal'], datetime):
                r['tanggal'] = r['tanggal'].strftime('%Y-%m-%d')
            else:
                r['tanggal'] = str(r['tanggal'])

        res = {
            'status': 'success',
            'data': rows
        }
        return json.dumps(res)

    except Exception as e:
        logging.error(f"listResidualDaily - Unexpected error: {str(e)}")
        return json.dumps({'status': 'failed', 'message': f'Unexpected error: {str(e)}', 'data': []})

# ============================================================================
# SFTP - List files from AdminOnline folder
# ============================================================================

@api_master_order_atm_admin_online.route("/api/v1/com/master_order_atm/listSftpFiles", methods=["GET"])
def apiMasterOrderAtmListSftpFiles():
    """
    Endpoint untuk menampilkan list file dari folder SFTP
    Mendukung type: 'repush' atau 'residual'
    """
    try:
        # Get type parameter (repush or residual)
        file_type = request.args.get('type', 'repush')
        
        # Konfigurasi server SFTP berdasarkan type:
        # - order / repush  : server lama
        # - residual        : server baru
        if file_type == 'residual':
            # Server RESIDUAL (baru)
            sftp_host = "10.131.12.87"
            sftp_port = 22
            sftp_username = "-"  # sesuaikan jika berbeda
            sftp_password = "-"    # sesuaikan jika berbeda
            sftp_path = "/Ren/Jalin/CMS/RESIDUAL/Inbound/"
        else:
            # Server ORDER (lama) – default / repush
            sftp_host = "10.131.12.87"
            sftp_port = 22
            sftp_username = "jetsfam"
            sftp_password = "J3ts@2026123"
            sftp_path = "/cms/ncr-app/ecp/order"
        
        # Create SSH client
        ssh = paramiko.SSHClient()
        ssh.set_missing_host_key_policy(paramiko.AutoAddPolicy())
        
        # Connect to SFTP server
        ssh.connect(
            hostname=sftp_host,
            port=sftp_port,
            username=sftp_username,
            password=sftp_password,
            timeout=10
        )
        
        # Open SFTP connection
        sftp = ssh.open_sftp()
        
        # List files in the directory
        files = []
        try:
            file_list = sftp.listdir_attr(sftp_path)
            
            for file_attr in file_list:
                file_info = {
                    'filename': file_attr.filename,
                    'size': file_attr.st_size,
                    'modified': datetime.fromtimestamp(file_attr.st_mtime).strftime('%Y-%m-%d %H:%M:%S'),
                    'is_directory': file_attr.st_mode & 0o040000 != 0  # Check if it's a directory
                }
                files.append(file_info)
            
            # Sort by modified time (newest first)
            files.sort(key=lambda x: x['modified'], reverse=True)
            
            stat = 'success'
            message = f'Successfully retrieved {len(files)} files from SFTP'
            
        except Exception as e:
            stat = 'failed'
            message = f'Error listing files: {str(e)}'
            files = []
        
        # Close SFTP and SSH connections
        sftp.close()
        ssh.close()
        
        res = {
            'status': stat,
            'message': message,
            'path': sftp_path,
            'type': file_type,
            'data': files
        }
        item_json = json.dumps(res)
        return (item_json)
        
    except paramiko.AuthenticationException:
        res = {
            'status': 'failed',
            'message': 'Authentication failed. Please check username and password.',
            'data': []
        }
        item_json = json.dumps(res)
        return (item_json)
        
    except paramiko.SSHException as e:
        res = {
            'status': 'failed',
            'message': f'SSH connection error: {str(e)}',
            'data': []
        }
        item_json = json.dumps(res)
        return (item_json)
        
    except Exception as e:
        res = {
            'status': 'failed',
            'message': f'Unexpected error: {str(e)}',
            'data': []
        }
        item_json = json.dumps(res)
        return (item_json)

# ============================================================================
# Re-push file to SFTP - Mencari file yang sudah ada berdasarkan TID dan tanggal
# ============================================================================

@api_master_order_atm_admin_online.route("/api/v1/com/master_order_atm/repushSftp", methods=["POST"])
def apiMasterOrderAtmRepushSftp():
    """
    Endpoint untuk re-push file CSV yang sudah ada di server ke SFTP
    Mencari file berdasarkan TID (mesin_id) dan tanggal (due_date)
    """
    try:
        # Get parameters from request - try form data first, then JSON, then query string (args)
        ref_order = (request.form.get('ref_order') or 
                    (request.json.get('ref_order') if request.is_json else None) or
                    request.args.get('ref_order'))
        
        mesin_id = (request.form.get('mesin_id') or 
                   (request.json.get('mesin_id') if request.is_json else None) or
                   request.args.get('mesin_id'))
        
        due_date = (request.form.get('due_date') or 
                   (request.json.get('due_date') if request.is_json else None) or
                   request.args.get('due_date'))
        
        # Debug logging
        print(f"RepushSftp - Received parameters:")
        print(f"  ref_order: {ref_order}")
        print(f"  mesin_id: {mesin_id}")
        print(f"  due_date: {due_date}")
        print(f"  request.form: {dict(request.form)}")
        print(f"  request.args: {dict(request.args)}")
        print(f"  request.is_json: {request.is_json}")
        logging.error(f"RepushSftp - Received parameters: ref_order={ref_order}, mesin_id={mesin_id}, due_date={due_date}")
        
        if not ref_order or not mesin_id or not due_date:
            res = {
                'status': 'failed',
                'message': 'Missing required parameters: ref_order, mesin_id, and due_date are required'
            }
            return json.dumps(res)
        
        # Convert due_date to format for filename search
        # File format: batchadmin_ORDERS_YYYY-MM-DD.*.csv
        try:
            # Clean due_date (remove time if present)
            if ' ' in due_date:
                due_date = due_date.split(' ')[0]
            
            # Parse due_date (format: YYYY-MM-DD or DD-MM-YYYY)
            if '-' in due_date:
                date_parts = due_date.split('-')
                if len(date_parts[0]) == 4:  # YYYY-MM-DD
                    date_obj = datetime.strptime(due_date, '%Y-%m-%d')
                    date_str_filename = date_obj.strftime('%Y-%m-%d')  # YYYY-MM-DD for filename
                    date_str_content = date_obj.strftime('%d%m%Y')  # DDMMYYYY for content search
                else:  # DD-MM-YYYY
                    date_obj = datetime.strptime(due_date, '%d-%m-%Y')
                    date_str_filename = date_obj.strftime('%Y-%m-%d')  # YYYY-MM-DD for filename
                    date_str_content = date_obj.strftime('%d%m%Y')  # DDMMYYYY for content search
            else:
                date_obj = datetime.strptime(due_date, '%Y-%m-%d')
                date_str_filename = date_obj.strftime('%Y-%m-%d')  # YYYY-MM-DD for filename
                date_str_content = date_obj.strftime('%d%m%Y')  # DDMMYYYY for content search
        except Exception as e:
            res = {
                'status': 'failed',
                'message': f'Invalid date format: {str(e)}'
            }
            return json.dumps(res)
        
        # Search for existing CSV file in admin_online folder
        csv_folder = os.path.join(os.getcwd(), 'admin_online')
        
        if not os.path.exists(csv_folder):
            res = {
                'status': 'failed',
                'message': f'CSV folder not found: {csv_folder}'
            }
            return json.dumps(res)
        
        # Search for file with pattern: batchadmin_ORDERS_YYYY-MM-DD.*_jets.csv
        # Example: batchadmin_ORDERS_2025-11-27.094924_jets.csv
        pattern = os.path.join(csv_folder, f'batchadmin_ORDERS_{date_str_filename}.*_jets.csv')
        matching_files = glob.glob(pattern)
        
        print(f"RepushSftp - Searching for files with pattern: batchadmin_ORDERS_{date_str_filename}.*_jets.csv")
        print(f"RepushSftp - Found {len(matching_files)} matching files")
        
        # Filter files by checking content for ref_order and mesin_id
        found_file = None
        for file_path in matching_files:
            filename = os.path.basename(file_path)
            print(f"RepushSftp - Checking file: {filename}")
            
            try:
                with open(file_path, 'r', encoding='utf-8') as f:
                    content = f.read()
                    lines = content.split('\n')
                    
                    # Check header to find column positions
                    if len(lines) > 0:
                        header = lines[0].split(',')
                        try:
                            ref_idx = header.index('REFERENC')
                            cashp_idx = header.index('CASHP_ID')
                            due_date_idx = header.index('DUE_DATE')
                        except ValueError:
                            # If columns not found, try simple string search
                            if ref_order in content and mesin_id in content:
                                found_file = file_path
                                print(f"RepushSftp - Found file by simple search: {filename}")
                                break
                            continue
                        
                        # Check each data row
                        for line in lines[1:]:
                            if not line.strip():
                                continue
                            
                            row_data = line.split(',')
                            if len(row_data) > max(ref_idx, cashp_idx, due_date_idx):
                                file_ref_order = row_data[ref_idx].strip()
                                file_mesin_id = row_data[cashp_idx].strip()
                                file_due_date = row_data[due_date_idx].strip()
                                
                                # Check if this row matches our criteria
                                if (file_ref_order == ref_order and 
                                    file_mesin_id == mesin_id and
                                    (date_str_content in file_due_date or date_str_content[:6] in file_due_date)):
                                    found_file = file_path
                                    print(f"RepushSftp - Found matching file: {filename}")
                                    print(f"  - REFERENC: {file_ref_order}")
                                    print(f"  - CASHP_ID: {file_mesin_id}")
                                    print(f"  - DUE_DATE: {file_due_date}")
                                    break
                        
                        if found_file:
                            break
                            
            except Exception as e:
                print(f"RepushSftp - Error reading file {filename}: {str(e)}")
                continue
        
        # If still not found, try broader search in all batchadmin_ORDERS files
        if not found_file:
            print(f"RepushSftp - Trying broader search in all batchadmin_ORDERS files")
            pattern_all = os.path.join(csv_folder, 'batchadmin_ORDERS_*_jets.csv')
            all_files = glob.glob(pattern_all)
            
            for file_path in all_files:
                filename = os.path.basename(file_path)
                try:
                    with open(file_path, 'r', encoding='utf-8') as f:
                        content = f.read()
                        # Simple check: if file contains ref_order and mesin_id
                        if ref_order in content and mesin_id in content:
                            # Also check if date matches (either in filename or content)
                            if date_str_filename in filename or date_str_content in content:
                                found_file = file_path
                                print(f"RepushSftp - Found file by broader search: {filename}")
                                break
                except Exception as e:
                    continue
        
        if not found_file:
            res = {
                'status': 'failed',
                'message': f'File not found for TID: {mesin_id}, Date: {due_date}, Ref Order: {ref_order}'
            }
            return json.dumps(res)
        
        # Get filename for SFTP upload
        filename = os.path.basename(found_file)
        
        # SFTP credentials untuk ORDER (tetap di server lama)
        sftp_host = "10.131.12.87"
        sftp_port = 22
        sftp_username = "jetsfam"
        sftp_password = "J3ts@2026123"
        sftp_path = "/cms/ncr-app/ecp/order"
        
        # Upload file to SFTP
        try:
            transport = paramiko.Transport((sftp_host, sftp_port))
            transport.connect(username=sftp_username, password=sftp_password)
            sftp = paramiko.SFTPClient.from_transport(transport)
            
            remote_file = f"{sftp_path}/{filename}"
            
            # Upload file
            sftp.put(found_file, remote_file)
            
            sftp.close()
            transport.close()
            
            res = {
                'status': 'success',
                'message': f'File successfully re-pushed to SFTP: {filename}',
                'filename': filename,
                'local_path': found_file,
                'remote_path': remote_file
            }
            return json.dumps(res)
            
        except paramiko.AuthenticationException:
            res = {
                'status': 'failed',
                'message': 'SFTP authentication failed. Please check credentials.'
            }
            return json.dumps(res)
            
        except paramiko.SSHException as e:
            res = {
                'status': 'failed',
                'message': f'SFTP connection error: {str(e)}'
            }
            return json.dumps(res)
            
        except Exception as e:
            res = {
                'status': 'failed',
                'message': f'Error uploading to SFTP: {str(e)}'
            }
            return json.dumps(res)
        
    except Exception as e:
        res = {
            'status': 'failed',
            'message': f'Unexpected error: {str(e)}'
        }
        return json.dumps(res)

# ============================================================================
# Check Residual Data - Cek apakah data ada di tbl_sisa_kas_atm_c
# ============================================================================

@api_master_order_atm_admin_online.route("/api/v1/com/master_order_atm/checkResidual", methods=["GET", "POST"])
def apiMasterOrderAtmCheckResidual():
    """
    Endpoint untuk mengecek apakah data residual ada di tbl_sisa_kas_atm_c
    Mencari berdasarkan Referenc_Master, CASHP_ID, dan Tanggal
    """
    try:
        # Get parameters from request
        ref_order = (request.form.get('ref_order') or 
                    (request.json.get('ref_order') if request.is_json else None) or
                    request.args.get('ref_order'))
        
        mesin_id = (request.form.get('mesin_id') or 
                   (request.json.get('mesin_id') if request.is_json else None) or
                   request.args.get('mesin_id'))
        
        due_date = (request.form.get('due_date') or 
                   (request.json.get('due_date') if request.is_json else None) or
                   request.args.get('due_date'))
        
        logging.error(f"CheckResidual - Received parameters: ref_order={ref_order}, mesin_id={mesin_id}, due_date={due_date}")
        
        if not ref_order or not mesin_id or not due_date:
            res = {
                'status': 'failed',
                'message': 'Missing required parameters: ref_order, mesin_id, and due_date are required',
                'has_residual': False
            }
            return json.dumps(res)
        
        # Clean due_date (remove time if present)
        if ' ' in due_date:
            due_date = due_date.split(' ')[0]
        
        # Connect to database
        conn = connect_to_database()
        if not conn:
            res = {
                'status': 'failed',
                'message': 'Database connection failed',
                'has_residual': False
            }
            return json.dumps(res)
        
        try:
            cursor = conn.cursor(dictionary=True)
            
            # Query to check if data exists in tbl_sisa_kas_atm_c
            query = """
                SELECT COUNT(*) as count 
                FROM tbl_sisa_kas_atm_c 
                WHERE Referenc_Master = %s 
                AND CASHP_ID = %s 
                AND DATE(Tanggal) = %s
            """
            
            cursor.execute(query, (ref_order, mesin_id, due_date))
            result = cursor.fetchone()
            
            has_residual = result['count'] > 0 if result else False
            
            cursor.close()
            conn.close()
            
            res = {
                'status': 'success',
                'has_residual': has_residual,
                'message': 'Data found' if has_residual else 'Data not found'
            }
            return json.dumps(res)
            
        except mysql.connector.Error as err:
            logging.error(f"CheckResidual - Database error: {str(err)}")
            conn.close()
            res = {
                'status': 'failed',
                'message': f'Database error: {str(err)}',
                'has_residual': False
            }
            return json.dumps(res)
            
    except Exception as e:
        logging.error(f"CheckResidual - Unexpected error: {str(e)}")
        res = {
            'status': 'failed',
            'message': f'Unexpected error: {str(e)}',
            'has_residual': False
        }
        return json.dumps(res)

# ============================================================================
# Push Residual file to SFTP - Mencari file residual dan push ke SFTP
# ============================================================================

@api_master_order_atm_admin_online.route("/api/v1/com/master_order_atm/pushResidual", methods=["POST"])
def apiMasterOrderAtmPushResidual():
    """
    Endpoint untuk push file residual ke SFTP
    Generate CSV dari data tbl_sisa_kas_atm_c berdasarkan ref_order, mesin_id, dan due_date
    Format sama seperti scheduleResidual: BTN_ATM_RESIDUAL_YYYY-MM-DD_jets.csv
    Push ke directory: /usr/himbara/atmc/dev_agung/atmc-file-order-residual-uploader/fileResidual
    """
    try:
        # Get parameters from request
        ref_order = (request.form.get('ref_order') or 
                    (request.json.get('ref_order') if request.is_json else None) or
                    request.args.get('ref_order'))
        
        mesin_id = (request.form.get('mesin_id') or 
                   (request.json.get('mesin_id') if request.is_json else None) or
                   request.args.get('mesin_id'))
        
        due_date = (request.form.get('due_date') or 
                   (request.json.get('due_date') if request.is_json else None) or
                   request.args.get('due_date'))
        
        logging.error(f"PushResidual - Received parameters: ref_order={ref_order}, mesin_id={mesin_id}, due_date={due_date}")
        
        if not ref_order or not mesin_id or not due_date:
            res = {
                'status': 'failed',
                'message': 'Missing required parameters: ref_order, mesin_id, and due_date are required'
            }
            return json.dumps(res)
        
        # Clean and parse due_date
        try:
            # Clean due_date (remove time if present)
            if ' ' in due_date:
                due_date = due_date.split(' ')[0]
            
            # Parse due_date (format: YYYY-MM-DD or DD-MM-YYYY)
            if '-' in due_date:
                date_parts = due_date.split('-')
                if len(date_parts[0]) == 4:  # YYYY-MM-DD
                    date_obj = datetime.strptime(due_date, '%Y-%m-%d')
                else:  # DD-MM-YYYY
                    date_obj = datetime.strptime(due_date, '%d-%m-%Y')
            else:
                date_obj = datetime.strptime(due_date, '%Y-%m-%d')
            
            # Format untuk nama file (YYYY-MM-DD)
            date_str_filename = date_obj.strftime('%Y-%m-%d')
            
        except Exception as e:
            res = {
                'status': 'failed',
                'message': f'Invalid date format: {str(e)}'
            }
            return json.dumps(res)
        
        # Connect to database
        conn = connect_to_database()
        if not conn:
            res = {
                'status': 'failed',
                'message': 'Database connection failed'
            }
            return json.dumps(res)
        
        try:
            cursor = conn.cursor(dictionary=True)
            
            # Query data residual dari tbl_sisa_kas_atm_c berdasarkan ref_order, mesin_id, dan due_date
            query = """
                SELECT 
                    Referenc_Master,
                    CASHP_ID,
                    Denom_id,
                    Tanggal,
                    Due_date,
                    COALESCE(SUM(Nominal), 0) AS ACT_AMT
                FROM tbl_sisa_kas_atm_c
                WHERE Referenc_Master = %s
                AND CASHP_ID = %s
                AND DATE(Due_date) = %s
                GROUP BY 
                    Referenc_Master,
                    CASHP_ID,
                    Denom_id,
                    Tanggal,
                    Due_date
                ORDER BY Referenc_Master, CASHP_ID, Denom_id
            """
            
            logging.error(f"PushResidual - Executing query for ref_order={ref_order}, mesin_id={mesin_id}, due_date={due_date}")
            cursor.execute(query, (ref_order, mesin_id, due_date))
            rows = cursor.fetchall()
            logging.error(f"PushResidual - Retrieved {len(rows)} aggregated rows from tbl_sisa_kas_atm_c")
            
            if not rows:
                cursor.close()
                conn.close()
                res = {
                    'status': 'failed',
                    'message': f'No residual data found for ref_order={ref_order}, mesin_id={mesin_id}, due_date={due_date}'
                }
                return json.dumps(res)
            
            cursor.close()
            conn.close()
            
            # Siapkan direktori lokal untuk menyimpan file residual
            project_root = os.getcwd()
            residual_folder = os.path.join(project_root, "Residual")
            if not os.path.exists(residual_folder):
                os.makedirs(residual_folder, exist_ok=True)
                logging.error(f"PushResidual - Created residual folder at: {residual_folder}")
            
            # Nama file: BTN_ATM_RESIDUAL_YYYY-MM-DD.csv (YYYY-MM-DD = tanggal due_date)
            filename = f"BTN_ATM_RESIDUAL_{date_str_filename}_jets.csv"
            local_file_path = os.path.join(residual_folder, filename)
            
            logging.error(f"PushResidual - Writing CSV file: {local_file_path}")
            
            # Tulis CSV dengan format yang sama seperti scheduleResidual
            with open(local_file_path, mode="w", newline="", encoding="utf-8") as csvfile:
                writer = csv.writer(csvfile)
                # Header sesuai contoh
                writer.writerow(["REFERENC", "CASHP_ID", "CPTYP_ID", "DENOM_ID", "ORD_DATE", "DUE_DATE", "ACT_AMT"])
                
                for r in rows:
                    referenc = r.get("Referenc_Master")
                    cashp_id = r.get("CASHP_ID")
                    cptyp_id = "ATM"
                    # Normalisasi DENOM_ID agar tidak ada .0 (misal 50000.0 -> 50000)
                    raw_denom = r.get("Denom_id")
                    try:
                        denom_id = str(int(float(raw_denom))) if raw_denom is not None else ""
                    except Exception:
                        denom_id = str(raw_denom) if raw_denom is not None else ""
                    
                    tanggal = r.get("Tanggal")
                    due_date_val = r.get("Due_date")
                    
                    # Pastikan format DDMMYYYY
                    try:
                        ord_date_str = tanggal.strftime("%d%m%Y") if isinstance(tanggal, datetime) else datetime.strptime(str(tanggal), "%Y-%m-%d").strftime("%d%m%Y")
                    except Exception:
                        ord_date_str = ""
                    
                    try:
                        due_date_str = due_date_val.strftime("%d%m%Y") if isinstance(due_date_val, datetime) else datetime.strptime(str(due_date_val), "%Y-%m-%d").strftime("%d%m%Y")
                    except Exception:
                        due_date_str = ""
                    
                    act_amt = r.get("ACT_AMT", 0)
                    
                    writer.writerow([
                        referenc,
                        cashp_id,
                        cptyp_id,
                        denom_id,
                        ord_date_str,
                        due_date_str,
                        int(act_amt) if act_amt is not None else 0
                    ])
            
            logging.error(f"PushResidual - CSV file generated successfully: {local_file_path}")
            
            # SFTP credentials untuk RESIDUAL (server baru)
            sftp_host = "10.131.12.87"
            sftp_port = 22
            sftp_username = "-"  # sesuaikan jika berbeda
            sftp_password = "-"    # sesuaikan jika berbeda
            sftp_path = "/Ren/Jalin/CMS/RESIDUAL/Inbound/"

            # Upload file ke SFTP secara sequential
            try:
                logging.error(f"PushResidual - Connecting to SFTP {sftp_host}:{sftp_port}")
                transport = paramiko.Transport((sftp_host, sftp_port))
                transport.connect(username=sftp_username, password=sftp_password)
                sftp = paramiko.SFTPClient.from_transport(transport)
                
                remote_file = f"{sftp_path}/{filename}"
                logging.error(f"PushResidual - Uploading file to SFTP: {remote_file}")
                sftp.put(local_file_path, remote_file)
                
                sftp.close()
                transport.close()
                
                logging.error("PushResidual - File uploaded to SFTP successfully")
                
                res = {
                    'status': 'success',
                    'message': f'Residual CSV generated and pushed to SFTP: {filename}',
                    'filename': filename,
                    'local_path': local_file_path,
                    'remote_path': remote_file
                }
                return json.dumps(res)
                
            except paramiko.AuthenticationException:
                logging.error("PushResidual - SFTP authentication failed")
                res = {
                    'status': 'failed',
                    'message': 'SFTP authentication failed. Please check credentials.',
                    'local_path': local_file_path
                }
                return json.dumps(res)
                
            except paramiko.SSHException as e:
                logging.error(f"PushResidual - SFTP connection error: {str(e)}")
                res = {
                    'status': 'failed',
                    'message': f'SFTP connection error: {str(e)}',
                    'local_path': local_file_path
                }
                return json.dumps(res)
                
            except Exception as e:
                logging.error(f"PushResidual - Error uploading to SFTP: {str(e)}")
                res = {
                    'status': 'failed',
                    'message': f'Error uploading to SFTP: {str(e)}',
                    'local_path': local_file_path
                }
                return json.dumps(res)
        
        except mysql.connector.Error as err:
            logging.error(f"PushResidual - Database error: {str(err)}")
            if conn:
                conn.close()
            res = {
                'status': 'failed',
                'message': f'Database error: {str(err)}'
            }
            return json.dumps(res)
        
    except Exception as e:
        logging.error(f"PushResidual - Unexpected error: {str(e)}")
        res = {
            'status': 'failed',
            'message': f'Unexpected error: {str(e)}'
        }
        return json.dumps(res)

# ============================================================================
# Schedule Residual - Generate residual CSV from tbl_sisa_kas_atm_c and push to SFTP
# ============================================================================

@api_master_order_atm_admin_online.route("/api/v1/com/master_order_atm/scheduleResidual", methods=["GET"])
def apiMasterOrderAtmScheduleResidual():
    """
    Endpoint untuk generate file residual harian dari tbl_sisa_kas_atm_c dan push ke SFTP.
    - Nama file: BTN_ATM_RESIDUAL_YYYY-MM-DD_jets.csv (YYYY-MM-DD = tanggal eksekusi)
    - Header: REFERENC,CASHP_ID,CPTYP_ID,DENOM_ID,ORD_DATE,DUE_DATE,ACT_AMT
    - REFERENC      = Referenc_Master
    - CASHP_ID      = CASHP_ID
    - CPTYP_ID      = 'ATM'
    - DENOM_ID      = Denom_id
    - ORD_DATE      = Tanggal   (format DDMMYYYY)
    - DUE_DATE      = Due_date  (format DDMMYYYY)
    - ACT_AMT       = SUM(Nominal) per Referenc_Master + kunci terkait
    Filter data: 1 hari kemarin (berdasarkan kolom Tanggal).
    """
    try:
        # Tentukan timezone
        tz = timezone("Asia/Bangkok")
        now = datetime.now(tz)

        # Ambil tanggal target dari query (?date=YYYY-MM-DD) atau default kemarin
        target_date_str = request.args.get("date")
        if target_date_str:
            # Clean date: strip whitespace and remove any query string characters
            target_date_str = target_date_str.strip()
            # Remove any characters after ? or &
            if '?' in target_date_str:
                target_date_str = target_date_str.split('?')[0]
            if '&' in target_date_str:
                target_date_str = target_date_str.split('&')[0]
            # Remove time if present
            if ' ' in target_date_str:
                target_date_str = target_date_str.split(' ')[0]
            
            try:
                target_date = datetime.strptime(target_date_str, "%Y-%m-%d").date()
                date_for_filename = target_date_str
            except ValueError as e:
                logging.error(f"scheduleResidual - Invalid date format: {target_date_str}, error: {str(e)}")
                res = {
                    'status': 'failed',
                    'message': f'Invalid date format: {target_date_str}. Expected YYYY-MM-DD'
                }
                return json.dumps(res)
        else:
            target_date = (now.date() - timedelta(days=1))
            date_for_filename = now.strftime("%Y-%m-%d")

        logging.error(f"scheduleResidual - Start generate for date: {target_date}")

        conn = connect_to_database()
        if not conn:
            res = {
                'status': 'failed',
                'message': 'Database connection failed'
            }
            return json.dumps(res)

        try:
            cursor = conn.cursor(dictionary=True)

            # Ambil dan agregasi data residual dari tbl_sisa_kas_atm_c
            query = """
                SELECT 
                    Referenc_Master,
                    CASHP_ID,
                    Denom_id,
                    Tanggal,
                    Due_date,
                    COALESCE(SUM(Nominal), 0) AS ACT_AMT
                FROM tbl_sisa_kas_atm_c
                WHERE DATE(Tanggal) = %s
                GROUP BY 
                    Referenc_Master,
                    CASHP_ID,
                    Denom_id,
                    Tanggal,
                    Due_date
                ORDER BY Referenc_Master, CASHP_ID, Denom_id
            """
            logging.error(f"scheduleResidual - Executing query for date: {target_date}")
            cursor.execute(query, (target_date,))
            rows = cursor.fetchall()
            logging.error(f"scheduleResidual - Retrieved {len(rows)} aggregated rows from tbl_sisa_kas_atm_c")

            if not rows:
                cursor.close()
                conn.close()
                res = {
                    'status': 'success',
                    'message': f'No residual data found for date {target_date}',
                    'generated': False
                }
                return json.dumps(res)

            cursor.close()
            conn.close()

            # Siapkan direktori lokal untuk menyimpan file residual
            project_root = os.getcwd()
            residual_folder = os.path.join(project_root, "Residual")
            if not os.path.exists(residual_folder):
                os.makedirs(residual_folder, exist_ok=True)
                logging.error(f"scheduleResidual - Created residual folder at: {residual_folder}")

            # Nama file: BTN_ATM_RESIDUAL_YYYY-MM-DD_jets.csv
            filename = f"BTN_ATM_RESIDUAL_{date_for_filename}_jets.csv"
            local_file_path = os.path.join(residual_folder, filename)

            logging.error(f"scheduleResidual - Writing CSV file: {local_file_path}")

            # Tulis CSV
            with open(local_file_path, mode="w", newline="", encoding="utf-8") as csvfile:
                writer = csv.writer(csvfile)
                # Header sesuai contoh
                writer.writerow(["REFERENC", "CASHP_ID", "CPTYP_ID", "DENOM_ID", "ORD_DATE", "DUE_DATE", "ACT_AMT"])

                for r in rows:
                    referenc = r.get("Referenc_Master")
                    cashp_id = r.get("CASHP_ID")
                    cptyp_id = "ATM"
                    # Normalisasi DENOM_ID agar tidak ada .0 (misal 50000.0 -> 50000)
                    raw_denom = r.get("Denom_id")
                    try:
                        denom_id = str(int(float(raw_denom))) if raw_denom is not None else ""
                    except Exception:
                        denom_id = str(raw_denom) if raw_denom is not None else ""

                    tanggal = r.get("Tanggal")
                    due_date = r.get("Due_date")

                    # Pastikan format DDMMYYYY
                    try:
                        ord_date_str = tanggal.strftime("%d%m%Y") if isinstance(tanggal, datetime) else datetime.strptime(str(tanggal), "%Y-%m-%d").strftime("%d%m%Y")
                    except Exception:
                        ord_date_str = ""

                    try:
                        due_date_str = due_date.strftime("%d%m%Y") if isinstance(due_date, datetime) else datetime.strptime(str(due_date), "%Y-%m-%d").strftime("%d%m%Y")
                    except Exception:
                        due_date_str = ""

                    act_amt = r.get("ACT_AMT", 0)

                    writer.writerow([
                        referenc,
                        cashp_id,
                        cptyp_id,
                        denom_id,
                        ord_date_str,
                        due_date_str,
                        int(act_amt) if act_amt is not None else 0
                    ])

            logging.error(f"scheduleResidual - CSV file generated successfully: {local_file_path}")

            # Konfigurasi SFTP untuk RESIDUAL (server baru)
            sftp_host = "10.131.12.87"
            sftp_port = 22
            sftp_username = "-"  # sesuaikan jika berbeda
            sftp_password = "-"    # sesuaikan jika berbeda
            sftp_path = "/Ren/Jalin/CMS/RESIDUAL/Inbound/"

            # Upload file ke SFTP secara sequential
            try:
                logging.error(f"scheduleResidual - Connecting to SFTP {sftp_host}:{sftp_port}")
                transport = paramiko.Transport((sftp_host, sftp_port))
                transport.connect(username=sftp_username, password=sftp_password)
                sftp = paramiko.SFTPClient.from_transport(transport)

                remote_file = f"{sftp_path}/{filename}"
                logging.error(f"scheduleResidual - Uploading file to SFTP: {remote_file}")
                sftp.put(local_file_path, remote_file)

                sftp.close()
                transport.close()

                logging.error("scheduleResidual - File uploaded to SFTP successfully")

                res = {
                    'status': 'success',
                    'message': f'Residual CSV generated and pushed to SFTP: {filename}',
                    'local_path': local_file_path,
                    'remote_path': remote_file,
                    'date_generated_for': str(target_date)
                }
                return json.dumps(res)

            except paramiko.AuthenticationException:
                logging.error("scheduleResidual - SFTP authentication failed")
                res = {
                    'status': 'failed',
                    'message': 'SFTP authentication failed. Please check credentials.',
                    'local_path': local_file_path
                }
                return json.dumps(res)

            except paramiko.SSHException as e:
                logging.error(f"scheduleResidual - SFTP connection error: {str(e)}")
                res = {
                    'status': 'failed',
                    'message': f'SFTP connection error: {str(e)}',
                    'local_path': local_file_path
                }
                return json.dumps(res)

            except Exception as e:
                logging.error(f"scheduleResidual - Error uploading to SFTP: {str(e)}")
                res = {
                    'status': 'failed',
                    'message': f'Error uploading to SFTP: {str(e)}',
                    'local_path': local_file_path
                }
                return json.dumps(res)

        except mysql.connector.Error as err:
            logging.error(f"scheduleResidual - Database error: {str(err)}")
            if conn:
                conn.close()
            res = {
                'status': 'failed',
                'message': f'Database error: {str(err)}'
            }
            return json.dumps(res)

    except Exception as e:
        logging.error(f"scheduleResidual - Unexpected error: {str(e)}")
        res = {
            'status': 'failed',
            'message': f'Unexpected error: {str(e)}'
        }
        return json.dumps(res)


# ============================================================================
# Schedule Residual From Date - Generate residual CSV from tbl_sisa_kas_atm_c and push to SFTP
# ============================================================================

@api_master_order_atm_admin_online.route("/api/v1/com/master_order_atm/scheduleResidualFromDate", methods=["GET"])
def apiMasterOrderAtmScheduleResidualFromDate():
    """
    Endpoint untuk generate file residual berdasarkan range tanggal (tbl_sisa_kas_atm_c) dan push ke SFTP.

    Query Params:
    - from=YYYY-MM-DD  (required)
    - to=YYYY-MM-DD    (required)

    Output:
    - Nama file: BTN_ATM_RESIDUAL_<from>_TO_<to>_jets.csv
    - Header: REFERENC,CASHP_ID,CPTYP_ID,DENOM_ID,ORD_DATE,DUE_DATE,ACT_AMT
    - Filter: DATE(Tanggal) BETWEEN from AND to (inclusive)
    """
    try:
        # Tentukan timezone (samakan dengan existing)
        tz = timezone("Asia/Bangkok")
        now = datetime.now(tz)

        # Ambil parameter range
        from_str = request.args.get("from")
        to_str = request.args.get("to")

        def _clean_date_str(s: str) -> str:
            if not s:
                return ""
            s = s.strip()
            if '?' in s:
                s = s.split('?')[0]
            if '&' in s:
                s = s.split('&')[0]
            if ' ' in s:
                s = s.split(' ')[0]
            return s

        from_str = _clean_date_str(from_str)
        to_str = _clean_date_str(to_str)

        if not from_str or not to_str:
            res = {
                'status': 'failed',
                'message': 'Missing required query params. Use: ?from=YYYY-MM-DD&to=YYYY-MM-DD'
            }
            return json.dumps(res)

        # Parse date
        try:
            from_date = datetime.strptime(from_str, "%Y-%m-%d").date()
            to_date = datetime.strptime(to_str, "%Y-%m-%d").date()
        except ValueError as e:
            logging.error(f"scheduleResidualFromDate - Invalid date format. from={from_str}, to={to_str}, err={str(e)}")
            res = {
                'status': 'failed',
                'message': f'Invalid date format. Expected YYYY-MM-DD. Got from={from_str}, to={to_str}'
            }
            return json.dumps(res)

        if from_date > to_date:
            res = {
                'status': 'failed',
                'message': f'Invalid range: from ({from_str}) must be <= to ({to_str})'
            }
            return json.dumps(res)

        logging.error(f"scheduleResidualFromDate - Start generate for range: {from_date} to {to_date}")

        conn = connect_to_database()
        if not conn:
            res = {
                'status': 'failed',
                'message': 'Database connection failed'
            }
            return json.dumps(res)

        try:
            cursor = conn.cursor(dictionary=True)

            # Ambil dan agregasi data residual dari tbl_sisa_kas_atm_c untuk range tanggal
            query = """
                SELECT 
                    Referenc_Master,
                    CASHP_ID,
                    Denom_id,
                    Tanggal,
                    Due_date,
                    COALESCE(SUM(Nominal), 0) AS ACT_AMT
                FROM tbl_sisa_kas_atm_c
                WHERE DATE(Tanggal) BETWEEN %s AND %s
                GROUP BY 
                    Referenc_Master,
                    CASHP_ID,
                    Denom_id,
                    Tanggal,
                    Due_date
                ORDER BY Tanggal, Referenc_Master, CASHP_ID, Denom_id
            """
            logging.error(f"scheduleResidualFromDate - Executing query for range: {from_date} to {to_date}")
            cursor.execute(query, (from_date, to_date))
            rows = cursor.fetchall()
            logging.error(f"scheduleResidualFromDate - Retrieved {len(rows)} aggregated rows from tbl_sisa_kas_atm_c")

            cursor.close()
            conn.close()

            if not rows:
                res = {
                    'status': 'success',
                    'message': f'No residual data found for range {from_date} to {to_date}',
                    'generated': False
                }
                return json.dumps(res)

            # Siapkan direktori lokal untuk menyimpan file residual
            project_root = os.getcwd()
            residual_folder = os.path.join(project_root, "Residual")
            if not os.path.exists(residual_folder):
                os.makedirs(residual_folder, exist_ok=True)
                logging.error(f"scheduleResidualFromDate - Created residual folder at: {residual_folder}")

            # Nama file: BTN_ATM_RESIDUAL_<from>_TO_<to>_jets.csv
            filename = f"BTN_ATM_RESIDUAL_{from_str}_TO_{to_str}_jets.csv"
            local_file_path = os.path.join(residual_folder, filename)

            logging.error(f"scheduleResidualFromDate - Writing CSV file: {local_file_path}")

            # Tulis CSV
            with open(local_file_path, mode="w", newline="", encoding="utf-8") as csvfile:
                writer = csv.writer(csvfile)
                writer.writerow(["REFERENC", "CASHP_ID", "CPTYP_ID", "DENOM_ID", "ORD_DATE", "DUE_DATE", "ACT_AMT"])

                for r in rows:
                    referenc = r.get("Referenc_Master")
                    cashp_id = r.get("CASHP_ID")
                    cptyp_id = "ATM"

                    raw_denom = r.get("Denom_id")
                    try:
                        denom_id = str(int(float(raw_denom))) if raw_denom is not None else ""
                    except Exception:
                        denom_id = str(raw_denom) if raw_denom is not None else ""

                    tanggal = r.get("Tanggal")
                    due_date = r.get("Due_date")

                    # Format DDMMYYYY
                    try:
                        if isinstance(tanggal, datetime):
                            ord_date_str = tanggal.strftime("%d%m%Y")
                        else:
                            ord_date_str = datetime.strptime(str(tanggal), "%Y-%m-%d").strftime("%d%m%Y")
                    except Exception:
                        ord_date_str = ""

                    try:
                        if isinstance(due_date, datetime):
                            due_date_str = due_date.strftime("%d%m%Y")
                        else:
                            due_date_str = datetime.strptime(str(due_date), "%Y-%m-%d").strftime("%d%m%Y")
                    except Exception:
                        due_date_str = ""

                    act_amt = r.get("ACT_AMT", 0)

                    writer.writerow([
                        referenc,
                        cashp_id,
                        cptyp_id,
                        denom_id,
                        ord_date_str,
                        due_date_str,
                        int(act_amt) if act_amt is not None else 0
                    ])

            logging.error(f"scheduleResidualFromDate - CSV file generated successfully: {local_file_path}")

            # Konfigurasi SFTP (samakan dengan existing)
            sftp_host = "10.131.12.87"
            sftp_port = 22
            sftp_username = "-"  # sesuaikan jika berbeda
            sftp_password = "-"  # sesuaikan jika berbeda
            sftp_path = "/Ren/Jalin/CMS/RESIDUAL/Inbound/"

            # Upload file ke SFTP
            try:
                logging.error(f"scheduleResidualFromDate - Connecting to SFTP {sftp_host}:{sftp_port}")
                transport = paramiko.Transport((sftp_host, sftp_port))
                transport.connect(username=sftp_username, password=sftp_password)
                sftp = paramiko.SFTPClient.from_transport(transport)

                remote_file = f"{sftp_path}/{filename}"
                logging.error(f"scheduleResidualFromDate - Uploading file to SFTP: {remote_file}")
                sftp.put(local_file_path, remote_file)

                sftp.close()
                transport.close()

                logging.error("scheduleResidualFromDate - File uploaded to SFTP successfully")

                res = {
                    'status': 'success',
                    'message': f'Residual CSV generated and pushed to SFTP: {filename}',
                    'local_path': local_file_path,
                    'remote_path': remote_file,
                    'range_from': str(from_date),
                    'range_to': str(to_date),
                    'rows_written': len(rows)
                }
                return json.dumps(res)

            except paramiko.AuthenticationException:
                logging.error("scheduleResidualFromDate - SFTP authentication failed")
                res = {
                    'status': 'failed',
                    'message': 'SFTP authentication failed. Please check credentials.',
                    'local_path': local_file_path
                }
                return json.dumps(res)

            except paramiko.SSHException as e:
                logging.error(f"scheduleResidualFromDate - SFTP connection error: {str(e)}")
                res = {
                    'status': 'failed',
                    'message': f'SFTP connection error: {str(e)}',
                    'local_path': local_file_path
                }
                return json.dumps(res)

            except Exception as e:
                logging.error(f"scheduleResidualFromDate - Error uploading to SFTP: {str(e)}")
                res = {
                    'status': 'failed',
                    'message': f'Error uploading to SFTP: {str(e)}',
                    'local_path': local_file_path
                }
                return json.dumps(res)

        except mysql.connector.Error as err:
            logging.error(f"scheduleResidualFromDate - Database error: {str(err)}")
            try:
                conn.close()
            except Exception:
                pass

            res = {
                'status': 'failed',
                'message': f'Database error: {str(err)}'
            }
            return json.dumps(res)

    except Exception as e:
        logging.error(f"scheduleResidualFromDate - Unexpected error: {str(e)}")
        res = {
            'status': 'failed',
            'message': f'Unexpected error: {str(e)}'
        }
        return json.dumps(res)
