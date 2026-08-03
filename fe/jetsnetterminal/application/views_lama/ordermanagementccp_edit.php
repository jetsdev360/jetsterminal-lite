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

$dp = json_decode($depot);
$depot_data = $dp->data;

$dpV = json_decode($vault);
$vault_data = $dpV->data;

// $dpC = json_decode($ccy);
// $ccy_data = $dpC->data;

// $dpD = json_decode($denom);
// $denom_data = $dpD->data;
?>


<div id="layoutDrawer_content">
	<?= $this->session->flashdata('message'); ?>
	<main>
		<form action='' id='submitForm' method='post'>
			<div class="container-xl p-1">
				<div class="card card-raised mb-5">
					<div class="card-header bg-transparent px-4">
						<div class="d-flex justify-content-between align-items-center">
							<div class="me-4">
								<h2 class="display-6 mb-0">Edit Order Kas Keluar Cabang Pooling ke Cabang</h2>
							</div>
							<div class="d-flex gap-2">

								<?php if ($edit != 0): ?>

									<button class="btn btn-block btn-success btn-sm" type='submit' value='Save'
										id="btn_save">

										<i class="fa fa-save"></i> Save
									</button>
								<?php endif; ?>
								<button class="btn btn-block btn-secondary btn-sm" type="button"
									onclick="history.back()">
									<i class="fa fa-arrow-left"></i> Back
								</button>
								<?php
								?>

							</div>
						</div>
					</div>
					<table style='width:800px'>

						<tr>
							<td valign='TOP'>
								<table class='search' style='width:400px'>
									<tbody id="auto-gen">
										<input name='add' type='hidden' value='true'>
										<tr>
											<td style='width:120px' class='bg'> <b> TANGGAL: </b> </td>
											<td><input name='order_date' type='text' min='<?php echo DATE('Y-m-d'); ?>'
													value='<?= isset($orders[0]->order_date) ? $orders[0]->order_date : DATE('Y-m-d') ?>'
													readonly>
											</td>
										</tr>
										<tr>
											<td style="width: 30%; !important" class='bg'> <b> Due Date: </b> </td>
											<td style="width: 70%;">
												<input style="width: min-content" name='due_date'
													min='<?php echo DATE('Y-m-d'); ?>' type='date'
													value='<?= isset($orders[0]->due_date) ? $orders[0]->due_date : DATE('Y-m-d') ?>'>
											</td>
										</tr>
										<tr>
											<td style='width:120px' class='bg'> <b> REF ORDER: </b> </td>
											<td><input name='ref_order' type='text'>
											</td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> CABANG TUJUAN: </b> </td>
											<td>
												<select name='pjpur' id='pjpur' style='width:75%'
													onChange='changeVault();'>
													<option value=' all'>ALL</option>
													<?php

													foreach ($depot_data as $d) {
														echo "<option value='$d->FS_DEPOT_ID'>$d->FS_DEPOT_ID</option>";
													}
													?>
												</select>


											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> CIT BY: </b> </td>
											<td>
												<select name='pjpur' id='pjpur' style='width:75%'
													onChange='changeVault();'>
													<option value=' all'>ALL</option>
													<?php

													foreach ($depot_data as $d) {
														echo "<option value='$d->FS_DEPOT_ID'>$d->FS_DEPOT_ID</option>";
													}
													?>
												</select>


											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Dari Vault: </b> </td>
											<td>
												<select name='vault' id='vault' style='width:75%'
													onChange='changeVault();'>
													<option value=' all'>ALL</option>
													<?php

													foreach ($vault_data as $d) {
														echo "<option value='$d->vault_id'>$d->vault_id - $d->definisi</option>";
													}
													?>
												</select>


											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Emisi: </b> </td>
											<td>

												<select name='emisi' id="emisi" onChange='getVaultDenomEmisi()'>

												</select>


											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Stok Tersedia: </b> </td>
											<td>

												<input name='limit' id='limit' type='text' value='' readonly>

											</td>
										</tr>
										<tr>
											<td colspan="5">Insert Detail</td>
										</tr>

										<tr>
											<td style='width:20%' class='bg'> <b> CCY </b> </td>
											<td>

												<!-- <input name='ccy[]' id='ccy1' type='text' value=''> -->
												<select name='ccy[]' id='ccy1' type='text' value=''>
													<option value="IDR">IDR</option>
													<option value="USD">USD</option>

												</select>
												<!-- <select name='ccy[]' id='ccy1' style='width:75%' >ALL</option>
													<?php

													foreach ($ccy_data as $d) {
														echo "<option value='$d->ccy'>$d->ccy</option>";
													}
													?>
												</select> -->

											</td>
											<td style='width:20%' class='bg'> <b> DENOMINASI </b> </td>
											<td>

												<select name='denom[]' id='denom1' type='text' value=''>
													<option value="100000">100.000</option>
													<option value="75000">75.000</option>
													<option value="50000">50.000</option>
													<option value="20000">20.000</option>
													<option value="10000">10.000</option>
													<option value="5000">5.000</option>
													<option value="2000">2.000</option>
													<option value="1000">1.000</option>
													<option value="500">500</option>
													<option value="200">200</option>
													<option value="100">100</option>
													<option value="50">50</option>

												</select>
												<!-- <select name='denom[]' id='denom1' style='width:75%' >ALL</option>
													<?php

													foreach ($denom_data as $d) {
														echo "<option value='$d->denom'>$d->denom</option>";
													}
													?>
												</select> -->

											</td>
											<td style='width:20%' class='bg'> <b>KUALITAS </b> </td>
											<td>

												<select name='kualitas[]' id='kualitas1' type='text' value=''>
													<option value="Good">Good</option>
													<option value="Medium">Medium</option>
													<option value="Bad">Bad</option>
													<option value="Unsorted">Unsorted</option>
												</select>

											</td>
											<td style='width:20%' class='bg'> <b>EMISI </b> </td>
											<td>

												<select name='emisi[]' id='emisi1' type='text' value=''>
													<option value="1999">1999</option>
													<option value="2005">2005</option>
													<option value="2009">2009</option>
													<option value="2011">2011</option>
													<option value="2014">2014</option>
													<option value="2016">2016</option>
													<option value="2020">2020</option>
													<option value="2022">2022</option>


												</select>

											</td>
											<td style='width:20%' class='bg'> <b> LEMBAR </b> </td>
											<td>

												<input name='lembar[]' id='lembar1' type='text' value=''>

											</td>
											<td style='width:20%' class='bg'> <b> NOMINAL: </b> </td>
											<td>

												<input name='nominals[]' id='nominal1' type='text' value=''>

											</td>
											<td style='width:20%' class='bg'>
												<a class='btn btn-block btn-success btn-sm'
													href="javascript:generateDetailRow()">
													<i class='fa fa-plus'></i></a>
											</td>
										</tr>
									</tbody>
								</table>
							</td>
							<td style='vertical-align:top'>
								<?php

								$dt = json_decode($list);
								$table_data = $dt->data;

								?>
								<style>
									.vault {
										border: 1px solid black;
										border-collapse: collapse;
										padding: 0.4em;
									}
								</style>
							</td>
						</tr>
					</table>
				</div>
			</div>
		</form>
	</main>
	<div class="modal" id="modal_modem">
		<div class="modal-dialog">
			<div class="modal-content">

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah Detail</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' onsubmit="return confirmInsert(event, this)" method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<tr>
								<td style='width:40%' class='bg'> <b> Currency: </b> </td>
								<td> <select name='vault' id='vault' style='width:75%'>ALL</option>
										<?php

										foreach ($ccy_data as $d) {
											echo "<option value='$d->ccy'>$d->ccy</option>";
										}
										?>
									</select></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Denominasi: </b> </td>
								<td> <select name='denom' id="denom" onChange='getEmisi();getVaultDenom();'>
										<option value=''></option>

										<option value='100000'>100.000</option>
										<option value='50000'>50.000</option>

									</select></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Kualitas: </b> </td>
								<td> <select name='kualitas' id='kualitas'>
										<option value='Good'>Good</option>
										<option value='Medium'>Medium</option>
										<option value='Bad'>Bad</option>
									</select></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Lembar: </b> </td>
								<td> <input name='alamat1' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nominal: </b> </td>
								<td> <input name='alamat2' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button class="btn btn-block btn-success btn-sm" type="submit"
										onclick="confirmInsert(event, this)">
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
<script>
	var detailRow = 1
	var base_url = "<?php echo base_url(); ?>";
	$(document).ready(function () {


		$('#btn_save').on('click', function (e) {
			e.preventDefault();
			var form = $(this).parents('form');
			form.submit();
		});

	});
	function generateDetailRow() {
		// e.preventDefault();
		// alert("WA");
		detailRow++;
		var output = $('#auto-gen');
		$.ajax({
			type: "POST",
			url: base_url + "ordermanagementcpc/generateDetailRow",
			data: {
				noMat: detailRow
			},
			cache: false,
			success: function (response) {
				$(output).last().append(response);
				// console.log(response);
			}
		});
	}
</script>

</body>
