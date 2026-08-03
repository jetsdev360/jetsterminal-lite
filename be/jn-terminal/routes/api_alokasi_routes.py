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

api_alokasi_routes = Blueprint('api_alokasi_routes', __name__)





def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

#============================================================================
# 1. API_ALOKASI_UANG_TUNAI
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai', methods=["GET"])
def api_alokasi_uang_tunai():

    var = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('due_date'))
    print(request.args.get('kd_rcc'))
    print(request.args.get('kd_depo'))


    if request.args.get('fs_depot_id') is not None:
        var = var + " AND Z.fs_depot_id='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('due_date') is not None:
        var = var + " AND Z.due_date='"+request.args.get('due_date')+"'"
            
    if request.args.get('kd_rcc') is not None:
        var = var + " AND Z.kode_rcc='"+request.args.get('kd_rcc')+"'"
            
    if request.args.get('kd_depo') is not None:
        var = var + " AND Z.kode_depo='"+request.args.get('kd_depo')+"'"     
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """select Z.cust_id, Z.FS_DEPOT_ID, SUM(Z.TOTAL_AMOUNT) as TOTAL_AMOUNT, Z.DUE_DATE  
                 from 
                 (
                 select A.cust_id, A.fs_depot_id, A.TOTAL_AMOUNT, A.CRNCY_ID, A.REFERENC_MASTER, A.DUE_DATE,B.kode_rcc, B.kode_depo, B.jets_sts_atm from f_jb_atm_data A
                 left join f_jb_cust_fld B
                 on B.REFERENC_MASTER = A.REFERENC_MASTER
                 where A.actn_id='02' AND A.STATE_ID='APPROVED2' AND B.jets_sts_atm = 1
                 ) Z
                 where 1 = 1 """+var+""" 
                 group by Z.cust_id, Z.FS_DEPOT_ID, Z.DUE_DATE """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'TOTAL_AMOUNT' : str(row[2])
            ,'DUE_DATE' : str(row[3])
            
    
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)


    return (item_json)








#============================================================================
# 1. PENDING API_ALOKASI_UANG_TUNAI
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/pending_alokasi_uang_tunai', methods=["GET"])
def api_alokasi_uang_tunai_pending():

    var = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('due_date'))
    print(request.args.get('kd_rcc'))
    print(request.args.get('kd_depo'))


    if request.args.get('fs_depot_id') is not None:
        var = var + " AND Z.fs_depot_id='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('due_date') is not None:
        var = var + " AND Z.due_date='"+request.args.get('due_date')+"'"
            
    if request.args.get('kd_rcc') is not None:
        var = var + " AND Z.kode_rcc='"+request.args.get('kd_rcc')+"'"
            
    if request.args.get('kd_depo') is not None:
        var = var + " AND Z.kode_depo='"+request.args.get('kd_depo')+"'"     
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """select Z.cust_id, Z.FS_DEPOT_ID, SUM(Z.TOTAL_AMOUNT) as TOTAL_AMOUNT, Z.DUE_DATE
                 from 
                 (
                 select A.cust_id, A.fs_depot_id, A.TOTAL_AMOUNT, A.CRNCY_ID, A.REFERENC_MASTER, A.DUE_DATE,B.kode_rcc, B.kode_depo, B.jets_sts_atm from f_jb_atm_data A
                 left join f_jb_cust_fld B
                 on B.REFERENC_MASTER = A.REFERENC_MASTER
                 where A.actn_id='02' AND A.STATE_ID='APPROVED2' AND B.jets_sts_atm = 2
                 ) Z
                 left join 
                 (
                 	select CUST_ID,FS_DEPOT_ID, DUE_DATE, COUNT(*) as count from tbl_grp_aut_atm tgaa 
                 	group by CUST_ID,FS_DEPOT_ID, DUE_DATE
                 ) X
                 on Z.CUST_ID = Z.CUST_ID and Z.FS_DEPOT_ID = X.FS_DEPOT_ID and Z.DUE_DATE = X.DUE_DATE
                 
                 where 1 = 1 and X.count != 0 """+var+""" 
                 group by Z.cust_id, Z.FS_DEPOT_ID, Z.DUE_DATE """
    
    print(request.form)
    print(query)

    
    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'TOTAL_AMOUNT' : str(row[2])
            ,'DUE_DATE' : str(row[3])
            
    
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)


    return (item_json)




