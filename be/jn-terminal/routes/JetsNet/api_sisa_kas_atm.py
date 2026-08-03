from flask import Blueprint, jsonify, request
from db_config import DB_CONFIG
import json
import logging
import mysql.connector
from datetime import datetime
from mysql.connector import Error as MySQLError

api_sisa_kas_atm = Blueprint('api_sisa_kas_atm', __name__)

DEBUG_LOG_PATH = '/home/ubuntu/jetsterminal/mdr/.cursor/debug-c3fb06.log'


def _debug_log(location, message, data=None, hypothesis_id=''):
    # #region agent log
    try:
        entry = {
            'sessionId': 'c3fb06',
            'timestamp': int(datetime.now().timestamp() * 1000),
            'location': location,
            'message': message,
            'data': data or {},
            'hypothesisId': hypothesis_id,
        }
        with open(DEBUG_LOG_PATH, 'a', encoding='utf-8') as log_file:
            log_file.write(json.dumps(entry) + '\n')
    except Exception:
        pass
    # #endregion


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        return conn
    except mysql.connector.Error as err:
        logging.error("Database connection failed: %s", err)
        return None


def _normalize_user_id(user_id, max_len=20):
    text = (user_id or 'SYSTEM').strip()
    if not text:
        text = 'SYSTEM'
    return text[:max_len]


def _normalize_amount(value, default=0):
    if value is None:
        return default
    if isinstance(value, bool):
        return default
    if isinstance(value, (int, float)):
        try:
            return int(value)
        except (TypeError, ValueError):
            return default

    text = str(value).strip().replace('.', '').replace(',', '').replace(';', '').replace(' ', '')
    if text == '' or text == '-':
        return default
    try:
        return int(text)
    except (TypeError, ValueError):
        try:
            return int(float(text))
        except (TypeError, ValueError):
            return default


def _order_sort_key(row):
    return (
        str(row.get('due_date') or ''),
        str(row.get('ref_order') or ''),
    )


def _has_newer_confirmed_order(order, orders_for_tid):
    current_key = _order_sort_key(order)
    for other in orders_for_tid:
        if other.get('ref_order') == order.get('ref_order'):
            continue
        if _order_sort_key(other) > current_key:
            return True
    return False


def _fetch_latest_order_per_tid(mycursor, tids, pjpur=None):
    """Ambil order terbaru per TID (semua status) untuk cek order saat ini."""
    unique_tids = [tid for tid in dict.fromkeys(tids) if tid]
    if not unique_tids:
        return {}

    placeholders = ', '.join(['%s'] * len(unique_tids))
    params = list(unique_tids)
    depot_sql = ''
    if pjpur:
        depot_sql = ' AND DEPOT_ID = %s'
        params.append(pjpur)

    mycursor.execute(
        f"""
        SELECT
            Mesin_Id AS mesin_id,
            Ref_Order AS ref_order,
            Status_Order AS status_order,
            due_date,
            status_isi AS master_status_isi
        FROM tbl_master_order_atm
        WHERE Mesin_Id IN ({placeholders}) {depot_sql}
        ORDER BY Mesin_Id, due_date DESC, Ref_Order DESC
        """,
        params,
    )

    latest_by_tid = {}
    for row in mycursor.fetchall():
        tid = row.get('mesin_id') or ''
        if tid not in latest_by_tid:
            latest_by_tid[tid] = row
    return latest_by_tid


def _is_previous_confirmed_order(order, latest_order):
    if not latest_order:
        return False
    if order.get('ref_order') == latest_order.get('ref_order'):
        return False
    return _order_sort_key(order) < _order_sort_key(latest_order)


