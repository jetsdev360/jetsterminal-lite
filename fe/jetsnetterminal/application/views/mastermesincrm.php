<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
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
#datatablesSimple thead th {
		text-align: center !important;
		
	}

	#datatablesSimple tbody td {
		text-align: center !important;
		
	}

	#datatablesSimple tbody td div {
		text-align: right !important;
	}
</style>
<?php

$dt = json_decode($list);
$table_data = $dt->data;

$dtdepot = json_decode($depot);
$table_datadepot = $dtdepot->data;
//var_dump($table_datadepot);
$dtbank = json_decode($bank);
$table_databank = $dtbank->data;

$dtservicer = json_decode($servicer);
$table_dataservicer = $dtservicer->data;

$dtsentrakas = json_decode($sentrakas);
$table_datasentrakas = $dtsentrakas->data;

$dttipemerk = json_decode($tipemerk);
$table_datatipemerk = $dttipemerk->data;


// $dtdepotid= json_decode($depotid);
// $table_datadepotid = $dtdepotid->data;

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
						<!-- <?php
						if ($_SERVER['REQUEST_METHOD'] === 'POST') {
						$_SESSION['servicer'] = $_POST['servicer'] ?? '';
						}
						// Ambil nilai dari session untuk form
						$servicerSess = $_SESSION['servicer'] ?? '';
						var_dump($servicerSess);

						?>	 -->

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
							<th>KODE POS </th>
							<th>DEPOT ID </th>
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
								<td><div>"
								.number_format($d->denom1,0,',','.').
								"<br>".number_format($d->denom2,0,',','.').
								"<br>".number_format($d->denom3,0,',','.').
								"<br>".number_format($d->denom4,0,',','.').
								"</div></td>
								<td><div>
								$d->lembar1 
								<br>$d->lembar2
								<br>$d->lembar3
								<br>$d->lembar4
								</div></td>
								<td><div>"
								.number_format($d->max_nominal1,0,',','.').
								"<br>".number_format($d->max_nominal2,0,',','.').
								"<br>".number_format($d->max_nominal3,0,',','.').
								"<br>".number_format($d->max_nominal4,0,',','.').
								"</div></td>
								<td>$d->alamat1</td>
								<td>$d->alamat2</td>
								<td>$d->kode_pos</td>
								<td>$d->depot_id</td>
								<td>
								<center>
										<table>
										<tr>
										<td> 
										<form action='Mastermesincrm/view' method='GET' onsubmit='' style='display: inline;'>
										<input name='cashpoint_id' type='hidden' value='$d->cashpoint_id'>
										<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
										</form>
										</td>
										<td> 
										<form action='Mastermesincrm/edit' method='GET' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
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
		<div class="modal-dialog ">
			<div class="modal-content">

				<!-- Header Modal -->
				<div class="modal-header">
					<h4 class="modal-title">Tambah CRM</h4>
					<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
						<i class="fa fa-times"></i>
					</button>
				</div>

				<form action='' id='submitForm'  method='POST' enctype="multipart/form-data">
					<input type='hidden' name='add' value='true'>
					<div class="modal-body">
						<table class='search' style='width:100%'>
							
							<!-- <tr>
								<td style='width:20%' class='bg'> <b> Cashpoint ID: </b> </td>
								<td> <input name='cashpoint_id' type='' style='width:100%' value="<?= $kd_bank ?>"></td>
								
							</tr> -->
							<!-- <tr>
								<td style='width:20%' class='bg'><b>Cashpoint ID:</b></td>
								<td>
									<div class="input-group">
										<span class="input-group-text"><?= $kd_bank ?></span>
										<input type="number" class="form-control" name="cashpoint_suffix" id="cashpoint_suffix" pattern="\d*" maxlength="4" oninput="cp()">
									</div>
									<input type="hidden" name="cashpoint_id" id="cashpoint_id">
									<input type="hidden" name="kb" id="kb" value="<?= $kd_bank ?>">
								</td>
							</tr> -->
							<tr>
								<td style='width:20%' class='bg'><b>Cashpoint ID:</b></td>
								<td>
									<input type="" name="cashpoint_id" id="cashpoint_id" style='width:100%'>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Cashpoint Name: </b> </td>
								<td> <input name='cashpoint_name' id='cashpoint_name' type='' style='width:100%'></td>
							</tr>
							<!-- <tr>
								<td style='width:40%' class='bg'><b>Servicer :</b></td>
								<td>
									<select  name='servicer' id='servicer' onchange="getServicer();" style='width:100%'>
									<option value="Pilih Servicer">Pilih Servicer</option>
										<?php if (!empty($table_dataservicer)): ?>
											<?php foreach ($table_dataservicer as $item): 
											?>
												<option value="<?php echo $item->servicer; ?>" data-depot_name="<?php echo $item->depot_name; ?>" data-servicer="<?php echo $item->servicer; ?>" data-depot="<?php echo $item->depot; ?>"  >
													<?php echo $item->servicer; ?> - <?php echo $item->servicer_name; ?> 
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
									
								</td>
							</tr> -->
							<tr>
								<td style='width:20%' class='bg'> <b> Servicer: </b> </td>
								<td> <input name='servicer' id='servicer'  value='<?php echo $this->session->userdata('kd_depo');?><?php //echo $this->session->userdata('nama_depo');?>' type='' style='width:100%' readonly></td>
							</tr>
								<tr>
								<td style='width:40%' class='bg'><b>Depot :</b></td>
								<td>
									<select  name='depot' id='depot' onchange="generateID();validasiDepotID()" style='width:100%'>
										<!-- <select  name='depot' id='depot' onchange="" style='width:100%'> -->
									<option value="Pilih Depot">Pilih Depot</option>
										<?php if (!empty($table_datadepot)): ?>
											<?php foreach ($table_datadepot as $item): 
											?>
												<option value="<?php echo $item->depot; ?>" data-depot_name="<?php echo $item->depot_name; ?>" data-servicer="<?php echo $item->servicer; ?>" data-depot="<?php echo $item->depot; ?>"  >
													<?php echo $item->depot; ?> - <?php echo $item->depot_name; ?> 
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
									
								</td>
							</tr>
							<!-- <tr>
								<td style='width:40%' class='bg'><b>Bank :</b></td>
								<td>
									<select  name='bank' id='bank' onchange="generateID();validasiDepotID()" style='width:100%'>
									<option value="Pilih Bank">Pilih Bank</option>
										<?php if (!empty($table_databank)): ?>
											<?php foreach ($table_databank as $item): 
											?>
												<option value="<?php echo $item->kode_bank; ?>" data-bank_name="<?php echo $item->nama_bank; ?>" data-singkatan="<?php echo $item->singkatan; ?>" >
													<?php echo $item->kode_bank; ?> - <?php echo $item->nama_bank; ?> 
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
									
								</td>
							</tr> -->
							<tr>
								<td style='width:20%' class='bg'> <b> Bank: </b> </td>
								<td> <input name='bank' id='bank'  value='BMRI<?php //echo $this->session->userdata('kode_bank');?>' type='' style='width:100%' readonly></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'><b>Sentra Kas:</b></td>
								<td>
									<select  name='sentra_kas' id='sentra_kas' onchange="generateID();" style='width:100%'>
									<option value="Pilih Sentra Kas">Pilih Sentra Kas</option>
										<?php if (!empty($table_datasentrakas)): ?>
											<?php foreach ($table_datasentrakas as $item): 
											?>
												<option value="<?php echo $item->kode_cabang; ?>" data-bank_name="<?php echo $item->nama_bank; ?>" data-singkatan="<?php echo $item->singkatan; ?>" >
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
								<td style='width:20%' class='bg'> <b> Depot Id: </b> </td>
								<td> <input name='depot_id' id='depot_id' type='' style='width:100%'></td>
							</tr>

							<tr hidden="true">
								<td style='width:20%' class='bg'> <b> getservicer: </b> </td>
								<td> <input name='getservicer' id='getservicer' type='text' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:20%' class='bg'> <b> Merk: </b> </td>
								<td> <input name='merk' id='merk' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:40%' class='bg'><b>Tipe Merk :</b></td>
								<td>
									<select  name='tipe_merk' id='tipe_merk' onchange="" style='width:100%'>
										<!-- <select  name='depot' id='depot' onchange="" style='width:100%'> -->
									<option value="Pilih Tipe Merk">Pilih Tipe Merk</option>
										<?php if (!empty($table_datatipemerk)): ?>
											<?php foreach ($table_datatipemerk as $item): 
											?>
												<option value="<?php echo $item->tipe_merk; ?>">
													<?php echo $item->tipe_merk; ?>
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
									
								</td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Jenis Mesin: </b> </td>
								<td>
									<input name='jenis' id='jenis' type='' value='CRM' style='width:100%'>

								</td>
							</tr>

							<!-- <tr>
								<td style='width:20%' class='bg'> <b> Denom: </b> </td>
								<td>
									<select name='denom' id='denom' onchange="calculateMaxNominal()" style='width:100%'>
										<option value='100000'>100.000</option>
										<option value='50000'>50.000</option>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Lembar: </b> </td>
								<td> <input name='lembar' id='lembar' type='text' style='width:100%' 
									 onkeypress="return /[0-9]/.test(event.key)" oninput='calculateMaxNominal();this.value = formatNumberLembar(this.value);'></td>
							</tr> -->
							<tr>
								<td style='width:40%' class='bg'> <b> Denom: </b> </td>
								<td>
									<table>
										<tr>
											<td>
												<select name='denom1' onchange="calculateMaxNominal1()">
													<option value='100000'>100.000</option>
													<option value='50000'>50.000</option>
												</select>
											</td>
											<td>
												<select name='denom2' onchange="calculateMaxNominal2()">
													<option value='100000'>100.000</option>
													<option value='50000'>50.000</option>
												</select>
											</td>
											<td>
												<select name='denom3' onchange="calculateMaxNominal3()">
													<option value='100000'>100.000</option>
													<option value='50000'>50.000</option>
												</select>
											</td>
											<td>
												<select name='denom4' onchange="calculateMaxNominal4()">
													<option value='100000'>100.000</option>
													<option value='50000'>50.000</option>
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
											<td><input name='max_nominal1' type='' style='width:100%'></td>
											<td><input name='max_nominal2' type='' style='width:100%'></td>
											<td><input name='max_nominal3' type='' style='width:100%'></td>
											<td><input name='max_nominal4' type='' style='width:100%'></td>
										</tr>
									</table>
								</td>
							</tr>

							<!-- <tr>
								<td style='width:20%' class='bg'> <b> Max Nominal: </b> </td>
								<td> <input name='max_nominal' id='max_nominal' type='' style='width:100%'></td>
							</tr> -->

							<tr>
								<td style='width:20%' class='bg'> <b> Alamat 1: </b> </td>
								<td> <input name='alamat1' id='alamat1' type='' style='width:100%'></td>
							</tr>



							<tr>
								<td style='width:20%' class='bg'> <b> Alamat 2: </b> </td>
								<td> <input name='alamat2' id='alamat2' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Alamat 3: </b> </td>
								<td> <input name='alamat3' id='alamat3' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Kode Pos: </b> </td>
								<td> <input name='kode_pos' id='kode_pos' type='' style='width:100%'></td>
							</tr>

							

							<tr>
								<td style='width:20%' class='bg'> <b> Tanggal Registrasi: </b> </td>
								<td> <input name='date_status' id='date_status' type='date' style='width:100%'></td>
							</tr>

							
							<tr>
								<td style='width:20%' class='bg'> <b> Status: </b> </td>
								<td>
									<select name='status' id='status' style='width:100%'>
										<option value='AKTIF'>AKTIF</option>
										<option value='TIDAK AKTIF'>TIDAK AKTIF</option>
									</select>
								</td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Id CRM Lama: </b> </td>
								<td> <input name='id_atm_lama' id='id_atm_lama' type='' style='width:100%'></td>
							</tr>

							<tr>
								<td style='width:20%' class='bg'> <b> Info 1: </b> </td>
								<td> 
									<!-- <input name='info1' type='' style='width:100%'> -->
									<select name='info1' id='info1' style='width:100%'>
										<option value='ECP'>ECP</option>
										<option value='NON ECP'>NON ECP</option>
									</select>
								</td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Info 2: </b> </td>
								<td> <input name='info2' id='info2' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Info 3: </b> </td>
								<td> <input name='info3' id='info3' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Info 4: </b> </td>
								<td> <input name='info4' id='info4' type='' style='width:100%'></td>
							</tr>
							<tr>
								<td style='width:20%' class='bg'> <b> Info 5: </b> </td>
								<td> <input name='info5' id='info5' type='' style='width:100%'></td>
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
<script src="<?=base_url('assets/');?>js/select2.js"></script>