#============================================================================
# 1. API_ALOKASI_UANG_TUNAI
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai2', methods=["GET"])
def api_alokasi_uang_tunai2():

    var = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('due_date'))
    print(request.args.get('kd_rcc'))
    print(request.args.get('kd_depo'))


    if request.args.get('fs_depot_id') is not None:
        var = var + " AND Z.fs_depot_id='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('due_date') is not None:
        var = var + " AND Z.due_date='"+request.args.get('due_date')+"'"
            
    if request.args.get('kd_rcc') is not None:
        var = var + " AND Z.kode_rcc='"+request.args.get('kd_rcc')+"'"
            
    if request.args.get('kd_depo') is not None:
        var = var + " AND Z.kode_depo='"+request.args.get('kd_depo')+"'"     
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """select Z.cust_id, Z.FS_DEPOT_ID, SUM(Z.TOTAL_AMOUNT) as TOTAL_AMOUNT, Z.DUE_DATE  
                 from 
                 (
                 select A.cust_id, A.fs_depot_id, A.TOTAL_AMOUNT, A.CRNCY_ID, A.REFERENC_MASTER, A.DUE_DATE,B.kode_rcc, B.kode_depo, B.jets_sts_atm from f_jb_atm_data A
                 left join f_jb_cust_fld B
                 on B.REFERENC_MASTER = A.REFERENC_MASTER
                 where A.actn_id='02' AND A.STATE_ID='APPROVED2' 
                 ) Z
                 where 1 = 1 """+var+""" 
                 group by Z.cust_id, Z.FS_DEPOT_ID, Z.DUE_DATE """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'TOTAL_AMOUNT' : str(row[2])
            ,'DUE_DATE' : str(row[3])
            
    
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)


    return (item_json)




#============================================================================
# 1. API_ALOKASI_UANG_TUNAI
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai_detail', methods=["GET"])
def api_alokasi_uang_tunai_detail():

    var = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('due_date'))
    print(request.args.get('cust_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND fs_depot_id='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('due_date') is not None:
        var = var + " AND due_date='"+request.args.get('due_date')+"'"
    
    if request.args.get('cust_id') is not None:
        var = var + " AND cust_id='"+request.args.get('cust_id')+"'"
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """
select 
	A.FS_DEPOT_ID
	, A.DENOM_ID
	, A.TOTAL_AMOUNT
	, A.DUE_DATE
	,B.alokasi
	,B.funding_source 
	,B.Ref_ATM 
	,ifnull(B.Pemenuhan ,0) as pemenuhan
	,ifnull(B.Uang_Angkut,0) as uang_angkut
	,ifnull(B.Kurang_angkut,0) as kurang_angkut

from 
(select
	FS_DEPOT_ID
	, DENOM_ID
	, SUM(TOTAL_AMOUNT) as TOTAL_AMOUNT 
	, DUE_DATE
from f_jb_atm_data
where 
actn_id='02' AND STATE_ID='APPROVED2'  """+var+"""
group by FS_DEPOT_ID, DENOM_ID , DUE_DATE) A
left join 
tbl_grp_aut_atm B
on B.FS_DEPOT_ID = A.FS_DEPOT_ID 
and B.Due_Date  = A.DUE_DATE 
and B.Denom_Id  = A.DENOM_ID




 """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'FS_DEPOT_ID' : row[0]
            ,'DENOM_ID' : row[1]
            ,'TOTAL_AMOUNT' : str(row[2])
            ,'DUE_DATE' : str(row[3])
            
            ,'ALOKASI' : str(row[4])
            ,'FUNDING_SOURCE' : str(row[5])
            ,'REF_ATM' : str(row[6])
            ,'PEMENUHAN' : row[7]
            ,'UANG_ANGKUT'  : row[8]
            ,'KURANG_ANGKUT'  : row[9]

    
            } for row in myresult]
    
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)


    return (item_json)










