import json
import os
import uuid
from datetime import datetime, timedelta

from flask import Blueprint, request
from flask_jwt_extended import create_access_token, get_jwt_identity

from db_config import DB_CONFIG
import mysql.connector

from services.two_factor_service import (
    OTP_MAX_ATTEMPTS,
    OTP_REQUEST_COOLDOWN_SECONDS,
    generate_challenge_id,
    hash_otp,
    new_otp_payload,
    normalize_wa_number,
    sanitize_user_payload,
    utc_now,
)
from services.email_service import send_user_activation_email, send_verification_token_email
from services.whatsapp_service import send_verification_token_whatsapp
from services.user_activation_service import (
    build_activation_url,
    is_valid_email,
    validate_user_email,
    verify_activation_token,
)

auth_2fa_routes = Blueprint('auth_2fa_routes', __name__)

INVALID_EMAIL_MESSAGE = 'Email Tidak Valid, Silahkan Hubungi Admin'


def connect_to_database():
    try:
        return mysql.connector.connect(**DB_CONFIG)
    except mysql.connector.Error:
        return None


def _login_table_columns():
    mydb = connect_to_database()
    if not mydb:
        return set()
    cursor = mydb.cursor()
    cursor.execute('SHOW COLUMNS FROM login')
    cols = {str(row[0]).lower() for row in cursor.fetchall()}
    cursor.close()
    mydb.close()
    return cols


def _read_auth_payload():
    data = request.get_json(silent=True) or {}
    user_id = (request.form.get('user_id') or data.get('user_id') or data.get('username') or '').strip()
    password = (request.form.get('password') or data.get('password') or '').strip()
    channel = (request.form.get('channel') or data.get('channel') or '').strip().lower()
    token = (request.form.get('token') or data.get('token') or '').strip()
    challenge_id = (request.form.get('challenge_id') or data.get('challenge_id') or '').strip()
    return user_id, password, channel, token, challenge_id


def _otp_cooldown_remaining(mycursor, user_id, channel):
    mycursor.execute(
        """
        SELECT TIMESTAMPDIFF(SECOND, created_at, NOW()) AS elapsed
        FROM auth_2fa_challenges
        WHERE user_id = %s AND channel = %s AND status IN ('PENDING', 'SENT')
        ORDER BY created_at DESC LIMIT 1
        """,
        (user_id, channel),
    )
    row = mycursor.fetchone()
    if not row or row[0] is None:
        return 0
    elapsed = max(int(row[0]), 0)
    remaining = OTP_REQUEST_COOLDOWN_SECONDS - elapsed
    return remaining if remaining > 0 else 0


def _read_profile_payload():
    data = request.get_json(silent=True) or {}
    return {
        'current_password': (request.form.get('current_password') or data.get('current_password') or '').strip(),
        'new_password': (request.form.get('new_password') or data.get('new_password') or '').strip(),
        'confirm_password': (request.form.get('confirm_password') or data.get('confirm_password') or '').strip(),
        'new_email': (request.form.get('new_email') or data.get('new_email') or '').strip(),
    }


def _verify_login_password(mycursor, userid, password):
    mycursor.execute(
        "SELECT userid FROM login WHERE userid = %s AND xpassword = %s LIMIT 1",
        (userid, password),
    )
    return mycursor.fetchone() is not None


def _validate_new_password(password):
    if len(password) != 12:
        return 'Password harus 12 karakter'
    return None


def _log_2fa_event(mycursor, challenge_id, user_id, channel, event_type, message):
    mycursor.execute(
        """
        INSERT INTO auth_2fa_logs (challenge_id, user_id, channel, event_type, message, requested_ip)
        VALUES (%s, %s, %s, %s, %s, %s)
        """,
        (challenge_id, user_id, channel, event_type, message, request.remote_addr),
    )


def _read_login_auth_state(userid, password):
    cols = _login_table_columns()
    if not cols:
        return None
    email_sel = "IFNULL(email, '') AS email" if 'email' in cols else "'' AS email"
    verified_sel = (
        "IFNULL(email_verified, 'Y') AS email_verified"
        if 'email_verified' in cols
        else "'Y' AS email_verified"
    )
    mydb = connect_to_database()
    if not mydb:
        return None
    cursor = mydb.cursor(dictionary=True)
    cursor.execute(
        f"""
        SELECT userid, {email_sel}, {verified_sel}
        FROM login
        WHERE userid = %s AND xpassword = %s
        LIMIT 1
        """,
        (userid, password),
    )
    row = cursor.fetchone()
    cursor.close()
    mydb.close()
    if row:
        return row
    return False


