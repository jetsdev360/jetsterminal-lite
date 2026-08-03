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
<h2 class="display-6 mb-0">Terima Order Pengisian CRM </h2>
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
<table class='search' style='width:750px'>
<input name='update' type='hidden' value='true'>


<tr>
<td style='width:40%' class='bg' > <b> Mesin Id:   </b> </td>
<td>
<input name='mesin_id' type='text' value='<?php echo $table_data[0]->mesin_id ?>' readonly> 
<!-- <select name="mesin_id" id="mesin_id">
<?php if (!empty($table_data2)): ?>
<?php foreach ($table_data2 as $item): ?>
<option value="<?php echo $item->cashpoint_id; ?>">
<?php echo $item->cashpoint_id; ?>	<?php echo $item->merk; ?>
</option>
<?php endforeach; ?>
<?php else: ?>
<option value="">No pickups available</option>
<?php endif; ?>
</select> -->
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Order Date:   </b> </td>
<td><input name='order_date' type='date' value='<?php echo $table_data[0]->order_date ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Due Date:   </b> </td>
<td><input name='due_date' type='date' value='<?php echo $table_data[0]->due_date ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Ref Order:   </b> </td>
<td><input name='ref_order' type='text' value='<?php echo $table_data[0]->ref_order ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nama Bank:   </b> </td>
<td><input name='nama_bank' type='text' value='<?php echo $table_data[0]->nama_bank ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Jenis:   </b> </td>
<td><input name='jenis' type='text' value='<?php echo $table_data[0]->jenis ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat:   </b> </td>
<td><input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b>    </b> </td>
<td><input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b>    </b> </td>
<td><input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Kode Pos:   </b> </td>
<td><input name='kode_pos' type='text' value='<?php echo $table_data[0]->kode_pos ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Mata Uang:   </b> </td>
<td><input name='mata_uang' type='text' value='<?php echo $table_data[0]->mata_uang ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Depot Id:   </b> </td>
<td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> PJPUR:   </b> </td>
<td><input name='nama_pjpur' type='text' value='<?php echo $table_data[0]->nama_pjpur ?>' > </td>
</tr>
																			<tr>
	<td style='width:40%' class='bg'> <b> Denom: </b> </td>
	<td>
		<table style='width:100%' >
			<tr>
				<td >
					<select name='denom1' onchange="calculateMaxNominal1()" style='width:100%'>
					    <option value='<?php echo $table_data[0]->denom1 ?>'><?php echo $table_data[0]->denom1 ?></option>
						<option value='100000'>100000</option>
						<option value='50000'>50000</option>
					</select>
				</td>
				<td>
					<select name='denom2' onchange="calculateMaxNominal2()" style='width:100%'>
						<option value='<?php echo $table_data[0]->denom2 ?>'><?php echo $table_data[0]->denom2 ?></option>
						<option value='100000'>100000</option>
						<option value='50000'>50000</option>
					</select>
				</td>
				<td>
					<select name='denom3' onchange="calculateMaxNominal3()" style='width:100%'>
						<option value='<?php echo $table_data[0]->denom3 ?>'><?php echo $table_data[0]->denom3 ?></option>
						<option value='100000'>100000</option>
						<option value='50000'>50000</option>
					</select>
				</td>
				<td>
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
	<td style='width:40%' class='bg'> <b> Lembar: </b> </td>
	<td>
		<table>
			<tr>
				<td><input name='lembar1' type='number' value='<?php echo $table_data[0]->lembar1 ?>' oninput="calculateMaxNominal1()"></td>
				<td><input name='lembar2' type='number' value='<?php echo $table_data[0]->lembar2 ?>' oninput="calculateMaxNominal2()"></td>
				<td><input name='lembar3' type='number' value='<?php echo $table_data[0]->lembar3 ?>' oninput="calculateMaxNominal3()"></td>
				<td><input name='lembar4' type='number' value='<?php echo $table_data[0]->lembar4 ?>' oninput="calculateMaxNominal4()"></td>
			
			</tr>
		</table>
	</td>
</tr>

