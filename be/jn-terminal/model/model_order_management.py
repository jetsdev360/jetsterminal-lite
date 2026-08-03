def getManagementDelivery(where=""):
    query = """ SELECT * FROM tbl_om_cd oc 
    LEFT JOIN tbl_cash_delivery cd ON 
    cd.Cashp_ID = oc.cashp_id 
    JOIN v_cashpoint vc on vc.cashp_id = oc.cashp_id
    """+where+""" ORDER BY oc.ref_order DESC, oc.type DESC, oc.denom DESC"""
    return query

def getManagementPickup(where=""):
    query = """ SELECT * FROM tbl_om_cpu oc 
    LEFT JOIN tbl_cash_pick_up cd ON 
    cd.Cashp_ID = oc.cashp_id 
    JOIN v_cashpoint vc on vc.cashp_id = oc.cashp_id
    
    """+where+""" ORDER BY oc.ref_order DESC, oc.type DESC, oc.denom DESC"""
    return query


def getManagementWarkat(where=""):
    query = """SELECT 
    Tanggal,
    Cashp_id,
    Ref_Order,
    Sub_Corporate_Name,
    WL_Hari_Kerja,
    WL_Sabtu_Minggu,
    WL_Hari_Libur,
    Bank_Nasabah,
    Rekening_Kredit,
    PJPUR,
    Jenis_warkat,
    No_warkat,
    Tempat_Penarikan,
    Tanggal_Penarikan,
    Tanggal_Efektif,
    Bank_Penerbit,
    Currency,
    Nominal,
    Tanggal_Kadaluarsa,
    Status,
    Bank_Approved,
    PJPUR_Approved,
    UserId,
    Kode_Depo,
    Kode_RCC,
    Over_Time,
    Batas_Jam_Operasional,
    Sts_Over_Time,
    Email_Bank,
    Email_Pjpur,
    Status_Order
    FROM tbl_om_tw """+where
    return query


def getCIFCorp(where=""):
    query = """SELECT 
    *, vc.email as mail FROM v_cashpoint vc 
    LEFT JOIN tbl_cash_delivery cd ON vc.cashp_id = cd.Cashp_ID
    LEFT JOIN tbl_master_bank mb ON mb.kode_cabang = vc.kode_cabang
    WHERE 1=1"""+where
    return query

def getCIFCorpCP(where=""):
    query = """SELECT 
    * FROM v_cashpoint vc 
    LEFT JOIN tbl_cash_pick_up cd ON vc.cashp_id = cd.Cashp_ID
    LEFT JOIN tbl_master_bank mb ON mb.kode_cabang = vc.kode_cabang
    WHERE 1=1"""+where
    return query

def getCIFCorpPATM(where=""):
    query = """SELECT 
    *, vc.email as mail FROM v_cashpoint vc 
    LEFT JOIN tbl_master_order_atm cd ON vc.cashp_id = cd.Mesin_Id
    LEFT JOIN tbl_master_bank mb ON mb.kode_cabang = vc.kode_cabang
    WHERE 1=1"""+where
    return query

def getGroupList(where=""):
    query = """SELECT 
    * FROM tbl_cif_group WHERE 1=1"""+where
    return query
def getCorporateList(where=""):
    query = """SELECT 
    * FROM tbl_cif_corp WHERE 1=1"""+where
    return query
def getCashDelivery(where=""):
    query = """ SELECT
    Cashp_ID,
    No_Spk,
    tanggal_spk,
    expired_date,
    PJPUR,
    Nama_PJPUR,
    WL_Sabtu_Minggu,
    WL_Hari_Kerja,
    WL_Hari_Libur,
    Tarif,
    Pembebanan_Invoice,
    Limit_Cash_Pick_Up,
    Vaulting_Pjpur,
    Bank_Nasabah,
    Rekening_Debet,
    Kode_Cabang,
    Nama_Cabang,
    Sub_Corporate_Name,
    Batas_Jam_Operasional,
    Email_Bank,
    Email_Pjpur,
    depot_id
    FROM tbl_cash_delivery """+where
    return query


def getCashPickup(where=""):
    query = """ SELECT
    Cashp_ID,
    No_Spk,
    tanggal_spk,
    expired_date,
    PJPUR,
    Nama_PJPUR,
    WL_Sabtu_Minggu,
    WL_Hari_Kerja,
    WL_Hari_Libur,
    Tarif,
    Pembebanan_Invoice,
    Limit_Cash_Pick_Up,
    Vaulting_Pjpur,
    Bank_Nasabah,
    Rekening_Kredit,
    Jenis_Pick_Up,
    Real_Time_Credit,
    Kode_Cabang,
    Nama_Cabang,
    Sub_Corporate_Name,
    Batas_Jam_Operasional,
    Email_Bank,
    Email_Pjpur,
    depot_id

    FROM tbl_cash_pick_up """+where
    return query