def _filter_sisa_kas_visible_rows(rows, latest_by_tid=None):
    """
    Rules per TID (Mesin_Id) — operator PJPUR:
    - Sembunyikan pengisian terakhir per TID (order terbaru, semua status)
    - Tampilkan pengisian Confirmed sebelumnya pada TID yang sama
    """
    latest_by_tid = latest_by_tid or {}
    by_tid = {}
    for row in rows:
        tid = row.get('mesin_id') or ''
        by_tid.setdefault(tid, []).append(row)

    visible = []
    hidden_samples = []

    for tid, orders in by_tid.items():
        orders.sort(key=_order_sort_key)
        latest_order = latest_by_tid.get(tid)
        latest_ref = (latest_order or {}).get('ref_order')

        if not latest_ref and orders:
            latest_ref = orders[-1].get('ref_order')

        for order in orders:
            if latest_ref and order.get('ref_order') == latest_ref:
                hidden_samples.append({
                    'ref_order': order.get('ref_order'),
                    'mesin_id': tid,
                    'reason': 'latest_pengisian_hidden',
                    'latest_status_order': (latest_order or {}).get('status_order'),
                    'sts_isi': str(order.get('sts_isi') or '').strip() or None,
                    'due_date': str(order.get('due_date') or ''),
                })
                continue

            visible.append(order)

    visible.sort(key=_order_sort_key, reverse=True)

    # #region agent log
    _debug_log(
        'api_sisa_kas_atm.py:_filter_sisa_kas_visible_rows',
        'sisa_kas_visibility_evaluated',
        {
            'raw_count': len(rows),
            'visible_count': len(visible),
            'hidden_count': len(hidden_samples),
            'latest_tid_count': len(latest_by_tid),
            'hidden_samples': hidden_samples[:10],
            'visible_refs': [r.get('ref_order') for r in visible[:10]],
            'latest_refs': {
                tid: (info or {}).get('ref_order')
                for tid, info in list(latest_by_tid.items())[:10]
            },
        },
        'H1-H4',
    )
    # #endregion

    return visible


def _filter_jalin_sisa_kas_rows(rows):
    """JALIN: tampilkan semua order yang sudah pernah diinput sisa kas-nya."""
    visible = [
        row for row in rows
        if row.get('sisa_ref') is not None
        or _normalize_amount(row.get('sisa_kas')) > 0
    ]
    visible.sort(key=_order_sort_key, reverse=True)
    return visible


def _fetch_sisa_kas_rows(mycursor, pjpur=None, bank=None, ref_order=None):
    filters = []
    params = {}

    if pjpur:
        filters.append('moa.DEPOT_ID = %(pjpur)s')
        params['pjpur'] = pjpur
    if bank:
        filters.append('mm.Bank = %(bank)s')
        params['bank'] = bank
    if ref_order:
        filters.append('moa.Ref_Order LIKE %(ref_order)s')
        params['ref_order'] = f"%{ref_order}%"

    filter_sql = (' AND ' + ' AND '.join(filters)) if filters else ''

    query = f"""
        SELECT
            moa.id AS order_id,
            moa.due_date,
            moa.Ref_Order AS ref_order,
            moa.Mesin_Id AS mesin_id,
            moa.Denom AS denom,
            moa.Lembar AS lembar,
            COALESCE(NULLIF(moa.Nominal_Setuju, 0), moa.Nominal_Order) AS nominal,
            moa.Status_Order AS status_order,
            moa.status_isi AS master_status_isi,
            moa.DEPOT_ID AS pjpur,
            mm.Bank AS bank,
            sk.Nominal AS sisa_kas,
            sk.sts_isi,
            sk.Tanggal AS sisa_tanggal,
            sk.Referenc_Master AS sisa_ref
        FROM tbl_master_order_atm moa
        LEFT JOIN (
            SELECT Cashpoint_id, MAX(Bank) AS Bank
            FROM tbl_master_mesin
            GROUP BY Cashpoint_id
        ) mm
            ON mm.Cashpoint_id = moa.Mesin_Id
        LEFT JOIN (
            SELECT
                Referenc_Master,
                CASHP_ID,
                Denom_id,
                MAX(Tanggal) AS Tanggal,
                SUM(Nominal) AS Nominal,
                MAX(sts_isi) AS sts_isi
            FROM tbl_sisa_kas_atm_c
            GROUP BY Referenc_Master, CASHP_ID, Denom_id
        ) sk
            ON sk.Referenc_Master = moa.Ref_Order
           AND sk.CASHP_ID = moa.Mesin_Id
           AND sk.Denom_id = moa.Denom
        WHERE moa.Status_Order = 'Confirmed'
        {filter_sql}
        ORDER BY moa.due_date ASC, moa.Ref_Order ASC
    """

    mycursor.execute(query, params)
    return mycursor.fetchall()


