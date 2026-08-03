<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<style>
table.search
{
    border-spacing: 3px;
}
table.search td.bg
{
    font-family:tahoma;
    font-size:12px;
    padding:0.3em;
    background-color:#e8ecef;
    color: #2f4052;
    border:4px solid white;
}
td
{
    font-family:tahoma;
    font-size:12px;
}
th
{
    font-family:tahoma;
    font-size:12px;
    font-weight:bold;
}
</style>
<?php
$dt = json_decode($cetak);
$table_data = (!empty($dt) && isset($dt->data)) ? $dt->data : [];

$dtdetail = json_decode($detail);
$table_datadetail = (!empty($dtdetail) && isset($dtdetail->data)) ? $dtdetail->data : [];

// kalau dua2nya kosong -> tampilkan pesan error
if (empty($table_data) && empty($table_datadetail)) {
    echo "<div style='padding:10px; background:#ffe0e0; color:#a00; border:1px solid #a00; margin:10px 0;'>
            Data tidak ditemukan atau gagal diambil dari API.
          </div>";
    return; // stop render halaman supaya tidak lanjut ke bagian bawah
}
?>



<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0"> Print Surat Tugas</h2>
</div>
<div class="d-flex gap-2">
<button class="btn btn-block btn-primary btn-sm" onclick="printModal()"><i class="fa fa-print mx-1"></i> Print</button>
<button class="btn btn-block btn-secondary btn-sm" type="button" onclick="history.back()"><i class="fa fa-arrow-left"></i> Back</button>
<form action='' method='post'>                   

		
</div>
</div>
</div>
<div class="card-body p-2">
</div>
<?php
// Default supaya tidak undefined
$tanggal = "";
$due_date = "";
$ref_order = "";
$ref_mnf_order = "";
$pegawai_p = "";
$pegawai_p1 = "";
$pegawai_p2 = "";
$nominal_order = "";
#$nominal_setuju;
$nama_depo = "";
$nippegawai_p = "";
$nippegawai_p1 = "";
$nippegawai_p2 = "";
$jabatanpegawai_p = "";
$jabatanpegawai_p1 = "";
$jabatanpegawai_p2 = "";
$fotopegawai_p = "";
$fotopegawai_p1 = "";
$fotopegawai_p2 = "";
$fotoidenpegawai_p = "";
$fotoidenpegawai_p1 = "";
$fotoidenpegawai_p2 = "";
$no_kartu_identitas_pegawai_p = "";
$no_kartu_identitas_pegawai_p1 = "";
$no_kartu_identitas_pegawai_p2 = "";
$driver_p = "";
$nipdriver_p = "";
$jabatandriver_p = "";
$fotodriver_p = "";
$fotoidendriver_p = "";
$no_kartu_identitas_driver_p = "";
$security = "";
$no_kta = "";
$jenis_kendaraan = "";
$no_polisi = "";
$sentra_kas = "";
$nama_supervisor = "";
$nip_supervisor = "";
$jabatan_supervisor = "";
$foto_supervisor = "";
$foto_iden_supervisor = "";
$no_kartu_identitas_supervisor = "";
$nomor_surat = "";

// Isi dengan data dari API kalau ada
foreach ($table_data as $d) {
    $tanggal = $d->tanggal;
    $due_date = $d->due_date;
    $ref_order = $d->ref_order;
    $ref_mnf_order = $d->ref_mnf_order;
    $pegawai_p = $d->pegawai;
	$pegawai_p1 = $d->pegawai1;
	$pegawai_p2 = $d->pegawai2;
    $nominal_order = $d->nominal_order;
    #$nominal_setuju = $d->nominal_setuju;
    $nama_depo = $d->nama_depo;
    $nippegawai_p = $d->nip_pegawai;
	$nippegawai_p1 = $d->nip_pegawai1;
	$nippegawai_p2 = $d->nip_pegawai2;
    $jabatanpegawai_p = $d->jabatan_pegawai;
	$jabatanpegawai_p1 = $d->jabatan_pegawai1;
	$jabatanpegawai_p2 = $d->jabatan_pegawai2;
    $fotopegawai_p = $d->foto_pegawai;
	$fotopegawai_p1 = $d->foto_pegawai1;
	$fotopegawai_p2 = $d->foto_pegawai2;
    $fotoidenpegawai_p = $d->foto_iden_pegawai;
	$fotoidenpegawai_p1 = $d->foto_iden_pegawai1;
	$fotoidenpegawai_p2 = $d->foto_iden_pegawai2;
    $no_kartu_identitas_pegawai_p = $d->no_kartu_identitas_pegawai;
	$no_kartu_identitas_pegawai_p1 = $d->no_kartu_identitas_pegawai1;
	$no_kartu_identitas_pegawai_p2 = $d->no_kartu_identitas_pegawai2;
    $driver_p = $d->driver;
    $nipdriver_p = $d->nip_driver;
    $jabatandriver_p = $d->jabatan_driver;
    $fotodriver_p = $d->foto_driver;
    $fotoidendriver_p = $d->foto_iden_driver;
    $no_kartu_identitas_driver_p = $d->no_kartu_identitas_driver;
    $security = $d->security;
    $no_kta = $d->no_kta;
    $jenis_kendaraan = $d->jenis_kendaraan;
    $no_polisi = $d->no_polisi;
    $sentra_kas = $d->sentra_kas;
    $nama_supervisor = $d->nama_supervisor;
    $nip_supervisor = $d->nip_supervisor;
    $jabatan_supervisor = $d->jabatan_supervisor;
    $foto_supervisor = $d->foto_supervisor;
    $foto_iden_supervisor = $d->foto_iden_supervisor;
    $no_kartu_identitas_supervisor = $d->no_kartu_identitas_supervisor;
	$nomor_surat = $d->nomor_surat;
}
?>

