from flask import Blueprint, redirect, render_template, url_for, session, request
from functools import wraps
from sqlalchemy import text

import os
import re
import secrets
#import psycopg2
import json
from datetime import datetime

from db_config import DB_CONFIG

from werkzeug.utils import secure_filename
import logging
import os
from dotenv import load_dotenv
from pytz import timezone
import mysql.connector

load_dotenv()

api_pengisian_routes = Blueprint('api_pengisian_routes', __name__)

def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

#============================================================================
# 1. /api/v1/atm/pengisian_atm
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_atm', methods=["GET"])
def pengisian_atm():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('pjpur') is not None:
        var = var + " AND a.fs_depot_id='"+request.args.get('pjpur')+"'"
    
    if request.args.get('bank') is not None:
        var = var + " AND a.cust_id='"+request.args.get('bank')+"'"
            

    mydb.commit()
    
    query = """SELECT a.*,b.Jets_isi_ATM FROM f_jb_atm_data a 
    LEFT JOIN f_jb_cust_fld b
    ON a.referenc_master = b.referenc_master
    WHERE 
    a.state_id = 'PACKAGING' and a.actn_id='02' and (b.Jets_isi_ATM = '' OR b.Jets_isi_ATM is NULL) """+var+""" 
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
            'referenc_master'   : row[0]
            ,'cashp_id'          : row[1]
            ,'cptyp_id'          : row[2]
            ,'actn_id'           : row[3]
            ,'sched_id'          : row[4]
            ,'ord_date'          : str(row[5])
            ,'due_date'          : str(row[6])
            ,'state_id'          : row[7]
            ,'state_timestamp'   : str(row[8])
            ,'crncy_id'          : row[9]
            ,'total_amount'      : row[10]
            ,'fs_depot_id'       : row[11]
            ,'username'          : row[12]
            ,'cust_id'           : row[13]
            ,'denom_id'          : row[14]
            ,'max_capt'          : row[15]
            ,'jets_sts'          : row[16]
            ,'kode_rcc'          : row[17]
            ,'kode_depo'         : row[18]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)



#============================================================================
# 1. /api/v1/atm/pengisian_atm
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_atm_detail', methods=["GET"])
def pengisian_atm_detail():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''

    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
            

    query = """SELECT * FROM f_jb_atm_data WHERE 
    state_id = 'PACKAGING' and actn_id='02' """+var+""" 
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
            'referenc_master'   : row[0]
            ,'cashp_id'          : row[1]
            ,'cptyp_id'          : row[2]
            ,'actn_id'           : row[3]
            ,'sched_id'          : row[4]
            ,'ord_date'          : str(row[5])
            ,'due_date'          : str(row[6])
            ,'state_id'          : row[7]
            ,'state_timestamp'   : str(row[8])
            ,'crncy_id'          : row[9]
            ,'total_amount'      : row[10]
            ,'fs_depot_id'       : row[11]
            ,'username'          : row[12]
            ,'cust_id'           : row[13]
            ,'denom_id'          : row[14]
            ,'max_capt'          : row[15]
            ,'jets_sts'          : row[16]
            ,'kode_rcc'          : row[17]
            ,'kode_depo'         : row[18]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)









