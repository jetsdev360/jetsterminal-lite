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
                                        <h2 class="display-6 mb-0">Kas Keluar Cabang ke Cabang Pooling</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
        <form action='' id='submitForm' method='post'>    

        <?php 
     ///   if($this->session->userdata('status_ps')=="SUPERVISOR")
     //   {
      ?>

        <!-- <input type='button' onClick='check()' value='Save'> -->
			<button class="btn btn-block btn-success btn-sm"  type='button' onClick='check()' value='Save'>
					<i class="fa fa-save"></i> Save
			</button>
			<button class="btn btn-block btn-secondary btn-sm" type="button" onclick="history.back()">
					<i class="fa fa-arrow-left"></i> Back
			</button>
        <?php 
      //  }
        ?>
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-2">
                               

            




                           


                        </div>
                       
                
                
                
                
                
                
                
                
                    
                
                
                
                
       
<table style='width:800px'>
    <tr>

    <td valign='TOP'>




    <table class='search' style='width:400px'>
                
                <input name='add' type='hidden' value='true'>
                
                 
    <tr>
                                  <td style='width:40%' class='bg' > <b> Ref Keluar:   </b> </td>
                                  <td><input name='ref_keluar' type='text' value='<?php  echo 'JB-KEL-'.substr(time(),5,10); ?>' readonly> </td>
                                  </tr>
 

<tr>
                                  <td style='width:120px' class='bg' > <b> Tanggal:   </b> </td>
                                  <td><input name='tanggal' type='text' value='<?php echo DATE('Y-m-d'); ?>' readonly></td>
                                  </tr>

                                  
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Bank:    </b> </td>
                                  <td><input name='bank'  id='bank' type='text' value='<?php echo $this->session->userdata('kode_bank');?>' readonly></td>
                                  </tr>

         
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> PJPUR:    </b> </td>
                                  <td>
                                    
                                  <select name='pjpur' id='pjpur' style='width:75%' onChange='changeVault();>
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
             
                        
 

<tr>
                                  <td style='width:120px' class='bg' > <b> User ID:   </b> </td>
                                  <td><input name='user_id' type='text' value='<?php echo $this->session->userdata('user_id');?>' readonly></td>
                                  </tr>

                            



                        
   

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Tujuan Vault:    </b> </td>
                                  <td>


                                  <select name='tujuan'>
                                  <option value='Setor Bank Indonesia'>Setor Bank Indonesia</option>
                                        </select>
                                
                                
                                
                                </td>
                                  </tr>

                           
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Dari Vault:    </b> </td>
                                  <td>
                                  <select name='vault' id='vault'>

                                  <option value='<?php echo $this->session->userdata('depot_atm');?>-03'>Vault Sorted ATM</option>
                                  <option value='<?php echo $this->session->userdata('depot_atm');?>-04'>Vault Sisa Kas ATM</option>

                                        </select>
                                      
                                      </td>
                                  </tr>


                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Denom:    </b> </td>
                                  <td>
                                        
                                  <select name='denom' id="denom" onChange='getEmisi();getVaultDenom();' >
                                  <option value=''></option>
        
                                                                 <option value='100000'>100.000</option>
                                                                 <option value='50000'>50.000</option>
        
    </select>
                                  </td>
                                  </tr>

                        
                                     

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Kualitas:    </b> </td>
                                  <td>

                                  <select name='kualitas' id='kualitas'>
                                    <option value='Good'>Good</option>
                                    <option value='Medium'>Medium</option>
                                    <option value='Bad'>Bad</option>
                                    </select>

                                  </td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Emisi:    </b> </td>
                                  <td>

                                  <select name='emisi' id="emisi"  onChange='getVaultDenomEmisi()' >
                                                               
                                                               </select>


                                  </td>
                                  </tr>
                                     


                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Lembar:    </b> </td>
                                  <td><input name='lembar' id='lembar' type='text' value='' onChange='calculate()'></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Nominal: </b> </td>
                                  <td>
                                  <div id='nominal_show' class='money'><b>0</b></div>
                                    <input name='nominal' id='nominal' type='hidden' value='' readonly>
                                  
                                  </td>
                                  </tr>



                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Stok Tersedia: </b> </td>
                                  <td>
                                 
                                    <input name='limit' id='limit' type='text' value='' readonly>
                                  
                                  </td>
                                  </tr>

      
                                  
                        
