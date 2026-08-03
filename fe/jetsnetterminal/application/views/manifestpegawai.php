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
$usrdepot = $this->session->userdata('depot_atm');
$dt2 = json_decode($cif);
$table_data2 = $dt2->data;
$posisi = $this->session->userdata('posisi');

?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master Pegawai</h2>

						</div>
						<div class="d-flex gap-2">
						<?php if (strtolower($posisi) != 'jalin'): ?>
							<button class='btn btn-block btn-success btn-sm' title='Add' data-toggle="modal"
								data-target="#modal_modem">Add
								<i class='fa fa-plus'></i>
							</button>
							<?php endif; ?>

						
						</div>
					</div>
				</div>
				<div class="card-body p-4">


				</div>
				<table id="datatablesSimple">
					<thead>
						<tr>

							<th>DEPOT</th>
							<th>NAME</th>
							<th>NIP</th>
							<th>HP</th>
							<th>JABATAN</th>
							<th>IDENTITAS</th>
							<th>NO KARTU IDENTITAS</th>
							<th>FOTO</th>
							<th>FOTO IDENTITAS</th>
							<th>STATUS</th>
							<th>
								<center>ACTION<center>
							</th>

						</tr>
					</thead>

					<tbody>

						<?php
						foreach ($table_data as $d) {
							// Jika posisi bukan jalin, filter berdasarkan depot
						if (strtolower($posisi) != 'jalin') {
							if ($d->depot != $usrdepot)
								continue;
						}
							$nip = $d->no_kartu_identitas;
							$pegData = base64url_encode($d->no_kartu_identitas);
							echo "<tr>        
								<td>$d->depot</td>
								<td>$d->nama</td>
								<td>$d->nip</td>            
								<td>$d->handphone</td>
								<td>$d->jabatan</td>
								<td>$d->identitas</td>
								<td>$d->no_kartu_identitas</td>
								<td><a href='#' class='pop'><img src='" . base_url('upload/pegawai/' . $nip . "/" . $d->image_data) . "' alt='$d->image_data' style='width: 50px; height: auto;'></a></td>
								<td><a href='#' class='pop'><img src='" . base_url('upload/pegawai/' . $nip . "/" . $d->image_iden) . "' alt='$d->image_iden' style='width: 50px; height: auto;'></a></td>
								<td>$d->status_petugas</td>
								<td>
								<center>
										<table>
										<tr>
										<td> 
										<form action='Manifestpegawai/view' method='POST' onsubmit='' style='display: inline;'>
										<input name='no_kartu_identitas' type='hidden' value='$pegData'>
										<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
										</form>
										</td>
										";

												if (strtolower($posisi) != "jalin"){
													echo "
										<td> 
										<form action='Manifestpegawai/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
										<input name='no_kartu_identitas' type='hidden' value='$pegData'>
										<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
										</form>
										</td>
										<td>	
										<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
										<input name='delete' type='hidden' value='true'>
										<input name='no_kartu_identitas' type='hidden' value='$pegData'>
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
		<div class="modal-dialog ">
			<div class="modal-content">

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah Master Pegawai</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' method='POST' enctype="multipart/form-data">
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>


							<tr>
								<td style='width:40%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot' type='text' style='width:100%'
										value='<?= $this->session->userdata('depot_atm') ?>' readonly></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Name: </b> </td>
								<td> <input name='nama' type='text' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> NIP: </b> </td>
								<td> <input id='nip' name='nip' type='text' maxlength='20' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Handphone: </b> </td>
								<td>
									<input id='handphone' name='handphone' type='text' maxlength='20' style='width:100%'>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Jabatan: </b> </td>
								<td>
									<select name='jabatan' id="jabatan" style='width:100%' onchange="toggleRole()">
										<option value="">Pilih Jabatan</option>
										<option value='PEGAWAI'>PEGAWAI</option>
										<!--<option value='DRIVER'>DRIVER</option>-->
										<option value='SUPERVISOR'>SUPERVISOR</option>
									</select>
								</td>
							</tr>

							<tr id="role_row" style="display:none;"> <!-- disembunyikan default -->
								<td style='width:40%' class='bg'> <b> Role: </b> </td>
								<td>
									<select name='role' id="role" style='width:100%'>
										<option value="">Pilih Role</option>
										<option value='ON DUTY'>ON DUTY</option>
										<option value='OFF DUTY'>OFF DUTY</option>
									</select>
								</td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Identitas : </b> </td>
								<td>
									<select name='identitas' style='width:100%'>
										<option value='KTP'>KTP</option>
										<!--<option value='SIM'>SIM</option>-->
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> No Kartu Identitas: </b> </td>
								<td><input name='no_kartu_identitas' type='text' maxlength='16' style='width:100%'></td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Foto: </b> </td>
								<td>
									<!-- <input name='image_data' id='image_data' type='file' accept=".jpg,.jpeg" onchange="validateImage()" style='width:100%'> -->
									<input name="image_data" id="image_data" type="file" accept=".jpg,.jpeg,.png" onchange="validateImage()" style="width:100%">
									<span id="imageError" style="color: red;"></span>
								</td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Foto Identitas: </b> </td>
								<td>
									<!-- <input name='image_iden' id='image_iden' type='file' style='width:100%'> -->
									<input name="image_iden" id="image_iden" type="file" accept=".jpg,.jpeg,.png" onchange="validateImageIden()" style="width:100%">
									<span id="imageidenError" style="color: red;"></span>
							</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Status Petugas: </b> </td>
								<td>
									<select name='status_petugas' style='width:100%'>
										<!-- <option value='STANDBY'>STANDBY</option>
										<option value='NEW'>NEW</option> -->
										<option value='AKTIF'>AKTIF</option>
										<option value='TIDAK AKTIF'>TIDAK AKTIF</option>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Email: </b> </td>
								<td><input name='email' type='email' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'>
									<b>Password:</b><b style='color:red;'> *</b>
								</td>
								<td style="position: relative;">
									<input id='pass' name='XPassword' type='password' style='width:100%; padding-right:30px;' maxlength="12" required>
									<span id="toggle-pass" 
										style="position:absolute; right:8px; top:8px; cursor:pointer; color:gray;">
										👁️
									</span>
									<span id='pass-error' style='color:red; display:none;'>
										Password must be exactly 12 characters long
									</span>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'>
									<b>Confirm Password:</b><b style='color:red;'> *</b>
								</td>
								<td style="position: relative;">
									<input id='pass2' name='XPassword2' type='password' style='width:100%; padding-right:30px;' maxlength="12" required>
									<span id="toggle-pass2" 
										style="position:absolute; right:8px; top:8px; cursor:pointer; color:gray;">
										👁️
									</span>
									<span id='pass2-error' style='color:red; display:none;'>
										Password must be exactly 12 characters long
									</span>
								</td>
							</tr>

							<tr hidden="true">
								<td style='width:40%' class='bg'> <b> Pass: </b> </td>
								<td><input name='pass' type='text' value='0'></td>
							</tr>

							<tr hidden="true">
								<td style='width:40%' class='bg'> <b> Pass: </b> </td>
								<td><input name='last_login' type='text' value='0'></td>
							</tr>

							<tr hidden="true">
								<td style='width:40%' class='bg'> <b> Pass: </b> </td>
								<td><input name='ip' type='text' value='0'></td>
							</tr>
							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<!-- <button class="btn btn-block btn-success btn-sm" type="submit" onclick="addUser()" >
										<i class="fa fa-save"></i> Save
									</button> -->
									<button class="btn btn-block btn-success btn-sm" id="add" type="button" onclick="addUser()">
										<i class="fa fa-save mx-1"></i> Save
									</button>
								</td>
							</tr>
						</table>
				</form>

			<script>
	// ✅ Tambahkan event listener ketika dropdown jabatan berubah
	document.querySelector("select[name='jabatan']").addEventListener("change", function () {
		const jabatan = this.value;
		const pass = document.getElementById("pass");
		const pass2 = document.getElementById("pass2");

		if (jabatan === "DRIVER") {
			pass.disabled = true;
			pass2.disabled = true;
			pass.value = "";
			pass2.value = "";
			pass.style.backgroundColor = "#f0f0f0"; // abu-abu biar terlihat nonaktif
			pass2.style.backgroundColor = "#f0f0f0";
		} else {
			pass.disabled = false;
			pass2.disabled = false;
			pass.style.backgroundColor = ""; // kembalikan warna semula
			pass2.style.backgroundColor = "";
		}
	});

	function addUser() {
		const jabatan = document.querySelector("select[name='jabatan']").value;
		const pass = document.getElementById('pass').value;
		const pass2 = document.getElementById('pass2').value;

		// ✅ Jika bukan DRIVER → wajib isi password
		if (jabatan !== "DRIVER") {
			if (pass === "") {
				alert("Password harus diisi!");
				return;
			} else if (pass.length !== 12) {
				alert("Password harus 12 karakter!");
				return;
			} else if (pass2 === "") {
				alert("Confirm Password harus diisi!");
				return;
			} else if (pass !== pass2) {
				alert("Password dan Confirm Password tidak cocok!");
				return;
			}
		}

		// ✅ Submit form jika semua validasi lolos
		document.getElementById('submitForm').submit();
	}
	
</script>
<script>
function toggleRole() {
    var jabatan = document.getElementById('jabatan').value;
    var roleRow = document.getElementById('role_row');

    if (jabatan === "SUPERVISOR") {
        roleRow.style.display = "";
    } else {
        roleRow.style.display = "none";
        document.getElementById('role').value = ""; // reset value
    }
}
</script>



			</div>
			<div class="modal-footer">
			</div>

		</div>
	</div>
</div>


<div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-fullscreen" data-dismiss="modal">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
						class="sr-only">Close</span></button>
				<img src="" class="imagepreview" style="width: 100%;">
			</div>
			<div class="modal-footer">
				<div class="col-xs-12">
				</div>
			</div>
		</div>
	</div>
</div>
<script src="<?= base_url('assets/'); ?>js/jquery.validate.js"></script>
<script>
	$(document).ready(function ($) {
		$('.pop').on('click', function () {
			$('.imagepreview').attr('src', $(this).find('img').attr('src'));
			$('#imagemodal').modal('show');
		});
		$('.close').click(function (e) {
			e.preventDefault();
			$('#imagemodal').modal('hide');
		});
		$('#submitForm').validate({ // initialize the plugin
			errorClass: "invalid",
			rules: {
				nama: {
					required: true,
				},
				nip: {
					required: true,
					minlength: 12
				},
				handphone: {
					required: true,
					minlength: 12
				},
				image_data:{
					required: true,
				},
				image_iden:{
					required: true,
				},
				jabatan: {
					required: true
				},
				identitas: {
					required: true
				},
				no_kartu_identitas: {
					required: true,
					minlength: 15
				},
				status_petugas: {
					required: true
				},
				email: {
					required: true,
					email: true
				}
			},
			messages: {
				nama: {
					required: "Mohon Isi Nama Pegawai!",
				},
				nip: {
					required: "Mohon Isi NIP",
					minlength: "Masukkan Minimal 12 karakter!"
					
				},
				image_data:{
					required: "Mohon Upload Foto!",
				},
				image_iden:{
					required: "Mohon Upload Foto Identitas!",
				},
				handphone: {
					required: "Mohon isi No Handphone",
					minlength: "Masukkan Minimal 12 karakter!"
				},
				jabatan: {
					required: "Mohon Pilih Jabatan!"
				},
				identitas: {
					required: "Mohon Pilih Indentitas!"
				},
				no_kartu_identitas: {
					required: "Mohon Pilih Kartu Identitas!",
					minlength: "Masukkan Minimal 15 karakter!"
				},
				status_petugas: {
					required: "Mohon Pilih Status Petugas!"
				},
				email: {
					required: "Mohon isi Alamat Email!",
					email: "Alamat Email Tidak Valid!"
				}
			},
			submitHandler: function (form) { 
				confirmInsertJQ(form);
				return false; 
			}
		});
	});
</script>

<script src="<?= base_url('assets/'); ?>js/select2.js"></script>

<script>
	$('body').on('click', '.remove-button', function () {
		$(this).closest('.added-container1').remove();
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
</script>
<script>
	function validateLength(input) {
		const value = input.value;
		if (value.length > 3) { // Adjust based on your maximum length
			input.value = value.slice(0, 3);
		}
	}
	$("#depot").select2({
		dropdownParent: $("#modal_modem")
	});
</script>

<script>
	function validateHPLength() {
		var handphone = document.getElementById('handphone');
		var error = document.getElementById('handphone-error');

		// Validasi panjang karakter
		if (handphone.value.length < 9) {
			error.style.display = 'inline'; // Tampilkan pesan error
			handphone.setCustomValidity('Minimal 9 digit');
		} else {
			error.style.display = 'none'; // Sembunyikan pesan error
			handphone.setCustomValidity(''); // Reset validasi
		}
	}
</script>
<script>
function validateImage() {
    const fileInput = document.getElementById('image_data');
    const filePath = fileInput.value;
    const allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i; // Tambahkan .png
    const errorElement = document.getElementById('imageError');
    
    if (!allowedExtensions.exec(filePath)) {
        errorElement.innerHTML = 'Hanya file JPG, JPEG, atau PNG yang diizinkan';
        fileInput.value = ''; // Reset input file
        return false;
    } else {
        errorElement.innerHTML = ''; // Hapus pesan error jika valid
        return true;
    }
}
function validateImageIden() {
    const fileInput = document.getElementById('image_iden');
    const filePath = fileInput.value;
    const allowedExtensions = /(\.jpg|\.jpeg|\.png)$/i; // Tambahkan .png
    const errorElement = document.getElementById('imageidenError');
    
    if (!allowedExtensions.exec(filePath)) {
        errorElement.innerHTML = 'Hanya file JPG, JPEG, atau PNG yang diizinkan';
        fileInput.value = ''; // Reset input file
        return false;
    } else {
        errorElement.innerHTML = ''; // Hapus pesan error jika valid
        return true;
    }
}
</script>
<script>
document.getElementById('toggle-pass').addEventListener('click', function() {
    const input = document.getElementById('pass');
    if (input.type === 'password') {
        input.type = 'text';
        this.textContent = '🙈'; // ubah ikon
    } else {
        input.type = 'password';
        this.textContent = '👁️';
    }
});

document.getElementById('toggle-pass2').addEventListener('click', function() {
    const input = document.getElementById('pass2');
    if (input.type === 'password') {
        input.type = 'text';
        this.textContent = '🙈';
    } else {
        input.type = 'password';
        this.textContent = '👁️';
    }
});
</script>
</body>
