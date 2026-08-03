<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>


<style>
table.search {
border-spacing: 3px;
}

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



<style>
  #datatablesSimple2 {
    border-collapse: collapse; /* Agar border tabel dan sel menyatu */
    width: 100%;
  }

  #datatablesSimple2 th, #datatablesSimple2 td {
    border: 1px solid #E8E8E8; /* Menambahkan border pada setiap sel */
    text-align: left;
  }

  #datatablesSimple2 th {
    background-color: #f2f2f2; /* Memberikan warna latar belakang untuk header tabel */
  }

  #datatablesSimple2 td {
    text-align: center; /* Jika Anda ingin teks di dalam kolom rata tengah */
  }
</style>

<?php

$dt = json_decode($list);
$table_data = $dt->data;

$dtmanifest = json_decode($listmanifest);
$table_datamanifest = $dtmanifest->data;

$dt_route = json_decode($listroute);
$table_data_route = $dt_route->data;

$dt_routeST = json_decode($listroute);
$table_data_routeST = $dt_routeST->data;

$dt_numbersurat = json_decode($listnumbersurat);
$table_data_numbersurat = $dt_numbersurat->data;

// $dt2 = json_decode($mesin);
// $table_data2 = $dt2->data;

?>


<div id="layoutDrawer_content">

<?= $this->session->flashdata('message'); ?>

<main>

<div class="container-xl p-1">

<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Manifest Order Pengisian ATM</h2>

</div>
<div class="d-flex gap-2">

<form action="ManifestOrderpengisianatm/printPerRoute" method="POST" target=""
								enctype="multipart/form-data">

								<table style='width:100%'>
									<tr>

										<td>&nbsp;&nbsp;&nbsp;</td>
										<td>
											<table>
												<tr>
													<td style='width:80px;background: #e5e7e9; text-align: center;'
														class='bg'> <b>Route</b> </td>
													<td style='width:200px'>
														<select name='routest' id='routest' style='width:100%' onchange="filterNomorSurat()">
															<option value="Pilih Route">Pilih Route</option>
															<?php if (!empty($table_data_route)): ?>
																<?php foreach ($table_data_route as $item):

																	?>
																	<option value="<?php echo $item->route_name; ?>">
																		<?php echo $item->route_name; ?>
																	</option>
																<?php endforeach; ?>
															<?php else: ?>
																<option value="">No pickups available</option>
															<?php endif; ?>
														</select>
													</td>
												</tr>
											</table>
										</td>
										<td>
											<table>
												<tr>
													<td style='width:80px;background: #e5e7e9; text-align: center;'
														class='bg'> <b> No. Surat</b> </td>
													<td style='width:200px'>
														<select name='numbersurat' id='numbersurat' style='width:100%'>
															<option value="Pilih Route">Pilih Surat</option>
															<?php if (!empty($table_data_numbersurat)): ?>
																<?php foreach ($table_data_numbersurat as $item):

																	?>
																	<option value="<?php echo $item->nomor_surat; ?>">
																		<?php echo $item->nomor_surat; ?>
																	</option>
																<?php endforeach; ?>
															<?php else: ?>
																<option value="">No pickups available</option>
															<?php endif; ?>
														</select>
													</td>
												</tr>
											</table>
										</td>

										<td>
											<button id = 'btnPrint' class='btn btn-block btn-primary btn-sm' title='Print' disabled><i
													class='fa fa-print'></i></button>

										</td>
										<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</td>
									</tr>
								</table>
							</form>

<button class='btn btn-block btn-success btn-sm' title='Add' data-toggle="modal"
id="submitManifest" onclick='manifest_add(this)'>Add Manifest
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

<tr>
<th><input type="checkbox" id="selectAllTable"></th> 
<th>DEPOT ID</th>
<th>ORDER DATE</th>
<th>REFF ORDER</th>
<th>CCY</th>
<th>TYPE</th>
<th>DENOMINASI</th>
<th>LEMBAR</th>
<th>NOMINAL</th>
<th>STATUS</th>  
<th>TID</th>  
<th>LOKASI</th>  
<th>
	<center>ACTION<center>
</th>

</tr>
</thead>



<tbody>

<?php
$posisi = $this->session->userdata('posisi');
$bank = $this->session->userdata('nama');
$depot = $this->session->userdata('depot_atm');