#============================================================================
# 2. /api/v1/atm/pengisian_atm_detail
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_atm_detail_data', methods=["GET"])
def pengisian_atm_detail_data():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

    query = """SELECT * FROM tbl_isi_atm WHERE 
        Referenc_Master = '"""+referenc_master+"""'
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
            'tanggal'           : str(row[0])
            ,'bank'             : row[1]
            ,'pjpur'            : row[2]
            ,'due_date'         : str(row[3])
            ,'referenc_master'  : row[4]
            ,'state_id'         : row[5]
            ,'cashp_id'         : row[6]
            ,'nominal'          : row[7]
            ,'lembar'           : row[8]
            ,'denom_id'         : row[9]
            ,'kode_cassette'    : row[10]
            ,'user_id'          : row[11]
            ,'sts_cassette'     : row[12]
            ,'type_cassette'    : row[13]
            ,'emisi'     : row[14]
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
# 3. /api/v1/atm/pengisian_atm_insert
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_atm_insert', methods=["POST"])
def pengisian_atm_insert():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    tanggal = ''
    bank = ''
    pjpur = ''
    due_date = ''
    referenc_master = ''
    state_id = ''
    cashp_id = ''
    nominal = ''
    lembar = ''
    denom_id = ''
    kode_cassette = ''
    user_id = ''
    sts_cassette = ''
    type_cassette = ''
    emisi = ''
    kualitas = ''
    
    
    if request.form.get('tanggal') is not None:
        tanggal             = request.form.get('tanggal')
    
    if request.form.get('bank') is not None:
        bank                = request.form.get('bank')
    
    if request.form.get('pjpur') is not None:
        pjpur               = request.form.get('pjpur')
    
    if request.form.get('due_date') is not None:
        due_date            = request.form.get('due_date')
    
    if request.form.get('referenc_master') is not None:
        referenc_master     = request.form.get('referenc_master')
    
    if request.form.get('state_id') is not None:
        state_id            = request.form.get('state_id')
    
    if request.form.get('cashp_id') is not None:
        cashp_id            = request.form.get('cashp_id')
    
    if request.form.get('nominal') is not None:
        nominal             = request.form.get('nominal')
    
    if request.form.get('lembar') is not None:
        lembar              = request.form.get('lembar')
    
    if request.form.get('denom_id') is not None:
        denom_id            = request.form.get('denom_id')
    
    if request.form.get('kode_cassette') is not None:
        kode_cassette       = request.form.get('kode_cassette')
    
    if request.form.get('user_id') is not None:
        user_id             = request.form.get('user_id')
    
    if request.form.get('sts_cassette') is not None:
        sts_cassette        = request.form.get('sts_cassette')
    
    if request.form.get('type_cassette') is not None:
        type_cassette       = request.form.get('type_cassette')
    
    if request.form.get('emisi') is not None:
        emisi               = request.form.get('emisi')
    
    if request.form.get('kualitas') is not None:
        kualitas              = request.form.get('kualitas')
    
    
    query = """insert into tbl_isi_atm values(
        '"""+tanggal+"""'
        ,'"""+bank+"""'
        ,'"""+pjpur+"""'
        ,'"""+due_date+"""'
        ,'"""+referenc_master+"""'
        ,'"""+state_id+"""'
        ,'"""+cashp_id+"""'
        ,'"""+nominal+"""'
        ,'"""+lembar+"""'
        ,'"""+denom_id+"""'
        ,'"""+kode_cassette+"""'
        ,'"""+user_id+"""'
        ,'"""+sts_cassette+"""'
        ,'"""+type_cassette+"""'
        ,'"""+emisi+"""'
        ,'"""+kualitas+"""'
        ,'1'
    )"""
    
    print(query)

    mycursor.execute(query)
    mydb.commit()
    myresult = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Menutup kursor dan koneksi database
    mycursor.close()
  
    
    # Konversi list menjadi JSON
    res = {
        'status':stat
        }
    item_json = json.dumps(res)
    
    return (item_json)





#============================================================================
# 3. /api/v1/atm/pengisian_atm_done
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_atm_done', methods=["POST"])
def pengisian_atm_done():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('referenc_master'))
  

        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
            
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        query = """INSERT INTO tbl_isi_atm_c 
                    SELECT 
                        Tanggal
                        , Bank
                        , PJPUR
                        , Due_Date
                        , Referenc_Master
                        , State_ID
                        , CASHP_ID
                        , Nominal
                        , Lembar
                        , Denom_id
                        , Kode_Cassette
                        , User_id
                        , Sts_Cassette
                        , '' as User_svr
                        , Type_Cassette
                        , '1' as sts_isi
                        , Emisi
                        , Kualitas
                    FROM tbl_isi_atm
                    WHERE referenc_master = '"""+post_referenc_master+"""' """

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
   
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
            	, 'pengisian' as source
            	, referenc_master as ref
            	, denom_id as denom
            	, emisi
            	, kualitas
            	, lembar *-1 as pcs
            	, nominal *-1 as amount
            	, 'debit' as status
            	, '' as user_insert
            from tbl_isi_atm WHERE  referenc_master = '"""+post_referenc_master+"""' """
        
    
     
     
     
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
    






        
        #3. update jets_sts_atm = 2
        query = """DELETE FROM tbl_isi_atm WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        #3. update jets_isi_atm = 1
        query = """UPDATE f_jb_cust_fld SET Jets_isi_ATM='1' WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        
                
        #3. update sts_isi kaset jadi 1
        query = """UPDATE tbl_cassette_atm SET Sts_isi='2' WHERE kode_cassette IN (
                select distinct Kode_Cassette  from tbl_isi_atm_c
                where REFERENC_MASTER =  '"""+post_referenc_master+"""')"""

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
    
    
    
    





