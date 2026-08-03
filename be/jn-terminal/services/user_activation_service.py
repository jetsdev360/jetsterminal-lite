import base64
import hmac
import hashlib
import os
import re
import time

EMAIL_ACTIVATION_TTL_SECONDS = 24 * 60 * 60
EMAIL_REGEX = re.compile(r'^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$')


def validate_user_email(email):
    em = (email or '').strip()
    if not em:
        return 'Mohon isi Email!'
    if not EMAIL_REGEX.fullmatch(em):
        return 'Format email tidak valid'
    return None


def is_valid_email(email):
    return validate_user_email(email) is None


def activation_secret():
    return (
        os.getenv('USER_ACTIVATION_SECRET')
        or os.getenv('JWT_SECRET_KEY')
        or os.getenv('SECRET_KEY')
        or 'jetsnet-terminal-user-activation-secret'
    )


def public_api_base_url(fallback_request_root=None):
    url = (
        os.getenv('PUBLIC_API_URL')
        or os.getenv('JETSNET_PUBLIC_API_URL')
        or os.getenv('JETSNET_API_URL')
    )
    if url:
        return url.rstrip('/')
    if fallback_request_root:
        root = str(fallback_request_root).rstrip('/')
        # Jangan pakai localhost/127.0.0.1 untuk link email ke user eksternal
        if '127.0.0.1' not in root and 'localhost' not in root.lower():
            return root
    # Last resort: still prefer configured public host if present in common env aliases
    return 'http://43.134.14.211:9001'


def build_activation_url(userid, email, fallback_request_root=None):
    token = build_activation_token(userid, email)
    base = public_api_base_url(fallback_request_root)
    return f"{base}/api/v1/user/activate-email?token={token}"


def _b64url_encode(raw_bytes):
    return base64.urlsafe_b64encode(raw_bytes).decode('utf-8').rstrip('=')


def _b64url_decode(raw_text):
    padded = raw_text + ('=' * (-len(raw_text) % 4))
    return base64.urlsafe_b64decode(padded.encode('utf-8'))


def build_activation_token(userid, email):
    expires_at = int(time.time()) + EMAIL_ACTIVATION_TTL_SECONDS
    payload = f"{userid}|{email}|{expires_at}"
    signature = hmac.new(
        activation_secret().encode('utf-8'),
        payload.encode('utf-8'),
        hashlib.sha256,
    ).hexdigest()
    return _b64url_encode(f"{payload}|{signature}".encode('utf-8'))


def verify_activation_token(token):
    if not token:
        return None, 'Token aktivasi tidak ditemukan'
    try:
        raw = _b64url_decode(token).decode('utf-8')
        parts = raw.split('|')
        if len(parts) != 4:
            return None, 'Token aktivasi tidak valid'
        userid, email, expires_at_str, signature = parts
        payload = f"{userid}|{email}|{expires_at_str}"
        expected_sig = hmac.new(
            activation_secret().encode('utf-8'),
            payload.encode('utf-8'),
            hashlib.sha256,
        ).hexdigest()
        if not hmac.compare_digest(signature, expected_sig):
            return None, 'Token aktivasi tidak valid'
        if int(expires_at_str) < int(time.time()):
            return None, 'Link aktivasi sudah kadaluarsa'
        return {'userid': userid, 'email': email}, None
    except Exception:
        return None, 'Token aktivasi tidak valid'
