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

$dt_peg = json_decode($listpegawai);
$table_data_peg = $dt_peg->data;

$dt_dri = json_decode($listdriver);
$table_data_dri = $dt_dri->data;

$dt_ken = json_decode($listkendaraan);
$table_data_ken = $dt_ken->data;
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Edit Route </h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>                   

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
<td style='width:40%' class='bg' > <b> Servicer:   </b> </td>
<td><input name='servicer' type='text' value='<?php echo $table_data[0]->servicer ?>' style='width:100%'> 

</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Depot ID:   </b> </td>
<td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' style='width:100%'> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Route Name:   </b> </td>
<td><input name='route_name' type='text' value='<?php echo $table_data[0]->route_name ?>' style='width:100%'> </td>
</tr>
<tr>
	<td style='width:40%' class='bg'> <b> Custody: </b> </td>
	<td>
		<select name="custody" id="custody" onchange="" style='width:100%'>
			<option value="">Pilih Custody</option>
			<?php if (!empty($table_data_peg)): ?>
				<?php foreach ($table_data_peg as $item): 
					// Periksa apakah cabang sedang dipilih (untuk keperluan edit)
					$selected = ($item->nama == $table_data[0]->custody) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

				?>
				<option value="<?php echo $item->nama; ?>" <?php echo $selected; ?>>
					<?php echo $item->nama; ?>
				</option>
				<?php endforeach; ?>
			<?php else: ?>
				<option value="">No pickups available</option>
			<?php endif; ?>
		</select>
	</td>
</tr>

<!-- <tr>
<td style='width:40%' class='bg' > <b> Custody:   </b> </td>
<td><input name='custody' type='text' value='<?php echo $table_data[0]->custody ?>' style='width:100%' > </td>
</tr> -->
<!-- <tr>
<td style='width:40%' class='bg' > <b> Custody 2:   </b> </td>
<td><input name='custody2' type='text' value='<?php echo $table_data[0]->custody2 ?>' style='width:100%' > </td>
</tr>-->
<tr>
	<td style='width:40%' class='bg'> <b> Custody 2: </b> </td>
	<td>
		<select name="custody2" id="custody2" onchange="" style='width:100%'>
			<option value="">Pilih Custody 2</option>
			<?php if (!empty($table_data_peg)): ?>
				<?php foreach ($table_data_peg as $item): 
					// Periksa apakah cabang sedang dipilih (untuk keperluan edit)
					$selected = ($item->nama == $table_data[0]->custody2) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

				?>
				<option value="<?php echo $item->nama; ?>" <?php echo $selected; ?>>
					<?php echo $item->nama; ?>
				</option>
				<?php endforeach; ?>
			<?php else: ?>
				<option value="">No pickups available</option>
			<?php endif; ?>
		</select>
	</td>
</tr>
<!-- <tr>
<td style='width:40%' class='bg' > <b> Driver:   </b> </td>
<td><input name='driver' type='text' value='<?php echo $table_data[0]->driver ?>' style='width:100%' > </td>
</tr> -->
<!--<tr>
	<td style='width:40%' class='bg'> <b> Driver: </b> </td>
	<td>
		<select name="driver" id="driver" onchange="" style='width:100%'>
			<option>Pilih Driver</option>
			<?php if (!empty($table_data_dri)): ?>
				<?php foreach ($table_data_dri as $item): 
					// Periksa apakah cabang sedang dipilih (untuk keperluan edit)
					$selected = ($item->nama == $table_data[0]->driver) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

				?>
				<option value="<?php echo $item->nama; ?>" <?php echo $selected; ?>>
					<?php echo $item->nama; ?>
				</option>
				<?php endforeach; ?>
			<?php else: ?>
				<option value="">No pickups available</option>
			<?php endif; ?>
		</select>
	</td>
</tr>-->
<tr>
	<td style='width:40%' class='bg'> <b> Kendaraan: </b> </td>
	<td>
		<select name="kendaraan" id="kendaraan" onchange="" style='width:100%'>
			<option value="">Pilih Kendaraan</option>
			<?php if (!empty($table_data_ken)): ?>
				<?php foreach ($table_data_ken as $item): 
					// Periksa apakah cabang sedang dipilih (untuk keperluan edit)
					$selected = ($item->jenis_kendaraan == $table_data[0]->kendaraan) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

				?>
				<option value="<?php echo $item->jenis_kendaraan; ?>" <?php echo $selected; ?>>
					<?php echo $item->jenis_kendaraan; ?>
				</option>
				<?php endforeach; ?>
			<?php else: ?>
				<option value="">No pickups available</option>
			<?php endif; ?>
		</select>
	</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Pengawal:   </b> </td>
<td><input name='security' type='text' value='<?php echo $table_data[0]->security ?>' style='width:100%'> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> NIP Pengawal:   </b> </td>
<td><input name='nip_security' type='text' value='<?php echo $table_data[0]->nip_security ?>' style='width:100%' > </td>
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
 </body>

<script src="<?=base_url('assets/');?>js/select2.js"></script>
<script>
$("#custody").select2();
$("#custody2").select2();
$("#driver").select2();
$("#kendaraan").select2();		
</script>
