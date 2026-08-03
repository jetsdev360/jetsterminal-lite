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
	#datatablesSimple thead th {
		text-align: center !important;

	}

	#datatablesSimple tbody td {
		text-align: center !important;

	}

	#datatablesSimple tbody td div {
		text-align: right !important;
	}

	#modal_modem table.search {
		table-layout: fixed;
		width: 100%;
	}

	#modal_modem table.search td.bg {
		width: 40%;
		vertical-align: middle;
	}

	#modal_modem table.search td:not(.bg) {
		width: 60%;
		vertical-align: middle;
		overflow: hidden;
	}

	#modal_modem table.search td:not(.bg) input,
	#modal_modem table.search td:not(.bg) select,
	#modal_modem table.search td:not(.bg) .select2-container {
		width: 100% !important;
		max-width: 100%;
		box-sizing: border-box;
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
							<h2 class="display-6 mb-0">Setting User</h2>

						</div>
						<div class="d-flex gap-2">
							<button type="button" class='btn btn-block btn-success btn-sm' title='Add'
								onclick="openAddUserModal()">Add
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

							<th>USERID</th>
							<th>NAMA</th>
							<th>BANK</th>
							<th>POSISI</th>
							<th>AKSES LEVEL</th>
							<th>DEPOT</th>
							<th>KODE RCC</th>
							<th>AKTIF/INAKTIF </th>
							<!-- <th>
								<center>EDIT<center>
							</th> -->
							<th>
								<center>ACTION<center>
							</th>
						</tr>
					</thead>
					<tbody>

						<?php
						foreach ($table_data as $idx => $d) {
							$baseUrlId = base64url_encode($d->userid);
							$done = '';
							$edit = '';
							echo "<tr>        
								<td>$d->userid</td>
								<td>$d->nama</td>            
								<td>$d->kode_bank</td>

								<td>$d->posisi</td>
								<td>$d->status_ps</td>
								<td>$d->depot_atm</td>
								<td>$d->kd_rcc</td>

								<td>$d->aktif_ps</td>
							
								<td>
								<center>
										<table>
										<tr>
										<td> 
										<center><a href='User/view/$d->userid' onclick='return confirmView()'>
										<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
										</a></center>
										</td>
										<td>
										<center><a href='User/edit/$d->userid' onclick='return confirmEdit()'>
										<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
										</a></center>
										</td>
										<td>
										<button type='button' class='btn btn-block btn-warning btn-sm' title='Duplicate' onclick='duplicateUser($idx)'>
										<i class='fa fa-copy'></i>
										</button>
										</td>
										
										<td>	
										<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
										<input name='delete' type='hidden' value='true'>
										<input name='userid' type='hidden' value='$d->userid'>
										<button class='btn btn-block btn-danger btn-sm'  title='Delete'><i class='fa fa-trash'></i></button>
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
					<h4 class="modal-title">Tambah User</h4>
					<button type="button" class="btn btn-block btn-danger btn-sm" aria-label="Close"
						onclick="closeAddUserModal()">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

						<tr>
								<td style='width:40%' class='bg'> <b> Posisi: </b><b style='color:red;'> * </b> </td>
								<td>
									<select id='posisi' name='posisi' onchange='generateUserID();' style='width:100%' >
										<option value=''>PILIH POSISI</option>
										<option value='JALIN'>JALIN</option>
										<option value='BANK'>BANK</option>
										<!-- <option value='KANCAKO'>KANCAKO</option> -->
										 <option value='CABANG_POOLING'>CABANG POOLING</option>
										 <option value='CABANG'>CABANG</option>
										<option value='PJPUR_PUSAT'>PJPUR PUSAT</option>
										<option value='PJPUR'>PJPUR</option>

										

									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Sentra Kas: </b> </td>
								<td> <select id='kd_rcc' name='kd_rcc' type='' style='width:100%' onchange="generateUserID();">
									<option value=''>PILIH SENTRA KAS</option>
										<?php foreach ($bank as $key => $value) {

											if (strtolower($value->tipe) != "cabang_pooling")
												continue;
											?>
											<option value="<?= $value->kode_cabang ?>"
												data-singkatan="<?php echo $value->singkatan; ?>"
												data-kd_cabang="<?php echo $value->kode_cabang; ?>"
												>
												<?= $value->kode_cabang . " - " . $value->nama_cabang ?></option>
												
										<?php } ?>
									</select>

								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Pengelola ATM: </b> </td>
								<td> <select id='pengelola_atm' name='pengelola_atm' type='' style='width:100%'  onchange="generateUserID();">
									<option value=''>PILIH PENGELOLA ATM</option>
										<?php foreach ($bank as $key => $value) {

											if (strtolower($value->tipe) != "cabang")
												continue;
											?>
											<option value="<?= $value->kode_cabang ?>"
											    data-singkatan="<?php echo $value->singkatan; ?>"
												data-pengelola_atm="<?php echo $value->kode_cabang; ?>">
												<?= $value->kode_cabang . " - " . $value->nama_cabang ?></option>
										<?php } ?>
									</select>

								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Depot: </b> </td>
								<td> <select id='depot_comm' name='depot_comm' type='' style='width:100%' onchange="filterDepotId();generateUserID();getServicer();" >
										<option value=''>PILIH DEPOT</option>
										<?php foreach ($pjpur_pusat as $key => $value) {

											// if (strtolower($value->tipe) == "cabang_pooling")
											// 	continue;
											?>
											<option value="<?= $value->depot ?>"
											data-depot="<?php echo $value->depot; ?>"
											data-servicer="<?php echo $value->servicer; ?>"
											>
												<?= $value->depot . " - " . $value->depot_name ?></option>
										<?php } ?>
									</select>

								</td>
							</tr>

							<!-- <tr>
								<td style='width:40%' class='bg'> <b> Depot Id: </b> </td>
								<td> <select id='depot_atm' name='depot_atm' type='' style='width:100%' onchange="generateUserID();">
										<option value=''>PILIH DEPOT ID</option>
										<?php foreach ($pjpur as $key => $value) {

											// if (strtolower($value->tipe) == "cabang_pooling")
											// 	continue;
											?>
											<option value="<?= $value->depot_id ?>"
											data-depot_id="<?php echo $value->depot_id; ?>"
											>
												<?= $value->depot_id . " - " . $value->nama_pjpur ?></option>
										<?php } ?>
									</select>

								</td>
							</tr> -->
							<tr>
								<td style='width:40%' class='bg'><b>Depot Id:</b></td>
								<td>
									<select id='depot_atm' name='depot_atm' style='width:100%' onchange="generateUserID();">
										<option value=''>PILIH DEPOT ID</option>
										<?php foreach ($pjpur as $key => $value): ?>
											<option 
												value="<?= $value->depot_id ?>" 
												data-depot_id="<?= $value->depot_id; ?>"
												data-depot_parent="<?= $value->depot; ?>">
												<?= $value->depot_id . " - " . $value->nama_pjpur ?>
											</option>
										<?php endforeach; ?>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Akses Level: </b><b style='color:red;'> * </b>
								</td>
								<td>

									<select id='status_ps' name='status_ps' style='width:100%' onchange="generateUserID();">
										<option value=''>PILIH AKSES LEVEL</option>
										<option value='OPERATOR'>OPERATOR</option>
										<option value='SUPERVISOR'>SUPERVISOR</option>
										<!-- <option value='ADMIN'>ADMIN</option> -->
										<option value='MONITORING'>MONITORING</option>

									</select>

								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Status: </b><b style='color:red;'> *
									</b> </td>
								<td>
									<select id='aktif_ps' name='aktif_ps' style='width:100%'>
										<option value=''>PILIH STATUS</option>
										<option value='ACTIVE'>ACTIVE</option>
										<option value='INACTIVE'>INACTIVE</option>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Tanggal Efektif: </b><b style='color:red;'> * </b>
								</td>
								<td> <input id='tgl_aktif' name='Tgl_aktif' type='date' style='width:100%'
										onchange='validateDate()'>
								</td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> User ID: </b><b style='color:red;'> * </b> </td>
								<td>
									<input id='userid' name='Userid' type='text' style='width:100%' maxlength="21"
										required>
									<span id='userid-error' style='color:red; display:none;'>Password must be exactly 20
										characters
										long</span>
								</td>
							</tr>

						     <tr>
								<td style='width:40%' class='bg'> <b> Nama: </b><b style='color:red;'> * </b> </td>
								<td> <input id='nama' name='Nama' type='' style='width:100%' required></td>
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
								<td style='width:40%' class='bg'> <b> Kode Depo: </b><b style='color:red;'> * </b> </td>
								<td> <input id='kd_depo' name='kd_depo' type='' style='width:100%'></td>
							</tr>


							<!-- <tr>
								<td style='width:40%' class='bg'> <b> Password: </b><b style='color:red;'> * </b> </td>
								<td> <input id='pass' name='XPassword' type='password' style='width:100%' maxlength="12"
										required>
									<span id='pass-error' style='color:red; display:none;'>Password must be exactly 12
										characters
										long</span>
								</td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Confirm Password: </b><b style='color:red;'> *
									</b> </td>
								<td> <input id='pass2' name='XPassword2' type='password' style='width:100%'
										maxlength="12" required>
									<span id='pass2-error' style='color:red; display:none;'>Password must be exactly 12
										characters
										long</span>
								</td>
							</tr> -->

							<!-- <tr id="row_nasabah" hidden="true">
								<td style='width:40%' class='bg'> <b> Posisi Nasabah: </b><b style='color:red;'> * </b>
								</td>
								<td>


									<select id='posisi_nasabah' name='posisi_nasabah'>
										<option value=''>PILIH POSISI NASABAH</option>
										<option value='KANTOR PUSAT'>KANTOR PUSAT</option>
										<option value='KANTOR CABANG'>KANTOR CABANG</option>
										<option value='SUB CORPORATE'>SUB CORPORATE</option>

									</select>
								</td>
							</tr> -->
							<!-- <tr id="row_group" hidden="true">
								<td style='width:40%' class='bg'> <b> Group: </b><b style='color:red;'> * </b> </td>
								<td>
									<select id='kd_group' name='kd_group' onChange='cekPosisi()'>
										<option value=''>PILIH GROUP</option>
										<?php
										$ex = [];
										foreach ($cif as $key => $value):
											# code...
											if (!in_array($value->group_id, $ex)) {

												$ex[] = $value->group_id;
											} else {
												continue;
											}
											?>
											<option value='<?= $value->group_id ?>'>
												<?= $value->group_id . " - " . $value->name ?>
											</option>
										<?php endforeach; ?>
									</select>
							</tr> -->
							<!-- <tr id="row_corporate" hidden="true">
								<td style='width:40%' class='bg'> <b> Corporate: </b><b style='color:red;'> * </b> </td>
								<td>
									<select id='kd_corporate' name='kd_corporate' onChange='cekPosisi()'>
										<option value=''>PILIH CORPORATE</option>
									</select>
							</tr> -->
							<!-- <tr id="row_cashpoint" hidden="true">
								<td style='width:40%' class='bg'> <b> Cashpoint: </b><b style='color:red;'> * </b> </td>
								<td>
									<select id='kd_cashpoint' name='kd_cashpoint' onChange='cekPosisi()'>
										<option value=''>PILIH CASHPOINT</option>
									</select>
							</tr> -->
							<!-- <tr id='field_depot'>
								<td style='width:40%' class='bg'> <b> Dept ATM: </b><b style='color:red;'> * </b> </td>
								<td> <select id='depot_id' name='depot_id' type='' style='width:100%'>
										<?php foreach ($pjpur as $key => $value) {

											// if (strtolower($value->tipe) == "cabang_pooling")
											// 	continue;
											?>
											<option value="<?= $value->depot_id ?>">
												<?= $value->depot_id . " - " . $value->pjpur ?></option>
										<?php } ?>
									</select>

								</td>
							</tr> -->
							<!-- <tr id='field_rcc'>
								<td style='width:40%' class='bg'> <b> RCC: </b><b style='color:red;'> * </b> </td>
								<td> <select id='kd_rcc' name='kd_rcc' type='' style='width:100%'>
										<?php foreach ($bank as $key => $value) {

											if (strtolower($value->tipe) != "cabang_pooling")
												continue;
											?>
											<option value="<?= $value->kode_cabang ?>">
												<?= $value->kode_cabang . " - " . $value->nama_cabang ?></option>
										<?php } ?>
									</select>

								</td>
							</tr> -->


							<!-- <tr id='field_depo'>
								<td style='width:40%' class='bg'> <b> Depo: </b><b style='color:red;'> * </b> </td>
								<td> <select id='kd_depo' name='kd_depo' type='' style='width:100%'>
										<?php foreach ($bank as $key => $value) {

											if (strtolower($value->tipe) == "cabang_pooling")
												continue;
											?>
											<option value="<?= $value->kode_cabang ?>">
												<?= $value->kode_cabang . " - " . $value->nama_cabang ?></option>
										<?php } ?>
									</select>

								</td>
							</tr> -->

							<!-- <tr id="field_kd_bank" hidden="true	">
								<td style='width:40%' class='bg'> <b> Kode Bank: </b><b style='color:red;'> * </b> </td>
								<td> <input id='kode_bank' name='kode_bank' type='' style='width:100%'></td>
							</tr> -->
							<tr>
								<td style='width:40%' class='bg'> <b> Limit: </b><b style='color:red;'> * </b> </td>
								<td> <input id='limit' name='limit' type='' style='width:100%' oninput="this.value = formatNumber(this.value);"></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Email: </b> </td>
								<td> <input id='email' name='email' type='email' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Email Verified: </b> </td>
								<td>
									<select id='email_verified' name='email_verified' style='width:100%'>
										<option value='N'>N</option>
										<option value='Y'>Y</option>
									</select>
								</td>
							</tr>


							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button class="btn btn-block btn-success btn-sm" id="add" type="button" onclick="addUser()">
										<i class="fa fa-save mx-1"></i> Save
									</button>
								</td>
							</tr>
						</table>

				</form>

				<script>
					(function() {
						var fieldDepot = document.getElementById('field_depot');
						var fieldRcc = document.getElementById('field_rcc');
						var fieldDepo = document.getElementById('field_depo');
						if (fieldDepot && fieldRcc && fieldDepo) {
							fieldDepot.opacity = 1;
							fieldRcc.opacity = 0;
							fieldDepo.opacity = 0;
						}
					})();

					function cekPosisi() {
						var posisi = document.getElementById('posisi').value;
						if (posisi == "JALIN") {
							document.getElementById('field_depot').style.opacity = 0;
							document.getElementById('field_rcc').style.opacity = 0;
							document.getElementById('field_depo').style.opacity = 0;
						} else if (posisi == "DEPO") {
							document.getElementById('field_depot').style.opacity = 0;
							document.getElementById('field_rcc').style.opacity = 0;
							document.getElementById('field_depo').style.opacity = 1;
						} else if (posisi == "KANCAKO") {
							document.getElementById('field_depot').style.opacity = 0;
							document.getElementById('field_rcc').style.opacity = 1;
							document.getElementById('field_depo').style.opacity = 0;
						} if (posisi == "PJPUR") {
							document.getElementById('field_depot').style.opacity = 1;
							document.getElementById('field_rcc').style.opacity = 0;
							document.getElementById('field_depo').style.opacity = 0;
						} if (posisi == "BANK") {
							document.getElementById('field_depot').style.opacity = 0;
							document.getElementById('field_rcc').style.opacity = 0;
							document.getElementById('field_depo').style.opacity = 0;
						} if (posisi == "PJPUR_PUSAT") {
							document.getElementById('field_depot').style.opacity = 0;
							document.getElementById('field_rcc').style.opacity = 0;
							document.getElementById('field_depo').style.opacity = 0;
						}
					}


					function isValidUserEmail(email) {
						var em = (email || '').trim();
						if (!em) {
							alert('Mohon isi Email!');
							return false;
						}
						if (!/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(em)) {
							alert('Format email tidak valid!');
							return false;
						}
						return true;
					}

					function addUser() {
						var userId = document.getElementById('userid').value;
						var pass = document.getElementById('pass').value;
						var pass2 = document.getElementById('pass2').value;
						var nama = document.getElementById('nama').value;
						var tgl_aktif = document.getElementById('tgl_aktif').value;
						var aktif_ps = document.getElementById('aktif_ps').value;
						var status_ps = document.getElementById('status_ps').value;
						var posisi = document.getElementById('posisi').value;
						var limit = document.getElementById('limit').value;
						var email = document.getElementById('email').value;

						// Validasi input
						if (userId === "") {
							alert("User ID harus diisi!");
						// } else if (userId.length !== 15) {
						// 	alert("User ID harus 15 Karakter");
						} else if (userId.length > 21) {
		                   alert("User ID maksimal 21 Karakter");
						} else if (pass === "") {
							alert("Password harus diisi!");
						} else if (pass.length !== 12) {
							alert("Password harus 12 Karakter");
						} else if (pass2 === "") {
							alert("Confirm Password harus diisi!");
						} else if (pass !== pass2) {
							alert("Password dan Confirm Password tidak cocok!");
						} else if (nama === "") {
							alert("Nama harus diisi!");
						} else if (tgl_aktif === "") {
							alert("Tanggal Aktif harus diisi!");
						} else if (aktif_ps === "") {
							alert("Aktif/Inaktif harus diisi!");
						} else if (status_ps === "") {
							alert("Akses Level harus diisi!");
						} else if (posisi === "") {
							alert("Posisi harus diisi!");
						} else if (limit === "") {
							alert("Limit harus diisi!");
						} else if (!isValidUserEmail(email)) {
							return;
						} else {
							// Submit form jika semua validasi berhasil
							document.getElementById('submitForm').submit();
						}
					}

				</script>

			</div>


			<div class="modal-footer">


			</div>

		</div>
	</div>
</div>

<div class="modal" id="modal_modem_edit">
	<div class="modal-dialog">
		<div class="modal-content">

			<!-- Header Modal -->
			<div class="modal-header">
				<h4 class="modal-title">Edit User</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>

			<form action='' id='edit_submitForm' method='POST'>
				<input type='hidden' name='add' value='true'>
				<div class="modal-body">
					<table class='search' style='width:100%'>
						<input name='userid' type='' value='<?php echo $table_data[0]->userid ?>'>



						<tr>
							<td style='width:40%' class='bg'> <b> User ID: </b><b style='color:red;'> * </b> </td>
							<td>
								<input id='edit_userid' name='Userid' type='text' style='width:100%' maxlength="15"
									required>
								<span id='userid-error' style='color:red; display:none;'>Password must be exactly 15
									characters
									long</span>
							</td>
						</tr>

						<tr>
							<td style='width:40%' class='bg'> <b> Password: </b><b style='color:red;'> * </b> </td>
							<td> <input id='edit_pass' name='XPassword' type='password' style='width:100%'
									maxlength="12" required>
								<span id='pass-error' style='color:red; display:none;'>Password must be exactly 12
									characters
									long</span>
							</td>
						</tr>



						<tr>
							<td style='width:40%' class='bg'> <b> Confirm Password: </b><b style='color:red;'> * </b>
							</td>
							<td> <input id='edit_pass2' name='XPassword2' type='password' style='width:100%'
									maxlength="12" required>
								<span id='pass2-error' style='color:red; display:none;'>Password must be exactly 12
									characters
									long</span>
							</td>
						</tr>

						<tr>
							<td style='width:40%' class='bg'> <b> Nama: </b><b style='color:red;'> * </b> </td>
							<td> <input id='edit_nama' name='Nama' type='' style='width:100%' required></td>
						</tr>

						<tr>
							<td style='width:40%' class='bg'> <b> Tanggal Aktif: </b><b style='color:red;'> * </b> </td>
							<td> <input id='edit_tgl_aktif' name='Tgl_aktif' type='date' style='width:100%'
									onchange='validateDate()'>
							</td>
						</tr>


						<tr>
							<td style='width:40%' class='bg'> <b> Aktif / Inactive: </b><b style='color:red;'> * </b>
							</td>
							<td>
								<select id='edit_aktif_ps' name='aktif_ps'>
									<option value='ACTIVE'>ACTIVE</option>
									<option value='INACTIVE'>INACTIVE</option>
								</select>
							</td>
						</tr>


						<tr>
							<td style='width:40%' class='bg'> <b> Akses Level: </b><b style='color:red;'> * </b> </td>
							<td>

								<select id='edit_status_ps' name='status_ps'>
									<option value='OPERATOR'>OPERATOR</option>
									<option value='SUPERVISOR'>SUPERVISOR</option>
									<option value='ADMIN'>ADMIN</option>
									<option value='MONITORING'>MONITORING</option>

								</select>

							</td>
						</tr>

						<tr>
							<td style='width:40%' class='bg'> <b> Posisi: </b><b style='color:red;'> * </b> </td>
							<td>


								<select id='edit_posisi' name='posisi'>
									<option value='PJPUR'>PJPUR</option>
									<option value='RCC'>RCC</option>
									<option value='KANCAKO'>KANCAKO</option>
									<option value='BANK'>BANK</option>
									<option value='JALIN'>JALIN</option>

								</select>
							</td>
						</tr>


						<tr>
							<td style='width:40%' class='bg'> <b> Dept Comm: </b><b style='color:red;'> * </b> </td>
							<td> <input id='edit_depot_comm' name='depot_comm' type='' style='width:100%'></td>
						</tr>


						<tr>
							<td style='width:40%' class='bg'> <b> Dept ATM: </b><b style='color:red;'> * </b> </td>
							<td> <input id='edit_depot_atm' name='depot_atm' type='' style='width:100%'></td>
						</tr>



						<tr>
							<td style='width:40%' class='bg'> <b> RCC: </b><b style='color:red;'> * </b> </td>
							<td> <input id='edit_kd_rcc' name='kd_rcc' type='' style='width:100%'></td>
						</tr>


						<tr>
							<td style='width:40%' class='bg'> <b> Depo: </b><b style='color:red;'> * </b> </td>
							<td> <input id='edit_kd_depo' name='kd_depo' type='' style='width:100%'></td>
						</tr>


						<tr>
							<td style='width:40%' class='bg'> <b> Limit: </b><b style='color:red;'> * </b> </td>
							<td> <input id='edit_limit' name='limit' type='' style='width:100%'></td>
						</tr>

						<tr>
							<td style='width:40%' class='bg'> <b> Email: </b> </td>
							<td> <input id='edit_email' name='email' type='email' style='width:100%'></td>
						</tr>

						<tr>
							<td style='width:40%' class='bg'> <b> Email Verified: </b> </td>
							<td>
								<select id='edit_email_verified' name='email_verified' style='width:100%'>
									<option value='N'>N</option>
									<option value='Y'>Y</option>
								</select>
							</td>
						</tr>


						<tr>
							<td>

							</td>
							<td style='text-align:right'>
								<button id="edit_add" type="button" onclick="addUser()">Save</button>
							</td>
						</tr>
					</table>

			</form>

			<script>
				$(document).ready(function () {
					var group = $("#row_group");
					var corporate = $("#row_corporate");
					var cashpoint = $("#row_cashpoint");
					var kd_bank = $("#field_kd_bank");
					var data = JSON.parse('<?= json_encode($cif) ?>');
					$("#kd_group").change(function (e) {
						e.preventDefault();
						var group_id = $(this).val();
						var ciflist = data;
						var opt = "<option value=''>PILIH CORPORATE</option>";
						var ls = ciflist.filter(function (i, n) {
							// alert(i);
							return i.group_id == group_id;
						});
						console.log('ls :>> ', ls);
						if (ls.length > 0) {
							ls.forEach(corp => {
								if (opt.indexOf(corp.corporate_id + " - " + corp.corporate_name) == -1)
									opt += "<option value='" + corp.corporate_id + "'>" + corp.corporate_id + " - " + corp.corporate_name + "</option>";
							});
							$("#kd_corporate").html(opt);
							$("#kd_corporate").attr("disabled", false);
						} else {
							$("#kd_corporate").html(opt);
							$("#kd_corporate").attr("disabled", false);
						}

					});
					$("#kd_corporate").change(function (e) {
						e.preventDefault();
						var corporate_id = $(this).val();
						var ciflist = data;
						var opt = "<option value=''>PILIH CASHPOINT</option>";
						var ls = ciflist.filter(function (i, n) {
							// alert(i);
							return i.corporate_id == corporate_id;
						});
						console.log('ls :>> ', ls);
						if (ls.length > 0) {
							ls.forEach(corp => {
								if (opt.indexOf(corp.cashp_id + " - " + corp.cashpoint_name) == -1)
									opt += "<option value='" + corp.cashp_id + "'>" + corp.cashp_id + " - " + corp.cashpoint_name + "</option>";
							});
							$("#kd_cashpoint").html(opt);
						} else {
							$("#kd_cashpoint").html(opt);
						}

					});
					$("#posisi").change(function (e) {
						var posisi = $(this).val();
						if (posisi == "NASABAH") {
							$("#row_nasabah").removeAttr("hidden");
						} else {
							$("#row_nasabah").attr("hidden", "true");
							$("#row_nasabah").val("").change();
							group.attr("hidden", "true");
							group.val("").change();
							corporate.attr("hidden", "true");
							corporate.val("").change();
							cashpoint.attr("hidden", "true");
							cashpoint.val("").change();
						}
					});
					$("#posisi_nasabah").change(function (e) {
						var nasabah = $(this).val();
						console.log('nasabah :>> ', nasabah);
						if (nasabah == "KANTOR PUSAT") {
							group.removeAttr("hidden");
							corporate.attr("hidden", "true");
							cashpoint.attr("hidden", "true");
							corporate.attr("hidden", "true");
							corporate.val("").change();
							cashpoint.val("").change();
						} else if (nasabah == "KANTOR CABANG") {
							group.removeAttr('hidden');
							corporate.removeAttr('hidden');
							cashpoint.attr("hidden", "true");
							cashpoint.attr("hidden", "true");
							cashpoint.val("").change();
						} else {
							group.removeAttr('hidden');
							corporate.removeAttr('hidden');
							cashpoint.removeAttr('hidden');
						}

					});
				});


				function editUser() {
					var userId = document.getElementById('userid').value;
					var pass = document.getElementById('pass').value;
					var pass2 = document.getElementById('pass2').value;
					var nama = document.getElementById('nama').value;
					var tgl_aktif = document.getElementById('tgl_aktif').value;
					var aktif_ps = document.getElementById('aktif_ps').value;
					var status_ps = document.getElementById('status_ps').value;
					var posisi = document.getElementById('posisi').value;
					//var depot_comm = document.getElementById('depot_comm').value;
					var depot_atm = document.getElementById('depot_atm').value;
					var kd_rcc = document.getElementById('kd_rcc').value;
					var kd_depo = document.getElementById('kd_depo').value;
					var limit = document.getElementById('limit').value;
					var errorSpan = document.getElementById('pass-error');

					if (userId === "") {
						alert("User ID harus diisi!");
					}
					else if (userId.length !== 15) {
						alert("User ID harus 15 Karakter");
					}
					else if (pass === "") {
						alert("Password harus diisi!");
					}
					else if (pass.length !== 12) {
						alert("Password harus 12 Karakter");
					}
					else if (pass2 === "") {
						alert("Confirm Password harus diisi!");
					}
					else if (pass !== pass2) {
						alert("Confirmasi Password tidak sesuai");
					}
					else if (nama === "") {
						alert("Nama harus diisi!");
					}
					else if (tgl_aktif === "") {
						alert("Tanggal Aktif harus diisi!");
					}
					else if (aktif_ps === "") {
						alert("Aktif/Inaktif harus diisi!");
					}
					else if (status_ps === "") {
						alert("Akses Level harus diisi!");
					}
					else if (posisi === "") {
						alert("Posisi harus diisi!");
					}

					else if (limit === "") {
						alert("Limit harus diisi!");
					}
					else {
						document.getElementById('submitForm').submit();
						alert("User berhasil ditambahkan!");
					}

				}

			</script>

		</div>


		<div class="modal-footer">


		</div>

	</div>
</div>
</div>






<script>
	function setData(a, b, c) {

		if (b > 0) {
			document.getElementById('alokasi').value = b;
			document.getElementById('pemenuhan').value = 'Lebih dari Trip 1';
		} else {
			document.getElementById('alokasi').value = 0;
			document.getElementById('pemenuhan').value = 'Trip 1';

		}
		document.getElementById('denom').value = a;
		document.getElementById('total_amount_check').value = c;

	}



	function check() {
		var var_alokasi = document.getElementById('alokasi').value;
		var var_total_amount_check = document.getElementById('total_amount_check').value;
		var var_uang_diangkut = document.getElementById('uang_diangkut').value;

		flag = 0;

		if (parseInt(var_alokasi) > parseInt(var_total_amount_check)) {
			alert("Uang Alokasi tidak boleh lebih besar dari Total Order");
			flag++;
		}

		if (parseInt(var_uang_diangkut) > parseInt(var_alokasi)) {
			alert("Uang diangkut tidak boleh lebih besar dari Alokasi");
			flag++;
		}



		if (parseInt(var_uang_diangkut) <= 0) {
			alert("Uang diangkut tidak boleh Kosong");
			flag++;
		}

		if (flag == 0) {
			document.getElementById('formAlokasi').submit();
		}
	}

</script>

<script type="text/javascript">
	function confirmDelete() {
		return confirm('Are you sure you want to Delete this item?');
	}

	function confirmEdit() {
		return confirm('Are you sure you want to Edit this item?');
	}




</script>

<script>
function getServicer() {
    var select = document.getElementById('depot_comm');
    var kd_depoInput = document.getElementById('kd_depo');

	var selectedOption = select.options[select.selectedIndex];

	kd_depoInput.value = selectedOption.getAttribute('data-servicer');
}

var tableData = <?= json_encode($table_data) ?>;

function getUserModalInstance() {
	const el = document.getElementById('modal_modem');
	if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
		return bootstrap.Modal.getOrCreateInstance(el);
	}
	return null;
}

