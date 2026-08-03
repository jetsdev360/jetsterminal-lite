<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<div id="layoutDrawer_content">





           <?= $this->session->flashdata('message');?>
         
         
         
         
        <main>
                   
                    <div class="container-xl p-5">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Edit Device</h2>
                                        <div class="card-text">Edit Device Information</div>
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4  bg-light">
                               

<form method ="post" action="<?=base_url('Admin/Data_device/Edit_device_proses')?>">
<?php 
$device_id='';
foreach($data as $d){
    
    ?>
    
      <input type="text" class="form-control" name="id_device" value='<?php echo $d->id_device;?>' placeholder="id_device" hidden>
 
                               
                               
                                           
                                                <label class="form-label small">Client ID</label>
                                                <div class="input-group mb-3">
                                                   
                                                  <select  class="form-control" id="client_id" name="client_id" required> 
        <option value='<?php echo $d->id_user;?>'><?php echo $d->nama;?></option>
   <?php foreach($client as $c) { ?>
<option value="<?php echo $c->user_id;?>"><?php echo $c->username;?></option>
<?php } ?>
      </select>
      
      
                                                </div>
                                                
                                                
                                                
                                                 <label class="form-label small">Site Name / Device</label>
                                                <div class="input-group mb-3">
                                                   
                                                   <input type="text" class="form-control" name="site" value='<?php echo $d->site_name;?>' placeholder="Input Site Name" required>
      
                                                </div>
                                                
                                                
                                                
                                                
                                                <label class="form-label small">IP Modem</label>
                                                <div class="input-group mb-3">
                                                     <input type="text" class="form-control" name="ip_modem" value='<?php echo $d->modem_ip;?>' placeholder="Input IP Modem" required>
                                                </div>
                                                
                                                
                                                
                                                <label class="form-label small">Netowrk Type</label>
                                                 <div class="input-group mb-3">
                                                    
                                                   <select  class="form-control" id="jaringan" name="jaringan" required> 
        <option value='<?php echo $d->modem_type;?>'><?php echo $d->modem_name;?></option>
   <?php foreach($jaringan as $t) { ?>
<option value="<?php echo $t->id;?>"><?php echo $t->nama;?></option>
<?php } ?>
      </select>
      
      
                                                    <span class="input-group-text">Sub IP</span>
                                                  <input type="text" class="form-control" name="sub_ip" value='<?php echo $d->sub_ip;?>' placeholder="Input Sub IP" required>
                                                </div>
                                                
                                                
                                                
                                                
                                                
                                                  <label class="form-label small">Static Location</label>
                                                 <div class="input-group mb-3">
                                                     <span class="input-group-text">Latitude</span>
                                                     
                                                    <input type="text" class="form-control" name="lat" placeholder="Input Latitude" value='<?php echo $d->lat;?>'  required>
      
                                                    <span class="input-group-text">Longitude</span>
                                                     <input type="text" class="form-control" name="lon" placeholder="Input Longitude" value='<?php echo $d->lon;?>' required>
                                                </div>
                                                
                                                
                                                
                                                
                                                
                                            
                                                
                                                
                                                
                                                <label class="form-label small">IP Traffic</label>
                                                <div class="input-group mb-3">
                                                    <input type="text" class="form-control" name="ip_traffic" placeholder="Input IP Traffic" value='<?php echo $d->traffic_ip;?>' required>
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
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               


   
    
      <table id="ab" class="table table-striped table-bordered" >
          <thead>
            <tr>
           
              <th>ID Device</th>
              <th>Tag</th>
              <th>Sensor_name</th>
              <th>OID</th>
              <th>Aksi</th>
            </tr>
    
           
          </thead>
          <tbody>

           <?php foreach ($modem as $m) { ?>
              <tr>
 <th ><?php echo $m->id_device; ?></th>
  <th ><?php echo $m->tag; ?></th>
 <th ><?php echo $m->sensor_name; ?></th>
 <th ><?php echo $m->oid; ?></th>
  <th>
 <a style='float:right; margin:5px;' href="javascript:;"
    data-id ="<?php echo $m->id_modem;?>"
    data-id_device ="<?php echo $m->id_device;?>"
    data-tag ="<?php echo $m->tag;?>"
    data-sensor_name ="<?php echo $m->sensor_name;?>"
     data-oid ="<?php echo $m->oid;?>"
    data-toggle="modal" data-target="#edit" data-rel="tooltip" title="Edit"
    ><i class="fas fa-edit" style="color:blue;"></i></a>

            <a style='float:right; margin:5px;' href="javascript:;"
                    data-id ="<?php echo $m->id_modem;?>"
                    data-id_device ="<?php echo $m->id_device;?>"
                     data-toggle="modal" data-target="#delete" data-rel="tooltip" title="Delete"
            ><i class="fas fa-times" style="color:red;"></i></a>
           

  </th>
           </tr>
            <?php }?>
         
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
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               

     
      <table id="ab" class="table table-striped table-bordered" >
          <thead>
            <tr>
           
              <th>ID Device</th>
              <th>Tag</th>
              <th>Sensor_name</th>
              <th>OID</th>
              <th>Aksi</th>
            </tr>
    
           
          </thead>
          <tbody>

           <?php foreach ($router as $r) { ?>
              <tr>
 <th ><?php echo $r->id_device; ?></th>
  <th ><?php echo $r->tag; ?></th>
 <th ><?php echo $r->sensor_name; ?></th>
 <th ><?php echo $r->oid; ?></th>
  <th>
 <a style='float:right; margin:5px;' href="javascript:;"
    data-id ="<?php echo $r->id_router;?>"
    data-id_device ="<?php echo $r->id_device;?>"
    data-tag ="<?php echo $r->tag;?>"
    data-sensor_name ="<?php echo $r->sensor_name;?>"
     data-oid ="<?php echo $r->oid;?>"
    data-toggle="modal" data-target="#edit1" data-rel="tooltip" title="Edit"
    ><i class="fas fa-edit" style="color:blue;"></i></a>

            <a style='float:right; margin:5px;' href="javascript:;"
                    data-id ="<?php echo $r->id_router;?>"
                    data-id_device ="<?php echo $r->id_device;?>"
                     data-toggle="modal" data-target="#delete1" data-rel="tooltip" title="Delete"
            ><i class="fas fa-times" style="color:red;"></i></a>
           

  </th>
           </tr>
            <?php }?>
         
          </tbody>
        </table>
      
      


  
  
  
                               
                               
                               
                               
                               
                            </div>
                        </div>
                        
                         <div class="p-3 mb-5">
                             <button type="submit" class="btn btn-dark" style="float:right;">Submit</button>
                             <?php } ?>
                        </div>
                        
          
                        
                        

 
