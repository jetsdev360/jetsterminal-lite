from flask import Flask, request, jsonify
#from db_config import db_config
#from utils import get_user_info
from flask_swagger_ui import get_swaggerui_blueprint
from flask_jwt_extended import JWTManager, jwt_required, create_access_token, get_jwt_identity,verify_jwt_in_request
from datetime import timedelta  # <-- tambahkan ini

from routes.api_general_routes import api_general_routes
from routes.auth_2fa_routes import auth_2fa_routes
from routes.api_alokasi_routes import api_alokasi_routes
from routes.api_sortasi_routes import api_sortasi_routes
from routes.api_kaset_routes import api_kaset_routes
from routes.api_pengisian_routes import api_pengisian_routes
from routes.api_sisa_routes import api_sisa_routes
from routes.api_pindah_vault_routes import api_pindah_vault_routes
from routes.api_kas_keluar_routes import api_kas_keluar_routes
#from routes.api_kas_masuk_routes import api_kas_masuk_routes

from routes.Branch.api_kas_keluar_branch_routes import api_kas_keluar_branch_routes
from routes.Branch.api_pindah_vault_branch_routes import api_pindah_vault_branch_routes
from routes.Branch.api_kas_masuk_branch_routes import api_kas_masuk_branch_routes
from routes.Branch.api_sortasi_branch_routes import api_sortasi_branch_routes
from routes.Branch.api_vault_branch_routes import api_vault_branch_routes


from routes.Retail.api_kas_keluar_retail_routes import api_kas_keluar_retail_routes
from routes.Retail.api_pindah_vault_retail_routes import api_pindah_vault_retail_routes
from routes.Retail.api_kas_masuk_retail_routes import api_kas_masuk_retail_routes
from routes.Retail.api_sortasi_retail_routes import api_sortasi_retail_routes

from routes.api_openapi_routes import api_openapi_routes


from routes.api_report_routes import api_report_routes


#NETZ
#MANAGEMENT
from routes.JetsNet.api_order_management_delivery import api_order_management_delivery
from routes.JetsNet.api_order_management_pickup import api_order_management_pickup
from routes.JetsNet.api_order_management_tw import api_order_management_warkat

from routes.JetsNet.api_order_cif_corporate import api_cif_corp
from routes.JetsNet.api_cash_delivery import api_cash_delivery
from routes.JetsNet.api_cash_pickup import api_pickup_delivery
from routes.JetsNet.api_titipan_warkat import api_titipan_warkat
from routes.JetsNet.api_kas_keluar_cpc import api_kas_keluar_cpc
from routes.JetsNet.api_kas_keluar_cd import api_kas_keluar_cd


#manifest
from routes.JetsNet.api_manifest_order import api_manifest_order
from routes.JetsNet.api_manifest_pegawai import api_pegawai
from routes.JetsNet.api_manifest_kendaraan import api_manifest_kendaraan
from routes.JetsNet.api_manifest_order_cd import api_manifest_order_cd
from routes.JetsNet.api_manifest_order_cpu import api_manifest_order_cpu
from routes.JetsNet.api_manifest_order_tw import api_manifest_order_tw
#MASTER

from routes.JetsNet.api_master_atm import api_master_atm
from routes.JetsNet.api_master_bank import api_master_bank
from routes.JetsNet.api_master_mesin import api_master_mesin
from routes.JetsNet.api_master_pjpur import api_master_pjpur
from routes.JetsNet.api_master_order_atm import api_master_order_atm
from routes.JetsNet.api_sisa_kas_atm import api_sisa_kas_atm
from routes.JetsNet.api_master_order_atm_admin_online import api_master_order_atm_admin_online
from routes.JetsNet.api_master_order_crm import api_master_order_crm
from routes.JetsNet.api_master_mesin_crm import api_master_mesin_crm
#CABANG
from routes.JetsNet.api_cabang_pooling import api_cabang_pooling
#MAPPING ATM
from routes.JetsNet.api_mapping_atm import api_mapping_atm
#MAPPING PJPUR
from routes.JetsNet.api_mapping_pjpur import api_mapping_pjpur
#OTORISASI
from routes.JetsNet.api_otorisasi import api_otorisasi
#DASHBOARD
#from routes.Dashboard.api_vault_dashboard import api_vault_dashboard
#from routes.Dashboard.api_vault_branch_dashboard import api_vault_branch_dashboard

