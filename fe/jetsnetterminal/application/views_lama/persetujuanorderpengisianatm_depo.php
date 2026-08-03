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
		table.search td div {
		width: 100%;
		text-align: right;
	}

	td {
		font-family: tahoma;
		font-size: 12px;
	}
	td div {
		font-family: tahoma;
		font-size: 12px;
		text-align: right;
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

$dt2 = json_decode($mesin);
$table_data2 = $dt2->data;

$dtpjpur = json_decode($pjpur);
$table_datapjpur = $dtpjpur->data;

?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Persetujuan Pengisian ATM</h2>

						</div>
						<div class="d-flex gap-2">
<?php
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
$_SESSION['due_date'] = $_POST['due_date'] ?? '';
$_SESSION['pjpur'] = $_POST['pjpur'] ?? '';
}
// Ambil nilai dari session untuk form
$due_date = $_SESSION['due_date'] ?? '';
$pjpur = $_SESSION['pjpur'] ?? '';

?>	
<?php
$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
$kd_depo = $this->session->userdata('kd_depo');
?>


<form action="" method="POST" target="" enctype="multipart/form-data">
<input name='Search'  type='hidden' value='true'></input>
<table style='width:100%'>
<tr >
<td>
	<table>
		<tr>
			<td style='width:80px;background: #e5e7e9; text-align: center;' class='bg'> <b>  Due Date</b> </td>
			<td> <input name='due_date' id='due_date'  type='date' style='width:100%;' value="<?php echo htmlspecialchars($due_date); ?>"></td>
		</tr>
	</table>
</td>
<td>&nbsp;&nbsp;&nbsp;</td>
<td>
	<table>
		<tr>
			<td style='width:80px;background: #e5e7e9; text-align: center;' class='bg'> <b>PJPUR</b> </td>
<td style='width:200px'> <select name="pjpur" id="pjpur" style='width:100%' onchange="">
<option value="">Pilih PJPUR</option>
<?php if (!empty($table_datapjpur)): ?>
<?php foreach ($table_datapjpur as $item): ?>
<option value="<?php echo $item->depot_id; ?>"
<?php echo ($pjpur === $item->depot_id) ? 'selected' : ''; ?>
data-nama_pjpur="<?php echo $item->nama_pjpur; ?>"
data-depot_id="<?php echo $item->depot_id; ?>"
data-email_pjpur="<?php echo $item->email; ?>">
<?php echo $item->depot_id; ?> - <?php echo $item->nama_pjpur; ?>
</option>
<?php endforeach; ?>
<?php else: ?>
<option value="">No pickups available</option>
<?php endif; ?>
</select></td>
		</tr>
	</table>
</td>

<td><input class='btn btn-block btn-info btn-sm' name='submit' type='submit' style='width: 110%' value="Search"></input></td>
<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
</tr>
</table>
</form>
<!-- <button id="submitButtonApprove" class='btn btn-block btn-success btn-sm' onclick='return confirmApproveAll(event, this)' title='Approve Selected'>Approve Selected<i class='fa fa-check'></i></button>
<button id="submitButtonReject" class='btn btn-block btn-danger btn-sm' onclick='return confirmRejectAll(event, this)' title='Reject Selected'>Reject Selected<i class='fa fa-times'></i></button> -->
<?php if (strtolower($posisi) == "depo" && strtolower($status_ps) == "supervisor" ): ?>
<button id="submitButtonApproveSPR" class='btn btn-block btn-success btn-sm'  title='Approve Selected'>Approve Selected<i class='fa fa-check'></i></button>
<button id="submitButtonRejectSPR" class='btn btn-block btn-danger btn-sm'  title='Reject Selected'>Reject Selected<i class='fa fa-times'></i></button>
<?php else: ?>
<button id="submitButtonApprove" class='btn btn-block btn-success btn-sm'  title='Approve Selected'>Approve Selected<i class='fa fa-check'></i></button>
<button id="submitButtonReject" class='btn btn-block btn-danger btn-sm'  title='Reject Selected'>Reject Selected<i class='fa fa-times'></i></button>
<?php endif; ?>
<!-- <div class="col-sm-3 my-1">
<label class="sr-only" for="inlineFormInputGroupUsername"></label>
<div class="input-group">
<div class="input-group-prepend">
<div class="input-group-text">Due Date</div>
</div>
<input   class="form-control" name='due_date' id='due_date'  type='date' style='' value="<?php echo htmlspecialchars($due_date); ?>">
</div>
</div>

