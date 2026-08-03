from flask import Blueprint, redirect, render_template, url_for, session, request
from datetime import datetime
from dotenv import load_dotenv

from db_config import DB_CONFIG

import logging
import os
import json
import mysql.connector

load_dotenv()

api_report_routes = Blueprint('api_report_routes', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None



## Report jet Terminal
#============================================================================
# 1. /api/v1/report/order_pengisian_atm
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/order_pengisian_atm', methods=["GET"])
def report_order_pengisian_atm():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')
   
    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')+ ' 00:00:00'
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')+ ' 23:59:59'

    # queryWhere = " AND a.Order_Date >= '"+from_date+" 00:00:00' AND  a.Order_Date <= '"+to_date+" 23:59:59'"
    queryWhere = " AND a.Order_Date >= ? AND  a.Order_Date <= ? "
    val = list()
    val.append(from_date)
    val.append(to_date)
    
    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')
    

    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        # var_s_pjpur = " AND a.DEPOT_ID = '"+request.args.get('pjpur')+"'"
        queryWhere +=  "AND a.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            # var_s_depot= " AND m.depot_id = '"+request.args.get('s_depot')+"'"
            queryWhere += " AND m.depot_id = ? "
            val.append(request.args.get('s_depot'))
            
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            # var_s_kd_rcc = " AND m.kode_rcc = '"+request.args.get('s_kd_rcc')+"'"
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('s_kd_rcc'))
        else :
            # var_s_kd_rcc = " AND m.kode_rcc = '"+request.args.get('kd_rcc')+"'"
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('kd_rcc'))
    
        if request.args.get('s_servicer') not in ['all', '']:
            # var_s_servicer = " AND m.servicer = '"+request.args.get('s_servicer')+"'"
            queryWhere += " AND m.servicer = ? "
            val.append(request.args.get('s_servicer'))
    
    
    query = """
        SELECT 
            a.Order_Date 		AS Tanggal,
            a.Due_date 			AS Due_date,
		    a.Ref_Order			AS Referensi,

            a.Mesin_Id 			AS Cashpoint_id,
            b.Merk 				AS Merk_mesin,
            a.DEPOT_ID  		AS Pjpur,

            a.Mata_Uang			AS Currency,
            a.Denom				AS Denominasi,
            a.Lembar			AS Lembar,

            a.Nominal_Order	    AS Nominal,
            a.Status_Order		AS Status
        FROM 
            tbl_master_order_atm  a 
        JOIN 
            tbl_master_mesin b ON a.Mesin_Id = b.Cashpoint_id
        LEFT JOIN 
    	    tbl_mapping_pjpur m ON m.DEPOT_ID = a.DEPOT_ID       
        WHERE
			1=1
            """+queryWhere+""" 
        ORDER BY  a.Order_Date DESC
            """

    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Due_date' : row[1].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[2])

            ,'Cashpoint_id' : str(row[3])
            ,'Merk_mesin' : str(row[4])
            ,'PJPUR' : str(row[5])

            ,'Currency' : str(row[6])
            ,'Denominasi' : str(row[7])
            ,'Lembar' : str(row[8])

            ,'Nominal' : str(row[9])
            ,'Status' : str(row[10])
            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}

    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 2. /api/v1/report/persetujuan_order_pengisian_atm
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/persetujuan_order_pengisian_atm', methods=["GET"])
def report_persetujuan_order_pengisian_atm():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')+ ' 00:00:00'
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')+ ' 23:59:59'

    queryWhere = " AND a.Order_Date >= ? AND  a.Order_Date <= ? "
    val = list()
    val.append(from_date)
    val.append(to_date)

    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')


    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        querywhere += " AND a.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            queryWhere= " AND m.depot_id = ? "
            val.append(request.args.get('s_depot'))
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            querywhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('s_kd_rcc'))
        else :
            querywhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('kd_rcc'))

        if request.args.get('s_servicer') not in ['all', '']:
            querywhere += " AND m.servicer = ? "
            val.append(request.args.get('s_servicer'))

    
    query = """
    SELECT 
        a.Order_Date 		AS Tanggal,
        a.Due_date 			AS Due_date,
        a.Ref_Order			AS Referensi,
            
        a.Mesin_Id 			AS Cashpoint_id,
        b.Merk 				AS Merk_mesin,
        a.DEPOT_ID		    AS Pjpur,
        
        a.Mata_Uang			AS Currency,
        a.Denom				AS Denominasi,
        a.Lembar			AS Lembar_awal,
        
        a.Nominal_Order	    AS Nominal_awal,
        a.Nominal_Setuju DIV a.Denom   AS Lembar_disetujui,
        a.Nominal_Setuju	AS Nominal_disetujui,

        a.Status_Order		AS Status
    FROM 
        tbl_master_order_atm  a 
    JOIN 
        tbl_master_mesin b ON a.Mesin_Id = b.Cashpoint_id
    LEFT JOIN 
        tbl_mapping_pjpur m ON m.DEPOT_ID = a.DEPOT_ID       
    WHERE
        1=1
        """+queryWhere+"""
    ORDER BY 
        a.Order_Date DESC
        """
            # AND a.status = 2

    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Due_date' : row[1].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[2])

            ,'Cashpoint_id' : str(row[3])
            ,'Merk_mesin' : str(row[4])
            ,'PJPUR' : str(row[5])

            ,'Currency' : str(row[6])
            ,'Denominasi' : str(row[7])
            ,'Lembar_awal' : str(row[8])

            ,'Nominal_awal' : str(row[9])
            ,'Lembar_disetujui' : str(row[10])
            ,'Nominal_disetujui' : str(row[11])
            
            ,'Status' : str(row[12])

            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)



