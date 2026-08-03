<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link href="<?= base_url(''); ?>/assets/css/validate.css" rel="stylesheet" />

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
	td div {
		font-family: tahoma;
		font-size: 12px;
		text-align: right;
	}

	th {
		font-family: tahoma;
		font-size: 12px;
		font-weight: bold;
		text-align: center !important;
	}
</style>
<?php

$dt = json_decode($list);
$table_data = $dt->data;

$dt2 = json_decode($mesin);
$table_data2 = $dt2->data;

$dt3 = json_decode($tid);
$table_data3 = $dt3->data;

?>
<?php


$dta = [];
$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
$kd_depo = $this->session->userdata('kd_depo');
//$batas = strtotime($subcorp[0]->Batas_Jam_Operasional.":00");
//$jam = strtotime(date("H:i:s"));
?>


<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Order Pengisian ATM</h2>

						</div>
						<div class="d-flex gap-2">

							<!-- <button class='btn btn-block btn-success btn-sm' title='Add' data-toggle="modal"
								data-target="#modal_modem">Add
								<i class='fa fa-plus'></i>
							</button> -->

						<?php if (strtolower($posisi) == "pjpur" && strtolower($status_ps) == "operator"): ?>
							<div class="d-flex gap-2">
							<button class='btn btn-block btn-success btn-sm' title='Add' data-toggle="modal"
								data-target="#modal_modem">Add
								<i class='fa fa-plus'></i>
							</button>
							</div>
						<?php endif; ?>


						</div>
					</div>
				</div>
				<div class="card-body p-4">















				</div>






				<table id="datatablesSimple">
					<thead>
						<tr>

							<th>TID</th>
							<th>ORDER DATE</th>
							<th>DUE DATE</th>
							<th>REF ORDER</th>
							<!-- <th>NAMA BANK</th> -->
							<!-- <th>MATA UANG</th> -->
							<th>DENOMINASI</th>
							<!-- <th>LEMBAR</th> -->
							<th>NOMINAL ORDER</th>  
							<th>NOMINAL DISETUJUI</th>  
							<th>STATUS ORDER</th> 
							<th>ACTION </th>

						</tr>
					</thead>



					<tbody>

						<?php
