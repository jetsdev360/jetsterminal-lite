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

?>
    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
                 
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Manifest Order Titipan Warkat</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        <input type='button' value='Add' data-toggle="modal" data-target="#modal_modem" >

                           
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                               

                







          




</div>
                
                
                
                
                
                
                 <table id="datatablesSimple">
                                    <thead>
                                        <tr>
              
<th>TANGGAL</th>
<th>CASHPOINT ID</th>   
<th>REF ORDER</th> 
<th>SUB CORPORATE NAME</th>    
<th>WL HARI KERJA</th>
<th>WL SABTU MINGGU</th>
<th>WL HARI LIBUR</th>
<th>BANK NASABAH</th>   
<th>ACTION </th>  

                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
foreach($table_data as $d)
{

echo "<tr>        
<td>$d->userid</td>
<td>$d->nama</td>            
<td>$d->kode_bank</td>

<td>$d->posisi</td>
<td>$d->depot_comm</td>
<td>$d->depot_atm</td>
<td>$d->kd_rcc</td>
<td>$d->kd_depo</td>


<td><a href='user/edit?userid=$d->userid'>Edit</a> | <a href='user/delete?userid=$d->userid'>Delete</a></td>

</tr>";
}
?>
                                        
                          
         
         
                                        
                                    </tbody>
                                </table>
                
                
                
                
                
                
                
                
                
                
                
                
                        
                        
                        
                        
                        
                   
                        
                       
          
                        
                        

 




                        
                       
                    </div>
                    
                    
                    
                    







                </main>
                
          

                
                
                
                
                
                
              
                
    
    
    
    
    
    
    
    

    








<div class="modal" id="modal_modem">
  <div class="modal-dialog">
    <div class="modal-content"  style='width: 150%;'>

      <!-- Header Modal -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Manifest Order Titipan Warkat</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <form action='' id='submitForm' method='POST'>
      <input type='hidden' name='add' value='true'>
      <div class="modal-body">
      <table class='search' style='width:100%'>
			<tr>
			<td style='width:20%' class='bg' > <b> Tanggal:   </b> </td>
      <td colspan="2"> <input name='Userid' type='' style='width:100%'></td>
			<td style='width:20%' class='bg' > <b>  Cashpoint Id:   </b> </td>
      <td colspan="3"> <input name='Userid' type='' style='width:100%'></td>
     </tr>

		 	<tr>
			<td style='width:20%' class='bg' > <b> Reff Order:   </b> </td>
      <td colspan="2"> <input name='Userid' type='' style='width:100%'></td>
			<td style='width:20%' class='bg' > <b> Nama Nasabah:   </b> </td>
      <td colspan="3"> <input name='Userid' type='' style='width:100%'></td>
     </tr>

		 	<tr>
			<td style='width:20%' class='bg' > <b> Batas Jam Operasional:   </b> </td>
      <td colspan="2"> <input name='Userid' type='' style='width:100%'></td>
			<td style='width:20%' class='bg' > <b> Waktu Layanan:   </b> </td>
      <td colspan="3"> <input name='Userid' type='' style='width:100%'></td>
     </tr>

		 	<tr>
			<td style='width:20%' class='bg' > <b> Depot Id:   </b> </td>
      <td colspan="2"> <input name='Userid' type='' style='width:100%'></td>
			<td style='width:20%' class='bg' > <b> Tarif:   </b> </td>
      <td colspan="3"> <input name='Userid' type='' style='width:100%'></td>
     </tr>

		 	<tr>
			<td style='width:20%' class='bg' > <b> Nama Bank:   </b> </td>
      <td colspan="2"> <input name='Userid' type='' style='width:100%'></td>
			<td style='width:20%' class='bg' > <b> Rekening Debet:   </b> </td>
      <td colspan="3"> <input name='Userid' type='' style='width:100%'></td>
     </tr>

		 	<tr>
			<td style='width:20%' class='bg' > <b> Due Date   </b> </td>
      <td colspan="2"> <input name='Userid' type='' style='width:100%'></td>
			<td style='width:20%' class='bg' > <b> Currency:   </b> </td>
      <td colspan="3"> <input name='Userid' type='' style='width:100%'></td>
     </tr>

		 	<tr>
			<td style='width:20%' class='bg' > <b> Denom:   </b> </td>
      <td colspan="2"> <input name='Userid' type='' style='width:100%'></td>
			<td style='width:20%' class='bg' > <b> Lembar:   </b> </td>
      <td colspan="3"> <input name='Userid' type='' style='width:100%'></td>
     </tr>

		 	<tr>
			<td style='width:20%' class='bg' > <b> Nominal:   </b> </td>
      <td colspan="2"> <input name='Userid' type='' style='width:100%'></td>
			<td style='width:20%' class='bg' > <b> Status:   </b> </td>
      <td colspan="3"> <input name='Userid' type='' style='width:100%'></td>
     </tr>

		 <tr>
			<td style='width:20%' class='bg' > <b> Email Bank/ PJPUR:   </b> </td>
      <td colspan="2"> <input name='Userid' type='' style='width:100%'></td>
			<td style='width:20%' class='bg' > <b>    </b> </td>
      <td colspan="3"> <input name='Userid' type='' style='width:100%'></td>
     </tr>

		 

		 
                               
                                                             
																																 
                                                                 <tr>
  <td>
</td>
 <td>
</td>
 <td>
</td>
<td>
</td>
<td>
</td>
<td>
</td>
<td style='text-align:right'>
<button type="button" onclick="addUser()" >Add</button>
</td>
</tr>
                                                              </table>

</form>

<script>

function addUser()
{
document.getElementById('submitForm').submit();
}

</script>
      
      </div>

  
      <div class="modal-footer">
  
       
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
