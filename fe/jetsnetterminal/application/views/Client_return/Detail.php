<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>




    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
             <form method ="post" action="<?=base_url('Admin/Data_device/Add_process')?>">
                             
                    <div class="container-xl p-1">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Commercial Client Return Detail</h2>
                                       
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4  bg-light">
                               

                   



<div class="input-group mb-3">
                                                     <span class="input-group-text">DEPOT </span>
                                                         <input type="text" class="form-control" name="username" placeholder="DEPOT" required="">
      
      
                                                    <span class="input-group-text">ORDER ID</span>
                                                    <input type="text" class="form-control" name="telp1" placeholder="ORDER ID" required="">
                                                    
                                                    <span class="input-group-text">ID COMDEFF</span>
                                                    <input type="text" class="form-control" name="telp1" placeholder="ID COMDEFF" required="">
                                                    
                                                      <span class="input-group-text">STATE TIMESTAMP</span>
                                                    <input type="text" class="form-control" name="telp1" placeholder="STATE TIMESTAMP" required="">
                                                </div>
                                                
                                                
                                                
                                                
                                                

                               
                            
                               
                                                
                                                ADDRESS : 
                                                
                                               <table style='width:100%'>
                                                   <tr >
                                                       
                                                       <td style='width:50%'>
                                
                                
                                                <table style='width:100%'>
                                                    <tr style='width:100%'>
                                                        <td colspan = 2>
                                                            <textarea type="text" name="site" placeholder="ADDRESS" style='width:100%'></textarea>
      
                                                        </td>
                                                    </tr>
                                                     <tr>
                                                        <td style='width:20%'>
                                                             CITY: 
                                                         </td>
                                                         <td style='width:80%'>
                                                           <input type="text" name="site" placeholder="SITE NAME" style='width:100%'>
      
                                                        </td>
                                                    </tr>
                                                    
                                                      <tr>
                                                        <td style='width:20%'>
                                                             BRANCH ID: 
                                                         </td>
                                                         <td style='width:80%'>
                                                           <input type="text" name="site" placeholder="BRANCH ID" style='width:100%'>
      
                                                        </td>
                                                    </tr>
                                                    
                                                    <tr>
                                                        <td style='width:20%'>
                                                             NAME: 
                                                         </td>
                                                         <td style='width:80%'>
                                                           <input type="text" name="site" placeholder="NAME" style='width:100%'>
      
                                                        </td>
                                                    </tr>
                                                    
                                                </table>
                                                    
                                                
                                               
                                                    
        
                                                
                                                           
                                                       </td>
                                                       <td>
                                                           
                                                           
                                                           
                                                           
                                                           
                                                       </td>
                                                       
                                                       
                                                   </tr>
                                                   
                                               </table>
                                                
                                                
                                                
                                                
                                                
                                                
                                                
                                                
                                                <div class="input-group mb-3">
                                                     <span class="input-group-text">STATE ID </span>
                                                         <input type="text" class="form-control" name="username" placeholder="DEPOT" required="">
      
      
                                                    <span class="input-group-text">ACTION ID</span>
                                                    <input type="text" class="form-control" name="telp1" placeholder="ORDER ID" required="">
                                                    
                                                    <span class="input-group-text">REF MASTER</span>
                                                    <input type="text" class="form-control" name="telp1" placeholder="ID COMDEFF" required="">
                                                    
                                                     
                                                </div>
                                                
                                                
                                      
                               
                               
                               
                               
                               
                               
                               
                               <hr>
                                                
                             
     
     


   <table style='width:80%'>
                                   <tr>
                                       <td>
                                           DEPOT : 
                                           
                                         </td>
                                         <td>
                                               <input type="text"  name="site" placeholder="INPUT DEPOT" required>
      
      
                                           
                                       </td>
                                       
                                       
                                       
                                       <td>
                                           
                                           
                                           DUE DATE : 
                                              </td>
                                         <td> 
                                                    <input type="text" name="site" placeholder="INPUT ORDER ID" required>
      
                                             
                                                
                                           
                                       </td>
                                       <td>
                                           
                                           <button type="submit" class="btn btn-dark" style="float:right;">GO</button>
                                              
                                              
                                               </td>
                                         <td>
                                                    <button type="submit" class="btn btn-dark" style="float:right;">FIND</button>
      
                                           
                                           
                                           
                                       </td>
                                       <td>
                                           
                                           
                                           <button type="submit" class="btn btn-dark" style="float:right;">REFRESH</button>
                                                </td>
                                         <td>
                                                   <button type="submit" class="btn btn-dark" style="float:right;">QUIT</button>
      
                                             
                                       </td>
                                   </tr>
                               </table>
                               
                               
                               


                               
                               
     
     
     
      
     
     
     
     
     
                            </div>
                        </div>
                       
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                 <table id="datatablesSimple">
                                    <thead>
                                        <tr>
                                           
              <th>ID_COMMDEF</th>
              <th>DEPOT1_ID</th>
              <th>ID ORDERS</th>
              <th>REFRENCE MASTER</th>
              <th>ACTION ID</th>
              <th>CRNCY_ID</th>
              <th>DEN_AMT</th>
              <th>DENOM ID</th>
              <th>DUE DATE</th>
              <th>ORD DATE</th>
              <th>ORD TIME</th>

         
                                        </tr>
                                    </thead>
                                    
                                    
                                    
                                    <tbody>
                                       
                                        
                                        
                                     <tr>
                                                <th>2968</th>
              <th>UGMKD01</th>
              <th>134434</th>
              <th>14123213213321321321</th>
              <th>5</th>
              <th>IDR</th>
              <th>200000000</th>
              <th>100000</th>
              <th>26/03/2024</th>
              <th>28/02/2024</th>
              <th>28/02/2024 12:00:00</th>
              
                                     </tr>
                                     
                                     
                                     
                                      <tr>
                                                <th>2968</th>
              <th>UGMKD01</th>
              <th>134434</th>
              <th>14123213213321321321</th>
              <th>5</th>
              <th>IDR</th>
              <th>200000000</th>
              <th>100000</th>
              <th>26/03/2024</th>
              <th>28/02/2024</th>
              <th>28/02/2024 12:00:00</th>
              
                                     </tr>
                                     
                                     
                                      <tr>
                                                <th>2968</th>
              <th>UGMKD01</th>
              <th>134434</th>
              <th>14123213213321321321</th>
              <th>5</th>
              <th>IDR</th>
              <th>200000000</th>
              <th>100000</th>
              <th>26/03/2024</th>
              <th>28/02/2024</th>
              <th>28/02/2024 12:00:00</th>
              
                                     </tr>
                                     
                                     
                                      <tr>
                                                <th>2968</th>
              <th>UGMKD01</th>
              <th>134434</th>
              <th>14123213213321321321</th>
              <th>5</th>
              <th>IDR</th>
              <th>200000000</th>
              <th>100000</th>
              <th>26/03/2024</th>
              <th>28/02/2024</th>
              <th>28/02/2024 12:00:00</th>
              
                                     </tr>
                                     
                                     
                                      <tr>
                                                <th>2968</th>
              <th>UGMKD01</th>
              <th>134434</th>
              <th>14123213213321321321</th>
              <th>5</th>
              <th>IDR</th>
              <th>200000000</th>
              <th>100000</th>
              <th>26/03/2024</th>
              <th>28/02/2024</th>
              <th>28/02/2024 12:00:00</th>
              
                                     </tr>
                                     
                                      <tr>
                                                <th>2968</th>
              <th>UGMKD01</th>
              <th>134434</th>
              <th>14123213213321321321</th>
              <th>5</th>
              <th>IDR</th>
              <th>200000000</th>
              <th>100000</th>
              <th>26/03/2024</th>
              <th>28/02/2024</th>
              <th>28/02/2024 12:00:00</th>
              
                                     </tr>
         
         
         
         
                                        
                                    </tbody>
                                </table>
                
                
                
                
                
                
                
                
                
                
                
                
                        
                        
                        
                        
                        
                   
                        
                       
          
                        
                        

 




                        
                       
                    </div>
                    
                    
                    
                    







                </main>
                
                </form>

                
                
                
                
                
                
              
                
    
    
    
    
    
    
    
    

    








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