function openAddUserModal() {
	// #region agent log
	fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'549cc7'},body:JSON.stringify({sessionId:'549cc7',runId:'user-modal-open',hypothesisId:'E',location:'Setting/User.php:openAddUserModal',message:'openAddUserModal_called',data:{},timestamp:Date.now()})}).catch(()=>{});
	// #endregion
	try {
		resetAddUserForm();
		const modal = getUserModalInstance();
		if (modal) {
			modal.show();
		} else if (typeof $ !== 'undefined') {
			$('#modal_modem').modal('show');
		}
	} catch (err) {
		// #region agent log
		fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'549cc7'},body:JSON.stringify({sessionId:'549cc7',runId:'user-modal-open',hypothesisId:'E',location:'Setting/User.php:openAddUserModal',message:'openAddUserModal_error',data:{error:err && err.message ? err.message : String(err)},timestamp:Date.now()})}).catch(()=>{});
		// #endregion
	}
}

function closeAddUserModal() {
	const modal = getUserModalInstance();
	if (modal) {
		modal.hide();
	} else if (typeof $ !== 'undefined') {
		$('#modal_modem').modal('hide');
	}
	resetAddUserForm();
}

function resetAddUserForm() {
	const form = document.getElementById('submitForm');
	if (form) {
		form.reset();
	}
	document.getElementById('pass').value = '';
	document.getElementById('pass2').value = '';
	document.getElementById('userid').value = '';
	const titleEl = document.querySelector('#modal_modem .modal-title');
	if (titleEl) {
		titleEl.textContent = 'Tambah User';
	}
	handleDisableFields('');
	if (typeof $ !== 'undefined') {
		['kd_rcc', 'pengelola_atm', 'depot_comm', 'depot_atm'].forEach(function(id) {
			try {
				const $el = $('#' + id);
				if ($el.hasClass('select2-hidden-accessible')) {
					$el.val(null).trigger('change');
				}
			} catch (err) {
				// ignore select2 reset errors
			}
		});
	}
}

