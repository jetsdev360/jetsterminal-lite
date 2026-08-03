<?php defined("BASEPATH") or exit("No direct script access allowed"); ?>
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

$dtbank = json_decode($bank);
$table_databank = $dtbank->data;

?>

<div id="layoutDrawer_content">
	<?= $this->session->flashdata("message") ?>
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">CIF Corporate</h2>
						</div>
						<div class="d-flex gap-2">
							<button class='btn btn-block btn-success btn-sm' title='Add' data-toggle="modal"
								data-target="#modal_modem">Add
								<i class='fa fa-plus'></i>
							</button>
						</div>
					</div>
				</div>
				<div class="card-body p-4">
				</div>

				<table id="datatablesSimple">
					<thead>
						<tr>
							<th>CORPORATE ID</th>
							<th>CORPORATE NAME</th>
							<th>GROUP ID</th>
							<th>GROUP NAME</th>
							<th>CASHPOINT ID</th>
							<th>CASHPOINT NAME</th>
							<th>CONTACT NAME</th>
							<th>TELEPON</th>
							<th>ALAMAT 1</th>
							<th>ALAMAT 2</th>
							<th>ALAMAT 3</th>
							<th>EMAIL</th>
							<th>LAYANAN</th>
							<th>
								<center>ACTION<center>
							</th>
						</tr>
					</thead>
					<tbody>

						<?php foreach ($table_data as $d) {
							if ($d->cashp_id == null)
								continue;
							echo "<tr>        
<td>$d->corporate_id</td>
<td>$d->corporate_name</td>            
<td>$d->group_id</td>
<td>$d->name</td>
<td>$d->cashp_id</td>
<td>$d->cashpoint_name</td>
<td>$d->contact_name</td>
<td>$d->phone</td>
<td>$d->address1</td>
<td>$d->address2</td>
<td>$d->address3</td>
<td>$d->mail</td>
<td>$d->services</td>
<td>
<center>
		<table>
		<tr>
		<td> 
		<form action='Cifcorporate/view' method='GET' onsubmit='' style='display: inline;'>
		<input name='cashp_id' type='hidden' value='$d->cashp_id'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>
		<td> 
		<form action='Cifcorporate/edit' method='GET' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='cashp_id' type='hidden' value='$d->cashp_id'>
		<input name='corporate_id' type='hidden' value='$d->corporate_id'>
		<input name='group_id' type='hidden' value='$d->group_id'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
		<input name='delete' type='hidden' value='true'>
		<input name='cashp_id' type='hidden' value='$d->cashp_id'>
		<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
		</form>
		</td>
		</tr>
		</table>
	</center>
</td>
</tr>";
						} ?>
					</tbody>
				</table>
			</div>
	</main>
	<div class="modal" id="modal_modem">
		<div class="modal-dialog">
			<div class="modal-content">
				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah CIF Corporate</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>
				<form action='<?= base_url('Cifcorporate/add') ?>' id='submitForm'
					onsubmit="return confirmInsert(event, this)" method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>
							<tr>
								<td style='width:40%' class='bg'> <b> Status Corporate: </b> </td>
								<td>
									<select id='sts_corporate' name='sts_corporate' style='width:100%'>
										<option value=''>Pilih Status Corporate</option>
										<option value='KANTOR PUSAT'>KANTOR PUSAT</option>
										<option value='KANTOR CABANG'>KANTOR CABANG</option>
										<option value='SUB CORPORATE'>SUB CORPORATE</option>
									</select>
								</td>
							</tr>
							<tr id='group_ids'>
								<td style='width:40%' class='bg'> <b> Group Id: </b> </td>
								<td>
									<select id='group_id' name='group_id' style='width:100%'>
										<option>Pilih Group</option>
										<?php
										$ex = [];
										foreach ($table_data as $key => $value):
											# code...
											if (!in_array($value->group_id, $ex)) {

												$ex[] = $value->group_id;
											} else {
												continue;
											}
											?>
											<option value='<?= $value->group_id ?>'><?= $value->group_id . " - " . $value->name ?>
											</option>
										<?php endforeach; ?>
									</select>

								</td>
							</tr>
							<tr id='group_names'>
								<td style='width:40%' class='bg'> <b> Group Name: </b> </td>
								<td> <input name='group_name' id='group_name' type='' style='width:100%'></td>
							</tr>
							<tr id='corporate_ids'>
								<td style='width:40%' class='bg'> <b> Corporate Id: </b> </td>
								<td>
									<select id='corporate_id' name='corporate_id' style='width:100%' disabled="true">
										<option>Pilih Corporate</option>
									</select>

								</td>
							</tr>
							<tr id='corporate_names'>
								<td style='width:40%' class='bg'> <b> Corporate Name: </b> </td>
								<td> <input name='corporate_name' id='corporate_name' type='' style='width:100%;'></td>
							</tr>
							<tr id='cashp_ids'>
								<td style='width:40%' class='bg'> <b> Cashpoint Id: </b> </td>
								<td> <input name='cashp_id' id='cashp_id' type='' style='width:100%;'></td>

							</tr>
							<tr id='sub_corporate_names'>
								<td style='width:40%' class='bg'> <b> Cashpoint Name: </b> </td>
								<td> <input name='sub_corporate_name' type='' style='width:100%'></td>
							</tr>

							<tr id="alamats1">
								<td style='width:40%' class='bg'> <b> Alamat 1: </b> </td>
								<td> <textarea name='alamat1' style='width:100%'></textarea>
							</tr>
							<tr id="alamats2">
								<td style='width:40%' class='bg'> <b> Alamat 2 : </b> </td>
								<td> <textarea name='alamat2' style='width:100%'></textarea>

							</tr>
							<tr id="alamats3">
								<td style='width:40%' class='bg'> <b> Alamat 3 : </b> </td>
								<td> <textarea name='alamat3' style='width:100%'></textarea>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Contact Name: </b> </td>
								<td> <input name='contact_name' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Telepone: </b> </td>
								<td> <input name='telepon' type='number' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Layanan: </b> </td>
								<td>
									<label><input type="checkbox" name="layanan[]" value="CASH DELIVERY"> CASH
										DELIVERY</label>
									<label><input type="checkbox" name="layanan[]" value="CASH PICKUP"> CASH
										PICKUP</label>
								</td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Email: </b> </td>
								<td> <input name='email' type='email' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Bank : </b> </td>
								<td>
									<select name="kode_cabang" id="kode_cabang" style='width:100%'>
										<option value="">Pilih Bank</option>
										<?php if (!empty($table_databank)): ?>
											<?php foreach ($table_databank as $item): ?>
												<option value="<?php echo $item->kode_cabang; ?>">
													<?php echo $item->kode_cabang; ?> - <?php echo $item->nama_cabang; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr>

							<tr>
								<td></td>
								<td style='text-align:right'>
									<button class="btn btn-block btn-success btn-sm" type="submit">
										<i class="fa fa-save"></i> Save
									</button>
								</td>
							</tr>
						</table>
				</form>

				<script>
					// function addUser() {
					// 	document.getElementById('submitForm').submit();
					// }
				</script>

			</div>

			<div class="modal-footer">


			</div>
		</div>
	</div>