//$posisi = $this->session->userdata('posisi');
$bank = $this->session->userdata('nama');
$depot = $this->session->userdata('depot_atm');
						foreach ($table_data as $d) {

// if ($posisi == "BANK") {
// 	if ($d->nama_bank != $bank) {
// 		continue;
// 	}
// } elseif ($posisi == "PJPUR" || $posisi == "DEPO" ) {
// 	if ($d->depot_id != $depot) {
// 		continue;
// 	}
// }
if ($d->status_order == "" && $d->depot_id == $depot) {
	# code...

	$display_nominal_setuju = (strtolower($posisi) === 'pjpur' && strtolower($status_ps) === 'operator')
		? $d->nominal_order
		: $d->nominal_setuju;

							echo "<tr>        
<td>$d->mesin_id</td>
<td>$d->order_date</td>            
<td>$d->due_date</td>
<td>$d->ref_order</td>
<td style='text-align: right;'><div>".number_format($d->denom,0,',','.')."</div></td>
<td style='text-align: right;'><div>".number_format($d->nominal_order,0,',','.')."</div></td>
<td style='text-align: right;'><div>".number_format($display_nominal_setuju,0,',','.')."</div></td>
<td>$d->status_order</td>

<td>
	<center>
		<table>
		<tr>
		<td> 
		<form action='Orderpengisianatm/view' method='GET' onsubmit='' style='display: inline;'>
		<input name='ref_order' type='hidden' value='$d->ref_order'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>";
		if (strtolower($posisi) == "pjpur" && strtolower($status_ps) == "operator") {
		echo "
		<td> 
		<form action='Orderpengisianatm/edit' method='GET' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='ref_order' type='hidden' value='$d->ref_order'>
		<input name='mesin_id' type='hidden' value='$d->mesin_id'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
		<input name='delete' type='hidden' value='true'>
		<input name='id' type='hidden' value='$d->id'>
		<input name='ref_order' type='hidden' value='$d->ref_order'>
		<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
		</form>
		</td>";
		}
		echo "
		</tr>
		</table>
	</center>
</td>
</tr>";
						}
					
					
					if ($d->status_order == "" && $posisi == "JALIN") {
	# code...

	$display_nominal_setuju = (strtolower($posisi) === 'pjpur' && strtolower($status_ps) === 'operator')
		? $d->nominal_order
		: $d->nominal_setuju;

							echo "<tr>        
<td>$d->mesin_id</td>
<td>$d->order_date</td>            
<td>$d->due_date</td>
<td>$d->ref_order</td>
<td style='text-align: right;'><div>".number_format($d->denom,0,',','.')."</div></td>
<td style='text-align: right;'><div>".number_format($d->nominal_order,0,',','.')."</div></td>
<td style='text-align: right;'><div>".number_format($display_nominal_setuju,0,',','.')."</div></td>
<td>$d->status_order</td>

<td>
	<center>
		<table>
		<tr>
		<td> 
		<form action='Orderpengisianatm/view' method='GET' onsubmit='' style='display: inline;'>
		<input name='ref_order' type='hidden' value='$d->ref_order'>
		<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
		</form>
		</td>";
		if (strtolower($posisi) == "pjpur" && strtolower($status_ps) == "operator") {
		echo "
		<td> 
		<form action='Orderpengisianatm/edit' method='GET' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
		<input name='ref_order' type='hidden' value='$d->ref_order'>
		<input name='mesin_id' type='hidden' value='$d->mesin_id'>
		<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
		</form>
		</td>
		<td>	
		<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
		<input name='delete' type='hidden' value='true'>
		<input name='id' type='hidden' value='$d->id'>
		<input name='ref_order' type='hidden' value='$d->ref_order'>
		<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
		</form>
		</td>";
		}
		echo "
		</tr>
		</table>
	</center>
</td>
</tr>";
						}
						}
						?>





					</tbody>
				</table>































			</div>











	</main>





























	<div class="modal" id="modal_modem" >
		<div class="modal-dialog modal-lg">
			<div class="modal-content">

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah Order Pengisian ATM</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				

				</div>

				<form action='<?=base_url("Orderpengisianatm/add")?>' id='submitForm' method='POST'enctype="multipart/form-data">
					<input type='hidden' name='add' value='true'>
					<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" style="display: none">
					
					<div class="modal-body">
						<table class='search' style='width:100%'>

							

							<tr>
    <td style='width:20%' class='bg'><b>TID:</b></td>
    <td>
        <select  name='mesin_id' id='mesin_id' onchange="updateDenom();calculateMaxNominal(); valTIDDate();getRekomendasi();" style='width:100%'>
		<option value="Pilih TID">Pilih TID</option>
            <?php if (!empty($table_data3)): ?>
                <?php foreach ($table_data3 as $item): 
					
					?>
					<option value="<?php echo $item->Cashpoint_id; ?>" data-denom="<?php echo $item->Denom; ?>"  data-maxnom="<?php echo $item->Max_Nominal; ?>" data-depot="<?php echo $item->Depot_Id; ?>" data-sentra_kas="<?php echo $item->Sentra_kas; ?>">
                        <?php echo $item->Cashpoint_id; ?> - <?php echo $item->Merk; ?> - <?php echo $item->Cashpoint_Name; ?> 
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="">No pickups available</option>
            <?php endif; ?>
        </select>
		  
    </td>
