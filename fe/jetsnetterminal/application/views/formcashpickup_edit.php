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

$dt = json_decode($detail);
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
							<h2 class="display-6 mb-0">CIF Cash Pick Up Edit</h2>

						</div>
						<div class="d-flex gap-2">
							<form action='' method='post'>
								<button class="btn btn-block btn-success btn-sm" type="submit">
									<i class="fa fa-save"></i> Save
								</button>

								<button class="btn btn-block btn-secondary btn-sm" type="button"
									onclick="history.back()">
									<i class="fa fa-arrow-left"></i> Back
								</button>

						</div>
					</div>
				</div>
				<div class="card-body p-2">










				</div>















				<table style='width:800px'>
					<tr>

						<td valign='TOP'>




							<table class='search' style='width:400px'>

								<input name='update' type='hidden' value='true'>



								<tr>
									<td style='width:40%' class='bg'> <b> Cashpoint Id: </b> </td>

									<td> <input name='cashp_id' id='cashp_id' type='text' style='width:100%'
											value='<?php echo $table_data[0]->cashp_id ?>' readonly>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Cashpoint Name: </b> </td>
									<td> <input name='sub_corporate_name' id='sub_corporate_name' type='text'
											style='width:100%' value='<?php echo $table_data[0]->sub_corporate_name ?>'
											readonly>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> No SPK: </b> </td>
									<td> <input name='no_spk' type='text' style='width:100%'
											value='<?php echo $table_data[0]->no_spk ?>' readonly></td>
								</tr>
								<tr>
								<td style='width:40%' class='bg'> <b> Tanggal SPK: </b> </td>
								<td> <input name='tanggal_spk' id='tanggal_spk' type='date' style='width:100%' value='<?php echo $table_data[0]->tanggal_spk ?>' ></td>
								</tr>
								<tr>
								<td style='width:40%' class='bg'> <b> Expired Date: </b> </td>
								<td> <input name='expired_date' id='expired_date' type='date' style='width:100%' value='<?php echo $table_data[0]->expired_date ?>' ></td>
								</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> PJPUR: </b> </td>
								<td>
									<select name="pjpur" id="pjpur" style='width:100%' onchange="updatePJPUR()">
										<option value="">Pilih PJPUR</option>
										<?php if (!empty($table_datapjpur)): ?>
											<?php foreach ($table_datapjpur as $item): 
                                               $selected = ($item->pjpur == $table_datapjpur[0]->pjpur) ? 'selected' : ''; ?>
												<option value="<?php echo $item->pjpur; ?>"
													data-nama_pjpur="<?php echo $item->nama_pjpur; ?>"
													data-depot_id="<?php echo $item->depot_id; ?>"
													data-email_pjpur="<?php echo $item->email; ?>" <?php echo $selected; ?>>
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
									<td><input id='nama_pjpur' name='nama_pjpur' type='text' style='width:100%'
											value='<?php echo $table_data[0]->nama_pjpur ?>'></td>
									<td><input id='depot_id' name='depot_id' type='hidden' style='width:100%'
											value='<?php echo $table_data[0]->depot_id ?>'></td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Email PJPUR: </b> </td>
									<td><input id='email_pjpur' name='email_pjpur' type='text' style='width:100%'
											value='<?php echo $table_data[0]->email_pjpur ?>'></td>
								</tr>

								

								
<tr>
<td style='width:40%' class='bg'> <b> Waktu Layanan Hari Kerja: </b> </td>
<td>
<label><input type="radio" name="wl_hari_kerja" value='<?php echo $table_data[0]->wl_hari_kerja ?>' <?php if ($table_data[0]->wl_hari_kerja == 'Y') echo 'checked'; ?> > Ya</label>
<label><input type="radio" name="wl_hari_kerja"  value='<?php echo $table_data[0]->wl_hari_kerja ?>' <?php if ($table_data[0]->wl_hari_kerja == 'T') echo 'checked'; ?> > Tidak</label>
</td>
</tr>

<tr>
<td style='width:40%' class='bg'> <b> Waktu Layanan Hari Libur: </b> </td>
<td>
<label><input type="radio" name="wl_hari_libur" value='<?php echo $table_data[0]->wl_hari_libur ?>' <?php if ($table_data[0]->wl_hari_libur == 'Y') echo 'checked'; ?> > Ya</label>
<label><input type="radio" name="wl_hari_libur"  value='<?php echo $table_data[0]->wl_hari_libur ?>' <?php if ($table_data[0]->wl_hari_libur == 'T') echo 'checked'; ?> > Tidak</label>
</td>
</tr>

<tr>
<td style='width:40%' class='bg'> <b> Waktu Layanan Sabtu Minggu : </b> </td>
<td>
<label><input type="radio" name="wl_sabtu_minggu" value='<?php echo $table_data[0]->wl_sabtu_minggu ?>' <?php if ($table_data[0]->wl_sabtu_minggu == 'Y') echo 'checked'; ?> > Ya</label>
<label><input type="radio" name="wl_sabtu_minggu"  value='<?php echo $table_data[0]->wl_sabtu_minggu ?>' <?php if ($table_data[0]->wl_sabtu_minggu == 'T') echo 'checked'; ?> > Tidak</label>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Tarif:   </b> </td>
<td><input name='tarif' type='text' style='width:100%' value='<?php echo $table_data[0]->tarif ?>'></td>
</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Pembebanan Invoice: </b> </td>
									<td>
										<input name='pembebanan_invoice' type='number' style='width:90%' min="0"
											max="100" maxlenght='3' step="0.01" placeholder="0.00"
											value='<?php echo $table_data[0]->pembebanan_invoice ?>'>
										<span>%</span>
									</td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Limit Cash Pick Up: </b> </td>
									<td><input name='limit_cash_pick_up' id='limit_cash_pick_up' type='text'
											style='width:100%' value='<?php echo $table_data[0]->limit_cash_pick_up ?>'>
									</td>
								</tr>

								<tr>
