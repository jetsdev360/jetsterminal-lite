#!/usr/bin/env python3
"""
Script untuk analisa data joc_recomtot berdasarkan gen_date terakhir
Usage: python test_analisa_joc_recomtot.py
"""

from db_config import DB_CONFIG_DWH
import psycopg2
from datetime import datetime, timedelta

def test_analisa_joc_recomtot():
    """Analisa data joc_recomtot berdasarkan gen_date terakhir"""
    print("=" * 60)
    print("ANALISA DATA JOC_RECOMTOT")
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
        
        # Cari gen_date terakhir
        print("\n" + "=" * 60)
        print("MENCARI GEN_DATE TERAKHIR")
        print("=" * 60)
        cursor.execute("""
            SELECT MAX(gen_date) as last_gen_date
            FROM joc_recomtot
        """)
        last_gen_date_result = cursor.fetchone()
        last_gen_date = last_gen_date_result[0] if last_gen_date_result and last_gen_date_result[0] else None
        
        if last_gen_date:
            print(f"✓ Gen_date terakhir: {last_gen_date}")
            
            # Buat rentang waktu untuk hari gen_date terakhir (00:00:00 sampai 23:59:59)
            if isinstance(last_gen_date, str):
                last_date = datetime.strptime(last_gen_date, '%Y-%m-%d').date()
            else:
                last_date = last_gen_date
            
            # Buat datetime untuk awal hari (00:00:00) dan akhir hari (23:59:59)
            start_datetime = datetime.combine(last_date, datetime.min.time())  # 00:00:00
            end_datetime = datetime.combine(last_date, datetime.max.time())    # 23:59:59
            
            print(f"✓ Periode analisa: {start_datetime.strftime('%Y-%m-%d %H:%M:%S')} sampai {end_datetime.strftime('%Y-%m-%d %H:%M:%S')}")
            
            # Hitung total data dalam periode tersebut
            print(f"\n" + "=" * 60)
            print("HITUNGAN DATA PERIODE")
            print("=" * 60)
            cursor.execute("""
                SELECT COUNT(*) as total_data
                FROM joc_recomtot 
                WHERE gen_date >= %s AND gen_date <= %s
            """, (start_datetime, end_datetime))
            count_result = cursor.fetchone()
            total_count = count_result[0] if count_result else 0
            print(f"✓ Total data dalam periode {last_date} (00:00:00 - 23:59:59): {total_count} baris")
            
            # Hitung data per jam dalam periode (jika gen_date memiliki waktu)
            print(f"\n✓ Distribusi data per jam:")
            cursor.execute("""
                SELECT 
                    DATE_TRUNC('hour', gen_date) as jam,
                    COUNT(*) as jumlah_data
                FROM joc_recomtot 
                WHERE gen_date >= %s AND gen_date <= %s
                GROUP BY DATE_TRUNC('hour', gen_date)
                ORDER BY jam
            """, (start_datetime, end_datetime))
            hourly_counts = cursor.fetchall()
            if hourly_counts:
                for row in hourly_counts:
                    jam_str = row[0].strftime('%Y-%m-%d %H:00:00') if hasattr(row[0], 'strftime') else str(row[0])
                    count = row[1]
                    print(f"  - {jam_str}: {count} data")
            else:
                print("  - Tidak ada data per jam atau gen_date hanya berisi tanggal")
            
            # Tampilkan 10 data terbaru dalam periode
            print(f"\n" + "=" * 60)
            print("10 DATA TERBARU DALAM PERIODE")
            print("=" * 60)
            cursor.execute("""
                SELECT 
                    actn_id, cashp_id, cptyp_id, crncy_id, 
                    due_date, gen_date, rec_date, referenc, 
                    sched_id, total_amount, referenc_master
                FROM joc_recomtot 
                WHERE gen_date >= %s AND gen_date <= %s
                ORDER BY gen_date DESC, due_date DESC
                LIMIT 10
            """, (start_datetime, end_datetime))
            rows = cursor.fetchall()
            if rows:
                print(f"✓ Data (10 data terbaru dari {len(rows)} baris):")
                for i, row in enumerate(rows, 1):
                    print(f"  {i}. {row}")
            else:
                print("⚠ Tidak ada data di periode tersebut")
            
            # Analisa berdasarkan cashp_id
            print(f"\n" + "=" * 60)
            print("ANALISA BERDASARKAN CASHP_ID")
            print("=" * 60)
            cursor.execute("""
                SELECT 
                    cashp_id,
                    COUNT(*) as jumlah_data,
                    SUM(total_amount) as total_nominal
                FROM joc_recomtot 
                WHERE gen_date >= %s AND gen_date <= %s
                GROUP BY cashp_id
                ORDER BY jumlah_data DESC
                LIMIT 10
            """, (start_datetime, end_datetime))
            cashp_analysis = cursor.fetchall()
            if cashp_analysis:
                print("✓ Top 10 Cash Point berdasarkan jumlah data:")
                for i, row in enumerate(cashp_analysis, 1):
                    cashp_id = row[0]
                    count = row[1]
                    total_nominal = row[2]
                    print(f"  {i}. {cashp_id}: {count} data, Total: {total_nominal:,.0f}")
            else:
                print("  - Tidak ada data untuk analisa cashp_id")
            
            # Analisa berdasarkan total_amount
            print(f"\n" + "=" * 60)
            print("ANALISA BERDASARKAN TOTAL_AMOUNT")
            print("=" * 60)
            cursor.execute("""
                SELECT 
                    MIN(total_amount) as min_amount,
                    MAX(total_amount) as max_amount,
                    AVG(total_amount) as avg_amount,
                    SUM(total_amount) as total_amount
                FROM joc_recomtot 
                WHERE gen_date >= %s AND gen_date <= %s
            """, (start_datetime, end_datetime))
            amount_analysis = cursor.fetchone()
            if amount_analysis and amount_analysis[0] is not None:
                min_amt, max_amt, avg_amt, total_amt = amount_analysis
                print(f"✓ Analisa Total Amount:")
                print(f"  - Minimum: {min_amt:,.0f}")
                print(f"  - Maximum: {max_amt:,.0f}")
                print(f"  - Rata-rata: {avg_amt:,.0f}")
                print(f"  - Total: {total_amt:,.0f}")
            else:
                print("  - Tidak ada data untuk analisa total_amount")
            
            # Analisa mapping per tanggal due_date
            print(f"\n" + "=" * 60)
            print("MAPPING PER TANGGAL DUE_DATE")
            print("=" * 60)
            cursor.execute("""
                SELECT 
                    due_date,
                    COUNT(*) as jumlah_data,
                    SUM(total_amount) as total_nominal,
                    AVG(total_amount) as rata_nominal
                FROM joc_recomtot 
                WHERE gen_date >= %s AND gen_date <= %s
                GROUP BY due_date
                ORDER BY due_date
            """, (start_datetime, end_datetime))
            due_date_mapping = cursor.fetchall()
            if due_date_mapping:
                print("✓ Mapping data berdasarkan due_date:")
                total_mapping_data = 0
                total_mapping_nominal = 0
                for row in due_date_mapping:
                    due_date_str = row[0].strftime('%Y-%m-%d') if hasattr(row[0], 'strftime') else str(row[0])
                    count = row[1]
                    total_nominal = row[2]
                    rata_nominal = row[3]
                    total_mapping_data += count
                    total_mapping_nominal += total_nominal
                    print(f"  - {due_date_str}: {count} data, Total: {total_nominal:,.0f}, Rata-rata: {rata_nominal:,.0f}")
                
                print(f"\n✓ Ringkasan mapping due_date:")
                print(f"  - Total data: {total_mapping_data}")
                print(f"  - Total nominal: {total_mapping_nominal:,.0f}")
                print(f"  - Jumlah due_date unik: {len(due_date_mapping)}")
            else:
                print("  - Tidak ada data untuk mapping due_date")
                
        else:
            print("⚠ Tidak ditemukan gen_date di tabel joc_recomtot")
        
        conn.close()
        print("\n✅ Analisa selesai!")
        return True
        
    except psycopg2.Error as err:
        print(f"✗ Error PostgreSQL: {err}")
        print("\n❌ Analisa gagal!")
        return False
    except Exception as e:
        print(f"✗ Error: {e}")
        print("\n❌ Analisa gagal!")
        return False


if __name__ == "__main__":
    print("\n" + "=" * 60)
    print("ANALISA JOC_RECOMTOT BERDASARKAN GEN_DATE TERAKHIR")
    print("=" * 60 + "\n")
    
    success = test_analisa_joc_recomtot()
    
    print("=" * 60)
    print("SUMMARY")
    print("=" * 60)
    print(f"Analisa: {'✓ SUCCESS' if success else '✗ FAILED'}")
    print("=" * 60)
    
    if success:
        print("\n🎉 Analisa berhasil!")
        exit(0)
    else:
        print("\n⚠️  Analisa gagal, silakan cek konfigurasi!")
        exit(1)