def _user_email_valid(auth_state):
    email = str((auth_state or {}).get('email') or '').strip()
    return is_valid_email(email)


def _resolve_login_2fa_email_destination(auth_state):
    destination = str((auth_state or {}).get('email') or '').strip()
    if destination and '@' in destination:
        return destination
    return os.getenv('DEFAULT_2FA_EMAIL', '').strip()


def _smtp_configured():
    return bool(os.getenv('SMTP_USER', '').strip() and os.getenv('SMTP_PASSWORD', '').strip())


def _masked_email(value):
    raw = (value or '').strip()
    if '@' not in raw:
        return '***'
    username, domain = raw.split('@', 1)
    head = username[:1] if len(username) <= 2 else username[:2]
    return f"{head}***@{domain}"


def _build_unverified_login_response(user_id, email):
    if not str(email or '').strip() or '@' not in str(email or ''):
        return {
            'status': 'failed',
            'message': INVALID_EMAIL_MESSAGE,
        }
    return {
        'status': 'failed',
        'code': 'EMAIL_NOT_VERIFIED',
        'message': 'Email akun belum terverifikasi. Silakan verifikasi email terlebih dahulu.',
        'data': {
            'user_id': user_id,
            'email': email or '',
        },
    }


def _complete_mdr_login(user_id, password):
    query = """
        SELECT *
        FROM login
        WHERE userid = %s AND xpassword = %s
    """
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, (user_id, password))
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()

    if rc == 0:
        return {'status': 'failed', 'data': []}

    token = create_access_token(identity=user_id)
    session_token = str(uuid.uuid4())
    current_datetime = datetime.now().strftime('%Y-%m-%d %H:%M:%S')
    update_session = False

    for item in myresult:
        item['access_token'] = token
        item['session_token'] = session_token

        now_srv = datetime.now()
        ls = item.get('last_session')
        if ls is not None and str(ls).strip().lower() not in ('null', 'none', ''):
            s = str(ls).strip().replace('T', ' ').split('.', 1)[0]
            try:
                dt = datetime.strptime(s, '%Y-%m-%d %H:%M:%S')
            except ValueError:
                dt = None
                update_session = True

            if dt and dt + timedelta(minutes=30) < now_srv:
                item['last_session'] = None
                update_session = True
        else:
            update_session = True

    if update_session:
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        mycursor.execute(
            """
            UPDATE login
            SET session_token = %s, last_session = %s
            WHERE userid = %s
            """,
            (session_token, current_datetime, user_id),
        )
        mydb.commit()
        mydb.close()
        for item in myresult:
            item['last_session'] = None

    return {'status': 'success', 'data': myresult}


def _activation_result_html(title, message, success=True):
    color = '#15803d' if success else '#b91c1c'
    return f"""<!DOCTYPE html>
<html lang="id"><head><meta charset="utf-8"><title>{title}</title></head>
<body style="font-family:Arial,sans-serif;max-width:560px;margin:40px auto;padding:24px;">
<h2 style="color:{color};">{title}</h2>
<p>{message}</p>
<p style="color:#64748b;font-size:14px;">Anda dapat menutup halaman ini dan kembali ke halaman login JetsNet Terminal.</p>
</body></html>"""


@auth_2fa_routes.route('/api/v3/login/check-credentials', methods=['POST'], strict_slashes=False)
def api_v3_login_check_credentials():
    user_id, password, _, _, _ = _read_auth_payload()
    if not user_id or not password:
        return json.dumps({'status': 'failed', 'message': 'User ID dan password wajib diisi'})

    auth_state = _read_login_auth_state(user_id, password)
    if auth_state is None:
        return json.dumps({'status': 'failed', 'message': 'Database tidak tersedia'})
    if auth_state is False:
        return json.dumps({'status': 'failed', 'message': 'User ID atau password salah'})
    if not _user_email_valid(auth_state):
        return json.dumps({'status': 'failed', 'message': INVALID_EMAIL_MESSAGE})
    if str(auth_state.get('email_verified') or 'N').upper() != 'Y':
        return json.dumps(_build_unverified_login_response(user_id, auth_state.get('email', '')))

    available_channels = []
    if _smtp_configured() and _user_email_valid(auth_state):
        available_channels.append('email')
    if not available_channels:
        available_channels = ['email']

    return json.dumps({
        'status': 'success',
        'data': {
            'user_id': user_id,
            'available_channels': available_channels,
        },
    })