foreach ($table_data as $d) {
foreach ($table_data as $key => $value) {
								$dta[$value->ref_order][] = $value;
							}
if($d->status_isi == "1" && $d->depot_id == $depot && $d->status_order == "Received" || $d->status_order == "Confirmed" && $d->depot_id == $depot){							
echo "<tr>";
	if ($d->status_isi == "1" && $d->status_order == "Received") {
	echo "<td><input type='checkbox' class='selectItem' name='selected[]' value='$d->ref_order'></td>";
}else {
	echo "<td><input type='checkbox' class='' name='selected[]' value='$d->ref_order' disabled></td>";
}							

echo "   
<td>$d->depot_id</td> 
<td>$d->order_date</td>    
<td>$d->ref_order</td>     
 
<td>$d->mata_uang</td>
<td>Notes</td>
<td><div>".number_format($d->denom,0,',','.')."</div></td>
<td><div>".number_format($d->nominal_order/$d->denom,0,',','.')."</div></td>
<td><div>".number_format($d->nominal_order,0,',','.')."</div></td>
<td> $d->status_order</td>
<td>".(isset($d->tid) ? $d->tid : (isset($d->mesin_id) ? $d->mesin_id : '-'))."</td>
<td>".(isset($d->lokasi) ? $d->lokasi : (isset($d->alamat1) ? $d->alamat1 : '-'))."</td>
<td> 
<center>
<table>
<tr>"
;
if($d->status_isi == "1" || $d->status_isi == "2"  ){

// if ($d->status_order == "Received") {
// 	echo "<td>
// 	<button class='btn btn-block btn-info btn-sm' title='manifest' onclick='manifest_add(this)'>
// 	<i class='fa fa-plus'></i></button>
// 	</td>";
// } 
if ($d->status_order == "Confirmed") {
	echo "<td>
<form action='ManifestOrderpengisianatm/print' method='GET'  style='display: inline;'>
<input name='ref_order' type='hidden' value='$d->ref_order'>
<button class='btn btn-block btn-primary btn-sm' title='Print'><i class='fa fa-print'></i></button>
</form>
</td>
<td>
	<button type='button' class='btn btn-block btn-primary btn-sm' title='Edit Route'
		onclick='manifest_edit(this, \"$d->ref_order\")'>
		<i class='fa fa-edit'></i>
	</button>
</td>";
} 
}else{
echo "<td>	
<form action='ManifestOrderpengisianatm/cancel' method='GET' onsubmit='return confirmCancel(event, this)' style='display: inline;'>
<input name='mesin_id' type='hidden' value='$d->ref_order'>
<button class='btn btn-block btn-danger btn-sm' title='Cancel'><i class='fa fa-times'>Cancel</i></button>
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







<div class="modal" id="manifest_pengisian_atm">
					<div class="modal-dialog">
						<div class="modal-content">

							<!-- Header Modal -->
							<div class="modal-header">
								<h4 class="modal-title">Tambah Manifest Order Pengisian ATM</h4>
								<button type="button" class="close" data-dismiss="modal" id="dismiss">&times;</button>
							</div>
							<form action='<?= base_url("ManifestOrderpengisianatm/addManifest") ?>' id='submitForm'
								method='POST'>

								<input type='hidden' name='add' value='true'>
								<div class="modal-body">
									<table class='search-m' style='width:100%'>
										<!-- <tr>
											<td style='width:40%' class='bg'> <b> Ref Mnf Order: </b> </td>
											<td> <input name='ref_mnf_order' id='ref_mnf_order' type='text'
													style='width:100%' value="<?= $lastref ?>" readonly>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Ref Order: </b> </td>
											<td> <input name='ref_order' id='ref_order' type='' style='width:100%'
													readonly></td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Depot ID: </b> </td>
											<td> <input name='depot_id' id='depot_id' type='' style='width:100%'
													readonly></td>
										</tr> -->
										<!-- <tr>
											<td style='width:40%' class='bg'> <b> Ref Order: </b> </td>
											<td> <input name='ref_order' id='ref_order' type='' style='width:100%'
													readonly></td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> TID: </b> </td>
											<td> <input name='mesin_id' id='mesin_id' type='' style='width:100%'
													readonly></td>
										</tr> -->
										<tr>
											<td style='width:40%' class='bg'> <b> Ref Order: </b> </td>
											<td>
												 <!-- <input name='ref_atm' id='ref_atm' type='' style='width:100%'
													readonly> -->
												<textarea name='ref_order'  id='ref_order' type='text' style='width:100%' readonly></textarea>
												</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Depot ID: </b> </td>
											<td> <input name='depot_id' id='depot_id' type='' value='<?php echo $this->session->userdata('depot_atm');?>' style='width:100%' readonly
													></td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> Tanggal: </b> </td>
											<td> <input name='tanggal' type='text' value="<?php echo DATE('Y-m-d'); ?>"
													style='width:100%' readonly></td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> Jenis Order: </b> </td>
											<td> <input name='jenis_order' id='jenis_order' type='text' value=''
													style='width:100%' readonly>
											</td>
										</tr>

											<tr>
										<td style='width:40%' class='bg'><b>Route :</b></td>
										<td>
										<select  name='route' id='route' onchange="updateRoute();" style='width:100%'>
										<option value="Pilih Route">Pilih Route</option>
										<?php if (!empty($table_data_route)): ?>
										<?php foreach ($table_data_route as $item): 

										?>
										<option value="<?php echo $item->route_name; ?>"  
											data-pegawai="<?php echo $item->custody; ?>"
											data-pegawai2="<?php echo $item->custody2; ?>"
											data-driver="<?php echo $item->driver; ?>"
											data-security="<?php echo $item->security; ?>"
											data-kta="<?php echo $item->nip_security; ?>"
											data-kendaraan="<?php echo $item->kendaraan; ?>"
											>
										<?php echo $item->route_name; ?>
										</option>
										<?php endforeach; ?>
										<?php else: ?>
										<option value="">No pickups available</option>
										<?php endif; ?>
										</select>

										</td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> Pegawai: </b> </td>
											<td> <input name='pegawai' id='pegawai' type='text'  style='width:100%' readonly>
											</td>
										</tr>
										<tr>
										<td style='width:40%' class='bg'> <b> Pegawai 2: </b> </td>
										<td> <input name='pegawai2' id='pegawai2' type='text' style='width:100%' readonly>
										</td>
									</tr>
										<!--
										<tr>
											<td style='width:40%' class='bg'> <b> Driver: </b> </td>
											<td> <input name='driver' id='driver' type='text'  style='width:100%' readonly>
											</td>
										</tr>-->

										<tr>
											<td style='width:40%' class='bg'> <b> Security: </b> </td>
											<td> <input name='security' id='security' type='text'  style='width:100%' readonly>
											</td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> No. KTA: </b> </td>
											<td> <input name='no_kta' id='no_kta' type='text'  style='width:100%' readonly>
											</td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> Jenis Kendaraan: </b> </td>
											<td> <input name='jenis_kendaraan' id='jenis_kendaraan' type='text'  style='width:100%' readonly>
											</td>
										</tr>

										<tr>
											<td style='width:40%' class='bg'> <b> Nomor Surat: </b> </td>
											<td> <input name='nomor_surat' id='nomor_surat' type='text'  style='width:100%' >
											</td>
										</tr>

										<!-- <tr>
											<td style='width:40%' class='bg'> <b> Pegawai: </b> </td>
											<td>
												<select name='pegawai' id='pegawai' style='width:100%' onchange="valManifestPegawai();">
													<option value='Pilih Pegawai'>Pilih Pegawai</option>
													<?php foreach ($pegawai as $key => $value) {
														$nm = $value->nama;
														$arr = (array) $value;
														unset($arr['image_data']);
														unset($arr['image_iden']);
														$val = json_encode((object) $arr);
														?>
														<option value='<?= $val ?>'><?= $nm ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
										<tr id="driverCol">
											<td style='width:40%' class='bg'> <b> Driver: </b> </td>
											<td>
												<select name='driver' id='driver' style='width:100%' onchange="valManifestDriver();" >
													<option value='Pilih Driver'>Pilih Driver</option>
													<?php foreach ($driver as $key => $value) {
														$nm = $value->nama;
														$arr = (array) $value;
														unset($arr['image_data']);
														unset($arr['image_iden']);
														$val = json_encode((object) $arr);
														?>
														<option value='<?= $val ?>'><?= $nm ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
										<tr id="driverCol2">
											<td style='width:40%' class='bg'> <b> Driver: </b> </td>
											<td> <input name='driver2' id='driver2' type='text'  style='width:100%'
													readonly>
											</td>
										</tr>
										<tr hidden>
											<td style='width:40%' class='bg'> <b> SIM Driver: </b> </td>
											<td> <input name='sim_driver' id='sim_driver' type='text'  style='width:100%'
													readonly>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> Security: </b> </td>
											<td> <input name='security' id='security' type='text' value='' onchange='valManifestSecurity();' style='width:100%'
													required>
											</td>
										</tr>
										<tr>
											<td style='width:40%' class='bg'> <b> No KTA: </b> </td>
											<td> <input name='no_kta' id='no_kta' type='text' value='' style='width:100%' required>
											</td>
										</tr>
										<tr id="kendaraanCol">
											<td style='width:40%' class='bg'> <b> Jenis Kendaraan: </b> </td>
											<td>
												<select name='jenis_kendaraan' id='jenis_kendaraan' style='width:100%' onchange='valManifestKendaraan();' >
													<option value='Pilih Kendaraan'>Pilih Kendaraan</option>
													<?php foreach ($kendaraan as $key => $value) {
														$nm = $value->jenis_kendaraan . " - " . $value->tahun_kendaraan . " - " . $value->no_polisi;
														$arr = (array) $value;
														unset($arr['image_kendaraan']);
														// unset($arr['image_iden']);
														$val = json_encode((object) $arr);
														?>
														<option value='<?= $val ?>'><?= $nm ?></option>
													<?php } ?>
												</select>
											</td>
										</tr>
										<tr id="kendaraanCol2">
											<td style='width:40%' class='bg'> <b> Jenis Kendaraan: </b> </td>
											<td> <input name='jenis_kendaraan2' id='jenis_kendaraan2' type='text' style='width:100%'
													readonly>
											</td>
										</tr> -->
										<!-- <tr id="no_polisiCol2">
											<td style='width:40%' class='bg'> <b> No Polisi: </b> </td>
											<td> <input name='no_polisi2' id='no_polisi2' type='text' style='width:100%'
													readonly>
											</td>
										</tr> -->
									</table>


									<script>
										// function addUser() {
										// 	document.getElementById('submitForm').submit();
										// }
									</script>
								</div>
								<div class="modal-footer" style="margin: 20px;">
									<button class="btn btn-block btn-success btn-sm" type="submit">
										<i class="fa fa-save mx-1"></i> Save
									</button>
								</div>
							</form>
						</div>
					</div>


				



</main>



<div class="modal-footer">


</div>

</div>
</div>
</div>

<!-- <style>
  #printmanifest {
    border-collapse: collapse; /* Agar border tabel dan sel menyatu */
    width: 100%;
  }
  </style> -->

<div class="modal" id="printmanifest" >
					<div class="modal-dialog">
						<div class="modal-content" id="printmanifestcontent" >

							<!-- Header Modal -->
							<div class="modal-header">
								Print
								<button type="button" class="close" data-dismiss="modal" id="dismissprint">&times;</button>
								 
							</div>

								<input type='hidden' name='add' value='true'>
								<div class="modal-body">
									<head>
								<meta charset="UTF-8">
								<meta name="viewport" content="width=device-width, initial-scale=1.0">
								<title>Surat Pengantar</title>
								<style>
									body {
										font-family: Arial, sans-serif;
									}
									.container {
										width: 80%;
										margin: 0 auto;
									}
									.surat-header {
										text-align: center;
									}
									.surat-header h2 {
										margin: 0;
									}
									.surat-content {
										margin-top: 0px;
										text-align: left;
									}
									.surat-footer {
										margin-top: 0px;
										text-align: right;
									}
								</style>
							</head>
							<body>
								<table border="2">
										<tr><td>
								<div class="container" style="width:100%">
									<!-- Surat Header -->
									
									<div class="surat-header">
										<h6>SURAT TUGAS PENGISIAN ATM</h6>
										<p>Nomor Surat: <?= $ref_order ?></p>
									</div>

									<!-- Isi Surat -->
									<div class="surat-content">
										<p>Yang bertanda tangan dibawah ini :</p>
										<p>
										<table>
											<tr>
												<td>Nama</td><td>:</td><td><select name='pegawai' id='pegawai' onchange="valManifest();">
													<option value=''>Pilih Pegawai</option>
													<?php foreach ($pegawai as $key => $value) {
														$nm = $value->nama;
														$arr = (array) $value;
														unset($arr['image_data']);
														unset($arr['image_iden']);
														$val = json_encode((object) $arr);
														?>
														<option value='<?= $val ?>'><?= $nm ?></option>
													<?php } ?>
												    </select></td>
								           </tr>
										   <tr>
												<td>NIP</td><td>:</td><td><? ?></td>
								           </tr>
										   <tr>
												<td>Jabatan</td><td>:</td><td><? ?></td>
								           </tr>
										</table>
										</p>
										<p>Dengan ini memberikan tugas kepada : </p>
										<p>
											
										<table>
											<tr>
												<td>Nama</td><td>:</td><td><?= $pegawai_p ?></td><td>&nbsp;&nbsp;</td><td>
												<td>Nama</td><td>:</td><td><?= $driver_p ?></td><td>&nbsp;&nbsp;</td><td>
								           </tr>
										   <tr>
												<td>NIP</td><td>:</td><td><?= $nip_pegawai ?></td><td>&nbsp;&nbsp;</td><td>
												<td>NIP</td><td>:</td><td><?= $nip_pegawai ?></td><td>&nbsp;&nbsp;</td><td>
								           </tr>
										   <tr>
												<td>Jabatan</td><td>:</td><td>Custodian</td><td>&nbsp;&nbsp;</td><td>
												<td>Jabatan</td><td>:</td><td>Driver</td><td>&nbsp;&nbsp;</td><td>
								           </tr>
										</table>
										</p>
										<p>Untuk bertindak atas nama. <b>PT. Usaha Garda Arta</b> melakukan penarikan uang tunai ke
											Cabang Pooling/Sentra Kas [Alamat Sentra Kas], pada tanggal <?php
																										setlocale(LC_TIME, 'id_ID', 'id_ID.UTF-8'); // Mengatur lokal bahasa Indonesia
																										echo strftime("%d %B %Y");
																										?>  dengan detail ID
											sebagai berikut :
										</p>
										<p>
											<style>
												#detailpegawai {
													border-collapse: collapse; /* Agar border tabel dan sel menyatu */
													width: 100%;
												}

												 #detailpegawai td {
													border: 1px solid black; /* Menambahkan border pada setiap sel */
													text-align: center;
												}

												</style>
										<table border="1" id="detailpegawai" style="width:100%;">
											<tr>
												<td>Nama</td><td>Foto</td><td>KTP</td>
								           </tr>
										   <tr>
												<td><?= $pegawai_p ?></td><td>-</td><td>-</td>
								           </tr>
										    <tr>
												<td><?= $driver_p ?></td><td>-</td><td>-</td>
								           </tr>
										</table>
										</p>
										<p>
											Keterangan lain:
										<table>
											<tr>
												<td>Security</td><td>:</td><td><?= $security ?></td>
								           </tr>
										   <tr>
												<td>No. KTA</td><td>:</td><td></td>
								           </tr>
										   <tr>
												<td>No Mobil</td><td>:</td><td><? ?></td>
								           </tr>
										   <tr>
												<td>Jenis Mobil</td><td>:</td><td><?= $jenis_kendaraan ?></td>
								           </tr>
										</table>
										</p>

										<p>Surat tugas ini akan berakhir dengan sendirinya apabila telah selesai melaksanakan tugas
											tersebut di atas.
										</p>
									</div>

									<!-- Surat Footer -->
									<div class="surat-footer">
										<p>Jakarta, <?php
													setlocale(LC_TIME, 'id_ID', 'id_ID.UTF-8'); // Mengatur lokal bahasa Indonesia
													echo strftime("%d %B %Y");
													?></p>
										<p>PT Bank Mandiri (Persero) Tbk</p>
										<p>Cabang ...........</p>
										<p>
										
										
									</p>
									</div>
									<div>
										<style>
												 #footer1 td {
													text-align: center;
												}

												</style>
										<table id="footer1">
											<tr><td>Penerima Tugas</td>
											    <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
												</td>
												<td>Pemberi Tugas</td>
										   </tr>
										   <tr><td></td>
											    <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
												</td>
												<td></td>
										   </tr>
										   <tr>
											   <td>
												   (<select name='pegawai' id='pegawai' onchange="valManifest();">
													<option value=''>Pilih Pegawai</option>
													<?php foreach ($pegawai as $key => $value) {
														$nm = $value->nama;
														$arr = (array) $value;
														unset($arr['image_data']);
														unset($arr['image_iden']);
														$val = json_encode((object) $arr);
														?>
														<option value='<?= $val ?>'><?= $nm ?></option>
													<?php } ?>
												    </select>)
											 </td>
											    <td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
												</td>
												<td>
													(<select name='pegawai' id='pegawai' onchange="valManifest();">
													<option value=''>Pilih Pegawai</option>
													<?php foreach ($pegawai as $key => $value) {
														$nm = $value->nama;
														$arr = (array) $value;
														unset($arr['image_data']);
														unset($arr['image_iden']);
														$val = json_encode((object) $arr);
														?>
														<option value='<?= $val ?>'><?= $nm ?></option>
													<?php } ?>
												    </select>)
												</td>
										   </tr>
										
										</table>
									</div>
									
								</div>
								</td>
								</tr>
								</table>
							</body>
								</div>
								<div class="modal-footer" style="margin: 20px;">
									<button class="btn btn-block btn-primary btn-sm" onclick="printModal()">
										<i class="fa fa-print mx-1"></i> Print
									</button>
								</div>
						</div>
					</div>


				



</main>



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
$("#dismiss").on("click", function () {
	$('#manifest_pengisian_atm').modal().hide();
});
$("#dismissprint").on("click", function () {
	$('#printmanifest').modal().hide();
});
function manifest_add(th) {
		var tr = $(th).closest('tr').parent().closest('tr');
		var rowdt = [];
		tr.find('td').each(function () {
			rowdt.push($(this).html())
		});
		console.log(rowdt[2]);
var selectedMachineIds = [];
$('.selectItem:checked').each(function() {
	selectedMachineIds.push($(this).val());
});
$('#ref_order').val(selectedMachineIds);
//$('#depot_id').val(rowdt[0]);
$('#jenis_order').val("ORDER PENGISIAN ATM");
$('#manifest_pengisian_atm').show();
}

function manifest_edit(th) {
		var tr = $(th).closest('tr').parent().closest('tr');
		var rowdt = [];
		tr.find('td').each(function () {
			rowdt.push($(this).html())
		});
		console.log(rowdt[2]);
var selectedMachineIds = [];
$('.selectItem:checked').each(function() {
	selectedMachineIds.push($(this).val());
});
$('#ref_order').val(selectedMachineIds);
//$('#depot_id').val(rowdt[0]);
$('#jenis_order').val("ORDER PENGISIAN ATM");
$('#manifest_pengisian_atm').show();
}

function print(th) {
			// var tr = $(th).closest('tr').parent().closest('tr');
			// var rowdt = [];
			// tr.find('td').each(function () {
			// 	rowdt.push($(this).html())
			// });
			// console.log(rowdt[2]);
			// $('#ref_order').val(rowdt[2]);
			// $('#depot_id').val(rowdt[0]);
			// $('#jenis_order').val("ORDER PENGISIAN ATM");
			$('#printmanifest').show();
}

// Fungsi untuk mencetak konten modal
function printModal() {
  //  var printContent = document.getElementById('printmanifest'); // Ambil modal
    var printContent = document.getElementById('printmanifestcontent'); // Ambil modal
    var printWindow = window.open('', '', 'height=600,width=800'); // Buka jendela print
    
    // Tulis HTML yang ingin dicetak
    printWindow.document.write('<html><head><title>Print Surat Tugas</title>');
    printWindow.document.write('<style> body { font-family: Arial, sans-serif; } </style>');
    printWindow.document.write('</head><body>');
    printWindow.document.write(printContent.innerHTML); // Masukkan konten modal
    printWindow.document.write('</body></html>');
    
    // Tunggu sampai dokumen selesai dimuat, kemudian panggil print()
    printWindow.document.close();
    printWindow.print();
}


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

var tableData = <?= json_encode($table_datamanifest) ?>;
$('#driverCol2').hide();
$('#kendaraanCol2').hide();
// function valManifest() {
// 		// Mengambil data dari PHP yang sudah dijadikan JSON
// 		var tableData = <?= json_encode($table_datamanifest) ?>;

// 		//alert(tableData);

// 		// Mengambil nilai input dari user
// 		const peg = $('#pegawai').val();
// 		if (peg) {
// 			const pegObj = JSON.parse(peg);  // Mengurai string JSON menjadi objek JavaScript
// 			var peg2 = pegObj.nama;
// 		}
// 		const dri = $('#driver').val();
// 		if (dri) {
// 			const driObj = JSON.parse(dri);  // Mengurai string JSON menjadi objek JavaScript
// 			var dri2 = driObj.nama;
// 		//	alert(dri2);
// 		} 
// 		const sec = $('#security').val();

// 		// var isExists = tableData.some(
// 		// 	item => 
// 		// 	item.pegawai    === peg2 &&
// 		// 	item.driver     === dri2 
// 		// 	);

// 		// Check if pegawai and driver are not the same
// 		var isNotSame = tableData.some(
// 			item => 
// 			// item.pegawai !== peg2 &&
// 			// item.driver !== dri2
// 		);
	

// 		if (isNotSame) {
// 			Swal.fire({
// 				title: "Validasi gagal",
// 				text: "Pegawai, Driver, Security dan Kendaraan harus sama!",
// 				icon: "warning",
// 				confirmButtonText: "Close",
// 			}).then((result) => {
// 			if (result.isConfirmed) {
// 					document.getElementById('pegawai').value = ""; 
// 					document.getElementById('driver').value = ""; 
// 					document.getElementById('security').value = ""; 
// 					document.getElementById('kendaraan').value = ""; 
					
// 			} else {
// 				return false;
// 			}
// 			});
// 		}
// 	}


function valManifestPegawai() {
  const peg = $('#pegawai').val();
  let peg2 = "";
  if (peg) {
    const pegObj = JSON.parse(peg);
    peg2 = pegObj.nama;
  }

  // Jika nilai kosong, tidak perlu validasi
  if (!peg) {
    return;
  }

  // Jika tableData kosong, lewati validasi
  if (!tableData || tableData.length === 0) {
    return; // Lewati validasi tanpa menampilkan pesan
  }

  // Cari data pegawai di tableData
  const pegawaiData = tableData.find(item => item.pegawai === peg2);

  // Jika pegawai tidak ditemukan di tableData, validasi tidak aktif
  if (!pegawaiData) {
	    $('#driverCol').show();
		$('#driverCol2').hide();
		$('#driver').val('');
		$('#security').val('');
		$('#no_kta').val('');
		$('#jenis_kendaraan').val('');
		$('#kendaraanCol').show();
		$('#kendaraanCol2').hide();
    return;
  }

  // Jika pegawai ditemukan, isi otomatis driver, security, dan kendaraan
   
  if (pegawaiData) {
    $('#driver2').val(pegawaiData.driver);
	if (driver2 !== null) {
		 $('#driverCol').hide();
		 $('#driverCol2').show();
	}
    $('#sim_driver').val(pegawaiData.sim_driver);
	 $('#security').val(pegawaiData.security);
	$('#no_kta').val(pegawaiData.no_kta);
//    $('#jenis_kendaraan').val(JSON.stringify({ jenis_kendaraan: pegawaiData.jenis_kendaraan }));
	$('#jenis_kendaraan2').val(pegawaiData.jenis_kendaraan);
	$('#no_polisi2').val(pegawaiData.no_polisi);
		if (jenis_kendaraan !== null) {
			$('#kendaraanCol').hide();
			$('#kendaraanCol2').show();
			
		}
  }
}

function valManifestDriver() {
  const dri = $('#driver').val();
  let dri2 = "";
  if (dri) {
    const driObj = JSON.parse(dri);
    dri2 = driObj.nama;
  }

   if (!dri) {
    return;
  }

  // Jika tableData kosong, lewati validasi
  if (!tableData || tableData.length === 0) {
    return; // Lewati validasi tanpa menampilkan pesan
  }
  
  const isExist = tableData.some(item =>
    item.driver === dri2 
  );
  if (isExist) {
    Swal.fire({
      title: "Validasi gagal",
      text: "Data yang diinput tidak sesuai dengan data yang ada di tabel!",
      icon: "warning",
      confirmButtonText: "Close",
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('driver').value = "";
      } else {
        return false;
      }
    });
  }
}

