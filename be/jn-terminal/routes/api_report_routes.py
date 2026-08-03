from flask import Blueprint, redirect, render_template, url_for, session, request
from datetime import datetime
from dotenv import load_dotenv

from db_config import DB_CONFIG

import logging
import os
import json
import mysql.connector

load_dotenv()

api_report_routes = Blueprint('api_report_routes', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None



## Report jet Terminal
#============================================================================
# 1. /api/v1/report/order_pengisian_atm
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/order_pengisian_atm', methods=["GET"])
def report_order_pengisian_atm():
 
    # #region agent log
    import time as _perf_time
    _perf_t0 = _perf_time.time()
    # #endregion
    def _empty(val):
        return val in (None, '', 'all')

    from_date_arg = request.args.get('from_date')
    to_date_arg = request.args.get('to_date')
    due_date_from = request.args.get('due_date_from')
    due_date_to = request.args.get('due_date_to')

    queryWhere = ""
    val = list()

    has_order_date = not _empty(from_date_arg) or not _empty(to_date_arg)
    has_due_date = not _empty(due_date_from) or not _empty(due_date_to)

    if has_order_date:
        fd = from_date_arg if not _empty(from_date_arg) else to_date_arg
        td = to_date_arg if not _empty(to_date_arg) else from_date_arg
        from_date = fd + ' 00:00:00'
        to_date = td + ' 23:59:59'
        queryWhere += " AND a.Order_Date >= ? AND a.Order_Date <= ? "
        val.append(from_date)
        val.append(to_date)
    elif not has_due_date:
        today = datetime.today().strftime('%Y-%m-%d')
        from_date = today + ' 00:00:00'
        to_date = today + ' 23:59:59'
        queryWhere += " AND a.Order_Date >= ? AND a.Order_Date <= ? "
        val.append(from_date)
        val.append(to_date)
    else:
        from_date = None
        to_date = None
    
    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')

    kd_rcc = request.args.get('kd_rcc') or ''

    cabang_pooling = request.args.get('cabang_pooling')
    if _empty(cabang_pooling) and not _empty(request.args.get('s_kd_rcc')):
        cabang_pooling = request.args.get('s_kd_rcc')

    cabang = request.args.get('cabang')
    depot_id = request.args.get('depot_id')
    if _empty(depot_id) and not _empty(request.args.get('s_depot')):
        depot_id = request.args.get('s_depot')

    servicer = request.args.get('servicer')
    if _empty(servicer) and not _empty(request.args.get('s_servicer')):
        servicer = request.args.get('s_servicer')

    def _append_depot_in_scope(rcc):
        nonlocal queryWhere, val
        queryWhere += """ AND a.DEPOT_ID IN (
            SELECT depot_id FROM tbl_master_pjpur WHERE sentra_kas = ?
            UNION
            SELECT depot_id FROM tbl_cabang_pooling WHERE kd_rcc = ? OR kocab_pooling = ?
        ) """
        val.extend([rcc, rcc, rcc])

    if posisi == 'PJPUR':
        queryWhere += " AND a.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    elif posisi == 'JALIN':
        if not _empty(cabang_pooling):
            queryWhere += " AND a.Kode_Rcc = ? "
            val.append(cabang_pooling)
        if not _empty(depot_id):
            queryWhere += " AND a.DEPOT_ID = ? "
            val.append(depot_id)
        elif not _empty(cabang_pooling):
            _append_depot_in_scope(cabang_pooling)
        if not _empty(cabang):
            queryWhere += " AND a.Kode_Depo = ? "
            val.append(cabang)
    elif posisi in ('CABANG', 'CABANG_POOLING', 'DEPO'):
        rcc = cabang_pooling if not _empty(cabang_pooling) else kd_rcc
        if rcc:
            queryWhere += " AND a.Kode_Rcc = ? "
            val.append(rcc)
        if not _empty(depot_id):
            queryWhere += " AND a.DEPOT_ID = ? "
            val.append(depot_id)
        elif kd_rcc:
            _append_depot_in_scope(kd_rcc)
        if not _empty(cabang) and kd_rcc and str(cabang) != str(kd_rcc):
            queryWhere += " AND a.Kode_Depo = ? "
            val.append(cabang)

    if not _empty(servicer):
        queryWhere += " AND m.servicer = ? "
        val.append(servicer)

    if not _empty(due_date_from):
        queryWhere += " AND DATE(a.Due_date) >= ? "
        val.append(due_date_from)
    if not _empty(due_date_to):
        queryWhere += " AND DATE(a.Due_date) <= ? "
        val.append(due_date_to)
    
    
    query = """
        SELECT 
            a.Order_Date 		AS Tanggal,
            a.Due_date 			AS Due_date,
		    a.Ref_Order			AS Referensi,
            a.keterangan        AS Keterangan,

            a.Mesin_Id 			AS Cashpoint_id,
            b.Merk 				AS Merk_mesin,
            a.DEPOT_ID  		AS Pjpur,

            a.Mata_Uang			AS Currency,
            a.Denom				AS Denominasi,
            a.Lembar			AS Lembar,

            a.Nominal_Order	    AS Nominal,
            COALESCE(
                NULLIF(a.Lembar_Setuju, 0),
                CASE
                    WHEN IFNULL(a.Denom, 0) > 0 THEN a.Nominal_Setuju DIV a.Denom
                    ELSE NULL
                END
            ) AS Lembar_disetujui,
            IFNULL(a.Nominal_Setuju, 0) AS Nominal_disetujui,
            a.Status_Order		AS Status
        FROM 
            tbl_master_order_atm  a 
        JOIN 
            (SELECT Cashpoint_id, MIN(Merk) AS Merk FROM tbl_master_mesin GROUP BY Cashpoint_id) b ON a.Mesin_Id = b.Cashpoint_id
        LEFT JOIN 
    	    (select pjpur as servicer, depot_id, sentra_kas as KODE_RCC, pengelola_atm as KODE_DEPO FROM tbl_master_pjpur) m ON m.DEPOT_ID = a.DEPOT_ID       
        WHERE
			1=1
            """+queryWhere+""" 
        ORDER BY  a.Order_Date DESC
            """

    rc = 0
    try:
        # #region agent log
        _sql_t0 = _perf_time.time()
        # #endregion
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        # #region agent log
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', 'a') as _dbg:
                _dbg.write(json.dumps({
                    'sessionId': 'fb0872',
                    'runId': 'report-perf',
                    'hypothesisId': 'H3',
                    'location': 'api_report_routes.py:report_order_pengisian_atm',
                    'message': 'sql_query_complete',
                    'data': {
                        'sql_ms': round((_perf_time.time() - _sql_t0) * 1000, 2),
                        'row_count': rc,
                        'from_date': from_date,
                        'to_date': to_date,
                        'has_order_date': has_order_date,
                        'has_due_date': has_due_date,
                        'due_date_from': due_date_from,
                        'due_date_to': due_date_to,
                        'posisi': posisi,
                        'cabang_pooling': cabang_pooling,
                        'cabang': cabang,
                        'depot_id': depot_id,
                        'servicer': servicer,
                    },
                    'timestamp': round(_perf_time.time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Due_date' : row[1].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[2])
            ,'Keterangan' : '' if row[3] is None else str(row[3])

            ,'Cashpoint_id' : str(row[4])
            ,'Merk_mesin' : str(row[5])
            ,'PJPUR' : str(row[6])

            ,'Currency' : str(row[7])
            ,'Denominasi' : str(row[8])
            ,'Lembar' : str(row[9])

            ,'Nominal' : str(row[10])
            ,'Lembar_disetujui' : '0' if row[11] is None else str(row[11])
            ,'Nominal_disetujui' : '0' if row[12] is None else str(row[12])
            ,'Status' : str(row[13])
            } for row in myresult]

        # #region agent log
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log', 'a') as _dbg:
                _sample = item_data[0] if item_data else {}
                _dbg.write(json.dumps({
                    'sessionId': '70fab4',
                    'runId': 'pre-fix',
                    'hypothesisId': 'A',
                    'location': 'api_report_routes.py:report_order_pengisian_atm',
                    'message': 'report_row_sample',
                    'data': {
                        'row_count': len(item_data),
                        'has_keterangan_key': 'Keterangan' in _sample,
                        'referensi_sample': _sample.get('Referensi', ''),
                        'keterangan_sample': _sample.get('Keterangan', ''),
                    },
                    'timestamp': round(_perf_time.time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion

        # #region agent log
        try:
            ref_counts = {}
            for item in item_data:
                ref = item.get('Referensi', '')
                ref_counts[ref] = ref_counts.get(ref, 0) + 1
            duplicate_refs = {k: v for k, v in ref_counts.items() if v > 1}
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', 'a') as _dbg:
                _dbg.write(json.dumps({
                    'sessionId': 'fb0872',
                    'runId': 'report-bandung-dup',
                    'hypothesisId': 'H1',
                    'location': 'api_report_routes.py:report_order_pengisian_atm',
                    'message': 'duplicate_ref_check',
                    'data': {
                        'row_count': len(item_data),
                        'unique_ref_count': len(ref_counts),
                        'duplicate_ref_count': len(duplicate_refs),
                        'duplicate_refs_sample': dict(list(duplicate_refs.items())[:5]),
                        'cabang_pooling': cabang_pooling,
                        'posisi': posisi,
                    },
                    'timestamp': round(_perf_time.time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion
        
    res = {'status':stat, 'data':item_data}

    item_json = json.dumps(res)
    # #region agent log
    try:
        with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-fb0872.log', 'a') as _dbg:
            _dbg.write(json.dumps({
                'sessionId': 'fb0872',
                'runId': 'report-perf',
                'hypothesisId': 'H4',
                'location': 'api_report_routes.py:report_order_pengisian_atm',
                'message': 'api_total_complete',
                'data': {
                    'total_ms': round((_perf_time.time() - _perf_t0) * 1000, 2),
                    'row_count': rc,
                    'json_bytes': len(item_json),
                },
                'timestamp': round(_perf_time.time() * 1000),
            }) + '\n')
    except Exception:
        pass
    # #endregion
    return (item_json)

#============================================================================
# 1c. /api/v1/report/sisa_kas_atm
# Laporan Sisa Kas ATM (filter & gaya sama seperti Report Order Pengisian ATM)
#============================================================================
@api_report_routes.route('/api/v1/report/sisa_kas_atm', methods=["GET"])
def report_sisa_kas_atm():
    def _empty(val):
        return val in (None, '', 'all')

    from_date_arg = request.args.get('from_date')
    to_date_arg = request.args.get('to_date')
    due_date_from = request.args.get('due_date_from')
    due_date_to = request.args.get('due_date_to')

    queryWhere = ""
    val = list()

    has_input_date = not _empty(from_date_arg) or not _empty(to_date_arg)
    has_due_date = not _empty(due_date_from) or not _empty(due_date_to)

    if has_input_date:
        fd = from_date_arg if not _empty(from_date_arg) else to_date_arg
        td = to_date_arg if not _empty(to_date_arg) else from_date_arg
        queryWhere += " AND a.Tanggal >= ? AND a.Tanggal <= ? "
        val.append(fd)
        val.append(td)
    elif not has_due_date:
        today = datetime.today().strftime('%Y-%m-%d')
        queryWhere += " AND a.Tanggal >= ? AND a.Tanggal <= ? "
        val.append(today)
        val.append(today)

    posisi = request.args.get('posisi') or ''
    kd_rcc = request.args.get('kd_rcc') or ''

    cabang_pooling = request.args.get('cabang_pooling')
    if _empty(cabang_pooling) and not _empty(request.args.get('s_kd_rcc')):
        cabang_pooling = request.args.get('s_kd_rcc')

    cabang = request.args.get('cabang')
    depot_id = request.args.get('depot_id')
    if _empty(depot_id) and not _empty(request.args.get('s_depot')):
        depot_id = request.args.get('s_depot')

    servicer = request.args.get('servicer')
    if _empty(servicer) and not _empty(request.args.get('s_servicer')):
        servicer = request.args.get('s_servicer')

    def _append_depot_in_scope(rcc):
        nonlocal queryWhere, val
        queryWhere += """ AND COALESCE(moa.DEPOT_ID, a.PJPUR) IN (
            SELECT depot_id FROM tbl_master_pjpur WHERE sentra_kas = ?
            UNION
            SELECT depot_id FROM tbl_cabang_pooling WHERE kd_rcc = ? OR kocab_pooling = ?
        ) """
        val.extend([rcc, rcc, rcc])

    if posisi == 'PJPUR':
        queryWhere += " AND COALESCE(moa.DEPOT_ID, a.PJPUR) = ? "
        val.append(request.args.get('pjpur'))
    elif posisi == 'JALIN':
        if not _empty(cabang_pooling):
            queryWhere += " AND moa.Kode_Rcc = ? "
            val.append(cabang_pooling)
        if not _empty(depot_id):
            queryWhere += " AND COALESCE(moa.DEPOT_ID, a.PJPUR) = ? "
            val.append(depot_id)
        elif not _empty(cabang_pooling):
            _append_depot_in_scope(cabang_pooling)
        if not _empty(cabang):
            queryWhere += " AND moa.Kode_Depo = ? "
            val.append(cabang)
    elif posisi in ('CABANG', 'CABANG_POOLING', 'DEPO', 'BANK'):
        rcc = cabang_pooling if not _empty(cabang_pooling) else kd_rcc
        if rcc:
            queryWhere += " AND moa.Kode_Rcc = ? "
            val.append(rcc)
        if not _empty(depot_id):
            queryWhere += " AND COALESCE(moa.DEPOT_ID, a.PJPUR) = ? "
            val.append(depot_id)
        elif kd_rcc:
            _append_depot_in_scope(kd_rcc)
        if not _empty(cabang) and kd_rcc and str(cabang) != str(kd_rcc):
            queryWhere += " AND moa.Kode_Depo = ? "
            val.append(cabang)

    if not _empty(servicer):
        queryWhere += " AND m.servicer = ? "
        val.append(servicer)

    if not _empty(due_date_from):
        queryWhere += " AND DATE(COALESCE(moa.Due_date, a.Due_date)) >= ? "
        val.append(due_date_from)
    if not _empty(due_date_to):
        queryWhere += " AND DATE(COALESCE(moa.Due_date, a.Due_date)) <= ? "
        val.append(due_date_to)

    query = """
        SELECT
            a.Tanggal AS Tanggal,
            COALESCE(moa.Due_date, a.Due_date) AS Due_date,
            a.Referenc_Master AS Referensi,
            a.CASHP_ID AS Cashpoint_id,
            b.Merk AS Merk_mesin,
            COALESCE(mm.Bank, a.Bank) AS Bank,
            COALESCE(moa.DEPOT_ID, a.PJPUR) AS Pjpur,
            COALESCE(moa.Mata_Uang, 'IDR') AS Currency,
            a.Denom_id AS Denominasi,
            IFNULL(moa.Lembar, 0) AS Lembar_order,
            COALESCE(NULLIF(moa.Nominal_Setuju, 0), moa.Nominal_Order, 0) AS Nominal_order,
            a.Nominal AS Nominal_sisa,
            CASE
                WHEN IFNULL(a.Denom_id, 0) > 0 THEN FLOOR(a.Nominal / a.Denom_id)
                ELSE IFNULL(a.Lembar, 0)
            END AS Lembar_sisa,
            IFNULL(moa.Status_Order, '') AS Status_order,
            CASE
                WHEN a.sts_isi = '1' THEN 'Approved'
                WHEN a.sts_isi = '0' THEN 'Draft'
                ELSE ''
            END AS Status_sisa
        FROM (
            SELECT
                Referenc_Master,
                CASHP_ID,
                Denom_id,
                MAX(Tanggal) AS Tanggal,
                MAX(Due_date) AS Due_date,
                MAX(Bank) AS Bank,
                MAX(PJPUR) AS PJPUR,
                SUM(IFNULL(Nominal, 0)) AS Nominal,
                SUM(IFNULL(Lembar, 0)) AS Lembar,
                MAX(sts_isi) AS sts_isi
            FROM tbl_sisa_kas_atm_c
            GROUP BY Referenc_Master, CASHP_ID, Denom_id
        ) a
        LEFT JOIN tbl_master_order_atm moa
            ON moa.Ref_Order = a.Referenc_Master
           AND moa.Mesin_Id = a.CASHP_ID
           AND moa.Denom = a.Denom_id
        LEFT JOIN (
            SELECT Cashpoint_id, MIN(Merk) AS Merk
            FROM tbl_master_mesin
            GROUP BY Cashpoint_id
        ) b ON a.CASHP_ID = b.Cashpoint_id
        LEFT JOIN (
            SELECT Cashpoint_id, MAX(Bank) AS Bank
            FROM tbl_master_mesin
            GROUP BY Cashpoint_id
        ) mm ON mm.Cashpoint_id = a.CASHP_ID
        LEFT JOIN (
            SELECT pjpur AS servicer, depot_id, sentra_kas AS KODE_RCC, pengelola_atm AS KODE_DEPO
            FROM tbl_master_pjpur
        ) m ON m.DEPOT_ID = COALESCE(moa.DEPOT_ID, a.PJPUR)
        WHERE 1=1
        """ + queryWhere + """
        ORDER BY a.Tanggal DESC, a.Referenc_Master DESC
    """

    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query, tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    if rc == 0:
        item_data = []
    else:
        item_data = []
        for row in myresult:
            tanggal = row[0]
            due_date = row[1]
            item_data.append({
                'Tanggal': tanggal.strftime('%Y-%m-%d') if hasattr(tanggal, 'strftime') else str(tanggal or ''),
                'Due_date': due_date.strftime('%Y-%m-%d') if hasattr(due_date, 'strftime') else str(due_date or ''),
                'Referensi': '' if row[2] is None else str(row[2]),
                'Cashpoint_id': '' if row[3] is None else str(row[3]),
                'Merk_mesin': '' if row[4] is None else str(row[4]),
                'Bank': '' if row[5] is None else str(row[5]),
                'PJPUR': '' if row[6] is None else str(row[6]),
                'Currency': '' if row[7] is None else str(row[7]),
                'Denominasi': '0' if row[8] is None else str(row[8]),
                'Lembar_order': '0' if row[9] is None else str(row[9]),
                'Nominal_order': '0' if row[10] is None else str(row[10]),
                'Nominal_sisa': '0' if row[11] is None else str(row[11]),
                'Lembar_sisa': '0' if row[12] is None else str(row[12]),
                'Status_order': '' if row[13] is None else str(row[13]),
                'Status_sisa': '' if row[14] is None else str(row[14]),
            })

    return json.dumps({'status': 'success', 'data': item_data})


#============================================================================
# 1b. /api/v1/report/order_pengisian_atm/update_status_order
# Update Status_Order by Ref_Order (JALIN data management)
#============================================================================
@api_report_routes.route('/api/v1/report/order_pengisian_atm/update_status_order', methods=["POST"])
def report_order_pengisian_atm_update_status_order():
    ref_order = (request.form.get('ref_order') or request.args.get('ref_order') or '').strip()
    status_order = (request.form.get('status_order') or request.args.get('status_order') or '').strip()
    allowed_statuses = {'Ordered', 'Approved', 'Received', 'Confirmed', 'Rejected', 'Cancel'}

    status_field_map = {
        'Ordered': {'status': '1', 'Status_Order': 'Ordered'},
        'Approved': {'status': '2', 'status_isi': '0', 'Status_Order': 'Approved'},
        'Received': {'status_isi': '1', 'Status_Order': 'Received'},
        'Confirmed': {'status': '4', 'status_isi': '1', 'Status_Order': 'Confirmed'},
        'Cancel': {'Status_Order': 'Cancel'},
        'Rejected': {'Status_Order': 'Rejected'},
    }

    if not ref_order or status_order == '':
        return json.dumps({
            'status': 'failed',
            'message': 'ref_order and status_order are required'
        })

    if status_order not in allowed_statuses:
        return json.dumps({
            'status': 'failed',
            'message': 'Status Order tidak valid'
        })

    field_updates = status_field_map[status_order]
    set_clause = ', '.join(f"{column} = ?" for column in field_updates.keys())
    update_values = list(field_updates.values()) + [ref_order]

    rc = 0
    try:
        mydb = connect_to_database()
        if not mydb:
            return json.dumps({'status': 'failed', 'message': 'Database connection failed'})
        mycursor = mydb.cursor(prepared=True)
        # #region agent log
        try:
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log', 'a') as _dbg:
                _dbg.write(json.dumps({
                    'sessionId': '70fab4',
                    'runId': 'status-update',
                    'hypothesisId': 'A',
                    'location': 'api_report_routes.py:update_status_order:before',
                    'message': 'status_update_payload',
                    'data': {
                        'ref_order': ref_order,
                        'status_order': status_order,
                        'field_updates': field_updates,
                    },
                    'timestamp': round(__import__('time').time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion
        mycursor.execute(
            f"UPDATE tbl_master_order_atm SET {set_clause} WHERE Ref_Order = ?",
            tuple(update_values)
        )
        rc = mycursor.rowcount
        mydb.commit()
        # #region agent log
        try:
            mycursor.execute(
                "SELECT status, status_isi, Status_Order FROM tbl_master_order_atm WHERE Ref_Order = ? LIMIT 1",
                (ref_order,)
            )
            _after_row = mycursor.fetchone()
            with open('/home/ubuntu/jetsterminal/mdr/.cursor/debug-70fab4.log', 'a') as _dbg:
                _dbg.write(json.dumps({
                    'sessionId': '70fab4',
                    'runId': 'status-update',
                    'hypothesisId': 'A',
                    'location': 'api_report_routes.py:update_status_order:after',
                    'message': 'status_update_result',
                    'data': {
                        'ref_order': ref_order,
                        'updated_rows': rc,
                        'after': {
                            'status': _after_row[0] if _after_row else None,
                            'status_isi': _after_row[1] if _after_row else None,
                            'Status_Order': _after_row[2] if _after_row else None,
                        },
                    },
                    'timestamp': round(__import__('time').time() * 1000),
                }) + '\n')
        except Exception:
            pass
        # #endregion
    except mysql.connector.Error as err:
        return json.dumps({'status': 'failed', 'message': str(err)})
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    if rc == 0:
        return json.dumps({
            'status': 'failed',
            'message': 'Order tidak ditemukan atau tidak ada perubahan'
        })

    return json.dumps({
        'status': 'success',
        'message': 'Status Order berhasil diperbarui',
        'ref_order': ref_order,
        'status_order': status_order,
        'updated_fields': field_updates,
    })

#============================================================================
# 2. /api/v1/report/persetujuan_order_pengisian_atm
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/persetujuan_order_pengisian_atm', methods=["GET"])
def report_persetujuan_order_pengisian_atm():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')+ ' 00:00:00'
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')+ ' 23:59:59'
    
    queryWhere = " AND a.Order_Date >= ? AND  a.Order_Date <= ? "

    val = list()
    val.append(from_date)
    val.append(to_date)

    posisi = ""
    
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')


    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        queryWhere += " AND a.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            queryWhere += " AND m.depot_id = ? "
            val.append(request.args.get('s_depot'))
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('s_kd_rcc'))
        else :
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('kd_rcc'))

        if request.args.get('s_servicer') not in ['all', '']:
            queryWhere += " AND m.servicer = ? "
            val.append(request.args.get('s_servicer'))

    
    query = """
    SELECT 
        a.Order_Date 		AS Tanggal,
        a.Due_date 			AS Due_date,
        a.Ref_Order			AS Referensi,
            
        a.Mesin_Id 			AS Cashpoint_id,
        b.Merk 				AS Merk_mesin,
        a.DEPOT_ID		    AS Pjpur,
        
        a.Mata_Uang			AS Currency,
        a.Denom				AS Denominasi,
        a.Lembar			AS Lembar_awal,
        
        a.Nominal_Order	    AS Nominal_awal,
        a.Nominal_Setuju DIV a.Denom   AS Lembar_disetujui,
        a.Nominal_Setuju	AS Nominal_disetujui,

        a.Status_Order		AS Status
    FROM 
        tbl_master_order_atm  a 
    JOIN 
        tbl_master_mesin b ON a.Mesin_Id = b.Cashpoint_id
    LEFT JOIN 
        (select pjpur as servicer, depot_id, sentra_kas as KODE_RCC, pengelola_atm as KODE_DEPO FROM tbl_master_pjpur) m ON m.DEPOT_ID = a.DEPOT_ID       
    WHERE
        1=1
        """+queryWhere+"""
    ORDER BY 
        a.Order_Date DESC
        """
            # AND a.status = 2

    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Due_date' : row[1].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[2])

            ,'Cashpoint_id' : str(row[3])
            ,'Merk_mesin' : str(row[4])
            ,'PJPUR' : str(row[5])

            ,'Currency' : str(row[6])
            ,'Denominasi' : str(row[7])
            ,'Lembar_awal' : str(row[8])

            ,'Nominal_awal' : str(row[9])
            ,'Lembar_disetujui' : str(row[10])
            ,'Nominal_disetujui' : str(row[11])
            
            ,'Status' : str(row[12])

            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)



#============================================================================
# 3. /api/v1/report/terima_order_pengisian_atm
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/terima_order_pengisian_atm', methods=["GET"])
def report_terima_order_pengisian_atm():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')+ ' 00:00:00'
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')+ ' 23:59:59'

    queryWhere = " AND a.Order_Date >= ? AND  a.Order_Date <= ? "
    
    val = list()
    val.append(from_date)
    val.append(to_date)

    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')

    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        queryWhere += " AND a.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            queryWhere += " AND m.depot_id = ? "
            val.append(request.args.get('s_depot'))
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('s_kd_rcc'))
        else :
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('kd_rcc'))

        if request.args.get('s_servicer') not in ['all', '']:
            queryWhere += " AND m.servicer = ? "
            val.append(request.args.get('s_servicer'))

    
    query = """
        SELECT 
            a.Order_Date 		AS Tanggal,
            a.Due_date 			AS Due_date,
            a.Ref_Order			AS Referensi,
                
            a.Mesin_Id 			AS Cashpoint_id,
            b.Merk 				AS Merk_mesin,
            a.DEPOT_ID		AS Pjpur,
            
            a.Mata_Uang			AS Currency,
            a.Denom				AS Denominasi,
            a.Nominal_Setuju DIV a.Denom   AS Lembar_disetujui,

            a.Nominal_Setuju	AS Nominal_disetujui,
            a.Status_Order		AS Status
        FROM 
            tbl_master_order_atm  a 
        JOIN 
            tbl_master_mesin b ON a.Mesin_Id = b.Cashpoint_id
        LEFT JOIN 
            (select pjpur as servicer, depot_id, sentra_kas as KODE_RCC, pengelola_atm as KODE_DEPO FROM tbl_master_pjpur) m ON m.DEPOT_ID = a.DEPOT_ID       
        WHERE
            1=1
            """+queryWhere+"""
        ORDER BY 
            a.Order_Date DESC
            """
            # AND a.status = 3


    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Due_date' : row[1].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[2])

            ,'Cashpoint_id' : str(row[3])
            ,'Merk_mesin' : str(row[4])
            ,'PJPUR' : str(row[5])

            ,'Currency' : str(row[6])
            ,'Denominasi' : str(row[7])
            ,'Lembar_disetujui' : str(row[8])

            ,'Nominal_disetujui' : str(row[9])
            ,'Status' : str(row[10])

            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)


#============================================================================
# 4. /api/v1/report/manifest_pengisian_atm
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/manifest_pengisian_atm', methods=["GET"])
def report_manifest_pengisian_atm():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')+ ' 00:00:00'
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')+ ' 23:59:59'

    queryWhere = " AND a.Tanggal >= ? AND  a.Tanggal <= ? "
    val = list()
    val.append(from_date)
    val.append(to_date)

    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')
    

    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        queryWhere += " AND c.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            queryWhere += " AND m.depot_id = ? "
            val.append(request.args.get('s_depot'))
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('s_kd_rcc'))
        else :
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('kd_rcc'))

        if request.args.get('s_servicer') not in ['all', '']:
            queryWhere += " AND m.servicer = ? "
            val.append(request.args.get('s_servicer'))

    
    query = """
    SELECT 
        a.Tanggal 			AS Tanggal,
        a.Due_date			AS Due_date,
        a.Ref_Mnf_Order	    AS Referensi,
            
        c.Mesin_Id 			AS Cashpoint_id,
        b.Merk				AS Merk_mesin,
        c.DEPOT_ID		    AS Pjpur,
            
        c.Mata_Uang			AS Currency,
        c.Denom				AS Denominasi,
        c.Nominal_Setuju	AS Nominal_disetujui,
        
        a.pegawai		AS Custodian,
        a.NIP_Pegawai		AS Nip_custodian,
        a.pegawai2			AS Driver,
        
        a.NIP_Pegawai2		AS Nip_driver,
        a.`Security`		AS Petugas_keamanan,
        a.No_Kta			AS Kartu_tanda_anggota,
        a.Jenis_Kendaraan   AS Kendaraan,
        
        a.No_Polisi			AS No_kendaraan,
        a.nomor_surat			AS nomor_surat
      
	FROM 
		tbl_manifest_order_atm a
	JOIN
		tbl_master_order_atm c ON a.Ref_Order=c.Ref_Order
	JOIN 
      tbl_master_mesin b ON c.Mesin_Id = b.Cashpoint_id
    LEFT JOIN 
        (select pjpur as servicer, depot_id, sentra_kas as KODE_RCC, pengelola_atm as KODE_DEPO FROM tbl_master_pjpur) m ON m.DEPOT_ID = c.DEPOT_ID       
    WHERE
        1=1
        """+queryWhere+"""
    ORDER BY 
        a.Tanggal DESC
        """
            # AND a.status = 3


    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Due_date' : row[1].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[2])

            ,'Cashpoint_id' : str(row[3])
            ,'Merk_mesin' : str(row[4])
            ,'PJPUR' : str(row[5])

            ,'Currency' : str(row[6])
            ,'Denominasi' : str(row[7])
            ,'Nominal_disetujui' : str(row[8])

            ,'Custodian' : str(row[9])
            ,'Nip_custodian' : str(row[10])
            ,'Custodian2' : str(row[11])

            ,'Nip_custodian2' : str(row[12])
            ,'Petugas_keamanan' : str(row[13])
            ,'Kartu_tanda_anggota' : str(row[14])

            ,'Kendaraan' : str(row[15])
            ,'No_kendaraan' : str(row[16])
            ,'nomor_surat' : str(row[17])

            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)




#============================================================================
# 7. /api/v1/report/terima_order_alokasi_uang_tunai
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/terima_order_alokasi_uang_tunai', methods=["GET"])
def report_terima_order_alokasi_uang_tunai():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')

    queryWhere = " AND a.Tanggal >= '"+from_date+" 00:00:00' AND  a.Tanggal <= '"+to_date+" 23:59:59'"

    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')
    
    #TAMBAHAN FILTER
    var_s_depot = ""
    var_s_kd_rcc = ""
    var_s_servicer = ""
    var_s_pjpur = ""

    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        var_s_pjpur = " AND a.FS_DEPOT_ID = '"+request.args.get('pjpur')+"'"
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            var_s_depot= " AND m.depot_id = '"+request.args.get('s_depot')+"'"
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            var_s_kd_rcc = " AND m.kode_rcc = '"+request.args.get('s_kd_rcc')+"'"
        else :
            var_s_kd_rcc = " AND m.kode_rcc = '"+request.args.get('kd_rcc')+"'"

        if request.args.get('s_servicer') not in ['all', '']:
            var_s_servicer = " AND m.servicer = '"+request.args.get('s_servicer')+"'"

    
    query = """
        SELECT 
            a.Tanggal                AS Tanggal,
            a.Ref_ATM                AS Referensi,
            a.kode_RCC               AS Kode_cabang,
            
            b.nama_cabang            AS Nama_cabang,
            a.FS_DEPOT_ID            AS Pjpur,
            a.CRNCY_ID               AS Currency,
            
            a.Denom_Id               AS Denominasi,
            a.Alokasi                AS Nominal_alokasi,
            a.Uang_Angkut            AS Nominal_angkut,
            
            a.TOTAL_AMOUNT           AS Nominal_disetujui,
            c.deskripsi              AS Status

        FROM 
            tbl_grp_aut_atm_dev a 
        JOIN 
            (select nama_cabang, kode_cabang from tbl_master_bank where tipe='cabang_pooling') b ON a.kode_RCC = b.kode_cabang
        JOIN
         	tbl_master_status c ON a.Sts_Terima = c.status AND c.menu = 'AUT'
        LEFT JOIN 
    	    (select pjpur as servicer, depot_id, sentra_kas as KODE_RCC, pengelola_atm as KODE_DEPO FROM tbl_master_pjpur) m ON m.DEPOT_ID = a.FS_DEPOT_ID
        WHERE
            1=1
            """+queryWhere+""" 
            """+var_s_depot+""" 
            """+var_s_kd_rcc+""" 
            """+var_s_servicer+""" 
            """+var_s_pjpur+"""
            """
            # AND a.status = 1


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
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[1])
            ,'Kode_cabang' : str(row[2])

            ,'Nama_cabang' : str(row[3])
            ,'PJPUR' : str(row[4])
            ,'Currency' : str(row[5])
            
            ,'Denominasi' : str(row[6])
            ,'Nominal_alokasi' : str(row[7])
            ,'Nominal_angkut' : str(row[8])

            ,'Nominal_disetujui' : str(row[9])
            ,'Status' : str(row[10])

            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)




#============================================================================
# 8. /api/v1/report/manifest_alokasi_uang_tunai
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/manifest_alokasi_uang_tunai', methods=["GET"])
def report_manifest_alokasi_uang_tunai():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')

    queryWhere = " AND a.Tanggal >= '"+from_date+" 00:00:00' AND  a.Tanggal <= '"+to_date+" 23:59:59'"

    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')
    
    #TAMBAHAN FILTER
    var_s_depot = ""
    var_s_kd_rcc = ""
    var_s_servicer = ""
    var_s_pjpur = ""

    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        var_s_pjpur = " AND b.FS_DEPOT_ID = '"+request.args.get('pjpur')+"'"
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            var_s_depot= " AND m.depot_id = '"+request.args.get('s_depot')+"'"
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            var_s_kd_rcc = " AND m.kode_rcc = '"+request.args.get('s_kd_rcc')+"'"
        else :
            var_s_kd_rcc = " AND m.kode_rcc = '"+request.args.get('kd_rcc')+"'"

        if request.args.get('s_servicer') not in ['all', '']:
            var_s_servicer = " AND m.servicer = '"+request.args.get('s_servicer')+"'"

    
    query = """
    SELECT 
        a.Tanggal                AS Tanggal,
        a.Ref_Mnf_Order          AS Referensi,
        b.kode_RCC               AS Kode_cabang,
        
        c.nama_cabang            AS Nama_cabang,
        b.FS_DEPOT_ID            AS Pjpur,
        b.CRNCY_ID               AS Currency,

        b.Denom_Id               AS Denominasi,
        b.Uang_Angkut            AS Nominal_angkut,
        a.pegawai                AS Custodian,
        
        a.NIP_Pegawai            AS Nip_custodian,
        a.pegawai2               AS pegawai2,
        a.nip_pegawai2           AS nip_pegawai2,
        
        a.`Security`            AS Petugas_keamanan,
        a.No_Kta                AS Kartu_tanda_anggota,
        a.Jenis_Kendaraan       AS Kendaraan,
        
        a.No_Polisi             AS No_kendaraan 

    FROM 
        tbl_manifest_order_alokasi a 
    JOIN 
        tbl_grp_aut_atm_dev b   ON b.Ref_ATM = a.Ref_Order
    JOIN 
        (select nama_cabang, kode_cabang from tbl_master_bank where tipe='cabang_pooling') c       ON b.kode_RCC=c.kode_cabang
    LEFT JOIN  
   	    tbl_manifest_peg d      ON a.Driver = d.nama
    LEFT JOIN 
        (select pjpur as servicer, depot_id, sentra_kas as KODE_RCC, pengelola_atm as KODE_DEPO FROM tbl_master_pjpur) m ON m.DEPOT_ID = b.FS_DEPOT_ID
    WHERE
        1=1
        """+queryWhere+""" 
        """+var_s_depot+""" 
        """+var_s_kd_rcc+""" 
        """+var_s_servicer+""" 
        """+var_s_pjpur+"""
        """
        # AND a.status = 1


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
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[1])
            ,'Kode_cabang' : str(row[2])

            ,'Nama_cabang' : str(row[3])
            ,'PJPUR' : str(row[4])
            ,'Currency' : str(row[5])
            
            ,'Denominasi' : str(row[6])
            ,'Nominal_angkut' : str(row[7])
            ,'Custodian' : str(row[8])

            ,'Nip_custodian' : str(row[9])
            ,'Custodian2' : str(row[10])
            ,'Nip_custodian2' : str(row[11])

            ,'Petugas_keamanan' : str(row[12])
            ,'Kartu_tanda_anggota' : str(row[13])
            ,'Kendaraan' : str(row[14])

            ,'No_kendaraan' : str(row[15])

            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)



#============================================================================
# 4. /api/v1/report/rekomendasi_pengisian_atm
# Laporan Rekomendasi pengisian atm
#============================================================================
@api_report_routes.route('/api/v1/report/rekomendasi_pengisian_atm', methods=["GET"])
def report_rekomendasi_pengisian_atm():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')+ ' 00:00:00'
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')+ ' 23:59:59'

    queryWhere = " AND a.due_date >= ? AND  a.due_date <= ? "
    val = list()
    val.append(from_date)
    val.append(to_date)

    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')
        
    if request.args.get('tid') not in ['all', '']:
        queryWhere += " AND a.cashp_id = ? "
        val.append(request.args.get('tid'))
    else:
        queryWhere += " AND a.cashp_id in ('T2001802','T2001805','T2001818') "

    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        queryWhere += " AND b.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            queryWhere += " AND m.depot_id = ? "
            val.append(request.args.get('s_depot'))
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            queryWhere +=" AND m.kode_rcc = ? "
            val.append(request.args.get('s_kd_rcc'))
        else :
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('kd_rcc'))

        if request.args.get('s_servicer') not in ['all', '']:
            queryWhere += " AND m.servicer = ? "
            val.append(request.args.get('s_servicer'))

    
    query = """
    SELECT 
        a.cashp_id 			AS Tid,
        a.crncy_id          AS Currency,
        a.due_date          AS Due_date,

        a.referenc          AS Referenc,
        b.Depot             AS Pjpur,
        a.total_amount      AS Total_amount
    FROM
        joc_recomtot  a 
    JOIN 
        tbl_master_mesin b ON a.cashp_id = b.Cashpoint_id
    LEFT JOIN 
        (select pjpur as servicer, depot_id, sentra_kas as KODE_RCC, pengelola_atm as KODE_DEPO FROM tbl_master_pjpur) m ON m.DEPOT_ID = b.DEPOT_ID 
        
    WHERE
        1=1
        """+queryWhere+""" 
    GROUP BY 
        a.due_date
    ORDER BY 
        a.due_date DESC
        """
    # logging.warning(query)
    
    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tid' : str(row[0])
            ,'Currency' : str(row[1])
            ,'Due_date' : str(row[2])

            ,'Referenc' : str(row[3])
            ,'Pjpur' : str(row[4])
            ,'Total_amount' : str(row[5])
            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)



