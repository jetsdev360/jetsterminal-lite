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
									<table class='search' style='width:100%'>
										<input style="width: 50%;" name='update' type='hidden' value='true'>


										<tr>
											<td style='width:10%' class='bg'> <b> Tanggal: </b> </td>
											<td><input style="width: 50%;" name='tanggal' type='date'
													value='<?php echo $table_data[0]->tanggal ?>' readonly> </td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Ref. Order: </b> </td>
											<td><input style="width: 50%;" name='ref_order' type='text'
													value='<?php echo $table_data[0]->ref_order ?>' readonly> </td>
										</tr>
										<tr hidden='true'>
											<td style='width:40%' class='bg'> <b> Due Date: </b> </td>
											<td><input style="width: 50%;" name='due_date' type='text'
													value='<?php echo $table_data[0]->due_date ?>'> </td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Pegawai: </b> </td>
											<td>
												<Select style="width: 50%;" name='pegawai' id="pegawai">
													<option
														value="<?= $table_data[0]->nip_pegawai . "-" . $table_data[0]->pegawai ?>">
														<?= $table_data[0]->nip_pegawai . "-" . $table_data[0]->pegawai ?>
													</option>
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
												<Select style="width: 50%;" name='driver' id="driver">
													<option
														value="<?= $table_data[0]->sim_driver . "-" . $table_data[0]->driver ?>">
														<?= $table_data[0]->sim_driver . "-" . $table_data[0]->driver ?>
													</option>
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
											<td><input style="width: 50%;" name='security' type='text'
													value='<?= $table_data[0]->security ?>'> </td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> No KTA Petugas Polisi: </b> </td>
											<td><input style="width: 50%;" name='no_kta' type='text' value='<?= $table_data[0]->no_kta ?>'>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Kendaraan: </b> </td>
											<td>
												<Select style="width: 50%;" name='kendaraan' id="kendaraan">
													<option
														value="<?= $table_data[0]->jenis_kendaraan . "-" . $table_data[0]->no_polisi ?>">
														<?= $table_data[0]->jenis_kendaraan . "-" . $table_data[0]->no_polisi ?>
													</option>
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
										<tr>
											<td style='width:40%' class='bg'> <b> CASHP ID: </b> </td>
											<td><input style="width: 50%;" name='cashp_id' type='text'
													value='<?= $table_data[0]->cashp_id ?>' readonly> </td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> NAMA: </b> </td>
											<td><input style="width: 50%;" name='nama' type='text' value='<?= $table_data[0]->nama ?>' readonly>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> ALAMAT 1: </b> </td>
											<td>
												<textarea style="width: 50%;" name='alamat1' readonly><?= trim($table_data[0]->alamat1) ?></textarea>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> ALAMAT 2: </b> </td>
											<td>
												<textarea style="width: 50%;" name='alamat2' readonly><?= trim($table_data[0]->alamat2) ?></textarea>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> ALAMAT 3: </b> </td>
											<td>
												<textarea style="width: 50%;" name='alamat3' readonly><?= trim($table_data[0]->alamat3) ?></textarea>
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
