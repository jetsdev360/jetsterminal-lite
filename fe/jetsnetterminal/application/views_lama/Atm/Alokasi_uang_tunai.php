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


$dt3 = json_decode($list3);
$table_data3 = $dt3->data;

$dt4 = json_decode($data_uang_angkut);
$table_data4 = $dt4->data;



?>
    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
                 
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Alokasi Uang Tunai Detail</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
 
        
       <form method='post' target='' >
       <input name='getall' type='hidden' value='<?php echo 'true'?>'>
        <input name='fs_depot_id' type='hidden' value='<?php echo $table_data[0]->FS_DEPOT_ID ?>'>
        <input name='due_date' type='hidden' value='<?php echo $table_data[0]->DUE_DATE ?>'>
        

        <?php 
        if ( $table_data3[0]->FUNDING_SOURCE == 'None')
        {
        ?>
        <input type='submit' value='Get All'>
      <?php 
        }

        ?>
      
      
      </form>
                           
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                               

                   













                            

<table style='width:800px'>
    <tr>

    <td valign='TOP'>




    <table class='search' style='width:400px'>
                      
    <tr>
                                  <td style='width:40%' class='bg' > <b> Current Date:   </b> </td>
                                  <td><?php echo date('Y-m-d'); ?> </td>
                                  </tr>




                      

<tr>
                                  <td style='width:120px' class='bg' > <b> Tanggal Isi ATM:   </b> </td>
                                  <td><?php echo $table_data[0]->DUE_DATE ?></td>
                                  </tr>

                                  
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> PJPUR:   </b> </td>
                                  <td><?php echo $table_data[0]->FS_DEPOT_ID ?></td>
                                  </tr>

   

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Bank:    </b> </td>
                                  <td><?php echo $table_data[0]->CUST_ID  ?></td>
                                  </tr>

                        

                              

                               </table>








</td>


<td valign='TOP'>




<table class='search' style='width:400px'>
                               
<tr>
                                  <td style='width:40%' class='bg' > <b> Alokasi Uang Tunai:   </b> </td>
                                  <td> <?php 
                                  
                                  if(count($table_data4) > 0)
                                  {
                                  echo number_format((int)$table_data4[0]->ALOKASI);
                                  }
                                  
                                  ?></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Uang diangkut:   </b> </td>
                                  <td><?php 
                                  
                                  if(count($table_data4)  > 0 )
                                  {
                                  
                                  echo number_format((int)$table_data4[0]->UANG_ANGKUT) ;
                                }
                                  ?></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Kurang Angkut:   </b> </td>
                                  <td><?php 

                                if(count($table_data4)  > 0 )
                                  {
                                  
                                    echo number_format((int)$table_data4[0]->KURANG_ANGKUT) ;
                                }
                                  ?></td>
                                  </tr>

                               </table>






</td>


</tr>
</table>








                        </div>
                       
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                 <table id="datatablesSimple">
                                    <thead>
                                        <tr>
              
                                      
<th>PJPUR</th>

<th>DENOMINASI</th>      
<th>ORDER AMOUNT</th>    

<th>DUE_DATE</th>

<th>ALOKASI UANG TUNAI</th>
<th>SUMBER DANA</th>
<th>REF JETS</th>
<th>PENGANGKUTAN</th>
<th>UANG DIANGKUT</th>
<th>KURANG ANGKUT</th>



<th>ACTION</th>
<th>SUPERVISOR</th>
                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
foreach($table_data3 as $d)
{


$done = '';
$edit = '';



if($d->REF_ATM == '')
{
  $edit = 'enabled';
}else if ($d->REF_ATM == 'None')
{
  $edit = 'disabled';
}


if($d->PEMENUHAN == '' || $d->FUNDING_SOURCE == 'None')
{
  $done = 'disabled';
}else{
  $done = 'enabled';
}



$dx = "";

if($this->session->userdata('status_ps') == "SUPERVISOR")
{
  $dx = "<form method='post' target='' >
  <input name='done' type='hidden' value='true'>
   <input name='fs_depot_id' type='hidden' value='".$d->FS_DEPOT_ID."'>
   <input name='due_date' type='hidden' value='".$d->DUE_DATE."'>
   <input name='denom_id' type='hidden' value='".$d->DENOM_ID."'>
   <input type='submit' value='Done' ".$done."></form>";
}

echo "<tr>        

<td>$d->FS_DEPOT_ID</td>            


<td>".number_format((int)$d->DENOM_ID)."</td>
<td>".number_format((int)$d->TOTAL_AMOUNT)."</td>

<td>$d->DUE_DATE</td>
<td>".number_format((int)$d->ALOKASI)."</td>
<td>$d->FUNDING_SOURCE</td>
<td>$d->REF_ATM</td>
<td>$d->PEMENUHAN</td>
<td>".number_format((int)$d->UANG_ANGKUT)."</td>
<td>".number_format((int)$d->KURANG_ANGKUT)."</td>


<td>
<input type='button' value='Edit' data-toggle='modal' data-target='#modal_modem' onClick='setDenom(".(int)$d->DENOM_ID.",".(int)$d->ALOKASI.",".(int)$d->TOTAL_AMOUNT.")' ".$edit.">
</td>

<td>

$dx

</td>
</tr>";
}
?>
                                        
                          
         
         
                                        
                                    </tbody>
                                </table>
                
                
                