<script>
	
$("#depot").select2({dropdownParent:$("#modal_modem")});
// $("#bank").select2({dropdownParent:$("#modal_modem")});
// $("#servicer").select2({dropdownParent:$("#modal_modem")});
$("#sentra_kas").select2({dropdownParent:$("#modal_modem")});
$("#tipe_merk").select2({dropdownParent:$("#modal_modem")});
//$("#depot_id").select2({dropdownParent:$("#modal_modem")});


function generateID() {
    var select = document.getElementById('sentra_kas');
	var select2 = document.getElementById('depot');
    var depotInput = document.getElementById('depot_id');
//	var depotNameInput = document.getElementById('nama_pjpur');
//	var servicerInput = document.getElementById('pjpur');

	var selectedOption = select.options[select.selectedIndex];
    var selectedOption2 = select2.options[select2.selectedIndex];

	depotInput.value = (selectedOption2.getAttribute('data-depot')+"_"+selectedOption.getAttribute('data-singkatan'));
	//depotNameInput.value = (selectedOption2.getAttribute('data-depot_name')+" "+selectedOption.getAttribute('data-bank_name'));
	//servicerInput.value = selectedOption2.getAttribute('data-servicer');
	
}

function getServicer() {
    const select = document.getElementById('servicer');
    const gsInput = document.getElementById('getservicer');
	const selectedOption = select.options[select.selectedIndex];
	const servicerValue = selectedOption.getAttribute('data-servicer');
            $.ajax({
                url: 'Mastermesin', // Ganti dengan URL controller Anda
                type: 'POST',
                data: { servicer: servicerValue },
                success: function(response) {
                    // Tindakan jika berhasil
                    console.log("Data berhasil dikirim!");
                  //  console.log(response); // Lihat respon dari controller
					 console.log(servicerValue);
					  location.reload(); // Refresh halaman
					// alert(servicer.value);
				
        },
                error: function() {
                    // Tindakan jika ada error
                    alert('Terjadi kesalahan saat mengirim data!');
                }
            });
        
 

}

