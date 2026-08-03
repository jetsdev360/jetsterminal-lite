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


from flask_jwt_extended import JWTManager, jwt_required, create_access_token, get_jwt_identity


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
# 13. /api/v1/master_vault_insert
#============================================================================
@api_general_routes.route('/api/v1/admin_online_insert', methods=["POST"])
def admin_online_insert():

    #print(request.form.get());
    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    
    if request.form.get('ref_order') is not None:
        dept1_id = request.form.get('ref_order')
        
    atm_id = 'ATM001'
    date = '2025-07-11'
    date_from = '2025-07-01'
    date_to = '2025-07-10'
    date_done = '2025-07-11'
    amount = 150000000  # bisa juga string: '150000000'
    type = '1'  # atau sesuai jenis transaksi: 'initial', 'emergency', dst.
    
    params = """<ORD_DATE>21012025</ORD_DATE>
                <ORD_TIME>00:00</ORD_TIME>
                <USERNAME1>TAGBDG_MMDR</USERNAME1>
                <USERNAME2></USERNAME2>
                <CASHP_ID>T0804730</CASHP_ID>
                <CASHP_TYP>ATM</CASHP_TYP>
                <P_NAME>BDG ED UNUPI 01</P_NAME>
                <REFERENC>4268701160021T0804730</REFERENC>
                <OWNER_ID></OWNER_ID>
                <DEPT1_ID>TAGBDG_MDR</DEPT1_ID>
                <DUE_DATE>21012025</DUE_DATE>
                <DUE_TIME>23:59</DUE_TIME>
                <DENOM_ID>50000</DENOM_ID>
                <ACT_AMT>400000000</ACT_AMT>
                <ACTN_ID>2</ACTN_ID>
                <SCHED_ID>2</SCHED_ID>
                <STATUS>Approved2</STATUS>
                <BALANCE_ID></BALANCE_ID>
                <CUSTOM01>008</CUSTOM01>
                <CUSTOM02>9913520250120420028</CUSTOM02>
                <CUSTOM03></CUSTOM03>
                <CUSTOM04></CUSTOM04>
                <CUSTOM05></CUSTOM05>
                <CUSTOM06></CUSTOM06>
                <CUSTOM07></CUSTOM07>
                <CUSTOM08></CUSTOM08>
                <CUSTOM09></CUSTOM09>
                <CUSTOM10></CUSTOM10>
                <OVERRWF>0</OVERRWF>"""
    
    query = """
INSERT INTO atm_replenishment (
    atm_id, date, date_from, date_to, date_done, amount, type, params
) VALUES (
    '""" + atm_id + """',
    '""" + date + """',
    '""" + date_from + """',
    '""" + date_to + """',
    '""" + date_done + """',
    '""" + amount + """',
    '""" + type + """',
    '""" + params + """'
)
"""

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
# 8. /api/v1/report/pooling/cabang/manifest_transaksi_detail
# Laporan Order Transaksi Kas Keluar Cabang Pooling ke Cabang
#============================================================================
@api_general_routes.route('/api/v1/notif/count', methods=["GET"])
def notif_count():
    
    table_query   = ''

    if request.args.get('q') is not None:
        table_query = request.args.get('q')
 

    #query = """ SELECT COUNT(*) FROM '"""+target_table+"""'
    #WHERE Status_Order = ''"""+status+"""'' AND (Kode_Rcc = '"""+kode_rcc+"""' OR Kode_Depo = '"""+kode_depo+"""' OR Depot_ID = '"""+depot_id+"""')"""
    
    query = """ """ + table_query + """ """
    
    # WHERE tanggal user dkk
 
    
    
    
    #print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
           'total' : str(row[0])
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)





#============================================================================
# 1.1 API_LOGIN
#============================================================================
@api_general_routes.route('/api/v2/login', methods=["POST"])
def api_v2_login():

    
    get_user_id = request.form.get('user_id')
    get_password = request.form.get('password')
    query = """ SELECT *
from login WHERE userid = '"""+str(get_user_id)+"""' and xpassword = '"""+str(get_password)+"""' """
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query)
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    
    mydb.close()
    if rc == 0 :
        stat = 'failed'
        item_data = []
    else : 
        stat = 'success'
        token = create_access_token(identity=get_user_id)
        # print (token)
        for item in myresult:
            item['access_token'] = token
            
    
            
    res = {'status':stat, 'data':myresult}
    item_json = json.dumps(res, default=str)
        

    #print ("id_task : " + str(id_task) )

    
    return (item_json)