def _compute_sisa_kas_notif_counts(rows, view='pjpur', latest_by_tid=None):
    """Hitung badge sidebar dengan logika yang sama seperti list halaman Sisakasatm."""
    raw_count = len(rows)
    if view == 'jalin':
        filtered = _filter_jalin_sisa_kas_rows(rows)
        jalin = sum(
            1 for row in filtered
            if str(row.get('sts_isi') or '').strip() == '1'
        )
        return {
            'operator': 0,
            'supervisor': 0,
            'jalin': jalin,
            'visible_count': len(filtered),
            'raw_count': raw_count,
        }

    filtered = _filter_sisa_kas_visible_rows(rows, latest_by_tid=latest_by_tid)
    operator = sum(
        1 for row in filtered
        if str(row.get('sts_isi') or '').strip() != '1'
    )
    supervisor = sum(
        1 for row in filtered
        if str(row.get('sts_isi') or '').strip() == '0'
        and _normalize_amount(row.get('sisa_kas')) > 0
    )
    jalin = sum(
        1 for row in filtered
        if str(row.get('sts_isi') or '').strip() == '1'
    )
    return {
        'operator': operator,
        'supervisor': supervisor,
        'jalin': jalin,
        'visible_count': len(filtered),
        'raw_count': raw_count,
    }


@api_sisa_kas_atm.route('/api/v1/com/sisa_kas_atm/notif_counts', methods=['GET'])
def sisa_kas_atm_notif_counts():
    mydb = connect_to_database()
    if not mydb:
        return jsonify({'status': 'failed', 'error': 'Database connection failed'}), 500

    mycursor = mydb.cursor(dictionary=True)
    pjpur = request.args.get('pjpur')
    bank = request.args.get('bank')
    ref_order = request.args.get('ref_order')
    view = (request.args.get('view') or 'pjpur').strip().lower()

    rows = _fetch_sisa_kas_rows(mycursor, pjpur=pjpur, bank=bank, ref_order=ref_order)
    latest_by_tid = {}
    if view != 'jalin':
        tids = [row.get('mesin_id') for row in rows]
        latest_by_tid = _fetch_latest_order_per_tid(mycursor, tids, pjpur=pjpur)
    mydb.close()

    counts = _compute_sisa_kas_notif_counts(rows, view=view, latest_by_tid=latest_by_tid)
    _debug_log(
        'api_sisa_kas_atm.py:notif_counts',
        'sisa_kas_notif_counts_computed',
        {
            'view': view,
            'pjpur': pjpur,
            **counts,
        },
        'H1',
    )

    return jsonify({'status': 'success', 'data': counts})


@api_sisa_kas_atm.route('/api/v1/com/sisa_kas_atm/list', methods=['GET'])
def sisa_kas_atm_list():
    mydb = connect_to_database()
    if not mydb:
        return jsonify({'status': 'failed', 'error': 'Database connection failed'}), 500

    mycursor = mydb.cursor(dictionary=True)
    pjpur = request.args.get('pjpur')
    bank = request.args.get('bank')
    ref_order = request.args.get('ref_order')
    view = (request.args.get('view') or 'pjpur').strip().lower()

    rows = _fetch_sisa_kas_rows(mycursor, pjpur=pjpur, bank=bank, ref_order=ref_order)
    latest_by_tid = {}
    if view != 'jalin':
        tids = [row.get('mesin_id') for row in rows]
        latest_by_tid = _fetch_latest_order_per_tid(mycursor, tids, pjpur=pjpur)
    mydb.close()

    if view == 'jalin':
        rows = _filter_jalin_sisa_kas_rows(rows)
    else:
        rows = _filter_sisa_kas_visible_rows(rows, latest_by_tid=latest_by_tid)

    _debug_log(
        'api_sisa_kas_atm.py:list',
        'sisa_kas_list_filtered',
        {'view': view, 'pjpur': pjpur, 'visible_count': len(rows)},
        'H2',
    )

    data = []
    for row in rows:
        data.append({
            'order_id': row.get('order_id'),
            'due_date': str(row.get('due_date') or ''),
            'ref_order': row.get('ref_order'),
            'mesin_id': row.get('mesin_id'),
            'denom': row.get('denom'),
            'lembar': row.get('lembar'),
            'nominal': row.get('nominal'),
            'status_order': row.get('status_order'),
            'master_status_isi': row.get('master_status_isi'),
            'bank': row.get('bank'),
            'pjpur': row.get('pjpur'),
            'sisa_kas': row.get('sisa_kas'),
            'sts_isi': row.get('sts_isi'),
            'sisa_tanggal': str(row.get('sisa_tanggal') or ''),
            'has_sisa_record': row.get('sisa_ref') is not None,
        })

    return jsonify({'status': 'success', 'data': data})


