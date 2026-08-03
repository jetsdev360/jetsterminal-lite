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
		text-align: center !important;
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

	$posisi = $this->session->userdata('posisi');
	$posisi = strtolower($posisi);
	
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
              <!--
			<?php if (strtolower($posisi) == "depo" && strtolower($status_ps) == "supervisor" || strtolower($posisi) == "cabang" && strtolower($status_ps) == "supervisor" || strtolower($posisi) == "non_rcom" && strtolower($status_ps) == "supervisor"): ?>
				<button id="submitButtonApproveSPR" class='btn btn-block btn-success btn-sm'  title='Approve Selected'>Approve Selected<i class='fa fa-check'></i></button>
				<button id="submitButtonRejectSPR" class='btn btn-block btn-danger btn-sm'  title='Reject Selected'>Reject Selected<i class='fa fa-times'></i></button>
			<?php else: ?>
				<button id="submitButtonApprove" class='btn btn-block btn-success btn-sm'  title='Approve Selected'>Approve Selected<i class='fa fa-check'></i></button>
				<button id="submitButtonReject" class='btn btn-block btn-danger btn-sm'  title='Reject Selected'>Reject Selected<i class='fa fa-times'></i></button>
			<?php endif; ?>
			-->
			
		    <?php 
			$posisi_clean = strtolower(trim($posisi));
			$status_clean = strtolower($status_ps);
			?>

			<?php if ($posisi_clean == "jalin"): ?>
				<!-- Hidden semua tombol -->
				
			<?php elseif (
				($posisi_clean == "depo" && $status_clean == "supervisor") ||
				($posisi_clean == "cabang" && $status_clean == "supervisor") ||
				($posisi_clean == "non_rcom" && $status_clean == "supervisor")
			): ?>
				
				<button id="submitButtonApproveSPR" class='btn btn-block btn-success btn-sm' title='Approve Selected'>
					Approve Selected <i class='fa fa-check'></i>
				</button>
				<button id="submitButtonRejectSPR" class='btn btn-block btn-danger btn-sm' title='Reject Selected'>
					Reject Selected <i class='fa fa-times'></i>
				</button>

			<?php else: ?>
				
				<button id="submitButtonApprove" class='btn btn-block btn-success btn-sm' title='Approve Selected'>
					Approve Selected <i class='fa fa-check'></i>
				</button>
				<button id="submitButtonReject" class='btn btn-block btn-danger btn-sm' title='Reject Selected'>
					Reject Selected <i class='fa fa-times'></i>
				</button>

			<?php endif; ?>

			<?php
			if (isset($_POST['selected_machines'])) {
				$selectedMachines = $_POST['selected_machines']; 

				// Process the selected machine IDs (e.g., update database, perform actions)
				foreach ($selectedMachines as $mesinId) {
					// ... your logic here ...
				}
			}

			?>
						</div>

					</div>
				</div>
			<div class="card-body p-2">
		</div>
              </div>

		<table id="datatablesSimple">
			<thead>
				<tr>
					<th><input type="checkbox" id="selectAllTable"></th> 
					<th>TID</th>
					<th>REF ORDER</th>
					<th>DUE DATE</th>
					<th>DENOMINASI</th>
					<th>REKOMENDASI</th> 
					<th>NOMINAL ORDER</th>  
					<th>NOMINAL DISETUJUI</th>  
					
					
					<th>STATUS</th>
					<th>KATEGORI</th> 
					<th>REFERENSI</th>
					<!-- <?php 
					if ($posisi == "bank" || $posisi == "kancako" || $posisi == "depo" || $posisi == "cabang" ||  $posisi == "cabang_pooling" ||  $posisi == "rcom"){
						echo "<th>REFERENSI</th>";
					}
					?>  -->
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
		//	if ($d->status_order == "" && strtolower($posisi) == "pjpur" && strtolower($status_ps) == "supervisor" && $d->depot_id == $depot  
		//	|| $d->status_order == "Ordered" && (strtolower($posisi) == "depo" 
		//	|| strtolower($posisi) == "bank" || strtolower($posisi) == "kancako" || strtolower($posisi) == "cabang_pooling" || strtolower($posisi) == "cabang" || strtolower($posisi) == "non_rcom"  ) && strtolower($status_ps) == "supervisor" ) 
		
		if (
				(
					$d->status_order == "" 
					&& strtolower($posisi) == "pjpur" 
					&& strtolower($status_ps) == "supervisor" 
					&& $d->depot_id == $depot
				)
				||
				(
					$d->status_order == "Ordered" 
					&& (
						strtolower($posisi) == "depo" 
						|| strtolower($posisi) == "bank" 
						|| strtolower($posisi) == "kancako" 
						|| strtolower($posisi) == "cabang_pooling" 
						|| strtolower($posisi) == "cabang" 
						|| strtolower($posisi) == "non_rcom"
					) 
					&& strtolower($status_ps) == "supervisor"
				)
				
			)

		{
		// Menambahkan nilai nominal_order ke total_nominal_order
			$total_nominal_order += $d->nominal_order;
			$total_nominal_setuju += $d->nominal_setuju;
			echo "<tr> ";   
			echo "<td><input type='checkbox' class='selectItem' name='selected[]' value='$d->ref_order' data-lembar='$d->lembar'></td>";
			echo "
			<td>$d->mesin_id</td>
			<td>$d->ref_order</td>
			<td>$d->Due_date</td>
			<td><div>".number_format($d->denom,0,',','.')."</div></td>     
			<td style='text-align: right;'><div>".number_format($d->rekomendasi,0,',','.')."</div></td>
			<td style='text-align: right;'><div>".number_format($d->nominal_order,0,',','.')."</div></td>
			<td style='text-align: right;'><div>".number_format($d->nominal_setuju,0,',','.')."</div></td>
			";
			

			echo "<td>$d->status_order</td>";

			if ($d->order_date == $d->Due_date) {
				echo "<td>Adhoc</td>";
			} else {
				echo "<td>Planned</td>";
			}
			//if (strtolower($posisi) == "bank" || strtolower($posisi) == "kancako" || strtolower($posisi) == "depo"){
				echo "<td>$d->keterangan</td>";
			//}
			

		echo "
		<td>
			<center>
				<table>
				<tr>
				<td> 
				<form action='PersetujuanOrderpengisianatm/view' method='GET' onsubmit='' style='display: inline;'>
				<input name='ref_order' type='hidden' value='$d->ref_order'>
				<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
				</form>
				</td>
				<td> 
					<form action='PersetujuanOrderpengisianatm/edit' method='GET' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
						<input name='ref_order' type='hidden' value='$d->ref_order'>
						<input name='mesin_id' type='hidden' value='$d->mesin_id'>
					<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
				</form>
				</td>
				";
				if (strtolower($posisi) != "depo" || strtolower($posisi) != "cabang") {
	         	echo "
				
				<td>	
				<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
				<input name='delete' type='hidden' value='true'>
				<input name='id' type='hidden' value='$d->id'>
				<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
				</form>
				</td>
				";
				}
				echo "
				</tr>
				</table>
			</center>
		</td>
		</tr>";
		}
		
		if (
				
				(
					strtolower($posisi) == "jalin" 
					&& $d->status_order == "Ordered"
				)
			)

		{
		// Menambahkan nilai nominal_order ke total_nominal_order
			$total_nominal_order += $d->nominal_order;
			$total_nominal_setuju += $d->nominal_setuju;
			echo "<tr> ";   
			echo "<td><input type='checkbox' class='selectItem' name='selected[]' value='$d->ref_order' data-lembar='$d->lembar'></td>";
			echo "
			<td>$d->mesin_id</td>
			<td>$d->ref_order</td>
			<td>$d->Due_date</td>
			<td><div>".number_format($d->denom,0,',','.')."</div></td>     
			<td style='text-align: right;'><div>".number_format($d->rekomendasi,0,',','.')."</div></td>
			<td style='text-align: right;'><div>".number_format($d->nominal_order,0,',','.')."</div></td>
			<td style='text-align: right;'><div>".number_format($d->nominal_setuju,0,',','.')."</div></td>
			";
			

			echo "<td>$d->status_order</td>";

			if ($d->order_date == $d->Due_date) {
				echo "<td>Adhoc</td>";
			} else {
				echo "<td>Planned</td>";
			}
			//if (strtolower($posisi) == "bank" || strtolower($posisi) == "kancako" || strtolower($posisi) == "depo"){
				echo "<td>$d->keterangan</td>";
			//}
			

		echo "
		<td>
			<center>
				<table>
				<tr>
				<td> 
				<form action='PersetujuanOrderpengisianatm/view' method='GET' onsubmit='' style='display: inline;'>
				<input name='ref_order' type='hidden' value='$d->ref_order'>
				<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
				</form>
				</td>
				";
				
				echo "
				</tr>
				</table>
			</center>
		</td>
		</tr>";
		}
	}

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

