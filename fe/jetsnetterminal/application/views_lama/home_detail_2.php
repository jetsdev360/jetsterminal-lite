<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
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

<div id="layoutDrawer_content">
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Dashboard Detail Alokasi Uang Tunai</h2>
						</div>
						<div class="d-flex gap-2">
							<form action='' method='post'>                   
								<button class="btn btn-block btn-secondary btn-sm" type="button" onclick="history.back()">
									<i class="fa fa-arrow-left"></i> Back
								</button>            
							</form>
						</div>
					</div>
				</div>
						<div class="card-body p-2">
							<table class="search" id="datatablesSimple">
								<!-- <thead>
									<tr>
										<th>ORDER DATE</th>
										<th>DUE DATE</th>
										<th>REFF ORDER</th>
										<th>STATUS</th>
									</tr>
								</thead>
								<tbody>
									<?php 
									// $dta = [];
									// foreach ($table_data as $key => $value) {
									// 	$dta[$value->ref_order][] = $value;
									// }
									// foreach ($dta as $key => $val) {
									// 	echo "<tr>        <td>" . $val[0]->tanggal . "</td>
									// 	<td>" . $val[0]->due_date . "</td>
									// 	<td>$key</td>";
									// 	$status_order = "";
									// 	if ($val[0]->status_order == "Open") {
									// 		$status_order = "Manifest";
									// 	}else{
									// 		$status_order = $val[0]->status_order;
									// 	}
									// 	echo "
										
									// 	<td>" . $status_order . "</td>
									// 	";
									// }
									?>
								</tbody> -->
								<thead>
							<tr>
								<th>ORDER DATE</th>
								<th>REF ORDER</th>
								<th>CCY</th>
								<!-- <th>TYPE</th> -->
								<th>DENOMINASI</th>
								<!-- <th>LEMBAR</th> -->
								<!-- <th>NOMINAL</th> -->
								<th>TOTAL</th>
								<th>ALOKASI</th>
								<!-- <th>STATUS ORDER</th> -->
							</tr>
						</thead>
						<tbody>
							<?php 
							$dta = [];
							foreach ($table_data as $key => $value) {
								$dta[$value->Ref_ATM][] = $value;
							}
							// var_dump($table_data);
							// exit;
							foreach ($dta as $key => $val) {
								$ref_order = base64url_encode($key);
								
								echo "<tr>
								<td>" . $val[0]->Tanggal . "</td>
								<td>" . $val[0]->Ref_ATM . "</td>
								<td>" . $val[0]->CRNCY_ID . "</td>
								";
								$denom = "";
								$lembar = "";
								$cur = "";
								$typ = "";
								$total_amount = "";
								$alokasi_amount = "";
								foreach ($val as $key2 => $value) {
									$denom .= number_format($value->Denom_Id, 0, ",", ".") . "<br>";
									$stat = true;
									$total_amount .= number_format($value->TOTAL_AMOUNT, 0, ",", ".") . "<br>";
									$alokasi_amount .= number_format($value->Alokasi, 0, ",", ".") . "<br>";
								}
								// $status_order = 'APPROVED';
								// $status_order = $val[0]->Status_Order;
								// if ($val[0]->Sts_Terima == "1" || $val[0]->Sts_Terima == "2" ) {
								// 	$status_order = $val[0]->Sts_Terima == "2" ? "Terima Order" :  "Manifest"; 
								// }
								
								// if($status_order == "IN TRANSIT"){
								// 	$status_order = "In Transit (Check Out)";
								// }
								// elseif($status_order == "CLOSED"){
									
								// 	$status_order = "Check In Base";
								// }
								// if($status_order == ""){
								// 	$status_order = "wkwkwk";
								// }
								// else{
								// 	$status_order = "";
								// }
								echo "
								<td><div>$denom<div></td>
								<td><div>$total_amount<div></td>
								<td><div>$alokasi_amount<div></td>
								";
							}
								?>
							</table>
						
	</main>