<div class="col-sm-3 my-1">
<label class="sr-only" for="inlineFormInputGroupUsername"></label>
<div class="input-group">
<div class="input-group-prepend">
<div class="input-group-text">PJPUR</div>
</div>
<select name="pjpur" id="pjpur" style='width:100%' onchange="">
<option value="">Pilih PJPUR</option>
<?php if (!empty($table_datapjpur)): ?>
<?php foreach ($table_datapjpur as $item): ?>
<option value="<?php echo $item->depot_id; ?>"
<?php echo ($pjpur === $item->depot_id) ? 'selected' : ''; ?>
data-nama_pjpur="<?php echo $item->nama_pjpur; ?>"
data-depot_id="<?php echo $item->depot_id; ?>"
data-email_pjpur="<?php echo $item->email; ?>">
<?php echo $item->depot_id; ?> - <?php echo $item->nama_pjpur; ?>
</option>
<?php endforeach; ?>
<?php else: ?>
<option value="">No pickups available</option>
<?php endif; ?>
</select>
</div>
</div> -->
<?php
if (isset($_POST['selected_machines'])) {
    $selectedMachines = $_POST['selected_machines']; 

    // Process the selected machine IDs (e.g., update database, perform actions)
    foreach ($selectedMachines as $mesinId) {
        // ... your logic here ...
    }
}
$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
$kd_depo = $this->session->userdata('kd_depo');
?>



						</div>
					</div>
				</div>
				
				<div class="card-body p-2">
			
        <table>
			 <tr>
                <td style='width:100x;background: #e5e7e9;' class='bg'> <b>SELECT ALL</b> </td>
                <td style='width:10px' > <b> :  </b> </td>
                <td style='width:60%'> <input type="checkbox" id="selectAll" value=""></input> </td>
                
            </tr>
        <table>
			<br>
</div>






				<table id="datatablesSimple">
				
<thead>
						<tr>
					<th><input type="checkbox" id="selectAll"></th> 
					<th>TID</th>
					<th>REF ORDER</th>
					<th>DUE DATE</th>
					<th>DENOMINASI</th>
					<th>REKOMENDASI</th> 
					<th>NOMINAL ORDER</th>  
					<th>NOMINAL DISETUJUI</th>  
					
					
					<th>STATUS</th>
					<th>KATEGORI</th> 
					<th>ACTION </th>

					</tr>
					</thead>



					<tbody>

						<?php
