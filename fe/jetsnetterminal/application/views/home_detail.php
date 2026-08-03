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
	text-align:center;
}
#datatablesSimple thead th { text-align:center !important; }
#datatablesSimple tbody td { text-align:center !important; }
#datatablesSimple tbody td div{ text-align:right !important; }

</style>
</style>

<div id="layoutDrawer_content">
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Dashboard Detail Pengisian ATM</h2>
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
								<th>TID</th>
								<th>ORDER DATE</th>
								<th>DUE DATE</th>
								<th>REF ORDER</th>
								<th>DENOMINASI</th>
								<th>NOMINAL ORDER</th>
								<th>NOMINAL DISETUJUI</th>
								<th>STATUS ORDER</th>
							</tr>
						</thead>
						<tbody>
							<?php 
							$dta = [];
							foreach ($table_data as $key => $value) {
								$dta[$value->id][] = $value;
							}
							// var_dump($table_data);
							// exit;
							foreach ($dta as $key => $val) {
								$ref_order = base64url_encode($key);
								
								echo "<tr>
								<td>" . $val[0]->Mesin_Id . "</td>
								<td>" . $val[0]->Order_Date . "</td>
								<td>" . $val[0]->Due_date . "</td>
								<td>" . $val[0]->Ref_Order . "</td>";
								$denom = "";
								$lembar = "";
								$cur = "";
								$typ = "";
								$nominal_order = "";
								$nominal_setuju = "";
								$total = 0;
								foreach ($val as $key2 => $value) {
									$denom .= number_format($value->Denom, 0, ",", ".") . "<br>";
									$stat = true;
									$nominal_order .= number_format($value->Nominal_Order, 0, ",", ".") . "<br>";
									$nominal_setuju .= number_format($value->Nominal_Setuju, 0, ",", ".") . "<br>";
								}
								$status_order = $val[0]->Sts_Manifest;
								if ($val[0]->Status_Order == "ORDERED" || $val[0]->Status_Order == "APPROVED" || $val[0]->Status_Order == "RECEIVED" || $val[0]->Status_Order == "CONFIRMED" ) {
									$status_order = $val[0]->Status_Order;
								}
								
								if($status_order == "IN TRANSIT"){
									$status_order = "In Transit (Check Out)";
								}
								elseif($status_order == "CLOSED"){
									
									$status_order = "Check In Base";
								}
								else{
									$status_order = $val[0]->Status_Order;
								}
								echo "
								<td><div>$denom</div></td>
								<td><div>$nominal_order</div></td>
								<td><div>$nominal_setuju</div></td>
								<td>" . $status_order . "</td>
								";
							}
								?>
							</table>
						
	</main>
