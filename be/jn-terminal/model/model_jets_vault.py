def getSaldoKhasanah(where = ""):
    query = """ SELECT
    DENOM,
    TYPE,
    GOOD,
    PCS_G,
    MEDIUM,
    PCS_M,
    BAD,
    PCS_B,
    DEPT1_ID,
    CRNCY_ID,
    VAULT_ID,
    TANGGAL,
    KD_REGIONAL,
    KD_KANCAKO

    FROM tbl_saldo_khasanah """+where
    return query

def getBRKasKeluar(where = ""):
    query = """ SELECT
    id,
    Order_Date,
    Ref_Order,
    Kode_Cabang_Asal,
    Nama_Cabang_Asal,
    Kode_Cabang_Tujuan,
    Nama_Cabang_Tujuan,
    CIT_BY,
    Depot_ID,
    Pjpur,
    Denom,
    Currency,
    Type,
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
    FROM tbl_br_kas_keluar_bb """+where
    return query

def getVaultPegawai(where = ""):
    query = """ SELECT
    Kode_Cabang,
    Nama_Cabang,
    NIK,
    Nama_Pegawai,
    Jabatan,
    Status_Pegawai,
    Kehadiran
    FROM tbl_br_db_peg """+where
    return query

def getHeadtoTeller(where = ""):
    query = """ SELECT
    Tanggal,
    Ref_Order,
    Kode_Cabang,
    Nama_Cabang,
    Nama_Head_Teller,
    Nama_Teller,
    Currency,
    Denom,
    Type,
    Lembar,
    Nominal,
    Kualitas,
    Userid,
    Status,
    Status_Order,
    Bank_Approved
    FROM tbl_br_ht2t """+where
    return query

def getTarikUangTunai(where = ""):
    query = """ SELECT
    Order_Date,
    Due_Date,
    Ref_Order,
    Kode_Mata_Uang,
    Kocab_Pooling,
    Nama_Cab_Pooling,
    Kode_Cabang,
    Nama_Cabang,
    Denom,
    Type,
    Lembar,
    Nominal,
    Kualitas,
    Total_Order,
    Status_Tarik,
    UserId,
    Status,
    Status_Order,
    PC_Approved,
    Kode_Rcc,
    Kode_Depo,
    Cut_Off_Time,
    CIT_BY,
    Depot_ID,
    Pjpur,
    Atas_Beban
    FROM tbl_br_tarik_uang_tunai """+where
    return query

def getMnfKend(where = ""):
    query = """ SELECT
    Depot,
    No_Polisi,
    Tahun_Kendaraan,
    Jenis_Kendaraan,
    Tgl_akhir_STNK,
    Image_Kendaraan,
    Status_Kendaraan
    FROM tbl_br_mnf_kend """+where
    return query

def getMnfPeg(where = ""):
    query = """ SELECT
    Depot,
    Nama,
    NIP,
    HandPhone,
    Jabatan,
    Identitas,
    No_Kartu_Identitas,
    Image_Data,
    Image_Iden,
    Aktivitas,
    Status_Peg

    FROM tbl_br_mnf_peg """+where
    return query

def getMnfOrderKK(where = ""):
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
        `Sts_Check in Client`,
        `Sts_Check Out Client`,
        Sts_Check_Out_Base,
        Sts_Check_In_Bank,
        Sts_Check_Out_Bank,
        Jam_Confirmed,
        Jam_Check_in_Base,
        Jam_Check_In_Client,
        Jam_Check_Out_Client,
        Jam_Check_Out_Base,
        Jam_Check_In_Bank,
        Jam_Check_Out_Bank,
        No_Polisi,
        Sts_Manifest,
        Status_Order,
        Kode_Cabang_Asal,
        Nama_Cabang_Asal,
        Kode_Cabang_Tujuan,
        Nama_Cabang_Tujuan,
        Depot_Id,
        Pjpur
    FROM tbl_br_mnf_order_kk """+where
    return query

def getKasKeluarPool(where = ""):
    query = """ SELECT
    Order_Date,
    Ref_Order,
    Kode_Cabang_Asal,
    Nama_Cabang_Asal,
    Kode_Cabang_Pooling,
    Nama_Cabang_Pooling,
    CIT_BY,
    Depot_ID,
    Pjpur,
    Denom,
    Currency,
    Type,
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
    FROM tbl_br_kas_keluar_pool """+where
    return query
