def getVaultSelisih(where="", GROUP = ""):
    query = """ 
    SELECT MAX(hsr.Cust_ID) AS Cust_ID, MAX(hsr.Dept1_ID) AS Dept1_ID, 
    SUM(AMOUNT) AS total_amount, 
    COUNT(hsr.Cust_ID) AS total_trx, 
    SUM(pcs) AS total_pcs 
    FROM tbl_hasil_selisih_retail hsr """+where+""" """+GROUP
    return query

def getKasKeluarRetail(where ="", GROUP = ""):
    query = """
    SELECT MAX(Bank) AS Bank, MAX(PJPUR) AS PJPUR,  SUM(Nominal) AS total_amount, COUNT(Bank) AS total_trx, 
    SUM(Lembar) AS total_lembar 
    from tbl_kas_keluar_retail_c"""+where+""" """+GROUP
    return query

def getVaultRetail(where ="", GROUP = ""):
    query = """
    SELECT MAX(bank) AS bank, MAX(pjpur) AS pjpur, SUM(amount) AS total_amount, 
    COUNT(bank) AS total_trx, SUM(pcs) AS total_pcs FROM 
    (SELECT * FROM tbl_saldo_khasanah_unsorted_retail_trx UNION ALL
    SELECT * FROM tbl_saldo_khasanah_sorted_retail_trx ) aw """+where+""" """+GROUP
    return query
def getVaultRetailUnsorted(where ="", GROUP = ""):
    query = """
    SELECT MAX(bank) AS bank, MAX(pjpur) AS pjpur, SUM(amount) AS total_amount, 
    COUNT(bank) AS total_trx, SUM(pcs) AS total_pcs FROM 
    tbl_saldo_khasanah_unsorted_retail_trx """+where+""" """+GROUP
    return query

def getVaultRetailSorted(where ="", GROUP = ""):
    query = """
    SELECT MAX(bank) AS bank, MAX(pjpur) AS pjpur, SUM(amount) AS total_amount, 
    COUNT(bank) AS total_trx, SUM(pcs) AS total_pcs FROM 
    tbl_saldo_khasanah_sorted_retail_trx """+where+""" """+GROUP
    return query

def getKasMasuk (where="", GROUP=""):
    query = """
    SELECT
    MAX(fs_depot_id) AS depot_id #kode pjpur
    , sum(total_amount) AS total_amount #total nominal kas masuk
    , COUNT(fs_depot_id) AS total_trx
    , sum(lembar) as total_lembar
    , max(mb.Singkatan) AS Bank
    FROM tbl_grp_aut_retail_c gc
    JOIN tbl_cabang_pooling  cp ON gc.Kode_RCC = cp.KD_RCC AND gc.Kode_Depo = cp.Kd_Depo
    JOIN tbl_master_bank mb ON gc.Kode_RCC = mb.Kode_Cabang """+where+""" """+GROUP
    return query

def getSortasi (where="", GROUP=""):
    query = """
    SELECT MAX(Cust_ID) AS Cust_Id, MAX(DEPT1_ID) AS pjpur,
    SUM(AMOUNT) AS total_amount, COUNT(Cust_ID) AS total_trx,
    SUM(pcs) AS total_pcs
    FROM tbl_hasil_sortasi_retail """+where+""" """+GROUP
    return query

def getPindahVault(where="", GROUP=""):
    query = """
    SELECT  MAX(BANK) AS Cust_Id, MAX(DEPO) AS pjpur,
    SUM(NOMINAL) AS total_amount, COUNT(BANK) AS total_trx,
    SUM(LEMBAR) AS total_lembar FROM tbl_hasil_pindah_vault_c
    """+where+"""
    """+GROUP

    return query


# def getDashbordCashPickupData(where="", GROUP=""):

#     query = """
#         select * FROM 
#             (select count(*) as order_layanan FROM tbl_manifest_order where Jenis_Order= %(_Jenis_Order)s AND Sts_Manifest <> 'CLOSED' AND  Sts_confirmed='y'  ) as a,
#             (select count(*) as persetujuan_bank FROM tbl_manifest_order where Jenis_Order= %(_Jenis_Order)s AND Sts_Manifest <> 'CLOSED' AND  Jam_Confirmed IS NULL  ) as b,
#             (select count(*) as terima_order FROM tbl_manifest_order where Jenis_Order= %(_Jenis_Order)s AND Sts_Manifest <> 'CLOSED' AND  Sts_confirmed='y'  ) as c,
#             (select count(*) as manifest FROM tbl_manifest_order where Jenis_Order= %(_Jenis_Order)s AND Sts_Manifest <> 'CLOSED' AND  Sts_confirmed='y'  ) as d,
#             (select count(*) as check_out_base FROM tbl_manifest_order where Jenis_Order= %(_Jenis_Order)s AND Sts_Manifest <> 'CLOSED' AND `Sts_Check Out Base`='y' AND `Sts_Check in Client` IS NULL ) as e,
#             (select count(*) as check_in_client FROM tbl_manifest_order where Jenis_Order= %(_Jenis_Order)s AND Sts_Manifest <> 'CLOSED' AND  `Sts_Check in Client`='y' AND `Sts_Check Out Client` IS NULL ) as f,
#             (select count(*) as check_out_client FROM tbl_manifest_order where Jenis_Order= %(_Jenis_Order)s AND Sts_Manifest <> 'CLOSED' AND  `Sts_Check Out Client`='y' AND Sts_Check_in_Base IS NULL  ) as g,
#             (select count(*) as in_transit FROM tbl_manifest_order where Jenis_Order= %(_Jenis_Order)s AND Sts_Manifest <> 'CLOSED' AND  Sts_Manifest='IN TRANSIT'  ) as h,
#             (select count(*) as check_in_base FROM tbl_manifest_order where Jenis_Order= %(_Jenis_Order)s AND Sts_Manifest <> 'CLOSED' AND  Sts_Check_in_Base='y'  ) as i
#     """+where+"""
#     """+GROUP

#     return query

# def getDashbordCashPickup(where="", GROUP=""):
            
#     query = """
#         SELECT * FROM 
#             (SELECT count(distinct ref_order) AS order_layanan FROM tbl_om_cpu where (Status_Order='ORDERED') AND depot_id != '' ) as a,
#             (SELECT count(distinct ref_order) AS persetujuan_bank FROM tbl_om_cpu where (Status_Order='Approved')  AND depot_id != '' ) as b,
#             (SELECT count(distinct ref_order) AS terima_order FROM tbl_om_cpu where Status_Order='Received' AND depot_id != '' ) as c,  