function setSelectValueById(selectId, value) {
	const el = document.getElementById(selectId);
	if (!el || value === null || value === undefined || value === '') {
		return;
	}
	const normalized = String(value).trim();
	el.value = normalized;
	if (el.value !== normalized) {
		for (let i = 0; i < el.options.length; i++) {
			if (String(el.options[i].value).toUpperCase() === normalized.toUpperCase()) {
				el.value = el.options[i].value;
				break;
			}
		}
	}
	if (typeof $ !== 'undefined' && $(el).hasClass('select2-hidden-accessible')) {
		$(el).val(el.value).trigger('change.select2');
	}
}

function normalizeDateInput(value) {
	if (!value) {
		return '';
	}
	const raw = String(value).trim();
	if (/^\d{4}-\d{2}-\d{2}/.test(raw)) {
		return raw.substring(0, 10);
	}
	return raw;
}

function duplicateUser(index) {
	// #region agent log
	fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'549cc7'},body:JSON.stringify({sessionId:'549cc7',runId:'user-modal-open',hypothesisId:'F',location:'Setting/User.php:duplicateUser',message:'duplicateUser_called',data:{index:index},timestamp:Date.now()})}).catch(()=>{});
	// #endregion
	try {
		if (!tableData || !tableData[index]) {
			return;
		}
		const row = tableData[index];

		resetAddUserForm();

		const posisiValue = row.posisi ? String(row.posisi).toUpperCase().replace(/\s+/g, '_') : '';
		setSelectValueById('posisi', posisiValue);
		handleDisableFields(document.getElementById('posisi').value);

		setSelectValueById('kd_rcc', row.kd_rcc || '');
		setSelectValueById('pengelola_atm', row.depo || '');
		setSelectValueById('depot_comm', row.depot_comm || '');

		if (typeof filterDepotId === 'function') {
			filterDepotId();
		}

		setSelectValueById('depot_atm', row.depot_atm || '');
		setSelectValueById('status_ps', row.status_ps || '');
		setSelectValueById('aktif_ps', row.aktif_ps || '');

		document.getElementById('tgl_aktif').value = normalizeDateInput(row.tgl_aktif);
		document.getElementById('nama').value = row.nama || '';

		const limitValue = row.limmit !== undefined && row.limmit !== null ? row.limmit : row.limit;
		document.getElementById('limit').value = limitValue ? formatNumber(String(limitValue)) : '';
		document.getElementById('kd_depo').value = row.kd_depo || '';
		document.getElementById('email').value = row.email || '';
		setSelectValueById('email_verified', (row.email_verified || 'N').toUpperCase() === 'Y' ? 'Y' : 'N');

		document.getElementById('pass').value = '';
		document.getElementById('pass2').value = '';

		if (typeof getServicer === 'function') {
			getServicer();
		}
		if (typeof generateUserID === 'function') {
			generateUserID(true);
		}

		document.querySelector('#modal_modem .modal-title').textContent = 'Duplikat User';
		const modal = getUserModalInstance();
		if (modal) {
			modal.show();
		} else if (typeof $ !== 'undefined') {
			$('#modal_modem').modal('show');
		}
	} catch (err) {
		// #region agent log
		fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'549cc7'},body:JSON.stringify({sessionId:'549cc7',runId:'user-modal-open',hypothesisId:'F',location:'Setting/User.php:duplicateUser',message:'duplicateUser_error',data:{error:err && err.message ? err.message : String(err)},timestamp:Date.now()})}).catch(()=>{});
		// #endregion
	}
}

