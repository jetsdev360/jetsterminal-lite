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
$dt2 = json_decode($bank);
$table_data2 = $dt2->data;
$dt3 = json_decode($pjpur);
$table_data3 = $dt3->data;
// var_dump($table_data2);
$dt4 = json_decode($mesin);
$table_data4 = $dt4->data;
?>

<div id="layoutDrawer_content">
	<?= $this->session->flashdata('message'); ?>
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Mapping ATM</h2>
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
							<th>TID</th>
							<th>BANK</th>
							<th>KODE CABANG</th>
							<th>NAMA CABANG</th>
							<th>DEPOT ID</th>
							
							<th>
								<center>ACTION<center>
							</th>
						</tr>
					</thead>
					<tbody>

						<?php
						foreach ($table_data as $d) {
							$ids = base64url_encode($d->id);
							echo "<tr>        
<td>$d->tid</td>
<td>$d->bank</td>            
<td>$d->kode_cabang</td>
<td>$d->nama_cabang</td>
<td>$d->depot_id</td>
<td>
	<center>
		<table>
		<tr>
		<td> 
		<form action='Mapping_Atm/view' method='POST' onsubmit='' style='display: inline;'>
		<input name='id' type='hidden' value='$ids'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>
		<td> 
		<form action='Mapping_Atm/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='id' type='hidden' value='$ids'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='Mapping_Atm/delete' method='POST' onsubmit='return confirmDelete(event, this)'>
		<input name='delete' type='hidden' value='true'>
		<input name='id' type='hidden' value='$ids'>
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
					<h4 class="modal-title">Tambah Mapping ATM</h4>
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
    <td style='width:40%' class='bg'><b>TID:</b></td>
    <td>
        <select  name="tid" id="tid" onchange="updateTid()"  style='width:100%'>
		<option>Pilih TID</option>
            <?php if (!empty($table_data4)): ?>
                <?php foreach ($table_data4 as $item): 
					
					?>
                    <option value="<?php echo $item->cashpoint_id; ?>" data-bank="<?php echo $item->bank; ?>" data-denom="<?php echo $item->denom; ?>"  data-max_nominal="<?php echo $item->max_nominal; ?>" data-merk="<?php echo $item->merk; ?>">
                        <?php echo $item->cashpoint_id; ?> - <?php echo $item->merk; ?> 
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="">No pickups available</option>
            <?php endif; ?>
        </select>
    </td>
</tr>

							<tr>
								<td style='width:40%' class='bg'> <b>Bank: </b> </td>
								<td> <input name='bank' id='bank' type='' style='width:100%' readonly></td>
							</tr>
							<tr hidden="true">
								<td style='width:40%' class='bg'> <b>Denom: </b> </td>
								<td> <input name='denom' id='denom' type='' style='width:100%' readonly></td>
							</tr>
							<tr hidden="true">
								<td style='width:40%' class='bg'> <b>Max Nominal: </b> </td>
								<td> <input name='max_nominal' id='max_nominal' type='' style='width:100%' readonly></td>
							</tr>
							<tr hidden="true">
								<td style='width:40%' class='bg'> <b>Merk: </b> </td>
								<td> <input name='merk' id='merk' type='' style='width:100%' readonly></td>
							</tr>
						
							

							<tr>
						<td style='width:40%' class='bg'><b>Kode Cabang:</b></td>
						<td>
						<select  name="kode_cabang" id="kode_cabang" onchange="updateKocab()" style='width:100%'>
						<option>Pilih Cabang</option>
						<?php if (!empty($table_data2)): ?>
						<?php foreach ($table_data2 as $item): 
						if ($item->tipe != 'cabang') {
							continue;
						}

						?>
						<option value="<?php echo $item->kode_cabang; ?>" data-nama_cabang="<?php echo $item->nama_cabang; ?>">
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
								<td style='width:40%' class='bg'> <b>Nama Cabang: </b> </td>
								<td> <input name='nama_cabang' id='nama_cabang' type='' style='width:100%' readonly></td>
							</tr>

							<tr>
						<td style='width:40%' class='bg'><b>Kode Depot:</b></td>
						<td>
						<select  name="depot_id" id="depot_id"  style='width:100%'>
						<option>Pilih Depot</option>
						<?php if (!empty($table_data3)): ?>
						<?php foreach ($table_data3 as $item): 

						?>
						<option value="<?php echo $item->depot_id; ?>" >
						<?php echo $item->depot_id; ?> - <?php echo $item->nama_pjpur; ?> 
						</option>
						<?php endforeach; ?>
						<?php else: ?>
						<option value="">No pickups available</option>
						<?php endif; ?>
						</select>
						
						</td>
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
<script src="<?=base_url('assets/');?>js/select2.js"></script>
<script type="text/javascript">
	function confirmDelete(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Apakah Anda Yakin Ingin Menghapus Ini?",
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
			title: "Apakah Anda Yakin Ingin Mengedit Ini?",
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
			title: "Apakah Anda Yakin Ingin Menambahkan Data Ini?",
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
<script>
function updateKocabPooling() {
    var select = document.getElementById('kocab_pooling');
    var ncInput = document.getElementById('nama_cabang_pooling');
    var selectedOption = select.options[select.selectedIndex];
    ncInput.value = selectedOption.getAttribute('data-nama_cabang_pooling');
}
function updateTid() {
    var select = document.getElementById('tid');
    var ncInput = document.getElementById('bank');
	var dnInput = document.getElementById('denom');
	var mnInput = document.getElementById('max_nominal');
	var mrInput = document.getElementById('merk');
    var selectedOption = select.options[select.selectedIndex];
    ncInput.value = selectedOption.getAttribute('data-bank');
	dnInput.value = selectedOption.getAttribute('data-denom');
	mnInput.value = selectedOption.getAttribute('data-max_nominal');
	mrInput.value = selectedOption.getAttribute('data-merk');
}
</script>

<script>
function updateKocab() {
    var select = document.getElementById('kode_cabang');
    var ncInput = document.getElementById('nama_cabang');
    var selectedOption = select.options[select.selectedIndex];
    ncInput.value = selectedOption.getAttribute('data-nama_cabang');
}
</script>
<script>

$("#kocab_pooling").select2({
		dropdownParent:$("#modal_modem")});
$("#kode_cabang").select2({
		dropdownParent:$("#modal_modem")});		
$("#depot_id").select2({
		dropdownParent:$("#modal_modem")});	
$("#tid").select2({
        dropdownParent:$("#modal_modem")});	
</script>


</body>