#============================================================================
# 4. /api/v1/get_depot
#============================================================================
@api_report_routes.route('/api/v1/report/get_tid', methods=["GET"])
def notif_get_tid():
    val = list()

    query_where= ''
    if request.args.get('servicer') not in (None , '','-'):
        query_where = "AND a.servicer = ? "
        val.append(request.args.get('servicer'))

    elif request.args.get('kd_rcc') not in (None , '','-'):
        query_where = "AND a.kode_rcc = ? "
        val.append(request.args.get('kd_rcc'))

    else:
        item_json = json.dumps({'status':"success", 'data':[]})
        return (item_json)

    query = """
        SELECT 
            DISTINCT (b.Cashpoint_id) 
        FROM 
            tbl_mapping_pjpur a
            JOIN tbl_master_mesin b ON a.depot_id = b.depot_id
        
        WHERE 1=1 
    """ + query_where +"""
        Order by b.Cashpoint_id ASC ; 
    """
    # logging.warning(query)
    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
           'id' : str(row[0]),
           'val' : str(row[0]) 
            } for row in myresult]

    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)


#============================================================================
# 4. /api/v1/forcasting_atm
#============================================================================
@api_report_routes.route('/api/v1/forcasting_atm', methods=["GET"])
def forcasting_atm():
    val = list()

    # query_where= ''
    # if request.args.get('servicer') not in (None , '','-'):
    #     query_where = "AND a.servicer = ? "
    #     val.append(request.args.get('servicer'))

    # elif request.args.get('kd_rcc') not in (None , '','-'):
    #     query_where = "AND a.kode_rcc = ? "
    #     val.append(request.args.get('kd_rcc'))

    # else:
    #     item_json = json.dumps({'status':"success", 'data':[]})
    #     return (item_json)

    query = """
        SELECT 
            tid,
            lokasi,
            pjpur,
            bank,

            h7,
            h6,
            h5,
            h4,
            h3,
            h2,
            h1,

            amount_last_cash_in,
            date_last_cash_in,
            saldo_awal_hari,

            tartun_forcast_hari_ini,
            persen_saldo_forcast,
            tartun_actual_hari_ini,

            persen_saldo_actual,
            info,
            saldo_awal_forcast_besok,

            tartun_forcast_besok,
            persen_saldo_forcast_besok,
            keterangan,

            rekomendasi_pengisian,
            amount_pengisian

        FROM 
            tbl_forcasting_tid
        ORDER BY
            create_on desc
        LIMIT 8
        ;
    """
    # logging.warning(query)
    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
           'TID' : str(row[0]),
           'Lokasi' : str(row[1]),
           'PJPUR' : str(row[2]),
           'Bank' : str(row[3]),

           'H7' : str(row[4]),
           'H6' : str(row[5]),
           'H5' : str(row[6]),
           'H4' : str(row[7]),
           'H3' : str(row[8]),
           'H2' : str(row[9]),
           'H1' : str(row[10]),

           'AmountLastCashIn' : str(row[11]),
           'DateLastCashIn' : str(row[12]),
           'SaldoAwalHari' : str(row[13]),

           'TartunForcastHariIni' : str(row[14]),
           'PersenSaldoForcast' : str(row[15]),
           'TartunActualHariIni' : str(row[16]),

           'PersenSaldoActual' : str(row[17]),
           'Info' : str(row[18]),
           'SaldoAwalForcastBesok' : str(row[19]),

           'TartunForcastBesok' : str(row[20]),
           'PersenSaldoForcastBesok' : str(row[21]),
           'Keterangan' : str(row[22]),

           'RekomendasiPengisian' : str(row[23]),
           'AmountPengisian' : str(row[24]),
           
            } for row in myresult]

    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)