<tr>
	<td style='width:40%' class='bg'> <b> Max Nominal: </b> </td>
	<td>

		<table>
			<tr>
				<td><input name='nominal1' type='number' value='<?php echo $table_data[0]->nominal1 ?>'></td>
				<td><input name='nominal2' type='number' value='<?php echo $table_data[0]->nominal2 ?>'></td>
				<td><input name='nominal3' type='number' value='<?php echo $table_data[0]->nominal3 ?>'></td>
				<td><input name='nominal4' type='number' value='<?php echo $table_data[0]->nominal4 ?>'></td>
			</tr>
		</table>
	</td>
</tr>

<tr>
	<td style='width:40%' class='bg'> <b> Setuju: </b> </td>
	<td>

		<table>
			<tr>
				<td><input name='setuju1' type='number' value='<?php echo $table_data[0]->setuju1 ?>'></td>
				<td><input name='setuju2' type='number' value='<?php echo $table_data[0]->setuju2 ?>'></td>
				<td><input name='setuju3' type='number' value='<?php echo $table_data[0]->setuju3 ?>'></td>
				<td><input name='setuju4' type='number' value='<?php echo $table_data[0]->setuju4 ?>'></td>
			</tr>
		</table>
	</td>
</tr>


<tr>
<td style='width:40%' class='bg' > <b> Nominal Order:   </b> </td>
<td><input name='nominal_order' type='text' value='<?php echo $table_data[0]->nominal_order ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nominal Order1:   </b> </td>
<td><input name='nominal_order1' type='text' value='<?php echo $table_data[0]->nominal_order1 ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Kode RCC:   </b> </td>
<td><input name='kode_rcc' type='text' value='<?php echo $table_data[0]->kode_rcc ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Kode Depo:   </b> </td>
<td><input name='kode_depo' type='text' value='<?php echo $table_data[0]->kode_depo ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Status Order:   </b> </td>
<td><input name='status_order' type='text' value='Confirmed' readonly> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Status:   </b> </td>
<td><input name='status' type='text' value='3' readonly> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> User Id:   </b> </td>
<td><input name='userid' type='text' value='<?php echo $table_data[0]->userid ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Bank Approved:   </b> </td>
<td><input name='bank_approved' type='text' value='<?php echo $table_data[0]->bank_approved ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Pjpur Approved:   </b> </td>
<td><input name='pjpur_approved' type='text' value='<?php echo $table_data[0]->pjpur_approved ?>' > </td>
</tr>

<tr>
											<td style='width:40%' class='bg'> <b> Pegawai: </b> </td>
											<td>
												<Select name='pegawai' id="pegawai">
													<option>Choose Custody</option>
													<?php
													$peg = $pegawai->data;
													// var_dump($pegawai);
													foreach ($peg as $key => $value) {
														var_dump($value);
														if ($value->jabatan == "PEGAWAI") {
															echo "<option value='$value->nip-$value->nama-$value->nip'>$value->nip-$value->nama</option>";
														}
													}
													?>
												</Select>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Driver: </b> </td>
											<td>
												<Select name='driver' id="driver">
													<option>Choose Driver</option>
													<?php
													$peg = $pegawai->data;
													// var_dump($pegawai);
													foreach ($peg as $key => $value) {
														// var_dump($value);
														if ($value->jabatan == "DRIVER") {
															echo "<option value='$value->no_kartu_identitas-$value->nama'>$value->no_kartu_identitas-$value->nama</option>";
														}
													}
													?>
												</Select>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Petugas Polisi: </b> </td>
											<td><input name='security' type='text' value=''> </td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> No KTA Petugas Polisi: </b> </td>
											<td><input name='no_kta' type='text' value=''> </td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Kendaraan: </b> </td>
											<td>
												<Select name='kendaraan' id="kendaraan">
													<option>Choose Kendaraan</option>
													<?php
													$kend = $kendaraan->data;
													// var_dump($pegawai);
													foreach ($kend as $key => $value) {
														// var_dump($value);
														// if ($value->jabatan == "DRIVER") {
														echo "<option value='$value->jenis_kendaraan-$value->no_polisi-$value->tahun_kendaraan'>$value->jenis_kendaraan-$value->no_polisi-$value->tahun_kendaraan</option>";
														// }
													}
													?>
												</Select>
											</td>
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