#             (SELECT count(*) AS manifest FROM tbl_manifest_order_cpu where Sts_Manifest = 'OPEN' AND Ref_Order != '' ) as d,
#             (SELECT count(*) AS check_out_base FROM tbl_manifest_order_cpu where Sts_Manifest ='CHECK OUT BASE' AND Ref_Order != '') as e,
#             (SELECT count(*) AS check_in_client FROM tbl_manifest_order_cpu where Sts_Manifest = 'CHECK IN CLIENT' AND Ref_Order != '') as f,
#             (SELECT count(*) AS check_out_client FROM tbl_manifest_order_cpu where Sts_Manifest = 'CHECK OUT CLIENT' AND Ref_Order != '') as g,
#             (SELECT count(*) AS in_transit FROM tbl_manifest_order_cpu where Sts_Manifest='IN TRANSIT' AND Ref_Order != '' ) as h,
#             (SELECT count(*) AS check_in_base FROM tbl_manifest_order_cpu where Sts_Manifest ='CLOSED' AND Ref_Order != '' ) as i,
#             (SELECT count(*) AS check_in_bank FROM tbl_manifest_order_cpu where Sts_Manifest ='CHECK IN BANK' AND Ref_Order != '' ) as j,
#             (SELECT count(*) AS on_the_way FROM tbl_manifest_order_cpu where Sts_Manifest ='ON THE WAY' AND Ref_Order != '' ) as k,
#             (SELECT count(*) AS check_out_bank FROM tbl_manifest_order_cpu where Sts_Manifest ='CHECK OUT BANK' AND Ref_Order != '' ) as l

#     """+where+"""
#     """+GROUP

#     return query

# def getDashbordCashDelivery(where="", GROUP=""):
    
#     query = """
#         SELECT * FROM 
#             (SELECT count(distinct ref_order) AS order_layanan FROM tbl_om_cd  where (Status_Order='ORDERED') AND depot_id != '' ) as a,
#             (SELECT count(distinct ref_order) AS persetujuan_bank FROM tbl_om_cd  where (Status_Order='Approved')  AND depot_id != '' ) as b,
#             (SELECT count(distinct ref_order) AS terima_order FROM tbl_om_cd  where Status_Order='Received' AND depot_id != ''  ) as c,  
                
#             (SELECT count(*) AS manifest FROM tbl_manifest_order_cd where Sts_Manifest = 'OPEN' AND Ref_Order != '') as d,
#             (SELECT count(*) AS check_out_base FROM tbl_manifest_order_cd where Sts_Manifest ='CHECK OUT BASE' AND Ref_Order != '') as e,
#             (SELECT count(*) AS check_in_client FROM tbl_manifest_order_cd where Sts_Manifest = 'CHECK IN CLIENT' AND Ref_Order != '') as f,
#             (SELECT count(*) AS check_out_client FROM tbl_manifest_order_cd where Sts_Manifest = 'CHECK OUT CLIENT' AND Ref_Order != '') as g,
#             (SELECT count(*) AS in_transit FROM tbl_manifest_order_cd where Sts_Manifest='IN TRANSIT'  AND Ref_Order != '') as h,
#             (SELECT count(*) AS check_in_base FROM tbl_manifest_order_cd where Sts_Manifest ='CLOSED' AND Ref_Order != '' ) as i,
#             (SELECT count(*) AS check_in_bank FROM tbl_manifest_order_cd where Sts_Manifest ='CHECK IN BANK' AND Ref_Order != '' ) as j,
#             (SELECT count(*) AS on_the_way FROM tbl_manifest_order_cd where Sts_Manifest ='ON THE WAY' AND Ref_Order != '' ) as k

#     """+where+"""
#     """+GROUP

#     return query

# def getDashbordOrderAtm(where="", GROUP=""):

#     query = """
#         SELECT * FROM 
#             (SELECT count(*) AS order_layanan FROM tbl_master_order_atm where (Status_Order='CREATED' OR Status_Order IS NULL)) as a,
#             (SELECT count(*) AS persetujuan_bank FROM tbl_master_order_atm where (Status_Order='ACCEPTED' OR Status_Order ='APPROVED') ) as b,
#             (SELECT count(*) AS terima_order FROM tbl_master_order_atm where Status_Order='CONFIRM' ) as c,

#             (SELECT count(*) AS manifest FROM tbl_manifest_order_atm where Sts_Manifest = 'OPEN' ) as d,
#             (SELECT count(*) AS check_out_base FROM tbl_manifest_order_atm where Sts_Manifest ='CHECK OUT BASE' ) as e,
#             (SELECT count(*) AS check_in_client FROM tbl_manifest_order_atm where Sts_Manifest = 'CHECK IN CLIENT') as f,
#             (SELECT count(*) AS check_out_client FROM tbl_manifest_order_atm where Sts_Manifest = 'CHECK OUT CLIENT') as g,
#             (SELECT count(*) AS in_transit FROM tbl_manifest_order_atm where Sts_Manifest='IN TRANSIT'  ) as h,
#             (SELECT count(*) AS check_in_base FROM tbl_manifest_order_atm where Sts_Manifest ='CHECK IN BASE'  ) as i 
            
#     """+where+"""
#     """+GROUP

#     return query

# def getDashbordOrderCrm(where="", GROUP=""):

#     query = """
#         SELECT * FROM 
#             (SELECT count(*) AS order_layanan FROM tbl_master_order_crm where (Status_Order='CREATED' OR Status_Order IS NULL)) as a,
#             (SELECT count(*) AS persetujuan_bank FROM tbl_master_order_crm where (Status_Order='ACCEPTED' OR Status_Order ='APPROVED') ) as b,
#             (SELECT count(*) AS terima_order FROM tbl_master_order_crm where Status_Order='CONFIRM' ) as c,

#             (SELECT count(*) AS manifest FROM tbl_manifest_order_crm where Sts_Manifest = 'OPEN' ) as d,
#             (SELECT count(*) AS check_out_base FROM tbl_manifest_order_crm where Sts_Manifest ='CHECK OUT BASE' ) as e,
#             (SELECT count(*) AS check_in_client FROM tbl_manifest_order_crm where Sts_Manifest = 'CHECK IN CLIENT') as f,
#             (SELECT count(*) AS check_out_client FROM tbl_manifest_order_crm where Sts_Manifest = 'CHECK OUT CLIENT') as g,
#             (SELECT count(*) AS in_transit FROM tbl_manifest_order_crm where Sts_Manifest='IN TRANSIT'  ) as h,
#             (SELECT count(*) AS check_in_base FROM tbl_manifest_order_crm where Sts_Manifest ='CHECK IN BASE'  ) as i 
            
#     """+where+"""
#     """+GROUP

#     return query


# def getDashbordAlokasiUangTunai(where="", GROUP=""):

#     query = """
#         SELECT * FROM 
#             (SELECT count(*) AS order_layanan FROM tbl_grp_aut_atm_dev where Jets_sts = 0) as a,
#             (SELECT count(*) AS persetujuan_bank FROM tbl_grp_aut_atm_dev where Jets_sts = 1 ) as b,
#             (SELECT count(*) AS terima_order FROM tbl_grp_aut_atm_dev where Jets_sts = 2 ) as c,

