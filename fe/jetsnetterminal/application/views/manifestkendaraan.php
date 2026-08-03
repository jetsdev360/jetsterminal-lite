<?php defined("BASEPATH") or exit("No direct script access allowed"); ?>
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
$usrdepot = $this->session->userdata('depot_atm');
$dt = json_decode($list);
$table_data = $dt->data;
$posisi = $this->session->userdata('posisi');
?>

<div id="layoutDrawer_content">
	<?= $this->session->flashdata("message") ?>
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master Kendaraan</h2>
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
							<th>DEPOT ID</th>
							<th>NOMOR POLISI</th>
							<th>TAHUN KENDARAAN</th>
							<th>JENIS KENDARAAN</th>
							<th>TGL AKHIR STNK</th>
							<th>STATUS KENDARAAN</th>
							<th>FOTO KENDARAAN</th>
							<th>
								&nbsp;
								&nbsp;
								&nbsp;
								ACTION
								&nbsp;
								&nbsp;
								&nbsp;
							</th>
						</tr>
					</thead>
					<tbody>

						<?php foreach ($table_data as $d) {
							if (strtolower($posisi) != 'jalin') {
							if ($d->depot != $usrdepot)
								continue;
						}
							$dpt = $d->depot;
							$kenData = base64url_encode($d->id);
							echo "<tr>        
									<td>$d->depot</td>
									<td>$d->no_polisi</td>            
									<td>$d->tahun_kendaraan</td>
									<td>$d->jenis_kendaraan</td>
									<td>$d->tgl_akhir_stnk</td>
									<td>$d->status_kendaraan</td>
									<td><a href='#' class='pop'> <img src='" . base_url('upload/kendaraan/' . $d->image_kendaraan) . "' alt='$d->image_kendaraan' style='width: 50px; height: auto;'></a></td>
									<td>
									<center>
											<table>
											<tr>
											<td> 
											<form action='Manifestkendaraan/view' method='POST' onsubmit='' style='display: inline;'>
											<input name='id' type='hidden' value='$kenData'>
											<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
											</form>
											</td>
											";

												if (strtolower($posisi) != "jalin"){
													echo "
											<td> 
											<form action='Manifestkendaraan/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
											<input name='id' type='hidden' value='$kenData'>
											<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
											</form>
											</td>
											<td>	
											<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
											<input name='delete' type='hidden' value='true'>
											<input name='id' type='hidden' value='$kenData'>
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
						} ?>
					</tbody>
				</table>
			</div>
	</main>
	<div class="modal" id="modal_modem">
		<div class="modal-dialog">
			<div class="modal-content">

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah Master Kendaraan</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' method='POST' enctype="multipart/form-data">
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<tr>
								<td style='width:40%' class='bg'> <b> Depot: </b> </td>
								<td> <input name='depot' type='' style='width:100%'
										value="<?= $this->session->userdata('depot_atm') ?>" readonly></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> No Polisi: </b> </td>
								<td> <input name='no_polisi' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Tahun Kendaraan: </b> </td>
								<td> <input name='tahun_kendaraan' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Jenis Kendaraan:: </b> </td>
								<td> <input name='jenis_kendaraan' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Tgl Akhir STNK: </b> </td>
								<td> <input name='tgl_akhir_stnk' id='tgl_akhir_stnk' type='date' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Image Kendaraan: </b> </td>
								<td> 
									<!-- <input name='image_kendaraan' id='image_kendaraan' type='file' style='width:100%'> -->
									<input name="image_kendaraan" id="image_kendaraan" type="file" accept=".jpg,.jpeg,.png" onchange="validateImage()" style="width:100%">
									<span id="imageError" style="color: red;"></span>
								</td>
							</tr>





							<tr>
								<td style='width:40%' class='bg'> <b> Status Kendaraan : </b> </td>
								<td>
									<select name='status_kendaraan'>
										<!-- <option value='ADA'>ADA</option>
										<option value='TIDAK ADA'>TIDAK ADA</option> -->
										<option value='AKTIF'>AKTIF</option>
										<option value='TIDAK AKTIF'>TIDAK AKTIF</option>
									</select>
								</td>
							</tr>

							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button class="btn btn-block btn-success btn-sm" type="submit" >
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
				depot: {
					required: true,
				},
				no_polisi: {
					required: true
				},
				tahun_kendaraan: {
					required: true
				},
				jenis_kendaraan:{
					required: true,
				},
				tgl_akhir_stnk:{
					required: true,
				},
				status_kendaraan: {
					required: true
				},
				image_kendaraan: {
					required: true
				},
				
			},
			messages: {
				depot: {
					required: "Mohon Isi Depot!",
				},
				no_polisi: {
					required: "Mohon Isi No",
					
				},
				tahun_kendaraan: {
					required: "Mohon isi Tahun Kendaraan",
				},
				jenis_kendaraan: {
					required: "Mohon Pilih Jenis Kendaraan!",
				},
				tgl_akhir_stnk: {
					required: "Mohon isi Tanggal Akhir STNK!",
				},
				status_kendaraan: {
					required: "Mohon Pilih Status Kendaraan!",
				},
				image_kendaraan:{
					required: "Mohon Upload Foto!",
				},
				
			},
			submitHandler: function (form) { 
				confirmInsertJQ(form);
				return false; 
			}
		});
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
	$(document).ready(function () {
		$('.pop').on('click', function () {
			$('.imagepreview').attr('src', $(this).find('img').attr('src'));
			$('#imagemodal').modal('show');
		});
		$('.close').click(function (e) {
			e.preventDefault();
			$('#imagemodal').modal('hide');
		});
	});
</script>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dueDateInput = document.getElementById('tgl_akhir_stnk');
        const today = new Date().toISOString().split('T')[0]; // Mengambil tanggal hari ini dalam format YYYY-MM-DD
        dueDateInput.setAttribute('min', today); // Menetapkan atribut min dengan tanggal hari ini

        dueDateInput.addEventListener('input', function() {
            if (dueDateInput.value < today) {
                alert('Tanggal Akhir STNK tidak boleh kurang dari tanggal hari ini.');
                dueDateInput.value = today; // Mengatur ulang tanggal ke hari ini jika tanggal tidak valid
            }
        });
    });
</script>
<script>
function validateImage() {
    const fileInput = document.getElementById('image_kendaraan');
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
</script>
</body>
