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
$table_datadepot = $dtdepot->data;

$dtbank = json_decode($bank);
$table_databank = $dtbank->data;

$bank_nama_display = isset($bank_nama_resolved) && $bank_nama_resolved !== ''
	? $bank_nama_resolved
	: $this->session->userdata('nama_bank');

$dtsentrakas = json_decode($sentrakas);
$table_datasentrakas = (is_object($dtsentrakas) && isset($dtsentrakas->data) && is_array($dtsentrakas->data))
	? $dtsentrakas->data
	: array();

$dtservicer = json_decode($servicer);
$table_dataservicer = $dtservicer->data;


?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<!-- <h2 class="display-6 mb-0">Master Cabang PJPUR</h2> -->
							<h2 class="display-6 mb-0">Mapping Bank dan PJPUR</h2>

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
					<h4 class="modal-title">Tambah Mapping Bank dan PJPUR</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<tr>
								<td style='width:40%' class='bg'><b>Servicer :</b></td>
								<td>
									<select name='pjpur' id='pjpur' onchange="generateID();" style='width:100%'>
										<option value="">Pilih Servicer</option>
										<?php if (!empty($table_dataservicer)): ?>
											<?php foreach ($table_dataservicer as $item): ?>
												<option value="<?php echo $item->servicer; ?>"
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
									<select name='depot' id='depot' onchange="generateID();valDepot();"
										style='width:100%'>
										<option value="">Pilih Depot</option>
										<?php if (!empty($table_datadepot)): ?>
											<?php foreach ($table_datadepot as $item):
												?>
												<option value="<?php echo $item->depot; ?>"
													data-depot_name="<?php echo $item->depot_name; ?>"
													data-servicer="<?php echo $item->servicer; ?>"
													data-depot="<?php echo $item->depot; ?>"
													data-alamat="<?php echo $item->alamat; ?>">
													<?php echo $item->depot; ?> - <?php echo $item->depot_name; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>

								</td>
							</tr>

							<tr hidden>
								<td style='width:20%' class='bg'> <b> Bank: </b> </td>
								<td> <input name='bank' id='bank'
										value='<?php echo $this->session->userdata('kode_bank'); ?>' type=''
										style='width:100%' readonly></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Bank: </b> </td>
								<td> <input name='bank_display' id='bank_display'
										value='<?php echo $this->session->userdata('kode_bank'); ?> - <?php echo $bank_nama_display; ?>'
										type='' style='width:100%' readonly></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'><b>Sentra Kas:</b></td>
								<td>
									<select name='sentra_kas' id='sentra_kas' onchange="generateID();valDepot();"
										style='width:100%'>
										<option value="">Pilih Sentra Kas</option>
										<?php if (!empty($table_datasentrakas)): ?>
											<?php foreach ($table_datasentrakas as $item): ?>
												<?php if (isset($item->tipe) && strtolower($item->tipe) == 'cabang_pooling'): ?>
													<option value="<?php echo $item->kode_cabang; ?>"
														data-kode_bank="<?php echo $item->kode_bank; ?>"
														data-bank_name="<?php echo $item->nama_bank; ?>"
														data-singkatan="<?php echo $item->singkatan; ?>"
														data-tipe="<?php echo $item->tipe; ?>">
														<?php echo $item->kode_cabang; ?> - <?php echo $item->nama_cabang; ?>-
														<?php echo $item->tipe; ?>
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
								<td style='width:40%' class='bg'><b>Pengelola ATM:</b></td>
								<td>
									<select name='pengelola_atm' id='pengelola_atm' onchange="generateID();valDepot();"
										style='width:100%'>
										<option value="">Pilih Pengelola ATM</option>
										<?php if (!empty($table_datasentrakas)): ?>
											<?php foreach ($table_datasentrakas as $item): ?>
												<?php if (isset($item->tipe) && strtolower($item->tipe) == 'cabang'): ?>
													<option value="<?php echo $item->kode_cabang; ?>"
														data-kode_bank="<?php echo $item->kode_bank; ?>"
														data-bank_name="<?php echo $item->nama_bank; ?>"
														data-singkatan="<?php echo $item->singkatan; ?>"
														data-tipe="<?php echo $item->tipe; ?>">
														<?php echo $item->kode_cabang; ?> - <?php echo $item->nama_cabang; ?>-
														<?php echo $item->tipe; ?>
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
								<td style='width:40%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot_id' id='depot_id' type='' onchange='valDepot();'
										oninput='valDepot();' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Depot Name: </b> </td>
								<td> <input name='nama_pjpur' id='nama_pjpur' type='' style='width:100%' readonly></td>
							</tr>





							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 1: </b> </td>
								<td> <input name='alamat1' id='alamat1' type='text' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 2: </b> </td>
								<td> <input name='alamat2' id='alamat2' type='text' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 3: </b> </td>
								<td> <input name='alamat3' id='alamat3' type='text' style='width:100%'></td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Telepon: </b> </td>
								<td> <input name='telepon' id='telepon' type='text' maxlength="15" style='width:100%'
										onkeypress="return /[0-9+]/.test(event.key)"
										oninput="this.value = this.value.replace(/[^\d+]/g, '').slice(0, 15);"></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Email: </b> </td>
								<td> <input name='email' id='email' type='email' style='width:100%'></td>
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



<script>
</script>