#============================================================================
# 1. API_ALOKASI_UANG_TUNAI_GET_ALL
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai_getall', methods=["POST"])
def api_alokasi_uang_tunai_getall():

    var = ''
    print(request.form.get('fs_depot_id'))
    print(request.form.get('due_date'))
    print(request.form.get('cust_id'))

    if request.form.get('fs_depot_id') is not None:
        var = var + " AND a.fs_depot_id='"+request.form.get('fs_depot_id')+"'"
    
    if request.form.get('due_date') is not None:
        var = var + " AND a.due_date='"+request.form.get('due_date')+"'"
    
    if request.form.get('cust_id') is not None:
        var = var + " AND a.cust_id='"+request.form.get('cust_id')+"'"
            
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """
insert into tbl_grp_aut_atm
select 
	  a.Due_Date
	, DATE(NOW()) as Tanggal 
	, a.Cust_ID
	, a.FS_DEPOT_ID 
	, a.CRNCY_ID 
	, a.ACTN_ID
	, SUM( a.TOTAL_AMOUNT ) as TOTAL_AMOUNT
	, a.Denom_Id 
	, b.kode_rcc as Kode_RCC 
	, b.kode_depo as Kode_Depo
	, b.Jets_sts_atm
	, 0 as alokaasi 
	, '' as funding_source 
	, '' as Ref_ATM 
	, '' as Pemenuhan 
	, 0 as Uang_Angkut 
	, 0 as Kurang_angkut 
from f_jb_atm_data a
left join f_jb_cust_fld b
on a.REFERENC_MASTER = b.REFERENC_MASTER
where 
	 a.STATE_ID = 'APPROVED2'
	and a.ACTN_ID = '02'
	"""+var+"""
    
GROUP BY 
	a.Due_Date
	, DATE(NOW())
	, a.Cust_ID
	, a.FS_DEPOT_ID 
	, a.CRNCY_ID 
	, a.ACTN_ID
	, a.Denom_Id 
	, b.kode_rcc
	, b.kode_depo 
	, b.Jets_sts_atm
	

 """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()
    mydb.commit()
    
    rc = mycursor.rowcount
    
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'FS_DEPOT_ID' : row[0]
            ,'DENOM_ID' : row[1]
            ,'TOTAL_AMOUNT' : str(row[2])
            ,'DUE_DATE' : str(row[3])
            
            ,'ALOKASI' : str(row[4])
            ,'FUNDING_SOURCE' : str(row[5])
            ,'REF_ATM' : str(row[6])
            ,'PEMENUHAN' : row[7]
            ,'UANG_ANGKUT'  : row[8]
            ,'KURANG_ANGKUT'  : row[9]
            
            ,'TARGET_ALOKASI'  : row[10]
            ,'TARGET_UANG_ANGKUT'  : row[11]
    
            } for row in myresult]
    
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)


    return (item_json)
    
    
    
    