@auth_2fa_routes.route('/api/v3/login/request-token', methods=['POST'], strict_slashes=False)
def api_v3_login_request_token():
    user_id, password, channel, _, _ = _read_auth_payload()
    if not user_id or not password:
        return json.dumps({'status': 'failed', 'message': 'User ID dan password wajib diisi'})
    if channel not in ('email',):
        return json.dumps({'status': 'failed', 'message': 'Channel OTP hanya tersedia via email'})

    auth_state = _read_login_auth_state(user_id, password)
    if auth_state is None:
        return json.dumps({'status': 'failed', 'message': 'Database tidak tersedia'})
    if auth_state is False:
        return json.dumps({'status': 'failed', 'message': 'User ID atau password salah'})
    if channel == 'email' and not _user_email_valid(auth_state):
        return json.dumps({'status': 'failed', 'message': INVALID_EMAIL_MESSAGE})
    if str(auth_state.get('email_verified') or 'N').upper() != 'Y':
        return json.dumps(_build_unverified_login_response(user_id, auth_state.get('email', '')))

    mydb = connect_to_database()
    if not mydb:
        return json.dumps({'status': 'failed', 'message': 'Database tidak tersedia'})
    mycursor = mydb.cursor()

    cooldown_remaining = _otp_cooldown_remaining(mycursor, user_id, channel)
    if cooldown_remaining > 0:
        mycursor.close()
        mydb.close()
        return json.dumps({
            'status': 'failed',
            'code': 'OTP_COOLDOWN',
            'message': f'Permintaan OTP terlalu cepat. Coba lagi dalam {cooldown_remaining} detik.',
            'data': {'retry_after_seconds': cooldown_remaining},
        })

    mycursor.execute(
        """
        UPDATE auth_2fa_challenges
        SET status = 'EXPIRED'
        WHERE user_id = %s AND channel = %s AND status IN ('PENDING', 'SENT')
        """,
        (user_id, channel),
    )

    destination = ''
    if channel == 'whatsapp':
        destination = normalize_wa_number(os.getenv('DEFAULT_2FA_WHATSAPP', ''))
        if not destination:
            mycursor.close()
            mydb.close()
            return json.dumps({'status': 'failed', 'message': 'Nomor WhatsApp tujuan belum dikonfigurasi'})
    else:
        destination = str(auth_state.get('email') or '').strip()

    otp_payload = new_otp_payload()
    challenge_id = generate_challenge_id()
    mycursor.execute(
        """
        INSERT INTO auth_2fa_challenges
        (challenge_id, user_id, channel, destination, otp_hash, otp_salt, expires_at, max_attempts, attempts_used, status, requested_ip, requested_ua)
        VALUES (%s, %s, %s, %s, %s, %s, %s, %s, 0, 'PENDING', %s, %s)
        """,
        (
            challenge_id,
            user_id,
            channel,
            destination,
            otp_payload['otp_hash'],
            otp_payload['salt'],
            otp_payload['expires_at'].strftime('%Y-%m-%d %H:%M:%S'),
            OTP_MAX_ATTEMPTS,
            request.remote_addr,
            request.user_agent.string[:255],
        ),
    )
    _log_2fa_event(mycursor, challenge_id, user_id, channel, 'REQUESTED', 'OTP request created')
    mydb.commit()

    if channel == 'whatsapp':
        sent, error_message = send_verification_token_whatsapp(destination, otp_payload['otp'], user_id)
    else:
        sent, error_message = send_verification_token_email(destination, otp_payload['otp'], user_id)

    if sent:
        mycursor.execute(
            "UPDATE auth_2fa_challenges SET status = 'SENT' WHERE challenge_id = %s",
            (challenge_id,),
        )
        _log_2fa_event(mycursor, challenge_id, user_id, channel, 'SENT', 'OTP successfully sent')
        mydb.commit()
        mycursor.close()
        mydb.close()
        masked_destination = destination if channel == 'whatsapp' else _masked_email(destination)
        return json.dumps({
            'status': 'success',
            'message': 'Kode verifikasi berhasil dikirim',
            'data': {
                'challenge_id': challenge_id,
                'channel': channel,
                'expires_in_seconds': int((otp_payload['expires_at'] - utc_now()).total_seconds()),
                'destination': masked_destination,
            },
        })

    mycursor.execute(
        "UPDATE auth_2fa_challenges SET status = 'SEND_FAILED' WHERE challenge_id = %s",
        (challenge_id,),
    )
    _log_2fa_event(
        mycursor,
        challenge_id,
        user_id,
        channel,
        'SEND_FAILED',
        (error_message or 'Provider channel gagal')[:255],
    )
    mydb.commit()
    mycursor.close()
    mydb.close()
    return json.dumps({'status': 'failed', 'message': error_message or 'Gagal mengirim OTP, cek konfigurasi channel'})