// function getServicer() {
//     const select = document.getElementById('servicer');
//     const selectedOption = select.options[select.selectedIndex];
//     const servicerValue = selectedOption.getAttribute('data-servicer');
    
//     // Jika tidak ada servicer yang dipilih
//     if (servicerValue === "Pilih Servicer") {
//         return; // Tidak lanjut jika "Pilih Servicer" dipilih
//     }

//     $.ajax({
//         url: 'Mastermesin/getDepotByServicer', // URL yang akan memanggil controller Anda untuk mengambil data depot
//         type: 'POST',
//         data: { servicer: servicerValue },
//         success: function(response) {
//             // Tindakan jika berhasil
//             console.log("Data berhasil dikirim!");
//             console.log(response); // Cek response dari controller

//             // Asumsikan response adalah daftar depot
//             const depotData = response.data; // Sesuaikan dengan struktur data response Anda

//             // Bersihkan dropdown depot sebelumnya
//             const depotSelect = document.getElementById('depot');
//             depotSelect.innerHTML = '<option value="Pilih Depot">Pilih Depot</option>'; // Reset pilihan

//             // Perbarui dropdown depot dengan data baru
//             depotData.forEach(item => {
//                 const option = document.createElement('option');
//                 option.value = item.depot; // Sesuaikan dengan key yang tepat
//                 option.text = `${item.depot} - ${item.depot_name}`; // Sesuaikan dengan key yang tepat
//                 option.setAttribute('data-depot_name', item.depot_name);
//                 depotSelect.appendChild(option);
//             });
//         },
//         error: function() {
//             // Tindakan jika ada error
//             alert('Terjadi kesalahan saat mengirim data!');
//         }
//     });
// }





