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
// $dpD = json_decode($denom);
// $denom_data = $dpD->data;
// $posisi = $this->session->userdata('posisi');
?>


<div id="layoutDrawer_content" style="min-width: auto !important">
	<?= $this->session->flashdata('message'); ?>
	<main>

		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<form action='editData' id='submitForm' method='post'>
						<div class="d-flex justify-content-between align-items-center">
							<div class="me-4">
								<h2 class="display-6 mb-0">Manifest Cash Pick Up</h2>
							</div>
							<div class="d-flex gap-2">

								<?php if ($edit != 0 && $edit != 3): ?>

									<button class="btn btn-block btn-success btn-sm" type='submit' value='Save'
										id="btn_save">

										<i class="fa fa-save"></i> Save
									</button>
								<?php endif; ?>
								<button class="btn btn-block btn-secondary btn-sm" type="button"
									onclick="cancelEdit(event,<?= $edit ?>)">
									<i class="fa fa-arrow-left"></i> Back
								</button>
								<?php
								?>

							</div>
						</div>
						<table class='search' style='width:100%'>
							<tbody>

								<tr>
									<td style="width: 25%; !important" class='bg'> <b> TANGGAL ORDER: </b> </td>
									<td style="width: 25%;">
										<input style="width: min-content" name='order_date' type='text'
											value='<?= $orders[0]->tanggal ?>' readonly>
									</td>
									<td style="width: 25%; !important" class='bg'> <b> TANGGAL MANIFEST: </b> </td>
									<td style="width: 25%;">
										<input style="width: min-content" name='order_date' type='text'
											value='<?= isset($manifest) ? $manifest[0]->tanggal : "" ?>' readonly>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b> REF ORDER: </b> </td>
									<td><input style="width: 90%;" name='ref_order' type='text'
											value="<?= $orders[0]->ref_order ?>">
									</td>
									<td class='bg'> <b> REF MNF ORDER: </b> </td>
									<td><input style="width: 90%;" name='ref_order' type='text'
											value="<?= isset($manifest) ? $manifest[0]->ref_mnf_order : "" ?>">
									</td>

								</tr>
								<tr>
									<td class='bg'> <b> BANK: </b> </td>
									<td><input style="width: 90%;" name='batas_jam_operasional' class="timepicker" type='text'
											value="<?= $orders[0]->batas_jam_operasional ?>" readonly>
									</td>
									<td class='bg'> <b> PEGAWAI: </b> </td>
									<td><input style="width: 90%;" name='bank' type='text'
											value="<?= isset($manifest) ? $manifest[0]->pegawai . " - " . $manifest[0]->nip_pegawai : "" ?>"
											readonly>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b> PJPUR: </b> </td>
									<td>
										<input style="width: 90%;" name='pjpur' type='text'
											value="<?= $cp[0]->PJPUR ?>" readonly>
									</td>
									<td class='bg'> <b> DRIVER: </b> </td>
									<td><input style="width: 90%;" name='bank' type='text'
											value="<?= isset($manifest) ? $manifest[0]->driver . " - " . $manifest[0]->sim_driver : "" ?>"
											readonly>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b> CASHPOINT ID: </b> </td>
									<td>
										<input type="hidden" name="depot_id" value="<?= $orders[0]->depot_id ?>">
										<input style="width: 90%;" name='cabang_asal' type='text'
											value="<?= $orders[0]->cashp_id == "" ? "" : $orders[0]->cashp_id ?>"
											readonly>

									</td>
									<td class='bg'> <b> JENIS KENDARAAN: </b> </td>
									<td><input style="width: 90%;" name='bank' type='text'
											value="<?= isset($manifest) ? $manifest[0]->jenis_kendaraan . " - " . $manifest[0]->no_polisi : "" ?>"
											readonly>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b> JENIS ORDER: </b> </td>
									<td><input style="width: 90%;" name='bank' type='text'
											value="<?= isset($manifest) ? $manifest[0]->jenis_order : "" ?>" readonly>
									</td>
									
									<td class='bg'> <b> DUE DATE: </b> </td>
									<td><input style="width: 90%;" name='bank' type='text'
											value="<?= isset($manifest) ? $manifest[0]->due_date : "" ?>" readonly>
									</td>
								</tr>
								<tr>

									<td class='bg'> <b> SECURITY: </b> </td>
									<td><input style="width: 90%;" name='bank' type='text'
											value="<?= isset($manifest) ? $manifest[0]->security . " - " . $manifest[0]->no_kta : "" ?>"
											readonly>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b> TOTAL ORDER: </b> </td>
									<td>
										<?php 
										$total_order = 0;
										foreach ($orders as $key => $value) {
											$total_order+= $value->nominal;
										}
										?>
										<input style="width: 90%;" name='cabang_tujuan' type='text'
											value="<?= number_format($total_order, 0, ",", ".") ?>" readonly>


									</td>
								</tr>
							</tbody>
						</table>

						<table class='search' style='width:100%'>
							<tbody id="auto-gen">
								<tr>
									<td class='bg'> <b> CCY </b> </td>
									<td>
										<!-- <input name='ccy[]' id='ccy1' type='text' value=''> -->
										<select name='ccy[]' id='ccy1' type='text' value='' onchange="onccy(1)">
											<?php foreach ($denom as $key => $value) {
												echo "<option value = '$key'>$key</option>";
											} ?>
										</select>
									</td>

									<td class='bg'> <b> Type </b> </td>
									<td>

										<select name='type[]' id='type1' type='text' value='' onchange="ontype(1)">
										</select>
									</td>
									<td class='bg'> <b> DENOMINASI </b> </td>
									<td>

										<select name='denom[]' id='denom1' type='text' value='' onchange="ondenom(1)">
										</select>

									</td>
									<td class='bg'> <b>KUALITAS </b> </td>
									<td>

										<select name='kualitas[]' id='kualitas1' type='text' value=''>
											<option value="Good">Good</option>
											<option value="Medium">Medium</option>
											<option value="Bad">Bad</option>
											<option value="Unsorted">Unsorted</option>
										</select>

									</td>
									<td class='bg'> <b>EMISI </b> </td>
									<td>

										<select name='emisi[]' id='emisi1' type='text' value=''>
										</select>

									</td>
									<td class='bg' id="lembar-text1"> <b> LEMBAR </b> </td>
									<td>

										<input name='lembar[]' id='lembar1' type='text' value='' onchange="onlembar(1)">

									</td>
									<td class='bg'> <b> NOMINAL: </b> </td>
									<td>

										<input name='nominals[]' id='nominal1' type='text' value=''>

									</td>
									<td>
										<a class='btn btn-block btn-danger btn-sm' href="javascript:deleteItem(1, this)"
											id="delete1">
											<i class='fa fa-trash'></i>
										</a>
									</td>
									<td class='bg' id="addrow">
										<a class='btn btn-block btn-success btn-sm'
											href="javascript:generateDetailRow()">
											<i class='fa fa-plus'></i></a>

									</td>
								</tr>
							</tbody>
						</table>
					</form>
				</div>
			</div>
		</div>
	</main>
	<script src="<?= base_url('assets/'); ?>js/kasmasuk.js"></script>
	<script>
		var detailRow = 1
		var base_url = "<?php echo base_url(); ?>";

		$(document).ready(function () {

			var isEdit = <?= $edit ?>;
			var orders = JSON.parse('<?= json_encode($orders) ?>');
			var a = JSON.parse('<?= json_encode($denom) ?>');
			seta(a);
			setedit(isEdit);
			setorders(orders);
			var nums = 1;
			orders.forEach(function (arrayItem) {
				// $("#auto-gen").append("<input type='hidden' name=id[] id='id" + nums + "' value='" + arrayItem.id + "'/>");
				nums++;
				if (detailRow == 1) {
					callstart(detailRow);
					detailRow++;
				}
				else if (detailRow > 1) {
					generateDetailRow();
				}
			});

		});
		function generateDetailRow() {
			// e.preventDefault();
			// alert("WA");
			// detailRow++;
			var output = $('#auto-gen');
			$.ajax({
				async: false,
				type: "POST",
				url: base_url + "OrderManagementCPC/generateDetailRow",
				data: {
					noMat: detailRow
				},
				cache: false,
				success: function (response) {
					$(output).last().append(response);
					callstart(detailRow);
					detailRow++;
					// console.log(response);
				}
			});

		}
		function callstart(num) {
			$("#emisi" + num).closest("td").prev().attr('hidden', 'true');
			$("#emisi" + num).closest("td").attr('hidden', 'true');
			$("#kualitas" + num).closest("td").prev().attr('hidden', 'true');
			$("#kualitas" + num).closest("td").attr('hidden', 'true');
			onccy(num);
		}
	</script>

	</body>
