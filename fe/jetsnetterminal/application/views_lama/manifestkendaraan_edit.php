<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
<link href="<?= base_url(''); ?>/assets/css/validate.css" rel="stylesheet" />
<style>
table.search
{
    border-spacing: 3px;
}
table.search td.bg
{
    font-family:tahoma;
    font-size:12px;
    padding:0.3em;
    background-color:#e8ecef;
    color: #2f4052;
    border:4px solid white;
}
td
{
    font-family:tahoma;
    font-size:12px;
}
th
{
    font-family:tahoma;
    font-size:12px;
    font-weight:bold;
}
</style>

<?php
$dt = json_decode($detail);
$table_data = $dt->data;
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<form action='' id='submitForm' method='POST' enctype="multipart/form-data">     
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Manifest Kendaraan Edit</h2>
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
<td style='width:40%' class='bg' > <b> Depot:   </b> </td>
<td><input name='depot' type='text' value='<?php echo $table_data[0]->depot ?>' readonly> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> No Polisi:   </b> </td>
<td><input name='no_polisi' type='text' value='<?php echo $table_data[0]->no_polisi ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Tahun Kendaraan:   </b> </td>
<td><input name='tahun_kendaraan' type='text' value='<?php echo $table_data[0]->tahun_kendaraan ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Jenis Kendaraan:   </b> </td>
<td><input name='jenis_kendaraan' type='text' value='<?php echo $table_data[0]->jenis_kendaraan ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b>Tgl Akhir STNK:   </b> </td>
<td><input name='tgl_akhir_stnk' id='tgl_akhir_stnk' type='date' value='<?php echo $table_data[0]->tgl_akhir_stnk ?>' > </td>
</tr>

<tr>
    <td style='width:40%' class='bg'><b>Image Kendaraan:</b></td>
    <td>
        <!-- Display the existing image if it exists -->
        <?php if (!empty($table_data[0]->image_kendaraan)): ?>
            <img src="<?php echo base_url('upload/kendaraan/'. $table_data[0]->image_kendaraan); ?>" alt="Image" style="width: 50px; height: auto;">
            <br>
            <small>Current image: <?php echo $table_data[0]->image_kendaraan; ?></small>
            <br>
        <?php endif; ?>
        <!-- File input to upload a new image -->
        <!-- <input name='image_kendaraan_edit' id='image_kendaraan_edit' type='file'> -->
		<input name="image_kendaraan_edit" id="image_kendaraan_edit" type="file" accept=".jpg,.jpeg,.png" onchange="validateImage()" style="width:100%">
		<span id="imageError" style="color: red;"></span>
		 <input name='img_before' id='img_before' type='hidden' value='<?php echo $table_data[0]->image_kendaraan ?>' >
    </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Status Kendaraan:   </b> </td>
<td>
<select name='status_kendaraan'>
<option value='<?php echo $table_data[0]->status_kendaraan ?>'><?php echo $table_data[0]->status_kendaraan ?></option>
<option value='AKTIF'>AKTIF</option>
<option value='TIDAK AKTIF'>TIDAK AKTIF</option>
</select></td>
</tr>
<!-- <tr>
<td style='width:40%' class='bg'> <b> Status Kendaraan: </b> </td>
<td>
<select name='status_kendaraan' id='status_kendaraan' style='width:100%'>
<option value='Pilih Status '>Pilih Status </option>
<option value='<?php echo $table_data[0]->status_kendaraan ?>' <?php if ($table_data[0]->status_kendaraan == 'AKTIF')
echo 'selected'; ?>>
AKTIF</option>
<option value='<?php echo $table_data[0]->status_kendaraan ?>' <?php if ($table_data[0]->status_kendaraan == 'TIDAK AKTIF')
echo 'selected'; ?>>
TIDAK AKTIF</option>
</select>
</td>
</tr> -->
<tr hidden>
<td style='width:40%' class='bg' > <b> ID:   </b> </td>
<td><input name='id' type='text' value='<?php echo $table_data[0]->id ?>' readonly> </td>
</tr>

</table>          
</td>
</tr>
</table>                 
</form>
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
</main>   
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
		var imgdt = "<?=$table_data[0]->image_kendaraan?>";
		var imgt = imgdt.length > 0 ? false : true;
		console.log('imgdt :>> ', imgt);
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
				image_kendaraan_edit: {
					required: imgt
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
				image_kendaraan_edit:{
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
<script>
function addUser() {
document.getElementById('submitForm').submit();
}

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
    const fileInput = document.getElementById('image_kendaraan_edit');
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