$posisi = $this->session->userdata('posisi');
$bank = $this->session->userdata('nama');
$depot = $this->session->userdata('depot_atm');
$status_ps = $this->session->userdata('status_ps');
$kd_depo = $this->session->userdata('kd_depo');
$total_nominal_order = 0;
$total_nominal_setuju = 0;
 if($table_data!== null){
						foreach ($table_data as $d) {

							
if ($d->status_order == "Ordered") {
// Menambahkan nilai nominal_order ke total_nominal_order
$total_nominal_order += $d->nominal_order;
$total_nominal_setuju += $d->nominal_setuju;
echo "<tr> ";   
echo "<td><input type='checkbox' class='selectItem' name='selected[]' value='$d->ref_order'></td>";
echo "
<td>$d->mesin_id</td>
<td>$d->ref_order</td>
<td>$d->Due_date</td>
<td><div>".number_format($d->denom,0,',','.')."</div></td>     
<td style='text-align: right;'><div>".number_format($d->rekomendasi,0,',','.')."</div></td>
<td style='text-align: right;'><div>".number_format($d->nominal_order,0,',','.')."</div></td>
<td style='text-align: right;'><div>".number_format($d->nominal_setuju,0,',','.')."</div></td>

<td>$d->status_order</td>";
if ($d->order_date == $d->Due_date) {
	echo "<td>Adhoc</td>";
} else {
	echo "<td>Planned</td>";
}
echo "

<td>
	<center>
		<table>
		<tr>
		<td> 
		<form action='PersetujuanOrderpengisianatm/view' method='GET' onsubmit='' style='display: inline;'>
		<input name='mesin_id' type='hidden' value='$d->mesin_id'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>
		<td> 
		<form action='PersetujuanOrderpengisianatm/edit' method='GET' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='mesin_id' type='hidden' value='$d->mesin_id'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
		<input name='delete' type='hidden' value='true'>
		<input name='mesin_id' type='hidden' value='$d->mesin_id'>
		<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
		</form>
		</td>
		</tr>
		</table>
	</center>
</td>
</tr>";
						}}

echo "<tr> 
<td></td>        
<td><b>TOTAL</b></td>
<td></td>     
<td ></td> 
<td></td>
<td ></td>";
if(isset($d) && is_object($d) && property_exists($d, 'total')){
     echo "<td><div><b>".number_format($total_nominal_order,0,',','.')."</b></div></td>";
} else {
  echo "  <td><b>Data tidak tersedia.</b></td>";
}
if(isset($d) && is_object($d) && property_exists($d, 'total_setuju')){
     echo "<td><div><b>".number_format($total_nominal_setuju,0,',','.')."</b></div></td>";
} else {
  echo "  <td><b>Data tidak tersedia.</b></td>";
}
echo "

<td></td>
<td ></td> 


<td>
	<center>
		<table>
		<tr>
		<td> 
		<form action='PersetujuanOrderpengisianatm/approveall' method='POST' onsubmit='return confirmApproveAll(event, this)' style='display: inline;' enctype='multipart/form-data'>
		<input name='due_date' type='hidden' value='$due_date'>
		<input name='pjpur' type='hidden' value='$pjpur'>
		<input name='Approveall'  type='hidden' value='true'></input>
       </form>
		</td>
		<td> 
		<form action='PersetujuanOrderpengisianatm/rejectall' method='GET' onsubmit='return confirmRejectAll(event, this)' style='display: inline;'>
		<input name='due_date' type='hidden' value='$due_date'>
		<input name='pjpur' type='hidden' value='$pjpur'>
		<input name='Rejectall'  type='hidden' value='true'></input>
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
					<h4 class="modal-title">Tambah Order Pengisian ATM</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>

				</div>

				<form action='' id='submitForm' method='POST'>
					<div class="modal-body">
						<table class='search' style='width:100%'>

							<!-- <tr>
								<td style='width:40%' class='bg'> <b> Mesin Id: </b> </td>
								<td>
									<select name="mesin_id" id="mesin_id">
										<?php if (!empty($table_data2)): ?>
											<?php foreach ($table_data2 as $item): ?>
												<option value="<?php echo $item->cashpoint_id; ?>">
													<?php echo $item->cashpoint_id; ?> 		<?php echo $item->merk; ?> 
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
								</td>
							</tr> -->

							<tr>
    <td style='width:40%' class='bg'><b>Mesin Id:</b></td>
    <td>
        <select  name="mesin_id" id="mesin_id" onchange="updateDenom()" style='width:100%'>
		<option>Pilih Mesin</option>
            <?php if (!empty($table_data2)): ?>
                <?php foreach ($table_data2 as $item): 
					
// if ($posisi == "BANK") {
// 	if ($item->bank != $bank) {
// 		continue;
// 	}
// } elseif ($posisi == "PJPUR" || $posisi == "DEPO"  ) {
// 	if ($item->depot_id != $depot) {
// 		continue;
// 	}
// }
					
					
					?>
                    <option value="<?php echo $item->cashpoint_id; ?>" data-denom="<?php echo $item->denom; ?>" data-depot="<?php echo $item->depot_id; ?>">
                        <?php echo $item->cashpoint_id; ?> - <?php echo $item->merk; ?> 
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="">No pickups available</option>
            <?php endif; ?>
        </select>
		  <!-- <select class="js-example-basic-single" style="width: 100%;" name='mesin_id' id="mesin_id">
                                    <option value='0'>Pilih Mesin</option>
                                    <?php
                                         if (!empty($table_data2)) {
                                         foreach ($table_data2 as $r) {
                                    echo "<option value=".$r->cashpoint_id.">".$r->merk."</option>";
                                        }
                                     }
                                    ?>
                                  </select>  -->
    </td>
</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Referensi: </b> </td>
								<td> <input name='ref_order' type='' style='width:100%' value="<?="JN-OPA-".rand(100, 10000)?>" readonly></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Order Date: </b> </td>
								<td> <input name='order_date' id='order_date'  type='date' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Due Date: </b> </td>
								<td> <input name='due_date'  id='due_date' type='date' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Cabang: </b> </td>
								<td> <input name='nama_bank' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Jenis Terminal: </b> </td>
								<td>
									<select name='jenis'>
										<option value='ATM'>ATM</option>
										<option value='CRM'>CRM</option>
									</select>
								</td>
							</tr>


							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Alamat: </b> </td>
								<td> <input name='alamat1' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td> </td>
								<td> <input name='alamat2' type='' style='width:100%'></td>
							</tr>
							<tr hidden='true'>
								<td style='width:40%'> </td>
								<td> <input name='alamat3' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Kode Pos: </b> </td>
								<td> <input name='kode_pos' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:40%' class='bg'> <b> Mata Uang: </b> </td>
								<td> <input name='mata_uang' type='' style='width:100%' value='IDR'></td>
							</tr>

							<tr>
								<td style='width:40%' class='bg'> <b> Denominasi: </b> </td>
								<td><input name='denom' id='denom' type='text' style='width:100%' readonly></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Lembar: </b> </td>
								<td><input name='lembar' id='lembar' type='text' style='width:100%' ></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot_id' id='depot_id' type='' style='width:100%' ></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Nama PJPUR: </b> </td>
								<td> <input name='nama_pjpur' type='' style='width:100%'></td>
							</tr>

							

							<tr>
								<td style='width:40%' class='bg'> <b> Nominal Order: </b> </td>
								<td> <input name='nominal_order' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Rekomendasi: </b> </td>
								<td> <input name='rekomendasi' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'> <b> Keterangan: </b> </td>
								<td> <input name='keterangan' type='' style='width:100%'></td>
							</tr>

						 <tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Nominal Setuju: </b> </td>
								<td> <input name='nominal_setuju' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Kode RCC: </b> </td>
								<td> <input name='kode_rcc' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Kode Depo: </b> </td>
								<td> <input name='kode_depo' type='' style='width:100%'></td>
							</tr>





							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Alasan Tidak Sesuai Rekomendasi : </b> </td>
								<td>
									<select name='alasan'>
										<option value='KEBUTUHAN TINGGI'>KEBUTUHAN TINGGI</option>
										<option value='KEBUTUHAN RENDAH'>KEBUTUHAN RENDAH</option>
										<option value='KEBUTUHAN KHUSUS'>KEBUTUHAN KHUSUS</option>
									</select>
								</td>
							</tr> 

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Status: </b> </td>
								<td> <input name='status' type='' style='width:100%' value='1'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Status Order: </b> </td>
								<td> <input name='status_order' type='' style='width:100%' value='Ordered'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> User: </b> </td>
								<td> <input name='userid' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> Bank Approved: </b> </td>
								<td> <input name='bank_approved' type='' style='width:100%'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:40%' class='bg'> <b> PJPUR Approved: </b> </td>
								<td> <input name='pjpur_approved' type='' style='width:100%'></td>
							</tr>


							<tr>
								<td>

								</td>
								<td style='text-align:right'>
									<button class="btn btn-block btn-success btn-sm" type="button" onclick="addUser()">
										<i class="fa fa-save"></i> Save
									</button>
								</td>
							</tr>
						</table>

				</form>

				<script>

					function addUser() {
						document.getElementById('submitForm').submit();
					}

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
							<option value="<?= $tr->tag ?>"><?php echo ($tr->tag); ?></option>
						<?php } ?>
					</select>
				</div>

				<div class="form-group">
					<label for="exampleFormControlInput1"> Nama Sensor</label>
					<input class='form-control' type='text' id="sensor_name_add_router" name="sensor_name_add_router" required>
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