#============================================================================
# 3. /api/v1/atm/pengisian_atm_done
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_atm_done_old', methods=["POST"])
def pengisian_atm_done_old():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('referenc_master'))
  

        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
            
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        query = """INSERT INTO tbl_isi_atm_c 
                    SELECT 
                        Tanggal
                        , Bank
                        , PJPUR
                        , Due_Date
                        , Referenc_Master
                        , State_ID
                        , CASHP_ID
                        , Nominal
                        , Lembar
                        , Denom_id
                        , Kode_Cassette
                        , User_id
                        , Sts_Cassette
                        , '' as User_svr
                        , Type_Cassette
                        , '1' as sts_isi
                        , Emisi
                        , Kualitas
                    FROM tbl_isi_atm
                    WHERE referenc_master = '"""+post_referenc_master+"""' """

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
   
        #4. Kurangi Saldo Khasanah
        #3. INSERT TABEL SALDO KHASANAH
        query = """
        replace into tbl_saldo_khasanah_atm
        select
              X.DENOM_ID as denom
            , X.TYPE_DEN as type
            , 0 as good
            , 0 as pcs_g
            , 0 as medium
            , 0 as pcs_medium
            , 0 as bad
            , 0 as pcs_bad
            , X.DEPT1_ID as dept1_id
            , 'IDR' as crncy_id
            , '' as vault_id
            , '2024-05-05' as tanggal
            , '' as kode_rcc
            , '' as kode_depo
            , X.CUST_ID as cust_id
            , '' as emisi_g
            , '' as emisi_m
            , '' as emisi_b
            , X.EMISI as emisi
            , X.KUALITAS as Kualitas
            , X.PCS as PCS
            , X.AMOUNT as AMOUNT
        from
        (select
            A.CUST_ID
            , A.DEPT1_ID
            , A.DENOM_ID
            , A.TYPE_DEN
            , A. KUALITAS
            , A.EMISI
            , ( IFNULL(A.PCS,0) - IFNULL(B.PCS,0))  as PCS
            , ( IFNULL(A.AMOUNT,0)- IFNULL(B.AMOUNT,0)) as AMOUNT
        FROM
        (select CUST_ID, DEPT1_ID, DENOM as DENOM_ID, type as TYPE_DEN, Kualitas, Emisi, (case when PCS is null then 0 else PCS END) as PCS  , (case when AMOUNT is null then 0 else AMOUNT END) as AMOUNT  from tbl_saldo_khasanah_atm  ) A
        left JOIN
        (select Bank as CUST_ID, PJPUR as DEPT1_ID, DENOM_ID, 'Notes' as type , KUALITAS, EMISI,
    (case when Lembar is null then 0 else Lembar END) as PCS,
    (case when Nominal  is null then 0 else Nominal END) as AMOUNT  from tbl_isi_atm where
    referenc_master = '"""+post_referenc_master+"""'  ) B
        on A.CUST_ID = B.CUST_ID 
        and A.DEPT1_ID COLLATE utf8mb4_0900_ai_ci = B.DEPT1_ID COLLATE utf8mb4_0900_ai_ci
        and A.DENOM_ID COLLATE utf8mb4_0900_ai_ci = B.DENOM_ID COLLATE utf8mb4_0900_ai_ci
        and A.KUALITAS COLLATE utf8mb4_0900_ai_ci = B.Kualitas COLLATE utf8mb4_0900_ai_ci
        and A.EMISI COLLATE utf8mb4_0900_ai_ci = B.EMISI COLLATE utf8mb4_0900_ai_ci
        ) X
        """
    
     
     
     
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
    
    
          
        
        
        
        
        
        
        
        
        #3. update jets_sts_atm = 2
        query = """DELETE FROM tbl_isi_atm WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        #3. update jets_isi_atm = 1
        query = """UPDATE f_jb_cust_fld SET Jets_isi_ATM='1' WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        
                
        #3. update sts_isi kaset jadi 1
        query = """UPDATE tbl_cassette_atm SET Sts_isi='2' WHERE kode_cassette IN (
                select distinct Kode_Cassette  from tbl_isi_atm_c
                where REFERENC_MASTER =  '"""+post_referenc_master+"""')"""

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
    
    
    
    
    
    
    


