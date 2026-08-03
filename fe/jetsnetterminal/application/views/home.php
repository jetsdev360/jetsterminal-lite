<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>

<style>
.p-5 {
    padding: 1rem !important;
}
{
    border-collapse: collapse;
    width: 100%;
    font-family: Arial, sans-serif;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

 th, #dashboard td {
    border: 1px solid #ddd;
    text-align: center;
    padding: 10px;
  }

 th {
    background-color: #4CAF50;
    color: white;
    font-weight: bold;
  }

   tr:nth-child(even) {
    background-color: #f2f2f2;
  }

   tr:hover {
    background-color: #e0e0e0;
  }

   td {
    font-size: 14px;
  }

   td:first-child {
    font-weight: bold;
  }

  .card {
    border: none;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  }

  .card-body {
    padding: 10px;
  }

  .btn-outline-light {
    border-color: #4CAF50;
    color: #4CAF50;
  }

  .btn-outline-light:hover {
    background-color: #4CAF50;
    color: white;
  }

  .dashboard-rows {
    width: 100%;
    overflow-x: auto;
    padding: 4px 0 12px;
    -webkit-overflow-scrolling: touch;
    scrollbar-width: thin;
    display: flex;
    flex-direction: column;
    align-items: center;
  }

  .dashboard-rows {
    --dash-label-w: 200px;
    --dash-stat-size: 72px;
    --dash-gap: 8px;
  }

  @media (max-width: 1199px) {
    .dashboard-rows {
      --dash-label-w: 168px;
      --dash-stat-size: 64px;
    }
  }

  @media (max-width: 991px) {
    .dashboard-rows {
      --dash-label-w: 100%;
      --dash-stat-size: 60px;
      --dash-gap: 6px;
    }

    .dashboard-flow-row {
      flex-wrap: wrap !important;
      min-width: 100%;
    }

    .dashboard-flow-row > .dashboard-label-card {
      flex: 1 1 100% !important;
      width: 100% !important;
      max-width: 100% !important;
    }

    .dashboard-flow-row > .dashboard-stat-card {
      flex: 1 1 calc(12.5% - var(--dash-gap)) !important;
      width: auto !important;
      max-width: none !important;
    }

    .dashboard-flow-row .card-size,
    .dashboard-flow-row .card-size.h {
      width: 100%;
      height: var(--dash-stat-size);
    }
  }

  @media (max-width: 767px) {
    .dashboard-rows {
      --dash-stat-size: 56px;
    }

    .dashboard-flow-row > .dashboard-stat-card {
      flex: 1 1 calc(25% - var(--dash-gap)) !important;
    }
  }

  @media (max-width: 575px) {
    .dashboard-rows {
      --dash-stat-size: 52px;
    }

    .dashboard-flow-row > .dashboard-stat-card {
      flex: 1 1 calc(33.333% - var(--dash-gap)) !important;
    }
  }

  fieldset.dashboard-disabled-group {
    border: 0;
    padding: 0;
    margin: 0 0 10px 0;
    min-width: 0;
    opacity: 0.6;
    display: flex;
    flex-direction: column;
    align-items: center;
    width: 100%;
  }

  fieldset.dashboard-disabled-group .card-body {
    background-color: #d9d9d9 !important;
  }

  fieldset.dashboard-disabled-group .btn {
    cursor: not-allowed;
  }

  fieldset.dashboard-disabled-group a {
    color: #666 !important;
  }

  fieldset.dashboard-disabled-group .card-size {
    border-color: #bbb !important;
  }

  .dashboard-flow-row {
    display: flex !important;
    flex-wrap: nowrap !important;
    justify-content: flex-start !important;
    align-items: stretch !important;
    gap: var(--dash-gap);
    margin: 0 auto 10px auto !important;
    width: fit-content;
    max-width: 100%;
    min-width: min(100%, calc(var(--dash-label-w) + (var(--dash-stat-size) * 8) + (var(--dash-gap) * 8)));
    --bs-gutter-x: 0;
    --bs-gutter-y: 0;
  }

  .dashboard-flow-row > .dashboard-label-card,
  .dashboard-flow-row > .dashboard-stat-card {
    padding: 0 !important;
    margin: 0 !important;
    flex: 0 0 auto !important;
    max-width: none !important;
  }

  .dashboard-flow-row > .dashboard-label-card {
    flex-basis: var(--dash-label-w) !important;
    width: var(--dash-label-w) !important;
    max-width: var(--dash-label-w) !important;
  }

  .dashboard-flow-row > .dashboard-stat-card {
    flex-basis: var(--dash-stat-size) !important;
    width: var(--dash-stat-size) !important;
    max-width: var(--dash-stat-size) !important;
  }

  .dashboard-flow-row > .dashboard-label-card .card {
    height: var(--dash-stat-size);
    min-height: var(--dash-stat-size);
    margin: 0;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1) !important;
    overflow: hidden;
    transition: box-shadow 0.15s ease, border-color 0.15s ease;
  }

  .dashboard-flow-row > .dashboard-label-card .card-body {
    min-height: var(--dash-stat-size);
    height: var(--dash-stat-size);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 8px 10px !important;
  }

  .dashboard-flow-row table {
    margin: 0;
    width: 100%;
    border-collapse: collapse;
  }

  .dashboard-flow-row .card-size,
  .dashboard-flow-row .card-size.h {
    height: var(--dash-stat-size);
    width: var(--dash-stat-size);
    max-width: 100%;
    margin: 0;
    padding: 0;
    border: 1px solid #4CAF50 !important;
    border-radius: 8px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1) !important;
    overflow: hidden;
    background: #fff;
    transition: background-color 0.15s ease, border-color 0.15s ease, box-shadow 0.15s ease, transform 0.15s ease;
  }

  .dashboard-flow-row .dashboard-stat-card:not(.dashboard-tile-disabled):hover .card-size,
  .dashboard-flow-row .dashboard-stat-card:not(.dashboard-tile-disabled):focus-within .card-size {
    background-color: #4CAF50 !important;
    border-color: #388E3C !important;
    box-shadow: 0 6px 12px rgba(76, 175, 80, 0.35) !important;
    transform: translateY(-1px);
  }

  .dashboard-flow-row .dashboard-stat-card:not(.dashboard-tile-disabled):hover .card-size a,
  .dashboard-flow-row .dashboard-stat-card:not(.dashboard-tile-disabled):focus-within .card-size a {
    color: #fff !important;
  }

  fieldset.dashboard-disabled-group .dashboard-stat-card:hover .card-size {
    transform: none;
    background-color: #d9d9d9 !important;
    border-color: #bbb !important;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1) !important;
  }

  fieldset.dashboard-disabled-group .dashboard-stat-card:hover .card-size a {
    color: #666 !important;
  }

  .dashboard-flow-row .dashboard-stat-card form {
    display: block;
    height: 100%;
    margin: 0;
  }

  .dashboard-flow-row .card-size .card-body,
  .dashboard-flow-row .dashboard-stat-card .card-body {
    min-width: 100% !important;
    width: 100% !important;
    min-height: var(--dash-stat-size) !important;
    height: var(--dash-stat-size) !important;
    box-sizing: border-box;
    padding: 8px 4px !important;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
  }

  .dashboard-flow-row .btn {
    width: 100%;
    height: 100%;
    min-height: var(--dash-stat-size);
    padding: 0;
    border: none !important;
    border-radius: 0 !important;
    box-shadow: none !important;
    background: transparent !important;
    display: block;
  }

  .dashboard-flow-row .btn-outline-light,
  .dashboard-flow-row .btn-outline-dark {
    border: none !important;
    box-shadow: none !important;
  }

  .dashboard-tile-disabled .card-size {
    border-color: #bbb !important;
  }

  .dashboard-tile-disabled .btn {
    cursor: not-allowed;
  }

  .dashboard-tile-disabled .card-body {
    background-color: #d9d9d9 !important;
  }

  .dashboard-tile-disabled a {
    color: #666 !important;
  }

  .dashboard-tile-disabled:hover .card-size {
    background-color: #d9d9d9 !important;
    border-color: #bbb !important;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1) !important;
    transform: none;
  }

  .dashboard-tile-disabled:hover .card-size a {
    color: #666 !important;
  }

  .dashboard-outer-card {
    box-shadow: none !important;
  }

  .dashboard-filter-card {
    width: min(100%, 920px);
    margin: 0 auto 1.5rem;
  }

  .dashboard-filter-form {
    width: 100%;
    margin: 0;
  }

  .dashboard-filter-field {
    min-width: 0;
  }

  .dashboard-filter-label {
    display: block;
    text-align: center;
    font-size: 15px;
    font-weight: 700;
    color: #000;
    margin-bottom: 0.5rem;
  }

  .dashboard-filter-field .form-select,
  .dashboard-filter-field .select2-container {
    width: 100% !important;
    max-width: 100%;
  }

  .dashboard-filter-field .select2-container .select2-selection--single {
    min-height: 38px;
    display: flex;
    align-items: center;
  }

  @media (max-width: 767px) {
    .dashboard-filter-card {
      margin: 1.25rem auto 1rem;
    }

    .dashboard-filter-label {
      font-size: 14px;
    }
  }

