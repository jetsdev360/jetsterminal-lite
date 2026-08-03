<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link href="<?= base_url(''); ?>/assets/css/validate.css" rel="stylesheet" />

<style>
	table.search {
		border-spacing: 3px;
	}

	table.search td.bg {
		font-family: tahoma;
		font-size: 12px;
		padding: 0.3em;
		background-color: #e8ecef;
		color: #2f4052;
		border: 4px solid white;
	}

	td {
		font-family: tahoma;
		font-size: 12px;
	}
	td div {
		font-family: tahoma;
		font-size: 12px;
		text-align: right;
	}

	th {
		font-family: tahoma;
		font-size: 12px;
		font-weight: bold;
		text-align: center !important;
	}

	.admin-filter-panel {
		max-width: 640px;
		width: 100%;
		padding: 14px 16px;
		background-color: #ffffff;
		border: 1px solid #e2e6ea;
		border-radius: 6px;
		margin-bottom: 16px;
	}

	.admin-filter-grid {
		display: flex;
		flex-direction: column;
		gap: 10px;
		width: 100%;
	}

	.admin-filter-field {
		display: grid;
		grid-template-columns: 120px 10px minmax(0, 1fr);
		align-items: center;
		column-gap: 4px;
		width: 100%;
	}

	.admin-filter-field.admin-filter-range {
		grid-template-columns: 120px 10px minmax(0, 1fr) 24px minmax(0, 1fr);
	}

	.admin-filter-label {
		font-family: tahoma;
		font-size: 12px;
		padding: 0.3em 0.5em;
		background-color: #e8ecef;
		color: #2f4052;
		border: 4px solid white;
		white-space: nowrap;
		font-weight: bold;
		margin: 0;
	}

	.admin-filter-colon,
	.admin-filter-sep {
		font-family: tahoma;
		font-size: 12px;
		font-weight: bold;
		text-align: center;
	}

	.admin-filter-control input[type="text"],
	.admin-filter-control input[type="date"],
	.admin-filter-control select,
	.admin-filter-action input[type="submit"] {
		font-family: tahoma;
		font-size: 12px;
		width: 100%;
		box-sizing: border-box;
		min-height: 30px;
	}

	.admin-filter-action input[type="submit"] {
		padding: 0.35em 1.5em;
		cursor: pointer;
	}

	.admin-filter-actions {
		display: flex;
		gap: 8px;
		flex-wrap: wrap;
		padding-top: 4px;
	}

	.admin-filter-reset {
		display: inline-flex;
		align-items: center;
		justify-content: center;
		width: 30px;
		min-width: 30px;
		height: 30px;
		padding: 0;
		text-decoration: none;
		background-color: #e9ecef;
		color: #2f4052;
		border: 1px solid #ced4da;
		border-radius: 4px;
		box-sizing: border-box;
	}

	.admin-filter-reset:hover {
		background-color: #dde2e6;
		color: #1f2d3d;
	}
</style>
<?php

$dt = json_decode($list);
$table_data = (isset($dt->data) && $dt->data !== null) ? $dt->data : array();

$dt2 = json_decode($mesin);
$table_data2 = (isset($dt2->data) && $dt2->data !== null) ? $dt2->data : array();

$filter_mesin_id = isset($filter_mesin_id) ? $filter_mesin_id : '';
$filter_ref_order = isset($filter_ref_order) ? $filter_ref_order : '';
$filter_order_date_from = isset($filter_order_date_from) ? $filter_order_date_from : '';
$filter_order_date_to = isset($filter_order_date_to) ? $filter_order_date_to : '';
$filter_due_date_from = isset($filter_due_date_from) ? $filter_due_date_from : date('Y-m-d');
$filter_due_date_to = isset($filter_due_date_to) ? $filter_due_date_to : date('Y-m-d');
$filter_status_order = isset($filter_status_order) ? $filter_status_order : 'all';
$status_options = isset($status_options) ? $status_options : array('Confirmed', 'Approved', 'Received');

?>
<?php

$dta = [];
$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
$kd_depo = $this->session->userdata('kd_depo');
$show_residual_daily = false;
$show_residual_list = false;

// #region agent log
$__aoStatusCounts = array();
if (is_array($table_data)) {
	foreach ($table_data as $__aoRow) {
		$__s = strtoupper(trim(isset($__aoRow->status_order) ? $__aoRow->status_order : ''));
		if (!isset($__aoStatusCounts[$__s])) {
			$__aoStatusCounts[$__s] = 0;
		}
		$__aoStatusCounts[$__s]++;
	}
}
file_put_contents('/home/ubuntu/jetsterminal/mdr/.cursor/debug-d10515.log', json_encode(array(
	'sessionId' => 'd10515',
	'runId' => 'admin-online-list',
	'hypothesisId' => 'H3',
	'location' => 'orderpengisianatm_adminonline.php:render',
	'message' => 'admin_online_view_rows',
	'data' => array(
		'totalRows' => is_array($table_data) ? count($table_data) : 0,
		'statusCounts' => $__aoStatusCounts,
	),
	'timestamp' => round(microtime(true) * 1000),
)) . "\n", FILE_APPEND);
// #endregion
?>

