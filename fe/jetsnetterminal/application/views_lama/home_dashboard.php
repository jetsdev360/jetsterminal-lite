<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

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
    </style>

<?php


$dt = json_decode($dashboard);
$table_data = $dt->data;

$pengisian_atm                          = $table_data[0]->pengisian_atm;
$alokasi_uang_tunai                     = $table_data[1]->alokasi_uang_tunai;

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
                            <button class="btn btn-outline-dark btn-sm p-0" title='Detail' disabled>
                            <div class="card-body p-0" style="min-width: 70px; background-color: #000000">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                             echo ($pengisian_atm->terima_order);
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
                    <div class="card card-raised border-4 card-size h" style:"background-color: #000000">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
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
            <!-- <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT BASE'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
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
            </div> -->
            <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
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
            <div class="col-md-auto align-self-center">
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
                                            echo ($alokasi_uang_tunai->in_transit);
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
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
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
                            <input name='status_order' type='hidden' value='RECEIVED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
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
                            <input name='status_order' type='hidden' value='OPEN'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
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
                            <input name='status_order' type='hidden' value='CHECK IN ATM'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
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
                                            echo ($pengisian_atm->check_out_atm);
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
                            <a style='font-size:12px;color:black'>MNF = Manifest</a>
                        </div>
						 <!-- <div class="col">
                            <a style='font-size:12px;color:black'>COA = Check Out ATM</a>
                        </div> -->
                        <!-- <div class="col">
                            <a style='font-size:12px;color:black'></a>
                        </div> -->

                        <div class="w-100"></div>

                        <div class="col">
                            <a style='font-size:12px;color:black'>PBK = Persetujuan Bank</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>CBK = Check In Bank</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>CIA = Check In ATM</a>
                        </div>
						 <!-- <div class="col">
                            <a style='font-size:12px;color:black'>INT = In Transit</a>
                        </div> -->
                        <!-- <div class="col">
                            <a style='font-size:12px;color:black'></a>
                        </div> -->

                        <div class="w-100"></div>

                        <div class="col">
                            <a style='font-size:12px;color:black'>TOD = Terima Order</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>INT = In Transit</a>
                        </div>
						<!-- <div class="col">
                            <a style='font-size:12px;color:black'>COB = Check Out Bank</a>
                        </div> -->
                        <div class="col">
                            <a style='font-size:12px;color:black'>CIB = Check In Base</a>
                        </div>
                        <!-- <div class="col">
                            <a style='font-size:12px;color:black'></a>
                        </div> -->

                        <div class="w-100"></div>
                        
                        
                        

                        </div>
                    </div>
                </div>
<!-- <style>
#dashboard {
    border-collapse: collapse; /* Agar border tabel dan sel menyatu */
    width: 100%;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Memberikan bayangan untuk efek 3D */
}

#dashboard th, #dashboard td {
    border: 1px solid #ddd; /* Warna border yang lebih lembut */
    text-align: center;
    padding: 10px; /* Memberikan jarak dalam sel untuk kenyamanan membaca */
}

#dashboard th {
    background-color: #4CAF50; /* Warna latar belakang header tabel */
    color: white; /* Warna teks di header tabel */
    font-weight: bold;
}

#dashboard tr:nth-child(even) {
    background-color: #f2f2f2; /* Menambahkan warna latar belakang alternatif untuk baris genap */
}

#dashboard tr:hover {
    background-color: #e0e0e0; /* Efek hover pada baris */
}

#dashboard td {
    font-size: 14px; /* Ukuran font lebih kecil agar tampak lebih rapi */
}

#dashboard td:first-child {
    font-weight: bold; /* Menebalkan teks pada kolom pertama */
}