//	if ($posisi == "bank" || $posisi == "kancako" || $posisi == "depo"){
		echo "<td></td>";
//	}

	echo "
	<td></td> 
	<td></td> 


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
						<div class="d-flex gap-2">
								<button class="float-right" id="btnExport" onclick="fnExcelReport('List Persetujuan Pengisian ATM');"> Export </button>
								<input type="file" id="importFileInput" accept=".xls,.xlsx,application/vnd.ms-excel,application/vnd.openxmlformats-officedocument.spreadsheetml.sheet" style="display:none" />
								<button class="float-right" id="btnImport">Import Referensi</button></div>
						<small class="text-muted d-block mt-1">
							No. Ref Bank harus 19 digit. Export dulu dari sistem, atau di Excel set kolom REFERENSI ke format <b>Text</b> (jangan Number).
						</small>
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
											<?php foreach ($table_data2 as $item): 	?>
												<option value="<?php echo $item->cashpoint_id; ?>" data-denom="<?php echo $item->denom; ?>" data-depot="<?php echo $item->depot_id; ?>">
													<?php echo $item->cashpoint_id; ?> - <?php echo $item->merk; ?> 
												</option>
											<?php endforeach; ?>
										<?php else: ?>
											<option value="">No pickups available</option>
										<?php endif; ?>
									</select>
									
										<?php
												if (!empty($table_data2)) {
												foreach ($table_data2 as $r) {
										echo "<option value=".$r->cashpoint_id.">".$r->merk."</option>";
											}
											}
										?>
																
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


