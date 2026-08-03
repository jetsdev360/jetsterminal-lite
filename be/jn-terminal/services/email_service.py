import os
import smtplib
import time
from email.mime.multipart import MIMEMultipart
from email.mime.text import MIMEText


def _send_smtp_message(message, to_email):
    smtp_server = os.getenv("SMTP_SERVER", "smtp.outlook.com")
    smtp_port = int(os.getenv("SMTP_PORT", "587"))
    smtp_user = os.getenv("SMTP_USER", "")
    smtp_password = os.getenv("SMTP_PASSWORD", "")

    if not smtp_user or not smtp_password:
        return False, "SMTP_USER/SMTP_PASSWORD belum dikonfigurasi"

    last_error = None
    for attempt in range(3):
        try:
            with smtplib.SMTP(smtp_server, smtp_port, timeout=20) as client:
                client.starttls()
                client.login(smtp_user, smtp_password)
                client.sendmail(smtp_user, to_email, message.as_string())
            return True, None
        except OSError as exc:
            last_error = str(exc)
            if attempt < 2 and "name resolution" in last_error.lower():
                time.sleep(1.5 * (attempt + 1))
                continue
            return False, last_error
        except Exception as exc:
            return False, str(exc)
    return False, last_error or "Gagal mengirim email"


def send_verification_token_email(to_email, token, user_id):
    sender_name = os.getenv("SMTP_SENDER_NAME", "JetsNet Terminal")
    smtp_user = os.getenv("SMTP_USER", "")

    subject = "Kode Verifikasi Login - JetsNet"
    plain = (
        f"Halo,\n\nKode verifikasi login Anda (User ID: {user_id}) adalah:\n\n"
        f"{token}\n\nKode ini berlaku 5 menit. Jangan bagikan kode ini.\n\n"
        "JetsNet Terminal"
    )
    html = (
        "<p>Halo,</p>"
        f"<p>Kode verifikasi login Anda (User ID: <strong>{user_id}</strong>) adalah:</p>"
        f"<p style='font-size:20px;letter-spacing:4px;'><strong>{token}</strong></p>"
        "<p>Kode ini berlaku 5 menit. Jangan bagikan kode ini.</p>"
        "<p>JetsNet Terminal</p>"
    )

    message = MIMEMultipart("alternative")
    message["Subject"] = subject
    message["From"] = f"{sender_name} <{smtp_user}>"
    message["To"] = to_email
    message.attach(MIMEText(plain, "plain", "utf-8"))
    message.attach(MIMEText(html, "html", "utf-8"))

    return _send_smtp_message(message, to_email)


def send_user_activation_email(to_email, user_id, activation_url):
    sender_name = os.getenv("SMTP_SENDER_NAME", "JetsNet Terminal")
    smtp_user = os.getenv("SMTP_USER", "")

    subject = "Aktivasi Akun User - JetsNet"
    plain = (
        f"Halo,\n\nAkun JetsNet Anda (User ID: {user_id}) telah dibuat.\n"
        f"Silakan aktivasi email dengan membuka tautan berikut:\n\n{activation_url}\n\n"
        "Tautan aktivasi ini berlaku selama 24 jam.\n\n"
        "JetsNet Terminal"
    )
    html = (
        "<p>Halo,</p>"
        f"<p>Akun JetsNet Anda (User ID: <strong>{user_id}</strong>) telah dibuat.</p>"
        "<p>Silakan klik tombol berikut untuk aktivasi email akun Anda:</p>"
        f"<p><a href='{activation_url}' "
        "style='display:inline-block;padding:10px 16px;background:#2563eb;color:#fff;text-decoration:none;border-radius:6px;'>"
        "Aktivasi Email</a></p>"
        f"<p>Atau buka tautan ini secara manual:<br><a href='{activation_url}'>{activation_url}</a></p>"
        "<p>Tautan aktivasi ini berlaku selama 24 jam.</p>"
        "<p>JetsNet Terminal</p>"
    )

    message = MIMEMultipart("alternative")
    message["Subject"] = subject
    message["From"] = f"{sender_name} <{smtp_user}>"
    message["To"] = to_email
    message.attach(MIMEText(plain, "plain", "utf-8"))
    message.attach(MIMEText(html, "html", "utf-8"))

    return _send_smtp_message(message, to_email)