def getTitipanWarkat(where=""):
    query = """ SELECT
    Cashp_id,
    Bank_Nasabah,
    SPK_Bank,
    Rekening_Kredit,
    Kode_cabang,
    Nama_Cabang,
    Lama_Penitipan,
    Tarif,
    PJPUR,
    Nama_PJPUR,
    Pembebanan_Invoice,
    Sub_Corporate_Name,
    No_Spk,
    WL_Hari_Kerja,
    WL_Sabtu_Minggu,
    WL_Hari_Libur,
    Batas_Jam_Operasional,
    Email_BANK,
    Email_PJPUR
    FROM tbl_titipan_warkat """+where
    return query

def getManifestKendaraan(where=""):
    query = """ SELECT
    id,
    depot,
    no_polisi,
    tahun_kendaraan,
    jenis_kendaraan,
    tgl_akhir_stnk,
    image_kendaraan,
    status_kendaraan
    FROM tbl_manifest_kendaraan where 1=1 """+where+""" ORDER BY id DESC"""
    return query

def getManifestOrder(where=""):
    query = """ SELECT
    Tanggal,
    Due_date,
    Jenis_Order,
    Pegawai,
    Driver,
    Security,
    NIP_Pegawai,
    SIM_Driver,
    No_Kta,
    Jenis_Kendaraan,
    Bank_Approved,
    PJPUR_Approved,
    Ref_Order,
    Ref_Mnf_Order,
    Cashp_id,
    Sts_Confirmed,
    Sts_Check_in_Base,
    'Sts_Check in Client',
    'Sts_Check Out Client',
    'Sts_Check Out Base',
    Jam_Confirmed,
    Jam_Check_in_Base,
    Jam_Check_In_Client,
    Jam_Check_Out_Client,
    Jam_Check_Out_Base,
    Nama,
    Alamat1,
    Alamat2,
    Alamat3,
    No_Polisi,
    Sts_Manifest,
    Status_Order
    FROM tbl_manifest_order """+where
    return query

def getManifestPegawai(where=""):
    query = """ SELECT
    id,
    depot,
    nama,
    nip,
    handphone,
    jabatan,
    identitas,
    no_kartu_identitas,
    image_data,
    image_iden,
    status_petugas,
    email,
    pass,
    last_login,
    ip,
    role,
    xpassword
    from tbl_manifest_peg where 1=1 """+where+""" ORDER BY id DESC"""
    return query

def getCabangPooling(where=""):
    query = """ SELECT
    id,
    kocab_pooling,
    nama_cabang_pooling,
    kode_cabang,
    nama_cabang,
    depot_id,
    pjpur,
    cut_off_time,
    kd_rcc,
    nama_rcc,
    kd_depo,
    nama_depo

    FROM tbl_cabang_pooling where 1=1 """+where
    return query

def getManifestCashDelivery(where=""):
    query = """ SELECT
    Tanggal,
    Due_date,
    Jenis_Order,
    Pegawai,
    Driver,
    Security,
    NIP_Pegawai,
    SIM_Driver,
    No_Kta,
    Jenis_Kendaraan,
    Bank_Approved,
    PJPUR_Approved,
    Ref_Order,
    Ref_Mnf_Order,
    Cashp_id,
    Sts_Confirmed,
    Sts_Check_in_Base,
    `Sts_Check in Client`,
    `Sts_Check Out Client`,
    `Sts_Check Out Base`,
    Sts_Check_In_Bank,
    Sts_Check_Out_Bank,
    Jam_Confirmed,
    Jam_Check_in_Base,
    Jam_Check_In_Client,
    Jam_Check_Out_Client,
    Jam_Check_Out_Base,
    Jam_Check_In_Bank,
    Jam_Check_Out_Bank,
    Nama,
    Alamat1,
    Alamat2,
    Alamat3,
    No_Polisi,
    Sts_Manifest,
    Status_Order
    FROM tbl_manifest_order_cd """+where
    return query

def getManifestCashPickup(where=""):
    query = """ SELECT
    Tanggal,
    Due_date,
    Jenis_Order,
    Pegawai,
    Driver,
    Security,
    NIP_Pegawai,
    SIM_Driver,
    No_Kta,
    Jenis_Kendaraan,
    Bank_Approved,
    PJPUR_Approved,
    Ref_Order,
    Ref_Mnf_Order,
    Cashp_id,
    Jam_Confirmed,
    Nama,
    Alamat1,
    Alamat2,
    Alamat3,
    No_Polisi,
    Sts_Manifest,
    Status_Order,
    Nominal
    FROM tbl_manifest_order_cpu """+where
    return query

