

def getMasterAtm(where=""):
    query = """ SELECT
    Cashpoint_id,
    AlamatB1,
    Kode_Bank,
    Nama_Bank,
    Kode_Cabang,
    Nama_Cabang,
    Singkatan,
    AlamatB2,
    AlamatB3,
    Merk,
    Jenis,
    Denom,
    Lembar,
    Max_Nominal,
    AlamatA1,
    AlamatA2,
    AlamatA3,
    KodePosA,
    Depot_Id,
    Nama_Pjpur,
    Pjpur,
    AlamatP1,
    AlamatP2,
    AlamatP3
    FROM tbl_master_atm """+where
    return query

def getAutatm(where = ""):
    query = """ SELECT
    Due_Date,
    Tanggal,
    Cust_ID,
    FS_DEPOT_ID,
    CRNCY_ID,
    ACTN_ID,
    TOTAL_AMOUNT,
    Denom_Id,
    Kode_RCC,
    Kode_Depo,
    Jets_sts,
    Alokasi,
    funding_source,
    Ref_ATM,
    Pemenuhan,
    Uang_Angkut,
    Kurang_angkut,
    tanggal_pengambilan,
    sts_sortasi,
    Sts_Terima,
    Ref_Order,
    Mesin_Id



    FROM tbl_grp_aut_atm_dev """+where + " ORDER BY Tanggal DESC"
    return query
    
def getKasKeluar(where = ""):
    query = """ SELECT
    kka.Tanggal,
    kka.UserId,
    kka.Ref_Keluar,
    kka.Bank,
    kka.PJPUR,
    kka.Vault,
    kka.Tujuan,
    kka.Denom_Id,
    kka.Kualitas,
    kka.Emisi,
    kka.Lembar,
    kka.Nominal,
    kka.Sts_Kas,
    kka.PJPUR as depot_atm
    FROM tbl_kas_keluar_atm  kka"""+where + " ORDER BY Tanggal DESC"
    return query


def getMasterBank(where=""):
    query = """ SELECT
    kode_bank,
    nama_bank,
    kode_cabang,
    singkatan,
    nama_cabang,
    alamat1,
    alamat2,
    alamat3,
    kode_pos,
    telepon,
    email,
    tipe,
    id

    FROM tbl_master_bank """+where
    return query
    
def getMasterBankLock(where=""):
    query = """ SELECT
    kode_bank,
    nama_bank,
    kode_cabang,
    singkatan,
    nama_cabang,
    alamat1,
    alamat2,
    alamat3,
    kode_pos,
    telepon,
    email,
    tipe

    FROM tbl_master_bank """+where
    return query
    
def getMasterBankBank(where=""):
    query = """ SELECT
    MAX(kode_bank) as kode_bank,
    MAX(nama_bank) as nama_bank,
    MAX(kode_cabang) as kode_cabang,
    MAX(singkatan) as singkatan,
    MAX(nama_cabang) as nama_cabang,
    MAX(alamat1) as alamat1,
    MAX(alamat2) as alamat2,
    MAX(alamat3) as alamat3,
    MAX(kode_pos) as kode_pos,
    MAX(telepon) as telepon,
    MAX(email) as email,
    MAX(tipe) as tipe

    FROM tbl_master_bank GROUP BY kode_bank"""+where
    return query


def getMasterMesin(where=""):
    query = """ SELECT
    Cashpoint_id,
    Cashpoint_Name,
    Bank,
    Merk,
    Jenis,
    Denom,
    Lembar,
    Max_Nominal,
    Alamat1,
    Alamat2,
    Alamat3,
    Kode_Pos,
    Depot_Id,
    Date_status,
    Status,
    Id_atm_lama,
    Info1,
    Info2,
    Info3,
    Info4,
    Info5,
    Servicer,
    Sentra_kas,
    Tipe_merk,
    Depot

    FROM tbl_master_mesin """+where
    return query
    
def getMasterMesinLock(where=""):
    query = """ SELECT
    Cashpoint_id,
    Cashpoint_Name,
    Bank,
    Merk,
    Jenis,
    Denom,
    Lembar,
    Max_Nominal,
    Alamat1,
    Alamat2,
    Alamat3,
    Kode_Pos,
    Depot_Id,
    Date_status,
    Status,
    Id_atm_lama,
    Info1,
    Info2,
    Info3,
    Info4,
    Info5,
    Servicer,
    Sentra_kas,
    Tipe_merk,
    Depot

    FROM tbl_master_mesin """+where
    return query
    
