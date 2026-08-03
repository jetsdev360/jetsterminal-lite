import os
import requests

TIMEOUT_SECONDS = int(os.getenv("WHATSAPP_TIMEOUT_SECONDS", "30"))
WHATSAPP_SERVICE_URL = os.getenv("WHATSAPP_SERVICE_URL", "").rstrip("/")


def _post_json(path, payload):
    if not WHATSAPP_SERVICE_URL:
        return False, "WHATSAPP_SERVICE_URL belum dikonfigurasi"
    try:
        response = requests.post(
            f"{WHATSAPP_SERVICE_URL}{path}",
            json=payload,
            timeout=TIMEOUT_SECONDS,
        )
        response.raise_for_status()
        body = response.json()
        if body.get("success") is True or body.get("status") in ("success", "ok"):
            return True, None
        return False, body.get("message", "Pengiriman WhatsApp gagal")
    except Exception as exc:
        return False, str(exc)


def send_verification_token_whatsapp(whatsapp_number, token, user_id):
    message = (
        f"Kode verifikasi login JetsNet untuk user {user_id}: {token}. "
        "Kode berlaku 5 menit."
    )

    ok, err = _post_json(
        "/api/send-otp",
        {"whatsapp_number": whatsapp_number, "otp_code": token},
    )
    if ok:
        return True, None

    ok2, err2 = _post_json(
        "/api/send",
        {"phone_number": whatsapp_number, "message": message},
    )
    if ok2:
        return True, None
    return False, err2 or err