def _persist_sisa_kas_item(mycursor, item, user_id, sts_isi_target='0'):
    ref_order = (item.get('ref_order') or '').strip()
    mesin_id = (item.get('mesin_id') or '').strip()
    denom = item.get('denom')
    tanggal = (item.get('tanggal') or datetime.now().strftime('%Y-%m-%d')).strip()
    raw_sisa_kas = item.get('sisa_kas')
    sisa_kas = _normalize_amount(raw_sisa_kas)
    user_id = _normalize_user_id(user_id)
    sts_isi_value = '1' if str(sts_isi_target or '0').strip() == '1' else '0'

    # #region agent log
    _debug_log(
        'api_sisa_kas_atm.py:_persist_sisa_kas_item',
        'sisa_kas_amount_normalized',
        {
            'ref_order': ref_order,
            'raw_sisa_kas': raw_sisa_kas,
            'normalized_sisa_kas': sisa_kas,
        },
        'H3',
    )
    # #endregion

    if not ref_order or not mesin_id:
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'ref_order dan mesin_id wajib diisi',
        }

    if sisa_kas <= 0:
        return {
            'status': 'skipped',
            'ref_order': ref_order,
            'error': 'Sisa kas kosong',
        }

    order_params = {'ref_order': ref_order, 'mesin_id': mesin_id}
    denom_filter_sql = ''
    if denom is not None and str(denom).strip() != '':
        order_params['denom'] = _normalize_amount(denom)
        denom_filter_sql = ' AND moa.Denom = %(denom)s '

    mycursor.execute(
        f"""
        SELECT
            moa.Ref_Order,
            moa.Mesin_Id,
            moa.Denom,
            moa.Lembar,
            moa.due_date,
            moa.Status_Order,
            moa.DEPOT_ID,
            moa.Nominal_Order,
            moa.Nominal_Setuju,
            mm.Bank
        FROM tbl_master_order_atm moa
        LEFT JOIN (
            SELECT Cashpoint_id, MAX(Bank) AS Bank
            FROM tbl_master_mesin
            GROUP BY Cashpoint_id
        ) mm ON mm.Cashpoint_id = moa.Mesin_Id
        WHERE moa.Ref_Order = %(ref_order)s
          AND moa.Mesin_Id = %(mesin_id)s
          AND moa.Status_Order = 'Confirmed'
          {denom_filter_sql}
        LIMIT 1
        """,
        order_params,
    )
    order_row = mycursor.fetchone()
    if not order_row:
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'Order Confirmed tidak ditemukan',
        }

    if denom is not None and str(denom).strip() != '':
        order_denom = _normalize_amount(denom, order_row.get('Denom') or 0)
    else:
        order_denom = order_row.get('Denom') or 0

    # Limit: sisa kas tidak boleh > nominal order; jika nominal order = 0, cek tidak berlaku
    nominal_setuju = _normalize_amount(order_row.get('Nominal_Setuju'))
    nominal_order = _normalize_amount(order_row.get('Nominal_Order'))
    order_nominal = nominal_setuju if nominal_setuju > 0 else nominal_order
    if order_nominal > 0 and sisa_kas > order_nominal:
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': (
                f'Sisa kas tidak boleh melebihi nominal order '
                f'({order_nominal:,.0f})'.replace(',', '.')
            ),
            'order_nominal': order_nominal,
            'sisa_kas': sisa_kas,
        }

    mycursor.execute(
        """
        SELECT Referenc_Master, sts_isi
        FROM tbl_sisa_kas_atm_c
        WHERE Referenc_Master = %(ref_order)s
          AND CASHP_ID = %(mesin_id)s
          AND Denom_id = %(denom)s
        LIMIT 1
        """,
        {'ref_order': ref_order, 'mesin_id': mesin_id, 'denom': order_denom},
    )
    existing = mycursor.fetchone()

    if existing and str(existing.get('sts_isi') or '') == '1':
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'Sisa kas sudah disubmit dan tidak bisa diubah',
        }

    bank = order_row.get('Bank') or ''
    pjpur = order_row.get('DEPOT_ID') or ''
    due_date = order_row.get('due_date')
    status_order = order_row.get('Status_Order') or 'Confirmed'
    lembar = order_row.get('Lembar') or 0

    if existing:
        try:
            mycursor.execute(
                """
                UPDATE tbl_sisa_kas_atm_c
                SET Tanggal = %(tanggal)s,
                    Nominal = %(nominal)s,
                    User_id = %(user_id)s,
                    sts_isi = %(sts_isi)s
                WHERE Referenc_Master = %(ref_order)s
                  AND CASHP_ID = %(mesin_id)s
                  AND Denom_id = %(denom)s
                """,
                {
                    'tanggal': tanggal,
                    'nominal': sisa_kas,
                    'user_id': user_id,
                    'sts_isi': sts_isi_value,
                    'ref_order': ref_order,
                    'mesin_id': mesin_id,
                    'denom': order_denom,
                },
            )
            if mycursor.rowcount == 0:
                return {
                    'status': 'failed',
                    'ref_order': ref_order,
                    'error': 'Data sisa kas tidak ditemukan untuk diupdate',
                }
        except MySQLError as err:
            logging.error("Update sisa kas failed for %s: %s", ref_order, err)
            return {
                'status': 'failed',
                'ref_order': ref_order,
                'error': str(err),
            }
        action = 'updated'
    else:
        try:
            mycursor.execute(
                """
                INSERT INTO tbl_sisa_kas_atm_c (
                    Tanggal, Bank, PJPUR, Due_date, Referenc_Master, State_ID,
                    CASHP_ID, Nominal, Lembar, Denom_id, Kode_Cassette, User_id,
                    Sts_Cassette, User_svr, Type_Cassette, sts_isi, emisi, Kualitas
                ) VALUES (
                    %(tanggal)s, %(bank)s, %(pjpur)s, %(due_date)s, %(ref_order)s, %(state_id)s,
                    %(mesin_id)s, %(nominal)s, %(lembar)s, %(denom)s, '', %(user_id)s,
                    '', '', 'Cassette ATM', %(sts_isi)s, '', ''
                )
                """,
                {
                    'tanggal': tanggal,
                    'bank': bank,
                    'pjpur': pjpur,
                    'due_date': due_date,
                    'ref_order': ref_order,
                    'state_id': status_order,
                    'mesin_id': mesin_id,
                    'nominal': sisa_kas,
                    'lembar': lembar,
                    'denom': order_denom,
                    'user_id': user_id,
                    'sts_isi': sts_isi_value,
                },
            )
        except MySQLError as err:
            logging.error("Insert sisa kas failed for %s: %s", ref_order, err)
            return {
                'status': 'failed',
                'ref_order': ref_order,
                'error': str(err),
            }
        action = 'inserted'

    return {
        'status': 'success',
        'action': action,
        'ref_order': ref_order,
        'sisa_kas': sisa_kas,
        'sts_isi': sts_isi_value,
    }


