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

api_general_routes = Blueprint('api_general_routes', __name__)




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
@api_general_routes.route('/api/v1/login', methods=["POST"])
def api_login():

    get_user_id = request.form.get('user_id')
    get_password = request.form.get('password')
    
    query = """select 
Userid
, Nama
, xpassword
, Edt
, InputX
, Inps
, Edps
, Tbl
, Approved
, ATM
, Branch
, Commercial
, Tgl_Buka
, Tgl_Aktif
, Aktif_ps
, Status_ps
, Access
, Posisi
, Depot_Comm
, Nama_Dpt_Comm
, Depot_ATM
, Nama_Dpt_ATM
, RCC
, Nama_RCC
, Kd_Depo
, Nama_Depo
, DEPO
, KD_RCC
, AUT
, Kode_Bank
, Nama_Bank
, Limmit
from login WHERE userid = '"""+str(get_user_id)+"""' and xpassword = '"""+str(get_password)+"""' """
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
            ,'nama' : row[1]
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
            ,'limmit' : row[31]
            } for row in myresult]
        
        # Konversi list menjadi JSON
        
    
    
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)
        

    #print ("id_task : " + str(id_task) )

    
    return (item_json)


#============================================================================
# 5. GET_DEPT1_ID_LIST
#============================================================================
@api_general_routes.route('/api/v1/pjpur', methods=["GET"])
def pjpur():

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    kd_rcc = ''
    kd_depo = ''
    
    if request.args.get('kd_depo') is not None:
        kd_depo = request.args.get('kd_depo')
    
    if request.args.get('kd_rcc') is not None:
        kd_rcc = request.args.get('kd_rcc')
    
    
    #query = """select distinct FS_DEPOT_ID FROM F_JB_ATM_DATA"""
    query = """select * from tbl_mapping where kode_rcc = '"""+kd_rcc+"""' OR kode_depo='"""+kd_depo+"""'"""
    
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
# 13. /api/v1/setting/mapping
#============================================================================
@api_general_routes.route('/api/v1/mapping', methods=["GET"])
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
             'PJPUR' : row[0]
            ,'NAMA_PJPUR' : row[1]
            ,'RCC' : row[2]
            ,'KODE_RCC' : row[3]
            ,'NAMA_RCC' : row[4]
            ,'DEPO' : row[5]
            ,'KODE_DEPO' : row[6]
            ,'NAMA_DEPO' : row[7]
            ,'BANK' : row[8]
            ,'NAMA_BANK' : row[9]
            ,'EMAIL_PJPUR' : row[10]
            ,'EMAIL_RCC' : row[11]
            ,'EMAIL_DEPO' : row[12]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    
    
 
