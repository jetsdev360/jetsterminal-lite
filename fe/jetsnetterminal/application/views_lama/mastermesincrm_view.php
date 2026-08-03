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
<h2 class="display-6 mb-0">Master CRM Detail</h2>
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
<td style='width:40%' class='bg' > <b> Cashpoint ID:   </b> </td>
<td><input name='cashpoint_id' type='text' value='<?php echo $table_data[0]->cashpoint_id ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Cashpoint Name:   </b> </td>
<td><input name='cashpoint_id' type='text' value='<?php echo $table_data[0]->cashpoint_name ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Servicer:   </b> </td>
<td><input name='servicer' type='text' value='<?php echo $table_data[0]->servicer ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Depot:   </b> </td>
<td><input name='depot' type='text' value='<?php echo $table_data[0]->depot ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Depot ID:   </b> </td>
<td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Bank:   </b> </td>
<td><input name='bank' type='text' value='<?php echo $table_data[0]->bank ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Sentra kas:   </b> </td>
<td><input name='sentra_kas' type='text' value='<?php echo $table_data[0]->sentra_kas ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Merk:   </b> </td>
<td><input name='merk' type='text' value='<?php echo $table_data[0]->merk ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Tipe Merk:   </b> </td>
<td><input name='tipe_merk' type='text' value='<?php echo $table_data[0]->tipe_merk ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Jenis:   </b> </td>
<td><input name='jenis' type='text' value='<?php echo $table_data[0]->jenis ?>' style='width:100%' disabled> </td>
</tr>
<tr>

<tr>
<!-- <tr>
<td style='width:40%' class='bg' > <b> Denom:   </b> </td>
<td><input name='denom' id='denom' type='text' value='<?php echo $table_data[0]->denom ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
<td><input name='lembar' id='lembar' type='text' value='<?php echo $table_data[0]->lembar ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Max Nominal:   </b> </td>
<td><input name='max_nominal' id='max_nominal' type='text' value='<?php echo $table_data[0]->max_nominal ?>' style='width:100%' disabled> </td>
</tr> -->
<tr>
<td style='width:40%' class='bg' > <b> Denom:   </b> </td>
<td> 
	<table style='width:100%'>
		<tr>
		<td >
			<select name='denom1' onchange="calculateMaxNominal1()" style='width:100%' disabled>
			<option value='<?php echo $table_data[0]->denom1 ?>'><?php echo $table_data[0]->denom1 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		<td >
			<select name='denom2' onchange="calculateMaxNominal2()" style='width:100%' disabled>
			<option value='<?php echo $table_data[0]->denom2 ?>'><?php echo $table_data[0]->denom2 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		<td >
			<select name='denom3' onchange="calculateMaxNominal3()" style='width:100%' disabled>
			<option value='<?php echo $table_data[0]->denom3 ?>'><?php echo $table_data[0]->denom3 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		<td >
			<select name='denom4' onchange="calculateMaxNominal4()" style='width:100%' disabled>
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
			<td><input name='lembar1' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar1 ?>'  oninput="calculateMaxNominal1()" disabled></td>
			<td><input name='lembar2' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar2 ?>'  oninput="calculateMaxNominal2()" disabled></td>
			<td><input name='lembar3' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar3 ?>'  oninput="calculateMaxNominal3()" disabled></td>
			<td><input name='lembar4' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar4 ?>'  oninput="calculateMaxNominal4()" disabled></td>
		</tr>
    </table>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Nominal:   </b> </td>
<td>
	<table>
		<tr>
			<td><input name='max_nominal1' type='' style='width:100%' value='<?php echo $table_data[0]->max_nominal1 ?>' disabled></td>
			<td><input name='max_nominal2' type='' style='width:100%' value='<?php echo $table_data[0]->max_nominal2 ?>' disabled></td>
			<td><input name='max_nominal3' type='' style='width:100%' value='<?php echo $table_data[0]->max_nominal3 ?>' disabled></td>
			<td><input name='max_nominal4' type='' style='width:100%' value='<?php echo $table_data[0]->max_nominal4 ?>' disabled></td>
		</tr>
    </table>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat1:   </b> </td>
<td>
	<!-- <input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' style='width:100%' disabled>  -->
	<textarea name='alamat1' type='text' value='' style='width:100%' disabled> <?php echo $table_data[0]->alamat1 ?></textarea>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat2:   </b> </td>
<td>
	<!-- <input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' style='width:100%' disabled>  -->
	<textarea name='alamat1' type='text' value='' style='width:100%' disabled> <?php echo $table_data[0]->alamat2 ?></textarea>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat3:   </b> </td>
<td>
	<!-- <input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' style='width:100%' disabled>  -->
	<textarea name='alamat1' type='text' value='' style='width:100%' disabled> <?php echo $table_data[0]->alamat3 ?></textarea>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Kode_Pos:   </b> </td>
<td><input name='kode_pos' type='text' value='<?php echo $table_data[0]->kode_pos ?>' style='width:100%' disabled> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b>  Tanggal Registrasi:   </b> </td>
<td><input name='date_status' type='date' value='<?php echo $table_data[0]->date_status ?>' style='width:100%' disabled> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Status :   </b> </td>
<td>
<select name='status' style='width:100%' disabled>
<option value='<?php echo $table_data[0]->status ?>'><?php echo $table_data[0]->status ?></option>
<option value='AKTIF'>AKTIF</option>
<option value='TIDAK AKTIF'>TIDAK AKTIF</option>
</select>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> ID CRM Lama:   </b> </td>
<td><input name='id_atm_lama' type='text' value='<?php echo $table_data[0]->id_atm_lama ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Info 1:   </b> </td>
<td><input name='info1' type='text' value='<?php echo $table_data[0]->info1 ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Info 2:   </b> </td>
<td><input name='info2' type='text' value='<?php echo $table_data[0]->info2 ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Info 3:   </b> </td>
<td><input name='info3' type='text' value='<?php echo $table_data[0]->info3 ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Info 4:   </b> </td>
<td><input name='info4' type='text' value='<?php echo $table_data[0]->info4 ?>' style='width:100%' disabled> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Info 5:   </b> </td>
<td><input name='info5' type='text' value='<?php echo $table_data[0]->info5 ?>' style='width:100%' disabled> </td>
</tr>
</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   
 </body>


 <script>
    
	function formatNumberLembar(num) {
		if (num === null || num === undefined || num === "") {
			return ""; // Handle cases where data-denom might be empty or missing.
		}
		num = Number(num)
		num = num.toString().replace(/\./g, ''); // Remove existing periods
		
		return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
		
	}
    
    
     $(document).ready(function() {
        const lembar = document.getElementById('lembar');
        const initialValueLembar = lembar.value; // Store the initial value

        const max_nominal = document.getElementById('max_nominal');
        const initialValueManNominal = max_nominal.value; // Store the initial value
		
		const denom = document.getElementById('denom');
        const initialValueDenom = denom.value; // Store the initial value
        
        lembar.value = formatNumberLembar(initialValueLembar);
        max_nominal.value = formatNumberLembar(initialValueManNominal);
		denom.value = formatNumberLembar(initialValueDenom);
    });
    

</script>