#============================================================================
# 5. /api/v1/atm/pengisian_atm_update
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_atm_update', methods=["POST"])
def pengisian_atm_update():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')
    tanggal         = request.form.get('tanggal')
    bank            = request.form.get('bank')
    pjpur           = request.form.get('pjpur')
    due_date        = request.form.get('due_date')
    state_id        = request.form.get('state_id')
    cashp_id        = request.form.get('cashp_id')
    nominal         = request.form.get('nominal')
    lembar          = request.form.get('lembar')
    denom_id        = request.form.get('denom_id')
    kode_cassette   = request.form.get('kode_cassette')
    user_id         = request.form.get('user_id')
    sts_cassette    = request.form.get('sts_cassette')
    type_cassette   = request.form.get('type_cassette')

    query = """update tbl_isi_atm  set
        Tanggal = '"""+tanggal+"""'
        ,Bank = '"""+bank+"""'
        ,PJPUR = '"""+pjpur+"""'
        ,Due_date = '"""+due_date+"""'
        ,State_ID = '"""+state_id+"""'
        ,CASHP_ID = '"""+cashp_id+"""'
        ,Nominal = '"""+nominal+"""'
        ,Lembar = '"""+lembar+"""'
        ,Denom_id = '"""+denom_id+"""'
        ,Kode_Cassette = '"""+kode_cassette+"""'
        ,User_Id = '"""+user_id+"""'
        ,Sts_Cassette = '"""+sts_cassette+"""'
        ,Type_Cassette = '"""+type_cassette+"""'
      WHERE  REFERENC_MASTER = '"""+referenc_master+"""'
    """

    mycursor.execute(query)
    mydb.commit()
    myresult = mycursor.fetchall()
    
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
# 6. /api/v1/atm/pengisian_atm_delete
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_atm_delete', methods=["POST"])
def pengisian_atm_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    referenc_master = request.form.get('referenc_master')
    kode_kaset         = request.form.get('kode_kaset')
    denom_id      = request.form.get('denom_id')
    emisi         = request.form.get('emisi')
    lembar         = request.form.get('lembar')
    kualitas         = request.form.get('kualitas')

    query = """delete from tbl_isi_atm where
        Referenc_Master = '"""+referenc_master+"""'
        and kode_cassette = '"""+kode_kaset+"""'
        and denom_id = '"""+denom_id+"""'
        and emisi = '"""+emisi+"""'
        and kualitas = '"""+kualitas+"""'
        and lembar = '"""+lembar+"""'
    """
    print(query)

    mycursor.execute(query)
    mydb.commit()
    myresult = mycursor.fetchall()
    
    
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
# 13. /api/v1/vault_sorted
#============================================================================
@api_pengisian_routes.route('/api/v1/pengisian_atm_lembar_kaset_total', methods=["GET"])
def get_vault_sorted_denom_emisi():

    var = ''
    print(request.args.get('pjpur'))

    if request.args.get('pjpur') is not None:
        var = var + " AND PJPUR='"+request.args.get('pjpur')+"'"
    
    if request.args.get('kode_cassette') is not None:
        var = var + " AND kode_cassette='"+request.args.get('kode_cassette')+"'"
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select 
                kode_cassette
                ,SUM(LEMBAR) as total_lembar
            from tbl_isi_atm tska 
            WHERE 1=1  """+var+""" 
            GROUP BY kode_cassette
             """
    print(request.form)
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
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'kode_cassette' : row[0]
            ,'total_lembar' : row[1]
            
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   



 
#============================================================================
# 14. /api/v1/vault_sorted
#============================================================================
@api_pengisian_routes.route('/api/v1/pengisian_atm_kaset_total', methods=["GET"])
def get_kaset_total():

    var = ''
    print(request.args.get('pjpur'))

    if request.args.get('pjpur') is not None:
        var = var + " AND PJPUR='"+request.args.get('pjpur')+"'"
    
    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select 
                kode_cassette
                ,SUM(LEMBAR) as total_lembar
               
            from tbl_isi_atm tska 
            WHERE 1=1  """+var+""" 
            GROUP BY kode_cassette
             """
    print(request.form)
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
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'kode_cassette' : row[0]
            ,'total_lembar' : row[1]
            
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   




























