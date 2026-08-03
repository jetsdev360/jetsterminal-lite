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
                                <div  class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Mapping RCC, Depo & PJPUR</h2>
                                       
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
<th>BANK</th>
<th>NAMA_BANK</th>  

<th>KODE_RCC</th>  
<th>RCC</th> 
<th>NAMA_RCC</th>
<th>EMAIL_RCC </th> 


<th>KODE_DEPO</th>
<th>DEPO</th>
<th>NAMA_DEPO</th>
<th>EMAIL_DEPO </th> 

<th>PJPUR</th>
<th>NAMA_PJPUR</th>   

<th>EMAIL_PJPUR </th>  
<th>ACT</th>  
<th>ION  </th> 

 

                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
foreach($table_data as $d)
{

echo "<tr>       

<td>$d->BANK</td>
<td>$d->NAMA_BANK</td>

<td>$d->KODE_RCC</td>
<td>$d->RCC</td>
<td>$d->NAMA_RCC</td>
<td>$d->EMAIL_RCC</td>

<td>$d->KODE_DEPO</td>
<td>$d->DEPO</td>
<td>$d->NAMA_DEPO</td>

<td>$d->EMAIL_DEPO</td>

<td>$d->PJPUR</td>
<td>$d->NAMA_PJPUR</td>            
<td>$d->EMAIL_PJPUR</td>

<td><a href='Mapping/edit/?pjpur=$d->PJPUR'>Edit</a></td>
<td> <form action='' method='POST' onsubmit='return confirmDelete()'>
    <input name='delete' type='hidden' value='true'>
    <input name='userid' type='hidden' value='$d->PJPUR'>
    <input type='submit' value='Delete'>
    </form></td>
<!-- td><a href='user/edit?userid=$d->PJPUR'>Edit</a> | <a href='user/delete?userid=$d->PJPUR'>Delete</a></td /-->

</tr>";
}
?>
                                        
                          
         
         
                                        
                                    </tbody>
                                </table>
                
                
                
                
                
                
                
                
                
                
                
                
                        
                        
                        
                        
                        
                   
                        
                       
          
                        
                        

 




                        
                       
                    </div>
                    
                    
                    
                    







                </main>
                
          

                
                
                
                
                
                
              
                
    
    
    
    
    
    
    
    

    








<div class="modal" id="modal_modem">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Header Modal -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah User</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">
	  <form action='' method='POST'>
	   <input type='hidden' name='add' value='true'>
      <table class='search' style='width:100%'>
                               
                                                              <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kode PJPUR:   </b> </td>
                                                                 <td> <input name='pjpur' type='' style='width:100%'></td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Nama PJPUR:   </b> </td>
                                                                 <td> <input  name='nama_pjpur' type='' style='width:100%'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Email PJPUR:   </b> </td>
                                                                 <td> <input name='email_pjpur' type='' style='width:100%'></td>
                                                                 </tr>
                                                                


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> RCC:   </b> </td>
                                                                 <td> <input name='rcc' type='' style='width:100%'></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kode RCC:   </b> </td>
                                                                 <td> <input name='kode_rcc' type='' style='width:100%'></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Nama RCC :   </b> </td>
                                                                 <td> <input  name='nama_rcc'  type='' style='width:100%'></td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Email RCC :   </b> </td>
                                                                 <td> <input  name='email_rcc' type='' style='width:100%'></td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Depo :  </b> </td>
                                                                 <td> <input  name='depo' type='' style='width:100%'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kode Depo:   </b> </td>
                                                                 <td> <input  name='kode_depo' type='' style='width:100%'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Nama Depo:   </b> </td>
                                                                 <td> <input  name='nama_depo' type='' style='width:100%'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Email Depo:   </b> </td>
                                                                 <td> <input  name='email_depo' type='' style='width:100%'></td>
                                                                 </tr>



                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Bank :   </b> </td>
                                                                 <td> <input  name='bank' type='' style='width:100%'></td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Nama Bank :   </b> </td>
                                                                 <td> <input  name='nama_bank' type='' style='width:100%'></td>
                                                                 </tr>
                                                                 <tr>
  <td>

</td>
<td style='text-align:right'>
<button type="submit" >Add</button>
</td>
</tr>
                                                              </table>
</form>
                                                              

      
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

<script type="text/javascript">
  function confirmDelete() {
    return confirm('Are you sure you want to delete this item?');
  }
</script>

         


 </body>