@auth_2fa_routes.route('/api/v3/login/verify', methods=['POST'], strict_slashes=False)
def api_v3_login_verify():
    user_id, password, channel, token, challenge_id = _read_auth_payload()
    if not user_id or not password or not token:
        return json.dumps({'status': 'failed', 'message': 'User ID, password, dan token wajib diisi'})
    if channel not in ('email',):
        return json.dumps({'status': 'failed', 'message': 'Channel OTP hanya tersedia via email'})

    auth_state = _read_login_auth_state(user_id, password)
    if auth_state is None:
        return json.dumps({'status': 'failed', 'message': 'Database tidak tersedia'})
    if auth_state is False:
        return json.dumps({'status': 'failed', 'message': 'User ID atau password salah'})
    if str(auth_state.get('email_verified') or 'N').upper() != 'Y':
        return json.dumps(_build_unverified_login_response(user_id, auth_state.get('email', '')))

    mydb = connect_to_database()
    if not mydb:
        return json.dumps({'status': 'failed', 'message': 'Database tidak tersedia'})
    mycursor = mydb.cursor(dictionary=True)

    query = """
        SELECT challenge_id, otp_hash, otp_salt, expires_at, max_attempts, attempts_used, status
        FROM auth_2fa_challenges
        WHERE user_id = %s AND channel = %s AND status IN ('PENDING', 'SENT')
    """
    params = [user_id, channel]
    if challenge_id:
        query += ' AND challenge_id = %s'
        params.append(challenge_id)
    query += ' ORDER BY created_at DESC LIMIT 1'
    mycursor.execute(query, tuple(params))
    challenge = mycursor.fetchone()
    if not challenge:
        mycursor.close()
        mydb.close()
        return json.dumps({'status': 'failed', 'message': 'Challenge OTP tidak ditemukan'})

    expires_at = challenge['expires_at']
    if utc_now() > expires_at:
        mycursor.execute(
            "UPDATE auth_2fa_challenges SET status = 'EXPIRED' WHERE challenge_id = %s",
            (challenge['challenge_id'],),
        )
        _log_2fa_event(mycursor, challenge['challenge_id'], user_id, channel, 'EXPIRED', 'OTP expired')
        mydb.commit()
        mycursor.close()
        mydb.close()
        return json.dumps({'status': 'failed', 'message': 'OTP sudah kadaluarsa'})

    if challenge['attempts_used'] >= challenge['max_attempts']:
        mycursor.execute(
            "UPDATE auth_2fa_challenges SET status = 'FAILED' WHERE challenge_id = %s",
            (challenge['challenge_id'],),
        )
        mydb.commit()
        mycursor.close()
        mydb.close()
        return json.dumps({'status': 'failed', 'message': 'Jumlah percobaan OTP habis'})

    otp_hash = hash_otp(token, challenge['otp_salt'])
    if otp_hash != challenge['otp_hash']:
        attempts_used = challenge['attempts_used'] + 1
        new_status = 'FAILED' if attempts_used >= challenge['max_attempts'] else challenge['status']
        mycursor.execute(
            'UPDATE auth_2fa_challenges SET attempts_used = %s, status = %s WHERE challenge_id = %s',
            (attempts_used, new_status, challenge['challenge_id']),
        )
        _log_2fa_event(mycursor, challenge['challenge_id'], user_id, channel, 'VERIFY_FAILED', 'OTP mismatch')
        mydb.commit()
        mycursor.close()
        mydb.close()
        return json.dumps({'status': 'failed', 'message': 'Kode OTP tidak valid'})

    mycursor.execute(
        "UPDATE auth_2fa_challenges SET status = 'VERIFIED', verified_at = NOW() WHERE challenge_id = %s",
        (challenge['challenge_id'],),
    )
    _log_2fa_event(mycursor, challenge['challenge_id'], user_id, channel, 'VERIFY_SUCCESS', 'OTP verified')
    mydb.commit()
    mycursor.close()
    mydb.close()

    login_result = _complete_mdr_login(user_id, password)
    if login_result['status'] != 'success':
        return json.dumps({'status': 'failed', 'message': 'Login gagal setelah verifikasi OTP'})

    return json.dumps({
        'status': 'success',
        'message': 'Login 2FA berhasil',
        'data': login_result['data'],
    }, default=str)


