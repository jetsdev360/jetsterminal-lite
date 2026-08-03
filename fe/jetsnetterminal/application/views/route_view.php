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
<h2 class="display-6 mb-0">Detail Route </h2>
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
<td style='width:40%' class='bg' > <b> Servicer:   </b> </td>
<td><input name='servicer' type='text' value='<?php echo $table_data[0]->servicer ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Depot ID:   </b> </td>
<td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Route Name:   </b> </td>
<td><input name='route_name' type='text' value='<?php echo $table_data[0]->route_name ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Custody:   </b> </td>
<td><input name='custody' type='text' value='<?php echo $table_data[0]->custody ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Custody 2:   </b> </td>
<td><input name='custody2' type='text' value='<?php echo $table_data[0]->custody2 ?>' disabled> </td>
</tr>
<!--
<tr>
<td style='width:40%' class='bg' > <b> Driver:   </b> </td>
<td><input name='driver' type='text' value='<?php echo $table_data[0]->driver ?>' disabled> </td>
</tr>
-->
<tr>
<td style='width:40%' class='bg' > <b> Kendaraan:   </b> </td>
<td><input name='kendaraan' type='text' value='<?php echo $table_data[0]->kendaraan ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Pengawal:   </b> </td>
<td><input name='security' type='text' value='<?php echo $table_data[0]->security ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> NIP Pengawal:   </b> </td>
<td><input name='nip_security' type='text' value='<?php echo $table_data[0]->nip_security ?>' disabled> </td>
</tr>

</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   
 </body>
