<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>



     <div id="layoutDrawer_content">
         
         
         
         
           <?= $this->session->flashdata('message');?>
         
         
         
         
        <main>
                   
                    <div class="container-xl p-5">
                       
                        <div class="card card-raised mb-5">
                            <div class="card-header bg-transparent px-4">
                                <div class="d-flex justify-content-between align-items-center">
                                    <div class="me-4">
                                        <h2 class="display-6 mb-0">Add User</h2>
                                        <div class="card-text">Create New User</div>
                                    </div>
                                    <div class="d-flex gap-2">
                                     
        
                                        
                                    </div>
                                </div>
                            </div>
                            <div class="card-body p-4  bg-light">
                               

<form method ="post" action="<?=base_url('Admin/User/Add_user_proses')?>">                           
                               
                               
                                           
                                                <label class="form-label small">Client ID</label>
                                                <div class="input-group mb-3">
                                                   
                                                   <input type="text" class="form-control" name="usid" placeholder="Input Client ID" required>
      
      
                                                </div>
                                                
                                                
                                                
                                                 <label class="form-label small">Company</label>
                                                <div class="input-group mb-3">
                                                   
                                                  <select  class="form-control" id="client" name="client" required> 
      <option value="0">Non</option> 
   <?php foreach($client as $t) { ?>
<option value="<?php echo $t->id;?>"><?php echo $t->nama;?></option>
<?php } ?>
      </select>
      
                                                </div>
                                                
                                                
                                                
                                                
                                                <label class="form-label small">Address</label>
                                                <div class="input-group mb-3">
                                                     <textarea  class="form-control"name="address" rows="4" cols="50"></textarea>
                                                </div>
                                                
                                                 <label class="form-label small">Phone No</label>
                                                <div class="input-group mb-3">
                                                     <input type="text" class="form-control" name="telp" placeholder="Input Phone No" required>
                                                </div>
                                                
                                                
                                                <label class="form-label small">PIC</label>
                                                 <div class="input-group mb-3">
                                                     <span class="input-group-text">PIC Name</span>
                                                         <input type="text" class="form-control" name="username" placeholder="Input Name" required>
      
      
                                                    <span class="input-group-text">Phone No</span>
                                                    <input type="text" class="form-control" name="telp1" placeholder="Input Pic Phone No" required>
                                                </div>
                                                
 
                                                
                                                <label class="form-label small">User Type</label>
                                                <div class="input-group mb-3">
                                                          <select  class="form-control" id="user_type" name="user_type" required> 
      <option value="">Pilih</option> 
      <?php
        foreach($type as $row_type)
            { 
                echo '<option value="'.$row_type->ut_id.'">'.$row_type->type.'</option>';
             
            }
            ?>
      </select>
                                                </div>
                                                
                                                
                                              
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                               
                            </div>
                        </div>
                       
                
                
                
                
                
                
                
                
                
                
                
                
                
                
                    
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                        
                         <div class="p-3 mb-5">
                             <button type="submit" class="btn btn-dark" style="float:right;">Submit</button>
                        </div>
                        
          
                        
                        

 
</form>




                        
                       
                    </div>
                    
                    
                    
                    







                </main>
                
                
                


















         
<script>
     $(document).ready(function(){
$("#divisi").change(function(){
  alert
// variabel dari nilai combo box 
var id_divisi = $("#divisi").val();
// Menggunakan ajax untuk mengirim dan dan menerima data dari server
$.ajax({
    url : "<?=base_url('Admin/User/Get_regional')?>",
    method : "POST",
    data : {id_divisi:id_divisi},
    async : true,
    dataType : 'json',
    success: function(data){
        var html = '';
        var i;

        for(i=0; i<data.length; i++){
            html += '<option value='+data[i].id+'>'+data[i].regional+'</option>';
        }
        $('#regional').html(html);

    }
   
});

$.ajax({
    url : "<?=base_url('Admin/User/Get_lini_bisnis')?>",
    method : "POST",
    data : {id_divisi:id_divisi},
    async : true,
    dataType : 'json',
    success: function(data){
        var html = '';
        var i;

        for(i=0; i<data.length; i++){
            html += '<option value='+data[i].id+'>'+data[i].lini_bisnis+'</option>';
        }
        $('#lini_bisnis').html(html);

    }
   
});
return false;
});
});
</script>

 </body>