#             (SELECT count(*) AS manifest FROM tbl_manifest_order_alokasi where Sts_Manifest = 'OPEN' ) as d,
#             (SELECT count(*) AS check_out_base FROM tbl_manifest_order_alokasi where Sts_Manifest ='CHECK OUT BASE' ) as e,
#             (SELECT count(*) AS check_in_client FROM tbl_manifest_order_alokasi where Sts_Manifest = 'CHECK IN CLIENT') as f,
#             (SELECT count(*) AS check_out_client FROM tbl_manifest_order_alokasi where Sts_Manifest = 'CHECK OUT CLIENT') as g,
#             (SELECT count(*) AS in_transit FROM tbl_manifest_order_alokasi where Sts_Manifest='IN TRANSIT'  ) as h,
#             (SELECT count(*) AS check_in_base FROM tbl_manifest_order_alokasi where Sts_Manifest ='CHECK IN BASE'  ) as i 
            
#     """+where+"""
#     """+GROUP

#     return query


# def getDashbordKasKeluar(where="", GROUP=""):

#     query = """
#         SELECT * FROM 
#             (SELECT count(*) AS order_layanan FROM tbl_br_kas_keluar_bb  where (Status_Order='CREATED' OR Status_Order IS NULL)) as a,
#             (SELECT count(*) AS persetujuan_bank FROM tbl_br_kas_keluar_bb  where (Status_Order='ACCEPTED' OR Status_Order ='APPROVED') ) as b,
#             (SELECT count(*) AS terima_order FROM tbl_br_kas_keluar_bb  where Status_Order='CONFIRM' ) as c,

#             (SELECT count(*) AS manifest FROM tbl_manifest_order_kas_keluar_cabang where Sts_Manifest = 'OPEN' ) as d,
#             (SELECT count(*) AS check_out_base FROM tbl_manifest_order_kas_keluar_cabang where Sts_Manifest ='CHECK OUT BASE' ) as e,
#             (SELECT count(*) AS check_in_client FROM tbl_manifest_order_kas_keluar_cabang where Sts_Manifest = 'CHECK IN CLIENT') as f,
#             (SELECT count(*) AS check_out_client FROM tbl_manifest_order_kas_keluar_cabang where Sts_Manifest = 'CHECK OUT CLIENT') as g,
#             (SELECT count(*) AS in_transit FROM tbl_manifest_order_kas_keluar_cabang where Sts_Manifest='IN TRANSIT'  ) as h,
#             (SELECT count(*) AS check_in_base FROM tbl_manifest_order_kas_keluar_cabang where Sts_Manifest ='CHECK IN BASE'  ) as i 
            
#     """+where+"""
#     """+GROUP

#     return query


# def getDashbordKasKeluarPickup(where="", GROUP=""):

#     query = """
#         SELECT * FROM 
#             (SELECT count(*) AS order_layanan FROM tbl_br_kas_keluar_pickup where (Status_Order='CREATED' OR Status_Order IS NULL)) as a,
#             (SELECT count(*) AS persetujuan_bank FROM tbl_br_kas_keluar_pickup where (Status_Order='ACCEPTED' OR Status_Order ='APPROVED') ) as b,
#             (SELECT count(*) AS terima_order FROM tbl_br_kas_keluar_pickup where Status_Order='CONFIRM' ) as c,

#             (SELECT count(*) AS manifest FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR PICKUP' AND Sts_Manifest = 'OPEN' ) as d,
#             (SELECT count(*) AS check_out_base FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR PICKUP' AND Sts_Manifest ='CHECK OUT BASE' ) as e,
#             (SELECT count(*) AS check_in_client FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR PICKUP' AND Sts_Manifest = 'CHECK IN CLIENT') as f,
#             (SELECT count(*) AS check_out_client FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR PICKUP' AND Sts_Manifest = 'CHECK OUT CLIENT') as g,
#             (SELECT count(*) AS in_transit FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR PICKUP' AND Sts_Manifest='IN TRANSIT'  ) as h,
#             (SELECT count(*) AS check_in_base FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR PICKUP' AND Sts_Manifest ='CHECK IN BASE'  ) as i 
            
#     """+where+"""
#     """+GROUP

#     return query


# def getDashbordKasKeluarDelivery(where="", GROUP=""):

#     query = """
#         SELECT * FROM 
#             (SELECT count(*) AS order_layanan FROM tbl_br_kas_keluar_delivery where (Status_Order='CREATED' OR Status_Order IS NULL)) as a,
#             (SELECT count(*) AS persetujuan_bank FROM tbl_br_kas_keluar_delivery where (Status_Order='ACCEPTED' OR Status_Order ='APPROVED') ) as b,
#             (SELECT count(*) AS terima_order FROM tbl_br_kas_keluar_delivery where Status_Order='CONFIRM' ) as c,

#             (SELECT count(*) AS manifest FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR DELIVERY' AND Sts_Manifest = 'OPEN' ) as d,
#             (SELECT count(*) AS check_out_base FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR DELIVERY' AND Sts_Manifest ='CHECK OUT BASE' ) as e,
#             (SELECT count(*) AS check_in_client FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR DELIVERY' AND Sts_Manifest = 'CHECK IN CLIENT') as f,
#             (SELECT count(*) AS check_out_client FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR DELIVERY' AND Sts_Manifest = 'CHECK OUT CLIENT') as g,
#             (SELECT count(*) AS in_transit FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR DELIVERY' AND Sts_Manifest='IN TRANSIT'  ) as h,
#             (SELECT count(*) AS check_in_base FROM tbl_manifest_order_kas_keluar_pjpur WHERE Jenis_Order='KAS KELUAR DELIVERY' AND Sts_Manifest ='CHECK IN BASE'  ) as i 
            
#     """+where+"""
#     """+GROUP

#     return query

def get_cabang_depot_in_sql(kd_rcc):
    return f"""(
        SELECT depot_id FROM tbl_master_pjpur WHERE sentra_kas = '{kd_rcc}'
        UNION
        SELECT depot_id FROM tbl_cabang_pooling WHERE kd_rcc = '{kd_rcc}' OR kocab_pooling = '{kd_rcc}'
    )"""


def build_cabang_atm_scope(dep=None, kd_rcc=None, cp=None, cab=None, alias='moa'):
    if not kd_rcc and not cp:
        return ''
    rcc = cp or kd_rcc
    parts = [f"AND {alias}.Kode_Rcc = '{rcc}'"]
    if dep:
        parts.append(f"AND {alias}.DEPOT_ID = '{dep}'")
    elif kd_rcc:
        parts.append(f"AND {alias}.DEPOT_ID IN {get_cabang_depot_in_sql(kd_rcc)}")
    if cab and kd_rcc and str(cab) != str(kd_rcc):
        parts.append(f"AND {alias}.Kode_Depo = '{cab}'")
    return ' '.join(parts)


