#!/usr/bin/env python3
"""Truncate tbl_master_order_atm using DB_CONFIG from db_config.py."""

import sys
from pathlib import Path

sys.path.insert(0, str(Path(__file__).resolve().parents[1]))

import mysql.connector

from db_config import DB_CONFIG

TABLE = "tbl_master_order_atm"


def main() -> None:
    confirm = input(
        f"PERINGATAN: Semua data di {TABLE} akan dihapus. Ketik 'yes' untuk lanjut: "
    ).strip()
    if confirm.lower() != "yes":
        print("Dibatalkan.")
        return

    conn = mysql.connector.connect(**DB_CONFIG)
    cursor = conn.cursor()

    try:
        cursor.execute(f"SELECT COUNT(*) FROM {TABLE}")
        before = cursor.fetchone()[0]
        print(f"Baris sebelum truncate: {before}")

        cursor.execute("SET FOREIGN_KEY_CHECKS = 0")
        cursor.execute(f"TRUNCATE TABLE {TABLE}")
        cursor.execute("SET FOREIGN_KEY_CHECKS = 1")
        conn.commit()

        cursor.execute(f"SELECT COUNT(*) FROM {TABLE}")
        after = cursor.fetchone()[0]
        print(f"Baris setelah truncate: {after}")
        print("Selesai.")
    finally:
        cursor.close()
        conn.close()


if __name__ == "__main__":
    main()
