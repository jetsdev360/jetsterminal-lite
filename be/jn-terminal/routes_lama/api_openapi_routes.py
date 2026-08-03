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

api_openapi_routes = Blueprint('api_openapi_routes', __name__)

def connect_to_database():
    try:
        conn = mysql.connector.connect(**DB_CONFIG)
        print("Database connection successful")
        return conn
    except mysql.connector.Error as err:
        print(f"Error: {err}")
        return None



#============================================================================
# 1. /jalin/openapi/sorting/send/data
#============================================================================
@api_openapi_routes.route('/jalin/openapi/sorting/send/data/old', methods=["POST"])
def post_openapi_sortir_insert_old():

    if request.method == 'POST':
        var = ''
        print(request.form.get('no_refrensi')) #input
        
        print(request.form.get('official_receipt')) #input
        
        print(request.form.get('tanggal_mulai')) #input
        print(request.form.get('tanggal_selesai')) #input
        
        print(request.form.get('jam_mulai')) #input
        print(request.form.get('jam_selesai')) #input
        
        print(request.form.get('mata_uang')) #input
        print(request.form.get('details')) #input
        

        print(request.form.get('denom')) #input
        print(request.form.get('jumlah_lembar')) #input
        print(request.form.get('total_nominal_denom')) #input
        print(request.form.get('emisi')) #input
        #print(request.form.get('kualitas')) #input
        print(request.form.get('fitness_level')) #otomatis
        print(request.form.get('mode')) #otomatis
        
        print(request.form.get('nominal_dokumen')) #otomatis
        print(request.form.get('nomor_mesin')) #otomatis
        print(request.form.get('total_nominal_hitung')) #otomatis
        
        
        if request.form.get('data') is not None:
            mata_uang = request.form.get('data')    
        
        if request.form.get('no_refrensi') is not None:
            no_refrensi = request.form.get('no_refrensi')
        
        if request.form.get('official_receipt') is not None:
            no_refrensi = request.form.get('official_receipt')
            
        if request.form.get('tanggal_mulai') is not None:
            tanggal_mulai = request.form.get('tanggal_mulai')
            
        if request.form.get('tanggal_selesai') is not None:
            tanggal_selesai = request.form.get('tanggal_selesai')
            
        if request.form.get('jam_mulai') is not None:
            jam_mulai= request.form.get('jam_mulai')
            
        if request.form.get('jam_selesai') is not None:
            jam_selesai = request.form.get('jam_selesai')
            
        
        if request.form.get('mata_uang') is not None:
            mata_uang = request.form.get('mata_uang')    
        
        
        

        
        if request.form.get('denom') is not None:
            denom = request.form.get('denom')    
            
            
        if request.form.get('jumlah_lembar') is not None:
            jumlah_lembar = request.form.get('jumlah_lembar')  
            
        if request.form.get('total_nominal') is not None:
            total_nominal = request.form.get('total_nominal')  

        if request.form.get('emisi') is not None:
            emisi = request.form.get('emisi')   

        if request.form.get('kualitas') is not None:
            kualitas = request.form.get('kualitas') 
            
        if request.form.get('fitness_level') is not None:
            fitness_level= request.form.get('fitness_level')
        if request.form.get('mode') is not None:
            mode = request.form.get('mode')    
            
        if request.form.get('nominal_dokumen') is not None:
            nominal_dokumen = request.form.get('nominal_dokumen') 
        if request.form.get('nomor_mesin') is not None:
            nomor_mesin = request.form.get('nomor_mesin')    
        if request.form.get('total_nominal_hitung') is not None:
            total_nominal_hitung = request.form.get('total_nominal_hitung')    
      
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        
      
        query = """INSERT INTO tbl_hasil_sortasi_atm_temp 
                    SELECT 
                         '"""+no_refrensi+"""' AS NOMOR_OR
                        ,'"""+tanggal_selesai+"""' AS ACTN_ID 
                        ,'"""+tanggal_mulai+"""' AS DEN_AMT
                        ,'"""+jam_mulai+"""' AS REF_HASIL
                        ,'"""+jam_selesai+"""' AS CRNCY_ID
                        ,'"""+mata_uang+"""' AS DENOM_ID
                        ,'"""+denom+"""' AS TYPE_DEN 
                        ,'"""+jumlah_lembar+"""' AS PCS
                        ,'"""+total_nominal+"""' AS AMOUNT
                        ,'"""+emisi+"""' AS EMISI
                        ,'"""+kualitas+"""' AS KUALITAS
                        ,'"""+fitness_level+"""' AS TANGGAL
                        ,'"""+mode+"""' AS JAM
                        ,'"""+nominal_dokumen+"""' AS USERID
                        ,'"""+nomor_mesin+"""' AS PROSES
                        ,'"""+total_nominal_hitung+"""' AS UNS_AMT
                        """
        #print(request.form)
        #print(query)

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
             'no_refrensi' : row[0]
            } for row in myresult]
        
    # Konversi list menjadi JSON
    res = {'status':stat, 'data':item_data}
    item_json = json.dumps(res)

    return (item_json)
    



#============================================================================
# 1. /jalin/openapi/healthcheck
#============================================================================
@api_openapi_routes.route('/jalin/openapi/healthcheck', methods=["GET"])
def post_openapi_healthcheck():

    # Konversi list menjadi JSON
    res = {'status':'OK'}
    item_json = json.dumps(res)

    return (item_json)
    