<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<?php if ($show_residual_daily): ?>
			<!-- Residual Daily Section -->
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Residual Daily</h2>
							<p class="text-muted mb-0">Kumpulan transaksi residual per hari (1 file CSV per tanggal)</p>
						</div>
						<div class="d-flex gap-2 align-items-center">
							<input type="date" id="residualDailyDate" class="form-control form-control-sm" style="width: 180px;">
							<button class="btn btn-primary btn-sm" type="button" onclick="pushResidualDailySelectedDate();">
								<i class="fa fa-upload"></i> Push Daily
							</button>
						</div>
					</div>
				</div>
				<div class="card-body p-4">
					<div id="residual-daily-loading" class="text-center" style="display: none;">
						<div class="spinner-border text-primary" role="status">
							<span class="sr-only">Loading...</span>
						</div>
						<p class="mt-2">Loading residual daily data...</p>
					</div>
					<div id="residual-daily-error" class="alert alert-danger" style="display: none;"></div>

					<table id="residualDailyTable" class="table table-striped table-bordered">
						<thead>
							<tr>
								<th>No</th>
								<th>Tanggal</th>
								<th>Total Referensi</th>
								<th>Total Nominal</th>
								<th>Aksi</th>
							</tr>
						</thead>
						<tbody id="residualDailyTableBody">
						</tbody>
					</table>
				</div>
			</div>
			<?php endif; ?>

			<!-- SFTP Monitoring Section -->
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">SFTP Monitoring - AdminOnline</h2>
						</div>
						<div class="d-flex gap-2">
							<button class='btn btn-block btn-primary btn-sm' title='Refresh' onclick="refreshCurrentTab();" type="button">
								<i class='fa fa-refresh'></i> Refresh
							</button>
						</div>
					</div>
				</div>
				<div class="card-body p-4">
					<!-- Tabs for Repush and Residual -->
					<ul class="nav nav-tabs mb-3" id="sftpTabs" role="tablist">
						<li class="nav-item" role="presentation">
							<button class="nav-link active" id="repush-tab" data-bs-toggle="tab" data-bs-target="#repush-pane" type="button" role="tab" aria-controls="repush-pane" aria-selected="true">
								Repush (fileOrder)
							</button>
						</li>
						<li class="nav-item" role="presentation">
							<button class="nav-link" id="residual-tab" data-bs-toggle="tab" data-bs-target="#residual-pane" type="button" role="tab" aria-controls="residual-pane" aria-selected="false">
								Residual (fileResidual)
							</button>
						</li>
					</ul>
					
					<div class="tab-content" id="sftpTabContent">
						<!-- Repush Tab -->
						<div class="tab-pane fade show active" id="repush-pane" role="tabpanel" aria-labelledby="repush-tab">
							<p class="text-muted mb-3">Path: /cms/ncr-app/ecp/order</p>
							<div id="sftp-loading-repush" class="text-center" style="display: none;">
								<div class="spinner-border text-primary" role="status">
									<span class="sr-only">Loading...</span>
								</div>
								<p class="mt-2">Loading SFTP files...</p>
							</div>
							<div id="sftp-error-repush" class="alert alert-danger" style="display: none;"></div>
							<table id="sftpTable-repush" class="table table-striped table-bordered" style="display: none;">
								<thead>
									<tr>
										<th>No</th>
										<th>Filename</th>
										<th>Size</th>
										<th>Modified</th>
										<th>Type</th>
									</tr>
								</thead>
								<tbody id="sftpTableBody-repush">
								</tbody>
							</table>
						</div>
						
						<!-- Residual Tab -->
						<div class="tab-pane fade" id="residual-pane" role="tabpanel" aria-labelledby="residual-tab">
							<p class="text-muted mb-3">Path: /Ren/Jalin/CMS/RESIDUAL/Inbound/</p>
							<div id="sftp-loading-residual" class="text-center" style="display: none;">
								<div class="spinner-border text-primary" role="status">
									<span class="sr-only">Loading...</span>
								</div>
								<p class="mt-2">Loading SFTP files...</p>
							</div>
							<div id="sftp-error-residual" class="alert alert-danger" style="display: none;"></div>
							<table id="sftpTable-residual" class="table table-striped table-bordered" style="display: none;">
								<thead>
									<tr>
										<th>No</th>
										<th>Filename</th>
										<th>Size</th>
										<th>Modified</th>
										<th>Type</th>
									</tr>
								</thead>
								<tbody id="sftpTableBody-residual">
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>

			<!-- Order List Section -->
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Order Pengisian ATM - Admin Online</h2>
						</div>
						<div class="d-flex gap-2 align-items-center">
							<?php if ($show_residual_list): ?>
							<button class='btn btn-success btn-sm' id='btnPushAllResidual' title='Push All Selected Residual' onclick='pushAllResidualSelected()' type="button" disabled>
								<i class='fa fa-upload'></i> Push ALL Residual
							</button>
							<?php endif; ?>
							<button class='btn btn-success btn-sm' id='btnRepushAll' title='Repush All Selected' onclick='repushAllSelected()' type="button" disabled>
								<i class='fa fa-upload'></i> Repush ALL
							</button>
						</div>
					</div>
				</div>
				<div class="card-body p-4">

					<form action="" method="GET" id="adminOnlineFilterForm">
						<input type="hidden" name="search" value="1">
						<div class="admin-filter-panel">
							<div class="admin-filter-grid">
								<div class="admin-filter-field">
									<label class="admin-filter-label" for="mesin_id">TID</label>
									<span class="admin-filter-colon">:</span>
									<div class="admin-filter-control">
										<input type="text" name="mesin_id" id="mesin_id" value="<?= htmlspecialchars($filter_mesin_id); ?>" placeholder="Cashpoint ID">
									</div>
								</div>
								<div class="admin-filter-field admin-filter-range">
									<label class="admin-filter-label" for="order_date_from">Order Date</label>
									<span class="admin-filter-colon">:</span>
									<div class="admin-filter-control">
										<input type="date" name="order_date_from" id="order_date_from" value="<?= htmlspecialchars($filter_order_date_from); ?>">
									</div>
									<span class="admin-filter-sep">-</span>
									<div class="admin-filter-control">
										<input type="date" name="order_date_to" id="order_date_to" value="<?= htmlspecialchars($filter_order_date_to); ?>">
									</div>
								</div>
								<div class="admin-filter-field admin-filter-range">
									<label class="admin-filter-label" for="due_date_from">Due Date</label>
									<span class="admin-filter-colon">:</span>
									<div class="admin-filter-control">
										<input type="date" name="due_date_from" id="due_date_from" value="<?= htmlspecialchars($filter_due_date_from); ?>">
									</div>
									<span class="admin-filter-sep">-</span>
									<div class="admin-filter-control">
										<input type="date" name="due_date_to" id="due_date_to" value="<?= htmlspecialchars($filter_due_date_to); ?>">
									</div>
								</div>
								<div class="admin-filter-field">
									<label class="admin-filter-label" for="status_order">Status</label>
									<span class="admin-filter-colon">:</span>
									<div class="admin-filter-control">
										<select name="status_order" id="status_order">
											<option value="all" <?= ($filter_status_order === '' || $filter_status_order === 'all') ? 'selected' : ''; ?>>ALL</option>
											<?php foreach ($status_options as $status_opt): ?>
												<option value="<?= htmlspecialchars($status_opt); ?>" <?= ($filter_status_order === $status_opt) ? 'selected' : ''; ?>>
													<?= htmlspecialchars($status_opt); ?>
												</option>
											<?php endforeach; ?>
										</select>
									</div>
								</div>
								<div class="admin-filter-field">
									<label class="admin-filter-label" for="ref_order">Ref Order</label>
									<span class="admin-filter-colon">:</span>
									<div class="admin-filter-control">
										<input type="text" name="ref_order" id="ref_order" value="<?= htmlspecialchars($filter_ref_order); ?>" placeholder="Referensi order">
									</div>
								</div>
								<div class="admin-filter-field admin-filter-action">
									<div class="admin-filter-actions">
										<input type="submit" value="Search">
										<a href="<?= base_url('Orderpengisianatmadm'); ?>" class="admin-filter-reset" title="Reset filter" aria-label="Reset filter">
											<i class="fa fa-undo"></i>
										</a>
									</div>
								</div>
							</div>
						</div>
					</form>

					<p class="mb-3" style="font-family:tahoma;font-size:12px;">
						Menampilkan <strong><?= (int)(isset($list_row_count) ? $list_row_count : count($table_data)); ?></strong> data order
					</p>

					<table id="datatablesSimple">
						<thead>
							<tr>
								<th style="width: 50px;">
									<input type="checkbox" id="selectAllCheckbox" title="Select All" style="cursor: pointer;">
								</th>
								<th>TID</th>
								<th>ORDER DATE</th>
								<th>DUE DATE</th>
								<th>REF ORDER</th>
								<th>DENOMINASI</th>
								<th>NOMINAL ORDER</th>  
								<th>NOMINAL DISETUJUI</th>
								<th>SISA KAS</th>
								<th>STATUS ORDER</th>
								<th>RE-PUSH</th>
								<?php if ($show_residual_list): ?><th>RESIDUAL</th><?php endif; ?>
								<th>ACTION</th>
							</tr>
						</thead>
						<tbody>
							<?php
							foreach ($table_data as $d) {
									$rowId = 'row_' . md5($d->ref_order . $d->mesin_id);
									$residualCell = '';
									if ($show_residual_list) {
										$residualCell = "<td>
										<center>
											<button class='btn btn-block btn-primary btn-sm residual-push-btn' 
												title='Push Residual to SFTP' 
												data-ref-order='".htmlspecialchars($d->ref_order, ENT_QUOTES)."' 
												data-mesin-id='".htmlspecialchars($d->mesin_id, ENT_QUOTES)."' 
												data-due-date='".htmlspecialchars($d->due_date, ENT_QUOTES)."'
												onclick='pushResidualToSftp(\"".addslashes($d->ref_order)."\", \"".addslashes($d->mesin_id)."\", \"".addslashes($d->due_date)."\", this)'
												disabled>
												<i class='fa fa-upload'></i> PUSH
											</button>
										</center>
									</td>";
									}
									echo "<tr id='$rowId' data-ref-order='".htmlspecialchars($d->ref_order, ENT_QUOTES)."' data-mesin-id='".htmlspecialchars($d->mesin_id, ENT_QUOTES)."' data-due-date='".htmlspecialchars($d->due_date, ENT_QUOTES)."'>        
									<td>
										<center>
											<input type='checkbox' class='row-checkbox' onchange='updateRepushAllButton()' 
												data-ref-order='".htmlspecialchars($d->ref_order, ENT_QUOTES)."' 
												data-mesin-id='".htmlspecialchars($d->mesin_id, ENT_QUOTES)."' 
												data-due-date='".htmlspecialchars($d->due_date, ENT_QUOTES)."'
												style='cursor: pointer;'>
										</center>
									</td>
									<td>$d->mesin_id</td>
									<td>$d->order_date</td>            
									<td>$d->due_date</td>
									<td>$d->ref_order</td>
									<td style='text-align: right;'><div>".number_format($d->denom,0,',','.')."</div></td>
									<td style='text-align: right;'><div>".number_format($d->nominal_order,0,',','.')."</div></td>
									<td style='text-align: right;'><div>".number_format($d->nominal_setuju,0,',','.')."</div></td>
									<td style='text-align: right;'><div>".number_format(isset($d->sisa_kas) ? $d->sisa_kas : 0,0,',','.')."</div></td>
									<td>$d->status_order</td>
									<td>
										<center>
											<button class='btn btn-block btn-warning btn-sm' title='Re-push to SFTP' 
												onclick='repushToSftp(\"".addslashes($d->ref_order)."\", \"".addslashes($d->mesin_id)."\", \"".addslashes($d->due_date)."\", this)'>
												<i class='fa fa-upload'></i> Re-push
											</button>
										</center>
									</td>
									$residualCell
									<td>
										<center>
											<table>
												<tr>
													<td> 
														<form action='".base_url("Orderpengisianatm/view")."' method='GET' onsubmit='' style='display: inline;'>
															<input name='ref_order' type='hidden' value='$d->ref_order'>
															<button class='btn btn-block btn-info btn-sm' title='Detail' type='submit'><i class='fa fa-eye'></i></button>
														</form>
													</td>
												</tr>
											</table>
										</center>
									</td>
									</tr>";
							}
							?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</main>
