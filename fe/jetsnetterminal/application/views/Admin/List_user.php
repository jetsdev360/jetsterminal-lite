<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  </head>
  <style>
   .page-item.active .page-link {
      color:#fff;
    }
    </style>
  <body>

 <div id="layoutDrawer_content">
     
     
     
     
      <?= $this->session->flashdata('message');?>
     
     
     
     
     
        
        <main>
                   
                    <div class="container-xl p-5">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Users</h2>
                                        <div class="card-text">Manage All Users</div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        
                                        
                                        <?php
      $per=array("admin_user_add");
      $result=array_intersect($per,$userPermission);
      if(count($result)>0)
      {
        ?>
  <a href="<?=base_url('Admin/User/Add_User')?>" style="float:right; margin:5px;" class="btn btn-dark"><i class="fas fa-plus"></i>Add User</a>
    <!--    <a href="#" data-toggle="modal" data-target="#mod_upload" style="float:right; margin:5px;"  class="btn btn-success"><i class="fas fa-plus"></i> Uploads</a>-->
        <?php
      }
        ?>
        
        
        
                                        
                                       





        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4">
                                <!-- Simple DataTables example-->
                                <table id="datatablesSimple">
                                   
                                   
                                    <thead>
            <tr>
              <th>NO</th>
              <th>CLIENT ID</th>
              <th>COMPANY NAME</th>
              <th>PIC NAME </th>
              <th>ACTION</th>
            </tr>
          </thead>
          <tbody>
          <?php
    $no=1;
        foreach ($user as $ub) {
          ?>
         <tr>
         <td><?php echo $no;?></td>
         <td><?php echo $ub->user_id;?></td>
         <td><?php echo $ub->client;?></td>
         <td><?php echo $ub->username;?></td>
         </td>
 <?php
      $per=array("admin_user_update");
      $result=array_intersect($per,$userPermission);
      if(count($result)>0)
      {
       
   ?>
         <td>
         <a class="btn_tmp" href="<?=base_url('Admin/User/Edit_user?id=')?><?php echo encrypt_url($ub->user_id) ?>">Edit</a></td>
         <?php 
      }
    else {
    ?>
       <td><a class="btn btn-danger"><i class="fa fa-lock" href="" style="color:white;"></i></a></td>
<?php }

       ?>   
     
          </tr>
          <?php
          $no++;
        }
      
        ?>
         
         
                                        
                                    </tbody>
                                </table>
                            </div>
                        </div>
                       
                    </div>
                </main>
                
                
                
                
                
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
     
    
   
 
  <div class="modal fade" id="mod_upload" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Upload</h5>
      <button class="close" type="button" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"></span>
      </button>
    </div>
    <div class="modal-body">
    <div class="container">
  <br />
  <h1 style = "text-align:left">Upload Data User</h1>
		<hr>
		<div class="par">Petunjuk Upload File :<p/>
		<a href="<?php echo base_url('Admin/User/Export_temp');?>" class="btn btn-info">Download</a><p/>
    -Download template <p/>
		-Sesuaikan dengan isi seperti template yang sudah di download <p/>
    -pastikan tidak ada ID User yang double<p/>
		-Kemudian upload <p/>
    -Tunggu hingga muncul alert success <p/>
   
		<hr>
  <form method="post" id="import_form_atm" enctype="multipart/form-data">
   <p><label>Select Excel File</label>
   <input type="file" name="file" id="file" required accept=".xls, .xlsx" /></p>

   <input type="submit" name="import" value="Import" class="btn btn-info" />
   <hr>
   <div id="spinner" class="spinner" style="display:none;">
    <img id="img-spinner" src="<?php echo base_url(); ?>images/logo/spiner1.gif"/>
</div>
   <div class="progress">
    <div class="progress-bar"></div>
</div>
<div id="uploadStatus"></div>

  </form>
  <br />
 </div>
    </div>
    <div class="modal-footer">
      <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
    </div>
    </form>
  </div>
</div>
</div>
</div>

   
<script src="<?=base_url('assets/');?>js/jquery-3.3.1.min.js"></script>
  <script>
     $(document).ready(function() {
  $('#User').DataTable();

});
 </script>
 <script>

$("a").click(function() {
setInterval(function(){
  $(".pr").fadeOut("slow");
}, 5000);
        });  
  </script>

  
<script>
$(document).ready(function(){
 $('#import_form_atm').on('submit', function(event){
  event.preventDefault();
  $.ajax({
    xhr: function(data) {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function(evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = ((evt.loaded / evt.total) * 100);
                        $(".progress-bar").width(percentComplete+'%');
                        $(".progress-bar").html(percentComplete+'%');
                        $('#spinner').show();
                        
                    }
                }, false);
                return xhr;
            },
   url:"<?php echo base_url(); ?>Admin/User/Import",
   method:"POST",
   data:new FormData(this),
   contentType:false,
   cache:false,
   processData:false,
   async : true,
   beforeSend: function(data){
                $(".progress-bar").width('0%');
             
            },
            error:function(data){
              $('#file').val('');
                $('#uploadStatus').html('<p style="color:#EA4335;">File upload failed, please try again.</p>');
                console.log(data);
                //location.reload(true); 
            },
   success:function(data){
    $('#file').val('');
    alert(data);
    location.reload(true); 
   }
  
  })
 });
});
</script>

    </body>
</html>