#============================================================================
# 1. API_LOGIN
#============================================================================
@api_general_routes.route('/api/v1/login', methods=["POST"])
def api_login():

    get_user_id = request.form.get('user_id')
    get_password = request.form.get('password')
    query = """select 
userid
, nama
, xpassword
, edt
, inputx
, inps
, edps
, tbl
, approved
, atm
, branch
, commercial
, tgl_buka
, tgl_aktif
, aktif_ps
, status_ps
, access
, posisi
, depot_comm
, nama_dpt_comm
, depot_atm
, nama_dpt_atm
, rcc
, nama_rcc
, kd_depo
, nama_depo
, depo
, kd_rcc
, kd_cashpoint
, kd_corporate
, kd_group
, aut
, kode_bank
, nama_bank
, limmit
, id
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
            , 'id' : row[32]
            } for row in myresult]
        
        # Konversi list menjadi JSON
        
    
    
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)
        

    #print ("id_task : " + str(id_task) )

    
    return (item_json)

#============================================================================
# 1.1 API_LOGIN V3
#============================================================================
import uuid
@api_general_routes.route('/api/v3/login', methods=["POST"])
def api_v3_login():
    get_user_id = request.form.get('user_id')
    get_password = request.form.get('password')
    query = """ 
        SELECT * 
        FROM login 
        WHERE userid = %s AND xpassword = %s
    """
    
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, (get_user_id, get_password))
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()

    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        token = create_access_token(identity=get_user_id)
        session_token = str(uuid.uuid4())  # Unique session token
        current_datetime = datetime.now().strftime('%Y-%m-%d %H:%M:%S')  # Current date and time

        # Update the login table with the new session token and current date/time
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        update_query = """
            UPDATE login
            SET session_token = %s, last_session = %s
            WHERE userid = %s
        """
        mycursor.execute(update_query, (session_token, current_datetime, get_user_id))
        print(mycursor._executed)
        mydb.commit()
        mydb.close()

        # Add session token and access token to the result
        for item in myresult:
            item['access_token'] = token
            item['session_token'] = session_token
    
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)

    return item_json

#============================================================================
# 1.1 API_LOGOUT
#============================================================================
import uuid
@api_general_routes.route('/api/v3/logout', methods=["POST"])
def api_v3_logout():
    get_user_id = request.form.get('user_id')
    get_password = request.form.get('password')
    query = """ 
        SELECT * 
        FROM login 
        WHERE userid = %s AND xpassword = %s
    """
    
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    mycursor.execute(query, (get_user_id, get_password))
    print(mycursor._executed)
    myresult = mycursor.fetchall()

    rc = mycursor.rowcount
    mydb.close()

    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        token = create_access_token(identity=get_user_id)
        session_token = None  # Unique session token
        current_datetime = None  # Current date and time

        # Update the login table with the new session token and current date/time
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        update_query = """
            UPDATE login
            SET session_token = %s, last_session = %s
            WHERE userid = %s
        """
        mycursor.execute(update_query, (session_token, current_datetime, get_user_id))
        print(mycursor._executed)
        mydb.commit()
        mydb.close()

        # Add session token and access token to the result
        for item in myresult:
            item['access_token'] = token
            item['session_token'] = session_token
    
    res = {'status': stat, 'data': myresult}
    item_json = json.dumps(res, default=str)

    return item_json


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
    if request.args.get('kode_bank'):
        var = var + " AND kode_bank ='"+request.args.get('kode_bank')+"'"

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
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
    else : 
        stat = 'success'
         # Ambil hasil query dan konversi ke list of dictionaries
        
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':myresult}
    item_json = json.dumps(res, default=str)

    return (item_json) 


    
    

#============================================================================
# 13. /api/v2/user_insert
#============================================================================
@api_general_routes.route('/api/v2/user_insert', methods=["POST"])
def user_insert_v2():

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
    kd_group = None
    kd_cashpoint = None
    kd_corporate = None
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
    if request.form.get('kd_group') is not None:
        kd_group          = request.form.get('kd_group')
    if request.form.get('kd_corporate') is not None:
        kd_corporate          = request.form.get('kd_corporate')
    if request.form.get('kd_cashpoint') is not None:
        kd_cashpoint          = request.form.get('kd_cashpoint')
    if request.form.get('aut') is not None:
        aut             = request.form.get('aut')
    if request.form.get('kode_bank') is not None:
        kode_bank       = request.form.get('kode_bank')
    if request.form.get('nama_bank') is not None:
        nama_bank       = request.form.get('nama_bank')
    param = {
        'userid' : userid
        ,'xpassword' : xpassword
        ,'nama' : nama
        ,'edt' : edt
        ,'inputx' : inputx
        ,'inps' : inps
        ,'edps' : edps
        ,'tbl' : tbl
        ,'approved' : approved
        ,'atm' : atm
        ,'branch' : branch
        ,'commercial' : commercial
        ,'tgl_buka' : tgl_buka
        ,'tgl_aktif' : tgl_aktif
        ,'aktif_ps' : aktif_ps
        ,'status_ps' : status_ps
        ,'access' : access
        ,'posisi' : posisi
        ,'depot_comm' : depot_comm
        ,'nama_dpt_comm' : nama_dpt_comm
        ,'depot_atm' : depot_atm
        ,'nama_dpt_atm' : nama_dpt_atm
        ,'rcc' : rcc
        ,'nama_rcc' : nama_rcc
        ,'kd_depo' : kd_depo
        ,'nama_depo' : nama_depo
        ,'depo' : depo
        ,'kd_rcc' : kd_rcc
        ,'kd_group' : kd_group
        ,'kd_corporate' : kd_corporate
        ,'kd_cashpoint' : kd_cashpoint
        ,'aut' : aut
        ,'kode_bank' : kode_bank
        ,'nama_bank' : nama_bank
        ,'limit' : limit
    }
    query = """insert into login ( 
        userid,
        xpassword,
        nama,
        edt,
        inputx,
        inps,
        edps,
        tbl,
        approved,
        atm,
        branch,
        commercial,
        tgl_buka,
        tgl_aktif,
        aktif_ps,
        status_ps,
        access,
        posisi,
        depot_comm,
        nama_dpt_comm,
        depot_atm,
        nama_dpt_atm,
        rcc,
        nama_rcc,
        kd_depo,
        nama_depo,
        depo,
        kd_rcc,
        kd_group,
        kd_corporate,
        kd_cashpoint,
        aut,
        kode_bank,
        nama_bank,
        limmit 
        ) values(
        %(userid)s
        ,%(xpassword)s
        ,%(nama)s
        ,%(edt)s
        ,%(inputx)s
        ,%(inps)s
        ,%(edps)s
        ,%(tbl)s
        ,%(approved)s
        ,%(atm)s
        ,%(branch)s
        ,%(commercial)s
        ,%(tgl_buka)s
        ,%(tgl_aktif)s
        ,%(aktif_ps)s
        ,%(status_ps)s
        ,%(access)s
        ,%(posisi)s
        ,%(depot_comm)s
        ,%(nama_dpt_comm)s
        ,%(depot_atm)s
        ,%(nama_dpt_atm)s
        ,%(rcc)s
        ,%(nama_rcc)s
        ,%(kd_depo)s
        ,%(nama_depo)s
        ,%(depo)s
        ,%(kd_rcc)s
        ,%(kd_group)s
        ,%(kd_corporate)s
        ,%(kd_cashpoint)s
        ,%(aut)s
        ,%(kode_bank)s
        ,%(nama_bank)s
        ,%(limit)s
    )"""

    print(query)
    
    mycursor.execute(query, param)
    print(mycursor._executed)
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
    
   
    
    query = """insert into login ( 
        userid,
        xpassword,
        nama,
        edt,
        inputx,
        inps,
        edps,
        tbl,
        approved,
        atm,
        branch,
        commercial,
        tgl_buka,
        tgl_aktif,
        aktif_ps,
        status_ps,
        access,
        posisi,
        depot_comm,
        nama_dpt_comm,
        depot_atm,
        nama_dpt_atm,
        rcc,
        nama_rcc,
        kd_depo,
        nama_depo,
        depo,
        kd_rcc,
        aut,
        kode_bank,
        nama_bank,
        limmit 
        ) values(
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
        xpassword = '"""+xpassword+"""'
        ,nama = '"""+nama+"""'
        ,edt = '"""+edt+"""'
        ,inputx = '"""+inputx+"""'
        ,inps = '"""+inps+"""'
        ,edps = '"""+edps+"""'
        ,tbl = '"""+tbl+"""'
        ,approved = '"""+approved+"""'
        ,atm = '"""+atm+"""'
        ,branch = '"""+branch+"""'
        ,commercial = '"""+commercial+"""'
        ,tgl_buka = '"""+tgl_buka+"""'
        ,tgl_aktif = '"""+tgl_aktif+"""'
        ,aktif_ps = '"""+aktif_ps+"""'
        ,status_ps = '"""+status_ps+"""'
        ,access = '"""+access+"""'
        ,posisi = '"""+posisi+"""'
        ,depot_comm = '"""+depot_comm+"""'
        ,nama_dpt_comm = '"""+nama_dpt_comm+"""'
        ,depot_atm = '"""+depot_atm+"""'
        ,nama_dpt_atm = '"""+nama_dpt_atm+"""'
        ,rcc = '"""+rcc+"""'
        ,nama_rcc = '"""+nama_rcc+"""'
        ,kd_depo = '"""+kd_depo+"""'
        ,nama_depo = '"""+nama_depo+"""'
        ,depo = '"""+depo+"""'
        ,kd_rcc = '"""+kd_rcc+"""'
        ,aut = '"""+aut+"""'
        ,kode_bank = '"""+kode_bank+"""'
        ,nama_bank = '"""+nama_bank+"""'
        where userid = '"""+userid+"""'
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
@api_general_routes.route("/api/v1/user_delete", methods=["POST"])
def user_delete():
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    userid = ""
    if request.form.get('userid') is not None:
        userid = request.form.get('userid')

    params = {
        '_userid': userid
    }
    query = """
        delete from login where userid = %(_userid)s
    """
   
    mycursor.execute(query, params)
    mydb.commit()
    #print(mycursor._executed)
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)
    
