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

$dp = json_decode($depot);
$depot_data = $dp->data;

?>
    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
                 
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Alokasi Uang Tunai</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        <input type='button' value='Add' data-toggle="modal" data-target="#modal_modem" >
        <input type='button' value='Done'>
                           
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                               

                   













                            

<table style='width:800px'>
    <tr>

    <td valign='TOP'>




    <table class='search' style='width:400px'>
                                  
<tr>
                                  <td style='width:120px' class='bg' > <b> Due Date:   </b> </td>
                                  <td>DueData</td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> State ID:   </b> </td>
                                  <td>XX</td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Tanggal:   </b> </td>
                                  <td>DueData</td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Bank:    </b> </td>
                                  <td>DueData</td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Depot ID:   </b> </td>
                                  <td>XX</td>
                                  </tr> 

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
                                  <td>XX</td>
                                  </tr>

                              

                               </table>








</td>
<td valign='TOP'>









<table class='search' style='width:400px'>
                               
<tr>
                                  <td style='width:40%' class='bg' > <b> Ref Master:   </b> </td>
                                  <td><?php echo $table_data[0]->REFERENC_MASTER ?></td>
                                  </tr>

<tr>
                                  <td style='width:40%' class='bg' > <b> Cash Point ID:   </b> </td>
                                  <td><?php echo $table_data[0]->CASHP_ID ?></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> CPYTYP ID:   </b> </td>
                                  <td></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Action ID:   </b> </td>
                                  <td>XX</td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Currency:   </b> </td>
                                  <td>XX</td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Total Amount:   </b> </td>
                                  <td>XX</td>
                                  </tr>

                               </table>








</td>

<td valign='TOP'>




<table class='search' style='width:400px'>
                               
<tr>
                                  <td style='width:40%' class='bg' > <b> Alokasi Uang Tunai:   </b> </td>
                                  <td> XXX</td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Uang diangkut:   </b> </td>
                                  <td>XXX</td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Kurang Angkut:   </b> </td>
                                  <td>XXX</td>
                                  </tr>

                               </table>






</td>


</tr>
</table>








                        </div>
                       
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                 <table id="datatablesSimple">
                                    <thead>
                                        <tr>
              
                                        <th>REFERENC</th>
<th>PJPUR</th>
<th>TERMINAL</th>  
<th>DENOMINASI</th>      
<th>TOTAL AMOUNT</th>    
<th>ORD_DATE</th>
<th>DUE_DATE</th>

<th>MAX_CAPT</th>
<th>STATE_ID</th>

                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
foreach($table_data as $d)
{

echo "<tr>        
<td>$d->REFERENC_MASTER</td>
<td>$d->FS_DEPOT_ID</td>            
<td>$d->CASHP_ID</td>

<td>$d->denom_id</td>
<td>$d->TOTAL_AMOUNT</td>
<td>$d->Ord_Date</td>
<td>$d->DUE_DATE</td>
<td>$d->MAX_CAPT</td>

<td>$d->STATE_ID</td>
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
        <h4 class="modal-title">Tambah Alokasi</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">



      <table class='search' style='width:100%'>
                               
                                                              <tr>
                                                                 <td style='width:40%' class='bg' > <b> Alokasi Uang Tunai:   </b> </td>
                                                                 <td> <input type='' style='width:100%'></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Sumber Dana:   </b> </td>
                                                                 <td> <input type='' style='width:100%'></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Ref Jets:   </b> </td>
                                                                 <td> XXX</td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Pemenuhan   </b> </td>
                                                                 <td> <input type='' style='width:100%'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Uang Diangkut   </b> </td>
                                                                 <td> <input type='' style='width:100%'></td>
                                                                 </tr>

                                                                 <tr>
  <td>

</td>
<td style='text-align:right'>
<button type="button" onclick="onmodem()" >Add</button>
</td>
</tr>
                                                              </table>

                                                              

      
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