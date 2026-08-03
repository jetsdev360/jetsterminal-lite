<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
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

	th {
		font-family: tahoma;
		font-size: 12px;
		font-weight: bold;
	}

	#datatablesSimple thead th {
		text-align: center !important;
		
	}

	#datatablesSimple tbody td {
		text-align: center !important;
		
	}

	#datatablesSimple tbody td div {
		text-align: right !important;
	}
</style>
<?php

$dt = json_decode($list);
$table_data = $dt->data;

$dtdepot = json_decode($depot);
$table_datadepot = (is_object($dtdepot) && isset($dtdepot->data)) ? $dtdepot->data : [];
//var_dump($table_datadepot);
$dtbank = json_decode($bank);
$table_databank = (is_object($dtbank) && isset($dtbank->data) && is_array($dtbank->data)) ? $dtbank->data : array();
$bank_default_kode = isset($bank_default_kode) ? trim((string) $bank_default_kode) : trim((string) $this->session->userdata('kode_bank'));

$dtservicer = json_decode($servicer);
$table_dataservicer = (is_object($dtservicer) && isset($dtservicer->data)) ? $dtservicer->data : [];

$dtsentrakas = json_decode($sentrakas);
$table_datasentrakas = $dtsentrakas->data;

$dttipemerk = json_decode($tipemerk);
$table_datatipemerk = $dttipemerk->data;

$merk_brands = array();
if (!empty($table_datatipemerk)) {
	foreach ($table_datatipemerk as $item) {
		$parts = explode(' ', $item->tipe_merk, 2);
		$brand = isset($parts[0]) ? trim($parts[0]) : '';
		if ($brand !== '' && !in_array($brand, $merk_brands, true)) {
			$merk_brands[] = $brand;
		}
	}
}

$mesinViewUrl = base_url('Mastermesin/view');
$mesinEditUrl = base_url('Mastermesin/edit');


// $dtdepotid= json_decode($depotid);
// $table_datadepotid = $dtdepotid->data;

