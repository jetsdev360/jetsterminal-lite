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

api_jb_routes = Blueprint('api_jb_routes', __name__)




def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None



#============================================================================
# 1. API_LOGIN
#============================================================================
@api_jb_routes.route('/api/v1/login', methods=["GET"])
def api_login():

    get_user_id = request.args.get('user_id')
    get_password = request.args.get('password')
    
    query = """SELECT 
        *
    FROM login WHERE userid = '"""+str(get_user_id)+"""' and xpassword = '"""+str(get_password)+"""' """
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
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
        item_data = [
            {            
              'userid' : row[0]
            , 'nama' : row[2]
            , 'depot_comm' : row[18]
            , 'depot_atm' : row[20]
            } for row in myresult]
        
        # Konversi list menjadi JSON
        
    
    
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)
        

    #print ("id_task : " + str(id_task) )


    return (item_json)
    
#============================================================================
# 2. GET_CCR_LIST
#============================================================================
@api_jb_routes.route('/api/v1/get_ccr_list', methods=["GET"])
def get_ccr_list():

    var = '';
    
    print(request.args.get('dept1_id'))
    print(request.args.get('due_date'))
    
    if request.args.get('due_date') is not None:
        var = var + " AND due_date='"+request.args.get('due_date')+"'"
        
    if request.args.get('dept1_id') is not None:
        var = var + " AND dept1_id='"+request.args.get('dept1_id')+"'"
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """select 
         a.ID_COMMDEF
        ,a.dept1_id
        ,a.id_corders
        ,a.referenc_master
        ,a.actn_id
        ,a.CRNCY_ID
        ,b.den_amt_total
        ,a.due_date
        ,a.ord_date
        ,a.ord_time
        ,a.state_id
        ,a.username
        ,a.STATE_TIMESTAMP 
    from 
    (SELECT 
        ID_COMMDEF
        ,dept1_id
        ,id_corders
        ,referenc_master
        ,actn_id
        ,CRNCY_ID
        ,den_amt
        ,denom_id
        ,due_date
        ,ord_date
        ,ord_time
        ,state_id
        ,username
        ,STATE_TIMESTAMP 
        , row_number() over (partition by referenc_master order by due_date desc) as rn 
    FROM f_moc_corders 
    where 
        actn_id='5' """+var+""") a
    left join 
        (
        select REFERENC_MASTER, SUM(den_amt) as den_amt_total 
        from f_moc_corders
        group by REFERENC_MASTER
        ) b
        on b.REFERENC_MASTER = a.REFERENC_MASTER
    where a.rn = 1"""
    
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
             'ID_COMMDEF' : row[0]
            ,'dept1_id'  : row[1]
            ,'id_corders' : row[2]
            ,'referenc_master' : row[3]
            ,'actn_id' : row[4]
            ,'CRNCY_ID' : row[5]
            ,'den_amt_total' : str(row[6])
            ,'due_date' : str(row[7])
            ,'ord_date' : str(row[8])
            ,'ord_time' : str(row[9])
            ,'state_id' : row[10]
            ,'username' : row[11]
            ,'STATE_TIMESTAMP' : str(row[12])
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 3. GET_CCR_DETAIL
#============================================================================
@api_jb_routes.route('/api/v1/get_cc_detail', methods=["GET"])
def get_ccr_detail():

      
    referenc_master = request.args.get('referenc_master')

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    
    query = """SELECT 
	 a.ID_COMMDEF
	,a.dept1_id
	,a.id_corders
	,a.referenc_master
	,a.actn_id
	,a.CRNCY_ID
	,a.den_amt
	,a.denom_id
	,a.due_date
	,a.ord_date
	,a.ord_time
	,a.state_id
	,a.username
	,a.STATE_TIMESTAMP 
	, b.C_ADDR1 
	, b.C_ADDR2 
	, b.C_CITY 
	, b.CRD_ACC 
	, b.DEB_ACC 
	, b.BILL_ACC 
	, b.BRANCH_ID 
	, b.CASHP_ID 
	, b.C_NAME 
FROM f_moc_corders a
left join f_moc_comm_def b
	on b.ID_COMMDEF  = a.ID_COMMDEF  
where 
	a.referenc_master = '"""+str(referenc_master)+"""' """
    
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
             'ID_COMMDEF' : row[0]
            ,'dept1_id'  : row[1]
            ,'id_corders' : row[2]
            ,'referenc_master' : row[3]
            ,'actn_id' : row[4]
            ,'CRNCY_ID' : row[5]
            ,'den_amt' : str(row[6])
            ,'denom_id' : row[7]
            ,'due_date' : str(row[8])
            ,'ord_date' : str(row[9])
            ,'ord_time' : str(row[10])
            ,'state_id' : row[11]
            ,'username' : row[12]
            ,'STATE_TIMESTAMP' : str(row[13])
            
            , 'C_ADDR1' : str(row[14])
            , 'C_ADDR2' : str(row[15])
            , 'C_CITY' : str(row[16])
            , 'CRD_ACC' : str(row[17])
            , 'DEB_ACC' : str(row[18])
            , 'BILL_ACC' : str(row[19])
            , 'BRANCH_ID' : str(row[20])
            , 'CASHP_ID'  : str(row[21])
            , 'C_NAME' : str(row[22])
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    


