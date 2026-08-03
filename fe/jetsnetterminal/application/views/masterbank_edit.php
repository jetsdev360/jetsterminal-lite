<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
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
?>

<div id="layoutDrawer_content">
	<?= $this->session->flashdata('message'); ?>
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Master Bank Edit</h2>
						</div>
						<div class="d-flex gap-2">
							<form action='' method='post' onsubmit="return validateMasterBankEdit(this);">
								<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" style="display: none">
								<button class="btn btn-block btn-success btn-sm" type="submit">
								<i class="fa fa-save"></i> Save
								</button>

								<button class="btn btn-block btn-secondary btn-sm" type="button" onclick="history.back()">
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
									<td style='width:40%' class='bg'> <b> Id: </b> </td>
									<td><input name='id' type='text'
											value='<?php echo $table_data[0]->id ?>' readonly style='width:100%'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Kode Bank: </b> </td>
									<td><input name='kode_bank' type='text'
											value='<?php echo $table_data[0]->kode_bank ?>' readonly style='width:100%'> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Nama Bank: </b> </td>
									<td><input name='nama_bank' type='text'
											value='<?php echo $table_data[0]->nama_bank ?>' style='width:100%' required> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Kode Cabang: </b> </td>
									<td><input name='kode_cabang' type='text' maxlength="5"
											value='<?php echo $table_data[0]->kode_cabang ?>' style='width:100%' required> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Singkatan: </b> </td>
									<td><input name='singkatan' type='text' maxlength="20"
											value='<?php echo $table_data[0]->singkatan ?>' style='width:100%' required> </td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Nama Cabang: </b> </td>
									<td><input name='nama_cabang' type='text'
											value='<?php echo $table_data[0]->nama_cabang ?>' style='width:100%' required> </td>
								</tr>
								<!-- <tr>
									<td style='width:40%' class='bg'> <b> Alamat B1: </b> </td>
									<td><input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' style='width:100%'>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat B2: </b> </td>
									<td><input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' style='width:100%'>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Alamat B3: </b> </td>
									<td><input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' style='width:100%'>
									</td>
								</tr> -->
								<tr>
								<td style='width:40%' class='bg' > <b> Alamat 1:   </b> </td>
								<td>
									<textarea name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' style='width:100%' required><?php echo $table_data[0]->alamat1 ?></textarea>
								</td>
								</tr>
								<tr>
								<td style='width:40%' class='bg' > <b> Alamat 2:   </b> </td>
								<td>
									<textarea name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' style='width:100%' required><?php echo $table_data[0]->alamat2 ?></textarea>
								</td>
								</tr>
								<tr>
								<td style='width:40%' class='bg' > <b> Alamat 3:   </b> </td>
								<td>
									<textarea name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' style='width:100%' required><?php echo $table_data[0]->alamat3 ?></textarea>
								</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Kode Pos: </b> </td>
									<td><input name='kode_pos' id='kode_pos' type='text' maxlength="5"
											value='<?php echo htmlspecialchars($table_data[0]->kode_pos, ENT_QUOTES, 'UTF-8'); ?>' style='width:100%' required
											onkeypress="return /[0-9]/.test(event.key)"
											oninput="this.value = this.value.replace(/\D/g, '').slice(0, 5);"> </td>
								</tr>

								<tr>
									<td style='width:40%' class='bg'> <b> Telepon: </b> </td>
									<td><input name='telepon' id='telepon' type='text' maxlength="15"
											value='<?php echo htmlspecialchars($table_data[0]->telepon, ENT_QUOTES, 'UTF-8'); ?>' style='width:100%' required
											onkeypress="return /[0-9+]/.test(event.key)"
											oninput="this.value = this.value.replace(/[^\d+]/g, '').slice(0, 15);">
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Email: </b> </td>
									<td><input name='email' id='email' type='email'
											value='<?php echo htmlspecialchars($table_data[0]->email, ENT_QUOTES, 'UTF-8'); ?>' style='width:100%' required>
									</td>
								</tr>
								<tr>
									<td style='width:40%' class='bg'> <b> Tipe: </b> </td>
									<td>
										<select name='tipe' style='width:100%' required>
										<option value='<?php echo $table_data[0]->tipe ?>'><?php echo $table_data[0]->tipe ?></option>
										<option>Pilih Tipe</option>
										<option value='cabang'>Cabang</option>
										<option value='cabang_pooling'>Cabang Pooling</option>
										<option value='rcom'>RCOM</option>
										<option value='non_rcom'>Non RCOM</option>
										</select>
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
function validateMasterBankEdit(form) {
	var kodePos = (form.kode_pos.value || '').trim();
	var telepon = (form.telepon.value || '').replace(/[\s\-()]/g, '');
	var email = (form.email.value || '').trim();

	if (!/^\d{5}$/.test(kodePos)) {
		alert('Kode pos harus 5 digit angka');
		return false;
	}
	var telDigits = telepon.startsWith('+') ? telepon.slice(1) : telepon;
	if (!/^\d+$/.test(telDigits) || telDigits.length < 8 || telDigits.length > 15) {
		alert('Telepon harus berupa angka (8-15 digit)');
		return false;
	}
	if (!/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(email)) {
		alert('Format email tidak valid');
		return false;
	}
	return true;
}
</script>
