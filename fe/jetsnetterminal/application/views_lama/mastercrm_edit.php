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
<h2 class="display-6 mb-0">Master CRM Edit</h2>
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
<td style='width:40%' class='bg' > <b> Cashpoint Id:   </b> </td>
<td><input name='cashpoint_id' type='text' value='<?php echo $table_data[0]->cashpoint_id ?>' readonly> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Bank:   </b> </td>
<td><input name='bank' type='text' value='<?php echo $table_data[0]->bank ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Merk:   </b> </td>
<td><input name='merk' type='text' value='<?php echo $table_data[0]->merk ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Jenis:   </b> </td>
<td><input name='jenis' type='text' value='<?php echo $table_data[0]->jenis ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Denom:   </b> </td>
<td> 
	<table style='width:100%'>
		<tr>
		<td >
			<select name='denom1' onchange="calculateMaxNominal1()" style='width:100%'>
			<option value='<?php echo $table_data[0]->denom1 ?>'><?php echo $table_data[0]->denom1 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		<td >
			<select name='denom2' onchange="calculateMaxNominal2()" style='width:100%'>
			<option value='<?php echo $table_data[0]->denom2 ?>'><?php echo $table_data[0]->denom2 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		<td >
			<select name='denom3' onchange="calculateMaxNominal3()" style='width:100%' >
			<option value='<?php echo $table_data[0]->denom3 ?>'><?php echo $table_data[0]->denom3 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		<td >
			<select name='denom4' onchange="calculateMaxNominal4()" style='width:100%'>
			<option value='<?php echo $table_data[0]->denom4 ?>'><?php echo $table_data[0]->denom4 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		</tr>
	</table>
	 
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
<td>
	<table>
		<tr>
			<td><input name='lembar1' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar1 ?>'  oninput="calculateMaxNominal1()"></td>
			<td><input name='lembar2' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar2 ?>'  oninput="calculateMaxNominal2()"></td>
			<td><input name='lembar3' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar3 ?>'  oninput="calculateMaxNominal3()"></td>
			<td><input name='lembar4' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar4 ?>'  oninput="calculateMaxNominal4()"></td>
		</tr>
    </table>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Nominal:   </b> </td>
<td>
	<table>
		<tr>
			<td><input name='nominal1' type='' style='width:100%' value='<?php echo $table_data[0]->nominal1 ?>'></td>
			<td><input name='nominal2' type='' style='width:100%' value='<?php echo $table_data[0]->nominal2 ?>'></td>
			<td><input name='nominal3' type='' style='width:100%' value='<?php echo $table_data[0]->nominal3 ?>'></td>
			<td><input name='nominal4' type='' style='width:100%' value='<?php echo $table_data[0]->nominal4 ?>'></td>
		</tr>
    </table>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Lokasi Terminal:   </b> </td>
<td><input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat Terminal:   </b> </td>
<td><input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat Terminal:   </b> </td>
<td><input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Depot Id:   </b> </td>
<td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Kode Pos:   </b> </td>
<td><input name='kode_pos' type='text' value='<?php echo $table_data[0]->kode_pos ?>' > </td>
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
