<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>





<style>
table.search
{
    border-spacing: 3px;
}
table.search td.bg
{
    font-family:tahoma;
    font-size:12px;
    padding:0.3em;
    background-color:#e8ecef;
    color: #2f4052;
    border:4px solid white;
}
td
{
    font-family:tahoma;
    font-size:12px;
}
th
{
    font-family:tahoma;
    font-size:12px;
    font-weight:bold;
}
</style>

<?php

$dt = json_decode($list);
$table_data = $dt->data;
//var_dump($table_data);
?>
    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
             <form method ="post" action="<?=base_url('Admin/Data_device/Add_process')?>">
                             
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Commercial Client Return Detail (BANK)</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                               


<table style='width:800px'>
    <tr>

    <td valign='TOP'>




    <table class='search' style='width:400px'>
                                   <tr>
                                       <td class='bg' style='width:130px'>
                                         <b>  Depot:  </b>
                                           
                                         </td>
                                        
                                         <td>
                                             <?php 
                                                echo $table_data[0]->dept1_id;
                                             ?>
                                           
                                       </td>
</tr>
<tr>
                                       
                                       
<td style='width:140px' class='bg' >
                                           
                                           
                                          <b> Order Id:   </b>
                                              </td>
                                             
                                         <td> 
                                           
                                         <?php 
                                                  echo $table_data[0]->id_corders;
                                             ?>
                                           
                                       </td>
                                       
</tr>



<tr>
                                       <td class='bg' >
                                         <b>  Branch:  </b>
                                           
                                         </td>
                                        
                                         <td>
                                             <?php 
                                                 echo $table_data[0]->BRANCH_ID;
                                             ?>
                                           
                                       </td>
</tr>


<tr>
                                       <td class='bg' >
                                         <b>  State Id:  </b>
                                           
                                         </td>
                                        
                                         <td>
                                             <?php 
                                                  echo $table_data[0]->state_id;
                                             ?>
                                           
                                       </td>
</tr>

<tr>
                                       <td class='bg' >
                                         <b>  Referenc Master:  </b>
                                           
                                         </td>
                                        
                                         <td>
                                             <?php 
                                                  echo $table_data[0]->referenc_master;
                                             ?>
                                           
                                       </td>
</tr>


                               </table>








</td>
<td valign='TOP'>























<table class='search' style='width:400px'>
                               


<tr>
                                       <td class='bg' >
                                         <b>  Name:  </b>
                                           
                                         </td>
                                        
                                         <td>
                                             <?php 
                                                   echo $table_data[0]->C_NAME;
                                             ?>
                                           
                                       </td>
</tr>



<tr>
                                       <td class='bg' >
                                         <b>  Address:  </b>
                                           
                                         </td>
                                        
                                         <td>
                                             <?php 
                                                  echo $table_data[0]->C_ADDR1;
                                             ?>
                                           
                                       </td>
</tr>


<tr>
                                       <td class='bg' >
                                         <b>  City:  </b>
                                           
                                         </td>
                                        
                                         <td>
                                             <?php 
                                                  echo $table_data[0]->C_CITY;
                                             ?>
                                           
                                       </td>
</tr>




<tr>
                                       <td class='bg' >
                                         <b>  Acct Debit:  </b>
                                           
                                         </td>
                                        
                                         <td>
                                             <?php 
                                                  echo $table_data[0]->DEB_ACC;
                                             ?>
                                           
                                       </td>
</tr>

<tr>
                                       <td class='bg' >
                                         <b> Acct Credit:  </b>
                                           
                                         </td>
                                        
                                         <td>
                                             <?php 
                                                  echo $table_data[0]->CRD_ACC;
                                             ?>
                                           
                                       </td>
</tr>
                               </table>








</td>
</tr>
</table>



                     
                               









                   



     
     
                            </div>
                      
                       
                
                
                
                
                
                
                
              
                            
                
                 <table id="datatablesSimple">
                                    <thead>
                                        <tr>
              
                                        <th>STATE_ID</th>            
