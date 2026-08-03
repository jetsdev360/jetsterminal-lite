from flask import Blueprint, redirect, render_template, url_for, session, request
from functools import wraps
from sqlalchemy import text
#from db_config import get_db_ops, SessionOps
from db_config import DB_CONFIG
#from db_config import SessionProc, SessionDoj
from config import Config

import os
import re
import secrets
#import psycopg2
import json
from datetime import datetime

from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector

load_dotenv()

api_kas_masuk_branch_routes = Blueprint('api_kas_masuk_branch_routes', __name__)

def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None



#============================================================================
# 1. /api/v1/atm/kas_keluar
#============================================================================
@api_kas_masuk_branch_routes.route('/api/v1/branch/kas_masuk', methods=["GET"])
def api_branch_retail_kas_masuk():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('fs_depot_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('fs_depot_id')+"'"
    
       
    mydb.commit()
    query = """select
            Due_Date
            ,Tanggal
            ,CUST_ID
            ,FS_DEPOT_ID
            ,CRNCY_ID
            ,ACTN_ID
            ,TOTAL_AMOUNT
            ,DENOM_ID
            ,tipe
            ,Kode_RCC
            ,Kode_Depo
            ,Jets_sts
            ,Alokasi
            ,funding_source
            ,cabang
            ,notes
            ,vault_id
            ,Ref_ATM
            ,Ref_Order
            ,Pemenuhan
            ,Uang_Angkut
            ,Kurang_Angkut
            ,Lembar
            from tbl_grp_aut_branch_c  WHERE 1=1  """+var+""" 
            """
    
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else :
        stat = 'success'
        item_data = [
            {  

            'due_date': str(row[0]),
            'tanggal': str(row[1]),
            'cust_id': row[2],
            'fs_depot_id': row[3],
            'crncy_id': row[4],
            'actn_id': row[5],
            'total_amount': row[6],
            'denom_id': row[7],
            'tipe': row[8],
            'kode_rcc': row[9],
            'kode_depo': row[10],
            'jets_sts': row[11],
            'alokasi': row[12],
            'funding_source': row[13],
            'cabang': row[14],
            'notes': row[15],
            'vault_id': row[16],
            'ref_atm': row[17],
            'ref_order': row[18],
            'pemenuhan': row[19],
            'uang_angkut': row[20],
            'kurang_angkut': row[21],
            'lembar': row[22]
            
            
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)
    
    
    
 
  
#============================================================================
# 2. /api/v1/atm/kas_masuk_detail
#============================================================================
@api_kas_masuk_branch_routes.route('/api/v1/branch/kas_masuk_detail', methods=["GET"])
def api_branch_kas_masuk_detail():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.form.get('fs_depot_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.form.get('fs_depot_id')+"'"
    
    if request.form.get('ref_order') is not None:
        var = var + " AND ref_order='"+request.form.get('ref_order')+"'"
             
    query = """select
            Due_Date
            ,Tanggal
            ,CUST_ID
            ,FS_DEPOT_ID
            ,CRNCY_ID
            ,ACTN_ID
            ,TOTAL_AMOUNT
            ,DENOM_ID
            ,tipe
            ,Kode_RCC
            ,Kode_Depo
            ,Jets_sts
            ,Alokasi
            ,funding_source
            ,cabang
            ,notes
            ,vault_id
            ,Ref_ATM
            ,Ref_Order
            ,Pemenuhan
            ,Uang_Angkut
            ,Kurang_Angkut
            ,Lembar
            from tbl_grp_aut_branch_c  WHERE 1=1 """+var+""" 
            """
    
    print(query)
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else :
        stat = 'success'
        item_data = [
            {            
              'due_date': str(row[0]),
            'tanggal': str(row[1]),
            'cust_id': row[2],
            'fs_depot_id': row[3],
            'crncy_id': row[4],
            'actn_id': row[5],
            'total_amount': row[6],
            'denom_id': row[7],
            'tipe': row[8],
            'kode_rcc': row[9],
            'kode_depo': row[10],
            'jets_sts': row[11],
            'alokasi': row[12],
            'funding_source': row[13],
            'cabang': row[14],
            'notes': row[15],
            'vault_id': row[16],
            'ref_atm': row[17],
            'ref_order': row[18],
            'pemenuhan': row[19],
            'uang_angkut': row[20],
            'kurang_angkut': row[21],
            'lembar': row[22]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)
    
    
    
 
 
#============================================================================
# 3. /api/v1/atm/pindah_vault_insert
#============================================================================
@api_kas_masuk_branch_routes.route('/api/v1/branch/kas_masuk_insert', methods=["POST"])
def api_branch_kas_masuk_insert():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
  
    post_due_date = ''
    post_tanggal = ''
    post_cust_id = ''
    post_fs_depot_id = ''
    post_crncy_id = ''

    post_lembar  = ''
    post_total_amount  = ''
    post_denom_id  = ''
    post_tipe  = ''
    post_kode_rcc  = ''
    post_kode_depo  = ''

    post_funding_source  = ''
    post_cabang  = ''
    post_notes  = '',
    post_vault_id  = ''
    
    post_ref_atm  = ''
    post_ref_order  = '' 
    

    if request.form.get('due_date') is not None:
        post_due_date = request.form.get('due_date')

    if request.form.get('tanggal') is not None:
        post_tanggal = request.form.get('tanggal')

    if request.form.get('cust_id') is not None:
        post_cust_id = request.form.get('cust_id')

    if request.form.get('fs_depot_id') is not None:
        post_fs_depot_id = request.form.get('fs_depot_id')

    if request.form.get('crncy_id') is not None:
        post_crncy_id = request.form.get('crncy_id')

    if request.form.get('total_amount') is not None:
        post_total_amount = request.form.get('total_amount')

    if request.form.get('denom_id') is not None:
        post_denom_id = request.form.get('denom_id')
 
    if request.form.get('tipe') is not None:
        post_tipe = request.form.get('tipe')

    if request.form.get('kode_rcc') is not None:
        post_kode_rcc = request.form.get('kode_rcc')

    if request.form.get('kode_depo') is not None:
        post_kode_depo = request.form.get('kode_depo')

    if request.form.get('alokasi') is not None:
        post_alokasi = request.form.get('alokasi')

    if request.form.get('funding_source') is not None:
        post_funding_source = request.form.get('funding_source')

    if request.form.get('cabang') is not None:
        post_cabang = request.form.get('cabang')

    if request.form.get('notes') is not None:
        post_notes = request.form.get('notes')

    if request.form.get('vault_id') is not None:
        post_vault_id = request.form.get('vault_id')

    if request.form.get('ref_atm') is not None:
        post_ref_atm = request.form.get('ref_atm')

    if request.form.get('ref_order') is not None:
        post_ref_order = request.form.get('ref_order')

    if request.form.get('lembar') is not None:
        post_lembar = request.form.get('lembar')


    query = """INSERT INTO tbl_grp_aut_branch_c (
    due_date,
    tanggal,
    cust_id,
    fs_depot_id,
    crncy_id,
    
    lembar,
    total_amount,
    denom_id,
    tipe,
    kode_rcc,
    kode_depo,
  
    funding_source,
    cabang,
    notes,
    vault_id,
    
    uang_angkut,
    ref_atm,
    ref_order
      
) VALUES (
    '""" + post_due_date + """',
    '""" + post_tanggal + """',
    '""" + post_cust_id + """',
    '""" + post_fs_depot_id + """',
    '""" + post_crncy_id + """',

    '""" + post_lembar + """',
    '""" + post_total_amount + """',
    '""" + post_denom_id + """',
    '""" + post_tipe + """',
    '""" + post_kode_rcc + """',
    '""" + post_kode_depo + """',

    '""" + post_funding_source + """',
    '""" + post_cabang + """',
    '""" + post_notes + """',
    '""" + post_vault_id + """',
    
    '""" + post_total_amount + """',
    '""" + post_ref_atm + """',
    '""" + post_ref_order + """'
    )"""
    print(query)

    mycursor.execute(query)
    mydb.commit()
    #myresult = mycursor.fetchall()
     
    rc = mycursor.rowcount
    
    query = """INSERT into tbl_grp_aut_atm_dev (
                    Due_Date 
                    , Tanggal 
                    , Cust_ID 
                    , FS_DEPOT_ID 
                    , CRNCY_ID 
                    , ACTN_ID 
                    , TOTAL_AMOUNT 
                    , Denom_Id 
                    , Kode_RCC 
                    , Kode_Depo 
                    , Jets_sts 
                    , Alokasi 
                    , funding_source 
                    , Ref_ATM 
                    , Pemenuhan 
                    , Uang_Angkut 
                    , Kurang_angkut 
                    , sts_sortasi 
                    , Sts_Terima 
                    )
                    SELECT 
                    	Due_Date 
	                    , Tanggal 
	                    , Cust_ID 
	                    , FS_DEPOT_ID 
	                    , CRNCY_ID 
	                    , '02' ACTN_ID 
	                    , TOTAL_AMOUNT 
	                    , Denom_Id 
	                    , Kode_RCC 
	                    , Kode_Depo 
	                    , '1' Jets_sts 
	                    , 0 Alokasi 
	                    , 'branch' funding_source 
	                    , Ref_Order as Ref_ATM 
	                    , 'Trip' Pemenuhan 
	                    , Uang_Angkut 
	                    , 0 Kurang_angkut 
	                    , sts_sortasi 
	                    , 2 Sts_Terima 
                    FROM tbl_grp_aut_branch_c tgabc 
                    WHERE ref_order = '""" + post_ref_order + """'"""

    print(query)
    mycursor.execute(query)
    mydb.commit()
    
    
    
    
    
    query = """INSERT INTO tbl_saldo_khasanah_unsorted_branch_trx
                    (
                    	
                    	 bank 
                    	, pjpur 
                    	, vault 
                    	, source 
                    	, ref 
                    	, denom 
                    	, emisi 
                    	, kualitas 
                    	, pcs 
                    	, amount 
                    	, status 
                    	, date_insert 
                    	, user_insert 
                    )
                    SELECT 
                    	 
                    	 Cust_ID as bank 
                    	, FS_DEPOT_ID as pjpur 
                    	, '02' as vault 
                    	, funding_source as source 
                    	, ref_order as ref 
                    	, denom_id as denom 
                    	, '' as emisi 
                    	, '' as kualitas 
                    	, lembar as pcs 
                    	, TOTAL_AMOUNT as amount 
                    	, '' as status 
                    	, null as date_insert 
                    	, '' as user_insert 
                    FROM tbl_grp_aut_branch_c 
                    WHERE ref_order = '""" + post_ref_order + """'"""

    print(query)
    mycursor.execute(query)
    mydb.commit()
    
    
    
    
    
   
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Konversi list menjadi JSON
    res = {
        'status':stat
        }
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
 
 
 
#============================================================================
# 3. /api/v1/atm/pengisian_atm_done
#============================================================================
@api_kas_masuk_branch_routes.route('/api/v1/retail/kas_masuk_done', methods=["POST"])
def api_branch_kas_masuk_done():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('userid'))

        if request.form.get('userid') is not None:
            post_user= request.form.get('userid')
        
        if request.form.get('fs_depot_id') is not None:
            post_fs_depot_id= request.form.get('fs_depot_id')
       
            
        mydb = connect_to_database()
        mycursor = mydb.cursor()

        #=========================================
        #----- 1. pindahkan dari tbl_grp_aut_retail ke tbl_grp_aut_retail_c
        #=========================================
        
        query = """INSERT INTO tbl_grp_aut_branch_c
                        SELECT 
                        due_date
                        , tanggal
                        , cust_id
                        , fs_depot_id
                        , crncy_id
                        , actn_id
                        , total_amount
                        , denom_id
                        , kode_rcc
                        , kode_depo
                        , jets_sts
                        , alokasi
                        , funding_source
                        , '"""+ref+"""' as ref_atm
                        , pemenuhan
                        , uang_angkut
                        , kurang_angkut
                        , tipe
                        , cabang
                        , notes
                        , vault_id
                        , %s as ref_order
                        , lembar
                        FROM tbl_grp_aut_retail WHERE FS_DEPOT_ID  = '"""+post_fs_depot_id+"""'"""
        
        print(query)
        mycursor.execute(query)
        mydb.commit()
            
         #=========================================
        #----- 1. pindahkan dari tbl_grp_aut_retail ke tbl_grp_aut_retail_c
        #=========================================
        
        query = """INSERT INTO tbl_saldo_khasanah_unsorted_retail_trx
                    SELECT 
                       null as id
                    ,  cust_id as bank
                    , fs_depot_id as pjpur 
                    , '02' as vault
                    , funding_source as source 
                    , ref_atm as ref
                    , denom_id  as denom 
                    , '' as emisi
                    , '' as kualitas
                    , lembar as pcs
                    , total_amount as amount
                    , 'kredit' as status 
                    , null as date_insert
                    , null as user_insert
                    FROM tbl_grp_aut_retail WHERE FS_DEPOT_ID  = '"""+post_fs_depot_id+"""'"""
                            
        print(query)
        mycursor.execute(query)
        mydb.commit()
        
        
         #=========================================
        #----- 1. pindahkan dari tbl_grp_aut_retail ke tbl_grp_aut_retail_c
        #=========================================
        
        query = """IDELETE tbl_grp_aut_retail WHERE FS_DEPOT_ID  = '"""+post_fs_depot_id+"""'"""
                            
        print(query)
        mycursor.execute(query)
        mydb.commit()
        
        
        
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'REFERENC_MASTER' : row[0]
            ,'DUE_DATE' : str(row[1])
            ,'STATE_ID' : row[2]
            ,'CUST_id' : row[3]
            ,'FS_DEPOT_ID' : row[4]
            ,'CASHP_ID' : row[5]
            ,'CPTYP_ID' : row[6]
            ,'ACTN_ID' : row[7]
            ,'CRNCY_ID' : row[8]
            ,'TOTAL_AMOUNT' : str(row[9])
            ,'denom_id' : row[10]
            ,'SCHED_ID' : str(row[11])
            ,'Ord_Date' : str(row[12])
            ,'STATE_TIMESTAMP' : str(row[13])
            ,'UserName' : row[14]
            ,'MAX_CAPT'  : row[15]
    
            } for row in myresult]
    
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
    
    
    
    

#============================================================================
# 3. /api/v1/atm/pengisian_atm_done
#============================================================================
@api_kas_masuk_branch_routes.route('/api/v1/retail/kas_masuk_done_x', methods=["POST"])
def api_kas_masuk_done_x():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('userid'))
  

        if request.form.get('userid') is not None:
            post_user= request.form.get('userid')
        
        if request.form.get('ref_keluar') is not None:
            post_ref_keluar= request.form.get('ref_keluar')
       
            
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        
        
        #=========================================
        #----- 0. cek vault 
        #=========================================
        
        # Execute the SQL query
        query = """SELECT  
                    vault 
                    FROM tbl_kas_keluar_atm
                    WHERE 1=1  and ref_keluar='"""+post_ref_keluar+"""' """
                    
        mycursor.execute(query)
        # Fetch all rows and convert to a list of dictionaries
        data_vault = mycursor.fetchall()
        print('----------------------');
        print(data_vault[0][0]);
        
        d = data_vault[0][0]
        vault = d[-2:]
        print(vault);
        if vault == '03' :
            print('Vault Sorted ATM')
            #4. Kurangi Saldo Khasanah
            query = """INSERT INTO tbl_saldo_khasanah_atm_trx(bank
            	, pjpur
            	, vault
            	, source
            	, ref
            	, denom
            	, emisi
            	, kualitas
            	, pcs
            	, amount
            	, status
            	, user_insert) 
            select 
            	  Bank as bank
            	, pjpur as pjpur
            	, '03' as vault
            	, 'kas_keluar' as source
            	, ref_keluar as ref
            	, denom_id as denom
            	, emisi
            	, kualitas
            	, lembar *-1 as pcs
            	, nominal *-1 as amount
            	, 'debit' as status
            	, '' as user_insert
            from tbl_kas_keluar_atm WHERE  ref_keluar = '"""+post_ref_keluar+"""' """
        
            #print(request.form)
            print(query)
            
            #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
            mycursor.execute(query)
            mydb.commit()
    
        elif vault == '04' : 
            #4. Kurangi Saldo Khasanah
            query = """INSERT INTO tbl_saldo_sisa_kas_atm_trx(bank
            	, pjpur
            	, vault
            	, source
            	, ref
            	, denom
            	, emisi
            	, kualitas
            	, pcs
            	, amount
            	, status
            	, user_insert) 
            select 
            	  Bank as bank
            	, pjpur as pjpur
            	, '03' as vault
            	, 'kas_keluar' as source
            	, ref_keluar as ref
            	, denom_id as denom
            	, emisi
            	, kualitas
            	, lembar *-1 as pcs
            	, nominal *-1 as amount
            	, 'debit' as status
            	, '' as user_insert
            from tbl_kas_keluar_atm WHERE  ref_keluar = '"""+post_ref_keluar+"""' """
        
     
            #print(request.form)
            print(query)
            
            #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
            mycursor.execute(query)
            
            mydb = connect_to_database()
            mycursor = mydb.cursor()
        
        query = """UPDATE tbl_kas_keluar_atm SET
                        Sts_kas = '2'
                        WHERE 
                        ref_keluar= '"""+post_ref_keluar+"""'
                    """
            #print(request.form)
            #print(query)

            #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()    
        
        
        
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'REFERENC_MASTER' : row[0]
            ,'DUE_DATE' : str(row[1])
            ,'STATE_ID' : row[2]
            ,'CUST_id' : row[3]
            ,'FS_DEPOT_ID' : row[4]
            ,'CASHP_ID' : row[5]
            ,'CPTYP_ID' : row[6]
            ,'ACTN_ID' : row[7]
            ,'CRNCY_ID' : row[8]
            ,'TOTAL_AMOUNT' : str(row[9])
            ,'denom_id' : row[10]
            ,'SCHED_ID' : str(row[11])
            ,'Ord_Date' : str(row[12])
            ,'STATE_TIMESTAMP' : str(row[13])
            ,'UserName' : row[14]
            ,'MAX_CAPT'  : row[15]
    
            } for row in myresult]
    
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)