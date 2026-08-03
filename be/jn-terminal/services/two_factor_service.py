import hashlib
import os
import random
import secrets
import string
import uuid
from datetime import datetime, timedelta


OTP_LENGTH = int(os.getenv("OTP_LENGTH", "6"))
OTP_TTL_MINUTES = int(os.getenv("OTP_TTL_MINUTES", "5"))
OTP_MAX_ATTEMPTS = int(os.getenv("OTP_MAX_ATTEMPTS", "5"))
OTP_REQUEST_COOLDOWN_SECONDS = int(os.getenv("OTP_REQUEST_COOLDOWN_SECONDS", "30"))


def utc_now():
    # MySQL CURRENT_TIMESTAMP and PHP use server local time (Asia/Bangkok).
    return datetime.now()


def normalize_wa_number(number):
    if not number:
        return ""
    cleaned = (
        str(number)
        .replace("+", "")
        .replace("-", "")
        .replace(" ", "")
        .replace("(", "")
        .replace(")", "")
        .strip()
    )
    if not cleaned:
        return ""
    if cleaned.startswith("0"):
        return "62" + cleaned[1:]
    if cleaned.startswith("62"):
        return cleaned
    return "62" + cleaned


def generate_otp():
    return "".join(random.choices(string.digits, k=OTP_LENGTH))


def generate_challenge_id():
    return str(uuid.uuid4())


def hash_otp(otp_plain, salt):
    payload = f"{otp_plain}.{salt}".encode("utf-8")
    return hashlib.sha256(payload).hexdigest()


def new_otp_payload():
    otp = generate_otp()
    salt = secrets.token_hex(16)
    otp_hash = hash_otp(otp, salt)
    expires_at = utc_now() + timedelta(minutes=OTP_TTL_MINUTES)
    return {
        "otp": otp,
        "salt": salt,
        "otp_hash": otp_hash,
        "expires_at": expires_at,
    }


def sanitize_user_payload(row):
    data = dict(row)
    data.pop("xpassword", None)
    return data
