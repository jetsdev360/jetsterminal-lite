<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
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
$dt = json_decode($cetak);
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
							<h2 class="display-6 mb-0"> Print Manifest Pengisian ATM</h2>
						</div>
						<div class="d-flex gap-2">
							<form action='' method='post'>
								<!-- <button class="btn btn-block btn-success btn-sm" type="submit">
<i class="fa fa-check"></i> Submit
</button> -->
								<!-- <button class='btn btn-block btn-primary btn-sm' title='Print Details' onclick='print(this)'>
		<i class='fa fa-print'></i>Print</button> -->
								<button class="btn btn-block btn-primary btn-sm" onclick="printModal()">
									<i class="fa fa-print mx-1"></i> Print
								</button>

								<button class="btn btn-block btn-secondary btn-sm" type="button"
									onclick="history.back()">
									<i class="fa fa-arrow-left"></i> Back
								</button>
						</div>
					</div>
				</div>
				<div class="card-body p-2">
				</div>
				<?php
				$tanggal;
				$due_date;
				$ref_order;
				$ref_mnf_order;
				$pegawai_p;
				$pegawai_p1;
				$pegawai_p2;
				$nominal_order;
				$nominal_setuju;
				$nama_depo;
				$nippegawai_p;
				$nippegawai_p1;
				$nippegawai_p2;
				$jabatanpegawai_p;
				$jabatanpegawai_p1;
				$jabatanpegawai_p2;
				$fotopegawai_p;
				$fotopegawai_p1;
				$fotopegawai_p2;
				$fotoidenpegawai_p;
				$fotoidenpegawai_p1;
				$fotoidenpegawai_p2;
				$no_kartu_identitas_pegawai_p;
				$no_kartu_identitas_pegawai_p1;
				$no_kartu_identitas_pegawai_p2;
				$driver_p;
				$nipdriver_p;
				$jabatandriver_p;
				$fotodriver_p;
				$no_kartu_identitas_driver_p;
				$fotoidendriver_p;
				$security;
				$no_kta;
				$jenis_kendaraan;
				$no_polisi;
				$sentra_kas;
				$nama_supervisor;
				$nip_supervisor;
				$jabatan_supervisor;
				$foto_supervisor;
				$foto_iden_supervisor;
				$no_kartu_identitas_supervisor;
				foreach ($table_data as $d) {
					$tanggal = $d->tanggal;
					$due_date = $d->due_date;
					$ref_order = $d->ref_order;
					$ref_mnf_order = $d->ref_mnf_order;
					$pegawai_p = $d->pegawai;
					$pegawai_p1 = $d->pegawai1;
					$pegawai_p2 = $d->pegawai2;
					$nominal_order = $d->nominal_order;
					$nominal_setuju = $d->nominal_setuju;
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

				}
				?>
				<table border="2" style="width:70%" id="printprint">
					<tr>
						<td>

							<head>
								<meta charset="UTF-8">
								<meta name="viewport" content="width=device-width, initial-scale=1.0">
								<title>Surat Pengantar</title>
								<style>
									body {
										font-family: Arial, sans-serif;
									}

									.container {
										width: 100%;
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

								<div class="container">
									<!-- Surat Header -->

									<div class="surat-header">
										<h6>SURAT TUGAS PENGISIAN ATM</h6>
										<p>Reff Order: <?= $ref_order ?></p>
									</div>

									<!-- Isi Surat -->
									<div class="surat-content">
										<p>Yang bertanda tangan dibawah ini :</p>
										<p>
										<table>
											<tr>
												<td>Nama</td>
												<td>:</td>
												<td><?= $nama_supervisor ?>
												</td>
											</tr>
											<tr>
												<td>NIP</td>
												<td>:</td>
												<td><?= $nip_supervisor ?></td>
											</tr>
											<tr>
												<td>Jabatan</td>
												<td>:</td>
												<td><?= $jabatan_supervisor ?></td>
											</tr>
										</table>
										</p>
										<p>Dengan ini memberikan tugas kepada : </p>
										<p>

										<table>
											<tr>
												<td>Nama</td>
												<td>:</td>
												<td><?= $pegawai_p1 ?></td>
												<td>&nbsp;&nbsp;</td>
												<td>
												<td>Nama</td>
												<td>:</td>
												<!-- <td><?= $pegawai_p2 ?></td> -->
												<td><?php echo ($pegawai_p2 !== null && $pegawai_p2 !== '' ? htmlspecialchars($pegawai_p2) : '-'); ?></td>
												<td>&nbsp;&nbsp;</td>
												<td>
											</tr>
											<tr>
												<td>NIP</td>
												<td>:</td>
												<td><?= $nippegawai_p1 ?></td>
												<td>&nbsp;&nbsp;</td>
												<td>
												<td>NIP</td>
												<td>:</td>
												<!-- <td><?= $nippegawai_p2 ?></td> -->
												<td><?php echo ($nippegawai_p2 !== null && $nippegawai_p2 !== '' ? htmlspecialchars($nippegawai_p2) : '-'); ?></td>
												<td>&nbsp;&nbsp;</td>
												<td>
											</tr>
											<tr>
												<td>Jabatan</td>
												<td>:</td>
												<td>Custodian</td>
												<td>&nbsp;&nbsp;</td>
												<td>
												<td>Jabatan</td>
												<td>:</td>
												<!-- <td>Custodian</td> -->
												<td><?php echo ($pegawai_p2 !== null && $pegawai_p2 !== '' ? 'Custodian' : '-'); ?></td>
												<td>&nbsp;&nbsp;</td>
												<td>
											</tr>
										</table>
										</p>
										<p>Untuk bertindak atas nama <b><?= $nama_depo ?></b> melakukan pengisian uang
											tunai sebesar <b>Rp.<?= number_format($nominal_order, 0, ',', '.') ?> </b>ke
											Cashpoint <?= $sentra_kas ?>, pada tanggal <?php
											  setlocale(LC_TIME, 'id_ID', 'id_ID.UTF-8'); // Mengatur lokal bahasa Indonesia
											  echo strftime("%d %B %Y");
											  ?> dengan detail ID
											sebagai berikut :
										</p>
										<p>
											<style>
												#detailpegawai {
													border-collapse: collapse;
													/* Agar border tabel dan sel menyatu */
													width: 100%;
												}

												#detailpegawai td {
													border: 1px solid black;
													/* Menambahkan border pada setiap sel */
													text-align: center;
												}
											</style>
										<table border="1" id="detailpegawai" style="width:100%;">
											<tr>
												<td>Nama</td>
												<td>Foto</td>
												<td>KTP</td>
											</tr>
											<tr>
												<td><?= $pegawai_p1 ?></td>
												<td>
													<img src="<?php echo base_url('upload/pegawai/' . $no_kartu_identitas_pegawai_p1 . "/" . $fotopegawai_p1); ?>"
														alt="Image" style="width: 80px; height: 50px;">
												</td>
												<td>
													<img src="<?php echo base_url('upload/pegawai/' . $no_kartu_identitas_pegawai_p1 . "/" . $fotoidenpegawai_p1); ?>"
														alt="Image" style="width: 80px; height: 50px;">
												</td>
											</tr>
											<?php if ($pegawai_p2 !== null && $pegawai_p2 !== ''): ?>
											<tr>
												<td><?= $pegawai_p2 ?></td>
												<td>
													<img src="<?php echo base_url('upload/pegawai/' . $no_kartu_identitas_pegawai_p2 . "/" . $fotopegawai_p2); ?>"
														alt="Image" style="width: 80px; height: 50px;">
												</td>
												<td>
													<img src="<?php echo base_url('upload/pegawai/' . $no_kartu_identitas_pegawai_p2 . "/" . $fotoidenpegawai_p2); ?>"
														alt="Image" style="width: 80px; height: 50px;">
												</td>
											</tr>
											<?php endif; ?>
										</table>
										</p>
										<p>
											Keterangan lain:
										<table>
											<tr>
												<td>Security</td>
												<td>:</td>
												<td><?= $security ?></td>
											</tr>
											<tr>
												<td>No. KTA</td>
												<td>:</td>
												<td><?= $no_kta ?></td>
											</tr>
											<tr>
												<td>No Mobil</td>
												<td>:</td>
												<td><?= $no_polisi ?></td>
											</tr>
											<tr>
												<td>Jenis Mobil</td>
												<td>:</td>
												<td><?= $jenis_kendaraan ?></td>
											</tr>
										</table>
										</p>

										<p>Surat tugas ini akan berakhir dengan sendirinya apabila telah selesai
											melaksanakan tugas
											tersebut di atas.
										</p>
									</div>

									<!-- Surat Footer -->
									<div class="surat-footer">
										<p>Jakarta, <?php
										setlocale(LC_TIME, 'id_ID', 'id_ID.UTF-8'); // Mengatur lokal bahasa Indonesia
										echo strftime("%d %B %Y");
										?></p>
										<p>PT Bank Tabungan Negara (Persero) Tbk</p>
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
											<tr>
												<td>Penerima Tugas</td>
												<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
												</td>
												<td>Pemberi Tugas</td>
											</tr>
											<tr>
												<td></td>
												<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
												</td>
												<td></td>
											</tr>
											<tr>
												<td> <?= $pegawai_p ?> </td>
												<td>&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
													&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;
												</td>
												<td>
													<?= $nama_supervisor ?>
												</td>
											</tr>

										</table>
									</div>

								</div>


							</body>
						</td>
					</tr>
				</table>
				</form>
			</div>
	</main>
	<script>
		function printModal() {
			//  var printContent = document.getElementById('printmanifest'); // Ambil modal
			var printContent = document.getElementById('printprint'); // Ambil modal
			var printWindow = window.open('', '', 'height=600,width=800'); // Buka jendela print

			// Tulis HTML yang ingin dicetak
			printWindow.document.write('<html><head><title>Print Surat</title>');
			// printWindow.document.write('<style> body { font-family: Arial, sans-serif; } </style>');
			// printWindow.document.write('</head><body>');
			printWindow.document.write(printContent.innerHTML); // Masukkan konten modal
			//  printWindow.document.write('</body></html>');

			// Tunggu sampai dokumen selesai dimuat, kemudian panggil print()
			printWindow.document.close();
			printWindow.print();
		}
	</script>
	</body>