#============================================================================
# 4. GET_CCD_LIST
#============================================================================
@api_jb_routes.route('/api/v1/get_ccd_list', methods=["GET"])
def get_ccd_list():

    var = '';
    
    print(request.args.get('dept1_id'))
    print(request.args.get('due_date'))
    
    if request.args.get('due_date') is not None:
        var = var + " AND due_date='"+request.args.get('due_date')+"'"
        
    if request.args.get('dept1_id') is not None:
        var = var + " AND dept1_id='"+request.args.get('dept1_id')+"'"
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """select 
         a.ID_COMMDEF
        ,a.dept1_id
        ,a.id_corders
        ,a.referenc_master
        ,a.actn_id
        ,a.CRNCY_ID
        ,b.den_amt_total
        ,a.due_date
        ,a.ord_date
        ,a.ord_time
        ,a.state_id
        ,a.username
        ,a.STATE_TIMESTAMP 
    from 
    (SELECT 
        ID_COMMDEF
        ,dept1_id
        ,id_corders
        ,referenc_master
        ,actn_id
        ,CRNCY_ID
        ,den_amt
        ,denom_id
        ,due_date
        ,ord_date
        ,ord_time
        ,state_id
        ,username
        ,STATE_TIMESTAMP 
        , row_number() over (partition by referenc_master order by due_date desc) as rn 
    FROM f_moc_corders 
    where 
        actn_id='4' """+var+""") a
    left join 
        (
        select REFERENC_MASTER, SUM(den_amt) as den_amt_total 
        from f_moc_corders
        group by REFERENC_MASTER
        ) b
        on b.REFERENC_MASTER = a.REFERENC_MASTER
    where a.rn = 1"""
    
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
             'ID_COMMDEF' : row[0]
            ,'dept1_id'  : row[1]
            ,'id_corders' : row[2]
            ,'referenc_master' : row[3]
            ,'actn_id' : row[4]
            ,'CRNCY_ID' : row[5]
            ,'den_amt_total' : str(row[6])
            ,'due_date' : str(row[7])
            ,'ord_date' : str(row[8])
            ,'ord_time' : str(row[9])
            ,'state_id' : row[10]
            ,'username' : row[11]
            ,'STATE_TIMESTAMP' : str(row[12])
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)




#============================================================================
# 5. GET_DEPT1_ID_LIST
#============================================================================
@api_jb_routes.route('/api/v1/get_depot_list', methods=["GET"])
def get_depot_list():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """select distinct dept1_id FROM f_moc_corders"""
    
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
             'dept1_id'  : row[0]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
    
    
    
    
    

#============================================================================
# 5. GET_DEPT1_ID_LIST
#============================================================================
@api_jb_routes.route('/api/v1/get_pjpur_list', methods=["GET"])
def get_pjpur_list():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """select distinct FS_DEPOT_ID FROM F_JB_ATM_DATA"""
    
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
             'FS_DEPOT_ID'  : row[0]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    