def _ensure_sisa_kas_approve_table(mycursor):
    mycursor.execute("SHOW TABLES LIKE 'tbl_sisa_kas_atm_approve'")
    if mycursor.fetchone():
        return

    mycursor.execute(
        """
        CREATE TABLE IF NOT EXISTS tbl_sisa_kas_atm_approve (
          id INT NOT NULL AUTO_INCREMENT,
          Referenc_Master VARCHAR(30) NOT NULL,
          CASHP_ID VARCHAR(12) NOT NULL,
          Tanggal_approved DATETIME NOT NULL,
          Nominal DOUBLE NOT NULL,
          Denom_id DOUBLE DEFAULT NULL,
          User_id VARCHAR(20) DEFAULT NULL,
          PRIMARY KEY (id),
          KEY idx_ref_tid (Referenc_Master, CASHP_ID),
          KEY idx_tanggal_approved (Tanggal_approved)
        ) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci
        """
    )


def _archive_approved_sisa_kas(mycursor, ref_order, mesin_id, order_denom, nominal, user_id):
    tanggal_approved = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
    mycursor.execute(
        """
        INSERT INTO tbl_sisa_kas_atm_approve (
            Referenc_Master, CASHP_ID, Tanggal_approved, Nominal, Denom_id, User_id
        ) VALUES (
            %(ref_order)s, %(mesin_id)s, %(tanggal_approved)s, %(nominal)s, %(denom)s, %(user_id)s
        )
        """,
        {
            'ref_order': ref_order,
            'mesin_id': mesin_id,
            'tanggal_approved': tanggal_approved,
            'nominal': nominal,
            'denom': order_denom,
            'user_id': user_id,
        },
    )
    return tanggal_approved