</div>

<script type="text/javascript">
	function confirmDelete(e, form) {
		e.preventDefault();
		if (typeof Swal !== 'undefined') {
			Swal.fire({
				title: "Apakah Anda Yakin Ingin Menghapus Ini?",
				showCancelButton: true,
				confirmButtonText: "Yes",
				cancelButtonText: "No",
				icon: "question"
			}).then((result) => {
				if (result.isConfirmed) {
					form.submit();
				}
			});
		} else {
			if (confirm("Apakah Anda Yakin Ingin Menghapus Ini?")) {
				form.submit();
			}
		}
		return false;
	}

	// Residual Daily Functions
	function loadResidualDaily() {
		$('#residual-daily-loading').show();
		$('#residual-daily-error').hide().text('');

		var apiUrl = '<?= base_url("Orderpengisianatmadm/getResidualDaily") ?>';

		$.ajax({
			url: apiUrl,
			type: 'GET',
			dataType: 'json',
			timeout: 30000,
			success: function(response) {
				$('#residual-daily-loading').hide();

				if (response.status === 'success') {
					displayResidualDaily(response.data || []);
				} else {
					showResidualDailyError(response.message || 'Failed to load residual daily data');
				}
			},
			error: function(xhr, status, error) {
				$('#residual-daily-loading').hide();
				var errorMsg = 'Error loading residual daily data: ';
				if (xhr.responseJSON && xhr.responseJSON.message) {
					errorMsg += xhr.responseJSON.message;
				} else if (xhr.status === 0) {
					errorMsg += 'Connection timeout. Please try again.';
				} else {
					errorMsg += error || status;
				}
				showResidualDailyError(errorMsg);
			}
		});
	}

	function displayResidualDaily(rows) {
		var tbody = document.getElementById('residualDailyTableBody');
		tbody.innerHTML = '';

		if (!rows || rows.length === 0) {
			tbody.innerHTML = '<tr><td colspan="5" class="text-center">No residual data found</td></tr>';
			return;
		}

		rows.forEach(function(row, index) {
			var tr = document.createElement('tr');

			var totalNominal = row.total_nominal || 0;
			var formattedNominal = formatNumberId(totalNominal);

			tr.innerHTML =
				'<td>' + (index + 1) + '</td>' +
				'<td>' + row.tanggal + '</td>' +
				'<td class="text-right">' + (row.total_ref || 0) + '</td>' +
				'<td class="text-right">' + formattedNominal + '</td>' +
				'<td>' +
					'<button class="btn btn-sm btn-primary" type="button" onclick="pushResidualDaily(\'' + row.tanggal + '\')">' +
						'<i class="fa fa-upload"></i> Push Daily' +
					'</button>' +
				'</td>';

			tbody.appendChild(tr);
		});
	}

	function showResidualDailyError(message) {
		var errorDiv = $('#residual-daily-error');
		errorDiv.text(message).show();
	}

	function formatNumberId(value) {
		var num = parseFloat(value || 0);
		return num.toLocaleString('id-ID');
	}

	function pushResidualDaily(date) {
		if (!date) {
			if (typeof Swal !== 'undefined') {
				Swal.fire('Peringatan', 'Tanggal tidak valid', 'warning');
			} else {
				alert('Tanggal tidak valid');
			}
			return;
		}

		if (typeof Swal !== 'undefined') {
			Swal.fire({
				title: 'Push Daily Residual?',
				text: 'Generate dan kirim file residual untuk tanggal ' + date + ' ke SFTP?',
				icon: 'question',
				showCancelButton: true,
				confirmButtonText: 'Ya, Push',
				cancelButtonText: 'Batal'
			}).then(function(result) {
				if (result.isConfirmed) {
					doPushResidualDaily(date);
				}
			});
		} else {
			if (confirm('Push residual untuk tanggal ' + date + ' ke SFTP?')) {
				doPushResidualDaily(date);
			}
		}
	}

	function pushResidualDailySelectedDate() {
		var date = $('#residualDailyDate').val();
		if (!date) {
			if (typeof Swal !== 'undefined') {
				Swal.fire('Peringatan', 'Silakan pilih tanggal terlebih dahulu', 'warning');
			} else {
				alert('Silakan pilih tanggal terlebih dahulu');
			}
			return;
		}
		pushResidualDaily(date);
	}

	function doPushResidualDaily(date) {
		var apiUrl = '<?= base_url("Orderpengisianatmadm/pushResidualDaily") ?>';

		if (typeof Swal !== 'undefined') {
			Swal.fire({
				title: 'Processing',
				html: 'Proses push residual daily sedang berjalan...<br><small>' + date + '</small>',
				allowOutsideClick: false,
				allowEscapeKey: false,
				didOpen: () => {
					Swal.showLoading();
				}
			});
		}

		$.ajax({
			url: apiUrl,
			type: 'POST',
			dataType: 'json',
			data: { date: date },
			timeout: 600000,
			success: function(response) {
				if (typeof Swal !== 'undefined') {
					Swal.close();
				}

				var isSuccess = response && response.status === 'success';
				var msg = (response && response.message) ? response.message : (isSuccess ? 'Success' : 'Failed');

				if (typeof Swal !== 'undefined') {
					Swal.fire(isSuccess ? 'Berhasil' : 'Gagal', msg, isSuccess ? 'success' : 'error');
				} else {
					alert(msg);
				}

				loadResidualDaily();
			},
			error: function(xhr, status, error) {
				if (typeof Swal !== 'undefined') {
					Swal.close();
				}

				var errorMsg = 'Error push residual daily: ';
				if (xhr.responseJSON && xhr.responseJSON.message) {
					errorMsg += xhr.responseJSON.message;
				} else if (xhr.status === 0) {
					errorMsg += 'Connection timeout';
				} else {
					errorMsg += error || status;
				}

				if (typeof Swal !== 'undefined') {
					Swal.fire('Gagal', errorMsg, 'error');
				} else {
					alert(errorMsg);
				}
			}
		});
	}

	// SFTP Monitoring Functions
	function loadSftpFiles(type) {
		type = type || 'repush';
		
		var loadingId = 'sftp-loading-' + type;
		var errorId = 'sftp-error-' + type;
		var tableId = 'sftpTable-' + type;
		var tbodyId = 'sftpTableBody-' + type;
		
		// Show loading
		document.getElementById(loadingId).style.display = 'block';
		document.getElementById(errorId).style.display = 'none';
		document.getElementById(tableId).style.display = 'none';
		
		// Use PHP endpoint that calls the API
		var apiUrl = type === 'residual' 
			? '<?= base_url("Orderpengisianatmadm/getSftpFilesResidual") ?>'
			: '<?= base_url("Orderpengisianatmadm/getSftpFiles") ?>';
		
		$.ajax({
			url: apiUrl,
			type: 'GET',
			dataType: 'json',
			timeout: 30000, // 30 seconds timeout
			success: function(response) {
				document.getElementById(loadingId).style.display = 'none';
				
				if (response.status === 'success') {
					displaySftpFiles(response.data, tbodyId);
					document.getElementById(tableId).style.display = 'table';
				} else {
					showSftpError(response.message || 'Failed to load SFTP files', errorId);
				}
			},
			error: function(xhr, status, error) {
				document.getElementById(loadingId).style.display = 'none';
				var errorMsg = 'Error loading SFTP files: ';
				if (xhr.responseJSON && xhr.responseJSON.message) {
					errorMsg += xhr.responseJSON.message;
				} else if (xhr.status === 0) {
					errorMsg += 'Connection timeout. Please try again.';
				} else {
					errorMsg += error || status;
				}
				showSftpError(errorMsg, errorId);
			}
		});
	}

	function displaySftpFiles(files, tbodyId) {
		var tbody = document.getElementById(tbodyId);
		tbody.innerHTML = '';
		
		if (files.length === 0) {
			tbody.innerHTML = '<tr><td colspan="5" class="text-center">No files found</td></tr>';
			return;
		}
		
		files.forEach(function(file, index) {
			var row = document.createElement('tr');
			
			// Format file size
			var fileSize = formatFileSize(file.size);
			
			// Format type
			var fileType = file.is_directory ? 
				'<span class="badge badge-info"><i class="fa fa-folder"></i> Directory</span>' : 
				'<span class="badge badge-secondary"><i class="fa fa-file"></i> File</span>';
			
			row.innerHTML = 
				'<td>' + (index + 1) + '</td>' +
				'<td><strong>' + escapeHtml(file.filename) + '</strong></td>' +
				'<td>' + fileSize + '</td>' +
				'<td>' + file.modified + '</td>' +
				'<td>' + fileType + '</td>';
			
			tbody.appendChild(row);
		});
	}

	function showSftpError(message, errorId) {
		var errorDiv = document.getElementById(errorId);
		errorDiv.textContent = message;
		errorDiv.style.display = 'block';
	}

	function formatFileSize(bytes) {
		if (bytes === 0) return '0 Bytes';
		var k = 1024;
		var sizes = ['Bytes', 'KB', 'MB', 'GB'];
		var i = Math.floor(Math.log(bytes) / Math.log(k));
		return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
	}

	function escapeHtml(text) {
		var map = {
			'&': '&amp;',
			'<': '&lt;',
			'>': '&gt;',
			'"': '&quot;',
			"'": '&#039;'
		};
		return text.replace(/[&<>"']/g, function(m) { return map[m]; });
	}

	// Check residual data and enable/disable PUSH button
	function checkResidualData() {
		$('.residual-push-btn').each(function() {
			var btn = $(this);
			var refOrder = btn.data('ref-order');
			var mesinId = btn.data('mesin-id');
			var dueDate = btn.data('due-date');
			
			// Extract date part only if it contains time
			if (dueDate && dueDate.indexOf(' ') > 0) {
				dueDate = dueDate.split(' ')[0];
			}
			
			// Check if residual data exists
			$.ajax({
				url: 'https://10.132.130.195/jetsnetterminal/Orderpengisianatmadm/checkResidual',
				type: 'POST',
				data: {
					'ref_order': refOrder,
					'mesin_id': mesinId,
					'due_date': dueDate
				},
				dataType: 'json',
				timeout: 10000,
				success: function(response) {
					try {
						var result = typeof response === 'string' ? JSON.parse(response) : response;
						if (result.status === 'success' && result.has_residual === true) {
							btn.prop('disabled', false);
						} else {
							btn.prop('disabled', true);
						}
					} catch (e) {
						btn.prop('disabled', true);
					}
				},
				error: function() {
					btn.prop('disabled', true);
				}
			});
		});
	}

	// Refresh current active tab
	function refreshCurrentTab() {
		var activeTab = $('#sftpTabs .nav-link.active');
		if (activeTab.attr('id') === 'residual-tab') {
			loadSftpFiles('residual');
		} else {
			loadSftpFiles('repush');
		}
	}

	// Load SFTP files on page load
	$(document).ready(function() {
		<?php if ($show_residual_daily): ?>
		// Set default date picker ke kemarin
		var today = new Date();
		today.setDate(today.getDate() - 1);
		$('#residualDailyDate').val(today.toISOString().split('T')[0]);

		loadResidualDaily();
		<?php endif; ?>
		loadSftpFiles('repush');
		updateRepushAllButton();
		
		<?php if ($show_residual_list): ?>
		// Check residual data dan enable/disable buttons
		checkResidualData();
		<?php endif; ?>
		
		// Handle tab change events
		$('#repush-tab').on('shown.bs.tab', function() {
			loadSftpFiles('repush');
		});
		
		$('#residual-tab').on('shown.bs.tab', function() {
			loadSftpFiles('residual');
		});
		
		// Use event delegation for row checkboxes (in case DataTables recreates DOM)
		$(document).on('change', '.row-checkbox', function() {
			updateRepushAllButton();
		});
		
		// Klik pada checkbox Select All - mengikuti pola dari referensi
		$('#selectAllCheckbox').on('click', function(event) {
			event.stopPropagation();  // Mencegah pengurutan kolom
			// Cek apakah checkbox Select All dicentang atau tidak
			var isChecked = $(this).prop('checked');
			$('.row-checkbox').prop('checked', isChecked);
			updateRepushAllButton();
		});
	});

	// Update Repush ALL and Push ALL Residual button state and select all checkbox state
	function updateRepushAllButton() {
		var checkedCount = $('.row-checkbox:checked').length;
		var totalCount = $('.row-checkbox').length;
		var btnRepushAll = document.getElementById('btnRepushAll');
		var btnPushAllResidual = document.getElementById('btnPushAllResidual');
		var selectAllCheckbox = document.getElementById('selectAllCheckbox');
		
		// Update Repush ALL button
		if (btnRepushAll) {
			btnRepushAll.disabled = checkedCount === 0;
			if (checkedCount > 0) {
				btnRepushAll.innerHTML = '<i class="fa fa-upload"></i> Repush ALL (' + checkedCount + ')';
			} else {
				btnRepushAll.innerHTML = '<i class="fa fa-upload"></i> Repush ALL';
			}
		}
		
		// Update Push ALL Residual button - check if selected items have residual data
		if (btnPushAllResidual) {
			if (checkedCount === 0) {
				btnPushAllResidual.disabled = true;
				btnPushAllResidual.innerHTML = '<i class="fa fa-upload"></i> Push ALL Residual';
			} else {
				// Check if any selected row has enabled residual button
				var hasResidual = false;
				$('.row-checkbox:checked').each(function() {
					var row = $(this).closest('tr');
					var residualBtn = row.find('.residual-push-btn');
					if (residualBtn.length > 0 && !residualBtn.prop('disabled')) {
						hasResidual = true;
						return false; // Break loop
					}
				});
				
				btnPushAllResidual.disabled = !hasResidual;
				if (hasResidual && checkedCount > 0) {
					btnPushAllResidual.innerHTML = '<i class="fa fa-upload"></i> Push ALL Residual (' + checkedCount + ')';
				} else {
					btnPushAllResidual.innerHTML = '<i class="fa fa-upload"></i> Push ALL Residual';
				}
			}
		}
		
		// Update select all checkbox state
		if (selectAllCheckbox) {
			if (totalCount === 0) {
				selectAllCheckbox.indeterminate = false;
				selectAllCheckbox.checked = false;
			} else if (checkedCount === totalCount) {
				selectAllCheckbox.indeterminate = false;
				selectAllCheckbox.checked = true;
			} else if (checkedCount > 0) {
				selectAllCheckbox.indeterminate = true;
				selectAllCheckbox.checked = false;
			} else {
				selectAllCheckbox.indeterminate = false;
				selectAllCheckbox.checked = false;
			}
		}
	}

	// Check if selected items have residual data
	function checkResidualForSelectedItems(callback) {
		var selectedItems = [];
		$('.row-checkbox:checked').each(function() {
			var refOrder = $(this).data('ref-order');
			var mesinId = $(this).data('mesin-id');
			var dueDate = $(this).data('due-date');
			
			if (dueDate && dueDate.indexOf(' ') > 0) {
				dueDate = dueDate.split(' ')[0];
			}
			
			selectedItems.push({
				ref_order: refOrder,
				mesin_id: mesinId,
				due_date: dueDate
			});
		});
		
		if (selectedItems.length === 0) {
			callback(false);
			return;
		}
		
		// Check all selected items to see if any has residual data
		var checkPromises = [];
		var hasResidual = false;
		
		selectedItems.forEach(function(item) {
			var promise = $.ajax({
				url: 'https://10.132.130.195/jetsnetterminal/Orderpengisianatmadm/checkResidual',
				type: 'POST',
				data: {
					'ref_order': item.ref_order,
					'mesin_id': item.mesin_id,
					'due_date': item.due_date
				},
				dataType: 'json',
				timeout: 5000
			}).then(function(response) {
				try {
					var result = typeof response === 'string' ? JSON.parse(response) : response;
					if (result.has_residual === true) {
						hasResidual = true;
					}
				} catch (e) {
					// Ignore errors
				}
			}).catch(function() {
				// Ignore errors
			});
			
			checkPromises.push(promise);
		});
		
		// Wait for all checks to complete
		$.when.apply($, checkPromises).then(function() {
			callback(hasResidual);
		}).catch(function() {
			callback(false);
		});
	}

	// Repush all selected items
	function repushAllSelected() {
		var selectedItems = [];
		$('.row-checkbox:checked').each(function() {
			var refOrder = $(this).data('ref-order');
			var mesinId = $(this).data('mesin-id');
			var dueDate = $(this).data('due-date');
			
			// Extract date part only if it contains time
			if (dueDate && dueDate.indexOf(' ') > 0) {
				dueDate = dueDate.split(' ')[0];
			}
			
			selectedItems.push({
				ref_order: refOrder,
				mesin_id: mesinId,
				due_date: dueDate
			});
		});

		if (selectedItems.length === 0) {
			if (typeof Swal !== 'undefined') {
				Swal.fire({
					title: "Peringatan",
					text: "Tidak ada item yang dipilih",
					icon: "warning",
					confirmButtonText: "OK"
				});
			} else {
				alert("Tidak ada item yang dipilih");
			}
			return;
		}

		// Show confirmation
		if (typeof Swal !== 'undefined') {
			Swal.fire({
				title: "Repush All Selected?",
				text: "Anda akan melakukan repush " + selectedItems.length + " item ke SFTP. Proses akan dilakukan secara berurutan.",
				showCancelButton: true,
				confirmButtonText: "Yes, Repush All",
				cancelButtonText: "Cancel",
				icon: "question"
			}).then((result) => {
				if (result.isConfirmed) {
					performRepushAll(selectedItems);
				}
			});
		} else {
			if (confirm("Repush " + selectedItems.length + " item ke SFTP?")) {
				performRepushAll(selectedItems);
			}
		}
	}

	// Perform repush all with queue system
	function performRepushAll(items) {
		// Disable button and checkboxes
		document.getElementById('btnRepushAll').disabled = true;
		$('.row-checkbox').prop('disabled', true);
		$('#selectAllCheckbox').prop('disabled', true);

		// Create progress dialog
		var progressHtml = `
			<div id="repushProgressDialog" style="text-align: left;">
				<div class="mb-3">
					<strong>Progress: <span id="progressCurrent">0</span> / <span id="progressTotal">${items.length}</span></strong>
				</div>
				<div class="progress mb-3" style="height: 25px;">
					<div id="progressBar" class="progress-bar progress-bar-striped progress-bar-animated" 
						role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
						0%
					</div>
				</div>
				<div id="progressLog" style="max-height: 300px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; background: #f9f9f9; font-size: 12px;">
				</div>
			</div>
		`;

		if (typeof Swal !== 'undefined') {
			Swal.fire({
				title: "Repush All - Processing",
				html: progressHtml,
				allowOutsideClick: false,
				allowEscapeKey: false,
				showConfirmButton: false,
				didOpen: () => {
					// Start processing
					processRepushQueue(items, 0, {
						success: 0,
						failed: 0
					});
				}
			});
		} else {
			// Fallback if Swal is not available
			var progressDiv = document.createElement('div');
			progressDiv.id = 'repushProgressDialog';
			progressDiv.innerHTML = progressHtml;
			document.body.appendChild(progressDiv);
			processRepushQueue(items, 0, {
				success: 0,
				failed: 0
			});
		}
	}

	// Process repush queue
	function processRepushQueue(items, currentIndex, stats) {
		if (currentIndex >= items.length) {
			// All done
			var message = `Selesai! Berhasil: ${stats.success}, Gagal: ${stats.failed}`;
			addProgressLog(message, stats.failed > 0 ? 'error' : 'success');
			
			// Re-enable controls
			document.getElementById('btnRepushAll').disabled = false;
			$('.row-checkbox').prop('disabled', false);
			$('#selectAllCheckbox').prop('disabled', false);
			
			// Close progress dialog
			if (typeof Swal !== 'undefined') {
				Swal.fire({
					title: stats.failed > 0 ? "Selesai dengan Error" : "Berhasil!",
					text: message,
					icon: stats.failed > 0 ? "warning" : "success",
					confirmButtonText: "OK"
				}).then(() => {
					// Reload SFTP files list
					loadSftpFiles();
					// Uncheck all
					$('.row-checkbox').prop('checked', false);
					$('#selectAllCheckbox').prop('checked', false);
					updateRepushAllButton();
				});
			} else {
				alert(message);
				loadSftpFiles();
				$('.row-checkbox').prop('checked', false);
				$('#selectAllCheckbox').prop('checked', false);
				updateRepushAllButton();
			}
			return;
		}

		var item = items[currentIndex];
		var progressPercent = Math.round(((currentIndex + 1) / items.length) * 100);
		
		// Update progress
		document.getElementById('progressCurrent').textContent = currentIndex + 1;
		document.getElementById('progressTotal').textContent = items.length;
		document.getElementById('progressBar').style.width = progressPercent + '%';
		document.getElementById('progressBar').setAttribute('aria-valuenow', progressPercent);
		document.getElementById('progressBar').textContent = progressPercent + '%';

		// Add log
		addProgressLog(`Memproses item ${currentIndex + 1}/${items.length}: TID ${item.mesin_id} (${item.ref_order})...`, 'info');

		// Perform repush
		var apiUrl = '<?= base_url("Orderpengisianatmadm/repushSftp") ?>';
		var formData = {
			'ref_order': item.ref_order,
			'mesin_id': item.mesin_id,
			'due_date': item.due_date
		};

		$.ajax({
			url: apiUrl,
			type: 'POST',
			data: formData,
			dataType: 'json',
			timeout: 60000,
			success: function(response) {
				try {
					var result = typeof response === 'string' ? JSON.parse(response) : response;
					
					if (result.status === 'success') {
						stats.success++;
						addProgressLog(`✓ Berhasil: TID ${item.mesin_id} (${item.ref_order})`, 'success');
					} else {
						stats.failed++;
						addProgressLog(`✗ Gagal: TID ${item.mesin_id} (${item.ref_order}) - ${result.message || 'Unknown error'}`, 'error');
					}
				} catch (e) {
					stats.failed++;
					addProgressLog(`✗ Error: TID ${item.mesin_id} (${item.ref_order}) - Invalid response`, 'error');
				}
				
				// Process next item
				setTimeout(function() {
					processRepushQueue(items, currentIndex + 1, stats);
				}, 500); // Small delay between requests
			},
			error: function(xhr, status, error) {
				stats.failed++;
				var errorMsg = 'Connection error';
				try {
					var responseJson = xhr.responseJSON || JSON.parse(xhr.responseText);
					if (responseJson.message) {
						errorMsg = responseJson.message;
					}
				} catch (e) {
					if (xhr.responseText) {
						errorMsg = xhr.responseText.substring(0, 100);
					} else if (xhr.status === 0) {
						errorMsg = 'Connection timeout';
					} else {
						errorMsg = error || status;
					}
				}
				addProgressLog(`✗ Gagal: TID ${item.mesin_id} (${item.ref_order}) - ${errorMsg}`, 'error');
				
				// Process next item
				setTimeout(function() {
					processRepushQueue(items, currentIndex + 1, stats);
				}, 500);
			}
		});
	}

	// Add log to progress dialog
	function addProgressLog(message, type) {
		var logDiv = document.getElementById('progressLog');
		if (!logDiv) return;
		
		var timestamp = new Date().toLocaleTimeString('id-ID');
		var color = 'black';
		if (type === 'success') color = 'green';
		if (type === 'error') color = 'red';
		if (type === 'info') color = 'blue';
		
		var logEntry = document.createElement('div');
		logEntry.style.color = color;
		logEntry.style.marginBottom = '5px';
		logEntry.innerHTML = `[${timestamp}] ${message}`;
		
		logDiv.appendChild(logEntry);
		// Auto scroll to bottom
		logDiv.scrollTop = logDiv.scrollHeight;
	}

	// Push all selected residual items
	function pushAllResidualSelected() {
		var selectedItems = [];
		$('.row-checkbox:checked').each(function() {
			var refOrder = $(this).data('ref-order');
			var mesinId = $(this).data('mesin-id');
			var dueDate = $(this).data('due-date');
			
			// Extract date part only if it contains time
			if (dueDate && dueDate.indexOf(' ') > 0) {
				dueDate = dueDate.split(' ')[0];
			}
			
			selectedItems.push({
				ref_order: refOrder,
				mesin_id: mesinId,
				due_date: dueDate
			});
		});

		if (selectedItems.length === 0) {
			if (typeof Swal !== 'undefined') {
				Swal.fire({
					title: "Peringatan",
					text: "Tidak ada item yang dipilih",
					icon: "warning",
					confirmButtonText: "OK"
				});
			} else {
				alert("Tidak ada item yang dipilih");
			}
			return;
		}

		// Show confirmation
		if (typeof Swal !== 'undefined') {
			Swal.fire({
				title: "Push All Selected Residual?",
				text: "Anda akan melakukan push residual " + selectedItems.length + " item ke SFTP. Proses akan dilakukan secara berurutan.",
				showCancelButton: true,
				confirmButtonText: "Yes, Push All",
				cancelButtonText: "Cancel",
				icon: "question"
			}).then((result) => {
				if (result.isConfirmed) {
					performPushAllResidual(selectedItems);
				}
			});
		} else {
			if (confirm("Push residual " + selectedItems.length + " item ke SFTP?")) {
				performPushAllResidual(selectedItems);
			}
		}
	}

	// Perform push all residual with queue system
	function performPushAllResidual(items) {
		// Disable button and checkboxes
		document.getElementById('btnPushAllResidual').disabled = true;
		document.getElementById('btnRepushAll').disabled = true;
		$('.row-checkbox').prop('disabled', true);
		$('#selectAllCheckbox').prop('disabled', true);

		// Create progress dialog
		var progressHtml = `
			<div id="pushResidualProgressDialog" style="text-align: left;">
				<div class="mb-3">
					<strong>Progress: <span id="pushResidualProgressCurrent">0</span> / <span id="pushResidualProgressTotal">${items.length}</span></strong>
				</div>
				<div class="progress mb-3" style="height: 25px;">
					<div id="pushResidualProgressBar" class="progress-bar progress-bar-striped progress-bar-animated" 
						role="progressbar" style="width: 0%" aria-valuenow="0" aria-valuemin="0" aria-valuemax="100">
						0%
					</div>
				</div>
				<div id="pushResidualProgressLog" style="max-height: 300px; overflow-y: auto; border: 1px solid #ddd; padding: 10px; background: #f9f9f9; font-size: 12px;">
				</div>
			</div>
		`;

		if (typeof Swal !== 'undefined') {
			Swal.fire({
				title: "Push All Residual - Processing",
				html: progressHtml,
				allowOutsideClick: false,
				allowEscapeKey: false,
				showConfirmButton: false,
				didOpen: () => {
					// Start processing
					processPushResidualQueue(items, 0, {
						success: 0,
						failed: 0
					});
				}
			});
		} else {
			// Fallback if Swal is not available
			var progressDiv = document.createElement('div');
			progressDiv.id = 'pushResidualProgressDialog';
			progressDiv.innerHTML = progressHtml;
			document.body.appendChild(progressDiv);
			processPushResidualQueue(items, 0, {
				success: 0,
				failed: 0
			});
		}
	}

	// Process push residual queue
	function processPushResidualQueue(items, currentIndex, stats) {
		if (currentIndex >= items.length) {
			// All done
			var message = `Selesai! Berhasil: ${stats.success}, Gagal: ${stats.failed}`;
			addPushResidualProgressLog(message, stats.failed > 0 ? 'error' : 'success');
			
			// Re-enable controls
			document.getElementById('btnPushAllResidual').disabled = false;
			document.getElementById('btnRepushAll').disabled = false;
			$('.row-checkbox').prop('disabled', false);
			$('#selectAllCheckbox').prop('disabled', false);
			
			// Close progress dialog
			if (typeof Swal !== 'undefined') {
				Swal.fire({
					title: stats.failed > 0 ? "Selesai dengan Error" : "Berhasil!",
					text: message,
					icon: stats.failed > 0 ? "warning" : "success",
					confirmButtonText: "OK"
				}).then(() => {
					// Reload SFTP files list (residual tab)
					loadSftpFiles('residual');
					// Uncheck all
					$('.row-checkbox').prop('checked', false);
					$('#selectAllCheckbox').prop('checked', false);
					updateRepushAllButton();
				});
			} else {
				alert(message);
				loadSftpFiles('residual');
				$('.row-checkbox').prop('checked', false);
				$('#selectAllCheckbox').prop('checked', false);
				updateRepushAllButton();
			}
			return;
		}

		var item = items[currentIndex];
		var progressPercent = Math.round(((currentIndex + 1) / items.length) * 100);
		
		// Update progress
		document.getElementById('pushResidualProgressCurrent').textContent = currentIndex + 1;
		document.getElementById('pushResidualProgressTotal').textContent = items.length;
		document.getElementById('pushResidualProgressBar').style.width = progressPercent + '%';
		document.getElementById('pushResidualProgressBar').setAttribute('aria-valuenow', progressPercent);
		document.getElementById('pushResidualProgressBar').textContent = progressPercent + '%';

		// Add log
		addPushResidualProgressLog(`Memproses item ${currentIndex + 1}/${items.length}: TID ${item.mesin_id} (${item.ref_order})...`, 'info');

		// Perform push residual
		var apiUrl = '<?= base_url("Orderpengisianatmadm/pushResidual") ?>';
		var formData = {
			'ref_order': item.ref_order,
			'mesin_id': item.mesin_id,
			'due_date': item.due_date
		};

		$.ajax({
			url: apiUrl,
			type: 'POST',
			data: formData,
			dataType: 'json',
			timeout: 60000,
			success: function(response) {
				try {
					var result = typeof response === 'string' ? JSON.parse(response) : response;
					
					if (result.status === 'success') {
						stats.success++;
						addPushResidualProgressLog(`✓ Berhasil: TID ${item.mesin_id} (${item.ref_order})`, 'success');
					} else {
						stats.failed++;
						addPushResidualProgressLog(`✗ Gagal: TID ${item.mesin_id} (${item.ref_order}) - ${result.message || 'Unknown error'}`, 'error');
					}
				} catch (e) {
					stats.failed++;
					addPushResidualProgressLog(`✗ Error: TID ${item.mesin_id} (${item.ref_order}) - Invalid response`, 'error');
				}
				
				// Process next item
				setTimeout(function() {
					processPushResidualQueue(items, currentIndex + 1, stats);
				}, 500); // Small delay between requests
			},
			error: function(xhr, status, error) {
				stats.failed++;
				var errorMsg = 'Connection error';
				try {
					var responseJson = xhr.responseJSON || JSON.parse(xhr.responseText);
					if (responseJson.message) {
						errorMsg = responseJson.message;
					}
				} catch (e) {
					if (xhr.responseText) {
						errorMsg = xhr.responseText.substring(0, 100);
					} else if (xhr.status === 0) {
						errorMsg = 'Connection timeout';
					} else {
						errorMsg = error || status;
					}
				}
				addPushResidualProgressLog(`✗ Gagal: TID ${item.mesin_id} (${item.ref_order}) - ${errorMsg}`, 'error');
				
				// Process next item
				setTimeout(function() {
					processPushResidualQueue(items, currentIndex + 1, stats);
				}, 500);
			}
		});
	}

	// Add log to push residual progress dialog
	function addPushResidualProgressLog(message, type) {
		var logDiv = document.getElementById('pushResidualProgressLog');
		if (!logDiv) return;
		
		var timestamp = new Date().toLocaleTimeString('id-ID');
		var color = 'black';
		if (type === 'success') color = 'green';
		if (type === 'error') color = 'red';
		if (type === 'info') color = 'blue';
		
		var logEntry = document.createElement('div');
		logEntry.style.color = color;
		logEntry.style.marginBottom = '5px';
		logEntry.innerHTML = `[${timestamp}] ${message}`;
		
		logDiv.appendChild(logEntry);
		// Auto scroll to bottom
		logDiv.scrollTop = logDiv.scrollHeight;
	}

	// Re-push file to SFTP function
	function repushToSftp(refOrder, mesinId, dueDate, buttonElement) {
		// Disable button during process
		var originalHtml = buttonElement.innerHTML;
		buttonElement.disabled = true;
		buttonElement.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
		
		// Show confirmation
		if (typeof Swal !== 'undefined') {
			Swal.fire({
				title: "Re-push File to SFTP?",
				text: "File akan dikirim ulang ke SFTP berdasarkan TID dan Tanggal",
				showCancelButton: true,
				confirmButtonText: "Yes, Re-push",
				cancelButtonText: "Cancel",
				icon: "question"
			}).then((result) => {
				if (result.isConfirmed) {
					performRepush(refOrder, mesinId, dueDate, buttonElement, originalHtml);
				} else {
					// Restore button
					buttonElement.disabled = false;
					buttonElement.innerHTML = originalHtml;
				}
			});
		} else {
			if (confirm("Re-push File to SFTP?")) {
				performRepush(refOrder, mesinId, dueDate, buttonElement, originalHtml);
			} else {
				// Restore button
				buttonElement.disabled = false;
				buttonElement.innerHTML = originalHtml;
			}
		}
	}

	function performRepush(refOrder, mesinId, dueDate, buttonElement, originalHtml) {
		// Clean and validate parameters
		refOrder = refOrder ? String(refOrder).trim() : '';
		mesinId = mesinId ? String(mesinId).trim() : '';
		dueDate = dueDate ? String(dueDate).trim() : '';
		
		// Extract date part only if it contains time (format: YYYY-MM-DD HH:MM:SS)
		if (dueDate && dueDate.indexOf(' ') > 0) {
			dueDate = dueDate.split(' ')[0]; // Take only date part
		}
		
		// Debug: log parameters
		console.log('RepushSftp - Parameters:', {
			ref_order: refOrder,
			mesin_id: mesinId,
			due_date: dueDate
		});
		
		// Use PHP endpoint that calls the API (similar to getSftpFiles)
		var apiUrl = '<?= base_url("Orderpengisianatmadm/repushSftp") ?>';
		
		// Create form data as URL-encoded (standard form submission)
		var formData = {
			'ref_order': refOrder,
			'mesin_id': mesinId,
			'due_date': dueDate
		};
		
		// Validate data before sending
		if (!formData.ref_order || !formData.mesin_id || !formData.due_date) {
			alert('Error: Missing required data. Please check the row data.');
			buttonElement.disabled = false;
			buttonElement.innerHTML = originalHtml;
			return;
		}
		
		console.log('RepushSftp - Sending data:', formData);
		
		$.ajax({
			url: apiUrl,
			type: 'POST',
			data: formData,
			dataType: 'json',
			timeout: 60000, // 60 seconds timeout
			success: function(response) {
				// Restore button
				buttonElement.disabled = false;
				buttonElement.innerHTML = originalHtml;
				
				try {
					var result = typeof response === 'string' ? JSON.parse(response) : response;
					
					if (result.status === 'success') {
						if (typeof Swal !== 'undefined') {
							Swal.fire({
								title: "Success!",
								text: result.message || "File berhasil di re-push ke SFTP",
								icon: "success",
								confirmButtonText: "OK"
							});
						} else {
							alert("Success: " + (result.message || "File berhasil di re-push ke SFTP"));
						}
						// Reload SFTP files list
						loadSftpFiles();
					} else {
						if (typeof Swal !== 'undefined') {
							Swal.fire({
								title: "Error!",
								text: result.message || "Gagal re-push file ke SFTP",
								icon: "error",
								confirmButtonText: "OK"
							});
						} else {
							alert("Error: " + (result.message || "Gagal re-push file ke SFTP"));
						}
					}
				} catch (e) {
					if (typeof Swal !== 'undefined') {
						Swal.fire({
							title: "Error!",
							text: "Invalid response from server",
							icon: "error",
							confirmButtonText: "OK"
						});
					} else {
						alert("Error: Invalid response from server");
					}
				}
			},
			error: function(xhr, status, error) {
				// Restore button
				buttonElement.disabled = false;
				buttonElement.innerHTML = originalHtml;
				
				console.error('RepushSftp - Error:', {
					status: xhr.status,
					statusText: xhr.statusText,
					response: xhr.responseText,
					error: error
				});
				
				var errorMsg = 'Error re-pushing file: ';
				var debugInfo = '';
				
				try {
					var responseJson = xhr.responseJSON || JSON.parse(xhr.responseText);
					if (responseJson.message) {
						errorMsg += responseJson.message;
					}
					if (responseJson.debug) {
						debugInfo = '\n\nDebug Info:\n' + JSON.stringify(responseJson.debug, null, 2);
					}
				} catch (e) {
					if (xhr.responseText) {
						errorMsg += xhr.responseText.substring(0, 200);
					} else if (xhr.status === 0) {
						errorMsg += 'Connection timeout. Please try again.';
					} else {
						errorMsg += error || status;
					}
				}
				
				if (typeof Swal !== 'undefined') {
					Swal.fire({
						title: "Error!",
						text: errorMsg + debugInfo,
						icon: "error",
						confirmButtonText: "OK",
						width: '600px'
					});
				} else {
					alert(errorMsg + debugInfo);
				}
			}
		});
	}

	// Push Residual file to SFTP function
	function pushResidualToSftp(refOrder, mesinId, dueDate, buttonElement) {
		// Disable button during process
		var originalHtml = buttonElement.innerHTML;
		buttonElement.disabled = true;
		buttonElement.innerHTML = '<i class="fa fa-spinner fa-spin"></i> Processing...';
		
		// Show confirmation
		if (typeof Swal !== 'undefined') {
			Swal.fire({
				title: "Push Residual File to SFTP?",
				text: "File residual akan dikirim ke SFTP berdasarkan TID dan Tanggal",
				showCancelButton: true,
				confirmButtonText: "Yes, Push",
				cancelButtonText: "Cancel",
				icon: "question"
			}).then((result) => {
				if (result.isConfirmed) {
					performPushResidual(refOrder, mesinId, dueDate, buttonElement, originalHtml);
				} else {
					// Restore button
					buttonElement.disabled = false;
					buttonElement.innerHTML = originalHtml;
				}
			});
		} else {
			if (confirm("Push Residual File to SFTP?")) {
				performPushResidual(refOrder, mesinId, dueDate, buttonElement, originalHtml);
			} else {
				// Restore button
				buttonElement.disabled = false;
				buttonElement.innerHTML = originalHtml;
			}
		}
	}

	function performPushResidual(refOrder, mesinId, dueDate, buttonElement, originalHtml) {
		// Clean and validate parameters
		refOrder = refOrder ? String(refOrder).trim() : '';
		mesinId = mesinId ? String(mesinId).trim() : '';
		dueDate = dueDate ? String(dueDate).trim() : '';
		
		// Extract date part only if it contains time (format: YYYY-MM-DD HH:MM:SS)
		if (dueDate && dueDate.indexOf(' ') > 0) {
			dueDate = dueDate.split(' ')[0]; // Take only date part
		}
		
		// Debug: log parameters
		console.log('PushResidual - Parameters:', {
			ref_order: refOrder,
			mesin_id: mesinId,
			due_date: dueDate
		});
		
		// Use PHP endpoint that calls the API
		var apiUrl = 'https://10.132.130.195/jetsnetterminal/Orderpengisianatmadm/pushResidual';
		
		// Create form data as URL-encoded (standard form submission)
		var formData = {
			'ref_order': refOrder,
			'mesin_id': mesinId,
			'due_date': dueDate
		};
		
		// Validate data before sending
		if (!formData.ref_order || !formData.mesin_id || !formData.due_date) {
			alert('Error: Missing required data. Please check the row data.');
			buttonElement.disabled = false;
			buttonElement.innerHTML = originalHtml;
			return;
		}
		
		console.log('PushResidual - Sending data:', formData);
		
		$.ajax({
			url: apiUrl,
			type: 'POST',
			data: formData,
			dataType: 'json',
			timeout: 60000, // 60 seconds timeout
			success: function(response) {
				// Restore button
				buttonElement.disabled = false;
				buttonElement.innerHTML = originalHtml;
				
				try {
					var result = typeof response === 'string' ? JSON.parse(response) : response;
					
					if (result.status === 'success') {
						if (typeof Swal !== 'undefined') {
							Swal.fire({
								title: "Success!",
								text: result.message || "File residual berhasil di push ke SFTP",
								icon: "success",
								confirmButtonText: "OK"
							});
						} else {
							alert("Success: " + (result.message || "File residual berhasil di push ke SFTP"));
						}
					} else {
						if (typeof Swal !== 'undefined') {
							Swal.fire({
								title: "Error!",
								text: result.message || "Gagal push file residual ke SFTP",
								icon: "error",
								confirmButtonText: "OK"
							});
						} else {
							alert("Error: " + (result.message || "Gagal push file residual ke SFTP"));
						}
					}
				} catch (e) {
					if (typeof Swal !== 'undefined') {
						Swal.fire({
							title: "Error!",
							text: "Invalid response from server",
							icon: "error",
							confirmButtonText: "OK"
						});
					} else {
						alert("Error: Invalid response from server");
					}
				}
			},
			error: function(xhr, status, error) {
				// Restore button
				buttonElement.disabled = false;
				buttonElement.innerHTML = originalHtml;
				
				console.error('PushResidual - Error:', {
					status: xhr.status,
					statusText: xhr.statusText,
					response: xhr.responseText,
					error: error
				});
				
				var errorMsg = 'Error pushing residual file: ';
				var debugInfo = '';
				
				try {
					var responseJson = xhr.responseJSON || JSON.parse(xhr.responseText);
					if (responseJson.message) {
						errorMsg += responseJson.message;
					}
					if (responseJson.debug) {
						debugInfo = '\n\nDebug Info:\n' + JSON.stringify(responseJson.debug, null, 2);
					}
				} catch (e) {
					if (xhr.responseText) {
						errorMsg += xhr.responseText.substring(0, 200);
					} else if (xhr.status === 0) {
						errorMsg += 'Connection timeout. Please try again.';
					} else {
						errorMsg += error || status;
					}
				}
				
				if (typeof Swal !== 'undefined') {
					Swal.fire({
						title: "Error!",
						text: errorMsg + debugInfo,
						icon: "error",
						confirmButtonText: "OK",
						width: '600px'
					});
				} else {
					alert(errorMsg + debugInfo);
				}
			}
		});
	}
	
	// Re-attach checkbox handler after DataTables initialization
	// Mengikuti pola dari referensi dengan event delegation
	$(document).ready(function() {
		// Tunggu DataTables selesai inisialisasi
		setTimeout(function() {
			// Klik pada checkbox Select All - mengikuti pola dari referensi
			$('#selectAllCheckbox').off('click').on('click', function(event) {
				event.stopPropagation();  // Mencegah pengurutan kolom
				// Cek apakah checkbox Select All dicentang atau tidak
				var isChecked = $(this).prop('checked');
				$('.row-checkbox').prop('checked', isChecked);
				updateRepushAllButton();
			});
		}, 500);
	});
</script>

</body>

