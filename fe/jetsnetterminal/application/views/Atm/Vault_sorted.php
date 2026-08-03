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
                                        <h2 class="display-6 mb-0">Vault Sorted</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-2">
                               

                   


                            




                           


                        </div>
                       
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                     
<?php 
if($this->session->userdata('posisi')=="DEPO" || $this->session->userdata('posisi')=="RCC"  )
{
?>
                        
<form action='' method='GET'>
<div style="padding:2em;">
<table width=100%>
<tr>
<td>
  KANCAKO : <br>
  <select name='kancako' style='width:75%'>
                                                  <option value='all'>ALL</option>
                                                  <?php 

                                                  foreach($depot_data as $d)
                                                  {
                                                  echo "<option value='$d->FS_DEPOT_ID'>$d->FS_DEPOT_ID</option>";
                                                  }
                                                  ?>
                                                </select>
</td>
<td>
  PJPUR : <br>
  <select name='pjpur' style='width:75%'>
                                                  <option value='all'>ALL</option>
                                                  <?php 

                                                  foreach($depot_data as $d)
                                                  {
                                                  echo "<option value='$d->FS_DEPOT_ID'>$d->FS_DEPOT_ID</option>";
                                                  }
                                                  ?>
                                                </select>
</td>
<td>
  CCY : <br>
  <select name='ccy' style='width:75%'>
  <option value='all'>ALL</option>
                                                  <option value='IDR'>IDR</option>
                                                  <option value='IDR'>USD</option>
                                                  
                                                </select>
</td>
<td>
  DENOM : <br>
  <select name='denom' id='denom' style='width:75%' onChange='getEmisi()'>
                                                  <option value='all'>ALL</option>  
                                                  <option value='100000'>100000</option>
                                                  <option value='50000'>50000</option>
                                                  
                                                </select>
</td>
<td>
  KUALITAS : <br>
  <select name='kualitas' style='width:75%'>
                                                  <option value='all'>ALL</option>
                                                  <option value='good'>GOOD</option>
                                                  <option value='medium'>MEDIUM</option>
                                                  <option value='bad'>BAD</option>
                                                  
                                                </select>
</td>
<td>
  EMISI : <br>
  <select name='emisi' id='emisi' style='width:75%'>
                                                  <option value='all'>ALL</option>
                                                  <option value='2022'>2022</option>
                                                  <option value='2015'>2015</option>
                                                  <option value='2011'>2011</option>
                                                  
                                                </select>
</td>
</tr>
</table>
<hr>
<table width=100%>
<tr>
<td>
  PJPUR : <br>
  <select name='pjpur' style='width:%'>
                                                  <option value='all'>ALL</option>
                                                  <?php 

                                                  foreach($depot_data as $d)
                                                  {
                                                  echo "<option value='$d->FS_DEPOT_ID'>$d->FS_DEPOT_ID</option>";
                                                  }
                                                  ?>
                                                </select>
</td>

</tr>
</table>

<hr>
<div style='float:left'>
<button>
Search
                                                </button>
                                                </div>

                                             
</div>
                
                
                                                </form> 
                
<br><br><br>                      
                
<?php
}
?>
                
                
                  
                
                
                
                
                
                
                 <table id="datatablesSimple">
                                    <thead>
                                        <tr>
              
                                                
<th>BANK</th>
<th>PJPUR</th>
<th>DENOMINASI</th>      
<th>KUALITAS</th>     
<th>EMISI</th>     
<th>LEMBAR</th>     
<th>NOMINAL</th>    



                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
       $total = 0;
foreach($table_data as $d)
{
$total+=$d->SORTED;
echo "<tr>
<td>$d->CUST_ID</td>
<td>$d->FS_DEPOT_ID</td>            
<td>".number_format($d->DENOM_ID)."</td>
<td>".$d->KUALITAS."</td>
<td>".$d->EMISI."</td>
<td>".number_format($d->LEMBAR)."</td>
<td>".number_format($d->SORTED)."</td>
</tr>";
}

echo "<tr>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>

<td colspan=5><b>TOTAL</b></td>

<td><b>".number_format($total)."</b></td>
</tr>";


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






function getEmisi()
{

  denom = document.getElementById('denom').value;
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: '<?php echo base_url(''); ?>Atm/General/denom_emisi?denom='+denom +'&type=Notes', // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
            $("#emisi").empty();
            for(var i=0; i<len; i++){
                var id = response[i]['tahun'];
                var nama = response[i]['tahun'];
                $("#emisi").append("<option value='"+id+"'>"+nama+"</option>");
            }
        }
    });
  }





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