#============================================================================
# 2. /api/v1/user_detail
#============================================================================
@api_general_routes.route('/api/v1/user_detail', methods=["GET"])
def userDetail():
    
    userid   = ""

    if request.args.get('userid') is not None:
        userid = request.args.get('userid')
    

    queryWhere = " AND us.userid = '"+userid+"'"

    query = """
        SELECT 
        us.userid,
        us.xpassword,
        us.nama,
        us.edt,
        us.inputx,
        us.inps,
        us.edps,
        us.tbl,
        us.approved,
        us.atm,
        us.branch,
        us.commercial,
        us.tgl_buka,
        us.tgl_aktif,
        us.aktif_ps,
        us.status_ps,
        us.access,
        us.posisi,
        us.depot_comm,
        us.nama_dpt_comm,
        us.depot_atm,
        us.nama_dpt_atm,
        us.rcc,
        us.nama_rcc,
        us.kd_depo,
        us.nama_depo,
        us.depo,
        us.kd_rcc,
        us.aut,
        us.kode_bank,
        us.nama_bank,
        us.limmit 
        

        FROM 
            login us
        
        WHERE
			1=1
            """+queryWhere+""" 
        """
            # WHERE tanggal user dkk
    

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mycursor.execute(query)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
            'userid' : str(row[0])
            ,'xpassword' : str(row[1])
            ,'nama' : str(row[2])
            ,'edt' : str(row[3])
            ,'inputx' : str(row[4])
            ,'inps' : str(row[5])
            ,'edps' : str(row[6])
            ,'tbl' : str(row[7])
            ,'approved' : str(row[8])
            ,'atm' : str(row[9])
            ,'branch' : str(row[10])
            ,'commercial' : str(row[11])
            ,'tgl_buka' : str(row[12])
            ,'tgl_aktif' : str(row[13])
            ,'aktif_ps' : str(row[14])
            ,'status_ps' : str(row[15])
            ,'access' : str(row[16])
            ,'posisi' : str(row[17])
            ,'depot_comm' : str(row[18])
            ,'nama_dpt_comm' : str(row[19])
            ,'depot_atm' : str(row[20])
            ,'nama_dpt_atm' : str(row[21])
            ,'rcc' : str(row[22])
            ,'nama_rcc' : str(row[23])
            ,'kd_depo' : str(row[24])
            ,'nama_depo' : str(row[25])
            ,'depo' : str(row[26])
            ,'kd_rcc' : str(row[27])
            ,'aut' : str(row[28])
            ,'kode_bank' : str(row[29])
            ,'nama_bank' : str(row[20])
            ,'limmit' : str(row[31])
            
            
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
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
# 13. /api/v1/rekomendasi
#============================================================================
@api_general_routes.route('/api/v1/rekomendasi', methods=["GET"])
def get_rekomendasi():

    var = ''
    cashp_id = ''
    due_date = ''
    

    if request.args.get('cashp_id') is not None:
        cashp_id = request.args.get('cashp_id')
    
    if request.args.get('due_date') is not None:
        due_date = request.args.get('due_date')
      

    mydb = connect_to_database()
    mycursor = mydb.cursor()
    
    
    query = """SELECT cashp_id, due_date, rec_date, total_amount  FROM joc_recomtot 
            WHERE cashp_id  = '"""+cashp_id+"""' AND due_date  = '"""+due_date+"""' """
    
    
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
            'CASHP_ID' : row[0]
            ,'DUE_DATE' : row[1]
            ,'REC_DATE' : row[2]
            ,'TOTAL_AMOUNT' : row[3]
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
# 13. /api/v1/vault_sorted
#============================================================================
@api_general_routes.route('/api/v1/check_reject_crm', methods=["GET"])
def get_check_reject_crm():

    var = ''
    print(request.args.get('referenc_master'))

    if request.args.get('referenc_master') is not None:
        var = var + " AND referenc_master='"+request.args.get('referenc_master')+"'"
    

    mydb = connect_to_database()
    mycursor = mydb.cursor()
     
    query = """ select Kode_Cassette 
            from tbl_isi_crm tska  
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
# 13. /api/v1/setting/dashboard
#============================================================================
@api_general_routes.route('/api/v1/dashboard2', methods=["GET"])
def get_dashboard2():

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
    
        
    SELECT 
    	TX.bank
    	, TX.pjpur
    	, T1.total as retail_vault
    	, T2.total as retail_selisih
    	, T3.total as retail_kas_keluar
    	, T4.total as retail_kas_masuk
    	
    	, T5.total as branch_vault
    	, T6.total as branch_selisih
    	, T7.total as branch_kas_keluar
    	, T8.total as branch_kas_masuk
   FROM
    (select 'BNI' as bank,'SSI_JKT2_BNI' as pjpur) TX
   LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_retail_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_retail_trx) x 
	   GROUP by bank, pjpur
   ) T1 
   ON TX.bank = T1.bank and TX.pjpur = T1.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T2 
    ON TX.bank = T2.bank and TX.pjpur = T2.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_retail GROUP BY bank , pjpur 

   ) T3
    ON TX.bank = T3.bank and TX.pjpur = T3.pjpur
   
    LEFT JOIN 
   (
   	 SELECT bank, pjpur, SUM(amount) as total FROM tbl_saldo_khasanah_unsorted_retail_trx GROUP BY bank , pjpur 

   ) T4
    ON TX.bank = T4.bank and TX.pjpur = T4.pjpur
   
    
    
    
   
    
     LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_branch_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_branch_trx) x 
	   GROUP by bank, pjpur
   ) T5
   ON TX.bank = T5.bank and TX.pjpur = T5.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T6
    ON TX.bank = T6.bank and TX.pjpur = T6.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_branch GROUP BY bank , pjpur 

   ) T7
    ON TX.bank = T7.bank and TX.pjpur = T7.pjpur
   
    LEFT JOIN 
   (
   	 SELECT Cust_ID as bank, FS_DEPOT_ID as pjpur, SUM(TOTAL_AMOUNT) as total FROM tbl_grp_aut_branch_c GROUP BY Cust_ID  , FS_DEPOT_ID  
    
   ) T8
    ON TX.bank = T8.bank and TX.pjpur = T8.pjpur
   
   

     """
    
    elif var_posisi == 'BANK' : 
        query = """
    
        
    SELECT 
    	TX.bank
    	, TX.pjpur
    	, T1.total as retail_vault
    	, T2.total as retail_selisih
    	, T3.total as retail_kas_keluar
    	, T4.total as retail_kas_masuk
    	
    	, T5.total as branch_vault
    	, T6.total as branch_selisih
    	, T7.total as branch_kas_keluar
    	, T8.total as branch_kas_masuk
   FROM
    (select '"""+var_kode_bank+"""' as bank,'"""+var_pjpur+"""' as pjpur) TX
   LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_retail_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_retail_trx) x 
	   GROUP by bank, pjpur
   ) T1 
   ON TX.bank = T1.bank and TX.pjpur = T1.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T2 
    ON TX.bank = T2.bank and TX.pjpur = T2.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_retail GROUP BY bank , pjpur 

   ) T3
    ON TX.bank = T3.bank and TX.pjpur = T3.pjpur
   
    LEFT JOIN 
   (
   	 SELECT bank, pjpur, SUM(amount) as total FROM tbl_saldo_khasanah_unsorted_retail_trx GROUP BY bank , pjpur 

   ) T4
    ON TX.bank = T4.bank and TX.pjpur = T4.pjpur
   
    
    
    
   
    
     LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_branch_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_branch_trx) x 
	   GROUP by bank, pjpur
   ) T5
   ON TX.bank = T5.bank and TX.pjpur = T5.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T6
    ON TX.bank = T6.bank and TX.pjpur = T6.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_branch GROUP BY bank , pjpur 

   ) T7
    ON TX.bank = T7.bank and TX.pjpur = T7.pjpur
   
    LEFT JOIN 
   (
   	 SELECT bank, pjpur, SUM(amount) as total FROM tbl_saldo_khasanah_unsorted_branch_trx GROUP BY bank , pjpur 

   ) T8
    ON TX.bank = T8.bank and TX.pjpur = T8.pjpur
   
   
     """
    
    elif var_posisi == 'PJPUR' : 
        query = """

        
    SELECT 
    	TX.bank
    	, TX.pjpur
    	, T1.total as retail_vault
    	, T2.total as retail_selisih
    	, T3.total as retail_kas_keluar
    	, T4.total as retail_kas_masuk
    	
    	, T5.total as branch_vault
    	, T6.total as branch_selisih
    	, T7.total as branch_kas_keluar
    	, T8.total as branch_kas_masuk
   FROM
    (select '"""+var_kode_bank+"""' as bank,'"""+var_pjpur+"""' as pjpur) TX
   LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_retail_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_retail_trx) x 
	   GROUP by bank, pjpur
   ) T1 
   ON TX.bank = T1.bank and TX.pjpur = T1.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T2 
    ON TX.bank = T2.bank and TX.pjpur = T2.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_retail GROUP BY bank , pjpur 

   ) T3
    ON TX.bank = T3.bank and TX.pjpur = T3.pjpur
   
    LEFT JOIN 
   (
   	 SELECT bank, pjpur, SUM(amount) as total FROM tbl_saldo_khasanah_unsorted_retail_trx GROUP BY bank , pjpur 

   ) T4
    ON TX.bank = T4.bank and TX.pjpur = T4.pjpur
   
    
    
    
   
    
     LEFT JOIN 
   (
	   SELECT bank, pjpur, SUM(total) as total FROM
	   (SELECT  bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_unsorted_branch_trx
	   UNION 
	   SELECT bank, pjpur, AMOUNT as total  FROM tbl_saldo_khasanah_sorted_branch_trx) x 
	   GROUP by bank, pjpur
   ) T5
   ON TX.bank = T5.bank and TX.pjpur = T5.pjpur
   
   LEFT JOIN 
   (
   	SELECT Cust_id as bank, dept1_id as pjpur, SUM(amount) as total FROM tbl_hasil_selisih_atm GROUP BY Cust_ID , dept1_id 
   
   ) T6
    ON TX.bank = T6.bank and TX.pjpur = T6.pjpur

    LEFT JOIN 
   (
   	SELECT bank, pjpur, SUM(nominal) as total FROM tbl_kas_keluar_branch GROUP BY bank , pjpur 

   ) T7
    ON TX.bank = T7.bank and TX.pjpur = T7.pjpur
   
    LEFT JOIN 
   (
   	 SELECT Cust_ID as bank, FS_DEPOT_ID as pjpur, SUM(TOTAL_AMOUNT) as total FROM tbl_grp_aut_branch_c GROUP BY Cust_ID  , FS_DEPOT_ID  
    
   ) T8
    ON TX.bank = T8.bank and TX.pjpur = T8.pjpur
   
   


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
            ,'RETAIL_VAULT' : str(row[2])
            ,'RETAIL_SELISIH' : str(row[3])
            ,'RETAIL_KAS_KELUAR' : str(row[4])
            ,'RETAIL_KAS_MASUK' : str(row[5])
            ,'BRANCH_VAULT' : str(row[6])
            ,'BRANCH_SELISIH' : str(row[7])
            ,'BRANCH_KAS_KELUAR' : str(row[8])
            ,'BRANCH_KAS_MASUK' : str(row[9])
       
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

#============================================================================
# 13. /api/v1/audit_trail
#============================================================================
# @api_general_routes.route('/api/v1/audit_trail', methods=["POST"])
# def auditTrail():
#     user_id = ""
#     activities = ""
#     apps = ""
#     module = ""
    
#     if request.form.get('user_id') is not None:
#         user_id = request.form.get('user_id')
#     if request.form.get('activities') is not None:
#         activities = request.form.get('activities')
#     if request.form.get('apps') is not None:
#         apps = request.form.get('apps')
#     if request.form.get('module') is not None:
#         module = request.form.get('module')

#     params = {
#         '_user_id':	user_id,
#         '_activities':	activities,
#         '_apps':	apps,
#         '_module':	module,
#     }
#     query = """insert into audit_trail (
#         user_id,
#         activities,
#         apps,
#         module
#         )
#         values (
#         '"""+user_id+"""',
#         '"""+activities+"""',
#         '"""+apps+"""',
#         '"""+module+"""'
#             )"""  
#     mydb = connect_to_database()
#     mycursor = mydb.cursor(dictionary=True)

#     print(query)
#     print(params)
    
#     mycursor.execute(query, params)
#     rc = mycursor.rowcount
#     mydb.commit()
     
#     if rc == 0:
#         stat = 'failed'
#     else:
#         stat = 'success'
#     mydb.close()
#     res = {'status': stat}
#     item_json = json.dumps(res)
#     return (item_json)

#============================================================================
# 13. /api/v1/audit_trail
#============================================================================
@api_general_routes.route('/api/v1/audit_trail', methods=["POST"])
def auditTrail():
    user_id = ""
    activities = ""
    apps = ""
    module = ""
    
    if request.form.get('user_id') is not None:
        user_id = request.form.get('user_id')
    if request.form.get('activities') is not None:
        activities = request.form.get('activities')
    if request.form.get('apps') is not None:
        apps = request.form.get('apps')
    if request.form.get('module') is not None:
        module = request.form.get('module')

    params = {
        '_user_id':	user_id,
        '_activities':	activities,
        '_apps':	apps,
        '_module':	module,
    }
    query = """insert into audit_trail (
        user_id,
        activities,
        apps,
        module
        )
        values (
        %(_user_id)s,
        %(_activities)s,
        %(_apps)s,
        %(_module)s
            )"""
    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query, params)
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
    else:
        stat = 'success'
    res = {'status': stat}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 13. /api/v1/denom