?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master ATM</h2>

						</div>
						<div class="d-flex gap-2">
							<!-- <?php
							if ($_SERVER['REQUEST_METHOD'] === 'POST') {
								$_SESSION['servicer'] = $_POST['servicer'] ?? '';
							}
							// Ambil nilai dari session untuk form
							$servicerSess = $_SESSION['servicer'] ?? '';
							var_dump($servicerSess);

							?>	 -->

							<!-- <input type='button' value='Add' data-toggle="modal" data-target="#modal_modem" > -->
							<button class='btn btn-block btn-success btn-sm' title='Add' data-toggle="modal"
								data-target="#modal_modem">Add
								<i class='fa fa-plus'></i>
							</button>


						</div>
					</div>
				</div>
				<div class="card-body p-4">

				</div>

				<table id="datatablesSimple">
					<thead>
						<tr>

							<th>CASHPOINT ID</th>
							<th>BANK</th>
							<th>MERK</th>
							<th>JENIS</th>
							<th>DENOM</th>
							<th>LEMBAR</th>
							<th>MAX NOMINAL</th>
							<th>ALAMAT 1</th>
							<th>ALAMAT 2</th>
							<th>KODE POS </th>
							<th>DEPOT ID </th>
							<th>
								<center>ACTION<center>
							</th>
						</tr>
					</thead>
					<tbody>

						<?php
						foreach ($table_data as $d) {
							$cp_id = htmlspecialchars($d->cashpoint_id, ENT_QUOTES, 'UTF-8');

							echo "<tr>        
								<td>$d->cashpoint_id</td>
								<td>$d->bank</td>            
								<td>$d->merk</td>
								<td>$d->jenis</td>
								<td><div>" . number_format($d->denom, 0, ',', '.') . "</div></td>
								<td><div>" . number_format($d->lembar, 0, ',', '.') . "</div></td>
								<td><div>" . number_format($d->max_nominal, 0, ',', '.') . "</div></td>
								<td>$d->alamat1</td>
								<td>$d->alamat2</td>
								<td>$d->kode_pos</td>
								<td>$d->depot_id</td>
								<td>
								<center>
										<table>
										<tr>
										<td> 
										<button type='button' class='btn btn-block btn-info btn-sm btn-mesin-detail' title='Detail'
											data-cashpoint-id='$cp_id'>
											<i class='fa fa-eye'></i>
										</button>
										</td>
										<td> 
										<button type='button' class='btn btn-block btn-primary btn-sm btn-mesin-edit' title='Edit'
											data-cashpoint-id='$cp_id'>
											<i class='fa fa-edit'></i>
										</button>
										</td>
										<td>
										<button type='button' class='btn btn-block btn-secondary btn-sm btn-mesin-history' title='History Ganti Mesin'
											data-cashpoint-id='$cp_id'>
											<i class='fa fa-history'></i>
										</button>
										</td>
										<td>	
										<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
										<input name='delete' type='hidden' value='true'>
										<input name='cashpoint_id' type='hidden' value='$d->cashpoint_id'>
										<input name='record_id' type='hidden' value='$d->id'>
										<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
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

	</main>

	<div class="modal" id="modal_modem">
		<div class="modal-dialog">
			<div class="modal-content">

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah ATM</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' method='POST' enctype="multipart/form-data">
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<!-- <tr>
								<td style='width:20%' class='bg'> <b> Cashpoint ID: </b> </td>
								<td> <input name='cashpoint_id' type='' style='width:100%' value="<?= $kd_bank ?>"></td>
								
							</tr> -->
							<!-- <tr>
								<td style='width:20%' class='bg'><b>Cashpoint ID:</b></td>
								<td>
									<div class="input-group">
										<span class="input-group-text"><?= $kd_bank ?></span>
										<input type="number" class="form-control" name="cashpoint_suffix" id="cashpoint_suffix" pattern="\d*" maxlength="4" oninput="cp()">
									</div>
									<input type="hidden" name="cashpoint_id" id="cashpoint_id">
									<input type="hidden" name="kb" id="kb" value="<?= $kd_bank ?>">
								</td>
							</tr> -->
							<tr>
								<td style='width:20%' class='bg'><b>Cashpoint ID:</b></td>
								<td>
									<input type="" name="cashpoint_id" id="cashpoint_id" oninput="valCP();"
										style='width:100%'>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Cashpoint Name: </b> </td>
								<td> <input name='cashpoint_name' id='cashpoint_name' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'><b>Servicer :</b></td>
								<td>
									<select name='servicer' id='servicer' style='width:100%'>
										<option value="">Pilih Servicer</option>
										<?php if (!empty($table_dataservicer)): ?>
											<?php foreach ($table_dataservicer as $item): ?>
												<option
													value="<?php echo $item->servicer; ?>"
													data-depot_name="<?php echo $item->depot_name; ?>"
													data-servicer="<?php echo $item->servicer; ?>"
													data-depot="<?php echo $item->depot; ?>">
													<?php echo $item->servicer; ?> - <?php echo $item->servicer_name; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'><b>Depot :</b></td>
								<td>
									<select name='depot' id='depot' onchange="generateID();validasiDepotID();" style='width:100%'>
										<option value="">Pilih Depot</option>
										<?php if (!empty($table_datadepot)): ?>
											<?php foreach ($table_datadepot as $item): ?>
												<option value="<?php echo $item->depot; ?>"
													data-depot_name="<?php echo $item->depot_name; ?>"
													data-servicer="<?php echo $item->servicer; ?>"
													data-depot="<?php echo $item->depot; ?>"
													data-alamat="<?php echo isset($item->alamat) ? $item->alamat : ''; ?>">
													<?php echo $item->depot; ?> - <?php echo $item->depot_name; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'><b>Bank :</b></td>
								<td>
									<select name='bank' id='bank' onchange="generateID();validasiDepotID()" style='width:100%' required>
										<option value="">Pilih Bank</option>
										<?php if (!empty($table_databank)): ?>
											<?php foreach ($table_databank as $item): ?>
												<?php
												$bankSelected = ($bank_default_kode !== '' && isset($item->kode_bank) && (string) $item->kode_bank === (string) $bank_default_kode) ? 'selected' : '';
												?>
												<option value="<?php echo htmlspecialchars($item->kode_bank, ENT_QUOTES, 'UTF-8'); ?>"
													data-bank_name="<?php echo htmlspecialchars($item->nama_bank, ENT_QUOTES, 'UTF-8'); ?>"
													data-kode_kliring="<?php echo isset($item->kode_kliring) ? htmlspecialchars($item->kode_kliring, ENT_QUOTES, 'UTF-8') : ''; ?>"
													<?php echo $bankSelected; ?>>
													<?php echo htmlspecialchars($item->kode_bank, ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($item->nama_bank, ENT_QUOTES, 'UTF-8'); ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No bank available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr>
							<!-- <tr>
								<td style='width:40%' class='bg'><b>Sentra Kas:</b></td>
								<td>
									<select  name='sentra_kas' id='sentra_kas' onchange="generateID();" style='width:100%'>
									<option value="Pilih Sentra Kas">Pilih Sentra Kas</option>
										<?php if (!empty($table_datasentrakas)): ?>
											<?php foreach ($table_datasentrakas as $item):
												?>
												<option value="<?php echo $item->kode_cabang; ?>" data-bank_name="<?php echo $item->nama_bank; ?>" data-singkatan="<?php echo $item->singkatan; ?>" >
													<?php echo $item->kode_cabang; ?> - <?php echo $item->nama_cabang; ?> 
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
									
								</td>
							</tr> -->
							<tr>
								<td style='width:40%' class='bg'><b>Sentra Kas:</b></td>
								<td>
									<select name='sentra_kas' id='sentra_kas' onchange="generateID();"
										style='width:100%'>
										<option value="Pilih Sentra Kas">Pilih Sentra Kas</option>
										<?php if (!empty($table_datasentrakas)): ?>
											<?php foreach ($table_datasentrakas as $item): ?>
												<?php if (isset($item->tipe) && strtolower($item->tipe) == 'cabang_pooling'): ?>
													<option value="<?php echo $item->kode_cabang; ?>"
														data-bank_name="<?php echo $item->nama_bank; ?>"
														data-singkatan="<?php echo $item->singkatan; ?>"
														data-tipe="<?php echo $item->tipe; ?>">
														<?php echo $item->kode_cabang; ?> - <?php echo $item->nama_cabang; ?>
													</option>
												<?php endif; ?>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot_id' id='depot_id' type='' style='width:100%'></td>
							</tr>

							<tr hidden="true">
								<td style='width:20%' class='bg'> <b> getservicer: </b> </td>
								<td> <input name='getservicer' id='getservicer' type='text' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:20%' class='bg'> <b> Merk: </b> </td>
								<td>
									<select name='merk' id='merk' style='width:100%' required>
										<option value="">Pilih Merk</option>
										<?php if (!empty($merk_brands)): ?>
											<?php foreach ($merk_brands as $brand): ?>
												<option value="<?php echo htmlspecialchars($brand, ENT_QUOTES, 'UTF-8'); ?>">
													<?php echo htmlspecialchars($brand, ENT_QUOTES, 'UTF-8'); ?>
												</option>
											<?php endforeach; ?>
										<?php endif; ?>
									</select>
								</td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'><b>Tipe Merk :</b></td>
								<td>
									<select name='tipe_merk' id='tipe_merk' style='width:100%'>
										<option value="">Pilih Tipe Merk</option>
										<?php if (!empty($table_datatipemerk)): ?>
											<?php foreach ($table_datatipemerk as $item):
												$brand_prefix = explode(' ', $item->tipe_merk, 2)[0];
												?>
												<option value="<?php echo htmlspecialchars($item->tipe_merk, ENT_QUOTES, 'UTF-8'); ?>"
													data-merk="<?php echo htmlspecialchars($brand_prefix, ENT_QUOTES, 'UTF-8'); ?>">
													<?php echo htmlspecialchars($item->tipe_merk, ENT_QUOTES, 'UTF-8'); ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>

								</td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Jenis Mesin: </b> </td>
								<td>
									<input name='jenis' id='jenis' type='' value='ATM' style='width:100%'>

								</td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Denom: </b> </td>
								<td>
									<select name='denom' id='denom' onchange="calculateMaxNominal()" style='width:100%'>
										<option value='100000'>100.000</option>
										<option value='50000'>50.000</option>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Lembar: </b> </td>
								<td> <input name='lembar' id='lembar' type='text' style='width:100%'
										onkeypress="return /[0-9]/.test(event.key)"
										oninput='if(this.value.length > 6) this.value = this.value.slice(0,6);calculateMaxNominal();this.value = formatNumberLembar(this.value);'>
								</td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Max Nominal: </b> </td>
								<td> <input name='max_nominal' id='max_nominal' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Alamat 1: </b> </td>
								<td> <input name='alamat1' id='alamat1' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:20%' class='bg'> <b> Alamat 2: </b> </td>
								<td> <input name='alamat2' id='alamat2' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Alamat 3: </b> </td>
								<td> <input name='alamat3' id='alamat3' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Kode Pos: </b> </td>
								<td> <input name='kode_pos' id='kode_pos' type='text' maxlength='5' style='width:100%'
										onkeypress="return /[0-9]/.test(event.key)"
										oninput="this.value = this.value.replace(/\D/g, '').slice(0, 5);"></td>
							</tr>



							<tr>
								<td style='width:20%' class='bg'> <b> Tanggal Registrasi: </b> </td>
								<td> <input name='date_status' id='date_status' type='date' style='width:100%'></td>
							</tr>


							<tr>
								<td style='width:20%' class='bg'> <b> Status: </b> </td>
								<td>
									<select name='status' id='status' style='width:100%'>
										<option value='AKTIF'>AKTIF</option>
										<option value='TIDAK AKTIF'>TIDAK AKTIF</option>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Id ATM Lama: </b> </td>
								<td> <input name='id_atm_lama' id='id_atm_lama' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Info 1: </b> </td>
								<td>
									<!-- <input name='info1' type='' style='width:100%'> -->
									<select name='info1' id='info1' style='width:100%'>
										<option value='ECP'>ECP</option>
										<option value='NON ECP'>NON ECP</option>
									</select>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Info 2: </b> </td>
								<td> <input name='info2' id='info2' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Info 3: </b> </td>
								<td> <input name='info3' id='info3' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Info 4: </b> </td>
								<td> <input name='info4' id='info4' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Info 5: </b> </td>
								<td> <input name='info5' id='info5' type='' style='width:100%'></td>
							</tr>






							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button class="btn btn-block btn-success btn-sm" type="submit">
										<i class="fa fa-save mx-1"></i> Save
									</button>
								</td>
							</tr>
						</table>

				</form>

			</div>


			<div class="modal-footer">


			</div>

		</div>
	</div>
</div>


<div class="modal fade" id="modal_mesin_history" tabindex="-1" aria-labelledby="modalMesinHistoryLabel" aria-hidden="true">
	<div class="modal-dialog modal-lg">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title" id="modalMesinHistoryLabel">History Ganti Mesin</h4>
				<button type="button" class="btn btn-block btn-danger btn-sm" aria-label="Close" onclick="closeMesinHistoryModal()">
					<i class="fa fa-times"></i>
				</button>
			</div>
			<div class="modal-body">
				<p><strong>Cashpoint ID:</strong> <span id="history_cashpoint_display"></span></p>
				<div class="table-responsive">
					<table class="table table-bordered table-sm">
						<thead>
							<tr>
								<th>ID</th>
								<th>Tipe Merk</th>
								<th>Merk</th>
								<th>Denom</th>
								<th>Status</th>
								<th>Start Date</th>
								<th>End Date</th>
							</tr>
						</thead>
						<tbody id="mesin_history_body">
							<tr><td colspan="7">Memuat...</td></tr>
						</tbody>
					</table>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary btn-sm" onclick="closeMesinHistoryModal()">Tutup</button>
			</div>
		</div>
	</div>
</div>




<div class="modal" id="modal_router1">
	<div class="modal-dialog">
		<div class="modal-content">

			<!-- Header Modal -->
			<div class="modal-header">
				<h4 class="modal-title">Tambah Sensor Router</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>

			<div class="modal-body">
				<div class="form-group">
					<label for="exampleFormControlInput1">Tag Sensor</label>
					<select class="form-control" id="tag_add_router" name="tag_add_router" required>
						<option Value="">Pilih</option>
						<?php foreach ($Tag_router as $tr) { ?>
							<option value="<?= $tr->tag ?>"><?php echo ($tr->tag); ?></option>
						<?php } ?>
					</select>
				</div>

				<div class="form-group">
					<label for="exampleFormControlInput1"> Nama Sensor</label>
					<input class='form-control' type='text' id="sensor_name_add_router" name="sensor_name_add_router"
						required>
				</div>

				<div class="form-group">
					<label for="exampleFormControlInput1"> OID</label>
					<input class='form-control' type='text' id="oid_add_router" name="oid_add_router" required>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
				<button type="button" onclick="onrouter()" class="btn btn-primary">Simpan</button>
			</div>
		</div>
	</div>
</div>
<script src="<?= base_url('assets/'); ?>js/select2.js"></script>


<script>

	$("#depot").select2({ dropdownParent: $("#modal_modem") });
	$("#bank").select2({ dropdownParent: $("#modal_modem") });
	$("#merk").select2({ dropdownParent: $("#modal_modem") });
	$("#sentra_kas").select2({ dropdownParent: $("#modal_modem") });
	$("#tipe_merk").select2({ dropdownParent: $("#modal_modem") });

	document.addEventListener("DOMContentLoaded", function () {
		var servicerSelect = document.getElementById("servicer");
		var depotSelect = document.getElementById("depot");
		if (servicerSelect && depotSelect) {
			var allDepotOptions = Array.from(depotSelect.options);
			function filterDepotByServicer(preserveValue) {
				var selectedServicer = servicerSelect.value;
				depotSelect.innerHTML = "";
				var defaultOpt = document.createElement("option");
				defaultOpt.value = "";
				defaultOpt.textContent = "Pilih Depot";
				depotSelect.appendChild(defaultOpt);
				allDepotOptions.forEach(function (opt) {
					if (!opt.value) {
						return;
					}
					if (opt.getAttribute("data-servicer") === selectedServicer) {
						depotSelect.appendChild(opt.cloneNode(true));
					}
				});
				if (depotSelect.options.length === 1) {
					var noOpt = document.createElement("option");
					noOpt.value = "";
					noOpt.textContent = "No depot available";
					depotSelect.appendChild(noOpt);
				} else if (preserveValue) {
					for (var i = 0; i < depotSelect.options.length; i++) {
						if (depotSelect.options[i].value === preserveValue) {
							depotSelect.options[i].selected = true;
							break;
						}
					}
				}
				$("#depot").trigger("change.select2");
			}
			servicerSelect.addEventListener("change", function () {
				filterDepotByServicer("");
				document.getElementById("depot_id").value = "";
			});
			filterDepotByServicer("");
		}

		var merkSelect = document.getElementById("merk");
		var tipeMerkSelect = document.getElementById("tipe_merk");
		if (merkSelect && tipeMerkSelect) {
			var allTipeMerkOptions = Array.from(tipeMerkSelect.options);
			function filterTipeMerkByMerk(preserveValue) {
				var selectedMerk = merkSelect.value;
				tipeMerkSelect.innerHTML = "";
				var defaultOpt = document.createElement("option");
				defaultOpt.value = "";
				defaultOpt.textContent = "Pilih Tipe Merk";
				tipeMerkSelect.appendChild(defaultOpt);
				allTipeMerkOptions.forEach(function (opt) {
					if (!opt.value) {
						return;
					}
					if (!selectedMerk || opt.getAttribute("data-merk") === selectedMerk) {
						tipeMerkSelect.appendChild(opt.cloneNode(true));
					}
				});
				if (tipeMerkSelect.options.length === 1) {
					var noOpt = document.createElement("option");
					noOpt.value = "";
					noOpt.textContent = "No tipe merk available";
					tipeMerkSelect.appendChild(noOpt);
				} else if (preserveValue) {
					for (var j = 0; j < tipeMerkSelect.options.length; j++) {
						if (tipeMerkSelect.options[j].value === preserveValue) {
							tipeMerkSelect.options[j].selected = true;
							break;
						}
					}
				}
				$("#tipe_merk").trigger("change.select2");
			}
			merkSelect.addEventListener("change", function () {
				filterTipeMerkByMerk("");
			});
			filterTipeMerkByMerk("");
		}
	});

	function generateID() {
		var select = document.getElementById('sentra_kas');
		var select2 = document.getElementById('depot');
		var depotInput = document.getElementById('depot_id');
		//	var depotNameInput = document.getElementById('nama_pjpur');
		//	var servicerInput = document.getElementById('pjpur');

		var selectedOption = select.options[select.selectedIndex];
		var selectedOption2 = select2.options[select2.selectedIndex];

		depotInput.value = (selectedOption2.getAttribute('data-depot') + "_" + selectedOption.getAttribute('data-singkatan'));
		//depotNameInput.value = (selectedOption2.getAttribute('data-depot_name')+" "+selectedOption.getAttribute('data-bank_name'));
		//servicerInput.value = selectedOption2.getAttribute('data-servicer');

	}

	function getServicer() {
		const select = document.getElementById('servicer');
		const gsInput = document.getElementById('getservicer');
		const selectedOption = select.options[select.selectedIndex];
		const servicerValue = selectedOption.getAttribute('data-servicer');
		$.ajax({
			url: 'Mastermesin', // Ganti dengan URL controller Anda
			type: 'POST',
			data: { servicer: servicerValue },
			success: function (response) {
				// Tindakan jika berhasil
				console.log("Data berhasil dikirim!");
				//  console.log(response); // Lihat respon dari controller
				console.log(servicerValue);
				location.reload(); // Refresh halaman
				// alert(servicer.value);

			},
			error: function () {
				// Tindakan jika ada error
				alert('Terjadi kesalahan saat mengirim data!');
			}
		});



	}

	// function getServicer() {
	//     const select = document.getElementById('servicer');
	//     const selectedOption = select.options[select.selectedIndex];
	//     const servicerValue = selectedOption.getAttribute('data-servicer');

	//     // Jika tidak ada servicer yang dipilih
	//     if (servicerValue === "Pilih Servicer") {
	//         return; // Tidak lanjut jika "Pilih Servicer" dipilih
	//     }

	//     $.ajax({
	//         url: 'Mastermesin/getDepotByServicer', // URL yang akan memanggil controller Anda untuk mengambil data depot
	//         type: 'POST',
	//         data: { servicer: servicerValue },
	//         success: function(response) {
	//             // Tindakan jika berhasil
	//             console.log("Data berhasil dikirim!");
	//             console.log(response); // Cek response dari controller

	//             // Asumsikan response adalah daftar depot
	//             const depotData = response.data; // Sesuaikan dengan struktur data response Anda

	//             // Bersihkan dropdown depot sebelumnya
	//             const depotSelect = document.getElementById('depot');
	//             depotSelect.innerHTML = '<option value="Pilih Depot">Pilih Depot</option>'; // Reset pilihan

	//             // Perbarui dropdown depot dengan data baru
	//             depotData.forEach(item => {
	//                 const option = document.createElement('option');
	//                 option.value = item.depot; // Sesuaikan dengan key yang tepat
	//                 option.text = `${item.depot} - ${item.depot_name}`; // Sesuaikan dengan key yang tepat
	//                 option.setAttribute('data-depot_name', item.depot_name);
	//                 depotSelect.appendChild(option);
	//             });
	//         },
	//         error: function() {
	//             // Tindakan jika ada error
	//             alert('Terjadi kesalahan saat mengirim data!');
	//         }
	//     });
	// }





	function validasiDepotID() {
		// Mengambil data dari PHP yang sudah dijadikan JSON
		var tableData = <?= json_encode($table_data) ?>;

		// Mengambil nilai input dari user
		var did = document.getElementById('depot_id').value || '';
		console.log('did :>> ', did);



		// Validasi jika salah satu input kosong
		if (!did) {
			Swal.fire({
				title: "Validasi gagal",
				text: "Pastikan semua input terisi!",
				icon: "warning",
				confirmButtonText: "Close",
			});
			return;
		}

		// Mengecek apakah tidI dan odI sudah ada di tableData
		var isExists = tableData.some(item => item.depot_id === did);


		if (isExists) {
			Swal.fire({
				title: "Validasi gagal",
				text: "Duplicate Depot ID yang sama!",
				icon: "warning",
				confirmButtonText: "Close",
			}).then((result) => {
				if (result.isConfirmed) {
					document.getElementById('depot_id').value = "";
					document.getElementById('nama_pjpur').value = "";
					document.getElementById('pjpur').value = "";
					//  window.onload = function() {
					// 	document.getElementById('depot_id').value = ""; 
					// };
				} else {
					return false;
				}
			});
		}
	}
</script>
<script type="text/javascript">
	var MESIN_VIEW_URL = <?= json_encode($mesinViewUrl) ?>;
	var MESIN_EDIT_URL = <?= json_encode($mesinEditUrl) ?>;
	var MESIN_HISTORY_URL = <?= json_encode(base_url('Mastermesin/history')) ?>;

	function closeMesinHistoryModal() {
		var modalEl = document.getElementById('modal_mesin_history');
		if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
			var instance = bootstrap.Modal.getInstance(modalEl);
			if (instance) {
				instance.hide();
			}
		}
	}

	function openMesinHistory(btn) {
		var cpId = btn.getAttribute('data-cashpoint-id');
		if (!cpId) {
			return;
		}
		document.getElementById('history_cashpoint_display').textContent = cpId;
		var tbody = document.getElementById('mesin_history_body');
		tbody.innerHTML = '<tr><td colspan="7">Memuat...</td></tr>';

		var modalEl = document.getElementById('modal_mesin_history');
		if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
			bootstrap.Modal.getOrCreateInstance(modalEl).show();
		}

		var formData = new FormData();
		formData.append('cashpoint_id', cpId);

		fetch(MESIN_HISTORY_URL, { method: 'POST', body: formData })
			.then(function (response) { return response.json(); })
			.then(function (res) {
				if (res.status !== 'success' || !res.data || res.data.length === 0) {
					tbody.innerHTML = '<tr><td colspan="7">Tidak ada riwayat ganti mesin</td></tr>';
					return;
				}
				var html = '';
				res.data.forEach(function (row) {
					var denomVal = parseInt(row.denom, 10);
					var denomDisplay = isNaN(denomVal) ? (row.denom || '-') : formatNumber(denomVal);
					html += '<tr>' +
						'<td>' + (row.id || '') + '</td>' +
						'<td>' + (row.tipe_merk || '') + '</td>' +
						'<td>' + (row.merk || '') + '</td>' +
						'<td>' + denomDisplay + '</td>' +
						'<td>' + (row.status || '') + '</td>' +
						'<td>' + (row.start_date || row.date_status || '-') + '</td>' +
						'<td>' + (row.end_date || '-') + '</td>' +
						'</tr>';
				});
				tbody.innerHTML = html;
			})
			.catch(function () {
				tbody.innerHTML = '<tr><td colspan="7">Gagal memuat riwayat ganti mesin</td></tr>';
			});
	}

	function mesinDetailUrl(cashpointId) {
		return MESIN_VIEW_URL + '?cashpoint_id=' + encodeURIComponent(cashpointId);
	}

	function mesinEditUrl(cashpointId) {
		return MESIN_EDIT_URL + '?cashpoint_id=' + encodeURIComponent(cashpointId);
	}

	// Event delegation: simpleDatatables re-render tabel
	document.addEventListener('click', function (e) {
		var detailBtn = e.target.closest('.btn-mesin-detail');
		if (detailBtn) {
			var cpId = detailBtn.getAttribute('data-cashpoint-id');
			if (cpId) {
				e.preventDefault();
				e.stopPropagation();
				window.location.href = mesinDetailUrl(cpId);
			}
			return;
		}

		var editBtn = e.target.closest('.btn-mesin-edit');
		if (editBtn) {
			var cpIdEdit = editBtn.getAttribute('data-cashpoint-id');
			if (cpIdEdit) {
				e.preventDefault();
				e.stopPropagation();
				Swal.fire({
					title: "Apakah Anda Yakin Ingin Mengedit Ini?",
					showCancelButton: true,
					confirmButtonText: "Yes",
					cancelButtonText: "No",
					icon: "question"
				}).then(function (result) {
					if (result.isConfirmed) {
						window.location.href = mesinEditUrl(cpIdEdit);
					}
				});
			}
			return;
		}

		var historyBtn = e.target.closest('.btn-mesin-history');
		if (historyBtn) {
			e.preventDefault();
			e.stopPropagation();
			openMesinHistory(historyBtn);
		}
	});

	function confirmDelete(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Apakah Anda Yakin Ingin Menghapus Ini?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
	}
	function confirmEdit(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Apakah Anda Yakin Ingin Mengedit Ini?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
		return false;
	}
	function confirmInsert(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Apakah Anda Yakin Ingin Menambahkan Data Ini?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
	}