#============================================================================
# 6. /api/v1/atm/transaksi
#============================================================================
@api_jb_routes.route('/api/v1/atm/transaksi', methods=["GET"])
def get_atm_transaksi():


    var = ''
    print(request.args.get('dept1_id'))
    
    if request.args.get('dept1_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('dept1_id')+"'"
        
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
	REFERENC_MASTER
	,DUE_DATE
	,STATE_ID
	,CUST_id
	,FS_DEPOT_ID
	,CASHP_ID
	,CPTYP_ID
	,ACTN_ID
	,CRNCY_ID
	,TOTAL_AMOUNT
	,denom_id
	,SCHED_ID
	,Ord_Date
	,STATE_TIMESTAMP
	,UserName
	,MAX_CAPT 
FROM F_JB_ATM_DATA 
where actn_id='02' AND STATE_ID='APPROVED2' """+var+""" """
    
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
# 6. /api/v1/atm/transaksi
#============================================================================
@api_jb_routes.route('/api/v1/atm/transaksi_group', methods=["GET"])
def get_atm_transaksi_group():


    var = ''
    print(request.args.get('dept1_id'))
    
    if request.args.get('dept1_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('dept1_id')+"'"
        
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
     A.CUST_id
	,A.FS_DEPOT_ID
	,A.DUE_DATE
	,SUM(A.TOTAL_AMOUNT) as total_amount
	,B.Jets_sts
	,B.kode_rcc
	,B.kode_depo
FROM F_JB_ATM_DATA A
left join f_jb_cust_fld B
on B.REFERENC_MASTER  = A.REFERENC_MASTER 
where A.actn_id='02' AND A.STATE_ID='APPROVED2' 
and B.Jets_sts = 1  """+var+"""
group by A.CUST_ID , A.FS_DEPOT_ID , A.DUE_DATE  , B.Jets_sts , B.kode_rcc , B.kode_depo ORDER by A.DUE_DATE ASC """
    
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
             'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DUE_DATE' : str(row[2])

            ,'TOTAL_AMOUNT' : str(row[3])
            ,'JETS_STS' : row[4]
            ,'KODE_RCC' : row[5]
            ,'KODE_DEPO' : row[6]
           
    
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    

#============================================================================
# 7. /api/v1/atm/transaksi_detail
#============================================================================
@api_jb_routes.route('/api/v1/atm/transaksi_detail', methods=["GET"])
def get_atm_transaksi_detail():

    var = ''
    print(request.args.get('referenc_master'))
    
    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
	REFERENC_MASTER
	,DUE_DATE
	,STATE_ID
	,CUST_id
	,FS_DEPOT_ID
	,CASHP_ID
	,CPTYP_ID
	,ACTN_ID
	,CRNCY_ID
	,TOTAL_AMOUNT
	,denom_id
	,SCHED_ID
	,Ord_Date
	,STATE_TIMESTAMP
	,UserName
	,MAX_CAPT 
FROM F_JB_ATM_DATA 
where actn_id='02' AND STATE_ID='APPROVED2' """+var+""" """
    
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
# 7. /api/v1/atm/transaksi_group_detail
#============================================================================
@api_jb_routes.route('/api/v1/atm/transaksi_group_detail', methods=["GET"])
def get_atm_transaksi_group_detail():

    var = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('due_date'))

    
    
    if request.args.get('fs_depot_id') is not None:
        var = var + " AND a.fs_depot_id='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('due_date') is not None:
        var = var + " AND a.due_date='"+request.args.get('due_date')+"'"
            
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
	 a.REFERENC_MASTER
	,a.DUE_DATE
	,a.STATE_ID
	,a.CUST_id
	,a.FS_DEPOT_ID
	,a.CASHP_ID
	,a.CPTYP_ID
	,a.ACTN_ID
	,a.CRNCY_ID
	,a.TOTAL_AMOUNT
	,a.denom_id
	,a.SCHED_ID
	,a.Ord_Date
	,a.STATE_TIMESTAMP
	,a.UserName
	,a.MAX_CAPT 
	,b.alokasi
	,b.funding_source 
	,b.Ref_ATM 
	,b.Pemenuhan 
	,b.Uang_Angkut 
	,b.Kurang_angkut 
FROM F_JB_ATM_DATA a 
left join tbl_grp_aut_atm_dev b
on b.FS_DEPOT_ID = a.FS_DEPOT_ID 
and b.Due_Date  = a.DUE_DATE 
and b.Denom_Id  = a.DENOM_ID
where a.actn_id='02' AND a.STATE_ID='APPROVED2' """+var+""" """
    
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
            ,'DENOM_ID' : row[10]
            ,'SCHED_ID' : str(row[11])
            ,'ORD_DATE' : str(row[12])
            ,'STATE_TIMESTAMP' : str(row[13])
            ,'UserName' : row[14]
            ,'MAX_CAPT'  : row[15]
            
            ,'ALOKASI' : str(row[16])
            ,'FUNDING_SOURCE' : str(row[17])
            ,'REF_ATM' : str(row[18])
            ,'PEMENUHAN' : row[19]
            ,'UANG_ANGKUT'  : row[20]
            ,'KURANG_ANGKUT'  : row[21]
            
    
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
  
  
  
 

#============================================================================
# 7. /api/v1/atm/transaksi_group_detail
#============================================================================
@api_jb_routes.route('/api/v1/atm/transaksi_group_insert', methods=["POST"])
def get_atm_transaksi_group_insert():

    var = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('due_date'))

    
    
    if request.args.get('fs_depot_id') is not None:
        var = var + " AND a.fs_depot_id='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('due_date') is not None:
        var = var + " AND a.due_date='"+request.args.get('due_date')+"'"
            
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
	 a.REFERENC_MASTER
	,a.DUE_DATE
	,a.STATE_ID
	,a.CUST_id
	,a.FS_DEPOT_ID
	,a.CASHP_ID
	,a.CPTYP_ID
	,a.ACTN_ID
	,a.CRNCY_ID
	,a.TOTAL_AMOUNT
	,a.denom_id
	,a.SCHED_ID
	,a.Ord_Date
	,a.STATE_TIMESTAMP
	,a.UserName
	,a.MAX_CAPT 
	,b.alokasi
	,b.funding_source 
	,b.Ref_ATM 
	,b.Pemenuhan 
	,b.Uang_Angkut 
	,b.Kurang_angkut 
FROM F_JB_ATM_DATA a 
left join tbl_grp_aut_atm_dev b
on b.FS_DEPOT_ID = a.FS_DEPOT_ID 
and b.Due_Date  = a.DUE_DATE 
and b.Denom_Id  = a.DENOM_ID
where a.actn_id='02' AND a.STATE_ID='APPROVED2' """+var+""" """
    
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
            ,'DENOM_ID' : row[10]
            ,'SCHED_ID' : str(row[11])
            ,'ORD_DATE' : str(row[12])
            ,'STATE_TIMESTAMP' : str(row[13])
            ,'UserName' : row[14]
            ,'MAX_CAPT'  : row[15]
            
            ,'ALOKASI' : str(row[16])
            ,'FUNDING_SOURCE' : str(row[17])
            ,'REF_ATM' : str(row[18])
            ,'PEMENUHAN' : row[19]
            ,'UANG_ANGKUT'  : row[20]
            ,'KURANG_ANGKUT'  : row[21]
            
    
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    




#============================================================================
# 8. /api/v1/atm/alokasi_temp
#============================================================================
@api_jb_routes.route('/api/v1/atm/alokasi_temp', methods=["GET"])
def get_atm_alokasi_temp():

    var = ''
    print(request.args.get('referenc_master'))
    
    if request.args.get('referenc_master') is not None:
        var = var + " AND REFERENC_MASTER='"+request.args.get('referenc_master')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    

    query = """Select 
	  REFERENC_MASTER
    , CASHP_ID
    , CPTYP_ID
    , ACTN_ID
    , SCHED_ID
    , ORD_DATE
    , DUE_DATE
    , STATE_ID
    , STATE_TIMESTAMP
    , CRNCY_ID
    , TOTAL_AMOUNT
    , FS_DEPOT_ID
    , USERNAME
    , CUST_ID
    , DENOM_ID
    , MAX_CAPT
    , KD_REGIONAL
    , KD_KANCAKO
    , ALOKASI
    , FUNDING_SOURCE
    , REF_ATM
    , VAULT_ID
    , PEMENUHAN
    , UANG_ANGKUT
    , KURANG_ANGKUT
    , TANGGAL