<th>DEPOT1_ID</th>
<th>REFRENCE MASTER</th>
<th>CRNCY_ID</th>
<th>DEN_AMT</th>
<th>DENOM_ID</th>
<th>ORD DATE</th>
<th>DUE DATE</th>
                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
foreach($table_data as $d)
{

  $den_amt = number_format((int)$d->den_amt);
echo "<tr><td>$d->state_id</td>            
<td>$d->dept1_id</td>
<td>$d->referenc_master</td>
<td>$d->CRNCY_ID</td>
<td>$den_amt</td>
<td>$d->denom_id</td>
<td>$d->ord_date</td>
<td>$d->due_date</td></tr>";
}
?>
                                        
                          
         
         
                                        
                                    </tbody>
                                </table>
                
                
                
                
                
                
                        
                        
                        
                        
                        
                   
                        
                       
          
                        
                        

 




                        
                       
                    </div>
                    
                    
                    
                    







                </main>
                
                </form>

                
                
                
                
                
                
              
                
    
    
    
    
    
    
    
    

    








<div class="modal" id="modal_modem">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Header Modal -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Sensor Modem</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
      <div class="form-group">
<label for="exampleFormControlInput1">Tag Sensor</label>
<select  class="form-control" id="tag_add_modem" name="tag_add_modem"  required>
      <option Value = "">Pilih</option>
      <?php foreach($Tag_modem as $md){ ?>
        <option value="<?= $md->tag?>"><?php echo ($md->tag);?></option>
                    <?php  } ?>
          </select>
</div>

      <div class="form-group">
<label for="exampleFormControlInput1"> Nama Sensor</label>
<input class='form-control' type='text' id="sensor_name_add_modem" name="sensor_name_add_modem"  required>
</div>

 <div class="form-group">
<label for="exampleFormControlInput1"> OID</label>
<input class='form-control' type='text' id="oid_add_modem" name="oid_add_modem"  required>
</div>
      
      </div>

  
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        <button type="button" onclick="onmodem()"  class="btn btn-primary">Simpan</button>
      </div>

    </div>
  </div>
</div>




<div class="modal" id="modal_router1">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Header Modal -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Sensor Router</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
      <div class="form-group">
<label for="exampleFormControlInput1">Tag Sensor</label>
<select  class="form-control" id="tag_add_router" name="tag_add_router"  required>
      <option Value = "">Pilih</option>
      <?php foreach($Tag_router as $tr){ ?>
        <option value="<?= $tr->tag?>"><?php echo ($tr->tag);?></option>
                    <?php  } ?>
          </select>
</div>

      <div class="form-group">
<label for="exampleFormControlInput1"> Nama Sensor</label>
<input class='form-control' type='text' id="sensor_name_add_router" name="sensor_name_add_router"  required>
</div>

 <div class="form-group">
<label for="exampleFormControlInput1"> OID</label>
<input class='form-control' type='text' id="oid_add_router" name="oid_add_router"  required>
</div>
      
      </div>

  
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
        <button type="button" onclick="onrouter()"  class="btn btn-primary">Simpan</button>
      </div>

    </div>
  </div>
</div>
 
 

<script>/*
function showModal() {
  var tagSensor = document.getElementById('tag_add_modem').value=''; 
    var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value=''; 
    var nilaiOID = document.getElementById('oid_add_modem').value=''; 
  $('#modal_modem').modal('show');
}
function showModal1() {
  var tagSensor = document.getElementById('tag_add_router').value=''; 
    var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value=''; 
    var nilaiOID = document.getElementById('oid_add_router').value=''; 
  $('#modal_router1').modal('show');
}*/
</script>


