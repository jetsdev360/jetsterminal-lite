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
		0% { background-position: 0% 50% }
		50% { background-position: 100% 50% }
		100% { background-position: 0% 50% }
	}

	@-moz-keyframes ignielGradient {
		0% { background-position: 0% 50% }
		50% { background-position: 100% 50% }
		100% { background-position: 0% 50% }
	}

	@keyframes ignielGradient {
		0% { background-position: 0% 50% }
		50% { background-position: 100% 50% }
		100% { background-position: 0% 50% }
	}
</style>
<?php
$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
$status_ps_upper = strtoupper((string) $status_ps);
$depot_atm = $this->session->userdata('depot_atm');
$kd_rcc = $this->session->userdata('kd_rcc');
$show_alokasi_kas_menu = false;
$show_master_menu = ($posisi !== 'PJPUR');
$show_sisa_kas_menu = in_array($posisi, array('PJPUR', 'CABANG', 'JALIN'), true);

$notif_defaults = array(
	'notif_atm_orderpjpurspv' => 0,
	'notif_atm_orderkancakospv' => 0,
	'notif_atm_persetujuanpjpur' => 0,
	'notif_atm_persetujuankancako' => 0,
	'notif_atm_penerimaan' => 0,
	'notif_atm_manifest' => 0,
	'notif_crm_orderpjpurspv' => 0,
	'notif_crm_orderkancakospv' => 0,
	'notif_crm_persetujuanpjpur' => 0,
	'notif_crm_persetujuankancako' => 0,
	'notif_crm_penerimaan' => 0,
	'notif_crm_manifest' => 0,
	'notif_atm_penerimaanalokasi' => 0,
	'notif_atm_manifestalokasi' => 0,
	'notif_atm_penerimaankaskeluar' => 0,
	'notif_atm_manifestkaskeluar' => 0,
	'notif_atm_sisakas_operator' => 0,
	'notif_atm_sisakas_supervisor' => 0,
	'notif_atm_sisakas_jalin' => 0,
);

$depot_sql = str_replace("'", "''", (string) $depot_atm);
$kd_rcc_sql = str_replace("'", "''", (string) $kd_rcc);

$notif_queries = array(
	array('id' => 'notif_atm_orderpjpurspv', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_atm WHERE Status_Order = '' AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_atm_orderkancakospv', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_atm WHERE Status = '1' AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_atm_persetujuanpjpur', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_atm WHERE Status_Order = '' AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_atm_persetujuankancako', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_atm WHERE Status_Order = 'Ordered' AND Kode_Rcc = '".$kd_rcc_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_atm_penerimaan', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_atm WHERE status_isi = '1' AND Status_Order = 'Approved' AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_atm_manifest', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_atm WHERE status_isi = '1' AND Status_Order IN ('Received','Confirmed') AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_crm_orderpjpurspv', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_crm WHERE Status_Order = '' AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_crm_orderkancakospv', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_crm WHERE Status = '1' AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_crm_persetujuanpjpur', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_crm WHERE Status_Order = '' AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_crm_persetujuankancako', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_crm WHERE Status_Order = 'Ordered' AND Kode_Rcc = '".$kd_rcc_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_crm_penerimaan', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_crm WHERE status_isi = '1' AND Status_Order = 'Approved' AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_crm_manifest', 'q' => "SELECT COUNT(*) FROM (SELECT Ref_Order FROM tbl_master_order_crm WHERE status_isi = '1' AND Status_Order IN ('Received','Confirmed') AND DEPOT_ID = '".$depot_sql."' GROUP BY Ref_Order) A"),
	array('id' => 'notif_atm_penerimaanalokasi', 'q' => "SELECT COUNT(*) FROM (SELECT ref_atm FROM tbl_grp_aut_atm_dev WHERE sts_terima = '1' AND fs_depot_id = '".$depot_sql."' GROUP BY ref_atm) A"),
	array('id' => 'notif_atm_manifestalokasi', 'q' => "SELECT COUNT(*) FROM (SELECT ref_atm FROM tbl_grp_aut_atm_dev WHERE sts_terima = '4' AND fs_depot_id = '".$depot_sql."' GROUP BY ref_atm) A"),
	array('id' => 'notif_atm_penerimaankaskeluar', 'q' => "SELECT COUNT(*) FROM (SELECT ref_keluar FROM tbl_kas_keluar_atm WHERE sts_kas = '2' AND pjpur = '".$depot_sql."' GROUP BY ref_keluar) A"),
	array('id' => 'notif_atm_manifestkaskeluar', 'q' => "SELECT COUNT(*) FROM (SELECT ref_keluar FROM tbl_kas_keluar_atm WHERE sts_kas = '4' AND pjpur = '".$depot_sql."' GROUP BY ref_keluar) A"),
);

