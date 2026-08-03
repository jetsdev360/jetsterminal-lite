<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>







			
            <!-- Layout content-->
            <div id="layoutDrawer_content">
			
			
			
			
			
			
        <main>
                   
                   
                   
                   
                    <!-- Main dashboard content-->
                    <div class="container-xl p-5">
                        <div class="row justify-content-between align-items-center mb-5">
                            <div class="col flex-shrink-0 mb-5 mb-md-0">
                                <h1 class="display-4 mb-0">Monitoring</h1>
                                <div class="text-muted">Devices Monitoring</div>
                            </div>
                            
                        </div>
                        
                        
                        
                         <!-- Colored status cards-->
                        <div class="row gx-5">
                            <div class="col-xxl-3 col-md-6 mb-5">
                                <div class="card card-raised bg-success text-white">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                                <div class="display-5 text-white"><?php echo $Total_up; ?></div>
                                                <div class="card-text">Total Up</div>
                                            </div>
                                            <div class="icon-circle bg-white-50 text-success"><i class="material-icons">arrow_upward</i></div>
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-md-6 mb-5">
                                <div class="card card-raised bg-danger text-white">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                                <div class="display-5 text-white"><?php echo $Total_down; ?></div>
                                                <div class="card-text">Total Down</div>
                                            </div>
                                            <div class="icon-circle bg-white-50 text-danger"><i class="material-icons">arrow_downward</i></div>
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-md-6 mb-5">
                                <div class="card card-raised bg-warning text-white">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                                <div class="display-5 text-white"><?php echo $Hight_latency; ?></div>
                                                <div class="card-text">High Latency</div>
                                            </div>
                                            <div class="icon-circle bg-white-50 text-warning"><i class="material-icons">hourglass_full</i></div>
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-xxl-3 col-md-6 mb-5">
                                <div class="card card-raised bg-info text-white">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                                <div class="display-5 text-white"><?php echo $Normal_latency; ?></div>
                                                <div class="card-text">Normal Latency</div>
                                            </div>
                                            <div class="icon-circle bg-white-50 text-info"><i class="material-icons">hourglass_full</i></div>
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                            
                            
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   <div class="card card-raised">
                            
                            <div class="card-body p-4">
                                <!-- Simple DataTables example-->
                                <table id="datatablesSimple">
                                   
                                   
                                    <thead>
                                        <tr>
                                           
              <th>No</th>
           <th>Site Name</th>
           <th>Status</th>
           <th>Latency Ping</th>
           <th>Traffic Upload</th>
           <th>Traffic Download</th>
           <th>TX Power</th>
           <th>SNR</th>
           <th>TX Capability</th>
           <th>Es/No</th>
           <th>LTE Signal Strength</th>
           <th>____Action___</th>
         
                                        </tr>
                                    </thead>
                                    
                                      <tbody>
                                       
                                         
                                        
                                        
           <?php $n=0; foreach($List as $a) {   $n++;?>
          <tr>
            <td> <?php echo $n; ?></td>
            <td> <a class='btn-control'  href="<?=base_url('Home/Monitoring_detail?id=')?><?php echo encrypt_url($a->id_device);?>"> <?php echo $a->site_name; ?> </a></td>
            
            <td><span class="material-icons" style="color:green">arrow_upward</span> <?php echo $a->stat; ?></td>
            
            <td><span class="material-icons" style="color:green"> circle </span> <?php echo $a->ping; ?></td>
            <td><span class="material-icons" style="color:green"> file_upload </span> <?php  echo $a->up . ' ' . $a->up_unit; ?></td>
            <td><span class="material-icons" style="color:green"> download </span> <?php echo $a->dl.' '.$a->dl_unit; ?></td>
            <td><span class="material-icons" style="color:green"> circle </span> <?php echo $a->txpow; ?></td>
            <td><span class="material-icons" style="color:green"> rectangle </span> <?php echo $a->snr; ?></td>
            <td><span class="material-icons" style="color:green"> rectangle </span>   <?php echo $a->txcap; ?></td>
            <td><span class="material-icons" style="color:green"> rectangle </span>   <?php echo $a->esno; ?></td>
            <td><span class="material-icons" style="color:green"> wifi </span> <?php echo $a->lte; ?></td>
            <td> 
            <a  class='btn-control' href="<?=base_url('Home/History_device?id=')?><?php echo encrypt_url($a->id_device) ?>"> <span class="material-icons">history</span> </a></td>
          </tr>
          <?php } ?>
         
         
         
                                        
                                    </tbody>
                                    
                                   
                                   
                                   
                                   
                                   
                                </table>
                            </div>
                        </div>
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                   
                </main>
                
                
                
                
                
                
			
			
			
				
				
				
				
				