FROM F_JB_ATM_DATA_tmp where 1=1 """+var+""" """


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
        
              'FEFERENC_MASTER' : row[0] 
            , 'CASHP_ID' : row[1] 
            , 'CPTYP_ID' : row[2] 
            , 'ACTN_ID' : row[3] 
            , 'SCHED_ID' : row[4] 
            , 'ORD_DATE' : str(row[5])
            , 'DUE_DATE' : str(row[6])
            , 'STATE_ID' : row[7] 
            , 'STATE_TIMESTAMP' : str(row[8]) 
            , 'CRNCY_ID' : row[9] 
            , 'TOTAL_AMOUNT' : str(row[10])
            , 'FS_DEPOT_ID' : row[11] 
            , 'USERNAME' : row[12] 
            , 'CUST_ID' : row[13] 
            , 'DENOM_ID' : row[14] 
            , 'MAX_CAPT' : row[15] 
            , 'KD_REGIONAL' : row[16] 
            , 'KD_KANCAKO' : row[17] 
            , 'ALOKASI' : row[18] 
            , 'FUNDING_SOURCE' : row[19] 
            , 'REF_ATM' : row[20] 
            , 'VAULT_ID' : row[21] 
            , 'PEMENUHAN' : row[22] 
            , 'UANG_ANGKUT' : row[23] 
            , 'KURANG_ANGKUT' : row[24] 
            , 'TANGGAL' : str(row[25]) 
    
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    

#============================================================================
# 9. /api/v1/atm/alokasi_temp
#============================================================================
@api_jb_routes.route('/api/v1/atm/alokasi_temp', methods=["POST"])
def post_atm_alokasi_temp():

    if request.method == 'POST':
        var = ''
        print(request.form.get('referenc_master'))
        print(request.form.get('alokasi_uang_tunai'))
        print(request.form.get('sumber_dana'))
        print(request.form.get('pemenuhan'))
        print(request.form.get('uang_diangkut'))
        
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
        urang_angkut = post_alokasi_uang_tunai - post_uang_diangkut
        
        query = """INSERT INTO F_JB_ATM_DATA_tmp 
                    SELECT 
                        REFERENC_MASTER
                        , CASHP_ID
                        , CPTYP_ID
                        , ACTN_ID
                        , SCHED_ID
                        , ORD_DATE
                        , DUE_DATE
                        , STATE_ID
                        , STATE_TIMESTAMP
                        , CRNCY_ID
                        , TOTAL_AMOUNT
                        , FS_DEPOT_ID
                        , USERNAME
                        , CUST_ID
                        , DENOM_ID
                        , MAX_CAPT
                        , '' as KD_REGIONAL
                        , '' as KD_KANCAKO
                        , """+post_alokasi_uang_tunai+""" as ALOKASI
                        , '"""+post_sumber_dana+"""' as FUNDING_SOURCE
                        , '' as REF_ATM
                        , '' as VAULT_ID
                        , '"""+post_pemenuhan+"""' as PEMENUHAN
                        , """+post_uang_diangkut+""" as UANG_ANGKUT
                        , """+kurang_angkut+""" as KURANG_ANGKUT
                        , '2024-03-28' as TANGGAL
                    FROM 
                    F_JB_ATM_DATA where actn_id='02' AND STATE_ID='APPROVED2' and REFERENC_MASTER ='"""+post_referenc_master+"""' """    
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
    
    

#============================================================================
# 10. /api/v1/atm/alokasi_temp
#============================================================================
@api_jb_routes.route('/api/v1/atm/alokasi_temp', methods=["UPDATE"])
def update_atm_alokasi_temp():

    var = ''
    print(request.args.get('referenc_master'))
    
    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
	REFERENC_MASTER
	,DUE_DATE
	,STATE_ID
	,CUST_id
	,FS_DEPOT_ID
	,CASHP_ID
	,CPTYP_ID
	,ACTN_ID
	,CRNCY_ID
	,TOTAL_AMOUNT
	,denom_id
	,SCHED_ID
	,Ord_Date
	,STATE_TIMESTAMP
	,UserName
	,MAX_CAPT 
FROM F_JB_ATM_DATA 
where actn_id='02' AND STATE_ID='APPROVED2' """+var+""" """
    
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
# 11. /api/v1/atm/alokasi_temp
#============================================================================
@api_jb_routes.route('/api/v1/atm/alokasi_temp', methods=["DELETE"])
def delete_atm_alokasi_temp():

    var = ''
    print(request.args.get('referenc_master'))
    
    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    

    query = """Select 
	FEFERENC_MASTER
    , CASHP_ID
    , CPTYP_ID
    , ACTN_ID
    , SCHED_ID
    , ORD_DATE
    , DUE_DATE
    , STATE_ID
    , STATE_TIMESTAMP
    , CRNCY_ID
    , TOTAL_AMOUNT
    , FS_DEPOT_ID
    , USERNAME
    , CUST_ID
    , DENOM_ID
    , MAX_CAPT
    , KD_REGIONAL
    , KD_KANCAKO
    , ALOKASI
    , FUNDING_SOURCE
    , REF_ATM
    , VAULT_ID
    , PEMENUHAN
    , UANG_ANGKUT
    , KURANG_ANGKUT
    , TANGGAL
FROM F_JB_ATM_DATA_tmp where 1=1 """+var+""" """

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
           
             'RFEFERENC_MASTER' : row[0]
            , 'CASHP_ID' : row[1] 
            , 'CPTYP_ID' : row[2] 
            , 'ACTN_ID' : row[3] 
            , 'SCHED_ID' : row[4] 
            , 'ORD_DATE' : str(row[5]) 
            , 'DUE_DATE' : str(row[6]) 
            , 'STATE_ID' : row[7] 
            , 'STATE_TIMESTAMP' : str(row[8]) 
            , 'CRNCY_ID' : row[9] 
            , 'TOTAL_AMOUNT' : row[10] 
            , 'FS_DEPOT_ID' : row[11] 
            , 'USERNAME' : row[12] 
            , 'CUST_ID' : row[13] 
            , 'DENOM_ID' : row[14] 
            , 'MAX_CAPT' : row[15] 
            , 'KD_REGIONAL' : row[16] 
            , 'KD_KANCAKO' : row[17] 
            , 'ALOKASI' : row[18] 
            , 'FUNDING_SOURCE' : row[19] 
            , 'REF_ATM' : row[20] 
            , 'VAULT_ID' : row[21] 
            , 'PEMENUHAN' : row[22] 
            , 'UANG_ANGKUT' : row[23] 
            , 'KURANG_ANGKUT' : row[24] 
            , 'TANGGAL' : str(row[25])  
    
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
  
  
  
  
 