$notif_counts = $notif_defaults;
$__notifAccessToken = $this->session->userdata('access_token');
$__jalinapi = $this->jalinapi;
$__notifCacheKey = 'sidebar_notif_' . md5((string) $depot_atm . '|' . (string) $kd_rcc);
$__notifCacheAtKey = $__notifCacheKey . '_at';
$__notifCacheTtl = 45;
$__cachedNotif = $this->session->userdata($__notifCacheKey);
$__cachedNotifAt = (int) $this->session->userdata($__notifCacheAtKey);
$__notifFromCache = is_array($__cachedNotif) && $__cachedNotifAt > 0 && (time() - $__cachedNotifAt) < $__notifCacheTtl;

$__sbDbgT0 = microtime(true);

if ($__notifFromCache) {
	$notif_counts = array_merge($notif_defaults, $__cachedNotif);
	$__batchOk = true;
	$notif_result = '';
} else {
	$notif_result = $this->jalinapi->postJsonToApi(
		'/api/v1/notif/count/batch',
		array('queries' => $notif_queries),
		$__notifAccessToken
	);
	$notif_dt = json_decode($notif_result);
	$__batchOk = is_object($notif_dt) && isset($notif_dt->status) && $notif_dt->status === 'success' && isset($notif_dt->data);
	if ($__batchOk) {
		foreach ($notif_dt->data as $key => $value) {
			if (array_key_exists($key, $notif_counts)) {
				$notif_counts[$key] = (int) $value;
			}
		}
		$this->session->set_userdata($__notifCacheKey, $notif_counts);
		$this->session->set_userdata($__notifCacheAtKey, time());
	} else {
		$__parallelNotifRequests = array();
		foreach ($notif_queries as $__notifItem) {
			$__parallelNotifRequests[$__notifItem['id']] = array(
				'url' => '/api/v1/notif/count',
				'data' => array('q' => $__notifItem['q']),
			);
		}
		$__parallelNotifResults = $__jalinapi->multiRequest($__parallelNotifRequests, $__notifAccessToken);
		foreach ($notif_queries as $__notifItem) {
			$__notifKey = $__notifItem['id'];
			$__rawResult = $__parallelNotifResults[$__notifKey] ?? '';
			$__dt = json_decode($__rawResult);
			if (isset($__dt->status) && $__dt->status === 'success' && isset($__dt->data[0]->total)) {
				$notif_counts[$__notifKey] = (int) $__dt->data[0]->total;
			}
		}
		$this->session->set_userdata($__notifCacheKey, $notif_counts);
		$this->session->set_userdata($__notifCacheAtKey, time());
	}
}

extract($notif_counts);

if (in_array($posisi, array('PJPUR', 'CABANG', 'JALIN'), true)) {
	$__sisakasParams = array();
	if (strtoupper((string) $posisi) === 'JALIN') {
		$__sisakasParams['view'] = 'jalin';
	} else {
		$__sisakasParams['view'] = 'pjpur';
		if ($posisi === 'PJPUR' && !empty($depot_atm)) {
			$__sisakasParams['pjpur'] = $depot_atm;
		}
	}
	$__sisakasNotifResult = $__jalinapi->getDataFromApi(
		'/api/v1/com/sisa_kas_atm/notif_counts',
		$__sisakasParams,
		$__notifAccessToken
	);
	$__sisakasNotifDt = json_decode($__sisakasNotifResult);
	if (
		is_object($__sisakasNotifDt)
		&& isset($__sisakasNotifDt->status)
		&& $__sisakasNotifDt->status === 'success'
		&& isset($__sisakasNotifDt->data)
	) {
		$notif_atm_sisakas_operator = (int) ($__sisakasNotifDt->data->operator ?? 0);
		$notif_atm_sisakas_supervisor = (int) ($__sisakasNotifDt->data->supervisor ?? 0);
		$notif_atm_sisakas_jalin = (int) ($__sisakasNotifDt->data->jalin ?? 0);
	}
}