<?php 
$denom;
								$kualias;
								$emisi;
								$lembar;
								$cur;
								$nominal_order;
$dta = [];
							foreach ($table_datadetail as $key => $value) {
								$dta[$value->ref_order][] = $value;
							}
							foreach ($dta as $key => $val) {

								
								#$ref_order = base64url_encode($key);
								
								$denom = "";
								$kualias = "";
								$emisi = "";
								$lembar = "";
								$cur = "";
								$nominal_order = "";
								$total_setuju = 0;
								foreach ($val as $key2 => $value) {
									$todate = false;
									$value->due_date == date('Y-m-d');
										$todate = true;
									// $total_setuju = array_reduce($val, function ($i, $obj) {
									// 	return $i += $obj->nominal_setuju;
									// });
									// $total_setuju = number_format($total_setuju, 0, ",", ".");
									// if ($value->nominal_setuju == "0") {
									// 	continue;
									// }
									$stat = true;
									if (!isset($value->nominal_setuju))
										$stat = false;
									else if (!is_numeric($value->nominal_setuju))
										$stat = false;
									else if (intval($value->nominal_setuju) == 0)
										$stat = false;
									$denom .= number_format($value->denom, 0, ",", ".") . "<br>";
									#$kualias .= $value->kualitas . "<br>";
									#$emisi .= $value->emisi . "<br>";
									$lembar .= number_format($value->lembar, 0, ",", ".") . "<br>";
									$cur .= $value->mata_uang . "<br>";
								#	$nominal .= number_format($value->nominal_order, 0, ",", ".") . "<br>";
								}
							} ?>								
