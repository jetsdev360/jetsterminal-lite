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

$dt2 = json_decode($mesin);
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
							<h2 class="display-6 mb-0">Order Pengisian ATM</h2>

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

							<th>TANGGAL</th>
							<th>BANK</th>
							<th>PJPUR</th>
							<th>DUE DATE</th>
							<th>REFERENCE MASTER</th>
							<th>STATE_ID</th>
							<th>CASHP_ID</th>
							<th>NOMINAL</th>  
							<th>LEMBAR</th>  
							<th>DENOM</th> 
							<th>KODE CASSETTE</th> 
							<th>ACTION </th>

						</tr>
					</thead>



					<tbody>

						<?php
						foreach ($table_data as $d) {

							echo "<tr>        
<td>$d->tanggal</td>
<td>$d->bank</td>            
<td>$d->pjpur</td>
<td>$d->due_date</td>
<td>$d->referenc_master</td>
<td>$d->state_id</td>
<td>$d->cashp_id</td>
<td>".number_format($d->nominal,2,',','.')."</td>
<td>$d->lembar</td>
<td>$d->denom_id</td>
<td>$d->kode_cassette</td>

<td>
	<center>
		<table>
		<tr>
		<td> 
		<form action='Orderpengisianatm2/view' method='GET' onsubmit='' style='display: inline;'>
		<input name='cashp_id' type='hidden' value='$d->cashp_id'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>
		<td> 
		<form action='Orderpengisianatm2/edit' method='GET' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='cashp_id' type='hidden' value='$d->cashp_id'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
		<input name='delete' type='hidden' value='true'>
		<input name='cashp_id' type='hidden' value='$d->cashp_id'>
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
					<h4 class="modal-title">Tambah Order Pengisian ATM</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>

				</div>

				<form action='' id='submitForm' method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<!-- <tr>
								<td style='width:40%' class='bg'> <b> Mesin Id: </b> </td>
								<td>
									<select name="mesin_id" id="mesin_id">
										<?php if (!empty($table_data2)): ?>
											<?php foreach ($table_data2 as $item): ?>
												<option value="<?php echo $item->cashpoint_id; ?>">
													<?php echo $item->cashpoint_id; ?> 		<?php echo $item->merk; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr> -->

							<tr>
								<td style='width:40%' class='bg'> <b> Tanggal: </b> </td>
								<td> <input name='tanggal' type='date' style='width:100%'></td>
							</tr>

						

							<tr>
								<td style='width:40%' class='bg'> <b> Bank: </b> </td>
								<td> <input name='bank' type='' style='width:100%'></td>
							</tr>
								<tr>
								<td style='width:40%' class='bg'> <b> PJPUR: </b> </td>
								<td> <input name='pjpur' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Due Date: </b> </td>
								<td> <input name='due_date' type='date' style='width:100%'></td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Ref Master: </b> </td>
								<td> <input name='referenc_master' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> State ID: </b> </td>
								<td> <input name='state_id' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Cashp Id: </b> </td>
								<td>
									<select name="cashp_id" id="cashp_id">
										<?php if (!empty($table_data2)): ?>
											<?php foreach ($table_data2 as $item): ?>
												<option value="<?php echo $item->cashpoint_id; ?>">
													<?php echo $item->cashpoint_id; ?> 		<?php echo $item->merk; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Nominal: </b> </td>
								<td> <input name='nominal' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Lembar: </b> </td>
								<td> <input name='lembar' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Denom : </b> </td>
								<td>
									<select name='denom_id'>
										<option value='100000'>100.000</option>
										<option value='50000'>50.000</option>
									</select>
								</td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Kode Cassette: </b> </td>
								<td> <input name='kode_cassette' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> User Id: </b> </td>
								<td> <input name='user_id' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Sts Cassette: </b> </td>
								<td> <input name='sts_cassette' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> User Svr: </b> </td>
								<td> <input name='user_svr' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Type Cassette: </b> </td>
								<td> <input name='type_cassette' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Sts Isi: </b> </td>
								<td> <input name='sts_isi' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Emisi: </b> </td>
								<td> <input name='emisi' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Kualitas : </b> </td>
								<td>
									<select name='kualitas'>
										<option value='Good'>Good</option>
										<option value='Medium'>Medium</option>
										<option value='Unsorted'>Unsorted</option>
										<option value='Bad'>Bad</option>
									</select>
								</td>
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
	$('#editButton').on('click', function (e) {
		// e.preventDefault();
		// Swal.fire({
		// 	title: "Are You Sure Want to Edit This?",
		// 	// showDenyButton: true,
		// 	showCancelButton: true,
		// 	confirmButtonText: "Yes",
		// 	cancelButtonText: "No"
		// }).then((result) => {
		// 	if (result.isConfirmed) {
		// 		const mesinId = this.getAttribute('data-mesin-id');
		// 		window.location.href = `Orderpengisianatm/edit?mesin_id=${mesinId}`;
		// 	} else {
		// 		return false;
		// 	}
		// });
	});
</script>



</body>
