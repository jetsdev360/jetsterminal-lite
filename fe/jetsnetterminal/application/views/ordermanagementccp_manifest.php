<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>


<link href="<?=base_url('');?>/assets/css/validate.css" rel="stylesheet" />
<style>

	table.search-m {
		border-spacing: 3px;
	}

	table.search-m td.bg {
		font-family: tahoma;
		font-size: 12px;
		padding: 0.3em;
		background-color: #e8ecef;
		color: #2f4052;
		border: 4px solid white;
	}

	table.search-m td {
		font-family: tahoma;
		font-size: 12px;
		/* text-align: center; */
		vertical-align: middle !important;
		/* padding: 0.5rem !important; */
	}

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

	table.search td {
		font-family: tahoma;
		font-size: 12px;
		text-align: center;
		vertical-align: middle !important;
		padding: 0.5rem !important;
	}

	table.search td div {
		width: 100%;
		text-align: right;
	}

	table.search th {
		font-family: tahoma;
		font-size: 12px;
		font-weight: bold;
		text-align: center !important;
	}
</style>
<?php


$dta = [];
$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
$kd_depo = $this->session->userdata('kd_depo');

?>
<div id="layoutDrawer_content">
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Manifest Cash Pick Up </h2>
						</div>
					</div>
					<!-- <div class="card-body p-4"> </div> -->
					<?php

						if ($_SERVER['REQUEST_METHOD'] === 'POST') {
							$_SESSION['tanggal'] = $_POST['tanggal'] ?? '';
						}
						// Ambil nilai dari session untuk form
						$tanggal = $_SESSION['tanggal'] ?? '';
						?>					
							
					<form action="" method="POST" target="" enctype="multipart/form-data">
							<input name='Search'  type='hidden' value='true'></input>
									<input hidden="true" name='tanggal' id='tanggal'  type='date' style='width:100%' value="<?php echo htmlspecialchars($tanggal); ?>">
								<br>
									<input class='btn btn-block btn-info btn-sm' name='submit' type='submit' style='width: 15%' value="Historical Data"></input>
								<br><br>
						</form>
					<table class="search" id="datatablesSimple">
						<thead>
							<tr>
								<th>ORDER DATE</th>
								<th>DUE DATE</th>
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
							</tr>
						</thead>
						<tbody>
							<?php $dta = [];
							foreach ($table_data as $key => $value) {
								$dta[$value->ref_order][] = $value;
							}
							foreach ($dta as $key => $val) {
								$today = date('Y-m-d');
								if ($val[0]->status_order =='Received' ) {
								$ref_order = base64url_encode($key);
								echo "<tr>        <td>" . $val[0]->tanggal . "</td>
								<td>" . $val[0]->due_date . "
								<td>$key</td>";
								$denom = "";
								$lembar = "";
								$cur = "";
								$typ = "";
								$nominal = "";
								$total = 0;
								foreach ($val as $key2 => $value) {
									$denom .= number_format($value->denom, 0, ",", ".") . "<br>";
									$stat = true;
									$lembar .= number_format($value->lembar, 0, ",", ".") . "<br>";
									$cur .= $value->currency . "<br>";
									$strr = str_replace("Notes", "LEMBAR", $value->type);
									$strr = str_replace("Coin", "KOIN", $strr);
									$typ .= $strr . "<br>";
									$nominal .= number_format($value->nominal, 0, ",", ".") . "<br>";
									$total += $value->nominal;
								}
								$total = number_format($total, 0, ",", ".");
								echo "
								<td>$cur</td>
								<td>$typ</td>
								<td><div>$denom<div></td>
								<td><div>$lembar<div></td>
								<td><div>$nominal<div></td>
								<td><div><strong>$total<strong><div></td>
								<td>" . $val[0]->status_order . "</td>
								<td><center>
								<table>
								<tr>";
								// $rss = true;
								// if($posisi == "KANCAKO" && $val[0]->kode_depo !=""){
								// 	$rss = false;
								// }
								if ($val[0]->status == 4 && $val[0]->due_date == date('Y-m-d')) {
									echo "<td>
									<button class='btn btn-block btn-info btn-sm' title='manifest' onclick='manifest_add(this)'>
									<i class='fa fa-plus'></i></button>
									</td>";
								}
								echo "
								<td> 
								<form action='" . base_url('OrderManagementCCP/viewManifest') . "' method='POST' onsubmit='' style='display: inline;'>
								<input name='ref_order' type='hidden' value='$ref_order'>
								<button class='btn btn-block btn-success btn-sm' title='Detail'>
								<i class='fa fa-eye'></i></button></form>
								</td>
								</tr>
								</table>
								</center>
								</td>
								</tr>";
							}
						 } ?>
						</tbody>
					</table>
				</div>
				<div class="modal" id="manifest_kas_masuk">
					<div class="modal-dialog">
						<div class="modal-content">

							<!-- Header Modal -->
							<div class="modal-header">
								<h4 class="modal-title">Tambah Manifest Cash Pick Up</h4>
								<button type="button" class="close" data-dismiss="modal" id="dismiss">&times;</button>
							</div>
							<form action='<?= base_url("OrderManagementCCP/addManifest") ?>' id='submitForm'
								method='POST'>

								<input type='hidden' name='add' value='true'>
								<div class="modal-body">
									<table class='search-m' style='width:100%'>
										<tr>
											<td style='width:40%' class='bg'> <b> Ref Mnf Order: </b> </td>
											<td> <input name='ref_mnf_order' id='ref_mnf_order' type='text'
													style='width:100%' value="<?= $lastref ?>" readonly>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Ref Order: </b> </td>
											<td> <input name='ref_order' id='ref_order' type='' style='width:100%'
													readonly></td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> Tanggal: </b> </td>
											<td> <input name='tanggal' type='text' value="<?php echo DATE('Y-m-d'); ?>"
													style='width:100%' readonly></td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> Jenis Order: </b> </td>
											<td> <input name='jenis_order' id='jenis_order' type='text' value=''
													style='width:100%' readonly>
											</td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> Pegawai: </b> </td>
											<td>
												<select name='pegawai'>
													<option value="">Pilih Pegawai</option>
													<?php foreach ($pegawai as $key => $value) {
														$nm = $value->nama;
														$arr = (array) $value;
														unset($arr['image_data']);
														unset($arr['image_iden']);
														$val = json_encode((object) $arr);
														?>
														<option value='<?= $val ?>'><?= $nm ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Driver: </b> </td>
											<td>
												<select name='driver'>
													<option value="">Pilih Driver</option>
													<?php foreach ($driver as $key => $value) {
														$nm = $value->nama;
														$arr = (array) $value;
														unset($arr['image_data']);
														unset($arr['image_iden']);
														$val = json_encode((object) $arr);
														?>
														<option value='<?= $val ?>'><?= $nm ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Security: </b> </td>
											<td> <input name='security' id='security' type='text' value=''
													style='width:100%'>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> No KTA: </b> </td>
											<td> <input name='no_kta' type='text' value='' style='width:100%'>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Jenis Kendaraan: </b> </td>
											<td>
												<select name='jenis_kendaraan'>
													<option value="">Pilih Kendaraan</option>
													<?php foreach ($kendaraan as $key => $value) {
														$nm = $value->jenis_kendaraan . " - " . $value->tahun_kendaraan . " - " . $value->no_polisi;
														$arr = (array) $value;
														unset($arr['image_kendaraan']);
														// unset($arr['image_iden']);
														$val = json_encode((object) $arr);
														?>
														<option value='<?= $val ?>'><?= $nm ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
									</table>


									<script>
										// function addUser() {
										// 	document.getElementById('submitForm').submit();
										// }
									</script>
								</div>
								<div class="modal-footer" style="margin: 20px;">
									<button class="btn btn-block btn-success btn-sm" type="submit">
										<i class="fa fa-save mx-1"></i> Save
									</button>
								</div>
							</form>
						</div>
					</div>
	</main>



	<script src="<?= base_url('assets/'); ?>js/jquery.validate.js"></script>

	<script type="text/javascript">
		// $("#add_manifest").on("click", function () {
		// 	$('#manifest_kas_masuk').show();
		// });
		$("#dismiss").on("click", function () {
			$('#manifest_kas_masuk').modal().hide();
		});
		// $("#manifest_add").on("click", function () {
		// 	var tr = $(this).closest('tr');
		// 	console.log(tr);
		// });
		function manifest_add(th) {
			var tr = $(th).closest('tr').parent().closest('tr');
			var rowdt = [];
			tr.find('td').each(function () {
				rowdt.push($(this).html())
			});
			console.log(rowdt[1]);
			$('#ref_order').val(rowdt[2]);
			$('#jenis_order').val("CASH PICKUP");
			$('#manifest_kas_masuk').show();
		}
		function validate(e, form) {
			e.preventDefault();
			console.log('WAA :>> ', WAA);
			var textbox = document.getElementById('security');
			if (textbox.val() === '') {
				textbox.setCustomValidity('Mohon Isi Data!');
			} else if (textbox.validity.typeMismatch) {
				textbox.setCustomValidity('Tipe Data Salah!');
			} else {
				textbox.setCustomValidity('');
			}

			return true;
		}
		function confirmDelete(e, form) {
			e.preventDefault();
			Swal.fire({
				title: "Are You Sure Want to Delete This?",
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
				showCancelButton: true,
				confirmButtonText: "Yes",
				cancelButtonText: "No",
				icon: "question"
			}).then((result) => {
				if (result.isConfirmed) {
					// form.submit();
				} else {
					return false;
				}
			});
		}
		function getManifestData() {

		}
		$(document).ready(function ($) {
			$('#submitForm').validate({ // initialize the plugin
				errorClass: "invalid",
				rules: {
					security: {
						required: true,
					},
					no_kta: {
						required: true,
						minlength: 15
					},
					pegawai: {
						required: true
					},
					driver: {
						required: true
					},
					jenis_kendaraan:{
						required: true
					}
				},
				messages: {
					security: {
						required: "Mohon Isi Data Security!",
					},
					no_kta: {
						required: "Mohon Isi Nomor Kartu Identitas!",
						minlength: "Masukkan Minimal 15 karakter!"
					},
					pegawai: {
						required: "Mohon Pilih Pegawai!"
					},
					driver: {
						required: "Mohon Pilih Driver!"
					},
					jenis_kendaraan:{
						required: "Mohon Pilih Kendaraan!"
					}
				},
				submitHandler: function (form) { // for demo
					form.submit(); // for demo
					return false; // for demo
				}
			});
		});
	</script>




	</body>
