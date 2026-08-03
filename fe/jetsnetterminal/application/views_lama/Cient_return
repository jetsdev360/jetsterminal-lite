<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  </head>










  

    <!-- Begin Page Content -->
    <div id="layoutDrawer_content">
        
        
        
        
        
        
        
        
         <?= $this->session->flashdata('message');?>




   
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        <main>
                   
                    <div class="container-xl p-5">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Devices</h2>
                                        <div class="card-text">All Devices</div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        
                                      <?php
      $pr=array("admin_device");
      $result=array_intersect($pr,$userPermission);
      if(count($result)>0)
      {
        ?>
      
   
         <a   href="<?=base_url('Admin/data_device/Add_device')?>" title="Tambah" style="float:right; margin:5px;" class="btn btn-dark"><i class="fas fa-plus"> </i> Add Device</a>
   
   
   
        <?php
      }
        ?>
        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <!-- Simple DataTables example-->
                                <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                           
              <th>ID DEVICE</th>
              <th>PIC</th>
              <th>SITE NAME</th>
              <th>MODEM IP</th>
              <th>MODEM TYPE</th>
              <th>SUB IP</th>
              <th>COORDINAT</th>
              <th>TRAFIC IP</th>
              <th>ACTION</th>
         
                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
                                        
                                        
                                        
                                         <?php foreach ($list as $d) { ?>
              <tr>
 <th ><?php echo $d->id_device; ?></th>
  <th ><?php echo $d->id_user; ?></th>
 <th ><?php echo $d->site_name; ?></th>
 <th ><?php echo $d->modem_ip; ?></th>
  <th ><?php echo $d->modem_type; ?></th>
 <th ><?php echo $d->sub_ip; ?></th>
 <th ><?php echo $d->lat; ?>,<?php echo $d->lon; ?></th>
  <th ><?php echo $d->traffic_ip; ?></th>
 <th >   <a class="btn_tmp" href="<?=base_url('Admin/Data_device/Edit_Device?id=')?><?php echo encrypt_url($d->id_device) ?>">Edit</a></td>
       </th>
 
           </tr>
            <?php }?>
         
         
         
         
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                       
                    </div>
                </main>
                
                
                
                
                
                
    







  
 
<script src="<?=base_url('assets/');?>js/jquery-3.3.1.min.js"></script>

<script>

$("a").click(function() {
setInterval(function(){
  $(".pr").fadeOut("slow");
}, 1000);
        });  
  </script>


<script>
$(document).ready(function(e){
  $('#ab').DataTable(); // End of DataTable
}); // End Document Ready Function
 </script>









