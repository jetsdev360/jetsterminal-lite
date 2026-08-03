<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>

<link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/timepicker/1.3.5/jquery.timepicker.min.css">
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
$posisi_user = $this->session->userdata('posisi_user');
$kd_cashpoint = $this->session->userdata('kd_cashpoint');
$kd_corporate = $this->session->userdata('kd_corporate');
$kd_group = $this->session->userdata('kd_group');
?>


<div id="layoutDrawer_content" style="min-width: auto !important">
	<?= $this->session->flashdata('message'); ?>
	<main>

		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<form action='addData' id='submitForm' method='post' onsubmit="confirmInsert(event, this)">
						<div class="d-flex justify-content-between align-items-center">
							<div class="me-4">
								<h2 class="display-6 mb-0">Order Management Cash Delivery</h2>
							</div>
							<div class="d-flex gap-2">

								<button class="btn btn-block btn-success btn-sm" type='submit' value='Save'
									id="btn_save">
									<i class="fa fa-save"></i> Save
								</button>
								<button class="btn btn-block btn-secondary btn-sm" type="button"
									onclick="history.back()">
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
											value='<?php echo DATE('Y-m-d'); ?>' readonly>
									</td>
								</tr>
								<tr>
									<td style="width: 30%; !important" class='bg'> <b> DUE DATE: </b> </td>
									<td style="width: 70%;">

										<input style="width:20%;" name='due_date' min='<?php echo DATE('Y-m-d'); ?>'
											type='date' value='<?php echo DATE('Y-m-d'); ?>'>
									</td>
								</tr>

								<tr>
									<td style="width: 30%; !important" class='bg'> <b> SLA DIINGINKAN: </b> </td>
									<td style="width: 70%;">
										<input style="width: 20%" class="timepicker" name='batas_jam_operasional' />
									</td>
								</tr>

								<tr>
									<td class='bg'> <b> REF ORDER: </b> </td>
									<td><input style="width: 20%;" name='ref_order' type='text' value="<?= $lastref ?>"
											readonly>
									</td>
								</tr>
								<tr>
									<td class='bg'> <b>CASHPOINT ID : </b> </td>
									<td>

										<select style="width: 20%;" name='cashpoint_id' id='cashpoint_id'
											style='width:75%'>
											<option value=''>Pilih Cashpoint</option>
											<?php foreach ($cp as $key => $value) {
												# code...
												if ($value->No_Spk == "" || $value->No_Spk == null) {
													continue;
												} else {
													if (strtolower($posisi_user) == "kantor pusat") {
														if ($value->group_id != $kd_group) {
															continue;
														}
													} else if (strtolower($posisi_user) == "kantor cabang") {
														if ($value->corporate_id != $kd_corporate) {
															continue;
														}
													} else if (strtolower($posisi_user) == "sub corporate") {
														if ($value->cashp_id != $kd_cashpoint) {
															continue;
														}
													}
												}
												?>
												<option value='<?= $value->cashp_id ?>'>
													<?= $value->cashp_id . " - " . $value->cashpoint_name ?>
												</option>
												<?php
											} ?>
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
										<input style="width: 20%;" name='total_order' id="total_order" type='text'
											value="" readonly>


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

									</td>
									<td class='bg'>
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
		var deleteCount = 0;
		var canpush = true;
		var base_url = "<?php echo base_url(); ?>";
		$(document).ready(function () {
			var minutes = new Date().getHours() + 1 + ":" + new Date().getMinutes();
			$('.timepicker').timepicker({
				timeFormat: 'H:mm',
				interval: 1,
				minTime: minutes,
				maxTime: '23am',
				defaultTime: minutes,
				startTime: minutes,
				dynamic: false,
				dropdown: true,
				scrollbar: true
			})
			$("#cashpoint_id").change(function (e) {
				e.preventDefault();
				var cashpoint_id = $(this).val();
				var data = JSON.parse('<?= json_encode($cp) ?>');
				var ciflist = data;
				var ls = ciflist.filter(function (i, n) {
					// alert(i);
					return i.cashp_id == cashpoint_id;
				});
				console.log('ls :>> ', ls[0].depot_id);
				if (ls.length > 0) {
					$("#cashpoint_name").val(ls[0].cashpoint_name);
					$("#pjpur").val(ls[0].PJPUR);
					$("#depot_id").val(ls[0].depot_id);
					$("#cashpoint_name").attr('readonly', true);
				}
			});
			$('#btn_save').on('click', function (e) {
				e.preventDefault();
				var form = $(this).parents('form');
				form.submit();
			});

		});
		function generateDetailRow() {
			// e.preventDefault();
			// alert("WA");

			console.log('detailRow :>> ', detailRow);
			// var allcnt = detailRow;
			var cc = (parseInt(asscount) + deleteCount);
			console.log('detailRow :>> ', detailRow);
			console.log('cc :>> ', cc);
			if (canpush) {
				canpush = false;
				if (detailRow >= cc) {
					canpush = true;
					Swal.fire("Sudah Semua Denom");
				} else {
					detailRow++;
					var output = $('#auto-gen');
					$.ajax({
						type: "POST",
						url: base_url + "OrderManagementCPC/generateDetailRow",
						data: {
							noMat: detailRow
						},
						cache: false,
						success: function (response) {
							$(output).last().append(response);
							callstart(detailRow);
							// console.log(response);
							canpush = true;
						}
					});
				}
			} else {
				Swal.fire({
					title: "Mohon Jangan di Klik Secara Berlebihan!",
					// showDenyButton: true,
					showCancelButton: false,
					allowOutsideClick: false,
					confirmButtonText: "Baik",
					icon: "warning"
				});
			}
		}
		function callstart(num) {
			$("#emisi" + num).closest("td").prev().attr('hidden', 'true');
			$("#emisi" + num).closest("td").attr('hidden', 'true');
			$("#kualitas" + num).closest("td").prev().attr('hidden', 'true');
			$("#kualitas" + num).closest("td").attr('hidden', 'true');
			onccy(num);
		}
		var asscount = 0;
		$(document).ready(function ($) {
			ass = JSON.parse('<?= json_encode($denom) ?>');
			asscount = '<?= json_encode($denomcount) ?>';
			console.log(asscount);
			seta(ass);
			callstart(1);
			// onlembar(1);
		});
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
		function deleteItem(num) {
			if (canpush) {
				var r = $("#delete" + num).closest("tr");
				// console.log(r.html());
				var id = $("#id" + num).val();
				if (id) {
					alert(id);
					$.ajax({
						// async: false,
						type: "POST",
						url: base_url + "OrderManagementCD/deleteId",
						data: {
							id: id
						},
						cache: false,
						success: function (response) {
							if (response == "success") {
								r.remove();
								deleteCount += 1;
								console.log('deleteCount :>> ', deleteCount);
								canpush = true;
							}else{
								canpush = true;
							}

						}
					});
				} else {
					r.remove();
					deleteCount += 1;
					canpush = true;
					console.log('deleteCount :>> ', deleteCount);
				}
			} else {
				Swal.fire({
					title: "Mohon Jangan di Klik Secara Berlebihan!",
					// showDenyButton: true,
					showCancelButton: false,
					allowOutsideClick: false,
					confirmButtonText: "Baik",
					icon: "warning"
				});
			}
		}
	</script>

	</body>