function valManifestKendaraan() {
  const ken = $('#jenis_kendaraan').val();
  let ken2 = "";
  if (ken) {
    const kenObj = JSON.parse(ken);
    ken2 = kenObj.jenis_kendaraan;
  }

   if (!ken) {
    return;
  }

  // Jika tableData kosong, lewati validasi
  if (!tableData || tableData.length === 0) {
    return; // Lewati validasi tanpa menampilkan pesan
  }

  const isExist = tableData.some(item =>
    item.jenis_kendaraan === ken2 
  );
  if (isExist) {
    Swal.fire({
      title: "Validasi gagal",
      text: "Data yang diinput tidak sesuai dengan data yang ada di tabel!",
      icon: "warning",
      confirmButtonText: "Close",
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('jenis_kendaraan').value = "";
      } else {
        return false;
      }
    });
  }
}

function valManifestSecurity() {
  //const sec = $('#security').val();
  const sec = document.getElementById('security').value.trim();

  // Jika nilai kosong, tidak perlu validasi
  if (!sec) {
    return;
  }

  // Jika tableData kosong, lewati validasi
  if (!tableData || tableData.length === 0) {
    return; // Lewati validasi tanpa menampilkan pesan
  }

  const isExist = tableData.some(item =>
    item.security === sec 
  );
  if (isExist) {
    Swal.fire({
      title: "Validasi gagal",
      text: "Data yang diinput tidak sesuai dengan data yang ada di tabel!",
      icon: "warning",
      confirmButtonText: "Close",
    }).then((result) => {
      if (result.isConfirmed) {
        document.getElementById('security').value = "";
      } else {
        return false;
      }
    });
  }
}


