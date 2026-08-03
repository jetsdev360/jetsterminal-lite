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
<h2 class="display-6 mb-0">Otorisasi Detail</h2>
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
<td style='width:40%' class='bg' > <b> Menu:   </b> </td>
<td><input name='menu' type='text' value='<?php echo $table_data[0]->menu ?>' disabled> </td>
</tr>


	<tr>
								<td style='width:40%' class='bg'> <b>Servicer: </b> </td>
								<td> <input name='servicer' id='servicer' value='<?php echo $table_data[0]->servicer ?>' type='' style='width:100%' ></td>
							</tr>
							
								<tr>
								<td style='width:40%' class='bg'> <b>Depot: </b> </td>
								<td> <input name='depot' id='depot' type=''value='<?php echo $table_data[0]->depot ?>' style='width:100%' ></td>
							</tr>
							
								<tr>
								<td style='width:40%' class='bg'> <b>Tanggal Mulai: </b> </td>
								<td> <input name='date_start' id='date_start' value='<?php echo $table_data[0]->date_start ?>' type='' style='width:100%' ></td>
							</tr>
							
								<tr>
								<td style='width:40%' class='bg'> <b>Tanggal Selesai: </b> </td>
								<td> <input name='date_end' id='date_end'  value='<?php echo $table_data[0]->date_end ?>' type='' style='width:100%' ></td>
							</tr>
							
							
							

<tr>
<td style='width:40%' class='bg'> <b> Status: </b> </td>
<td>
<label><input type="radio" name="status" value='<?php echo $table_data[0]->status ?>' <?php if ($table_data[0]->status == '0') echo 'checked'; ?> disabled> Disable</label>
<label><input type="radio" name="status"  value='<?php echo $table_data[0]->status ?>' <?php if ($table_data[0]->status == '1') echo 'checked'; ?> disabled> Active</label>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Deskripsi:   </b> </td>
<td><input name='deskripsi' type='text' value='<?php echo $table_data[0]->deskripsi ?>' disabled> </td>
</tr>






				             
</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>  

<script type="text/javascript">
//1	
function calculateMaxNominal1() {
var denom1 = document.querySelector('select[name="denom1"]').value;
var lembar1 = document.querySelector('input[name="lembar1"]').value;
var nominal1 = denom1 * lembar1;
document.querySelector('input[name="nominal1"]').value = nominal1;
}
//2
function calculateMaxNominal2() {
var denom2 = document.querySelector('select[name="denom2"]').value;
var lembar2 = document.querySelector('input[name="lembar2"]').value;
var nominal2 = denom2 * lembar2;
document.querySelector('input[name="nominal2"]').value = nominal2;
}
//3
function calculateMaxNominal3() {
var denom3 = document.querySelector('select[name="denom3"]').value;
var lembar3 = document.querySelector('input[name="lembar3"]').value;
var nominal3 = denom3 * lembar3;
document.querySelector('input[name="nominal3"]').value = nominal3;
}
//4
function calculateMaxNominal4() {
var denom4 = document.querySelector('select[name="denom4"]').value;
var lembar4 = document.querySelector('input[name="lembar4"]').value;
var nominal4 = denom4 * lembar4;
document.querySelector('input[name="nominal4"]').value = nominal4;
}
</script>
 </body>