<script>
function onmodem() {
  $('#modal_modem').modal('hide');
  var tagSensor = document.getElementById('tag_add_modem').value; 
    var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value; 
    var nilaiOID = document.getElementById('oid_add_modem').value; 
    var tbody = $('#b'); 
    event.preventDefault();
    $('<tr class="added-container1">' +
        '<td>' +
        '<input type="text" class="form-control" name="tag_sensorm[]" value="' + tagSensor + '" hidden>' +
        '' + tagSensor + '</td>' +
        '<td>' +
        '<input type="text" class="form-control" name="nsensorm[]" value="' + nilaiNamaSensor + '" hidden>' +
        '' + nilaiNamaSensor + '</td>' +
        '<td>' +
        '<input type="text" class="form-control" name="oidm[]" value="' + nilaiOID + '" hidden>' +
        '' + nilaiOID + '</td>' +
        '<td>' +
        '<button class="btn btn-danger remove-button">x</button>' +
        '</td>' +
    '</tr>').appendTo(tbody);

    var tagSensor = document.getElementById('tag_add_modem').value=''; 
    var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value=''; 
    var nilaiOID = document.getElementById('oid_add_modem').value=''; 
}

$('body').on('click', '.remove-button', function () {
    $(this).closest('.added-container1').remove();
});


function onrouter() {
  $('#modal_router1').modal('hide');
  var tagSensor = document.getElementById('tag_add_router').value; 
    var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value; 
    var nilaiOID = document.getElementById('oid_add_router').value; 
    var tbody = $('#c'); 
    event.preventDefault();
    $('<tr class="added-container">' +
        '<td>' +
        '<input type="text" class="form-control" name="tag_sensorr[]" value="' + tagSensor + '" hidden>' +
        '' + tagSensor + '</td>' +
        '<td>' +
        '<input type="text" class="form-control" name="nsensorr[]" value="' + nilaiNamaSensor + '" hidden>' +
        '' + nilaiNamaSensor + '</td>' +
        '<td>' +
        '<input type="text" class="form-control" name="oidr[]" value="' + nilaiOID + '" hidden>' +
        '' + nilaiOID + '</td>' +
        '<td>' +
        '<button class="btn btn-danger remove-button1">x</button>' +
        '</td>' +
    '</tr>').appendTo(tbody);

    var tagSensor = document.getElementById('tag_add_router').value=''; 
    var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value=''; 
    var nilaiOID = document.getElementById('oid_add_router').value=''; 
}

$('body').on('click', '.remove-button1', function () {
    $(this).closest('.added-container').remove();
});
/*
  function onrouter1() {
    var tambahkotak1 = $('#c');
    event.preventDefault();

    $('<div id="e" class="added-container">' +
        '<div class="form-group col-md-3">' +
        '<label for="exampleFormControlInput1">Tag Sensor</label>' +
        '<select  class="form-control" id="tag_sensorr[]" name="tag_sensorr[]"  required>'+
      '<option Value = "">Pilih</option>'+
      '<?php foreach($Tag_router as $tr){ ?>'+
        '<option value="<?= $tr->tag?>"><?php echo ($tr->tag);?></option>'+
            '<?php  } ?>'+
          '</select>'+
        '</div>' +
        '<div class="form-group col-md-3">' +
        '<label for="exampleFormControlInput1">Nama Sensor</label>' +
        '<input type="text" class="form-control" id="nsensorr[]" name="nsensorr[]">' +
        '</div>' +
        '<div class="form-group col-md-3">' +
        '<label for="exampleFormControlInput1">OID</label>' +
        '<input type="text" class="form-control" id="oidr[]" name="oidr[]">' +
        '</div>' +
        '<div class="form-group col-md-3">' +
        '<button class="btn btn-danger remove-button1" style="height:35px; width:35px; float:right;">x</button>' +
        '</div>' +
        '</div>').appendTo(tambahkotak1);
}

$('body').on('click', '.remove-button1', function () {
    $(this).closest('.added-container').remove();
});*/
</script>

         


 </body>