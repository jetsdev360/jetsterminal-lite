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
							<h2 class="display-6 mb-0">Setting User</h2>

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
						foreach ($table_data as $d) {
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
					<button type="button" class="close" data-dismiss="modal">&times;</button>
				</div>

				<form action='' id='submitForm' method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>



							<tr>
								<td style='width:40%' class='bg'> <b> User ID: </b><b style='color:red;'> * </b> </td>
								<td>
									<input id='userid' name='Userid' type='text' style='width:100%' maxlength="20"
										required>
									<span id='userid-error' style='color:red; display:none;'>Password must be exactly 20
										characters
										long</span>
								</td>
							</tr>

							<tr>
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
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama: </b><b style='color:red;'> * </b> </td>
								<td> <input id='nama' name='Nama' type='' style='width:100%' required></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Tanggal Aktif: </b><b style='color:red;'> * </b>
								</td>
								<td> <input id='tgl_aktif' name='Tgl_aktif' type='date' style='width:100%'
										onchange='validateDate()'>
								</td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Aktif / Inactive: </b><b style='color:red;'> *
									</b> </td>
								<td>
									<select id='aktif_ps' name='aktif_ps'>
										<option value='ACTIVE'>ACTIVE</option>
										<option value='INACTIVE'>INACTIVE</option>
									</select>
								</td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Akses Level: </b><b style='color:red;'> * </b>
								</td>
								<td>

									<select id='status_ps' name='status_ps'>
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
									<select id='posisi' name='posisi' onChange='cekPosisi()'>
										<option value=''>PILIH POSISI</option>
										<option value='NASABAH'>NASABAH</option>
										<option value='BANK'>BANK</option>
										<option value='KANCAKO'>KANCAKO</option>

										<option value='PJPUR_PUSAT'>PJPUR PUSAT</option>
										<option value='PJPUR'>PJPUR</option>

										<option value='JALIN'>JALIN</option>

									</select>
								</td>
							</tr>
							<tr id="row_nasabah" hidden="true">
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
							</tr>
							<tr id="row_group" hidden="true">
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
							</tr>
							<tr id="row_corporate" hidden="true">
								<td style='width:40%' class='bg'> <b> Corporate: </b><b style='color:red;'> * </b> </td>
								<td>
									<select id='kd_corporate' name='kd_corporate' onChange='cekPosisi()'>
										<option value=''>PILIH CORPORATE</option>
									</select>
							</tr>
							<tr id="row_cashpoint" hidden="true">
								<td style='width:40%' class='bg'> <b> Cashpoint: </b><b style='color:red;'> * </b> </td>
								<td>
									<select id='kd_cashpoint' name='kd_cashpoint' onChange='cekPosisi()'>
										<option value=''>PILIH CASHPOINT</option>
									</select>
							</tr>
							<tr id='field_depot'>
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
							</tr>
							<tr id='field_rcc'>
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
							</tr>


							<tr id='field_depo'>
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
							</tr>

							<tr id="field_kd_bank" hidden="true	">
								<td style='width:40%' class='bg'> <b> Kode Bank: </b><b style='color:red;'> * </b> </td>
								<td> <input id='kode_bank' name='kode_bank' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Limit: </b><b style='color:red;'> * </b> </td>
								<td> <input id='limit' name='limit' type='' style='width:100%'></td>
							</tr>

							


							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button id="add" type="button" onclick="addUser()">Add</button>
								</td>
							</tr>
						</table>

				</form>

				<script>

					document.getElementById('field_depot').opacity = 1;
					document.getElementById('field_rcc').opacity = 0;
					document.getElementById('field_depo').opacity = 0;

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

						// Validasi input
						if (userId === "") {
							alert("User ID harus diisi!");
						} else if (userId.length !== 15) {
							alert("User ID harus 15 Karakter");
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
							<td style='width:40%' class='bg'> <b> Email: </b><b style='color:red;'> * </b> </td>
							<td> <input id='edit_email' name='email' type='' style='width:100%'></td>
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





</body>