</script>

<script type="text/javascript">
	function calculateMaxNominal() {
		// Get the value of denom
		var denom = unformatNumber(document.querySelector('select[name="denom"]').value);
		// Get the value of lembar
		var lembar = unformatNumber(document.querySelector('input[name="lembar"]').value);
		// Calculate max_nominal
		console.log(lembar);
		var max_nominal = BigInt(denom * lembar);
		// Set the value of max_nominal input field
		document.querySelector('input[name="max_nominal"]').value = formatNumber(max_nominal);
	}
	
	function limitLembar(el) {
    // hapus titik
    let v = el.value.replace(/\./g, '');

    // jika bukan angka, kosongkan
    if (isNaN(v)) v = '';

    // batasi maksimal 8000
    if (parseInt(v) > 8000) v = 8000;

    // format angka (1.000, 8.000)
    el.value = v.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
}

	function cp() {
		// Get the value of denom
		var cs = document.getElementById('cashpoint_suffix').value;
		var kb = document.getElementById('kb').value;
		// Set the value of max_nominal input field
		document.getElementById('cashpoint_id').value = kb + cs;
	}
</script>

<script src="<?= base_url('assets/'); ?>js/jquery.validate.js"></script>
<script>

	function formatNumber(num) {
		if (num === null || num === undefined || num === "") {
			return ""; // Handle cases where data-denom might be empty or missing.
		}

		num = num.toString().replace(/\./g, ''); // Remove existing periods
		return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
	}


	// Function to unformat the number (remove commas) if needed for later processing
	function unformatNumber(numberString) {

		numberString = Number(numberString.replace(/\D/g, ''))

		return numberString;
	}

	function formatNumberLembar(num) {
		if (num === null || num === undefined || num === "") {
			return ""; // Handle cases where data-denom might be empty or missing.
		}

		num = num.toString().replace(/\./g, ''); // Remove existing periods
		return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
	}



	$(document).ready(function ($) {
		$('#submitForm').validate({ // initialize the plugin
			errorClass: "invalid",
			rules: {
				cashpoint_id: {
					required: true,
				},
				cashpoint_name: {
					required: true,
				},
				servicer: {
					required: true,
				},
				depot: {
					required: true,
				},
				bank: {
					required: true,
				},
				sentra_kas: {
					required: true,
				},
				depot_id: {
					required: true,
				},
				merk: {
					required: true,
				},
				tipe_merk: {
					required: true,
				},
				jenis: {
					required: true,
				},
				denom: {
					required: true,
				},
				lembar: {
					required: true,
				},
				max_nominal: {
					required: true,
				},
				alamat1: {
					required: true,
				},
				alamat2: {
					required: true,
				},
				alamat3: {
					required: true,
				},
				kode_pos: {
					required: true,
					digits: true,
					minlength: 5,
					maxlength: 5,
				},
				date_status: {
					required: true,
				},
				status: {
					required: true,
				},
				id_atm_lama: {
					required: true,
				}
			},
			messages: {
				cashpoint_id: {
					required: "Mohon isi Cahpoint ID!",
				},
				cashpoint_name: {
					required: "Mohon Isi Nama Cashpoint!",

				},
				servicer: {
					required: "Mohon Isi Servicer!",
				},
				depot: {
					required: "Mohon Pilih Depot!",
				},
				bank: {
					required: "Mohon isi Kode Bank!",
				},
				sentra_kas: {
					required: "Mohon pilih Sentra kas!",
				},
				depot_id: {
					required: "Mohon isi Depot ID!",
				},
				merk: {
					required: "Mohon isi Merk!",
				},
				tipe_merk: {
					required: "Mohon pilih Tipe Merk!",
				},
				jenis: {
					required: "Mohon isi Jenis!",
				},
				denom: {
					required: "Mohon pilih Denom!",
				},
				lembar: {
					required: "Mohon isi Lembar!",
				},
				max_nominal: {
					required: "Mohon isi Max Nominal!",
				},
				alamat1: {
					required: "Mohon isi Alamat 1!",
				},
				alamat2: {
					required: "Mohon isi Alamat 2!",
				},
				alamat3: {
					required: "Mohon isi Alamat 3!",
				},
				kode_pos: {
					required: "Mohon isi Kode Pos!",
					digits: "Kode pos harus angka!",
					minlength: "Kode pos harus 5 digit!",
					maxlength: "Kode pos harus 5 digit!",
				},
				date_status: {
					required: "Mohon isi Tanggal Registrasi!",
				},
				status: {
					required: "Mohon pilih Status!",
				},
				id_atm_lama: {
					required: "Mohon isi Id ATM Lama!",
				}
			},
			submitHandler: function (form) {
				confirmInsertJQ(form);
				return false;
			}
		});
	});

	var tableData = <?= json_encode($table_data) ?>;
	function valCP() {
		const dep = document.getElementById('cashpoint_id').value.trim();

		// Jika nilai kosong, tidak perlu validasi
		if (!dep) {
			return;
		}

		// Jika tableData kosong, lewati validasi
		if (!tableData || tableData.length === 0) {
			return;
		}

		// Validasi tanpa membedakan besar-kecil huruf
		const isExist = tableData.some(item =>
			item.cashpoint_id && item.cashpoint_id.toLowerCase() === dep.toLowerCase()
		);

		if (isExist) {
			Swal.fire({
				title: "Validasi gagal",
				text: "Data yang diinput sudah ada di tabel (huruf besar/kecil dianggap sama)!",
				icon: "warning",
				confirmButtonText: "Close",
			}).then((result) => {
				if (result.isConfirmed) {
					document.getElementById('cashpoint_id').value = "";
				}
			});
		}
	}
</script>




</body>