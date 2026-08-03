<style>

  .nav-item span , .nav-item i, .nav-item a {
    color:#000 !important;
  }
  hr {
    background-color:#000 !important;
  }
  .cntn
      {
  height: 100%;
	background:#Eef3f7;
  width: 100%;
  font-family: Arial; 
  margin: 0;
  padding:5px 0 5px 0;
        }
  .sidebar .nav-item .nav-link[data-toggle="collapse"]::after {
  color: #000;
  }

.sidebar-dark.toggled #sidebarToggle::after ,.sidebar-dark #sidebarToggle::after {
  color: #fff;
}


   .bdg {
  top:20px;
  right:15px;
  position:absolute;
   min-width: 18px;
  height:18px;
  padding:1px;
  font-size:8px;
  border-radius: 50%;
  background-color: red;
  color: white;
  align-items:center;
  justify-content: center;
}

.card_cust {
    position: relative;
    display:block;
    width: 100%;
    background:#f8f9fc;
    border-radius:10px;
    background:#f8f9fc; 
    padding:10px; 
    margin:10px 0;
}
 
.btn_tmp {
	background-color:#000 !important;
	color : #fff !important;
	width: 100px;
	height : 40px;
	font-size:16px;
	outline:none;
	cursor:pointer;
	transition:all 1s ease;
  border: 2px solid #000 !important;
  border-radius: 15px;
  text-align:center;
  text-decoration: none !important;
  padding:5px 5px;
}
.btn_tmp:hover{
/* transform : translateY(5px);	*/
color: #000 !important;	
background-color:#fff !important;
}
.logo {
  width: 100%;
  height: 60px;padding : 3px;	z-index: 2; margin:0; background-color:#f8f9fc;
}

	.ignielPelangi {
    background: linear-gradient(45deg, #000, #f8f9fc, #f8f9fc,#000, #000, #f8f9fc, #f8f9fc,#f8f9fc);
    background-size: 500% 500%;
    -webkit-animation: ignielGradient 12s ease infinite;
    -moz-animation: ignielGradient 12s ease infinite;
    animation: ignielGradient 12s ease infinite;
  	z-index: 1;
  	text-align: center;
  	vertical-align: center;
	  align-items:center;
	  padding : 2px;
    display:flex;
	
}

@-webkit-keyframes ignielGradient {
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}
@-moz-keyframes ignielGradient {
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}
@keyframes ignielGradient {
    0%{background-position:0% 50%}
    50%{background-position:100% 50%}
    100%{background-position:0% 50%}
}
	
  </style>
</styl>

<!-- Page Wrapper -->
<div id="wrapper">

<!-- Sidebar -->
<ul class="navbar-nav bg-gradient-primary sidebar sidebar-dark accordion" id="accordionSidebar" style="background:#f8f9fc;">

  <!-- Sidebar - Brand -->
           <a class="sidebar-brand d-flex align-items-center justify-content-center" href="<?=base_url('Home')?>" >
      
        <div  class='ignielPelangi'>
        <img class="logo"   src="<?php echo base_url();?>images/logo/logo.png?"<?php time();?>>
        </div>
         </a>
    
  <!-- Divider -->
  <hr class="sidebar-divider my-0">


  <hr class="sidebar-divider my-0">
  <!-- Nav Item - Dashboard -->

<li class="nav-item">
    <a class="nav-link" href="<?=base_url('Home')?>" >
      <i class="fas fa-fw fa-tachometer-alt"></i>
      <span style="font-size:14px;">Monitoring</span></a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="<?=base_url('Tracking/Tracking_data')?>" >
      <i class="fas fa-map"></i>
      <span style="font-size:14px;">Tracking</span></a>
  </li>

  <li class="nav-item">
    <a class="nav-link" href="<?=base_url('Setting/Setting_data')?>" >
      <i class="fas fa-cog"></i>
      <span style="font-size:14px;">Setting</span></a>
  </li>



		


















    
 
	
		
  
  
  
  

  <!-- Divider -->
  <hr class="sidebar-divider">

  <!-- Heading bagian drop down awal yang ini -->
  <div class="sidebar-heading" style="color:#000;">
    Interface
  </div>
   <!-- Nav Item - Admin-->

<?php

$menuAdministration=array("admin_user_list");
$result=array_intersect($menuAdministration,$userPermission);
if(count($result)>0)
{
?>



  <li class="nav-item">
    <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseadmin" aria-expanded="true" aria-controls="collapseTwo">
      <i class="fas fa-clipboard"></i>
      <span style="font-size:14px;" >Admin</span>
    </a>



    <div id="collapseadmin" class="collapse" aria-labelledby="headingTwo" data-parent="#accordionSidebar">
      <div class="bg-white py-2 collapse-inner rounded">
        <h6 class="collapse-header">Administration Page</h6>
        
        <?php
      $admin_user_list=array("admin_user_list");
      $result=array_intersect($admin_user_list,$userPermission);
      if(count($result)>0)
      {
        ?>
        <a class="collapse-item"  href="<?=base_url('Admin/User')?>"><i class="fas fa-users"></i> User</a>
        <?php
      }
        ?>
   
            <?php
      $admin_permission=array("admin_permission");
      $result=array_intersect($admin_permission,$userPermission);
      if(count($result)>0)
      {
        ?>
        <a class="collapse-item"  href="<?=base_url('Admin/Data_permission')?>"><i class="fas fa-plus"></i> User Permission</a>
        <?php
      }
        ?>



         <?php
      $admin_permission=array("admin_client");
      $result=array_intersect($admin_permission,$userPermission);
      if(count($result)>0)
      {
        ?>
        <a class="collapse-item"  href="<?=base_url('Admin/Data_client')?>"><i class="fas fa-plus"></i> Data Company</a>
        <?php
      }
        ?>

<?php
      $admin_permission=array("admin_client");
      $result=array_intersect($admin_permission,$userPermission);
      if(count($result)>0)
      {
        ?>
        <a class="collapse-item"  href="<?=base_url('Admin/Data_tag')?>"><i class="fas fa-plus"></i> Data Tag</a>
        <?php
      }
        ?>

<?php
      $admin_permission=array("admin_device");
      $result=array_intersect($admin_permission,$userPermission);
      if(count($result)>0)
      {
        ?>
        <a class="collapse-item"  href="<?=base_url('Admin/Data_device')?>"><i class="fas fa-plus"></i> Data Device</a>
        <?php
      }
        ?>

 
        </div>
    </div>
    </li>
     <?php
      }
        ?>







  <hr class="sidebar-divider d-none d-md-block" >
  <!-- Sidebar Toggler (Sidebar) -->
  <div class="text-center d-none d-md-inline">
  <button class="rounded-circle border-0" id="sidebarToggle" style="background:#000;"></button>
  </div>
</ul>



<!-- End of Sidebar -->
<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column" >
  <!-- Main Content -->
  <div id="content">

    <!-- Topbar /bagian atas dari sini-->
       <nav class="navbar navbar-expand navbar-light topbar mb-3 static-top" style="background:#f8f9fc; color:#000;">
      <!-- Sidebar Toggle (Topbar) -->
      <button  id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3" >
        <i style="background:#f8f9fc; color:#000;" class="fa fa-bars"></i>
      </button>
      <!-- Topbar Navbar -->
      <ul class="navbar-nav ml-auto">
      
        <!-- Nav Item - Alerts -->
      
        
        <!-- Nav Item - User Information -->
    
        <!-- Nav Item - User Information -->
 <!-- <li class="nav-item dropdown no-arrow">
              <a class="nav-link dropdown-toggle" href="#" id="alertsDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">



          <div class="topbar-divider d-none d-sm-block"></div>


                <i class="fas fa-bell fa-fw"></i>-->
                <!-- Counter - Alerts -->
              <!--  <span class="badge badge-danger badge-counter" style="color:#fff !important;">3+</span>
                   
              </a> -->
              <!-- Dropdown - Alerts -->
             <!--    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"  aria-labelledby="alertsDropdown">
                <h6 class="dropdown-header" style="background:#000;">
                  Notifikasi
                </h6>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="mr-3">
                    <div class="icon-circle bg-primary">
                      <i class="fas fa-file-alt text-white"></i>
                    </div>
                  </div>
                  <div>
                    <div class="small text-gray-500">December 12, 2019</div>
                    <span class="font-weight-bold">A new monthly report is ready to download!</span>
                  </div>
                </a>
             <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="mr-3">
                    <div class="icon-circle bg-success">
                      <i class="fas fa-donate text-white"></i>
                    </div>
                  </div>
                  <div>
                    <div class="small text-gray-500">December 7, 2019</div>
                    $290.29 has been deposited into your account!
                  </div>
                </a>
                <a class="dropdown-item d-flex align-items-center" href="#">
                  <div class="mr-3">
                    <div class="icon-circle bg-warning">
                      <i class="fas fa-exclamation-triangle text-white"></i>
                    </div>
                  </div>
                  <div>
                    <div class="small text-gray-500">December 2, 2019</div>
                    Spending Alert: We've noticed unusually high spending for your account.
                  </div>
                </a>
                <a class="dropdown-item text-center small text-gray-500" href="#">Show All Alerts</a>
              </div>
            </li>-->

             <li class="nav-item dropdown no-arrow" >
       
          <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
       
         
        <span class="mr-2 d-none d-lg-inline text-white-600 small" id="tanggalwaktuatas" style="style:float:right; right:20px;"></span>

          <div class="topbar-divider d-none d-sm-block"></div>
          <span class="mr-2 d-none d-lg-inline text-white-600 small"><?php echo $this->session->userdata('username'); ?></span>
         <!--  <img class="img-profile rounded-circle"  src="images/default.png"/>-->
         <i class="fas fa-user"></i>
          </a>
          <!-- Dropdown - User Information -->
     
          <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
         
        
          
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
              <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
              Logout
            </a>
           
          </div>
        
          
        </li>

       

      </ul>

    </nav>









    <!-- Logout Modal-->
<div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel" aria-hidden="true">
<div class="modal-dialog" role="document">
  <div class="modal-content">
    <div class="modal-header">
      <h5 class="modal-title" id="exampleModalLabel">Ready to Leave?</h5>
      <button class="close" type="button" data-dismiss="modal" aria-label="Close">
        <span aria-hidden="true"> </span>
      </button>
    </div>
    <div class="modal-body">Logout jika anda ingin mengakhiri season</div>
    <div class="modal-footer">
      <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancel</button>
      <a class="btn_tmp" href="<?=base_url('Auth/Logout')?>">Logout</a>
    </div>
  </div>
</div>
</div>
 
<div class="cntn" >


<script src="<?=base_url('assets/');?>js/jquery-3.3.1.min.js"></script>




<script>
var tw = new Date();
if (tw.getTimezoneOffset() == 0) (a=tw.getTime() + ( 7 *60*60*1000))
else (a=tw.getTime());
tw.setTime(a);
var tahun= tw.getFullYear ();
var hari= tw.getDay ();
var bulan= tw.getMonth ();
var tanggal= tw.getDate ();
var hariarray=new Array("Minggu,","Senin,","Selasa,","Rabu,","Kamis,","Jum'at,","Sabtu,");
var bulanarray=new Array("Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","Nopember","Desember");
document.getElementById("tanggalwaktuatas").innerHTML = hariarray[hari]+" "+tanggal+" "+bulanarray[bulan]+" "+tahun;
</script>