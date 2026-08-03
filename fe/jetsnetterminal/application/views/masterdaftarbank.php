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

?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master Daftar Bank</h2>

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

							<th>KODE BANK</th>
							<th>NAMA BANK</th>
							<th>KODE KLIRING</th>
							<th>
								<center>ACTION<center>
							</th>
						</tr>
					</thead>



					<tbody>

						<?php
						foreach ($table_data as $d) {
							$masterBankEdit = base64url_encode($d->kode_bank . "__JETS__" . $d->kode_kliring);
							$token_name = $this->security->get_csrf_token_name();
							$token_value = $this->security->get_csrf_hash();
							echo "<tr>        
								<td>$d->kode_bank</td>
								<td>$d->nama_bank</td>            
								<td>$d->kode_kliring</td>
								<td>
								<center>
										<table>
										<tr>
										<td> 
										<form action='MasterDaftarbank/view' method='POST' onsubmit='' style='display: inline;'>
										<input name='kode_bank' type='hidden' value='$d->kode_bank'>
										<input type='hidden' name='$token_name' value='$token_value' style='display: none'>
										<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
										</form>
										</td>
										<td> 
										<form action='MasterDaftarbank/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
										<input name='kode_bank' type='hidden' value='$d->kode_bank'>
										<input type='hidden' name='$token_name' value='$token_value' style='display: none'>
										<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
										</form>
										</td>
										<td>	
										<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
										<input name='delete' type='hidden' value='true'>
										<input name='kode_bank' type='hidden' value='$d->kode_bank'>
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
					<h4 class="modal-title">Tambah Bank</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='<?= base_url("MasterDaftarbank/add") ?>' id='submitForm' method='POST'
					enctype="multipart/form-data">
					<input type='hidden' name='add' value='true'>
					<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>"
						value="<?= $this->security->get_csrf_hash(); ?>" style="display: none">
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<!-- <tr>
								<td style='width:40%' class='bg'> <b> Kode Bank: </b> </td>
								<td> <input name='kode_bank' id='kode_bank' type='' style='width:100%' value="<?= $this->session->userdata('kode_bank') ?>" readonly></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama Bank: </b> </td>
								<td> <input name='nama_bank' id='nama_bank' type='' style='width:100%' value="<?= $this->session->userdata('nama_bank') ?>" readonly></td>
							</tr> -->
							<tr>
								<td style='width:40%' class='bg'> <b> Kode Bank: </b> </td>
								<td> <input name='kode_bank' id='kode_bank' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama Bank: </b> </td>
								<td> <input name='nama_bank' id='nama_bank' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Kode Kliring: </b> </td>
								<td> <input name='kode_kliring' id='kode_kliring' type='' style='width:100%'
										maxlength="5"></td>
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
	function confirmInsert(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Add This Data?",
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

<script src="<?= base_url('assets/'); ?>js/jquery.validate.js"></script>
<script>
	$(document).ready(function ($) {
		$('#submitForm').validate({ // initialize the plugin
			errorClass: "invalid",
			rules: {
				kode_bank: {
					required: true,
				},
				nama_bank: {
					required: true,
				},
				kode_cabang: {
					required: true,
				},
				nama_cabang: {
					required: true,
				},
				singkatan: {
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
				},
				telepon: {
					required: true,
				},
				email: {
					required: true,
				},
				tipe: {
					required: true,
				}
			},
			messages: {
				kode_bank: {
					required: "Mohon isi Kode Bank!",
				},
				nama_bank: {
					required: "Mohon Isi Nama Bank!",

				},
				kode_cabang: {
					required: "Mohon Isi Kode Cabang!",
				},
				nama_cabang: {
					required: "Mohon Isi Nama Cabang!",
				},
				singkatan: {
					required: "Mohon isi Singkatan!",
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
				},
				telepon: {
					required: "Mohon isi Telepon!",
				},
				email: {
					required: "Mohon isi Email!",
				},
				tipe: {
					required: "Mohon Pilih Tipe!",
				}
			},
			submitHandler: function (form) {
				confirmInsertJQ(form);
				return false;
			}
		});
	});
</script>



</body>