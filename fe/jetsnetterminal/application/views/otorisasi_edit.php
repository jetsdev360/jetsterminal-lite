<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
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
// $dt2 = json_decode($bank);
// $table_data2 = $dt2->data;
// $dt3 = json_decode($pjpur);
// $table_data3 = $dt3->data;
// $dt4 = json_decode($mesin);
// $table_data4 = $dt4->data;
$dt5 = json_decode($servicer);
$table_data5 = $dt5->data;
$dt6 = json_decode($pjpur_pusat);
$table_data6 = $dt6->data;
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Otorisasi Edit</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>                   
<!-- <input type='submit' value='Save'> -->
<!-- <button type="button"  onclick="history.back()">Back</button> -->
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
<td style='width:40%' class='bg' > <b> Menu:   </b> </td>
<td><input name='menu' id='menu' type='text' value='<?php echo $table_data[0]->menu ?>' style='width:100%'> </td>
</tr>



	<!-- <tr>
								<td style='width:40%' class='bg'> <b>Servicer: </b> </td>
								<td> <input name='servicer' id='servicer' value='<?php echo $table_data[0]->servicer ?>' type='' style='width:100%' ></td>
							</tr> -->
							<tr>
							<td style='width:40%' class='bg'><b>Servicer:</b></td>
							<td>

							<select name="servicer" id="servicer" style='width:100%'>
							<option>Pilih Servicer</option>
							<?php if (!empty($table_data5)): ?>
							<?php foreach ($table_data5 as $item): 


							// Periksa apakah cabang sedang dipilih (untuk keperluan edit)
							$selected = ($item->servicer == $table_data[0]->servicer) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

							?>
							<option value="<?php echo $item->servicer; ?>"  <?php echo $selected; ?>>
							<?php echo $item->servicer; ?> - <?php echo $item->servicer_name; ?>
							</option>
							<?php endforeach; ?>
							<?php else: ?>
							<option value="">No pickups available</option>
							<?php endif; ?>
							</select>

							</td>
							</tr>
							
								<!-- <tr>
								<td style='width:40%' class='bg'> <b>Depot: </b> </td>
								<td> <input name='depot' id='depot' type=''value='<?php echo $table_data[0]->depot ?>' style='width:100%' ></td>
							</tr> -->
							<tr>
							<td style='width:40%' class='bg'><b>Depot:</b></td>
							<td>

							<select name="depot" id="depot" style='width:100%'>
							<option>Pilih Depot</option>
							<?php if (!empty($table_data6)): ?>
							<?php foreach ($table_data6 as $item): 


							// Periksa apakah cabang sedang dipilih (untuk keperluan edit)
							$selected = ($item->depot == $table_data[0]->depot) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

							?>
							<option value="<?php echo $item->depot; ?>"  <?php echo $selected; ?>>
							<?php echo $item->depot; ?> - <?php echo $item->depot_name; ?>
							</option>
							<?php endforeach; ?>
							<?php else: ?>
							<option value="">No pickups available</option>
							<?php endif; ?>
							</select>

							</td>
							</tr>
							
								<tr>
								<td style='width:40%' class='bg'> <b>Tanggal Mulai: </b> </td>
								<td> <input name='date_start' id='date_start' value='<?php echo $table_data[0]->date_start ?>' type='date' style='width:100%' ></td>
							</tr>
							
								<tr>
								<td style='width:40%' class='bg'> <b>Tanggal Selesai: </b> </td>
								<td> <input name='date_end' id='date_end'  value='<?php echo $table_data[0]->date_end ?>' type='date' style='width:100%' ></td>
							</tr>
							
							
							
							
<!-- <tr>
<td style='width:40%' class='bg'> <b> Status: </b> </td>
<td>
<label><input type="radio" id="status" name="status" value='<?php echo $table_data[0]->status ?>' <?php if ($table_data[0]->status == '0') echo 'checked'; ?> > Disable</label>
<label><input type="radio" id="status" name="status"  value='<?php echo $table_data[0]->status ?>' <?php if ($table_data[0]->status == '1') echo 'checked'; ?> > Active</label>
</td>
</tr> -->

<tr>
<td style='width:40%' class='bg'> <b> Status: </b> </td>
<td>
<label><input type="radio" id="status" name="status" value='0' <?php echo ($table_data[0]->status == '0') ? 'checked' : ''; ?> > Disable</label>
<label><input type="radio" id="status" name="status" value='1' <?php echo ($table_data[0]->status == '1') ? 'checked' : ''; ?> > Active</label>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Deskripsi:   </b> </td>
<td><input name='deskripsi' id='deskripsi' type='text' value='<?php echo $table_data[0]->deskripsi ?>' style='width:100%'> </td>
</tr>

<tr hidden='true'>
<td style='width:40%' class='bg' > <b> ID:   </b> </td>
<td><input name='id' id='id'  type='text' value='<?php echo $table_data[0]->id ?>' > </td>
</tr>



</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>  

<script src="<?=base_url('assets/');?>js/select2.js"></script>
<script>
// function updateKocabPooling() {
//     var select = document.getElementById('tid');
//     var ncInput = document.getElementById('merk');
//     var selectedOption = select.options[select.selectedIndex];
//     ncInput.value = selectedOption.getAttribute('data-merk');
// }
</script>

<script>
function updateKocab() {
    var select = document.getElementById('kode_cabang');
    var ncInput = document.getElementById('nama_cabang');
    var selectedOption = select.options[select.selectedIndex];
    ncInput.value = selectedOption.getAttribute('data-nama_cabang');
}
</script>
<script>
// function updateDepot() {
//     var select = document.getElementById('depot_id');
//     var dpInput = document.getElementById('pjpur');
//     var selectedOption = select.options[select.selectedIndex];
//     dpInput.value = selectedOption.getAttribute('data-depot');
// }

$("#tid").select2();
$("#kode_rcc").select2();
$("#depot_id").select2();
$("#servicer").select2();
$("#depot").select2();
</script>
</body>
