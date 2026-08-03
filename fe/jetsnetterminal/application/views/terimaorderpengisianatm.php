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
							<h2 class="display-6 mb-0">Terima Order Pengisian ATM</h2>

						</div>
						<div class="d-flex gap-2">
						</div>
					</div>
				</div>
				<div class="card-body p-4">

				</div>

				<table id="datatablesSimple">
					<thead>
						<tr>

							<th>ORDER DATE</th>
							<th>REFF ORDER</th>
							<th>CCY</th>
							<th>TYPE</th>
							<th>DENOMINASI</th>
							<th>LEMBAR</th>
							<th>NOMINAL</th>
							<!-- <th>TOTAL ORDER</th>   -->
							<!-- <th>STATUS</th>   -->
							<th>
								<center>ACTION<center>
							</th>

						</tr>

						<!-- <tr>
<th>ORDER DATE</th>
<th>REFF ORDER</th>
<th>CCY</th>
<th>TYPE</th>
<th>DENOMINASI</th>
<th>LEMBAR</th>
<th>NOMINAL</th>
<th>TOTAL ORDER</th>
<th>STATUS</th>
<th>
	<center>ACTION<center>
</th>
</tr> -->
					</thead>
					<tbody>
						<?php
						$posisi = $this->session->userdata('posisi');
						$bank = $this->session->userdata('nama');
						$depot = $this->session->userdata('depot_atm');
						foreach ($table_data as $d) {
							// if ($posisi == "BANK") {
							// 	if ($d->nama_bank != $bank) {
							// 		continue;
							// 	}
							// } elseif ($posisi == "PJPUR" || $posisi == "DEPO" ) {
							// 	if ($d->fs_depot_id != $depot) {
							// 		continue;
							// 	}
							// }
							// if($d->status == "2" || $d->status == "3"){	
							//<td>".number_format($d->uang_angkut,0,',','.')."</td>
							//<td>$d->sts_terima</td>	
													
							if ($d->status_isi == "1" && $d->status_order == "Approved" && $d->depot_id == $depot) {
								echo "<tr>        
								<td>$d->order_date</td>
								<td>$d->ref_order</td>            
								<td>$d->mata_uang</td>
								<td>Notes</td>
								<td><div>" . number_format($d->denom, 0, ',', '.') . "</div></td>
								<td><div>" . number_format($d->nominal_order / $d->denom, 0, ',', '.') . "</div></td>
								<td><div>" . number_format($d->nominal_setuju, 0, ',', '.') . "</div></td>


								<td> 
								<center>
								<table>
								<tr>"
								;
								//if ($posisi == "SUPERVISOR") {
								//	if ($d->sts_terima == 2) {
						
								//	}
								//	}
								echo "
								<td><form action='" . base_url('TerimaOrderpengisianatm/approve/4') . "' method='POST' onsubmit='return confirmTerima(event, this)' style='display: inline;'>
											<input name='ref_order' type='hidden' value='$d->ref_order'>
											<button class='btn btn-block btn-info btn-sm' title='Approve'>
											<i class='fa fa-check'></i></button></form></td>
								<td> 
								<form action='" . base_url('TerimaOrderpengisianatm/view') . "' method='POST' onsubmit='' style='display: inline;'>
								<input name='ref_order' type='hidden' value='$d->ref_order'>
								<button class='btn btn-block btn-success btn-sm' title='Detail'>
								<i class='fa fa-eye'></i></button></form>
								</td>
								<td>
								
								</td>
								
								<td> ";

								//	if (($d->sts_terima == "" || $d->sts_terima == null)) {
						
								//}
								echo "
									</tr>
									</table>
									</center>
									</td>
									</tr>";
							}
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

							<tr>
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
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Referensi: </b> </td>
								<td> <input name='ref_order' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Order Date: </b> </td>
								<td> <input name='order_date' type='date' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Due Date: </b> </td>
								<td> <input name='due_date' type='date' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Cabang: </b> </td>
								<td> <input name='nama_bank' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Jenis Terminal: </b> </td>
								<td>
									<select name='jenis'>
										<option value='ATM'>ATM</option>
										<option value='CRM'>CRM</option>
									</select>
								</td>
							</tr>


							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Alamat: </b> </td>
								<td> <input name='alamat1' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td> </td>
								<td> <input name='alamat2' type='' style='width:100%'></td>
							</tr>
							<tr hidden='true'>
								<td style='width:40%'> </td>
								<td> <input name='alamat3' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Kode Pos: </b> </td>
								<td> <input name='kode_pos' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Mata Uang: </b> </td>
								<td> <input name='mata_uang' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Denominasi: </b> </td>
								<td> <input name='denom' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot_id' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Nama PJPUR: </b> </td>
								<td> <input name='nama_pjpur' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Rekomendasi: </b> </td>
								<td> <input name='rekomendasi' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nominal Order: </b> </td>
								<td> <input name='nominal_order' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nominal Setuju: </b> </td>
								<td> <input name='nominal_setuju' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Kode RCC: </b> </td>
								<td> <input name='kode_rcc' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Kode Depo: </b> </td>
								<td> <input name='kode_depo' type='' style='width:100%'></td>
							</tr>





							<tr>
								<td style='width:40%' class='bg'> <b> Alasan Tidak Sesuai Rekomendasi : </b> </td>
								<td>
									<select name='alasan'>
										<option value='KEBUTUHAN TINGGI'>KEBUTUHAN TINGGI</option>
										<option value='KEBUTUHAN RENDAH'>KEBUTUHAN RENDAH</option>
										<option value='KEBUTUHAN KHUSUS'>KEBUTUHAN KHUSUS</option>
									</select>
								</td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Status: </b> </td>
								<td> <input name='status' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Status Order: </b> </td>
								<td> <input name='status_order' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> User: </b> </td>
								<td> <input name='userid' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Bank Approved: </b> </td>
								<td> <input name='bank_approved' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> PJPUR Approved: </b> </td>
								<td> <input name='pjpur_approved' type='' style='width:100%'></td>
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
<script type="text/javascript">
	function confirmDelete(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Anda Yakin Ingin Menghapus Ini?",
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
	function confirmTerima(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Apakah Anda yakin ingin menyetujui ini?",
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