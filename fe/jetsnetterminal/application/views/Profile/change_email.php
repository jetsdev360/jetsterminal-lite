<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
<style>
	table.search { border-spacing: 3px; }
	table.search td.bg {
		font-family: tahoma; font-size: 12px; padding: 0.3em;
		background-color: #e8ecef; color: #2f4052; border: 4px solid white;
	}
</style>

<?php
$currentEmail = '';
$emailVerified = 'N';
if (!empty($profile)) {
	$currentEmail = isset($profile->email) ? $profile->email : '';
	$emailVerified = isset($profile->email_verified) ? strtoupper($profile->email_verified) : 'N';
}
?>

<div id="layoutDrawer_content">
	<?= $this->session->flashdata('message'); ?>
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Ubah Email</h2>
							<p class="text-muted mb-0">User: <?= htmlspecialchars($this->session->userdata('user_id')) ?></p>
						</div>
					</div>
				</div>
				<div class="card-body p-4">
					<div class="alert alert-info">
						Email saat ini: <strong><?= htmlspecialchars($currentEmail ?: '-') ?></strong>
						<?php if ($emailVerified === 'Y'): ?>
							<span class="badge bg-success ms-2">Terverifikasi</span>
						<?php else: ?>
							<span class="badge bg-warning text-dark ms-2">Belum terverifikasi</span>
						<?php endif; ?>
					</div>
					<p class="text-muted">Setelah email diubah, link verifikasi akan dikirim ke alamat email baru.</p>
					<form action="" method="post" onsubmit="return validateChangeEmail(this);">
						<input type="hidden" name="<?= $this->security->get_csrf_token_name(); ?>" value="<?= $this->security->get_csrf_hash(); ?>">
						<input type="hidden" name="submit" value="1">
						<table class="search" style="max-width:520px">
							<tr>
								<td class="bg" style="width:40%"><b>Password</b></td>
								<td><input type="password" name="current_password" class="form-control" required autocomplete="current-password"></td>
							</tr>
							<tr>
								<td class="bg"><b>Email Baru</b></td>
								<td><input type="email" name="new_email" id="new_email" class="form-control" required autocomplete="email"></td>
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
function validateChangeEmail(form) {
	var email = form.new_email.value.trim();
	var re = /^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/;
	if (!re.test(email)) {
		alert('Format email tidak valid.');
		return false;
	}
	return true;
}
</script>
