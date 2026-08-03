<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">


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
</style>
<?php

$dt = json_decode($list);
$table_data = $dt->data;

$dtdepot = json_decode($depot);
$table_datadepot = $dtdepot->data;

$dtbank = json_decode($bank);
$table_databank = $dtbank->data;

$dtsentrakas = json_decode($sentrakas);
$table_datasentrakas = $dtsentrakas->data;

?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master Cabang PJPUR</h2>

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
							<th>SERVICER</th>
							<th>DEPOT</th>
							<th>DEPOT ID</th>
							<th>DEPOT ID NAME</th>
							<th>ALAMAT 1</th>
							<th>ALAMAT 2</th>
							<th>TELEPON</th>
							<th>EMAIL</th>
							<th>SENTRA KAS</th>
							<th>
								<center>ACTION<center>
							</th>
						</tr>
					</thead>



					<tbody>

						<?php
						foreach ($table_data as $d) {
							$depotID = base64url_encode($d->depot_id);
							echo "<tr>     
<td>$d->pjpur</td>							   
<td>$d->depot</td>
<td>$d->depot_id</td>
<td>$d->nama_pjpur</td>            
<td>$d->alamat1</td>
<td>$d->alamat2</td>
<td>$d->telepon</td>
<td>$d->email</td>
<td>$d->sentra_kas</td>
<td>
		<center>
		<table>
		<tr>
		<td> 
		<form action='Masterpjpurcabang/view' method='POST' onsubmit='' style='display: inline;'>
		<input name='depot_id' type='hidden' value='$depotID'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>
		<td> 
		<form action='Masterpjpurcabang/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='depot_id' type='hidden' value='$depotID'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
		<input name='delete' type='hidden' value='true'>
		<input name='depot_id' type='hidden' value='$d->depot_id'>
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
					<h4 class="modal-title">Tambah Cabang PJPUR</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' onsubmit="return confirmInsert(event, this)" method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>
							<tr hidden>
								<td style='width:40%' class='bg'> <b> Servicer: </b> </td>
								<td> <input name='pjpur' id='pjpur' type='' style='width:100%'  value='<?php echo $this->session->userdata('kd_depo');?>' readonly></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Servicer: </b> </td>
								<td> <input name='pjpur_display' id='pjpur_display' type='' style='width:100%'  value='<?php echo $this->session->userdata('kd_depo');?> - <?php echo $this->session->userdata('nama_depo');?>' readonly></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'><b>Depot :</b></td>
								<td>
									<select  name='depot' id='depot' onchange="generateID();" style='width:100%'>
									<option value="Pilih Depot">Pilih Depot</option>
										<?php if (!empty($table_datadepot)): ?>
											<?php foreach ($table_datadepot as $item): 
											?>
												<option value="<?php echo $item->depot; ?>" data-depot_name="<?php echo $item->depot_name; ?>" data-servicer="<?php echo $item->servicer; ?>" data-depot="<?php echo $item->depot; ?>"  >
													<?php echo $item->depot; ?> - <?php echo $item->depot_name; ?> 
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
									
								</td>
							</tr>
							<!-- <tr>
								<td style='width:40%' class='bg'><b>Bank :</b></td>
								<td>
									<select  name='bank' id='bank' onchange="generateID();validasiDepotID()" style='width:100%'>
									<option value="Pilih Bank">Pilih Bank</option>
										<?php if (!empty($table_databank)): ?>
											<?php foreach ($table_databank as $item): 
											?>
												<option value="<?php echo $item->kode_bank; ?>" data-bank_name="<?php echo $item->nama_bank; ?>" data-singkatan="<?php echo $item->singkatan; ?>" >
													<?php echo $item->kode_bank; ?> - <?php echo $item->nama_bank; ?> 
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
									
								</td>
							</tr> -->
							<tr hidden>
								<td style='width:20%' class='bg'> <b> Bank: </b> </td>
								<td> <input name='bank' id='bank'  value='<?php echo $this->session->userdata('kode_bank');?>' type='' style='width:100%' readonly></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Bank: </b> </td>
								<td> <input name='bank_display' id='bank_display'  value='<?php echo $this->session->userdata('kode_bank');?> - <?php echo $this->session->userdata('nama_bank');?>' type='' style='width:100%' readonly></td>
							</tr>
							<tr>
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
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot_id' id='depot_id' type='' style='width:100%' readonly></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Depot Name: </b> </td>
								<td> <input name='nama_pjpur' id='nama_pjpur' type='' style='width:100%' readonly></td>
							</tr>



						

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 1: </b> </td>
								<td> <input name='alamat1' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 2: </b> </td>
								<td> <input name='alamat2' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 3: </b> </td>
								<td> <input name='alamat3' type='' style='width:100%'></td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Telepon: </b> </td>
								<td> <input name='telepon' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Email: </b> </td>
								<td> <input name='email' id='email' type='' style='width:100%'></td>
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

<script src="<?=base_url('assets/');?>js/select2.js"></script>
<script>
$("#depot").select2({dropdownParent:$("#modal_modem")});
$("#sentra_kas").select2({dropdownParent:$("#modal_modem")});

function generateID() {
    var select = document.getElementById('sentra_kas');
	var select2 = document.getElementById('depot');
    var depotInput = document.getElementById('depot_id');
	var depotNameInput = document.getElementById('nama_pjpur');
	//var servicerInput = document.getElementById('pjpur');

	var selectedOption = select.options[select.selectedIndex];
    var selectedOption2 = select2.options[select2.selectedIndex];

	depotInput.value = (selectedOption2.getAttribute('data-depot')+"_"+selectedOption.getAttribute('data-singkatan'));
	depotNameInput.value = (selectedOption2.getAttribute('data-depot_name')+" "+selectedOption.getAttribute('data-bank_name'));
	//servicerInput.value = selectedOption2.getAttribute('data-servicer');
	
}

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




</body>