#============================================================================
# 2. /api/v1/atm/alokasi_uang_tunai_insert
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai_insert', methods=["POST"])
def alokasi_uang_tunai_insert():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('due_date'))
        print(request.form.get('cust_id'))
        print(request.form.get('fs_depot_id'))
        print(request.form.get('denom_id'))
          
        print(request.form.get('ref_atm'))
        print(request.form.get('alokasi_uang_tunai'))
        print(request.form.get('sumber_dana'))
        print(request.form.get('pemenuhan'))
        print(request.form.get('uang_diangkut'))
        
        if request.form.get('due_date') is not None:
            post_due_date = request.form.get('due_date')
        
        if request.form.get('cust_id') is not None:
            post_cust_id = request.form.get('cust_id')
        
        if request.form.get('fs_depot_id') is not None:
            post_fs_depot_id = request.form.get('fs_depot_id')

        if request.form.get('denom_id') is not None:
            post_denom_id = request.form.get('denom_id')
        
        
        if request.form.get('ref_atm') is not None:
            post_ref_atm = request.form.get('ref_atm')

        if request.form.get('alokasi_uang_tunai') is not None:
            post_alokasi_uang_tunai = request.form.get('alokasi_uang_tunai')
            
        if request.form.get('sumber_dana') is not None:
            post_sumber_dana = request.form.get('sumber_dana')
            
        if request.form.get('pemenuhan') is not None:
            post_pemenuhan = request.form.get('pemenuhan')
            
        if request.form.get('uang_diangkut') is not None:
            post_uang_diangkut = request.form.get('uang_diangkut')
                
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        kurang_angkut = 0
        kurang_angkut = int(post_alokasi_uang_tunai) - int(post_uang_diangkut)
        
        
        query = """UPDATE tbl_grp_aut_atm
                    SET 
                     Alokasi = '"""+post_alokasi_uang_tunai+"""'
                    , funding_source = '"""+post_sumber_dana+"""' 
                    , ref_atm = '"""+post_ref_atm+"""'
                    , Pemenuhan = '"""+post_pemenuhan+"""' 
                    , Uang_Angkut = """+str(post_uang_diangkut)+""" 
                    , Kurang_angkut = """+str(+kurang_angkut)+""" 
                    WHERE 
                    cust_id = '"""+post_cust_id+"""'
                    AND FS_DEPOT_ID = '"""+post_fs_depot_id+"""'
                    AND due_date = '"""+post_due_date+"""'
                    AND Denom_id = """+str(post_denom_id)+""" 
                    """
       
       
        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
    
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
# 3. /api/v1/atm/alokasi_uang_tunai_done
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai_done', methods=["POST"])
def alokasi_uang_tunai_done():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('due_date'))
        print(request.form.get('fs_depot_id'))
      
        
        if request.form.get('due_date') is not None:
            post_due_date = request.form.get('due_date')
     
        if request.form.get('fs_depot_id') is not None:
            post_fs_depot_id = request.form.get('fs_depot_id')
        
        if request.form.get('denom_id') is not None:
            post_denom_id = request.form.get('denom_id')
            
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        

        
        query = """SELECT kurang_angkut FROM tbl_grp_aut_atm 
                    WHERE fs_depot_id = '"""+post_fs_depot_id+"""' 
                    AND due_date = '"""+post_due_date+"""'
                    AND denom_id = '"""+post_denom_id+"""'
                    """
                    
        
        print(query)
        
        mycursor.execute(query) 
        myresult = mycursor.fetchall()
        
        rc = mycursor.rowcount
        sel = 0;
        if rc == 0 :
            stat = 'failed'
            item_data = []
        else : 
            stat = 'success'
             # Ambil hasil query dan konversi ke list of dictionaries
            print(">>>>>>>>>>>>>>>>>>>>>")
            print(myresult[0][0])
            sel = myresult[0][0]
            
            if myresult[0][0] == 0:
                proses_selisih = 0
            else :
                proses_selisih = 1
            item_data = []
            print(proses_selisih)
        
        
        
  
        
        #=======================1. pindahkan semua row ke table dev
        query = """insert into tbl_grp_aut_atm_dev
                    SELECT *, null, 1 FROM tbl_grp_aut_atm WHERE 
                    fs_depot_id = '"""+post_fs_depot_id+"""' 
                    AND due_date = '"""+post_due_date+"""'
                    AND denom_id = '"""+post_denom_id+"""'
                     """

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        
        #=======================jika selisih
        #=======================3. insert kurang_angkut menjadi alokasi
        if proses_selisih == 1:
            query = """UPDATE tbl_grp_aut_atm SET 
                        
                            alokasi = '"""+str(sel)+"""'
                            , funding_source = ''
                            , Pemenuhan = ''
                            , Uang_Angkut = 0
                            , Kurang_Angkut = 0
                        WHERE 
                        fs_depot_id = '"""+post_fs_depot_id+"""' 
                        AND due_date = '"""+post_due_date+"""'
                        AND denom_id = '"""+post_denom_id+"""'
                        """

            #print(request.form)
            print(query)

            #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
            mycursor.execute(query)
            mydb.commit()
        else: 
            #=========================2. hapus data
            query = """DELETE FROM tbl_grp_aut_atm WHERE 
                        fs_depot_id = '"""+post_fs_depot_id+"""' 
                        AND due_date = '"""+post_due_date+"""'
                        AND denom_id = '"""+post_denom_id+"""'
                         """

            #print(request.form)
            print(query)
            print("================================== HAPUS DATA")
            #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
            mycursor.execute(query)
            mydb.commit()
        
        
        
        
        
        #3. update jets_sts_atm = 2
        query = """UPDATE f_jb_cust_fld SET jets_sts_atm = 2 WHERE 
                    REFERENC_MASTER in 
                    (
                    select REFERENC_MASTER  
                    from f_jb_atm_data where 
                    fs_depot_id = '"""+post_fs_depot_id+"""' 
                    AND due_date = '"""+post_due_date+"""'
                    AND denom_id = '"""+post_denom_id+"""'
                    )"""

        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        
        
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
    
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
# 3. /api/v1/atm/alokasi_uang_tunai_update
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai_update', methods=["POST"])
def alokasi_uang_tunai_update():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('due_date'))
        print(request.form.get('cust_id'))
        print(request.form.get('fs_depot_id'))
        print(request.form.get('crncy_id'))
        print(request.form.get('actn_id'))
        print(request.form.get('denom_id'))

        print(request.form.get('total_amount'))
        
        print(request.form.get('kode_rcc'))
        print(request.form.get('kode_depo'))
        print(request.form.get('jets_sts'))
        print(request.form.get('ref_atm'))
        
        print(request.form.get('referenc_master'))
        print(request.form.get('alokasi_uang_tunai'))
        print(request.form.get('sumber_dana'))
        print(request.form.get('pemenuhan'))
        print(request.form.get('uang_diangkut'))
        
        if request.form.get('due_date') is not None:
            post_due_date = request.form.get('due_date')
        
        if request.form.get('cust_id') is not None:
            post_cust_id = request.form.get('cust_id')
        
        if request.form.get('fs_depot_id') is not None:
            post_fs_depot_id = request.form.get('fs_depot_id')
        
        if request.form.get('crncy_id') is not None:
            post_crncy_id = request.form.get('crncy_id')
        
        if request.form.get('actn_id') is not None:
            post_actn_id = request.form.get('actn_id')
        
        if request.form.get('total_amount') is not None:
            post_total_amount = request.form.get('total_amount')
        
        if request.form.get('denom_id') is not None:
            post_denom_id = request.form.get('denom_id')
        
        if request.form.get('kode_rcc') is not None:
            post_kode_rcc = request.form.get('kode_rcc')
        
        if request.form.get('kode_depo') is not None:
            post_kode_depo = request.form.get('kode_depo')
        
        if request.form.get('jets_sts') is not None:
            post_jets_sts = request.form.get('jets_sts')
        
        if request.form.get('ref_atm') is not None:
            post_ref_atm = request.form.get('ref_atm')
        
        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
            
        if request.form.get('alokasi_uang_tunai') is not None:
            post_alokasi_uang_tunai = request.form.get('alokasi_uang_tunai')
            
        if request.form.get('sumber_dana') is not None:
            post_sumber_dana = request.form.get('sumber_dana')
            
        if request.form.get('pemenuhan') is not None:
            post_pemenuhan = request.form.get('pemenuhan')
            
        if request.form.get('uang_diangkut') is not None:
            post_uang_diangkut = request.form.get('uang_diangkut')
                
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        kurang_angkut = 0
        #kurang_angkut = int(post_alokasi_uang_tunai) - int(post_uang_diangkut)
        
        query = """UPDATE tbl_grp_aut_atm
                    SET 
                     tanggal = DATE(NOW())
                    , ACTN_ID = '"""+post_actn_id+"""' 
                    , TOTAL_AMOUNT = """+str(post_total_amount)+"""
                    , Kode_RCC = '"""+post_kode_rcc+"""'
                    , Kode_Depo = '"""+post_kode_depo+"""'
                    , Jets_sts = '"""+str(post_jets_sts)+"""'
                    , Alokasi = '"""+post_alokasi_uang_tunai+"""'
                    , funding_source = '"""+post_sumber_dana+"""' 
                    , ref_atm = '"""+post_ref_atm+"""'
                    , Pemenuhan = '"""+post_pemenuhan+"""' 
                    , Uang_Angkut = """+str(post_uang_diangkut)+""" 
                    , Kurang_angkut = """+str(+kurang_angkut)+""" 
                    WHERE 
                    cust_id = '"""+post_cust_id+"""'
                    AND FS_DEPOT_ID = '"""+post_fs_depot_id+"""'
                    AND CRNCY_ID = '"""+post_crncy_id+"""'
                    AND due_date = '"""+post_due_date+"""'
                    AND Denom_id = """+str(post_denom_id)+""" 
                    """
       
        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
    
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
# 3. /api/v1/atm/alokasi_uang_tunai_update
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai_delete', methods=["POST"])
def alokasi_uang_tunai_delete():

    if request.method == 'POST':
        var = ''
        
        print(request.form.get('due_date'))
        print(request.form.get('cust_id'))
        print(request.form.get('fs_depot_id'))
        print(request.form.get('crncy_id'))
        print(request.form.get('actn_id'))
        print(request.form.get('denom_id'))

        print(request.form.get('total_amount'))
        
        print(request.form.get('kode_rcc'))
        print(request.form.get('kode_depo'))
        print(request.form.get('jets_sts'))
        print(request.form.get('ref_atm'))
        
        print(request.form.get('referenc_master'))
        print(request.form.get('alokasi_uang_tunai'))
        print(request.form.get('sumber_dana'))
        print(request.form.get('pemenuhan'))
        print(request.form.get('uang_diangkut'))
        
        if request.form.get('due_date') is not None:
            post_due_date = request.form.get('due_date')
        
        if request.form.get('cust_id') is not None:
            post_cust_id = request.form.get('cust_id')
        
        if request.form.get('fs_depot_id') is not None:
            post_fs_depot_id = request.form.get('fs_depot_id')
        
        if request.form.get('crncy_id') is not None:
            post_crncy_id = request.form.get('crncy_id')
        
        if request.form.get('actn_id') is not None:
            post_actn_id = request.form.get('actn_id')
        
        if request.form.get('total_amount') is not None:
            post_total_amount = request.form.get('total_amount')
        
        if request.form.get('denom_id') is not None:
            post_denom_id = request.form.get('denom_id')
        
        if request.form.get('kode_rcc') is not None:
            post_kode_rcc = request.form.get('kode_rcc')
        
        if request.form.get('kode_depo') is not None:
            post_kode_depo = request.form.get('kode_depo')
        
        if request.form.get('jets_sts') is not None:
            post_jets_sts = request.form.get('jets_sts')
        
        if request.form.get('ref_atm') is not None:
            post_ref_atm = request.form.get('ref_atm')
        
        if request.form.get('referenc_master') is not None:
            post_referenc_master = request.form.get('referenc_master')
            
        if request.form.get('alokasi_uang_tunai') is not None:
            post_alokasi_uang_tunai = request.form.get('alokasi_uang_tunai')
            
        if request.form.get('sumber_dana') is not None:
            post_sumber_dana = request.form.get('sumber_dana')
            
        if request.form.get('pemenuhan') is not None:
            post_pemenuhan = request.form.get('pemenuhan')
            
        if request.form.get('uang_diangkut') is not None:
            post_uang_diangkut = request.form.get('uang_diangkut')
                
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        kurang_angkut = 0
        #kurang_angkut = int(post_alokasi_uang_tunai) - int(post_uang_diangkut)
        
        query = """DELETE FROM tbl_grp_aut_atm
                    WHERE 
                    cust_id = '"""+post_cust_id+"""'
                    AND FS_DEPOT_ID = '"""+post_fs_depot_id+"""'
                    AND CRNCY_ID = '"""+post_crncy_id+"""'
                    AND due_date = '"""+post_due_date+"""'
                    AND Denom_id = """+str(post_denom_id)+""" 
                    """
       
        #print(request.form)
        print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        myresult = mycursor.fetchall()
        rc = mycursor.rowcount
    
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
# 4. API_ALOKASI_UANG_TUNAI_TOTAL
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai_total', methods=["GET"])
def api_alokasi_uang_tunai_total():

    var = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('due_date'))
    print(request.args.get('cust_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('due_date') is not None:
        var = var + " AND Due_Date='"+request.args.get('due_date')+"'"
    
    if request.args.get('cust_id') is not None:
        var = var + " AND Cust_ID='"+request.args.get('cust_id')+"'"
            
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """
     select 
     FS_DEPOT_ID 
     , Due_Date 
     , SUM(CASE 
        WHEN Pemenuhan = 'Trip 1' 
        THEN alokasi 
        ELSE 0 
    END) as alokasi
    , SUM(uang_angkut) as Uang_Angkut 
    , (SUM(CASE 
        WHEN Pemenuhan = 'Trip 1' 
        THEN alokasi 
        ELSE 0 
    END) - SUM(Uang_Angkut)) as kurang_angkut from
tbl_grp_aut_atm_dev
where  1=1 """+var+""" 
group by FS_DEPOT_ID,  Due_Date



 """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    
    if rc == 0 :
        stat = 'failed'
        item_data = [{'FS_DEPOT_ID' : 0
            ,'DUE_DATE' : 0
            ,'UANG_ANGKUT'  : 0
            ,'ALOKASI'  : 0
            ,'KURANG_ANGKUT' : 0}]
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'FS_DEPOT_ID' : row[0]
            ,'DUE_DATE' : str(row[1])
             ,'ALOKASI'  : row[2]
            ,'UANG_ANGKUT'  : row[3]
            ,'KURANG_ANGKUT'  : row[4]
           
     
    
            } for row in myresult]
    
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)


    return (item_json)