function validasiDepotID() {
		// Mengambil data dari PHP yang sudah dijadikan JSON
		var tableData = <?= json_encode($table_data) ?>;

		// Mengambil nilai input dari user
		var did = document.getElementById('depot_id').value || '';
		console.log('did :>> ', did);
		
		

		// Validasi jika salah satu input kosong
		if (!did) {
			Swal.fire({
				title: "Validasi gagal",
				text: "Pastikan semua input terisi!",
				icon: "warning",
				confirmButtonText: "Close",
			});
			return;
		}

		// Mengecek apakah tidI dan odI sudah ada di tableData
		var isExists = tableData.some(item => item.depot_id === did);
	

		if (isExists) {
			Swal.fire({
				title: "Validasi gagal",
				text: "Duplicate Depot ID yang sama!",
				icon: "warning",
				confirmButtonText: "Close",
			}).then((result) => {
			if (result.isConfirmed) {
				document.getElementById('depot_id').value = "";
				document.getElementById('nama_pjpur').value = ""; 
				document.getElementById('pjpur').value = ""; 
				//  window.onload = function() {
				// 	document.getElementById('depot_id').value = ""; 
				// };
			} else {
				return false;
			}
			});
		}
	}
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

<script type="text/javascript">
	function calculateMaxNominal() {
		// Get the value of denom
		var denom = unformatNumber(document.querySelector('select[name="denom"]').value);
		// Get the value of lembar
		var lembar = unformatNumber(document.querySelector('input[name="lembar"]').value);
		// Calculate max_nominal
		console.log(lembar);
		var max_nominal = BigInt(denom * lembar);
		// Set the value of max_nominal input field
		document.querySelector('input[name="max_nominal"]').value = formatNumber(max_nominal);
	}

	function cp() {
		// Get the value of denom
		var cs = document.getElementById('cashpoint_suffix').value;
		var kb = document.getElementById('kb').value;
		// Set the value of max_nominal input field
		document.getElementById('cashpoint_id').value = kb+cs;
	}