#============================================================================
# 12. /api/v1/atm/alokasi_dev
#============================================================================
@api_jb_routes.route('/api/v1/atm/alokasi_dev', methods=["GET"])
def get_atm_alokasi_dev():

    var = ''
    print(request.args.get('referenc_master'))
    
    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
	REFERENC_MASTER
    , CASHP_ID
    , CPTYP_ID
    , ACTN_ID
    , SCHED_ID
    , ORD_DATE
    , DUE_DATE
    , STATE_ID
    , STATE_TIMESTAMP
    , CRNCY_ID
    , TOTAL_AMOUNT
    , FS_DEPOT_ID
    , USERNAME
    , CUST_ID
    , DENOM_ID
    , MAX_CAPT
    , KD_REGIONAL
    , KD_KANCAKO
    , ALOKASI
    , FUNDING_SOURCE
    , REF_ATM
    , VAULT_ID
    , PEMENUHAN
    , UANG_ANGKUT
    , KURANG_ANGKUT
    , TANGGAL
FROM F_JB_ATM_DATA_dev
where 1=1 """+var+""" """
    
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
            
              'REFERENC_MASTER' : row[0]
            , 'CASHP_ID' : row[1] 
            , 'CPTYP_ID' : row[2] 
            , 'ACTN_ID' : row[3] 
            , 'SCHED_ID' : row[4] 
            , 'ORD_DATE' : str(row[5]) 
            , 'DUE_DATE' : str(row[6]) 
            , 'STATE_ID' : row[7] 
            , 'STATE_TIMESTAMP' : str(row[8]) 
            , 'CRNCY_ID' : row[9] 
            , 'TOTAL_AMOUNT' : row[10] 
            , 'FS_DEPOT_ID' : row[11] 
            , 'USERNAME' : row[12] 
            , 'CUST_ID' : row[13] 
            , 'DENOM_ID' : row[14] 
            , 'MAX_CAPT' : row[15] 
            , 'KD_REGIONAL' : row[16] 
            , 'KD_KANCAKO' : row[17] 
            , 'ALOKASI' : row[18] 
            , 'FUNDING_SOURCE' : row[19] 
            , 'REF_ATM' : row[20] 
            , 'VAULT_ID' : row[21] 
            , 'PEMENUHAN' : row[22] 
            , 'UANG_ANGKUT' : row[23] 
            , 'KURANG_ANGKUT' : row[24] 
            , 'TANGGAL' : str(row[25])  

            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)







#============================================================================
# 13. /api/v1/setting/user
#============================================================================
@api_jb_routes.route('/api/v1/setting/user', methods=["GET"])
def get_setting_user():

    var = ''
    print(request.args.get('userid'))
    
    if request.args.get('userid') is not None:
        var = var + " AND userid='"+request.args.get('userid')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
       userid, XPassword, Nama, Edt, InputX, Inps, Edps, Tbl, Approved, ATM, Branch, Commercial
       , tgl_buka, Tgl_aktif, Aktif_ps, Status_ps, Access, Posisi
       , Depot_comm, Nama_dpt_comm, depot_atm, nama_dpt_atm
       , RCC, nama_rcc, kd_depo, nama_depo, depo, kd_rcc, AUT, Kode_bank, Nama_bank
FROM login 
where 1=1 """+var+""" """
    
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
            'userid' : row[0]
            ,'xpassword' : row[1]
            ,'nama' : row[2]
            ,'edt' : row[3]
            ,'inputx' : row[4]
            ,'inps' : row[5]
            ,'edps' : row[6]
            ,'tbl' : row[7]
            ,'approved' : row[8]
            ,'atm' : row[9]
            ,'branch' : row[10]
            ,'commercial' : row[11]
            ,'tgl_buka' : row[12]
            ,'tgl_aktif' : row[13]
            ,'aktif_ps' : row[14]
            ,'status_ps' : row[15]
            ,'access' : row[16]
            ,'posisi' : row[17]
            ,'depot_comm' : row[18]
            ,'nama_dpt_comm' : row[19]
            ,'depot_atm' : row[20]
            ,'nama_dpt_atm' : row[21]
            ,'rcc' : row[22]
            ,'nama_rcc' : row[23]
            ,'kd_depo' : row[24]
            ,'nama_depo' : row[25]
            ,'depo' : row[26]
            ,'kd_rcc' : row[27]
            ,'aut' : row[28]
            ,'kode_bank' : row[29]
            ,'nama_bank' : row[30]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)


