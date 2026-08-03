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

api_vault_branch_routes = Blueprint('api_vault_branch_routes', __name__)




def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None


#============================================================================
# 13. /api/v1/setting/denom_emisi
#============================================================================
@api_vault_branch_routes.route('/api/v1/branch/vault_unsorted', methods=["GET"])
def get_branch_vault_unsorted():

    var = ''
    
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        #var_pjpur = request.args.get('fs_depot_id') 
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('fs_depot_id') is not None:
        var_pjpur = request.args.get('fs_depot_id')
        
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
        
        
        
        
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom_id=" + request.args.get('denom')
    
 
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mydb.commit()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ SELECT cust_id, fs_depot_id,denom_id, sum(lembar) as lembar, sum(total_angkut) as total_angkut FROM 
    
    (
        
        select 
            a.Cust_ID
            , a.FS_DEPOT_ID
            , a.Denom_Id
            , a.Uang_Angkut/a.Denom_Id as lembar 
            , a.Uang_Angkut as total_angkut 
               from  tbl_grp_aut_atm_dev a 
                LEFT JOIN tbl_mapping b 
                ON b.PJPUR = a.FS_DEPOT_ID
    where a.sts_sortasi is null and a.sts_terima = 2 AND (b.KODE_RCC = '"""+var_kd_rcc+"""' OR b.KODE_DEPO= '"""+var_kd_depo+"""') 
    
     
    
    UNION 
    SELECT 
     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,Denom_Id
                    ,PCS as lembar
                    ,AMOUNT as Uang_Angkut
                    FROM tbl_hasil_selisih_atm b 
                    LEFT JOIN tbl_mapping c 
                ON c.PJPUR = b.Dept1_ID 
                 WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') AND (c.KODE_RCC = '"""+var_kd_rcc+"""' OR c.KODE_DEPO= '"""+var_kd_depo+"""') 
     
     
    
                 
    ) X               
    WHERE 1=1 """+var+"""
    group by X.Cust_ID, X.FS_DEPOT_ID, X.Denom_Id 
    
    
     """
    elif var_posisi == 'BANK' : 
        query = """SELECT cust_id, fs_depot_id,denom_id, sum(lembar) as lembar, sum(total_angkut) as total_angkut FROM 
    
    (
    select Cust_ID, FS_DEPOT_ID, Denom_Id, Uang_Angkut/Denom_Id as lembar , Uang_Angkut as total_angkut from  tbl_grp_aut_atm_dev
    where sts_sortasi is null and sts_terima = 2 AND cust_id = '"""+var_kode_bank+"""'
    UNION 
     SELECT  
                     
                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,Denom_Id
                    ,PCS as lembar
                    ,AMOUNT as Uang_Angkut
                    FROM tbl_hasil_selisih_atm
                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') AND cust_id =  '"""+var_kode_bank+"""'
    ) X               
    group by X.Cust_ID, X.FS_DEPOT_ID, X.Denom_Id 
     """
    
    elif var_posisi == 'PJPUR' : 
        query = """
        SELECT
    	bank, pjpur, denom, SUM(pcs) as pcs, SUM(amount) as amount
    FROM tbl_saldo_khasanah_unsorted_branch_trx WHERE 1=1  """+var+"""
    	GROUP BY bank, pjpur, denom
        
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
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'LEMBAR' : row[3]
            ,'UNSORTED' : row[4]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   