def build_jalin_atm_scope(dep=None, cp=None, cab=None, alias='moa'):
    parts = []
    if cp:
        parts.append(f"AND {alias}.Kode_Rcc = '{cp}'")
    if dep:
        parts.append(f"AND {alias}.DEPOT_ID = '{dep}'")
    elif cp:
        parts.append(f"AND {alias}.DEPOT_ID IN {get_cabang_depot_in_sql(cp)}")
    if cab:
        parts.append(f"AND {alias}.Kode_Depo = '{cab}'")
    return ' '.join(parts)


def atm_dashboard_active_order(alias='moa'):
    return (
        f"AND {alias}.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')"
        f" AND DATE({alias}.due_date) >= DATE(NOW())"
    )


def atm_dashboard_exclude_terminal(alias='moa'):
    return atm_dashboard_active_order(alias)


def getDashboardPengisianATMJalinScoped(where="", dep=None, cp=None, cab=None):
    scope_moa = build_jalin_atm_scope(dep, cp, cab, 'moa')
    scope_ma = build_jalin_atm_scope(dep, cp, cab, 'ma')
    exclude_moa = atm_dashboard_exclude_terminal('moa')
    exclude_ma = atm_dashboard_exclude_terminal('ma')
    query = f"""
            SELECT
                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 WHERE moa.status = '1'
                 {exclude_moa}
                 {scope_moa}) AS order_pengisian_atm,

                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 WHERE (moa.status = '2' OR moa.status = '3')
                 AND status_isi = 0
                 {exclude_moa}
                 {scope_moa}) AS persetujuan_bank,

                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 WHERE 1=1
                 AND moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')
                 {exclude_moa}
                 {scope_moa}) AS terima_order,

                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order
                 WHERE (moa.status = '4' OR moa.status = '5')
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')
                 {exclude_moa}
                 {scope_moa}) AS manifest,

                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order
                 WHERE moa.status_order = 'Confirmed'
                 AND moa.status_isi = '1'
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE'
                 {exclude_moa}
                 {scope_moa}) AS check_out_base,

                (SELECT COUNT(*)
                 FROM tbl_manifest_order_atm moa
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 WHERE moa.Sts_Manifest = 'CHECK IN'
                 AND moa.Ref_Order != ''
                 {exclude_ma}
                 {scope_ma}) AS check_in_atm,

                (SELECT COUNT(*)
                 FROM tbl_manifest_order_atm moa
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM'
                 AND moa.Ref_Order != ''
                 {exclude_ma}
                 {scope_ma}) AS check_out_atm,

                (SELECT COUNT(*)
                 FROM tbl_manifest_order_atm moa
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 WHERE moa.Sts_Manifest = 'IN TRANSIT'
                 AND moa.Ref_Order != ''
                 {exclude_ma}
                 {scope_ma}) AS in_transit,

                (SELECT COUNT(*)
                 FROM tbl_manifest_order_atm moa
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 WHERE moa.Sts_Manifest = 'CLOSED'
                 AND moa.Ref_Order != ''
                 AND DATE(NOW()) = DATE(moa.Due_Date)
                 {exclude_ma}
                 {scope_ma}) AS check_in_base
        """ + where
    return query


def getDashboardPengisianATMCabangScoped(where="", dep=None, kd_rcc=None, cp=None, cab=None):
    scope_moa = build_cabang_atm_scope(dep, kd_rcc, cp, cab, 'moa')
    scope_ma = build_cabang_atm_scope(dep, kd_rcc, cp, cab, 'ma')
    exclude_moa = atm_dashboard_exclude_terminal('moa')
    exclude_ma = atm_dashboard_exclude_terminal('ma')
    query = f"""
            SELECT
                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 WHERE moa.status = '1'
                 {exclude_moa}
                 {scope_moa}) AS order_pengisian_atm,

                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 WHERE (moa.status = '2' OR moa.status = '3')
                 AND status_isi = 0
                 {exclude_moa}
                 {scope_moa}) AS persetujuan_bank,

                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 WHERE 1=1
                 AND moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')
                 {exclude_moa}
                 {scope_moa}) AS terima_order,

                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order
                 WHERE (moa.status = '4' OR moa.status = '5')
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')
                 {exclude_moa}
                 {scope_moa}) AS manifest,

                (SELECT COUNT(*)
                 FROM tbl_master_order_atm moa
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order
                 WHERE moa.status_order = 'Confirmed'
                 AND moa.status_isi = '1'
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE'
                 {exclude_moa}
                 {scope_moa}) AS check_out_base,

                (SELECT COUNT(*)
                 FROM tbl_manifest_order_atm moa
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 WHERE moa.Sts_Manifest = 'CHECK IN'
                 AND moa.Ref_Order != ''
                 {exclude_ma}
                 {scope_ma}) AS check_in_atm,

                (SELECT COUNT(*)
                 FROM tbl_manifest_order_atm moa
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM'
                 AND moa.Ref_Order != ''
                 {exclude_ma}
                 {scope_ma}) AS check_out_atm,

                (SELECT COUNT(*)
                 FROM tbl_manifest_order_atm moa
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 WHERE moa.Sts_Manifest = 'IN TRANSIT'
                 AND moa.Ref_Order != ''
                 {exclude_ma}
                 {scope_ma}) AS in_transit,

                (SELECT COUNT(*)
                 FROM tbl_manifest_order_atm moa
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 WHERE moa.Sts_Manifest = 'CLOSED'
                 AND moa.Ref_Order != ''
                 AND DATE(NOW()) = DATE(moa.Due_Date)
                 {exclude_ma}
                 {scope_ma}) AS check_in_base
        """ + where
    return query