</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Referensi: </b> </td>
								<!-- <td> <input name='ref_order' type='' style='width:100%' value="<?="JN-OPA-".rand(100, 10000)?>" readonly></td> -->
								<td> <input name='ref_order' type='' style='width:100%' value="<?= $generateref ?>" readonly></td>
							</tr>



							<tr>
								<td style='width:20%' class='bg'> <b> Order Date: </b> </td>
								<td> <input name='order_date' id='order_date'  type='date' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Due Date: </b> </td>
								<td> <input name='due_date' id='due_date' type='date' style='width:100%' onchange="valTIDDate();getRekomendasi();"></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Cabang: </b> </td>
								<td> <input name='nama_bank' type='' style='width:100%' value='07000 Jakarta Plaza Mandiri'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Jenis Terminal: </b> </td>
								<td>
									<select name='jenis'>
										<option value='ATM'>ATM</option>
										<option value='CRM'>CRM</option>
									</select>
								</td>
							</tr>


							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Alamat: </b> </td>
								<td> <input name='alamat1' type='' style='width:100%' value='value'></td>
							</tr>

							<tr hidden='true'>
								<td> </td>
								<td> <input name='alamat2' type='' style='width:100%' value='value'></td>
							</tr>
							<tr hidden='true'>
								<td style='width:20%'> </td>
								<td> <input name='alamat3' type='' style='width:100%' value='value'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Kode Pos: </b> </td>
								<td> <input name='kode_pos' type='' style='width:100%' value='value'></td>
							</tr>



							<tr>
								<td style='width:20%' class='bg'> <b> Mata Uang: </b> </td>
								<td> <input name='mata_uang' type='' style='width:100%' value='IDR' readonly></td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Denominasi: </b> </td>
								<td><input name='denom' id='denom' type='text' style='width:100%' readonly></td>
							</tr>
							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Denominasi: </b> </td>
								<td><input name='denom2' id='denom2' type='text' style='width:100%' readonly></td>
							</tr>
							<tr hidden="true">
								<td style='width:20%' class='bg'> <b> Max: </b> </td>
								<td><input name='maxnom' id='maxnom' type='text' style='width:100%'  ></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Lembar: </b> </td>
								<td><input name='lembar' id='lembar' type='text' style='width:100%' inputmode='numeric' oninput="this.value = formatNumberLembar(this.value); calculateMaxNominal();"></td>
							</tr>
							<tr hidden="true">
								<td style='width:20%' class='bg'> <b> Lembar: </b> </td>
								<td><input name='lembar2' id='lembar2' type='text' style='width:100%' ></td>
							</tr>
							

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot_id' id='depot_id' type='' style='width:100%' ></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Nama PJPUR: </b> </td>
								<td> <input name='nama_pjpur' type='' style='width:100%' value='value'></td>
							</tr>

							

							<tr>
								<td style='width:20%' class='bg'> <b> Nominal Order: </b> </td>
								<td> <input name='nominal_order' id='nominal_order' type='text' inputmode='numeric'
										onkeypress="return /[0-9]/.test(event.key)"
										oninput="filterNominalOrderInput(this);"
										style='width:100%'></td>
							</tr>
							<tr hidden="true">
								<td style='width:20%' class='bg'> <b> Nominal Order: </b> </td>
								<td> <input name='nominal_order2' id='nominal_order2' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Rekomendasi: </b> </td>
								<td> <input name='rekomendasi' id='rekomendasi' type='text'  style='width:100%' readonly></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> <?= htmlspecialchars(keterangan_field_label(), ENT_QUOTES, 'UTF-8') ?>: </b> </td>
								<td> <input name='keterangan' id='keterangan' type='text' style='width:100%'
									<?php if (is_bmri_bank()): ?>
									maxlength="19" inputmode="numeric" placeholder="19 digit (opsional)"
									onkeypress="return /[0-9]/.test(event.key)"
									oninput="this.value=this.value.replace(/\D/g,'').slice(0,19)"
									<?php endif; ?>
								></td>
							</tr>
							

						 <tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Nominal Setuju: </b> </td>
								<td> <input name='nominal_setuju' type='' style='width:100%' value='0'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Kode RCC: </b> </td>
								<td> <input name='kode_rcc'  id='kode_rcc' type='' style='width:100%' ></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Kode Depo: </b> </td>
								<td> <input name='kode_depo' type='' style='width:100%' value='value'></td>
							</tr>





							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Alasan Tidak Sesuai Rekomendasi : </b> </td>
								<td>
									<select name='alasan'>
										<option value='KEBUTUHAN TINGGI'>KEBUTUHAN TINGGI</option>
										<option value='KEBUTUHAN RENDAH'>KEBUTUHAN RENDAH</option>
										<option value='KEBUTUHAN KHUSUS'>KEBUTUHAN KHUSUS</option>
									</select>
								</td>
							</tr> 

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Status: </b> </td>
								<td> <input name='status' type='' style='width:100%' value=''></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Status Order: </b> </td>
								<td> <input name='status_order' type='' style='width:100%' value=''></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> User: </b> </td>
								<td> <input name='userid' type='' style='width:100%' value='<?=$this->session->userdata('user_id')?>'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Bank Approved: </b> </td>
								<td> <input name='bank_approved' type='' style='width:100%' value='value'></td>
							</tr>

							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> PJPUR Approved: </b> </td>
								<td> <input name='pjpur_approved' type='' style='width:100%' value='value'></td>
							</tr>
							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Lembar Setuju: </b> </td>
								<td> <input name='lembar_setuju' type='' style='width:100%' value='0'></td>
							</tr>
							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Sumber dana: </b> </td>
								<td> <input name='sumber_dana' type='' style='width:100%' value='BANK'></td>
							</tr>
							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Status Isi: </b> </td>
								<td> <input name='status_isi' type='' style='width:100%' value='0'></td>
							</tr>
							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Status Isi: </b> </td>
								<td> <input name='status_isi' type='' style='width:100%' value='0'></td>
							</tr>
							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Keterangan Batal: </b> </td>
								<td> <input name='keterangan_batal' type='' style='width:100%' value='-'></td>
							</tr>
							<tr hidden='true'>
								<td style='width:20%' class='bg'> <b> Servicer: </b> </td>
								<td> <input name='servicer' type='' style='width:100%' value='<?=$this->session->userdata('kd_depo')?>'></td>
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