</form>




                        
                       
                    </div>
                    
                    
                    
                    







                </main>



























<div class="container-fluid" style="display:none">
   
<!--
<a href="#" style="float:right" data-toggle="modal" data-target="#mod_upload1" style="float:right; margin:5px;"  ><i ></i>.</a>-->
<br>
<form method ="post" action="<?=base_url('Admin/Data_device/Edit_device_proses')?>">
<?php 
$device_id='';
foreach($data as $d){
  $device_id=$d->id_device;
  ?>
  <input type="text" class="form-control" name="id_device" value='<?php echo $d->id_device;?>' placeholder="id_device" hidden>
 
<div class="form-row">
<div class="form-group col-md-12">
<label for="inputEmail4">Client ID</label>
      <select  class="form-control" id="client_id" name="client_id" required> 
        <option value='<?php echo $d->id_user;?>'><?php echo $d->nama;?></option>
   <?php foreach($client as $c) { ?>
<option value="<?php echo $c->user_id;?>"><?php echo $c->username;?></option>
<?php } ?>
      </select>
  </div>
<div class="form-group col-md-12">

  </div>
  </div>
    <div class="form-row">
    <div class="form-group col-md-12">
    <label for="exampleFormControlInput1">Site Name</label>
    <input type="text" class="form-control" name="site" value='<?php echo $d->site_name;?>' placeholder="Input Site Name" required>
  </div>
</div>

<div class="form-row">
    <div class="form-group col-md-12">
    <label for="exampleFormControlInput1">IP Modem</label>
    <input type="text" class="form-control" name="ip_modem" value='<?php echo $d->modem_ip;?>' placeholder="Input IP Modem" required>
  </div>
    <div class="form-group col-md-12">
    <label for="inputEmail4">Jaringan</label>
      <select  class="form-control" id="jaringan" name="jaringan" required> 
        <option value='<?php echo $d->modem_type;?>'><?php echo $d->modem_name;?></option>
   <?php foreach($jaringan as $t) { ?>
<option value="<?php echo $t->id;?>"><?php echo $t->nama;?></option>
<?php } ?>
      </select>
  </div>
  <div class="form-group col-md-12">
    <label for="exampleFormControlInput1">Sub IP</label>
    <input type="text" class="form-control" name="sub_ip" value='<?php echo $d->sub_ip;?>' placeholder="Input Sub IP" required>
  </div>
</div>


<div class="form-row">
    <div class="form-group col-md-12">
    <label for="exampleFormControlInput1">Latitude</label>
    <input type="text" class="form-control" name="lat" placeholder="Input Latitude" value='<?php echo $d->lat;?>'  required>
  </div>
  <div class="form-group col-md-12">
    <label for="exampleFormControlInput1">Longitude</label>
    <input type="text" class="form-control" name="lon" placeholder="Input Longitude" value='<?php echo $d->lon;?>' required>
  </div>
  <div class="form-group col-md-12">
    <label for="exampleFormControlInput1">IP Traffic</label>
    <input type="text" class="form-control" name="ip_traffic" placeholder="Input IP Traffic" value='<?php echo $d->traffic_ip;?>' required>
  </div>
</div>

  <button type="submit" class="btn_tmp" style="float:right;">Submit</button>
  <?php } ?>