function generateUserID(skipHandleDisable) {
    const posisi = document.getElementById('posisi').value;
    const userInput = document.getElementById('userid');
    const select = document.getElementById('kd_rcc');
    const select2 = document.getElementById('pengelola_atm');
    const select3 = document.getElementById('depot_comm');
    const select4 = document.getElementById('depot_atm');
    const akses = document.getElementById('status_ps'); // akses level

    const selectedOption = select.options[select.selectedIndex];
    const selectedOption2 = select2.options[select2.selectedIndex];
    const selectedOption3 = select3.options[select3.selectedIndex];
    const selectedOption4 = select4.options[select4.selectedIndex];
    const aksesValue = akses.value;

    // Kosongkan terlebih dahulu
    userInput.value = '';

    // Jalankan fungsi disable/enable field
    if (!skipHandleDisable) {
        handleDisableFields(posisi);
    }

    // Jika posisi belum dipilih atau masih "PILIH POSISI", hentikan
    if (!posisi || posisi === 'PILIH POSISI') return;

    // Tentukan prefix berdasarkan posisi
    let prefix = '';
    switch (posisi) {
        case 'JALIN': prefix = 'JLN'; break;
        case 'BANK':
        case 'CABANG_POOLING':
        case 'CABANG':
        case 'PJPUR_PUSAT':
        case 'PJPUR':
            prefix = '';
            break;
        default:
            prefix = '';
    }

    // Tentukan kode singkatan untuk akses level
    let aksesKode = '';
    switch (aksesValue) {
        case 'MONITORING': aksesKode = 'MTR'; break;
        case 'SUPERVISOR': aksesKode = 'SPR'; break;
        case 'OPERATOR': aksesKode = 'OPR'; break;
        default: aksesKode = ''; // kosong jika belum pilih
    }

    // Tambahan huruf berdasarkan posisi
    if (posisi === 'CABANG_POOLING') {
        aksesKode += '_B';
    } else if (posisi === 'CABANG') {
        aksesKode += '_A';
    }

    // Susun format dasar tanpa sequence
	    let baseParts = [];

    if (posisi === 'CABANG') {
        // ⚙️ HILANGKAN data-kd_cabang untuk posisi CABANG
        baseParts = [
            prefix,
            selectedOption2?.getAttribute('data-singkatan'),
            selectedOption2?.getAttribute('data-pengelola_atm'),
            selectedOption3?.getAttribute('data-depot'),
            selectedOption4?.getAttribute('data-depot_id'),
            aksesKode
        ].filter(Boolean);
	} else if (posisi === 'PJPUR') {
    // ⚙️ KHUSUS POSISI PJPUR
		baseParts = [
			prefix,
			selectedOption2?.getAttribute('data-singkatan'),
			selectedOption2?.getAttribute('data-pengelola_atm'),
			selectedOption4?.getAttribute('data-depot_id'),
			aksesKode
		].filter(Boolean);
    } else {
        // Default (semua atribut digunakan)
        baseParts = [
            prefix,
            selectedOption?.getAttribute('data-singkatan'),
            selectedOption?.getAttribute('data-kd_cabang'),
            selectedOption2?.getAttribute('data-singkatan'),
            selectedOption2?.getAttribute('data-pengelola_atm'),
            selectedOption3?.getAttribute('data-depot'),
            selectedOption4?.getAttribute('data-depot_id'),
            aksesKode
        ].filter(Boolean);
    }

    const baseID = baseParts.join('_').toUpperCase();

    // Cari sequence terakhir
    let maxSeq = 0;
    tableData.forEach(item => {
        if (item.userid && item.userid.startsWith(baseID)) {
            const match = item.userid.match(/_(\d+)$/);
            if (match) {
                const num = parseInt(match[1], 10);
                if (num > maxSeq) maxSeq = num;
            }
        }
    });

    // Sequence berikutnya
    const nextSeq = String(maxSeq + 1).padStart(2, '0');

    // Gabungkan semuanya
    userInput.value = `${baseID}_${nextSeq}`;
}