#============================================================================
@api_general_routes.route('/api/v1/denom', methods=["GET"])
def getDenom():

    # print(request.args.get('fs_depot_id'))
    
    query = """
    SELECT * FROM tbl_denom where emisi is not null 
    """

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'denom': row['Denom'],
                'tahun': row['Tahun'],
                'currency': row['Currency'],
                'kode_denom': row['Kode_denom'],
                'type': row['Type'],
                'emisi': row['Emisi'],
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 13. /api/v1/lastref
#============================================================================
@api_general_routes.route('/api/v1/lastref', methods=["POST"])
def getLastRef():
    table = ""
    field = ""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')

    params ={
        "_table": table,
        "_field": field
    }
    query = """
        SELECT  max({}) as lastref FROM  {}
    """.format(field, table)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)

    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)
    
#============================================================================
# 13. /api/v1/lastref_order_atm
#============================================================================
@api_general_routes.route('/api/v1/lastref_order_atm', methods=["POST"])
def getLastRefOrderAtm():
    table = ""
    field = ""
    dep = ""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('dep') is not None:
        dep = request.form.get('dep')    

    params ={
        "_table": table,
        "_field": field,
        "_dep": dep
    }
    query = """
        SELECT  max({}) as lastref FROM {} WHERE depot_id = '{}'
    """.format(field, table, dep)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)

    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)
    