<script>/*
function showModal() {
var tagSensor = document.getElementById('tag_add_modem').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value=''; 
var nilaiOID = document.getElementById('oid_add_modem').value=''; 
$('#modal_modem').modal('show');
}
function showModal1() {
var tagSensor = document.getElementById('tag_add_router').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value=''; 
var nilaiOID = document.getElementById('oid_add_router').value=''; 
$('#modal_router1').modal('show');
}*/
</script>


<script>
	function onmodem() {
		$('#modal_modem').modal('hide');
		var tagSensor = document.getElementById('tag_add_modem').value;
		var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value;
		var nilaiOID = document.getElementById('oid_add_modem').value;
		var tbody = $('#b');
		event.preventDefault();
		$('<tr class="added-container1">' +
			'<td>' +
			'<input type="text" class="form-control" name="tag_sensorm[]" value="' + tagSensor + '" hidden>' +
			'' + tagSensor + '</td>' +
			'<td>' +
			'<input type="text" class="form-control" name="nsensorm[]" value="' + nilaiNamaSensor + '" hidden>' +
			'' + nilaiNamaSensor + '</td>' +
			'<td>' +
			'<input type="text" class="form-control" name="oidm[]" value="' + nilaiOID + '" hidden>' +
			'' + nilaiOID + '</td>' +
			'<td>' +
			'<button class="btn btn-danger remove-button">x</button>' +
			'</td>' +
			'</tr>').appendTo(tbody);

		var tagSensor = document.getElementById('tag_add_modem').value = '';
		var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value = '';
		var nilaiOID = document.getElementById('oid_add_modem').value = '';
	}

	$('body').on('click', '.remove-button', function () {
		$(this).closest('.added-container1').remove();
	});


	function onrouter() {
		$('#modal_router1').modal('hide');
		var tagSensor = document.getElementById('tag_add_router').value;
		var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value;
		var nilaiOID = document.getElementById('oid_add_router').value;
		var tbody = $('#c');
		event.preventDefault();
		$('<tr class="added-container">' +
			'<td>' +
			'<input type="text" class="form-control" name="tag_sensorr[]" value="' + tagSensor + '" hidden>' +
			'' + tagSensor + '</td>' +
			'<td>' +
			'<input type="text" class="form-control" name="nsensorr[]" value="' + nilaiNamaSensor + '" hidden>' +
			'' + nilaiNamaSensor + '</td>' +
			'<td>' +
			'<input type="text" class="form-control" name="oidr[]" value="' + nilaiOID + '" hidden>' +
			'' + nilaiOID + '</td>' +
			'<td>' +
			'<button class="btn btn-danger remove-button1">x</button>' +
			'</td>' +
			'</tr>').appendTo(tbody);

		var tagSensor = document.getElementById('tag_add_router').value = '';
		var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value = '';
		var nilaiOID = document.getElementById('oid_add_router').value = '';
	}

	$('body').on('click', '.remove-button1', function () {
		$(this).closest('.added-container').remove();
	});