<script>
  function setDenom(a,b,c)
  {

    if(b>0)
    {
      document.getElementById('alokasi').value = b;
      document.getElementById('pemenuhan').value = 'Lebih dari Trip 1';
    }else{
      document.getElementById('alokasi').value = 0;
      document.getElementById('pemenuhan').value = 'Trip 1';
      
    }
    document.getElementById('denom').value = a;
    document.getElementById('total_amount_check').value = c;
    
  }



  function check()
  {
    var var_alokasi = document.getElementById('alokasi').value;
    var var_total_amount_check = document.getElementById('total_amount_check').value;
    var var_uang_diangkut = document.getElementById('uang_diangkut').value;
    
    flag = 0;

    if(parseInt(var_alokasi) > parseInt(var_total_amount_check))
    {
      alert("Uang Alokasi tidak boleh lebih besar dari Total Order");
      flag++;
    }

    if(parseInt(var_uang_diangkut) > parseInt(var_alokasi))
    {
      alert("Uang diangkut tidak boleh lebih besar dari Alokasi");
      flag++;
    }


    
    if(parseInt(var_uang_diangkut) <= 0)
    {
    alert("Uang diangkut tidak boleh Kosong");
    flag++;
    }

    if(flag==0)
    {
      document.getElementById('formAlokasi').submit();
    }
  }
</script>
                
                
                
                
                
                
                
                
                        
                        
                        
                        
                        
                   
                        
                       
          
                        
                        

 




                        
                       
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


      <form action='' method='post'  id='formAlokasi'>

      <table class='search' style='width:100%'>
                               

      <input name='due_date' type='hidden' value='<?php echo $table_data[0]->DUE_DATE ?>'>
      <input name='cust_id' type='hidden' value='<?php echo $table_data[0]->CUST_ID ?>'>
      <input name='fs_depot_id' type='hidden' value='<?php echo $table_data[0]->FS_DEPOT_ID ?>'>
      <input name='crncy_id' type='hidden' value='<?php echo 'IDR' //$table_data[0]->CRNCY_ID ?>'>
      <input name='actn_id' type='hidden' value='<?php echo '1' // $table_data[0]->ACTN_ID ?>'>  
      <input name='total_amount' type='hidden' value='<?php echo $table_data[0]->TOTAL_AMOUNT ?>'>
      <input name='kode_rcc' type='hidden' value='<?php echo $this->session->userdata('kd_rcc'); ?>'>
      <input name='kode_depo' type='hidden' value='<?php echo $this->session->userdata('kd_depo'); ?>'>
      <input name='jets_sts' type='hidden' value='0'>



      <tr>
                                                                 <td style='width:40%' class='bg' > <b> Total Order:   </b> </td>
                                                                 <td> <input name='total_order'  id='total_amount_check'  type='' style='width:100%' readonly></td>
                                                                 </tr>
                               

                                                              <tr>
                                                                 <td style='width:40%' class='bg' > <b> Alokasi Uang Tunai:   </b> </td>
                                                                 <td> <input name='alokasi'  id='alokasi' type='' style='width:100%' ></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Sumber Dana:   </b> </td>
                                                                 <td> 

                                                                 <select name='funding_source' style='width:100%;font-size:12px; padding:0.3em' >
                                                                  <option >Bank</option>
        
                                                                </select>
                                                                
                                                                </td>
                                                                 </tr>
                                                                

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
                                                                 <td>
                                                                 <input type='text' id='denom' name='denom_id' value='' readonly>
                                                                 </td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Ref Jets:   </b> </td>
                                                                 <td> <input name='ref_atm'  type='' style='width:100%' value='<?php  echo 'JB-AUT-'.substr(time(),5,10); ?>' readonly></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Pemenuhan   </b> </td>
                                                                 <td> 
                                                                 <select name='pemenuhan' id='pemenuhan' style='width:100%;font-size:12px; padding:0.3em' >
                                                                  <option value='Trip 1'>Trip 1</option>
                                                                  <option value='Lebih dari Trip 1'>Lebih dari 1 Trip</option>
                                                                  
                                                                </select>
                                                                
                                                                </td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Uang Diangkut   </b> </td>
                                                                 <td> <input name='uang_diangkut' id='uang_diangkut' type='' style='width:100%' value='0'></td>
                                                                 </tr>

                                                                 <tr>
  <td>

</td>
<td style='text-align:right'>
<button type="button"  onClick='check()' >Add</button>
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

         


 </body>