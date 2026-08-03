import os
import secrets
from dotenv import load_dotenv

load_dotenv()

SECRET_KEY = secrets.token_hex(16)

class Config:
    SECRET_KEY = os.getenv('SECRET_KEY')
    AZURE_OAUTH_CLIENT_ID = os.getenv('AZURE_OAUTH_CLIENT_ID')
    AZURE_OAUTH_CLIENT_SECRET = os.getenv('AZURE_OAUTH_CLIENT_SECRET')
    GOOGLE_OAUTH_CLIENT_ID = os.getenv('GOOGLE_OAUTH_CLIENT_ID')
    GOOGLE_OAUTH_CLIENT_SECRET = os.getenv('GOOGLE_OAUTH_CLIENT_SECRET')
    GOOGLE_OAUTH_DISCOVERY = os.getenv('GOOGLE_OAUTH_DISCOVERY')
    GOOGLE_DISCOVERY_URL = os.getenv('GOOGLE_DISCOVERY_URL')
    UPLOAD_FOLDER_PV = 'static/photos/PremisesVisit'
    UPLOAD_FOLDER_HH = 'static/photos/HardwareHealth'
    UPLOAD_FOLDER_MA = 'static/photos/MigrationActivity'
    UPLOAD_FOLDER_SR = 'static/photos/SurveyRebranding'
    UPLOAD_FOLDER_REKON = 'static/folder/rekon'
    UPLOAD_FOLDER_FPAC = 'static/folder/fpac'
    UPLOAD_FOLDER_STOCK = 'static/folder/sp'
    INPUT_DIRECTORY_REKON = 'static/folder/rekon/input'
    OUTPUT_FOLDER_REKON = 'static/folder/rekon/output'
    ALLOWED_EXTENSIONS_REKON = {'.xls', '.xlsx', '.zip', '.rar'}
    ALLOWED_EXTENSIONS_FOTO = {'png', 'jpg', 'jpeg'}
    ALLOWED_EXTENSIONS_FILE = {'csv', 'xlsx'}
    ALLOWED_EXTENSIONS_DOK = {'word', 'xlsx', 'xls', 'xlsm', 'pdf', 'ppt', 'pptx', 'jpeg', 'jpg', 'JPEG', 'JPG', 'png', 'PNG', 'csv'}