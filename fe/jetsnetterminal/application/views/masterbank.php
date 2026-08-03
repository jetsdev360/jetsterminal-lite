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

$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');

?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master Bank</h2>

						</div>
						<div class="d-flex gap-2">
                            <?php if (strtolower($posisi) == "jalin" && strtolower($status_ps) != "scc" && strtolower($status_ps) != "ops" && strtolower($status_ps) != "sec"): ?>
							<button type="button" class='btn btn-block btn-success btn-sm' title='Add'
								onclick="openAddBankModal()">Add
								<i class='fa fa-plus'></i>
							</button>
							<?php endif;?>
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
							<th>KODE CABANG</th>
							<th>NAMA CABANG</th>
							<th>SINGKATAN</th>
							<th>ALAMAT 1</th>
							<th>ALAMAT 2</th>
							<th>KODE POS</th>
							<th>TELEPON</th>
							<th>TIPE</th>
							<th>
								<center>ACTION<center>
							</th>
						</tr>
					</thead>

					<tbody>

						<?php
						foreach ($table_data as $d) {
							$masterBankEdit = base64url_encode($d->kode_bank . "__JETS__" . $d->kode_cabang);
							$token_name = $this->security->get_csrf_token_name();
							$token_value = $this->security->get_csrf_hash();
							echo "<tr>        
<td>$d->kode_bank</td>
<td>$d->nama_bank</td>            
<td>$d->kode_cabang</td>
<td>$d->nama_cabang</td>
<td>$d->singkatan</td>
<td>$d->alamat1</td>
<td>$d->alamat2</td>
<td>$d->kode_pos</td>
<td>$d->telepon</td>
<td>$d->tipe</td>
<td>
<center>
		<table>
		<tr>
		<td> 
		<form action='Masterbank/view' method='POST' onsubmit='' style='display: inline;'>
		<input name='id' type='hidden' value='$d->id'>
		<input type='hidden' name='$token_name' value='$token_value' style='display: none'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>
		";

		if (strtolower($posisi) == "jalin" && strtolower($status_ps) != "scc" && strtolower($status_ps) != "ops" && strtolower($status_ps) != "sec"){
			echo "
		<td> 
		<form action='Masterbank/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='id' type='hidden' value='$d->id'>
		<input type='hidden' name='$token_name' value='$token_value' style='display: none'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
		<input name='delete' type='hidden' value='true'>
		<input name='id' type='hidden' value='$d->id'>
		<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
		</form>
		</td>
		";
		}
		echo "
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
					<button type="button" class="btn btn-block btn-danger btn-sm" aria-label="Close"
						onclick="closeAddBankModal()">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='<?=base_url("Masterbank/add")?>' id='submitForm'  method='POST' enctype="multipart/form-data">
					<input type='hidden' name='add' value='true'>
					<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" style="display: none">
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<!-- <tr>
								<td style='width:40%' class='bg'> <b> Kode Bank: </b> </td>
								<td> <input name='kode_bank' id='kode_bank' type='' style='width:100%' value="<?=$this->session->userdata('kode_bank')?>" readonly></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama Bank: </b> </td>
								<td> <input name='nama_bank' id='nama_bank' type='' style='width:100%' value="<?=$this->session->userdata('nama_bank')?>" readonly></td>
							</tr> -->
							<tr>
								<td style='width:40%' class='bg'> <b> Kode Bank: </b> </td>
								<td> <input name='kode_bank' id='kode_bank' type='' style='width:100%' ></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama Bank: </b> </td>
								<td> <input name='nama_bank' id='nama_bank' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Kode Cabang: </b> </td>
								<td> <input name='kode_cabang' id='kode_cabang'  type='' style='width:100%' maxlength="5"></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama Cabang: </b> </td>
								<td> <input name='nama_cabang' id='nama_cabang' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Singkatan: </b> </td>
								<td> <input name='singkatan' id='singkatan' type='' style='width:100%' maxlength="20"></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 1: </b> </td>
								<td> <input name='alamat1' id='alamat1' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 2: </b> </td>
								<td> <input name='alamat2'  id='alamat2' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 3: </b> </td>
								<td> <input name='alamat3' id='alamat3' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Kode Pos: </b> </td>
								<td> <input name='kode_pos' id='kode_pos' type='text' style='width:100%' maxlength="5"
										onkeypress="return /[0-9]/.test(event.key)"
										oninput="this.value = this.value.replace(/\D/g, '').slice(0, 5);"></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Telepon: </b> </td>
								<td> <input name='telepon' id='telepon' type='text' style='width:100%' maxlength="15"
										onkeypress="return /[0-9+]/.test(event.key)"
										oninput="this.value = this.value.replace(/[^\d+]/g, '').slice(0, 15);"></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Email: </b> </td>
								<td> <input name='email' id='email' type='email' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Tipe: </b> </td>
								<td>
									<select name='tipe'  id='tipe' onchange="valBank()">
													<option value=''>Pilih Tipe</option>
													<option value='cabang'>Cabang</option>
													<option value='cabang_pooling'>Cabang Pooling</option>
													<option value='rcom'>RCOM</option>
													<option value='non_rcom'>Non RCOM</option>
									</select>
					</td>
							</tr>


							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button class="btn btn-block btn-success btn-sm" type="submit" id="btnSubmit">
										<i class="fa fa-save mx-1"></i> Save
									</button>
								</td>
							</tr>
						</table>

				</form>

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
	$.validator.addMethod('phoneDigits', function (value, element) {
		var tel = (value || '').replace(/[\s\-()]/g, '');
		var digits = tel.startsWith('+') ? tel.slice(1) : tel;
		return this.optional(element) || (/^\d+$/.test(digits) && digits.length >= 8 && digits.length <= 15);
	}, 'Telepon harus berupa angka (8-15 digit)');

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
				nama_cabang:{
					required: true,
				},
				singkatan:{
					required: true,
				},
				alamat1:{
					required: true,
				},
				alamat2:{
					required: true,
				},
				alamat3:{
					required: true,
				},
				kode_pos:{
					required: true,
					digits: true,
					minlength: 5,
					maxlength: 5,
				},
				telepon:{
					required: true,
					phoneDigits: true,
				},
				email:{
					required: true,
					email: true,
				},
				tipe:{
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
				kode_cabang:{
					required: "Mohon Isi Kode Cabang!",
				},
				nama_cabang:{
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
					digits: "Kode pos harus angka!",
					minlength: "Kode pos harus 5 digit!",
					maxlength: "Kode pos harus 5 digit!",
				},
				telepon: {
					required: "Mohon isi Telepon!",
					phoneDigits: "Telepon harus berupa angka (8-15 digit)!",
				},
				email: {
					required: "Mohon isi Email!",
					email: "Format email tidak valid!",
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

var tableData = <?= json_encode($table_data) ?>;

function getBankModalInstance() {
	const el = document.getElementById('modal_modem');
	if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
		return bootstrap.Modal.getOrCreateInstance(el);
	}
	return null;
}

function openAddBankModal() {
	resetAddBankForm();
	const modal = getBankModalInstance();
	if (modal) {
		modal.show();
	} else if (typeof $ !== 'undefined') {
		$('#modal_modem').modal('show');
	}
}

function closeAddBankModal() {
	const modal = getBankModalInstance();
	if (modal) {
		modal.hide();
	} else if (typeof $ !== 'undefined') {
		$('#modal_modem').modal('hide');
	}
	resetAddBankForm();
}

function resetAddBankForm() {
	document.getElementById('submitForm').reset();
	document.querySelector('#modal_modem .modal-title').textContent = 'Tambah Bank';
}

function valBank() {
  const cab = document.getElementById('kode_cabang').value.trim();
  const tip = document.getElementById('tipe').value.trim();

  // Jika nilai kosong, tidak perlu validasi
  if (!cab || !tip) {
    return;
  }

  // Jika tableData kosong, lewati validasi
  if (!tableData || tableData.length === 0) {
    return;
  }

  // Validasi kombinasi kode_cabang + tipe (tanpa membedakan besar-kecil huruf)
  const isExist = tableData.some(item =>
    item.kode_cabang &&
    item.tipe &&
    item.kode_cabang.toLowerCase() === cab.toLowerCase() &&
    item.tipe.toLowerCase() === tip.toLowerCase()
  );

  if (isExist) {
    Swal.fire({
      title: "Validasi gagal",
      text: "Kombinasi Kode Cabang dan Tipe sudah ada di tabel (huruf besar/kecil dianggap sama)!",
      icon: "warning",
      confirmButtonText: "Close",
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('kode_cabang').value = "";
        document.getElementById('tipe').value = "";
      }
    });
  }
}

</script>



</body>
