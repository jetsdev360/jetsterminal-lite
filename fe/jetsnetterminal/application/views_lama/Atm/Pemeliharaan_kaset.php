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
                                        <h2 class="display-6 mb-0">Status Kaset</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
                                    <?php 
        if(($this->session->userdata('status_ps')=="SUPERVISOR" && $this->session->userdata('posisi')!="PJPUR" )|| $this->session->userdata('status_ps')=="ADMIN")
        {
      ?>

                                    <a href='Pemeliharaan_kaset/add'><input type='button' value='Add' ></a>
                                        <?php 
        }
                                        ?>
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
  HQ PJPUR : <br>
  <select name='hq' style='width:75%'>
                                                  <option value='all'>ALL</option>
                                                  <option value='uga'>UGA</option>
                                                  <option value='ssi'>SSI</option>
                                                  <option value='bgi'>BGI</option>
                                                  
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
  DEPO : <br>
  <select name='depo' style='width:75%'>
  <option value='all'>ALL</option>
  <option value='pbg'>PBG</option>
													  <option value='jkt1'>Cabang Bintaro</option>
													  <option value='jkt2'>Cabang Jakarta 1</option>
                                                <?php 

                                                  foreach($depot_data as $d)
                                                  {
													 
                                                  echo "<option value='$d->FS_DEPOT_ID'>$d->FS_DEPOT_ID</option>";
                                                  }
                                                  ?>
                                                  
                                                </select>
</td>
<td>
  STATUS : <br>
  <select name='sts_cassette' style='width:75%'>
                                                  <option value='all'>ALL</option>  
                                                  <option value='OK'>OK</option>
                                                  <option value='Belum Digunakan'>belum digunakan</option>
												  <option value='Dalam Perbaikan'>dalam perbaikan</option>
                                                  <option value='Rusak'>rusak</option>
                                                  <option value='Delete'>Delete</option>
                                                  
                                                  
                                                </select>
</td>
<td>
  STATUS ISI : <br>
  <select name='sts_isi' style='width:75%'>
                                                  <option value='1'>Belum Terpakai</option>
                                                  <option value='2'>Terpakai</option>
                                                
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
              
                                                
<th>KODE KASET</th>

<th>STS CASSETTE</th>  
<th>PJPUR</th>      
<th>CASSETTE TYPE</th>    
<th>MAX CAPT</th>
<th>NO REF</th>

<th>STATUS ISI</th>
<th>TANGGAL</th>
<th>ACTION</th>



                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
foreach($table_data as $d)
{

  if($d->sts_isi==1)
  {
    $sts_isi = 'Belum Terpakai';
  }else if ($d->sts_isi==2)
  {
    $sts_isi = 'Terpakai';
  }
  $del = "-";

  if($this->session->userdata('status_ps')=="SUPERVISOR" && $this->session->userdata('posisi')!="PJPUR")
  {

    $del = "<form action='' method='POST'>
    <input name='delete' type='hidden' value='true'>
    <input name='kode_cassette' type='hidden' value='$d->kode_cassette'>
    <input type='submit' value='DELETE'>
    </form>";
  }else{
    $del = "<a href='Pemeliharaan_kaset/edit/?kode_cassette=$d->kode_cassette'>Edit</a>";
  }
// <a href='pemeliharaan_kaset/edit/?kode_cassette=$d->kode_cassette'

echo "<tr>
<td>$d->kode_cassette</td>
         
<td>$d->sts_cassette</td>

<td>$d->pjpur</td>
<td>$d->type_cassette</td>
<td>$d->max_lbr_cassette</td>
<td>$d->no_ref</td>

<td>($d->sts_isi) $sts_isi</td>

<td>$d->tanggal</td>
<td>
$del

</td>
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