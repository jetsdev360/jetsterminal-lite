#!/usr/bin/env python3
"""
Script untuk test koneksi database MySQL dan PostgreSQL
Usage: python test_db_connection.py
"""

from db_config import DB_CONFIG, DB_CONFIG_DWH
import mysql.connector
import psycopg2

def test_mysql():
    """Test koneksi MySQL dengan query ke tabel joc_recomtot"""
    print("=" * 60)
    print("TESTING MYSQL CONNECTION")
    print("=" * 60)
    print(f"Host: {DB_CONFIG['host']}")
    print(f"Port: {DB_CONFIG['port']}")
    print(f"Database: {DB_CONFIG['database']}")
    print(f"User: {DB_CONFIG['user']}")
    print("-" * 60)
    
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("✓ Koneksi MySQL BERHASIL!")
        
        cursor = conn.cursor()
        
        # Test query sederhana
        cursor.execute("SELECT VERSION()")
        version = cursor.fetchone()
        print(f"✓ MySQL Version: {version[0]}")
        
        cursor.execute("SELECT DATABASE()")
        database = cursor.fetchone()
        print(f"✓ Database: {database[0]}")
        
        # Test query ke tabel joc_recomtot
        print("\n" + "=" * 60)
        print("TABEL: joc_recomtot (MariaDB)")
        print("=" * 60)
        try:
            # Cek apakah tabel ada
            cursor.execute("SHOW TABLES LIKE 'joc_recomtot'")
            table_exists = cursor.fetchone()
            
            if table_exists:
                # Ambil struktur tabel
                cursor.execute("DESCRIBE joc_recomtot")
                columns = cursor.fetchall()
                if columns:
                    print("✓ Struktur tabel:")
                    for col in columns:
                        print(f"  - {col[0]} ({col[1]}) {'NULL' if col[2] == 'YES' else 'NOT NULL'}")
                    
                    # Ambil 10 data terbaru berdasarkan due_date
                    cursor.execute("""
                        SELECT * FROM joc_recomtot 
                        ORDER BY due_date DESC, gen_date DESC 
                        LIMIT 10
                    """)
                    rows = cursor.fetchall()
                    if rows:
                        print(f"\n✓ Data (10 data terbaru dari {len(rows)} baris):")
                        for i, row in enumerate(rows, 1):
                            print(f"  {i}. {row}")
                    else:
                        print("\n⚠ Tidak ada data di tabel joc_recomtot")
                else:
                    print("⚠ Tidak bisa ambil struktur tabel joc_recomtot")
            else:
                print("⚠ Tabel joc_recomtot tidak ditemukan di MariaDB")
        except Exception as e:
            print(f"⚠ Error query joc_recomtot: {e}")
        
        conn.close()
        print("\n✅ MySQL Connection: SUCCESS\n")
        return True
        
    except mysql.connector.Error as err:
        print(f"✗ Error MySQL: {err}")
        print("\n❌ MySQL Connection: FAILED\n")
        return False
    except Exception as e:
        print(f"✗ Error: {e}")
        print("\n❌ MySQL Connection: FAILED\n")
        return False


