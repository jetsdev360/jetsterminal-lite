<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>


<style>
	table.search-m {
		border-spacing: 3px;
	}

	table.search-m td.bg {
		font-family: tahoma;
		font-size: 12px;
		padding: 0.3em;
		background-color: #e8ecef;
		color: #2f4052;
		border: 4px solid white;
	}

	table.search-m td {
		font-family: tahoma;
		font-size: 12px;
		/* text-align: center; */
		vertical-align: middle !important;
		/* padding: 0.5rem !important; */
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

	table.search td {
		font-family: tahoma;
		font-size: 12px;
		text-align: center;
		vertical-align: middle !important;
		padding: 0.5rem !important;
	}

	table.search td div {
		width: 100%;
		text-align: right;
	}

	table.search th {
		font-family: tahoma;
		font-size: 12px;
		font-weight: bold;
		text-align: center !important;
	}
</style>
<?php


$dta = [];
$posisi = $this->session->userdata('posisi');
$status_ps = $this->session->userdata('status_ps');
$kd_depo = $this->session->userdata('kd_depo');

?>
<div id="layoutDrawer_content">
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Approval Cash Delivery </h2>
						</div>
						<div class="d-flex gap-2">
							 
						</div>
					</div>
					<!-- <div class="card-body p-4"> </div> -->
					<?php

						if ($_SERVER['REQUEST_METHOD'] === 'POST') {
							$_SESSION['tanggal'] = $_POST['tanggal'] ?? '';
						}
						// Ambil nilai dari session untuk form
						$tanggal = $_SESSION['tanggal'] ?? '';
						?>					
							
					<form action="" method="POST" target="" enctype="multipart/form-data">
							<input name='Search'  type='hidden' value='true'></input>
									<input hidden="true" name='tanggal' id='tanggal'  type='date' style='width:100%' value="<?php echo htmlspecialchars($tanggal); ?>">
								<br>
									<input class='btn btn-block btn-info btn-sm' name='submit' type='submit' style='width: 15%' value="Historical Data"></input>
								<br><br>
						</form>
					<table id="datatablesSimple" class="search">
						<thead>
							<tr>
								<th>ORDER DATE</th>
								<th>REFF ORDER</th>
								<th>CCY</th>
								<th>TYPE</th>
								<th>DENOMINASI</th>
								<th>LEMBAR</th>
								<th>NOMINAL</th>
								<th>TOTAL ORDER</th>
								<th>STATUS</th>
								<th>
									<center>ACTION<center>
								</th>
							</tr>
						</thead>
						<tbody>
							<?php $dta = [];

						   
 
							foreach ($table_data as $key => $value) {
								$dta[$value->ref_order][] = $value;
							}
							foreach ($dta as $key => $val) {
                                $today = date('Y-m-d');
								if ($val[0]->status_order =='Ordered' || $val[0]->status_order =='Approved' || $val[0]->status_order =='Confirmed' ) {
									// if ($val[0]->tanggal == $today) {
									
								
								$ref_order = base64url_encode($key);
								echo "<tr>        <td>" . $val[0]->tanggal . "</td>
								<td>$key</td>";
								$denom = "";
								$lembar = "";
								$cur = "";
								$typ = "";
								$nominal = "";
								$total = 0;
								foreach ($val as $key2 => $value) {
									$denom .= number_format($value->denom, 0, ",", ".") . "<br>";
									$stat = true;
									$lembar .= number_format($value->lembar, 0, ",", ".") . "<br>";
									$cur .= $value->currency . "<br>";
									$strr = str_replace("Notes", "LEMBAR", $value->type);
									$strr = str_replace("Coin", "KOIN", $strr);
									$typ .= $strr . "<br>";
									$nominal .= number_format($value->nominal, 0, ",", ".") . "<br>";
									$total += $value->nominal;
								}
								$total = number_format($total, 0, ",", ".");
								echo "
								<td>$cur</td>
								<td>$typ</td>
								<td><div>$denom<div></td>
								<td><div>$lembar<div></td>
								<td><div>$nominal<div></td>
								<td><div><strong>$total<strong><div></td>
								<td>" . $val[0]->status_order . "</td>
								<td><center>
								<table>
								<tr>";
								// $rss = true;
								// if($posisi == "KANCAKO" && $val[0]->kode_depo !=""){
								// 	$rss = false;
								// }
								if ($status_ps == "SUPERVISOR") {
									if ($val[0]->status == 1 ) {
										echo "
										<td>
											<form action='approve/0' method='POST' onsubmit='return cancelOrder(event, this)' style='display: inline;'>
											<input name='ref_order' type='hidden' value='$ref_order'>
											<button class='btn btn-block btn-danger btn-sm' title='Cancel'>
											<i class='fa fa-times'></i></button></form>
										</td>
											<td>
												<form action='editKeluar' method='POST' onsubmit='return confirmApprove(event, this)' style='display: inline;'>
													<input name='ref_order' type='hidden' value='$ref_order'>
													<button class='btn btn-block btn-primary btn-sm' title='Approval'><i class='fa fa-check'>
													</i></button
												</form>
											</td>";
									} else if ($val[0]->status == 2) {
										echo "
										<td>
											<form action='approve/1' method='POST' onsubmit='return confirmCancel(event, this)' style='display: inline;'>
											<input name='ref_order' type='hidden' value='$ref_order'>
											<button class='btn btn-block btn-danger btn-sm' title='Cancel'>
											<i class='fa fa-times'></i></button></form>
										</td>";
									}
								}
								echo "
								<td><form></form><form action='" . base_url('OrderManagementCD/view') . "' method='POST' onsubmit='' style='display: inline;'>
								<input name='ref_order' type='hidden' value='$ref_order'>
								<button class='btn btn-block btn-success btn-sm' title='Detail'>
								<i class='fa fa-eye'></i></button></form>
								</td>
								</tr>
								</table>
								</center>
								</td>
								</tr>";
							}
							}
							// }
							 ?>
						</tbody>
					</table>
					
				</div>
	</main>





	<script type="text/javascript">
		function confirmDelete(e, form) {
			e.preventDefault();
			Swal.fire({
				title: "Are You Sure Want to Delete This?",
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
				title: "Are You Sure Want to Approve This?",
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
		function confirmCancel(e, form) {
			e.preventDefault();
			Swal.fire({
				title: "Are You Sure Want to Cancel This?",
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
        // JavaScript to set current date as the default value
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('order_date').value = today;
        });
    </script>



	</body>