/*
	function onrouter1() {
		var tambahkotak1 = $('#c');
		event.preventDefault();

		$('<div id="e" class="added-container">' +
				'<div class="form-group col-md-3">' +
				'<label for="exampleFormControlInput1">Tag Sensor</label>' +
				'<select  class="form-control" id="tag_sensorr[]" name="tag_sensorr[]"  required>'+
			'<option Value = "">Pilih</option>'+
			'<?php foreach ($Tag_router as $tr) { ?>'+
		'<option value="<?= $tr->tag ?>"><?php echo ($tr->tag); ?></option>' +
			'<?php } ?>' +
		'</select>' +
		'</div>' +
		'<div class="form-group col-md-3">' +
		'<label for="exampleFormControlInput1">Nama Sensor</label>' +
		'<input type="text" class="form-control" id="nsensorr[]" name="nsensorr[]">' +
		'</div>' +
		'<div class="form-group col-md-3">' +
		'<label for="exampleFormControlInput1">OID</label>' +
		'<input type="text" class="form-control" id="oidr[]" name="oidr[]">' +
		'</div>' +
		'<div class="form-group col-md-3">' +
		'<button class="btn btn-danger remove-button1" style="height:35px; width:35px; float:right;">x</button>' +
		'</div>' +
		'</div>').appendTo(tambahkotak1);
}

	$('body').on('click', '.remove-button1', function () {
		$(this).closest('.added-container').remove();
	});*/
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
	function confirmApproveAll(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Approve Selected?",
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
		function confirmRejectAll(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Reject Selected?",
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
	$('#editButton').on('click', function (e) {
		// e.preventDefault();
		// Swal.fire({
		// 	title: "Are You Sure Want to Edit This?",
		// 	// showDenyButton: true,
		// 	showCancelButton: true,
		// 	confirmButtonText: "Yes",
		// 	cancelButtonText: "No"
		// }).then((result) => {
		// 	if (result.isConfirmed) {
		// 		const mesinId = this.getAttribute('data-mesin-id');
		// 		window.location.href = `Orderpengisianatm/edit?mesin_id=${mesinId}`;
		// 	} else {
		// 		return false;
		// 	}
		// });
	});
</script>
<script src="<?= base_url('assets/'); ?>js/select2.js"></script>
<script>
	// function updatePJPUR() {
	// 	var select = document.getElementById('pjpur');
	// 	var namapjpurInput = document.getElementById('nama_pjpur');
	// 	var depotid = document.getElementById('depot_id');
	// 	var emailpjpurInput = document.getElementById('email_pjpur');
	// 	var selectedOption = select.options[select.selectedIndex];
	// 	namapjpurInput.value = selectedOption.getAttribute('data-nama_pjpur');
	// 	emailpjpurInput.value = selectedOption.getAttribute('data-email_pjpur');
	// 	depotid.value = selectedOption.getAttribute('data-depot_id');
	// }
	$("#pjpur").select2();
	</script>
<script>
function updateDenom() {
    var select = document.getElementById('mesin_id');
    var denomInput = document.getElementById('denom');
	var depotInput = document.getElementById('depot_id');
    var selectedOption = select.options[select.selectedIndex];
    denomInput.value = selectedOption.getAttribute('data-denom');
	depotInput.value = selectedOption.getAttribute('data-depot');
}
</script>
<script>
        // JavaScript to set current date as the default value
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('order_date').value = today;
        });
    </script>

		<!-- <script>
        // JavaScript to set current date as the default value
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('due_date').value = today;
        });
    </script>  -->

	<!-- <script>
    document.addEventListener('DOMContentLoaded', function() {
        const dueDateInput = document.getElementById('due_date');
        const today = new Date().toISOString().split('T')[0]; // Mengambil tanggal hari ini dalam format YYYY-MM-DD
        dueDateInput.setAttribute('min', today); // Menetapkan atribut min dengan tanggal hari ini

        dueDateInput.addEventListener('input', function() {
            if (dueDateInput.value < today) {
                alert('Tanggal tidak boleh kurang dari tanggal hari ini.');
                dueDateInput.value = today; // Mengatur ulang tanggal ke hari ini jika tanggal tidak valid
            }
        });
    });
