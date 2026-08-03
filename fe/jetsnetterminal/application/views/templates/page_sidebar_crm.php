<style>
	.nav-item span,
	.nav-item i,
	.nav-item a {
		color: #000 !important;
	}

	hr {
		background-color: #000 !important;
	}

	.cntn {
		height: 100%;
		background: #Eef3f7;
		width: 100%;
		font-family: Arial;
		margin: 0;
		padding: 5px 0 5px 0;
	}

	.sidebar .nav-item .nav-link[data-toggle="collapse"]::after {
		color: #000;
	}

	.sidebar-dark.toggled #sidebarToggle::after,
	.sidebar-dark #sidebarToggle::after {
		color: #fff;
	}


	.bdg {
		top: 20px;
		right: 15px;
		position: absolute;
		min-width: 18px;
		height: 18px;
		padding: 1px;
		font-size: 8px;
		border-radius: 50%;
		background-color: red;
		color: white;
		align-items: center;
		justify-content: center;
	}

	.card_cust {
		position: relative;
		display: block;
		width: 100%;
		background: #f8f9fc;
		border-radius: 10px;
		background: #f8f9fc;
		padding: 10px;
		margin: 10px 0;
	}

	.btn_tmp {
		background-color: #000 !important;
		color: #fff !important;
		width: 100px;
		height: 40px;
		font-size: 16px;
		outline: none;
		cursor: pointer;
		transition: all 1s ease;
		border: 2px solid #000 !important;
		border-radius: 15px;
		text-align: center;
		text-decoration: none !important;
		padding: 5px 5px;
	}

	.btn_tmp:hover {
		/* transform : translateY(5px);	*/
		color: #000 !important;
		background-color: #fff !important;
	}

	.logo {
		width: 100%;
		height: 60px;
		padding: 3px;
		z-index: 2;
		margin: 0;
		background-color: #f8f9fc;
	}

	.ignielPelangi {
		background: linear-gradient(45deg, #000, #f8f9fc, #f8f9fc, #000, #000, #f8f9fc, #f8f9fc, #f8f9fc);
		background-size: 500% 500%;
		-webkit-animation: ignielGradient 12s ease infinite;
		-moz-animation: ignielGradient 12s ease infinite;
		animation: ignielGradient 12s ease infinite;
		z-index: 1;
		text-align: center;
		vertical-align: center;
		align-items: center;
		padding: 2px;
		display: flex;

	}

	@-webkit-keyframes ignielGradient {
		0% {
			background-position: 0% 50%
		}

		50% {
			background-position: 100% 50%
		}

		100% {
			background-position: 0% 50%
		}
	}

	@-moz-keyframes ignielGradient {
		0% {
			background-position: 0% 50%
		}

		50% {
			background-position: 100% 50%
		}

		100% {
			background-position: 0% 50%
		}
	}

	@keyframes ignielGradient {
		0% {
			background-position: 0% 50%
		}

		50% {
			background-position: 100% 50%
		}

		100% {
			background-position: 0% 50%
		}
	}
</style>
<?php
$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
// -------------------start ATM----------------------//
$vr['q'] = "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_atm WHERE Status_order = '' AND DEPOT_ID = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_orderpjpurspv = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_atm WHERE Status = '1' AND DEPOT_ID = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_orderkancakospv = $dt->data[0]->total;
// exit;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_order FROM tbl_master_order_atm WHERE status_order = '' AND depot_id = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_persetujuanpjpur = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_order FROM tbl_master_order_atm WHERE status_order = 'Ordered' AND kode_rcc = '".$this->session->userdata('kd_rcc')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_persetujuankancako = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_order FROM tbl_master_order_atm WHERE status_isi = '1' and status_order = 'Approved' AND depot_id = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_penerimaan = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_order FROM tbl_master_order_atm WHERE status_isi = '1' and status_order = 'Received' AND depot_id = '".$this->session->userdata('depot_atm')."'   GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_manifest = $dt->data[0]->total;
// -------------------end ATM----------------------//

// -------------------start CRM----------------------//
$vr['q'] = "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_crm WHERE Status_order = '' AND DEPOT_ID = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_crm_orderpjpurspv = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_crm WHERE Status = '1' AND DEPOT_ID = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_crm_orderkancakospv = $dt->data[0]->total;
// exit;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_order FROM tbl_master_order_crm WHERE status_order = '' AND depot_id = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_crm_persetujuanpjpur = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_order FROM tbl_master_order_crm WHERE status_order = 'Ordered' AND kode_rcc = '".$this->session->userdata('kd_rcc')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_crm_persetujuankancako = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_order FROM tbl_master_order_crm WHERE status_isi = '1' and status_order = 'Approved' AND depot_id = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_crm_penerimaan = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_order FROM tbl_master_order_crm WHERE status_isi = '1' and status_order = 'Received' AND depot_id = '".$this->session->userdata('depot_atm')."'   GROUP BY ref_order ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_crm_manifest = $dt->data[0]->total;
// -------------------end CRM----------------------//

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_atm FROM tbl_grp_aut_atm_dev WHERE sts_terima = '1' AND fs_depot_id = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_atm ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_penerimaanalokasi = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_atm FROM tbl_grp_aut_atm_dev WHERE sts_terima = '4' AND fs_depot_id = '".$this->session->userdata('depot_atm')."'   GROUP BY ref_atm ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_manifestalokasi = $dt->data[0]->total;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_keluar FROM tbl_kas_keluar_atm WHERE sts_kas = '2' AND pjpur = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_keluar ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_penerimaankaskeluar = $dt->data[0]->total;
// var_dump($notif_atm_penerimaankaskeluar);
// exit;

$vr['q'] = "SELECT COUNT(*) FROM (SELECT ref_keluar FROM tbl_kas_keluar_atm WHERE sts_kas = '4' AND pjpur = '".$this->session->userdata('depot_atm')."'  GROUP BY ref_keluar ) A ";
$url = '/api/v1/notif/count'; 
$result = $this->jalinapi->getDataFromApi($url, $vr, $this->session->userdata('access_token'));
$dt = json_decode($result);
$notif_atm_manifestkaskeluar = $dt->data[0]->total;
// var_dump($notif_atm_penerimaankaskeluar);
// exit;

?>
<!-- Layout navigation-->
<div id="layoutDrawer_nav">
	<!-- Drawer navigation-->
	<nav class="drawer accordion drawer-light bg-light" id="drawerAccordion">
		<div class="drawer-menu">
			<div class="nav">


				<!-- Divider-->
				<div class="drawer-menu-divider d-sm-none"></div>
				<!-- Drawer section heading (Interface)-->
				<div class="drawer-menu-heading">Menu</div>
				<!-- Drawer link (Pages)-->
				<a class="nav-link" href="<?= base_url('Home') ?>">
					<div class="nav-link-icon"><i class="material-icons">dashboard</i></div>
					Dashboard
				</a>
				
				<?php
				if ($this->session->userdata('posisi') == "PJPUR" || $this->session->userdata('posisi') == "JALIN") :
					?>
			
				<?php endif; 
				// $menu1 = "Cash Delivery";
				// $menu2 = "Cash Pick Up";
				$menu5 = "Master";
				//$menu6 = "Manifest";
				$menu3 = "Pengisian ATM";
				$menu4 = "Alokasi Uang Tunai";
				$menu7 = "Kas Keluar";
				$menu8 = "Pengisian CRM";
				

				if($posisi == "DEPO"){
					// $menu1 = "Cash Delivery";
					// $menu2 = "Cash Pick Up";
					$menu5 = "Master";
					//$menu6 = "Manifest";
					$menu3 = "Pengisian ATM";
					$menu4 = "Alokasi Uang Tunai";
					$menu7 = "Kas Keluar";
					$menu8 = "Pengisian CRM";
					
				}
				?>
				
				<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "PJPUR") && $status_ps == "SUPERVISOR"): ?>
				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse"
					data-bs-target="#collapsePagesMaster" aria-expanded="false" aria-controls="collapsePagesMaster">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					<?=$menu5?>
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
				<?php endif; ?>
				
				<div class="collapse" id="collapsePagesMaster" aria-labelledby="headingTwo"
					data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="collapsePagesMaster">
					
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Mastermesin') ?>">
								Master Mesin ATM
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Mastermesincrm') ?>">
								Master Mesin CRM
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Masterbank') ?>">
								Master Bank
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Masterpjpur') ?>">
								Master PJPUR
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Masterpjpurcabang') ?>">
								Cabang PJPUR
							</a>
						<?php endif; ?>
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Route') ?>">
								Route
							</a>
						<?php endif; ?>
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Manifestpegawai') ?>">
								Pegawai
							</a>
						<?php endif; ?>
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Manifestkendaraan') ?>">
								Kendaraan
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Setting/User') ?>">
								User
							</a>
						<?php endif; ?>
						<!--<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Mapping_Cabang') ?>">
								Mapping Cabang
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Mapping_Atm') ?>">
								Mapping ATM
							</a>
						<?php endif; ?>-->
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Mapping_Pjpur') ?>">
								Mapping PJPUR
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Otorisasi') ?>">
								Otorisasi
							</a>
						<?php endif; ?>
						
					</nav>
				</div>


				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse"
					data-bs-target="#collapsePagesPATM" aria-expanded="false" aria-controls="collapsePagesPATM">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					<?=$menu3?>
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
				<div class="collapse" id="collapsePagesPATM" aria-labelledby="headingTwo"
					data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="drawerAccordionPagesPATM">
						<!-- <?php if ($posisi == "PJPUR"  && $status_ps == "OPERATOR" || $posisi == "PJPUR"  && $status_ps == "SUPERVISOR" ): ?>
							<a class="nav-link collapsed" href="<?= base_url('Orderpengisianatm') ?>">
								  Order management (
								<?php if ($posisi == "PJPUR"  && $status_ps == "OPERATOR" || $posisi == "PJPUR"  && $status_ps == "SUPERVISOR"  ): ?>
									<?php echo $notif_atm_orderpjpurspv; ?>
								<?php else: ?>
									<?php echo $notif_atm_orderkancakospv; ?>
								<?php endif; ?>) 

							</a>
						<?php endif; ?> -->



						<?php if ($posisi == "PJPUR" && ($status_ps == "OPERATOR")): ?>
							<a class="nav-link collapsed" href="<?= base_url('Orderpengisianatm') ?>">
								Order management (
								<?php if ($posisi == "PJPUR" && ($status_ps == "OPERATOR" || $status_ps == "SUPERVISOR")): ?>
									<?php 
									$notif_count = $notif_atm_orderpjpurspv;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
								<?php else: ?>
									<?php echo $notif_atm_orderkancakospv; ?>
								<?php endif; ?> )
							</a>
						<?php endif; ?>


						<?php if (($posisi == "KANCAKO" &&  $status_ps == "SUPERVISOR" || $posisi == "DEPO" &&  $status_ps == "SUPERVISOR"  || $posisi == "PJPUR" || $posisi == "BANK") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('PersetujuanOrderpengisianatm') ?>">
								Order management (
									<?php if ($posisi == "PJPUR"  && $status_ps == "OPERATOR" || $posisi == "PJPUR"  && $status_ps == "SUPERVISOR"  ): ?>
									<?php 
									$notif_count = $notif_atm_persetujuanpjpur;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
			      					<?php else: ?>
									<?php 
									$notif_count = $notif_atm_persetujuankancako;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
								    <?php endif; ?>) 
							</a>
						<?php endif; ?>
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('TerimaOrderpengisianatm') ?>">
								Terima Order (
									<?php 
									$notif_count = $notif_atm_penerimaan;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
									)
							</a>
						<?php endif; ?>
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('ManifestOrderpengisianatm') ?>">
								Manifest (
									<?php 
									$notif_count = $notif_atm_manifest;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
									)
							</a>
						<?php endif; ?>
							<!--<a class="nav-link collapsed" href="<?= base_url('ForcastingAtm') ?>">
								Forcasting ATM
							</a> -->
					</nav>
				</div>

				<!-- Start Pengisian CRM -->
				 <a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse"
					data-bs-target="#collapsePagesPCRM" aria-expanded="false" aria-controls="collapsePagesPCRM">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					<?=$menu8?>
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
				<div class="collapse" id="collapsePagesPCRM" aria-labelledby="headingTwo"
					data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="drawerAccordionPagesPCRM">
						<!-- <?php if ($posisi == "PJPUR"  && $status_ps == "OPERATOR" || $posisi == "PJPUR"  && $status_ps == "SUPERVISOR" ): ?>
							<a class="nav-link collapsed" href="<?= base_url('Orderpengisiancrm') ?>">
								  Order management (
								<?php if ($posisi == "PJPUR"  && $status_ps == "OPERATOR" || $posisi == "PJPUR"  && $status_ps == "SUPERVISOR"  ): ?>
									<?php echo $notif_crm_orderpjpurspv; ?>
								<?php else: ?>
									<?php echo $notif_crm_orderkancakospv; ?>
								<?php endif; ?>) 

							</a>
						<?php endif; ?> -->
						<?php if ($posisi == "PJPUR" && ($status_ps == "OPERATOR")): ?>
							<a class="nav-link collapsed" href="<?= base_url('Orderpengisiancrm') ?>">
								Order management (
								<?php if ($posisi == "PJPUR" && ($status_ps == "OPERATOR" || $status_ps == "SUPERVISOR")): ?>
									<?php 
									$notif_count = $notif_crm_orderpjpurspv;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
								<?php else: ?>
									<?php echo $notif_crm_orderkancakospv; ?>
								<?php endif; ?> )
							</a>
						<?php endif; ?>


						<?php if (($posisi == "KANCAKO" &&  $status_ps == "SUPERVISOR" || $posisi == "DEPO" &&  $status_ps == "SUPERVISOR"  || $posisi == "PJPUR" || $posisi == "BANK") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('PersetujuanOrderpengisiancrm') ?>">
								Order management (
									<?php if ($posisi == "PJPUR"  && $status_ps == "OPERATOR" || $posisi == "PJPUR"  && $status_ps == "SUPERVISOR"  ): ?>
									<?php 
									$notif_count = $notif_crm_persetujuanpjpur;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
			      					<?php else: ?>
									<?php 
									$notif_count = $notif_crm_persetujuankancako;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
								    <?php endif; ?>) 
							</a>
						<?php endif; ?>
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('TerimaOrderpengisiancrm') ?>">
								Terima Order (
									<?php 
									$notif_count = $notif_crm_penerimaan;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
									)
							</a>
						<?php endif; ?>
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('ManifestOrderpengisiancrm') ?>">
								Manifest (
									<?php 
									$notif_count = $notif_crm_manifest;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
									)
							</a>
						<?php endif; ?>

					</nav>
				</div>
				 <!-- End Pengisian CRM -->
				
				<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "PJPUR") && $status_ps == "SUPERVISOR"): ?>
				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse"
					data-bs-target="#collapsePagesPATMAl" aria-expanded="false" aria-controls="collapsePagesPATMAl">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					<?=$menu4?>
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
				<?php endif; ?>
				
				
				<div class="collapse" id="collapsePagesPATMAl" aria-labelledby="headingTwo"
					data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="collapsePagesPATMAl">
					
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('TerimaOrderpengisianatmAlokasi') ?>">
								Terima Order (
									<?php 
									$notif_count = $notif_atm_penerimaanalokasi;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
									)
							</a>
						<?php endif; ?>
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('ManifestOrderpengisianatmAlokasi') ?>">
								Manifest (
									<?php 
									$notif_count = $notif_atm_manifestalokasi;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
								)
							</a>
						<?php endif; ?>

					</nav>
				</div>
				
				<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "PJPUR") && $status_ps == "SUPERVISOR"): ?>
				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse"
					data-bs-target="#collapsePagesKK" aria-expanded="false" aria-controls="collapsePagesKK">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					<?=$menu7?>
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
				<?php endif; ?>
				
				
				<div class="collapse" id="collapsePagesKK" aria-labelledby="headingTwo"
					data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="collapsePagesKK">
					
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('TerimaOrderpengisianatmKasKeluar') ?>">
								Terima Order (
									<?php 
									$notif_count = $notif_atm_penerimaankaskeluar;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
									)
							</a>
						<?php endif; ?>
						<?php if ($posisi == "PJPUR" && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('ManifestOrderpengisianatmKasKeluar') ?>">
								Manifest (
									<?php 
									$notif_count = $notif_atm_manifestkaskeluar;
									if ($notif_count != 0): 
									?>
										<span class="text-danger"><?= $notif_count ?></span> <!-- Red color when notification is not zero -->
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
								)
							</a>
						<?php endif; ?>

					</nav>
				</div>


				<div class="collapse" id="usercoll" aria-labelledby="headingTwo" data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="drawerAccordionPagesAUT">

						<a class="nav-link collapsed" href="<?= base_url('') ?>">
							Users
						</a>
						<a class="nav-link collapsed" href="<?= base_url('') ?>">
							UAM
						</a>

					</nav>
				</div>

				<?php
				if ($this->session->userdata('posisi') == "BANK" || $this->session->userdata('posisi') == "JALIN") {
					?>


					<!-- Divider-->
					<div class="drawer-menu-divider d-sm-none"></div>
					<!-- Drawer section heading (UI Toolkit)-->
					<div class="drawer-menu-heading">Setting</div>
					<a class="nav-link" href="<?= base_url('Setting/User') ?>">
						<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
						User
					</a>
					<a class="nav-link" href="<?= base_url('Mapping_Cabang') ?>">
						<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
						Mapping Cabang
					</a>
					<a class="nav-link" href="<?= base_url('Mapping_Atm') ?>">
						<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
						Mapping ATM
					</a>

					<?php
				}
				?>
				
							
				<!-- Nested drawer nav (Pages)-->
				<div class="collapse" id="collapsePagesReport" aria-labelledby="headingTwo" data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="drawerAccordionPages">
						

				<!-- Drawer link (Overview)-->
				<a class="nav-link" href="<?=base_url('Report/order_cash_pickup')?>">
					<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
					Order Cash Pickup
				</a>

				<!-- Drawer link (Overview)-->
				<a class="nav-link" href="<?=base_url('Report/order_cash_pickup_detail')?>">
					<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
					Order Cash Pickup Detail
				</a>

				<!-- Drawer link (Overview)-->
				<a class="nav-link" href="<?=base_url('Report/persetujuan_order_cash_pickup')?>">
					<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
					Persetujuan Order Cash Pickup
				</a>

				<!-- Drawer link (Overview)-->
				<a class="nav-link" href="<?=base_url('Report/persetujuan_order_cash_pickup_detail')?>">
					<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
					Persetujuan Order Cash Pickup Detail
				</a>

				<!-- Drawer link (Overview)-->
				<a class="nav-link" href="<?=base_url('Report/terima_order_cash_pickup')?>">
					<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
					Terima Order Cash Pickup
				</a>

				<!-- Drawer link (Overview)-->
				<a class="nav-link" href="<?=base_url('Report/terima_order_cash_pickup_detail')?>">
					<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
					Terima Order Cash Pickup Detail
				</a>
				
				<!-- Drawer link (Overview)-->
				<a class="nav-link" href="<?=base_url('Report/manifest_order_cash_pickup')?>">
					<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
					Manifest Order Cash Pickup
				</a>

				</div>

							
				<!-- Drawer link (Pages)-->
				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsePagesReportOrderPengisianATM" aria-expanded="false" aria-controls="collapsePages">
				<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					Laporan Order Pengisian ATM
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
					</a>
					
								
					<!-- Nested drawer nav (Pages)-->
					<div class="collapse" id="collapsePagesReportOrderPengisianATM" aria-labelledby="headingTwo" data-bs-parent="#drawerAccordion">
						<nav class="drawer-menu-nested nav accordion" id="drawerAccordionPages">
							
						<a class="nav-link" href="<?=base_url('Report/order_pengisian_atm')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Order Pengisian ATM
						</a>

						<a class="nav-link" href="<?=base_url('Report/persetujuan_order_pengisian_atm')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Persetujuan Order Pengisian ATM
						</a>

						<a class="nav-link" href="<?=base_url('Report/terima_order_pengisian_atm')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Terima Order Pengisian ATM
						</a>

						<a class="nav-link" href="<?=base_url('Report/manifest_pengisian_atm')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Manifest Pengisian ATM
						</a>

					</div>

				
				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsePagesReportAlokasiUangTunai" aria-expanded="false" aria-controls="collapsePages">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					Laporan Alokasi Uang Tunai
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
					</a>

					<div class="collapse" id="collapsePagesReportAlokasiUangTunai" aria-labelledby="headingTwo" data-bs-parent="#drawerAccordionPages">
					<nav class="drawer-menu-nested nav accordion" id="drawerAccordionPages">

						<a class="nav-link" href="<?= base_url('Report/Terima_order_alokasi_uang_tunai') ?>">
						<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
						Terima Order Alokasi Uang Tunai
						</a>

						<a class="nav-link" href="<?= base_url('Report/manifest_alokasi_uang_tunai') ?>">
						<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
						Manifest Alokasi Uang Tunai
						</a>

						<a class="nav-link" href="<?= base_url('Report/rekomendasi_pengisian_atm') ?>">
						<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
						Report Rekomendasi Pengisian ATM
						</a>

					</div>
			</div>
		</div>
		<!-- Drawer footer        -->
		<div class="drawer-footer border-top">
			<div class="d-flex align-items-center">
				<i class="material-icons text-muted">account_circle</i>
				<div class="ms-3">
					<div class="caption">Logged in as:</div>
					<div class="small fw-500" style="font-size:11px">

						<?php
						echo $this->session->userdata('user_id');
						echo "<br>ROLE: " . $this->session->userdata('posisi');
						echo "<br>LEVEL: " . $this->session->userdata('status_ps');



						?>
					</div>
				</div>
			</div>
		</div>
	</nav>
</div>

<script src="<?= base_url('assets/'); ?>js/jquery-3.3.1.min.js"></script>
