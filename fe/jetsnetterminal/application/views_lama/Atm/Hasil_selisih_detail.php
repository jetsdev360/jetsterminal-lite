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
                                        <h2 class="display-6 mb-0">Hasil Selisih Detail </h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
   


        <form method='post' target='' >
<input name='done' type='hidden' value='true'>


 <input name='ref_atm' type='hidden' value='<?php echo $this->input->get['ref_atm']; ?>'>
 <input name='user_svr' type='hidden' value='<?php echo $this->session->userdata('user_id'); ?>'>
 <input name='selisih' type='hidden' value='<?php echo $this->input->get['selisih']; ?>'>
 
 <input type='submit' value='Done' >



                           
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                               

                   













                            

<table style='width:800px'>
    <tr>

    <td valign='TOP'>




    <table class='search' style='width:400px'>
                      
    <tr>
                                  <td style='width:40%' class='bg' > <b> Nomor OR:   </b> </td>
                                  <td><?php echo date('Y-m-d'); ?> </td>
                                  </tr>




<tr>



                      
       
<tr>
                                  <td style='width:40%' class='bg' > <b> Tanggal:   </b> </td>
                                  <td><?php echo $table_data[0]->tanggal ?></td>
                                  </tr>


                                         
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Jam:   </b> </td>
                                  <td><?php echo $table_data[0]->jam ?></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Ref Hasil:   </b> </td>
                                  <td><?php echo $table_data[0]->ref_hasil ?></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> REF ATM:   </b> </td>
                                  <td><?php echo $table_data[0]->ref_atm ?></td>
                                  </tr>



   
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> IDR:   </b> </td>
                                  <td><?php echo $table_data[0]->crncy_id ?></td>
                                </td>
                                  </tr>

                                  
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
                                  <td><?php echo $table_data[0]->denom_id ?></td>
                                  </tr>

                                 
                                         
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Tipe Denom:   </b> </td>
                                  <td><?php echo $table_data[0]->type_den ?></td>
                                  </tr>


                                  
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Emisi:   </b> </td>
                                  <td><?php echo $table_data[0]->emisi ?></td>
                                  </tr>

                                        
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Kualitas:   </b> </td>
                                  <td><?php echo $table_data[0]->kualitas ?></td>
                                  </tr>
                                 
                                         
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
                                  <td><?php echo $table_data[0]->pcs ?></td>
                                  </tr>

                                        
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Amount:   </b> </td>
                                  <td><?php echo $table_data[0]->amount ?></td>
                                  </tr>

                                 

       

                                  

                                  

                                 



                                 


                                 


                                 


                                 



                                 


                                 




                                 
                               </table>








</td>


<td valign='TOP'>




<table class='search' style='width:400px'>

                                 
                     
                                 
                                         
<tr>
                                  <td style='width:40%' class='bg' > <b> User ID:   </b> </td>
                                  <td><?php echo $table_data[0]->userid ?></td>
                                  </tr>


                                       
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Selisih:   </b> </td>
                                  <td><?php echo $table_data[0]->selisih ?></td>
                                  </tr>

                                 
                                         
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Tgl Selesai:   </b> </td>
                                  <td><input type='text' name = 'tgl_selesai' value='<?php echo date("Y-m-d");  ?>'></td>
                                  </tr>

                                         
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Jam Selesai:   </b> </td>
                                  <td><input type='hour' name='jam_selesai' value='<?php echo date("h:i:s"); ?>'></td>
                                  </tr>

                                        
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Status:   </b> </td>
                                  <td><?php echo $table_data[0]->selisih ?></td>
                                  </tr>


                                         
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Vault ID:   </b> </td>
                                  <td><?php echo $table_data[0]->vault_id ?></td>
                                  </tr>

                                         
                                  

                                        
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Proses:   </b> </td>
                                  <td>

                                  <?php 
                                  if($table_data[0]->selisih == "Selisih Kurang" || $table_data[0]->selisih == "Uang Palsu" || $table_data[0]->selisih == "Uang Rusak" || $table_data[0]->selisih == "Uang Mutilasi")
                                  {
                                  ?>
                                  <select name='sts_kirim' > 
                                          <option value='1'>UNPAID</option>
                                          <option value='2'>PAID</option>
                                          <option value='3'>RETURN</option>
                                  </select>
                                  <?php 
                                  }
                                  ?>

                                  <?php 
                                  if($table_data[0]->selisih == "Selisih Lebih")
                                  {
                                  ?>
                                  <select name='sts_kirim' > 
                                          <option value='1'>UNPAID</option>
                                          <option value='3'>RETURN</option>
                                  </select>
                                  <?php 
                                  }
                                  ?>
                                  </td>
                                  </tr>

                                  
                                 

                                 


                                 


                               </table>






</td>