</script>
<script>
$(document).ready(function() {
// Klik pada checkbox Select All
$('#selectAllTable').on('click', function(event) {
	event.stopPropagation();  // Mencegah pengurutan kolom
	// Cek apakah checkbox Select All dicentang atau tidak
	var isChecked = $(this).prop('checked');
	$('.selectItem').prop('checked', isChecked);
});

});

function updateRoute() {
		var select = document.getElementById('route');
		var pegawaiInput = document.getElementById('pegawai');
		var pegawai2Input = document.getElementById('pegawai2');
		//var driverInput = document.getElementById('driver');
		var securityInput = document.getElementById('security');
		var no_ktaInput = document.getElementById('no_kta');
		var kendaraanInput = document.getElementById('jenis_kendaraan');
		var selectedOption = select.options[select.selectedIndex];
		pegawaiInput.value = selectedOption.getAttribute('data-pegawai');
		pegawai2Input.value = selectedOption.getAttribute('data-pegawai2');
		//driverInput.value = selectedOption.getAttribute('data-driver');
		securityInput.value = selectedOption.getAttribute('data-security');
		no_ktaInput.value = selectedOption.getAttribute('data-kta');
		kendaraanInput.value = selectedOption.getAttribute('data-kendaraan');
	}

function filterNomorSurat() {
		//	alert('masuk');
		var selectedRoute = document.getElementById("routest").value;
		var dropdown = document.getElementById("numbersurat");
		
		// Disable jika belum memilih route
    document.getElementById("btnPrint").disabled = (selectedRoute === "Pilih Route" || route === "");

		// kosongkan isi dropdown
		dropdown.innerHTML = "<option>Pilih Surat</option>";

		// Ambil data nomor_surat dari PHP (di-encode ke JS)
		var data = <?php echo json_encode($table_data_numbersurat); ?>;

		data.forEach(function(item){
			if(item.route === selectedRoute){
				var opt = document.createElement("option");
				opt.value = item.nomor_surat;
				opt.text = item.nomor_surat;
				dropdown.appendChild(opt);
			}
		});

		// Jika tidak ada hasil
		if(dropdown.options.length === 1){
			dropdown.innerHTML = "<option>Tidak ada surat</option>";
		}
	}
</script>
<?php if($this->session->flashdata('swal')): ?>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<script>
Swal.fire({
    title: "<?= $this->session->flashdata('swal')['title']; ?>",
    text: "<?= $this->session->flashdata('swal')['text']; ?>",
    icon: "<?= $this->session->flashdata('swal')['icon']; ?>",
    confirmButtonText: 'OK'
});
</script>
<?php endif; ?>


</body>
