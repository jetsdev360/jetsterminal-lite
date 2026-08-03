<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>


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

	.ui-timepicker-container {
		z-index: 1151 !important;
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
</style>
<?php

$dt = json_decode($list);
$table_data = $dt->data;

$dt2 = json_decode($cif);
$table_data2 = $dt2->data;

$dtpjpur = json_decode($pjpur);
$table_datapjpur = $dtpjpur->data;

$dtbank = json_decode($bank);
$table_databank = $dtbank->data;

?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">CIF Cash Delivery</h2>

						</div>
						<div class="d-flex gap-2">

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
							<th>CASHPOINT NAME</th>
							<th>NOMOR SPK</th>
							<th>DEPOT ID</th>
							<th>NAMA PJPUR</th>
							<th>REKENING DEBET</th>
							<th>NAMA BANK</th>
							<th>
								<center>ACTION<center>
							</th>

						</tr>
					</thead>



					<tbody>

						<?php
						foreach ($table_data as $d) {
							$deliveryData = base64url_encode($d->cashp_id . "__JETS__" . $d->no_spk);
							echo "<tr>        
									<td>$d->cashp_id</td>
									<td>$d->sub_corporate_name</td>
									<td>$d->no_spk</td>            
									<td>$d->pjpur</td>
									<td>$d->nama_pjpur</td>
									<td>$d->rekening_debet</td>
									<td>$d->bank_nasabah</td>
									<td>
									<center>
											<table>
											<tr>
											<td> 
											<form action='Formcashdelivery/view' method='POST' onsubmit='' style='display: inline;'>
											<input name='cashp_id' type='hidden' value='$deliveryData'>
											<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
											</form>
											</td>
											<td> 
											<form action='Formcashdelivery/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
											<input name='cashp_id' type='hidden' value='$deliveryData'>
											<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
											</form>
											</td>
											<td>	
											<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
											<input name='delete' type='hidden' value='true'>
											<input name='cashp_id' type='hidden' value='$deliveryData'>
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
					<h4 class="modal-title">Tambah CIF Cash Delivery</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<tr>
								<td style='width:40%' class='bg'> <b> Cashpoint Id: </b> </td>
								<td>
									<select name="cashp_id" id="cashp_id" style='width:100%' onchange="updateCashpId()">
										<option value="">Pilih Cashpoint ID</option>
										<?php if (!empty($table_data2)): ?>
											<?php foreach ($table_data2 as $item): ?>
												<option value="<?php echo $item->cashp_id; ?>"
													data-sub_corporate_name="<?php echo $item->cashpoint_name; ?>">
													<?php echo $item->cashp_id; ?> - <?php echo $item->cashpoint_name; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>


								</td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Cashpoint Name: </b> </td>
								<td> <input name='sub_corporate_name' id='sub_corporate_name' type='' style='width:100%'
										readonly></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> No SPK: </b> </td>
								<td> <input name='no_spk' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Tanggal SPK: </b> </td>
								<td> <input name='tanggal_spk' id='tanggal_spk' type='date' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Expired Date: </b> </td>
								<td> <input name='expired_date' id='expired_date' type='date' style='width:100%'></td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> PJPUR: </b> </td>
								<td>
									<select name="pjpur" id="pjpur" style='width:100%' onchange="updatePJPUR()">
										<option value="">Pilih PJPUR</option>
										<?php if (!empty($table_datapjpur)): ?>
											<?php foreach ($table_datapjpur as $item): ?>
												<option value="<?php echo $item->pjpur; ?>"
													data-nama_pjpur="<?php echo $item->nama_pjpur; ?>"
													data-depot_id="<?php echo $item->depot_id; ?>"
													data-email_pjpur="<?php echo $item->email; ?>">
													<?php echo $item->pjpur; ?> - <?php echo $item->nama_pjpur; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama PJPUR: </b> </td>
								<td> <input id='nama_pjpur' name='nama_pjpur' type='' style='width:100%'></td>
								<td> <input id='depot_id' name='depot_id' type='hidden' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Email PJPUR: </b> </td>
								<td> <input id='email_pjpur' name='email_pjpur' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Waktu Layanan Hari Kerja: </b> </td>
								<td>
									<label><input type="radio" name="wl_hari_kerja" value="Y" checked> Ya</label>
									<label><input type="radio" name="wl_hari_kerja" value="T"> Tidak</label>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Waktu Layanan Hari Libur: </b> </td>
								<td>
									<label><input type="radio" name="wl_hari_libur" value="Y" checked> Ya</label>
									<label><input type="radio" name="wl_hari_libur" value="T"> Tidak</label>
								</td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Waktu Layanan Sabtu Minggu: </b> </td>
								<td>
									<label><input type="radio" name="wl_sabtu_minggu" value="Y" checked> Ya</label>
									<label><input type="radio" name="wl_sabtu_minggu" value="T"> Tidak</label>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Tarif: </b> </td>
								<td> <input name='tarif' id='tarif' type='text' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Pembebanan Invoice: </b> </td>
								<td>
									<input type='text' id='pembebanan_invoice' name='pembebanan_invoice'
										style='width:90%'>
									<span>%</span>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Limit Cash Pick_Up: </b> </td>
								<td> <input name='limit_cash_pick_up' id='limit_cash_pick_up' type='text'
										style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Vaulting PJPUR: </b> </td>
								<td>
									<label><input type="radio" name="vaulting_pjpur" value="Y" checked> Ya</label>
									<label><input type="radio" name="vaulting_pjpur" value="T"> Tidak</label>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Bank Nasabah: </b> </td>
								<td>
									<select name="bank_nasabah" id="bank_nasabah" style='width:100%'
										onchange="updateBANK()">
										<option value="">Pilih Bank Nasabah</option>
										<?php if (!empty($table_databank)): ?>
											<?php foreach ($table_databank as $item): ?>
												<option value="<?php echo $item->singkatan; ?>"
													data-kode_cabang="<?php echo $item->kode_cabang; ?>"
													data-nama_cabang="<?php echo $item->nama_cabang; ?>"
													data-email_bank="<?php echo $item->email; ?>">
													<?php echo $item->singkatan; ?> - <?php echo $item->nama_bank; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Rekening Debet: </b> </td>
								<td> <input name='rekening_debet' type='number' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Kode Cabang: </b> </td>
								<td> <input id='kode_cabang' name='kode_cabang' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama Cabang: </b> </td>
								<td> <input id='nama_cabang' name='nama_cabang' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Email Bank: </b> </td>
								<td> <input id='email_bank' name='email_bank' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style="width: 30%; !important" class='bg'> <b> Batas Jam Operasional: </b> </td>
								<td style="width: 70%;">
									<input style="width: 35%" class="timepicker" name='batas_jam_operasional' />
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Email Bank: </b> </td>
								<td> <input id='email_bank' name='email_bank' type='' style='width:100%'></td>
							</tr>

							



							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button class="btn btn-block btn-success btn-sm" type="button" onclick="addUser()">
										<i class="fa fa-save"></i> Save
									</button>
								</td>
							</tr>
						</table>

				</form>

				<script>

					function addUser() {
						document.getElementById('submitForm').submit();
					}

				</script>

			</div>


			<div class="modal-footer">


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



<script>/*
function showModal() {
var tagSensor = document.getElementById('tag_add_modem').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value=''; 
var nilaiOID = document.getElementById('oid_add_modem').value=''; 
$('#modal_modem').modal('show');
}
function showModal1() {
var tagSensor = document.getElementById('tag_add_router').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value=''; 
var nilaiOID = document.getElementById('oid_add_router').value=''; 
$('#modal_router1').modal('show');
}*/
</script>


<script>
	function onmodem() {
		$('#modal_modem').modal('hide');
		var tagSensor = document.getElementById('tag_add_modem').value;
		var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value;
		var nilaiOID = document.getElementById('oid_add_modem').value;
		var tbody = $('#b');
		event.preventDefault();
		$('<tr class="added-container1">' +
			'<td>' +
			'<input type="text" class="form-control" name="tag_sensorm[]" value="' + tagSensor + '" hidden>' +
			'' + tagSensor + '</td>' +
			'<td>' +
			'<input type="text" class="form-control" name="nsensorm[]" value="' + nilaiNamaSensor + '" hidden>' +
			'' + nilaiNamaSensor + '</td>' +
			'<td>' +
			'<input type="text" class="form-control" name="oidm[]" value="' + nilaiOID + '" hidden>' +
			'' + nilaiOID + '</td>' +
			'<td>' +
			'<button class="btn btn-danger remove-button">x</button>' +
			'</td>' +
			'</tr>').appendTo(tbody);

		var tagSensor = document.getElementById('tag_add_modem').value = '';
		var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value = '';
		var nilaiOID = document.getElementById('oid_add_modem').value = '';
	}

	$('body').on('click', '.remove-button', function () {
		$(this).closest('.added-container1').remove();
	});


	function onrouter() {
		$('#modal_router1').modal('hide');
		var tagSensor = document.getElementById('tag_add_router').value;
		var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value;
		var nilaiOID = document.getElementById('oid_add_router').value;
		var tbody = $('#c');
		event.preventDefault();
		$('<tr class="added-container">' +
			'<td>' +
			'<input type="text" class="form-control" name="tag_sensorr[]" value="' + tagSensor + '" hidden>' +
			'' + tagSensor + '</td>' +
			'<td>' +
			'<input type="text" class="form-control" name="nsensorr[]" value="' + nilaiNamaSensor + '" hidden>' +
			'' + nilaiNamaSensor + '</td>' +
			'<td>' +
			'<input type="text" class="form-control" name="oidr[]" value="' + nilaiOID + '" hidden>' +
			'' + nilaiOID + '</td>' +
			'<td>' +
			'<button class="btn btn-danger remove-button1">x</button>' +
			'</td>' +
			'</tr>').appendTo(tbody);

		var tagSensor = document.getElementById('tag_add_router').value = '';
		var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value = '';
		var nilaiOID = document.getElementById('oid_add_router').value = '';
	}

	$('body').on('click', '.remove-button1', function () {
		$(this).closest('.added-container').remove();
	});
/*
function onrouter1() {
var tambahkotak1 = $('#c');
event.preventDefault();

$('<div id="e" class="added-container">' +
'<div class="form-group col-md-3">' +
'<label for="exampleFormControlInput1">Tag Sensor</label>' +
'<select  class="form-control" id="tag_sensorr[]" name="tag_sensorr[]"  required>'+
'<option Value = "">Pilih</option>'+
'<?php foreach ($Tag_router as $tr) { ?>'+
		'<option value="<?= $tr->tag ?>"><?php echo ($tr->tag); ?></option>' +
			'<?php } ?>' +
		'</select>' +
		'</div>' +
		'<div class="form-group col-md-3">' +
		'<label for="exampleFormControlInput1">Nama Sensor</label>' +
		'<input type="text" class="form-control" id="nsensorr[]" name="nsensorr[]">' +
		'</div>' +
		'<div class="form-group col-md-3">' +
		'<label for="exampleFormControlInput1">OID</label>' +
		'<input type="text" class="form-control" id="oidr[]" name="oidr[]">' +
		'</div>' +
		'<div class="form-group col-md-3">' +
		'<button class="btn btn-danger remove-button1" style="height:35px; width:35px; float:right;">x</button>' +
		'</div>' +
		'</div>').appendTo(tambahkotak1);
}

	$('body').on('click', '.remove-button1', function () {
		$(this).closest('.added-container').remove();
	});*/
</script>
<script src="<?= base_url('assets/'); ?>js/select2.js"></script>
<script src="<?= base_url('assets/'); ?>js/kasmasuk.js"></script>
<script>
	function updateCashpId() {
		var select = document.getElementById('cashp_id');
		var ncInput = document.getElementById('sub_corporate_name');
		var selectedOption = select.options[select.selectedIndex];
		ncInput.value = selectedOption.getAttribute('data-sub_corporate_name');
	}
	function updatePJPUR() {
		var select = document.getElementById('pjpur');
		var namapjpurInput = document.getElementById('nama_pjpur');
		var depotid = document.getElementById('depot_id');
		var emailpjpurInput = document.getElementById('email_pjpur');
		var selectedOption = select.options[select.selectedIndex];
		namapjpurInput.value = selectedOption.getAttribute('data-nama_pjpur');
		emailpjpurInput.value = selectedOption.getAttribute('data-email_pjpur');
		depotid.value = selectedOption.getAttribute('data-depot_id');
	}
	function updateBANK() {
		var select = document.getElementById('bank_nasabah');
		var kodecabangInput = document.getElementById('kode_cabang');
		var namacabangInput = document.getElementById('nama_cabang');
		var emailbankInput = document.getElementById('email_bank');
		var selectedOption = select.options[select.selectedIndex];
		kodecabangInput.value = selectedOption.getAttribute('data-kode_cabang');
		namacabangInput.value = selectedOption.getAttribute('data-nama_cabang');
		emailbankInput.value = selectedOption.getAttribute('data-email_bank');
	}
	$("#cashp_id").select2({
		dropdownParent: $("#modal_modem")
	});
	$("#bank_nasabah").select2({
		dropdownParent: $("#modal_modem")
	});
	$("#pjpur").select2({
		dropdownParent: $("#modal_modem")
	});

</script>
<script type="text/javascript">
	function confirmDelete(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Delete This?",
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
			title: "Are You Sure Want to Edit This?",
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

<script>
	// JavaScript to set current date as the default value
	document.addEventListener('DOMContentLoaded', function () {
		const today = new Date().toISOString().split('T')[0];
		document.getElementById('tanggal_spk').value = today;
	});
</script>

<script>
	// JavaScript to set current date as the default value
	document.addEventListener('DOMContentLoaded', function () {
		const today = new Date().toISOString().split('T')[0];
		document.getElementById('expired_date').value = today;
	});
</script>
<script>
	document.addEventListener('DOMContentLoaded', function () {
		// Get the select and input elements
		var cashpIdSelect = document.getElementById('cashp_id');
		var subCorporateNameInput = document.getElementById('sub_corporate_name');

		// Add an event listener for the change event on the select element
		cashpIdSelect.addEventListener('change', function () {
			// Get the selected option
			var selectedOption = cashpIdSelect.options[cashpIdSelect.selectedIndex];

			// Get the data-sub-corporate-name attribute from the selected option
			var subCorporateName = selectedOption.getAttribute('data-sub-corporate-name');

			// Set the value of the input field
			subCorporateNameInput.value = subCorporateName || '';
		});
	});
</script>

<script>
	function validateLength(input) {
		const value = input.value;
		if (value.length > 3) { // Adjust based on your maximum length
			input.value = value.slice(0, 3);
		}
	}
	$(document).ready(function () {
		$('.timepicker').timepicker({
			timeFormat: 'H:mm',
			interval: 10,
			minTime: '6',
			maxTime: '23am',
			defaultTime: '15',
			startTime: '6',
			dynamic: false,
			dropdown: true,
			scrollbar: true,
			template: 'modal'
		})
	});
	$('#tarif').on('input', function () {
		// do something

		var now = $(this).val().replaceAll(".", "");
		// alert(now);
		if (isNaN(now)) {
			generateSwal("Mohon Masukan Angka!");
			$(this).val("");
		} else {
			var wd = numberWithDot(now);
			$(this).val(wd);
		}
	});
	$('#limit_cash_pick_up').on('input', function () {
		// do something

		var now = $(this).val().replaceAll(".", "");
		if (isNaN(now)) {
			generateSwal("Mohon Masukan Angka!");
			$(this).val("");
		} else {
			var wd = numberWithDot(now);
			$(this).val(wd);
		}
	});
	$('#pembebanan_invoice').on('input', function () {
		// do something

		var nows = $(this).val().replaceAll(".", "");
		// alert(nows);
		if (isNaN(nows)) {
			generateSwal("Mohon Masukan Angka!");
			$(this).val(0);
		} else if (nows > 100) {
			generateSwal("Tidak Boleh Lebih Dari 100%");
			$(this).val(0);
		}
	});
</script>
