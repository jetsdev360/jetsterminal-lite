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

api_kas_keluar_branch_routes = Blueprint('api_kas_keluar_branch_routes', __name__)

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
@api_kas_keluar_branch_routes .route('/api/v1/branch/kas_keluar', methods=["GET"])
def api_branch_kas_keluar():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('pjpur') is not None:
        var = var + " AND PJPUR='"+request.args.get('pjpur')+"'"
    
    if request.args.get('bank') is not None:
        var = var + " AND Bank='"+request.args.get('bank')+"'"
            
    mydb.commit()
    query = """select
            Tanggal
            , UserId
            , Ref_Keluar
            , Bank
            , PJPUR
            , Vault
            , Tujuan
            , Denom_Id
            , Kualitas
            , Emisi
            , Lembar
            , Nominal
            , Sts_Kas
            from tbl_kas_keluar_branch  WHERE 1=1 and sts_kas = '1' """+var+""" 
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
             'tanggal'         : str(row[0])
            ,'userid'          : row[1]
            ,'ref_keluar'      : row[2]
            ,'bank'            : row[3]
            ,'pjpur'           : row[4]
            ,'vault'           : row[5]
            ,'tujuan'          : row[6]
            ,'denom_id'        : row[7]
            ,'kualitas'        : row[8]
            ,'emisi'           : row[9]
            ,'lembar'          : row[10]
            ,'nominal'         : row[11]
            ,'sts_kas'         : row[12]
            
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)
    
    
    
 
 
#============================================================================
# 2. /api/v1/atm/kas_keluar_detail
#============================================================================
@api_kas_keluar_branch_routes .route('/api/v1/branch/kas_keluar_detail', methods=["GET"])
def api_branch_kas_keluar_detail():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('pjpur') is not None:
        var = var + " AND PJPUR='"+request.args.get('pjpur')+"'"
    
    if request.args.get('ref_keluar') is not None:
        var = var + " AND ref_keluar='"+request.args.get('ref_keluar')+"'"
            
    query = """select
            Tanggal
            , UserId
            , Ref_Keluar
            , Bank
            , PJPUR
            , Vault
            , Tujuan
            , Denom_Id
            , Kualitas
            , Emisi
            , Lembar
            , Nominal
            , Sts_Kas
            from tbl_kas_keluar_branch  WHERE 1=1 """+var+""" 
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
             'tanggal'         : str(row[0])
            ,'userid'          : row[1]
            ,'ref_keluar'      : row[2]
            ,'bank'            : row[3]
            ,'pjpur'           : row[4]
            ,'vault'           : row[5]
            ,'tujuan'          : row[6]
            ,'denom_id'        : row[7]
            ,'kualitas'        : row[8]
            ,'emisi'           : row[9]
            ,'lembar'          : row[10]
            ,'nominal'         : row[11]
            ,'sts_kas'         : row[12]
            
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
@api_kas_keluar_branch_routes .route('/api/v1/branch/kas_keluar_insert', methods=["POST"])
def api_branch_kas_keluar_insert():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    if request.form.get('tanggal') is not None:
        post_tanggal          = request.form.get('tanggal')
    
    if request.form.get('userid') is not None:
        userid          = request.form.get('userid')
    
    if request.form.get('ref_keluar') is not None:
        ref_keluar       = request.form.get('ref_keluar')
    
    if request.form.get('bank') is not None:
        bank             = request.form.get('bank')
    
    if request.form.get('pjpur') is not None:
        pjpur            = request.form.get('pjpur')
    
    if request.form.get('vault') is not None:
        vault            = request.form.get('vault')
    
    if request.form.get('tujuan') is not None:
        post_tujuan = request.form.get('tujuan')
    else: 
        post_tujuan = ''
    
    if request.form.get('denom') is not None:
        denom         = request.form.get('denom')
    
    if request.form.get('kualitas') is not None:
        kualitas         = request.form.get('kualitas')
    
    if request.form.get('emisi') is not None:
        emisi            = request.form.get('emisi')
    
    if request.form.get('lembar') is not None:
        lembar           = request.form.get('lembar')
    
    if request.form.get('nominal') is not None:
        nominal          = request.form.get('nominal')
    
    if request.form.get('sts_kas') is not None:
        sts_kas          = request.form.get('sts_kas')
    
    if request.form.get('funding_source') is not None:
        funding_source          = request.form.get('funding_source')
    
    if request.form.get('cabang') is not None:
        cabang          = request.form.get('cabang')
    
    if request.form.get('notes') is not None:
        notes          = request.form.get('notes')
    
    query = """insert into tbl_kas_keluar_branch(tanggal, userid, ref_keluar, bank, pjpur, vault, tujuan, denom_id, kualitas, emisi, lembar, nominal, sts_kas, funding_source, cabang, notes) values(
         '"""+post_tanggal+"""'
        ,'"""+userid+"""'
        ,'"""+ref_keluar+"""'
        ,'"""+bank+"""'
        ,'"""+pjpur+"""'
        ,'"""+vault+"""'
        ,'"""+post_tujuan+"""'
        ,'"""+denom+"""'
        ,'"""+kualitas+"""'
        ,'"""+emisi+"""'
        ,'"""+lembar+"""'
        ,'"""+nominal+"""'
        ,'1'
        ,'"""+funding_source+"""'
        ,'"""+cabang+"""'
        ,'"""+notes+"""'
    )"""
    
    print(query)

    mycursor.execute(query)
    mydb.commit()
    #myresult = mycursor.fetchall()
     
    
     
    print('=============================================>>>>');
    print(vault);
    if vault == '07':
        print('Vault Sorted Branch')
        #4. Kurangi Saldo Khasanah
        query = """INSERT INTO tbl_saldo_khasanah_sorted_branch_trx(bank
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
            , '07' as vault
            , 'kas_keluar' as source
            , ref_keluar as ref
            , denom_id as denom
            , emisi
            , kualitas
            , lembar *-1 as pcs
            , nominal *-1 as amount
            , 'debit' as status
            , '' as user_insert
        from tbl_kas_keluar_branch WHERE  ref_keluar = '"""+ref_keluar+"""' """
        
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
    
    elif vault=='06': 
    
        print('Vault Unsorted Branch')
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
                            , user_insert 
                        )
                        SELECT 
                             
                              Bank as bank
                            , pjpur as pjpur
                            , '07' as vault
                            , 'kas_keluar' as source
                            , ref_keluar as ref
                            , denom_id as denom
                            , emisi
                            , kualitas
                            , lembar *-1 as pcs
                            , nominal *-1 as amount
                            , 'debit' as status
                            , '' as user_insert
                        FROM tbl_kas_keluar_branch
                        WHERE ref_keluar = '""" + ref_keluar + """'"""

        print(query)
        mycursor.execute(query)
        mydb.commit() 
    
    
    



    
    rc = mycursor.rowcount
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
@api_kas_keluar_branch_routes .route('/api/v1/branch/kas_keluar_done', methods=["POST"])
def api_kas_keluar_done():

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
                    FROM tbl_kas_keluar_branch
                    WHERE 1=1  and ref_keluar='"""+post_ref_keluar+"""' """
                    
        mycursor.execute(query)
        # Fetch all rows and convert to a list of dictionaries
        data_vault = mycursor.fetchall()
        print('----------------------');
        print(data_vault[0][0]);
        
        d = data_vault[0][0]
        vault = d[-2:]
        print(vault);
        
        print('Vault Sorted ATM')
        #4. Kurangi Saldo Khasanah
        query = """INSERT INTO tbl_saldo_khasanah_sorted_branch_trx(bank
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
        from tbl_kas_keluar_branch WHERE  ref_keluar = '"""+post_ref_keluar+"""' """
        
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()


        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        
        
        
        
        query = """UPDATE tbl_kas_keluar_branch SET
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