#============================================================================
# 3. /api/v1/report/terima_order_pengisian_atm
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/terima_order_pengisian_atm', methods=["GET"])
def report_terima_order_pengisian_atm():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')+ ' 00:00:00'
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')+ ' 23:59:59'

    queryWhere = " AND a.Order_Date >= ? AND  a.Order_Date <= ? "
    val = list()
    val.append(from_date)
    val.append(to_date)

    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')

    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        querywhere += " AND a.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            queryWhere= " AND m.depot_id = ? "
            val.append(request.args.get('s_depot'))
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            querywhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('s_kd_rcc'))
        else :
            querywhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('kd_rcc'))

        if request.args.get('s_servicer') not in ['all', '']:
            querywhere += " AND m.servicer = ? "
            val.append(request.args.get('s_servicer'))

    
    query = """
        SELECT 
            a.Order_Date 		AS Tanggal,
            a.Due_date 			AS Due_date,
            a.Ref_Order			AS Referensi,
                
            a.Mesin_Id 			AS Cashpoint_id,
            b.Merk 				AS Merk_mesin,
            a.DEPOT_ID		AS Pjpur,
            
            a.Mata_Uang			AS Currency,
            a.Denom				AS Denominasi,
            a.Nominal_Setuju DIV a.Denom   AS Lembar_disetujui,

            a.Nominal_Setuju	AS Nominal_disetujui,
            a.Status_Order		AS Status
        FROM 
            tbl_master_order_atm  a 
        JOIN 
            tbl_master_mesin b ON a.Mesin_Id = b.Cashpoint_id
        LEFT JOIN 
            tbl_mapping_pjpur m ON m.DEPOT_ID = a.DEPOT_ID       
        WHERE
            1=1
            """+queryWhere+"""
        ORDER BY 
            a.Order_Date DESC
            """
            # AND a.status = 3


    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Due_date' : row[1].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[2])

            ,'Cashpoint_id' : str(row[3])
            ,'Merk_mesin' : str(row[4])
            ,'PJPUR' : str(row[5])

            ,'Currency' : str(row[6])
            ,'Denominasi' : str(row[7])
            ,'Lembar_disetujui' : str(row[8])

            ,'Nominal_disetujui' : str(row[9])
            ,'Status' : str(row[10])

            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)