</div>
<div class="modal" id="modal_router1">
	<div class="modal-dialog">
		<div class="modal-content">
			<!-- Header Modal -->
			<div class="modal-header">
				<h4 class="modal-title">Tambah Sensor Router</h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body">
				<div class="form-group">
					<label for="exampleFormControlInput1">Tag Sensor</label>
					<select class="form-control" id="tag_add_router" name="tag_add_router" required>
						<option Value="">Pilih</option>
						<?php foreach ($Tag_router as $tr) { ?>
							<option value="<?= $tr->tag ?>"><?php echo $tr->tag; ?></option>
						<?php } ?>
					</select>
				</div>
				<div class="form-group">
					<label for="exampleFormControlInput1"> Nama Sensor</label>
					<input class='form-control' type='text' id="sensor_name_add_router" name="sensor_name_add_router"
						required>
				</div>
				<div class="form-group">
					<label for="exampleFormControlInput1"> OID</label>
					<input class='form-control' type='text' id="oid_add_router" name="oid_add_router" required>
				</div>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
				<button type="button" onclick="onrouter()" class="btn btn-primary">Simpan</button>
			</div>
		</div>
	</div>
</div>
<script src="<?= base_url('assets/'); ?>js/select2.js"></script>
<script>
	var data = JSON.parse('<?= json_encode($dt) ?>');
	$("#group_id, #corporate_id, #kode_cabang").select2({
		dropdownParent: $("#modal_modem"),
		tags: true
	});
	$("#group_id").change(function (e) {
		e.preventDefault();
		var group_id = $(this).val();
		var ciflist = data.data;
		var opt = "<option value=''>Pilih Corporate</option>";
		var ls = ciflist.filter(function (i, n) {
			// alert(i);
			return i.group_id == group_id;
		});
		console.log('ls :>> ', ls);
		if (ls.length > 0) {
			$("#group_name").val(ls[0].name);
			$("#group_name").attr("readonly", true);
			ls.forEach(corp => {
				if (opt.indexOf(corp.corporate_id + " - " + corp.corporate_name) == -1)
					opt += "<option value='" + corp.corporate_id + "'>" + corp.corporate_id + " - " + corp.corporate_name + "</option>";
			});
			$("#corporate_id").html(opt);
			$("#corporate_id").attr("disabled", false);
		} else {
			$("#group_name").val("");
			$("#group_name").attr("readonly", false);
			$("#corporate_id").html(opt);
			$("#corporate_id").attr("disabled", false);
			$("#corporate_name").val("");
			$("#corporate_name").attr('readonly', false);
		}

	});
	$("#corporate_id").change(function (e) {
		e.preventDefault();
		var corporate_id = $(this).val();
		var data = JSON.parse('<?= json_encode($dt) ?>');
		var ciflist = data.data;
		var ls = ciflist.filter(function (i, n) {
			// alert(i);
			return i.corporate_id == corporate_id;
		});
		console.log('ls :>> ', ls);
		if (ls.length > 0) {
			$("#corporate_name").val(ls[0].corporate_name);
			$("#corporate_name").attr('readonly', true);
		} else {
			$("#corporate_name").val("");
			$("#corporate_name").attr('readonly', false);


		}

	});
