#!/usr/bin/env python3
"""
Script untuk test sinkronisasi data joc_recomtot dari PostgreSQL ke MySQL
Mengambil 5 baris data dari gen_date terakhir di PostgreSQL dan memindahkannya ke MySQL
Usage: python test_sync_jets.py
"""

from db_config import DB_CONFIG, DB_CONFIG_DWH
import mysql.connector
import psycopg2
from datetime import datetime

def test_sync_jets():
    """Test sinkronisasi data joc_recomtot dari PostgreSQL ke MySQL"""
    print("=" * 60)
    print("TEST SINKRONISASI DATA JOC_RECOMTOT")
    print("=" * 60)
    print("PostgreSQL -> MySQL")
    print("-" * 60)
    
    pg_conn = None
    my_conn = None
    
    try:
        # Koneksi ke PostgreSQL
        print("1. Koneksi ke PostgreSQL...")
        pg_conn = psycopg2.connect(**DB_CONFIG_DWH)
        pg_cur = pg_conn.cursor()
        pg_cur.execute("SET search_path TO dwh_jets")
        print("✓ Koneksi PostgreSQL berhasil!")
        
        # Koneksi ke MySQL
        print("2. Koneksi ke MySQL...")
        my_conn = mysql.connector.connect(**DB_CONFIG)
        my_cur = my_conn.cursor()
        print("✓ Koneksi MySQL berhasil!")
        
        # Buat rentang waktu untuk 1 hari terakhir
        print("\n3. Menghitung periode 1 hari terakhir...")
        from datetime import timedelta
        
        # Hitung tanggal kemarin (1 hari sebelum hari ini)
        today = datetime.now().date()
        yesterday = today - timedelta(days=1)  # 1 hari terakhir (kemarin)
        
        start_datetime = datetime.combine(yesterday, datetime.min.time())  # 00:00:00
        end_datetime = datetime.combine(yesterday, datetime.max.time())    # 23:59:59
        
        print(f"✓ Hari ini: {today}")
        print(f"✓ Sinkronisasi data dari: {yesterday}")
        print(f"✓ Periode sinkronisasi: {start_datetime} sampai {end_datetime}")
        print(f"✓ Rentang: {yesterday} (1 hari terakhir)")
        
        # Ambil data dari 1 hari terakhir dari PostgreSQL
        print("\n4. Mengambil data dari 1 hari terakhir dari PostgreSQL...")
        pg_cur.execute("""
            SELECT 
                actn_id, cashp_id, cptyp_id, crncy_id,
                due_date, gen_date, rec_date, referenc,
                sched_id, total_amount, referenc_master
            FROM joc_recomtot
            WHERE gen_date >= %s AND gen_date <= %s
            ORDER BY gen_date DESC, due_date DESC
            LIMIT 10000
        """, (start_datetime, end_datetime))
        
        rows = pg_cur.fetchall()
        print(f"✓ Data ditemukan: {len(rows)} baris")
        
        if not rows:
            print("⚠ Tidak ada data untuk disinkronkan")
            return False
        
        # Tampilkan data yang akan disinkronkan
        print("\n5. Data yang akan disinkronkan:")
        for i, row in enumerate(rows, 1):
            print(f"  {i}. {row}")
        
        # Cek apakah tabel joc_recomtot ada di MySQL
        print("\n6. Mengecek tabel joc_recomtot di MySQL...")
        my_cur.execute("SHOW TABLES LIKE 'joc_recomtot'")
        table_exists = my_cur.fetchone()
        
        if not table_exists:
            print("⚠ Tabel joc_recomtot tidak ditemukan di MySQL")
            print("✓ Membuat tabel joc_recomtot sesuai struktur MariaDB...")
            my_cur.execute("""
                CREATE TABLE joc_recomtot (
                    actn_id INT(11) NULL,
                    cashp_id VARCHAR(50) NULL,
                    cptyp_id VARCHAR(50) NULL,
                    crncy_id VARCHAR(50) NULL,
                    due_date VARCHAR(50) NULL,
                    gen_date VARCHAR(50) NULL,
                    rec_date VARCHAR(50) NULL,
                    referenc VARCHAR(50) NULL,
                    sched_id INT(11) NULL,
                    total_amount DOUBLE NULL,
                    referenc_master VARCHAR(50) NULL
                )
            """)
            print("✓ Tabel joc_recomtot berhasil dibuat!")
        else:
            print("✓ Tabel joc_recomtot sudah ada")
        
        # Konversi data dari PostgreSQL ke format MySQL
        print("\n7. Mengkonversi data untuk MySQL...")
        converted_rows = []
        for row in rows:
            # Konversi data sesuai struktur MariaDB
            converted_row = (
                int(row[0]) if row[0] else None,  # actn_id: int
                row[1],  # cashp_id: varchar
                row[2],  # cptyp_id: varchar
                row[3],  # crncy_id: varchar
                row[4].strftime('%Y-%m-%d') if row[4] else None,  # due_date: varchar
                row[5].strftime('%Y-%m-%d') if row[5] else None,  # gen_date: varchar
                row[6].strftime('%Y-%m-%d') if row[6] else None,  # rec_date: varchar
                row[7],  # referenc: varchar
                int(row[8]) if row[8] else None,  # sched_id: int
                float(row[9]) if row[9] else None,  # total_amount: double
                row[10]   # referenc_master: varchar
            )
            converted_rows.append(converted_row)
        
        print(f"✓ Data dikonversi: {len(converted_rows)} baris")
        
        # Sinkronisasi data ke MySQL
        print("\n8. Memindahkan data ke MySQL...")
        success_count = 0
        error_count = 0
        total_rows = len(converted_rows)
        
        print(f"📊 Total data yang akan diproses: {total_rows:,} baris")
        print("=" * 60)
        
        for i, row in enumerate(converted_rows, 1):
            try:
                my_cur.execute("""
                    REPLACE INTO joc_recomtot (
                        actn_id, cashp_id, cptyp_id, crncy_id,
                        due_date, gen_date, rec_date, referenc,
                        sched_id, total_amount, referenc_master
                    ) VALUES (%s,%s,%s,%s,%s,%s,%s,%s,%s,%s,%s)
                """, row)
                success_count += 1
                
                # Progress indicator setiap 100 data atau data terakhir
                if i % 100 == 0 or i == total_rows:
                    progress = (i / total_rows) * 100
                    print(f"📈 Progress: {progress:.1f}% ({i:,}/{total_rows:,}) - Berhasil: {success_count:,}, Error: {error_count:,}")
                elif i % 10 == 0:
                    print(f"  ✓ Baris {i:,}: Berhasil")
                    
            except Exception as e:
                error_count += 1
                print(f"  ✗ Baris {i:,}: Error - {e}")
        
        print("=" * 60)
        print(f"✅ Sinkronisasi selesai!")
        print(f"📊 Hasil: {success_count:,} berhasil, {error_count:,} error dari {total_rows:,} total")
        
        # Commit perubahan
        my_conn.commit()
        
        # Verifikasi data di MySQL
        print(f"\n9. Verifikasi data di MySQL...")
        my_cur.execute("SELECT COUNT(*) FROM joc_recomtot")
        total_mysql = my_cur.fetchone()[0]
        print(f"✓ Total data di MySQL: {total_mysql} baris")
        
        # Tampilkan data terbaru di MySQL
        my_cur.execute("""
            SELECT 
                actn_id, cashp_id, cptyp_id, crncy_id,
                due_date, gen_date, rec_date, referenc,
                sched_id, total_amount, referenc_master
            FROM joc_recomtot
            ORDER BY gen_date DESC, due_date DESC
            LIMIT 5
        """)
        mysql_rows = my_cur.fetchall()
        print(f"\n✓ 5 data terbaru di MySQL:")
        for i, row in enumerate(mysql_rows, 1):
            print(f"  {i}. {row}")
        
        print(f"\n" + "=" * 60)
        print("RINGKASAN SINKRONISASI")
        print("=" * 60)
        print(f"Data diambil dari PostgreSQL: {len(rows)} baris")
        print(f"Berhasil disinkronkan: {success_count} baris")
        print(f"Error: {error_count} baris")
        print(f"Total data di MySQL: {total_mysql} baris")
        print("=" * 60)
        
        return success_count > 0
        
    except psycopg2.Error as err:
        print(f"✗ Error PostgreSQL: {err}")
        return False
    except mysql.connector.Error as err:
        print(f"✗ Error MySQL: {err}")
        return False
    except Exception as e:
        print(f"✗ Error: {e}")
        return False
    finally:
        # Tutup koneksi
        if pg_conn:
            pg_conn.close()
        if my_conn:
            my_conn.close()
        print("\n✓ Koneksi database ditutup")


if __name__ == "__main__":
    print("\n" + "=" * 60)
    print("TEST SINKRONISASI POSTGRESQL -> MYSQL")
    print("=" * 60 + "\n")
    
    success = test_sync_jets()
    
    print("\n" + "=" * 60)
    print("SUMMARY")
    print("=" * 60)
    print(f"Sinkronisasi: {'✓ SUCCESS' if success else '✗ FAILED'}")
    print("=" * 60)
    
    if success:
        print("\n🎉 Test sinkronisasi berhasil!")
        exit(0)
    else:
        print("\n⚠️  Test sinkronisasi gagal!")
        exit(1)
