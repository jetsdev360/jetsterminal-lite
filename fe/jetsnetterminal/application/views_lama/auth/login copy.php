<link href="<?=base_url('assets/');?>vendor/fontawesome-free/css/all.min.css" rel="stylesheet" type="text/css">
<title>JetsBalance</title>





<!DOCTYPE html>

<?= $this->session->flashdata('message');?>

    <body class="bg-telenet">
        <!-- Layout wrapper-->
        <div id="layoutAuthentication">
            <!-- Layout content-->
            <div id="layoutAuthentication_content">
                <!-- Main page content-->
                <main>
                    <!-- Main content container-->
                    <div class="container">
                        <div class="row justify-content-center">
                            <div class="col-xxl-4 col-xl-5 col-lg-6 col-md-8">
                                <div class="card card-raised shadow-10 mt-5 mt-xl-10 mb-4">
                                    <div class="card-body p-5">
                                        <!-- Auth header with logo image-->
                                        <div class="text-center">
                                            <img src='assets/img/jetsbalance.png' style='width:70%'>
                                            <br><br>
                                            <img src='assets/img/cash360.png' style='width:40%'>
                                            <div class="subheading-1 mb-5"></div>
                                        </div>
                                        <!-- Login submission form-->
                                        <form action=<?=base_url('Auth/LoginValidation')?> method='post'>
                                            <div class="mb-4"><mwc-textfield class="w-100" name="username" id='username' label="Username" outlined></mwc-textfield></div>
                                            <div class="mb-4"><mwc-textfield class="w-100" name="password" id='pass' label="Password" outlined icontrailing="visibility_off" type="password"></mwc-textfield></div>
                                            <div class="d-flex align-items-center">
                                                <mwc-formfield label="Remember password"><mwc-checkbox></mwc-checkbox></mwc-formfield>
                                            </div>
                                            <div class="form-group d-flex align-items-center justify-content-between mt-4 mb-0">
                                                <a class="small fw-500 text-decoration-none" href="app-auth-password-basic.html"></a>
                                         
                                                
                                                <input class="btn btn-telenet" onclick="load()" name="ms" type="submit" value="Login">
 
 
                                                
                                                
                                                
                                            </div>
                                        </form>
                                    </div>
                                </div>
                                <!-- Auth card message-->
                               
                            </div>
                        </div>
                    </div>
                </main>
            </div>
            <!-- Layout footer-->
            <div id="layoutAuthentication_footer">
                <!-- Auth footer-->
                <footer class="p-4">
                    <div class="d-flex flex-column flex-sm-row align-items-center justify-content-between small">
                        <div class="me-sm-3 mb-2 mb-sm-0"><div class="fw-500 text-white"></div></div>
						 <div class="me-sm-3 mb-2 mb-sm-0"><div class="fw-500 text-white">Copyright &copy; JetsBalance 2024</div></div>
                        <div class="ms-sm-3">
                           
                        </div>
                    </div>
                </footer>
            </div>
        </div>
        <!-- Load Bootstrap JS bundle-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <!-- Load global scripts-->
        <script type="module" src="assets/js/material.js"></script>
        <script src="assets/js/scripts.js"></script>
    </body>
</html>











<script src="<?=base_url('assets/');?>js/jquery-3.3.1.min.js"></script>
<script type="text/javascript">
 $("body").on('click', '.toggle-password', function() {
  $(this).toggleClass('fa-eye fa-eye-slash');
  var input = $("#pass");
  if (input.attr('type') === 'password') {
    input.attr('type', 'text');
  }
  else {
    input.attr('type', 'password');
  }
});
</script> 

<script>
 function load(){
	  var a = document.getElementsByName("username")[0].value;
	   var b = document.getElementsByName("password")[0].value;

	   if (a !== '' && b !== '')
	   {
$(".pr").fadeIn("slow");
}
//alert("ok");
}
</script>

