<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<style>
.p-5 {
    padding: 1rem !important;
}
{
    border-collapse: collapse;
    width: 100%;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

 th, #dashboard td {
    border: 1px solid #ddd;
    text-align: center;
    padding: 10px;
  }

 th {
    background-color: #4CAF50;
    color: white;
    font-weight: bold;
  }

   tr:nth-child(even) {
    background-color: #f2f2f2;
  }

   tr:hover {
    background-color: #e0e0e0;
  }

   td {
    font-size: 14px;
  }

   td:first-child {
    font-weight: bold;
  }

  .card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  .card-body {
    padding: 10px;
  }

  .btn-outline-light {
    border-color: #4CAF50;
    color: #4CAF50;
  }

  .btn-outline-light:hover {
    background-color: #4CAF50;
    color: white;
  }

</style>

<?php


$dt = json_decode($dashboard);
$table_data = $dt->data;

$pengisian_atm                          = $table_data[0]->pengisian_atm;
$alokasi_uang_tunai                     = $table_data[1]->alokasi_uang_tunai;
$kas_keluar                             = $table_data[2]->kas_keluar;
$pengisian_crm                          = $table_data[3]->pengisian_crm;


$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
$kd_depo = $this->session->userdata('kd_depo');
$depot_id = $this->session->userdata('depot_atm');
// var_dump($depot_id);
// exit;

?>


			
<!-- Layout content-->
<div id="layoutDrawer_content">