// #region agent log
file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-4b53eb.log', json_encode(array(
	'sessionId' => '4b53eb',
	'runId' => 'sisakas-badge-fix',
	'hypothesisId' => 'H1-H2',
	'location' => 'page_sidebar.php:sisakas_notif_api',
	'message' => 'sidebar_sisakas_notif_from_api',
	'data' => array(
		'posisi' => $posisi,
		'status_ps' => $status_ps_upper,
		'depot_atm' => $depot_atm,
		'sisakas_operator' => $notif_atm_sisakas_operator,
		'sisakas_supervisor' => $notif_atm_sisakas_supervisor,
		'sisakas_jalin' => $notif_atm_sisakas_jalin,
		'sisakas_api_ok' => (
			is_object($__sisakasNotifDt ?? null)
			&& isset($__sisakasNotifDt->status)
			&& $__sisakasNotifDt->status === 'success'
		),
		'visible_count' => isset($__sisakasNotifDt->data->visible_count) ? (int) $__sisakasNotifDt->data->visible_count : null,
		'raw_count' => isset($__sisakasNotifDt->data->raw_count) ? (int) $__sisakasNotifDt->data->raw_count : null,
	),
	'timestamp' => round(microtime(true) * 1000),
)) . "\n", FILE_APPEND);
// #endregion

