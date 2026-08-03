def getVaultSelisihBranch(where="", GROUP = ""):
    query = """ 
    SELECT MAX(hsr.Cust_ID) AS Cust_ID, MAX(hsr.Dept1_ID) AS Dept1_ID, 
    SUM(AMOUNT) AS total_amount, 
    COUNT(hsr.Cust_ID) AS total_trx, 
    SUM(pcs) AS total_pcs 
    FROM tbl_hasil_selisih_branch hsr """+where+""" """+GROUP
    return query

def getKasKeluarBranch(where ="", GROUP = ""):
    query = """
    SELECT MAX(Bank) AS Bank, MAX(PJPUR) AS PJPUR,  SUM(Nominal) AS total_amount, COUNT(Bank) AS total_trx, 
    SUM(Lembar) AS total_lembar 
    from tbl_kas_keluar_branch_c"""+where+""" """+GROUP
    return query

def getVaultBranch(where ="", GROUP = ""):
    query = """
    SELECT MAX(bank) AS bank, MAX(pjpur) AS pjpur, SUM(amount) AS total_amount, COUNT(bank) AS total_trx, SUM(pcs) AS total_pcs FROM (SELECT * FROM tbl_saldo_khasanah_unsorted_branch_trx UNION ALL
    SELECT * FROM tbl_saldo_khasanah_sorted_branch_trx ) aw """+where+""" """+GROUP
    return query
def getVaultBranchUnsorted(where ="", GROUP = ""):
    query = """
    SELECT MAX(bank) AS bank, MAX(pjpur) AS pjpur, SUM(amount) AS total_amount, 
    COUNT(bank) AS total_trx, SUM(pcs) AS total_pcs FROM 
    tbl_saldo_khasanah_unsorted_branch_trx """+where+""" """+GROUP
    return query

def getVaultBranchSorted(where ="", GROUP = ""):
    query = """
    SELECT MAX(bank) AS bank, MAX(pjpur) AS pjpur, SUM(amount) AS total_amount, 
    COUNT(bank) AS total_trx, SUM(pcs) AS total_pcs FROM 
    tbl_saldo_khasanah_sorted_branch_trx """+where+""" """+GROUP
    return query
def getKasMasukBranch(where="", GROUP=""):
    query = """
    SELECT 
    MAX(fs_depot_id) AS depot_id #kode pjpur
    , sum(total_amount) AS total_amount #total nominal kas masuk
    , COUNT(fs_depot_id) AS total_trx
    , sum(lembar) as total_lembar 
    , max(mb.Singkatan) AS Bank
    FROM tbl_grp_aut_branch_c gc 
    JOIN tbl_cabang_pooling  cp ON gc.Kode_RCC = cp.KD_RCC AND gc.Kode_Depo = cp.Kd_Depo
    JOIN tbl_master_bank mb ON gc.Kode_RCC = mb.Kode_Cabang """+where+""" """+GROUP
    return query

def getSortasi (where="", GROUP=""):
    query = """
    SELECT MAX(Cust_ID) AS Cust_Id, MAX(DEPT1_ID) AS pjpur, 
    SUM(AMOUNT) AS total_amount, COUNT(Cust_ID) AS total_trx, 
    SUM(pcs) AS total_pcs 
    FROM tbl_hasil_sortasi_branch """+where+""" """+GROUP
    return query

def getPindahVault(where="", GROUP=""):
    query = """
    SELECT  MAX(BANK) AS Cust_Id, MAX(DEPO) AS pjpur, 
    SUM(NOMINAL) AS total_amount, COUNT(BANK) AS total_trx, 
    SUM(LEMBAR) AS total_lembar FROM tbl_hasil_pindah_vault_c
    """+where+""" 
    """+GROUP
    
    return query