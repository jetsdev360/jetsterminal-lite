<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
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
$dt = json_decode($detail);
$table_data = $dt->data;
?>

<div id="layoutDrawer_content">
	<?= $this->session->flashdata('message'); ?>
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master Bank Detail</h2>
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
									<td style='width:40%' class='bg'> <b> Kode Bank: </b> </td>
									<td><input name='kode_bank' type='text'
											value='<?php echo $table_data[0]->kode_bank ?>' disabled style='width:100%'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Nama Bank: </b> </td>
									<td><input name='nama_bank' type='text'
											value='<?php echo $table_data[0]->nama_bank ?>' disabled style='width:100%'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Kode Cabang: </b> </td>
									<td><input name='kode_cabang' type='text'
											value='<?php echo $table_data[0]->kode_cabang ?>' disabled style='width:100%'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Singkatan: </b> </td>
									<td><input name='singkatan' type='text'
											value='<?php echo $table_data[0]->singkatan ?>' disabled style='width:100%'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Nama Cabang: </b> </td>
									<td><input name='nama_cabang' type='text'
											value='<?php echo $table_data[0]->nama_cabang ?>' disabled style='width:100%'> </td>
								</tr>
								<!-- <tr>
									<td style='width:40%' class='bg'> <b> Alamat 1: </b> </td>
									<td><input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' disabled style='width:100%'>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat 2: </b> </td>
									<td><input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' disabled style='width:100%'>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat 3: </b> </td>
									<td><input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' disabled style='width:100%'>
									</td>
								</tr> -->
								<tr>
								<td style='width:40%' class='bg' > <b> Alamat 1:   </b> </td>
								<td>
									<textarea name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' style='width:100%' disabled><?php echo $table_data[0]->alamat1 ?></textarea>
								</td>
								</tr>
								<tr>
								<td style='width:40%' class='bg' > <b> Alamat 2:   </b> </td>
								<td>
									<textarea name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' style='width:100%' disabled><?php echo $table_data[0]->alamat2 ?></textarea>
								</td>
								</tr>
								<tr>
								<td style='width:40%' class='bg' > <b> Alamat 3:   </b> </td>
								<td>
									<textarea name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' style='width:100%' disabled><?php echo $table_data[0]->alamat3 ?></textarea>
								</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Kode Pos: </b> </td>
									<td><input name='kode_pos' type='text'
											value='<?php echo $table_data[0]->kode_pos ?>' disabled style='width:100%'> </td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Telepon: </b> </td>
									<td><input name='telepon' type='text' value='<?php echo $table_data[0]->telepon ?>' disabled style='width:100%'>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Email: </b> </td>
									<td><input name='email' type='text' value='<?php echo $table_data[0]->email ?>' disabled style='width:100%'>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Tipe: </b> </td>
									<td><input name='tipe' type='text' value='<?php echo $table_data[0]->tipe ?>' disabled style='width:100%'>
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
