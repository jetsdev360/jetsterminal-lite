from flask import Blueprint, redirect, render_template, url_for, session, request
from functools import wraps
from sqlalchemy import text
# from db_config import get_db_ops, SessionOps
from db_config import DB_CONFIG
# from db_config import SessionProc, SessionDoj
from config import Config
from datetime import datetime
import os
import re
import secrets
# import psycopg2
import json
from datetime import datetime
from model.model_master import *

import pandas as pd
from werkzeug.utils import secure_filename

import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector
load_dotenv()
api_master_order_atm = Blueprint(
    'master_order_atm', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

# ============================================================================
# 1. /api/v1/com/master_order_atm/list
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/list", methods=["GET"])
def apiMasterOrderAtmList():

    query = getMasterOrderAtm()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'mesin_id': row['Mesin_Id'],
                'order_date': str(row['Order_Date']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'nama_bank': row['Nama_Bank'],
                'jenis': row['Jenis'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'mata_uang': row['Mata_Uang'],
                'denom': row['Denom'],
                'depot_id': row['DEPOT_ID'],
                'nama_pjpur': row['Nama_Pjpur'],
                'rekomendasi': row['Rekomendasi'],
                'alasan': row['Alasan'],
                'nominal_order': row['Nominal_Order'],
                'nominal_setuju': row['Nominal_Setuju'],
                'kode_rcc': row['Kode_Rcc'],
                'kode_depo': row['Kode_Depo'],
                'status_order': row['Status_Order'],
                'status': row['Status'],
                'userid': row['Userid'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['Pjpur_Approved'],
		        'keterangan': row['Keterangan'],
                'lembar': row['Lembar'],
                'lembar_setuju': row['Lembar_Setuju'],
                'sumber_dana': row['Sumber_Dana'],
                'status_isi': row['status_isi'],
                'keterangan_batal': row['keterangan_batal'],
                'servicer': row['servicer'],
                'id': row['id']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 1. /api/v1/com/master_order_atm/listTerima
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/listTerima", methods=["GET"])
def apiMasterOrderAtmListTerima2():

    query = getAutatm()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'due_date': str(row['Due_Date']),
                'tanggal': str(row['Tanggal']),
                'cust_id': row['Cust_ID'],
                'fs_depot_id': row['FS_DEPOT_ID'],
                'crncy_id': row['CRNCY_ID'],
                'actn_id': row['ACTN_ID'],
                'total_amount': row['TOTAL_AMOUNT'],
                'denom_id': row['Denom_Id'],
                'kode_rcc': row['Kode_RCC'],
                'kode_depo': row['Kode_Depo'],
                'jets_sts': row['Jets_sts'],
                'alokasi': row['Alokasi'],
                'funding_source': row['funding_source'],
                'ref_atm': row['Ref_ATM'],
                'pemenuhan': row['Pemenuhan'],
                'uang_angkut': row['Uang_Angkut'],
                'kurang_angkut': row['Kurang_angkut'],
                'tanggal_pengambilan': str(row['tanggal_pengambilan']),
                'sts_sortasi': row['sts_sortasi'],
                'sts_terima': row['Sts_Terima'],
                'ref_order': row['Ref_Order'],
                'mesin_id': row['Mesin_Id']


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_order_atm/listIsiATM
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/listIsiATM", methods=["GET"])
def apiMasterOrderAtmListIsiATM():

    query = getIsiATM()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'referenc_master': row['Referenc_Master'],
                'lembar': row['lembar'],
                'nominal_order': row['nominal_order'],
                'nominal_setuju': row['nominal_setuju'],
                'order_date': str(row['Order_Date']),
                'ref_order': row['Ref_Order'],
                'mata_uang': row['Mata_Uang'],
                'denom': row['Denom'],
                'status_isi': row['status_isi'],
                'status_order': row['Status_Order'],
                'status': row['Status'],
                'depot_id': row['DEPOT_ID']


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_order_atm/listRoute
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/listRoute", methods=["GET"])
def apiMasterOrderAtmListRoute():

    where = ""
    if request.args.get('where') is not None:
        where = " AND "+request.args.get('where')
    query = getRoute(where)
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'id': row['id'],
                'depot_id': row['depot_id'],
                'servicer': row['servicer'],
                'custody': row['custody'],
                'driver': row['driver'],
                'kendaraan': row['kendaraan'],
                'security': row['security'],
                'nip_security': row['nip_security'],
                'route_name': row['route_name'],
                'custody2': row['custody2']


            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_order_atm/listManifest
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/listManifest", methods=["GET"])
def apiMasterOrderAtmListManifest():

    query = getMasterOrderAtmManifest()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'due_date': str(row['Due_date']),
                'jenis_order': row['Jenis_Order'],
                'pegawai': row['Pegawai'],
                'driver': row['Driver'],
                'security': row['Security'],
                'nip_pegawai': row['NIP_Pegawai'],
                'sim_driver': row['SIM_Driver'],
                'no_kta': row['No_Kta'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['PJPUR_Approved'],
                'ref_order': row['Ref_Order'],
                'ref_mnf_order': row['Ref_Mnf_Order'],
                'cashp_id': row['Cashp_id'],
                'sts_confirmed': row['Sts_Confirmed'],
                'sts_check_in_base': row['Sts_Check_in_Base'],
                'sts_check_in_client': row['Sts_Check in Client'],
                'sts_check_out_client': row['Sts_Check Out Client'],
                'sts_check_out_base': row['Sts_Check Out Base'],
                'sts_check_in_bank': row['Sts_Check_In_Bank'],
                'sts_check_out_bank': row['Sts_Check_Out_Bank'],
                'jam_confirmed': str(row['Jam_Confirmed']),
                'jam_check_in_base': str(row['Jam_Check_in_Base']),
                'jam_check_in_client': str(row['Jam_Check_In_Client']),
                'jam_check_out_client': str(row['Jam_Check_Out_Client']),
                'jam_check_out_base': str(row['Jam_Check_Out_Base']),
                'jam_check_in_bank': str(row['Jam_Check_In_Bank']),
                'jam_check_out_bank': str(row['Jam_Check_Out_Bank']),
                'nama': row['Nama'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'no_polisi': row['No_Polisi'],
                'sts_manifest': row['Sts_Manifest'],
                'status_order': row['Status_Order'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_order_atm/listManifestAlokasi
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/listManifestAlokasi", methods=["GET"])
def apiMasterOrderAtmListManifestAlokasi():

    query = getMasterOrderAtmManifestAlokasi()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'due_date': str(row['Due_date']),
                'jenis_order': row['Jenis_Order'],
                'pegawai': row['Pegawai'],
                'driver': row['Driver'],
                'security': row['Security'],
                'nip_pegawai': row['NIP_Pegawai'],
                'sim_driver': row['SIM_Driver'],
                'no_kta': row['No_Kta'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['PJPUR_Approved'],
                'ref_order': row['Ref_Order'],
                'ref_mnf_order': row['Ref_Mnf_Order'],
                'cashp_id': row['Cashp_id'],
                'sts_confirmed': row['Sts_Confirmed'],
                'sts_check_in_base': row['Sts_Check_in_Base'],
                'sts_check_in_client': row['Sts_Check in Client'],
                'sts_check_out_client': row['Sts_Check Out Client'],
                'sts_check_out_base': row['Sts_Check Out Base'],
                'sts_check_in_bank': row['Sts_Check_In_Bank'],
                'sts_check_out_bank': row['Sts_Check_Out_Bank'],
                'jam_confirmed': str(row['Jam_Confirmed']),
                'jam_check_in_base': str(row['Jam_Check_in_Base']),
                'jam_check_in_client': str(row['Jam_Check_In_Client']),
                'jam_check_out_client': str(row['Jam_Check_Out_Client']),
                'jam_check_out_base': str(row['Jam_Check_Out_Base']),
                'jam_check_in_bank': str(row['Jam_Check_In_Bank']),
                'jam_check_out_bank': str(row['Jam_Check_Out_Bank']),
                'nama': row['Nama'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'no_polisi': row['No_Polisi'],
                'sts_manifest': row['Sts_Manifest'],
                'status_order': row['Status_Order'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 1. /api/v1/com/master_order_atm/listManifestKasKeluar
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/listManifestKasKeluar", methods=["GET"])
def apiMasterOrderAtmListManifestKasKeluar():

    query = getMasterOrderAtmManifestKasKeluar()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'due_date': str(row['Due_date']),
                'jenis_order': row['Jenis_Order'],
                'pegawai': row['Pegawai'],
                'driver': row['Driver'],
                'security': row['Security'],
                'nip_pegawai': row['NIP_Pegawai'],
                'sim_driver': row['SIM_Driver'],
                'no_kta': row['No_Kta'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['PJPUR_Approved'],
                'ref_order': row['Ref_Order'],
                'ref_mnf_order': row['Ref_Mnf_Order'],
                'cashp_id': row['Cashp_id'],
                'sts_confirmed': row['Sts_Confirmed'],
                'sts_check_in_base': row['Sts_Check_in_Base'],
                'sts_check_in_bank': row['Sts_Check_In_Bank'],
                'sts_check_out_bank': row['Sts_Check_Out_Bank'],
                'jam_confirmed': str(row['Jam_Confirmed']),
                'jam_check_in_base': str(row['Jam_Check_in_Base']),
                'jam_check_in_client': str(row['Jam_Check_In_Client']),
                'jam_check_out_client': str(row['Jam_Check_Out_Client']),
                'jam_check_out_base': str(row['Jam_Check_Out_Base']),
                'jam_check_in_bank': str(row['Jam_Check_In_Bank']),
                'jam_check_out_bank': str(row['Jam_Check_Out_Bank']),
                'nama': row['Nama'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'no_polisi': row['No_Polisi'],
                'sts_manifest': row['Sts_Manifest'],
                'status_order': row['Status_Order'],

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)    
    
    
    
# ============================================================================
# 1. /api/v1/com/master_order_atm/listKasKeluar
# ============================================================================

@api_master_order_atm.route("/api/v1/com/master_order_atm/listKasKeluar", methods=["GET"])
def apiMasterOrderAtmListKasKeluar():

    query = getKasKeluar()
    # #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'userid': row['UserId'],
                'ref_keluar': row['Ref_Keluar'],
                'bank': row['Bank'],
                'pjpur': row['PJPUR'],
                'vault': row['Vault'],
                'tujuan': row['Tujuan'],
                'denom_id': row['Denom_Id'],
                'kualitas': row['Kualitas'],
                'emisi': row['Emisi'],
                'lembar': row['Lembar'],
                'nominal': row['Nominal'],
                'sts_kas': row['Sts_Kas'],
                'depot_atm': row['depot_atm']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 1. /api/v1/com/master_order_atm/uploadUpdate
# ============================================================================

ALLOWED_EXTENSIONS = {'xls', 'xlsx'}

def allowed_file(filename):
    return '.' in filename and filename.rsplit('.', 1)[1].lower() in ALLOWED_EXTENSIONS

@api_master_order_atm.route('/api/v1/com/master_order_atm/uploadUpdate', methods=['POST'])
def upload_excel():
    if 'import_file' not in request.files:
        return jsonify({'status': 'error', 'message': 'No file part'}), 400

    file = request.files['import_file']
    if file.filename == '':
        return jsonify({'status': 'error', 'message': 'No selected file'}), 400

    if file and allowed_file(file.filename):
        filename = secure_filename(file.filename)
        filepath = os.path.join('/tmp', filename)
        file.save(filepath)

        try:
            # # Read Excel file
            df = pd.read_excel(filepath, dtype=str)
            required_cols = ["TID", "REF ORDER", "REFERENSI"]
            for col in required_cols:
                if col not in df.columns:
                    return jsonify({'status': 'error', 'message': f'Column {col} not found'}), 400

            # # Iterate and update DB
            updated = 0
            # with engine.begin() as conn:
            for _, row in df.iterrows():
                tid = row["TID"]
                ref_order = row["REF ORDER"]
                referensi = row["REFERENSI"]
                logging.error(f"Updating row: TID={tid}, REF ORDER={ref_order}, REFERENSI={referensi}")
                try:
                    mydb = connect_to_database()
                    mycursor = mydb.cursor()
                    params = {
                        '_Keterangan': referensi,
                        '_Ref_Order': ref_order,
                        '_Mesin_Id': tid,
                    }

                    query = """update tbl_master_order_atm set
                        Keterangan =%(_Keterangan)s
                    
                        WHERE 
                            Ref_Order = %(_Ref_Order)s
                            AND Mesin_Id = %(_Mesin_Id)s
                            AND Status_Order = 'Ordered'
                        """
                    
                    mycursor.execute(query, params)
                    
                    updated += mycursor.rowcount
                    logging.error(f"Updated {updated} rows")
                    mydb.commit()
                    mydb.close()
                except Exception as e:
                    logging.error(f"Error: {str(e)}")
                    return jsonify({'status': 'error', 'message': str(e)}), 500
                finally:
                    if 'mycursor' in locals() and mycursor:
                        mycursor.close()
                    if 'mydb' in locals() and mydb and mydb.is_connected():
                        mydb.close()

            #         Example SQL: update your_table set referensi=... where tid=... and ref_order=...
            #         sql = text("""
            #             UPDATE your_table
            #             SET referensi = :referensi
            #             WHERE tid = :tid AND ref_order = :ref_order
            #         """)
            #         result = conn.execute(sql, {"referensi": referensi, "tid": tid, "ref_order": ref_order})
            #         updated += result.rowcount

            return jsonify({'status': 'success', 'updated_rows': updated}), 200
        except Exception as e:
            logging.error(f"Error: {str(e)}")
            return jsonify({'status': 'error', 'message': str(e)}), 500
        finally:
            if os.path.exists(filepath):
                os.remove(filepath)
    else:
        return jsonify({'status': 'error', 'message': 'Invalid file type'}), 400


# ============================================================================
# 2. /api/v1/com/master_order_atm/detail
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detail", methods=["POST"])
def apiMasterOrderAtmDetails():
    Mesin_Id = ""
    Ref_Order = ""
    Depot_Id = ""
    
    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')    
        
    params = {
        '_Mesin_Id': Mesin_Id,
        '_Ref_Order': Ref_Order,
        '_Depot_Id': Depot_Id,
    }
    where = " where Ref_Order =  %(_Ref_Order)s"
    query = getMasterOrderAtm(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'mesin_id': row['Mesin_Id'],
                'order_date': str(row['Order_Date']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'nama_bank': row['Nama_Bank'],
                'jenis': row['Jenis'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'kode_pos': row['Kode_Pos'],
                'mata_uang': row['Mata_Uang'],
                'denom': row['Denom'],
                'depot_id': row['DEPOT_ID'],
                'nama_pjpur': row['Nama_Pjpur'],
                'rekomendasi': row['Rekomendasi'],
                'alasan': row['Alasan'],
                'nominal_order': row['Nominal_Order'],
                'nominal_setuju': row['Nominal_Setuju'],
                'kode_rcc': row['Kode_Rcc'],
                'kode_depo': row['Kode_Depo'],
                'status_order': row['Status_Order'],
                'status': row['Status'],
                'userid': row['Userid'],
                'bank_approved': row['Bank_Approved'],
                'pjpur_approved': row['Pjpur_Approved'],
		        'keterangan': row['Keterangan'],
                'lembar': row['Lembar'],
                'lembar_setuju': row['Lembar_Setuju'],
                'sumber_dana': row['Sumber_Dana'],
                'status_isi': row['status_isi'],
                'keterangan_batal': row['keterangan_batal'],
                'servicer': row['servicer']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_order_atm/detailManifestPengisian
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detailManifestPengisianAlokasi", methods=["POST"])
def apiMasterOrderAtmDetailsPengisianAlokasi():
    Ref_Order = ""
    
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
        
    params = {
        '_Ref_Order': Ref_Order,
    }
    where = " where moa.Ref_Order =  %(_Ref_Order)s"
    query = getMasterOrderAtmManifestPengisianAlokasi(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'ref_mnf_order': row['Ref_Mnf_Order'],
                'pegawai': row['Pegawai'],
                'total_amount': row['TOTAL_AMOUNT'],
                'nip_pegawai': row['nip_pegawai'],
                'jabatan_pegawai': row['jabatan_pegawai'],
                'foto_pegawai': row['foto_pegawai'],
                'foto_iden_pegawai': row['foto_iden_pegawai'],
                'no_kartu_identitas_pegawai': row['no_kartu_identitas_pegawai'],
                'driver': row['Driver'],
                'nip_driver': row['nip_driver'],
                'jabatan_driver': row['jabatan_driver'],
                'foto_driver': row['foto_driver'],
                'foto_iden_driver': row['foto_iden_driver'],
                'no_kartu_identitas_driver': row['no_kartu_identitas_driver'],
                'security': row['Security'],
                'no_kta': row['No_Kta'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'no_polisi': row['No_Polisi'],
                'sentra_kas': row['sentra_kas'],
                'nama_supervisor': row['nama_supervisor'],
                'nip_supervisor': row['nip_supervisor'],
                'jabatan_supervisor': row['jabatan_supervisor'],
                'foto_supervisor': row['foto_supervisor'],
                'foto_iden_supervisor': row['foto_iden_supervisor'],
                'no_kartu_identitas_supervisor': row['no_kartu_identitas_supervisor']
                
                

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_order_atm/detailManifestPengisianAtm
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detailManifestPengisianAtm", methods=["POST"])
def apiDetailMasterOrderAtmDetailsPengisianAtm():
    Ref_Order = ""
    
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
        
    params = {
        '_Ref_Order': Ref_Order,
    }
    where = " where moa.Ref_Order =  %(_Ref_Order)s"
    group = " GROUP BY tiac.Referenc_Master"
    query = getDetailMasterOrderAtmManifestPengisianAtm(where, group)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'ref_mnf_order': row['Ref_Mnf_Order'],
                'pegawai': row['Pegawai'],
                'nominal_order': row['Nominal_Order'],
                'nominal_setuju': row['Nominal_Setuju'],
                'nama_depo': row['nama_depo'],
                'nip_pegawai': row['nip_pegawai'],
                'jabatan_pegawai': row['jabatan_pegawai'],
                'foto_pegawai': row['foto_pegawai'],
                'foto_iden_pegawai': row['foto_iden_pegawai'],
                'no_kartu_identitas_pegawai': row['no_kartu_identitas_pegawai'],
                'driver': row['Driver'],
                'nip_driver': row['nip_driver'],
                'jabatan_driver': row['jabatan_driver'],
                'foto_driver': row['foto_driver'],
                'foto_iden_driver': row['foto_iden_driver'],
                'no_kartu_identitas_driver': row['no_kartu_identitas_driver'],
                'security': row['Security'],
                'no_kta': row['No_Kta'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'no_polisi': row['No_Polisi'],
                'sentra_kas': row['sentra_kas'],
                'nama_supervisor': row['nama_supervisor'],
                'nip_supervisor': row['nip_supervisor'],
                'jabatan_supervisor': row['jabatan_supervisor'],
                'foto_supervisor': row['foto_supervisor'],
                'foto_iden_supervisor': row['foto_iden_supervisor'],
                'no_kartu_identitas_supervisor': row['no_kartu_identitas_supervisor']
                
                

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_order_atm/detailManifestPengisianAtmKasKeluar
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detailManifestPengisianAtmKasKeluar", methods=["POST"])
def apiDetailMasterOrderAtmDetailsPengisianAtmKasKeluar():
    Ref_Order = ""
    
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
        
    params = {
        '_Ref_Order': Ref_Order,
    }
    where = " where moa.Ref_Order =  %(_Ref_Order)s"
    query = getDetailMasterOrderAtmManifestPengisianAtmKasKeluar(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'ref_mnf_order': row['Ref_Mnf_Order'],
                'pegawai': row['Pegawai'],
                'nominal': row['Nominal'],
                'nip_pegawai': row['nip_pegawai'],
                'jabatan_pegawai': row['jabatan_pegawai'],
                'foto_pegawai': row['foto_pegawai'],
                'foto_iden_pegawai': row['foto_iden_pegawai'],
                'no_kartu_identitas_pegawai': row['no_kartu_identitas_pegawai'],
                'driver': row['Driver'],
                'nip_driver': row['nip_driver'],
                'jabatan_driver': row['jabatan_driver'],
                'foto_driver': row['foto_driver'],
                'foto_iden_driver': row['foto_iden_driver'],
                'no_kartu_identitas_driver': row['no_kartu_identitas_driver'],
                'security': row['Security'],
                'no_kta': row['No_Kta'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'no_polisi': row['No_Polisi'],
                'sentra_kas': row['sentra_kas'],
                'nama_supervisor': row['nama_supervisor'],
                'nip_supervisor': row['nip_supervisor'],
                'jabatan_supervisor': row['jabatan_supervisor'],
                'foto_supervisor': row['foto_supervisor'],
                'foto_iden_supervisor': row['foto_iden_supervisor'],
                'no_kartu_identitas_supervisor': row['no_kartu_identitas_supervisor']
                
                

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)    
    
# ============================================================================
# 2. /api/v1/com/master_order_atm/sentrakas
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/sentrakas", methods=["POST"])
def apiMasterOrderAtmSentrakas():
    
    Depot_Id = ""
    where = ""
    if request.form.get('depot_id') is not None:
        Depot_Id = request.form.get('depot_id')   
        
        where += " AND Depot_Id =  %(_Depot_Id)s"
    params = {
        '_Depot_Id': Depot_Id,
    }
    query = getSentraKas(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_order_atm/cashpoint
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/cashpoint", methods=["POST"])
def apiMasterOrderAtmCashpoint():
    
    Ref_Order = ""
    where = ""
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')   
        
        where += " AND Ref_Order =  %(_Ref_Order)s"
    params = {
        '_Ref_Order': Ref_Order,
    }
    query = getCashpoint(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)
    
    
# ============================================================================
# 3. /api/v1/com/master_order_atm/insert
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/insert", methods=["POST"])
def apiMasterOrderAtmInsert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Mesin_Id = ""
    Order_Date = ""
    Due_date = ""
    Ref_Order = ""
    Nama_Bank = ""
    Jenis = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Mata_Uang = ""
    Denom = ""
    DEPOT_ID = ""
    Nama_Pjpur = ""
    Rekomendasi = ""
    Alasan = ""
    Nominal_Order = ""
    Nominal_Setuju = ""
    Kode_Rcc = ""
    Kode_Depo = ""
    Status_Order = ""
    Status = ""
    Userid = ""
    Bank_Approved = ""
    Pjpur_Approved = ""
    Keterangan = ""
    Lembar = ""
    Lembar_Setuju = ""
    Sumber_Dana = ""
    Status_isi = ""
    keterangan_batal = ""
    servicer = ""

    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('mata_uang') is not None:
        Mata_Uang = request.form.get('mata_uang')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('depot_id') is not None:
        DEPOT_ID = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('rekomendasi') is not None:
        Rekomendasi = request.form.get('rekomendasi')
    if request.form.get('alasan') is not None:
        Alasan = request.form.get('alasan')
    if request.form.get('nominal_order') is not None:
        Nominal_Order = request.form.get('nominal_order')
    if request.form.get('nominal_setuju') is not None:
        Nominal_Setuju = request.form.get('nominal_setuju')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        Pjpur_Approved = request.form.get('pjpur_approved')
    if request.form.get('keterangan') is not None:
        Keterangan = request.form.get('keterangan')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('lembar_setuju') is not None:
        Lembar_Setuju = request.form.get('lembar_setuju') 
    if request.form.get('sumber_dana') is not None:
        Sumber_Dana = request.form.get('sumber_dana')       
    if request.form.get('status_isi') is not None:
        Status_isi = request.form.get('status_isi')
    if request.form.get('keterangan_batal') is not None:
        keterangan_batal = request.form.get('keterangan_batal')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')    



    params = {
        '_Mesin_Id': Mesin_Id,
        '_Order_Date': Order_Date,
        '_Due_date': Due_date,
        '_Ref_Order': Ref_Order,
        '_Nama_Bank': Nama_Bank,
        '_Jenis': Jenis,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Mata_Uang': Mata_Uang,
        '_Denom': Denom,
        '_DEPOT_ID': DEPOT_ID,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Rekomendasi': Rekomendasi,
        '_Alasan': Alasan,
        '_Nominal_Order': Nominal_Order,
        '_Nominal_Setuju': Nominal_Setuju,
        '_Kode_Rcc': Kode_Rcc,
        '_Kode_Depo': Kode_Depo,
        '_Status_Order': Status_Order,
        '_Status': Status,
        '_Userid': Userid,
        '_Bank_Approved': Bank_Approved,
        '_Pjpur_Approved': Pjpur_Approved,
        '_Keterangan': Keterangan,
        '_Lembar': Lembar,
        '_Lembar_Setuju': Lembar_Setuju,
        '_Sumber_Dana': Sumber_Dana,
        '_Status_isi': Status_isi,
        '_keterangan_batal': keterangan_batal,
        '_servicer': servicer,
    }
    query = """insert into tbl_master_order_atm (
        Mesin_Id,
        Order_Date,
        Due_date,
        Ref_Order,
        Nama_Bank,
        Jenis,
        Alamat1,
        Alamat2,
        Alamat3,
        Kode_Pos,
        Mata_Uang,
        Denom,
        DEPOT_ID,
        Nama_Pjpur,
        Rekomendasi,
        Alasan,
        Nominal_Order,
        Nominal_Setuju,
        Kode_Rcc,
        Kode_Depo,
        Status_Order,
        Status,
        Userid,
        Bank_Approved,
        Pjpur_Approved,
        Keterangan,
        Lembar,
        Lembar_Setuju,
        Sumber_Dana,
        Status_isi,
        keterangan_batal,
        servicer

        )
        values (
        %(_Mesin_Id)s,
        %(_Order_Date)s,
        %(_Due_date)s,
        %(_Ref_Order)s,
        %(_Nama_Bank)s,
        %(_Jenis)s,
        %(_Alamat1)s,
        %(_Alamat2)s,
        %(_Alamat3)s,
        %(_Kode_Pos)s,
        %(_Mata_Uang)s,
        %(_Denom)s,
        %(_DEPOT_ID)s,
        %(_Nama_Pjpur)s,
        %(_Rekomendasi)s,
        %(_Alasan)s,
        %(_Nominal_Order)s,
        %(_Nominal_Setuju)s,
        %(_Kode_Rcc)s,
        %(_Kode_Depo)s,
        %(_Status_Order)s,
        %(_Status)s,
        %(_Userid)s,
        %(_Bank_Approved)s,
        %(_Pjpur_Approved)s,
        %(_Keterangan)s,
        %(_Lembar)s,
        %(_Lembar_Setuju)s,
        %(_Sumber_Dana)s,
        %(_Status_isi)s,
        %(_keterangan_batal)s,
        %(_servicer)s
            )"""
    #print(query)
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 4. /api/v1/com/master_order_atm/update
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/update", methods=["POST"])
def apiMasterOrderAtmUpdate():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Mesin_Id = ""
    Order_Date = ""
    Due_date = ""
    Ref_Order = ""
    Nama_Bank = ""
    Jenis = ""
    Alamat1 = ""
    Alamat2 = ""
    Alamat3 = ""
    Kode_Pos = ""
    Mata_Uang = ""
    Denom = ""
    DEPOT_ID = ""
    Nama_Pjpur = ""
    Rekomendasi = ""
    Alasan = ""
    Nominal_Order = ""
    Nominal_Setuju = ""
    Kode_Rcc = ""
    Kode_Depo = ""
    Status_Order = ""
    Status = ""
    Userid = ""
    Bank_Approved = ""
    Pjpur_Approved = ""
    Keterangan= ""
    Lembar= ""
    Lembar_Setuju= ""
    Sumber_Dana = ""
    Status_isi = ""
    keterangan_batal = ""
    servicer = ""

    if request.form.get('mesin_id') is not None:
        Mesin_Id = request.form.get('mesin_id')
    if request.form.get('order_date') is not None:
        Order_Date = request.form.get('order_date')
    if request.form.get('due_date') is not None:
        Due_date = request.form.get('due_date')
    if request.form.get('ref_order') is not None:
        Ref_Order = request.form.get('ref_order')
    if request.form.get('nama_bank') is not None:
        Nama_Bank = request.form.get('nama_bank')
    if request.form.get('jenis') is not None:
        Jenis = request.form.get('jenis')
    if request.form.get('alamat1') is not None:
        Alamat1 = request.form.get('alamat1')
    if request.form.get('alamat2') is not None:
        Alamat2 = request.form.get('alamat2')
    if request.form.get('alamat3') is not None:
        Alamat3 = request.form.get('alamat3')
    if request.form.get('kode_pos') is not None:
        Kode_Pos = request.form.get('kode_pos')
    if request.form.get('mata_uang') is not None:
        Mata_Uang = request.form.get('mata_uang')
    if request.form.get('denom') is not None:
        Denom = request.form.get('denom')
    if request.form.get('depot_id') is not None:
        DEPOT_ID = request.form.get('depot_id')
    if request.form.get('nama_pjpur') is not None:
        Nama_Pjpur = request.form.get('nama_pjpur')
    if request.form.get('rekomendasi') is not None:
        Rekomendasi = request.form.get('rekomendasi')
    if request.form.get('alasan') is not None:
        Alasan = request.form.get('alasan')
    if request.form.get('nominal_order') is not None:
        Nominal_Order = request.form.get('nominal_order')
    if request.form.get('nominal_setuju') is not None:
        Nominal_Setuju = request.form.get('nominal_setuju')
    if request.form.get('kode_rcc') is not None:
        Kode_Rcc = request.form.get('kode_rcc')
    if request.form.get('kode_depo') is not None:
        Kode_Depo = request.form.get('kode_depo')
    if request.form.get('status_order') is not None:
        Status_Order = request.form.get('status_order')
    if request.form.get('status') is not None:
        Status = request.form.get('status')
    if request.form.get('userid') is not None:
        Userid = request.form.get('userid')
    if request.form.get('bank_approved') is not None:
        Bank_Approved = request.form.get('bank_approved')
    if request.form.get('pjpur_approved') is not None:
        Pjpur_Approved = request.form.get('pjpur_approved')
    if request.form.get('keterangan') is not None:
        Keterangan = request.form.get('keterangan')
    if request.form.get('lembar') is not None:
        Lembar = request.form.get('lembar')
    if request.form.get('lembar_setuju') is not None:
        Lembar_Setuju = request.form.get('lembar_setuju')
    if request.form.get('sumber_dana') is not None:
        Sumber_Dana = request.form.get('sumber_dana')
    if request.form.get('status_isi') is not None:
        Status_isi = request.form.get('status_isi')
    if request.form.get('keterangan_batal') is not None:
        keterangan_batal = request.form.get('keterangan_batal')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')        


    params = {
        '_Mesin_Id': Mesin_Id,
        '_Order_Date': Order_Date,
        '_Due_date': Due_date,
        '_Ref_Order': Ref_Order,
        '_Nama_Bank': Nama_Bank,
        '_Jenis': Jenis,
        '_Alamat1': Alamat1,
        '_Alamat2': Alamat2,
        '_Alamat3': Alamat3,
        '_Kode_Pos': Kode_Pos,
        '_Mata_Uang': Mata_Uang,
        '_Denom': Denom,
        '_DEPOT_ID': DEPOT_ID,
        '_Nama_Pjpur': Nama_Pjpur,
        '_Rekomendasi': Rekomendasi,
        '_Alasan': Alasan,
        '_Nominal_Order': Nominal_Order,
        '_Nominal_Setuju': Nominal_Setuju,
        '_Kode_Rcc': Kode_Rcc,
        '_Kode_Depo': Kode_Depo,
        '_Status_Order': Status_Order,
        '_Status': Status,
        '_Userid': Userid,
        '_Bank_Approved': Bank_Approved,
        '_Pjpur_Approved': Pjpur_Approved,
	    '_Keterangan': Keterangan,
	    '_Lembar': Lembar,
        '_Lembar_Setuju': Lembar_Setuju,
        '_Sumber_Dana': Sumber_Dana,
        '_Status_isi': Status_isi,
        '_keterangan_batal': keterangan_batal,
        '_servicer': servicer,
    }
    query = """update tbl_master_order_atm set
        Mesin_Id =%(_Mesin_Id)s,
        Order_Date =%(_Order_Date)s,
        Due_date =%(_Due_date)s,
        Ref_Order =%(_Ref_Order)s,
        Nama_Bank =%(_Nama_Bank)s,
        Jenis =%(_Jenis)s,
        Alamat1 =%(_Alamat1)s,
        Alamat2 =%(_Alamat2)s,
        Alamat3 =%(_Alamat3)s,
        Kode_Pos =%(_Kode_Pos)s,
        Mata_Uang =%(_Mata_Uang)s,
        Denom =%(_Denom)s,
        DEPOT_ID =%(_DEPOT_ID)s,
        Nama_Pjpur =%(_Nama_Pjpur)s,
        Rekomendasi =%(_Rekomendasi)s,
        Alasan =%(_Alasan)s,
        Nominal_Order =%(_Nominal_Order)s,
        Nominal_Setuju =%(_Nominal_Setuju)s,
        Kode_Rcc =%(_Kode_Rcc)s,
        Kode_Depo =%(_Kode_Depo)s,
        Status_Order =%(_Status_Order)s,
        Status =%(_Status)s,
        Userid =%(_Userid)s,
        Bank_Approved =%(_Bank_Approved)s,
        Pjpur_Approved =%(_Pjpur_Approved)s,
	    Keterangan =%(_Keterangan)s,
	    Lembar =%(_Lembar)s,
        Lembar_Setuju =%(_Lembar_Setuju)s,
        Sumber_Dana =%(_Sumber_Dana)s,
        Status_isi =%(_Status_isi)s,
        keterangan_batal =%(_keterangan_batal)s,
        servicer =%(_servicer)s
    
        WHERE Ref_Order = %(_Ref_Order)s
        """
    #print(query)
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)
# ============================================================================
# 5. /api/v1/com/master_order_atm/delete
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/delete", methods=["POST"])
def apiMasterOrderAtmDelete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    Id = ""
    if request.form.get('id') is not None:
        Id = request.form.get('id')
    
    params = {
        'Id': Id
    }
    query = """
        Delete FROM tbl_master_order_atm where Id = %(Id)s
    """
    #print(query)
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 1. /api/v1/com/master_order_atm/search

#============================================================================
@api_master_order_atm.route('/api/v1/com/master_order_atm/search', methods=["GET"])
def search_atm():
    
    due_date= ""
    depot_id= ""

    if request.args.get('due_date') is not None:
        due_date = request.args.get('due_date')
    if request.args.get('depot_id') is not None:
        depot_id = request.args.get('depot_id')

    queryWhere = " AND a.due_date like '%"+due_date+"%'  AND a.depot_id like '%"+depot_id+"%'"
    queryWhereb = " AND b.due_date like '%"+due_date+"%'  AND b.depot_id like '%"+depot_id+"%'"




    query = """
       SELECT 
            a.due_date,
            a.mesin_id,
            a.ref_order,
            a.mata_uang,
            a.jenis,
            a.denom,
            a.nominal_order,
	        a.nominal_setuju,
            a.status_order,
            a.depot_id,
	        a.keterangan,
            a.lembar,
            a.order_date,
            a.lembar_setuju,
            a.sumber_dana,
            a.rekomendasi,
           


           (select sum(b.Nominal_Order) as total from tbl_master_order_atm b WHERE
			1=1
            """+queryWhereb+""") as total,
            (select sum(b.Nominal_Setuju) as total_setuju from tbl_master_order_atm b WHERE
			1=1
            """+queryWhereb+""") as total_setuju,
            a.Keterangan,
             a.id
        FROM 
            tbl_master_order_atm a
	WHERE
			1=1
            """+queryWhere+""" ORDER BY a.id DESC
        """

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'Due_date' : row[0].strftime("%Y-%m-%d")
            ,'mesin_id' : str(row[1])
            ,'ref_order' : str(row[2])
            ,'mata_uang' : str(row[3])
            ,'jenis' : str(row[4])
            ,'denom' : str(row[5])
            ,'nominal_order' : row[6]
            ,'nominal_setuju' : row[7]
            ,'status_order' : str(row[8])
            ,'depot_id' : row[9]
            ,'keterangan' : row[10]
            ,'lembar' : row[11]
	        ,'order_date' : row[12].strftime("%Y-%m-%d")
            ,'lembar_setuju' : row[13]
            ,'sumber_dana' : row[14]
            ,'rekomendasi' : row[15]
            ,'total' : row[16]
            ,'total_setuju' : row[17]
            ,'keterangan': row[18]
            ,'id': row[19]



            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)


# ============================================================================
# 4. /api/v1/com/master_order_atm/approveAll
# ============================================================================
@api_master_order_atm.route("/api/v1/com/master_order_atm/approvalAll", methods=["GET"])
def apiMasterOrderAtmApprovalAllb():
    from flask import jsonify
    # Koneksi database
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Ambil parameter 'ref_order'
    ref_order = request.args.get('ref_order', '')

    # Validasi input
    if not ref_order:
        return jsonify({'status': 'failed', 'message': 'Invalid ref_order parameter'}), 400

    # Ubah ref_order menjadi daftar
    ref_order_list = ref_order.split(',')

    # Validasi list
    if not ref_order_list:
        return jsonify({'status': 'failed', 'message': 'Empty ref_order list'}), 400

    # Dynamically construct placeholders for the query
    placeholders = ','.join(['%s'] * len(ref_order_list))

    # Parameterized query
    query = f"""
        UPDATE tbl_master_order_atm 
        SET status_order = 'Ordered', status = '1' 
        WHERE ref_order IN ({placeholders})
    """

    try:
        # Eksekusi query dengan parameter
        mycursor.execute(query, ref_order_list)
        mydb.commit()
        rc = mycursor.rowcount
        status = 'success' if rc > 0 else 'failed'
    except Exception as e:
        # Tangani kesalahan dan rollback
        mydb.rollback()
        return jsonify({'status': 'failed', 'message': str(e)}), 500
    finally:
        # Tutup koneksi database
        mycursor.close()
        mydb.close()

    # Kembalikan respons
    res = {'status': status, 'updated_rows': rc}
    return jsonify(res)
    
# ============================================================================
# 4. /api/v1/com/master_order_atm/approveAllDepo
# ============================================================================
@api_master_order_atm.route("/api/v1/com/master_order_atm/approvalAllDepo", methods=["GET"])
def apiMasterOrderAtmApprovalAllbDepo():
    from flask import jsonify
    # Koneksi database
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Ambil parameter 'ref_order'
    ref_order = request.args.get('ref_order', '')

    # Validasi input
    if not ref_order:
        return jsonify({'status': 'failed', 'message': 'Invalid ref_order parameter'}), 400

    # Ubah ref_order menjadi daftar
    ref_order_list = ref_order.split(',')

    # Validasi list
    if not ref_order_list:
        return jsonify({'status': 'failed', 'message': 'Empty ref_order list'}), 400

    # Dynamically construct placeholders for the query
    placeholders = ','.join(['%s'] * len(ref_order_list))

    # Parameterized query
    query = f"""
        UPDATE tbl_master_order_atm 
        SET status_order = 'Approved', status = '2' 
        WHERE ref_order IN ({placeholders})
    """

    try:
        # Eksekusi query dengan parameter
        mycursor.execute(query, ref_order_list)
        mydb.commit()
        rc = mycursor.rowcount
        status = 'success' if rc > 0 else 'failed'
    except Exception as e:
        # Tangani kesalahan dan rollback
        mydb.rollback()
        return jsonify({'status': 'failed', 'message': str(e)}), 500
    finally:
        # Tutup koneksi database
        mycursor.close()
        mydb.close()

    # Kembalikan respons
    res = {'status': status, 'updated_rows': rc}
    return jsonify(res)

# ============================================================================
# 4. /api/v1/com/master_order_atm/rejectAll
# ============================================================================
@api_master_order_atm.route("/api/v1/com/master_order_atm/rejectAll", methods=["GET"])
def apiMasterOrderAtmRejectAll():
    from flask import jsonify
    # Koneksi database
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Ambil parameter 'ref_order'
    ref_order = request.args.get('ref_order', '')

    # Validasi input
    if not ref_order:
        return jsonify({'status': 'failed', 'message': 'Invalid ref_order parameter'}), 400

    # Ubah ref_order menjadi daftar
    ref_order_list = ref_order.split(',')

    # Validasi list
    if not ref_order_list:
        return jsonify({'status': 'failed', 'message': 'Empty ref_order list'}), 400

    # Dynamically construct placeholders for the query
    placeholders = ','.join(['%s'] * len(ref_order_list))

    # Parameterized query
    query = f"""
        UPDATE tbl_master_order_atm 
        SET status_order = 'Rejected', status = '0' 
        WHERE ref_order IN ({placeholders})
    """

    try:
        # Eksekusi query dengan parameter
        mycursor.execute(query, ref_order_list)
        mydb.commit()
        rc = mycursor.rowcount
        status = 'success' if rc > 0 else 'failed'
    except Exception as e:
        # Tangani kesalahan dan rollback
        mydb.rollback()
        return jsonify({'status': 'failed', 'message': str(e)}), 500
    finally:
        # Tutup koneksi database
        mycursor.close()
        mydb.close()

    # Kembalikan respons
    res = {'status': status, 'updated_rows': rc}
    return jsonify(res)
    
# ============================================================================
# 4. /api/v1/com/master_order_atm/rejectAllDepo
# ============================================================================
@api_master_order_atm.route("/api/v1/com/master_order_atm/rejectAllDepo", methods=["GET"])
def apiMasterOrderAtmRejectAllDepo():
    from flask import jsonify
    # Koneksi database
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Ambil parameter 'ref_order'
    ref_order = request.args.get('ref_order', '')

    # Validasi input
    if not ref_order:
        return jsonify({'status': 'failed', 'message': 'Invalid ref_order parameter'}), 400

    # Ubah ref_order menjadi daftar
    ref_order_list = ref_order.split(',')

    # Validasi list
    if not ref_order_list:
        return jsonify({'status': 'failed', 'message': 'Empty ref_order list'}), 400

    # Dynamically construct placeholders for the query
    placeholders = ','.join(['%s'] * len(ref_order_list))

    # Parameterized query
    query = f"""
        UPDATE tbl_master_order_atm 
        SET status_order = 'Rejected', status = '0' 
        WHERE ref_order IN ({placeholders})
    """

    try:
        # Eksekusi query dengan parameter
        mycursor.execute(query, ref_order_list)
        mydb.commit()
        rc = mycursor.rowcount
        status = 'success' if rc > 0 else 'failed'
    except Exception as e:
        # Tangani kesalahan dan rollback
        mydb.rollback()
        return jsonify({'status': 'failed', 'message': str(e)}), 500
    finally:
        # Tutup koneksi database
        mycursor.close()
        mydb.close()

    # Kembalikan respons
    res = {'status': status, 'updated_rows': rc}
    return jsonify(res)
    
    
# ============================================================================
# 3. /api/v1/com/master_order_atm/insertRoute
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/insertRoute", methods=["POST"])
def apiMasterOrderAtmInsertRoute():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    servicer = ""
    depot_id = ""
    route_name = ""
    custody = ""
    driver = ""
    kendaraan = ""
    security = ""
    nip_security = ""
    custody2 = ""
    

    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('route_name') is not None:
        route_name = request.form.get('route_name')
    if request.form.get('custody') is not None:
        custody = request.form.get('custody')
    if request.form.get('driver') is not None:
        driver = request.form.get('driver')
    if request.form.get('kendaraan') is not None:
        kendaraan = request.form.get('kendaraan')
    if request.form.get('security') is not None:
        security = request.form.get('security')
    if request.form.get('nip_security') is not None:
        nip_security = request.form.get('nip_security')
    if request.form.get('custody2') is not None:
        custody2 = request.form.get('custody2')



    params = {
        '_servicer': servicer,
        '_depot_id': depot_id,
        '_route_name': route_name,
        '_custody': custody,
        '_driver': driver,
        '_kendaraan': kendaraan,
        '_security': security,
        '_nip_security': nip_security,
        '_custody2': custody2,
    }
    query = """insert into tbl_master_route (
        servicer,
        depot_id,
        route_name,
        custody,
        driver,
        kendaraan,
        security,
        nip_security,
        custody2

        )
        values (
        %(_servicer)s,
        %(_depot_id)s,
        %(_route_name)s,
        %(_custody)s,
        %(_driver)s,
        %(_kendaraan)s,
        %(_security)s,
        %(_nip_security)s,
        %(_custody2)s
            )"""
    #print(query)
    mycursor.execute(query, params)
    print(mycursor._executed)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_order_atm/detailRoute
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detailRoute", methods=["POST"])
def apiMasterOrderAtmDetailsRoute():
    id = ""
    
    if request.form.get('id') is not None:
        id = request.form.get('id')
        
    params = {
        '_id': id,
    }
    where = " and id =  %(_id)s"
    
    
    query = getRoute(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'id': row['id'],
                'servicer': row['servicer'],
                'depot_id': row['depot_id'],
                'route_name': row['route_name'],
                'custody': row['custody'],
                'driver': row['driver'],
                'kendaraan': row['kendaraan'],
                'security': row['security'],
                'nip_security': row['nip_security'],
                'custody2': row['custody2'],
                

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)


# ============================================================================
# 5. /api/v1/com/master_order_atm/deleteRoute
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/deleteRoute", methods=["POST"])
def apiMasterOrderAtmDeleteRoute():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    if request.form.get('id') is not None:
        id = request.form.get('id')
    params = {
        'id': id
    }
    query = """
        Delete FROM tbl_master_route where id = %(id)s
    """
    #print(query)
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)
    
    
# ============================================================================
# 5. /api/v1/com/master_order_atm/detailkaskeluar
# ============================================================================    
from flask import request, jsonify
import json

@api_master_order_atm.route("/api/v1/com/master_order_atm/detailkaskeluar", methods=["POST"])
def apiMasterOrderAtmDetailskaskeluar():
    # Ambil array ref_keluar dari request
    ref_keluar_list = request.form.getlist('ref_keluar[]')
    
    if not ref_keluar_list:
        return jsonify({'status': 'failed', 'message': 'No ref_keluar provided'}), 400

    # Buat parameter untuk query
    params = {
        '_Ref_Keluar': tuple(ref_keluar_list),
    }
    
    # Sesuaikan query untuk menangani beberapa ref_keluar
    where = " where Ref_Keluar IN %(_Ref_Keluar)s"
    query = getDetailkaskeluar(where)
    
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'userid': row['UserId'],
                'ref_keluar': row['Ref_Keluar'],
                'bank': row['Bank'],
                'pjpur': row['PJPUR'],
                'vault': row['Vault'],
                'tujuan': row['Tujuan'],
                'denom_id': row['Denom_Id'],
                'kualitas': row['Kualitas'],
                'emisi': row['Emisi'],
                'lembar': row['Lembar'],
                'nominal': row['Nominal'],
                'sts_kas': row['Sts_Kas']
            } for row in myresult
        ]
    
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/master_order_atm/infoPegawai
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/infoPegawai", methods=["POST"])
def apiInfoPegawai():
    
    pegawai = ""
    where = ""
    if request.form.get('pegawai') is not None:
        pegawai = request.form.get('pegawai')   
        
        where += " AND nama =  %(_pegawai)s"
    params = {
        '_pegawai': pegawai,
    }
    query = getPegawai(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_order_atm/infoDriver
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/infoDriver", methods=["POST"])
def apiInfoDriver():
    
    driver = ""
    where = ""
    if request.form.get('driver') is not None:
        driver = request.form.get('driver')   
        
        where += " AND nama =  %(_driver)s"
    params = {
        '_driver': driver,
    }
    query = getPegawai(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)
    
# ============================================================================
# 2. /api/v1/com/master_order_atm/infoKendaraan
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/infoKendaraan", methods=["POST"])
def apiInfoKendaraan():
    
    jenis_kendaraan = ""
    where = ""
    if request.form.get('jenis_kendaraan') is not None:
        jenis_kendaraan = request.form.get('jenis_kendaraan')   
        
        where += " AND jenis_kendaraan =  %(_jenis_kendaraan)s"
    params = {
        '_jenis_kendaraan': jenis_kendaraan,
    }
    query = getKendaraan(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'Status': stat, 'data': myresult}
    item_json = json.dumps(res,default = str)
    return (item_json)

# ============================================================================
# 2. /api/v1/com/master_order_atm/detailAlokasi
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detailAlokasi", methods=["POST"])
def apiMasterOrderAtmDetailsAlokasi():
    Ref_ATM = ""
    
    if request.form.get('ref_atm') is not None:
        Ref_ATM = request.form.get('ref_atm')
        
    params = {
        '_Ref_ATM': Ref_ATM,
    }
    where = " where Ref_ATM =  %(_Ref_ATM)s"
    query = getAutatm(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'due_date': str(row['Due_Date']),
                'tanggal': str(row['Tanggal']),
                'cust_id': row['Cust_ID'],
                'fs_depot_id': row['FS_DEPOT_ID'],
                'crncy_id': row['CRNCY_ID'],
                'actn_id': row['ACTN_ID'],
                'total_amount': row['TOTAL_AMOUNT'],
                'denom_id': row['Denom_Id'],
                'kode_rcc': row['Kode_RCC'],
                'kode_depo': row['Kode_Depo'],
                'jets_sts': row['Jets_sts'],
                'alokasi': row['Alokasi'],
                'funding_source': row['funding_source'],
                'ref_atm': row['Ref_ATM'],
                'pemenuhan': row['Pemenuhan'],
                'uang_angkut': row['Uang_Angkut'],
                'kurang_angkut': row['Kurang_angkut'],
                'tanggal_pengambilan': str(row['tanggal_pengambilan']),
                'sts_sortasi': row['sts_sortasi'],
                'sts_terima': row['Sts_Terima'],
                'ref_order': row['Ref_Order'],
                'mesin_id': row['Mesin_Id']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
    
# ============================================================================
# 2. /api/v1/com/master_order_atm/detailKeluarKas
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detailKeluarKas", methods=["POST"])
def apiMasterOrderAtmDetailsKeluarKas():
    Ref_Keluar = ""
    
    if request.form.get('ref_keluar') is not None:
        Ref_Keluar = request.form.get('ref_keluar')
        
    params = {
        '_Ref_Keluar': Ref_Keluar,
    }
    where = " where Ref_Keluar =  %(_Ref_Keluar)s"
    query = getDetailkaskeluar(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'userid': row['UserId'],
                'ref_keluar': row['Ref_Keluar'],
                'bank': row['Bank'],
                'pjpur': row['PJPUR'],
                'vault': row['Vault'],
                'tujuan': row['Tujuan'],
                'denom_id': row['Denom_Id'],
                'kualitas': row['Kualitas'],
                'emisi': row['Emisi'],
                'lembar': row['Lembar'],
                'nominal': row['Nominal'],
                'sts_kas': row['Sts_Kas']

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)
    
    
# ============================================================================
# 4. /api/v1/com/master_order_atm/update
# ============================================================================

@api_master_order_atm.route("/api/v1/com/master_order_atm/updateRoute", methods=["POST"])
def apiUpdateRoute():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    id = ""
    servicer = ""
    depot_id = ""
    route_name = ""
    custody = ""
    driver = ""
    kendaraan = ""
    security = ""
    nip_security = ""
    custody2 = ""

    if request.form.get('id') is not None:
        id = request.form.get('id')
    if request.form.get('servicer') is not None:
        servicer = request.form.get('servicer')
    if request.form.get('depot_id') is not None:
        depot_id = request.form.get('depot_id')
    if request.form.get('route_name') is not None:
        route_name = request.form.get('route_name')
    if request.form.get('custody') is not None:
        custody = request.form.get('custody')
    if request.form.get('driver') is not None:
        driver = request.form.get('driver')
    if request.form.get('kendaraan') is not None:
        kendaraan = request.form.get('kendaraan')
    if request.form.get('security') is not None:
        security = request.form.get('security')
    if request.form.get('nip_security') is not None:
        nip_security = request.form.get('nip_security')
    if request.form.get('custody2') is not None:
        custody2 = request.form.get('custody2')    

    params = {
        '_id': id,
        '_servicer': servicer,
        '_depot_id': depot_id,
        '_route_name': route_name,
        '_custody': custody,
        '_driver': driver,
        '_kendaraan': kendaraan,
        '_security': security,
        '_nip_security': nip_security,
        '_custody2': custody2
    }
    query = """update tbl_master_route set
        servicer=%(_servicer)s,
        depot_id=%(_depot_id)s,
        route_name=%(_route_name)s,
        custody=%(_custody)s,
        driver=%(_driver)s,
        kendaraan=%(_kendaraan)s,
        security=%(_security)s,
        nip_security=%(_nip_security)s,
        custody2=%(_custody2)s
        where id = %(_id)s"""
    mycursor.execute(query, params)
    mydb.commit()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)
    
    
# ============================================================================
# . /api/v1/com/master_order_atm/detailManifestPengisianAtmPerRoute
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detailManifestPengisianAtmPerRoute", methods=["POST"])
def apiDetailMasterOrderAtmDetailsPengisianAtmPerRoute():
    Route = ""
    
    if request.form.get('route') is not None:
        Route = request.form.get('route')
        
    params = {
        '_Route': Route,
    }
    where = " where moa.route =  %(_Route)s"
    group = " GROUP BY tiac.Referenc_Master"
    query = getDetailMasterOrderAtmManifestPengisianAtmPerRoute(where, group)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    print(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'ref_mnf_order': row['Ref_Mnf_Order'],
                'pegawai': row['Pegawai'],
                'nominal_order': row['Nominal_Order'],
                'nominal_setuju': row['Nominal_Setuju'],
                'nama_depo': row['nama_depo'],
                'nip_pegawai': row['nip_pegawai'],
                'jabatan_pegawai': row['jabatan_pegawai'],
                'foto_pegawai': row['foto_pegawai'],
                'foto_iden_pegawai': row['foto_iden_pegawai'],
                'no_kartu_identitas_pegawai': row['no_kartu_identitas_pegawai'],
                'driver': row['Driver'],
                'nip_driver': row['nip_driver'],
                'jabatan_driver': row['jabatan_driver'],
                'foto_driver': row['foto_driver'],
                'foto_iden_driver': row['foto_iden_driver'],
                'no_kartu_identitas_driver': row['no_kartu_identitas_driver'],
                'security': row['Security'],
                'no_kta': row['No_Kta'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'no_polisi': row['No_Polisi'],
                'sentra_kas': row['sentra_kas'],
                'nama_supervisor': row['nama_supervisor'],
                'nip_supervisor': row['nip_supervisor'],
                'jabatan_supervisor': row['jabatan_supervisor'],
                'foto_supervisor': row['foto_supervisor'],
                'foto_iden_supervisor': row['foto_iden_supervisor'],
                'no_kartu_identitas_supervisor': row['no_kartu_identitas_supervisor'],
                'tid': row['TID'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'nama': row['Nama']


                
                

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)    
    
    
# ============================================================================
# . /api/v1/com/master_order_atm/detailSurattugas
# ============================================================================


@api_master_order_atm.route("/api/v1/com/master_order_atm/detailSurattugas", methods=["POST"])
def apiDetailMasterOrderAtmDetailsSurattugas():
    Route = ""
    
    if request.form.get('route') is not None:
        Route = request.form.get('route')
        
    params = {
        '_Route': Route,
    }
    where = " where route =  %(_Route)s"
    query = getDetailSuratTugas(where)
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, params)
    print(mycursor._executed)
    print(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'tanggal': str(row['Tanggal']),
                'due_date': str(row['Due_date']),
                'ref_order': row['Ref_Order'],
                'ref_mnf_order': row['Ref_Mnf_Order'],
                'pegawai': row['Pegawai'],
                'nominal_order': row['Nominal_Order'],
                'nominal_setuju': row['Nominal_Setuju'],
                'nama_depo': row['nama_depo'],
                'nip_pegawai': row['nip_pegawai'],
                'jabatan_pegawai': row['jabatan_pegawai'],
                'foto_pegawai': row['foto_pegawai'],
                'foto_iden_pegawai': row['foto_iden_pegawai'],
                'no_kartu_identitas_pegawai': row['no_kartu_identitas_pegawai'],
                'driver': row['Driver'],
                'nip_driver': row['nip_driver'],
                'jabatan_driver': row['jabatan_driver'],
                'foto_driver': row['foto_driver'],
                'foto_iden_driver': row['foto_iden_driver'],
                'no_kartu_identitas_driver': row['no_kartu_identitas_driver'],
                'security': row['Security'],
                'no_kta': row['No_Kta'],
                'jenis_kendaraan': row['Jenis_Kendaraan'],
                'no_polisi': row['No_Polisi'],
                'sentra_kas': row['sentra_kas'],
                'nama_supervisor': row['nama_supervisor'],
                'nip_supervisor': row['nip_supervisor'],
                'jabatan_supervisor': row['jabatan_supervisor'],
                'foto_supervisor': row['foto_supervisor'],
                'foto_iden_supervisor': row['foto_iden_supervisor'],
                'no_kartu_identitas_supervisor': row['no_kartu_identitas_supervisor'],
                'tid': row['TID'],
                'alamat1': row['Alamat1'],
                'alamat2': row['Alamat2'],
                'alamat3': row['Alamat3'],
                'nama': row['Nama']


                
                

            } for row in myresult]
    res = {'status': stat, 'data': item_data}
    item_json = json.dumps(res)
    return (item_json)  