#============================================================================
# 10. /api/v1/mapping_insert
#============================================================================
@api_general_routes.route('/api/v1/mapping_insert', methods=["POST"])
def mapping_insert():

    mydb = connect_to_database()
    mycursor = mydb.cursor()

    if request.form.get('pjpur') is not None:
        pjpur        = request.form.get('pjpur')
    
    if request.form.get('nama_pjpur') is not None:
        nama_pjpur   = request.form.get('nama_pjpur')
    
    if request.form.get('rcc') is not None:
        rcc          = request.form.get('rcc')
    
    if request.form.get('kode_rcc') is not None:
        kode_rcc     = request.form.get('kode_rcc')
    
    if request.form.get('pjpur') is not None:
        nama_rcc     = request.form.get('nama_rcc')
    
    if request.form.get('depo') is not None:
        depo         = request.form.get('depo')
    
    if request.form.get('kode_depo') is not None:
        kode_depo    = request.form.get('kode_depo')
    
    if request.form.get('nama_depo') is not None:
        nama_depo    = request.form.get('nama_depo')
    
    if request.form.get('bank') is not None:
        bank         = request.form.get('bank')
    
    if request.form.get('nama_bank') is not None:
        nama_bank    = request.form.get('nama_bank')
    
    if request.form.get('email_pjpur') is not None:
        email_pjpur  = request.form.get('email_pjpur')
    
    if request.form.get('email_rcc') is not None:
        email_rcc    = request.form.get('email_rcc')
    
    if request.form.get('email_depo') is not None:
        email_depo   = request.form.get('email_depo')

    query = "insert into tbl_mapping values("\
            "'"+str(pjpur)+"', "\
            "'"+str(nama_pjpur)+"', "\
            "'"+str(rcc)+"', "\
            "'"+str(kode_rcc)+"', "\
            "'"+str(nama_rcc)+"', "\
            "'"+str(depo)+"', "\
            "'"+str(kode_depo)+"', "\
            "'"+str(nama_depo)+"', "\
            "'"+str(bank)+"', "\
            "'"+str(nama_bank)+"', "\
            "'"+str(email_pjpur)+"', "\
            "'"+str(email_rcc)+"', "\
            "'"+str(email_depo)+"'"\
            ")"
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
        item_data = [{
             'PJPUR' : row[0]
            ,'NAMA_PJPUR' : row[1]
            ,'RCC' : row[2]
            ,'KODE_RCC' : row[3]
            ,'NAMA_RCC' : row[4]
            ,'DEPO' : row[5]
            ,'KODE_DEPO' : row[6]
            ,'NAMA_DEPO' : row[7]
            ,'BANK' : row[8]
            ,'NAMA_BANK' : row[9]
            ,'EMAIL_PJPUR' : row[10]
            ,'EMAIL_RCC' : row[11]
            ,'EMAIL_DEPO' : row[12]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 11. /api/v1/mapping_update
#============================================================================
@api_general_routes.route('/api/v1/mapping_update', methods=["POST"])
def mapping_update():

    mydb = connect_to_database()
    mycursor = mydb.cursor()

    pjpur        = request.args.get('pjpur')
    nama_pjpur   = request.form.get('nama_pjpur')
    rcc          = request.form.get('rcc')
    kode_rcc     = request.form.get('kode_rcc')
    nama_rcc     = request.form.get('nama_rcc')
    depo         = request.form.get('depo')
    kode_depo    = request.form.get('kode_depo')
    nama_depo    = request.form.get('nama_depo')
    bank         = request.form.get('bank')
    nama_bank    = request.form.get('nama_bank')
    email_pjpur  = request.form.get('email_pjpur')
    email_rcc    = request.form.get('email_rcc')
    email_depo   = request.form.get('email_depo')

    query = """update tbl_mapping set 
            NAMA_PJPUR  = '"""+nama_pjpur+"""' 
            ,RCC  = '"""+rcc+"""' 
            ,KODE_RCC  = '"""+kode_rcc+"""' 
            ,NAMA_RCC  = '"""+nama_rcc+"""' 
            ,DEPO  = '"""+depo+"""' 
            ,KODE_DEPO  = '"""+kode_depo+"""' 
            ,NAMA_DEPO  = '"""+nama_depo+"""' 
            ,BANK  = '"""+bank+"""' 
            ,NAMA_BANK  = '"""+nama_bank+"""' 
            ,EMAIL_PJPUR  = '"""+email_pjpur+"""' 
            ,EMAIL_RCC  = '"""+email_rcc+"""' 
            ,EMAIL_DEPO  = '"""+email_depo+"""'
            where PJPUR = '"""+pjpur+"""'
            """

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
        item_data = [{
             'PJPUR' : row[0]
            ,'NAMA_PJPUR' : row[1]
            ,'RCC' : row[2]
            ,'KODE_RCC' : row[3]
            ,'NAMA_RCC' : row[4]
            ,'DEPO' : row[5]
            ,'KODE_DEPO' : row[6]
            ,'NAMA_DEPO' : row[7]
            ,'BANK' : row[8]
            ,'NAMA_BANK' : row[9]
            ,'EMAIL_PJPUR' : row[10]
            ,'EMAIL_RCC' : row[11]
            ,'EMAIL_DEPO' : row[12]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 12. /api/v1/mapping_delete
#============================================================================
@api_general_routes.route('/api/v1/mapping_delete', methods=["POST"])
def mapping_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    pjpur       = request.args.get('pjpur')

    query       = """delete from tbl_mapping where PJPUR = '"""+pjpur+"""'"""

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
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)
















#============================================================================
# 13. /api/v1/setting/user
#============================================================================
@api_general_routes.route('/api/v1/user', methods=["GET"])
def get_user():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select * FROM login 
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
# 13. /api/v1/user_insert
#============================================================================
@api_general_routes.route('/api/v1/user_insert', methods=["POST"])
def user_insert():

    #print(request.form.get());
    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    userid = ''
    xpassword = ''
    nama = ''
    tgl_aktif = ''
    aktif_ps = ''
    status_ps = ''
    posisi = ''
    depot_comm = ''
    depot_atm = ''
    kd_depo = ''
    kd_rcc = ''
    kode_bank = ''
 
    nama_dpt_comm = ''
    
    
    nama_dpt_atm = ''
    rcc = ''
    nama_rcc = ''
    
    nama_depo = ''
    depo = ''
    
    aut = ''
    
    nama_bank = ''
    limit = ''


    if request.form.get('limit') is not None:
        limit          = request.form.get('limit')
    
    
    if request.form.get('userid') is not None:
        userid          = request.form.get('userid')
    
    if request.form.get('xpassword') is not None:
        xpassword       = request.form.get('xpassword')
    
    if request.form.get('nama') is not None:
        nama            = request.form.get('nama')
    
    edt             = '' #request.form.get('edt')
    inputx          = '' #request.form.get('inputx')
    inps            = '' #request.form.get('inps')
    edps            = '' #request.form.get('edps')
    tbl             = '' #request.form.get('tbl')
    approved        = '' #request.form.get('approved')
    atm             = '' #request.form.get('atm')
    branch          = '' #request.form.get('branch')
    commercial      = '' #request.form.get('commercial')
    tgl_buka        = '' #request.form.get('tgl_buka')
    
    access          = ''
    
    if request.form.get('tgl_aktif') is not None:
        tgl_aktif       = request.form.get('tgl_aktif')
    
    if request.form.get('aktif_ps') is not None:
        aktif_ps        = request.form.get('aktif_ps')
    
    if request.form.get('status_ps') is not None:
        status_ps       = request.form.get('status_ps')
    
  
    if request.form.get('posisi') is not None:
        posisi          = request.form.get('posisi')
    
    if request.form.get('depot_comm') is not None:
        depot_comm      = request.form.get('depot_comm')
    
    if request.form.get('nama_dpt_comm') is not None:
        nama_dpt_comm   = request.form.get('nama_dpt_comm')
    
    if request.form.get('depot_atm') is not None:
        depot_atm       = request.form.get('depot_atm')
    
    if request.form.get('nama_dpt_atm') is not None:
        nama_dpt_atm    = request.form.get('nama_dpt_atm')
    
    if request.form.get('rcc') is not None:
        rcc             = request.form.get('rcc')
    
    if request.form.get('nama_rcc') is not None:
        nama_rcc        = request.form.get('nama_rcc')
    
    if request.form.get('kd_depo') is not None:
        kd_depo         = request.form.get('kd_depo')
    
    if request.form.get('nama_depo') is not None:
        nama_depo       = request.form.get('nama_depo')
    
    if request.form.get('depo') is not None:
        depo            = request.form.get('depo')
    
    if request.form.get('kd_rcc') is not None:
        kd_rcc          = request.form.get('kd_rcc')
    
    if request.form.get('aut') is not None:
        aut             = request.form.get('aut')
    
    if request.form.get('kode_bank') is not None:
        kode_bank       = request.form.get('kode_bank')
    
    if request.form.get('nama_bank') is not None:
        nama_bank       = request.form.get('nama_bank')
    
   
    
    query = """insert into login values(
        '"""+userid+"""'
        ,'"""+xpassword+"""'
        ,'"""+nama+"""'
        ,'"""+edt+"""'
        ,'"""+inputx+"""'
        ,'"""+inps+"""'
        ,'"""+edps+"""'
        ,'"""+tbl+"""'
        ,'"""+approved+"""'
        ,'"""+atm+"""'
        ,'"""+branch+"""'
        ,'"""+commercial+"""'
        ,'"""+tgl_buka+"""'
        ,'"""+tgl_aktif+"""'
        ,'"""+aktif_ps+"""'
        ,'"""+status_ps+"""'
        ,'"""+access+"""'
        ,'"""+posisi+"""'
        ,'"""+depot_comm+"""'
        ,'"""+nama_dpt_comm+"""'
        ,'"""+depot_atm+"""'
        ,'"""+nama_dpt_atm+"""'
        ,'"""+rcc+"""'
        ,'"""+nama_rcc+"""'
        ,'"""+kd_depo+"""'
        ,'"""+nama_depo+"""'
        ,'"""+depo+"""'
        ,'"""+kd_rcc+"""'
        ,'"""+aut+"""'
        ,'"""+kode_bank+"""'
        ,'"""+nama_bank+"""'
        ,'"""+limit+"""'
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
    res = {'status':stat}
    item_json = json.dumps(res)
    
    return (item_json)

#============================================================================
# 14. /api/v1/user_update
#============================================================================
@api_general_routes.route('/api/v1/user_update', methods=["POST"])
def user_update():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    userid          = request.args.get('userid')
    xpassword       = request.form.get('xpassword')
    nama            = request.form.get('nama')
    edt             = request.form.get('edt')
    inputx          = request.form.get('inputx')
    inps            = request.form.get('inps')
    edps            = request.form.get('edps')
    tbl             = request.form.get('tbl')
    approved        = request.form.get('approved')
    atm             = request.form.get('atm')
    branch          = request.form.get('branch')
    commercial      = request.form.get('commercial')
    tgl_buka        = request.form.get('tgl_buka')
    tgl_aktif       = request.form.get('tgl_aktif')
    aktif_ps        = request.form.get('aktif_ps')
    status_ps       = request.form.get('status_ps')
    access          = request.form.get('access')
    posisi          = request.form.get('posisi')
    depot_comm      = request.form.get('depot_comm')
    nama_dpt_comm   = request.form.get('nama_dpt_comm')
    depot_atm       = request.form.get('depot_atm')
    nama_dpt_atm    = request.form.get('nama_dpt_atm')
    rcc             = request.form.get('rcc')
    nama_rcc        = request.form.get('nama_rcc')
    kd_depo         = request.form.get('kd_depo')
    nama_depo       = request.form.get('nama_depo')
    depo            = request.form.get('depo')
    kd_rcc          = request.form.get('kd_rcc')
    aut             = request.form.get('aut')
    kode_bank       = request.form.get('kode_bank')
    nama_bank       = request.form.get('nama_bank')

    query = """update login set 
        XPassword = '"""+xpassword+"""'
        ,Nama = '"""+nama+"""'
        ,Edt = '"""+edt+"""'
        ,InputX = '"""+inputx+"""'
        ,Inps = '"""+inps+"""'
        ,Edps = '"""+edps+"""'
        ,Tbl = '"""+tbl+"""'
        ,Approved = '"""+approved+"""'
        ,ATM = '"""+atm+"""'
        ,Branch = '"""+branch+"""'
        ,Commercial = '"""+commercial+"""'
        ,Tgl_Buka = '"""+tgl_buka+"""'
        ,Tgl_Aktif = '"""+tgl_aktif+"""'
        ,Aktif_ps = '"""+aktif_ps+"""'
        ,Status_ps = '"""+status_ps+"""'
        ,Access = '"""+access+"""'
        ,Posisi = '"""+posisi+"""'
        ,Depot_Comm = '"""+depot_comm+"""'
        ,Nama_Dpt_Comm = '"""+nama_dpt_comm+"""'
        ,Depot_ATM = '"""+depot_atm+"""'
        ,Nama_Dpt_ATM = '"""+nama_dpt_atm+"""'
        ,RCC = '"""+rcc+"""'
        ,Nama_RCC = '"""+nama_rcc+"""'
        ,Kd_Depo = '"""+kd_depo+"""'
        ,Nama_DEPO = '"""+nama_depo+"""'
        ,DEPO = '"""+depo+"""'
        ,KD_RCC = '"""+kd_rcc+"""'
        ,AUT = '"""+aut+"""'
        ,Kode_Bank = '"""+kode_bank+"""'
        ,Nama_Bank = '"""+nama_bank+"""'
        where Userid = '"""+userid+"""'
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
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 15. /api/v1/user_delete
#============================================================================
@api_general_routes.route('/api/v1/user_delete', methods=["POST"])
def user_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    userid          = request.args.get('userid')

    query = """delete from login where Userid = '"""+userid+"""'"""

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
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)
    
    
    







#============================================================================
# 13. /api/v1/setting/denom_emisi
#============================================================================
@api_general_routes.route('/api/v1/denom_emisi', methods=["GET"])
def get_denom_emisi():

    var = ''
    print(request.args.get('denom'))
    print(request.args.get('type'))
     
    if request.args.get('denom') is not None:
        var = var + " AND denom='"+request.args.get('denom')+"'"
        
    if request.args.get('type') is not None:
        var = var + " AND type='"+request.args.get('type')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select tahun FROM tbl_denom 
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
            'tahun' : row[0]
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    
    
    


#============================================================================
# 13. /api/v1/setting/denom_emisi
#============================================================================
@api_general_routes.route('/api/v1/vault_unsorted', methods=["GET"])
def get_vault_unsorted():

    var = ''
    
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var_fs_depot_id = request.args.get('fs_depot_id') 
        #var = var + " AND FS_DEPOT_ID='"+request.args.get('fs_depot_id')+"'"
    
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
        SELECT cust_id, fs_depot_id,denom_id, sum(lembar) as lembar, sum(total_angkut) as total_angkut FROM 
    
    (
    select Cust_ID, FS_DEPOT_ID, Denom_Id, Uang_Angkut/Denom_Id as lembar , Uang_Angkut as total_angkut from  tbl_grp_aut_atm_dev
    where sts_sortasi is null and sts_terima = 2 AND fs_depot_id = '"""+var_pjpur+"""'
    UNION 
     SELECT  
                     
                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,Denom_Id
                    ,PCS as lembar
                    ,AMOUNT as Uang_Angkut
                    FROM tbl_hasil_selisih_atm
                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') AND dept1_id =  '"""+var_pjpur+"""'
    ) X               
    group by X.Cust_ID, X.FS_DEPOT_ID, X.Denom_Id 
        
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
@api_general_routes.route('/api/v1/vault_sorted', methods=["GET"])
def get_vault_sorted():

    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''
    var_modul = 'tbl_saldo_khasanah_atm_trx'
    
    print(request.args.get('fs_depot_id'))

    #if request.args.get('fs_depot_id') is not None:
    #    var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
    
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
                from """+var_modul+"""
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
@api_general_routes.route('/api/v1/vault_sorted_v2', methods=["GET"])
def get_vault_sorted_v2():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND DEPT1_ID='"+request.args.get('fs_depot_id')+"'"
        
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select 
            CUST_ID 
            , DEPT1_ID 
            , DENOM
            , type
            , EMISI
            , KUALITAS
            , PCS
            , AMOUNT
            from tbl_saldo_khasanah_atm tska 
            WHERE 1=1  """+var+""" 
            ORDER BY DENOM ASC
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
@api_general_routes.route('/api/v1/vault_sisa_atm', methods=["GET"])
def get_vault_sisa_atm():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND pjpur='"+request.args.get('fs_depot_id')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ 
            select bank, pjpur,denom, 'Notes', emisi, kualitas,SUM(pcs) as pcs,SUM(amount) as amount
            from tbl_saldo_sisa_kas_atm_trx
            WHERE 1=1 and pcs != 0  """+var+""" 
            group by bank, pjpur,denom,emisi, kualitas  
            ORDER BY DENOM ASC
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
@api_general_routes.route('/api/v1/vault_sisa_atm_v2', methods=["GET"])
def get_vault_sisa_atm_v2():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        var = var + " AND DEPT1_ID='"+request.args.get('fs_depot_id')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select 
                CUST_ID 
                , DEPT1_ID 
                , DENOM
                , type
                , EMISI
                , KUALITAS
                , PCS
                , AMOUNT
                from tbl_saldo_sisa_kas_atm 
                WHERE 1=1  """+var+""" 
                ORDER BY DENOM ASC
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
@api_general_routes.route('/api/v1/vault_sorted_denom', methods=["GET"])
def get_vault_sorted_denom():

    var = ''
    query = ''
    print(request.args.get('fs_depot_id'))
    print('=====================> VAULT : '+request.args.get('vault'))
    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('vault') is not None:
        post_vault = request.args.get('vault')
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if post_vault == '3':
        query = """
        select
                    a.bank
                    , a.pjpur
                    , a.DENOM
                    , 'Notes' as notes
                    , a.EMISI
                    , a.KUALITAS
                    , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
                    , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
                    from 
                    (
                    select bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount from 
                    tbl_saldo_khasanah_atm_trx 
                     WHERE 1=1 and pcs!=0
                        and pjpur = '"""+post_fs_depot_id+"""'
                        and denom = '"""+post_denom_id+"""'
                    group by bank, pjpur, denom,emisi, kualitas
                    )a
                    left join (
                        select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm
                        where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
                        and denom_id = '"""+post_denom_id+"""'
                        GROUP by pjpur, denom_id, emisi, kualitas
                    ) b
                    on a.pjpur = b.pjpur
                    and a.denom = b.denom_id
                    and a.emisi = b.emisi
                    and a.kualitas = b.kualitas
                    ORDER BY a.DENOM ASC
                    """
    elif post_vault == '4':
        query = """
        select
                    a.bank
                    , a.pjpur
                    , a.DENOM
                    , 'Notes' as notes
                    , a.EMISI
                    , a.KUALITAS
                    , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
                    , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
                    from 
                    (
                    select bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount from 
                    tbl_saldo_sisa_kas_atm_trx 
                     WHERE 1=1 and pcs!=0
                        and pjpur = '"""+post_fs_depot_id+"""'
                        and denom = '"""+post_denom_id+"""'
                    group by bank, pjpur, denom,emisi, kualitas
                    )a
                    left join (
                        select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm
                        where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
                        and denom_id = '"""+post_denom_id+"""'
                        GROUP by pjpur, denom_id, emisi, kualitas
                    ) b
                    on a.pjpur = b.pjpur
                    and a.denom = b.denom_id
                    and a.emisi = b.emisi
                    and a.kualitas = b.kualitas
                    ORDER BY a.DENOM ASC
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
@api_general_routes.route('/api/v1/vault_sorted_denom_kancako', methods=["GET"])
def get_vault_sorted_denom_kancako():

    var = ''
    query = ''
    print(request.args.get('fs_depot_id'))
    print('=====================> VAULT : '+request.args.get('vault'))
    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('vault') is not None:
        post_vault = request.args.get('vault')
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if post_vault == '3':
        query = """
        
        
 select
                    a.bank
                    , a.pjpur
                    , a.DENOM
                    , 'Notes' as notes
                    , a.EMISI
                    , a.KUALITAS
                    , a.PCS - (IFNULL(a.HOLD,0)/a.denom)- (IFNULL(a.HOLD2,0)/a.denom) as pcs
                    , a.AMOUNT - IFNULL( a.HOLD,0) - IFNULL( a.HOLD2,0) as amount
                    from 
                    (
                    
                    select b.bank, b.pjpur, b.denom, b.emisi, b.kualitas, SUM(b.pcs) as pcs, SUM(b.amount) as amount, SUM(c.nominal) as hold, SUM(d.nominal) as hold2  from 
                    (SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_khasanah_atm_trx  GROUP BY bank, pjpur, denom, emisi, kualitas  ) b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '03' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
    
    
    
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
    
    
                     WHERE 1=1 and pcs!=0
                   and b.pjpur = '"""+post_fs_depot_id+"""'
                        and b.denom = '"""+post_denom_id+"""'
                    group by b.bank, b.pjpur, b.denom,b.emisi, b.kualitas
                    )a
                    ORDER BY a.DENOM ASC """
                    
    elif post_vault == '4':
        query = """
        select
                    a.bank
                    , a.pjpur
                    , a.DENOM
                    , 'Notes' as notes
                    , a.EMISI
                    , a.KUALITAS
                    , a.PCS - (IFNULL(a.HOLD,0)/a.denom) - (IFNULL(a.HOLD2,0)/a.denom) as pcs
                    , a.AMOUNT - IFNULL( a.HOLD,0) - IFNULL( a.HOLD2,0) as amount
                    from 
                    (
                    select b.bank, b.pjpur, b.denom, b.emisi, b.kualitas, SUM(b.pcs) as pcs, SUM(b.amount) as amount, SUM(c.nominal) as hold, SUM(d.nominal) as hold2 from 
                    (SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_sisa_kas_atm_trx  GROUP BY bank, pjpur, denom, emisi, kualitas   ) b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
    
    
    
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
    
                     WHERE 1=1 and pcs!=0
                         and b.pjpur = '"""+post_fs_depot_id+"""'
                        and b.denom = '"""+post_denom_id+"""'
                    group by b.bank, b.pjpur, b.denom,b.emisi, b.kualitas
                    )a
                    ORDER BY a.DENOM ASC 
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
@api_general_routes.route('/api/v1/vault_sorted_denom_v2', methods=["GET"])
def get_vault_sorted_denom_v2():

    var = ''
    query = ''
    print(request.args.get('fs_depot_id'))
    print(request.args.get('vault'))
    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('vault') is not None:
        post_vault = request.args.get('vault')
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()

    query = """ select 
                a.CUST_ID 
                , a.DEPT1_ID 
                , a.DENOM
                , a.type
                , a.EMISI
                , a.KUALITAS
                , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
                , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
                from tbl_saldo_khasanah_atm a 
                left join (
                    select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm 
                    where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
                    and denom_id = '"""+post_denom_id+"""'
                    GROUP by pjpur, denom_id, emisi, kualitas
                ) b 
                on a.DEPT1_ID = b.pjpur
                and a.denom = b.denom_id
                and a.emisi = b.emisi
                and a.kualitas = b.kualitas
                
                WHERE 1=1 
                    and a.dept1_id = '"""+post_fs_depot_id+"""'
                    and a.denom = '"""+post_denom_id+"""'

                ORDER BY a.DENOM ASC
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
@api_general_routes.route('/api/v1/vault_sorted_denom_emisi', methods=["GET"])
def get_vault_sorted_denom_emisi():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('emisi') is not None:
        post_emisi = request.args.get('emisi')
      
    if request.args.get('kualitas') is not None:
        post_kualitas = request.args.get('kualitas')
    
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    
    query = """
     
            select
            a.bank
            , a.pjpur
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
            , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
            , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
            from (
            select bank, pjpur, denom, 'Notes' as type ,emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount from tbl_saldo_khasanah_atm_trx
            WHERE pcs != 0
            group by bank, pjpur, denom,emisi, kualitas
            )a
                left join (
                select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm
                where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
                and denom_id = '"""+post_denom_id+"""'
                and emisi = '"""+post_emisi+"""'
                and kualitas = '"""+post_kualitas+"""'
            ) b
            on a.pjpur = b.pjpur
            and a.denom = b.denom_id
            and a.emisi = b.emisi
            and a.kualitas = b.kualitas

            WHERE 1=1
                and a.pjpur = '"""+post_fs_depot_id+"""'
                and a.denom = '"""+post_denom_id+"""'
                and a.emisi = '"""+post_emisi+"""'
                and a.kualitas = '"""+post_kualitas+"""'
            ORDER BY a.DENOM ASC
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
@api_general_routes.route('/api/v1/vault_sorted_denom_emisi_kancako', methods=["GET"])
def get_vault_sorted_denom_emisi_kancako():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('emisi') is not None:
        post_emisi = request.args.get('emisi')
      
    if request.args.get('kualitas') is not None:
        post_kualitas = request.args.get('kualitas')
        
    if request.args.get('bank') is not None:
        post_bank = request.args.get('bank')
    
    if request.args.get('vault') is not None:
        post_vault = request.args.get('vault')
    
    
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    if post_vault == '3':
        query = """
        
        
                    
 select
            a.bank
            , a.pjpur
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
			 , a.PCS - (IFNULL(a.HOLD,0)/a.denom) - (IFNULL(a.HOLD2,0)/a.denom)as pcs
            , a.AMOUNT - IFNULL( a.HOLD,0) - IFNULL(a.HOLD2,0) as amount
            from (
            
            
            
            select b.bank, b.pjpur, b.denom,'Notes' as type, b.emisi, b.kualitas, SUM(b.pcs) as pcs, SUM(b.amount) as amount, SUM(c.nominal) as hold, SUM(d.nominal) as hold2 from 
                    (SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_khasanah_atm_trx  GROUP BY bank, pjpur, denom, emisi, kualitas  ) b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '03' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
                
	
	     
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
	WHERE 1=1 and pcs!=0
                    group by b.bank, b.pjpur, b.denom,b.emisi, b.kualitas
                    
                    
            )a
            WHERE 1=1
                and a.pjpur = '"""+post_fs_depot_id+"""'
                and a.denom = '"""+post_denom_id+"""'
                and a.emisi = '"""+post_emisi+"""'
                and a.kualitas = '"""+post_kualitas+"""'
                
                
            ORDER BY a.DENOM ASC
            
            
    """
    #and a.bank = '"""+post_bank+"""'
    
    elif post_vault == '4':
        query = """
     
                  
 select
            a.bank
            , a.pjpur
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
			 , a.PCS - (IFNULL(a.HOLD,0)/a.denom) - (IFNULL(a.HOLD2,0)/a.denom)as pcs
            , a.AMOUNT - IFNULL( a.HOLD,0)- IFNULL(a.HOLD2,0) as amount
            from (
            
            
           select b.bank, b.pjpur, b.denom,'Notes' as type, b.emisi, b.kualitas, b.pcs as pcs, b.amount as amount, c.nominal as hold, d.nominal as hold2 from 
                    (
                    SELECT bank, pjpur, denom, emisi, kualitas, SUM(pcs) as pcs, SUM(amount) as amount FROM tbl_saldo_sisa_kas_atm_trx GROUP BY bank, pjpur, denom, emisi, kualitas  )b
                    LEFT JOIN (SELECT pjpur, denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_kas_keluar_atm 
WHERE Sts_Kas  = 1 AND RIGHT(vault,2) = '03' GROUP BY pjpur, denom_id, emisi, kualitas) c 
	on c.pjpur = b.pjpur and c.denom_id = b.denom and c.kualitas = b.kualitas and c.emisi = b.emisi
    
                     LEFT JOIN (SELECT depo as pjpur, denom as denom_id, emisi, kualitas, SUM(nominal) as nominal FROM tbl_pindah_vault_atm 
WHERE UserSvr  = '' AND RIGHT(vaultid1,2) = '04' GROUP BY pjpur, denom_id, emisi, kualitas) d
	on d.pjpur = b.pjpur and d.denom_id = b.denom and d.kualitas = b.kualitas and d.emisi = b.emisi
    
                     WHERE 1=1 and pcs!=0
                    
            )a
            WHERE 1=1
                and a.pjpur = '"""+post_fs_depot_id+"""'
                and a.denom = '"""+post_denom_id+"""'
                and a.emisi = '"""+post_emisi+"""'
                and a.kualitas = '"""+post_kualitas+"""'
                
                
            ORDER BY a.DENOM ASC
            
            
    """
    #and a.bank = '"""+post_bank+"""'
    
    print(request.form)
    print(query)

    mycursor.execute(query) 
    myresult = mycursor.fetchall()


 
    
    
    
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
@api_general_routes.route('/api/v1/vault_sorted_denom_emisi_v2', methods=["GET"])
def get_vault_sorted_denom_emisi_v2():

    var = ''
    print(request.args.get('fs_depot_id'))

    if request.args.get('fs_depot_id') is not None:
        post_fs_depot_id = request.args.get('fs_depot_id')
    
    if request.args.get('denom_id') is not None:
        post_denom_id = request.args.get('denom_id')
      
    if request.args.get('emisi') is not None:
        post_emisi = request.args.get('emisi')
      
    if request.args.get('kualitas') is not None:
        post_kualitas = request.args.get('kualitas')
      
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ 
    
        select 
            a.CUST_ID 
            , a.DEPT1_ID 
            , a.DENOM
            , a.type
            , a.EMISI
            , a.KUALITAS
            , (IFNULL(a.PCS,0) - IFNULL(b.lembar,0)) as pcs
            , (IFNULL(a.AMOUNT,0)-IFNULL(b.nominal,0)) as amount
            from tbl_saldo_khasanah_atm a 
      		left join (
            	select pjpur, denom_id, emisi, kualitas,SUM(lembar) as lembar,SUM(Nominal) as nominal from tbl_isi_atm 
            	where 1=1 and pjpur = '"""+post_fs_depot_id+"""'
            	and denom_id = '"""+post_denom_id+"""'
            	and emisi = '"""+post_emisi+"""'
            	and kualitas = '"""+post_kualitas+"""'
            ) b 
            on a.DEPT1_ID = b.pjpur
            and a.denom = b.denom_id
            and a.emisi = b.emisi
            and a.kualitas = b.kualitas
            
            WHERE 1=1 
            	and a.dept1_id = '"""+post_fs_depot_id+"""'
            	and a.denom = '"""+post_denom_id+"""'
            	and a.emisi = '"""+post_emisi+"""'
            	and a.kualitas = '"""+post_kualitas+"""'
            ORDER BY a.DENOM ASC
            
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
@api_general_routes.route('/api/v1/check_reject', methods=["GET"])
def get_check_reject():

    var = ''
    print(request.args.get('referenc_master'))

    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
    

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """ select Kode_Cassette 
            from tbl_isi_atm tska 
            WHERE 1=1 AND Type_Cassette='Cassette Reject' """+var+""" 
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
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   








#============================================================================
# 13. /api/v1/setting/dashboard
#============================================================================
@api_general_routes.route('/api/v1/dashboard', methods=["GET"])
def get_dashboard():

    print(request.args.get('fs_depot_id'))
    
    var = ''
    var_kd_depo = ''
    var_kd_rcc = ''
    var_posisi = ''
    var_kode_bank = ''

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
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mydb.commit()
    
    if var_posisi == 'DEPO' or var_posisi == 'RCC'  : 
        query = """
    select
        IFNULL(TX.bank,0)
        , IFNULL(TX.kode_depo,0)
        , IFNULL(T1.vault_unsorted,0)
        , IFNULL(T2.vault_sorted,0)
        , IFNULL(T3.vault_sisa_kas,0)
        , IFNULL(T4.nominal_selisih_lebih,0)
        , IFNULL(T4.trx_selisih_lebih,0)
    , IFNULL(T5.nominal_selisih_kurang,0)
    , IFNULL(T5.trx_selisih_kurang,0)
    , IFNULL(T6.nominal_pengisian,0)
    , IFNULL(T7.nominal_sisa_kas,0)
    , IFNULL(T8.nominal_kas_keluar,0)
    , IFNULL(T9.nominal_pindah_vault,0)
    from
     (select 'BNI' as bank,  '"""+var_kd_rcc+"""' as kode_rcc,'"""+var_kd_depo+"""' as kode_depo) TX

    left join
    -- VAULT UNSORTED
    (

    select x.kode_depo, x.kode_rcc,x.cust_id as bank, SUM(x.uang_angkut) as vault_unsorted
    from
    (
    select a.Cust_ID, a.FS_DEPOT_ID,a.Uang_Angkut, b.kode_rcc, b.kode_depo from
    tbl_grp_aut_atm_dev a left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.FS_DEPOT_ID
    where a.sts_sortasi is null and a.sts_terima = 2

    UNION

      SELECT

                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,AMOUNT as Uang_Angkut
                    ,b.kode_rcc
                    ,b.kode_depo
                    FROM tbl_hasil_selisih_atm a
                    left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.Dept1_id

                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak')


    ) x
    group by x.kode_depo, x.kode_rcc,x.cust_id
    ) T1
    on T1.kode_depo = TX.KODE_DEPO OR  T1.kode_depo = TX.KODE_RCC

    left join
    (
    SELECT x.kode_depo, x.kode_rcc,x.bank,SUM(x.amount) as vault_sorted FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_khasanah_atm_trx a left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur
    ) x
    group by x.kode_depo, x.kode_rcc,x.bank
    ) T2
    on T2.kode_depo = TX.KODE_DEPO OR  T2.kode_rcc = TX.KODE_RCC

    left join
    (
    -- VAULT SISA KAS ATM
    SELECT x.kode_depo, x.kode_rcc, x.bank, SUM(x.amount) as vault_sisa_kas FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_sisa_kas_atm_trx a left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur
    ) x
    group by x.kode_depo, x.kode_rcc, x.bank
    ) T3
    on T3.kode_depo = TX.KODE_DEPO OR  T3.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Selisih lebih
    select b.KODE_DEPO, b.KODE_RCC, cust_id as bank, SUM(amount) as nominal_selisih_lebih, COUNT(amount) as trx_selisih_lebih
    from tbl_hasil_selisih_atm a
    left join
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.dept1_id
    where sts_kirim  = '1' and Selisih  = 'Selisih Lebih'
    group by  KODE_DEPO, KODE_RCC,cust_id
    -- SELECT * FROM tbl_hasil_selisih_atm
    ) T4
    on T4.kode_depo = TX.KODE_DEPO OR  T4.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Selisih Kurang
    select KODE_DEPO, KODE_RCC,cust_id as bank, SUM(amount) as nominal_selisih_kurang, COUNT(amount) as trx_selisih_kurang from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  IN ( 'Selisih Kurang','Uang Mutilasi','Uang Rusak','Uang Palsu')
    group by KODE_DEPO, KODE_RCC,cust_id
    -- SELECT * FROM tbl_hasil_selisih_atm
    ) T5
    on T5.kode_depo = TX.KODE_DEPO OR  T5.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Total Pengisian ATM
    select b.kode_depo, b.kode_rcc, a.bank, SUM(a.nominal) as nominal_pengisian from tbl_isi_atm_c a
    LEFT JOIN
     (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur
    where a.sts_isi = 1
    group by b.kode_depo, b.kode_rcc, a.bank
    -- SELECT * FROM tbl_isi_atm_c
    ) T6
    on T6.kode_depo = TX.KODE_DEPO OR  T6.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Total Sisa Kas ATM
    select b.kode_depo, b.kode_rcc, a.bank, SUM(a.nominal) as nominal_sisa_kas from tbl_sisa_kas_atm_c a
    LEFT JOIN
     (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur
    where a.sts_isi = 1
    group by b.kode_depo, b.kode_rcc, a.bank
    -- SELECT * FROM tbl_sisa_kas_atm_c
    ) T7
    on T7.kode_depo = TX.KODE_DEPO OR  T7.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Total TRX Pindah Vault -- SELECT * FROM tbl_kas_keluar_atm
    select b.kode_depo, b.kode_rcc, a.bank, SUM(a.nominal) as nominal_kas_keluar from tbl_kas_keluar_atm a
    LEFT JOIN
     (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.pjpur

    where sts_kas = 2
    group by b.kode_depo, b.kode_rcc, a.bank, a.pjpur
    -- SELECT * FROM tbl_kas_keluar_atm
    ) T8
    on T8.kode_depo = TX.KODE_DEPO OR  T8.kode_rcc = TX.KODE_RCC

    left join
    (
    -- Total Kas Keluar -- SELECT * FROM tbl_pindah_vault_atm
    select b.kode_depo, b.kode_rcc, a.bank, SUM(a.nominal) as nominal_pindah_vault from tbl_pindah_vault_atm a
       LEFT JOIN
     (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b
    on b.pjpur = a.depo

    where a.UserSvr != '' 
    group by b.kode_depo, b.kode_rcc,  a.bank, a.depo
    ) T9
    on T9.kode_depo = TX.KODE_DEPO OR  T9.kode_rcc = TX.KODE_RCC


     """
    
    elif var_posisi == 'BANK' : 
        query = """
    select 
        IFNULL(TX.bank,0)
        , IFNULL(TX.pjpur,0)
        , IFNULL(T1.vault_unsorted,0)
        , IFNULL(T2.vault_sorted,0)
        , IFNULL(T3.vault_sisa_kas,0)
        , IFNULL(T4.nominal_selisih_lebih,0)
        , IFNULL(T4.trx_selisih_lebih,0)
    , IFNULL(T5.nominal_selisih_kurang,0)
    , IFNULL(T5.trx_selisih_kurang,0)
    , IFNULL(T6.nominal_pengisian,0)
    , IFNULL(T7.nominal_sisa_kas,0)
    , IFNULL(T8.nominal_kas_keluar,0)
    , IFNULL(T9.nominal_pindah_vault,0)
    from 
    (select '"""+var_kode_bank+"""' as bank,'"""+var_pjpur+"""' as pjpur) TX

    left join 
    -- VAULT UNSORTED
    (
    
    select x.cust_id as bank, x.fs_depot_id as pjpur, SUM(x.uang_angkut) as vault_unsorted
    from 
    (
    select a.Cust_ID, a.FS_DEPOT_ID,a.Uang_Angkut, b.kode_rcc, b.kode_depo from  
    tbl_grp_aut_atm_dev a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.FS_DEPOT_ID 
    where a.sts_sortasi is null and a.sts_terima = 2  
    
    UNION  
    
      SELECT  
                     
                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,AMOUNT as Uang_Angkut
                    ,b.kode_rcc 
                    ,b.kode_depo
                    FROM tbl_hasil_selisih_atm a
                    left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.Dept1_id 
    
                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') 
                    
                    
    ) x 
    group by x.cust_id, x.fs_depot_id 
    ) T1
    on T1.bank = TX.bank 

    left join 
    (
    SELECT x.bank,x.pjpur, SUM(x.amount) as vault_sorted FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_khasanah_atm_trx a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.pjpur
    ) x  
    group by x.bank, x.pjpur
    ) T2 
    on T2.bank = TX.bank
       
    left join 
    (
    -- VAULT SISA KAS ATM
    SELECT x.bank,x.pjpur, SUM(x.amount) as vault_sisa_kas FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_sisa_kas_atm_trx a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.pjpur
    ) x  
    group by x.bank, x.pjpur
    ) T3
    on T3.bank = TX.bank

    left join 
    (
    -- Selisih lebih
    select cust_id as bank, dept1_id as pjpur, SUM(amount) as nominal_selisih_lebih, COUNT(amount) as trx_selisih_lebih from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  = 'Selisih Lebih'
    group by cust_id, Dept1_ID 
    -- SELECT * FROM tbl_hasil_selisih_atm
    ) T4
    on T4.bank = TX.bank

    left join 
    (
    -- Selisih Kurang
    select cust_id as bank, dept1_id as pjpur, SUM(amount) as nominal_selisih_kurang, COUNT(amount) as trx_selisih_kurang from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  IN ( 'Selisih Kurang','Uang Mutilasi','Uang Rusak','Uang Palsu')
    group by cust_id, Dept1_ID 
    ) T5
    on T5.bank = TX.bank

    left join 
    (
    -- Total Pengisian ATM
    select bank, pjpur as pjpur, SUM(nominal) as nominal_pengisian from tbl_isi_atm_c 
    where sts_isi = 1
    group by bank, pjpur 
    -- SELECT * FROM tbl_isi_atm_c
    ) T6
    on T6.bank = TX.bank 

    left join 
    (
    -- Total Sisa Kas ATM
    select bank, pjpur as pjpur, SUM(nominal) as nominal_sisa_kas from tbl_sisa_kas_atm_c  
    where sts_isi = 1
    group by bank, pjpur 
    ) T7
    on T7.bank = TX.bank

    left join 
    (
    -- Total TRX Pindah Vault -- SELECT * FROM tbl_kas_keluar_atm
    select bank, pjpur as pjpur, SUM(nominal) as nominal_kas_keluar from tbl_kas_keluar_atm  
    where sts_kas = 2
    group by bank, pjpur 
    ) T8
    on T8.bank = TX.bank

    left join 
    (
    -- Total Kas Keluar -- SELECT * FROM tbl_pindah_vault_atm
    select bank,  depo, SUM(nominal) as nominal_pindah_vault from tbl_pindah_vault_atm 
    where UserSvr is not null 
    group by bank, depo 
    ) T9
    on T9.bank = TX.bank



     """
    
    elif var_posisi == 'PJPUR' : 
        query = """
    select 
        IFNULL(TX.bank,0)
        , IFNULL(TX.pjpur,0)
        , IFNULL(T1.vault_unsorted,0)
        , IFNULL(T2.vault_sorted,0)
        , IFNULL(T3.vault_sisa_kas,0)
        , IFNULL(T4.nominal_selisih_lebih,0)
        , IFNULL(T4.trx_selisih_lebih,0)
    , IFNULL(T5.nominal_selisih_kurang,0)
    , IFNULL(T5.trx_selisih_kurang,0)
    , IFNULL(T6.nominal_pengisian,0)
    , IFNULL(T7.nominal_sisa_kas,0)
    , IFNULL(T8.nominal_kas_keluar,0)
    , IFNULL(T9.nominal_pindah_vault,0)
    from 
    (select '"""+var_kode_bank+"""' as bank,'"""+var_pjpur+"""' as pjpur) TX

    left join 
    -- VAULT UNSORTED
    (
    
    select x.cust_id as bank, x.fs_depot_id as pjpur, SUM(x.uang_angkut) as vault_unsorted
    from 
    (
    select a.Cust_ID, a.FS_DEPOT_ID,a.Uang_Angkut, b.kode_rcc, b.kode_depo from  
    tbl_grp_aut_atm_dev a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.FS_DEPOT_ID 
    where a.sts_sortasi is null and a.sts_terima = 2  
    
    UNION  ALL
    
      SELECT  
                     
                     Cust_ID as Cust_ID
                    ,Dept1_ID as FS_DEPOT_ID
                    ,AMOUNT as Uang_Angkut
                    ,b.kode_rcc 
                    ,b.kode_depo
                    FROM tbl_hasil_selisih_atm a
                    left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.Dept1_id 
    
                    WHERE 1=1 AND sts_kirim = 2  and selisih IN ( 'Selisih Kurang','Uang Palsu','Uang Mutilasi', 'Uang Rusak') 
                    
                    
    ) x 
    group by x.cust_id, x.fs_depot_id 
    ) T1
    on T1.pjpur = TX.pjpur 

    left join 
    (
    SELECT x.bank,x.pjpur, SUM(x.amount) as vault_sorted FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_khasanah_atm_trx a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.pjpur
    ) x  
    group by x.bank, x.pjpur
    ) T2 
    on T2.pjpur = TX.pjpur
       
    left join 
    (
    -- VAULT SISA KAS ATM
    SELECT x.bank,x.pjpur, SUM(x.amount) as vault_sisa_kas FROM (
    select a.bank, a.pjpur, a.denom, 'Notes', a.emisi, a.kualitas, a.pcs, a.amount,b.kode_rcc, b.kode_depo
    from tbl_saldo_sisa_kas_atm_trx a left join 
    (select pjpur,KODE_RCC, KODE_DEPO from tbl_mapping ) b 
    on b.pjpur = a.pjpur
    ) x  
    group by x.bank, x.pjpur
    ) T3
    on T3.pjpur = TX.pjpur

    left join 
    (
    -- Selisih lebih
    select cust_id as bank, dept1_id as pjpur, SUM(amount) as nominal_selisih_lebih, COUNT(amount) as trx_selisih_lebih from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  = 'Selisih Lebih'
    group by cust_id, Dept1_ID 
    -- SELECT * FROM tbl_hasil_selisih_atm
    ) T4
    on T4.pjpur = TX.pjpur

    left join 
    (
    -- Selisih Kurang
    select cust_id as bank, dept1_id as pjpur, SUM(amount) as nominal_selisih_kurang, COUNT(amount) as trx_selisih_kurang from tbl_hasil_selisih_atm
    where sts_kirim  = '1' and Selisih  IN ( 'Selisih Kurang','Uang Mutilasi','Uang Rusak','Uang Palsu')
    group by cust_id, Dept1_ID 
    ) T5
    on T5.pjpur = TX.pjpur

    left join 
    (
    -- Total Pengisian ATM
    select bank, pjpur as pjpur, SUM(nominal) as nominal_pengisian from tbl_isi_atm_c 
    where sts_isi = 1
    group by bank, pjpur 
    -- SELECT * FROM tbl_isi_atm_c
    ) T6
    on T6.pjpur = TX.pjpur 

    left join 
    (
    -- Total Sisa Kas ATM
    select bank, pjpur as pjpur, SUM(nominal) as nominal_sisa_kas from tbl_sisa_kas_atm_c  
    where sts_isi = 1
    group by bank, pjpur 
    ) T7
    on T7.pjpur = TX.pjpur

    left join 
    (
    -- Total TRX Pindah Vault -- SELECT * FROM tbl_kas_keluar_atm
    select bank, pjpur as pjpur, SUM(nominal) as nominal_kas_keluar from tbl_kas_keluar_atm  
    where sts_kas = 2
    group by bank, pjpur 
    ) T8
    on T8.pjpur = TX.pjpur

    left join 
    (
    -- Total Kas Keluar -- SELECT * FROM tbl_pindah_vault_atm
    select bank,  depo, SUM(nominal) as nominal_pindah_vault from tbl_pindah_vault_atm 
    where UserSvr != ''  
    group by bank, depo 
    ) T9
    on T9.depo = TX.pjpur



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
            ,'PJPUR' : row[1]
            ,'VAULT_UNSORTED' : str(row[2])
            ,'VAULT_SORTED' : str(row[3])
            ,'VAULT_SISA_KAS' : str(row[4])
            ,'NOMINAL_SELISIH_LEBIH' : str(row[5])
            ,'TRX_SELISIH_LEBIH' : str(row[6])
            ,'NOMINAL_SELISIH_KURANG' : str(row[7])
            ,'TRX_SELISIH_KURANG' : str(row[8])
            ,'NOMINAL_PENGISIAN' : str(row[9])
            ,'NOMINAL_SISA_KAS' : str(row[10])
            ,'NOMINAL_KAS_KELUAR' : str(row[11])
            ,'NOMINAL_PINDAH_VAULT' : str(row[12])
            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   








 
