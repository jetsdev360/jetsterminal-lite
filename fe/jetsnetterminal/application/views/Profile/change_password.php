<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
<style>
	table.search { border-spacing: 3px; }
	table.search td.bg {
		font-family: tahoma; font-size: 12px; padding: 0.3em;
		background-color: #e8ecef; color: #2f4052; border: 4px solid white;
	}
</style>

<div id="layoutDrawer_content">
	<?= $this->session->flashdata('message'); ?>
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Ubah Password</h2>
							<p class="text-muted mb-0">User: <?= htmlspecialchars($this->session->userdata('user_id')) ?></p>
						</div>
					</div>
				</div>
				<div class="card-body p-4">
					<form action="" method="post" onsubmit="return validateChangePassword(this);">
						<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="submit" value="1">
						<table class="search" style="max-width:520px">
							<tr>
								<td class="bg" style="width:40%"><b>Password Lama</b></td>
								<td><input type="password" name="current_password" class="form-control" required autocomplete="current-password"></td>
							</tr>
							<tr>
								<td class="bg"><b>Password Baru</b></td>
								<td>
									<input type="password" name="new_password" id="new_password" class="form-control" maxlength="12" required autocomplete="new-password">
									<small class="text-muted">Password harus tepat 12 karakter.</small>
								</td>
							</tr>
							<tr>
								<td class="bg"><b>Konfirmasi Password Baru</b></td>
								<td><input type="password" name="confirm_password" id="confirm_password" class="form-control" maxlength="12" required autocomplete="new-password"></td>
							</tr>
						</table>
						<div class="mt-4 d-flex gap-2">
							<button type="submit" class="btn btn-success"><i class="fa fa-save"></i> Simpan</button>
							<a href="<?= base_url('Home') ?>" class="btn btn-secondary"><i class="fa fa-arrow-left"></i> Kembali</a>
						</div>
					</form>
				</div>
			</div>
		</div>
	</main>
</div>

<script>
function validateChangePassword(form) {
	var pass = form.new_password.value;
	var confirm = form.confirm_password.value;
	if (pass.length !== 12) {
		alert('Password harus 12 karakter.');
		return false;
	}
	if (pass !== confirm) {
		alert('Konfirmasi password tidak cocok.');
		return false;
	}
	return true;
}
</script>