##VAULT
from routes.JetsVault.api_vault_pegawai import api_vault_pegawai
from routes.JetsVault.api_br_kas_keluar_pool import api_br_kas_keluar_pool
from routes.JetsVault.api_mnf_kend import api_manifest_kendaraan_vault
from routes.JetsVault.api_mnf_peg import api_manifes_pegawai_vault
from routes.JetsVault.api_mnf_order_kk import api_manifest_order_vault
from routes.JetsVault.api_head_to_teller import api_head_to_teller
from routes.JetsVault.api_tarik_uang_tunai import api_tarik_uang_tunai

#V4
from routes.JetsNet.api_alokasi_jetsnet import api_alokasi_jetsnet
from routes.JetsNet.api_mnf_alokasi import api_mnf_alokasi
from routes.JetsNet.api_manifest_order_kkcb import api_manifest_order_kkcb
from routes.JetsNet.api_manifest_order_kkpjpur import api_manifest_order_kkpjpur
from routes.JetsNet.api_manifest_order_crm import api_manifest_order_crm
from routes.JetsNet.api_manifest_order_atm import api_manifest_order_atm
from routes.JetsNet.api_order_atm import api_order_atm
from routes.JetsNet.api_history_status import api_history

#ENDOFNETZ

##BAL
from routes.JetsBalance.api_update_khasanah_unsorted import api_update_unsorted


#from routes.api_aut_pindah_vault_routes import api_aut_pindah_vault_routes
#from routes.api_jets_db_routes import api_jets_db_routes
#DASHBOARD
from routes.Dashboard.api_vault_dashboard import api_vault_dashboard
from routes.Dashboard.api_vault_branch_dashboard import api_vault_branch_dashboard

from dotenv import load_dotenv
import os

load_dotenv()

app = Flask(__name__)

SWAGGER_URL = '/api/docs'  # URL for exposing Swagger UI (without trailing '/')
API_URL = '/api/v1/pjpur'  # Our API url (can of course be a local resource)

swaggerui_blueprint = get_swaggerui_blueprint(
    SWAGGER_URL,  # Swagger UI static files will be mapped to '{SWAGGER_URL}/dist/'
    API_URL,
    config={  # Swagger UI config overrides
        'app_name': "Test application"
    },
    # oauth_config={  # OAuth config. See https://github.com/swagger-api/swagger-ui#oauth2-configuration .
    #    'clientId': "your-client-id",
    #    'clientSecret': "your-client-secret-if-required",
    #    'realm': "your-realms",
    #    'appName': "your-app-name",
    #    'scopeSeparator': " ",
    #    'additionalQueryStringParams': {'test': "hello"}
    # }
)


app.secret_key = os.getenv('SECRET_KEY')
app.config['JWT_ACCESS_TOKEN_EXPIRES'] = timedelta(minutes=720)

app.register_blueprint(swaggerui_blueprint)


app.register_blueprint(api_general_routes)
app.register_blueprint(auth_2fa_routes)
app.register_blueprint(api_alokasi_routes)
app.register_blueprint(api_sortasi_routes)
app.register_blueprint(api_kaset_routes)
app.register_blueprint(api_pengisian_routes)
app.register_blueprint(api_sisa_routes)
app.register_blueprint(api_pindah_vault_routes)
app.register_blueprint(api_kas_keluar_routes)
#app.register_blueprint(api_kas_masuk_routes)

app.register_blueprint(api_openapi_routes)


app.register_blueprint(api_kas_keluar_branch_routes)
app.register_blueprint(api_pindah_vault_branch_routes)
app.register_blueprint(api_kas_masuk_branch_routes)
app.register_blueprint(api_sortasi_branch_routes)
app.register_blueprint(api_vault_branch_routes)

app.register_blueprint(api_kas_keluar_retail_routes)
app.register_blueprint(api_pindah_vault_retail_routes)
app.register_blueprint(api_kas_masuk_retail_routes)
app.register_blueprint(api_sortasi_retail_routes)

#Report
app.register_blueprint(api_report_routes)

#Netz
#app.register_blueprint(api_order_management_pickup)
#app.register_blueprint(api_cif_corp)
#app.register_blueprint(api_cash_delivery)
#app.register_blueprint(api_pickup_delivery)
#app.register_blueprint(api_titipan_warkat)
#app.register_blueprint(api_manifest_kendaraan)
#app.register_blueprint(api_manifest_order)
#app.register_blueprint(api_pegawai)
#app.register_blueprint(api_order_management_delivery)
#app.register_blueprint(api_order_management_warkat)