<main>
    
    <!-- Main dashboard content-->
    <div class="container p-5 ">
        <div class="row justify-content-between align-items-center mb-4">
            <div class="col flex-shrink-0 mb-md-0 pb-5 py-3">
                <h1 class="display-4 mb-0">Dashboard</h1>
            </div>
        </div>
        
                                        <!-- Colored status cards-->
        <div class="row row-cols-md-7 g-3 d-flex justify-content-center align-items-center">
            
            
            
            <div class="col col-lg-2 align-self-center">
                <div class="card card-raised  border-start border-info  border-4">
                    <div class="card-body p-0">
                        <div class="card-body px-1 d-flex flex-column justify-content-center">
                            <div class="me-2">
                            <div class="text-center text-black"><a style='font-size:15px;color:black' >Alokasi Uang Tunai</a></div>
                                
                            </div>
                            
                        </div>
                        <div class="card-text">
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php $posisi ?>'>
							
                            <button class="btn btn-outline-dark btn-sm p-0" title='Detail' disabled>
                            <div class="card-body p-0" style="min-width: 70px; background-color: #000000">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->order_layanan);
                                            echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h" style:"background-color: #000000">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Detail' disabled >
                            <div class="card-body p-0" style="min-width: 70px; background-color: #000000">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->order_layanan);
                                            echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='TERIMA_ORDER'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
							<input name='initial' id='initial' type='hidden' value='TOD : Terima Order'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->terima_order);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='MANIFEST'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->manifest);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>MNF</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT BASE'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->check_out_base);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->check_in_bank);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CBK</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <!-- <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($alokasi_uang_tunai->in_transit);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div> -->
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->in_transit);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>INT</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CLOSED'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->check_in_base);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            



                                        <!-- Colored status cards-->
            <div class="row row-cols-md-7 g-3 d-flex justify-content-center align-items-center">
            <div class="col col-lg-2 align-self-center">
                <div class="card card-raised  border-start border-warning  border-4">
                    <div class="card-body p-1">
                        <div class="card-body px-2 d-flex flex-column justify-content-center">
                            <div class="me-2">
                            <div class="text-center text-black"><a style='font-size:15px;color:black' >Pengisian ATM</a></div>
                                
                            </div>
                            
                        </div>
                        <div class="card-text">
                            
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail' >
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->order_pengisian_atm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>OPA</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='APPROVED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->persetujuan_bank);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>PBK</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='APPROVED2'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->terima_order);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='RECEIVED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->manifest);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>MNF</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT BASE'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->check_out_base);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->check_in_atm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIA</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <!-- <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT ATM'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->check_out_atm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COA</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div> -->
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->in_transit);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>INT</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CLOSED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->check_in_base);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>

            <!-- <div class="row row-cols-md-7 g-3 d-flex justify-content-center align-items-center"> -->

			<!-- CRM -->
			
                                        <!-- Colored status cards-->
            <div class="row row-cols-md-7 g-3 d-flex justify-content-center align-items-center">
            <div class="col col-lg-2 align-self-center">
                <div class="card card-raised  border-start border-warning  border-4">
                    <div class="card-body p-1">
                        <div class="card-body px-2 d-flex flex-column justify-content-center">
                            <div class="me-2">
                            <div class="text-center text-black"><a style='font-size:15px;color:black' >Pengisian CRM</a></div>
                                
                            </div>
                            
                        </div>
                        <div class="card-text">
                            
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail' >
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_crm->order_pengisian_crm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>OPC</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='APPROVED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_crm->persetujuan_bank_crm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>PBK</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='APPROVED2'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_crm->terima_order_crm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='RECEIVED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_crm->manifest_crm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>MNF</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT BASE'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_crm->check_out_base_crm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_crm->check_in_crm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIA</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <!-- <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT ATM'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->check_out_atm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COA</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div> -->
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_crm->in_transit_crm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>INT</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CLOSED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_crm->check_in_base_crm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>

            <div class="row row-cols-md-7 g-3 d-flex justify-content-center align-items-center">
            <!-- CRM -->
            
            
            <div class="col col-lg-2 align-self-center">
                <div class="card card-raised  border-start border-info  border-4">
                    <div class="card-body p-0">
                        <div class="card-body px-1 d-flex flex-column justify-content-center">
                            <div class="me-2">
                            <div class="text-center text-black"><a style='font-size:15px;color:black' >Kas Keluar</a></div>
                                
                            </div>
                            
                        </div>
                        <div class="card-text">
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Detail' disabled>
                            <div class="card-body p-0" style="min-width: 70px; background-color: #000000">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->order_layanan);
                                            echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h" style:"background-color: #000000">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Detail' disabled >
                            <div class="card-body p-0" style="min-width: 70px; background-color: #000000">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->order_layanan);
                                            echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='TERIMA_ORDER'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->terima_order);
                                            // echo "0";
                                            ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='MANIFEST'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->manifest);
                                            // echo "0";?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>MNF</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT BASE'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->check_out_base)
                                            // echo "0";;
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->check_in_bank);
                                            // echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CBK</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <!-- <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->in_transit);
                                            // echo "0";
                                            ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div> -->
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->in_transit);   
                                            // echo "0";
                                            ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>INT</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CLOSED'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->check_in_base);
                                            // echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            


      <!-- Colored status cards
      <div class="row gx-5">
	  
	   <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Vault </a></div>
                                                <div class="display-5 text-black">IDR <?php 
												
												$v = isset($table_data[0]->RETAIL_VAULT) ? $table_data[0]->RETAIL_VAULT : 0;
												echo number_format($v);
												
												?></div>
                                                
                                            </div>
                                           
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
		
		
	  <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Vault </a></div>
                                                <div class="display-5 text-black">IDR <?php

												$v = isset($table_data[0]->BRANCH_VAULT) ? $table_data[0]->BRANCH_VAULT : 0;
												echo number_format($v);
												
												//echo number_format($table_data[0]->BRANCH_VAULT)

												?></div>
                                                
                                            </div>
                                           
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
		  <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Vault </a> </div>
                                                <div class="display-5 text-black">IDR <?php

												echo number_format($table_data[0]->RETAIL_VAULT + $table_data[0]->BRANCH_VAULT )


												?></div>
                                                
                                            </div>
                                           
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
                         
                        
                          

                        </div>
                
      <!-- Colored status cards
      <div class="row gx-5">
                          
          
                            <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Selisih</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_SELISIH) ?> </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
							
							  <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Selisih</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->BRANCH_SELISIH) ?> </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
							
							  <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Selisih</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_SELISIH+ $table_data[0]->BRANCH_SELISIH ) ?> </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div> -->
                        

      <!-- Colored status cards-->
      <!-- <div class="row gx-5">
                            <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Kas Keluar</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_KAS_KELUAR) ?> </div>
                                               
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
						  
						  
						    <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Kas Keluar</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->BRANCH_KAS_KELUAR) ?> </div>
                                               
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
						  
						  
						    <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Kas Keluar</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->BRANCH_KAS_KELUAR+$table_data[0]->RETAIL_KAS_KELUAR) ?> </div>
                                               
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
                        
                          

                        </div> -->
                            
                         <!-- Colored status cards-->
                        <!-- <div class="row gx-5">
                            
							
							
							<div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised  border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black' >Kas Masuk</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_KAS_MASUK) ?></div>
                                             
                                            </div>
                                          
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                           
						   <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised  border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black' >Kas Masuk</a> </div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->BRANCH_KAS_MASUK) ?></div>
                                             
                                            </div>
                                          
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							<div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised  border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black' >Kas Masuk</a> </div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_KAS_MASUK+$table_data[0]->BRANCH_KAS_MASUK) ?></div>
                                             
                                            </div>
                                          
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
                           
                            
                   
                   
                          

                        </div> -->
                        <div class="container">
                            <div class="card d-flex m-4 mt-5 mx-auto" style="width: 65%;">
                <div class="card-body p-2">
                    <div class="row">
                        <div class="col">
                            <a style='font-size:12px;color:black'>OPA = Order Pengisian ATM</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>COB = Check Out Base</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>COA = Check Out ATM</a>
                        </div>
						 <div class="col">
                            <a style='font-size:12px;color:black'>CIA = Check In ATM</a>
                        </div>

                        <div class="w-100"></div>

                        <div class="col">
                            <a style='font-size:12px;color:black'>PBK = Persetujuan Bank</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>CBK = Check In Bank</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>INT = In Transit</a>
                        </div>
						<div class="col">
                            <a style='font-size:12px;color:black'>OPC = Order Pengisian CRM</a>
                        </div>

                        <div class="w-100"></div>

                        <div class="col">
                            <a style='font-size:12px;color:black'>TOD = Terima Order</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>CIB = Check In Base</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>MNF = Manifest</a>
                        </div>
						<div class="col">
                            <a style='font-size:12px;color:black'></a>
                        </div>

                        <div class="w-100"></div>
                        
                        
                        

                        </div>
                    </div>
                </div>
                            
                        </div>
                </main>		