#============================================================================
# 4. API_ALOKASI_UANG_TUNAI_TOTAL
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/alokasi_uang_tunai_total_old', methods=["GET"])
def api_alokasi_uang_tunai_total_old():

    var = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('due_date'))
    print(request.args.get('cust_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('due_date') is not None:
        var = var + " AND Due_Date='"+request.args.get('due_date')+"'"
    
    if request.args.get('cust_id') is not None:
        var = var + " AND Cust_ID='"+request.args.get('cust_id')+"'"
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """
    
        select  FS_DEPOT_ID, Due_date, SUM(Uang_Angkut) as uang_angkut, SUM(alokasi)-sum(kurang_angkut) as alokasi from
(
select FS_DEPOT_ID, Due_Date,  alokasi, SUM(uang_angkut) as Uang_Angkut , SUM(kurang_angkut) as kurang_angkut from
tbl_grp_aut_atm
where  1=1 """+var+""" 
group by FS_DEPOT_ID,  Due_Date, alokasi
union
select FS_DEPOT_ID , Due_Date , alokasi, SUM(uang_angkut) as Uang_Angkut , SUM(kurang_angkut) as kurang_angkut from
tbl_grp_aut_atm_dev
where  1=1 """+var+""" 
group by FS_DEPOT_ID,  Due_Date, alokasi
) b		
group by fs_depot_id, Due_date

 """
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    
    if rc == 0 :
        stat = 'failed'
        item_data = [{'FS_DEPOT_ID' : 0
            ,'DUE_DATE' : 0
            ,'UANG_ANGKUT'  : 0
            ,'ALOKASI'  : 0}]
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'FS_DEPOT_ID' : row[0]
            ,'DUE_DATE' : str(row[1])
            ,'UANG_ANGKUT'  : row[2]
            ,'ALOKASI'  : row[3]
     
    
            } for row in myresult]
    
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)


    return (item_json)