#============================================================================
# 13. /api/v1/setting/user
#============================================================================
@api_jb_routes.route('/api/v1/setting/user', methods=["POST"])
def post_setting_user():

    var = ''
    if request.method == 'POST':
        var = ''
        print(request.form.get('userid'))
        print(request.form.get('XPassword'))
        print(request.form.get('Nama'))
        print(request.form.get('Edt'))
        print(request.form.get('InputX'))
        print(request.form.get('Inps'))
        print(request.form.get('Edps'))
        print(request.form.get('Tbl'))
        print(request.form.get('Approved'))
        print(request.form.get('ATM'))
        print(request.form.get('Branch'))
        print(request.form.get('Commercial'))
        print(request.form.get('tgl_buka'))
        print(request.form.get('Tgl_aktif'))
        print(request.form.get('Aktif_ps'))
        print(request.form.get('Status_ps'))
        print(request.form.get('Access'))
        print(request.form.get('Posisi'))
        print(request.form.get('Depot_comm'))
        print(request.form.get('Nama_dpt_comm'))
        print(request.form.get('depot_atm'))
        print(request.form.get('nama_dpt_atm'))
        print(request.form.get('RCC'))
        print(request.form.get('nama_rcc'))
        print(request.form.get('kd_depo'))
        print(request.form.get('nama_depo'))
        print(request.form.get('depo'))
        print(request.form.get('kd_rcc'))
        print(request.form.get('AUT'))
        print(request.form.get('Kode_bank'))
        print(request.form.get('Nama_bank'))
        
        if request.form.get('userid') is not None:
            post_userid = request.form.get('userid')
        if request.form.get('XPassword') is not None:
            post_XPassword = request.form.get('XPassword')
        if request.form.get('Nama') is not None:
            post_Nama = request.form.get('Nama')
        if request.form.get('Edt') is not None: 
            post_Edt = request.form.get('Edt') 
        if request.form.get('InputX') is not None:
            post_InputX = request.form.get('InputX')
        if request.form.get('Inps') is not None:
            post_Inps = request.form.get('Inps')
        if request.form.get('Edps') is not None:
            post_Edps = request.form.get('Edps')
        if request.form.get('Tbl') is not None:
            post_Tbl = request.form.get('Tbl')
        if request.form.get('Approved') is not None:
            post_Approved = request.form.get('Approved')
        if request.form.get('ATM') is not None:
            post_ATM = request.form.get('ATM')
        if request.form.get('Branch') is not None:
            post_Branch = request.form.get('Branch')
        if request.form.get('Commercial') is not None:
            post_Commercial = request.form.get('Commercial')
        if request.form.get('tgl_buka') is not None:
            post_tgl_buka = request.form.get('tgl_buka')
        if request.form.get('Tgl_aktif') is not None:
            post_Tgl_aktif = request.form.get('Tgl_aktif')
        if request.form.get('Aktif_ps') is not None:
            post_Aktif_ps = request.form.get('Aktif_ps')
        if request.form.get('Status_ps') is not None:
            post_Status_ps = request.form.get('Status_ps')
        if request.form.get('Access') is not None:
            post_Access = request.form.get('Access')
        if request.form.get('Posisi') is not None:
            post_Posisi = request.form.get('Posisi')
        if request.form.get('Depot_comm') is not None:
            post_Depot_comm = request.form.get('Depot_comm')
        if request.form.get('Nama_dpt_comm') is not None:
            post_Nama_dpt_comm = request.form.get('Nama_dpt_comm')
        if request.form.get('depot_atm') is not None:
            post_depot_atm = request.form.get('depot_atm')
        if request.form.get('nama_dpt_atm') is not None:
            post_nama_dpt_atm = request.form.get('nama_dpt_atm')
        if request.form.get('RCC') is not None:
            post_RCC = request.form.get('RCC')
        if request.form.get('nama_rcc') is not None:
            post_nama_rcc = request.form.get('nama_rcc')
        if request.form.get('kd_depo') is not None:
            post_kd_depo = request.form.get('kd_depo')
        if request.form.get('nama_depo') is not None:
            post_nama_depo = request.form.get('nama_depo')
        if request.form.get('depo') is not None:
            post_depo = request.form.get('depo')
        if request.form.get('kd_rcc') is not None:
            post_kd_rcc = request.form.get('kd_rcc')
        if request.form.get('AUT') is not None:
            post_AUT = request.form.get('AUT')
        if request.form.get('Kode_bank') is not None:
            post_Kode_bank = request.form.get('Kode_bank')
        if request.form.get('Nama_bank') is not None:
            post_Nama_bank = request.form.get('Nama_bank')
                
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        kurang_angkut = 0
        urang_angkut = post_alokasi_uang_tunai - post_uang_diangkut
        
        query = """INSERT INTO login () VAUES (
                    """+post_userid+"""
                    ,"""+post_xpassword+"""
                    ,"""+post_nama+"""
                    ,"""+post_edt+"""
                    ,"""+post_inputx+"""
                    ,"""+post_inps+"""
                    ,"""+post_edps+"""
                    ,"""+post_tbl+"""
                    ,"""+post_approved+"""
                    ,"""+post_atm+"""
                    ,"""+post_branch+"""
                    ,"""+post_commercial+"""
                    ,"""+post_tgl_buka+"""
                    ,"""+post_tgl_aktif+"""
                    ,"""+post_aktif_ps+"""
                    ,"""+post_status_ps+"""
                    ,"""+post_access+"""
                    ,"""+post_posisi+"""
                    ,"""+post_depot_comm+"""
                    ,"""+post_nama_dpt_comm+"""
                    ,"""+post_depot_atm+"""
                    ,"""+post_nama_dpt_atm+"""
                    ,"""+post_rcc+"""
                    ,"""+post_nama_rcc+"""
                    ,"""+post_kd_depo+"""
                    ,"""+post_nama_depo+"""
                    ,"""+post_depo+"""
                    ,"""+post_kd_rcc+"""
                    ,"""+post_aut+"""
                    ,"""+post_kode_bank+"""
                    ,"""+post_nama_bank+"""
                    )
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
            'userid' : row[0]
            ,'xpassword' : row[1]
            ,'nama' : row[2]
            ,'edt' : row[3]
            ,'inputx' : row[4]
            ,'inps' : row[5]
            ,'edps' : row[6]
            ,'tbl' : row[7]
            ,'approved' : row[8]
            ,'atm' : row[9]
            ,'branch' : row[10]
            ,'commercial' : row[11]
            ,'tgl_buka' : row[12]
            ,'tgl_aktif' : row[13]
            ,'aktif_ps' : row[14]
            ,'status_ps' : row[15]
            ,'access' : row[16]
            ,'posisi' : row[17]
            ,'depot_comm' : row[18]
            ,'nama_dpt_comm' : row[19]
            ,'depot_atm' : row[20]
            ,'nama_dpt_atm' : row[21]
            ,'rcc' : row[22]
            ,'nama_rcc' : row[23]
            ,'kd_depo' : row[24]
            ,'nama_depo' : row[25]
            ,'depo' : row[26]
            ,'kd_rcc' : row[27]
            ,'aut' : row[28]
            ,'kode_bank' : row[29]
            ,'nama_bank' : row[30]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
    
    
    
    
    
    
    

#============================================================================
# 13. /api/v1/setting/mapping
#============================================================================
@api_jb_routes.route('/api/v1/setting/mapping', methods=["GET"])
def get_setting_mapping():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
      pjpur, nama_pjpur, rcc, kode_rcc, nama_rcc, depo, kode_depo, nama_depo, bank, nama_bank,email_pjpur, email_rcc, email_depo
FROM tbl_mapping 
where 1=1 """+var+""" """
    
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
             'pjpur' : row[0]
            ,'nama_pjpur' : row[1]
            ,'rcc' : row[2]
            ,'kode_rcc' : row[3]
            ,'nama_rcc' : row[4]
            ,'depo' : row[5]
            ,'kode_depo' : row[6]
            ,'nama_depo' : row[7]
            ,'bank' : row[8]
            ,'nama_bank' : row[9]
            ,'email_pjpur' : row[10]
            ,'email_rcc' : row[11]
            ,'email_depo' : row[12]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)