</style>

<?php


$dt = json_decode($dashboard);
$table_data = $dt->data;

$pengisian_atm                          = $table_data[0]->pengisian_atm;
$alokasi_uang_tunai                     = $table_data[1]->alokasi_uang_tunai;
$kas_keluar                             = $table_data[2]->kas_keluar;
$pengisian_crm                          = $table_data[3]->pengisian_crm;


$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
$kd_depo = $this->session->userdata('kd_depo');
$depot_id = $this->session->userdata('depot_atm');
$kd_rcc = $this->session->userdata('kd_rcc');
$show_alokasi_kas_dashboard = true;
// var_dump($depot_id);
// exit;
$dtdepot = json_decode($depot);
$table_datadepot = $dtdepot->data;

$dtbank = json_decode($bank);
$table_databank = $dtbank->data;

$dtsentrakas = json_decode($sentrakas);
$table_datasentrakas = $dtsentrakas->data;

$cabang_pooling_selected = isset($_GET['cabang_pooling']) && $_GET['cabang_pooling'] !== '' ? $_GET['cabang_pooling'] : (($posisi === 'CABANG' || $posisi === 'CABANG_POOLING') ? $kd_rcc : '');
$cabang_selected = isset($_GET['cabang']) && $_GET['cabang'] !== '' ? $_GET['cabang'] : '';
if ($cabang_selected === '' && ($posisi === 'CABANG' || $posisi === 'CABANG_POOLING')) {
	$cabang_selected = !empty($kd_depo) ? $kd_depo : $kd_rcc;
}
$filter_depot_id = isset($_GET['depot_id']) ? $_GET['depot_id'] : '';
$detail_depot_id = $filter_depot_id !== '' ? $filter_depot_id : (string)$depot_id;
$jalin_view_all_filters = ($posisi === 'JALIN');
$filter_option_counts = array('cabang_pooling' => 0, 'cabang' => 0, 'depot' => 0);
$pooling_kode_bank = '';
if ($cabang_pooling_selected !== '' && !empty($table_databank)) {
	foreach ($table_databank as $bank_item) {
		if (isset($bank_item->tipe) && strtolower($bank_item->tipe) === 'cabang_pooling'
			&& (string)$bank_item->kode_cabang === (string)$cabang_pooling_selected) {
			$pooling_kode_bank = (string)$bank_item->kode_bank;
			break;
		}
	}
}
$mapped_depot_ids = array();
if (!empty($table_datadepot)) {
	foreach ($table_datadepot as $item) {
		if (isset($item->sentra_kas) && (string)$item->sentra_kas === (string)$kd_rcc) {
			$mapped_depot_ids[] = $item->depot_id;
		}
	}
}

