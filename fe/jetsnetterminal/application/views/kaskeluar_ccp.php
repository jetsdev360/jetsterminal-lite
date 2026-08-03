<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>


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

$dt = json_decode($list);
$table_data = $dt->data;

?>
<div id="layoutDrawer_content">
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Kas Keluar Cabang ke Cabang Pooling</h2>
						</div>
						<div class="d-flex gap-2">

							<?php
							//  if($this->session->userdata('status_ps')=="SUPERVISOR")// {
							?>

							<button class='btn btn-block btn-success btn-sm' title='Add' data-toggle="modal"
								data-target="#modal_ccp">Add
								<i class='fa fa-plus'></i>
							</button>
							<?php
							//}
							?>
						</div>
					</div>
				</div>
				<div class="card-body p-2"></div>

				<table id="datatablesSimple">
					<thead>
						<tr>
							<th>REF KELUAR</th>
							<th>TANGGAL</th>
							<th>BANK</th>
							<th>PJPUR</th>

							<th>DENOMINASI</th>
							<th>KUALITAS</th>
							<th>EMISI</th>
							<th>LEMBAR</th>
							<th>NOMINAL</th>


						</tr>
					</thead>
					<tbody>
						<?php
						foreach ($table_data as $d) {


							echo "<tr>
								<td><a href='Kas_keluar_kancako/detail?ref_keluar=$d->ref_keluar'>$d->ref_keluar</a></td>
								<td>$d->tanggal</td> 
								<td>$d->bank</td>
								<td>$d->pjpur</td>
								<td>" . number_format((int) $d->denom_id) . "</td>
								<td>$d->kualitas</td>
								<td>$d->emisi</td>
								<td>$d->lembar</td>
								<td>" . number_format((int) $d->nominal) . "</td>

								</tr>";
						}
						?>

					</tbody>
				</table>
			</div>
	</main>
	<div class="modal" id="modal_ccp">
		<div class="modal-dialog">
			<div class="modal-content">

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah PJPUR</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' onsubmit="return confirmInsert(event, this)" method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<tr>
								<td style='width:40%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot_id' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama PJPUR: </b> </td>
								<td> <input name='nama_pjpur' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> PJPUR: </b> </td>
								<td> <input name='pjpur' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 1: </b> </td>
								<td> <input name='alamat1' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 2: </b> </td>
								<td> <input name='alamat2' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat 3: </b> </td>
								<td> <input name='alamat3' type='' style='width:100%'></td>
							</tr>


							<tr>
								<td style='width:40%' class='bg'> <b> Telepon: </b> </td>
								<td> <input name='telepon' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Email: </b> </td>
								<td> <input name='email' type='' style='width:100%'></td>
							</tr>


							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button class="btn btn-block btn-success btn-sm" type="submit">
										<i class="fa fa-save mx-1"></i> Save
									</button>
								</td>
							</tr>
						</table>

				</form>

			</div>


			<div class="modal-footer">


			</div>

		</div>
	</div>
</div>
