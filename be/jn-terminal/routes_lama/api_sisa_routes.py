from flask import Blueprint, redirect, render_template, url_for, session, request
from functools import wraps
from sqlalchemy import text

from db_config import DB_CONFIG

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

api_sisa_routes = Blueprint('api_sisa_routes', __name__)

def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None


#============================================================================
# 1. /api/v1/atm/sisa_kas_atm
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm', methods=["GET"])
def sisa_kas_atm():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    pjpur   = request.form.get('pjpur')
    bank    = request.form.get('bank')

    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('pjpur') is not None:
        var = var + " AND a.fs_depot_id='"+request.args.get('pjpur')+"'"
    
    if request.args.get('bank') is not None:
        var = var + " AND a.cust_id='"+request.args.get('bank')+"'"
            
    mydb.commit();
    query = """     select a.*, b.Jets_isi_ATM, c.nominal from f_jb_atm_data a 
            left join f_jb_cust_fld b 
            on a.REFERENC_MASTER  = b.REFERENC_MASTER
            left join 
            (select Referenc_Master , SUM(nominal) as nominal from tbl_isi_atm_c
            group by Referenc_Master) c 
            on c.Referenc_Master = a.REFERENC_MASTER 
            where a.STATE_ID  = 'PACKAGING' and a.ACTN_ID  = '02'
            and b.Jets_isi_atm = '1' 
         """+var+""" 
                """
    print(query)
    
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
            ,'jets_isi_atm'      : row[19]
            ,'nominal'           : row[20]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 2. /api/v1/atm/sisa_kas_atm_detail
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm_detail', methods=["GET"])
def sisa_kas_atm_detail():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

    query = """select a.*, b.Jets_isi_ATM from f_jb_atm_data a 
            left join f_jb_cust_fld b 
            on a.REFERENC_MASTER  = b.REFERENC_MASTER
            where a.STATE_ID  = 'PACKAGING' and a.ACTN_ID  = '02'
            and b.Jets_isi_atm = '1' AND a.referenc_master = '"""+referenc_master+"""' """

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
# 2. /api/v1/atm/sisa_kas_atm_detail
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm_detail2', methods=["GET"])
def sisa_kas_atm_detail2():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

    query = """select a.*, b.Jets_isi_ATM from f_jb_atm_data a 
            left join f_jb_cust_fld b 
            on a.REFERENC_MASTER  = b.REFERENC_MASTER
            where a.STATE_ID  = 'PACKAGING' and a.ACTN_ID  = '02'
            AND a.referenc_master = '"""+referenc_master+"""' """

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
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm_detail_data', methods=["GET"])
def sisa_kas_atm_detail_data():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

    query = """SELECT a.*,b.nominal, b.lembar, b.kualitas , b.Emisi  FROM tbl_isi_atm_c a 
        LEFT JOIN tbl_sisa_kas_atm b
        on b.referenc_master = a.referenc_master
       	and b.kode_cassette = a.kode_cassette
   		and b.Denom_id  = a.Denom_id 
   		and b.Emisi  = a.Emisi COLLATE utf8mb4_0900_ai_ci
   		and b.kualitas  = a.Kualitas COLLATE utf8mb4_0900_ai_ci
        WHERE 
        a.type_cassette = 'Cassette ATM'
        and a.Referenc_Master = '"""+referenc_master+"""' 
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
            ,'usr_svr'          : row[13]
            ,'type_cassette'    : row[14]
            ,'sts_isi'         : row[15]
            ,'emisi'           : row[16]
            ,'kualitas'        : row[17]
            ,'nominal_sisa'     : row[18]
            ,'lembar_sisa'     : row[19]
            ,'kualitas_sisa'     : row[20]
            ,'emisi_sisa'     : row[21]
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
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm_detail_data_reject', methods=["GET"])
def sisa_kas_atm_detail_data_reject():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

    query = """
            SELECT 
            	a.kode_cassette
            	, a.type_cassette
            	, a.sts_cassette
            	, c.denom_id
            	, c.emisi
            	, c.kualitas 
            	, 0 as nominal
            	, 0 as lembar 
            	, b.nominal as nominal_sisa
            	, b.lembar as lembar_sisa
                , a.sts_isi as sts_isi
			from (
            select * from 
            tbl_isi_atm_c 
            where type_cassette = 'Cassette Reject'
            and Referenc_Master = '"""+referenc_master+"""' 
            )a 
            left join 
            (
            select referenc_master,denom_id, emisi, kualitas from 
            tbl_isi_atm_c 
            where type_cassette = 'Cassette ATM'
            and Referenc_Master = '"""+referenc_master+"""' 
            GROUP BY referenc_master, denom_id, emisi, kualitas
            )c
            on c.referenc_master = a.referenc_master
            LEFT JOIN 
            (
            select * from 
            tbl_sisa_kas_atm 
            where type_cassette = 'Cassette Reject'
            and Referenc_Master = '"""+referenc_master+"""' 
            )b
	        on b.referenc_master = a.referenc_master
	       	and b.kode_cassette = a.kode_cassette
	   		and b.Denom_id  = c.Denom_id 
	   		and b.Emisi  = c.Emisi COLLATE utf8mb4_0900_ai_ci
	   		and b.kualitas  = c.Kualitas COLLATE utf8mb4_0900_ai_ci
            
	        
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
             'kode_cassette'    : row[0]
            ,'type_cassette'    : row[1]
            ,'sts_cassette'     : row[2]
            ,'denom_id'         : row[3]
            ,'emisi'           : row[4]
            ,'kualitas'        : row[5]
            ,'nominal'          : row[6]
            ,'lembar'           : row[7]
            ,'nominal_sisa'     : row[8]
            ,'lembar_sisa'     : row[9]
            ,'sts_Isi'          : row[10]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