def getManifestTitipanWarkat(where=""):
    query = """ SELECT
    Tanggal,
    Jenis_Order,
    Pegawai,
    Driver,
    Security,
    NIP_Pegawai,
    SIM_Driver,
    No_Kta,
    Jenis_Kendaraan,
    Bank_Approved,
    PJPUR_Approved,
    Ref_Order,
    Ref_Mnf_Order,
    Cashp_id,
    Sts_Confirmed,
    Sts_Check_in_Base,
    Sts_Check_in_Client,
    Sts_Check_Out_Client,
    Sts_Intransit,
    Sts_Check_Out_Base,
    Sts_Check_In_Bank,
    Sts_Check_Out_Bank,
    Jam_Confirmed,
    Jam_Check_in_Base,
    Jam_Check_In_Client,
    Jam_Check_Out_Client,
    Jam_Intransit,
    Jam_Check_Out_Base,
    Jam_Check_In_Bank,
    Jam_Check_Out_Bank,
    Nama,
    Alamat1,
    Alamat2,
    Alamat3,
    No_Polisi,
    Sts_Manifest,
    Status_Order,
    Jenis_Warkat,
    No_Warkat,
    Tanggal_Penarikan,
    Tanggal_Efektif,
    Bank_Penerbit,
    Nominal
    FROM tbl_manifest_order_tw """+where
    return query
    
def getKasKeluarCPC(where=""):
    query = """ SELECT
    id,
    Order_Date,
    Ref_Order,
    Due_Date,
    CIT_BY,
    Depot_ID,
    Pjpur,
    Denom,
    Currency,
    Type,
    Emisi,
    Lembar,
    Nominal,
    nominal_setuju,
    Kualitas,
    Total_Order,
    UserId,
    Bank_Approved,
    Status,
    Status_Order,
    Kode_Rcc,
    Kode_Depo,
    Atas_Beban
    FROM tbl_br_kas_keluar_delivery """+where
    return query
    
def getVaultCPC(where=""):
    query = """ SELECT 
    bank,
    pjpur,
    denom,
    emisi,
    kualitas, 
    SUM(pcs) AS pcs, 
    SUM(amount) AS amount 
    FROM tbl_saldo_khasanah_sorted_branch_trx WHERE 1=1 """+where+""" GROUP BY bank, pjpur,denom, emisi, kualitas """
    return query
    
def getVaultCD(where=""):
    query = """ SELECT 
    bank,
    pjpur,
    denom,
    SUM(pcs) AS pcs, 
    SUM(amount) AS amount 
    FROM tbl_saldo_khasanah_unsorted_branch_trx WHERE 1=1 """+where+""" GROUP BY bank, pjpur,denom """
    return query
    
def getKasKeluarCD(where=""):
    query = """ SELECT
    id,
    Order_Date,
    Due_Date,
    Ref_Order,
    CIT_BY,
    Depot_ID,
    Pjpur,
    Denom,
    Currency,
    Type,
    Emisi,
    Lembar,
    Nominal,
    Kualitas,
    Total_Order,
    UserId,
    Bank_Approved,
    Status,
    Status_Order,
    Kode_Rcc,
    Kode_Depo,
    Atas_Beban
    FROM tbl_br_kas_keluar_pickup """+where
    return query

def getManifestOrderKasKeluarCabang(where=""):
    query = """ SELECT
    Tanggal,
    Due_date,
    Jenis_Order,
    Pegawai,
    Driver,
    Security,
    NIP_Pegawai,
    SIM_Driver,
    No_Kta,
    Jenis_Kendaraan,
    Bank_Approved,
    PJPUR_Approved,
    Ref_Order,
    Ref_Mnf_Order,
    Cashp_id,
    Sts_Confirmed,
    Sts_Check_in_Base,
    `Sts_Check in Client`,
    `Sts_Check Out Client`,
    `Sts_Check Out Base`,
    Sts_Check_In_Bank,
    Sts_Check_Out_Bank,
    Jam_Confirmed,
    Jam_Check_in_Base,
    Jam_Check_In_Client,
    Jam_Check_Out_Client,
    Jam_Check_Out_Base,
    Jam_Check_In_Bank,
    Jam_Check_Out_Bank,
    Nama,
    Alamat1,
    Alamat2,
    Alamat3,
    No_Polisi,
    Sts_Manifest,
    Status_Order
    FROM tbl_manifest_order_kas_keluar_cabang """+where
    return query
