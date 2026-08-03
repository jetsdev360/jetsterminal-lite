<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>






<?php


$dt = json_decode($dashboard);
$table_data = $dt->data;


?>
			
            <!-- Layout content-->
            <div id="layoutDrawer_content">
			
			
			
			
			
			
        <main>
                   
                   
                   
                   
                    <!-- Main dashboard content-->
                    <div class="container-xl p-5">
                        <div class="row justify-content-between align-items-center mb-5">
                            <div class="col flex-shrink-0 mb-5 mb-md-0">
                                <h1 class="display-4 mb-0">Dashboard</h1>
                               
                            </div>
                            
                        </div>
                        
                        
                        
                         <!-- Colored status cards-->
                        <div class="row gx-5">
                            <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised  border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black' >Vault Unsorted</a> <a href='Atm/Vault_unsorted'>[detail]</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->VAULT_UNSORTED) ?></div>
                                             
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
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Vault Sorted</a> <a href='Atm/Vault_sorted'>[detail]</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->VAULT_SORTED) ?></div>
                                                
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
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Vault Sisa Kas</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->VAULT_SISA_KAS) ?></div>
                                               
                                            </div>
                                          
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                          

                        </div>
                            
                            
                   
                   
                          

                        </div>
                            




                        



      <!-- Colored status cards-->
      <div class="row gx-5">
                            <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Selisih Lebih</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->NOMINAL_SELISIH_LEBIH) ?> | <?php echo number_format($table_data[0]->TRX_SELISIH_LEBIH) ?> TRX</div>
                                               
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
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Selisih Kurang</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->NOMINAL_SELISIH_KURANG) ?> | <?php echo number_format($table_data[0]->TRX_SELISIH_KURANG) ?> TRX</div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                          

                        </div>
                            
                            
                   









                        

      <!-- Colored status cards-->
      <div class="row gx-5">
                            <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'   >Total Pengisian ATM</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->NOMINAL_PENGISIAN) ?> </div>
                                              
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
                                            <div class="card-text"><a style='font-size:20px;color:black'    >Total Sisa Kas ATM</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->NOMINAL_SISA_KAS) ?> </div>
                                            
                                            </div>
                                          
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                          

                        </div>
                            




                   
                          














                        

      <!-- Colored status cards-->
      <div class="row gx-5">
                            <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Kas Keluar</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->NOMINAL_KAS_KELUAR) ?> </div>
                                               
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
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Pindah Vault</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->NOMINAL_PINDAH_VAULT) ?> </div>
                                              
                                            </div>
                                        
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        
                          

                        </div>
                            









                        </div>
                            

                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                </main>
                
                
                
                
                
                
			
			
			
				
				
				
				
				