#============================================================================
# 6. /api/v1/atm/sortasi
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/monitoring_aut', methods=["GET"])
def get_monitoring_aut():


    var = ''
    print(request.args.get('dept1_id'))
    
    if request.args.get('dept1_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('dept1_id')+"'"
    
    
        
        # Create a cursor object
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """SELECT  
                     CAST(Due_Date as char) as Due_Date
                    ,CAST(Tanggal as char) as Tanggal
                    ,Cust_ID
                    ,FS_DEPOT_ID
                    ,CRNCY_ID
                    ,ACTN_ID
                    ,TOTAL_AMOUNT
                    ,Denom_Id
                    ,Kode_RCC
                    ,Kode_Depo
                    ,Jets_sts
                    ,Alokasi
                    ,funding_source
                    ,Ref_ATM
                    ,Pemenuhan
                    ,Uang_Angkut
                    FROM tbl_grp_aut_atm_dev
                    WHERE 1=1 AND Sts_Terima = 1 """+var+""" """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    
    if rc==0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
             
             'DUE_DATE' : str(row[0])
            ,'TANGGAL' : row[1]
            ,'CUST_id' : row[2]
            ,'FS_DEPOT_ID' : row[3]
            ,'CRNCY_ID' : row[4]
            ,'ACTN_ID' : row[5]
            ,'TOTAL_AMOUNT' : str(row[6])
            ,'denom_id' : row[7]
            ,'Kode_RCC' : row[8]
            ,'Kode_Depo' : row[9]
            ,'Jets_sts' : row[10]
            ,'Alokasi' : row[11]
            ,'funding_source' : row[12]
            ,'Ref_ATM' : row[13]
            ,'Pemenuhan' : row[14]
            ,'Uang_Angkut' : row[15]

            } for row in rows]
        #item_data = []
        #for row in rows:
        #    d = {}
        #    for i, col in enumerate(mycursor.description):
        #        d[col[0]] = row[i]
        #        item_data.append(d)

    # Convert the list of dictionaries to JSON and print it
    #item_data = json.dumps(result)


    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
 
 
 
 
 
 
#============================================================================
# 6. /api/v1/atm/sortasi
#============================================================================
@api_alokasi_routes.route('/api/v1/atm/monitoring_aut_done', methods=["POST"])
def get_monitoring_aut_done():


    var = ''
    print(request.form.get('ref_atm'))
    
    if request.form.get('ref_atm') is not None:
        post_ref_atm = request.form.get('ref_atm')+"'"
    
    # Create a cursor object
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    #3. update jets_sts_atm = 2
    query = """UPDATE tbl_grp_aut_atm_dev SET sts_terima = 2 WHERE REF_ATM = '"""+post_ref_atm+""" """

    #print(request.form)
    print(query)

    #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
    
    
    
    mycursor.execute(query)
    mydb.commit()
    
  
    rc = mycursor.rowcount
    
    if rc==0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = []
        #item_data = []
        #for row in rows:
        #    d = {}
        #    for i, col in enumerate(mycursor.description):
        #        d[col[0]] = row[i]
        #        item_data.append(d)

    # Convert the list of dictionaries to JSON and print it
    #item_data = json.dumps(result)


    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
 
 
 