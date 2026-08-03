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


?>
    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
                 
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Pengisian ATM Detail </h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        <input type='button' value='Add' data-toggle="modal" data-target="#modal_modem" onClick='getEmisi();getKasetOk();getVaultDenom();' >
        
       <form method='post' target='' id='formDone' >

       <?php 
        if($this->session->userdata('status_ps')=="SUPERVISOR")
        {
      ?>


       <input name='done' type='hidden' value='<?php echo 'true'?>'>
        <input name='referenc_master' type='hidden' value='<?php echo $table_data[0]->referenc_master ?>'>

        <input type='button' value='Done' onClick='check_reject()'>
      
      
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
                                  <td style='width:120px' class='bg' > <b> PJPUR:   </b> </td>
                                  <td><?php echo $table_data[0]->fs_depot_id ?></td>
                                  </tr>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Ref Master:   </b> </td>
                                  <td><?php echo $table_data[0]->referenc_master ?></td>
                                  </tr>



<tr>
                                  <td style='width:120px' class='bg' > <b> ID Mesin:   </b> </td>
                                  <td><?php echo $table_data[0]->cashp_id ?></td>
                                  </tr>

                              
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Bank:   </b> </td>
                                  <td><?php echo $table_data[0]->cust_id ?></td> 
                                  </tr>

   
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Due Date:   </b> </td>
                                  <td><?php echo $table_data[0]->due_date ?></td>
                                  </tr>

                                     
                                  
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Total Order:   </b> </td>
                                  <td><?php echo number_format($table_data[0]->total_amount) ?></td>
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
<th>Status Kaset</th>
<th>Denom</th>  
<th>Lembar</th>      

<th>Emisi</th>    
<th>Kualitas</th>    
<th>Nominal</th>    
<th>Action</th>    

                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
       $total_isi=0;
       
foreach($table_data2 as $d)
{
$total_isi +=$d->nominal;
echo "<tr>        
<td>$d->kode_cassette</td>
<td>$d->sts_cassette</td>            

<td>".number_format((int)$d->denom_id)."</td>
<td>".number_format((int)$d->lembar)."</td>

<td>$d->emisi</td>            
<td>$d->kualitas</td>            
<td>".number_format((int)$d->nominal)."</td>

<td>
<form action='' method='post'>
<input type='hidden' name = 'delete' value='true'>
<input type='hidden' name = 'referenc_master' value='".$d->referenc_master."' >
<input type='hidden' name = 'kode_kaset' value='".$d->kode_cassette."' >
<input type='hidden' name = 'denom_id' value='".$d->denom_id."' >
<input type='hidden' name = 'emisi' value='".$d->emisi."' >
<input type='hidden' name = 'kualitas' value='".$d->kualitas."' >
<input type='hidden' name = 'lembar' value='".$d->lembar."' >
<input type='submit' value='Delete'>
</form>
</td>            

</tr>";

}

echo "<input type='hidden' id='total_isi' value='".$total_isi."'>";





echo "<tr>        
<td></td>
<td></td>
<td></td>
<td></td>
<td></td>
<td><b>Total</b></td>
<td><b>".number_format((int)$total_isi)."</b></td>

<td>

</td>            

</tr>";




?>
                                        
                          
         
         
                                        
                                    </tbody>
                                </table>
                
                
                
                
                
                
                
                
                
                
                
                
                        
                        
                        
                        
                        
                   
                        
                       
          
                        
                        

 




                        
                       
                    </div>
                    
                    
                    
                    







                </main>
                
          

                
                
                
                
                
                
              
                
    
    
    
    
    
    
    
    

    








<div class="modal" id="modal_modem" >
  <div class="modal-dialog" >
    <div class="modal-content" >

      <!-- Header Modal -->
      <div class="modal-header">
        <h4 class="modal-title">Tambah Pengisian</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">


      <form action='' method='post' id='formSubmit'>
      <input type='hidden' name='add' value='true'>
      <input type='hidden' name='tanggal' value='2024-04-04'>
      <input type='hidden' name='bank' value='<?php echo $table_data[0]->cust_id ?>'>
      <input type='hidden' name='pjpur' value='<?php echo $table_data[0]->fs_depot_id ?>'>
      <input type='hidden' name='due_date' value='<?php echo $table_data[0]->due_date ?>'>
      <input type='hidden' name='referenc_master' value='<?php echo $this->input->get['referenc_master']; ?>'>
      <input type='hidden' name='state_id' value='<?php echo $table_data[0]->state_id ?>'>
      <input type='hidden' name='cashp_id' value='<?php echo $table_data[0]->cashp_id ?>'>
      <input type='hidden' name='user_id' value=''>

      <input  id='limit' name='limit' type='hidden' style='width:100%' value='0'>

      <input  id='kaset_lembar' name='kaset_lembar'  type='hidden' style='width:100%' value='0'>

      <input  id='kaset_total' name='kaset_total'  type='hidden' style='width:100%' value='0'>

      <table>
        <tr>

        <td>
      <table class='search' style='width:100%'>
                               
                                                              <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kode Kaset:   </b> </td>
                                                                 <td> 
                                                                  
                                                                 
                                                                 <select name='kode_cassette' id="dataKaset" style='width:100%' onChange='getKasetInfo();getKasetLembar();'>
        <option>Pilih Kaset</option>
    </select>


  
  </td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Status Kaset:   </b> </td>
                                                                 <td> <input name='sts_cassette' id='sts_cassette' type='' style='width:100%' readonly></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Type Kaset:   </b> </td>
                                                                 <td> <input name='type_cassette' id='type_cassette' type='' style='width:100%' readonly></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Max Capt:   </b> </td>
                                                                 <td> <input name='max_lbr_cassette' id='max_lbr_cassette' type='' style='width:100%' readonly></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
                                                                 <td> <input  id='denom_id' name='denom_id'  type='text' style='width:100%' value='<?php echo $table_data[0]->denom_id ?>' readonly></td>
                                                                 </tr>
                               

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> emisi:   </b> </td>
                                                                 <td>

                                                                 <select name='emisi' id="dataEmisi" style='width:100%' onChange='resetKualitas();' >
                                                                 <option value=''></option>
        
    </select>


                                                                 </td>
                                                                 </tr>
                               
                                                                
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kualitas:   </b> </td>
                                                                 <td> 
                                                                  
                                                               
                                                                <select name='kualitas' id='kualitas' style='width:100%' onChange='getVaultDenomEmisi()'>
                                                                <option value='' ></option>
                                                                  <option value='good' >Good</option>
                                                                  <option value='medium' >Medium</option>
                                                                  
                                                                
                                                                </select>


                                                                </td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Lembar   </b> </td>
                                                                 <td> <input  id='lembar' name='lembar'  type='' style='width:100%' onChange='calculate()' value='0'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Nominal   </b> </td>
                                                                 <td> 
                                                                 <div id='nominal_show' class='money'><b>0</b></div>
                                                                 <input class='money'  id='nominal' name='nominal' type='hidden' style='width:100%' value='0'    >
                                                                
                                                                </td>
                                                                 </tr>


                                                               


                                                                 

                                                            


                                                                 

<script>



function getEmisi()
{

  $("#dataEmisi").empty();

  denom = document.getElementById('denom_id').value;
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/denom_emisi?denom='+denom +'&type=Notes', // Ganti dengan URL tempat data Anda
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


  function getKasetOk()
{
  $("#dataKaset").empty();
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/kaset_ok', // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
            for(var i=0; i<len; i++){
                var id = response[i]['kode_cassette'];
                var nama = response[i]['kode_cassette'];
                var tc = response[i]['type_cassette'];
                $("#dataKaset").append("<option value='"+id+"'>"+nama+" - "+tc+"</option>");
            }
        }
    });
  }






  function getVaultDenom()
{

  $("#vaultList").empty();
    // Menggunakan AJAX untuk mengambil data
    denom = document.getElementById('denom_id').value;
    pjpur = '<?php echo $this->session->userdata('depot_atm'); ?>';
    vault = 3;
    //alert(denom);
    //alert(pjpur);
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/vault_sorted_denom?denom='+denom+'&pjpur='+pjpur+'&vault='+vault, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
           // alert(len);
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
    denom = document.getElementById('denom_id').value;
    emisi = document.getElementById('dataEmisi').value;
    pjpur = '<?php echo $this->session->userdata('depot_atm'); ?>';
    kualitas = document.getElementById('kualitas').value;
    
    //alert(denom);
    //alert(pjpur);
    //alert(emisi);

   // document.getElementById('limit').value = 0;
//alert(kualitas);
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/vault_sorted_denom_emisi?denom='+denom+'&pjpur='
        +pjpur+'&emisi='+emisi+'&kualitas='+kualitas, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
           //alert(len);
            if(len>0)
            {
            document.getElementById('limit').value = response[0]['SORTED'];
            }else{
              document.getElementById('limit').value = 0;
            }
               
        }
    });


  }



  




  function getKasetInfo()
{

  kode = document.getElementById('dataKaset').value;
  //alert(kode);
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/kaset_info?kode_cassette='+kode, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
           
            document.getElementById('sts_cassette').value = response[0]['sts_cassette'];
            document.getElementById('type_cassette').value = response[0]['type_cassette'];
            document.getElementById('max_lbr_cassette').value = response[0]['max_lbr_cassette'];

            if(response[0]['type_cassette'] == "Cassette Reject")
            {
              document.getElementById('dataEmisi').value  = ''
              document.getElementById('kualitas').value  = ''
              //document.getElementById('kualitas') .attr('readonly', true);
              //document.getElementById('dataEmisi').attr('readonly', true);
            }else{
             // document.getElementById('kualitas').prop('readonly', false);
             // document.getElementById('dataEmisi').prop('readonly', false);

            }
           
               
        }
    });
  }



  

  function getKasetLembar()
{

  document.getElementById('kaset_lembar').value = 0;
  kode = document.getElementById('dataKaset').value;
  pjpur = '<?php echo $this->session->userdata('depot_atm'); ?>';
  
  //alert(kode);
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/kaset_lembar?pjpur='+pjpur+'&kode_cassette='+kode, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
           
            if(len>0)
            {
            document.getElementById('kaset_lembar').value = response[0]['total_lembar'];
            }
         
           
               
        }

    });
  }





  getKasetTotal();
  
  function getKasetTotal()
{

  document.getElementById('kaset_lembar').value = 0;
  referenc_master = '<?php echo $this->input->get['referenc_master']?>';
  pjpur = '<?php echo $this->session->userdata('depot_atm'); ?>';
  
  //alert(kode);
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/kaset_total?pjpur='+pjpur+'&referenc_master='+referenc_master, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
           
            document.getElementById('kaset_total').value = len;
           
               
        }

    });
  }






  