</script> -->
<script type="text/javascript">
	//1	
	function calculateMaxNominal() {
		var denom = document.querySelector('select[name="denom"]').value;
		var lembar = document.querySelector('input[name="lembar"]').value;
		var nominal = denom * lembar;
		document.querySelector('input[name="nominal"]').value = nominal;
	}
</script>
<script src="<?=base_url('assets/');?>js/select2.js"></script>
<script>
    
	// In your Javascript (external .js resource or <script> tag)


$("#mesin_id").select2({
		dropdownParent:$("#modal_modem")});
</script>
<script>
	function showModal() {
		$('#modal_modem').modal('show');
		return false; // Prevent the form from submitting
	}
</script>
<!-- <script>
    // JavaScript to handle checkbox selection
    const selectAllCheckbox = document.getElementById('selectAll');
    const selectItemCheckboxes = document.querySelectorAll('.selectItem');

    selectAllCheckbox.addEventListener('change', () => {
        selectItemCheckboxes.forEach(checkbox => {
            checkbox.checked = selectAllCheckbox.checked;
        });
    });

    selectItemCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', () => {
            selectAllCheckbox.checked = Array.from(selectItemCheckboxes).every(cb => cb.checked);
        });
    });
</script> -->
<script>
// Select All
$('#selectAll').click(function() {
  var checkboxes = $('.selectItem');
  if (this.checked) {
    checkboxes.prop('checked', true);
  } else {
    checkboxes.prop('checked', false);
  }
});

// Unselect All
function unselectAll() {
  var checkboxes = $('.selectItem');
  checkboxes.prop('checked', false);
}

</script>

<!-- <button id="submitButton">Submit</button> -->

<script>
	// Using jQuery
var checkedCheckboxes = $('.selectItem:checked'); 
var selectedMachineIds = [];
checkedCheckboxes.each(function() {
    selectedMachineIds.push($(this).val()); 
});

