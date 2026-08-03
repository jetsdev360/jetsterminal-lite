
                <!-- Footer-->
                <!-- Min-height is set inline to match the height of the drawer footer-->
                <footer class="py-4 mt-auto border-top" style="min-height: 74px">
                    <div class="container-xl px-5">
                        <div class="d-flex flex-column flex-sm-row align-items-center justify-content-sm-between small">
                            <div class="me-sm-2">Copyright &copy; Jets Net 2024</div>
                            <div class="d-flex ms-sm-2">
                               
                            </div>
                        </div>
                    </div>
                </footer>
				
				
				
				
				
				
				
				
            </div>
        </div>
<!-- TEMPLATE BHE -->
  <script src="<?=base_url('assets/');?>vendor/jquery/jquery.min.js"></script>
  <script src="<?=base_url('assets/');?>vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?=base_url('assets/');?>vendor/jquery-easing/jquery.easing.min.js"></script>
  <script src="<?=base_url('assets/');?>js/sb-admin-2.min.js"></script>
  <script src="<?=base_url('assets/');?>js/swal2.js"></script>
  <script src="<?=base_url('assets/');?>js/approval.js"></script>
  <script src="<?=base_url('assets/');?>js/Moment.js"></script>
  <script src="<?=base_url('assets/');?>js/datetimepicker.js"></script>
  <script src="<?=base_url('assets/');?>vendor/chart.js/Chart.min.js"></script>
  <script src="<?=base_url('assets/');?>vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="<?=base_url('assets/');?>vendor/datatables/dataTables.bootstrap4.min.js"></script>
  
<!-- SAMPAI SINI -->


  
        
        
         <!-- Load Bootstrap JS bundle-->
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <!-- Load global scripts-->
        <script type="module" src="js/material.js"></script>
        <script src="<?=base_url('assets/');?>js/scripts.js"></script>
        <!-- Load Simple DataTables Scripts-->
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>
                var dataTable = null;
                window.addEventListener('DOMContentLoaded', event => {

                    const datatablesSimple = document.getElementById('datatablesSimple');
                    if (datatablesSimple) {
                        dataTable = new simpleDatatables.DataTable(datatablesSimple);
                    }
                });

        </script>
        <!-- <script src="<?=base_url('assets/');?>js/datatables/datatables-simple-demo.js"></script> -->
        <!-- Load Litepicker plugin scripts-->
        <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/js/main.nocss.js" crossorigin="anonymous"></script>
        <script src="<?=base_url('assets/');?>js/litepicker.js"></script>

    </body>
</html>