<div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
	<div class="modal-dialog modal-fullscreen" data-dismiss="modal">
		<div class="modal-content">
			<div class="modal-body">
				<button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span
						class="sr-only">Close</span></button>
				<img src="" class="imagepreview" style="width: 100%;">
			</div>
			<div class="modal-footer">
				<div class="col-xs-12">
				</div>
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

<script>
function updateDenom() {
    var select = document.getElementById('mesin_id');
    var denomInput = document.getElementById('denom');
	var denomInput2 = document.getElementById('denom2');
	var depotInput = document.getElementById('depot_id');
	var maxnomInput = document.getElementById('maxnom');
	var kode_rccInput = document.getElementById('kode_rcc');
    var selectedOption = select.options[select.selectedIndex];
	var denomValue = selectedOption.getAttribute('data-denom') || '';
	depotInput.value = selectedOption.getAttribute('data-depot');
	maxnomInput.value = selectedOption.getAttribute('data-maxnom');
	kode_rccInput.value = selectedOption.getAttribute('data-sentra_kas');

	denomInput.value = formatNumber(denomValue);
	denomInput2.value = String(unformatNumber(denomValue));
}
function formatNumber(num) {
    if (num === null || num === undefined || num === "") {
        return ""; // Handle cases where data-denom might be empty or missing.
    }

    num = num.toString().replace(/\D/g, ''); // digits only
    return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
}

function formatNumberLembar(num) {
    if (num === null || num === undefined || num === "") {
        return ""; // Handle cases where data-denom might be empty or missing.
    }

    num = num.toString().replace(/\./g, ''); // Remove existing periods
    return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
}

function unformatNumber(value) {
    return Number(String(value || '').replace(/\./g, '').replace(/\D/g, '')) || 0;
}

