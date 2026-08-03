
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
  <script src="<?=base_url('assets/');?>js/dateTimePicker.js"></script>
  <script src="<?=base_url('assets/');?>vendor/chart.js/Chart.min.js"></script>
  <script src="<?=base_url('assets/');?>vendor/datatables/jquery.dataTables.min.js"></script>
  <script src="<?=base_url('assets/');?>vendor/datatables/dataTables.bootstrap4.min.js"></script>
  
<!-- SAMPAI SINI -->


  
        
        
         <!-- Load Bootstrap JS bundle-->
         <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
        <!-- Load global scripts-->
        <script type="module" src="<?= base_url('assets/js/material.js') ?>"></script>
        <script src="<?=base_url('assets/');?>js/scripts.js"></script>
        <!-- Load Simple DataTables Scripts-->
        <script src="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/umd/simple-datatables.min.js" crossorigin="anonymous"></script>
        <script>
                var dataTable = null;
                window.addEventListener('DOMContentLoaded', event => {

                    const datatablesSimple = document.getElementById('datatablesSimple');
                    const skipDatatable = <?= !empty($skip_datatable) ? 'true' : 'false' ?>
                        || (datatablesSimple && datatablesSimple.getAttribute('data-skip-datatable') === '1');
                    if (datatablesSimple && !skipDatatable) {
                        // #region agent log
                        const __dtT0 = performance.now();
                        const __dtRows = datatablesSimple.querySelectorAll('tbody tr').length;
                        // #endregion
                        dataTable = new simpleDatatables.DataTable(datatablesSimple);
                        // #region agent log
                        if (window.location.pathname.toLowerCase().indexOf('order_pengisian_atm') !== -1) {
                            fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'fb0872'},body:JSON.stringify({sessionId:'fb0872',runId:'report-perf',hypothesisId:'H5',location:'page_footer.php:datatables',message:'simpleDatatables_init',data:{ms:Math.round(performance.now()-__dtT0),rows:__dtRows,path:window.location.pathname},timestamp:Date.now()})}).catch(()=>{});
                        }
                        fetch('http://localhost:7452/ingest/5ba6d331-c500-4810-849d-75f0c0d0c9f6',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'e38fe2'},body:JSON.stringify({sessionId:'e38fe2',runId:'mastermesin-debug',hypothesisId:'E',location:'page_footer.php:datatables',message:'simpleDatatables_init',data:{ms:Math.round(performance.now()-__dtT0),rows:__dtRows,path:window.location.pathname},timestamp:Date.now()})}).catch(()=>{});
                        // #endregion
                    }
                });

        </script>
        <!-- <script src="<?=base_url('assets/');?>js/datatables/datatables-simple-demo.js"></script> -->
        <!-- Load Litepicker plugin scripts-->
        <script src="https://cdn.jsdelivr.net/npm/litepicker/dist/js/main.nocss.js" crossorigin="anonymous"></script>
        <script src="<?=base_url('assets/');?>js/litepicker.js"></script>

<?php if (!empty($footer_scripts)): ?>
        <?php $this->load->view($footer_scripts); ?>
<?php endif; ?>

    </body>
</html>
