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
$dt = json_decode($detail);
$table_data = $dt->data;
// Assuming $existing_layanan is an array containing the existing layanan values
$existing_layanan = explode(",", $table_data[0]->services);
?>

<div id="layoutDrawer_content">
	<?= $this->session->flashdata('message'); ?>
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">CIF Corporate Edit</h2>
						</div>
						<div class="d-flex gap-2">
							<form action='<?= base_url("Cifcorporate/updateData") ?>' method='post'>
								<button class="btn btn-block btn-success btn-sm" type="submit">
									<i class="fa fa-save"></i> Save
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

				<table style='width:800px'>
					<tr>
						<td valign='TOP'>
							<table class='search' style='width:400px'>
								<input name='update' type='hidden' value='true'>


								<tr>
									<td style='width:40%' class='bg'> <b> Corporate Id: </b> </td>
									<td><input name='corporate_id' type='text' style='width:100%'
											value='<?php echo $table_data[0]->corporate_id ?>' readonly> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Corporte Name: </b> </td>
									<td><input name='corporate_name' type='text' style='width:100%'
											value='<?php echo $table_data[0]->corporate_name ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Group id: </b> </td>
									<td><input name='group_id' type='text' style='width:100%'
											value='<?php echo $table_data[0]->group_id ?>' readonly> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Group Name: </b> </td>
									<td><input name='group_name' type='text' style='width:100%'
											value='<?php echo $table_data[0]->name ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Cashpoint Id: </b> </td>
									<td><input name='cashp_id' type='text' style='width:100%'
											value='<?php echo $table_data[0]->cashp_id ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Status Corporate: </b> </td>
									<td><input type="text" name='sts_corporate' style='width:100%'
											value="<?= $table_data[0]->sts_corporate ?>" readonly />
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Cashpoint Name: </b> </td>
									<td><input name='sub_corporate_name' type='text' style='width:100%'
											value='<?php echo $table_data[0]->cashpoint_name ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Contact Name: </b> </td>
									<td><input name='contact_name' type='text' style='width:100%'
											value='<?php echo $table_data[0]->contact_name ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Telepon: </b> </td>
									<td><input name='telepon' type='text' style='width:100%'
											value='<?php echo $table_data[0]->phone ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat1: </b> </td>
									<td><input name='alamat1' type='text' style='width:100%'
											value='<?php echo $table_data[0]->address1 ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat2: </b> </td>
									<td><input name='alamat2' type='text' style='width:100%'
											value='<?php echo $table_data[0]->address2 ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat3: </b> </td>
									<td><input name='alamat3' type='text' style='width:100%'
											value='<?php echo $table_data[0]->address3 ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Email: </b> </td>
									<td><input name='email' type='text' style='width:100%'
											value='<?php echo $table_data[0]->mail ?>'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Layanan: </b> </td>
									<td>
										<label><input type="checkbox" name="layanan[]" value="CASH DELIVERY" <?php echo (in_array("CASH DELIVERY", $existing_layanan)) ? "checked" : ""; ?>>
											CASH DELIVERY</label>
										<label><input type="checkbox" name="layanan[]" value="CASH PICKUP" <?php echo (in_array("CASH PICKUP", $existing_layanan)) ? "checked" : ""; ?>> CASH
											PICKUP</label>
									</td>
								</tr>
							</table>
						</td>
					</tr>
				</table>
				</form>
			</div>
	</main>
	</body>
	<script>
		$(document).ready(function () {
			$("#sts_corporate").change(function () {
				if ($(this).val() === "KANTOR PUSAT") {
					$("#group_id").show();
					$("#group_name").show();
					$("#corporate_id").hide();
					$("#corporate_name").hide();
					$("#cashp_id").hide();
					$("#sub_corporate_name").hide();
				} else if ($(this).val() === "KANTOR CABANG") {
					// Show or hide fields for KANTOR CABANG as needed
					$("#group_id").hide();
					$("#group_name").hide();
					$("#corporate_id").show();
					$("#corporate_name").show();
					$("#cashp_id").hide();
					$("#sub_corporate_name").hide();
				} else if ($(this).val() === "SUB CORPORATE") {
					// Show or hide fields for SUB CORPORATE as needed
					$("#group_id").hide();
					$("#group_name").hide();
					$("#corporate_id").hide();
					$("#corporate_name").hide();
					$("#cashp_id").show();
					$("#sub_corporate_name").show();
				} else {
					$("#group_id").show();
					$("#group_name").show();
					$("#corporate_id").show();
					$("#corporate_name").show();
					$("#cashp_id").show();
					$("#sub_corporate_name").show();
				}
			});
		});
	</script>
	</body>