</tr>
</table>








                        </div>
                       
                
                
                
                        </form>
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                        
                        
                        
                        
                        
                   
                        
                       
          
                        
                        

 




                        
                       
                    </div>
                    
                    
                    
                    







                </main>
                
          

                
                
                
                
                
                
              
                
    
    
    
    
    
    
    
    

    








<div class="modal" id="modal_modem">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Header Modal -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Sortasi</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">


      <form action='' method='post' id='formSubmit'>
      <input type='hidden' name='add' value= 'true'>

      <input type='hidden' name='ref_atm' value= '<?php echo $this->input->get['ref_atm']; ?>'>
      <input type='hidden' name='actn_id' value= '02'>
      <input type='hidden' name='den_amt' value= '0'>
      <input type='hidden' name='ref_hasil' value= 'JB-HSL-<?php echo substr(time(),5,10);?>'>
      <input type='hidden' name='tanggal' value= '<?php echo date('Y-m-d'); ?>'>
      <input type='hidden' name='jam' value= '0'>
      <input type='hidden' name='user_id' value= '<?php echo $this->session->userdata('user_id'); ?>'>
      <input type='hidden' name='proses' value= '0'>
      <input type='hidden' name='uns_amt' value= '0'>
      
      <input type='hidden' name='dept1_id' value= '<?php echo $this->session->userdata('user_id'); ?>'>
      <input type='hidden' name='vault_id' value= '<?php echo $table_data[0]->FS_DEPOT_ID ?>-03'>
      <input type='hidden' name='kode_depo' value= '0'>
      <input type='hidden' name='kode_rcc' value= '0'>
      <input type='hidden' name='cust_id' value= '<?php echo $table_data[0]->CUST_id ?>'>
      <input type='hidden' name='user_svr' value= '0'>
      <input type='hidden' name='sts_inv' value= '0'>
      <input type='hidden' name='selisih' value= '0'>
      <table class='search' style='width:100%'>
                               
                                                                <tr>
                                                                 <td style='width:40%' class='bg' > <b> Nomor OR:   </b> </td>
                                                                 <td> <input name='nomor_or' id='nomor_or' type='' style='width:100%' value=''></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Ref Hasil:   </b> </td>
                                                                 <td> <input name='ref_hasil'  id='ref_hasil' type='' style='width:100%' value='JB-HSL-<?php echo substr(time(),5,10);?>'></td>
                                                                 </tr>

                                                              <tr>
                                                                 <td style='width:40%' class='bg' > <b> Currency:   </b> </td>
                                                                 <td> <input name='crncy_id'  type='' style='width:100%' value='IDR'></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
                                                                 <td> <input name='denom_id' id='denom_id' type='' style='width:100%' value='<?php echo $table_data[0]->denom_id; ?>'></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Type:   </b> </td>
                                                                 <td> 

                                                                 <select name='type_den'>
                                                                
                                                                  <option value='Notes'>Notes</option>
                                                                 </select>

                                                                 </td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Pcs   </b> </td>
                                                                 <td> <input name='pcs' id='pcs'  type='' style='width:100%' value='' onChange='calculate()'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Total   </b> </td>
                                                                 <td> <input name='amount' id='amount' type='' style='width:100%' value='' ></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Emisi   </b> </td>
                                                                 <td> <select name='emisi' id="dataEmisi" style='width:100%'>
        
        </select>
    
                                                                 </td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kualitas   </b> </td>
                                                                 <td>
                                                                 <select name='kualitas'>
                                                                  <option value='Good'>Good</option>
                                                                  <option value='Medium'>Medium</option>
                                                                  <option value='Bad'>Bad</option>
                                                                 </select>
                                                                 </td>
                                                                 </tr>

                                                                
                                                                 <tr>
  <td>

</td>
<td style='text-align:right'>
<button type="button" onClick='check()' >Add</button>
</td>
</tr>
                                                              </table>

                                                           
</form>




<script>

function calculate()
{
  a = document.getElementById('pcs').value;
  b = document.getElementById('denom_id').value;
  c = a*b;

  document.getElementById('amount').value = c;
}





function check()
  {
    var var_nomor_or = document.getElementById('nomor_or').value;
    var var_pcs = document.getElementById('pcs').value;
    var var_total = document.getElementById('amount').value;
    var var_unsorted = document.getElementById('unsorted').value;

    flag = 0;

    if(var_nomor_or=='')
    {
      alert("Nomor OR Tidak Boleh Kosong");
      flag++;
    }

    if(var_pcs=='' || var_pcs==0)
    {
      alert("PCS Tidak Boleh Kosong");
      flag++;
    }

    if(parseInt(var_total) > parseInt(var_unsorted))
    {
      alert("Total tidak boleh melebihi total Unsorted");
      flag++;
    }

    if(flag==0)
    {
      document.getElementById('formSubmit').submit();
    }
  }