<script src="<?= base_url('assets/'); ?>js/select2.js"></script>
<script>
	//$("#pjpur").select2({dropdownParent:$("#modal_modem")});
	$("#depot").select2({ dropdownParent: $("#modal_modem") });
	$("#sentra_kas").select2({ dropdownParent: $("#modal_modem") });
	$("#pengelola_atm").select2({ dropdownParent: $("#modal_modem") });

	function generateID() {
		var select = document.getElementById('sentra_kas');
		var select2 = document.getElementById('depot');
		var depotInput = document.getElementById('depot_id');
		var depotNameInput = document.getElementById('nama_pjpur');
		var bankInput = document.getElementById('bank');
		//var alamatInput = document.getElementById('alamat1');
		//var servicerInput = document.getElementById('pjpur');

		var selectedOption = select.options[select.selectedIndex];
		var selectedOption2 = select2.options[select2.selectedIndex];

		if (selectedOption2 && selectedOption2.value && selectedOption && selectedOption.value) {
			depotInput.value = (selectedOption2.getAttribute('data-depot') + "_" + selectedOption.getAttribute('data-singkatan'));
			depotNameInput.value = (selectedOption2.getAttribute('data-depot_name') + " " + selectedOption.getAttribute('data-bank_name'));
		}
		if (bankInput && selectedOption && selectedOption.value) {
			var kodeBank = selectedOption.getAttribute('data-kode_bank');
			var bankName = selectedOption.getAttribute('data-bank_name');
			if (kodeBank) {
				bankInput.value = kodeBank;
			}
			var bankDisplayInput = document.getElementById('bank_display');
			if (bankDisplayInput && kodeBank) {
				bankDisplayInput.value = kodeBank + ' - ' + (bankName || '');
			}
		}
		//alamatInput.value = (selectedOption2.getAttribute('data-alamat'));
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

<script>
	document.addEventListener("DOMContentLoaded", function () {
		let servicerSelect = document.getElementById("pjpur");
		let depotSelect = document.getElementById("depot");

		// Simpan semua option depot
		let allDepotOptions = Array.from(depotSelect.options);

		servicerSelect.addEventListener("change", function () {
			let selectedServicer = this.value;

			// Hapus semua option lama
			depotSelect.innerHTML = "";

			// Tambahkan default option
			let defaultOpt = document.createElement("option");
			defaultOpt.value = "";
			defaultOpt.textContent = "Pilih Depot";
			depotSelect.appendChild(defaultOpt);

			// Filter berdasarkan servicer
			allDepotOptions.forEach(opt => {
				let servicerAttr = opt.getAttribute("data-servicer");
				if (servicerAttr === selectedServicer) {
					depotSelect.appendChild(opt);
				}
			});

			// Kalau tidak ada hasil
			if (depotSelect.options.length === 1) {
				let noOpt = document.createElement("option");
				noOpt.value = "";
				noOpt.textContent = "No depot available";
				depotSelect.appendChild(noOpt);
			}
		});
	});

	var tableData = <?= json_encode($table_data) ?>;
	function valDepot() {
		const dep = document.getElementById('depot_id').value.trim();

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
			item.depot_id && item.depot_id.toLowerCase() === dep.toLowerCase()
		);

		if (isExist) {
			Swal.fire({
				title: "Validasi gagal",
				text: "Data yang diinput sudah ada di tabel (huruf besar/kecil dianggap sama)!",
				icon: "warning",
				confirmButtonText: "Close",
			}).then((result) => {
				if (result.isConfirmed) {
					// Kosongkan input biasa
					$('#depot_id').val('');
					$('#nama_pjpur').val('');
					// $('#alamat1').val('');

					// Pastikan Select2 sudah terpasang
					if ($.fn.select2) {
						// Jalankan reset setelah animasi SweetAlert selesai
						setTimeout(() => {
							// Reset nilai Select2
							$('#depot').val('').trigger('change.select2');
							$('#sentra_kas').val('').trigger('change.select2');

							// Force refresh tampilan Select2
							$('#depot').select2('destroy').select2({ dropdownParent: $("#modal_modem") });
							$('#sentra_kas').select2('destroy').select2({ dropdownParent: $("#modal_modem") });
						}, 10);
					}

					// 🔄 Refresh halaman setelah validasi
					setTimeout(() => {
						location.reload();
					}, 10); // beri sedikit delay supaya reset selesai dulu
				}
			});
		}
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
		$('#submitForm').validate({
			errorClass: "invalid",
			rules: {
				pjpur: { required: true },
				depot: { required: true },
				sentra_kas: { required: true },
				pengelola_atm: { required: true },
				depot_id: { required: true },
				nama_pjpur: { required: true },
				alamat1: { required: true },
				alamat2: { required: true },
				alamat3: { required: true },
				telepon: { required: true, phoneDigits: true },
				email: { required: true, email: true },
			},
			messages: {
				pjpur: { required: "Mohon pilih Servicer!" },
				depot: { required: "Mohon pilih Depot!" },
				sentra_kas: { required: "Mohon pilih Sentra Kas!" },
				pengelola_atm: { required: "Mohon pilih Pengelola ATM!" },
				depot_id: { required: "Mohon isi Depot Id!" },
				nama_pjpur: { required: "Mohon isi Depot Name!" },
				alamat1: { required: "Mohon isi Alamat 1!" },
				alamat2: { required: "Mohon isi Alamat 2!" },
				alamat3: { required: "Mohon isi Alamat 3!" },
				telepon: {
					required: "Mohon isi Telepon!",
					phoneDigits: "Telepon harus berupa angka (8-15 digit)!",
				},
				email: {
					required: "Mohon isi Email!",
					email: "Format email tidak valid!",
				},
			},
			submitHandler: function (form) {
				confirmInsertJQ(form);
				return false;
			}
		});
	});
</script>




</body>