def _approve_sisa_kas_item(mycursor, item, user_id):
    ref_order = (item.get('ref_order') or '').strip()
    mesin_id = (item.get('mesin_id') or '').strip()
    denom = item.get('denom')

    if not ref_order or not mesin_id:
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'ref_order dan mesin_id wajib diisi',
        }

    if denom is not None and str(denom).strip() != '':
        order_denom = _normalize_amount(denom)
    else:
        mycursor.execute(
            """
            SELECT Denom FROM tbl_master_order_atm
            WHERE Ref_Order = %(ref_order)s AND Mesin_Id = %(mesin_id)s
            LIMIT 1
            """,
            {'ref_order': ref_order, 'mesin_id': mesin_id},
        )
        order_row = mycursor.fetchone()
        if not order_row:
            return {
                'status': 'failed',
                'ref_order': ref_order,
                'error': 'Order tidak ditemukan',
            }
        order_denom = order_row.get('Denom') or 0

    mycursor.execute(
        """
        SELECT Referenc_Master, sts_isi, Nominal
        FROM tbl_sisa_kas_atm_c
        WHERE Referenc_Master = %(ref_order)s
          AND CASHP_ID = %(mesin_id)s
          AND Denom_id = %(denom)s
        LIMIT 1
        """,
        {'ref_order': ref_order, 'mesin_id': mesin_id, 'denom': order_denom},
    )
    existing = mycursor.fetchone()
    if not existing:
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'Data sisa kas belum diinput operator',
        }

    if str(existing.get('sts_isi') or '') == '1':
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'Sisa kas sudah di-approve',
        }

    if _normalize_amount(existing.get('Nominal')) <= 0:
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'Nominal sisa kas kosong',
        }

    approved_nominal = _normalize_amount(existing.get('Nominal'))
    user_id = _normalize_user_id(user_id)
    try:
        _ensure_sisa_kas_approve_table(mycursor)
        mycursor.execute(
            """
            UPDATE tbl_sisa_kas_atm_c
            SET sts_isi = '1',
                User_id = %(user_id)s
            WHERE Referenc_Master = %(ref_order)s
              AND CASHP_ID = %(mesin_id)s
              AND Denom_id = %(denom)s
              AND sts_isi = '0'
            """,
            {
                'user_id': user_id,
                'ref_order': ref_order,
                'mesin_id': mesin_id,
                'denom': order_denom,
            },
        )
        if mycursor.rowcount == 0:
            return {
                'status': 'failed',
                'ref_order': ref_order,
                'error': 'Gagal approve sisa kas',
            }

        tanggal_approved = _archive_approved_sisa_kas(
            mycursor,
            ref_order,
            mesin_id,
            order_denom,
            approved_nominal,
            user_id,
        )
    except MySQLError as err:
        logging.error("Approve sisa kas failed for %s: %s", ref_order, err)
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': str(err),
        }

    # #region agent log
    _debug_log(
        'api_sisa_kas_atm.py:_approve_sisa_kas_item',
        'approved sisa kas archived',
        {
            'ref_order': ref_order,
            'mesin_id': mesin_id,
            'tanggal_approved': tanggal_approved,
            'nominal': approved_nominal,
        },
        'D',
    )
    # #endregion

    return {
        'status': 'success',
        'ref_order': ref_order,
        'mesin_id': mesin_id,
        'sts_isi': '1',
        'tanggal_approved': tanggal_approved,
        'nominal': approved_nominal,
    }