def getManifestOrderKasKeluarPJPUR(where=""):
    query = """ SELECT
    id,
    tanggal,
    due_date,
    jenis_order,
    pegawai,
    driver,
    security,
    nip_pegawai,
    sim_driver,
    no_kta,
    jenis_kendaraan,
    bank_approved,
    pjpur_approved,
    ref_order,
    ref_mnf_order,
    cashp_id,
    sts_confirmed,
    sts_check_in_base,
    sts_check_in_client,
    sts_check_out_client,
    sts_check_out_base,
    sts_check_in_bank,
    sts_check_out_bank,
    jam_confirmed,
    jam_check_in_base,
    jam_check_in_client,
    jam_check_out_client,
    jam_check_out_base,
    jam_check_in_bank,
    jam_check_out_bank,
    nama,
    alamat1,
    alamat2,
    alamat3,
    no_polisi,
    sts_manifest,
    status_order
    from tbl_manifest_order_kas_keluar_pjpur WHERE 1=1 """+where
    return query

def getManifestOrderATM(where=""):
    query = """ SELECT
    id,
    Tanggal,
    Bank,
    PJPUR,
    Due_date,
    Referenc_Master,
    State_ID,
    CASHP_ID,
    Nominal,
    Lembar,
    Denom_id,
    Kode_Cassette,
    User_id,
    Sts_Cassette,
    User_svr,
    Type_Cassette,
    sts_isi,
    Emisi,
    Kualitas
    FROM tbl_isi_atm_c """+where
    return query

def getMappingAtm(where=""):
    query = """ SELECT
    id,
    tid,
    bank,
    denom,
    max_nominal,
    merk,
    kode_cabang,
    nama_cabang,
    depot_id

    FROM tbl_mapping_atm where 1=1 """+where
    return query
    
def getMappingPjpur(where=""):
    query = """ SELECT
    id,
    DEPOT_ID,
    KODE_RCC,
    KODE_DEPO,
    BANK,
    SERVICER

    FROM tbl_mapping_pjpur where 1=1 """+where
    return query
    
def getOtorisasi(where=""):
    query = """ SELECT
    id,
    menu,
    status,
    deskripsi,
    servicer,
    depot,
    date_start,
    date_end

    FROM tbl_master_setting where 1=1 """+where
    return query

def getManifestOrderCRM(where=""):
    query = """ SELECT
    id,
    Tanggal,
    Bank,
    PJPUR,
    Due_date,
    Referenc_Master,
    State_ID,
    CASHP_ID,
    Nominal,
    Lembar,
    Denom_id,
    Kode_Cassette,
    User_id,
    Sts_Cassette,
    User_svr,
    Type_Cassette,
    sts_isi,
    Emisi,
    Kualitas
    FROM tbl_isi_crm_c """+where
    return query
    
def getOtorisasiKordinator(where=""):
    query = """ SELECT
    kn.id,
    kn.kordinator_id,
    kn.anggota_id,
    kn.role,
    (SELECT depot_name FROM tbl_master_pjpur_pusat WHERE depot = kn.kordinator_id LIMIT 1) AS kordinator_name,
    (SELECT depot_name FROM tbl_master_pjpur_pusat WHERE depot = kn.anggota_id LIMIT 1) AS anggota_name,
    (SELECT bk.nama_cabang
     FROM tbl_master_pjpur_pusat pjp
     LEFT JOIN tbl_master_pjpur pj on pjp.depot = pj.depot
     LEFT JOIN tbl_master_bank bk on pj.sentra_kas=bk.kode_cabang
     WHERE pjp.depot = kn.anggota_id and bk.tipe='cabang_pooling' LIMIT 1) AS nama_cabang,
    (SELECT bk.kode_cabang
		 FROM tbl_master_pjpur_pusat pjp
     LEFT JOIN tbl_master_pjpur pj on pjp.depot = pj.depot
     LEFT JOIN tbl_master_bank bk on pj.sentra_kas=bk.kode_cabang
     WHERE pjp.depot = kn.anggota_id and bk.tipe='cabang_pooling' LIMIT 1) AS kode_cabang,
     (SELECT pjp.servicer
		 FROM tbl_master_pjpur_pusat pjp
     LEFT JOIN tbl_master_pjpur pj on pjp.depot = pj.depot
     LEFT JOIN tbl_master_bank bk on pj.sentra_kas=bk.kode_cabang
     WHERE pjp.depot = kn.anggota_id and bk.tipe='cabang_pooling' LIMIT 1) AS servicer,
     (SELECT pjp.servicer_name
		 FROM tbl_master_pjpur_pusat pjp
     LEFT JOIN tbl_master_pjpur pj on pjp.depot = pj.depot
     LEFT JOIN tbl_master_bank bk on pj.sentra_kas=bk.kode_cabang
     WHERE pjp.depot = kn.anggota_id and bk.tipe='cabang_pooling' LIMIT 1) AS servicer_name
    FROM tbl_kordinator kn 
    where 1=1 """+where
    return query    