#============================================================================
# 13. /api/v1/setting/user
#============================================================================
@api_general_routes.route('/api/v1/master_vault', methods=["GET"])
def master_vault():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    query = """Select * FROM tbl_vault_id 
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
            'dept1_id' : row[0]
            ,'vault_id' : row[1]
            ,'definisi' : row[2]
            

            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
    
    
    



#============================================================================
# 13. /api/v1/master_vault_insert
#============================================================================
@api_general_routes.route('/api/v1/master_vault_insert', methods=["POST"])
def master_vault_insert():

    #print(request.form.get());
    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    dept1_id = ''
    vault_id = ''
    definisi = ''

    if request.form.get('dept1_id') is not None:
        dept1_id       = request.form.get('dept1_id')
    
    if request.form.get(vault_id) is not None:
        vault_id        = request.form.get('vault_id')
    
    if request.form.get('definisi') is not None:
        definisi       = request.form.get('definisi')
    
    
    query = """insert into tbl_vault_id values(
         '"""+dept1_id+"""'
        , '"""+vault_id+"""'
        , '"""+definisi+"""'
    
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
    res = {'status':stat}
    item_json = json.dumps(res)
    
    return (item_json)

#============================================================================
# 14. /api/v1/user_update
#============================================================================
@api_general_routes.route('/api/v1/master_vault_update', methods=["POST"])
def master_vault_update():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    dept1_id          = request.args.get('dept1_id')
    vault_id       = request.form.get('vault_id')
    definisi            = request.form.get('definisi')

    query = """update tbl_vault_id set 
        dept1_id = '"""+dept1_id+"""'
        ,vault_id = '"""+vault_id+"""'
        ,definisi = '"""+definisi+"""'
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
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 15. /api/v1/user_delete
#============================================================================
@api_general_routes.route('/api/v1/master_vault_delete', methods=["POST"])
def master_vault_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    vault_id        = request.form.get('vault_id')

    query = """delete from tbl_vault_id where vault_id = '"""+vault_id+"""'"""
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
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
    
    
    
    
    
    
#============================================================================
# 16. /api/v1/cabang
#============================================================================
@api_general_routes.route('/api/v1/cabang', methods=["GET"])
def master_list_cabang():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    vault_id        = request.form.get('vault_id')

    query = """delete from tbl_vault_id where vault_id = '"""+vault_id+"""'"""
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
    res = {'status':stat}
    item_json = json.dumps(res)

    return (item_json)
    

#============================================================================
# 16. /api/v1/nasabah
#============================================================================
@api_general_routes.route('/api/v1/nasabah', methods=["GET"])
def master_list_nasabah():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    query = """
                SELECT 
                corporate_id
                , corporate_name
                , group_id
                , group_name
                , cashp_id
                , sts_corporate
                , sub_corporate_name
                , contact_name
                , telepon
                , alamat1
                , alamat2
                , alamat3
                , email
                , layanan
                FROM tbl_cif_corp 

            where 1=1 """
    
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
               'corporate_name': row['corporate_name'],
                'group_id': row['group_id'],
                'group_name': row['group_name'],
                'cashp_id': row['cashp_id'],
                'sts_corporate': row['sts_corporate'],
                'sub_corporate_name': row['sub_corporate_name'],
                'contact_name': row['contact_name'],
                'telepon': row['telepon'],
                'alamat1': row['alamat1'],
                'alamat2': row['alamat2'],
                'alamat3': row['alamat3'],
                'email': row['email'],
                'layanan': row['layanan'],

            

            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   
 
    

#============================================================================
# 16. /api/v1/bank
#============================================================================
@api_general_routes.route('/api/v1/bank', methods=["GET"])
def master_list_bank():

    var = ''
    print(request.args.get('pjpur'))
    
    if request.args.get('pjpur') is not None:
        var = var + " AND pjpur='"+request.args.get('pjpur')+"'"
        
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    query = """Select 
             kocab_Pooling
            ,Nama_Cabang_Pooling
            ,Kode_Cabang
            ,Nama_Cabang
            ,Depot_Id
            ,PJPUR
            ,Cut_off_time
            ,kd_rcc
            ,kd_depo
            ,nama_depo
                FROM tbl_cabang_pooling   
            where 1=1 """
    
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
                'kocab_pooling': row['kocab_Pooling'],
                'nama_cabang_poling': row['Nama_Cabang_Pooling'],
                'kode_cabang': row['Kode_Cabang'],
                'nama_cabang': row['Nama_Cabang'],
                'depot_Id': row['Depot_Id'],
                'pjpur': row['PJPUR'],
                'cut_off_time': row['Cut_off_time'],
                'kd_rcc': row['kd_rcc'],
                'kd_depo': row['kd_depo'],
                'nama_depo': row['nama_depo'],
            

            } for row in myresult]
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)   