def getDashboardPengisianATM(where="", dep=None, pos=None, cp=None, cab=None, kd_rcc=None):

    if pos in ('CABANG', 'CABANG_POOLING') and kd_rcc:
        return getDashboardPengisianATMCabangScoped(where, dep, kd_rcc, cp, cab)

    if pos == 'JALIN' and (dep or cp or cab):
        return getDashboardPengisianATMJalinScoped(where, dep, cp, cab)

    if pos == 'PJPUR' and dep is not None and pos is not None:
        query = """
            SELECT 
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status = '1'
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                  AND lg.posisi = '{}') AS order_pengisian_atm,
                
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '2' OR moa.status = '3') 
                 AND status_isi = 0 
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS persetujuan_bank,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE 1=1
                 AND moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS terima_order,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '4' OR moa.status = '5') 
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS manifest,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status_order = 'Confirmed' 
                 AND moa.status_isi = '1' 
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE'
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS check_out_base,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK IN' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS check_in_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS check_out_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'IN TRANSIT' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS in_transit,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CLOSED' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}' AND DATE(NOW()) = DATE(moa.Due_Date) ) AS check_in_base
        """.format(dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos)+ where
        return query
    else:
        exclude_moa = atm_dashboard_exclude_terminal('moa')
        exclude_ma = atm_dashboard_exclude_terminal('ma')
        query = f"""
            SELECT 
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status = '1'
                 {exclude_moa}) AS order_pengisian_atm,
                
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '2' OR moa.status = '3') 
                 AND status_isi = 0 
                 {exclude_moa}) AS persetujuan_bank,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE 1=1
                 AND moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')
                 {exclude_moa}) AS terima_order,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '4' OR moa.status = '5') 
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')
                 {exclude_moa}) AS manifest,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status_order = 'Confirmed' 
                 AND moa.status_isi = '1' 
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE'
                 {exclude_moa}) AS check_out_base,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK IN' 
                 AND moa.Ref_Order != ''
                 {exclude_ma}) AS check_in_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM' 
                 AND moa.Ref_Order != ''
                 {exclude_ma}) AS check_out_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'IN TRANSIT' 
                 AND moa.Ref_Order != ''
                 {exclude_ma}) AS in_transit,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CLOSED' 
                 AND moa.Ref_Order != ''  AND DATE(NOW()) = DATE(moa.Due_Date)
                 {exclude_ma}) AS check_in_base
        """ + where
        return query
        
def getDashboardPengisianATMFilter(where="", dep=None, pos=None, cp=None, cab=None, kd_rcc=None):

    if pos in ('CABANG', 'CABANG_POOLING') and kd_rcc:
        return getDashboardPengisianATMCabangScoped(where, dep, kd_rcc, cp, cab)

    if pos == 'JALIN' and (dep or cp or cab):
        return getDashboardPengisianATMJalinScoped(where, dep, cp, cab)

    if pos == 'PJPUR' and dep is not None and pos is not None:
        query = """
            SELECT 
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status = '1'
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS order_pengisian_atm,
                
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '2' OR moa.status = '3') 
                 AND status_isi = 0 
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS persetujuan_bank,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE 1=1
                 AND moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS terima_order,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '4' OR moa.status = '5') 
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS manifest,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status_order = 'Confirmed' 
                 AND moa.status_isi = '1' 
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE'
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS check_out_base,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK IN' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS check_in_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS check_out_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'IN TRANSIT' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS in_transit,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CLOSED' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}' AND DATE(NOW()) = DATE(moa.Due_Date) ) AS check_in_base
        """.format(dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos)+ where
        return query
        
    elif pos == 'CABANG_POOLING' and dep is not None and cp is not None:
        query = """
            SELECT 
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status = '1'
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}') AS order_pengisian_atm,
                
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '2' OR moa.status = '3') 
                 AND status_isi = 0 
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}') AS persetujuan_bank,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE 1=1
                 AND moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}') AS terima_order,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '4' OR moa.status = '5') 
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}') AS manifest,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status_order = 'Confirmed' 
                 AND moa.status_isi = '1' 
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE'
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}') AS check_out_base,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK IN' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND ma.Kode_Rcc = '{}') AS check_in_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND ma.Kode_Rcc = '{}') AS check_out_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'IN TRANSIT' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND ma.Kode_Rcc = '{}') AS in_transit,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CLOSED' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND ma.Kode_Rcc = '{}' AND DATE(NOW()) = DATE(moa.Due_Date) ) AS check_in_base
        """.format(dep, cp, dep, cp, dep, cp, dep, cp, dep, cp, dep, cp, dep, cp, dep, cp, dep, cp)+ where
        return query
    if pos == 'CABANG' and dep is not None and cp is not None and cab is not None:
        query = """
             SELECT 
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status = '1'
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}'
                 # AND moa.Kode_Depo = '{}'
                 ) AS order_pengisian_atm,
                
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '2' OR moa.status = '3') 
                 AND status_isi = 0 
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}'
                 # AND moa.Kode_Depo = '{}'
                 ) AS persetujuan_bank,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE 1=1
                 AND moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}'
                 # AND moa.Kode_Depo = '{}'
                 ) AS terima_order,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '4' OR moa.status = '5') 
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}'
                 # AND moa.Kode_Depo = '{}'
                 ) AS manifest,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status_order = 'Confirmed' 
                 AND moa.status_isi = '1' 
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE'
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND moa.Kode_Rcc = '{}'
                 # AND moa.Kode_Depo = '{}'
                 ) AS check_out_base,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK IN' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND ma.Kode_Rcc = '{}'
                 # AND ma.Kode_Depo = '{}'
                 ) AS check_in_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND ma.Kode_Rcc = '{}'
                 # AND ma.Kode_Depo = '{}'
                 ) AS check_out_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'IN TRANSIT' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND ma.Kode_Rcc = '{}'
                 # AND ma.Kode_Depo = '{}'
                 ) AS in_transit,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CLOSED' 
                 AND moa.Ref_Order != ''
                 AND ma.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(ma.due_date) >= DATE(NOW())
                 AND ma.DEPOT_ID = '{}'
                 AND ma.Kode_Rcc = '{}' 
                 # AND ma.Kode_Depo = '{}'
                 AND DATE(NOW()) = DATE(moa.Due_Date) ) AS check_in_base
          """.format(dep, cp, cab, dep, cp, cab, dep, cp, cab, dep, cp, cab, dep, cp, cab, dep, cp, cab, dep, cp, cab, dep, cp, cab, dep, cp, cab)+ where
        return query        
    else:
        exclude_moa = atm_dashboard_exclude_terminal('moa')
        exclude_ma = atm_dashboard_exclude_terminal('ma')
        query = f"""
            SELECT 
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status = '1'
                 {exclude_moa}) AS order_pengisian_atm,
                
                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '2' OR moa.status = '3') 
                 AND status_isi = 0 
                 {exclude_moa}) AS persetujuan_bank,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE 1=1
                 AND moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')
                 {exclude_moa}) AS terima_order,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '4' OR moa.status = '5') 
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')
                 {exclude_moa}) AS manifest,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_atm moa 
                 LEFT JOIN tbl_manifest_order_atm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status_order = 'Confirmed' 
                 AND moa.status_isi = '1' 
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE'
                 {exclude_moa}) AS check_out_base,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK IN' 
                 AND moa.Ref_Order != ''
                 {exclude_ma}) AS check_in_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM' 
                 AND moa.Ref_Order != ''
                 {exclude_ma}) AS check_out_atm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'IN TRANSIT' 
                 AND moa.Ref_Order != ''
                 {exclude_ma}) AS in_transit,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_atm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CLOSED' 
                 AND moa.Ref_Order != ''  AND DATE(NOW()) = DATE(moa.Due_Date)
                 {exclude_ma}) AS check_in_base
        """ + where
        return query
        
        