</style> -->
<style>
  #dashboard {
    border-collapse: collapse;
    width: 100%;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  #dashboard th, #dashboard td {
    border: 1px solid #ddd;
    text-align: center;
    padding: 10px;
  }

  #dashboard th {
    background-color: #4CAF50;
    color: white;
    font-weight: bold;
  }

  #dashboard tr:nth-child(even) {
    background-color: #f2f2f2;
  }

  #dashboard tr:hover {
    background-color: #e0e0e0;
  }

  #dashboard td {
    font-size: 14px;
  }

  #dashboard td:first-child {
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
<table id="dashboard" style="width:100%" hidden>
<tr>
<td></td>
<td>Alokasi Uang Tunai</td>
<td>Pengisian ATM</td>
</tr>
<tr>
<td>Order Pengisian ATM</td>
<td><div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail' >
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ("-");
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>OPA</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
<td><div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail' >
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->order_pengisian_atm);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>OPA</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
</tr>
<tr>
<td>Persetujuan Bank</td>
<td><div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail' >
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ("-");
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>OPA</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
<td>  <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='APPROVED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->persetujuan_bank);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>PBK</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
</tr>
<tr>
<td>Terima Order</td>
<td><div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='TERIMA_ORDER'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->terima_order);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
<td>  <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='RECEIVED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->terima_order);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
</tr>
<tr>
<td>Manifest</td>
<td>   <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='MANIFEST'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->manifest);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>MNF</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
<td> <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='OPEN'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->manifest);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>MNF</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
</tr>
<tr>
<td>Check In Bank</td>
<td> <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->check_in_bank);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>CBK</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
<td><div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail' >
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ("-");
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>OPA</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
</tr>
<tr>
<td>Check Out Base</td>
<td><div class="col-md-auto align-self-center">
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
                                            echo ($alokasi_uang_tunai->in_transit);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
<td> <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT BASE'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->check_out_base);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
</tr>
<tr>
<td>Check In ATM</td>
<td><div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail' >
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ("-");
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>OPA</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
<td> <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN ATM'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->check_in_atm);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIA</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
</tr>
<tr>
<td>In Transit</td>
<td> <div class="col-md-auto align-self-center">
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
                                            echo ($alokasi_uang_tunai->in_transit);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>INT</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
<td> <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->in_transit);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>INT</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
</tr>
<tr>
<td>Check In Base</td>
<td> <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CLOSED'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->check_in_base);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIB</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
<td> <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CLOSED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0" style="min-width: 70px">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->check_in_base);
                                        ?>
                                        </a>
                                        <!-- <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIB</a>
                                        </div> -->
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div></td>
</tr>
</table>	
</div>
<div>
<canvas id="myChart" hidden></canvas>
</div> 
<!-- <canvas id="myChart"></canvas> -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
  const ctx = document.getElementById('myChart').getContext('2d');
  const myChart = new Chart(ctx, {
    type: 'bar',
    data: {
      labels: ['Order Pengisian ATM', 'Persetujuan Bank', 'Terima Order', 'Manifest', 'Check In Bank', 'Check Out Base', 'Check In ATM', 'In Transit', 'Check In Base'],
      datasets: [{
        label: 'Alokasi Uang Tunai',
        data: [10, 15, 20, 25, 30, 35, 40, 45, 50],
        backgroundColor: 'rgba(255, 99, 132, 0.2)',
        borderColor: 'rgba(255, 99, 132, 1)',
        borderWidth: 1
      },
      {
        label: 'Pengisian ATM',
        data: [20, 30, 40, 50, 60, 70, 80, 90, 100],
        backgroundColor: 'rgba(54, 162, 235, 0.2)',
        borderColor: 'rgba(54, 162, 235, 1)',
        borderWidth: 1
      }]
    },
    options: {
      scales: {
        y: {
          beginAtZero: true
        }
      }
    }
  });
</script>

<!-- <script>
const ctx = document.getElementById('myChart');

new Chart(ctx, {
type: 'bar',
data: {
labels: ['Red', 'Blue', 'Yellow', 'Green', 'Purple', 'Orange'],
datasets: [{
label: '# of Votes',
data: [12, 19, 3, 5, 2, 3],
borderWidth: 1
}]
},
options: {
scales: {
y: {
beginAtZero: true
}
}
}
});
</script> -->
                            
                        </div>
                </main>		