#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_vault_branch_routes.route('/api/v1/branch/vault_sorted', methods=["GET"])
def get_branch_vault_sorted():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
    
    
    #print('>>>>',request.args.get('emisi'), request.args.get('kd_rcc'))
    
    
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom=" + request.args.get('denom')
    
    if request.args.get('kualitas') is not None:
        if request.args.get('kualitas') != 'all':
            var = var + " and kualitas='" + request.args.get('kualitas') + "'"
    
    if request.args.get('emisi') is not None:
        if request.args.get('emisi') != 'all':
            var = var + " and emisi=" + request.args.get('emisi')
    
    if request.args.get('modul') is not None:   
        var_modul = request.args.get('modul')
  
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ 
                SELECT * FROM (
                select 
                    a.bank
                    , a.pjpur
                    ,denom
                    , 'Notes'
                    , a.emisi
                    , a.kualitas
                    ,SUM(a.pcs) as pcs
                    ,SUM(a.amount) as amount
                from """+var_modul+""" a 
                LEFT JOIN tbl_mapping b
                ON b.PJPUR = a.PJPUR
  
                WHERE 1=1 AND (b.KODE_RCC =  '"""+var_kd_rcc+"""' OR b.KODE_DEPO =  '"""+var_kd_depo+"""')
                group by a.bank, a.pjpur,a.denom,a.emisi, a.kualitas  
                ORDER BY a.DENOM ASC) X WHERE X.pcs !=0 """+var+"""
                 """
    elif var_posisi == 'BANK' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  AND bank = '"""+var_kode_bank+"""'
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """

    elif var_posisi == 'PJPUR' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from tbl_saldo_khasanah_sorted_branch_trx
                WHERE 1=1  """+var+"""
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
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
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    




#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_vault_branch_routes.route('/api/v1/branch/vault_total', methods=["GET"])
def get_branch_vault_total():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
    
    
    #print('>>>>',request.args.get('emisi'), request.args.get('kd_rcc'))
    
    
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom=" + request.args.get('denom')
    
    if request.args.get('kualitas') is not None:
        if request.args.get('kualitas') != 'all':
            var = var + " and kualitas='" + request.args.get('kualitas') + "'"
    
    if request.args.get('emisi') is not None:
        if request.args.get('emisi') != 'all':
            var = var + " and emisi=" + request.args.get('emisi')
    
    if request.args.get('modul') is not None:   
        var_modul = request.args.get('modul')
  
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ 
                SELECT * FROM (
                select 
                    a.bank
                    , a.pjpur
                    ,denom
                    , 'Notes'
                    , a.emisi
                    , a.kualitas
                    ,SUM(a.pcs) as pcs
                    ,SUM(a.amount) as amount
                from """+var_modul+""" a 
                LEFT JOIN tbl_mapping b
                ON b.PJPUR = a.PJPUR
  
                WHERE 1=1 AND (b.KODE_RCC =  '"""+var_kd_rcc+"""' OR b.KODE_DEPO =  '"""+var_kd_depo+"""')
                group by a.bank, a.pjpur,a.denom,a.emisi, a.kualitas  
                ORDER BY a.DENOM ASC) X WHERE X.pcs !=0 """+var+"""
                 """
    elif var_posisi == 'BANK' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  AND bank = '"""+var_kode_bank+"""'
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """

    elif var_posisi == 'PJPUR' : 
        query = """ 
        
                SELECT
                    bank, pjpur, denom, 'Notes', 'unsorted', 'unsorted', SUM(pcs) as pcs, SUM(amount) as amount
                FROM tbl_saldo_khasanah_unsorted_branch_trx WHERE 1=1  """+var+"""
                    GROUP BY bank, pjpur, denom
                UNION 
                    SELECT
                    bank, pjpur, denom, 'Notes', emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount
                FROM tbl_saldo_khasanah_sorted_branch_trx WHERE 1=1  """+var+"""
                    GROUP BY bank, pjpur, denom, emisi, kualitas
                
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
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    


#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_vault_branch_routes.route('/api/v1/branch/detail_kas_keluar', methods=["GET"])
def get_branch_detail_kas_keluar():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
    
    
    #print('>>>>',request.args.get('emisi'), request.args.get('kd_rcc'))
    
    
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom=" + request.args.get('denom')
    
    if request.args.get('kualitas') is not None:
        if request.args.get('kualitas') != 'all':
            var = var + " and kualitas='" + request.args.get('kualitas') + "'"
    
    if request.args.get('emisi') is not None:
        if request.args.get('emisi') != 'all':
            var = var + " and emisi=" + request.args.get('emisi')
    
    if request.args.get('modul') is not None:   
        var_modul = request.args.get('modul')
  
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ 
                SELECT * FROM (
                select 
                    a.bank
                    , a.pjpur
                    ,denom
                    , 'Notes'
                    , a.emisi
                    , a.kualitas
                    ,SUM(a.pcs) as pcs
                    ,SUM(a.amount) as amount
                from """+var_modul+""" a 
                LEFT JOIN tbl_mapping b
                ON b.PJPUR = a.PJPUR
  
                WHERE 1=1 AND (b.KODE_RCC =  '"""+var_kd_rcc+"""' OR b.KODE_DEPO =  '"""+var_kd_depo+"""')
                group by a.bank, a.pjpur,a.denom,a.emisi, a.kualitas  
                ORDER BY a.DENOM ASC) X WHERE X.pcs !=0 """+var+"""
                 """
    elif var_posisi == 'BANK' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  AND bank = '"""+var_kode_bank+"""'
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """

    elif var_posisi == 'PJPUR' : 
        query = """ 
                SELECT
                    bank, pjpur, Denom_Id as denom,  emisi, kualitas,Lembar as pcs, Nominal as amount
                FROM tbl_kas_keluar_branch WHERE 1=1  """+var+"""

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
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    


