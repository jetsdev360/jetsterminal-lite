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
<h2 class="display-6 mb-0">CIF Corporate Detail</h2>
</div>
<div class="d-flex gap-2">
<form>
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
<td style='width:40%' class='bg' > <b> Corporate Id:   </b> </td>
<td><input name='corporate_id' type='text' style='width:100%' value='<?php echo $table_data[0]->corporate_id ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Corporte Name:   </b> </td>
<td><input name='corporate_name' type='text' style='width:100%' value='<?php echo $table_data[0]->corporate_name ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Group id:   </b> </td>
<td><input name='group_id' type='text' style='width:100%' value='<?php echo $table_data[0]->group_id ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Group Name:   </b> </td>
<td><input name='group_name' type='text' style='width:100%' value='<?php echo $table_data[0]->name ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Cashpoint Id:   </b> </td>
<td><input name='cashp_id' type='text' style='width:100%' value='<?php echo $table_data[0]->cashp_id ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Status Corporate:   </b> </td>
<td>
<select name='sts_corporate' style='width:100%' disabled>
<option value='<?php echo $table_data[0]->sts_corporate ?>'><?php echo $table_data[0]->sts_corporate ?></option>
<option value='KANTOR PUSAT'>KANTOR PUSAT</option>
<option value='KANTOR CABANG'>KANTOR CABANG</option>
<option value='SUB CORPORATE'>SUB CORPORATE</option>
</select>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Sub Corporate Name:   </b> </td>
<td><input name='sub_corporate_name' type='text' style='width:100%' value='<?php echo $table_data[0]->cashpoint_name ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Contact Name:   </b> </td>
<td><input name='contact_name' type='text' style='width:100%' value='<?php echo $table_data[0]->contact_name ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Telepon:   </b> </td>
<td><input name='telepon' type='text' style='width:100%' value='<?php echo $table_data[0]->phone ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat1:   </b> </td>
<td><input name='alamat1' type='text' style='width:100%' value='<?php echo $table_data[0]->address1 ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat2:   </b> </td>
<td><input name='alamat2' type='text' style='width:100%' value='<?php echo $table_data[0]->address2 ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat3:   </b> </td>
<td><input name='alamat3' type='text' style='width:100%' value='<?php echo $table_data[0]->address3 ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Email:   </b> </td>
<td><input name='email' type='text' style='width:100%' value='<?php echo $table_data[0]->mail ?>' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Layanan:   </b> </td>
<td>
<select name='layanan' style='width:100%' disabled>
<option value='<?php echo $table_data[0]->services ?>'><?php echo $table_data[0]->services ?></option>
<option value='CASH DELIVERY'>CASH DELIVERY</option>
<option value='CASH PICKUP'>CASH PICKUP</option>
<option value='CASH DELIVERY, CASH PICKUP'>CASH DELIVERY, CASH PICKUP</option>
</select>
</td>
</tr>				             
</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   
 </body>