#============================================================================
# 166. /api/v1/lastref_order_crm
#============================================================================
@api_general_routes.route('/api/v1/lastref_order_crm', methods=["POST"])
def getLastRefOrderCrm():
    table = ""
    field = ""
    dep = ""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('dep') is not None:
        dep = request.form.get('dep')    

    params ={
        "_table": table,
        "_field": field,
        "_dep": dep
    }
    query = """
        SELECT  max({}) as lastref FROM {} WHERE depot_id = '{}'
    """.format(field, table, dep)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)

    mycursor.execute(query, params)
    print(mycursor._executed)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 14. /api/v1/changestatus
#============================================================================
@api_general_routes.route('/api/v1/change_status', methods=["POST"])
def updateStatusAll():
    table = ""
    field = ""
    status = ""
    status_order = ""
    field_content=""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('status') is not None:
        status = request.form.get('status')
    if request.form.get('field_content') is not None:
        field_content = request.form.get('field_content')
    if request.form.get('status_order') is not None:
        status_order = request.form.get('status_order')
    query = """
        update  {} set Status = '{}', Status_Order = '{}' where {} =  '{}'
    """.format(table, status, status_order, field, field_content)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(mycursor._executed)
    mydb.commit()
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 14. /api/v1/changestatus pengisian atm
#============================================================================
@api_general_routes.route('/api/v1/change_status_atm', methods=["POST"])
def updateStatusAllatm():
    table = ""
    field = ""
    sts_terima = ""

    field_content=""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('sts_terima') is not None:
        sts_terima = request.form.get('sts_terima')
    if request.form.get('field_content') is not None:
        field_content = request.form.get('field_content')
    query = """
        update  {} set Sts_Terima = '{}' where {} =  '{}'
    """.format(table, sts_terima, field, field_content)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(mycursor._executed)
    mydb.commit()
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)
    