#============================================================================
# 14. /api/v1/setting/mapping
#============================================================================
@api_jb_routes.route('/api/v1/setting/mapping', methods=["GET"])
def get_setting_mapping():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
      pjpur, nama_pjpur, rcc, kode_rcc, nama_rcc, depo, kode_depo, nama_depo, bank, nama_bank,email_pjpur, email_rcc, email_depo
FROM tbl_mapping 
where 1=1 """+var+""" """
    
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
             'pjpur' : row[0]
            ,'nama_pjpur' : row[1]
            ,'rcc' : row[2]
            ,'kode_rcc' : row[3]
            ,'nama_rcc' : row[4]
            ,'depo' : row[5]
            ,'kode_depo' : row[6]
            ,'nama_depo' : row[7]
            ,'bank' : row[8]
            ,'nama_bank' : row[9]
            ,'email_pjpur' : row[10]
            ,'email_rcc' : row[11]
            ,'email_depo' : row[12]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
    
 
 
 
 
 

#============================================================================
# 6. /api/v1/atm/sortasi_group
#============================================================================
@api_jb_routes.route('/api/v1/atm/sortasi_group', methods=["GET"])
def get_atm_sortasi_group():


    var = ''
    print(request.args.get('dept1_id'))
    
    if request.args.get('dept1_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('dept1_id')+"'"
        
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select 
	REFERENC_MASTER
	,DUE_DATE
	,STATE_ID
	,CUST_id
	,FS_DEPOT_ID
	,CASHP_ID
	,CPTYP_ID
	,ACTN_ID
	,CRNCY_ID
	,TOTAL_AMOUNT
	,denom_id
	,SCHED_ID
	,Ord_Date
	,STATE_TIMESTAMP
	,UserName
	,MAX_CAPT 
FROM F_JB_ATM_DATA 
where actn_id='02' AND STATE_ID='APPROVED2' """+var+""" """
    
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
# 9. /api/v1/atm/sortasi_group_insert
#============================================================================
@api_jb_routes.route('/api/v1/atm/sortasi_group_insert', methods=["POST"])
def post_atm_sortasi_group_insert():

    if request.method == 'POST':
        var = ''
        print(request.form.get('nomor_or'))
        print(request.form.get('actn_id'))
        print(request.form.get('den_amt'))
        print(request.form.get('ref_hasil'))
        print(request.form.get('crncy_id'))
        print(request.form.get('denom_id'))
        print(request.form.get('type_den'))
        print(request.form.get('pcs'))
        print(request.form.get('amount'))
        print(request.form.get('emisi'))
        print(request.form.get('kualitas'))
        print(request.form.get('tanggal'))
        print(request.form.get('jam'))
        print(request.form.get('userid'))
        print(request.form.get('proses'))
        print(request.form.get('uns_amt'))
        print(request.form.get('selisih'))
        print(request.form.get('dept1_id'))
        print(request.form.get('vault_id'))
        print(request.form.get('ref_atm'))
        print(request.form.get('kode_depo'))
        print(request.form.get('cust_id'))
        print(request.form.get('ser_svr'))
        
        if request.form.get('nomor_or') is not None:
            post_nomor_or = request.form.get('nomor_or')
            
        if request.form.get('actn_id') is not None:
            post_actn_id = request.form.get('actn_id')
            
        if request.form.get('den_amt') is not None:
            post_den_amt = request.form.get('den_amt')
            
        if request.form.get('ref_hasil') is not None:
            post_ref_hasil= request.form.get('ref_hasil')
            
        if request.form.get('crncy_id') is not None:
            post_crncy_id = request.form.get('crncy_id')
            
        if request.form.get('denom_id') is not None:
            post_denom_id = request.form.get('denom_id')    
        if request.form.get('type_den') is not None:
            post_type_den= request.form.get('type_den')    
        if request.form.get('pcs') is not None:
            post_pcs = request.form.get('pcs')    
        if request.form.get('amount') is not None:
            post_amount = request.form.get('amount')    
        if request.form.get('emisi') is not None:
            post_emisi = request.form.get('emisi')    
        if request.form.get('kualitas') is not None:
            post_kualitas = request.form.get('kualitas')    
        if request.form.get('tanggal') is not None:
            post_tanggal= request.form.get('tanggal')    
        if request.form.get('jam') is not None:
            post_jam = request.form.get('jam')    
        if request.form.get('userid') is not None:
            post_userid = request.form.get('userid')    
        if request.form.get('proses') is not None:
            post_proses = request.form.get('proses')    
        if request.form.get('uns_amt') is not None:
            post_uns_amt = request.form.get('uns_amt')    
        if request.form.get('selisih') is not None:
            post_selisih = request.form.get('selisih')    
        if request.form.get('dept1_id') is not None:
            post_dept1_id = request.form.get('dept1_id')    
        if request.form.get('vault_id') is not None:
            post_vault_id= request.form.get('vault_id')    
        if request.form.get('ref_atm') is not None:
            post_ref_atm = request.form.get('ref_atm')    
            
        if request.form.get('kode_rcc') is not None:
            post_kode_rcc= request.form.get('kode_rcc')  
        if request.form.get('kode_depo') is not None:
            post_kode_depo = request.form.get('kode_depo')    
        if request.form.get('cust_id') is not None:
            post_cust_id = request.form.get('cust_id')    
        if request.form.get('ser_svr') is not None:
            post_ser_svr = request.form.get('ser_svr')
                
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        kurang_angkut = 0
        urang_angkut = post_alokasi_uang_tunai - post_uang_diangkut
        
        query = """INSERT INTO tbl_hasil_sortasi_atm 
                    SELECT 
                         '"""+post_nomor_or+"""' AS NOMOR_OR
                        ,'"""+post_actn_id+""" AS ACTN_ID 
                        ,"""+post_den_amt+""" AS DEN_AMT
                        ,'"""+post_ref_hasil+""" AS REF_HASIL
                        ,'"""+post_crncy_id+"""' AS CRNCY_ID
                        ,"""+post_denom_id+""" AS DENOM_ID
                        ,'"""+post_type_den+"""' AS TYPE_DEN 
                        ,'"""+post_pcs+"""' AS PCS
                        ,"""+post_amount+"""AS AMOUNT
                        ,'"""+post_emisi+"""' AS EMISI
                        ,'"""+post_kualitas+"""' AS KUALITAS
                        ,'"""+post_tanggal+"""' AS TANGGAL
                        ,'"""+post_jam+""" AS JAM
                        ,'"""+post_userid+"""' AS USERID
                        ,'"""+post_proses+"""' AS PROSES
                        ,"""+post_uns_amt+""" AS UNS_AMT
                        ,"""+post_selisih+""" AS SELISIH
                        ,'"""+post_dept1_id+"""' AS DEPT1_ID
                        ,'"""+post_vault_id+"""' AS VAULT_ID
                        ,'"""+post_ref_atm+"""' AS REF_ATM
                        ,'"""+post_ser_svr+"""' AS KODE_RCC
                        ,'"""+post_kode_depo+"""' AS KODE_DEPO
                        ,'"""+post_cust_id+"""' AS CUST_ID
                        ,'"""+post_ser_svr+"""' AS SER_SVR"""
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