</form>
</div>






<br>
<br>










<div class="container-fluid">




 
       
<div class="modal" id="modal_modem">
  <div class="modal-dialog">
    <div class="modal-content">

      <!-- Header Modal -->
     
      <div class="modal-header">
        <h4 class="modal-title">Tambah Sensor Modem</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
      <form method ="post" action="<?=base_url('Admin/Data_device/Add_sensor_modem')?>">
      <div class="modal-body">
      <input class='form-control' type='text' id="id_device_add_modem" name="id_device_add_modem"  value='<?php echo $device_id; ?>' hidden>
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
        <button type="submit"  class="btn btn-primary">Simpan</button>
      </div>
      </form>
    </div>
  </div>
</div>    









  <div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Sensor Modem</h5>
      <button class="close" type="button" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"> </span>
      </button>
    </div>
   <form method ="post" action="<?=base_url('Admin/Data_device/Edit_sensor_modem')?>" enctype="multipart/form-data" role="form">
    <div class="modal-body">
    <input class='form-control' type='text' name='id_device_edit_modem' id='id_device_edit_modem' hidden required > 
<input class='form-control' type='text' id="id_edit_modem" name="id_edit_modem"  hidden required >
<div class="form-group">
<label for="exampleFormControlInput1">Tag Sensor</label>
<select  class="form-control" id="tag_edit_modem" name="tag_edit_modem"  required>
      <option Value = "">Pilih</option>
      <?php foreach($Tag_modem as $tm){ ?>
        <option value="<?= $tm->tag?>"><?php echo ($tm->tag);?></option>
                    <?php  } ?>
          </select>
</div>

 <div class="form-group">
<label for="exampleFormControlInput1"> Nama Sensor</label>
<input class='form-control' type='text' id="sensor_name_edit_modem" name="sensor_name_edit_modem"  required>
</div>

 <div class="form-group">
<label for="exampleFormControlInput1"> OID</label>
<input class='form-control' type='text' id="oid_edit_modem" name="oid_edit_modem"  required>
</div>
      </div>
      
      <div class="modal-footer">
      <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
      <button class="btn btn-primary" type="submit">Update</button>
    </div>
    </form>
    </div>
  </div>
</div>



 <script>
$(document).ready(function() {
    // Untuk sunting
    $('#edit').on('show.bs.modal', function (e) {
        var div = $(e.relatedTarget) // Tombol dimana modal di tampilkan
        var modal = $(this)
        // Isi nilai pada field

          modal.find('#id_edit_modem').attr("value",div.data('id'));
        modal.find('#tag_edit_modem option:selected').attr("value",div.data('tag')).text(div.data('tag'));
         modal.find('#sensor_name_edit_modem').attr("value",div.data('sensor_name'));
         modal.find('#oid_edit_modem').attr("value",div.data('oid'));
         modal.find('#id_device_edit_modem').attr("value",div.data('id_device'));
    });
});
</script>


<div class="modal fade" id="delete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Delete Sensor Modem</h5>
      <button class="close" type="button" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"> </span>
      </button>
    </div>
    <div class="modal-body">Apakah anda yakin untuk menghapus data ?</div>
    <div class="modal-footer">
      <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>

    <form method ="post" action="<?=base_url('Admin/Data_device/Delete_sensor_modem')?>" enctype="multipart/form-data" role="form">
      <input class='form-control' type='text' name='id_delete_modem' id='id_delete_modem'  required hidden> 
      <input class='form-control' type='text' name='id_device_delete_modem' id='id_device_delete_modem'  required hidden> 
      <button class="btn btn-danger" type="submit" >Hapus</button>