<td style='width:40%' class='bg'> <b> Vaulting PJPUR : </b> </td>
<td>
<label><input type="radio" name="vaulting_pjpur" value='<?php echo $table_data[0]->vaulting_pjpur ?>' <?php if ($table_data[0]->vaulting_pjpur == 'Y') echo 'checked'; ?> > Ya</label>
<label><input type="radio" name="vaulting_pjpur"  value='<?php echo $table_data[0]->vaulting_pjpur ?>' <?php if ($table_data[0]->vaulting_pjpur == 'T') echo 'checked'; ?> > Tidak</label>
</td>
</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Jenis Pick Up: </b> </td>
									<td>
										<select name='jenis_pick_up' style='width:100%'>
											<option value='Pilih Pick Up '>Pilih Pick Up </option>
											<option value='<?php echo $table_data[0]->jenis_pick_up ?>' <?php if ($table_data[0]->jenis_pick_up == 'COUNT ON SITE')
												   echo 'selected'; ?>>
												COUNT ON SITE</option>
											<option value='<?php echo $table_data[0]->jenis_pick_up ?>' <?php if ($table_data[0]->jenis_pick_up == 'GLOBAL COUNT')
												   echo 'selected'; ?>>
												GLOBAL COUNT</option>
											<option value='<?php echo $table_data[0]->jenis_pick_up ?>' <?php if ($table_data[0]->jenis_pick_up == 'SAID TO CONTAIN')
												   echo 'selected'; ?>>
												SAID TO CONTAIN</option>

										</select>

									</td>
								</tr>

								
								<tr>
								<td style='width:40%' class='bg'> <b> Bank Nasabah: </b> </td>
								<td>
									<select name="bank_nasabah" id="bank_nasabah" style='width:100%'
										onchange="updateBANK()">
										<option value="">Pilih Bank Nasabah</option>
										<?php if (!empty($table_databank)): ?>
											<?php foreach ($table_databank as $item): 
												$selected = ($item->singkatan == $table_databank[0]->singkatan) ? 'selected' : ''; ?>
												<option value="<?php echo $item->singkatan; ?>"
													data-kode_cabang="<?php echo $item->kode_cabang; ?>"
													data-nama_cabang="<?php echo $item->nama_cabang; ?>"
													data-email_bank="<?php echo $item->email; ?>"  <?php echo $selected; ?>>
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
									<td style='width:40%' class='bg'> <b> Rekening Kredit: </b> </td>
									<td><input name='rekening_kredit' type='text' style='width:100%'
											value='<?php echo $table_data[0]->rekening_kredit ?>'></td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Kode Cabang: </b> </td>
									<td><input id='kode_cabang' name='kode_cabang' type='text' style='width:100%'
											value='<?php echo $table_data[0]->kode_cabang ?>'></td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Nama Cabang: </b> </td>
									<td><input id='nama_cabang' name='nama_cabang' type='text' style='width:100%'
											value='<?php echo $table_data[0]->nama_cabang ?>'></td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Email Bank: </b> </td>
									<td><input id='email_bank' name='email_bank' type='text' style='width:100%'
											value='<?php echo $table_data[0]->email_bank ?>'></td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Batas Jam Operasional: </b> </td>
									<td><input name='batas_jam_operasional' type='text' style='width:100%'
											value='<?php echo $table_data[0]->batas_jam_operasional ?>'></td>
								</tr>

								

								

								

								<tr>
									<td style='width:40%' class='bg'> <b> DEPOT ID: </b> </td>
									<td><input name='depot_id' type='text' style='width:100%'
											value='<?php echo $table_data[0]->depot_id ?>' readonly></td>
								</tr>







							</table>



						</td>

					</tr>
				</table>





				</form>







			</div>











	</main>





























	<div class="modal" id="modal_modem">
		<div class="modal-dialog">
			<div class="modal-content">

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah Sensor Modem</h4>
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<div class="modal-body">
					<div class="form-group">
						<label for="exampleFormControlInput1">Tag Sensor</label>
						<select class="form-control" id="tag_add_modem" name="tag_add_modem" required>
							<option Value="">Pilih</option>
							<?php foreach ($Tag_modem as $md) { ?>
								<option value="<?= $md->tag ?>"><?php echo ($md->tag); ?></option>
							<?php } ?>
						</select>
					</div>

					<div class="form-group">
						<label for="exampleFormControlInput1"> Nama Sensor</label>
						<input class='form-control' type='text' id="sensor_name_add_modem" name="sensor_name_add_modem"
							required>
					</div>

					<div class="form-group">
						<label for="exampleFormControlInput1"> OID</label>
						<input class='form-control' type='text' id="oid_add_modem" name="oid_add_modem" required>
					</div>

				</div>


				<div class="modal-footer">
					<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
					<button type="button" onclick="onmodem()" class="btn btn-primary">Simpan</button>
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
						<input class='form-control' type='text' id="sensor_name_add_router"
							name="sensor_name_add_router" required>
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
	<script src="<?= base_url('assets/'); ?>js/select2.js"></script>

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
	//$("#cashp_id").select2();
	$("#bank_nasabah").select2();
	$("#pjpur").select2();

</script>
	<script src="<?= base_url('assets/'); ?>js/kasmasuk.js"></script>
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
		$(document).ready(function () {
			var tar = $("#tarif").val();
			// alert(tar);
			$("#tarif").val(numberWithDot(tar));
			var lim = $("#limit_cash_pick_up").val();
			$("#limit_cash_pick_up").val(numberWithDot(lim));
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




	</body>
