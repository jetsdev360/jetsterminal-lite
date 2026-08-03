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
</style>
<?php

$dt = json_decode($detail);
$table_data = $dt->data;


?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<form action='' id='submitForm' method='POST' enctype="multipart/form-data">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master Pegawai Edit</h2>

						</div>
						<div class="d-flex gap-2">
								<button class="btn btn-block btn-success btn-sm" type="submit">
								<i class="fa fa-save"></i> Save
								</button>

								<button class="btn btn-block btn-secondary btn-sm" type="button" onclick="history.back()">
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
<td style='width:40%' class='bg' > <b> Depot Id:   </b> </td>
<td><input name='depot' type='text' value='<?php echo $table_data[0]->depot ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Name:   </b> </td>
<td> <input name='nama' type='text' value='<?php echo $table_data[0]->nama ?>' ></td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> NIP:   </b> </td>
<td> <input name='nip' type='text' value='<?php echo $table_data[0]->nip ?>' maxlength='20'></td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Handphone:   </b> </td>
<td> <input name='handphone'  id='handphone' type='text' maxlength='20'   value='<?php echo $table_data[0]->handphone ?>'  >
     </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Jabatan:   </b> </td>
<td>
<select name='jabatan'>
<option value='<?php echo $table_data[0]->jabatan ?>'><?php echo $table_data[0]->jabatan ?></option>
<option>Pilih Jabatan</option>
<option value='PEGAWAI'>PEGAWAI</option>
<!--<option value='DRIVER'>DRIVER</option>-->
<option value='SUPERVISOR'>SUPERVISOR</option>
</select>
</td>
</tr>

<tr>
    <td style='width:40%' class='bg'><b> Role: </b></td>
    <td>
        <select name="role" >
            <?php 
                $currentRole = $table_data[0]->role;
                $roles = ['ON DUTY', 'OFF DUTY'];
            ?>

           

            <!-- Opsi default -->
            <option value="">Pilih Role</option>
			<!-- Tampilkan role saat ini -->
            <option value="<?= $currentRole ?>" selected><?= $currentRole ?></option>
            <!-- Tampilkan role lain tanpa duplikasi -->
            <?php foreach ($roles as $r): ?>
                <?php if ($r != $currentRole): ?>
                    <option value="<?= $r ?>"><?= $r ?></option>
                <?php endif; ?>
            <?php endforeach; ?>
        </select>
    </td>
</tr>


<tr>
<td style='width:40%' class='bg' > <b> Identitas:   </b> </td>
<td>
<select name='identitas'>
<option value='<?php echo $table_data[0]->identitas ?>'><?php echo $table_data[0]->identitas ?></option>
<option value='KTP'>KTP</option>
<!--<option value='SIM'>SIM</option>-->
</select>
</td>
</tr>


<tr>
<td style='width:40%' class='bg' > <b> No Kartu Identitas:   </b> </td>
<td><input name='no_kartu_identitas' type='text' maxlength='16' value='<?php echo $table_data[0]->no_kartu_identitas ?>' ></td>
</tr>


<tr>
    <td style='width:40%' class='bg'><b>Image:</b></td>
    <td>
        <!-- Display the existing image if it exists -->
        <?php if (!empty($table_data[0]->image_data)): ?>
            <img src="<?php echo base_url('upload/pegawai/'.$table_data[0]->no_kartu_identitas."/" . $table_data[0]->image_data); ?>" alt="Image" style="width: 100px; height: auto;">
            <br>
            <small>Current image: <?php echo $table_data[0]->image_data; ?></small>
            <br>
        <?php endif; ?>
        <!-- File input to upload a new image -->
        <!-- <input name='image_data_edit' id='image_data_edit' type='file'> -->
		<input name="image_data_edit" id="image_data_edit" type="file" accept=".jpg,.jpeg,.png" onchange="validateImage()" style="width:100%">
		<span id="imageError" style="color: red;"></span>
		<input name='image_data_before' id='image_data_before' type='hidden' value='<?php echo $table_data[0]->image_data ?>' >
    </td>
</tr>

<tr>
    <td style='width:40%' class='bg'><b>Image Identitas:</b></td>
    <td>
        <!-- Display the existing image identitas if it exists -->
        <?php if (!empty($table_data[0]->image_iden)): ?>
            <img src="<?php echo base_url('upload/pegawai/'.$table_data[0]->no_kartu_identitas."/" . $table_data[0]->image_iden); ?>" alt="Image Identitas" style="width: 100px; height: auto;">
            <br>
            <small>Current image: <?php echo $table_data[0]->image_iden; ?></small>
            <br>
        <?php endif; ?>
        <!-- File input to upload a new identitas image -->
        <!-- <input name='image_iden_edit' id='image_iden_edit' type='file'> -->
		<input name="image_iden_edit" id="image_iden_edit" type="file" accept=".jpg,.jpeg,.png" onchange="validateImageIden()" style="width:100%">
		<span id="imageidenError" style="color: red;"></span>
		<input name='image_iden_before' id='image_iden_before' type='hidden' value='<?php echo $table_data[0]->image_iden ?>' >
    </td>
</tr>


<tr>
<td style='width:40%' class='bg' > <b> Status Petugas:   </b> </td>
<td>
<select name='status_petugas'>
<option value='<?php echo $table_data[0]->status_petugas ?>'><?php echo $table_data[0]->status_petugas ?></option>
<option value='AKTIF'>AKTIF</option>
<option value='TIDAK AKTIF'>TIDAK AKTIF</option>
		</select>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Email:   </b> </td>
<td><input name='email' type='text' value='<?php echo $table_data[0]->email ?>' ></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> password:   </b> </td>
<td><input name='xpassword' type='text' value='<?php echo $table_data[0]->xpassword ?>' ></td>
</tr>

<tr hidden>
<td style='width:40%' class='bg' > <b> last_login:   </b> </td>
<td><input name='last_login' type='text' value='<?php echo $table_data[0]->last_login ?>' ></td>
</tr>

<tr hidden>
<td style='width:40%' class='bg' > <b> ip:   </b> </td>
<td><input name='ip' type='text' value='<?php echo $table_data[0]->ip ?>' ></td>
</tr>











							</table>



						</td>

					</tr>
				</table>





				</form>







			</div>











	</main>



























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
		var imgdt = "<?=$table_data[0]->image_data?>";
		var imgt = imgdt.length > 0 ? false : true;
		console.log('imgdt :>> ', imgt);

		var imgidn = "<?=$table_data[0]->image_iden?>";
		var imgi = imgidn.length > 0 ? false : true;
		console.log('imgdt :>> ', imgi);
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
				image_data_edit:{
					required: imgt,
				},
				image_iden_edit:{
					required: imgi,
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
				image_data_edit:{
					required: "Mohon Upload Foto!",
				},
				image_iden_edit:{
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
<script>

function addUser() {
	document.getElementById('submitForm').submit();
}

</script>

<script>
function validateImage() {
    const fileInput = document.getElementById('image_data_edit');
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
    const fileInput = document.getElementById('image_iden_edit');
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



	</body>