function filterNominalOrderInput(el) {
	var raw = el.value;
	el.value = formatNumber(raw);
	// #region agent log
	fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'eb5c7c'},body:JSON.stringify({sessionId:'eb5c7c',location:'orderpengisianatm.php:filterNominalOrderInput',message:'nominal_input_filtered',data:{raw:raw,formatted:el.value,digitsOnly:unformatNumber(el.value)},timestamp:Date.now(),hypothesisId:'H1',runId:'nominal-digits-only'})}).catch(function(){});
	// #endregion
	calculateLembar();
}
</script>
<script>
	// JavaScript to set current date as the default value
	document.addEventListener('DOMContentLoaded', function () {
		// const today = new Date().toISOString().split('T')[0];
		const d   = new Date();
		const pad = n => String(n).padStart(2, '0');

		const today =`${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
		document.getElementById('order_date').value = today;

	});
</script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const dueDateInput = document.getElementById('due_date');

    // Ambil tanggal lokal (bukan UTC)
    const now = new Date();
    const today = now.getFullYear() + '-' + 
        String(now.getMonth() + 1).padStart(2, '0') + '-' + 
        String(now.getDate()).padStart(2, '0');

    // Set default value
    dueDateInput.value = today;

    // Set minimal tanggal = hari ini
    dueDateInput.setAttribute('min', today);

    // Validasi jika user pilih tanggal lama
    dueDateInput.addEventListener('input', function() {
        if (dueDateInput.value < today) {
            alert('Tanggal tidak boleh kurang dari tanggal hari ini.');
            dueDateInput.value = today;
        }
        valTIDDate();
    });
});
</script>
<script>
	// JavaScript to set current date as the default value
	document.addEventListener('DOMContentLoaded', function () {
		// const today = new Date(			).toISOString().split('T')[0];
		const d   = new Date();
		const pad = n => String(n).padStart(2, '0');

		const today =`${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
		document.getElementById('order_date').value = today;
	});
</script>

<script>
	document.addEventListener('DOMContentLoaded', function () {
		const dueDateInput = document.getElementById('order_date');
		// const today = new Date().toISOString().split('T')[0]; // Mengambil tanggal hari ini dalam format YYYY-MM-DD
		const d   = new Date();
		const pad = n => String(n).padStart(2, '0');

		const today =`${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
		dueDateInput.setAttribute('min', today); // Menetapkan atribut min dengan tanggal hari ini
		dueDateInput.setAttribute('max', today); // Menetapkan atribut max dengan tanggal hari ini

		dueDateInput.addEventListener('input', function () {
			if (dueDateInput.value < today) {
				alert('Tanggal tidak boleh kurang dari tanggal hari ini.');
				dueDateInput.value = today; // Mengatur ulang tanggal ke hari ini jika tanggal tidak valid
			}
		});
	});
</script>
<script type="text/javascript">
	//1	
	function calculateMaxNominal() {
		var denomRaw = document.querySelector('input[name="denom2"]').value;
		var lembarRaw = document.querySelector('input[name="lembar"]').value;
		var maxnomRaw = document.querySelector('input[name="maxnom"]').value;
		var denom = unformatNumber(denomRaw);
		var lembar = unformatNumber(lembarRaw);
		var maxnom = unformatNumber(maxnomRaw);
		document.querySelector('input[name="lembar2"]').value = lembar;
		var nominal_order = denom * lembar;
		var nominal_order2 = nominal_order;

		// #region agent log
		fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'eb5c7c'},body:JSON.stringify({sessionId:'eb5c7c',location:'orderpengisianatm.php:calculateMaxNominal',message:'nominal_calc',data:{denomRaw:denomRaw,lembarRaw:lembarRaw,denom:denom,lembar:lembar,nominal_order:nominal_order},timestamp:Date.now(),hypothesisId:'H1',runId:'nominal-fix'})}).catch(function(){});
		// #endregion

		var formattedNominal = nominal_order.toLocaleString('id-ID');
		document.querySelector('input[name="nominal_order"]').value = formattedNominal;
		document.querySelector('input[name="nominal_order2"]').value = nominal_order2;

		if (maxnom > 0 && nominal_order2 > maxnom) {
			Swal.fire({
		title: "Validasi gagal",
		text: "Jumlah lembar melebihi batas Maksimum Nominal!",
		showCancelButton: false,
		confirmButtonText: "Close",
		icon: "warning",
		}).then((result) => {
		if (result.isConfirmed) {
			document.querySelector('input[name="lembar"]').value="";
			document.querySelector('input[name="lembar2"]').value="";
			document.querySelector('input[name="nominal_order"]').value="";
			document.querySelector('input[name="nominal_order2"]').value="";
		} else {
			return false;
		}
		});
		}
	}
	
	function calculateLembar() {
    var denom = document.querySelector('input[name="denom"]').value;
    var nominal_order = document.querySelector('input[name="nominal_order"]').value;
    var maxnom = document.querySelector('input[name="maxnom"]').value;
	

    // === UNFORMAT ===
    var unformattedDenom = Number(denom.replace(/\./g, ''));
    var unformattedNominal = Number(nominal_order.replace(/\./g, ''));
    var unformattedMaxnom = Number(maxnom.replace(/\./g, ''));
	document.querySelector('input[name="nominal_order2"]').value = unformattedNominal;

    // === VALIDASI ANGKA ===
    if (unformattedDenom <= 0 || unformattedNominal <= 0) {
        document.querySelector('input[name="lembar"]').value = "";
        return;
    }

    // === VALIDASI MAKS NOMINAL ===
    if (unformattedNominal > unformattedMaxnom) {
        Swal.fire({
            title: "Validasi gagal",
            text: "Nominal order melebihi batas Maksimum!",
            icon: "warning",
            confirmButtonText: "Close"
        }).then(() => {
            document.querySelector('input[name="lembar"]').value = "0";
            document.querySelector('input[name="lembar2"]').value = "0";
            document.querySelector('input[name="nominal_order"]').value = "0";
            document.querySelector('input[name="nominal_order2"]').value = "0";
        });
        return;
    }

    // === HITUNG LEMBAR ===
    var lembar = unformattedNominal / unformattedDenom;

    // === FORMAT OUTPUT ===
    document.querySelector('input[name="lembar"]').value =
        Math.floor(lembar).toLocaleString('id-ID');
    document.querySelector('input[name="lembar2"]').value = lembar;		
}


	function normalizeDateValue(value) {
		if (!value) {
			return '';
		}
		return String(value).split('T')[0].split(' ')[0];
	}

	function isBlockingStatusOrder(statusOrder) {
		var status = (statusOrder || '').trim();
		if (status === '') {
			return true;
		}
		return status.toUpperCase() === 'ORDERED';
	}

	function valTIDDate() {
		var tableData = <?= json_encode($table_data) ?>;
		var tidI = document.getElementById('mesin_id').value || '';
		var dueI = normalizeDateValue(document.getElementById('due_date').value || '');

		if (!tidI || tidI === 'Pilih TID' || !dueI) {
			return true;
		}

		var blockingOrders = tableData.filter(function (item) {
			return item.mesin_id === tidI
				&& normalizeDateValue(item.due_date) === dueI
				&& isBlockingStatusOrder(item.status_order);
		});

		// #region agent log
		fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'eb5c7c'},body:JSON.stringify({sessionId:'eb5c7c',location:'orderpengisianatm.php:valTIDDate',message:'tid_due_duplicate_check',data:{mesin_id:tidI,due_date:dueI,blocking_count:blockingOrders.length,blocking_statuses:blockingOrders.map(function(o){return o.status_order;})},timestamp:Date.now(),hypothesisId:'H2',runId:'tid-due-duplicate'})}).catch(function(){});
		// #endregion

		if (blockingOrders.length > 0) {
			Swal.fire({
				title: "Tidak bisa order",
				text: "TID dengan Due Date yang sama masih ada order dengan Status kosong atau Ordered.",
				icon: "warning",
				confirmButtonText: "Close",
			});
			document.getElementById('mesin_id').value = "";
			if (window.jQuery && $('#mesin_id').data('select2')) {
				$('#mesin_id').val('').trigger('change');
			}
			return false;
		}

		return true;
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
<script src="<?= base_url('assets/'); ?>js/jquery.validate.js"></script>
<script>
	$(document).ready(function ($) {
		$('.pop').on('click', function () {
			$('.imagepreview').attr('src', $(this).find('img').attr('src'));
			$('#imagemodal').modal('show');
		});
		$('.close').click(function (e) {
			e.preventDefault();
			$('#imagemodal').modal('hide');
		});

	    
		
		$('#submitForm').validate({ // initialize the plugin
			errorClass: "invalid",
			rules: {
				mesin_id: {
					required: true,
				},
				ref_order: {
					required: true
				},
				denom: {
					required: true,
				},
				lembar: {
                   required: true,
                },
				nominal_order: {
					required: true,
					equalToCalculated: true // Custom validation rule
				},
				order_date: {
					required: true,
				}
				<?php if (is_bmri_bank()): ?>,
				keterangan: {
					keteranganBmri: true
				}
				<?php endif; ?>
			},
			messages: {
				mesin_id: {
					required: "Mohon Isi TID!",
				},
				ref_order: {
					required: "Mohon Isi REF",
					
				},
				denom:{
					required: "Mohon Isi Denom!",
				},
				lembar:{
					required: "Mohon Isi Lembar!",
				},
				nominal_order:{
					required: "Mohon Isi Nominal Order!",
					 equalToCalculated: "Nominal Order harus sama dengan Denom x Lembar!"
				},
				order_date:{
					required: "Mohon Isi Order Date",
					
				}
				<?php if (is_bmri_bank()): ?>,
				keterangan: {
					keteranganBmri: "No. Ref Bank harus 19 digit angka atau dikosongkan."
				}
				<?php endif; ?>
				
			},
			submitHandler: function (form) {
				if (!valTIDDate()) {
					return false;
				}
					confirmInsertJQ(form);
				return false;
			},
		});
		// Custom validation method
	$.validator.addMethod("equalToCalculated", function (value, element) {
		var denom = parseInt($('#denom2').val().replace(/\./g, ''), 10) || 0;
		var lembar = parseInt($('#lembar').val().replace(/\./g, ''), 10) || 0;
		var calculatedNominal = denom * lembar;
		var nominalOrder = parseInt(value.replace(/\./g, ''), 10) || 0;
		return nominalOrder === calculatedNominal;
	}, "Nominal Order harus sama dengan Denom x Lembar!");
		<?php if (is_bmri_bank()): ?>
	$.validator.addMethod("keteranganBmri", function (value) {
		var val = (value || '').trim();
		return val === '' || /^\d{19}$/.test(val);
	}, "No. Ref Bank harus 19 digit angka atau dikosongkan.");
		<?php endif; ?>
		// Custom validation method ends here
	});
</script>
<script type="text/javascript">
// function getRekomendasi()
// {
//   $("#rekomendasi").val(0);
  
//     // Menggunakan AJAX untuk mengambil data
// cashp_id = document.getElementById('mesin_id').value;
// due_date = document.getElementById('due_date').value;

// // Menggunakan date-fns
// //let formattedDate = date(dueDate, 'yyyy-MM-dd');

// // Atau menggunakan metode toISOString
// let formattedDate = new Date(due_date).toISOString().split('T')[0];

// console.log('cashp_id :>> ', cashp_id);
// console.log('due_date :>> ', formattedDate);
	
//     $.ajax({
//         url: '<?php echo base_url(''); ?>Atm/General/rekomendasi?cashp_id='+cashp_id+'&due_date='+due_date, // Ganti dengan URL tempat data Anda
//         type: 'POST',
//         dataType: 'json',
//         success:function(response){
//             var len = response.length;
//             for(var i=0; i<len; i++){
// 			    $('#rekomendasi').val(response[i]['TOTAL_AMOUNT']);
//             }
//         }
//     });
//   }
function getRekomendasi() {
    $("#rekomendasi").val(0);

    // Ambil nilai dari input
    const cashp_id = document.getElementById('mesin_id').value;
    const due_date = document.getElementById('due_date').value;

    // Format tanggal ke yyyy-MM-dd
    const formattedDate = new Date(due_date).toISOString().split('T')[0];

    console.log('cashp_id :>> ', cashp_id);
    console.log('due_date :>> ', formattedDate);

    // AJAX request
    $.ajax({
        url: '<?php echo base_url(''); ?>Atm/General/rekomendasi?cashp_id=' + cashp_id + '&due_date=' + formattedDate,
        type: 'POST',
        dataType: 'json',
        success: function (response) {
            if (response && response.length > 0) {
                const total = parseFloat(response[0]['TOTAL_AMOUNT']) || 0;

                // Format angka ke format ribuan (contoh: 1,000,000)
                const formattedNumber = total.toLocaleString('id-ID'); 

                $('#rekomendasi').val(formattedNumber);
            } else {
                $('#rekomendasi').val('0');
            }
        },
        error: function (xhr, status, error) {
            console.error('Error:', error);
            $('#rekomendasi').val('0');
        }
    });
}

  
	
</script>

</body>