function getEmisi()
{

  denom = document.getElementById('denom_id').value;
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

      
      </div>

  
      <div class="modal-footer">
  
       
      </div>

    </div>
  </div>
</div>
































<div class="modal" id="modal_selisih">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Header Modal -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Selisih</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">


      <form action='' method='post'>
      <input type='hidden' name='insert_selisih' value= 'true'>

      <input type='hidden' name='ref_atm' value= '<?php echo $this->input->get['ref_atm']; ?>'>
      <input type='hidden' name='actn_id' value= '02'>
      <input type='hidden' name='den_amt' value= '0'>
      <input type='hidden' name='ref_hasil' value= 'JB-HSL-<?php echo substr(time(),5,10);?>'>
      <input type='hidden' name='tanggal' value= '<?php echo date('Y-m-d'); ?>'>
      <input type='hidden' name='jam' value= '0'>
      <input type='hidden' name='user_id' value= '<?php echo $this->session->userdata('user_id'); ?>'>
      <input type='hidden' name='proses' value= '0'>
      <input type='hidden' name='uns_amt' value= '0'>
      
      <input type='hidden' name='dept1_id' value= '<?php echo $this->session->userdata('user_id'); ?>'>
      <input type='hidden' name='vault_id' value= '<?php echo $table_data[0]->FS_DEPOT_ID ?>-03'>
      <input type='hidden' name='kode_depo' value= '0'>
      <input type='hidden' name='kode_rcc' value= '0'>
      <input type='hidden' name='cust_id' value= '<?php echo $table_data[0]->CUST_id ?>'>
      <input type='hidden' name='user_svr' value= '0'>
      <input type='hidden' name='sts_inv' value= '0'>

      <table class='search' style='width:100%'>
                               
                                                                <tr>
                                                                 <td style='width:40%' class='bg' > <b> Nomor OR:   </b> </td>
                                                                 <td> <input name='nomor_or'  type='' style='width:100%' value=''></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Ref Hasil:   </b> </td>
                                                                 <td> <input name='ref_hasil'  type='' style='width:100%' value='JB-HSL-<?php echo substr(time(),5,10);?>'></td>
                                                                 </tr>

                                                              <tr>
                                                                 <td style='width:40%' class='bg' > <b> Currency:   </b> </td>
                                                                 <td> <input name='crncy_id'  type='' style='width:100%' value='IDR'></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
                                                                 <td> <input name='denom_id' id='denom_id' type='' style='width:100%' value='<?php echo $table_data[0]->denom_id; ?>'></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Type:   </b> </td>
                                                                 <td> 

                                                                 <select name='type_den'>
                                                                
                                                                  <option value='Notes'>Notes</option>
                                                                 </select>

                                                                 </td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Pcs   </b> </td>
                                                                 <td> <input name='pcs' id='pcs'  type='' style='width:100%' value='' onChange='calculate()'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Total   </b> </td>
                                                                 <td> <input name='amount' id='amount' type='' style='width:100%' value='' ></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Emisi   </b> </td>
                                                                 <td><select name='emisi'>
                                                                  <option value='2012'>2012</option>
                                                                 </select>
                                                                 </td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kualitas   </b> </td>
                                                                 <td>
                                                                 <select name='kualitas'>
                                                                  <option value='Good'>Good</option>
                                                                  <option value='Medium'>Medium</option>
                                                                  <option value='Bad'>Bad</option>
                                                                 </select>
                                                                 </td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Selisih   </b> </td>
                                                                 <td> <select name='selisih'>
                                                                 <option value=''></option>
                                                                 
                                                                  <option value='Selisih Lebih'>Selisih Lebih</option>
                                                                  <option value='Selisih Kurang'>Selisih Kurang</option>
                                                                  <option value='Uang Rusak'>Uang Rusak</option>
                                                                  <option value='Uang Mutilasi'>Uang Mutilasi</option>
                                                                  <option value='Uang Palsu'>Uang Palsu</option>
                                                                  <option value='Sisipan Kurang'>Sisipan Kurang</option>
                                                                  <option value='Sisipan Lebih'>Sisipan Lebih</option>
                                                                  
                                                                 
                                                                 
                                                                 
                                                                 
                                                                 
                                                                 
                                                                 </select>


                                                                 </td>
                                                                 </tr>
                                                                 <tr>
  <td>

</td>
<td style='text-align:right'>
<button type="submit"  >Add</button>
</td>
</tr>
                                                              </table>

                                                           
</form>




<script>

function calculate2()
{
  a = document.getElementById('pcs2').value;
  b = document.getElementById('denom_id2').value;
  c = a*b;

  document.getElementById('amount2').value = c;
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