def getMasterMesinCRMLock(where=""):
    query = """ SELECT
    Cashpoint_id,
    Cashpoint_Name,
    Bank,
    Merk,
    Jenis,
    Denom1,
    Denom2,
    Denom3,
    Denom4,
    Lembar1,
    Lembar2,
    Lembar3,
    Lembar4,
    Max_Nominal1,
    Max_Nominal2,
    Max_Nominal3,
    Max_Nominal4,
    Alamat1,
    Alamat2,
    Alamat3,
    Kode_Pos,
    Depot_Id,
    Date_status,
    Status,
    Id_atm_lama,
    Info1,
    Info2,
    Info3,
    Info4,
    Info5,
    Servicer,
    Sentra_kas,
    Tipe_merk,
    Depot

    FROM tbl_master_mesin_crm """+where
    return query    
    
def getMasterMesinTipeMerk(where=""):
    query = """ SELECT
    id,
    tipe_merk
    FROM tbl_tipe_merk """+where
    return query


def getMasterPjpur(where=""):
    query = """ SELECT
    depot_id,
    nama_pjpur,
    pjpur,
    alamat1,
    alamat2,
    alamat3,
    telepon,
    email,
    depot,
    bank,
    sentra_kas
    FROM tbl_master_pjpur """+where
    return query
    
def getMasterPjpurPusat(where=""):
    query = """ SELECT
    id,
    servicer,
    servicer_name,
    depot,
    depot_name,
    alamat
    FROM tbl_master_pjpur_pusat """+where
    return query
    
def getMasterPjpurPusatServicer(where=""):
    query = """ SELECT
    servicer,
    MAX(servicer_name) as servicer_name,
    MAX(depot) as depot,
    MAX(depot_name) as depot_name,
    MAX(alamat) as alamat
    FROM tbl_master_pjpur_pusat GROUP BY servicer  """+where
    return query

def getMasterOrderAtm(where = ""):
    query = """ SELECT
    Mesin_Id,
    Order_Date,
    Due_date,
    Ref_Order,
    Nama_Bank,
    Jenis,
    Alamat1,
    Alamat2,
    Alamat3,
    Kode_Pos,
    Mata_Uang,
    Denom,
    DEPOT_ID,
    Nama_Pjpur,
    Rekomendasi,
    Alasan,
    Nominal_Order,
    Nominal_Setuju,
    Kode_Rcc,
    Kode_Depo,
    Status_Order,
    Status,
    Userid,
    Bank_Approved,
    Pjpur_Approved,
    Keterangan,
    Lembar,
    Lembar1,
    Lembar2,
    Lembar_Setuju,
    Sumber_Dana,
    Sumber_Dana2,
    status_isi,
    keterangan_batal,
    servicer,
    id


    FROM tbl_master_order_atm """+where + " ORDER BY id DESC"
    return query
    
def getMasterOrderAtmManifest(where = ""):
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


    FROM tbl_manifest_order_atm """+where
    return query
    
def getMasterOrderCrmManifest(where = ""):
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


    FROM tbl_manifest_order_crm """+where
    return query
    