</script>

<script src="<?= base_url('assets/'); ?>js/jquery.validate.js"></script>
<script>

	function formatNumber(num) {
		if (num === null || num === undefined || num === "") {
			return ""; // Handle cases where data-denom might be empty or missing.
		}

		num = num.toString().replace(/\./g, ''); // Remove existing periods
		return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
	}


	// Function to unformat the number (remove commas) if needed for later processing
	function unformatNumber(numberString) {

		numberString = Number( numberString.replace(/\D/g, ''))

		return  numberString;
	}

    function formatNumberLembar(num) {
    if (num === null || num === undefined || num === "") {
           return ""; // Handle cases where data-denom might be empty or missing.
        }

        num = num.toString().replace(/\./g, ''); // Remove existing periods
        return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
    }
  


	$(document).ready(function ($) {
		$('#submitForm').validate({ // initialize the plugin
			errorClass: "invalid",
			rules: {
				cashpoint_id: {
					required: true,
				},
				cashpoint_name: {
					required: true,
				},
				servicer: {
					required: true,
				},
				depot:{
					required: true,
				},
				bank:{
					required: true,
				},
				sentra_kas:{
					required: true,
				},
				depot_id:{
					required: true,
				},
				merk:{
					required: true,
				},
				tipe_merk:{
					required: true,
				},
				jenis:{
					required: true,
				},
				denom1:{
					required: true,
				},
				denom2:{
					required: true,
				},
				denom3:{
					required: true,
				},
				denom4:{
					required: true,
				},
				lembar1:{
					required: true,
				},
				lembar2:{
					required: true,
				},
				lembar3:{
					required: true,
				},
				lembar4:{
					required: true,
				},
				max_nominal1:{
					required: true,
				},
				max_nominal2:{
					required: true,
				},
				max_nominal3:{
					required: true,
				},
				max_nominal4:{
					required: true,
				},
				alamat1:{
					required: true,
				},
				alamat2:{
					required: true,
				},
				alamat3:{
					required: true,
				},
				kode_pos:{
					required: true,
				},
				date_status:{
					required: true,
				},
				status:{
					required: true,
				},
				id_atm_lama:{
					required: true,
				}
			},
			messages: {
				cashpoint_id: {
					required: "Mohon isi Cahpoint ID!",
				},
				cashpoint_name: {
					required: "Mohon Isi Nama Cashpoint!",
					
				},
				servicer:{
					required: "Mohon Isi Servicer!",
				},
				depot:{
					required: "Mohon Pilih Depot!",
				},
				bank: {
					required: "Mohon isi Kode Bank!",
				},
				sentra_kas: {
					required: "Mohon pilih Sentra kas!",
				},
				depot_id: {
					required: "Mohon isi Depot ID!",
				},
				merk: {
					required: "Mohon isi Merk!",
				},
				tipe_merk: {
					required: "Mohon pilih Tipe Merk!",
				},
				jenis: {
					required: "Mohon isi Jenis!",
				},
				denom1: {
					required: "Mohon pilih Denom 1 !",
				},
				denom2: {
					required: "Mohon pilih Denom 2 !",
				},
				denom3: {
					required: "Mohon pilih Denom 3 !",
				},
				denom4: {
					required: "Mohon pilih Denom 4 !",
				},
				lembar1: {
					required: "Mohon isi Lembar 1 !",
				},
				lembar2 : {
					required: "Mohon isi Lembar 2 !",
				},
				lembar3: {
					required: "Mohon isi Lembar 3 !",
				},
				lembar4: {
					required: "Mohon isi Lembar 4 !",
				},
				max_nominal1: {
					required: "Mohon isi Max Nominal 1 !",
				},
				max_nominal2: {
					required: "Mohon isi Max Nominal 2 !",
				},
				max_nominal3: {
					required: "Mohon isi Max Nominal 3 !",
				},
				max_nominal4: {
					required: "Mohon isi Max Nominal 4 !",
				},
				alamat1: {
					required: "Mohon isi Alamat 1!",
				},
				alamat2: {
					required: "Mohon isi Alamat 2!",
				},
				alamat3: {
					required: "Mohon isi Alamat 3!",
				},
				kode_pos: {
					required: "Mohon isi Kode Pos!",
				},
				date_status: {
					required: "Mohon isi Tanggal Registrasi!",
				},
				status: {
					required: "Mohon pilih Status!",
				},
				id_atm_lama: {
					required: "Mohon isi Id ATM Lama!",
				}
			},
			submitHandler: function (form) { 
				confirmInsertJQ(form);
				return false; 
			}
		});
	});