@api_sisa_kas_atm.route('/api/v1/com/sisa_kas_atm/save', methods=['POST'])
def sisa_kas_atm_save():
    payload = request.get_json(silent=True) or request.form.to_dict()
    user_id = _normalize_user_id(payload.get('user_id'))

    mydb = connect_to_database()
    if not mydb:
        return jsonify({'status': 'failed', 'error': 'Database connection failed'}), 500

    mycursor = mydb.cursor(dictionary=True)
    result = _persist_sisa_kas_item(mycursor, payload, user_id, sts_isi_target='0')

    if result.get('status') == 'success':
        mydb.commit()
    else:
        mydb.rollback()

    mydb.close()

    if result.get('status') != 'success':
        status_code = 409 if 'disubmit' in str(result.get('error', '')) else 400
        return jsonify(result), status_code

    return jsonify(result)


@api_sisa_kas_atm.route('/api/v1/com/sisa_kas_atm/save_bulk', methods=['POST'])
def sisa_kas_atm_save_bulk():
    payload = request.get_json(silent=True) or {}
    items = payload.get('items') or []
    user_id = _normalize_user_id(payload.get('user_id'))

    filled_items = [
        item for item in items
        if _normalize_amount(item.get('sisa_kas')) > 0
    ]

    if not filled_items:
        return jsonify({'status': 'failed', 'error': 'Tidak ada sisa kas yang diisi'}), 400

    mydb = connect_to_database()
    if not mydb:
        return jsonify({'status': 'failed', 'error': 'Database connection failed'}), 500

    mycursor = mydb.cursor(dictionary=True)
    results = []
    success_count = 0

    try:
        for item in filled_items:
            result = _persist_sisa_kas_item(mycursor, item, user_id, sts_isi_target='0')
            results.append(result)
            if result.get('status') == 'success':
                success_count += 1

        if success_count > 0:
            mydb.commit()
        else:
            mydb.rollback()
    except MySQLError as err:
        mydb.rollback()
        logging.error("Bulk save sisa kas failed: %s", err)
        return jsonify({'status': 'failed', 'error': str(err)}), 400
    finally:
        if mydb.is_connected():
            mydb.close()

    response = {
        'status': 'success' if success_count > 0 else 'failed',
        'saved_count': success_count,
        'total_count': len(filled_items),
        'results': results,
    }

    if success_count == 0:
        response['error'] = results[0].get('error') if results else 'Gagal menyimpan sisa kas'

    # #region agent log
    _debug_log(
        'api_sisa_kas_atm.py:save_bulk',
        'bulk save completed',
        {
            'success_count': success_count,
            'total_count': len(filled_items),
            'results': results,
            'sts_isi_target': '0',
        },
        'A',
    )
    # #endregion

    status_code = 200 if success_count > 0 else 400
    return jsonify(response), status_code


@api_sisa_kas_atm.route('/api/v1/com/sisa_kas_atm/approve_bulk', methods=['POST'])
def sisa_kas_atm_approve_bulk():
    payload = request.get_json(silent=True) or {}
    items = payload.get('items') or []
    user_id = _normalize_user_id(payload.get('user_id'))

    # #region agent log
    _debug_log(
        'api_sisa_kas_atm.py:approve_bulk',
        'bulk approve request received',
        {
            'item_count': len(items),
            'sample_item': items[0] if items else None,
        },
        'C',
    )
    # #endregion

    if not items:
        return jsonify({'status': 'failed', 'error': 'Tidak ada data yang dipilih'}), 400

    mydb = connect_to_database()
    if not mydb:
        return jsonify({'status': 'failed', 'error': 'Database connection failed'}), 500

    mycursor = mydb.cursor(dictionary=True)
    results = []
    success_count = 0

    try:
        for item in items:
            result = _approve_sisa_kas_item(mycursor, item, user_id)
            results.append(result)
            if result.get('status') == 'success':
                success_count += 1

        if success_count > 0:
            mydb.commit()
        else:
            mydb.rollback()
    except MySQLError as err:
        mydb.rollback()
        logging.error("Bulk approve sisa kas failed: %s", err)
        return jsonify({'status': 'failed', 'error': str(err)}), 400
    finally:
        if mydb.is_connected():
            mydb.close()

    response = {
        'status': 'success' if success_count > 0 else 'failed',
        'approved_count': success_count,
        'total_count': len(items),
        'results': results,
    }

    if success_count == 0:
        response['error'] = results[0].get('error') if results else 'Gagal approve sisa kas'

    # #region agent log
    _debug_log(
        'api_sisa_kas_atm.py:approve_bulk',
        'bulk approve completed',
        {
            'success_count': success_count,
            'total_count': len(items),
            'results': results,
            'sts_isi_target': '1',
        },
        'B',
    )
    # #endregion

    status_code = 200 if success_count > 0 else 400
    return jsonify(response), status_code


