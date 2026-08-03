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


?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Manifest Order Cash Delivery</h2>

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

							<th>TANGGAL</th>
							<th>CASHPOINT ID</th>
							<th>REF ORDER</th>
							<th>MNF ORDER</th>
							<th>DUE DATE</th>
							<th>JENIS ORDER/th>
							<th>PEGAWAI</th>
							<th>DRIVER</th>
							<th>SECURITY</th>
							<th>NIP PEGAWAI</th>
							<th>SIM DRIVER</th>
							<th>ACTION </th>

						</tr>
					</thead>



					<tbody>

						<?php
						foreach ($table_data as $d) {
							$pKeys = $d->cashp_id . "__JETS__" . $d->ref_order;
							$pKey = base64url_encode($pKeys);
							// echo $pKeys;
							echo "<tr>        
<td>$d->tanggal</td>
<td>$d->cashp_id</td>            
<td>$d->ref_order</td>
<td>$d->ref_mnf_order</td>

<td>$d->due_date</td>
<td>$d->jenis_order</td>
<td>$d->pegawai</td>
<td>$d->driver</td>
<td>$d->security</td>
<td>$d->nip_pegawai</td>
<td>$d->sim_driver</td>
<td>
<table>
<tr>
<td> 
<center>
		<table>
		<tr>
		<td> 
		<form action='ManifestordercashDelivery/view' method='post' onsubmit='' style='display: inline;'>
		<input name='pKey' type='hidden' value='$pKey'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>
		<td> 
		<form action='ManifestordercashDelivery/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='pKey' type='hidden' value='$pKey'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='ManifestordercashDelivery/delete' method='POST' onsubmit='return confirmDelete(event, this)'>
		<input name='delete' type='hidden' value='true'>
		<input name='pKey' type='hidden' value='$pKey'>
		<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
		</form>
		</td>
		</tr>
		</table>
</center>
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
			<div class="modal-content" style='width: 150%;'>

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah Manifest Order Cash Delivery</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<form action='ManifestordercashDelivery/add' onsubmit='return confirmInsert(event, this)' id='submitForm'
					method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>
							<tr>
								<td style='width:20%' class='bg'> <b> Tanggal: </b> </td>
								<td><input name='tanggal' type='text' value=''>
								</td>
								<td style='width:20%' class='bg'> <b> Due Date: </b> </td>
								<td><input name='due_date' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Cashpoint ID: </b> </td>
								<td><input name='cashp_id' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> Ref Order: </b> </td>
								<td><input name='ref_order' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Ref Manifest Order: </b> </td>
								<td><input name='ref_mnf_order' type='text' value=''> </td>

								<td style='width:20%' class='bg'> <b> Jenis Order: </b> </td>
								<td><input name='jenis_order' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Pegawai : </b> </td>
								<td><input name='pegawai' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> Driver : </b> </td>
								<td><input name='driver' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Security : </b> </td>
								<td><input name='security' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> NIP Pegawai : </b> </td>
								<td><input name='nip_pegawai' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> SIM Driver: </b> </td>
								<td><input name='sim_driver' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> NO KTA : </b> </td>
								<td><input name='no_kta' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> JENIS KENDARAAN: </b> </td>
								<td><input name='jenis_kendaraan' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> BANK APPROVED: </b> </td>
								<td><input name='bank_approved' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> PJPUR APPROVED: </b> </td>
								<td><input name='pjpur_approved' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> STATUS CONFIRMED : </b> </td>
								<td><input name='pjpur_approved' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> STATUS SCHECK IN CLIENT: </b> </td>
								<td><input name='sts_check_in_client' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> PJPUR APPROVED: </b> </td>
								<td><input name='pjpur_approved' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> STATUS CONFIRMED : </b> </td>
								<td><input name='sts_confirmed' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> STATUS CHECK IN BASE: </b> </td>
								<td><input name='sts_check_in_base' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> STATUS CHECK OUT CLIENT: </b> </td>
								<td><input name='sts_check_out_client' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> STATUS CHECK OUT BASE: </b> </td>
								<td><input name='sts_check_out_base' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> STATUS CHECK IN BANK: </b> </td>
								<td><input name='sts_check_in_bank' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> STATUS CHECK OUT BANK: </b> </td>
								<td><input name='sts_check_out_bank' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> JAM CONFIRMED :</b> </td>
								<td><input name='jam_confirmed' type='text' value=''></td>

								<td style='width:20%' class='bg'> <b> JAM CHECK IN BASE :</b> </td>
								<td><input name='jam_check_in_base' type='text' value=''></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> JAM CHECK IN CLIENT :</b> </td>
								<td><input name='jam_check_in_client' type='text' value=''></td>

								<td style='width:20%' class='bg'> <b> JAM CHECK OUT CLIENT :</b> </td>
								<td><input name='jam_check_out_client' type='text' value=''></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> JAM CHECK OUT BASE :</b> </td>
								<td><input name='jam_check_out_base' type='text' value=''></td>

								<td style='width:20%' class='bg'> <b> JAM CHECK IN BANK :</b> </td>
								<td><input name='jam_check_in_bank' type='text' value=''></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> JAM CHECK OUT BANK :</b> </td>
								<td><input name='jam_check_out_bank' type='text' value=''></td>

								<td style='width:20%' class='bg'> <b> NAMA :</b> </td>
								<td><input name='nama' type='text' value=''></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> ALAMAT1 :</b> </td>
								<td><input name='alamat1' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> ALAMAT2 :</b> </td>
								<td><input name='alamat2' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> ALAMAT3 :</b> </td>
								<td><input name='alamat3' type='text' value=''>
								</td>

								<td style='width:20%' class='bg'> <b> NO POLISI :</b> </td>
								<td><input name='no_polisi' type='text' value=''>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> STS MANIFEST :</b> </td>
								<td><input name='sts_manifest' type='text' value=''></td>

								<td style='width:20%' class='bg'> <b> STATUS ORDER :</b> </td>
								<td><input name='status_order' type='text' value=''></td>
							</tr>







							<tr>
								<td>
								</td>
								<td>
								</td>
								<td>
								</td>
								<td>
								</td>
								<td>
								</td>
								<td>
								</td>
								<td style='text-align:right'>
									<button type="submit" onclick="">Add</button>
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
 <script>
        // JavaScript to set current date as the default value
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal').value = today;
        });
    </script>



</body>