#============================================================================
# 1. /api/v1/atm/pengisian_atm
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_crm', methods=["GET"])
def pengisian_crm():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('pjpur') is not None:
        var = var + " AND a.DEPOT_ID='"+request.args.get('pjpur')+"'"
    
   # if request.args.get('bank') is not None:
    #    var = var + " AND a.cust_id='"+request.args.get('bank')+"'"
             
 
    mydb.commit()
    
    query = """SELECT 
	Ref_Order
	, Mesin_Id 
	, '' 
	, '' 
	, ''
	, Order_Date 
	, Due_date 
	, '' 
	, '' 
	, Mata_Uang 
	, (Nominal1 + Nominal2 + Nominal3 + Nominal4 )
	, DEPOT_ID 
	, ''
	, '' 
	, '' 
	, '' 
	, '' 
	, Kode_Rcc 
	, Kode_Depo 
		FROM tbl_master_order_crm a 
WHERE 
    a.Status_Order  IN ( 'Confirmed' , 'Accepted', 'CONFIRMED','ACCEPTED') """+var+""" 
    AND Ref_Order NOT IN (SELECT REFERENC_MASTER FROM tbl_isi_crm_c)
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
            'referenc_master'   : row[0]
            ,'cashp_id'          : row[1]
            ,'cptyp_id'          : row[2]
            ,'actn_id'           : row[3]
            ,'sched_id'          : row[4]
            ,'ord_date'          : str(row[5])
            ,'due_date'          : str(row[6])
            ,'state_id'          : row[7]
            ,'state_timestamp'   : str(row[8])
            ,'crncy_id'          : row[9]
            ,'total_amount'      : row[10]
            ,'fs_depot_id'       : row[11]
            ,'username'          : row[12]
            ,'cust_id'           : row[13]
            ,'denom_id'          : row[14]
            ,'max_capt'          : row[15]
            ,'jets_sts'          : row[16]
            ,'kode_rcc'          : row[17]
            ,'kode_depo'         : row[18]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)



#============================================================================
# 1. /api/v1/atm/pengisian_atm
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_crm_detail', methods=["GET"])
def pengisian_crm_detail():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    var = ''

    if request.args.get('referenc_master') is not None:
        var = var + " AND Ref_Order='"+request.args.get('referenc_master')+"'"
            

    query = """SELECT 
	Ref_Order
	, Mesin_Id 
	, '' 
	, '' 
	, ''
	, Order_Date 
	, Due_date 
	, '' 
	, '' 
	, Mata_Uang 
	, (Nominal1 + Nominal2 + Nominal3 + Nominal4 )
	, DEPOT_ID 
	, ''
	, '' 
	, '' 
	, '' 
	, '' 
	, Kode_Rcc 
	, Kode_Depo 
		FROM tbl_master_order_crm a 
WHERE 
    a.Status_Order  IN ( 'Confirmed' , 'Accepted', 'CONFIRMED','ACCEPTED') """+var+""" 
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
            'referenc_master'   : row[0]
            ,'cashp_id'          : row[1]
            ,'cptyp_id'          : row[2]
            ,'actn_id'           : row[3]
            ,'sched_id'          : row[4]
            ,'ord_date'          : str(row[5])
            ,'due_date'          : str(row[6])
            ,'state_id'          : row[7]
            ,'state_timestamp'   : str(row[8])
            ,'crncy_id'          : row[9]
            ,'total_amount'      : row[10]
            ,'fs_depot_id'       : row[11]
            ,'username'          : row[12]
            ,'cust_id'           : row[13]
            ,'denom_id'          : row[14]
            ,'max_capt'          : row[15]
            ,'jets_sts'          : row[16]
            ,'kode_rcc'          : row[17]
            ,'kode_depo'         : row[18]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)