$(document).ready(function() {
    $('#submitButtonApprove').click(function() {
        var selectedMachineIds = [];
        $('.selectItem:checked').each(function() {
            selectedMachineIds.push($(this).val());
        });

       Swal.fire({
		title: 'Konfirmasi',
		text: 'Apakah Anda yakin ingin menyetujui Order yang dipilih: ' + selectedMachineIds + '?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Ya, setuju!',
		cancelButtonText: 'Batal'
		}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
			type: 'POST',
			url: 'PersetujuanOrderpengisianatm/approveall',
			data: {
				selected_machines: selectedMachineIds
			},
			success: function(response) {
				location.reload(); // Refresh halaman
			}
			});
		}
		});
  });
});
$(document).ready(function() {
    $('#submitButtonApproveSPR').click(function() {
        var selectedMachineIds = [];
        $('.selectItem:checked').each(function() {
            selectedMachineIds.push($(this).val());
        });

       Swal.fire({
		title: 'Konfirmasi',
		text: 'Apakah Anda yakin ingin Menyetujui Order yang dipilih?',
		icon: 'warning',
		showCancelButton: true,
		confirmButtonColor: '#3085d6',
		cancelButtonColor: '#d33',
		confirmButtonText: 'Ya, setuju!',
		cancelButtonText: 'Batal'
		}).then((result) => {
		if (result.isConfirmed) {
			$.ajax({
			type: 'POST',
			url: 'PersetujuanOrderpengisianatm/approveallDepo',
			data: {
				selected_machines: selectedMachineIds
			},
			success: function(response) {
				location.reload(); // Refresh halaman
			}
			});
		}
		});
  });
});


$(document).ready(function() {
  $('#submitButtonReject').click(function(e) {
    e.preventDefault(); // Mencegah submit otomatis
    
    var selectedMachineIds = [];
    $('.selectItem:checked').each(function() {
      selectedMachineIds.push($(this).val());
    });

    Swal.fire({
      title: 'Konfirmasi',
      text: 'Apakah Anda yakin ingin menolak Order yang dipilih?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, tolak!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          type: 'POST',
          url: 'PersetujuanOrderpengisianatm/rejectall',
          data: {
            selected_machines: selectedMachineIds
          },
          success: function(response) {
            location.reload(); // Refresh halaman
          }
        });
      }
    });
  });
});
$(document).ready(function() {
  $('#submitButtonRejectSPR').click(function(e) {
    e.preventDefault(); // Mencegah submit otomatis
    
    var selectedMachineIds = [];
    $('.selectItem:checked').each(function() {
      selectedMachineIds.push($(this).val());
    });

    Swal.fire({
      title: 'Konfirmasi',
      text: 'Apakah Anda yakin ingin menolak Order yang dipilih?',
      icon: 'warning',
      showCancelButton: true,
      confirmButtonColor: '#3085d6',
      cancelButtonColor: '#d33',
      confirmButtonText: 'Ya, tolak!',
      cancelButtonText: 'Batal'
    }).then((result) => {
      if (result.isConfirmed) {
        $.ajax({
          type: 'POST',
          url: 'PersetujuanOrderpengisianatm/rejectallDepo',
          data: {
            selected_machines: selectedMachineIds
          },
          success: function(response) {
            location.reload(); // Refresh halaman
          }
        });
      }
    });
  });
});


function getVaultDenom()
{
  $("#vaultList").empty();
    // Menggunakan AJAX untuk mengambil data
    denom = document.getElementById('denom').value;
    pjpur = document.getElementById('pjpur').value;
    v= document.getElementById('vault').value;
    vault = v.substring(v.length - 1);
    //alert(vault);

    //alert(denom);
    //alert(pjpur);
    $.ajax({
        url: '<?php echo base_url(''); ?>Atm/General/vault_sorted_denom_kancako?denom='+denom+'&pjpur='+pjpur+'&vault='+vault, // Ganti dengan URL tempat data Anda
        type: 'GET',
        dataType: 'json',
        success:function(response){
            var len = response.length;



            $("#vaultList").append("<tr>" +
                                                "<th class='vault'>Denom</td>" +
                                                "<th class='vault'>Emisi</td>" +
                                                "<th class='vault'>Kualitas</td>" +
                                                "<th class='vault'>Lembar</td>" +
                                                
                                            "</tr>");



            for(var i=0; i<len; i++){
          
                //alert(response[i]['DENOM_ID']);
                $("#vaultList").append("<tr>" +
                                                "<td class='vault'>" + response[i]['DENOM_ID'] + "</td>" +
                                                "<td class='vault'>" + response[i]['EMISI'] + "</td>" +
                                                "<td class='vault'>" + response[i]['KUALITAS'] + "</td>" +
                                                "<td class='vault'>" + response[i]['LEMBAR'] + "</td>" +
                                                
                                            "</tr>");



            }
        }
    });
  }
</script>
</body>