function resetKualitas()
{
  document.getElementById('kualitas').value = '';
}


  function check()
  {

    var var_max_lbr_cassette = document.getElementById('max_lbr_cassette').value;
    var var_lembar = document.getElementById('lembar').value;

    var var_limit = document.getElementById('limit').value;
    var var_nominal = document.getElementById('nominal').value;

    var var_kaset_lembar = document.getElementById('kaset_lembar').value;

   // alert(var_lembar);
   // alert(var_max_lbr_cassette);
    flag = 0;

    if( parseInt(var_lembar) > parseInt(var_max_lbr_cassette))
    {
      alert("Jumlah lembar tidak boleh melibihi kapasitas");
      flag++;
    }

    if( parseInt(var_nominal) > parseInt(var_limit))
    {
      alert("Jumlah Nominal Melebihi Vault Sorted yang Tersedia");
      flag++;
    }

    if((parseInt(var_kaset_lembar)+parseInt(var_lembar) > parseInt(var_max_lbr_cassette)))
    {
      alert("Jumlah Total Nominal Kaset Melebihi Kapasitas");
      flag++;
    }



    if(flag==0)
    {
      document.getElementById('formSubmit').submit();
    }

    
  }











  function check_reject()
{

  //alert("hello");
  stat_reject = 0;
  total_order = '<?php echo $table_data[0]->total_amount; ?>';

  kode = '<?php echo $this->input->get['referenc_master']; ?>';
  //alert(kode);
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/check_reject?referenc_master='+kode, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
           

           

        



            //alert(len);
            //alert(response[0]['kode_cassette']);
            //stat_reject = len;
            if(len==0)
            {
              alert("Belum ada Kaset Reject");
            }else if(len==1){
              

              var var_kaset_total = document.getElementById('kaset_total').value;

              flag = 0;
              if(parseInt(var_kaset_total)>5)
              {
                alert("Jumlah Total Kaset Melebihi 5");
                flag++;
              }

    


              if(flag==0)
              {

            var to =  '<?php echo $table_data[0]->total_amount; ?>';
            var ti = document.getElementById('total_isi');

            if(parseInt(ti)<parseInt(to))
            {
              if (confirm('Total isi pada ksaet kurang dari total order, Anda yakin akan proses?')) {
                // Save it!
                document.getElementById('formDone').submit();
            
              } else {
                // Do nothing!
				alert("Total isi pada ksaet melebihi dari total order");
                console.log('Thing was not saved to the database.');
              }


            }else  if(parseInt(ti)<parseInt(to))
            {
				
			}else{
              document.getElementById('formDone').submit();
            
            }
             
          }

              }
        


            }
               
        
    });




    
    



  }



</script>




                                                                 


                                                               
  <td>

</td>

</tr>
                                                              </table>


</td>
<td  style='vertical-align:top; padding:0.5em'>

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




</table>
</tr>


<tr>
<td style='text-align:right' colspan='2'>
<button type="button" onClick="check();" >Add</button>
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


function coma(x){
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

  function calculate()
  {
    
    a=document.getElementById('denom_id').value;
    b=document.getElementById('lembar').value;
    c= a*b;
    
    document.getElementById('nominal').value = c;

    document.getElementById('nominal_show').innerHTML = coma(c);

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
