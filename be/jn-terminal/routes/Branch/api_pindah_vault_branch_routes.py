from flask import Blueprint, redirect, render_template, url_for, session, request
from functools import wraps
from sqlalchemy import text
#from db_config import get_db_ops, SessionOps
#from db_config import SessionProc, SessionDoj
from db_config import DB_CONFIG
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

api_pindah_vault_branch_routes = Blueprint('api_pindah_vault_branch_routes', __name__)

def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None



#============================================================================
# 1. /api/v1/atm/pindah_vault_list
#============================================================================
@api_pindah_vault_branch_routes.route('/api/v1/branch/pindah_vault', methods=["GET"])
def api_branch_pindah_vault():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('dept1_id') is not None:
        var = var + " AND a.fs_depot_id='"+request.args.get('pjpur')+"'"
    
    if request.args.get('bank') is not None:
        var = var + " AND a.cust_id='"+request.args.get('bank')+"'"
            
    
    query = """SELECT 
        Ref_pindah
        , Tanggal
        , Jam
        , VAULTID1
        , VAULTID2
        , CRNCY_ID
        , BANK
        , DEPO
        , DENOM
        , TYPE
        , EMISI
        , LEMBAR
        , NOMINAL
        , Userid
        , UserSvr
        , Kualitas
        FROM tbl_pindah_vault_atm WHERE 1=1 """+var+""" 
    """
    
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    mydb.close()
    rc = mycursor.rowcount

    if rc == 0 :
        stat = 'failed'
        item_data = []
    else :
        stat = 'success'
        item_data = [
            {            
            'ref_pindah'   : row[0]
            ,'tanggal'          : row[1]
            ,'jam'          : row[2]
            ,'vaultid1'           : row[3]
            ,'vaultid2'          : row[4]
            ,'crncy_id'          : str(row[5])
            ,'bank'          : str(row[6])
            ,'depo'          : row[7]
            ,'denom'   : str(row[8])
            ,'type'      : row[9]
            ,'emisi'       : row[10]
            ,'lembar'          : row[11]
            ,'nominal'           : row[12]
            ,'userid'          : row[13]
            ,'usersvr'          : row[14]
            ,'kualitas'          : row[15]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
    
    
    
    

#============================================================================
# 1. /api/v1/atm/pindah_vault_list
#============================================================================
@api_pindah_vault_branch_routes.route('/api/v1/branch/pindah_vault_pjpur', methods=["GET"])
def api_branch_pindah_vault_pjpur():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('pjpur') is not None:
        var = var + " AND a.fs_depot_id='"+request.args.get('pjpur')+"'"
    
    if request.args.get('bank') is not None:
        var = var + " AND a.cust_id='"+request.args.get('bank')+"'"
            
    
    query = """SELECT 
        Ref_pindah
        , Tanggal
        , Jam
        , VAULTID1
        , VAULTID2
        , CRNCY_ID
        , BANK
        , DEPO
        , DENOM
        , TYPE
        , EMISI
        , LEMBAR
        , NOMINAL
        , Userid
        , UserSvr
        , Kualitas
        FROM tbl_pindah_vault_atm WHERE 1=1 AND (UserSvr is null or UserSvr='')"""+var+""" 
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
            'ref_pindah'   : row[0]
            ,'tanggal'          : row[1]
            ,'jam'          : row[2]
            ,'vaultid1'           : row[3]
            ,'vaultid2'          : row[4]
            ,'crncy_id'          : str(row[5])
            ,'bank'          : str(row[6])
            ,'depo'          : row[7]
            ,'denom'   : str(row[8])
            ,'type'      : row[9]
            ,'emisi'       : row[10]
            ,'lembar'          : row[11]
            ,'nominal'           : row[12]
            ,'userid'          : row[13]
            ,'usersvr'          : row[14]
            ,'kualitas'          : row[15]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)
    
 
 
#============================================================================
# 2. /api/v1/atm/pindah_vault_detail
#============================================================================
@api_pindah_vault_branch_routes.route('/api/v1/branch/pindah_vault_detail', methods=["GET"])
def api_branch_pindah_vault_detail():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    ref_pindah = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('ref_pindah') is not None:
        ref_pindah =request.args.get('ref_pindah')
    
    print(ref_pindah)
    query = """SELECT 
          Ref_pindah
        , Tanggal
        , Jam
        , VAULTID1
        , VAULTID2
        , CRNCY_ID
        , BANK
        , DEPO
        , DENOM
        , TYPE
        , EMISI
        , LEMBAR
        , NOMINAL
        , Userid
        , UserSvr
        , Kualitas
        FROM tbl_pindah_vault_atm WHERE ref_pindah='"""+ref_pindah+"""'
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
            'ref_pindah'   : row[0]
            ,'tanggal'     : row[1]
            ,'jam'         : row[2]
            ,'vaultid1'    : row[3]
            ,'vaultid2'    : row[4]
            ,'crncy_id'    : str(row[5])
            ,'bank'        : str(row[6])
            ,'depo'        : row[7]
            ,'denom'       : str(row[8])
            ,'type'        : row[9]
            ,'emisi'       : row[10]
            ,'lembar'      : row[11]
            ,'nominal'     : row[12]
            ,'userid'      : row[13]
            ,'usersvr'     : row[14]
            ,'kualitas'    : row[15]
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
@api_pindah_vault_branch_routes.route('/api/v1/branch/pindah_vault_insert', methods=["POST"])
def api_branch_pindah_vault_insert():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    ref_pindah  = request.form.get('ref_pindah')
    tanggal     = request.form.get('tanggal')
    jam         = request.form.get('jam')
    vaultid1    = request.form.get('vaultid1')
    vaultid2    = request.form.get('vaultid2')
    crncy_id    = request.form.get('crncy_id')
    bank        = request.form.get('bank')
    depo        = request.form.get('depo')
    denom       = request.form.get('denom')
    type        = request.form.get('type')
    emisi       = request.form.get('emisi')
    lembar      = request.form.get('lembar')
    nominal     = request.form.get('nominal')
    userid      = request.form.get('userid')
    usersvr     = request.form.get('usersvr')
    kualitas    = request.form.get('kualitas')
    
    query = """insert into tbl_pindah_vault_atm values(
        '"""+ref_pindah+"""'
        ,'"""+str(tanggal)+"""'
        ,'"""+str(jam)+"""'
        ,'"""+vaultid1+"""'
        ,'"""+vaultid2+"""'
        ,'"""+crncy_id+"""'
        ,'"""+bank+"""'
        ,'"""+depo+"""'
        ,'"""+denom+"""'
        ,'"""+type+"""'
        ,'"""+emisi+"""'
        ,'"""+lembar+"""'
        ,'"""+nominal+"""'
        ,'"""+userid+"""'
        ,''
        ,'"""+kualitas+"""'
    )"""
    
    print(query)

    mycursor.execute(query)
    mydb.commit()
    #myresult = mycursor.fetchall()
    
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
@api_pindah_vault_branch_routes.route('/api/v1/branch/pindah_vault_done', methods=["POST"])
def api_branch_pindah_vault_done():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('user'))
  

        if request.form.get('user') is not None:
            post_user= request.form.get('user')
        
        if request.form.get('ref_pindah') is not None:
            post_ref_pindah= request.form.get('ref_pindah')
    
        if request.form.get('pjpur') is not None:
            post_pjpur= request.form.get('pjpur')
    
            
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        #=========================================
        #----- 0. cek vault 
        #=========================================
        
        # Execute the SQL query
        query = """SELECT  
                    vaultid1,vaultid2
                    FROM tbl_pindah_vault_atm
                    WHERE 1=1  and ref_pindah='"""+post_ref_pindah+"""' """
                    
        mycursor.execute(query)
        # Fetch all rows and convert to a list of dictionaries
        data_vault = mycursor.fetchall()
        print('----------------------');
        print(data_vault[0][0]);
        
        d = data_vault[0][0]
        vault = d[-2:]
        print(vault);
        
        
    
        if vault=='07':
            #4. Kurangi Sisa Kas ATM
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
                    bank
                , depo as pjpur
                , '03' as vault
                , 'pindah_vault' as source
                , ref_pindah as ref
                , denom as denom
                , emisi
                , kualitas
                , lembar *-1 as pcs
                , nominal *-1 as amount
                , 'kredit' as status
                , '"""+post_user+"""' as user_insert
            from tbl_pindah_vault_atm WHERE  ref_pindah='"""+post_ref_pindah+"""' """
         
         
            
         
            #print(request.form)
            print(query)
            
            #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
            mycursor.execute(query)
            mydb.commit()
        
        
        
            print('Vault Sorted ATM')
            #5. Tambah Saldo Khasanah
            query = """INSERT INTO tbl_saldo_khasanah_sorted_retail_trx(bank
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
                bank
                , depo as pjpur
                , '03' as vault
                , 'pindah_vault' as source
                , ref_pindah as ref
                , denom as denom
                , emisi
                , kualitas
                , lembar *+1 as pcs
                , nominal *+1 as amount
                , 'debit' as status
                , '"""+post_user+"""' as user_insert
            from tbl_pindah_vault_atm WHERE  ref_pindah='"""+post_ref_pindah+"""' """
            
            #print(request.form)
            print(query)
            
            #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
            mycursor.execute(query)
            mydb.commit()
            
        
        elif vault=='02':
            #4. Kurangi Sisa Kas ATM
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
                    bank
                , depo as pjpur
                , '03' as vault
                , 'pindah_vault' as source
                , ref_pindah as ref
                , denom as denom
                , emisi
                , kualitas
                , lembar  as pcs
                , nominal  as amount
                , 'kredit' as status
                , '"""+post_user+"""' as user_insert
            from tbl_pindah_vault_atm WHERE  ref_pindah='"""+post_ref_pindah+"""' """
         
         
            
         
            #print(request.form)
            print(query)
            
            #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
            mycursor.execute(query)
            mydb.commit()
        
        
        
            print('Vault Sorted ATM')
            #5. Tambah Saldo Khasanah
            query = """INSERT INTO tbl_saldo_khasanah_sorted_retail_trx(bank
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
                bank
                , depo as pjpur
                , '03' as vault
                , 'pindah_vault' as source
                , ref_pindah as ref
                , denom as denom
                , emisi
                , kualitas
                , lembar *-1 as pcs
                , nominal *-1 as amount
                , 'debit' as status
                , '"""+post_user+"""' as user_insert
            from tbl_pindah_vault_atm WHERE  ref_pindah='"""+post_ref_pindah+"""' """
            
            #print(request.form)
            print(query)
            
            #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
            mycursor.execute(query)
            mydb.commit()
            

        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        #=========================================
        #----- 1. ubah tbl_pindah_vault_atm menjadi 2
        #=========================================
        query = """UPDATE tbl_pindah_vault_atm SET UserSvr = '"""+post_user+"""' WHERE ref_pindah = '"""+post_ref_pindah+"""' """

        #print(request.form)
        print(query)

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