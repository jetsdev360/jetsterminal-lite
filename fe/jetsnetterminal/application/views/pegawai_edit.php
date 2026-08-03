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
<h2 class="display-6 mb-0">Pegawai Edit</h2>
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
<td style='width:40%' class='bg' > <b> Kode Cabang :   </b> </td>
<td><input name='kode_cabang' type='text' value='<?php echo $table_data[0]->kode_cabang ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nama Cabang:   </b> </td>
<td><input name='nama_cabang' type='text' value='<?php echo $table_data[0]->nama_cabang ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> NIK:   </b> </td>
<td><input name='nik' type='text' value='<?php echo $table_data[0]->nik ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nama Pegawai:   </b> </td>
<td><input name='nama_pegawai' type='text' value='<?php echo $table_data[0]->nama_pegawai ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Jabatan:   </b> </td>
<td><input name='jabatan' type='text' value='<?php echo $table_data[0]->jabatan ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Status Pegawai:   </b> </td>
<td><input name='status_pegawai' type='text' value='<?php echo $table_data[0]->status_pegawai ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Kehadiran:   </b> </td>
<td><input name='kehadiran' type='text' value='<?php echo $table_data[0]->kehadiran ?>' > </td>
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