#============================================================================
# 2. /api/v1/atm/pengisian_atm_detail
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_crm_detail_data', methods=["GET"])
def pengisian_crm_detail_data():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

    query = """SELECT * FROM tbl_isi_crm WHERE 
        Referenc_Master = '"""+referenc_master+"""'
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
            'tanggal'           : str(row[0])
            ,'bank'             : row[1]
            ,'pjpur'            : row[2]
            ,'due_date'         : str(row[3])
            ,'referenc_master'  : row[4]
            ,'state_id'         : row[5]
            ,'cashp_id'         : row[6]
            ,'nominal'          : row[7]
            ,'lembar'           : row[8]
            ,'denom_id'         : row[9]
            ,'kode_cassette'    : row[10]
            ,'user_id'          : row[11]
            ,'sts_cassette'     : row[12]
            ,'type_cassette'    : row[13]
            ,'emisi'     : row[14]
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
# 3. /api/v1/atm/pengisian_atm_insert
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_crm_insert', methods=["POST"])
def pengisian_crm_insert():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    tanggal = ''
    bank = ''
    pjpur = ''
    due_date = ''
    referenc_master = ''
    state_id = ''
    cashp_id = ''
    nominal = ''
    lembar = ''
    denom_id = ''
    kode_cassette = ''
    user_id = ''
    sts_cassette = ''
    type_cassette = ''
    emisi = ''
    kualitas = ''
    
    
    if request.form.get('tanggal') is not None:
        tanggal             = request.form.get('tanggal')
    
    if request.form.get('bank') is not None:
        bank                = request.form.get('bank')
    
    if request.form.get('pjpur') is not None:
        pjpur               = request.form.get('pjpur')
    
    if request.form.get('due_date') is not None:
        due_date            = request.form.get('due_date')
    
    if request.form.get('referenc_master') is not None:
        referenc_master     = request.form.get('referenc_master')
    
    if request.form.get('state_id') is not None:
        state_id            = request.form.get('state_id')
    
    if request.form.get('cashp_id') is not None:
        cashp_id            = request.form.get('cashp_id')
    
    if request.form.get('nominal') is not None:
        nominal             = request.form.get('nominal')
    
    if request.form.get('lembar') is not None:
        lembar              = request.form.get('lembar')
    
    if request.form.get('denom_id') is not None:
        denom_id            = request.form.get('denom_id')
    
    if request.form.get('kode_cassette') is not None:
        kode_cassette       = request.form.get('kode_cassette')
    
    if request.form.get('user_id') is not None:
        user_id             = request.form.get('user_id')
    
    if request.form.get('sts_cassette') is not None:
        sts_cassette        = request.form.get('sts_cassette')
    
    if request.form.get('type_cassette') is not None:
        type_cassette       = request.form.get('type_cassette')
    
    if request.form.get('emisi') is not None:
        emisi               = request.form.get('emisi')
    
    if request.form.get('kualitas') is not None:
        kualitas              = request.form.get('kualitas')
    
    
    query = """insert into tbl_isi_crm values(
        '"""+tanggal+"""'
        ,'"""+bank+"""'
        ,'"""+pjpur+"""'
        ,'"""+due_date+"""'
        ,'"""+referenc_master+"""'
        ,'"""+state_id+"""'
        ,'"""+cashp_id+"""'
        ,'"""+nominal+"""'
        ,'"""+lembar+"""'
        ,'"""+denom_id+"""'
        ,'"""+kode_cassette+"""'
        ,'"""+user_id+"""'
        ,'"""+sts_cassette+"""'
        ,'"""+type_cassette+"""'
        ,'"""+emisi+"""'
        ,'"""+kualitas+"""'
        ,'1'
    )"""
    
    print(query)

    mycursor.execute(query)
    mydb.commit()
    myresult = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'

    # Menutup kursor dan koneksi database
    mycursor.close()
  
    
    # Konversi list menjadi JSON
    res = {
        'status':stat
        }
    item_json = json.dumps(res)
    
    return (item_json)





#============================================================================
# 3. /api/v1/atm/pengisian_atm_done
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_crm_done', methods=["POST"])
def pengisian_crm_done():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('referenc_master'))
  

        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
            
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        query = """INSERT INTO tbl_isi_crm_c 
                    SELECT 
                        Tanggal
                        , Bank
                        , PJPUR
                        , Due_Date
                        , Referenc_Master
                        , State_ID
                        , CASHP_ID
                        , Nominal
                        , Lembar
                        , Denom_id
                        , Kode_Cassette
                        , User_id
                        , Sts_Cassette
                        , '' as User_svr
                        , Type_Cassette
                        , '1' as sts_isi
                        , Emisi
                        , Kualitas
                    FROM tbl_isi_crm
                    WHERE referenc_master = '"""+post_referenc_master+"""' """

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
   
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
            	, 'pengisian crm' as source
            	, referenc_master as ref
            	, denom_id as denom
            	, emisi
            	, kualitas
            	, lembar *-1 as pcs
            	, nominal *-1 as amount
            	, 'debit' as status
            	, '' as user_insert
            from tbl_isi_crm WHERE  referenc_master = '"""+post_referenc_master+"""' """
        
    
     
     
     
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
    






        
        #3. update jets_sts_atm = 2
        query = """DELETE FROM tbl_isi_crm WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        #3. update jets_isi_atm = 1
#        query = """UPDATE f_jb_cust_fld SET Jets_isi_ATM='1' WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
#        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
#        mycursor.execute(query)
#        mydb.commit()
        
        
        
        

                
        #3. update sts_isi kaset jadi 1
        query = """UPDATE tbl_cassette_crm SET Sts_isi='2' WHERE kode_cassette IN (
                select distinct Kode_Cassette  from tbl_isi_crm_c
                where REFERENC_MASTER =  '"""+post_referenc_master+"""')"""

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
    
    
    
    