#============================================================================
# 3. /api/v1/atm/sisa_kas_atm_insert
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm_insert', methods=["POST"])
def sisa_kas_atm_insert():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    tanggal             = request.form.get('tanggal')
    bank                = request.form.get('bank')
    pjpur               = request.form.get('pjpur')
    due_date            = request.form.get('due_date')
    referenc_master     = request.form.get('referenc_master')
    state_id            = request.form.get('state_id')
    cashp_id            = request.form.get('cashp_id')
    nominal             = request.form.get('nominal')
    lembar              = request.form.get('lembar')
    denom_id            = request.form.get('denom_id')
    kode_cassette       = request.form.get('kode_cassette')
    user_id             = request.form.get('user_id')
    sts_cassette        = request.form.get('sts_cassette')
    user_svr            = request.form.get('user_svr')
    type_cassette       = request.form.get('type_cassette')
    sts_isi             = request.form.get('sts_isi')
    kualitas             = request.form.get('kualitas')
    emisi             = request.form.get('emisi')

    query = """insert into tbl_sisa_kas_atm values(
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
        ,'"""+user_svr+"""'
        ,'"""+type_cassette+"""'
        ,'"""+sts_isi+"""'
          ,'"""+emisi+"""'
            ,'"""+kualitas+"""'
    )"""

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
# 3. /api/v1/atm/sisa_kast_atm_done
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm_done', methods=["POST"])
def sisa_kas_atm_done():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('referenc_master'))
  

        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
        
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        query = """INSERT INTO tbl_sisa_kas_atm_c 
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
                    FROM tbl_sisa_kas_atm
                    WHERE referenc_master = '"""+post_referenc_master+"""' """

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        
       
        
        #3. TAMBAH TABEL SALDO KHASANAH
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
            	  bank as bank
            	, pjpur as pjpur
            	, '04' as vault
            	, 'sisa_kas_atm' as source
            	, referenc_master as ref
            	, denom_id as denom
            	, emisi
            	, kualitas
            	, lembar
            	, nominal
            	, 'debit' as status
            	, '' as user_insert
            from tbl_sisa_kas_atm WHERE referenc_master = '"""+post_referenc_master+"""'
            
        """
    
     
     
     
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
    
    
    
    
        
        
        
        #3. update jets_sts_atm = 2
        query = """DELETE FROM tbl_sisa_kas_atm WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        #3. update jets_isi_atm = 1
        query = """UPDATE f_jb_cust_fld SET Jets_isi_ATM='2' WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        #3. update sts_isi kaset jadi 1
        query = """UPDATE tbl_cassette_atm SET Sts_isi='1' WHERE kode_cassette IN (
select distinct Kode_Cassette  from tbl_sisa_kas_atm_c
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
# 3. /api/v1/atm/sisa_kast_atm_done
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm_done_v2', methods=["POST"])
def sisa_kas_atm_done_v2():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('referenc_master'))
  

        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
        
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        query = """INSERT INTO tbl_sisa_kas_atm_c 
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
                    FROM tbl_sisa_kas_atm
                    WHERE referenc_master = '"""+post_referenc_master+"""' """

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        
        
        
         #4. Kurangi Saldo Khasanah
        #3. INSERT TABEL SALDO KHASANAH
        query = """
        replace into tbl_saldo_sisa_kas_atm 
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
            , ( IFNULL(A.PCS,0) + IFNULL(B.PCS,0))  as PCS
            , ( IFNULL(A.AMOUNT,0) + IFNULL(B.AMOUNT,0)) as AMOUNT
        FROM
        
        (select Bank as CUST_ID, PJPUR as DEPT1_ID, DENOM_ID, 'Notes' as TYPE_DEN , KUALITAS, EMISI,
    (case when Lembar is null then 0 else Lembar END) as PCS,
    (case when Nominal  is null then 0 else Nominal END) as AMOUNT  from tbl_sisa_kas_atm where
    referenc_master = '"""+post_referenc_master+"""'  ) A
    
        left JOIN
        (select CUST_ID, DEPT1_ID, DENOM as DENOM_ID, type as TYPE_DEN, Kualitas, Emisi, (case when PCS is null then 0 else PCS END) as PCS  , (case when AMOUNT is null then 0 else AMOUNT END) as AMOUNT  from tbl_saldo_sisa_kas_atm  ) B
        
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
        query = """DELETE FROM tbl_sisa_kas_atm WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        #3. update jets_isi_atm = 1
        query = """UPDATE f_jb_cust_fld SET Jets_isi_ATM='2' WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        #3. update sts_isi kaset jadi 1
        query = """UPDATE tbl_cassette_atm SET Sts_isi='1' WHERE kode_cassette IN (
select distinct Kode_Cassette  from tbl_sisa_kas_atm_c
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
# 5. /api/v1/atm/sisa_kas_atm_update
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm_update', methods=["POST"])
def sisa_kas_atm_update():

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
    user_svr        = request.form.get('user_svr')
    type_cassette   = request.form.get('type_cassette')
    sts_isi         = request.form.get('sts_isi')

    query = """update tbl_sisa_kas_atm  set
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
        ,User_svr = '"""+user_svr+"""'
        ,Type_Cassette = '"""+type_cassette+"""'
        ,sts_isi = '"""+sts_isi+"""'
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
# 6. /api/v1/atm/sisa_kas_atm_delete
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_atm_delete', methods=["POST"])
def sisa_kas_atm_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    referenc_master = request.args.get('referenc_master')
    user_id         = request.args.get('user_id')

    query = """delete from tbl_sisa_kas where
        Referenc_Master = '"""+referenc_master+"""'
        and User_id = '"""+user_id+"""'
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
# 1. /api/v1/atm/sisa_kas_atm
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm', methods=["GET"])
def sisa_kas_crm():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    pjpur   = request.form.get('pjpur')
    bank    = request.form.get('bank')

    var = ''
    # pjpur   = request.form.get('pjpur')
    if request.args.get('pjpur') is not None:
        var = var + " AND a.DEPOT_ID='"+request.args.get('pjpur')+"'"
    
    #if request.args.get('bank') is not None:
    #    var = var + " AND a.cust_id='"+request.args.get('bank')+"'"
            
    mydb.commit();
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
	, '' as Jets_sts_atm
    , c.nominal
		FROM tbl_master_order_crm a 
 left join 
            (select Referenc_Master , SUM(nominal) as nominal from tbl_isi_crm_c
            group by Referenc_Master) c 
            on c.Referenc_Master = a.Ref_Order  
         """+var+""" 
                """
    print(query)
    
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
            ,'jets_isi_atm'      : row[19]
            ,'nominal'           : row[20]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 2. /api/v1/atm/sisa_kas_atm_detail
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm_detail', methods=["GET"])
def sisa_kas_crm_detail():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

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
	, '' as Jets_sts_atm
		FROM tbl_master_order_crm a WHERE a.Ref_Order = '"""+referenc_master+"""' """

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
# 2. /api/v1/atm/sisa_kas_atm_detail
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm_detail2', methods=["GET"])
def sisa_kas_crm_detail2():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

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
		FROM tbl_master_order_crm a WHERE a.Ref_Order = '"""+referenc_master+"""' """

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
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm_detail_data', methods=["GET"])
def sisa_kas_crm_detail_data():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

    query = """SELECT a.*,b.nominal, b.lembar, b.kualitas , b.Emisi  FROM tbl_isi_crm_c a 
        LEFT JOIN tbl_sisa_kas_crm b
        on b.referenc_master = a.referenc_master
       	and b.kode_cassette = a.kode_cassette
   		and b.Denom_id  = a.Denom_id 
   		and b.Emisi  = a.Emisi COLLATE utf8mb4_0900_ai_ci
   		and b.kualitas  = a.Kualitas COLLATE utf8mb4_0900_ai_ci
        WHERE 
        a.type_cassette = 'Cassette CRM'
        and a.Referenc_Master = '"""+referenc_master+"""' 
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
            ,'usr_svr'          : row[13]
            ,'type_cassette'    : row[14]
            ,'sts_isi'         : row[15]
            ,'emisi'           : row[16]
            ,'kualitas'        : row[17]
            ,'nominal_sisa'     : row[18]
            ,'lembar_sisa'     : row[19]
            ,'kualitas_sisa'     : row[20]
            ,'emisi_sisa'     : row[21]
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
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm_detail_data_reject', methods=["GET"])
def sisa_kas_crm_detail_data_reject():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    
    referenc_master = request.args.get('referenc_master')

    query = """
            SELECT 
            	a.kode_cassette
            	, a.type_cassette
            	, a.sts_cassette
            	, c.denom_id
            	, c.emisi
            	, c.kualitas 
            	, 0 as nominal
            	, 0 as lembar 
            	, b.nominal as nominal_sisa
            	, b.lembar as lembar_sisa
                , a.sts_isi as sts_isi
			from (
            select * from 
            tbl_isi_crm_c 
            where type_cassette = 'Cassette Reject'
            and Referenc_Master = '"""+referenc_master+"""' 
            )a 
            left join 
            (
            select referenc_master,denom_id, emisi, kualitas from 
            tbl_isi_crm_c 
            where type_cassette = 'Cassette ATM'
            and Referenc_Master = '"""+referenc_master+"""' 
            GROUP BY referenc_master, denom_id, emisi, kualitas
            )c
            on c.referenc_master = a.referenc_master
            LEFT JOIN 
            (
            select * from 
            tbl_sisa_kas_crm 
            where type_cassette = 'Cassette Reject'
            and Referenc_Master = '"""+referenc_master+"""' 
            )b
	        on b.referenc_master = a.referenc_master
	       	and b.kode_cassette = a.kode_cassette
	   		and b.Denom_id  = c.Denom_id 
	   		and b.Emisi  = c.Emisi COLLATE utf8mb4_0900_ai_ci
	   		and b.kualitas  = c.Kualitas COLLATE utf8mb4_0900_ai_ci
            
	        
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
             'kode_cassette'    : row[0]
            ,'type_cassette'    : row[1]
            ,'sts_cassette'     : row[2]
            ,'denom_id'         : row[3]
            ,'emisi'           : row[4]
            ,'kualitas'        : row[5]
            ,'nominal'          : row[6]
            ,'lembar'           : row[7]
            ,'nominal_sisa'     : row[8]
            ,'lembar_sisa'     : row[9]
            ,'sts_Isi'          : row[10]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {
        'status':stat
        ,'data' : item_data
        }
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
#============================================================================
# 3. /api/v1/atm/sisa_kas_atm_insert
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm_insert', methods=["POST"])
def sisa_kas_crm_insert():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    tanggal             = request.form.get('tanggal')
    bank                = request.form.get('bank')
    pjpur               = request.form.get('pjpur')
    due_date            = request.form.get('due_date')
    referenc_master     = request.form.get('referenc_master')
    state_id            = request.form.get('state_id')
    cashp_id            = request.form.get('cashp_id')
    nominal             = request.form.get('nominal')
    lembar              = request.form.get('lembar')
    denom_id            = request.form.get('denom_id')
    kode_cassette       = request.form.get('kode_cassette')
    user_id             = request.form.get('user_id')
    sts_cassette        = request.form.get('sts_cassette')
    user_svr            = request.form.get('user_svr')
    type_cassette       = request.form.get('type_cassette')
    sts_isi             = request.form.get('sts_isi')
    kualitas             = request.form.get('kualitas')
    emisi             = request.form.get('emisi')

    query = """insert into tbl_sisa_kas_crm values(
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
        ,'"""+user_svr+"""'
        ,'"""+type_cassette+"""'
        ,'"""+sts_isi+"""'
          ,'"""+emisi+"""'
            ,'"""+kualitas+"""'
    )"""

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
# 3. /api/v1/atm/sisa_kast_atm_done
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm_done', methods=["POST"])
def sisa_kas_crm_done():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('referenc_master'))
  

        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
        
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        query = """INSERT INTO tbl_sisa_kas_crm_c 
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
                    FROM tbl_sisa_kas_crm
                    WHERE referenc_master = '"""+post_referenc_master+"""' """

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        
       
        
        #3. TAMBAH TABEL SALDO KHASANAH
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
            	  bank as bank
            	, pjpur as pjpur
            	, '04' as vault
            	, 'sisa_kas_crm' as source
            	, referenc_master as ref
            	, denom_id as denom
            	, emisi
            	, kualitas
            	, lembar
            	, nominal
            	, 'debit' as status
            	, '' as user_insert
            from tbl_sisa_kas_crm WHERE referenc_master = '"""+post_referenc_master+"""'
            
        """
    
     
     
     
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
    
    
    
    
        
        
        
        #3. update jets_sts_atm = 2
        query = """DELETE FROM tbl_sisa_kas_crm WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        #3. update jets_isi_atm = 1
#        query = """UPDATE f_jb_cust_fld SET Jets_isi_ATM='2' WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
#        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
#        mycursor.execute(query)
#        mydb.commit()
        
        
        #3. update sts_isi kaset jadi 1
        query = """UPDATE tbl_cassette_crm SET Sts_isi='1' WHERE kode_cassette IN (
select distinct Kode_Cassette  from tbl_sisa_kas_crm_c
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
# 3. /api/v1/atm/sisa_kast_atm_done
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm_done_v2', methods=["POST"])
def sisa_kas_crm_done_v2():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('referenc_master'))
  

        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
        
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        
        query = """INSERT INTO tbl_sisa_kas_crm_c 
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
                    FROM tbl_sisa_kas_crm
                    WHERE referenc_master = '"""+post_referenc_master+"""' """

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        
        
        
         #4. Kurangi Saldo Khasanah
        #3. INSERT TABEL SALDO KHASANAH
        query = """
        replace into tbl_saldo_sisa_kas_crm 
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
            , ( IFNULL(A.PCS,0) + IFNULL(B.PCS,0))  as PCS
            , ( IFNULL(A.AMOUNT,0) + IFNULL(B.AMOUNT,0)) as AMOUNT
        FROM
        
        (select Bank as CUST_ID, PJPUR as DEPT1_ID, DENOM_ID, 'Notes' as TYPE_DEN , KUALITAS, EMISI,
    (case when Lembar is null then 0 else Lembar END) as PCS,
    (case when Nominal  is null then 0 else Nominal END) as AMOUNT  from tbl_sisa_kas_crm where
    referenc_master = '"""+post_referenc_master+"""'  ) A
    
        left JOIN
        (select CUST_ID, DEPT1_ID, DENOM as DENOM_ID, type as TYPE_DEN, Kualitas, Emisi, (case when PCS is null then 0 else PCS END) as PCS  , (case when AMOUNT is null then 0 else AMOUNT END) as AMOUNT  from tbl_saldo_sisa_kas_crm  ) B
        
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
        query = """DELETE FROM tbl_sisa_kas_crm WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        #3. update jets_isi_atm = 1
#        query = """UPDATE f_jb_cust_fld SET Jets_isi_ATM='2' WHERE referenc_master = '"""+post_referenc_master+"""'"""

        #print(request.form)
#        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
#        mycursor.execute(query)
#        mydb.commit()
        
        
        #3. update sts_isi kaset jadi 1
        query = """UPDATE tbl_cassette_crm SET Sts_isi='1' WHERE kode_cassette IN (
select distinct Kode_Cassette  from tbl_sisa_kas_crm_c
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
# 5. /api/v1/atm/sisa_kas_atm_update
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm_update', methods=["POST"])
def sisa_kas_crm_update():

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
    user_svr        = request.form.get('user_svr')
    type_cassette   = request.form.get('type_cassette')
    sts_isi         = request.form.get('sts_isi')

    query = """update tbl_sisa_kas_crm  set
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
        ,User_svr = '"""+user_svr+"""'
        ,Type_Cassette = '"""+type_cassette+"""'
        ,sts_isi = '"""+sts_isi+"""'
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
# 6. /api/v1/atm/sisa_kas_atm_delete
#============================================================================
@api_sisa_routes.route('/api/v1/atm/sisa_kas_crm_delete', methods=["POST"])
def sisa_kas_crm_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    referenc_master = request.args.get('referenc_master')
    user_id         = request.args.get('user_id')

    query = """delete from tbl_sisa_kas_crm where
        Referenc_Master = '"""+referenc_master+"""'
        and User_id = '"""+user_id+"""'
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