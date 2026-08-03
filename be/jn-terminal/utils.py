from config import Config
from dotenv import load_dotenv
import os
import datetime

load_dotenv()

def get_user_info(session):
    user_info = {}
    if 'user' in session:
        session_info = session['user']
        user_info['org'] = session_info.get('org')
        user_info['name'] = session_info.get('name')
        user_info['email'] = session_info.get('email')
        user_info['role'] = session_info.get('role')
        user_info['domain'] = user_info['email'].split('@')[-1]

    return user_info

def allowed_file(filename):
    return '.' in filename and \
           filename.rsplit('.', 1)[1].lower() in Config.ALLOWED_EXTENSIONS_FOTO

def save_file(file, item, name):
    extension = os.path.splitext(file.filename)[1]
    timestamp = datetime.now().strftime("%d%m%y%H%M%S")
    formatted_item = re.sub(r'\W+', '_', item.lower())
    filename = f"{formatted_item}_{timestamp}_{name}{extension}"
    file_path = os.path.join(Config.UPLOAD_FOLDER_HH, filename)
    file.save(file_path)
    return file_path

def save_file_sr(file, id_terminal, name):
    extension = os.path.splitext(file.filename)[1]
    timestamp = datetime.now().strftime("%d%m%y%H%M%S")
    filename = f"{id_terminal}_{file}_{timestamp}_{name}{extension}"
    file_path = os.path.join(Config.UPLOAD_FOLDER_SR, filename)
    file.save(file_path)
    return file_path