#============================================================================
# 3. /api/v1/atm/pengisian_atm_done
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_crm_done_old', methods=["POST"])
def pengisian_atm_done_old_crm():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('referenc_master'))
  

        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
            
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        query = """INSERT INTO tbl_isi_atm_c 
                    SELECT 
                        Tanggal
                        , Bank
                        , PJPUR
                        , Due_Date
                        , Referenc_Master
                        , State_ID
                        , CASHP_ID
                        , Nominal
                        , Lembar
                        , Denom_id
                        , Kode_Cassette
                        , User_id
                        , Sts_Cassette
                        , '' as User_svr
                        , Type_Cassette
                        , '1' as sts_isi
                        , Emisi
                        , Kualitas
                    FROM tbl_isi_atm
                    WHERE referenc_master = '"""+post_referenc_master+"""' """

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
   
        #4. Kurangi Saldo Khasanah
        #3. INSERT TABEL SALDO KHASANAH
        query = """
        replace into tbl_saldo_khasanah_atm
        select
              X.DENOM_ID as denom
            , X.TYPE_DEN as type
            , 0 as good
            , 0 as pcs_g
            , 0 as medium
            , 0 as pcs_medium
            , 0 as bad
            , 0 as pcs_bad
            , X.DEPT1_ID as dept1_id
            , 'IDR' as crncy_id
            , '' as vault_id
            , '2024-05-05' as tanggal
            , '' as kode_rcc
            , '' as kode_depo
            , X.CUST_ID as cust_id
            , '' as emisi_g
            , '' as emisi_m
            , '' as emisi_b
            , X.EMISI as emisi
            , X.KUALITAS as Kualitas
            , X.PCS as PCS
            , X.AMOUNT as AMOUNT
        from
        (select
            A.CUST_ID
            , A.DEPT1_ID
            , A.DENOM_ID
            , A.TYPE_DEN
            , A. KUALITAS
            , A.EMISI
            , ( IFNULL(A.PCS,0) - IFNULL(B.PCS,0))  as PCS
            , ( IFNULL(A.AMOUNT,0)- IFNULL(B.AMOUNT,0)) as AMOUNT
        FROM
        (select CUST_ID, DEPT1_ID, DENOM as DENOM_ID, type as TYPE_DEN, Kualitas, Emisi, (case when PCS is null then 0 else PCS END) as PCS  , (case when AMOUNT is null then 0 else AMOUNT END) as AMOUNT  from tbl_saldo_khasanah_atm  ) A
        left JOIN
        (select Bank as CUST_ID, PJPUR as DEPT1_ID, DENOM_ID, 'Notes' as type , KUALITAS, EMISI,
    (case when Lembar is null then 0 else Lembar END) as PCS,
    (case when Nominal  is null then 0 else Nominal END) as AMOUNT  from tbl_isi_atm where
    referenc_master = '"""+post_referenc_master+"""'  ) B
        on A.CUST_ID = B.CUST_ID 
        and A.DEPT1_ID COLLATE utf8mb4_0900_ai_ci = B.DEPT1_ID COLLATE utf8mb4_0900_ai_ci
        and A.DENOM_ID COLLATE utf8mb4_0900_ai_ci = B.DENOM_ID COLLATE utf8mb4_0900_ai_ci
        and A.KUALITAS COLLATE utf8mb4_0900_ai_ci = B.Kualitas COLLATE utf8mb4_0900_ai_ci
        and A.EMISI COLLATE utf8mb4_0900_ai_ci = B.EMISI COLLATE utf8mb4_0900_ai_ci
        ) X
        """
    
     
     
     
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
    
    
          
        
        
        
        
        
        
        
        
        #3. update jets_sts_atm = 2
        query = """DELETE FROM tbl_isi_atm WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        #3. update jets_isi_atm = 1
        query = """UPDATE f_jb_cust_fld SET Jets_isi_ATM='1' WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        
                
        #3. update sts_isi kaset jadi 1
        query = """UPDATE tbl_cassette_atm SET Sts_isi='2' WHERE kode_cassette IN (
                select distinct Kode_Cassette  from tbl_isi_atm_c
                where REFERENC_MASTER =  '"""+post_referenc_master+"""')"""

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
    
    
    
    
    
    
    


