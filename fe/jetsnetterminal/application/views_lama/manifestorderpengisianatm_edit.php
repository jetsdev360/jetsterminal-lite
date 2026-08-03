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
<h2 class="display-6 mb-0"> Manifest Order Pengisian ATM</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>                   
<button class="btn btn-block btn-success btn-sm" type="submit">
<i class="fa fa-check"></i> Submit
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
<td>
	<select name='jenis'>
<option value='<?php echo $table_data[0]->jenis ?>'><?php echo $table_data[0]->jenis ?></option>
<option value='ATM'>ATM</option>
<option value='CRM'>CRM</option>
</select>
</td>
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
<td style='width:40%' class='bg' > <b> Denom:   </b> </td>
<td><input name='denom' type='text' value='<?php echo $table_data[0]->denom ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Depot Id:   </b> </td>
<td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nama Pjpur:   </b> </td>
<td><input name='nama_pjpur' type='text' value='<?php echo $table_data[0]->nama_pjpur ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Rekomendasi:   </b> </td>
<td><input name='rekomendasi' type='text' value='<?php echo $table_data[0]->rekomendasi ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alasan:   </b> </td>
<td><input name='alasan' type='text' value='<?php echo $table_data[0]->alasan ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nominal Order:   </b> </td>
<td><input name='nominal_order' type='text' value='<?php echo $table_data[0]->nominal_order ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nominal Setuju:   </b> </td>
<td><input name='nominal_setuju' type='text' value='<?php echo $table_data[0]->nominal_setuju ?>' > </td>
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
<td><input name='status_order' type='text' value='Manifest' readonly > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Status:   </b> </td>
<td><input name='status' type='text' value='4' readonly> </td>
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
 </body>