</table>
                        
                      
                   
</td>
<td style='vertical-align:top'>



<div>Vault Sorted ATM</div>
<style>
.vault {
  border: 1px solid black;
  border-collapse: collapse;
  padding:0.4em;
}
  </style>

 <table class='vault' style='width:100%' id='vaultList'>
  <tr>
  <th class='vault'> 
  Denom
</th>
<th class='vault'>
  Emisi
</th>
<th class='vault'>
Kualitas
</th>
<th class='vault'>
Lembar
</th>
</tr>




</table>






<script>

function check()
{
  

  nominal = document.getElementById('nominal').value;
  limit = document.getElementById('limit').value;

  if(parseInt(nominal)  <= parseInt(limit) )
  {
  document.getElementById('submitForm').submit();
  }else{
    alert("Vault tidak mencukupi");
  }



}


getVaultDenom();
function getVaultDenom()
{
  $("#vaultList").empty();
    // Menggunakan AJAX untuk mengambil data
    denom = document.getElementById('denom').value;
    pjpur = document.getElementById('pjpur').value;
    v= document.getElementById('vault').value;
    vault = v.substring(v.length - 1);
    //alert(vault);

    //alert(denom);
    //alert(pjpur);
    $.ajax({
        url: '<?php echo base_url(''); ?>Atm/General/vault_sorted_denom_kancako?denom='+denom+'&pjpur='+pjpur+'&vault='+vault, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;



            $("#vaultList").append("<tr>" +
                                                "<th class='vault'>Denom</td>" +
                                                "<th class='vault'>Emisi</td>" +
                                                "<th class='vault'>Kualitas</td>" +
                                                "<th class='vault'>Lembar</td>" +
                                                
                                            "</tr>");



            for(var i=0; i<len; i++){
          
                //alert(response[i]['DENOM_ID']);
                $("#vaultList").append("<tr>" +
                                                "<td class='vault'>" + response[i]['DENOM_ID'] + "</td>" +
                                                "<td class='vault'>" + response[i]['EMISI'] + "</td>" +
                                                "<td class='vault'>" + response[i]['KUALITAS'] + "</td>" +
                                                "<td class='vault'>" + response[i]['LEMBAR'] + "</td>" +
                                                
                                            "</tr>");



            }
        }
    });
  }






  
  function getVaultDenomEmisi()
{

    // Menggunakan AJAX untuk mengambil data
    denom = document.getElementById('denom').value;
    emisi = document.getElementById('emisi').value;
    pjpur = document.getElementById('pjpur').value;
    kualitas = document.getElementById('kualitas').value;
    v= document.getElementById('vault').value;
    vault = v.substring(v.length - 1);
    bank = document.getElementById('bank').value;
 
    //alert(denom);
    //alert(pjpur);
    //valert(emisi);
    //alert(vault);
    //alert(bank);
    //alert(kualitas);

   // document.getElementById('limit').value = 0;
//alert(kualitas);
    $.ajax({
        url: '<?php echo base_url(''); ?>Atm/General/vault_sorted_denom_emisi_kancako?denom='+denom+'&pjpur='
        +pjpur+'&emisi='+emisi+'&kualitas='+kualitas+'&vault='+vault+'&bank='+bank, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){

         // alert("hello");
            var len = response.length;
           
            if(len>0)
            {
            document.getElementById('limit').value = response[0]['SORTED'];
            }else{
              document.getElementById('limit').value = 0;
            }
               
        }
    });


  }




function changeVault()
{

var pjpur = document.getElementById('pjpur').value;
alert(pjpur);
var vaultAR = [['Vault Sorted ATM','03'],
                ['Vault Sisa Kas ATM','04']];

//alert(vaultAR.length);

$("#vault").empty();
for(var i=0; i<vaultAR.length; i++){
  


                $("#vault").append("<option value='"+pjpur+"-"+vaultAR[i][1]+"'>"+vaultAR[i][0]+"</option>");
            }

  




}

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


  
function coma(x){
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

  function calculate()
{
  a = document.getElementById('lembar').value;
  b = document.getElementById('denom').value;
  c = a*b;
  document.getElementById('nominal').value = c;
  document.getElementById('nominal_show').innerHTML = coma(c);

}


  </script>





<table class='search' style='width:400px'>
                
                <input name='add' type='hidden' value='true'>
                
    
      
                        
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
