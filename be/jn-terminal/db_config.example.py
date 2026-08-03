# Copy to db_config.py and fill in environment-specific credentials.

DB_CONFIG = {
    'host': '127.0.0.1',
    'user': 'root',
    'password': 'CHANGE_ME',
    'database': 'jets_terminal_mdr',
    'port': '3306',
}

DB_CONFIG_DWH = {
    'host': '127.0.0.1',
    'user': 'dwh_user',
    'password': 'CHANGE_ME',
    'database': 'datalake',
    'port': 5432,
}

DB_CONFIG_EFTS = {
    'host': '127.0.0.1',
    'user': 'efts_user',
    'password': 'CHANGE_ME',
    'database': 'atm',
    'port': '3306',
}