// Fungsi untuk disable/enable + kosongkan field berdasarkan posisi
function handleDisableFields(posisi) {
    const select = document.getElementById('kd_rcc');
    const select2 = document.getElementById('pengelola_atm');
    const select3 = document.getElementById('depot_comm');
    const select4 = document.getElementById('depot_atm');

    const destroySelect2 = (el) => {
        if (typeof $ !== 'undefined' && el && $(el).hasClass('select2-hidden-accessible')) {
            $(el).select2('destroy');
        }
    };

    // Reset semua ke aktif
    [select, select2, select3, select4].forEach(el => {
        if (el) {
            el.disabled = false;
        }
    });

    // Fungsi bantu: disable + kosongkan value
    const disableAndClear = (...elements) => {
        elements.forEach(el => {
            if (!el) {
                return;
            }
            destroySelect2(el);
            el.value = '';
            el.disabled = true;
        });
    };

    // Jika posisi belum dipilih atau masih "PILIH POSISI" => disable semua
    if (!posisi || posisi === 'PILIH POSISI') {
        disableAndClear(select, select2, select3, select4);
        if (typeof initUserSelect2 === 'function') {
            initUserSelect2();
        }
        return;
    }

    // Kondisi per posisi
    switch (posisi) {
        case 'JALIN':
        case 'BANK':
            disableAndClear(select, select2, select3, select4);
            break;

        case 'CABANG_POOLING':
            disableAndClear(select2, select3, select4);
            break;

        case 'CABANG':
            disableAndClear(select3, select4);
            break;

        case 'PJPUR_PUSAT':
            disableAndClear(select, select2, select4);
            break;

        case 'PJPUR':
            disableAndClear(select, select2);
            break;

        default:
            break;
    }

    if (typeof initUserSelect2 === 'function') {
        initUserSelect2();
    }
}

