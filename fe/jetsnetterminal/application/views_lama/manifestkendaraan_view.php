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
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Manifest Kendaraan Detail</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>                   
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
<td><input name='depot' type='text' value='<?php echo $table_data[0]->depot ?>' disabled> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> No Polisi:   </b> </td>
<td><input name='no_polisi' type='text' value='<?php echo $table_data[0]->no_polisi ?>' disabled> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Tahun Kendaraan:   </b> </td>
<td><input name='tahun_kendaraan' type='text' value='<?php echo $table_data[0]->tahun_kendaraan ?>' disabled> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Jenis Kendaraan:   </b> </td>
<td><input name='jenis_kendaraan' type='text' value='<?php echo $table_data[0]->jenis_kendaraan ?>' disabled > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b>Tgl Akhir STNK:   </b> </td>
<td><input name='tgl_akhir_stnk' type='date' value='<?php echo $table_data[0]->tgl_akhir_stnk ?>' disabled> </td>
</tr>

<tr>
    <td style='width:40%' class='bg'><b>Image Kendaraan:</b></td>
    <td>
        <!-- Display the existing image identitas if it exists -->
        <?php if (!empty($table_data[0]->image_kendaraan)): ?>
            <img src="<?php echo base_url('upload/kendaraan/' . $table_data[0]->image_kendaraan); ?>" alt="Image Kendaraan" style="width: 50px; height: auto;">
        
			<?php endif; ?>
    </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Status Kendaraan:   </b> </td>
<td><input name='status_kendaraan' type='text' value='<?php echo $table_data[0]->status_kendaraan ?>' disabled> </td>
</tr>

</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   
 </body>