</script>
<script type="text/javascript">
	function confirmDelete(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Anda Yakin Ingin Menghapus Ini?",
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
			title: "Anda Yakin Ingin Merubah Ini?",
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
			title: "Apakah Anda Yakin Ingin Menyetujui yang Dipilih?",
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
			title: "Apakah Anda Yakin Ingin Menolak yang Dipilih?",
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

$(document).ready(function() {
    // Klik pada checkbox Select All
    $('#selectAllTable').on('click', function(event) {
        event.stopPropagation();  // Mencegah pengurutan kolom
        // Cek apakah checkbox Select All dicentang atau tidak
        var isChecked = $(this).prop('checked');
        $('.selectItem').prop('checked', isChecked);
    });

	$('#btnImport').on('click', function() {
        $('#importFileInput').click();
    });

    $('#importFileInput').on('change', function(e) {
        var file = e.target.files[0];
        if (!file) return;

        var ext = file.name.split('.').pop().toLowerCase();
        if (ext !== 'xls' && ext !== 'xlsx') {
            Swal.fire('Error', 'File harus berformat .xls atau .xlsx', 'error');
            return;
        }

        var formData = new FormData();
        formData.append('import_file', file);

        Swal.fire({
            title: 'Uploading...',
            allowOutsideClick: false,
            didOpen: () => {
                Swal.showLoading();
            }
        });

        $.ajax({
            url: 'PersetujuanOrderpengisianatm/importExcel',
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            dataType: 'json',
            success: function(response) {
                Swal.close();
                if (response && response.status === 'success') {
                    var updatedCount = response.updated_rows || 0;
                    var hasWarning = (response.duplicate_referensi && response.duplicate_referensi.length > 0) ||
                                     (response.duplicate_tids && response.duplicate_tids.length > 0) ||
                                     (response.invalid_referensi && response.invalid_referensi.length > 0);
                    if (hasWarning) {
                        var warnMsg = (response.message || 'Terdapat data yang tidak dapat diupdate')
                            .replace(/\n/g, '<br>');
                        Swal.fire({
                            icon: 'warning',
                            title: 'Import selesai dengan peringatan',
                            html: warnMsg +
                                  '<br><br><b>Berhasil update:</b> ' + updatedCount + ' referensi.' +
                                  '<br><small>Data tidak valid / format Number / duplikat tidak diupdate.</small>',
                            width: 640,
                            confirmButtonText: 'OK'
                        }).then(() => {
                            location.reload();
                        });
                    } else {
                        Swal.fire('Success', 'Berhasil update ' + updatedCount + ' referensi', 'success').then(() => {
                            location.reload();
                        });
                    }
                } else {
                    Swal.fire('Error', (response && response.message) ? response.message : 'Upload gagal', 'error');
                }
            },
            error: function(xhr) {
                Swal.close();
                var msg = 'Failed to upload file.';
                try {
                    var err = JSON.parse(xhr.responseText);
                    if (err.message) msg = err.message;
                } catch (e) {}
                Swal.fire('Error', msg, 'error');
            }
        });
        e.target.value = '';
    });

});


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
		var countPengosongan = 0;
        var countOrderBiasa = 0;
        $('.selectItem:checked').each(function() {
            selectedMachineIds.push($(this).val());
			var lembar = $(this).data('lembar');

            if (lembar == 0) {
                countPengosongan++;
            } else {
                countOrderBiasa++;
            }
        });
        var jumlah = selectedMachineIds.length; // hitung jumlah
		
       Swal.fire({
		title: 'Konfirmasi',
	//	text: 'Apakah Anda yakin ingin menyetujui : ' + countOrderBiasa + ' Order Pengisian ATM ' +'dan ' +countPengosongan + ' Order Pengosongan'+ '?',
		text: 'Apakah Anda yakin ingin menyetujui Order yang dipilih ?',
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
				// Panggil controller method admin_online_insert setelah approve berhasil
				//var form = $('<form method="POST" action="PersetujuanOrderpengisianatm/admin_online_insert">');
				//form.append('<input type="hidden" name="ref_order" value="' + selectedMachineIds.join(',') + '">');
				//$('body').append(form);
				//form.submit();
				location.reload(); // Refresh halaman
			},
			error: function(xhr, status, error) {
				console.error('Approve error:', error);
				Swal.fire('Error', 'Terjadi kesalahan saat menyetujui order', 'error');
			}
			});
		}
		});
  });
});
$(document).ready(function() {
    $('#submitButtonApproveSPR').click(function() {
        var selectedMachineIds = [];
		var countPengosongan = 0;
        var countOrderBiasa = 0;
        $('.selectItem:checked').each(function() {
            selectedMachineIds.push($(this).val());
			var lembar = $(this).data('lembar');

            if (lembar == 0) {
                countPengosongan++;
            } else {
                countOrderBiasa++;
            }
        });

       Swal.fire({
		title: 'Konfirmasi',
	//	text: 'Apakah Anda yakin ingin Menyetujui Order yang dipilih?',
	//	text: 'Apakah Anda yakin ingin menyetujui Order yang dipilih: ' + selectedMachineIds + '?',
	text: 'Apakah Anda yakin ingin menyetujui : ' + countOrderBiasa + ' Order Pengisian ATM ' +'dan ' +countPengosongan + ' Order Pengosongan'+ '?',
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
				// Panggil controller method admin_online_insert setelah approve berhasil
				//var form = $('<form method="POST" action="PersetujuanOrderpengisianatm/admin_online_insert">');
				//form.append('<input type="hidden" name="ref_order" value="' + selectedMachineIds.join(',') + '">');
				//$('body').append(form);
				//form.submit();
				location.reload(); // Refresh halaman
			},
			error: function(xhr, status, error) {
				console.error('Approve error:', error);
				Swal.fire('Error', 'Terjadi kesalahan saat menyetujui order', 'error');
			}
			});
		}a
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
</script>


  <!-- SheetJS for Excel Export -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>

	function fnExcelReportCellText(cell) {
		if (typeof cell === 'object' && cell !== null) {
			return String(cell.text || '').trim();
		}
		return String(cell || '').trim();
	}

	function fnExcelReport(fileName) {
		const selectedRefOrders = $('.selectItem:checked').map(function() {
			return String($(this).val() || '').trim();
		}).get().filter(Boolean);

		// Step 1: Get headers
		const headers = Array.from(datatablesSimple.querySelectorAll('thead th')).map(th => th.textContent);

		// Step 2: Get all data rows (including hidden by paging)
		const allData = dataTable.data.data;
		if (!allData || !allData.length) {
			Swal.fire('Info', 'Tidak ada data untuk diexport', 'info');
			return;
		}

		// #region agent log
		fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'4b53eb'},body:JSON.stringify({sessionId:'4b53eb',location:'persetujuanorderpengisianatm.php:fnExcelReport',message:'export_selection_before_filter',data:{selectedCount:selectedRefOrders.length,selectedRefs:selectedRefOrders.slice(0,30),totalRows:allData.length},timestamp:Date.now(),hypothesisId:'H1',runId:'export-fix'})}).catch(function(){});
		// #endregion

		if (!selectedRefOrders.length) {
			Swal.fire('Info', 'Pilih minimal satu baris (centang checkbox) untuk diexport.', 'info');
			return;
		}

		const selectedSet = new Set(selectedRefOrders);
		const filteredData = allData.filter(function(row) {
			const tid = fnExcelReportCellText(row[1]);
			if (tid.toUpperCase() === 'TOTAL') {
				return false;
			}
			const refOrder = fnExcelReportCellText(row[2]);
			return selectedSet.has(refOrder);
		});

		// #region agent log
		fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'4b53eb'},body:JSON.stringify({sessionId:'4b53eb',location:'persetujuanorderpengisianatm.php:fnExcelReport',message:'export_selection_after_filter',data:{filteredCount:filteredData.length,selectedCount:selectedRefOrders.length},timestamp:Date.now(),hypothesisId:'H2',runId:'export-fix'})}).catch(function(){});
		// #endregion

		if (!filteredData.length) {
			Swal.fire('Info', 'Data terpilih tidak ditemukan untuk diexport.', 'info');
			return;
		}

		// Step 3: Convert selected data into an array of objects
		const exportRows = filteredData.map(row => {
			let obj = {};
			row.forEach((cell, index) => {
				if(index == 0 || (headers.length-1) == index){
					return;
				}
				obj[headers[index]] = fnExcelReportCellText(cell);
			});
			return obj;
		});

		if (!exportRows.length || !exportRows[0]) {
			Swal.fire('Info', 'Tidak ada data untuk diexport', 'info');
			return;
		}
		const worksheet = XLSX.utils.json_to_sheet(exportRows);

		// Auto-size columns
		const colWidths = Object.keys(exportRows[0]).map((key, colIndex) => {
			let maxLength = key.length; // Start with header length

			exportRows.forEach(row => {
				const cellValue = row[key];
				if (cellValue) {
					const cellLength = String(cellValue).length;
					if (cellLength > maxLength) {
						maxLength = cellLength;
					}
				}
			});

			return { wch: maxLength + 2 }; // +2 for padding
		});
		worksheet['!cols'] = colWidths;

		// Keep 19-digit bank reference as text (avoid Excel float precision loss)
		(function forceTextColumn(sheet, columnKey, dataRows) {
			if (!sheet['!ref']) return;
			const headers = Object.keys(dataRows[0] || {});
			const colIndex = headers.indexOf(columnKey);
			if (colIndex < 0) return;
			const range = XLSX.utils.decode_range(sheet['!ref']);
			// Header + all data rows as Text (@)
			for (let r = range.s.r; r <= range.e.r; r++) {
				const addr = XLSX.utils.encode_cell({ r: r, c: colIndex });
				if (r === range.s.r) {
					const headerVal = headers[colIndex] || columnKey;
					sheet[addr] = { t: 's', v: headerVal, w: headerVal, z: '@' };
					continue;
				}
				const rowIdx = r - range.s.r - 1;
				const raw = dataRows[rowIdx] && dataRows[rowIdx][columnKey] != null
					? String(dataRows[rowIdx][columnKey]).trim()
					: '';
				sheet[addr] = { t: 's', v: raw, w: raw, z: '@' };
			}
		})(worksheet, 'REFERENSI', exportRows);

		// console.log(worksheet);
		const workbook = XLSX.utils.book_new();
		XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

		const time = moment(new Date()).format(' DD-MM-yyyy HH.mm');

		XLSX.writeFile(workbook, fileName + time +'.xlsx');
	}

</script>


</body>
