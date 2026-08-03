<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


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

<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
		<div class="d-flex justify-content-between align-items-center">
				<div class="me-4">
						<h2 class="display-6 mb-0">CIF Titipan Warkat Detail</h2>
						
				</div>
				<div class="d-flex gap-2">
<form>        
<button type="button"  onclick="history.back()">Back</button>
						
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
<td style='width:40%' class='bg' > <b> Cashpoint Id:   </b> </td>
<td><input name='cashp_id' type='text' value='<?php echo $table_data[0]->cashp_id ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Sub Corporate Name:   </b> </td>
<td> <input name='sub_corporate_name' type='text' value='<?php echo $table_data[0]->sub_corporate_name ?>' disabled></td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> No SPK:   </b> </td>
<td> <input name='no_spk' type='text' value='<?php echo $table_data[0]->no_spk ?>' disabled></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> PJPUR:   </b> </td>
<td><input name='pjpur' type='text' value='<?php echo $table_data[0]->pjpur ?>' disabled></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Nama PJPUR:   </b> </td>
<td><input name='nama_pjpur' type='text' value='<?php echo $table_data[0]->nama_pjpur ?>' disabled></td>
</tr>


<tr>
<td style='width:40%' class='bg' > <b> WL Hari Kerja   </b> </td>
<td>
	<select name='wl_hari_kerja' disabled>
			<option value='<?php echo $table_data[0]->wl_hari_kerja ?>'><?php echo $table_data[0]->wl_hari_kerja ?></option>
			<option value='Y'>Ya</option>
      <option value='T'>Tidak</option>
			</select>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> WL Hari Libur   </b> </td>
<td> 
	<select name='wl_hari_libur' disabled>
			<option value='<?php echo $table_data[0]->wl_hari_libur ?>'><?php echo $table_data[0]->wl_hari_libur ?></option>
			<option value='Y'>Ya</option>
      <option value='T'>Tidak</option>
			</select>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> WL Sabtu Minggu   </b> </td>
<td> 
<select name='wl_sabtu_minggu' disabled>
			<option value='<?php echo $table_data[0]->wl_sabtu_minggu ?>'><?php echo $table_data[0]->wl_sabtu_minggu ?></option>
			<option value='Y'>Ya</option>
      <option value='T'>Tidak</option>
			</select>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Tarif:   </b> </td>
<td><input name='tarif' type='text' value='<?php echo $table_data[0]->tarif ?>' disabled></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Pembebanan Invoice:   </b> </td>
<td>
<input name='pembebanan_invoice' type='number' min="0" max="100" maxlenght='3' step="0.01" placeholder="0.00" value='<?php echo $table_data[0]->pembebanan_invoice ?>' disabled>
<span>%</span>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Lama Penitipan:   </b> </td>
<td><input name='lama_penitipan' type='text' value='<?php echo $table_data[0]->lama_penitipan ?>' disabled></td>
</tr>


<tr>
<td style='width:40%' class='bg' > <b> Bank Nasabah:   </b> </td>
<td><input name='bank_nasabah' type='text' value='<?php echo $table_data[0]->bank_nasabah ?>' disabled></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Rekening Kredit:   </b> </td>
<td><input name='rekening_kredit' type='text' value='<?php echo $table_data[0]->rekening_kredit ?>' disabled></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Kode Cabang:   </b> </td>
<td><input name='kode_cabang' type='text' value='<?php echo $table_data[0]->kode_cabang ?>' disabled></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Nama Cabang:   </b> </td>
<td><input name='nama_cabang' type='text' value='<?php echo $table_data[0]->nama_cabang ?>' disabled></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Batas Jam Operasional:   </b> </td>
<td><input name='batas_jam_operasional' type='text' value='<?php echo $table_data[0]->batas_jam_operasional ?>' disabled></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Email Bank:   </b> </td>
<td><input name='email_bank' type='text' value='<?php echo $table_data[0]->email_bank ?>' disabled></td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Email PJPUR:   </b> </td>
<td><input name='email_pjpur' type='text' value='<?php echo $table_data[0]->email_pjpur ?>' disabled></td>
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
<select  class="form-control" id="tag_add_modem" name="tag_add_modem"  required>
<option Value = "">Pilih</option>
<?php foreach($Tag_modem as $md){ ?>
<option value="<?= $md->tag?>"><?php echo ($md->tag);?></option>
<?php  } ?>
</select>
</div>

<div class="form-group">
<label for="exampleFormControlInput1"> Nama Sensor</label>
<input class='form-control' type='text' id="sensor_name_add_modem" name="sensor_name_add_modem"  required>
</div>

<div class="form-group">
<label for="exampleFormControlInput1"> OID</label>
<input class='form-control' type='text' id="oid_add_modem" name="oid_add_modem"  required>
</div>

</div>


<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
<button type="button" onclick="onmodem()"  class="btn btn-primary">Simpan</button>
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
<select  class="form-control" id="tag_add_router" name="tag_add_router"  required>
<option Value = "">Pilih</option>
<?php foreach($Tag_router as $tr){ ?>
<option value="<?= $tr->tag?>"><?php echo ($tr->tag);?></option>
<?php  } ?>
</select>
</div>

<div class="form-group">
<label for="exampleFormControlInput1"> Nama Sensor</label>
<input class='form-control' type='text' id="sensor_name_add_router" name="sensor_name_add_router"  required>
</div>

<div class="form-group">
<label for="exampleFormControlInput1"> OID</label>
<input class='form-control' type='text' id="oid_add_router" name="oid_add_router"  required>
</div>

</div>


<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
<button type="button" onclick="onrouter()"  class="btn btn-primary">Simpan</button>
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

var tagSensor = document.getElementById('tag_add_modem').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value=''; 
var nilaiOID = document.getElementById('oid_add_modem').value=''; 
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

var tagSensor = document.getElementById('tag_add_router').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value=''; 
var nilaiOID = document.getElementById('oid_add_router').value=''; 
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
'<?php foreach($Tag_router as $tr){ ?>'+
'<option value="<?= $tr->tag?>"><?php echo ($tr->tag);?></option>'+
'<?php  } ?>'+
'</select>'+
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




</body>
