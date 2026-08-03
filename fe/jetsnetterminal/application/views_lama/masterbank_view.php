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
											value='<?php echo $table_data[0]->kode_bank ?>' disabled> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Nama Bank: </b> </td>
									<td><input name='nama_bank' type='text'
											value='<?php echo $table_data[0]->nama_bank ?>' disabled> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Kode Cabang: </b> </td>
									<td><input name='kode_cabang' type='text'
											value='<?php echo $table_data[0]->kode_cabang ?>' disabled> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Singkatan: </b> </td>
									<td><input name='singkatan' type='text'
											value='<?php echo $table_data[0]->singkatan ?>' disabled> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Nama Cabang: </b> </td>
									<td><input name='nama_cabang' type='text'
											value='<?php echo $table_data[0]->nama_cabang ?>' disabled> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat B1: </b> </td>
									<td><input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' disabled>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat B2: </b> </td>
									<td><input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' disabled>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat B3: </b> </td>
									<td><input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' disabled>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Kode Pos: </b> </td>
									<td><input name='kode_pos' type='text'
											value='<?php echo $table_data[0]->kode_pos ?>' disabled> </td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Telepon: </b> </td>
									<td><input name='telepon' type='text' value='<?php echo $table_data[0]->telepon ?>' disabled>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Email: </b> </td>
									<td><input name='email' type='text' value='<?php echo $table_data[0]->email ?>' disabled>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Tipe: </b> </td>
									<td><input name='tipe' type='text' value='<?php echo $table_data[0]->tipe ?>' disabled>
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