// Format angka dengan titik ribuan
function formatNumber(num) {
    if (num === null || num === undefined || num === "") {
        return "";
    }
    num = num.toString().replace(/\./g, '');
    return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
}

// Jalankan saat halaman pertama kali dimuat
window.onload = function() {
    const posisi = document.getElementById('posisi').value;
    handleDisableFields(posisi);
};
</script>

<script>
document.getElementById('toggle-pass')?.addEventListener('click', function() {
    const input = document.getElementById('pass');
    if (input.type === 'password') {
        input.type = 'text';
        this.textContent = '🙈'; // ubah ikon
    } else {
        input.type = 'password';
        this.textContent = '👁️';
    }
});

document.getElementById('toggle-pass2')?.addEventListener('click', function() {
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

<script>
const userSearchableSelectIds = ['kd_rcc', 'pengelola_atm', 'depot_comm', 'depot_atm'];

function getUserSelect2Opts() {
	return {
		dropdownParent: $('#modal_modem'),
		width: '100%'
	};
}

function initUserSelect2() {
	if (typeof $ === 'undefined' || !$.fn.select2) {
		// #region agent log
		fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'549cc7'},body:JSON.stringify({sessionId:'549cc7',runId:'user-select2-init',hypothesisId:'A',location:'Setting/User.php:initUserSelect2',message:'select2_unavailable',data:{hasJQuery:typeof $ !== 'undefined',hasSelect2:typeof $ !== 'undefined' && !!$.fn.select2},timestamp:Date.now()})}).catch(()=>{});
		// #endregion
		return;
	}

	const initResults = {};
	userSearchableSelectIds.forEach(function(id) {
		const $el = $('#' + id);
		if (!$el.length) {
			initResults[id] = 'missing';
			return;
		}
		if ($el.hasClass('select2-hidden-accessible')) {
			$el.select2('destroy');
		}
		if (!$el.prop('disabled')) {
			$el.select2(getUserSelect2Opts());
			initResults[id] = $el.hasClass('select2-hidden-accessible') ? 'ok' : 'failed';
		} else {
			initResults[id] = 'skipped_disabled';
		}
	});
	// #region agent log
	fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'549cc7'},body:JSON.stringify({sessionId:'549cc7',runId:'user-select2-init',hypothesisId:'B',location:'Setting/User.php:initUserSelect2',message:'select2_initialized',data:{results:initResults,optionCounts:userSearchableSelectIds.reduce(function(acc,id){var el=document.getElementById(id);acc[id]=el?el.options.length:0;return acc;},{})},timestamp:Date.now()})}).catch(()=>{});
	// #endregion
}