@auth_2fa_routes.route('/api/v3/login/resend-activation', methods=['POST'], strict_slashes=False)
def api_v3_login_resend_activation():
    user_id, password, _, _, _ = _read_auth_payload()
    if not user_id or not password:
        return json.dumps({'status': 'failed', 'message': 'User ID dan password wajib diisi'})

    auth_state = _read_login_auth_state(user_id, password)
    if auth_state is None:
        return json.dumps({'status': 'failed', 'message': 'Database tidak tersedia'})
    if auth_state is False:
        return json.dumps({'status': 'failed', 'message': 'User ID atau password salah'})

    email = str(auth_state.get('email') or '').strip()
    email_verified = str(auth_state.get('email_verified') or 'N').strip().upper()
    if email_verified == 'Y':
        return json.dumps({'status': 'failed', 'message': 'Email akun ini sudah terverifikasi'})
    if not _user_email_valid(auth_state):
        return json.dumps({'status': 'failed', 'message': INVALID_EMAIL_MESSAGE})

    activation_url = build_activation_url(user_id, email, request.url_root)
    sent, email_error = send_user_activation_email(email, user_id, activation_url)
    if not sent:
        return json.dumps({'status': 'failed', 'message': email_error or 'Gagal mengirim link aktivasi'})

    return json.dumps({'status': 'success', 'message': 'Link aktivasi berhasil dikirim ke email Anda'})


@auth_2fa_routes.route('/api/v3/user/profile', methods=['GET'], strict_slashes=False)
def api_v3_user_profile():
    userid = get_jwt_identity()
    if not userid:
        return json.dumps({'status': 'failed', 'message': 'Unauthorized'})

    mydb = connect_to_database()
    if not mydb:
        return json.dumps({'status': 'failed', 'message': 'Database tidak tersedia'})

    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(
        """
        SELECT userid, nama, IFNULL(email, '') AS email, IFNULL(email_verified, 'N') AS email_verified
        FROM login
        WHERE userid = %s
        LIMIT 1
        """,
        (userid,),
    )
    row = mycursor.fetchone()
    mycursor.close()
    mydb.close()

    if not row:
        return json.dumps({'status': 'failed', 'message': 'User tidak ditemukan'})

    return json.dumps({
        'status': 'success',
        'data': sanitize_user_payload(row),
    }, default=str)


@auth_2fa_routes.route('/api/v3/user/change-password', methods=['POST'], strict_slashes=False)
def api_v3_user_change_password():
    userid = get_jwt_identity()
    if not userid:
        return json.dumps({'status': 'failed', 'message': 'Unauthorized'})

    payload = _read_profile_payload()
    current_password = payload['current_password']
    new_password = payload['new_password']
    confirm_password = payload['confirm_password']

    if not current_password or not new_password or not confirm_password:
        return json.dumps({'status': 'failed', 'message': 'Semua field password wajib diisi'})
    if new_password != confirm_password:
        return json.dumps({'status': 'failed', 'message': 'Konfirmasi password tidak cocok'})
    pwd_err = _validate_new_password(new_password)
    if pwd_err:
        return json.dumps({'status': 'failed', 'message': pwd_err})
    if current_password == new_password:
        return json.dumps({'status': 'failed', 'message': 'Password baru harus berbeda dari password lama'})

    mydb = connect_to_database()
    if not mydb:
        return json.dumps({'status': 'failed', 'message': 'Database tidak tersedia'})

    mycursor = mydb.cursor()
    if not _verify_login_password(mycursor, userid, current_password):
        mycursor.close()
        mydb.close()
        return json.dumps({'status': 'failed', 'message': 'Password lama tidak valid'})

    mycursor.execute(
        "UPDATE login SET xpassword = %s WHERE userid = %s",
        (new_password, userid),
    )
    mydb.commit()
    mycursor.close()
    mydb.close()

    return json.dumps({'status': 'success', 'message': 'Password berhasil diubah'})


