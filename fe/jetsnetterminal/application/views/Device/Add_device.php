<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>




    
    
     <div id="layoutDrawer_content">
         
           <?= $this->session->flashdata('message');?>
         
        <main>
             <form method ="post" action="<?=base_url('Admin/Data_device/Add_process')?>">
                                     
                    <div class="container-xl p-5">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Add Devices</h2>
                                        <div class="card-text">All Devices</div>
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4  bg-light">
                               


                               
                               
                               
                                           
                                                <label class="form-label small">Client ID</label>
                                                <div class="input-group mb-3">
                                                   
                                                    <select  class="form-control" id="client_id" name="client_id" required> 
        <option value=''>Select</option>
   <?php foreach($client as $c) { ?>
<option value="<?php echo $c->user_id;?>"><?php echo $c->nama;?></option>
<?php } ?>
      </select>
      
      
                                                </div>
                                                
                                                
                                                
                                                 <label class="form-label small">Site Name / Device</label>
                                                <div class="input-group mb-3">
                                                   
                                                    <input type="text" class="form-control" name="site" placeholder="Input Site Name" required>
      
                                                </div>
                                                
                                                
                                                
                                                
                                                <label class="form-label small">IP Modem</label>
                                                <div class="input-group mb-3">
                                                     <input type="text" class="form-control" name="ip_modem" placeholder="Input IP Modem" required>
                                                </div>
                                                
                                                
                                                
                                                <label class="form-label small">Netowrk Type</label>
                                                 <div class="input-group mb-3">
                                                    
                                                    <select  class="form-control" id="jaringan" name="jaringan" required> 
        <option value=''>Select</option>
   <?php foreach($jaringan as $t) { ?>
<option value="<?php echo $t->id;?>"><?php echo $t->nama;?></option>
<?php } ?>
      </select>
      
      
                                                    <span class="input-group-text">Sub IP</span>
                                                   <input type="text" class="form-control" name="sub_ip" placeholder="Input Sub IP" required>
                                                </div>
                                                
                                                
                                                
                                                
                                                
                                                  <label class="form-label small">Static Location</label>
                                                 <div class="input-group mb-3">
                                                     <span class="input-group-text">Latitude</span>
                                                     
                                                    <input type="text" class="form-control" name="lat" placeholder="Input Latitude" required>
      
                                                    <span class="input-group-text">Longitude</span>
                                                    <input type="text" class="form-control" name="lon" placeholder="Input Longitude" required>
                                                </div>
                                                
                                                
                                                
                                                
                                                
                                            
                                                
                                                
                                                
                                                <label class="form-label small">IP Traffic</label>
                                                <div class="input-group mb-3">
                                                     <input type="text" class="form-control" name="ip_traffic" placeholder="Input IP Traffic" required>
                                                </div>
                                                
                                                
                                              
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                            </div>
                        </div>
                       
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Sensor Modem</h2>
                                        
                                    </div>
                                    <div class="d-flex gap-2">
                                       
                                       <a href="#" class="btn btn-dark" data-toggle="modal" data-target="#modal_modem" style="float:right; margin:5px;"  ><i ></i>Add Sensor</a>
    
    
                                   
        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4 ">
                               
                               
                               
                               
                               
                               
                                           
                                               <table id="b" border='1' class="table table-striped table-bordered" >
  <tr>
  <th>Tag</th>
  <th>Sensor Name</th>
  <th>OID</th>
  <th>Action</th>
  </tr>
  <tbody>
  </tbody>
 </table>
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                            </div>
                        </div>
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Sensor Router</h2>
                                        
                                    </div>
                                    <div class="d-flex gap-2">
                                       
                                       <a href="#" class="btn btn-dark" data-toggle="modal" data-target="#modal_router1" style="float:right; margin:5px;"  ><i ></i>Add Sensor</a>
    
    
                                   
        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4 ">
                               
                               
                               
                               
                               
                               
                                           
                                    <table id="c" border='1' class="table table-striped table-bordered" >
  <tr>
  <th>Tag</th>
  <th>Sensor Name</th>
  <th>OID</th>
  <th>Action</th>
  </tr>
  <tbody>
  </tbody>
 </table>                  
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                            </div>
                        </div>
                        
                         <div class="p-3 mb-5">
                             <button type="submit" class="btn btn-dark" style="float:right;">Submit</button>
                        </div>
                        
          
                        
                        

 




                        
                       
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