def getDashboardPengisianCRM(where="", dep=None, pos=None):

    if pos == 'PJPUR' and dep is not None and pos is not None:
        query = """
            SELECT 
                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status = '1'
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS order_pengisian_crm,
                
                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '2' OR moa.status = '3') 
                 AND status_isi = 0 
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS persetujuan_bank_crm,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE 1=1
                 AND moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS terima_order_crm,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 LEFT JOIN tbl_manifest_order_crm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '4' OR moa.status = '5') 
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS manifest_crm,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 LEFT JOIN tbl_manifest_order_crm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status_order = 'Confirmed' 
                 AND moa.status_isi = '1' 
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE'
                 AND moa.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS check_out_base_crm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_crm moa 
                 JOIN tbl_master_order_crm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK IN' 
                 AND moa.Ref_Order != ''
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS check_in_crm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_crm moa 
                 JOIN tbl_master_order_crm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM' 
                 AND moa.Ref_Order != ''
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS check_out_crm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_crm moa 
                 JOIN tbl_master_order_crm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'IN TRANSIT' 
                 AND moa.Ref_Order != ''
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}') AS in_transit_crm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_crm moa 
                 JOIN tbl_master_order_crm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CLOSED' 
                 AND moa.Ref_Order != ''
                 AND ma.DEPOT_ID = '{}'
                 AND lg.posisi = '{}'  AND DATE(NOW()) = DATE(moa.Due_Date)) AS check_in_base_crm
        """.format(dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos, dep, pos)+ where
        return query
    else:
        query = """
            SELECT 
                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status = '1') AS order_pengisian_crm,
                
                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '2' OR moa.status = '3') 
                 AND status_isi = 0 
                 AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
                 AND DATE(moa.due_date) >= DATE(NOW())) AS persetujuan_bank_crm,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status_isi = '1'
                 AND moa.Status_Order IN ('Approved', 'APPROVED', 'Received')) AS terima_order_crm,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 LEFT JOIN tbl_manifest_order_crm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE (moa.status = '4' OR moa.status = '5') 
                 AND (tmoa.Sts_Manifest IS NULL OR tmoa.Sts_Manifest = 'OPEN')) AS manifest_crm,

                (SELECT COUNT(*) 
                 FROM tbl_master_order_crm moa 
                 LEFT JOIN tbl_manifest_order_crm tmoa ON tmoa.Ref_Order = moa.Ref_Order 
                 JOIN login lg ON moa.Userid = lg.userid
                 WHERE moa.status_order = 'Confirmed' 
                 AND moa.status_isi = '1' 
                 AND tmoa.Sts_Manifest = 'CHECK OUT BASE') AS check_out_base_crm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_crm moa 
                 JOIN tbl_master_order_crm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK IN' 
                 AND moa.Ref_Order != '') AS check_in_crm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_crm moa 
                 JOIN tbl_master_order_crm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CHECK OUT ATM' 
                 AND moa.Ref_Order != '') AS check_out_crm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_atm moa 
                 JOIN tbl_master_order_crm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'IN TRANSIT' 
                 AND moa.Ref_Order != '') AS in_transit_crm,

                (SELECT COUNT(*) 
                 FROM tbl_manifest_order_crm moa 
                 JOIN tbl_master_order_crm ma ON moa.ref_order = ma.Ref_Order
                 JOIN login lg ON ma.Userid = lg.userid
                 WHERE moa.Sts_Manifest = 'CLOSED' 
                 AND moa.Ref_Order != ''  AND DATE(NOW()) = DATE(moa.Due_Date)) AS check_in_base_crm
        """.format()+ where
        return query        

def getDashboardAlokasiUangTunai(where="", dep=None, pos=None):

    if pos == 'PJPUR' and dep is not None and pos is not None:
        query = """
            select * FROM 
                (SELECT COUNT(*) AS terima_order
                FROM tbl_grp_aut_atm_dev gaad
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = gaad.FS_DEPOT_ID 
                WHERE 1=1 and gaad.Sts_Terima = '1'
                AND b.DEPOT_ID = '{}'
                ) as terima_order,
                    
                (SELECT COUNT(*) as manifest
                FROM tbl_grp_aut_atm_dev y 
                LEFT JOIN tbl_manifest_order_alokasi x ON x.Ref_Order = y.Ref_ATM
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = y.FS_DEPOT_ID 
                WHERE 1=1
                AND  y.Sts_Terima IN ('3','4','5') AND (x.Sts_Manifest IS NULL OR x.Sts_Manifest = 'OPEN')
                AND b.DEPOT_ID = '{}'
                ) as manifest,

                (SELECT count(*)  as check_out_base
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = gaad.FS_DEPOT_ID 
                WHERE 1=1
                AND  moa.Sts_Manifest = 'CHECK OUT BASE' AND moa.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_out_base,

                (SELECT count(*)  as check_in_bank
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = gaad.FS_DEPOT_ID 
                WHERE 1=1
                and moa.Sts_Manifest = 'CHECK IN' AND moa.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_in_bank,

                (SELECT count(*)  as check_out_bank
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = gaad.FS_DEPOT_ID 
                WHERE 1=1
                and moa.Sts_Manifest = 'CHECK OUT BANK' AND moa.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_out_bank,

                (SELECT count(*) as in_transit
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = gaad.FS_DEPOT_ID 
                WHERE 1=1
                and moa.Sts_Manifest = 'IN TRANSIT' AND moa.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as in_transit,

                (SELECT count(*) as check_in_base
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = gaad.FS_DEPOT_ID 
                WHERE 1=1
                and moa.Sts_Manifest = 'CLOSED' AND moa.Ref_Order != ''
                AND b.DEPOT_ID = '{}'  AND DATE(NOW()) = DATE(moa.Due_Date)
                ) as check_in_base
        """.format(dep, dep, dep, dep, dep, dep, dep)+ where
        return query
    else:
        query = """
            select * FROM 
                (SELECT COUNT(*) AS terima_order
                FROM tbl_grp_aut_atm_dev gaad
                WHERE gaad.Sts_Terima = '1'
                ) as terima_order,
                    
                (SELECT COUNT(*) as manifest
                FROM tbl_grp_aut_atm_dev y 
                LEFT JOIN tbl_manifest_order_alokasi x ON x.Ref_Order = y.Ref_ATM
                WHERE y.Sts_Terima IN ('3','4') AND (x.Sts_Manifest IS NULL OR x.Sts_Manifest = 'OPEN')
                ) as manifest,

                (SELECT count(*)  as check_out_base
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                WHERE moa.Sts_Manifest = 'CHECK OUT BASE' AND moa.Ref_Order != ''
                ) as check_out_base,

                (SELECT count(*) as check_in_bank 
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                WHERE moa.Sts_Manifest = 'CHECK IN' AND moa.Ref_Order != ''
                ) as check_in_bank,

                (SELECT count(*)  as check_out_bank
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                WHERE moa.Sts_Manifest = 'CHECK OUT BANK' AND moa.Ref_Order != ''
                ) as check_out_bank,

                (SELECT count(*) as in_transit
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                WHERE moa.Sts_Manifest = 'IN TRANSIT' AND moa.Ref_Order != ''
                ) as in_transit,

                (SELECT count(*) as check_in_base
                FROM tbl_manifest_order_alokasi moa 
                JOIN tbl_grp_aut_atm_dev gaad ON moa.Ref_Order = gaad.Ref_ATM
                WHERE moa.Sts_Manifest = 'CLOSED' AND moa.Ref_Order != ''  AND DATE(NOW()) = DATE(moa.Due_Date)
                ) as check_in_base
        """.format()+ where
        return query

