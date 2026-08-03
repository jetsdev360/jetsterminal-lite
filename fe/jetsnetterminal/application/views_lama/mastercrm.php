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
	<?= $this->session->flashdata('message'); ?>
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master CRM</h2>
						</div>
						<div class="d-flex gap-2">
							<!-- <input type='button' value='Add' data-toggle="modal" data-target="#modal_modem" > -->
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
							<th>CASHPOINT ID</th>
							<th>BANK</th>
							<th>MERK</th>
							<th>JENIS</th>
							<th>DENOM</th>
							<th>LEMBAR</th>
							<th>MAX NOMINAL</th>
							<th>ALAMAT 1</th>
							<th>ALAMAT 2</th>
							<th>KODE POS</th>
							<th>DEPOT ID</th>
							<th>
								<center>ACTION<center>
							</th>
						</tr>
					</thead>
					<tbody>

						<?php
						foreach ($table_data as $d) {
							echo "<tr>        
<td>$d->cashpoint_id</td>
<td>$d->bank</td>            
<td>$d->merk</td>
<td>$d->jenis</td>
<td>
	<table>
	<tr><td>".number_format($d->denom1,2,',','.')."</td></tr>
	<tr><td>".number_format($d->denom2,2,',','.')."</td></tr>
	<tr><td>".number_format($d->denom3,2,',','.')."</td></tr>
	<tr><td>".number_format($d->denom4,2,',','.')."</td></tr>
	</table>
</td>
<td>
	<table>
	<tr><td>$d->lembar1</td></tr>
	<tr><td>$d->lembar2</td></tr>
	<tr><td>$d->lembar3</td></tr>
	<tr><td>$d->lembar4</td></tr>
	</table>
</td>
<td>
	<table>
	<tr><td>".number_format($d->nominal1,2,',','.')."</td></tr>
	<tr><td>".number_format($d->nominal2,2,',','.')."</td></tr>
	<tr><td>".number_format($d->nominal3,2,',','.')."</td></tr>
	<tr><td>".number_format($d->nominal4,2,',','.')."</td></tr>
	</table>
</td>
<td>$d->alamat1</td>
<td>$d->alamat2</td>
<td>$d->kode_pos</td>
<td>$d->depot_id</td>
<td>
	<center>
		<table>
		<tr>
		<td> 
		<form action='Mastercrm/view' method='GET' onsubmit='' style='display: inline;'>
		<input name='cashpoint_id' type='hidden' value='$d->cashpoint_id'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>
		<td> 
		<form action='Mastercrm/edit' method='GET' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='cashpoint_id' type='hidden' value='$d->cashpoint_id'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
		<input name='delete' type='hidden' value='true'>
		<input name='cashpoint_id' type='hidden' value='$d->cashpoint_id'>
		<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
		</form>
		</td>
		</tr>
		</table>
	</center>
</td>
</tr>";
						}
						?>

					</tbody>
				</table>
			</div>
	</main>
	<div class="modal" id="modal_modem">
		<div class="modal-dialog">
			<div class="modal-content">

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah CRM</h4>
					<!-- <button type="button" class="close" data-dismiss="modal">&times;</button> -->
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm' onsubmit="return confirmInsert(event, this)" method='POST'>
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<tr>
								<td style='width:40%' class='bg'> <b> Cashpoint Id: </b> </td>
								<td> <input name='cashpoint_id' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Nama Bank: </b> </td>
								<td> <input name='bank' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Merk: </b> </td>
								<td> <input name='merk' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Jenis: </b> </td>
								<td> <input name='jenis' type='' value='CRM' style='width:100%' readonly> </td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Denom: </b> </td>
								<td>
									<table>
										<tr>
											<td>
												<select name='denom1' onchange="calculateMaxNominal1()">
													<option value='100000'>100000</option>
													<option value='50000'>50000</option>
												</select>
											</td>
											<td>
												<select name='denom2' onchange="calculateMaxNominal2()">
													<option value='100000'>100000</option>
													<option value='50000'>50000</option>
												</select>
											</td>
											<td>
												<select name='denom3' onchange="calculateMaxNominal3()">
													<option value='100000'>100000</option>
													<option value='50000'>50000</option>
												</select>
											</td>
											<td>
												<select name='denom4' onchange="calculateMaxNominal4()">
													<option value='100000'>100000</option>
													<option value='50000'>50000</option>
												</select>
											</td>
										</tr>
									</table>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Lembar: </b> </td>
								<td>
									<table>
										<tr>
											<td><input name='lembar1' type='number' style='width:100%'
													oninput="calculateMaxNominal1()"></td>
											<td><input name='lembar2' type='number' style='width:100%'
													oninput="calculateMaxNominal2()"></td>
											<td><input name='lembar3' type='number' style='width:100%'
													oninput="calculateMaxNominal3()"></td>
											<td><input name='lembar4' type='number' style='width:100%'
													oninput="calculateMaxNominal4()"></td>
										</tr>
									</table>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Max Nominal: </b> </td>
								<td>

									<table>
										<tr>
											<td><input name='nominal1' type='' style='width:100%'></td>
											<td><input name='nominal2' type='' style='width:100%'></td>
											<td><input name='nominal3' type='' style='width:100%'></td>
											<td><input name='nominal4' type='' style='width:100%'></td>
										</tr>
									</table>
								</td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Lokasi Terminal: </b> </td>
								<td> <input name='alamat1' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat Terminal: </b> </td>
								<td> <input name='alamat2' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Alamat Terminal: </b> </td>
								<td> <input name='alamat3' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot_id' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Kode Pos: </b> </td>
								<td> <input name='kode_pos' type='' style='width:100%'></td>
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
	function showModal() {
		$('#modal_modem').modal('show');
		return false; // Prevent the form from submitting
	}
</script>
<script type="text/javascript">
	//1	
	function calculateMaxNominal1() {
		var denom1 = document.querySelector('select[name="denom1"]').value;
		var lembar1 = document.querySelector('input[name="lembar1"]').value;
		var nominal1 = denom1 * lembar1;
		document.querySelector('input[name="nominal1"]').value = nominal1;
	}
	//2
	function calculateMaxNominal2() {
		var denom2 = document.querySelector('select[name="denom2"]').value;
		var lembar2 = document.querySelector('input[name="lembar2"]').value;
		var nominal2 = denom2 * lembar2;
		document.querySelector('input[name="nominal2"]').value = nominal2;
	}
	//3
	function calculateMaxNominal3() {
		var denom3 = document.querySelector('select[name="denom3"]').value;
		var lembar3 = document.querySelector('input[name="lembar3"]').value;
		var nominal3 = denom3 * lembar3;
		document.querySelector('input[name="nominal3"]').value = nominal3;
	}
	//4
	function calculateMaxNominal4() {
		var denom4 = document.querySelector('select[name="denom4"]').value;
		var lembar4 = document.querySelector('input[name="lembar4"]').value;
		var nominal4 = denom4 * lembar4;
		document.querySelector('input[name="nominal4"]').value = nominal4;
	}
</script>



</body>
