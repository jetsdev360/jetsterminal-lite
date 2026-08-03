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

$dt3 = json_decode($sorted);
$table_data3 = $dt3->data;


$sorted = (int)$table_data3[0]->amount_sorted;
$sorted_selisih = (int)$table_data3[0]->amount_selisih;
$sorted_selisih_lebih = (int)$table_data3[0]->amount_selisih_lebih;

$unsorted = (int)$table_data[0]->Uang_Angkut - (int)$sorted - $sorted_selisih;

?>
    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
                 
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Sortasi ATM Detail </h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        <input type='button' value='Add' data-toggle="modal" data-target="#modal_modem" onClick='getEmisi()' >
        <input type='button' value='Selisih' data-toggle="modal" data-target="#modal_selisih" onClick='getEmisi2();getLastOR();'>

<?php
$done = 'enable';
?>

        <form method='post' target='' >
<input name='done' type='hidden' value='true'>

 <input name='ref_atm' type='hidden' value='<?php echo $this->input->get['ref_atm']; ?>'>
 <input name='user_svr' type='hidden' value='<?php echo $this->session->userdata('user_id'); ?>'>



 <?php 
        if($this->session->userdata('status_ps')=="SUPERVISOR")
        {
      ?>


 <input type='submit' value='Done' <?php echo $done; ?>>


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
                                  <td style='width:120px' class='bg' > <b> Ref ATM:   </b> </td>
                                  <td><?php echo $table_data[0]->Ref_ATM ?></td>
                                  </tr>



                      

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Nominal Angkut:   </b> </td>
                                  <td><?php echo number_format($table_data[0]->Uang_Angkut) ?></td>
                                  </tr>

   
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Nominal Unsorted:   </b> </td>
                                  <td><?php echo number_format($unsorted) ?>
                                <input type='hidden' id='unsorted' value='<?php echo $unsorted ?>'>
                                </td>
                                  </tr>

                                  
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Nominal Sorted:   </b> </td>
                                  <td><?php echo number_format($sorted) ?></td>
                                  </tr>

                                         
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Selisih Kurang:   </b> </td>
                                  <td><?php echo number_format($sorted_selisih) ?></td>
                                  </tr>

                                 
                                        
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Selisih Lebih:   </b> </td>
                                  <td><?php echo number_format($sorted_selisih_lebih) ?></td>
                                  </tr>

                                 

                                 
                               </table>








</td>


<td valign='TOP'>




<table class='search' style='width:400px'>

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Tanggal Isi ATM:   </b> </td>
                                  <td><?php echo $table_data[0]->DUE_DATE ?></td>
                                  </tr> 


                            
                              
                                  <tr>
                                  <td style='width:40%' class='bg' > <b> User ID:   </b> </td>
                                  <td><?php  echo $this->session->userdata('user_id')  ?></td>
                                  </tr> 

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> Vault ID:   </b> </td>
                                  <td><?php echo $table_data[0]->FS_DEPOT_ID ?>-03</td>
                                  </tr> 

                                  <tr>
                                  <td style='width:40%' class='bg' > <b> PJPUR:   </b> </td>
                                  <td><?php echo $table_data[0]->FS_DEPOT_ID ?></td>
                                  </tr> 

                     

                               </table>






</td>


</tr>
</table>








                        </div>
                       
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                 <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                        <th>REF_HASIL</th>
                                        <th>NOMOR OR</th>
                                        <th>CURRENCY</th>
<th>DENOM</th>
<th>TYPE</th>  
<th>KUALITAS</th>
<th>EMISI</th>
<th>LEMBAR</th>      
<th>NOMINAL</th>    
<th>SELISIH</th>


                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
       <?php 
foreach($table_data2 as $d)
{

echo "<tr>  
<td>".$d->REF_HASIL."</td>   
<td>".$d->NOMOR_OR."</td>         
<td>".$d->CRNCY_ID."</td>
<td>".number_format((int)$d->DENOM_ID)."</td>
<td>".$d->TYPE_DEN."</td>
<td>".$d->KUALITAS."</td>            
<td>".$d->EMISI."</td>
<td>".$d->PCS."</td>
<td>".number_format((int)$d->AMOUNT)." </td>
<td>".$d->Selisih." </td>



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
        <h4 class="modal-title">Tambah Sortasi</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>

      <div class="modal-body">


      <form action='' method='post' id='formSortasi'>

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
      
      <input type='hidden' name='dept1_id' value= '<?php echo $this->session->userdata('depot_atm'); ?>'>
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
                                                                 <td> <input name='ref_hasil'  id='ref_hasil' type='' style='width:100%' value='JB-HSL-<?php echo substr(time(),5,10);?>' readonly></td>
                                                                 </tr>

                                                              <tr>
                                                                 <td style='width:40%' class='bg' > <b> Currency:   </b> </td>
                                                                 <td> <input name='crncy_id'  type='' style='width:100%' value='IDR' readonly></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
                                                                 <td> <input name='denom_id' id='denom_id' type='' style='width:100%' value='<?php echo $table_data[0]->denom_id; ?>' readonly></td>
                                                                 </tr>
                               
                                                                 <tr>
                                                                 <td style='width:40%' class='bg' readonly> <b> Type:   </b> </td>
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
                                                                 <td> 
                                                                 <div id='amount_show' class='money'><b>0</b></div>
                                                                
                                                                 <input name='amount' id='amount' type='hidden' style='width:100%' value='' readonly >
                                                                
                                                                </td>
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


function coma(x){
    return x.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
}

function calculate()
{
  a = document.getElementById('pcs').value;
  b = document.getElementById('denom_id').value;
  c = a*b;

  document.getElementById('amount').value = c;
  document.getElementById('amount_show').innerHTML = coma(c);
}





function check()
  {
   //alert("hello");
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
      //alert("subbmit form");
      //document.getElementById('formSubmit').submit();
      document.getElementById('formSortasi').submit();
     // var form = document.getElementById('formSortasi'); // Get the form element by ID


    }
  }




function getEmisi()
{

  denom = document.getElementById('denom_id').value;
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/denom_emisi?denom='+denom +'&type=Notes', // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
           // alert(len);
            for(var i=0; i<len; i++){
                var id = response[i]['tahun'];
                var nama = response[i]['tahun'];
                $("#dataEmisi").append("<option value='"+id+"'>"+nama+"</option>");
            }
        }
    });
  }


  

  