def _release_sisa_kas_item(mycursor, item):
    ref_order = (item.get('ref_order') or '').strip()
    mesin_id = (item.get('mesin_id') or '').strip()
    denom = item.get('denom')

    if not ref_order or not mesin_id:
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'ref_order dan mesin_id wajib diisi',
        }

    order_denom = _normalize_amount(denom) if denom is not None and str(denom).strip() != '' else None

    if order_denom is not None and order_denom > 0:
        denom_filter = order_denom
    else:
        mycursor.execute(
            """
            SELECT Denom FROM tbl_master_order_atm
            WHERE Ref_Order = %(ref_order)s AND Mesin_Id = %(mesin_id)s
            LIMIT 1
            """,
            {'ref_order': ref_order, 'mesin_id': mesin_id},
        )
        order_row = mycursor.fetchone()
        if not order_row:
            return {
                'status': 'failed',
                'ref_order': ref_order,
                'error': 'Order tidak ditemukan',
            }
        denom_filter = order_row.get('Denom') or 0

    mycursor.execute(
        """
        SELECT Referenc_Master, sts_isi
        FROM tbl_sisa_kas_atm_c
        WHERE Referenc_Master = %(ref_order)s
          AND CASHP_ID = %(mesin_id)s
          AND Denom_id = %(denom)s
        LIMIT 1
        """,
        {'ref_order': ref_order, 'mesin_id': mesin_id, 'denom': denom_filter},
    )
    existing = mycursor.fetchone()
    if not existing:
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'Data sisa kas belum diinput',
        }

    if str(existing.get('sts_isi') or '') != '1':
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': 'Hanya data dengan sts_isi = 1 yang bisa di-release',
        }

    try:
        mycursor.execute(
            """
            UPDATE tbl_sisa_kas_atm_c
            SET sts_isi = '0'
            WHERE Referenc_Master = %(ref_order)s
              AND CASHP_ID = %(mesin_id)s
              AND Denom_id = %(denom)s
              AND sts_isi = '1'
            """,
            {'ref_order': ref_order, 'mesin_id': mesin_id, 'denom': denom_filter},
        )
        if mycursor.rowcount == 0:
            return {
                'status': 'failed',
                'ref_order': ref_order,
                'error': 'Gagal release sisa kas',
            }
    except MySQLError as err:
        logging.error("Release sisa kas failed for %s: %s", ref_order, err)
        return {
            'status': 'failed',
            'ref_order': ref_order,
            'error': str(err),
        }

    return {
        'status': 'success',
        'ref_order': ref_order,
        'sts_isi': '0',
    }


@api_sisa_kas_atm.route('/api/v1/com/sisa_kas_atm/release_bulk', methods=['POST'])
def sisa_kas_atm_release_bulk():
    payload = request.get_json(silent=True) or {}
    items = payload.get('items') or []

    if not items:
        return jsonify({'status': 'failed', 'error': 'Tidak ada data yang dipilih'}), 400

    mydb = connect_to_database()
    if not mydb:
        return jsonify({'status': 'failed', 'error': 'Database connection failed'}), 500

    mycursor = mydb.cursor(dictionary=True)
    results = []
    success_count = 0

    try:
        for item in items:
            result = _release_sisa_kas_item(mycursor, item)
            results.append(result)
            if result.get('status') == 'success':
                success_count += 1

        if success_count > 0:
            mydb.commit()
        else:
            mydb.rollback()
    except MySQLError as err:
        mydb.rollback()
        logging.error("Bulk release sisa kas failed: %s", err)
        return jsonify({'status': 'failed', 'error': str(err)}), 400
    finally:
        if mydb.is_connected():
            mydb.close()

    response = {
        'status': 'success' if success_count > 0 else 'failed',
        'released_count': success_count,
        'total_count': len(items),
        'results': results,
    }

    if success_count == 0:
        response['error'] = results[0].get('error') if results else 'Gagal release sisa kas'

    status_code = 200 if success_count > 0 else 400
    return jsonify(response), status_code