@auth_2fa_routes.route('/api/v3/user/change-email', methods=['POST'], strict_slashes=False)
def api_v3_user_change_email():
    userid = get_jwt_identity()
    if not userid:
        return json.dumps({'status': 'failed', 'message': 'Unauthorized'})

    payload = _read_profile_payload()
    current_password = payload['current_password']
    new_email = payload['new_email'].strip()

    if not current_password or not new_email:
        return json.dumps({'status': 'failed', 'message': 'Password dan email baru wajib diisi'})

    email_err = validate_user_email(new_email)
    if email_err:
        return json.dumps({'status': 'failed', 'message': email_err})

    mydb = connect_to_database()
    if not mydb:
        return json.dumps({'status': 'failed', 'message': 'Database tidak tersedia'})

    mycursor = mydb.cursor(dictionary=True)
    if not _verify_login_password(mycursor, userid, current_password):
        mycursor.close()
        mydb.close()
        return json.dumps({'status': 'failed', 'message': 'Password tidak valid'})

    mycursor.execute(
        """
        SELECT userid, IFNULL(email, '') AS email
        FROM login
        WHERE LOWER(email) = LOWER(%s) AND userid <> %s
        LIMIT 1
        """,
        (new_email, userid),
    )
    duplicate = mycursor.fetchone()
    if duplicate:
        mycursor.close()
        mydb.close()
        return json.dumps({'status': 'failed', 'message': 'Email sudah digunakan oleh user lain'})

    mycursor.execute(
        """
        UPDATE login
        SET email = %s, email_verified = 'N', email_verified_at = NULL
        WHERE userid = %s
        """,
        (new_email, userid),
    )
    mydb.commit()
    mycursor.close()
    mydb.close()

    activation_url = build_activation_url(userid, new_email, request.url_root)
    sent, email_error = send_user_activation_email(new_email, userid, activation_url)
    if not sent:
        return json.dumps({
            'status': 'success',
            'message': 'Email diperbarui, namun gagal mengirim link verifikasi. Hubungi admin.',
            'data': {'email_verified': 'N', 'activation_sent': False},
        })

    return json.dumps({
        'status': 'success',
        'message': 'Email berhasil diperbarui. Silakan cek inbox untuk verifikasi email baru.',
        'data': {'email_verified': 'N', 'activation_sent': True},
    })


@auth_2fa_routes.route('/api/v1/user/activate-email', methods=['GET'], strict_slashes=False)
def api_v1_user_activate_email():
    token = (request.args.get('token') or '').strip()
    payload, err = verify_activation_token(token)
    if err:
        return _activation_result_html('Aktivasi Gagal', err, success=False), 400

    userid = payload['userid']
    email = payload['email']

    mydb = connect_to_database()
    if not mydb:
        return _activation_result_html('Aktivasi Gagal', 'Database tidak tersedia', success=False), 500

    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(
        """
        SELECT userid, IFNULL(email, '') AS email, IFNULL(email_verified, 'N') AS email_verified
        FROM login
        WHERE userid = %s
        LIMIT 1
        """,
        (userid,),
    )
    row = mycursor.fetchone()
    if not row:
        mycursor.close()
        mydb.close()
        return _activation_result_html('Aktivasi Gagal', 'User tidak ditemukan', success=False), 404

    if str(row.get('email_verified') or 'N').upper() == 'Y':
        mycursor.close()
        mydb.close()
        return _activation_result_html(
            'Email Sudah Terverifikasi',
            f'Akun <strong>{userid}</strong> sudah terverifikasi sebelumnya.',
            success=True,
        )

    db_email = str(row.get('email') or '').strip()
    if db_email.lower() != email.lower():
        mycursor.close()
        mydb.close()
        return _activation_result_html(
            'Aktivasi Gagal',
            'Email pada token tidak sesuai dengan data user.',
            success=False,
        ), 400

    mycursor.execute(
        """
        UPDATE login
        SET email_verified = 'Y', email_verified_at = NOW()
        WHERE userid = %s
        """,
        (userid,),
    )
    mydb.commit()
    mycursor.close()
    mydb.close()

    return _activation_result_html(
        'Aktivasi Berhasil',
        f'Email untuk akun <strong>{userid}</strong> berhasil diverifikasi. Silakan login ke JetsNet Terminal.',
        success=True,
    )
