<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>Document</title>
</head>
<style>
	table.search {
		border-spacing: 3px;
	}

	table.search td.bg {
		font-family: tahoma;
		font-size: 12px;
		padding: 0.3em;
		background-color: #e8ecef;
		color: #2f4052;
		border: 4px solid white;
	}

	td {
		font-family: tahoma;
		font-size: 12px;
	}

	th {
		font-family: tahoma;
		font-size: 12px;
		font-weight: bold;
	}
</style>

<?php
$dt = $list;
$table_data = $dt->data;

?>

<body>

	<div id="layoutDrawer_content">
		<?= $this->session->flashdata('message'); ?>
		<main>
			<div class="container-xl p-1">
				<div class="card card-raised mb-5">
					<form action='manifest' method='post'>
						<div class="card-header bg-transparent px-4">
							<div class="d-flex justify-content-between align-items-center">
								<div class="me-4">
									<h2 class="display-6 mb-0"> Manifest Alokasi Uang Tunai</h2>
								</div>
								<div class="d-flex gap-2">

									<button class="btn btn-block btn-success btn-sm" type="submit">
										<i class="fa fa-check"></i> Submit
									</button>

									<button class="btn btn-block btn-secondary btn-sm" type="button"
										onclick="history.back()">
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
											<td style='width:40%' class='bg'> <b> Tanggal: </b> </td>
											<td><input name='tanggal' type='date'
													value='<?php echo $table_data[0]->tanggal ?>' readonly> </td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Ref. Order: </b> </td>
											<td><input name='ref_order' type='text'
													value='<?php echo $table_data[0]->ref_atm ?>' readonly> </td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Depot: </b> </td>
											<td><input name='fs_depot_id' type='text'
													value='<?php echo $table_data[0]->fs_depot_id ?>' readonly> </td>
										</tr>
										<tr hidden='true'>
											<td style='width:40%' class='bg'> <b> Due Date: </b> </td>
											<td><input name='due_date' type='text'
													value='<?php echo $table_data[0]->due_date ?>'> </td>
										</tr>
										<tr hidden='true'>
											<td style='width:40%' class='bg'> <b> RCC: </b> </td>
											<td><input name='rcc' type='text'
													value='<?php echo $table_data[0]->kode_rcc ?>'> </td>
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
			</div>
		</main>
	</div>
</body>
<script>
</script>

</html>