</script>
<script type="text/javascript">
	function confirmDelete(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Delete This?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
	}
	function confirmEdit(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Edit This?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
	}
	function confirmInsert(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Add This Data?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
	}
</script>
<script>
	$(document).ready(function () {
		$("#alamats1").hide();
		$("#alamats2").hide();
		$("#alamats3").hide();
		$("#sts_corporate").change(function () {
			if ($(this).val() === "KANTOR PUSAT") {
				$("#group_ids").show();
				$("#group_names").show();
				$("#corporate_ids").hide();
				$("#corporate_names").hide();
				$("#alamats1").hide();
				$("#alamats2").hide();
				$("#alamats3").hide();
				$("#cashp_ids").hide();
				$("#sub_corporate_names").hide();
			} else if ($(this).val() === "KANTOR CABANG") {
				// Show or hide fields for KANTOR CABANG as needed
				$("#group_ids").show();
				$("#group_names").show();
				$("#corporate_ids").show();
				$("#corporate_names").show();
				$("#alamats1").hide();
				$("#alamats2").hide();
				$("#alamats3").hide();
				$("#cashp_ids").hide();
				$("#sub_corporate_names").hide();
			} else if ($(this).val() === "SUB CORPORATE") {
				// Show or hide fields for SUB CORPORATE as needed
				$("#group_ids").show();
				$("#group_names").show();
				$("#corporate_ids").show();
				$("#corporate_names").show();
				$("#cashp_ids").show();
				$("#alamats1").show();
				$("#alamats2").show();
				$("#alamats3").show();
				$("#sub_corporate_names").show();
			} else {
				$("#group_ids").show();
				$("#group_names").show();
				$("#corporate_ids").show();
				$("#corporate_names").show();
				$("#cashp_ids").show();
				$("#alamats1").hide();
				$("#alamats2").hide();
				$("#alamats3").hide();
				$("#sub_corporate_names").show();
			}
		});
	});
</script>

</body>