if ($jalin_view_all_filters && $filter_depot_id !== '') {
	$depot_still_valid = false;
	if (!empty($table_datadepot)) {
		foreach ($table_datadepot as $item) {
			$matchCabang = empty($cabang_selected) || (string)$item->sentra_kas === (string)$cabang_selected;
			$matchPooling = true;
			if ($cabang_pooling_selected !== '') {
				$matchPooling = (string)$item->sentra_kas === (string)$cabang_pooling_selected;
				if (!$matchPooling && $pooling_kode_bank !== '' && empty($cabang_selected) && !empty($table_databank)) {
					foreach ($table_databank as $bank_item) {
						if (isset($bank_item->tipe) && strtolower($bank_item->tipe) === 'cabang'
							&& (string)$bank_item->kode_bank === $pooling_kode_bank
							&& (string)$item->sentra_kas === (string)$bank_item->kode_cabang) {
							$matchPooling = true;
							break;
						}
					}
				}
			}
			if ((string)$item->depot_id === (string)$filter_depot_id && $matchCabang && $matchPooling) {
				$depot_still_valid = true;
				break;
			}
		}
	}
	if (!$depot_still_valid) {
		$filter_depot_id = '';
		$detail_depot_id = '';
	}
}
?>


			
<!-- Layout content-->
<div id="layoutDrawer_content">