def getDashboardKasKeluar(where="", dep=None, pos=None):

    if pos == 'PJPUR' and dep is not None and pos is not None:
        query = """
            select * FROM 
                (SELECT COUNT(DISTINCT kka.Ref_Keluar) AS terima_order
                FROM tbl_kas_keluar_atm kka 
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE kka.Sts_Kas = '2'
                AND b.DEPOT_ID = '{}'
                ) as a,

                (SELECT count(DISTINCT y.Ref_Keluar) as manifest 
                FROM tbl_kas_keluar_atm y 
                LEFT JOIN tbl_manifest_order_kas_keluar_pjpur x ON x.Ref_Order = y.Ref_Keluar 
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = y.PJPUR
                WHERE Sts_Kas IN ('4','5') AND (Sts_Manifest IS NULL OR Sts_Manifest = 'OPEN')
                AND b.DEPOT_ID = '{}'
                ) as manifest,

                (SELECT count(DISTINCT kka.Ref_Keluar) as check_out_base 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE mokkp.sts_manifest = 'CHECK OUT BASE' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_out_base,

                (SELECT count(DISTINCT kka.Ref_Keluar) as check_in_bank 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE mokkp.sts_manifest = 'CHECK IN' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_in_bank,

                (SELECT count(DISTINCT kka.Ref_Keluar) as check_out_bank 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE mokkp.sts_manifest = 'CHECK OUT BANK' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_out_bank,

                (SELECT count(DISTINCT kka.Ref_Keluar) as in_transit 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE mokkp.sts_manifest = 'IN TRANSIT' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as in_transit,

                (SELECT count(DISTINCT kka.Ref_Keluar) as check_in_base 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE mokkp.sts_manifest = 'CLOSED' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}' AND mokkp.Due_Date = DATE(NOW())
                ) as check_in_base  
        """.format(dep, dep, dep, dep, dep, dep, dep)+ where
        return query
    else:
        query = """
            select * FROM 
                (SELECT count(DISTINCT kka.Ref_Keluar) as terima_order 
                FROM tbl_kas_keluar_atm kka 
                WHERE kka.Sts_Kas = '2'
                ) as a,

                (SELECT count(DISTINCT y.Ref_Keluar) as manifest 
                FROM tbl_kas_keluar_atm y 
                LEFT JOIN tbl_manifest_order_kas_keluar_pjpur x ON x.Ref_Order = y.Ref_Keluar 
                WHERE Sts_Kas IN ('4','5') AND (Sts_Manifest IS NULL OR Sts_Manifest = 'OPEN')
                ) as manifest,

                (SELECT count(*) as check_out_base 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                WHERE mokkp.sts_manifest = 'CHECK OUT BASE' AND mokkp.Ref_Order != ''
                
                ) as check_out_base,

                (SELECT count(DISTINCT mokkp.Ref_Order) as check_in_bank 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                WHERE mokkp.sts_manifest = 'CHECK IN' AND mokkp.Ref_Order != ''
                ) as check_in_bank,

                (SELECT count(*) as check_out_bank 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                WHERE mokkp.sts_manifest = 'CHECK OUT BANK' AND mokkp.Ref_Order != ''
                ) as check_out_bank,

                (SELECT count(*) as in_transit 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                WHERE mokkp.sts_manifest = 'IN TRANSIT' AND mokkp.Ref_Order != ''
                ) as in_transit,

                (SELECT count(DISTINCT kka.Ref_Keluar) as check_in_base 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE mokkp.sts_manifest = 'CLOSED' AND mokkp.Ref_Order != '' AND mokkp.Due_Date = DATE(NOW())
                ) as check_in_base 
        """.format()+ where
        return query

def getDashbordPengisianATMDetail(where="", GROUP=""):

    query = """
    SELECT * FROM tbl_master_order_atm moa 
        WHERE 1=1
            
    """+where+ """ ORDER BY moa.id DESC"""


    return query

def getDashbordAlokasiAtmDetail(where="", GROUP=""):

    '''query = """
    SELECT * FROM tbl_grp_aut_atm_dev gaa
        WHERE 1=1 
            
    """+where+ """ ORDER BY gaa.Ref_ATM DESC"""'''
    query = """
    SELECT gaa.* FROM tbl_grp_aut_atm_dev gaa 
    LEfT JOIN tbl_manifest_order_alokasi tmoa 
    ON tmoa.Ref_Order  = gaa.Ref_ATM 
    WHERE 1=1 
    """+where+ """ ORDER BY gaa.Ref_ATM DESC"""
    print('alokasi detail --------------------')
    print(query)
    return query

def getDashbordKasKeluarDetail(where="", GROUP=""):

    query = """
    SELECT * FROM tbl_kas_keluar_atm kka
    LEFT JOIN tbl_manifest_order_kas_keluar_pjpur mokkp ON mokkp.Ref_Order = kka.Ref_Keluar 
        WHERE 1=1 
            
    """+where+ """ ORDER BY kka.Ref_Keluar DESC"""

    print(query)
    return query
    
def getDashbordKasKeluarDetail_old(where="", GROUP=""):

    query = """
    SELECT * FROM tbl_kas_keluar_atm kka
    LEFT JOIN tbl_manifest_order_kas_keluar_pjpur mokkp ON mokkp.Ref_Order = kka.Ref_Keluar 
        WHERE type is NULL 
            
    """+where+ """ ORDER BY kka.Ref_Keluar DESC"""

    print(query)
    return query

def getDashbordPengisianATMDetailManifest(where="", GROUP=""):

    query = """
    SELECT moa.*, manoa.Sts_Manifest FROM tbl_master_order_atm moa
    LEFT JOIN tbl_manifest_order_atm manoa ON manoa.Ref_Order = moa.Ref_Order
    LEFT JOIN login lg ON moa.Userid=lg.userid
        WHERE 1=1
        AND DATE(moa.due_date) >= DATE(NOW())
        AND moa.Status_Order NOT IN ('Cancel', 'Rejected', 'Rejected2', 'REJECTED', 'Expired')
            
    """+where+ """ ORDER BY moa.id DESC"""

    print(query)
    return query
    