// #region agent log
file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-4b53eb.log', json_encode(array(
	'sessionId' => '4b53eb',
	'runId' => 'sidebar-merge',
	'hypothesisId' => 'H1-H4',
	'location' => 'page_sidebar.php:notif_batch',
	'message' => 'sidebar_notif_and_sisakas_flags',
	'data' => array(
		'ms' => round((microtime(true) - $__sbDbgT0) * 1000, 2),
		'fromCache' => $__notifFromCache,
		'batchOk' => $__batchOk,
		'posisi' => $posisi,
		'status_ps' => $status_ps_upper,
		'show_sisa_kas_menu' => $show_sisa_kas_menu,
		'sisakas_operator' => $notif_atm_sisakas_operator,
		'sisakas_supervisor' => $notif_atm_sisakas_supervisor,
		'sisakas_jalin' => $notif_atm_sisakas_jalin,
	),
	'timestamp' => round(microtime(true) * 1000),
)) . "\n", FILE_APPEND);
// #endregion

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
				$menu5 = "Master";
				$menu3 = "Pengisian ATM";
				$menu4 = "Alokasi Uang Tunai";
				$menu7 = "Kas Keluar";
				$menu8 = "Pengisian CRM";

				if ($posisi == "DEPO" || $posisi == "CABANG") {
					$menu5 = "Master";
					$menu3 = "Pengisian ATM";
					$menu4 = "Alokasi Uang Tunai";
					$menu7 = "Kas Keluar";
					$menu8 = "Pengisian CRM";
				}
				?>
				
				<?php if ($show_master_menu && ($posisi == "JALIN" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "CABANG_POOLING" || $posisi == "PJPUR") && $status_ps == "SUPERVISOR"): ?>
				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse"
					data-bs-target="#collapsePagesMaster" aria-expanded="false" aria-controls="collapsePagesMaster">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					<?=$menu5?>
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
				<?php endif; ?>
				
				<?php if ($show_master_menu): ?>
				<div class="collapse" id="collapsePagesMaster" aria-labelledby="headingTwo"
					data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="collapsePagesMaster">
					
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "CABANG_POOLING" || $posisi == "CABANG" || $posisi == "JALIN") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Mastermesin') ?>">
								Master Mesin ATM
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "CABANG_POOLING" || $posisi == "CABANG"|| $posisi == "JALIN") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('MasterDaftarbank') ?>">
								Master Daftar Bank
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "CABANG_POOLING" || $posisi == "CABANG" || $posisi == "JALIN") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Masterbank') ?>">
								Master Bank
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "CABANG_POOLING" || $posisi == "CABANG" || $posisi == "JALIN") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Masterpjpur') ?>">
								Master PJPUR
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "CABANG_POOLING" || $posisi == "CABANG" || $posisi == "JALIN") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Masterpjpurcabang') ?>">
								Mapping Bank dan PJPUR
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "CABANG_POOLING" || $posisi == "CABANG" || $posisi == "JALIN") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Setting/User') ?>">
								User
							</a>
						<?php endif; ?>
						<?php if (($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "CABANG_POOLING" || $posisi == "CABANG" || $posisi == "JALIN") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Otorisasi') ?>">
								Otorisasi
							</a>
						<?php endif; ?>
						
					</nav>
				</div>
				<?php endif; ?>


				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse"
					data-bs-target="#collapsePagesPATM" aria-expanded="false" aria-controls="collapsePagesPATM">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					<?=$menu3?>
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
				<div class="collapse" id="collapsePagesPATM" aria-labelledby="headingTwo"
					data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="drawerAccordionPagesPATM">

						<?php if (($posisi == "PJPUR" && ($status_ps == "OPERATOR"))): ?>
							<a class="nav-link collapsed" href="<?= base_url('Orderpengisianatm') ?>">
								Order management (
								<?php
								$notif_count = $notif_atm_orderpjpurspv;
								if ($notif_count != 0):
								?>
									<span class="text-danger"><?= $notif_count ?></span>
								<?php else: ?>
									<?= $notif_count ?>
								<?php endif; ?>
								)
							</a>
						<?php endif; ?>

						<?php if ($posisi == "JALIN"): ?>
							<a class="nav-link collapsed" href="<?= base_url('Orderpengisianatmadm') ?>">
								Order management - Admin Online
							</a>
						<?php endif; ?>

						<?php if (($posisi == "CABANG_POOLING" && $status_ps == "SUPERVISOR" || $posisi == "CABANG" && $status_ps == "SUPERVISOR" || $posisi == "KANCAKO" && $status_ps == "SUPERVISOR" || $posisi == "DEPO" && $status_ps == "SUPERVISOR" || $posisi == "PJPUR" || $posisi == "BANK") && $status_ps == "SUPERVISOR"): ?>
							<a class="nav-link collapsed" href="<?= base_url('PersetujuanOrderpengisianatm') ?>">
								Order management (
								<?php if ($posisi == "PJPUR"): ?>
									<?php
									$notif_count = $notif_atm_persetujuanpjpur;
									if ($notif_count != 0):
									?>
										<span class="text-danger"><?= $notif_count ?></span>
									<?php else: ?>
										<?= $notif_count ?>
									<?php endif; ?>
								<?php else: ?>
									<?php
									$notif_count = $notif_atm_persetujuankancako;
									if ($notif_count != 0):
									?>
										<span class="text-danger"><?= $notif_count ?></span>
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
									<span class="text-danger"><?= $notif_count ?></span>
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
									<span class="text-danger"><?= $notif_count ?></span>
								<?php else: ?>
									<?= $notif_count ?>
								<?php endif; ?>
								)
							</a>
						<?php endif; ?>

						<?php if ($show_sisa_kas_menu): ?>
							<a class="nav-link collapsed" href="<?= base_url('Sisakasatm') ?>">
								Sisa Kas ATM (
								<?php
								if ($posisi == 'JALIN') {
									$notif_count = $notif_atm_sisakas_jalin;
								} elseif ($posisi == 'PJPUR' && $status_ps_upper === 'SUPERVISOR') {
									$notif_count = $notif_atm_sisakas_supervisor;
								} elseif ($posisi == 'PJPUR') {
									$notif_count = $notif_atm_sisakas_operator;
								} else {
									$notif_count = $notif_atm_sisakas_supervisor + $notif_atm_sisakas_operator;
								}
								if ($notif_count != 0):
								?>
									<span class="text-danger"><?= $notif_count ?></span>
								<?php else: ?>
									<?= $notif_count ?>
								<?php endif; ?>
								)
							</a>
						<?php endif; ?>

					</nav>
				</div>

				
				<?php if ($show_alokasi_kas_menu && ($posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "PJPUR" || $posisi == "CABANG_POOLING" || $posisi == "CABANG") && $status_ps == "SUPERVISOR"): ?>
				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse"
					data-bs-target="#collapsePagesPATMAl" aria-expanded="false" aria-controls="collapsePagesPATMAl">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					<?=$menu4?>
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
				<?php endif; ?>
				
				<?php if ($show_alokasi_kas_menu): ?>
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
									<span class="text-danger"><?= $notif_count ?></span>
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
									<span class="text-danger"><?= $notif_count ?></span>
								<?php else: ?>
									<?= $notif_count ?>
								<?php endif; ?>
								)
							</a>
						<?php endif; ?>
					</nav>
				</div>
				<?php endif; ?>
				
				<?php if ($show_alokasi_kas_menu && ($posisi == "CABANG_POOLING" || $posisi == "CABANG" || $posisi == "DEPO" || $posisi == "BANK" || $posisi == "KANCAKO" || $posisi == "PJPUR") && $status_ps == "SUPERVISOR"): ?>
				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse"
					data-bs-target="#collapsePagesKK" aria-expanded="false" aria-controls="collapsePagesKK">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					<?=$menu7?>
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
				<?php endif; ?>
				
				<?php if ($show_alokasi_kas_menu): ?>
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
									<span class="text-danger"><?= $notif_count ?></span>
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
									<span class="text-danger"><?= $notif_count ?></span>
								<?php else: ?>
									<?= $notif_count ?>
								<?php endif; ?>
								)
							</a>
						<?php endif; ?>
					</nav>
				</div>
				<?php endif; ?>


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

				<div class="collapse" id="collapsePagesReport" aria-labelledby="headingTwo" data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="drawerAccordionPages">
						<a class="nav-link" href="<?=base_url('Report/order_cash_pickup')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Order Cash Pickup
						</a>
						<a class="nav-link" href="<?=base_url('Report/order_cash_pickup_detail')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Order Cash Pickup Detail
						</a>
						<a class="nav-link" href="<?=base_url('Report/persetujuan_order_cash_pickup')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Persetujuan Order Cash Pickup
						</a>
						<a class="nav-link" href="<?=base_url('Report/persetujuan_order_cash_pickup_detail')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Persetujuan Order Cash Pickup Detail
						</a>
						<a class="nav-link" href="<?=base_url('Report/terima_order_cash_pickup')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Terima Order Cash Pickup
						</a>
						<a class="nav-link" href="<?=base_url('Report/terima_order_cash_pickup_detail')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Terima Order Cash Pickup Detail
						</a>
						<a class="nav-link" href="<?=base_url('Report/manifest_order_cash_pickup')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Manifest Order Cash Pickup
						</a>
					</nav>
				</div>

				<div class="drawer-menu-divider d-sm-none"></div>
				<div class="drawer-menu-heading">Laporan</div>

				<a class="nav-link collapsed" href="javascript:void(0);" data-bs-toggle="collapse" data-bs-target="#collapsePagesReportOrderPengisianATM" aria-expanded="false" aria-controls="collapsePages">
					<div class="nav-link-icon"><i class="material-icons">layers</i></div>
					Laporan Order Pengisian ATM
					<div class="drawer-collapse-arrow"><i class="material-icons">expand_more</i></div>
				</a>
					
				<div class="collapse" id="collapsePagesReportOrderPengisianATM" aria-labelledby="headingTwo" data-bs-parent="#drawerAccordion">
					<nav class="drawer-menu-nested nav accordion" id="drawerAccordionPagesReportOrderPengisianATM">
						<a class="nav-link" href="<?=base_url('Report/order_pengisian_atm')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Report Order Pengisian ATM
						</a>
						<a class="nav-link" href="<?=base_url('Report/sisa_kas_atm')?>">
							<div class="nav-link-icon"><i class="material-icons">supervised_user_circle</i></div>
							Report Sisa Kas ATM
						</a>
						<?php if ($posisi === 'JALIN'): ?>
						<a class="nav-link" href="<?= base_url('Report/data_order_pengisian_atm') ?>">
							<div class="nav-link-icon"><i class="material-icons">edit_note</i></div>
							Data Order Pengisian ATM
						</a>
						<?php endif; ?>
					</nav>
				</div>

				<?php if ($show_alokasi_kas_menu): ?>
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
					</nav>
				</div>
				<?php endif; ?>

				<?php
				$show_jalin_setting_cron = ($posisi === 'JALIN');
				// #region agent log
				file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-4b53eb.log', json_encode(array(
					'sessionId' => '4b53eb',
					'runId' => 'jalin-sidebar-order-fix',
					'hypothesisId' => 'H1',
					'location' => 'page_sidebar.php:jalin_menu_order',
					'message' => 'sidebar_jalin_laporan_before_setting',
					'data' => array(
						'posisi' => $posisi,
						'status_ps' => $status_ps_upper,
						'show_jalin_setting_cron' => $show_jalin_setting_cron,
						'menu_order' => array('laporan', 'setting_cron'),
					),
					'timestamp' => round(microtime(true) * 1000),
				)) . "\n", FILE_APPEND);
				// #endregion
				if ($show_jalin_setting_cron):
				?>
					<div class="drawer-menu-divider d-sm-none"></div>
					<div class="drawer-menu-heading">Setting</div>
					<a class="nav-link" href="<?= base_url('Setting/Cron') ?>">
						<div class="nav-link-icon"><i class="material-icons">schedule</i></div>
						Auto Job Pengisian ATM
					</a>
				<?php
				endif;
				?>

				<?php
				// #region agent log
				file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-4b53eb.log', json_encode(array(
					'sessionId' => '4b53eb',
					'runId' => 'sidebar-merge',
					'hypothesisId' => 'H2-H3',
					'location' => 'page_sidebar.php:menu_render',
					'message' => 'sidebar_menus_rendered',
					'data' => array(
						'posisi' => $posisi,
						'show_sisa_kas_menu' => $show_sisa_kas_menu,
						'sisakas_url' => base_url('Sisakasatm'),
						'report_sisa_kas_url' => base_url('Report/sisa_kas_atm'),
					),
					'timestamp' => round(microtime(true) * 1000),
				)) . "\n", FILE_APPEND);
				// #endregion
				?>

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