#Netz
app.register_blueprint(api_order_management_pickup)
app.register_blueprint(api_cif_corp)
app.register_blueprint(api_cash_delivery)
app.register_blueprint(api_pickup_delivery)
app.register_blueprint(api_titipan_warkat)
#MANIFEST
app.register_blueprint(api_pegawai)
app.register_blueprint(api_manifest_kendaraan)
app.register_blueprint(api_manifest_order_cd)
app.register_blueprint(api_manifest_order_cpu)
app.register_blueprint(api_manifest_order_tw)
app.register_blueprint(api_manifest_order)
#MANAGEMENT
app.register_blueprint(api_order_management_delivery)
app.register_blueprint(api_order_management_warkat)
app.register_blueprint(api_kas_keluar_cd)
app.register_blueprint(api_kas_keluar_cpc)
#MASTER
app.register_blueprint(api_master_atm)
app.register_blueprint(api_master_bank)
app.register_blueprint(api_master_mesin)
app.register_blueprint(api_master_pjpur)
app.register_blueprint(api_master_order_atm)
app.register_blueprint(api_sisa_kas_atm)
app.register_blueprint(api_master_order_atm_admin_online)
app.register_blueprint(api_master_order_crm)
app.register_blueprint(api_master_mesin_crm)

app.register_blueprint(api_order_atm)
#CABANG
app.register_blueprint(api_cabang_pooling)
#MAPPING ATM
app.register_blueprint(api_mapping_atm)
#MAPPING PJPUR
app.register_blueprint(api_mapping_pjpur)
#OTORISASI
app.register_blueprint(api_otorisasi)

#DASHboard
#app.register_blueprint(api_vault_dashboard)
#app.register_blueprint(api_vault_branch_dashboard)
#JetsVault
app.register_blueprint(api_vault_pegawai)
app.register_blueprint(api_head_to_teller)
app.register_blueprint(api_manifest_order_vault)
app.register_blueprint(api_manifes_pegawai_vault)
app.register_blueprint(api_manifest_kendaraan_vault)
app.register_blueprint(api_br_kas_keluar_pool)
app.register_blueprint(api_tarik_uang_tunai)

#V4
app.register_blueprint(api_alokasi_jetsnet)
app.register_blueprint(api_mnf_alokasi)
app.register_blueprint(api_manifest_order_kkcb)
app.register_blueprint(api_manifest_order_kkpjpur)
app.register_blueprint(api_manifest_order_atm)
app.register_blueprint(api_manifest_order_crm)
app.register_blueprint(api_history)
#BAL
app.register_blueprint(api_update_unsorted)

#app.register_blueprint(api_aut_pindah_vault_routes)
#pp.register_blueprint(api_jets_db_routes)
#DASHboard
app.register_blueprint(api_vault_dashboard)
app.register_blueprint(api_vault_branch_dashboard)


app.config['JWT_SECRET_KEY'] = os.getenv('JWT_SECRET_KEY')  # Tambahkan key untuk JWT
jwt = JWTManager(app)




# Middleware untuk validasi JWT
@app.before_request
def check_token():
    open_routes = [
        'swaggerui_blueprint',
        'api_openapi_routes',
        '/api/v3/login',
        '/api/v3/login/check-credentials',
        '/api/v3/login/request-token',
        '/api/v3/login/verify',
        '/api/v3/login/resend-activation',
        '/api/v1/user/activate-email',
        '/api/v1/audit_trail',
        '/api/v1/lastref',
        '/api/v1/cron_pengisian_expired',
        '/api/v1/cron_received_to_confirmed',
        '/api/v1/autoreceived',
        '/api/v1/autoexpired',
        '/api/v1/com/master_order_atm/scheduleResidual',
    ]
    if request.path  in open_routes:
        return 
    try:
        verify_jwt_in_request()
        #token_required()
    except Exception as e:
        return jsonify(
        {'status': 'failed'
        ,'error': 'Unauthorized access: ' + str(e)}
        
        ), 401


if __name__ == '__main__':
    port = int(os.environ.get('PORT', 8200))
    host = os.environ.get('HOST', '0.0.0.0')
    app.run(host=host, port=port, threaded=True)