def getDashbordPengisianCRMDetailManifest(where="", GROUP=""):

    query = """
    SELECT moa.*, manoa.Sts_Manifest FROM tbl_master_order_crm moa
    LEFT JOIN tbl_manifest_order_crm manoa ON manoa.Ref_Order = moa.Ref_Order
    LEFT JOIN login lg ON moa.Userid=lg.userid
        WHERE 1=1
            
    """+where+ """ ORDER BY moa.id DESC"""

    print(query)
    return query

def getDashbordAlokasiAtmDetailManifest(where="", GROUP=""):

    query = """
    SELECT gaa.*, moa.Sts_Manifest as Status_Order FROM tbl_grp_aut_atm_dev gaa
    LEFT JOIN tbl_manifest_order_alokasi moa ON moa.Ref_Order = gaa.Ref_ATM
        WHERE 1=1
            
    """+where+ """ ORDER BY gaa.Ref_ATM DESC"""


    return query

def getDashbordKasKeluarManifest(where="", GROUP=""):

    query = """
    SELECT kka.*, mokkp.Sts_Manifest as Status_Order FROM tbl_kas_keluar_atm kka
    LEFT JOIN tbl_manifest_order_kas_keluar_pjpur mokkp ON mokkp.Ref_Order = kka.Ref_Keluar
        WHERE 1=1
            
    """+where+ """ ORDER BY kka.Ref_Keluar DESC"""

    print(query)
    return query

# def getDashbordCashPickUpDetail(where="", GROUP=""):

#     query = """
#         SELECT * FROM tbl_om_cpu
#             WHERE id IN (
#                 SELECT MIN(id) FROM tbl_om_cpu
#                 GROUP BY ref_order
#             ) AND depot_id != ''
            
#     """+where

#     return query

# def getDashbordCashDeliveryDetailManifest(where=""):

#     query = """
#         SELECT oc.tanggal, oc.ref_order, oc.denom, oc.lembar, oc.currency, oc.type, oc.nominal, moc.Sts_Manifest AS status_order 
#         FROM tbl_om_cd oc 
#             LEFT JOIN tbl_manifest_order_cd moc ON moc.Ref_Order = oc.ref_order WHERE 1=1
#             """+where+ """ORDER BY oc.ref_order DESC, oc.	type DESC, oc.denom DESC"""

#     return query

# def getDashbordCashPickUpDetailManifest(where=""):

#     query = """
#         SELECT oc.tanggal, oc.ref_order, oc.denom, oc.lembar, oc.currency, oc.type, oc.nominal, moc.Sts_Manifest AS status_order 
#         FROM tbl_om_cpu oc 
#             LEFT JOIN tbl_manifest_order_cpu moc ON moc.Ref_Order = oc.ref_order WHERE 1=1
#             """+where+ """ ORDER BY oc.ref_order DESC, oc.	type DESC, oc.denom DESC"""
    
#     return query


def getDashboardKasKeluar_old(where="", dep=None, pos=None):

    if pos == 'PJPUR' and dep is not None and pos is not None:
        query = """
            select * FROM 
                (SELECT count(*) as terima_order 
                FROM tbl_kas_keluar_atm kka 
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE kka.type IS NULL 
                AND  kka.Sts_Kas = '2'
                AND b.DEPOT_ID = '{}'
                ) as a,

                (SELECT count(*) as manifest 
                FROM tbl_kas_keluar_atm y 
                LEFT JOIN tbl_manifest_order_kas_keluar_pjpur x ON x.Ref_Order = y.Ref_Keluar 
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = y.PJPUR
                WHERE y.type IS NULL 
                and Sts_Kas IN ('4','5') AND (Sts_Manifest IS NULL OR Sts_Manifest = 'OPEN')
                AND b.DEPOT_ID = '{}'
                ) as manifest,

                (SELECT count(*) as check_out_base 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE  kka.type IS NULL 
                and mokkp.sts_manifest = 'CHECK OUT BASE' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_out_base,

                (SELECT count(*) as check_in_bank 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE kka.type IS NULL 
                and mokkp.sts_manifest = 'CHECK IN' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_in_bank,

                (SELECT count(*) as check_out_bank 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE kka.type IS NULL 
                and mokkp.sts_manifest = 'CHECK OUT BANK' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_out_bank,

                (SELECT count(*) as in_transit 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE  kka.type IS NULL 
                and mokkp.sts_manifest = 'IN TRANSIT' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as in_transit,

                (SELECT count(*) as check_in_base 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                JOIN tbl_kas_keluar_atm kka ON mokkp.Ref_Order = kka.Ref_Keluar
                left join 
                (select DEPOT_ID,KODE_RCC, KODE_DEPO, SERVICER from tbl_mapping_pjpur ) b 
                on b.DEPOT_ID = kka.PJPUR
                WHERE  kka.type IS NULL 
                and mokkp.sts_manifest = 'CLOSED' AND mokkp.Ref_Order != ''
                AND b.DEPOT_ID = '{}'
                ) as check_in_base  
        """.format(dep, dep, dep, dep, dep, dep, dep)+ where
        return query
    else:
        query = """
            select * FROM 
                (SELECT count(*) as terima_order 
                FROM tbl_kas_keluar_atm kka 
                WHERE kka.Sts_Kas = '2' AND kka.type IS NULL 
                ) as a,

                (SELECT count(*) as manifest 
                FROM tbl_kas_keluar_atm y 
                LEFT JOIN tbl_manifest_order_kas_keluar_pjpur x ON x.Ref_Order = y.Ref_Keluar 
                WHERE Sts_Kas IN ('4','5') AND (Sts_Manifest IS NULL OR Sts_Manifest = 'OPEN')
                 AND y.type IS NULL 
                ) as manifest,

                (SELECT count(*) as check_out_base 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                WHERE mokkp.sts_manifest = 'CHECK OUT BASE' AND mokkp.Ref_Order != ''
                
                ) as check_out_base,

                (SELECT count(*) as check_in_bank 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                WHERE mokkp.sts_manifest = 'CHECK IN' AND mokkp.Ref_Order != ''
                ) as check_in_bank,

                (SELECT count(*) as check_out_bank 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                WHERE mokkp.sts_manifest = 'CHECK OUT BANK' AND mokkp.Ref_Order != ''
                ) as check_out_bank,

                (SELECT count(*) as in_transit 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                WHERE mokkp.sts_manifest = 'IN TRANSIT' AND mokkp.Ref_Order != ''
                ) as in_transit,

                (SELECT count(*) as check_in_base 
                FROM tbl_manifest_order_kas_keluar_pjpur mokkp 
                WHERE mokkp.sts_manifest = 'CLOSED' AND mokkp.Ref_Order != ''
                ) as check_in_base 
        """.format()+ where
        return query