#============================================================================
# 14. /api/v1/changestatus pengisian atm
#============================================================================
@api_general_routes.route('/api/v1/change_status_atm_terima', methods=["POST"])
def updateStatusAllatmterima():
    table = ""
    field = ""
    status = ""
    status_order = ""
    status_isi = ""
    field_content=""
    
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('status') is not None:
        status = request.form.get('status')
    if request.form.get('status_order') is not None:
        status_order = request.form.get('status_order')  
    if request.form.get('status_isi') is not None:
        status_isi = request.form.get('status_isi')         
    if request.form.get('field_content') is not None:
        field_content = request.form.get('field_content')
    query = """
        update  {} set Status = '{}', status_Order = '{}', status_isi = '{}' where {} =  '{}'
    """.format(table, status, status_order, status_isi, field, field_content)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(query)
    print(mycursor._executed)
    mydb.commit()
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)


#============================================================================
# 14. /api/v1/changestatus kas Keluar
#============================================================================
@api_general_routes.route('/api/v1/change_status_kaskeluar', methods=["POST"])
def updateStatusKasKeluar():
    table = ""
    field = ""
    sts_kas = ""

    field_content=""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('field') is not None:
        field = request.form.get('field')
    if request.form.get('sts_kas') is not None:
        sts_kas = request.form.get('sts_kas')
    if request.form.get('field_content') is not None:
        field_content = request.form.get('field_content')
    query = """
        update  {} set Sts_Kas = '{}' where {} =  '{}'
    """.format(table, sts_kas, field, field_content)

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(mycursor._executed)
    mydb.commit()
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 15 /api/v1/changestatusbal
#============================================================================
@api_general_routes.route('/api/v1/change_status_bal', methods=["POST"])
def updateStatusAllBal():
    table = ""
    where = ""
    set = ""
    if request.form.get('table') is not None:
        table = request.form.get('table')
    if request.form.get('where') is not None:
        where = request.form.get('where')
    if request.form.get('set') is not None:
        set = request.form.get('set')
        
    query = """
        update  {} set {} where {}
    """.format(table, set, where )

    mydb = connect_to_database()
    mycursor = mydb.cursor(dictionary=True)
    
    mycursor.execute(query)
    print(mycursor._executed)
    mydb.commit()
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0:
        stat = 'failed'
        item_data = []
    else:
        stat = 'success'
        item_data = [
            {
                'lastref': row['lastref']
            } for row in myresult]
    res = {'status': stat, 'data':item_data}
    item_json = json.dumps(res)
    return (item_json)