function reinitDepotAtmSelect2() {
	if (typeof $ === 'undefined' || !$.fn.select2) {
		return;
	}
	const $el = $('#depot_atm');
	if (!$el.length || $el.prop('disabled')) {
		return;
	}
	if ($el.hasClass('select2-hidden-accessible')) {
		$el.select2('destroy');
	}
	$el.select2(getUserSelect2Opts());
}

function filterDepotId() {
    const selectedDepot = document.getElementById('depot_comm').value;
    const depotAtmSelect = document.getElementById('depot_atm');

    if (!depotAtmSelect) return;

    // Simpan semua opsi awal (sekali saja)
    if (!depotAtmSelect.dataset.initialized) {
        depotAtmSelect.dataset.initialized = true;
        depotAtmSelect.dataset.allOptions = depotAtmSelect.innerHTML;
    }

    const allOptions = depotAtmSelect.dataset.allOptions;
    depotAtmSelect.innerHTML = allOptions;

    if (!selectedDepot) return;

    // Filter berdasarkan depot_parent
    const options = depotAtmSelect.querySelectorAll('option');
    options.forEach(option => {
        if (option.value === '') return; 
        const parentDepot = option.getAttribute('data-depot_parent');
        if (parentDepot !== selectedDepot) {
            option.remove();
        }
    });

    reinitDepotAtmSelect2();
}
</script>