<table border="2" style="width:70%" id="printprint">
    <tr>
        <td>
            <div class="container">
                <!-- Surat Header -->
                <div class="surat-header" style="text-align:center">
                    <h6><b>SURAT TUGAS</b></h6>
                    <p><b> <?= $nomor_surat ?></b></p>
                </div>

                <!-- Isi Surat -->
                <div class="surat-content" style="margin-top:0;text-align:left;margin-left:auto;margin-right:auto">
                    <p>Ditugaskan Kepada :</p>
                    <table>
                        <tr>
                            <td>
                                <table>
                                    <tr>
                                        <td>1.</td>
                                        <td rowspan="3">
                                            <img src="<?php echo base_url('upload/pegawai/'.$no_kartu_identitas_pegawai_p1."/" . $fotopegawai_p1); ?>" 
                                                 alt="Image" style="width: 80px; height: 50px;">
                                        </td>
                                        <td>Nama</td>
                                        <td>:</td>
                                        <td><b><?= $pegawai_p1 ?></b></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td>NPP</td>
                                        <td>:</td>
                                        <td><b><?= $nippegawai_p1 ?></b></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td>Jabatan</td>
                                        <td>:</td>
                                        <td><b>CUSTODY 1</b></td>
                                    </tr>
                                </table>
                            </td>
                            <td style="width:30px"></td>			
							<?php if (!empty($pegawai_p2)) : ?>
                            <td>
                                <table>
                                    <tr>
                                        <td>2.</td>
                                        <td rowspan="3">
                                             <img src="<?php echo base_url('upload/pegawai/'.$no_kartu_identitas_pegawai_p2."/" . $fotopegawai_p2); ?>" 
                                                 alt="Image" style="width: 80px; height: 50px;">
                                        </td>
                                        <td>Nama</td>
                                        <td>:</td>
                                        <td><b><?= $pegawai_p2 ?></b></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td>NPP</td>
                                        <td>:</td>
                                        <td><b><?= $nippegawai_p2 ?></b></td>
                                    </tr>
                                    <tr>
                                        <td></td>
                                        <td>Jabatan</td>
                                        <td>:</td>
                                        <td><b>CUSTODY 2</b></td>
                                    </tr>
                                </table>
                            </td>
							<?php endif; ?>
                        </tr>
                    </table>	
					<br>
					<br>

                    <p>
                        <table>
                            <tr>
                                <td>Nama</td><td>:</td><td><?= $security ?></td>
                            </tr>
                            <tr>
                                <td>KTA</td><td>:</td><td><?= $no_kta ?></td>
                            </tr>
                            <tr>
                                <td>Jabatan</td><td>:</td><td><?= 'Security' ?></td>
                            </tr>
                        </table>
                    </p>
                    
                    <p>
                        Untuk melakukan pengisian ATM dari <b><?= $nama_depo ?></b>, 
                        <!--<b><?= $sentra_kas ?></b>,-->
						SPPU Nomor <b><?= $nomor_surat ?> </b>
                        tanggal <b><?php setlocale(LC_TIME, 'id_ID', 'id_ID.UTF-8'); echo strftime("%d %B %Y");?> </b>
						sebagai berikut : 
						<br>
						<br>
						<!-- <table style="width:100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size:14px;">
							<thead>
								<tr style="background:#f2f2f2; text-align:center;">
									<th style="border:1px solid #000; padding:6px;">TID</th>
									<th style="border:1px solid #000; padding:6px;">REF ORDER</th>
									<th style="border:1px solid #000; padding:6px;">LOKASI</th>
									<th style="border:1px solid #000; padding:6px;">CURRENCY</th>
									<th style="border:1px solid #000; padding:6px;">DENOM</th>
									<th style="border:1px solid #000; padding:6px;">LEMBAR</th>
									<th style="border:1px solid #000; padding:6px;">NOMINAL</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$grand_total = 0;

								foreach($table_data as $m): 
									$total = 0;

									// Ambil detail berdasarkan ref_order
									$details = array_filter($table_datadetail, function($d) use ($m) {
										return $d->ref_order == $m->ref_order;
									});

									$firstRow = true;
									foreach($details as $d){
										echo '<tr style="text-align:center;">';
										if($firstRow){
											echo '
												<td style="border:1px solid #000; padding:6px;">'.$m->tid.'</td>
												<td style="border:1px solid #000; padding:6px;">'.$m->ref_order.'</td>
												<td style="border:1px solid #000; padding:6px;">'.$m->nama.'</td>';
											$firstRow = false;
										} else {
											echo '
												<td style="border:1px solid #000; padding:6px;"></td>
												<td style="border:1px solid #000; padding:6px;"></td>
												<td style="border:1px solid #000; padding:6px;"></td>';
										}

										echo '
											<td style="border:1px solid #000; padding:6px;">'.$d->mata_uang.'</td>
											<td style="border:1px solid #000; padding:6px; text-align:right;">'.$d->denom.'</td>
											<td style="border:1px solid #000; padding:6px; text-align:right;">'.$d->lembar.'</td>
											<td style="border:1px solid #000; padding:6px; text-align:right;">'.number_format($d->nominal_order,0,",",".").'</td>
										</tr>';

										$total += $d->nominal_order;
									}

									// Cetak TOTAL per Ref_Order
									echo '<tr style="background:#f9f9f9; font-weight:bold;">
											<td colspan="6" style="border:1px solid #000; padding:6px; text-align:right;">TOTAL</td>
											<td style="border:1px solid #000; padding:6px; text-align:right;">'.number_format($total,0,",",".").'</td>
										</tr>';
									$grand_total += $total;
								endforeach;

								// GRAND TOTAL
								echo '<tr style="background:#d1c4e9; font-weight:bold;">
										<td colspan="6" style="border:1px solid #000; padding:6px; text-align:right;">GRAND TOTAL</td>
										<td style="border:1px solid #000; padding:6px; text-align:right;">'.number_format($grand_total,0,",",".").'</td>
									</tr>';
								?>
							</tbody>
						</table> -->

						<table style="width:100%; border-collapse: collapse; font-family: Arial, sans-serif; font-size:14px;">
							<thead>
								<tr style="background:#f2f2f2; text-align:center;">
									<th style="border:1px solid #000; padding:6px;">TID</th>
									<th style="border:1px solid #000; padding:6px;">REF ORDER</th>
									<th style="border:1px solid #000; padding:6px;">LOKASI</th>
									<th style="border:1px solid #000; padding:6px;">CURRENCY</th>
									<th style="border:1px solid #000; padding:6px;">DENOM</th>
									<th style="border:1px solid #000; padding:6px;">LEMBAR</th>
									<th style="border:1px solid #000; padding:6px;">NOMINAL</th>
								</tr>
							</thead>
							<tbody>
								<?php 
								$grand_total = 0;

								foreach($table_data as $m): 
									$total = 0;

									// Ambil detail berdasarkan ref_order
									$details = array_filter($table_datadetail, function($d) use ($m) {
										return $d->ref_order == $m->ref_order;
									});

									$firstRow = true;
									foreach($details as $d){
										echo '<tr style="text-align:center;">';
										if($firstRow){
											echo '
												<td style="border:1px solid #000; padding:6px;">'.$m->tid.'</td>
												<td style="border:1px solid #000; padding:6px;">'.$m->ref_order.'</td>
												<td style="border:1px solid #000; padding:6px;">'.$m->nama.'</td>';
											$firstRow = false;
										} else {
											echo '
												<td style="border:1px solid #000; padding:6px;"></td>
												<td style="border:1px solid #000; padding:6px;"></td>
												<td style="border:1px solid #000; padding:6px;"></td>';
										}

										echo '
											<td style="border:1px solid #000; padding:6px;">'.$d->mata_uang.'</td>
											<td style="border:1px solid #000; padding:6px; text-align:right;">'.$d->denom.'</td>
											<td style="border:1px solid #000; padding:6px; text-align:right;">
												'.($d->lembar_setuju == 0 ? $d->lembar : $d->lembar_setuju).'
											</td>

											<td style="border:1px solid #000; padding:6px; text-align:right;">'.number_format($d->nominal_setuju,0,",",".").'</td>
										</tr>';

										$total += $d->nominal_setuju;
									}

									// Cetak TOTAL per Ref_Order
									// echo '<tr style="background:#f9f9f9; font-weight:bold;">
									// 		<td colspan="6" style="border:1px solid #000; padding:6px; text-align:right;">TOTAL</td>
									// 		<td style="border:1px solid #000; padding:6px; text-align:right;">'.number_format($total,0,",",".").'</td>
									// 	</tr>';
									$grand_total += $total;
								endforeach;

								// GRAND TOTAL
								echo '<tr style="background:#d1c4e9; font-weight:bold;">
										<td colspan="6" style="border:1px solid #000; padding:6px; text-align:right;">TOTAL</td>
										<td style="border:1px solid #000; padding:6px; text-align:right;">'.number_format($grand_total,0,",",".").'</td>
									</tr>';
								?>
							</tbody>
						</table>
															
						<br>



                        dengan menggunakan :
                        <br><br>
                        Jenis Kendaraan : <b><?= $jenis_kendaraan ?></b><br>
                        Nomor Polisi&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;: <b><?= $no_polisi ?></b>.
                    </p>
                    
                    <p>Demikian surat tugas ini agar dapat dipergunakan sebagaimana mestinya.</p>
                </div>

                <!-- Surat Footer -->
                <div>
                    <table style="width:100%; text-align:center;">
                        <tr>
                            <td>Jakarta, <?php echo strftime("%d %B %Y"); ?></td>
                            <td></td>
                            <td>Mengetahui,<br>Petugas/Kasir</td>
                        </tr>
                        <tr>
                            <td style="height:50px"></td>
                            <td></td>
                            <td></td>
                        </tr>
                        <tr>
                            <td><?= $pegawai_p ?></td>
                            <td></td>
                            <td><?= $nama_supervisor ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </td>
    </tr>
</table>
    
</form>
</div>
</main>   
<script>
	function printModal() {
    var printContent = document.getElementById('printprint').innerHTML;
    var printWindow = window.open('', '', 'height=600,width=800');

    printWindow.document.write('<html><head><title>Print Surat</title>');
    printWindow.document.write(`
        <style>
            @page {
                size: A4;
                margin: 20mm;
            }
            body {
                font-family: Arial, sans-serif;
                font-size: 12px;
                color: #000;
                background: #fff;
            }
            h6, p, table {
                margin: 0;
                padding: 0;
            }
            .surat-header h6 {
                font-size: 16px;
                margin-bottom: 4px;
            }
            table {
                border-collapse: collapse;
                width: 100%;
            }
            table td, table th {
                padding: 4px;
                vertical-align: top;
            }
            img {
                border: 1px solid #000;
            }
            /* Hilangkan tombol/element non-print */
            .no-print {
                display: none !important;
            }
        </style>
    `);
    printWindow.document.write('</head><body>');
    printWindow.document.write(printContent);
    printWindow.document.write('</body></html>');
    
    printWindow.document.close();
    printWindow.focus();
    printWindow.print();
    printWindow.close();
}


	</script>
 </body>