#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_vault_branch_routes.route('/api/v1/branch/detail_sortasi', methods=["GET"])
def get_branch_detail_kas_sortasi():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
    
    
    #print('>>>>',request.args.get('emisi'), request.args.get('kd_rcc'))
    
    
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom=" + request.args.get('denom')
    
    if request.args.get('kualitas') is not None:
        if request.args.get('kualitas') != 'all':
            var = var + " and kualitas='" + request.args.get('kualitas') + "'"
    
    if request.args.get('emisi') is not None:
        if request.args.get('emisi') != 'all':
            var = var + " and emisi=" + request.args.get('emisi')
    
    if request.args.get('modul') is not None:   
        var_modul = request.args.get('modul')
  
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ 
                SELECT * FROM (
                select 
                    a.bank
                    , a.pjpur
                    ,denom
                    , 'Notes'
                    , a.emisi
                    , a.kualitas
                    ,SUM(a.pcs) as pcs
                    ,SUM(a.amount) as amount
                from """+var_modul+""" a 
                LEFT JOIN tbl_mapping b
                ON b.PJPUR = a.PJPUR
  
                WHERE 1=1 AND (b.KODE_RCC =  '"""+var_kd_rcc+"""' OR b.KODE_DEPO =  '"""+var_kd_depo+"""')
                group by a.bank, a.pjpur,a.denom,a.emisi, a.kualitas  
                ORDER BY a.DENOM ASC) X WHERE X.pcs !=0 """+var+"""
                 """
    elif var_posisi == 'BANK' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  AND bank = '"""+var_kode_bank+"""'
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """

    elif var_posisi == 'PJPUR' : 
        query = """ 
        
         SELECT
    	Cust_ID , DEPT1_ID , Denom_Id as denom,  emisi, kualitas, PCS , AMOUNT 
    FROM tbl_hasil_sortasi_atm  WHERE 1=1  """+var+"""
    
    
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
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    


#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_vault_branch_routes.route('/api/v1/branch/detail_selisih_lebih', methods=["GET"])
def get_branch_detail_selisih_lebih():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
    
    
    #print('>>>>',request.args.get('emisi'), request.args.get('kd_rcc'))
    
    
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom=" + request.args.get('denom')
    
    if request.args.get('kualitas') is not None:
        if request.args.get('kualitas') != 'all':
            var = var + " and kualitas='" + request.args.get('kualitas') + "'"
    
    if request.args.get('emisi') is not None:
        if request.args.get('emisi') != 'all':
            var = var + " and emisi=" + request.args.get('emisi')
    
    if request.args.get('modul') is not None:   
        var_modul = request.args.get('modul')
  
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ 
                SELECT * FROM (
                select 
                    a.bank
                    , a.pjpur
                    ,denom
                    , 'Notes'
                    , a.emisi
                    , a.kualitas
                    ,SUM(a.pcs) as pcs
                    ,SUM(a.amount) as amount
                from """+var_modul+""" a 
                LEFT JOIN tbl_mapping b
                ON b.PJPUR = a.PJPUR
  
                WHERE 1=1 AND (b.KODE_RCC =  '"""+var_kd_rcc+"""' OR b.KODE_DEPO =  '"""+var_kd_depo+"""')
                group by a.bank, a.pjpur,a.denom,a.emisi, a.kualitas  
                ORDER BY a.DENOM ASC) X WHERE X.pcs !=0 """+var+"""
                 """
    elif var_posisi == 'BANK' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  AND bank = '"""+var_kode_bank+"""'
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """

    elif var_posisi == 'PJPUR' : 
        query = """ 
        
            SELECT
    	Cust_ID , Selisih as  notes, DEPT1_ID , Denom_Id as denom,  emisi, kualitas, PCS , AMOUNT 
    FROM tbl_hasil_selisih_atm  -- SELECT * FROM tbl_hasil_selisih_atm
    	WHERE Selisih = 'Selisih Lebih' """+var+"""
    
    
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
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    