#============================================================================
# 5. /api/v1/atm/pengisian_atm_update
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_crm_update', methods=["POST"])
def pengisian_atm_update_crm():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')
    tanggal         = request.form.get('tanggal')
    bank            = request.form.get('bank')
    pjpur           = request.form.get('pjpur')
    due_date        = request.form.get('due_date')
    state_id        = request.form.get('state_id')
    cashp_id        = request.form.get('cashp_id')
    nominal         = request.form.get('nominal')
    lembar          = request.form.get('lembar')
    denom_id        = request.form.get('denom_id')
    kode_cassette   = request.form.get('kode_cassette')
    user_id         = request.form.get('user_id')
    sts_cassette    = request.form.get('sts_cassette')
    type_cassette   = request.form.get('type_cassette')

    query = """update tbl_isi_crm  set
        Tanggal = '"""+tanggal+"""'
        ,Bank = '"""+bank+"""'
        ,PJPUR = '"""+pjpur+"""'
        ,Due_date = '"""+due_date+"""'
        ,State_ID = '"""+state_id+"""'
        ,CASHP_ID = '"""+cashp_id+"""'
        ,Nominal = '"""+nominal+"""'
        ,Lembar = '"""+lembar+"""'
        ,Denom_id = '"""+denom_id+"""'
        ,Kode_Cassette = '"""+kode_cassette+"""'
        ,User_Id = '"""+user_id+"""'
        ,Sts_Cassette = '"""+sts_cassette+"""'
        ,Type_Cassette = '"""+type_cassette+"""'
      WHERE  REFERENC_MASTER = '"""+referenc_master+"""'
    """

    mycursor.execute(query)
    mydb.commit()
    myresult = mycursor.fetchall()
    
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
# 6. /api/v1/atm/pengisian_atm_delete
#============================================================================
@api_pengisian_routes.route('/api/v1/atm/pengisian_crm_delete', methods=["POST"])
def pengisian_atm_delete_crm():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    referenc_master = request.form.get('referenc_master')
    kode_kaset         = request.form.get('kode_kaset')
    denom_id      = request.form.get('denom_id')
    emisi         = request.form.get('emisi')
    lembar         = request.form.get('lembar')
    kualitas         = request.form.get('kualitas')

    query = """delete from tbl_isi_crm where
        Referenc_Master = '"""+referenc_master+"""'
        and kode_cassette = '"""+kode_kaset+"""'
        and denom_id = '"""+denom_id+"""'
        and emisi = '"""+emisi+"""'
        and kualitas = '"""+kualitas+"""'
        and lembar = '"""+lembar+"""'
    """
    print(query)

    mycursor.execute(query)
    mydb.commit()
    myresult = mycursor.fetchall()
    
    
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
# 13. /api/v1/vault_sorted
#============================================================================
@api_pengisian_routes.route('/api/v1/pengisian_crm_lembar_kaset_total', methods=["GET"])
def get_vault_sorted_denom_emisi_crm():

    var = ''
    print(request.args.get('pjpur'))

    if request.args.get('pjpur') is not None:
        var = var + " AND PJPUR='"+request.args.get('pjpur')+"'"
    
    if request.args.get('kode_cassette') is not None:
        var = var + " AND kode_cassette='"+request.args.get('kode_cassette')+"'"
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select 
                kode_cassette
                ,SUM(LEMBAR) as total_lembar
            from tbl_isi_crm tska 
            WHERE 1=1  """+var+""" 
            GROUP BY kode_cassette
             """
    print(request.form)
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
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'kode_cassette' : row[0]
            ,'total_lembar' : row[1]
            
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   



 
#============================================================================
# 14. /api/v1/vault_sorted
#============================================================================
@api_pengisian_routes.route('/api/v1/pengisian_crm_kaset_total', methods=["GET"])
def get_kaset_total_crm():

    var = ''
    print(request.args.get('pjpur'))

    if request.args.get('pjpur') is not None:
        var = var + " AND PJPUR='"+request.args.get('pjpur')+"'"
    
    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select 
                kode_cassette
                ,SUM(LEMBAR) as total_lembar
               
            from tbl_isi_crm tska 
            WHERE 1=1  """+var+""" 
            GROUP BY kode_cassette
             """
    print(request.form)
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
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'kode_cassette' : row[0]
            ,'total_lembar' : row[1]
            
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   


