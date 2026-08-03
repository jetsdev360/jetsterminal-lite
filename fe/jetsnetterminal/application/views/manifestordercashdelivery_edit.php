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
							<h2 class="display-6 mb-0">Manifest Order Delivery Detail</h2>
						</div>
						<div class="d-flex gap-2">
							<form action='editData' method='post'>
								<input type='submit' value='Save'>
								<button type="button" onclick="history.back()">Back</button>
						</div>
					</div>
				</div>
				<div class="card-body p-2">
				</div>

				<table style='width:800px'>
					<tr>
						<td valign='TOP'>
							<table class='search' style='width:400px'>
								<tr>
									<td style='width:40%' class='bg'> <b> Tanggal: </b> </td>
									<td><input name='tanggal' type='text' value='<?php echo $table_data[0]->tanggal ?>'
											> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Due Date: </b> </td>
									<td><input name='due_date' type='text'
											value='<?php echo $table_data[0]->due_date ?>' > </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Cashpoint ID: </b> </td>
									<td><input name='cashp_id' type='text'
											value='<?php echo $table_data[0]->cashp_id ?>' > </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Ref Order: </b> </td>
									<td><input name='ref_order' type='text'
											value='<?php echo $table_data[0]->ref_order ?>' > </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Ref Manifest Order: </b> </td>
									<td><input name='ref_mnf_order' type='text'
											value='<?php echo $table_data[0]->ref_mnf_order ?>' > </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Jenis Order: </b> </td>
									<td><input name='jenis_order' type='text'
											value='<?php echo $table_data[0]->jenis_order ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Pegawai : </b> </td>
									<td><input name='pegawai' type='text' value='<?php echo $table_data[0]->pegawai ?>'
											>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Driver : </b> </td>
									<td><input name='driver' type='text' value='<?php echo $table_data[0]->driver ?>'
											>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Security : </b> </td>
									<td><input name='security' type='text'
											value='<?php echo $table_data[0]->security ?>' > </td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> NIP Pegawai : </b> </td>
									<td><input name='nip_pegawai' type='text'
											value='<?php echo $table_data[0]->nip_pegawai ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> SIM Driver: </b> </td>
									<td><input name='sim_driver' type='text'
											value='<?php echo $table_data[0]->sim_driver ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> NO KTA : </b> </td>
									<td><input name='no_kta' type='text' value='<?php echo $table_data[0]->no_kta ?>'
											>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> JENIS KENDARAAN: </b> </td>
									<td><input name='jenis_kendaraan' type='text'
											value='<?php echo $table_data[0]->jenis_kendaraan ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> BANK APPROVED: </b> </td>
									<td><input name='bank_approved' type='text'
											value='<?php echo $table_data[0]->bank_approved ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> PJPUR APPROVED: </b> </td>
									<td><input name='pjpur_approved' type='text'
											value='<?php echo $table_data[0]->pjpur_approved ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STATUS CONFIRMED : </b> </td>
									<td><input name='pjpur_approved' type='text'
											value='<?php echo $table_data[0]->pjpur_approved ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STATUS SCHECK IN CLIENT: </b> </td>
									<td><input name='sts_check_in_client' type='text'
											value='<?php echo $table_data[0]->sts_check_in_client ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> PJPUR APPROVED: </b> </td>
									<td><input name='pjpur_approved' type='text'
											value='<?php echo $table_data[0]->pjpur_approved ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STATUS CONFIRMED : </b> </td>
									<td><input name='sts_confirmed' type='text'
											value='<?php echo $table_data[0]->sts_confirmed ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STATUS CHECK IN BASE: </b> </td>
									<td><input name='sts_check_in_base' type='text'
											value='<?php echo $table_data[0]->sts_check_in_base ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STATUS CHECK OUT CLIENT: </b> </td>
									<td><input name='sts_check_out_client' type='text'
											value='<?php echo $table_data[0]->sts_check_out_client ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STATUS CHECK OUT BASE: </b> </td>
									<td><input name='sts_check_out_base' type='text'
											value='<?php echo $table_data[0]->sts_check_out_base ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STATUS CHECK IN BANK: </b> </td>
									<td><input name='sts_check_in_bank' type='text'
											value='<?php echo $table_data[0]->sts_check_in_bank ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STATUS CHECK OUT BANK: </b> </td>
									<td><input name='sts_check_out_bank' type='text'
											value='<?php echo $table_data[0]->sts_check_out_bank ?>' >
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> JAM CONFIRMED :</b> </td>
									<td><input name='jam_confirmed' type='text'
											value='<?php echo $table_data[0]->jam_confirmed ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> JAM CHECK IN BASE :</b> </td>
									<td><input name='jam_check_in_base' type='text'
											value='<?php echo $table_data[0]->jam_check_in_base ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> JAM CHECK IN CLIENT :</b> </td>
									<td><input name='jam_check_in_client' type='text'
											value='<?php echo $table_data[0]->jam_check_in_client ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> JAM CHECK OUT CLIENT :</b> </td>
									<td><input name='jam_check_out_client' type='text'
											value='<?php echo $table_data[0]->jam_check_out_client ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> JAM CHECK OUT BASE :</b> </td>
									<td><input name='jam_check_out_base' type='text'
											value='<?php echo $table_data[0]->jam_check_out_base ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> JAM CHECK IN BANK :</b> </td>
									<td><input name='jam_check_in_bank' type='text'
											value='<?php echo $table_data[0]->jam_check_in_bank ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> JAM CHECK OUT BANK :</b> </td>
									<td><input name='jam_check_out_bank' type='text'
											value='<?php echo $table_data[0]->jam_check_out_bank ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> NAMA :</b> </td>
									<td><input name='nama' type='text'
											value='<?php echo $table_data[0]->nama ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> ALAMAT1 :</b> </td>
									<td><input name='alamat1' type='text'
											value='<?php echo $table_data[0]->alamat1 ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> ALAMAT2 :</b> </td>
									<td><input name='alamat2' type='text'
											value='<?php echo $table_data[0]->alamat2 ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> ALAMAT3 :</b> </td>
									<td><input name='alamat3' type='text'
											value='<?php echo $table_data[0]->alamat3 ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> NO POLISI :</b> </td>
									<td><input name='no_polisi' type='text'
											value='<?php echo $table_data[0]->no_polisi ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STS MANIFEST :</b> </td>
									<td><input name='sts_manifest' type='text'
											value='<?php echo $table_data[0]->sts_manifest ?>' ></td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> STATUS ORDER :</b> </td>
									<td><input name='status_order' type='text'
											value='<?php echo $table_data[0]->status_order ?>' ></td>
								</tr>

							</table>
						</td>
					</tr>
				</table>
				</form>
			</div>
	</main>
	</body>