#============================================================================
# 4. /api/v1/report/manifest_pengisian_atm
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/manifest_pengisian_atm', methods=["GET"])
def report_manifest_pengisian_atm():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')+ ' 00:00:00'
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')+ ' 23:59:59'

    queryWhere = " AND a.Tanggal >= ? AND  a.Tanggal <= ? "
    val = list()
    val.append(from_date)
    val.append(to_date)

    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')
    

    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        querywhere += " AND c.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            queryWhere= " AND m.depot_id = ? "
            val.append(request.args.get('s_depot'))
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            querywhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('s_kd_rcc'))
        else :
            querywhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('kd_rcc'))

        if request.args.get('s_servicer') not in ['all', '']:
            querywhere += " AND m.servicer = ? "
            val.append(request.args.get('s_servicer'))

    
    query = """
    SELECT 
        a.Tanggal 			AS Tanggal,
        a.Due_date			AS Due_date,
        a.Ref_Mnf_Order	    AS Referensi,
            
        c.Mesin_Id 			AS Cashpoint_id,
        b.Merk				AS Merk_mesin,
        c.DEPOT_ID		    AS Pjpur,
            
        c.Mata_Uang			AS Currency,
        c.Denom				AS Denominasi,
        c.Nominal_Setuju	AS Nominal_disetujui,
        
        a.pegawai		AS Custodian,
        a.NIP_Pegawai		AS Nip_custodian,
        a.Driver			AS Driver,
        
        a.SIM_Driver		AS Nip_driver,
        a.`Security`		AS Petugas_keamanan,
        a.No_Kta			AS Kartu_tanda_anggota,
        a.Jenis_Kendaraan   AS Kendaraan,
        
        a.No_Polisi			AS No_kendaraan
      
	FROM 
		tbl_manifest_order_atm a
	JOIN
		tbl_master_order_atm c ON a.Ref_Order=c.Ref_Order
	JOIN 
      tbl_master_mesin b ON c.Mesin_Id = b.Cashpoint_id
    LEFT JOIN 
        tbl_mapping_pjpur m ON m.DEPOT_ID = c.DEPOT_ID       
    WHERE
        1=1
        """+queryWhere+""" 
    ORDER BY 
        a.Tanggal DESC
        """
            # AND a.status = 3


    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tanggal' : row[0].strftime("%Y-%m-%d")
            ,'Due_date' : row[1].strftime("%Y-%m-%d")
            ,'Referensi' : str(row[2])

            ,'Cashpoint_id' : str(row[3])
            ,'Merk_mesin' : str(row[4])
            ,'PJPUR' : str(row[5])

            ,'Currency' : str(row[6])
            ,'Denominasi' : str(row[7])
            ,'Nominal_disetujui' : str(row[8])

            ,'Custodian' : str(row[9])
            ,'Nip_custodian' : str(row[10])
            ,'Driver' : str(row[11])

            ,'Nip_driver' : str(row[12])
            ,'Petugas_keamanan' : str(row[13])
            ,'Kartu_tanda_anggota' : str(row[14])

            ,'Kendaraan' : str(row[15])
            ,'No_kendaraan' : str(row[16])

            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)




#============================================================================
# 4. /api/v1/report/rekomendasi_pengisian_atm
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_report_routes.route('/api/v1/report/rekomendasi_pengisian_atm', methods=["GET"])
def report_rekomendasi_pengisian_atm():
 
    from_date   = datetime.today().strftime('%Y-%m-%d')
    to_date     = datetime.today().strftime('%Y-%m-%d')

    if request.args.get('from_date') is not None:
        from_date = request.args.get('from_date')+ ' 00:00:00'
    
    if request.args.get('to_date') is not None:
        to_date = request.args.get('to_date')+ ' 23:59:59'

    queryWhere = " AND a.due_date >= ? AND  a.due_date <= ? "
    val = list()
    val.append(from_date)
    val.append(to_date)

    posisi = ""
    if request.args.get('posisi') is not None:
        posisi = request.args.get('posisi')
        
    if request.args.get('tid') not in ['all', '']:
        queryWhere += " AND a.cashp_id = ? "
        val.append(request.args.get('tid'))
    

    if posisi =='PJPUR':
        # Pjpur melihat hanya punya pjpur sendiri
        queryWhere += " AND b.DEPOT_ID = ? "
        val.append(request.args.get('pjpur'))
    
    elif posisi =='DEPO':   
        # Bank pakai filter
        if request.args.get('s_depot') not in ['all', '']:
            queryWhere+= " AND m.depot_id = ? "
            val.append(request.args.get('s_depot'))
            
        if  request.args.get('s_kd_rcc') not in ['all', '']:
            queryWhere +=" AND m.kode_rcc = ? "
            val.append(request.args.get('s_kd_rcc'))
        else :
            queryWhere += " AND m.kode_rcc = ? "
            val.append(request.args.get('kd_rcc'))

        if request.args.get('s_servicer') not in ['all', '']:
            queryWhere += " AND m.servicer = ? "
            val.append(request.args.get('s_servicer'))

    
    query = """
    SELECT 
        a.cashp_id 			AS Tid,
        a.crncy_id          AS Currency,
        a.due_date          AS Due_date,

        a.referenc          AS Referenc,
        b.Depot             AS Pjpur,
        a.total_amount      AS Total_amount
    FROM
        joc_recomtot  a 
    JOIN 
        tbl_master_mesin b ON a.cashp_id = b.Cashpoint_id
    LEFT JOIN 
        tbl_mapping_pjpur m ON m.DEPOT_ID = b.DEPOT_ID 
        
    WHERE
        1=1
        """+queryWhere+""" 
    ORDER BY 
        a.due_date DESC
        """
    # logging.warning(query)
    
    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
            'Tid' : str(row[0])
            ,'Currency' : str(row[1])
            ,'Due_date' : str(row[2])

            ,'Referenc' : str(row[3])
            ,'Pjpur' : str(row[4])
            ,'Total_amount' : str(row[5])
            } for row in myresult]
        
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)



