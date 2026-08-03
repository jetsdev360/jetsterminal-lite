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

$dt2 = json_decode($list2);
$table_data2 = $dt2->data;

$dt3 = json_decode($list3);
$table_data3 = $dt3->data;


?>
    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
                 
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Sisa Kas ATM Detail </h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
       
          
                                    <form method='post' target='' >


                                    <?php 
        if($this->session->userdata('status_ps')=="SUPERVISOR")
        {
      ?>
       <input name='done' type='hidden' value='<?php echo 'true'?>'>
        <input name='referenc_master' type='hidden' value='<?php echo $table_data[0]->referenc_master ?>'>

        <input type='submit' value='Done'>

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

                                  <tr>
                                  <td style='width:120px' class='bg' > <b> Bank:   </b> </td>
                                  <td><?php echo $table_data[0]->cust_id ?></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> PJPUR:   </b> </td>
                                  <td><?php echo $table_data[0]->fs_depot_id ?></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Terminal:   </b> </td>
                                  <td><?php echo $table_data[0]->cashp_id ?></td>
                                  </tr>



                                  <tr>
                                  <td style='width:120px' class='bg' > <b> Tanggal Pengisian ATM:   </b> </td>
                                  <td><?php echo $table_data[0]->due_date ?></td>
                                  </tr>

                 

   
                             
                                  
                             
                                  

                                 
                               </table>








</td>


<td valign='TOP'>




<table class='search' style='width:400px'>

                                

                               </table>






</td>


</tr>
</table>








                        </div>
                       
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
            
                        <table id="datatablesSimple">
                                    <thead>
                                        <tr>
              
<th>Kode Kaset</th>
<th>Tipe Kaset</th>
<th>Status Kaset</th>
<th>Denom</th>  
<th>Kualitas</th>  
<th>Emisi</th>  
<th>Lembar Pengisian</th>      
<th>Nominal Pengisian</th>    
<th>Lembar Sisa Kas ATM</th>      
<th>Nominal Sisa Kas ATM</th>    
<th>Action</th>    


                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
       $total_sisa = 0;
foreach($table_data2 as $d)
{

  $total_sisa+=$d->nominal_sisa;

  if($d->lembar_sisa!='' or $d->lembar_sisa!=0)
  {
    $isi = "disabled";
  }else{
    $isi = "enabled";
  }
  
echo "<tr>        
<td>$d->kode_cassette</td>
<td>$d->type_cassette</td>            

<td>$d->sts_cassette</td>            

<td>".number_format((int)$d->denom_id)."</td>

<td>$d->kualitas</td>       
<td>$d->emisi</td>     


<td>".number_format((int)$d->lembar)."</td>
<td>".number_format((int)$d->nominal)."</td>
<td>".number_format((int)$d->lembar_sisa)."</td>
<td>".number_format((int)$d->nominal_sisa)."</td>
<td>


<input type='button' value='Add Sisa Pengisian' data-toggle='modal' data-target='#modal_modem' onClick=\"setData('$d->kode_cassette','$d->denom_id','$d->emisi','$d->kualitas','$d->sts_cassette','$d->type_cassette','$d->sts_isi','$d->type_cassette')\" ".$isi.">

</td>



</tr>";
}



echo "<tr>        
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>

<td><b>Total</b></td>
<td><b>".number_format((int)$total_sisa)."</b>  </td>

<td></td>
</tr>";


?>
                                        
                          
         
         
                                        
                                    </tbody>
                                </table>
                
                
                
                
                
<script>
function setData(a,b,c,d,e,f,g,h)
{

  if(h=='Cassette Reject')
  {
  getEmisi();
  }

  document.getElementById('kode_cassette').value = a;
  document.getElementById('denom_id').value = b;
  document.getElementById('emisi').value = c;
  document.getElementById('kualitas').value = d;
  document.getElementById('sts_cassette').value = e;
  document.getElementById('type_cassette').value = f;
  document.getElementById('sts_isi').value = g;
  document.getElementById('type_cassette').value = h;


}


function setEmisi()
{
  var x =   document.getElementById('dataEmisi').value;
  document.getElementById('emisi').value = x;
}

function coma(x){
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function calculate()
{
  a = document.getElementById('lembar').value;
  b = document.getElementById('denom_id').value;
  c = a*b;
  document.getElementById('nominal').value = c;

  document.getElementById('nominal_show').innerHTML = coma(c);

}
</script>
                
                
                
                
                
                        
                        
                        
                        
                        
                   
                        
                       
          <hr>
                        


<h4>Kaset Reject</h4>

<table id="datatablesSimple2">
                                    <thead>
                                        <tr>
              
<th>Kode Kaset</th>
<th>Tipe Kaset</th>
<th>Status Kaset</th>
<th>Denom</th>  
<th>Kualitas</th>  
<th>Emisi</th>  
<th>Lembar Pengisian</th>      
<th>Nominal Pengisian</th>    
<th>Lembar Sisa Kas ATM</th>      
<th>Nominal Sisa Kas ATM</th>    
<th>Action</th>    


                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
       $total_sisa = 0;
foreach($table_data3 as $d)
{

  $total_sisa+=$d->nominal_sisa;

  if($d->lembar_sisa!=null)
  {
    $isi = "disabled";
  }else{
    $isi = "enabled";
  }
  
echo "<tr>        
<td>$d->kode_cassette</td>
<td>$d->type_cassette</td>            

<td>$d->sts_cassette</td>            

<td>".number_format((int)$d->denom_id)."</td>

<td>$d->kualitas</td>       
<td>$d->emisi</td>     


<td>".number_format((int)$d->lembar)."</td>
<td>".number_format((int)$d->nominal)."</td>
<td>".number_format((int)$d->lembar_sisa)."</td>
<td>".number_format((int)$d->nominal_sisa)."</td>
<td>


<input type='button' value='Add Sisa Pengisian' data-toggle='modal' data-target='#modal_modem' onClick=\"setData('$d->kode_cassette','$d->denom_id','$d->emisi','$d->kualitas','$d->sts_cassette','$d->type_cassette','0','$d->type_cassette')\" ".$isi.">

</td>



</tr>";
}



echo "<tr>        
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>

<td><b>Total</b></td>
<td><b>".number_format((int)$total_sisa)."</b>  </td>

<td></td>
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
        <h4 class="modal-title">Tambah Sisa Kas ATM</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">


      <form action='' method='post'>

      <input type='hidden' name='add' value='true'>
      <input type='hidden' name='tanggal' value='2024-04-04'>
      <input type='hidden' name='bank' value='<?php echo $table_data[0]->cust_id ?>'>
      <input type='hidden' name='pjpur' value='<?php echo $table_data[0]->fs_depot_id ?>'>
      <input type='hidden' name='due_date' value='<?php echo $table_data[0]->due_date ?>'>
      <input type='hidden' name='referenc_master' value='<?php echo $this->input->get['referenc_master']; ?>'>
      <input type='hidden' name='state_id' value='<?php echo $table_data[0]->state_id ?>'>
      <input type='hidden' name='cashp_id' value='<?php echo $table_data[0]->cashp_id ?>'>
      <input type='hidden' name='user_id' value=''>
      <input type='hidden' name='sts_cassette' id='sts_cassette' value=''>
      <input type='hidden' name='user_svr' value=''>
      
      <input type='hidden' name='sts_isi' value=''>





      <table class='search' style='width:100%'>
                               
                                                              <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kode Kaset:   </b> </td>
                                                                 <td> <input name='kode_cassette' id='kode_cassette' type='' style='width:100%' readonly></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Tipe Kaset:   </b> </td>
                                                                 <td> <input name='type_cassette' id='type_cassette' type='' style='width:100%' readonly></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
                                                                 <td> 
                                                                 <input type='text' name='denom_id' id='denom_id' readonly>

                                                                 <!-- select name='denom_id' id="denom_id" style='width:100%' >
                                                                 <option value='100000'>100.000</option>
                                                                 <option value='50000'>50.000</option>
        
    </select /-->
                                                                 
                                                                </td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> emisi:   </b> </td>
                                                                 <td>
                                                                 <input name='emisi' id='emisi' type='text' style='width:100%' readonly>

                                                             
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kualitas:   </b> </td>
                                                                 <td> 
                                                                  
                                                                <input type='text' name='kualitas' id='kualitas' readonly>

                                                                <!--select name='kualitas' id='kualitas' style='width:100%' onChange='getVaultDenomEmisi()'>
                                                                <option value='' ></option>
                                                                  <option value='good' >Good</option>
                                                                  <option value='medium' >Medium</option>
                                                                  
                                                                
                                                                </select /-->


                                                                </td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Lembar   </b> </td>
                                                                 <td> <input name='lembar' id='lembar'  type='' style='width:100%' onChange='calculate()'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Nominal   </b> </td>
                                                                 <td> 
                                                                 <div id='nominal_show' class='money'><b>0</b></div>
                                                                 <input name='nominal'id='nominal' type='hidden' style='width:100%' readonly>
                                                                
                                                                </td>
                                                                 </tr>


                                                               
  <td>

</td>
<td style='text-align:right'>
<button type="submit"  >Add</button>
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

<script>


function getEmisi()
{

  
  denom = document.getElementById('denom_id').value;
  //alert(denom);
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: 'http://127.0.0.1:8080/jetbalance/atm/General/denom_emisi?denom='+denom +'&type=Notes', // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
            for(var i=0; i<len; i++){
                var id = response[i]['tahun'];
                var nama = response[i]['tahun'];
                $("#dataEmisi").append("<option value='"+id+"'>"+nama+"</option>");
            }
        }
    });
  }


  </script>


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
