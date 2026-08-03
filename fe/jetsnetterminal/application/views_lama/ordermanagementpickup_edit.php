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
// echo "<pre>";
// var_dump($orders);
// echo "</pre>";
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
								<h2 class="display-6 mb-0">Order Management Cash Pick Up</h2>
							</div>
							<div class="d-flex gap-2">

								<?php if ($edit != 0): ?>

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
									<td style="width: 30%; !important" class='bg'> <b> TANGGAL: </b> </td>
									<td style="width: 70%;">
										<input style="width: 20%" name='order_date' type='text'
											value='<?= $orders[0]->tanggal ?>' readonly>
									</td>
								</tr>
								<tr>
									<td style="width: 30%; !important" class='bg'> <b> DUE DATE: </b> </td>
									<td style="width: 70%;">

										<input style="width:20%;" name='due_date' type='date'
											value='<?= $orders[0]->due_date ?>'>
									</td>
								</tr>

								<tr>
									<td style="width: 30%; !important" class='bg'> <b> SLA DIINGINKAN: </b> </td>
									<td style="width: 70%;">
										<input style="width: 20%" class="timepicker" name='batas_jam_operasional'
											value="<?= $orders[0]->batas_jam_operasional ?>" />
									</td>
								</tr>

								<tr>
									<td class='bg'> <b> REF ORDER: </b> </td>
									<td><input style="width: 20%;" name='ref_order' type='text'
											value="<?= $orders[0]->ref_order ?>" readonly>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b>CASHPOINT ID : </b> </td>
									<td><select style="width: 20%;" name='cashp_id' id='cashpoint_id' type='text'>

											<?php
											foreach ($cp as $key => $value) {
												# code...
												if ($value->No_Spk == "" || $value->No_Spk == null)
													continue;
												$sel = "";
												if ($orders[0]->cashp_id == $value->cashp_id)
													$sel = "SELECTED";
												echo "<option value='$value->cashp_id' $sel>$value->cashp_id - $value->cashpoint_name</option>";
											}

											?>
										</select>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b> NAMA NASABAH: </b> </td>
									<td>
										<input style="width: 20%;" name='nama_nasabah' id='cashpoint_name' type='text'
											value="" readonly>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b> PJPUR: </b> </td>
									<td>
										<input style="width: 20%;" name='pjpur' id='pjpur' type='text' value=""
											readonly>
										<input style="width: 20%;" name='depot_id' id='depot_id' type='hidden' value=""
											readonly>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b> TOTAL ORDER: </b> </td>
									<td>
										<?php
										?>
										<input style="width: 20%;" name='total_order' id="total_order" type='text'
											value="" readonly>
										<input name='isedit' id='isedit' type='hidden' value='<?= $edit ?>' readonly>
											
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
									<td class='bg'> <b> TIPE </b> </td>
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

										<input name='nominals[]' id='nominal1' type='text' value='' readonly>
										<input name="deleteid" id="deleteid" type="hidden"/>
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
		var isEdit = <?= $edit ?>;
		var deletedid = [];
		// console.log(isEdit);
		function getCP(cashpoint_id) {
			var data = JSON.parse('<?= json_encode($cp) ?>');
			var ciflist = data;
			var ls = ciflist.filter(function (i, n) {
				// alert(i);
				return i.cashp_id == cashpoint_id;
			});
			console.log('ls :>> ', cashpoint_id);
			if (ls.length > 0) {
				$("#cashpoint_name").val(ls[0].cashpoint_name);
				$("#pjpur").val(ls[0].PJPUR);
				$("#depot_id").val(ls[0].depot_id);
				$("#cashpoint_name").attr('readonly', true);
			}
		}
		var orders = JSON.parse('<?= json_encode($orders) ?>');
		$(document).ready(function () {
			// ass = JSON.parse('<?= json_encode($denom) ?>');
			asscount = '<?= json_encode($denomcount) ?>';
			// seta(ass);
			// callstart(1);
			if (parseInt(isEdit) != 0) {
				var minutes = new Date().getHours() + 1 + ":" + new Date().getMinutes();
				$('.timepicker').timepicker({
					timeFormat: 'H:mm',
					interval: 1,
					minTime: minutes,
					maxTime: '23am',
					defaultTime: "<?= $orders[0]->batas_jam_operasional ?>",
					startTime: "<?= $orders[0]->batas_jam_operasional ?>",
					dynamic: false,
					dropdown: true,
					scrollbar: true
				})
			}
			getCP($("#cashpoint_id").val());
			$("#cashpoint_id").change(function (e) {
				e.preventDefault();
				var cashpoint_id = $(this).val();
				getCP(cashpoint_id);
			});

			// var nums = 1;
			var orders = JSON.parse('<?= json_encode($orders) ?>');
			var a = JSON.parse('<?= json_encode($denom) ?>');
			seta(a);
			setedit(isEdit);
			setorders(orders);
			var nums = 1;
			orders.forEach(function (arrayItem) {
				$("#auto-gen").append("<input type='hidden' name=id[] id='id" + nums + "' value='" + arrayItem.id + "'/>");
				if (nums == 1) {
					callstart(detailRow);
					// detailRow++;
				}
				else if (nums > 1) {
					generateDetailRow();
				}
				nums++;
			});
			$('#btn_save').on('click', function (e) {
				e.preventDefault();
				// $('input').prop('disabled', true);
				// $('select').attr('disabled', true);
				var form = $(this).parents('form');
				saveEdit(e, form);
			});

		});
		function generateDetailRow() {
			// e.preventDefault();
			// alert("WA");
			detailRow++;
			if (detailRow >= parseInt(asscount) + 1) {
				Swal.fire("Sudah Semua Denom");
			} else {
				var output = $('#auto-gen');
				$.ajax({
					async: false,
					type: "POST",
					url: base_url + "OrderManagementCCP/generateDetailRow",
					data: {
						noMat: detailRow
					},
					cache: false,
					success: function (response) {
						$(output).last().append(response);
						callstart(detailRow);
					}
				});
			}

		}
		function deleteItem(num) {
			Swal.fire({
				title: "Ingin Menghapus Data Ini?",
				text: "Data yang sudah terhapus tidak dapat dikembalikan!",
				showCancelButton: true,
				confirmButtonText: "YA",
				cancelButtonText: "TIDAK",
				icon: "warning"
			}).then((result) => {
				if (result.isConfirmed) {
					var r = $("#delete" + num).closest("tr");
					var id = $("#id" + num);
					r.remove();
					deletedid.push(id.val());
					id.remove();
					// console.log('deleteId :>> ', deletedid);
					$("#deleteid").val(deletedid.toString());
				} else {
					return false;
				}
			});
		}
		function callstart(num) {
			$("#emisi" + num).closest("td").prev().attr('hidden', 'true');
			$("#emisi" + num).closest("td").attr('hidden', 'true');
			$("#kualitas" + num).closest("td").prev().attr('hidden', 'true');
			$("#kualitas" + num).closest("td").attr('hidden', 'true');
			// alert(num);
			onccy(num);
		}
		function onlembar(num) {
			if ($('#lembar' + num).val() < 0) {

				generateSwal("Tidak Boleh Minus");
				$('#lembar' + num).val(0);
			} else if (isNaN($('#lembar' + num).val())) {
				generateSwal("Mohon Hanya Input Angka");
				$('#lembar' + num).val(0);
			}
			calculatenom(num);
		}
	</script>

	</body>