def getMasterOrderAtmManifestAlokasi(where = ""):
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


    FROM tbl_manifest_order_alokasi """+where
    return query
    
def getMasterOrderAtmManifestPengisianAlokasi(where = ""):
    query = """ SELECT 
    moa.Tanggal, 
    moa.Due_date,
    moa.Ref_Order,
    moa.Ref_Mnf_Order,
    moa.Pegawai,
    gad.TOTAL_AMOUNT,
    (SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS nip_pegawai,
    (SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS jabatan_pegawai,
    (SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS foto_pegawai,
    (SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS foto_iden_pegawai,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS no_kartu_identitas_pegawai,
     moa.Driver,
    (SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS nip_driver,
    (SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS jabatan_driver,
    (SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS foto_driver,
    (SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS foto_iden_driver,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS no_kartu_identitas_driver,
    moa.`Security`, moa.No_Kta,
    moa.Jenis_Kendaraan,
    moa.No_Polisi,moa.Nama AS sentra_kas,
    (SELECT nama FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS nama_supervisor,
    (SELECT nip FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS nip_supervisor,
    (SELECT jabatan FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS jabatan_supervisor,
    (SELECT image_data FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS foto_supervisor,
    (SELECT image_iden FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS foto_iden_supervisor,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS no_kartu_identitas_supervisor
     FROM 
    tbl_manifest_order_alokasi moa 
	 LEFT JOIN 
    tbl_manifest_peg pg ON moa.Pegawai = pg.nama 
    LEFT JOIN tbl_grp_aut_atm_dev gad ON gad.Ref_ATM = moa.Ref_order """+where
    return query

def getMasterOrderAtmManifestPengisianAlokasiPerRoute(where = "", GROUP=""):
    query = """ SELECT 
    moa.Tanggal, 
    moa.Due_date,
    moa.Ref_Order,
    moa.Ref_Mnf_Order,
    moa.Pegawai,
    gad.TOTAL_AMOUNT,
    (SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS nip_pegawai,
    (SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS jabatan_pegawai,
    (SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS foto_pegawai,
    (SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS foto_iden_pegawai,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS no_kartu_identitas_pegawai,
     moa.Driver,
    (SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS nip_driver,
    (SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS jabatan_driver,
    (SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS foto_driver,
    (SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS foto_iden_driver,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS no_kartu_identitas_driver,
    moa.`Security`, moa.No_Kta,
    moa.Jenis_Kendaraan,
    moa.No_Polisi,moa.Nama AS sentra_kas,
    (SELECT nama FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS nama_supervisor,
    (SELECT nip FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS nip_supervisor,
    (SELECT jabatan FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS jabatan_supervisor,
    (SELECT image_data FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS foto_supervisor,
    (SELECT image_iden FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS foto_iden_supervisor,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS no_kartu_identitas_supervisor
     FROM 
    tbl_manifest_order_alokasi moa 
	 LEFT JOIN 
    tbl_manifest_peg pg ON moa.Pegawai = pg.nama 
    LEFT JOIN tbl_grp_aut_atm_dev gad ON gad.Ref_ATM = moa.Ref_order """+where
    return query     
    
def getDetailMasterOrderAtmManifestPengisianAtm(where = ""):
    query = """ SELECT 
    moa.Tanggal, 
    moa.Due_date,
    moa.Ref_Order,
    moa.Ref_Mnf_Order,
    moa.Pegawai,
    mao.Nominal_Order,
    mao.Nominal_Setuju,
    (SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS nip_pegawai,
    (SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS jabatan_pegawai,
    (SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS foto_pegawai,
    (SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS foto_iden_pegawai,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS no_kartu_identitas_pegawai,
     moa.Driver,
    (SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS nip_driver,
    (SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS jabatan_driver,
    (SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS foto_driver,
    (SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS foto_iden_driver,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS no_kartu_identitas_driver,
    moa.`Security`, moa.No_Kta,
    moa.Jenis_Kendaraan,
    moa.No_Polisi,moa.Nama AS sentra_kas,
    (SELECT nama FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS nama_supervisor,
    (SELECT nip FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS nip_supervisor,
    (SELECT jabatan FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS jabatan_supervisor,
    (SELECT image_data FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS foto_supervisor,
    (SELECT image_iden FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS foto_iden_supervisor,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS no_kartu_identitas_supervisor,
    mao.Mesin_Id,
    moa.Nama
     FROM 
    tbl_manifest_order_atm moa 
	 LEFT JOIN 
    tbl_manifest_peg pg ON moa.Pegawai = pg.nama 
    LEFT JOIN 
    tbl_master_order_atm mao ON moa.Ref_Order = mao.Ref_Order """+where
    return query
def getDetailMasterOrderAtmManifestPengisianAtm(where="", GROUP=""):
    query = """SELECT 
    max(moa.Tanggal) AS Tanggal,
    max(moa.Due_date) AS Due_date,
    max(moa.Ref_Order) AS Ref_Order,
    max(moa.Ref_Mnf_Order) AS Ref_Mnf_Order,
    max(moa.Pegawai) AS Pegawai,
    sum(tiac.NOMINAL) AS Nominal_Order,
    sum(tiac.NOMINAL) AS Nominal_Setuju,
    MAX(lg.nama_depo) AS nama_depo,
    MAX((SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS nip_pegawai,
    MAX((SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS jabatan_pegawai,
    MAX((SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS foto_pegawai,
    MAX((SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS foto_iden_pegawai,
    MAX((SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS no_kartu_identitas_pegawai,
    max(moa.Driver) AS Driver,
    MAX((SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS nip_driver,
    MAX((SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS jabatan_driver,
    MAX((SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS foto_driver,
    MAX((SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS foto_iden_driver,
    MAX((SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS no_kartu_identitas_driver,
    max(moa.`Security`) AS Security, 
    max(moa.No_Kta) AS No_Kta,
    max(moa.Jenis_Kendaraan) AS Jenis_Kendaraan,
    max(moa.No_Polisi) AS No_Polisi,
    max(moa.Nama) AS sentra_kas,
    max((SELECT nama FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS nama_supervisor,
    max((SELECT nip FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS nip_supervisor,
    max((SELECT jabatan FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS jabatan_supervisor,
    max((SELECT image_data FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS foto_supervisor,
    max((SELECT image_iden FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS foto_iden_supervisor,
    max((SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS no_kartu_identitas_supervisor
    FROM 
    tbl_manifest_order_atm moa 
    LEFT JOIN 
    tbl_manifest_peg pg ON moa.Pegawai = pg.nama
    LEFT JOIN 
    tbl_master_order_atm mao ON moa.Ref_Order = mao.Ref_Order
    LEFT JOIN 
    tbl_isi_atm_c tiac ON mao.Ref_Order = tiac.Referenc_Master
    LEFT JOIN login lg ON mao.Userid = lg.userid""" + where +""" """+GROUP
    return query

def getDetailMasterOrderAtmManifestPengisianAtmKasKeluar(where = ""):
    query = """ SELECT 
    moa.Tanggal, 
    moa.Due_date,
    moa.Ref_Order,
    moa.Ref_Mnf_Order,
    moa.Pegawai,
    kka.Nominal,
    (SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS nip_pegawai,
    (SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS jabatan_pegawai,
    (SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS foto_pegawai,
    (SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS foto_iden_pegawai,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1) AS no_kartu_identitas_pegawai,
     moa.Driver,
    (SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS nip_driver,
    (SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS jabatan_driver,
    (SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS foto_driver,
    (SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS foto_iden_driver,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1) AS no_kartu_identitas_driver,
    moa.`Security`, moa.No_Kta,
    moa.Jenis_Kendaraan,
    moa.No_Polisi,moa.Nama AS sentra_kas,
    (SELECT nama FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS nama_supervisor,
    (SELECT nip FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS nip_supervisor,
    (SELECT jabatan FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS jabatan_supervisor,
    (SELECT image_data FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS foto_supervisor,
    (SELECT image_iden FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS foto_iden_supervisor,
    (SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) AS no_kartu_identitas_supervisor
     FROM 
    tbl_manifest_order_kas_keluar_pjpur moa 
	 LEFT JOIN 
    tbl_manifest_peg pg ON moa.Pegawai = pg.nama
    LEFT JOIN tbl_kas_keluar_atm kka ON kka.Ref_Keluar = moa.Ref_Order"""+where
    return query    

def getMasterOrderAtmManifestKasKeluar(where = ""):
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


    FROM tbl_manifest_order_kas_keluar_pjpur """+where
    return query    

def getMasterMesinCRM(where=""):
    query = """ SELECT
    Cashpoint_id,
    Cashpoint_Name,
    Bank,
    Merk,
    Jenis,
    Denom1,
    Denom2,
    Denom3,
    Denom4,
    Denom5,
    Lembar1,
    Lembar2,
    Lembar3,
    Lembar4,
    Lembar5,
    Max_Nominal1,
    Max_Nominal2,
    Max_Nominal3,
    Max_Nominal4,
    Max_Nominal5,
    Total,
    Alamat1,
    Alamat2,
    Alamat3,
    Kode_Pos,
    Depot_Id,
    Date_status,
    Status,
    Id_atm_lama,
    Info1,
    Info2,
    Info3,
    Info4,
    Info5,
    Servicer,
    Sentra_kas,
    Tipe_merk,
    Depot

    FROM tbl_master_mesin_crm """+where
    return query

def getMasterOrderCrm(where = ""):
    query = """ SELECT
    Mesin_Id,
    Order_Date,
    Due_date,
    Ref_Order,
    Nama_Bank,
    Jenis,
    Alamat1,
    Alamat2,
    Alamat3,
    Kode_Pos,
    Mata_Uang,
    DEPOT_ID,
    Nama_Pjpur,
    Denom1,
    Denom2,
    Denom3,
    Denom4,
    Lembar1,
    Lembar2,
    Lembar3,
    Lembar4,
    Nominal_Order1,
    Nominal_Order2,
    Nominal_Order3,
    Nominal_Order4,
    Nominal_Setuju1,
    Nominal_Setuju2,
    Nominal_Setuju3,
    Nominal_Setuju4,
    Kode_Rcc,
    Kode_Depo,
    Status_Order,
    Status,
    Userid,
    Bank_Approved,
    Pjpur_Approved

    FROM tbl_master_order_crm """+where
    return query

def getAlokasiJetsNet(where = ""):
    query = """ SELECT
    Due_Date,
    Tanggal,
    Cust_ID,
    FS_DEPOT_ID,
    CRNCY_ID,
    ACTN_ID,
    TOTAL_AMOUNT,
    Denom_Id,
    Kode_RCC,
    Kode_Depo,
    Jets_sts,
    Alokasi,
    funding_source,
    Ref_ATM,
    Pemenuhan,
    Uang_Angkut,
    Kurang_angkut

    FROM tbl_grp_aut_atm """+where
    return query

def getManifestAlokasi(where = ""):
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
    FROM tbl_manifest_order_alokasi """+where
    return query

def getDataManifestAlokasi(where = ""):
    query = """
    SELECT ga.Due_Date, ga.FS_DEPOT_ID, mo.Mesin_Id, mm.Alamat1, mm.Alamat2, mm.Alamat3 FROM tbl_grp_aut_atm ga
    JOIN tbl_master_order_atm mo ON mo.DEPOT_ID = ga.FS_DEPOT_ID AND mo.Due_date = ga.Due_Date
    JOIN tbl_master_mesin mm ON mm.Cashpoint_id = mo.Mesin_Id """ + where
    return query

def getDataCabangManifest(where =""):
    query = """
    SELECT * FROM tbl_master_bank mb 
    JOIN tbl_cabang_pooling cp 
    ON cp.Kode_Cabang = mb.Kode_Cabang
    """ + where
    
    return query

def getMasterCabangPooling(where =""):
    query = """
    SELECT id, mb.kode_bank, mb.nama_bank,  kd_rcc, mb.nama_cabang AS nama_cabang_pooling, kd_depo, mb2.nama_cabang AS nama_cabang, cp.depot_id, mpj.nama_pjpur, mpj.pjpur FROM tbl_cabang_pooling cp 
    JOIN tbl_master_bank mb
    ON cp.kd_rcc = mb.kode_cabang AND mb.tipe = "cabang_pooling"
    JOIN tbl_master_bank mb2 ON cp.kd_depo = mb2.kode_cabang AND mb2.tipe = "cabang"
    JOIN tbl_master_pjpur mpj ON mpj.depot_id = cp.depot_id where 1=1 
    """+ where
    return query
    
def getSentraKas(where = ""):
    query = """
    SELECT 
    count(ms.Depot_Id) AS depot_id,
	max(ms.Cashpoint_id) AS cashpoint_id,
	max(ms.Cashpoint_Name) AS cashpoint_name, 
    max(mb.nama_cabang) AS nama_cabang, 
	max(mb.alamat1) AS alamat1,
	max(mb.alamat2) AS alamat2 ,
	max(mb.alamat3) AS alamat3
	FROM  tbl_master_mesin ms
    JOIN tbl_master_bank mb on ms.sentra_kas = mb.kode_cabang
    WHERE 1=1
    """ + where
    return query    

def getCashpoint(where = ""):
    query = """
    SELECT 
    ms.Cashpoint_id,
    ms.Cashpoint_Name,
    ms.Alamat1,
    ms.Alamat2,
    ms.Alamat3,
    ms.Sentra_kas,
    ms.Servicer,
    moa.Ref_Order
	FROM  tbl_master_mesin ms
	JOIN tbl_master_bank mb on ms.sentra_kas = mb.kode_cabang
	JOIN tbl_master_order_atm moa ON ms.Cashpoint_id=moa.Mesin_Id
	WHERE 1=1 
    """ + where
    return query  
    
def getSentraKasCRM(where = ""):
    query = """
    SELECT 
    count(ms.Depot_Id) AS depot_id,
	max(ms.Cashpoint_id) AS cashpoint_id,
	max(ms.Cashpoint_Name) AS cashpoint_name, 
    max(mb.nama_cabang) AS nama_cabang, 
	max(mb.alamat1) AS alamat1,
	max(mb.alamat2) AS alamat2 ,
	max(mb.alamat3) AS alamat3
	FROM  tbl_master_mesin_crm ms
    JOIN tbl_master_bank mb on ms.sentra_kas = mb.kode_cabang
    WHERE 1=1
    """ + where
    return query    

def getCashpointCRM(where = ""):
    query = """
    SELECT 
    ms.Cashpoint_id,
    ms.Cashpoint_Name,
    ms.Alamat1,
    ms.Alamat2,
    ms.Alamat3,
    ms.Sentra_kas,
    ms.Servicer,
    moa.Ref_Order
	FROM  tbl_master_mesin_crm ms
	JOIN tbl_master_bank mb on ms.sentra_kas = mb.kode_cabang
	JOIN tbl_master_order_crm moa ON ms.Cashpoint_id=moa.Mesin_Id
	WHERE 1=1 
    """ + where
    return query
    
def getIsiATM(where = ""):
    query = """
    SELECT tiac.Referenc_Master , 
    SUM(tiac.LEMBAR) as lembar, 
    SUM(tiac.NOMINAL) as nominal_order,
    SUM(tiac.NOMINAL) as nominal_setuju,
    max(moa.Order_Date) AS Order_Date, 
    max(moa.Ref_Order) AS Ref_Order, 
    max(moa.Mata_Uang) AS Mata_Uang,
    MAX(moa.Denom) AS Denom,
    MAX(moa.status_isi) AS status_isi,
    MAX(moa.Status_Order) AS Status_Order,
    MAX(moa.`Status`) AS Status,
    MAX(moa.DEPOT_ID) AS DEPOT_ID
    FROM tbl_isi_atm_c tiac 
    JOIN tbl_master_order_atm moa ON tiac.Referenc_Master=moa.Ref_Order
    GROUP BY tiac.Referenc_Master
    """ + where
    return query  
    
def getIsiCRM(where = ""):
    query = """
    SELECT tiac.Referenc_Master , 
    SUM(tiac.LEMBAR1) as lembar1, 
    SUM(tiac.LEMBAR2) as lembar2, 
    SUM(tiac.LEMBAR3) as lembar3, 
    SUM(tiac.LEMBAR4) as lembar4, 
    SUM(tiac.NOMINAL1) as nominal_order1,
    SUM(tiac.NOMINAL2) as nominal_order2,
    SUM(tiac.NOMINAL3) as nominal_order3,
    SUM(tiac.NOMINAL4) as nominal_order4,
    SUM(tiac.NOMINAL1) as nominal_setuju1,
    SUM(tiac.NOMINAL2) as nominal_setuju2,
    SUM(tiac.NOMINAL3) as nominal_setuju3,
    SUM(tiac.NOMINAL4) as nominal_setuju4,
    max(moa.Order_Date) AS Order_Date, 
    max(moa.Ref_Order) AS Ref_Order, 
    max(moa.Mata_Uang) AS Mata_Uang,
    MAX(moa.Denom1) AS Denom,
    MAX(moa.status_isi) AS status_isi,
    MAX(moa.Status_Order) AS Status_Order,
    MAX(moa.`Status`) AS Status,
    MAX(moa.DEPOT_ID) AS DEPOT_ID
    FROM tbl_isi_crm_c tiac 
    JOIN tbl_master_order_crm moa ON tiac.Referenc_Master=moa.Ref_Order
    GROUP BY tiac.Referenc_Master
    """ + where
    return query  


def getRoute(where = ""):
    query = """
    SELECT 
    tmr.id,
    tmr.depot_id,
    tmr.servicer,
    tmr.custody,
    tmr.driver,
    tmr.kendaraan,
    tmr.`security`,
    tmr.nip_security,
    tmr.route_name,
    tmr.custody2
    FROM tbl_master_route tmr where 1=1
    """ + where
    return query  

def getDetailkaskeluar(where = ""):
    query = """ SELECT
    Tanggal,
    UserId,
    Ref_Keluar,
    Bank,
    PJPUR,
    Vault,
    Tujuan,
    Denom_Id,
    Kualitas,
    Emisi,
    Lembar,
    Nominal,
    Sts_Kas


    FROM tbl_kas_keluar_atm """+where
    return query
    
def getPegawai(where = ""):
    query = """
    SELECT 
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
    role
	FROM  tbl_manifest_peg
    WHERE 1=1 
    """ + where
    return query      
    
def getKendaraan(where = ""):
    query = """
    SELECT 
    id,
    depot,
    no_polisi,
    tahun_kendaraan,
    jenis_kendaraan,
    tgl_akhir_stnk,
    image_kendaraan,
    status_kendaraan
	FROM  tbl_manifest_kendaraan
    WHERE 1=1 
    """ + where
    return query     
    
def getDetailMasterOrderAtmManifestPengisianAtmPerRoute(where="", GROUP=""):
    query = """SELECT 
    max(moa.Tanggal) AS Tanggal,
    max(moa.Due_date) AS Due_date,
    max(moa.Ref_Order) AS Ref_Order,
    max(moa.Ref_Mnf_Order) AS Ref_Mnf_Order,
    max(moa.Pegawai) AS Pegawai,
    sum(tiac.NOMINAL) AS Nominal_Order,
    sum(tiac.NOMINAL) AS Nominal_Setuju,
    MAX(lg.nama_depo) AS nama_depo,
    MAX((SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS nip_pegawai,
    MAX((SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS jabatan_pegawai,
    MAX((SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS foto_pegawai,
    MAX((SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS foto_iden_pegawai,
    MAX((SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Pegawai LIMIT 1)) AS no_kartu_identitas_pegawai,
    max(moa.Driver) AS Driver,
    MAX((SELECT nip FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS nip_driver,
    MAX((SELECT jabatan FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS jabatan_driver,
    MAX((SELECT image_data FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS foto_driver,
    MAX((SELECT image_iden FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS foto_iden_driver,
    MAX((SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE nama = moa.Driver LIMIT 1)) AS no_kartu_identitas_driver,
    max(moa.`Security`) AS Security, 
    max(moa.No_Kta) AS No_Kta,
    max(moa.Jenis_Kendaraan) AS Jenis_Kendaraan,
    max(moa.No_Polisi) AS No_Polisi,
    max(moa.Nama) AS sentra_kas,
    max((SELECT nama FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS nama_supervisor,
    max((SELECT nip FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS nip_supervisor,
    max((SELECT jabatan FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS jabatan_supervisor,
    max((SELECT image_data FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS foto_supervisor,
    max((SELECT image_iden FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS foto_iden_supervisor,
    max((SELECT no_kartu_identitas FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1)) AS no_kartu_identitas_supervisor,
    max(mao.Mesin_Id) AS TID,
    max(moa.Alamat1) AS Alamat1,
    max(moa.Alamat2) AS Alamat2,
    max(moa.Alamat3) AS Alamat3,
    max(moa.Nama) AS Nama,
    max(moa.nomor_surat) AS nomor_surat
    
    FROM 
    tbl_manifest_order_atm moa 
    LEFT JOIN 
    tbl_manifest_peg pg ON moa.Pegawai = pg.nama
    LEFT JOIN 
    tbl_master_order_atm mao ON moa.Ref_Order = mao.Ref_Order
    LEFT JOIN 
    tbl_isi_atm_c tiac ON mao.Ref_Order = tiac.Referenc_Master
    LEFT JOIN login lg ON mao.Userid = lg.userid""" + where +""" """+GROUP
    return query
    
def getDetailSuratTugas(where=""):
    query = """
    -- ===================== BAGIAN ATM =====================
    SELECT 
    MAX(moa.Tanggal) AS Tanggal,
    MAX(moa.Due_date) AS Due_date,
    MAX(moa.Ref_Order) AS Ref_Order,
    MAX(moa.Ref_Mnf_Order) AS Ref_Mnf_Order,
    MAX(moa.Pegawai) AS Pegawai,
    SUM(tiac.NOMINAL) AS Nominal_Order,
    NULL AS Nominal_Order1,
    NULL AS Nominal_Order2,
    NULL AS Nominal_Order3,
    NULL AS Nominal_Order4,
    SUM(tiac.NOMINAL) AS Nominal_Setuju,
    NULL AS Nominal_Setuju1,
    NULL AS Nominal_Setuju2,
    NULL AS Nominal_Setuju3,
    NULL AS Nominal_Setuju4,
    MAX(lg.nama_depo) AS nama_depo,

    MAX(pg.nip) AS nip_pegawai,
    MAX(pg.jabatan) AS jabatan_pegawai,
    MAX(pg.image_data) AS foto_pegawai,
    MAX(pg.image_iden) AS foto_iden_pegawai,
    MAX(pg.no_kartu_identitas) AS no_kartu_identitas_pegawai,

    MAX(pg_driver.nip) AS nip_driver,
    MAX(pg_driver.jabatan) AS jabatan_driver,
    MAX(pg_driver.image_data) AS foto_driver,
    MAX(pg_driver.image_iden) AS foto_iden_driver,
    MAX(pg_driver.no_kartu_identitas) AS no_kartu_identitas_driver,

    MAX(moa.Driver) AS Driver,
    MAX(moa.Security) AS Security,
    MAX(moa.No_Kta) AS No_Kta,
    MAX(moa.Jenis_Kendaraan) AS Jenis_Kendaraan,
    MAX(moa.No_Polisi) AS No_Polisi,
    MAX(moa.Nama) AS sentra_kas,

    MAX(pg_spv.nama) AS nama_supervisor,
    MAX(pg_spv.nip) AS nip_supervisor,
    MAX(pg_spv.jabatan) AS jabatan_supervisor,
    MAX(pg_spv.image_data) AS foto_supervisor,
    MAX(pg_spv.image_iden) AS foto_iden_supervisor,
    MAX(pg_spv.no_kartu_identitas) AS no_kartu_identitas_supervisor,

    MAX(mao.Mesin_Id) AS TID,
    MAX(moa.Alamat1) AS Alamat1,
    MAX(moa.Alamat2) AS Alamat2,
    MAX(moa.Alamat3) AS Alamat3,
    MAX(moa.Nama) AS Nama,
    MAX(moa.route) AS route

    FROM 
        tbl_manifest_order_atm moa 
    LEFT JOIN 
        tbl_master_order_atm mao ON moa.Ref_Order = mao.Ref_Order
    LEFT JOIN 
        tbl_isi_atm_c tiac ON mao.Ref_Order = tiac.Referenc_Master
    LEFT JOIN 
        tbl_manifest_peg pg ON moa.Pegawai = pg.nama
    LEFT JOIN 
        tbl_manifest_peg pg_driver ON moa.Driver = pg_driver.nama
    LEFT JOIN 
        (SELECT * FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) pg_spv ON 1=1
    LEFT JOIN 
        login lg ON mao.Userid = lg.userid

    GROUP BY 
        moa.Ref_Order

    UNION ALL

    -- ===================== BAGIAN CRM =====================
    SELECT 
    MAX(moac.Tanggal) AS Tanggal,
    MAX(moac.Due_date) AS Due_date,
    MAX(moac.Ref_Order) AS Ref_Order,
    MAX(moac.Ref_Mnf_Order) AS Ref_Mnf_Order,
    MAX(moac.Pegawai) AS Pegawai,
    NULL AS Nominal_Order,
    SUM(ticc.NOMINAL1) AS Nominal_Order1,
    SUM(ticc.NOMINAL2) AS Nominal_Order2,
    SUM(ticc.NOMINAL3) AS Nominal_Order3,
    SUM(ticc.NOMINAL4) AS Nominal_Order4,
    NULL AS Nominal_Setuju,
    SUM(ticc.NOMINAL1) AS Nominal_Setuju1,
    SUM(ticc.NOMINAL2) AS Nominal_Setuju2,
    SUM(ticc.NOMINAL3) AS Nominal_Setuju3,
    SUM(ticc.NOMINAL4) AS Nominal_Setuju4,
    MAX(lg.nama_depo) AS nama_depo,

    MAX(pg.nip) AS nip_pegawai,
    MAX(pg.jabatan) AS jabatan_pegawai,
    MAX(pg.image_data) AS foto_pegawai,
    MAX(pg.image_iden) AS foto_iden_pegawai,
    MAX(pg.no_kartu_identitas) AS no_kartu_identitas_pegawai,

    MAX(pg_driver.nip) AS nip_driver,
    MAX(pg_driver.jabatan) AS jabatan_driver,
    MAX(pg_driver.image_data) AS foto_driver,
    MAX(pg_driver.image_iden) AS foto_iden_driver,
    MAX(pg_driver.no_kartu_identitas) AS no_kartu_identitas_driver,

    MAX(moac.Driver) AS Driver,
    MAX(moac.Security) AS Security,
    MAX(moac.No_Kta) AS No_Kta,
    MAX(moac.Jenis_Kendaraan) AS Jenis_Kendaraan,
    MAX(moac.No_Polisi) AS No_Polisi,
    MAX(moac.Nama) AS sentra_kas,

    MAX(pg_spv.nama) AS nama_supervisor,
    MAX(pg_spv.nip) AS nip_supervisor,
    MAX(pg_spv.jabatan) AS jabatan_supervisor,
    MAX(pg_spv.image_data) AS foto_supervisor,
    MAX(pg_spv.image_iden) AS foto_iden_supervisor,
    MAX(pg_spv.no_kartu_identitas) AS no_kartu_identitas_supervisor,

    MAX(mac.Mesin_Id) AS TID,
    MAX(moac.Alamat1) AS Alamat1,
    MAX(moac.Alamat2) AS Alamat2,
    MAX(moac.Alamat3) AS Alamat3,
    MAX(moac.Nama) AS Nama,
    MAX(moac.route) AS route

    FROM 
        tbl_manifest_order_crm moac 
    LEFT JOIN 
        tbl_master_order_crm mac ON moac.Ref_Order = mac.Ref_Order
    LEFT JOIN 
        tbl_isi_crm_c ticc ON moac.Ref_Mnf_Order = ticc.Referenc_Master
    LEFT JOIN 
        tbl_manifest_peg pg ON moac.Pegawai = pg.nama
    LEFT JOIN 
        tbl_manifest_peg pg_driver ON moac.Driver = pg_driver.nama
    LEFT JOIN 
        (SELECT * FROM tbl_manifest_peg WHERE jabatan = 'SUPERVISOR' LIMIT 1) pg_spv ON 1=1
    LEFT JOIN 
        login lg ON mac.Userid = lg.userid

    """ + where
    return query
    
    
def getMasterDaftarBank(where=""):
    query = """ SELECT
    Kode_Bank,
    Nama_Bank,
    Kode_Kliring

    FROM tbl_bank """+where
    return query