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

?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">CIF Titipan Warkat</h2>

						</div>
						<div class="d-flex gap-2">

							<input type='button' value='Add' data-toggle="modal" data-target="#modal_modem">


						</div>
					</div>
				</div>
				<div class="card-body p-4">















				</div>






				<table id="datatablesSimple">
					<thead>
						<tr>

							<th>CASHPOINT ID</th>
							<th>SUB CORPORATE NAME</th>
							<th>NOMOR SPK</th>
							<th>DEPOT ID</th>
							<th>NAMA PJPUR</th>
							<th>REKENING KREDIT</th>
							<th>NAMA BANK</th>
							<th>
								&nbsp;
								&nbsp;
								&nbsp;
								&nbsp;
								&nbsp;
								ACTION
								&nbsp;
								&nbsp;
								&nbsp;
								&nbsp;
								&nbsp;
							</th>

						</tr>
					</thead>



					<tbody>

						<?php
						foreach ($table_data as $d) {

							echo "<tr>        
<td>$d->cashp_id</td>
<td>$d->sub_corporate_name</td>
<td>$d->no_spk</td>            
<td>$d->pjpur</td>
<td>$d->nama_pjpur</td>
<td>$d->rekening_kredit</td>
<td>$d->bank_nasabah</td>
<td>
<table>
<tr>
<td> 
<form action='Formtitipanwarkat/view' method='GET' style='display: inline;'>
<input name='cashp_id' type='hidden' value='$d->cashp_id'>
<input type='submit' value='View'>
</form>| 
</td>
<td> 
<form action='Formtitipanwarkat/edit' method='GET' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
<input name='cashp_id' type='hidden' value='$d->cashp_id'>
<input type='submit' value='Edit'>
</form>| 
</td>
<td>	
<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
<input name='delete' type='hidden' value='true'>
<input name='cashp_id' type='hidden' value='$d->cashp_id'>
<input type='submit' value='Delete'>
</form>
</td>
</tr>
</table>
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
					<h4 class="modal-title">Tambah CIF Titipan Warkat</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<form action='' id='submitForm' method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<tr>
								<td style='width:40%' class='bg'> <b> Cashpoint Id: </b> </td>
								<td>
									<select name="cashp_id" id="cashp_id">
										<?php if (!empty($table_data2)): ?>
											<?php foreach ($table_data2 as $item): ?>
												<option value="<?php echo $item->cashp_id; ?>"
													data-sub-corporate-name="<?php echo htmlspecialchars($item->sub_corporate_name, ENT_QUOTES, 'UTF-8'); ?>">
													<?php echo $item->cashp_id; ?> 		<?php echo $item->sub_corporate_name; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>


								</td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Sub Corporate Name: </b> </td>
								<td> <input name='sub_corporate_name' id='sub_corporate_name' type='' style='width:100%' readonly></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> No SPK: </b> </td>
								<td> <input name='no_spk' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> PJPUR: </b> </td>
								<td> <input name='pjpur' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama PJPUR: </b> </td>
								<td> <input name='nama_pjpur' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> WL Hari Kerja </b> </td>
								<td>
									<select name='wl_hari_kerja'>
										<option value='Y'>Ya</option>
										<option value='T'>Tidak</option>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> WL Hari Libur </b> </td>
								<td>
									<select name='wl_hari_libur'>
										<option value='Y'>Ya</option>
										<option value='T'>Tidak</option>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> WL Sabtu Minggu </b> </td>
								<td>
									<select name='wl_sabtu_minggu'>
										<option value='Y'>Ya</option>
										<option value='T'>Tidak</option>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Tarif: </b> </td>
								<td> <input name='tarif' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Pembebanan Invoice: </b> </td>
								<td>
									<input type='number' id='pembebanan_invoice' name='pembebanan_invoice' step='0.01' placeholder='0.00'
										min='0' max='999.99' oninput="validateLength(this)">
									<span>%</span>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Lama Penitipan: </b> </td>
								<td> <input name='lama_penitipan' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Bank Nasabah: </b> </td>
								<td> <input name='bank_nasabah' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Rekening Kredit: </b> </td>
								<td> <input name='rekening_kredit' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Kode Cabang: </b> </td>
								<td> <input name='kode_cabang' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama Cabang: </b> </td>
								<td> <input name='nama_cabang' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Batas Jam Operasional: </b> </td>
								<td> <input name='batas_jam_operasional' type='' style='width:100%'></td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Email Bank: </b> </td>
								<td> <input name='email_bank' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Email PJPUR: </b> </td>
								<td> <input name='email_pjpur' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button type="button" onclick="addUser()">Add</button>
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
					<input class='form-control' type='text' id="sensor_name_add_router" name="sensor_name_add_router" required>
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
</script>


</body>