</form>
    </div>
  </div>
</div>
</div>


 <script>
$(document).ready(function() {
    // Untuk sunting
    $('#delete').on('show.bs.modal', function (e) {
        var div = $(e.relatedTarget) // Tombol dimana modal di tampilkan
        var modal = $(this)
          modal.find('#id_delete_modem').attr("value",div.data('id'));
          modal.find('#id_device_delete_modem').attr("value",div.data('id_device'));
    });
});
</script>

















  <div class="modal" id="modal_router1">
  <div class="modal-dialog">
    <div class="modal-content">
    <form method ="post" action="<?=base_url('Admin/Data_device/Add_sensor_router')?>" >
     
      <div class="modal-header">
        <h4 class="modal-title">Tambah Sensor Router</h4>
        <button type="button" class="close" data-dismiss="modal">&times;</button>
      </div>
   
      <div class="modal-body">
      <input class='form-control' type='text' id="id_device_add_router" name="id_device_add_router"  value='<?php echo $device_id; ?>' hidden>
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
        <button type="submit" class="btn btn-primary">Simpan</button>
      </div>
      </form>
    </div>
  </div>
</div>
</div>


  <div class="modal fade" id="edit1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Sensor Router</h5>
      <button class="close" type="button" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"> </span>
      </button>
    </div>
   <form method ="post" action="<?=base_url('Admin/Data_device/Edit_sensor_router')?>" enctype="multipart/form-data" role="form">
    <div class="modal-body">
    <input class='form-control' type='text' name='id_device_edit_router' id='id_device_edit_router' hidden  required > 
<input class='form-control' type='text' id="id_edit_router" name="id_edit_router" hidden required >
<div class="form-group">
<label for="exampleFormControlInput1">Tag Sensor</label>
<select  class="form-control" id="tag_edit_router" name="tag_edit_router"  required>
      <option Value = "">Pilih</option>
      <?php foreach($Tag_router as $tr){ ?>
        <option value="<?= $tr->tag?>"><?php echo ($tr->tag);?></option>
                    <?php  } ?>
          </select>
</div>

 <div class="form-group">
<label for="exampleFormControlInput1"> Nama Sensor</label>
<input class='form-control' type='text' id="sensor_name_edit_router" name="sensor_name_edit_router"  required>
</div>

 <div class="form-group">
<label for="exampleFormControlInput1"> OID</label>
<input class='form-control' type='text' id="oid_edit_router" name="oid_edit_router"  required>
</div>
      </div>
      
      <div class="modal-footer">
      <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
      <button class="btn btn-primary" type="submit">Update</button>
    </div>
    </form>
    </div>
  </div>
</div>



 <script>
$(document).ready(function() {
    // Untuk sunting
    $('#edit1').on('show.bs.modal', function (e) {
        var div = $(e.relatedTarget) // Tombol dimana modal di tampilkan
        var modal = $(this)
        // Isi nilai pada field

          modal.find('#id_edit_router').attr("value",div.data('id'));
        modal.find('#tag_edit_router option:selected').attr("value",div.data('tag')).text(div.data('tag'));
         modal.find('#sensor_name_edit_router').attr("value",div.data('sensor_name'));
         modal.find('#oid_edit_router').attr("value",div.data('oid'));
         modal.find('#id_device_edit_router').attr("value",div.data('id_device'));
    });
});
</script>


<div class="modal fade" id="delete1" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Delete Sensor Router</h5>
      <button class="close" type="button" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"> </span>
      </button>
    </div>
    <div class="modal-body">Apakah anda yakin untuk menghapus data ?</div>
    <div class="modal-footer">
      <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>

    <form method ="post" action="<?=base_url('Admin/Data_device/Delete_sensor_router')?>" enctype="multipart/form-data" role="form">
      <input class='form-control' type='text' name='id_delete_router' id='id_delete_router'  required hidden> 
      <input class='form-control' type='text' name='id_device_delete_router' id='id_device_delete_router'  required hidden>  
      <button class="btn btn-danger" type="submit" >Hapus</button>
</form>
    </div>
  </div>
</div>
</div> 


 <script>
$(document).ready(function() {
    // Untuk sunting
    $('#delete1').on('show.bs.modal', function (e) {
        var div = $(e.relatedTarget) // Tombol dimana modal di tampilkan
        var modal = $(this)
          modal.find('#id_delete_router').attr("value",div.data('id'));
          modal.find('#id_device_delete_router').attr("value",div.data('id_device'));
    });
});
</script>



</div>















     