function getEmisi2()
{

  denom = document.getElementById('denom_id2').value;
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
                $("#dataEmisi2").append("<option value='"+id+"'>"+nama+"</option>");
            }
        }
    });
  }

  


  
  function getLastOR()
{

 ref_atm = '<?php echo $this->input->get['ref_atm']; ?>';
    // Menggunakan AJAX untuk mengambil data
    $.ajax({
        url: '<?php echo base_url('') ?>Atm/General/get_last_or?ref_atm='+ref_atm, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;
            //alert(response[0]['nomor_or']);
            document.getElementById('nomor_or2').value = response[0]['nomor_or'];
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
        <h4 class="modal-title">Input Selisih</h4>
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
      
      <input type='hidden' name='dept1_id' value= '<?php echo $this->session->userdata('depot_atm'); ?>'>
      <input type='hidden' name='vault_id' value= '<?php echo $table_data[0]->FS_DEPOT_ID ?>-03'>
      <input type='hidden' name='kode_depo' value= '<?php echo $this->session->userdata('kd_depo'); ?>'>
      <input type='hidden' name='kode_rcc' value= '<?php echo $this->session->userdata('kd_rcc'); ?>'>
      <input type='hidden' name='cust_id' value= '<?php echo $table_data[0]->CUST_id ?>'>
      <input type='hidden' name='user_svr' value= '0'>
      <input type='hidden' name='sts_inv' value= '0'>

      <table class='search' style='width:100%'>
                               
                                                                <tr>
                                                                 <td style='width:40%' class='bg' > <b> Nomor OR:   </b> </td>
                                                                 <td> <input name='nomor_or' id='nomor_or2' type='' style='width:100%' value=''></td>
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
                                                                 <td> <input name='denom_id' id='denom_id2' type='' style='width:100%' value='<?php echo $table_data[0]->denom_id; ?>'></td>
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
                                                                 <td> <input name='pcs' id='pcs2'  type='' style='width:100%' value='' onChange='calculate2()'></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Total   </b> </td>
                                                                  <div id='nominal_show' class='money'><b>0</b></div>
                                                                 <td> 
                                                                 <div id='amount2_show' class='money'><b>0</b></div> 
                                                                 <input name='amount' id='amount2' type='hidden' style='width:100%' value='' readonly></td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Emisi   </b> </td>
                                                                 <td><select name='emisi' id="dataEmisi2" style='width:100%'>
        <option value=''></option>
        </select>
    
                                                                 </td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Kualitas   </b> </td>
                                                                 <td>
                                                                 <select name='kualitas' id='kualitas'>
                                                                 <option value=''></option>
                                                                  <option value='Good'>Good</option>
                                                                  <option value='Medium'>Medium</option>
                                                                  <option value='Bad'>Bad</option>
                                                                 </select>
                                                                 </td>
                                                                 </tr>

                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Selisih   </b> </td>
                                                                 <td> <select name='selisih' id='selisih2' onChange='cekTipeSelisih();'>
                                                                 <option value=''></option>
                                                                 
                                                                  <option value='Selisih Lebih'>Selisih Lebih</option>
                                                                  <option value='Selisih Kurang'>Selisih Kurang</option>
                                                                  <option value='Uang Rusak'>Uang Rusak</option>
                                                                  <option value='Uang Mutilasi'>Uang Mutilasi</option>
                                                                  <option value='Uang Palsu'>Uang Palsu</option>
                                                       
                                                                  
                                                                 
                                                                 
                                                                 
                                                                 
                                                                 
                                                                 
                                                                 </select>


                                                                 </td>
                                                                 </tr>


                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Sisipan   </b> </td>
                                                                 <td>
                                                                 <input id='sisipanbox'type='checkbox' onChange='cekSisipanBox();calculate3();'> Sisipan
                                                                 <input type='hidden' name='sisipan' id='sisipan' value='0'>
                                                                </td>
                                                                 </tr>

                                                                 
                                                                 <tr id='kolomsisipan' style='opacity:0'>
                                                                 <td style='width:40%' class='bg' > <b> Denom Sisipan   </b> </td>
                                                                 
                                                                 <td> 
                                                                     <select name='denom_sisipan' id='denom_sisipan' onChange='calculate3();'>
  <option value='100000'>100.000</option>
  <option value='75000'>75.000</option>
  <option value='50000'>50.000</option>
  <option value='20000'>20.000</option>
  <option value='10000'>10.000</option>
  <option value='50000'>5.000</option>
  <option value='2000'>2.000</option>
  <option value='1000'>1.000</option>
</select>
                                                                  

<input type='hidden' name='amt_sisipan' id='amt_sisipan' value='0'>
                                                                  </td>
                                                                
                                                                 </tr>



                                                                 <tr  id='kolom_total_sisipan' style='opacity:0'>
                                                                 <td style='width:40%' class='bg' > <b> Total Sisipan   </b> </td>
                                                                 
                                                                 <td>
                                                                 <div  id='total_sisipan' class='money'><b>0</b></div>
                                                                
                                                          
                                                                </td>
                                                                
                                                                 </tr>




                                                                 <tr>
                                                                 <td style='width:40%' class='bg' > <b> Keterangan   </b> </td>
                                                                 
                                                                 <td> <input name='keterangan' id='keterangan' type='' style='width:100%' value='' ></td>
                                                                
                                                                 </tr>


                                                                
                                                                 <tr>
  <td>

</td>
<td style='text-align:right'>
<button type="submit">Add</button>
</td>
</tr>
                                                              </table>

                                                           
</form>




<script>



function cekSisipanBox()
{
  var a = document.getElementById('sisipanbox').checked;
  if(a==true)
  {
    document.getElementById('kolomsisipan').style.opacity = "100";
    document.getElementById('sisipan').value = 1;
    document.getElementById('kolom_total_sisipan').style.opacity = "100";

  }else if(a==false){
    document.getElementById('kolomsisipan').style.opacity = "0";
    document.getElementById('sisipan').value = 0;
    document.getElementById('kolom_total_sisipan').style.opacity = "0";

  }
}




  function cekTipeSelisih()
  {
    a = document.getElementById('selisih2').value;
    if(a=="Selisih Kurang")
    {
      document.getElementById('dataEmisi2').value = "";
      document.getElementById('kualitas').value = "";
      $('kualitas').attr('disabled', true); 
      $('dataEmisi2').attr('disabled', true); 
    }else{
      $('kualitas').attr('disabled', false); 
      $('dataEmisi2').attr('disabled', false); 
    }

  }

function calculate2()
{
  a = document.getElementById('pcs2').value;
  b = document.getElementById('denom_id2').value;
  c = a*b;

  document.getElementById('amount2').value = c;
  document.getElementById('amount2_show').innerHTML = coma(c);
}

function calculate3()
{
  a = document.getElementById('denom_sisipan').value;
  b = document.getElementById('pcs2').value;
  c = a*b;

  document.getElementById('amt_sisipan').value = c;
  document.getElementById('total_sisipan').innerHTML =  coma(c);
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