#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_vault_branch_routes.route('/api/v1/branch/detail_selisih_kurang', methods=["GET"])
def get_branch_detail_selisih_kurang():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
    
    
    #print('>>>>',request.args.get('emisi'), request.args.get('kd_rcc'))
    
    
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom=" + request.args.get('denom')
    
    if request.args.get('kualitas') is not None:
        if request.args.get('kualitas') != 'all':
            var = var + " and kualitas='" + request.args.get('kualitas') + "'"
    
    if request.args.get('emisi') is not None:
        if request.args.get('emisi') != 'all':
            var = var + " and emisi=" + request.args.get('emisi')
    
    if request.args.get('modul') is not None:   
        var_modul = request.args.get('modul')
  
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ 
                SELECT * FROM (
                select 
                    a.bank
                    , a.pjpur
                    ,denom
                    , 'Notes'
                    , a.emisi
                    , a.kualitas
                    ,SUM(a.pcs) as pcs
                    ,SUM(a.amount) as amount
                from """+var_modul+""" a 
                LEFT JOIN tbl_mapping b
                ON b.PJPUR = a.PJPUR
  
                WHERE 1=1 AND (b.KODE_RCC =  '"""+var_kd_rcc+"""' OR b.KODE_DEPO =  '"""+var_kd_depo+"""')
                group by a.bank, a.pjpur,a.denom,a.emisi, a.kualitas  
                ORDER BY a.DENOM ASC) X WHERE X.pcs !=0 """+var+"""
                 """
    elif var_posisi == 'BANK' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  AND bank = '"""+var_kode_bank+"""'
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """

    elif var_posisi == 'PJPUR' : 
        query = """ 
        
            SELECT
    	Cust_ID , Selisih as  notes, DEPT1_ID , Denom_Id as denom,  emisi, kualitas, PCS , AMOUNT 
    FROM tbl_hasil_selisih_atm  -- SELECT * FROM tbl_hasil_selisih_atm
    	WHERE Selisih = 'Selisih Kurang' """+var+"""
    
    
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
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    
    
 
#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_vault_branch_routes.route('/api/v1/branch/detail_pindah_vault', methods=["GET"])
def get_branch_detail_pindah_vault():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
    
    
    #print('>>>>',request.args.get('emisi'), request.args.get('kd_rcc'))
    
    
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom=" + request.args.get('denom')
    
    if request.args.get('kualitas') is not None:
        if request.args.get('kualitas') != 'all':
            var = var + " and kualitas='" + request.args.get('kualitas') + "'"
    
    if request.args.get('emisi') is not None:
        if request.args.get('emisi') != 'all':
            var = var + " and emisi=" + request.args.get('emisi')
    
    if request.args.get('modul') is not None:   
        var_modul = request.args.get('modul')
  
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ 
                SELECT * FROM (
                select 
                    a.bank
                    , a.pjpur
                    ,denom
                    , 'Notes'
                    , a.emisi
                    , a.kualitas
                    ,SUM(a.pcs) as pcs
                    ,SUM(a.amount) as amount
                from """+var_modul+""" a 
                LEFT JOIN tbl_mapping b
                ON b.PJPUR = a.PJPUR
  
                WHERE 1=1 AND (b.KODE_RCC =  '"""+var_kd_rcc+"""' OR b.KODE_DEPO =  '"""+var_kd_depo+"""')
                group by a.bank, a.pjpur,a.denom,a.emisi, a.kualitas  
                ORDER BY a.DENOM ASC) X WHERE X.pcs !=0 """+var+"""
                 """
    elif var_posisi == 'BANK' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  AND bank = '"""+var_kode_bank+"""'
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """

    elif var_posisi == 'PJPUR' : 
        query = """ 
         SELECT
    	bank ,depo, VAULTID1  , VAULTID2,denom,  emisi, kualitas, lembar , nominal 
    FROM tbl_pindah_vault_atm WHERE 1=1 """+var+"""
    
    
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
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    
 
 
#============================================================================
# 13. /api/v1/vault_sorted
#============================================================================
@api_vault_branch_routes.route('/api/v1/branch/detail_kas_masuk', methods=["GET"])
def get_branch_detail_kas_masuk():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
    if request.args.get('posisi') is not None:
        var_posisi = request.args.get('posisi')
        
    if request.args.get('kd_depo') is not None:
        var_kd_depo = request.args.get('kd_depo')
        
    if request.args.get('kd_rcc') is not None:
        var_kd_rcc = request.args.get('kd_rcc')
    
    if request.args.get('kode_bank') is not None:
        var_kode_bank = request.args.get('kode_bank')
    
    
    #print('>>>>',request.args.get('emisi'), request.args.get('kd_rcc'))
    
    
    if request.args.get('denom') is not None:
        if request.args.get('denom') != 'all':
            var = var + " and denom=" + request.args.get('denom')
    
    if request.args.get('kualitas') is not None:
        if request.args.get('kualitas') != 'all':
            var = var + " and kualitas='" + request.args.get('kualitas') + "'"
    
    if request.args.get('emisi') is not None:
        if request.args.get('emisi') != 'all':
            var = var + " and emisi=" + request.args.get('emisi')
    
    if request.args.get('modul') is not None:   
        var_modul = request.args.get('modul')
  
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """ 
                SELECT * FROM (
                select 
                    a.bank
                    , a.pjpur
                    ,denom
                    , 'Notes'
                    , a.emisi
                    , a.kualitas
                    ,SUM(a.pcs) as pcs
                    ,SUM(a.amount) as amount
                from """+var_modul+""" a 
                LEFT JOIN tbl_mapping b
                ON b.PJPUR = a.PJPUR
  
                WHERE 1=1 AND (b.KODE_RCC =  '"""+var_kd_rcc+"""' OR b.KODE_DEPO =  '"""+var_kd_depo+"""')
                group by a.bank, a.pjpur,a.denom,a.emisi, a.kualitas  
                ORDER BY a.DENOM ASC) X WHERE X.pcs !=0 """+var+"""
                 """
    elif var_posisi == 'BANK' : 
        query = """ 
                SELECT * FROM (
                select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
                from """+var_modul+"""
                WHERE 1=1  AND bank = '"""+var_kode_bank+"""'
                group by bank, pjpur,denom,emisi, kualitas  
                ORDER BY DENOM ASC) X WHERE X.pcs !=0
                 """

    elif var_posisi == 'PJPUR' : 
        query = """ 
         SELECT
    	Cust_ID  ,FS_DEPOT_ID , Notes, denom_id,  lembar , Uang_Angkut  
    FROM tbl_grp_aut_branch_c WHERE 1=1 """+var+"""
    
    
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
            'CUST_ID' : row[0]
            ,'FS_DEPOT_ID' : row[1]
            ,'DENOM_ID' : row[2]
            ,'TYPE' : row[3]
            ,'EMISI' : row[4]
            ,'KUALITAS' : row[5]
            ,'LEMBAR' : row[6]
            ,'SORTED' : row[7]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   