# Dropdown filter report
#============================================================================
# 1. /api/v1/get_servicer
#============================================================================
@api_general_routes.route('/api/v1/get_servicer', methods=["GET"])
def notif_get_servicer():
    
    table_query   = ''

    var_f_servicer = ''
    
    if request.args.get('f_servicer') not in (None , '','-'):
        var_f_servicer = "AND servicer = '" +  request.args.get('f_servicer') + "'"

    query = """SELECT distinct servicer  FROM tbl_master_pjpur_pusat WHERE 1=1 """ + var_f_servicer

    print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
           'id' : str(row[0]),
           'val' : str(row[0]) 
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)



#============================================================================
# 2. /api/v1/get_rcc
#============================================================================
@api_general_routes.route('/api/v1/get_rcc', methods=["GET"])
def notif_get_rcc():
    
    table_query   = ''

    var_f_rcc = ''
    
    if request.args.get('f_rcc') not in (None , '','-'):
        var_f_rcc = "AND B.KODE_RCC = '" +  request.args.get('f_rcc') + "'"

    query = """SELECT distinct kode_cabang, nama_cabang FROM tbl_master_bank A 
    LEFT JOIN tbl_mapping_pjpur B 
    ON B.KODE_RCC = A.kode_cabang WHERE 1=1 """ + var_f_rcc

    print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
           'id' : str(row[0]),
           'val' : str(row[1]) 
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)

#============================================================================
# 3. /api/v1/get_depot
#============================================================================
@api_general_routes.route('/api/v1/get_depot', methods=["GET"])
def notif_get_depot():
    
    table_query   = ''

    var_f_depot= ''
    
    if request.args.get('f_depot') not in (None , '','-'):
        var_f_depot = "AND DEPOT_ID = '" +  request.args.get('f_depot') + "'"

    query = """SELECT depot_id , pjpur FROM tbl_master_pjpur WHERE 1=1 """ + var_f_depot

    print(query)
    mydb = connect_to_database()
    mycursor = mydb.cursor()
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    rc = mycursor.rowcount
    mydb.close()

    stat = 'success'
    if rc == 0 :
        item_data = []
    else :
         # Ambil hasil query dan konversi ke list of dictionaries
        item_data = [{
           'id' : str(row[0]),
           'val' : str(row[0]) 
            } for row in myresult]

    # Konversi list menjadi JSON
    # res = {'status':stat}
    res = {'status':stat, 'data':item_data}
    
    item_json = json.dumps(res)
    return (item_json)



