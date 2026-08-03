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
<form action='' method='post'>
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Master PJPUR Edit</h2>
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
<td style='width:40%' class='bg' > <b> Servicer :   </b> </td>
<td><input name='servicer' type='text' value='<?php echo $table_data[0]->servicer ?>' style='width:100%' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Servicer Nama :   </b> </td>
<td><input name='servicer_name' type='text' value='<?php echo $table_data[0]->servicer_name ?>' style='width:100%'> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Depot :   </b> </td>
<td><input name='depot' id='depot' type='text' value='<?php echo $table_data[0]->depot ?>' style='width:100%'> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Depot Name :   </b> </td>
<td><input name='depot_name' type='text' value='<?php echo $table_data[0]->depot_name ?>' style='width:100%'> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat:   </b> </td>
<td>
	<textarea name='alamat' type='text' value='<?php echo $table_data[0]->alamat ?>' style='width:100%' ><?php echo $table_data[0]->alamat ?></textarea>
</td>
</tr>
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
</main>   
 </body>
