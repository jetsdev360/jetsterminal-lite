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

$dt = json_decode($detail);
$table_data = $dt->data;


?>
    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
                 
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">User Detail</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
        <form action='' method='post'>                   
       <button class="btn btn-block btn-secondary btn-sm" type="button" onclick="history.back()">
								<i class="fa fa-arrow-left"></i> Back
								</button>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-2">
                               

            




                           


                        </div>
                       
                
                
                
                
                
                
                
                
                    
                
                
                
                
       
<table style='width:800px'>
    <tr>

    <td valign='TOP'>




    <table class='search' style='width:400px'>
                
                <input name='update' type='hidden' value='true'>
                
                 
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> User Id:   </b> </td>
                                  <td><input name='userid' type='text' value='<?php echo $table_data[0]->userid ?>' disabled> </td>
                                  </tr>

																	 <tr>
                                  <td style='width:40%' class='bg' > <b> Password:   </b> </td>
                                  <td><input name='xpassword' type='text' value='<?php echo $table_data[0]->xpassword ?>' disabled> </td>
                                  </tr>

																	 <tr>
                                  <td style='width:40%' class='bg' > <b> Nama:   </b> </td>
                                  <td><input name='nama' type='text' value='<?php echo $table_data[0]->nama ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Edt:   </b> </td>
                                  <td><input name='edt' type='text' value='<?php echo $table_data[0]->edt ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> InputX:   </b> </td>
                                  <td><input name='inputx' type='text' value='<?php echo $table_data[0]->inputx ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Inps:   </b> </td>
                                  <td><input name='inps' type='text' value='<?php echo $table_data[0]->inps ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Edps:   </b> </td>
                                  <td><input name='edps' type='text' value='<?php echo $table_data[0]->edps ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Tbl:   </b> </td>
                                  <td><input name='tbl' type='text' value='<?php echo $table_data[0]->tbl ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Approved:   </b> </td>
                                  <td><input name='approved' type='text' value='<?php echo $table_data[0]->approved ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> ATM:   </b> </td>
                                  <td><input name='atm' type='text' value='<?php echo $table_data[0]->atm ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Branch:   </b> </td>
                                  <td><input name='branch' type='text' value='<?php echo $table_data[0]->branch ?>' disabled> </td>
                                  </tr>

																		<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Commercial:   </b> </td>
                                  <td><input name='commercial' type='text' value='<?php echo $table_data[0]->commercial ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Tanggal Buka:   </b> </td>
                                  <td><input name='tgl_buka' type='text' value='<?php echo $table_data[0]->tgl_buka ?>' disabled> </td>
                                  </tr>
																	 <tr>
                                  <td style='width:40%' class='bg' > <b> Tanggal Aktif:   </b> </td>
                                  <td><input name='tgl_aktif' type='text' value='<?php echo $table_data[0]->tgl_aktif ?>' disabled> </td>
                                  </tr>

																	<tr>
                                  <td style='width:40%' class='bg' > <b> Aktive / Inactive:   </b> </td>
                                  <td><input name='aktif_ps' type='text' value='<?php echo $table_data[0]->aktif_ps ?>' disabled> </td>
                                  </tr>

																	<tr>
                                  <td style='width:40%' class='bg' > <b> Akses Level:   </b> </td>
                                  <td><input name='status_ps' type='text' value='<?php echo $table_data[0]->status_ps ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Access:   </b> </td>
                                  <td><input name='access' type='text' value='<?php echo $table_data[0]->access ?>' disabled> </td>
                                  </tr>

																	<tr>
                                  <td style='width:40%' class='bg' > <b> Posisi:   </b> </td>
                                  <td><input name='posisi' type='text' value='<?php echo $table_data[0]->posisi ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Dept Comm:   </b> </td>
                                  <td><input name='depot_comm' type='text' value='<?php echo $table_data[0]->depot_comm ?>' disabled> </td>
                                  </tr>

																		<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Nama Dept Comm:   </b> </td>
                                  <td><input name='nama_dpt_comm' type='text' value='<?php echo $table_data[0]->nama_dpt_comm ?>' disabled> </td>
                                  </tr>

																	<tr>
                                  <td style='width:40%' class='bg' > <b> Dept ATM:   </b> </td>
                                  <td><input name='depot_atm' type='text' value='<?php echo $table_data[0]->depot_atm ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Nama Dept ATM:   </b> </td>
                                  <td><input name='nama_dpt_atm' type='text' value='<?php echo $table_data[0]->nama_dpt_atm ?>' disabled> </td>
                                  </tr>

																	<tr>
                                  <td style='width:40%' class='bg' > <b> RCC:   </b> </td>
                                  <td><input name='rcc' type='text' value='<?php echo $table_data[0]->rcc ?>' disabled> </td>
                                  </tr>

																	

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Nama RCC:   </b> </td>
                                  <td><input name='nama_rcc' type='text' value='<?php echo $table_data[0]->nama_rcc ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Kode Depo:   </b> </td>
                                  <td><input name='kd_depo' type='text' value='<?php echo $table_data[0]->kd_depo ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b> Nama Depo:   </b> </td>
                                  <td><input name='nama_depo' type='text' value='<?php echo $table_data[0]->nama_depo ?>' disabled> </td>
                                  </tr>

																	<tr>
                                  <td style='width:40%' class='bg' > <b>  Depo:   </b> </td>
                                  <td><input name='depo' type='text' value='<?php echo $table_data[0]->depo ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b>  Kode RCC:   </b> </td>
                                  <td><input name='kd_rcc' type='text' value='<?php echo $table_data[0]->kd_rcc ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b>  AUT:   </b> </td>
                                  <td><input name='aut' type='text' value='<?php echo $table_data[0]->aut ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b>  Nama Bank:   </b> </td>
                                  <td><input name='nama_bank' type='text' value='<?php echo $table_data[0]->nama_bank ?>' disabled> </td>
                                  </tr>

																	<tr hidden="true">
                                  <td style='width:40%' class='bg' > <b>  Kode Bank:   </b> </td>
                                  <td><input name='kode_bank' type='text' value='<?php echo $table_data[0]->kode_bank ?>' disabled> </td>
                                  </tr>

																	<tr>
                                  <td style='width:40%' class='bg' > <b> Limit:   </b> </td>
                                  <td><input name='limmit' type='text' value='<?php echo $table_data[0]->limmit ?>' disabled> </td>
                                  </tr>

																	
											
 



                        
                
                
                
                
                
                
                
                
                
                
                
                
                        
                        
</table>
                        
                        
                   
</td>

</tr>
</table>
                        
                       
          
                        
                        
</form>
 




                        
                       
                    </div>
                    
                    
                    
                    







                </main>
                
          

                
                
                
                
                
                
              
                
    
    
    
    
    
    
    
    

    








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
