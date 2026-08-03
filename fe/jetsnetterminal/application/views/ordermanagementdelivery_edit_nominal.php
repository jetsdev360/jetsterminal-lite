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
					<form action='editData' id='submitForm' method='post' onsubmit="confirmApproves(event,this)">
						<div class="d-flex justify-content-between align-items-center">
							<div class="me-4">
								<h2 class="display-6 mb-0">Edit Kas Keluar</h2>
							</div>
							<div class="d-flex gap-2">

								<button class="btn btn-block btn-success btn-sm" type='submit' value='Save'
									id="btn_save">
									<i class="fa fa-save"></i> Save
								</button>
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
									<td style='width:25%' class='bg'> <b> TANGGAL: </b> </td>
									<td>
										<input name='order_date' type='text' min='<?php echo DATE('Y-m-d'); ?>'
											value='<?= isset($orders[0]->order_date) ? $orders[0]->order_date : DATE('Y-m-d') ?>'
											readonly>
									</td>

									<td style="width: 25%;" class='bg'> <b> CABANG ASAL: </b> </td>
									<td>
										<input style="width: 90%;" type="hidden" name="kode_rcc"
											value="<?= $orders[0]->kode_rcc ?>">
										<input style="width: 90%;" type="hidden" name="kode_depo"
											value="<?= $orders[0]->kode_depo ?>">
										<input style="width: 90%;" type="hidden" name="depot_id"
											value="<?= $orders[0]->depot_id ?>">
										<input style="width: 90%;" name='cabang_asal' type='text'
											value="<?= $orders[0]->kode_depo == "" ? $orders[0]->kode_rcc : $orders[0]->kode_depo ?>"
											readonly>

									</td>
								</tr>
								<tr>
									<td class='bg'> <b> DUE DATE: </b> </td>
									<td>
										<input style="width: min-content" name='due_date'
											min='<?php echo DATE('Y-m-d'); ?>' type='date'
											value='<?= isset($orders[0]->due_date) ? $orders[0]->due_date : DATE('Y-m-d') ?>'>
									</td>
									<td class='bg'> <b> CABANG TUJUAN: </b> </td>
									<td>
										<input style="width: 90%;" name='cabang_tujuan' type='text'
											value="<?= $orders[0]->kode_rcc ?>" readonly>


									</td>
								</tr>
								<tr>
									<td class='bg'> <b> REF ORDER: </b> </td>
									<td><input style="width: 90%;" name='ref_order' type='text'
											value="<?= $orders[0]->ref_order ?>" readonly>
									</td>
									<td class='bg'> <b> TOTAL ORDER: </b> </td>
									<td>
										<input style="width: 90%;" name='total_order' id='total_order' type='text'
											value="" readonly>


									</td>
								</tr>
								<tr>
									<td style='width:30%' class='bg'> <b> BANK: </b> </td>
									<td><input style="width: 90%;" name='bank' type='text'
											value="<?= $this->session->userdata('kode_bank') ?>" readonly>
									</td>
									<td class='bg'> <b> TOTAL SETUJU: </b> </td>
									<td>
										<input style="width: 90%;" name='total_setuju' id='total_setuju' type='text'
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
									<td class='bg'> <b> Type </b> </td>
									<td>

										<select name='type[]' id='type1' type='text' value='' onchange="ontype(1)">
										</select>
									</td>
									<td class='bg'> <b> DENOMINASI </b> </td>
									<td>

										<select name='denom[]' id='denom1' type='text' value='' onchange="ontype(1)">
										</select>

									</td>
									<td class='bg'> <b>EMISI </b> </td>
									<td>

										<select name='emisi[]' id='emisi1' type='text' value=''
											onchange="calculatenom(1)">
										</select>

									</td>
									<td class='bg'> <b>KUALITAS </b> </td>
									<td>

										<select name='kualitas[]' id='kualitas1' type='text' value=''
											onchange="calculatenom2(1)">

										</select>

									</td>
									<td class='bg' id="lembar-text1"> <b> LEMBAR </b> </td>
									<td>

										<input style="width:3rem" name='lembar[]' id='lembar1' type='text' value=''
											onchange="onlembar(1)">

									</td>
									<td class='bg'> <b> NOMINAL: </b> </td>
									<td style="width: 5%">

										<input style="width:6rem" name='nominals[]' id='nominal1' type='text' value=''
											readonly>

									</td>
									<td>
										<a class='btn btn-block btn-danger btn-sm' href="javascript:deleteItem(1, this)"
											id="delete1">
											<i class='fa fa-trash'></i>
										</a>
									</td>
								</tr>
							</tbody>
						</table>
					</form>
				</div>
			</div>
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">VAULT</h2>
						</div>
					</div>
					<table id="datatablesSimple">
						<thead>
							<tr>
								<th>DENOM</th>
								<th>EMISI</th>
								<th>KUALITAS</th>
								<th>LEMBAR</th>
								<th>NOMINAL</th>
							</tr>
						</thead>
						<tbody>

							<?php if (isset($vault)):
								foreach ($vault as $key => $value): ?>
									<tr>
										<td><?= number_format($value->denom, 0, ",", ".") ?></td>
										<td><?= $value->emisi ?></td>
										<td><?= $value->kualitas ?></td>
										<td><?= number_format($value->pcs, 0, ",", ".") ?></td>
										<td><?= number_format($value->amount, 0, ",", ".") ?></td>
									</tr>
								<?php endforeach; endif; ?>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</main>
	<script>
		var detailRow = 1
		var fn = 0;
		var base_url = "<?php echo base_url(); ?>";
		var isEdit = <?= $edit ?>;
		var b = JSON.parse('<?= json_encode($vault) ?>');
		// console.log(b);
		var denvault = [];
		var emisivault = [];
		var kualitasvault = [];
		var totord = parseInt($('#total_order').val().replaceAll(".", ""));
		b.forEach(dn => {
			// console.log($.inArray(dn.denom, denvault));
			var dendot = numberWithDot(dn.denom)
			if ($.inArray(dendot, denvault) == -1)
				denvault.push(dendot);
			if ($.inArray(dendot + dn.emisi, denvault) == -1)
				emisivault.push(dendot + dn.emisi);
			if ($.inArray(dendot + dn.emisi + dn.kualitas, denvault) == -1)
				kualitasvault[dendot + dn.emisi + dn.kualitas] = dn.amount;
		});
		// console.log(kualitasvault);
		if (isEdit > 1)
			$('#submitForm').attr('action', 'editNominal');
		// console.log(isEdit);
		var orders = JSON.parse('<?= json_encode($orders) ?>');
		var beforearr = [];
		// beforeobj ={};
		$(document).ready(function () {
			var nums = 1;
			orders.forEach(function (arrayItem) {
				beforearr[numberWithDot(parseInt(arrayItem.denom))] = numberWithDot(parseInt(arrayItem.nominal));
				$("#nominal" + nums).val(numberWithDot(parseInt(arrayItem.nominal)));
				$("#auto-gen").append("<input type='hidden' name=id[] id='id" + nums + "' value='" + arrayItem.id + "'/>");
				$("#nominal" + nums).closest("td").next('td').before(
					"<td class='bg'> <b> SETUJU: </b> </td>" +
					"<td>" +

					"<input style ='width:6rem' name='nominal_setuju[]' id='nominal_setuju" + nums + "' type='text' value='' readonly>" +

					"</td>"
				);
				nums++;
				if (detailRow == 1) {
					$("#delete" + detailRow).remove();
					callstart(detailRow);
					detailRow++;
				}
				else if (detailRow > 1) {
					generateDetailRow();
				}
			});
			// console.log(beforearr['100.000']);
			fn = 1;
		});
		function confirmApproves(e, form) {
			e.preventDefault();
			Swal.fire({
				title: "Konfirmasi Persetujuan?",
				showCancelButton: true,
				confirmButtonText: "Ya",
				cancelButtonText: "Tidak",
				icon: "question"
			}).then((result) => {
				if (result.isConfirmed) {
					result = true;
					var denerr = [];
					for (let index = 1; index < detailRow; index++) {
						// alert($("#emisi" + index).val());
						if ($("#emisi" + index).val() == "" || $('#kualitas' + index).val() == "") {
							if (!denerr.includes($("#denom" + index).val())) {
								denerr.push($("#denom" + index).val())
							}
							result = false;
						}
					}
					if (result) {
						form.submit();
					} else {
						console.log(denerr);
						Swal.fire({
							title: "Data Belum Terisi",
							text: "Mohon Lengkapi denom " + denerr.join(",")
						});
					}
				} else {
					return false;
				}
			});
		}
		function sortEle() {
			var list = $('#auto-gen tr');
			var dlist = $(list).find("[id^=denom]");
			var plus = '<td id="addrow">' +
				'<a class="btn btn-block btn-success btn-sm"' +
				'href="javascript:generateDetailRow()">' +
				'<i class="fa fa-plus"></i></a></td>';

			list.sort(function (a, b) {
				var dena = parseInt($(a).find("[id^=denom]").val().replaceAll(".", ""));
				var denb = parseInt($(b).find("[id^=denom]").val().replaceAll(".", ""));
				return dena - denb;
			});
			// $(list).forEach(element => {
			// 	$('#auto-gen').appendChild(element);
			// });
			// $('#auto-gen').html("");
			for (let index = 0; index < list.length; index++) {
				if (index == 0) {
					// alert($('#addrow').html());
					// console.log($(list[-1]));
					if ($('#addrow').html() === undefined) {
						$(list[0]).find('td').last().append(plus);
					}
				}
				// console.log(list[index]);
				$('#auto-gen').last().append(list[index]);
			}
		}
		function generateDetailRow() {
			// e.preventDefault();
			// alert("WA");
			// detailRow++;
			var output = $('#auto-gen');
			$.ajax({
				async: false,
				type: "POST",
				url: base_url + "OrderManagementCD/generateDetailRow",
				data: {
					noMat: detailRow
				},
				cache: false,
				success: function (response) {

					$(output).last().append(response);

					$("#nominal" + detailRow).closest("td").next('td').before(
						"<td class='bg'> <b> SETUJU: </b> </td>" +
						"<td>" +

						"<input style ='width:6rem' name='nominal_setuju[]' id='nominal_setuju" + detailRow + "' type='text' value='' readonly>" +

						"</td>"

					);
					$("#lembar" + detailRow).css('width', '3rem')
					$("#nominal" + detailRow).css('width', '6rem');
					$("#nominal" + detailRow).prop('readonly', 'true');
					if (detailRow <= orders.length) {
						// alert("a");
						$("#delete" + detailRow).remove();
					}
					callstart(detailRow);
					detailRow++;
					sortEle();
					// console.log(response);
				}
			});

		}
		function kualitas(num) {
			var optsss = "<option></option>";
			var den = $("#denom" + num).val();
			var em = $("#emisi" + num).val();
			b.forEach(dn => {
				// console.log(kualitasvault);
				// alert(dn.denom);
				// alert(dn.emisi);
				// alert(dn.kualitas);
				if (em != "") {

					if (numberWithDot(dn.denom) == den && dn.emisi == em) {
						optsss += "<option value='" + dn.kualitas + "'>" + dn.kualitas + "</option>";
						// alert(dn.kualitas);
					}
				}

			});
			$("#kualitas" + num).html(optsss);
		}
		function callFirstStart(num) {
			onccy(num);
			ontype(num);
			ondenom(num);
		}
		function ondenom(num) {
			opt = "<option><option>";
			var a = JSON.parse('<?= json_encode($denom) ?>');
			var notes = Object.keys(a).map((key) => [key, a[key]]);
			var denom = [];
			if ($("#ccy" + num).val() == "IDR")
				denom = Object.keys(a.IDR).map((key) => [key, a.IDR[key]]);
			else
				denom = Object.keys(a.USD).map((key) => [key, a.USD[key]]);

			// notes.forEach(note => {
			types.forEach(den => {
				if (den[0] == $("#denom" + num).val().replaceAll(".", ""))
					emisi = Object.keys(den[1]).map((key) => [key, den[1][key]]);
				// opt += "<option value='"+den[0]+"'>"+den[0]+"</option>";
			});
			// });
			emisi.forEach(em => {
				opt += "<option value='" + em[0] + "'>" + em[0] + "</option>";
			});
			$("#emisi" + num).html(opt);

		}
		function callstart(num) {
			onccy(num);
			// ontype(num);
			// ondenom(num);
		}
		// $(document).ready(function ($) {
		// 	callstart(1);
		// 	// onlembar(1);
		// });
		var opt = "";
		var emisi = "";
		var types = [];
		var kualiti = [];
		// alert(a);
		function onccy(num) {
			opt = "";
			// alert($("#ccy" + num).val());s
			var a = JSON.parse('<?= json_encode($denom) ?>');
			// console.log(b[0]);
			var notes = Object.keys(a).map((key) => [key, a[key]]);
			var tip = [];
			if ($("#ccy" + num).val() == "IDR")
				tip = Object.keys(a.IDR).map((key) => [key, a.IDR[key]]);
			else
				tip = Object.keys(a.USD).map((key) => [key, a.USD[key]]);

			// tip.reverse();
			// notes.forEach(note => {
			tip.forEach(den => {
				var sel = "";
				// alert(orders.length);
				if (detailRow <= orders.length) {

					if (den[0] == orders[detailRow - 1].type) {
						sel = "selected";
					}
				}
				opt += "<option value='" + den[0] + "' " + sel + ">" + den[0] + "</option>";
			});
			// });
			$("#type" + num).html(opt);
			ontype(num);
			// calculatenom(num);
		}
		function numberWithDot(x) {
			return x.toString().replaceAll(/\B(?=(\d{3})+(?!\d))/g, ".");
		}
		function ontype(num) {
			opt = "";

			var a = JSON.parse('<?= json_encode($denom) ?>');
			var notes = Object.keys(a).map((key) => [key, a[key]]);
			var denom = [];
			if ($("#ccy" + num).val() == "IDR")
				denom = Object.keys(a.IDR).map((key) => [key, a.IDR[key]]);
			else
				denom = Object.keys(a.USD).map((key) => [key, a.USD[key]]);

			// notes.forEach(note => {
			denom.forEach(type => {
				// console.log(type[0]);
				if (type[0] == $("#type" + num).val())
					types = Object.keys(type[1]).map((key) => [key, type[1][key]]);
				// opt += "<option value='"+den[0]+"'>"+den[0]+"</option>";
			});
			// console.log(types);
			// });
			// types.reverse();
			// types.forEach(em => {
			// 	var sel = "";
			// 	// console.log(em[0]+".0=="+ orders[detailRow-1].denom)
			// 	if (detailRow <= orders.length) {
			// 		if (parseInt(em[0]) == parseInt(orders[detailRow - 1].denom) && detailRow <= orders.length) {
			// 			sel = "selected";
			// 		} else {
			// 			sel = "disabled";
			// 		}
			// 	}


			// });
			var isInvault = false;
			// console.log(orders[num-1]);
			var opt = "";
			var optk = [];
			var opte = [];
			// var lembar = "";
			if (detailRow <= orders.length) {
				b.forEach(vault => {
					if (vault.denom == orders[num - 1].denom) {
						isInvault = true;
						optk[vault.kualitas] = 0;
						opte[vault.emisi] = 0;
						// opte += "<option value='"+vault.emisi+"'>"+vault.emisi+"</option>";
					}
				});
				if (isInvault) {
					var vden = numberWithDot(parseInt(orders[num - 1].denom));
					opt += "<option value='" + vden + "'>" + vden + "</option>";
					$("#denom" + num).html(opt);
					// console.log (orders[num-1].denom)
					// Object.keys(optk)
					var deden = $("#denom" + num).val().replaceAll(".", "");
					kual = "<option value=''></option>";
					ems = "<option value=''></option>";
					Object.keys(optk).forEach(k => {
						b.forEach(vault => {
							// var isinv = false;
							if (vault.denom == deden && vault.kualitas == k) {
								optk[vault.kualitas] = 0;
								opte[vault.emisi] = 0;
								// opte += "<option value='"+vault.emisi+"'>"+vault.emisi+"</option>";
								kual += "<option value='" + k + "'>" + k + "</option>";
							}
						});
					});
					Object.keys(opte).forEach(k => {
						b.forEach(vault => {
							// var isinv = false;
							if (vault.denom == deden && vault.emisi == k) {
								optk[vault.kualitas] = 0;
								opte[vault.emisi] = 0;
								// opte += "<option value='"+vault.emisi+"'>"+vault.emisi+"</option>";
								// kual += "<option value='" + k + "'>" + k + "</option>";
								ems += "<option value='" + k + "'>" + k + "</option>";
							}
						});
					});

					$("#kualitas" + num).html("");
					$("#emisi" + num).html(ems);
					$("#lembar" + num).val(parseInt(orders[num - 1].lembar));
					$("#nominal" + num).val(numberWithDot(parseInt(orders[num - 1].nominal)));
					calculatenom(num);
				} else {
					var vden = numberWithDot(parseInt(orders[num - 1].denom));
					var k = "tidak tersedia";
					opt = "<option value='" + vden + "'>" + vden + "</option>";
					kual = "<option value='" + k + "'>" + k + "</option>";
					ems = "<option value='" + k + "'>" + k + "</option>";
					$("#denom" + num).html(opt);
					$("#kualitas" + num).html(kual);
					$("#emisi" + num).html(ems);
					$("#lembar" + num).val(0);
					$("#nominal" + num).val(numberWithDot(parseInt(orders[num - 1].nominal)));
					$("#nominal_setuju" + num).val(0);
					$("#nominal_setuju" + num).prop("readonly", "true");
					$("#lembar" + num).prop("readonly", "true");

				}
			} else {
				// var ems += "<option value='" + k + "'>" + k + "</option>";
				// var ems += "<option value='" + k + "'>" + k + "</option>";

				$("#denom" + num + " option").each(function () {
					var isInvault = false;
					// console.log($(this).val());
					b.forEach(v => {
						if ($(this).val().replaceAll(".", "") == v.denom) {
							isInvault = true;
						}
					});
					if (!isInvault) {
						$(this).remove();
					}

				});
				ondenom(num);
				var deden = $("#denom" + num).val().replaceAll(".", "");
				var aa = 1;
				$("#emisi" + num + " option").each(function () {
					if (aa != 1) {

						var isInvault = false;
						// console.log($(this).val());
						b.forEach(v => {

							if ($(this).val() == v.emisi && v.denom == deden) {
								isInvault = true;
							}
						});
						if (!isInvault) {
							$(this).remove();
						}
					}
					aa++;

				});
				kualitas(num);
				// calculatenom2
				// $("#kualitas" + num + " option").each(function () {
				// 	var isInvault = false;
				// 	// console.log($(this).val());
				// 	b.forEach(v => {
				// 		if ($(this).val() == v.kualitas && v.denom == deden) {
				// 			isInvault = true;
				// 		}
				// 	});
				// 	if (!isInvault) {
				// 		$(this).remove();
				// 	}

				// });
			}
			// if(num <= orders.length){
			// 	alert("wadw");
			// 	$("#denom" + num).attr('disable', true);
			// }
			// ondenom(num);
		}
		function onlembar(num) {
			calculatenom2(num);
		}
		function calculatenom2(num) {
			// alert($('#emisi'+num).val());
			// if($('#emisi'+num).val() != ""){
			// 	kualitas(num);
			// }
			var lem = $("#lembar" + num).val();

			if (lem != "") {
				var den = $('#denom' + num).val().replaceAll(".", "");
				var nominal = lem * den;
				// if(nominal)
				// alert(lem);
				// if(fn == 0)
				// 	$('#nominal' + num).val(numberWithDot(nominal));
				// else
				$('#nominal_setuju' + num).val(numberWithDot(nominal));
				if (detailRow > orders.length) {

					if ($('#nominal' + num).val() == "") {
						$('#nominal' + num).val(0);
					}
				}
				if (isEdit < 1) {

					$('input').prop('readonly', true);
					$('select').attr('disabled', true);
					$('#addrow').remove();
					$('#delete' + num).remove();
				}
				var totset = 0;
				if (totset > totord) {
					alert("Sudah Lebih dari total order");
				}
				var nomsettotal = 0;
				var numres = 1;
				var nowtot = [];
				for (let numres = 1; numres < detailRow; numres++) {
					// alert(nom);
					var nom = $("#nominal_setuju" + numres).val().replaceAll(".", "");
					var denomnow = $('#denom' + numres).val();
					// alert(denomnow);
					var emisi = $('#emisi' + numres).val();
					var kualitas = $('#kualitas' + numres).val();
					nomsettotal += isNaN(parseInt(nom)) ? 0 : parseInt(nom);
					// console.log($(this));
					if (parseInt(nom) != 0)
						if (nowtot[denomnow + emisi + kualitas] === undefined)
							nowtot[denomnow + emisi + kualitas] = isNaN(parseInt(nom)) ? 0 : parseInt(nom);
						else {
							nowtot[denomnow + emisi + kualitas] += isNaN(parseInt(nom)) ? 0 : parseInt(nom);
						}

				};
				var dd = $("#denom" + num).val();
				var ks = $("#kualitas" + num).val();
				var emsti = $("#emisi" + num).val();
				var nomnow = $("#nominal" + num).val();
				console.log("now=" + nowtot[dd + emsti + ks])
				console.log('then=' + kualitasvault[dd + emsti + ks])
				if (kualitasvault[dd + emsti + ks] !== undefined && !isNaN(nowtot[dd + emsti + ks])) {
					if (nowtot[dd + emsti + ks] > kualitasvault[dd + emsti + ks]) {
						Swal.fire({
							title: "Stock Terbatas"
						});
						// if(nomnow != "")
						var lebih = parseInt(nowtot[dd + emsti + ks]) - parseInt(kualitasvault[dd + emsti + ks]);

						// console.log(lebih);
						$("#nominal_setuju" + num).val(numberWithDot(parseInt($("#nominal_setuju" + num).val().replaceAll(".", "")) - lebih));
						$("#total_setuju").val(numberWithDot(nomsettotal))
						var lem = parseInt($("#nominal_setuju" + num).val().replaceAll(".", "")) / parseInt($("#denom" + num).val().replaceAll(".", ""))
						$("#lembar" + num).val(lem);
						// alert(num);
					}
					nomsettotal = 0;
					$('[id^=nominal_setuju]').each(function () {
						var nom = $(this).val().replaceAll(".", "");
						nomsettotal += isNaN(parseInt(nom)) ? 0 : parseInt(nom);
					});
				}
				$("#total_setuju").val(numberWithDot(nomsettotal))
				var ddtl = $("#datatablesSimple tr").toArray();
				var cnttbl = 1;
				var sumallnom = [];
				var summalllmb = [];

				for (let cdi = 1; cdi < detailRow; cdi++) {
					var dd = $("#denom" + cdi).val().replaceAll(".", "");
					var ks = $("#kualitas" + cdi).val();
					var emsti = $("#emisi" + cdi).val();
					var nomnow = $("#nominal_setuju" + cdi).val().replaceAll(".", "");
					var lemnow = $("#lembar" + cdi).val().replaceAll(".", "");
					if (sumallnom[dd + ks + emsti]) {
						sumallnom[dd + ks + emsti] += parseInt(nomnow);
						console.log(sumallnom);
					} else {
						sumallnom[dd + ks + emsti] = parseInt(nomnow);
					}
					if (summalllmb[dd + ks + emsti]) {
						summalllmb[dd + ks + emsti] += parseInt(lemnow);
						// console.log(summalllmb);
					} else {
						summalllmb[dd + ks + emsti] = parseInt(lemnow);
					}
				}
				var allnomdttbl = [];
				var alllemdttbl = [];
				b.forEach(element => {
					var denomtbl = element.denom.toString();
					var emisitbl = element.emisi.toString();
					var kualitastbl = element.kualitas.toString();
					var lemtbl = element.pcs.toString();
					var nomtbl = element.amount;
					var tdtbl = $($(ddtl[cnttbl]).find("td"));
					var ix = denomtbl + kualitastbl + emisitbl;
					var nomall = sumallnom[ix];
					var lemaall = summalllmb[ix];
					if (nomall !== undefined) {
						var changenomtbl = nomtbl - nomall;
						$(tdtbl[4]).html(numberWithDot(changenomtbl));
					}
					if (lemaall = summalllmb[ix]) {
						var changelemtbl = lemtbl - lemaall;
						$(tdtbl[3]).html(numberWithDot(changelemtbl));
					}
					// for (let index = 0; index < sumallnom.length; index++) {
					// 	if (sumallnom[index] == allnomdttbl) {
					// 		var changelemtbl = lemtbl - lemnow;
					// 		var changenomtbl = nomtbl - nomnow;
					// 		console.log("lembar:" + changelemtbl);
					// 		console.log("nominal:" + changenomtbl);
					// 		$(tdtbl[3]).html(changelemtbl);
					// 		$(tdtbl[4]).html(numberWithDot(changenomtbl));
					// 	}

					// }

					// console.log(allnomdttbl);

					cnttbl++;
				});

			}
			sortEle();
		}
		function calculatenom(num) {
			// alert($('#emisi'+num).val());
			if ($('#emisi' + num).val() != "") {
				kualitas(num);
			}
			var lem = $("#lembar" + num).val();

			if (lem != "") {
				var den = $('#denom' + num).val().replaceAll(".", "");
				var nominal = lem * den;
				// if(nominal)
				// alert(lem);
				// if(fn == 0)
				// 	$('#nominal' + num).val(numberWithDot(nominal));
				// else
				$('#nominal_setuju' + num).val(numberWithDot(nominal));
				if (detailRow > orders.length) {

					if ($('#nominal' + num).val() == "") {
						// alert(0);
						$('#nominal' + num).val(0);
					}
				}
				if (isEdit < 1) {

					$('input').prop('readonly', true);
					$('select').attr('disabled', true);
					$('#addrow').remove();
					$('#delete' + num).remove();
				}
				var totset = 0;
				if (totset > totord) {
					alert("Sudah Lebih dari total order");
				}
				var nomsettotal = 0;
				var numres = 1;
				var nowtot = [];
				$('[id^=nominal_setuju]').each(function () {
					// alert("a");
					var nom = $(this).val().replaceAll(".", "");
					var denomnow = $('#denom' + numres).val();
					// alert(denomnow);
					var emisi = $('#emisi' + numres).val();
					var kualitas = $('#kualitas' + numres).val();
					nomsettotal += isNaN(parseInt(nom)) ? 0 : parseInt(nom);
					// console.log($(this));
					if (parseInt(nom) != 0)
						if (nowtot[denomnow + emisi + kualitas] === undefined)
							nowtot[denomnow + emisi + kualitas] = isNaN(parseInt(nom)) ? 0 : parseInt(nom);
						else {
							nowtot[denomnow + emisi + kualitas] += isNaN(parseInt(nom)) ? 0 : parseInt(nom);
						}

					numres++;

				});
				var dd = $("#denom" + num).val();
				var ks = $("#kualitas" + num).val();
				var emsti = $("#emisi" + num).val();
				var nomnow = $("#nominal" + num).val();
				// console.log("now=" + nowtot[dd + emsti + ks])
				// console.log('then=' + kualitasvault[dd + emsti + ks])
				if (kualitasvault[dd + emsti + ks] !== undefined && !isNaN(nowtot[dd + emsti + ks])) {
					if (nowtot[dd + emsti + ks] > kualitasvault[dd + emsti + ks]) {
						Swal.fire({
							title: "Stock Terbatas"
						});
						// if(nomnow != "")
						var lebih = parseInt(nowtot[dd + emsti + ks]) - parseInt(kualitasvault[dd + emsti + ks]);
						// console.log(lebih);
						$("#nominal_setuju" + num).val(numberWithDot(parseInt($("#nominal_setuju" + num).val().replaceAll(".", "")) - lebih));
						$("#total_setuju").val(numberWithDot(nomsettotal))
						var lem = parseInt($("#nominal_setuju" + num).val().replaceAll(".", "")) / parseInt($("#denom" + num).val().replaceAll(".", ""))
						$("#lembar" + num).val(lem);
						// alert("a");
					}
					nomsettotal = 0;
					$('[id^=nominal_setuju]').each(function () {
						var nom = $(this).val().replaceAll(".", "");
						nomsettotal += isNaN(parseInt(nom)) ? 0 : parseInt(nom);
					});
				}

				$("#total_setuju").val(numberWithDot(nomsettotal))
			}
		}
		function deleteItem(num) {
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
						if (response == "success")
							r.remove();
						// console.log(response);
					}
				});
			} else {
				r.remove();
			}
		}
	</script>

	</body>