<main>
    
    <!-- Main dashboard content-->
    <div class="container-xl p-1">
        <div class="card card-raised mb-5 dashboard-outer-card">
            <div class="card-header bg-transparent px-4">
                <div class="d-flex justify-content-between align-items-center">
                    <div class="me-4">
                        <h2 class="display-6 mb-0">Dashboard</h2>
                    </div>
                </div>
            </div>
            <div class="card-body p-4">

		<div class="container">
            <div class="card dashboard-filter-card mx-auto">
				<?php if ($posisi != 'PJPUR'): ?>
                <div class="card-body p-3 p-md-4">
					<form action="" method="GET" class="dashboard-filter-form row g-3">
						<input type='hidden' name='filter' value='true'>
						<input type='hidden' name='posisi' value='<?=  $posisi ?>'>
						<div class="col-12 col-md-4 dashboard-filter-field">
							<label class="dashboard-filter-label" for="cabang_pooling">CABANG POOLING</label>
							<select name="cabang_pooling" id="cabang_pooling" class="form-select w-100 select2" onchange="this.form.submit()">
								<option value="" <?= ($cabang_pooling_selected === '') ? 'selected' : ''; ?>>ALL</option>
								<?php if (!empty($table_databank)): ?>
									<?php foreach ($table_databank as $item): ?>
										<?php
										$show_cabang_pooling = $jalin_view_all_filters
											? (isset($item->tipe) && strtolower($item->tipe) == 'cabang_pooling')
											: (isset($item->tipe) && strtolower($item->tipe) == 'cabang_pooling' && $item->kode_cabang == $kd_rcc);
										if ($show_cabang_pooling):
											$filter_option_counts['cabang_pooling']++;
										?>
											<option 
												value="<?= htmlspecialchars($item->kode_cabang); ?>"
												<?= ($cabang_pooling_selected == $item->kode_cabang) ? 'selected' : ''; ?>>
												<?= htmlspecialchars($item->kode_cabang . ' - ' . $item->nama_cabang); ?>
											</option>
										<?php endif; ?>
									<?php endforeach; ?>
								<?php else: ?>
									<option value="">Tidak ada data bank</option>
								<?php endif; ?>
							</select>
						</div>
						<div class="col-12 col-md-4 dashboard-filter-field">
							<label class="dashboard-filter-label" for="cabang">CABANG</label>
							<select name="cabang" id="cabang" class="form-select w-100 select2" onchange="this.form.submit()">
								<option value="" <?= ($cabang_selected === '') ? 'selected' : ''; ?>>ALL</option>
								<?php if (!empty($table_databank)): ?>
									<?php foreach ($table_databank as $item): ?>
										<?php 
										if ($jalin_view_all_filters) {
											$show_cabang = isset($item->tipe) && strtolower($item->tipe) == 'cabang';
											if ($cabang_pooling_selected !== '' && $pooling_kode_bank !== '') {
												$show_cabang = $show_cabang && ((string)$item->kode_bank === $pooling_kode_bank);
											}
										} else {
											$show_cabang = (
												isset($item->tipe) && 
												strtolower($item->tipe) == 'cabang' &&
												(
													(string)$item->kode_cabang === (string)$kd_rcc ||
													(!empty($kd_depo) && (string)$item->kode_cabang === (string)$kd_depo)
												) &&
												(empty($cabang_pooling_selected) || (string)$item->kode_cabang === (string)$cabang_pooling_selected || (string)$item->kode_cabang === (string)$kd_rcc)
											);
										}
										if ($show_cabang):
											$filter_option_counts['cabang']++;
										?>
											<option 
												value="<?= htmlspecialchars($item->kode_cabang); ?>"
												<?= ($cabang_selected == $item->kode_cabang) ? 'selected' : ''; ?>>
												<?= htmlspecialchars($item->kode_cabang . ' - ' . $item->nama_cabang); ?>
											</option>
										<?php endif; ?>
									<?php endforeach; ?>
								<?php else: ?>
									<option value="">Tidak ada data cabang</option>
								<?php endif; ?>
							</select>
						</div>
						<div class="col-12 col-md-4 dashboard-filter-field">
							<label class="dashboard-filter-label" for="depot_id">DEPOT</label>
							<select name="depot_id" id="depot_id" class="form-select w-100 select2" onchange="this.form.submit()">
								<option value="" <?= ($filter_depot_id === '') ? 'selected' : ''; ?>>ALL</option>
								<?php 
								if (!empty($table_datadepot)):
									foreach ($table_datadepot as $item):
										$matchCabang = empty($cabang_selected) || (string)$item->sentra_kas === (string)$cabang_selected;
										if ($jalin_view_all_filters) {
											if ($cabang_pooling_selected !== '') {
												$matchPooling = (string)$item->sentra_kas === (string)$cabang_pooling_selected;
												if (!$matchPooling && $pooling_kode_bank !== '' && empty($cabang_selected) && !empty($table_databank)) {
													foreach ($table_databank as $bank_item) {
														if (isset($bank_item->tipe) && strtolower($bank_item->tipe) === 'cabang'
															&& (string)$bank_item->kode_bank === $pooling_kode_bank
															&& (string)$item->sentra_kas === (string)$bank_item->kode_cabang) {
															$matchPooling = true;
															break;
														}
													}
												}
											} else {
												$matchPooling = true;
											}
											$matchRcc = true;
										} else {
											$matchPooling = empty($cabang_pooling_selected) || (string)$item->sentra_kas === (string)$cabang_pooling_selected;
											$matchRcc = (string)$item->sentra_kas === (string)$kd_rcc;
										}
										if ($matchCabang && $matchPooling && $matchRcc):
											$filter_option_counts['depot']++;
								?>
									<option 
										value="<?= htmlspecialchars($item->depot_id); ?>"
										<?= ($filter_depot_id !== '' && $filter_depot_id == $item->depot_id) ? 'selected' : ''; ?>>
										<?= htmlspecialchars($item->depot_id . ' - ' . $item->nama_pjpur); ?>
									</option>
								<?php 
										endif;
									endforeach;
								else: ?>
									<option value="">Tidak ada data depot</option>
								<?php endif; ?>
							</select>
						</div>
					</form>
                </div>
					<?php
					// #region agent log
					file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-eb5c7c.log', json_encode(array('sessionId' => 'eb5c7c', 'timestamp' => round(microtime(true) * 1000), 'location' => 'home.php:filter_labels', 'message' => 'dashboard_filter_all_labels', 'data' => array('cabang_pooling_selected' => $cabang_pooling_selected, 'cabang_selected' => $cabang_selected, 'filter_depot_id' => $filter_depot_id, 'posisi' => $posisi), 'hypothesisId' => 'H1', 'runId' => 'filter-all-label')) . "\n", FILE_APPEND);
					file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-549cc7.log', json_encode(array('sessionId' => '549cc7', 'timestamp' => round(microtime(true) * 1000), 'location' => 'home.php:jalin_filter_options', 'message' => 'Dashboard filter option counts', 'data' => array('jalin_view_all_filters' => $jalin_view_all_filters, 'posisi' => $posisi, 'kd_rcc' => $kd_rcc, 'pooling_kode_bank' => $pooling_kode_bank, 'cabang_pooling_selected' => $cabang_pooling_selected, 'cabang_selected' => $cabang_selected, 'filter_depot_id' => $filter_depot_id, 'filter_option_counts' => $filter_option_counts), 'hypothesisId' => 'H6', 'runId' => 'post-fix')) . "\n", FILE_APPEND);
					// #endregion
					endif; ?>
                </div>
        </div>
        
                                        <!-- Colored status cards-->
        <div class="dashboard-rows">
        <?php if ($show_alokasi_kas_dashboard): ?>
        <fieldset disabled class="dashboard-disabled-group">
        <div class="dashboard-flow-row">
            
            
            
            <div class="col dashboard-label-card">
                <div class="card card-raised  border-start border-info  border-4">
                    <div class="card-body p-0">
                        <div class="card-body px-1 d-flex flex-column justify-content-center">
                            <div class="me-2">
                            <div class="text-center text-black"><a style='font-size:15px;color:black' >Alokasi Uang Tunai</a></div>
                                
                            </div>
                            
                        </div>
                        <div class="card-text">
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php $posisi ?>'>
							
                            <button class="btn btn-outline-dark btn-sm p-0" title='Detail' disabled>
                            <div class="card-body p-0" style="background-color: #000000">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->order_layanan);
                                            echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h" style:"background-color: #000000">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php $depot_id ?>'>
                            <input name='posisi' type='hidden' value='<?php $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Detail' disabled >
                            <div class="card-body p-0" style="background-color: #000000">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->order_layanan);
                                            echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='TERIMA_ORDER'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
							<input name='initial' id='initial' type='hidden' value='TOD : Terima Order'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->terima_order);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='MANIFEST'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->manifest);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>MNF</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT BASE'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->check_out_base);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->check_in_bank);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CBK</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <!-- <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($alokasi_uang_tunai->in_transit);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div> -->
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->in_transit);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>INT</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CLOSED'>
                            <input name='type_order' type='hidden' value='ALOKASI_UANG_TUNAI'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($alokasi_uang_tunai->check_in_base);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
        </div>
        </fieldset>
        <?php endif; ?>
            



                                        <!-- Colored status cards-->
            <div class="dashboard-flow-row">
            <div class="col dashboard-label-card">
                <div class="card card-raised  border-start border-warning  border-4">
                    <div class="card-body p-1">
                        <div class="card-body px-2 d-flex flex-column justify-content-center">
                            <div class="me-2">
                            <div class="text-center text-black"><a style='font-size:15px;color:black' >Pengisian ATM</a></div>
                                
                            </div>
                            
                        </div>
                        <div class="card-text">
                            
                        </div>
                    </div>
                </div>
            </div>
        
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail' >
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->order_pengisian_atm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>OPA</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='APPROVED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->persetujuan_bank);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>PBK</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='APPROVED2'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->terima_order);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='RECEIVED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->manifest);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>MNF</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card dashboard-tile-disabled">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT BASE'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Tidak tersedia' disabled>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->check_out_base);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card dashboard-tile-disabled">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Tidak tersedia' disabled>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->check_in_atm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIA</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <!-- <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT ATM'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Tidak tersedia' disabled>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->check_out_atm);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COA</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div> -->
            <div class="col dashboard-stat-card dashboard-tile-disabled">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Tidak tersedia' disabled>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->in_transit);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>INT</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card dashboard-tile-disabled">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CLOSED'>
                            <input name='type_order' type='hidden' value='PENGISIAN_ATM'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Tidak tersedia' disabled>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($pengisian_atm->check_in_base);
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            </div>

            <!-- <div class="row row-cols-md-7 g-3 d-flex justify-content-center align-items-center"> -->

			<!-- CRM -->
			
                       

            <?php if ($show_alokasi_kas_dashboard): ?>
            <fieldset disabled class="dashboard-disabled-group">
            <div class="dashboard-flow-row">
            <!-- CRM -->
            
            
            <div class="col dashboard-label-card">
                <div class="card card-raised  border-start border-info  border-4">
                    <div class="card-body p-0">
                        <div class="card-body px-1 d-flex flex-column justify-content-center">
                            <div class="me-2">
                            <div class="text-center text-black"><a style='font-size:15px;color:black' >Kas Keluar</a></div>
                                
                            </div>
                            
                        </div>
                        <div class="card-text">
                            
                        </div>
                    </div>
                </div>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Detail' disabled>
                            <div class="card-body p-0" style="background-color: #000000">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->order_layanan);
                                            echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h" style:"background-color: #000000">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='ORDERED'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-dark btn-sm p-0" title='Detail' disabled >
                            <div class="card-body p-0" style="background-color: #000000">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            // echo ($pengisian_atm->order_layanan);
                                            echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='TERIMA_ORDER'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->terima_order);
                                            // echo "0";
                                            ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>TOD</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='MANIFEST'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->manifest);
                                            // echo "0";?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>MNF</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK OUT BASE'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->check_out_base)
                                            // echo "0";;
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CHECK IN'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->check_in_bank);
                                            // echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CBK</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <!-- <div class="col-md-auto align-self-center">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->in_transit);
                                            // echo "0";
                                            ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>COB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div> -->
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='IN TRANSIT'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->in_transit);   
                                            // echo "0";
                                            ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>INT</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            <div class="col dashboard-stat-card">
                <table>
                    <div class="card card-raised border-4 card-size h">
                        <form action='Home/detail' method='POST' onsubmit='' style='display: inline;'>
                            <input name='status_order' type='hidden' value='CLOSED'>
                            <input name='type_order' type='hidden' value='kas_keluar'>
							<input name='depot_id' type='hidden' value='<?php echo htmlspecialchars($detail_depot_id); ?>'>
                            <input name='kd_rcc' type='hidden' value='<?php echo htmlspecialchars($kd_rcc); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo htmlspecialchars($posisi); ?>'>
                            <input name='cabang' type='hidden' value='<?php echo htmlspecialchars($cabang_selected); ?>'>
                            <input name='cabang_pooling' type='hidden' value='<?php echo htmlspecialchars($cabang_pooling_selected); ?>'>
                            <input name='posisi' type='hidden' value='<?php echo $posisi ?>'>
                            <button class="btn btn-outline-light btn-sm p-0" title='Detail'>
                            <div class="card-body p-0">
                                <div class="text-center flex-column">
                                    <div class="text-center">
                                        <a style='font-size:20px;color:black'>
                                        <?php
                                            echo ($kas_keluar->check_in_base);
                                            // echo "0";
                                        ?>
                                        </a>
                                        <div class="card-text">
                                            <a style='font-size:11px;color:black'>CIB</a>
                                        </div>
                                    </div>
                                </div>
                                <div class="card-text">
                                </div>
                            </div>
                            </button>
                        </form>
                    </div>
                </table>
            </div>
            </div>
            </fieldset>
            <?php endif; ?>
            </div>
            


      <!-- Colored status cards
      <div class="row gx-5">
	  
	   <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Vault </a></div>
                                                <div class="display-5 text-black">IDR <?php 
												
												$v = isset($table_data[0]->RETAIL_VAULT) ? $table_data[0]->RETAIL_VAULT : 0;
												echo number_format($v);
												
												?></div>
                                                
                                            </div>
                                           
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
		
		
	  <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Vault </a></div>
                                                <div class="display-5 text-black">IDR <?php

												$v = isset($table_data[0]->BRANCH_VAULT) ? $table_data[0]->BRANCH_VAULT : 0;
												echo number_format($v);
												
												//echo number_format($table_data[0]->BRANCH_VAULT)

												?></div>
                                                
                                            </div>
                                           
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
		  <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Vault </a> </div>
                                                <div class="display-5 text-black">IDR <?php

												echo number_format($table_data[0]->RETAIL_VAULT + $table_data[0]->BRANCH_VAULT )


												?></div>
                                                
                                            </div>
                                           
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
                         
                        
                          

                        </div>
                
      <!-- Colored status cards
      <div class="row gx-5">
                          
          
                            <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Selisih</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_SELISIH) ?> </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
							
							  <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Selisih</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->BRANCH_SELISIH) ?> </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							
							
							  <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Selisih</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_SELISIH+ $table_data[0]->BRANCH_SELISIH ) ?> </div>
                                                
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>

                        </div> -->
                        

      <!-- Colored status cards-->
      <!-- <div class="row gx-5">
                            <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Kas Keluar</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_KAS_KELUAR) ?> </div>
                                               
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
						  
						  
						    <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Kas Keluar</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->BRANCH_KAS_KELUAR) ?> </div>
                                               
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
						  
						  
						    <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black'  >Kas Keluar</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->BRANCH_KAS_KELUAR+$table_data[0]->RETAIL_KAS_KELUAR) ?> </div>
                                               
                                            </div>
                                            
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                          
                        
                          

                        </div> -->
                            
                         <!-- Colored status cards-->
                        <!-- <div class="row gx-5">
                            
							
							
							<div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised  border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black' >Kas Masuk</a></div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_KAS_MASUK) ?></div>
                                             
                                            </div>
                                          
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
                           
						   <div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised  border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black' >Kas Masuk</a> </div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->BRANCH_KAS_MASUK) ?></div>
                                             
                                            </div>
                                          
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
							<div class="col-xxl-4 col-md-6 mb-5">
                                <div class="card card-raised  border-start border-info  border-4">
                                    <div class="card-body px-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <div class="me-2">
                                            <div class="card-text"><a style='font-size:20px;color:black' >Kas Masuk</a> </div>
                                                <div class="display-5 text-black">IDR <?php echo number_format($table_data[0]->RETAIL_KAS_MASUK+$table_data[0]->BRANCH_KAS_MASUK) ?></div>
                                             
                                            </div>
                                          
                                        </div>
                                        <div class="card-text">
                                           
                                        </div>
                                    </div>
                                </div>
                            </div>
							
                           
                            
                   
                   
                          

                        </div> -->
                        <div class="container">
                            <div class="card d-flex m-4 mt-5 mx-auto" style="width: 65%;">
                <div class="card-body p-2">
                    <div class="row">
                        <div class="col">
                            <a style='font-size:12px;color:black'>OPA = Order Pengisian ATM</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>OPC = Order Pengisian CRM</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>PBK = Persetujuan Bank</a>
                        </div>
						 <div class="col">
                            <a style='font-size:12px;color:black'>TOD = Terima Order</a>
                        </div>

                        <div class="w-100"></div>

                        <div class="col">
                            <a style='font-size:12px;color:black'>MNF = Manifest</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>COB = Check Out Base</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>CIA = Check In ATM</a>
                        </div>
						<div class="col">
                            <!-- <a style='font-size:12px;color:black'>COA = Check Out ATM</a> -->
                            <a style='font-size:12px;color:black'>CBK = Check In Bank</a>
                        </div>

                        <div class="w-100"></div>

                        <div class="col">
                            <a style='font-size:12px;color:black'>INT = In Transit</a>
                        </div>
                        <div class="col">
                            <a style='font-size:12px;color:black'>CIB = Check In Base</a>
                        </div>
                        <div class="col">
                        </div>
						<div class="col">
                            <a style='font-size:12px;color:black'></a>
                        </div>

                        <div class="w-100"></div>
                        
                        
                        

                        </div>
                    </div>
                </div>
                            
            </div>
        </div>
    </div>
						<script src="<?= base_url('assets/'); ?>js/select2.js"></script>	
						<script>
							$("#cabang_pooling").select2({});
							$("#cabang").select2({});
							$("#depot_id").select2({});
						</script>
						<script>
						// #region agent log
						(function () {
							function logSpacing(runId) {
								var rows = document.querySelectorAll('.dashboard-flow-row');
								if (!rows.length) return;
								var container = document.querySelector('.dashboard-rows');
								var containerRect = container ? container.getBoundingClientRect() : null;
								var measurements = [];
								rows.forEach(function (row, ri) {
									var rowRect = row.getBoundingClientRect();
									var containerCenter = containerRect ? containerRect.left + (containerRect.width / 2) : null;
									var rowCenter = rowRect.left + (rowRect.width / 2);
									var centerDelta = containerCenter !== null ? Math.round(rowCenter - containerCenter) : null;
									var children = Array.from(row.children).filter(function (el) {
										return el.classList.contains('dashboard-label-card') || el.classList.contains('dashboard-stat-card');
									});
									var gaps = [];
									for (var i = 1; i < children.length; i++) {
										var prev = children[i - 1].getBoundingClientRect();
										var curr = children[i].getBoundingClientRect();
										gaps.push(Math.round(curr.left - prev.right));
									}
									var label = row.querySelector('.dashboard-label-card');
									var stat = row.querySelector('.dashboard-stat-card .card-body');
									var firstStatCol = row.querySelector('.dashboard-stat-card');
									var statCard = row.querySelector('.dashboard-stat-card .card-size');
									var statBtn = row.querySelector('.dashboard-stat-card .btn');
									measurements.push({
										rowIndex: ri,
										childCount: children.length,
										gaps: gaps,
										labelLeft: label ? Math.round(label.getBoundingClientRect().left) : null,
										firstStatLeft: firstStatCol ? Math.round(firstStatCol.getBoundingClientRect().left) : null,
										labelWidth: label ? Math.round(label.getBoundingClientRect().width) : null,
										statWidth: stat ? Math.round(stat.getBoundingClientRect().width) : null,
										statHeight: stat ? Math.round(stat.getBoundingClientRect().height) : null,
										cardBoxHeight: statCard ? Math.round(statCard.getBoundingClientRect().height) : null,
										btnBoxHeight: statBtn ? Math.round(statBtn.getBoundingClientRect().height) : null,
										borderShadowMatch: statCard && statBtn ? Math.round(statCard.getBoundingClientRect().height) === Math.round(statBtn.getBoundingClientRect().height) : null,
										justifyContent: getComputedStyle(row).justifyContent,
										rowWidth: Math.round(rowRect.width),
										containerWidth: containerRect ? Math.round(containerRect.width) : null,
										centerDelta: centerDelta,
										isCentered: centerDelta !== null ? Math.abs(centerDelta) <= 4 : null
									});
								});
								fetch('http://localhost:7452/ingest/5ba6d331-c500-4810-849d-75f0c0d0c9f6', {
									method: 'POST',
									headers: { 'Content-Type': 'application/json', 'X-Debug-Session-Id': 'e38fe2' },
									body: JSON.stringify({
										sessionId: 'e38fe2',
										runId: runId,
										hypothesisId: 'E',
										location: 'home.php:spacing-instrumentation',
										message: 'dashboard_row_centering',
										data: {
											rowCount: rows.length,
											viewportWidth: window.innerWidth,
											statSize: getComputedStyle(document.querySelector('.dashboard-rows') || document.body).getPropertyValue('--dash-stat-size').trim(),
											measurements: measurements
										},
										timestamp: Date.now()
									})
								}).catch(function () {});
							}
							function logFilterResponsive(runId) {
								var card = document.querySelector('.dashboard-filter-card');
								var fields = document.querySelectorAll('.dashboard-filter-field');
								if (!card || !fields.length) return;
								var cardRect = card.getBoundingClientRect();
								var fieldData = [];
								fields.forEach(function (field, idx) {
									var fieldRect = field.getBoundingClientRect();
									var selectEl = field.querySelector('.select2-container') || field.querySelector('select');
									var selectRect = selectEl ? selectEl.getBoundingClientRect() : null;
									fieldData.push({
										index: idx,
										fieldWidth: Math.round(fieldRect.width),
										selectWidth: selectRect ? Math.round(selectRect.width) : null,
										fillsField: selectRect ? Math.round(selectRect.width) >= Math.round(fieldRect.width * 0.9) : null
									});
								});
								var stackedLayout = fieldData.length > 1 && fieldData.every(function (f) {
									return f.fieldWidth >= Math.round(cardRect.width * 0.85);
								});
								fetch('http://localhost:7452/ingest/5ba6d331-c500-4810-849d-75f0c0d0c9f6', {
									method: 'POST',
									headers: { 'Content-Type': 'application/json', 'X-Debug-Session-Id': 'e38fe2' },
									body: JSON.stringify({
										sessionId: 'e38fe2',
										runId: runId,
										hypothesisId: 'F',
										location: 'home.php:filter-instrumentation',
										message: 'dashboard_filter_responsive',
										data: {
											viewportWidth: window.innerWidth,
											cardWidth: Math.round(cardRect.width),
											fieldCount: fieldData.length,
											stackedLayout: stackedLayout,
											allSelectsFillField: fieldData.every(function (f) { return f.fillsField; }),
											fields: fieldData
										},
										timestamp: Date.now()
									})
								}).catch(function () {});
							}

							function initDashboardDebug() {
								logSpacing('center-v1');
								logFilterResponsive('filter-responsive-v1');
								bindHoverProbe();
							}

							var filterResizeTimer;
							window.addEventListener('resize', function () {
								clearTimeout(filterResizeTimer);
								filterResizeTimer = setTimeout(function () {
									logFilterResponsive('filter-resize');
								}, 200);
							});

							if (document.readyState === 'loading') {
								document.addEventListener('DOMContentLoaded', initDashboardDebug);
							} else {
								initDashboardDebug();
							}

							function bindHoverProbe() {
								var activeCard = document.querySelector('.dashboard-rows > .dashboard-flow-row .dashboard-stat-card:not(.dashboard-tile-disabled)');
								if (activeCard) {
									var cardSize = activeCard.querySelector('.card-size');
									if (cardSize) {
										activeCard.addEventListener('mouseenter', function () {
											var bg = getComputedStyle(cardSize).backgroundColor;
											fetch('http://localhost:7452/ingest/5ba6d331-c500-4810-849d-75f0c0d0c9f6', {
												method: 'POST',
												headers: { 'Content-Type': 'application/json', 'X-Debug-Session-Id': 'e38fe2' },
												body: JSON.stringify({
													sessionId: 'e38fe2',
													runId: 'hover-check',
													hypothesisId: 'B',
													location: 'home.php:hover-instrumentation',
													message: 'active_stat_card_hover',
													data: { viewportWidth: window.innerWidth, backgroundColor: bg, isGreen: bg === 'rgb(76, 175, 80)' },
													timestamp: Date.now()
												})
											}).catch(function () {});
										});
									}
								}
								document.querySelectorAll('.dashboard-tile-disabled').forEach(function (card, idx) {
									if (idx > 0) return;
									var cardSize = card.querySelector('.card-size');
									if (!cardSize) return;
									card.addEventListener('mouseenter', function () {
										var bg = getComputedStyle(cardSize).backgroundColor;
										fetch('http://localhost:7452/ingest/5ba6d331-c500-4810-849d-75f0c0d0c9f6', {
											method: 'POST',
											headers: { 'Content-Type': 'application/json', 'X-Debug-Session-Id': 'e38fe2' },
											body: JSON.stringify({
												sessionId: 'e38fe2',
												runId: 'hover-check',
												hypothesisId: 'D',
												location: 'home.php:hover-instrumentation',
												message: 'disabled_tile_hover',
												data: { viewportWidth: window.innerWidth, backgroundColor: bg, staysGray: bg === 'rgb(217, 217, 217)' },
												timestamp: Date.now()
											})
										}).catch(function () {});
									});
								});
							}
						})();
						// #endregion
						</script>	
                </main>		