def test_postgresql():
    """Test koneksi PostgreSQL dengan query sederhana"""
    print("=" * 60)
    print("TESTING POSTGRESQL CONNECTION")
    print("=" * 60)
    print(f"Host: {DB_CONFIG_DWH['host']}")
    print(f"Port: {DB_CONFIG_DWH['port']}")
    print(f"Database: {DB_CONFIG_DWH['database']}")
    print(f"Schema: dwh_jets")
    print(f"User: {DB_CONFIG_DWH['user']}")
    print("-" * 60)
    
    try:
        conn = psycopg2.connect(**DB_CONFIG_DWH)
        print("✓ Koneksi PostgreSQL BERHASIL!")
        
        cursor = conn.cursor()
        
        # Set schema search path
        cursor.execute("SET search_path TO dwh_jets")
        
        # Test query sederhana
        cursor.execute("SELECT version()")
        version = cursor.fetchone()
        print(f"✓ PostgreSQL Version: {version[0][:60]}...")
        
        cursor.execute("SELECT current_database()")
        database = cursor.fetchone()
        print(f"✓ Database: {database[0]}")
        
        cursor.execute("SELECT current_schema()")
        schema = cursor.fetchone()
        print(f"✓ Current Schema: {schema[0]}")
        
        # Test query ke tabel di schema dwh_jets
        try:
            cursor.execute("""
                SELECT table_name 
                FROM information_schema.tables 
                WHERE table_schema = 'dwh_jets' 
                LIMIT 5
            """)
            tables = cursor.fetchall()
            if tables:
                print(f"✓ Contoh tabel tersedia: {len(tables)} tabel")
                print(f"  Contoh: {', '.join([t[0] for t in tables[:3]])}")
            else:
                print("⚠ Tidak ada tabel ditemukan di schema dwh_jets")
        except Exception as e:
            print(f"⚠ Tidak bisa list tabel: {e}")
        
        # Tampilkan struktur dan isi tabel joc_cp_frcst
        print("\n" + "=" * 60)
        print("TABEL: joc_cp_frcst")
        print("=" * 60)
        try:
            # Ambil struktur tabel
            cursor.execute("""
                SELECT column_name, data_type, is_nullable
                FROM information_schema.columns 
                WHERE table_schema = 'dwh_jets' 
                AND table_name = 'joc_cp_frcst'
                ORDER BY ordinal_position
            """)
            columns = cursor.fetchall()
            if columns:
                print("✓ Struktur tabel:")
                for col in columns:
                    print(f"  - {col[0]} ({col[1]}) {'NULL' if col[2] == 'YES' else 'NOT NULL'}")
                
                # Ambil 10 data terbaru berdasarkan date_
                cursor.execute("""
                    SELECT * FROM joc_cp_frcst 
                    ORDER BY date_ DESC, cashp_id 
                    LIMIT 10
                """)
                rows = cursor.fetchall()
                if rows:
                    print(f"\n✓ Data (10 data terbaru dari {len(rows)} baris):")
                    for i, row in enumerate(rows, 1):
                        print(f"  {i}. {row}")
                else:
                    print("\n⚠ Tidak ada data di tabel joc_cp_frcst")
            else:
                print("⚠ Tabel joc_cp_frcst tidak ditemukan")
        except Exception as e:
            print(f"⚠ Error query joc_cp_frcst: {e}")
        
        # Tampilkan struktur dan isi tabel joc_recomtot
        print("\n" + "=" * 60)
        print("TABEL: joc_recomtot")
        print("=" * 60)
        try:
            # Ambil struktur tabel
            cursor.execute("""
                SELECT column_name, data_type, is_nullable
                FROM information_schema.columns 
                WHERE table_schema = 'dwh_jets' 
                AND table_name = 'joc_recomtot'
                ORDER BY ordinal_position
            """)
            columns = cursor.fetchall()
            if columns:
                print("✓ Struktur tabel:")
                for col in columns:
                    print(f"  - {col[0]} ({col[1]}) {'NULL' if col[2] == 'YES' else 'NOT NULL'}")
                
                # Hitung data lebih besar dari 2025-10-18 (mulai 2025-10-19)
                cursor.execute("""
                    SELECT COUNT(*) as total_data
                    FROM joc_recomtot 
                    WHERE due_date > '2025-10-18'
                """)
                count_result = cursor.fetchone()
                total_count = count_result[0] if count_result else 0
                print(f"\n✓ Data lebih besar dari 2025-10-18 (mulai 2025-10-19): {total_count} baris")
                
                # Hitung rata-rata harian per periode berdasarkan due_date
                print(f"\n✓ Rata-rata harian per periode (due_date):")
                cursor.execute("""
                    SELECT 
                        due_date,
                        COUNT(*) as jumlah_data
                    FROM joc_recomtot 
                    WHERE due_date >= '2025-10-19' AND due_date <= '2025-10-29'
                    GROUP BY due_date
                    ORDER BY due_date
                """)
                daily_counts = cursor.fetchall()
                if daily_counts:
                    for row in daily_counts:
                        date_str = row[0].strftime('%Y-%m-%d') if hasattr(row[0], 'strftime') else str(row[0])
                        count = row[1]
                        print(f"  - {date_str}: {count} data")
                else:
                    print("  - Tidak ada data di periode 2025-10-19 sampai 2025-10-29")
                
                # Hitung rata-rata harian per periode berdasarkan gen_date
                print(f"\n✓ Rata-rata harian per periode (gen_date):")
                cursor.execute("""
                    SELECT 
                        gen_date,
                        COUNT(*) as jumlah_data
                    FROM joc_recomtot 
                    WHERE gen_date >= '2025-10-19' AND gen_date <= '2025-10-29'
                    GROUP BY gen_date
                    ORDER BY gen_date
                """)
                gen_daily_counts = cursor.fetchall()
                if gen_daily_counts:
                    for row in gen_daily_counts:
                        date_str = row[0].strftime('%Y-%m-%d') if hasattr(row[0], 'strftime') else str(row[0])
                        count = row[1]
                        print(f"  - {date_str}: {count} data")
                else:
                    print("  - Tidak ada data di periode 2025-10-19 sampai 2025-10-29")
                
                # Ambil 10 data terbaru berdasarkan due_date
                cursor.execute("""
                    SELECT * FROM joc_recomtot 
                    ORDER BY due_date DESC, gen_date DESC 
                    LIMIT 10
                """)
                rows = cursor.fetchall()
                if rows:
                    print(f"\n✓ Data (10 data terbaru dari {len(rows)} baris):")
                    for i, row in enumerate(rows, 1):
                        print(f"  {i}. {row}")
                else:
                    print("\n⚠ Tidak ada data di tabel joc_recomtot")
            else:
                print("⚠ Tabel joc_recomtot tidak ditemukan")
        except Exception as e:
            print(f"⚠ Error query joc_recomtot: {e}")
        
        conn.close()
        print("\n✅ PostgreSQL Connection: SUCCESS\n")
        return True
        
    except psycopg2.Error as err:
        print(f"✗ Error PostgreSQL: {err}")
        print("\n❌ PostgreSQL Connection: FAILED\n")
        return False
    except Exception as e:
        print(f"✗ Error: {e}")
        print("\n❌ PostgreSQL Connection: FAILED\n")
        return False


if __name__ == "__main__":
    print("\n" + "=" * 60)
    print("DATABASE CONNECTION TEST")
    print("=" * 60 + "\n")
    
    mysql_ok = test_mysql()
    pg_ok = test_postgresql()
    
    print("=" * 60)
    print("SUMMARY")
    print("=" * 60)
    print(f"MySQL:       {'✓ SUCCESS' if mysql_ok else '✗ FAILED'}")
    print(f"PostgreSQL: {'✓ SUCCESS' if pg_ok else '✗ FAILED'}")
    print("=" * 60)
    
    if mysql_ok and pg_ok:
        print("\n🎉 Semua koneksi database berhasil!")
        exit(0)
    else:
        print("\n⚠️  Ada koneksi yang gagal, silakan cek konfigurasi!")
        exit(1)

