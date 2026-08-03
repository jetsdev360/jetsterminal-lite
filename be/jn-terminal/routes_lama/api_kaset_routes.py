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

api_kaset_routes = Blueprint('api_kaset_routes', __name__)




def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None


#============================================================================
# 1. /api/v1/atm/pemeliharaan_kaset
#============================================================================
@api_kaset_routes.route('/api/v1/atm/pemeliharaan_kaset', methods=["GET"])
def pemeliharaan_kaset():
    print('pemeliharaan kaset')
    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    pjpur = request.args.get('pjpur')
    
    var = ""
    
    if request.args.get('hq') is not None :
        #hq             = request.form.get('hq')
        var = var + " AND left(pjpur,3)='" + request.args.get('hq')+ "'"
    
    if request.args.get('pjpur') is not None :
        #pjpur             = request.form.get('pjpur')
         var = var + " AND pjpur='" + request.args.get('pjpur')+ "'"

    if request.args.get('depo') is not None :
        #depo             = request.form.get('depo')
        var = var + " AND pjpur  LIKE '%" + request.args.get('depo') + "%'"
    
    if request.args.get('sts_cassette') is not None:
        #sts_cassette             = request.form.get('sts_cassette')
        var = var + " AND sts_cassette='" + request.args.get('sts_cassette') + "'"
    
    if request.args.get('sts_isi') is not None:
        #sts_isi             = request.form.get('sts_isi')
        var = var + " AND sts_isi=" + request.args.get('sts_isi')
          
        
    #if pjpur is None:
    #    query = """select * from tbl_cassette_atm  WHERE 1=1 """ + var
    #else :
    #    query = """select * from tbl_cassette_atm where PJPUR = '"""+pjpur+"""' WHERE Sts_Cassette != 'Delete' """
    
    query = """select * from tbl_cassette_atm  WHERE 1=1 """ + var
    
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
              'tanggal'             : str(row[0]),
              'bank'                : row[1],
              'kode_cassette'       : row[2],
              'sts_cassette'        : row[3],
              'user'                : row[4],
              'pjpur'               : row[5],
              'type_cassette'       : row[6],
              'max_lbr_cassette'    : row[7],
              'no_ref'              : row[8],
              'sts_isi'             : row[9]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {'status':stat, 'data' : item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    

#============================================================================
# 1. /api/v1/atm/pemeliharaan_kaset
#============================================================================
@api_kaset_routes.route('/api/v1/atm/penerimaan_kaset', methods=["GET"])
def penerimaan_kaset():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    pjpur = request.args.get('pjpur')

    query = """select * from tbl_cassette_atm where (sts_terima = 0 or sts_terima is null) and pjpur = '"""+pjpur+"""' """
    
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
              'tanggal'             : str(row[0]),
              'bank'                : row[1],
              'kode_cassette'       : row[2],
              'sts_cassette'        : row[3],
              'user'                : row[4],
              'pjpur'               : row[5],
              'type_cassette'       : row[6],
              'max_lbr_cassette'    : row[7],
              'no_ref'              : row[8],
              'sts_isi'             : row[9]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {'status':stat, 'data' : item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    

#============================================================================
# 2. /api/v1/atm/pemeliharaan_kaset_detail
#============================================================================
@api_kaset_routes.route('/api/v1/atm/pemeliharaan_kaset_detail', methods=["GET"])
def pemeliharaan_kaset_detail():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    kode_cassette = request.args.get('kode_cassette')

    query = """select * from tbl_cassette_atm where Kode_Cassette = '"""+kode_cassette+"""'"""
    
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'
        item_data = [
            {            
              'tanggal'             : str(row[0]),
              'bank'                : row[1],
              'kode_cassette'       : row[2],
              'sts_cassette'        : row[3],
              'user'                : row[4],
              'pjpur'               : row[5],
              'type_cassette'       : row[6],
              'max_lbr_cassette'    : row[7],
              'no_ref'              : row[8],
              'sts_isi'             : row[9]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {'status':stat, 'data' : item_data}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 3. /api/v1/atm/pemeliharaan_kaset_insert
#============================================================================
@api_kaset_routes.route('/api/v1/atm/pemeliharaan_kaset_insert', methods=["POST"])
def pemeliharaan_kaset_insert():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()
    post_tanggal = ''
    kode_cassette = ''
    sts_cassette = ''
    user = ''
    pjpur = ''
    type_cassette  = ''
    max_lbr_cassette = ''
    no_ref = ''
    sts_isi = ''
    bank = ''
    
    if request.form.get('tanggal') is not None:
        post_tanggal             = request.form.get('tanggal')
    if request.form.get('bank') is not None:
        bank                = request.form.get('bank')
    if request.form.get('kode_cassette') is not None:
        kode_cassette       = request.form.get('kode_cassette')
    if request.form.get('sts_cassette') is not None:
        sts_cassette        = request.form.get('sts_cassette')
    if request.form.get('user') is not None:
        user                = request.form.get('user')
    if request.form.get('pjpur') is not None:
        pjpur               = request.form.get('pjpur')
    if request.form.get('type_cassette') is not None:
        type_cassette       = request.form.get('type_cassette')
    if request.form.get('max_lbr_cassette') is not None:
        max_lbr_cassette    = request.form.get('max_lbr_cassette')
    if request.form.get('no_ref') is not None:
        no_ref              = request.form.get('no_ref')
    if request.form.get('sts_isi') is not None:
        sts_isi             = request.form.get('sts_isi')


    query = """insert into tbl_cassette_atm values (
        '"""+post_tanggal+"""'
        ,'"""+bank+"""'
        ,'"""+kode_cassette+"""'
        ,'"""+sts_cassette+"""'
        ,'"""+user+"""'
        ,'"""+pjpur+"""'
        ,'"""+type_cassette+"""'
        ,"""+max_lbr_cassette+"""
        ,'"""+no_ref+"""'
        ,'"""+sts_isi+"""'
        ,'0'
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
        item_data = [
            {            
              'tanggal'             : str(row[0]),
              'bank'                : row[1],
              'kode_cassette'       : row[2],
              'sts_cassette'        : row[3],
              'user'                : row[4],
              'pjpur'               : row[5],
              'type_cassette'       : row[6],
              'max_lbr_cassette'    : row[7],
              'no_ref'              : row[8],
              'sts_isi'             : row[9]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {'status':stat, 'data' : item_data}
    item_json = json.dumps(res)

    return (item_json)

#============================================================================
# 4. /api/v1/atm/pemeliharaan_kaset_update_status
#============================================================================
@api_kaset_routes.route('/api/v1/atm/pemeliharaan_kaset_update_status', methods=["POST"])
def pemeliharaan_kaset_update_status():
    
    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    kode_cassette   = request.args.get('kode_cassette')
    sts_isi         = request.form.get('sts_isi')

    query = """update tbl_cassette_atm set
        Sts_Isi = """+sts_isi+"""
        where Kode_Cassette = '"""+kode_cassette+"""'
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
# 4. /api/v1/atm/pemeliharaan_kaset_update_status
#============================================================================
@api_kaset_routes.route('/api/v1/atm/penerimaan_kaset_update_terima', methods=["POST"])
def penerimaan_kaset_update_terima():
    
    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    if request.form.get('kode_cassette') is not None:
        kode_cassette = request.form.get('kode_cassette')

    query = """update tbl_cassette_atm set
        sts_terima = 2
        where Kode_Cassette = '"""+kode_cassette+"""'
        """
    print (query)
    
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
# 4. /api/v1/atm/pemeliharaan_kaset_update_status
#============================================================================
@api_kaset_routes.route('/api/v1/atm/penerimaan_kaset_update_delete', methods=["POST"])
def penerimaan_kaset_update_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    if request.form.get('kode_cassette') is not None:
        kode_cassette = request.form.get('kode_cassette')

    query = """update tbl_cassette_atm set
        Sts_Cassette = 'Delete'
        where Kode_Cassette = '"""+kode_cassette+"""'
        """
    print (query)
    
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
# 5. /api/v1/atm/pemeliharaan_kaset_update
#============================================================================
@api_kaset_routes.route('/api/v1/atm/pemeliharaan_kaset_update', methods=["POST"])
def pemeliharaan_kaset_update():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    kode_cassette       = request.form.get('kode_cassette')
    tanggal             = request.form.get('tanggal')
    bank                = request.form.get('bank')
    sts_cassette        = request.form.get('sts_cassette')
    user                = request.form.get('user')
    pjpur               = request.form.get('pjpur')
    type_cassette       = request.form.get('type_cassette')
    max_lbr_cassette    = request.form.get('max_lbr_cassette')
    no_ref              = request.form.get('no_ref')
    sts_isi             = request.form.get('sts_isi')

    query = """update tbl_cassette_atm set
        Tanggal = '"""+tanggal+"""'
        ,Bank = '"""+bank+"""'
        ,Sts_Cassette = '"""+sts_cassette+"""'
        ,User = '"""+user+"""'
        ,PJPUR = '"""+pjpur+"""'
        ,Type_Cassette = '"""+type_cassette+"""'
        ,Max_Lbr_Cassette = '"""+max_lbr_cassette+"""'
        ,No_Ref = '"""+no_ref+"""'
        ,Sts_Isi = '"""+sts_isi+"""'
        where Kode_Cassette = '"""+kode_cassette+"""'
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
# 6. /api/v1/atm/pemeliharaan_kaset_delete
#============================================================================
@api_kaset_routes.route('/api/v1/atm/pemeliharaan_kaset_delete', methods=["POST"])
def pemeliharaan_kaset_delete():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    kode_cassette = request.args.get('kode_cassette')

    query = """delete from tbl_cassette_atm where Kode_Cassette = '"""+kode_cassette+"""'"""
    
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
# 2. /api/v1/atm/pemeliharaan_kaset_detail
#============================================================================
@api_kaset_routes.route('/api/v1/atm/pemeliharaan_kaset_ok', methods=["GET"])
def pemeliharaan_kaset_ok():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    pjpur = request.args.get('pjpur')

    mydb.commit();
    query = """select * from tbl_cassette_atm where PJPUR = '"""+pjpur+"""' and Sts_Cassette = 'OK' and Sts_Isi = '1' """
    
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'
        item_data = [
            {            
              'tanggal'             : str(row[0]),
              'bank'                : row[1],
              'kode_cassette'       : row[2],
              'sts_cassette'        : row[3],
              'user'                : row[4],
              'pjpur'               : row[5],
              'type_cassette'       : row[6],
              'max_lbr_cassette'    : row[7],
              'no_ref'              : row[8],
              'sts_isi'             : row[9]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {'status':stat, 'data' : item_data}
    item_json = json.dumps(res)

    return (item_json)
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    
    

#============================================================================
# 1. /api/v1/atm/pemeliharaan_kaset
#============================================================================
@api_kaset_routes.route('/api/v1/atm/pemeliharaan_kaset_crm', methods=["GET"])
def pemeliharaan_kaset_crm():
    print('pemeliharaan kaset')
    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    pjpur = request.args.get('pjpur')
    
    var = ""
    
    if request.args.get('hq') is not None :
        #hq             = request.form.get('hq')
        var = var + " AND left(pjpur,3)='" + request.args.get('hq')+ "'"
    
    if request.args.get('pjpur') is not None :
        #pjpur             = request.form.get('pjpur')
         var = var + " AND pjpur='" + request.args.get('pjpur')+ "'"

    if request.args.get('depo') is not None :
        #depo             = request.form.get('depo')
        var = var + " AND pjpur  LIKE '%" + request.args.get('depo') + "%'"
    
    if request.args.get('sts_cassette') is not None:
        #sts_cassette             = request.form.get('sts_cassette')
        var = var + " AND sts_cassette='" + request.args.get('sts_cassette') + "'"
    
    if request.args.get('sts_isi') is not None:
        #sts_isi             = request.form.get('sts_isi')
        var = var + " AND sts_isi=" + request.args.get('sts_isi')
          
        
    #if pjpur is None:
    #    query = """select * from tbl_cassette_atm  WHERE 1=1 """ + var
    #else :
    #    query = """select * from tbl_cassette_atm where PJPUR = '"""+pjpur+"""' WHERE Sts_Cassette != 'Delete' """
    
    query = """select * from tbl_cassette_crm  WHERE 1=1 """ + var
    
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
              'tanggal'             : str(row[0]),
              'bank'                : row[1],
              'kode_cassette'       : row[2],
              'sts_cassette'        : row[3],
              'user'                : row[4],
              'pjpur'               : row[5],
              'type_cassette'       : row[6],
              'max_lbr_cassette'    : row[7],
              'no_ref'              : row[8],
              'sts_isi'             : row[9]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {'status':stat, 'data' : item_data}
    item_json = json.dumps(res)

    return (item_json)
    



#============================================================================
# 2. /api/v1/atm/pemeliharaan_kaset_detail
#============================================================================
@api_kaset_routes.route('/api/v1/atm/pemeliharaan_kaset_ok_crm', methods=["GET"])
def pemeliharaan_kaset_ok_crm():

    mydb = connect_to_database()
    mycursor    = mydb.cursor()

    pjpur = request.args.get('pjpur')

    mydb.commit();
    query = """select * from tbl_cassette_crm where PJPUR = '"""+pjpur+"""' and Sts_Cassette = 'OK' and Sts_Isi = '1' """
    
    mycursor.execute(query)
    myresult = mycursor.fetchall()
    
    rc = mycursor.rowcount
    mydb.close()
    if rc == 0 :
        stat = 'failed'
    else :
        stat = 'success'
        item_data = [
            {            
              'tanggal'             : str(row[0]),
              'bank'                : row[1],
              'kode_cassette'       : row[2],
              'sts_cassette'        : row[3],
              'user'                : row[4],
              'pjpur'               : row[5],
              'type_cassette'       : row[6],
              'max_lbr_cassette'    : row[7],
              'no_ref'              : row[8],
              'sts_isi'             : row[9]
            } for row in myresult]

    # Konversi list menjadi JSON
    res = {'status':stat, 'data' : item_data}
    item_json = json.dumps(res)

    return (item_json)
    