#============================================================================
# 4. /api/v1/get_depot
#============================================================================
@api_report_routes.route('/api/v1/report/get_tid', methods=["GET"])
def notif_get_tid():
    val = list()

    query_where= ''
    if request.args.get('servicer') not in (None , '','-'):
        query_where = "AND a.servicer = ? "
        val.append(request.args.get('servicer'))

    elif request.args.get('kd_rcc') not in (None , '','-'):
        query_where = "AND a.kode_rcc = ? "
        val.append(request.args.get('kd_rcc'))

    else:
        item_json = json.dumps({'status':"success", 'data':[]})
        return (item_json)

    query = """
        SELECT 
            DISTINCT (b.Cashpoint_id) 
        FROM 
            tbl_mapping_pjpur a
            JOIN tbl_master_mesin b ON a.depot_id = b.depot_id
        
        WHERE 1=1 
    """ + query_where +"""
        Order by b.Cashpoint_id ASC ; 
    """
    # logging.warning(query)
    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
           'id' : str(row[0]),
           'val' : str(row[0]) 
            } for row in myresult]

    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)


#============================================================================
# 4. /api/v1/forcasting_atm
#============================================================================
@api_report_routes.route('/api/v1/forcasting_atm', methods=["GET"])
def forcasting_atm():
    val = list()

    # query_where= ''
    # if request.args.get('servicer') not in (None , '','-'):
    #     query_where = "AND a.servicer = ? "
    #     val.append(request.args.get('servicer'))

    # elif request.args.get('kd_rcc') not in (None , '','-'):
    #     query_where = "AND a.kode_rcc = ? "
    #     val.append(request.args.get('kd_rcc'))

    # else:
    #     item_json = json.dumps({'status':"success", 'data':[]})
    #     return (item_json)

    query = """
        SELECT 
            tid,
            lokasi,
            pjpur,
            bank,

            h7,
            h6,
            h5,
            h4,
            h3,
            h2,
            h1,

            amount_last_cash_in,
            date_last_cash_in,
            saldo_awal_hari,

            tartun_forcast_hari_ini,
            persen_saldo_forcast,
            tartun_actual_hari_ini,

            persen_saldo_actual,
            info,
            saldo_awal_forcast_besok,

            tartun_forcast_besok,
            persen_saldo_forcast_besok,
            keterangan,

            rekomendasi_pengisian,
            amount_pengisian

        FROM 
            tbl_forcasting_tid
        ORDER BY
            create_on desc
        LIMIT 8
        ;
    """
    # logging.warning(query)
    rc = 0
    try:
        mydb = connect_to_database()
        mycursor = mydb.cursor(prepared=True)
        mycursor.execute(query,tuple(val))
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
        
        mydb.commit()
    finally:
        if 'mycursor' in locals() and mycursor:
            mycursor.close()
        if 'mydb' in locals() and mydb and mydb.is_connected():
            mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
        item_data = [{
           'TID' : str(row[0]),
           'Lokasi' : str(row[1]),
           'PJPUR' : str(row[2]),
           'Bank' : str(row[3]),

           'H7' : str(row[4]),
           'H6' : str(row[5]),
           'H5' : str(row[6]),
           'H4' : str(row[7]),
           'H3' : str(row[8]),
           'H2' : str(row[9]),
           'H1' : str(row[10]),

           'AmountLastCashIn' : str(row[11]),
           'DateLastCashIn' : str(row[12]),
           'SaldoAwalHari' : str(row[13]),

           'TartunForcastHariIni' : str(row[14]),
           'PersenSaldoForcast' : str(row[15]),
           'TartunActualHariIni' : str(row[16]),

           'PersenSaldoActual' : str(row[17]),
           'Info' : str(row[18]),
           'SaldoAwalForcastBesok' : str(row[19]),

           'TartunForcastBesok' : str(row[20]),
           'PersenSaldoForcastBesok' : str(row[21]),
           'Keterangan' : str(row[22]),

           'RekomendasiPengisian' : str(row[23]),
           'AmountPengisian' : str(row[24]),
           
            } for row in myresult]

    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)