</script>

<script type="text/javascript">
	//1	
	function calculateMaxNominal1() {
		var denom1 = document.querySelector('select[name="denom1"]').value;
		var lembar1 = document.querySelector('input[name="lembar1"]').value;
		var max_nominal1 = denom1 * lembar1;
		document.querySelector('input[name="max_nominal1"]').value = max_nominal1;
	}
	//2
	function calculateMaxNominal2() {
		var denom2 = document.querySelector('select[name="denom2"]').value;
		var lembar2 = document.querySelector('input[name="lembar2"]').value;
		var max_nominal2 = denom2 * lembar2;
		document.querySelector('input[name="max_nominal2"]').value = max_nominal2;
	}
	//3
	function calculateMaxNominal3() {
		var denom3 = document.querySelector('select[name="denom3"]').value;
		var lembar3 = document.querySelector('input[name="lembar3"]').value;
		var max_nominal3 = denom3 * lembar3;
		document.querySelector('input[name="max_nominal3"]').value = max_nominal3;
	}
	//4
	function calculateMaxNominal4() {
		var denom4 = document.querySelector('select[name="denom4"]').value;
		var lembar4 = document.querySelector('input[name="lembar4"]').value;
		var max_nominal4 = denom4 * lembar4;
		document.querySelector('input[name="max_nominal4"]').value = max_nominal4;
	}
</script>




</body>