#============================================================================
# 1. /jalin/openapi/healthcheck
#============================================================================
@api_openapi_routes.route('/jalin/openapi/auth/token', methods=["GET"])
def post_openapi_auth_token():

    res = 400
    msg = "error"
    
    accessToken = '''eyJraWQiOiJzc29zIiwiYWxnIjoiUlM1MTIifQ.eyJzdWIiOiJiOTU3YWE0NC04ZWZmLTQ0NjYtOWEyMy0x
                    NDg5MzgyOWExZj AiLCJhdWQiOiJqd3QtYXVkIiwiY2xpZW50SWQiOiI5YjZkYjRmMy1iMzYyLTQ5YzEtOTZhZC1jNjMyNTQxNj
                    I5ZTIiLCJpc3MiOiJqd3QtaXNzdWVyIiwicGFydG5lcklkIjoiVUFUQ09SUEFZIiwiZXhwIjoxNTk1MTY3MTQ5LCJpYXQiOjE1ODkxNjcxNDl9.Zzac
                    wbT08Ax7fMQDRwtaFxDz2dpn3cwz58tMI3QonysPXpr0bHRT6W8ZtI_Q0oTjm17A7NsHqwyadbpGPIq38Lw9h5G7kNGmpVzWKAYZZPQlTwuC7zxHdXYwBQXIs7qYD_
                    wIiPQvYIqPwt6p390oBpUiZk7IsVQ_8ucmXbuBaa9-7uWuvdRL72AQr2cFn89Jjaz6fsQy92dapLAQo9iU7k3wgRk3bxQPQjIbbC-osg-OBzQ1Tyx-NuPaqg5Z0y4ccrVfR2Nv9-
                    jt4wEYFdy4EFgLdj7XKmx8MexfGdtrt9Vn4mi5scCiNOGzEoSKqb27SwdAtdL-caOH7czCPwg'''
    tokenType = 'Bearer'
    expiresIn = '9000'
    res = 200
    
    # Konversi list menjadi JSON
    res = {'responseCode' : res , 'responseMessage' : msg , 'accessToken':accessToken, 'tokenType' : tokenType, 'expiresIn' : expiresIn }
    item_json = json.dumps(res)

    return (item_json)
    
    

#============================================================================
# 1. /jalin/openapi/sorting/send/data
#============================================================================
@api_openapi_routes.route('/jalin/openapi/sorting/send/data', methods=["POST"])
def post_openapi_sortir_insert():

    res = 400
    msg = "error"
    
    data = request.get_json(force=True)
    
    no_refrensi = data['no_refrensi']
    official_receipt = data['official_receipt']
    tanggal_mulai = data['tanggal_mulai']
    tanggal_selesai = data['tanggal_selesai']
    jam_mulai= data['jam_mulai']
    jam_selesai = data['jam_selesai']
    mata_uang = data['mata_uang']

    nominal_dokumen = data['nominal_dokumen']
    nomor_mesin = data['nomor_mesin']  
    total_nominal_hitung = data['total_nominal_hitung']  
    
    for a in data['details']:
        if a['denom'] is not None :
            denom = a['denom']
            
        if a['jumlah_lembar'] is not None :
            jumlah_lembar = a['jumlah_lembar']
            
        if a['total_nominal_denom'] is not None:
            total_nominal_denom = a['total_nominal_denom'] 
            
        if a['emisi'] is not None:
            emisi = a['emisi']
            
        if a['fitness_level'] is not None:
            fitness_level= a['fitness_level']
            
        if a['mode'] is not None:
            mode = a['mode']
            
        #tanggal_mulai_temp = datetime.strptime(tanggal_mulai, '%d/%m/%Y')
        # Ubah objek datetime menjadi string dalam format "yyyy-mm-dd"
        #tm = tanggal_mulai_temp.strftime('%Y-%m-%d')
        
        #tanggal_selesai_temp = datetime.strptime(tanggal_selesai, '%d/%m/%Y')
        # Ubah objek datetime menjadi string dalam format "yyyy-mm-dd"
        #ts = tanggal_selesai_temp.strftime('%Y-%m-%d')
        
       # print(tm)
        
        mydb = connect_to_database()
        mycursor = mydb.cursor()
        query = """INSERT INTO tbl_hasil_sortasi_atm_temp 
                    SELECT 
                         '"""+str(no_refrensi)+"""' AS NO_REFRENSI
                        ,'"""+official_receipt+"""' AS NOMOR_OR
                        ,'"""+tanggal_mulai+"""' AS tanggal_mulai
                        ,'"""+tanggal_selesai+"""' AS tanggal_selesai 
                        ,'"""+jam_mulai+"""' AS jam_mulai
                        ,'"""+jam_selesai+"""' AS jam_selesai
                        ,'"""+mata_uang+"""' AS mata_uang
                        ,'"""+str(denom)+"""' AS denom 
                        ,'"""+str(jumlah_lembar)+"""' AS jumlah_lembar
                        ,'"""+str(total_nominal_denom)+"""' AS total_nominal
                        ,'"""+str(emisi)+"""' AS emisi
                        ,'"""+str(fitness_level)+"""' AS kualitas
                        ,'"""+str(fitness_level)+"""' AS fitness_level
                        ,'"""+mode+"""' AS mode
                        ,'"""+str(nominal_dokumen)+"""' AS nominal_dokumen
                        ,'"""+str(nomor_mesin)+"""' AS nomor_mesin 
                        ,'"""+str(total_nominal_hitung)+"""' AS UNS_AMT
                        """
        print(query)
        mycursor.execute(query)
        mydb.commit()
        
        res = 200;
        msg = "success"
        
        
    

    #data_json = json.loads(data)
    #print(len(data['details']))
    
   

    # Konversi list menjadi JSON
    res = {'responseCode':res, 'responseMessage':msg, 'data':data}
    item_json = json.dumps(res)

    return (item_json)