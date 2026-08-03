<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<!DOCTYPE html>
<html>
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
  </head>
<style>
</style>
  <body>

    <!-- Begin Page Content -->
    <div id="layoutDrawer_content">
        
        
        
        
        
        
        
        
          <?= $this->session->flashdata('message');?>
        
        
        
        
        
        <main>
                   
                    <div class="container-xl p-5">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Tag</h2>
                                        <div class="card-text">Manage All Tag</div>
                                    </div>
                                    <div class="d-flex gap-2">
                                        
    
    
       <?php
      $atm=array("admin_client");
      $result=array_intersect($atm,$userPermission);
      if(count($result)>0)
      {
        ?>
        
          
   <a  data-toggle="modal" data-target="#tambah" data-rel="tooltip" href='#' title="Tambah" style="float:right; margin:5px;" class="btn btn-dark"><i class="fas fa-plus"> </i> Add Tag</a>
 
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
           
              <th>Tag</th>
              <th>Unit</th>
              <th>Category</th>
              <th>Aksi</th>
         
            </tr>
    
           
          </thead>
          <tbody>

           <?php foreach ($list as $d) { ?>
              <tr>
 <th ><?php echo $d->tag; ?></th>
  <th ><?php echo $d->unit; ?></th>
  <th ><?php echo $d->category; ?></th>

  <th>
 <a style='float:right; margin:5px;' href="javascript:;"
    data-id ="<?php echo $d->id_tag;?>"
    data-tag ="<?php echo $d->tag;?>"
    data-unit ="<?php echo $d->unit;?>"
    data-category ="<?php echo $d->category;?>"
    data-toggle="modal" data-target="#edit" data-rel="tooltip" title="Edit"
    ><i class="fas fa-edit" style="color:blue;"></i></a>

            <a style='float:right; margin:5px;' href="javascript:;"
                    data-id ="<?php echo $d->id_tag;?>"
                    data-tag ="<?php echo $d->tag;?>"
                     data-toggle="modal" data-target="#delete" data-rel="tooltip" title="Delete"
            ><i class="fas fa-times" style="color:red;"></i></a>


  </th>
           </tr>
            <?php }?>
         
          </tbody>
          
          
          
          
                                </table>
                            </div>
                        </div>
                       
                    </div>
                </main>
                
                
                
                
                
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
        
<div class="modal fade" id="tambah" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Tambah Tag</h5>
      <button class="close" type="button" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"> </span>
      </button>
    </div>
   <form method ="post" action="<?=base_url('Admin/Data_tag/Tambah')?>" enctype="multipart/form-data" role="form">
    <div class="modal-body">


 <div class="form-group">
<label for="exampleFormControlInput1">Tag</label>
<input class='form-control' type='text' id="tag" name="tag"  required>
</div>
<div class="form-group">
<label for="exampleFormControlInput1">Unit</label>
<input class='form-control' type='text' id="unit" name="unit"  required>
</div>
<div class="form-group">
<label for="exampleFormControlInput1">Category</label>
<select class='form-control' id="category" name="category"  required>
  <option value=''>Pilih</option>
  <option value='modem'>modem</option>
  <option value='router'>router</option>
</select>
</div>


      </div>
      
      <div class="modal-footer">
      <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
      <button class="btn btn-primary" type="submit">Simpan</button>
    </div>
    </form>
    </div>
  </div>
</div>


  
<div class="modal fade" id="edit" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Edit Tag</h5>
      <button class="close" type="button" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"> </span>
      </button>
    </div>
   <form method ="post" action="<?=base_url('Admin/Data_tag/Edit')?>" enctype="multipart/form-data" role="form">
    <div class="modal-body">


<div class="form-group">
<label for="exampleFormControlInput1">ID Tag</label>
<input class='form-control' type='text' id="id_edit" name="id_edit"  required readonly>
</div>

 <div class="form-group">
<label for="exampleFormControlInput1"> Tag</label>
<input class='form-control' type='text' id="tag_edit" name="tag_edit"  required>
</div>
<div class="form-group">
<label for="exampleFormControlInput1"> Unit</label>
<input class='form-control' type='text' id="unit_edit" name="unit_edit"  required>
</div>
<div class="form-group">
<label for="exampleFormControlInput1"> Category</label>
<select class='form-control' id="category_edit" name="category_edit"  required>
  <option value=''>Pilih</option>
  <option value='modem'>modem</option>
  <option value='router'>router</option>
</select>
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

          modal.find('#id_edit').attr("value",div.data('id'));
        modal.find('#tag_edit').attr("value",div.data('tag'));
        modal.find('#unit_edit').attr("value",div.data('unit'));
       // modal.find('#category_edit').attr("value",div.data('category'));
       modal.find('#category_edit option:selected').attr("value",div.data('category')).text(div.data('category'));
    });
});
</script>


<div class="modal fade" id="delete" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Delete Client</h5>
      <button class="close" type="button" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"> </span>
      </button>
    </div>
    <div class="modal-body">Apakah anda yakin untuk menghapus data ?</div>
    <div class="modal-footer">
      <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>

    <form method ="post" action="<?=base_url('Admin/Data_tag/Delete')?>" enctype="multipart/form-data" role="form">
      <input class='form-control' type='text' name='id_delete' id='id_delete'  required hidden> 
      <input class='form-control' type='text' name='nama_delete' id='nama_delete'  hidden>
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
          modal.find('#id_delete').attr("value",div.data('id'));
        modal.find('#nama_delete').attr("value",div.data('tag'));
    });
});
</script>

  
 
<script src="<?=base_url('assets/');?>js/jquery-3.3.1.min.js"></script>

<script>

$("a").click(function() {
setInterval(function(){
  $(".pr").fadeOut("slow");
}, 1000);
        });  
  </script>


<script>
$(document).ready(function(e){
  $('#ab').DataTable(); // End of DataTable
}); // End Document Ready Function
 </script>









    </body>
</html>
