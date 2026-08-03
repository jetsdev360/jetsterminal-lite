from flask import Blueprint, redirect, render_template, url_for, session, request
from functools import wraps
from sqlalchemy import text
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

api_sortasi_routes = Blueprint('api_sortasi_routes', __name__)


def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None

#============================================================================
# 6. /api/v1/atm/sortasi
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi', methods=["GET"])
def get_atm_sortasi():


    var = ''
    print(request.args.get('dept1_id'))
    
    if request.args.get('dept1_id') is not None:
        var_pjpur = request.args.get('dept1_id')
    

    
    mydb = connect_to_database()
    
    # Create a cursor object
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
                    WHERE 1=1 AND Sts_Terima = 2 AND (sts_sortasi is null or sts_sortasi NOT IN ('Y','N')) AND FS_DEPOT_ID='"""+var_pjpur+"""' 
                    
               UNION 
               SELECT  
                     '' as Due_Date
                    ,CAST(Tanggal as char) as Tanggal
                    ,Cust_ID as Cust_ID
                    ,Dept1_ID 
                    ,CRNCY_ID
                    ,ACTN_ID
                    ,AMOUNT
                    ,Denom_Id
                    ,Kode_RCC
                    ,Kode_Depo
                    , '' as Jets_sts
                    ,AMOUNT as Alokasi
                    ,'Hasil Selisih' as funding_source
                    ,Ref_hasil as Ref_ATM
                    ,'' as Pemenuhan
                    ,AMOUNT as Uang_Angkut
                    FROM tbl_hasil_selisih_atm
                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') AND Dept1_id = '"""+var_pjpur+"""'
               
               
               """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    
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
@api_sortasi_routes.route('/api/v1/atm/sortasi_selisih', methods=["GET"])
def get_atm_sortasi_selisih():


    var = ''
    print(request.args.get('dept1_id'))
    
    if request.args.get('dept1_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('dept1_id')+"'"
    
    
    mydb = connect_to_database()
    # Create a cursor object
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
                    WHERE 1=1 AND Sts_Terima = 2 AND (sts_sortasi is null or sts_sortasi NOT IN ('Y','N')) """+var+""" """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    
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
@api_sortasi_routes.route('/api/v1/atm/sortasi_pending', methods=["GET"])
def get_atm_sortasi_pending():


    var = ''
    print(request.args.get('dept1_id'))
    
    if request.args.get('dept1_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('dept1_id')+"'"
    
    
        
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
                    WHERE 1=1 AND  Sts_Terima = 2 and sts_sortasi ='N' """+var+""" """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    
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
# 6. /api/v1/atm/sortasi_detail
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_detail', methods=["GET"])
def get_atm_sortasi_detail():


    var = ''
    print(request.args.get('ref_atm'))
    
    if request.args.get('ref_atm') is not None:
        var = var + " AND Ref_ATM='"+request.args.get('ref_atm')+"'"
    
    
        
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
                    WHERE 1=1 """+var+""" """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    
    print(query)
    
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    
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
# 6. /api/v1/atm/sortasi_detail
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_detail_selisih', methods=["GET"])
def get_atm_sortasi_selisih_detail():


    var = ''
    print(request.args.get('ref_atm'))
    
    if request.args.get('ref_atm') is not None:
        var = var + " AND Ref_hasil='"+request.args.get('ref_atm')+"'"
    
    
        
    # Create a cursor object
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """SELECT  
                     '' as Due_Date
                    ,CAST(Tanggal as char) as Tanggal
                    ,Cust_ID
                    ,Dept1_ID 
                    ,CRNCY_ID
                    ,ACTN_ID
                    ,AMOUNT 
                    ,Denom_Id
                    ,Kode_RCC
                    ,Kode_Depo
                    ,'' as Jets_sts
                    ,'' as Alokasi
                    ,'Hasil Selisih' as funding_source
                    ,ref_hasil as Ref_ATM
                    ,'' as Pemenuhan
                    ,AMOUNT as Uang_Angkut
                    FROM tbl_hasil_selisih_atm thsa 
                    WHERE 1=1 and sts_kirim = '2'  """+var+""" """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    
    print(query)
    
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    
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
            ,'Uang_Angkut' : str(row[15])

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
# 6. /api/v1/atm/sortasi_detail_data
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_detail_data', methods=["GET"])
def get_atm_sortasi_detail_data():


    var = ''
    print(request.args.get('ref_atm'))
    
    if request.args.get('ref_atm') is not None:
        var = var + " AND Ref_ATM='"+request.args.get('ref_atm')+"'"
    
    
        
        # Create a cursor object
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """    
                    
                    
                    SELECT  
    NOMOR_OR,
    ACTN_ID,
    DEN_AMT,
    REF_HASIL,
    CRNCY_ID,
    DENOM_ID,
    TYPE_DEN,
    PCS,
    AMOUNT,
    EMISI,
    KUALITAS,
    Tanggal,
    Jam,
    Userid,
    PROSES,
    Uns_Amt,
    Selisih,
    DEPT1_ID,
    VAULT_ID,
    Ref_ATM,
    Kode_RCC,
    Kode_DEPO,
    Cust_ID,
    User_Svr,
    sts_inv,
    'sortasi' as tbl
FROM tbl_hasil_sortasi_atm
 WHERE 1=1 """+var+"""

UNION 

SELECT  
    NOMOR_OR,
    ACTN_ID,
    NULL as DEN_AMT,
    REF_HASIL,
    CRNCY_ID,
    DENOM_ID,
    TYPE_DEN,
    PCS,
    AMOUNT,
    EMISI,
    KUALITAS,
    Tanggal,
    Jam,
    Userid,
    '' as PROSES,
    NULL as Uns_Amt,
    Selisih,
    DEPT1_ID,
    VAULT_ID,
    Ref_ATM,
    Kode_RCC,
    Kode_DEPO,
    Cust_ID,
    User_Svr, 
    '' as sts_inv,
    'selisih' as tbl
    
FROM tbl_hasil_selisih_atm
                    WHERE 1=1 """+var+""" """
                    
    print(query)
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc==0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
            'NOMOR_OR' : str(row[0])
            ,'ACTN_ID' : str(row[1])
            ,'DEN_AMT' : str(row[2])
            ,'REF_HASIL' : str(row[3])
            ,'CRNCY_ID' : str(row[4])
            ,'DENOM_ID' : str(row[5])
            ,'TYPE_DEN' : str(row[6])
            ,'PCS' : str(row[7])
            ,'AMOUNT' : str(row[8])
            ,'EMISI' : str(row[9])
            ,'KUALITAS' : str(row[10])
            ,'Tanggal' : str(row[11])
            ,'Jam' : str(row[12])
            ,'Userid' : str(row[13])
            ,'PROSES' : str(row[14])
            ,'Uns_Amt' : str(row[15])
            ,'Selisih' : str(row[16])
            ,'DEPT1_ID' : str(row[17])
            ,'VAULT_ID' : str(row[18])
            ,'Ref_ATM' : str(row[19])
            ,'Kode_RCC' : str(row[20])
            ,'Kode_DEPO' : str(row[21])
            ,'Cust_ID' : str(row[22])
            ,'User_Svr' : str(row[23])
            ,'sts_inv' : str(row[24])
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
# 6. /api/v1/atm/sortasi_detail_data
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_detail_mesin_data', methods=["GET"])
def get_atm_sortasi_detail_mesin_data():


    post_ref_atm = ''
    print(request.args.get('ref_atm'))
    
    if request.args.get('ref_atm') is not None:
       post_ref_atm = request.args.get('ref_atm')
    
    mydb = connect_to_database()
    # Create a cursor object
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """                 
    SELECT  
 	CONCAT('JB-AUT-',no_refrensi) as no_refrensi,
    official_receipt,
 	tanggal_mulai,
 	tanggal_selesai,
 	jam_mulai,
 	jam_selesai,
 	mata_uang ,
 	denom,
 	jumlah_lembar,
 	total_nominal ,
 	emisi,
 	kualitas ,
 	fitness_level, 
 	mode ,
 	nominal_dokumen,
 	nomor_mesin,
 	total_nominal_hitung 
FROM tbl_hasil_sortasi_atm_temp
 WHERE 1=1 AND CONCAT('JB-AUT-',no_refrensi) = '"""+post_ref_atm+"""'

UNION 

SELECT  
 	ref_atm as no_refrensi,
    nomor_or,
 	tanggal as tanggal_mulai,
 	tanggal as tanggal_selesai,
 	jam as jam_mulai,
 	jam as jam_selesai,
 	CRNCY_ID as mata_uang ,
 	DENOM_ID as denom,
 	pcs as jumlah_lembar,
 	amount as total_nominal ,
 	emisi,
 	kualitas ,
 	kualitas as fitness_level, 
 	'' as mode ,
 	amount as nominal_dokumen,
 	'' as nomor_mesin,
 	amount as total_nominal_hitung 
FROM tbl_hasil_selisih_atm
WHERE Ref_ATM  = '"""+post_ref_atm+"""'"""
              
    print(query)
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    print(rc)
    mydb.close()
    if rc==0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
            'NOMOR_REFRENSI' : str(row[0])
            ,'OFFICIAL_RECEIPT' : str(row[1])
            ,'TANGGAL_MULAI' : str(row[2])
            ,'TANGGAL_SELESAI' : str(row[3])
            ,'JAM_MULAI' : str(row[4])
            ,'JAM_SELESAI' : str(row[5])
            ,'MATA_UANG' : str(row[6])
            ,'DENOM' : str(row[7])
            ,'JUMLAH_LEMBAR' : str(row[8])
            ,'TOTAL_NOMINAL' : str(row[9])
            ,'EMISI' : str(row[10])
            ,'KUALITAS' : str(row[11])
            ,'FITNESS_LEVEL' : str(row[12])
            ,'MODE' : str(row[13])
            ,'NOMINAL_DOKUMEN' : str(row[14])
            ,'NOMOR_MESIN' : str(row[15])
            ,'TOTAL_NOMINAL_HISTUNG' : str(row[16])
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
# 6. /api/v1/atm/sortasi_detail_data
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_detail_selisih_data', methods=["GET"])
def get_atm_sortasi_detail_selisih_data():


    var = ''
    print(request.args.get('ref_atm'))
    
    if request.args.get('ref_atm') is not None:
        var = var + " AND Ref_ATM='"+request.args.get('ref_atm')+"'"
    
    
        
        # Create a cursor object
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """    
                    SELECT  
    NOMOR_OR,
    ACTN_ID,
    DEN_AMT,
    REF_HASIL,
    CRNCY_ID,
    DENOM_ID,
    TYPE_DEN,
    PCS,
    AMOUNT,
    EMISI,
    KUALITAS,
    Tanggal,
    Jam,
    Userid,
    PROSES,
    Uns_Amt,
    Selisih,
    DEPT1_ID,
    VAULT_ID,
    Ref_ATM,
    Kode_RCC,
    Kode_DEPO,
    Cust_ID,
    User_Svr,
    sts_inv,
    'sortasi' as tbl
FROM tbl_hasil_sortasi_selisih_atm
 WHERE 1=1 """+var+""" """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc==0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
            'NOMOR_OR' : str(row[0])
            ,'ACTN_ID' : str(row[1])
            ,'DEN_AMT' : str(row[2])
            ,'REF_HASIL' : str(row[3])
            ,'CRNCY_ID' : str(row[4])
            ,'DENOM_ID' : str(row[5])
            ,'TYPE_DEN' : str(row[6])
            ,'PCS' : str(row[7])
            ,'AMOUNT' : str(row[8])
            ,'EMISI' : str(row[9])
            ,'KUALITAS' : str(row[10])
            ,'Tanggal' : str(row[11])
            ,'Jam' : str(row[12])
            ,'Userid' : str(row[13])
            ,'PROSES' : str(row[14])
            ,'Uns_Amt' : str(row[15])
            ,'Selisih' : str(row[16])
            ,'DEPT1_ID' : str(row[17])
            ,'VAULT_ID' : str(row[18])
            ,'Ref_ATM' : str(row[19])
            ,'Kode_RCC' : str(row[20])
            ,'Kode_DEPO' : str(row[21])
            ,'Cust_ID' : str(row[22])
            ,'User_Svr' : str(row[23])
            ,'sts_inv' : str(row[24])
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
# 9. /api/v1/atm/sortasi_group_insert
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_insert', methods=["POST"])
def post_atm_sortasi_insert():

    if request.method == 'POST':
        var = ''
        print(request.form.get('nomor_or')) #input
        
        print(request.form.get('actn_id')) #input
        
        print(request.form.get('den_amt')) #input
        print(request.form.get('ref_hasil')) #input
        print(request.form.get('crncy_id')) #input
        
        print(request.form.get('denom_id')) #input
        print(request.form.get('type_den')) #input
        
        print(request.form.get('pcs')) #input
        print(request.form.get('amount')) #input
        print(request.form.get('emisi')) #input
        print(request.form.get('kualitas')) #input
        
        print(request.form.get('tanggal')) #otomatis
        print(request.form.get('jam')) #otomatis
        print(request.form.get('user_id')) #otomatis
        
        print(request.form.get('proses')) #otomatis
        print(request.form.get('uns_amt')) #otomatis
        print(request.form.get('selisih')) #input
        
        print(request.form.get('dept1_id')) #-- dari tbl 
        print(request.form.get('vault_id')) #input
        print(request.form.get('ref_atm')) #input
        print(request.form.get('kode_rcc')) #input
        print(request.form.get('kode_depo')) #input
        print(request.form.get('cust_id')) #input
        
        print(request.form.get('user_svr')) #input
        print(request.form.get('sts_inv')) #input
        
        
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
            post_type_den = request.form.get('type_den')    
            
            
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
        if request.form.get('user_id') is not None:
            post_user_id = request.form.get('user_id') 
            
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
            
            
            
        if request.form.get('user_svr') is not None:
            post_user_svr = request.form.get('user_svr')        
        if request.form.get('sts_inv') is not None:
            post_sts_inv= request.form.get('sts_inv')
            
         
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
      
        query = """INSERT INTO tbl_hasil_sortasi_atm 
                    SELECT 
                         '"""+post_nomor_or+"""' AS NOMOR_OR
                        ,'"""+post_actn_id+"""' AS ACTN_ID 
                        ,"""+post_den_amt+""" AS DEN_AMT
                        ,'"""+post_ref_hasil+"""' AS REF_HASIL
                        ,'"""+post_crncy_id+"""' AS CRNCY_ID
                        ,"""+post_denom_id+""" AS DENOM_ID
                        ,'"""+post_type_den+"""' AS TYPE_DEN 
                        ,'"""+post_pcs+"""' AS PCS
                        ,"""+post_amount+""" AS AMOUNT
                        ,'"""+post_emisi+"""' AS EMISI
                        ,'"""+post_kualitas+"""' AS KUALITAS
                        ,'"""+post_tanggal+"""' AS TANGGAL
                        ,'"""+post_jam+"""' AS JAM
                        ,'"""+post_user_id+"""' AS USERID
                        ,'"""+post_proses+"""' AS PROSES
                        ,"""+post_uns_amt+""" AS UNS_AMT
                        ,'"""+post_selisih+"""' AS SELISIH
                        ,'"""+post_dept1_id+"""' AS DEPT1_ID
                        ,'"""+post_vault_id+"""' AS VAULT_ID
                        ,'"""+post_ref_atm+"""' AS REF_ATM
                        ,'"""+post_kode_rcc+"""' AS KODE_RCC
                        ,'"""+post_kode_depo+"""' AS KODE_DEPO
                        ,'"""+post_cust_id+"""' AS CUST_ID
                        ,'"""+post_user_svr+"""' AS USER_SVR
                        ,'"""+post_sts_inv+"""' AS STS_INV"""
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
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    







#============================================================================
# 9. /api/v1/atm/sortasi_group_insert
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_selisih_insert', methods=["POST"])
def post_atm_sortasi_selisih_insert():

    if request.method == 'POST':
        var = ''
        print(request.form.get('nomor_or')) #input
        
        print(request.form.get('actn_id')) #input
        
        print(request.form.get('den_amt')) #input
        print(request.form.get('ref_hasil')) #input
        print(request.form.get('crncy_id')) #input
        
        print(request.form.get('denom_id')) #input
        print(request.form.get('type_den')) #input
        
        print(request.form.get('pcs')) #input
        print(request.form.get('amount')) #input
        print(request.form.get('emisi')) #input
        print(request.form.get('kualitas')) #input
        
        print(request.form.get('tanggal')) #otomatis
        print(request.form.get('jam')) #otomatis
        print(request.form.get('user_id')) #otomatis
        
        print(request.form.get('proses')) #otomatis
        print(request.form.get('uns_amt')) #otomatis
        print(request.form.get('selisih')) #input
        
        print(request.form.get('dept1_id')) #-- dari tbl 
        print(request.form.get('vault_id')) #input
        print(request.form.get('ref_atm')) #input
        print(request.form.get('kode_rcc')) #input
        print(request.form.get('kode_depo')) #input
        print(request.form.get('cust_id')) #input
        
        print(request.form.get('user_svr')) #input
        print(request.form.get('sts_inv')) #input
        
        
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
            post_type_den = request.form.get('type_den')    
            
            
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
        if request.form.get('user_id') is not None:
            post_user_id = request.form.get('user_id') 
            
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
            
            
            
        if request.form.get('user_svr') is not None:
            post_user_svr = request.form.get('user_svr')        
        if request.form.get('sts_inv') is not None:
            post_sts_inv= request.form.get('sts_inv')
            
         
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
      
        query = """INSERT INTO tbl_hasil_sortasi_selisih_atm 
                    SELECT 
                         '"""+post_nomor_or+"""' AS NOMOR_OR
                        ,'"""+post_actn_id+"""' AS ACTN_ID 
                        ,"""+post_den_amt+""" AS DEN_AMT
                        ,'"""+post_ref_hasil+"""' AS REF_HASIL
                        ,'"""+post_crncy_id+"""' AS CRNCY_ID
                        ,"""+post_denom_id+""" AS DENOM_ID
                        ,'"""+post_type_den+"""' AS TYPE_DEN 
                        ,'"""+post_pcs+"""' AS PCS
                        ,"""+post_amount+""" AS AMOUNT
                        ,'"""+post_emisi+"""' AS EMISI
                        ,'"""+post_kualitas+"""' AS KUALITAS
                        ,'"""+post_tanggal+"""' AS TANGGAL
                        ,'"""+post_jam+"""' AS JAM
                        ,'"""+post_user_id+"""' AS USERID
                        ,'"""+post_proses+"""' AS PROSES
                        ,"""+post_uns_amt+""" AS UNS_AMT
                        ,'"""+post_selisih+"""' AS SELISIH
                        ,'"""+post_dept1_id+"""' AS DEPT1_ID
                        ,'"""+post_vault_id+"""' AS VAULT_ID
                        ,'"""+post_ref_atm+"""' AS REF_ATM
                        ,'"""+post_kode_rcc+"""' AS KODE_RCC
                        ,'"""+post_kode_depo+"""' AS KODE_DEPO
                        ,'"""+post_cust_id+"""' AS CUST_ID
                        ,'"""+post_user_svr+"""' AS USER_SVR
                        ,'"""+post_sts_inv+"""' AS STS_INV"""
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
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    



#============================================================================
# 9. /api/v1/atm/sortasi_group_insert
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/selisih_insert', methods=["POST"])
def post_atm_selisih_insert():

    if request.method == 'POST':
        var = ''
        print(request.form.get('nomor_or')) #input
        
        print(request.form.get('actn_id')) #input
        
        print(request.form.get('den_amt')) #input
        print(request.form.get('ref_hasil')) #input
        print(request.form.get('crncy_id')) #input
        
        print(request.form.get('denom_id')) #input
        print(request.form.get('type_den')) #input
        
        print(request.form.get('pcs')) #input
        print(request.form.get('amount')) #input
        print(request.form.get('emisi')) #input
        print(request.form.get('kualitas')) #input
        
        print(request.form.get('tanggal')) #otomatis
        print(request.form.get('jam')) #otomatis
        print(request.form.get('user_id')) #otomatis
        
        print(request.form.get('proses')) #otomatis
        print(request.form.get('uns_amt')) #otomatis
        print(request.form.get('selisih')) #input
        
        print(request.form.get('dept1_id')) #-- dari tbl 
        print(request.form.get('vault_id')) #input
        print(request.form.get('ref_atm')) #input
        print(request.form.get('kode_rcc')) #input
        print(request.form.get('kode_depo')) #input
        print(request.form.get('cust_id')) #input
        
        print(request.form.get('user_svr')) #input
        print(request.form.get('sts_inv')) #input
        
        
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
            post_type_den = request.form.get('type_den')    
            
            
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
        if request.form.get('user_id') is not None:
            post_user_id = request.form.get('user_id') 
            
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
            
            
            
        if request.form.get('user_svr') is not None:
            post_user_svr = request.form.get('user_svr')        
        if request.form.get('sts_inv') is not None:
            post_sts_inv= request.form.get('sts_inv')
        
        if request.form.get('sisipan') is not None:
            post_sisipan = request.form.get('sisipan')
           
        if request.form.get('keterangan') is not None:
            post_keterangan= request.form.get('keterangan')
           
        if request.form.get('denom_sisipan') is not None:
            post_denom_sisipan= request.form.get('denom_sisipan')      
        
        if request.form.get('amt_sisipan') is not None:
            post_amt_sisipan= request.form.get('amt_sisipan')      
         
         
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
      
        query = """INSERT INTO tbl_hasil_selisih_atm 
                    SELECT 
                         '"""+post_nomor_or+"""' AS NOMOR_OR
                        ,'"""+post_actn_id+"""' AS ACTN_ID 
                         ,'"""+post_ref_hasil+"""' AS REF_HASIL
                         
                        ,'"""+post_crncy_id+"""' AS CRNCY_ID
                        
                        ,"""+post_denom_id+""" AS DENOM_ID
                        ,'"""+post_type_den+"""' AS TYPE_DEN 
                        ,'"""+post_pcs+"""' AS PCS
                        ,"""+post_amount+""" AS AMOUNT
                        ,'"""+post_emisi+"""' AS EMISI
                        ,'"""+post_kualitas+"""' AS KUALITAS
                        ,'"""+post_tanggal+"""' AS TANGGAL
                        ,'"""+post_jam+"""' AS JAM
                        ,'"""+post_user_id+"""' AS USERID
                     ,'"""+post_selisih+"""' AS SELISIH
                     , null AS TANGGAL_SELESAI
                     , null AS JAM_SELESAI
                    
                     , '"""+post_selisih+"""' AS STATUS
                     ,'"""+post_vault_id+"""' AS VAULT_ID
                      ,'"""+post_dept1_id+"""' AS DEPT1_ID
                      ,'"""+post_kode_depo+"""' AS KODE_DEPO
                      ,'"""+post_kode_rcc+"""' AS KODE_RCC
                      ,'"""+post_ref_atm+"""' AS REF_ATM
                      ,'"""+post_cust_id+"""' AS CUST_ID
                      ,'"""+post_user_svr+"""' AS USER_SVR
                      ,'1'
                      ,'"""+post_keterangan+"""' as keterangan
                      ,'"""+post_sisipan+"""' as sisipan
                      
                      """
        #print(request.form)
        #print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        
        if post_sisipan == '1' and post_selisih == 'Selisih Kurang':
            mycursor = mydb.cursor()
            query = """INSERT INTO tbl_hasil_selisih_atm 
                        SELECT 
                             '"""+post_nomor_or+"""' AS NOMOR_OR
                            ,'"""+post_actn_id+"""' AS ACTN_ID 
                             ,'"""+post_ref_hasil+"""' AS REF_HASIL
                             
                            ,'"""+post_crncy_id+"""' AS CRNCY_ID
                            
                            ,"""+post_denom_sisipan+""" AS DENOM_ID
                            ,'"""+post_type_den+"""' AS TYPE_DEN 
                            ,'"""+post_pcs+"""' AS PCS
                            ,"""+post_amt_sisipan+""" AS AMOUNT
                            ,'"""+post_emisi+"""' AS EMISI
                            ,'"""+post_kualitas+"""' AS KUALITAS
                            ,'"""+post_tanggal+"""' AS TANGGAL
                            ,'"""+post_jam+"""' AS JAM
                            ,'"""+post_user_id+"""' AS USERID
                         ,'Selisih Lebih' AS SELISIH
                         , null AS TANGGAL_SELESAI
                         , null AS JAM_SELESAI
                        
                         , '"""+post_selisih+"""' AS STATUS
                         ,'"""+post_vault_id+"""' AS VAULT_ID
                          ,'"""+post_dept1_id+"""' AS DEPT1_ID
                          ,'"""+post_kode_depo+"""' AS KODE_DEPO
                          ,'"""+post_kode_rcc+"""' AS KODE_RCC
                          ,'"""+post_ref_atm+"""' AS REF_ATM
                          ,'"""+post_cust_id+"""' AS CUST_ID
                          ,'"""+post_user_svr+"""' AS USER_SVR
                          ,'1'
                          ,'"""+post_keterangan+"""' as keterangan
                          ,'"""+post_sisipan+"""' as sisipan
                          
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
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
#============================================================================
# 9. /api/v1/atm/sortasi_update
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_update', methods=["POST"])
def post_atm_sortasi_update():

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
        print(request.form.get('user_svr'))
        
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
        
        query = """UPDATE tbl_hasil_sortasi_atm SET
                    NOMOR_OR = '+post_nomor_or+'
                    ,ACTN_ID = '+post_actn_id+'
                    ,DEN_AMT = '+post_den_amt+'
                    ,REF_HASIL = '+post_ref_hasil+'
                    ,CRNCY_ID = '+post_crncy_id+'
                    ,DENOM_ID = '+post_denom_id+'
                    ,TYPE_DEN = '+post_type_den+'
                    ,PCS = '+post_pcs+'
                    ,AMOUNT = '+post_amount+'
                    ,EMISI = '+post_emisi+'
                    ,KUALITAS = '+post_kualitas+'
                    ,Tanggal = '+post_tanggal+'
                    ,Jam = '+post_jam+'
                    ,Userid = '+post_userid+'
                    ,PROSES = '+post_proses+'
                    ,Uns_Amt = '+post_uns_amt+'
                    ,Selisih = '+post_selisih+'
                    ,DEPT1_ID = '+post_dept1_id+'
                    ,VAULT_ID = '+post_vault_id+'
                    ,Ref_ATM = '+post_ref_atm+'
                    ,Kode_RCC = '+post_kode_rcc+'
                    ,Kode_DEPO = '+post_kode_depo+'
                    ,Cust_ID = '+post_cust_id+'
                    ,User_Svr = '+post_user_svr+'
                    ,sts_inv = '+post_sts_inv+'
                    WHERE 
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
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    

#============================================================================
# 6. /api/v1/atm/sortasi_done
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_done', methods=["POST"])
def get_atm_sortasi_done():

    post_modul = '' 
    
    var = ''
    print('-----------------> '+request.form.get('ref_atm'))
    
    if request.form.get('ref_atm') is not None:
        post_ref_atm = request.form.get('ref_atm')+"'"
    
    if request.form.get('user_id') is not None:
        post_user_id = request.form.get('user_id')+"'"
        
    if request.form.get('modul') is not None:
        post_modul = request.form.get('modul')
    
    print('#################################################')
    print(post_modul)
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    
    #1.================================================ Get Total Amount
    
    query = """select a.Ref_ATM, a.uang_angkut, b.total_sortasi, if(c.total_selisih is null, 0, c.total_selisih) as total_selisih, (a.uang_angkut - (if(b.total_sortasi is null,0,b.total_sortasi)+ if(c.total_selisih is null,0,c.total_selisih))) as unsorted
                from
                (SELECT Ref_ATM, uang_angkut FROM tbl_grp_aut_atm_dev
                where Ref_ATM = '"""+post_ref_atm+""" ) a 
                left join 
                (select Ref_ATM, SUM(AMOUNT) as total_sortasi from tbl_hasil_sortasi_atm 
                where Ref_ATM = '"""+post_ref_atm+""" ) b 
                on a.Ref_ATM = b.Ref_ATM 
                left join 
                (select Ref_ATM, SUM(AMOUNT) as total_selisih from tbl_hasil_selisih_atm 
                where Ref_ATM =  '"""+post_ref_atm+""" ) c 
                on a.Ref_ATM = c.Ref_ATM 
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
        print(myresult[0][4])
        sel = myresult[0][4]
        
        if myresult[0][4] == 0:
            proses_selisih = 0
        else :
            proses_selisih = 1
        item_data = []
        print(proses_selisih)
            
            

    if proses_selisih == 0:
        #=========================2. Update STS Sortasi Y
        query = """UPDATE tbl_grp_aut_atm_dev SET 
                        sts_sortasi = 'Y' 
                    WHERE 
                    Ref_ATM = '"""+post_ref_atm+"""
                    """

        #print(request.form)
        print(query)
        print("================================== UPDATE STS SORTASI Y")
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
    
        #3. INSERT TABEL SALDO KHASANAH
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
            	  CUST_ID as bank
            	, DEPT1_ID as pjpur
            	, '03' as vault
            	, 'sortasi' as source
            	, ref_atm as ref
            	, denom_id as denom
            	, emisi
            	, kualitas
            	, pcs
            	, amount
            	, 'debit' as status
            	, '' as user_insert
            from tbl_hasil_sortasi_atm WHERE user_svr = '0' and Ref_ATM = '"""+post_ref_atm+"""
            
        """
        
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
    
    elif proses_selisih != 0:
        #=========================2. Update STS Sortasi Y
        query = """UPDATE tbl_grp_aut_atm_dev SET 
                        sts_sortasi = 'N' 
                    WHERE 
                    Ref_ATM = '"""+post_ref_atm+"""
                    """

        #print(request.form)
        print(query)
        print("================================== UPDATE STS SORTASI Y")
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
    
       
    #=========================2. Update STS Sortasi Y
    query = """UPDATE tbl_hasil_sortasi_atm SET 
                    User_Svr = 'X' 
                WHERE 
                (User_Svr is null or User_svr = '0') AND Ref_ATM = '"""+post_ref_atm+"""'
                """

    #print(request.form)
    print(query)
    print("================================== UPDATE STS SORTASI Y")
    #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
    
    #mycursor.execute(query)
    mydb.commit()
    
    
    if post_modul == 'branch' : 
        #========================= CEK MODUL
        query = """INSERT INTO tbl_saldo_khasanah_sorted_branch_trx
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
                             
                             'BNI' as bank 
                            , DEPT1_ID as pjpur 
                            , '02' as vault 
                            , 'sortasi' as source 
                            , ref_hasil as ref 
                            , denom_id as denom 
                            , EMISI as emisi 
                            , KUALITAS as kualitas 
                            , PCS as pcs 
                            , AMOUNT as amount 
                            , '' as status 
                            , null as date_insert 
                            , '' as user_insert 
                        FROM tbl_hasil_sortasi_atm WHERE Ref_ATM = '"""+post_ref_atm+""" """

        #print(request.form)
        print(query)
        print("================================== UPDATE SORTED")
        mycursor.execute(query)
        mydb.commit()
        
        
        
        #========================= CEK MODUL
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
                             
                             'BNI' as bank 
                            , DEPT1_ID as pjpur 
                            , '02' as vault 
                            , 'sortasi' as source 
                            , ref_hasil as ref 
                            , denom_id as denom 
                            , EMISI as emisi 
                            , KUALITAS as kualitas 
                            , PCS * -1 as pcs 
                            , AMOUNT * -1  as amount 
                            , '' as status 
                            , null as date_insert 
                            , '' as user_insert 
                        FROM tbl_hasil_sortasi_atm WHERE Ref_ATM = '"""+post_ref_atm+""" """

        #print(request.form)
        print(query)
        print("================================== UPDATE SORTED")
        mycursor.execute(query)
        mydb.commit()

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
    elif post_modul == 'retail':
        #========================= CEK MODUL
        query = """INSERT INTO tbl_saldo_khasanah_sorted_retail_trx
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
                             
                             'BNI' as bank 
                            , DEPT1_ID as pjpur 
                            , '02' as vault 
                            , 'sortasi' as source 
                            , ref_hasil as ref 
                            , denom_id as denom 
                            , EMISI as emisi 
                            , KUALITAS as kualitas 
                            , PCS as pcs 
                            , AMOUNT as amount 
                            , '' as status 
                            , null as date_insert 
                            , '' as user_insert 
                        FROM tbl_hasil_sortasi_atm WHERE Ref_ATM = '"""+post_ref_atm+""" """

        #print(request.form)
        print(query)
        print("================================== UPDATE SORTED")
         
        mycursor.execute(query)
        mydb.commit()
        
        
        
        query = """INSERT INTO tbl_saldo_khasanah_unsorted_retail_trx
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
                             
                             'BNI' as bank 
                            , DEPT1_ID as pjpur 
                            , '02' as vault 
                            , 'sortasi' as source 
                            , ref_hasil as ref 
                            , denom_id as denom 
                            , EMISI as emisi 
                            , KUALITAS as kualitas 
                            , (PCS * -1) as pcs 
                            , (AMOUNT * -1) as amount 
                            , '' as status 
                            , null as date_insert 
                            , '' as user_insert 
                        FROM tbl_hasil_sortasi_atm WHERE Ref_ATM = '"""+post_ref_atm+""" """

        #print(request.form)
        print(query)
        print("================================== UPDATE SORTED")
         
        mycursor.execute(query)
        mydb.commit()
        
    
    elif post_modul == 'terminal':
         #3. INSERT TABEL SALDO KHASANAH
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
            	  CUST_ID as bank
            	, DEPT1_ID as pjpur
            	, '03' as vault
            	, 'sortasi' as source
            	, ref_atm as ref
            	, denom_id as denom
            	, emisi
            	, kualitas
            	, pcs
            	, amount
            	, 'debit' as status
            	, '' as user_insert
            from tbl_hasil_sortasi_atm WHERE user_svr = '0' and Ref_ATM = '"""+post_ref_atm+"""
            
        """
        
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
    
        
    
    
   
    
    mydb.close()
    
    
    
    
    
    
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'REFERENC_MASTER' : row[0]
 
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)
    #mydb.commit()
    return (item_json)
    
 
 
 
 
 
 
 
 
#============================================================================
# 6. /api/v1/atm/sortasi_done
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_selisih_done', methods=["POST"])
def get_atm_sortasi_selisih_done():


    var = ''
    print('-----------------> '+request.form.get('ref_atm'))
    
    if request.form.get('ref_atm') is not None:
        post_ref_atm = request.form.get('ref_atm')
    
    if request.form.get('user_id') is not None:
        post_user_id = request.form.get('user_id')
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    
    #1.================================================ Get Total Amount
    
    query = """ select a.Ref_Hasil, a.uang_angkut, b.total_sortasi, 0 as total_selisih, (a.uang_angkut - (if(b.total_sortasi is null,0,b.total_sortasi))) as unsorted
                from
                (SELECT ref_hasil, amount as uang_angkut FROM tbl_hasil_selisih_atm 
                where Ref_hasil = '"""+post_ref_atm+"""'  ) a 
                left join 
                (select Ref_ATM, SUM(AMOUNT) as total_sortasi from tbl_hasil_sortasi_selisih_atm 
                where Ref_ATM = '"""+post_ref_atm+"""'  ) b 
                on a.ref_hasil= b.Ref_ATM 
                
              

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
        print(myresult[0][4])
        sel = myresult[0][4]
        
        if myresult[0][4] == 0:
            proses_selisih = 0
        else :
            proses_selisih = 1
        item_data = []
        print(proses_selisih)
            
            

    if proses_selisih == 0:
    
        #3. INSERT TABEL SALDO KHASANAH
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
               CUST_ID as bank
             , DEPT1_ID as pjpur
             , '03' as vault
             , 'hasil_selisih' as source
             , ref_hasil as ref
             , denom_id as denom
             , emisi
             , kualitas
             , pcs
             , amount
             , 'debit' as status
             , '' as user_insert
         from tbl_hasil_sortasi_selisih_atm WHERE Ref_atm= '"""+post_ref_atm+"""'
         
                """
            
        
        #print(request.form)
        print(query)
        
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        #=========================2. Update STS Sortasi Y
        query = """UPDATE tbl_hasil_selisih_atm SET 
                        sts_kirim = '4' 
                    WHERE 
                    Ref_hasil = '"""+post_ref_atm+"""'
                    """

        #print(request.form)
        print(query)
        print("================================== UPDATE STS SORTASI Y")
        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        
        mycursor.execute(query)
        mydb.commit()
    

    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
             'REFERENC_MASTER' : row[0]
 
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)
    mydb.commit()
    return (item_json)
    
 
 
 
 
#============================================================================
# 6. /api/v1/atm/sortasi_detail_data
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/emisi', methods=["GET"])
def get_atm_enisi():


    var = ''
    print(request.args.get('denom_id'))
    print(request.args.get('type_den'))
    
    if request.args.get('denom_id') is not None:
        var = var + " AND Denom='"+request.args.get('denom_id')+"'"
    
    if request.args.get('type') is not None:
        var = var + " AND Type='"+request.args.get('type_den')+"'"
    
        
    # Create a cursor object
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """SELECT  
                    Tahun
                    FROM tbl_denom 
                    WHERE 1=1 """+var+""" """
                    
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
            'NOMOR_OR' : str(row[0])
            ,'ACTN_ID' : str(row[1])
            ,'DEN_AMT' : str(row[2])
            ,'REF_HASIL' : str(row[3])
            ,'CRNCY_ID' : str(row[4])
            ,'DENOM_ID' : str(row[5])
            ,'TYPE_DEN' : str(row[6])
            ,'PCS' : str(row[7])
            ,'AMOUNT' : str(row[8])
            ,'EMISI' : str(row[9])
            ,'KUALITAS' : str(row[10])
            ,'Tanggal' : str(row[11])
            ,'Jam' : str(row[12])
            ,'Userid' : str(row[13])
            ,'PROSES' : str(row[14])
            ,'Uns_Amt' : str(row[15])
            ,'Selisih' : str(row[16])
            ,'DEPT1_ID' : str(row[17])
            ,'VAULT_ID' : str(row[18])
            ,'Ref_ATM' : str(row[19])
            ,'Kode_RCC' : str(row[20])
            ,'Kode_DEPO' : str(row[21])
            ,'Cust_ID' : str(row[22])
            ,'User_Svr' : str(row[23])
            ,'sts_inv' : str(row[24])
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
# 6. /api/v1/atm/sortasi_detail_data
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sorted', methods=["GET"])
def api_unsorted():


    var = ''


    if request.args.get('ref_atm') is not None:
        post_ref_atm =request.args.get('ref_atm')
    
        
    # Create a cursor object
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """select x.ref_atm, a.nominal_sorted, b.nominal_selisih, c.nominal_selisih_lebih from 
            
            (select '"""+post_ref_atm+"""' as ref_atm) x
            left join 
            (
            SELECT  
            		ref_atm,
                    IFNULL(SUM(amount),0) as nominal_sorted 
                    FROM tbl_hasil_sortasi_atm                    
                    WHERE 1=1 and ref_atm = '"""+post_ref_atm+"""'
            ) a
            on a.ref_atm = a.ref_atm
            left join 
            
            (select 
            		ref_atm,
            		IFNULL(SUM(amount),0) as nominal_selisih
                    FROM tbl_hasil_selisih_atm thsa                    
                    WHERE 1=1 and  Selisih != 'Selisih Lebih' and ref_atm = '"""+post_ref_atm+"""'
            ) b
            on b.ref_atm = x.ref_atm
            left join 
            (
            select 
            		IFNULL(ref_atm,'"""+post_ref_atm+"""') as ref_atm,
            		IFNULL(SUM(amount),0) as nominal_selisih_lebih
                    FROM tbl_hasil_selisih_atm thsa                    
                    WHERE 1=1 and  Selisih  NOT IN ('Selisih Kurang','Uang Mutilasi','Uang Palsu','Uang Rusak') and ref_atm = '"""+post_ref_atm+"""'
            ) c 
            on c.ref_atm = x.ref_atm """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc==0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
            'ref_atm' : str(row[0])
           , 'amount_sorted' : str(row[1])
           , 'amount_selisih' : str(row[2])
           , 'amount_selisih_lebih' : str(row[3])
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
# 6. /api/v1/atm/sortasi_get_last_or
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/sortasi_get_last_or', methods=["GET"])
def api_sortasi_get_last_or():


    var = ''
    if request.args.get('ref_atm') is not None:
        post_ref_atm =request.args.get('ref_atm')
    
        
    # Create a cursor object
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """select Ref_ATM, nomor_or from tbl_hasil_sortasi_atm   
            where ref_atm =  '"""+post_ref_atm+"""'
            order by nomor_or desc 
            limit 1 """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc==0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
            'ref_atm' : str(row[0])
           , 'nomor_or' : str(row[1])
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
@api_sortasi_routes.route('/api/v1/atm/hasil_selisih', methods=["GET"])
def get_hasil_selisih():


    var = ''
    print(request.args.get('dept1_id'))
    
    if request.args.get('dept1_id') is not None:
        var = var + " AND FS_DEPOT_ID='"+request.args.get('dept1_id')+"'"

        
        # Create a cursor object
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """SELECT  
                    nomor_or
                    , actn_id
                    , ref_hasil
                    , crncy_id
                    , denom_id
                    , type_den
                    , pcs
                    , amount
                    , emisi
                    , kualitas
                    , tanggal 
                    , jam
                    , userid
                    , selisih
                    , tgl_selesai
                    , jam_selesai 
                    , status
                    , vault_id
                    , dept1_id
                    , kode_depo
                    , kode_rcc
                    , ref_atm
                    , cust_id
                    , user_svr
                    FROM tbl_hasil_selisih_atm
                    WHERE 1=1 and sts_kirim = 1 """+var+""" """
                    
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc==0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
             
             'nomor_or' : str(row[0])
            ,'actn_id' : row[1]
            ,'ref_hasil' : row[2]
            ,'crncy_id' : row[3]
            ,'denom_id' : str(row[4])
            ,'type_den' : row[5]
            ,'pcs' : str(row[6])
            ,'amount' : str(row[7])
            ,'emisi' : row[8]
            ,'kualitas' : row[9]
            ,'tanggal' : str(row[10])
            ,'jam' : str(row[11])
            ,'userid' : row[12]
            ,'selisih' : str(row[13])
            ,'tgl_selesai' : str(row[14])
            ,'jam_selesai' : str(row[15])
            ,'status' : row[16]
            
            ,'vault_id' : row[17]
            ,'dept1_id' : row[18]
            ,'kode_depo' : row[19]
            ,'kode_rcc' : row[20]
            ,'ref_atm' : row[21]
            ,'cust_id' : row[22]
            ,'user_svr' : row[23]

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
@api_sortasi_routes.route('/api/v1/atm/hasil_selisih_detail', methods=["GET"])
def get_hasil_selisih_detail():


    var = ''
    print(request.args.get('ref_atm'))
    print(request.args.get('selisih'))
    
    
    if request.args.get('ref_atm') is not None:
        var = var + " AND REF_HASIL='"+request.args.get('ref_atm')+"'"
    
    if request.args.get('selisih') is not None:
        if request.args.get('selisih') == 'lebih' : 
            var = var + " AND selisih='Selisih Lebih'"
        
        if request.args.get('selisih') == 'kurang' : 
            var = var + " AND selisih='Selisih Kurang'"
          
    

        # Create a cursor object
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    # Execute the SQL query
    query = """SELECT  
                    nomor_or
                    , actn_id
                    , ref_hasil
                    , crncy_id
                    , denom_id
                    , type_den
                    , pcs
                    , amount
                    , emisi
                    , kualitas
                    , tanggal 
                    , jam
                    , userid
                    , selisih
                    , tgl_selesai
                    , jam_selesai 
                    , status
                    , vault_id
                    , dept1_id
                    , kode_depo
                    , kode_rcc
                    , ref_atm
                    , cust_id
                    , user_svr
                    FROM tbl_hasil_selisih_atm
                    WHERE 1=1 """+var+""" """
    
    print(query)
    mycursor.execute(query)
    # Fetch all rows and convert to a list of dictionaries
    rows = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc==0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        item_data = [{
             
             'nomor_or' : str(row[0])
            ,'actn_id' : row[1]
            ,'ref_hasil' : row[2]
            ,'crncy_id' : row[3]
            ,'denom_id' : str(row[4])
            ,'type_den' : row[5]
            ,'pcs' : str(row[6])
            ,'amount' : str(row[7])
            ,'emisi' : row[8]
            ,'kualitas' : row[9]
            ,'tanggal' : str(row[10])
            ,'jam' : str(row[11])
            ,'userid' : row[12]
            ,'selisih' : str(row[13])
            ,'tgl_selesai' : str(row[14])
            ,'jam_selesai' : str(row[15])
            ,'status' : row[16]
            
            ,'vault_id' : row[17]
            ,'dept1_id' : row[18]
            ,'kode_depo' : row[19]
            ,'kode_rcc' : row[20]
            ,'ref_atm' : row[21]
            ,'cust_id' : row[22]
            ,'user_svr' : row[23]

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
# 9. /api/v1/atm/sortasi_update
#============================================================================
@api_sortasi_routes.route('/api/v1/atm/hasil_selisih_done', methods=["POST"])
def api_hasil_selisih_done():

    if request.method == 'POST':
        var = ''
     
        print(request.form.get('tanggal'))
        print(request.form.get('jam'))
        print(request.form.get('sts_kirim'))
        print(request.form.get('ref_hasil'))
        print(request.form.get('selsih'))
 
        if request.form.get('tgl_selesai') is not None:
            post_tgl_selesai = request.form.get('tgl_selesai')
            
        if request.form.get('jam_selesai') is not None:
            post_jam_selesai = request.form.get('jam_selesai')
            post_j = date_object = datetime.strptime(post_jam_selesai, '%H:%M:%S').date()
            
        if request.form.get('sts_kirim') is not None:
            post_sts_kirim= request.form.get('sts_kirim')
            
        if request.form.get('ref_hasil') is not None:
            post_ref_hasil= request.form.get('ref_hasil')
        
        if request.form.get('selisih') is not None:
            post_ref_selisih = request.form.get('selisih')
            
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
        query = """UPDATE tbl_hasil_selisih_atm SET
                    tgl_selesai = '"""+post_tgl_selesai+"""'
                    
                    ,sts_kirim = '"""+post_sts_kirim+"""'
                    WHERE 
                       ref_hasil = '"""+post_ref_hasil+"""'
                       AND selisih = '"""+post_ref_selisih+"""'
                    """
        #print(request.form)
        #print(query)

        #mycursor.execute(query,('','',post_alokasi_uang_tunai,post_sumber_dana,'','',post_pemenuhan,post_uang_diangkut,0,'2024-03-28',post_referenc_master)) 
        mycursor.execute(query)
        mydb.commit()
        
        
        if post_sts_kirim == 'X':
            #3. INSERT TABEL SALDO KHASANAH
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
                      CUST_ID as bank
                    , DEPT1_ID as pjpur
                    , '03' as vault
                    , 'hasil_selisih' as source
                    , ref_hasil as ref
                    , denom_id as denom
                    , emisi
                    , kualitas
                    , pcs
                    , amount
                    , 'debit' as status
                    , '' as user_insert
                from tbl_hasil_selisih_atm WHERE Ref_hasil= '"""+post_ref_hasil+"""'  AND selisih = '"""+post_ref_selisih+"""'
                
            """
            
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
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    