<!--
=========================================================
* Soft UI Dashboard - v1.0.7
=========================================================
-->
<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="utf-8" />
	<meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
	<title>JetsNet</title>
	<link href="<?= base_url() ?>assets/img/360.ico" rel="icon" type="image/x-icon" />
	<link href="<?= base_url() ?>assets/img/favicon-32x32.png" rel="icon" type="image/png" sizes="32x32" />
	<link href="<?= base_url() ?>assets/img/favicon-180x180.png" rel="apple-touch-icon" sizes="180x180" />
	<link href="https://fonts.googleapis.com/css?family=Roboto:300,400,500" rel="stylesheet" />
	<link href="https://fonts.googleapis.com/css?family=Roboto+Mono:400,500" rel="stylesheet" />
	<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous" />
	<link id="pagestyle" href="<?= base_url() ?>assets/css/soft-ui-dashboard.css?v=1.0.7" rel="stylesheet" />
	<style>
		body,
		label,
		input,
		select,
		button,
		p,
		.form-control,
		.form-select,
		.btn,
		.alert {
			font-family: "Roboto", Arial, sans-serif;
			font-size: 14px;
			line-height: 1.5;
			font-weight: 400;
		}
		.login-steps {
			display: flex;
			align-items: center;
			justify-content: center;
			gap: 8px;
			margin: 0 0 1rem;
			font-size: 12px;
			color: #8392ab;
		}
		.login-step {
			padding: 4px 10px;
			border-radius: 999px;
			background: #f4f6f9;
		}
		.login-step.is-active {
			background: #17c1e8;
			color: #fff;
			font-weight: 400;
		}
		.login-step-sep { color: #cbd5e1; }
		.login-actions .btn { width: 100%; margin-bottom: 8px; }
		.login-panel { display: none; }
		.login-panel.is-active { display: block; }
		.alert-success-custom {
			background: #d1fae5;
			color: #065f46;
			border: 1px solid #a7f3d0;
		}
	</style>
</head>

<body class="">
	<main class="main-content mt-0">
		<section>
			<div class="page-header min-vh-75">
				<div class="container">
					<div class="row">
						<div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
							<div class="card card-plain mt-8">
								<div class="card-header pb-0 text-left">
									<div class="col-12" align="center">
										<img src='<?= base_url() ?>assets/img/cash360.png' style='width:60%'>
									</div>
									<div class="col-12" align="center">
										<img src='<?= base_url() ?>assets/img/jetsnet.png'
											style='width:50%;padding-bottom:0.7rem;margin-left:2.8rem;margin-top:1rem;margin-bottom:1rem;'>
									</div>
								</div>

								<div class="login-steps" aria-label="Login 2FA: Credential, Channel, OTP">
									<span class="login-step is-active" data-step-label="1">Credential</span>
									<span class="login-step-sep">→</span>
									<span class="login-step" data-step-label="2">Channel</span>
									<span class="login-step-sep">→</span>
									<span class="login-step" data-step-label="3">OTP</span>
								</div>

								<div class="card-body m-0 pt-0 pb-1">
									<div class="alert alert-danger text-white m-0 p-2 d-none" role="alert" id="alert-error"></div>
									<div class="alert alert-success-custom m-0 p-2 d-none" role="alert" id="alert-success"></div>
									<div class="alert alert-warning text-dark m-0 p-2 d-none" role="alert" id="alert-warning"></div>
								</div>

								<div class="card-body bg-white rounded-bottom pt-0">
									<div id="panel-step-1" class="login-panel is-active">
										<label>User</label>
										<div class="mb-3">
											<input type="text" id="username" class="form-control" placeholder="User" autocomplete="username">
										</div>
										<label>Password</label>
										<div class="mb-3">
											<input type="password" id="password" class="form-control" placeholder="Password" autocomplete="current-password">
										</div>
										<div class="login-actions text-center">
											<button type="button" class="btn bg-gradient-info w-100 mt-2 mb-0" id="btn-check-credentials">Lanjut Pilih Channel</button>
											<button type="button" class="btn btn-outline-warning w-100 mt-2 mb-0 d-none" id="btn-resend-activation">Kirim Ulang Link Verifikasi Email</button>
										</div>
									</div>

									<div id="panel-step-2" class="login-panel">
										<label>Channel OTP</label>
										<div class="mb-3">
											<select id="channel" class="form-select">
												<option value="email">Email</option>
											</select>
										</div>
										<div class="login-actions text-center">
											<button type="button" class="btn bg-gradient-info w-100 mt-2 mb-0" id="btn-request-token">Kirim OTP</button>
											<button type="button" class="btn btn-outline-secondary w-100 mt-2 mb-0" id="btn-back-step-1">Kembali</button>
										</div>
									</div>

									<div id="panel-step-3" class="login-panel">
										<label>Kode OTP (6 digit)</label>
										<div class="mb-3">
											<input type="text" id="token" class="form-control" maxlength="6" placeholder="123456" inputmode="numeric" autocomplete="one-time-code">
										</div>
										<div class="login-actions text-center">
											<button type="button" class="btn bg-gradient-info w-100 mt-2 mb-0" id="btn-verify">Verify &amp; Login</button>
											<button type="button" class="btn btn-outline-info w-100 mt-2 mb-0" id="btn-resend-otp">Kirim Ulang OTP</button>
											<button type="button" class="btn btn-outline-secondary w-100 mt-2 mb-0" id="btn-back-step-2">Ganti Channel</button>
										</div>
									</div>
								</div>
							</div>
						</div>
						<div class="col-md-6">
							<div class="oblique position-absolute top-0 h-100 d-md-block d-none me-n6">
								<div class="oblique-image position-absolute fixed-top ms-auto h-100 z-index-0 ms-n6"
									style="background-image:url('<?= base_url('assets/img/MC_TERMINAL.jpeg') ?>'); background-size: cover;"></div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</section>
	</main>

	<div class="row">
		<div class="col-8 mx-auto text-center mt-6">
			<p class="mb-0 text-white">
				Copyright ©
				<script>document.write(new Date().getFullYear())</script> PT Jalin Pembayaran Nusantara
			</p>
		</div>
	</div>

	<script src="https://code.jquery.com/jquery-3.7.1.js"></script>
	<script>
	(function () {
		var step = 1;
		var challengeId = '';
		var verificationPending = false;
		var resendCooldownTimer = null;
		var endpoints = {
			check: '<?= base_url('Auth/CheckCredentials2fa') ?>',
			request: '<?= base_url('Auth/RequestToken2fa') ?>',
			verify: '<?= base_url('Auth/Verify2fa') ?>',
			resend: '<?= base_url('Auth/ResendActivation2fa') ?>'
		};

		function showAlert(type, message) {
			$('#alert-error, #alert-success, #alert-warning').addClass('d-none');
			if (!message) return;
			if (type === 'error') $('#alert-error').removeClass('d-none').text(message);
			if (type === 'success') $('#alert-success').removeClass('d-none').text(message);
			if (type === 'warning') $('#alert-warning').removeClass('d-none').text(message);
		}

		function setStep(nextStep) {
			step = nextStep;
			$('.login-panel').removeClass('is-active');
			$('#panel-step-' + step).addClass('is-active');
			$('.login-step').removeClass('is-active');
			$('.login-step[data-step-label="' + step + '"]').addClass('is-active');
		}

		function postAction(url, extra) {
			var payload = {
				username: $('#username').val().trim(),
				password: $('#password').val(),
				channel: $('#channel').val(),
				token: $('#token').val().trim(),
				challenge_id: challengeId
			};
			if (extra) {
				$.extend(payload, extra);
			}
			return $.ajax({
				url: url,
				method: 'POST',
				dataType: 'json',
				data: payload
			});
		}

		function setLoading(loading) {
			$('button').prop('disabled', loading);
		}

		function setResendOtpCooldown(seconds) {
			var btn = $('#btn-resend-otp');
			if (resendCooldownTimer) {
				clearInterval(resendCooldownTimer);
				resendCooldownTimer = null;
			}
			if (!seconds || seconds <= 0) {
				btn.prop('disabled', false).text('Kirim Ulang OTP');
				return;
			}
			btn.prop('disabled', true).text('Kirim ulang (' + seconds + 's)');
			resendCooldownTimer = setInterval(function () {
				seconds -= 1;
				if (seconds <= 0) {
					clearInterval(resendCooldownTimer);
					resendCooldownTimer = null;
					btn.prop('disabled', false).text('Kirim Ulang OTP');
					return;
				}
				btn.text('Kirim ulang (' + seconds + 's)');
			}, 1000);
		}

		function requestOtpToken() {
			setLoading(true);
			showAlert('', '');
			return postAction(endpoints.request).done(function (result) {
				if (result.code === 'EMAIL_NOT_VERIFIED') {
					verificationPending = true;
					$('#btn-resend-activation').removeClass('d-none');
					showAlert('warning', result.message || 'Email akun belum terverifikasi.');
					setStep(1);
					return;
				}
				if (result.status !== 'success') {
					if (result.code === 'OTP_COOLDOWN') {
						var retryAfter = (result.data && result.data.retry_after_seconds) ? parseInt(result.data.retry_after_seconds, 10) : 30;
						setResendOtpCooldown(retryAfter);
					}
					showAlert('error', result.message || 'Gagal mengirim OTP.');
					return;
				}
				challengeId = (result.data && result.data.challenge_id) ? result.data.challenge_id : '';
				setResendOtpCooldown(30);
				showAlert('success', 'OTP sudah dikirim. Silakan cek channel Anda.');
				setStep(3);
			}).fail(function () {
				showAlert('error', 'Gagal mengirim OTP.');
			}).always(function () {
				setLoading(false);
			});
		}

		$('#btn-check-credentials').on('click', function () {
			if (!$('#username').val().trim() || !$('#password').val()) {
				showAlert('error', 'Username dan password wajib diisi.');
				return;
			}
			setLoading(true);
			showAlert('', '');
			verificationPending = false;
			$('#btn-resend-activation').addClass('d-none');
			postAction(endpoints.check).done(function (result) {
				if (result.code === 'EMAIL_NOT_VERIFIED') {
					verificationPending = true;
					$('#btn-resend-activation').removeClass('d-none');
					showAlert('warning', result.message || 'Email akun belum terverifikasi.');
					setStep(1);
					return;
				}
				if (result.status !== 'success') {
					showAlert('error', result.message || 'Kredensial tidak valid.');
					return;
				}
				var channels = (result.data && result.data.available_channels) ? result.data.available_channels : ['email'];
				channels = channels.filter(function (c) { return c === 'email'; });
				if (channels.length === 0) {
					channels = ['email'];
				}
				$('#channel').val('email');
				showAlert('success', 'Kredensial valid. Pilih channel OTP.');
				setStep(2);
			}).fail(function () {
				showAlert('error', 'Gagal memvalidasi kredensial.');
			}).always(function () {
				setLoading(false);
			});
		});

		$('#btn-request-token').on('click', function () {
			requestOtpToken();
		});

		$('#btn-resend-otp').on('click', function () {
			requestOtpToken();
		});

		$('#btn-verify').on('click', function () {
			if (!$('#token').val().trim()) {
				showAlert('error', 'Kode OTP wajib diisi.');
				return;
			}
			setLoading(true);
			showAlert('', '');
			postAction(endpoints.verify).done(function (result) {
				if (result.status !== 'success') {
					showAlert('error', result.message || 'Kode OTP tidak valid.');
					return;
				}
				showAlert('success', 'Login berhasil. Mengalihkan...');
				window.location.href = result.redirect || '<?= base_url('Home') ?>';
			}).fail(function () {
				showAlert('error', 'Verifikasi OTP gagal.');
			}).always(function () {
				setLoading(false);
			});
		});

		$('#btn-resend-activation').on('click', function () {
			setLoading(true);
			showAlert('', '');
			postAction(endpoints.resend).done(function (result) {
				if (result.status !== 'success') {
					showAlert('error', result.message || 'Gagal mengirim link aktivasi.');
					return;
				}
				showAlert('success', result.message || 'Link aktivasi berhasil dikirim.');
			}).fail(function () {
				showAlert('error', 'Gagal mengirim link aktivasi.');
			}).always(function () {
				setLoading(false);
			});
		});

		$('#btn-back-step-1').on('click', function () { setStep(1); showAlert('', ''); });
		$('#btn-back-step-2').on('click', function () { setStep(2); showAlert('', ''); });

		<?php if ($this->session->flashdata('msg')) { ?>
			showAlert('error', <?= json_encode($this->session->flashdata('msg')) ?>);
		<?php } ?>

		// #region agent log
		(function () {
			fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-Debug-Session-Id': '549cc7' },
				body: JSON.stringify({
					sessionId: '549cc7',
					runId: 'pre-fix',
					hypothesisId: 'H7',
					location: 'new_login.php:channel_options',
					message: 'Auth OTP channel options rendered',
					data: {
						channelCount: $('#channel option').length,
						hasWhatsapp: $('#channel option[value="whatsapp"]').length > 0,
						values: $('#channel option').map(function () { return this.value; }).get()
					},
					timestamp: Date.now()
				})
			}).catch(function () {});
		})();
		// #endregion

		// #region agent log
		(function () {
			var targets = {
				body: document.body,
				label: document.querySelector('label'),
				input: document.getElementById('username'),
				btn: document.getElementById('btn-check-credentials'),
				loginSteps: document.querySelector('.login-steps')
			};
			var data = { runId: 'post-fix-bold', computed: {} };
			Object.keys(targets).forEach(function (key) {
				var el = targets[key];
				if (!el) return;
				var cs = window.getComputedStyle(el);
				data.computed[key] = {
					lineHeight: cs.lineHeight,
					fontSize: cs.fontSize,
					fontWeight: cs.fontWeight,
					fontFamily: cs.fontFamily.split(',')[0]
				};
			});
			fetch('http://localhost:7288/ingest/070fa6db-52c3-4519-bbe9-feba394c109e', {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-Debug-Session-Id': 'd1ae74' },
				body: JSON.stringify({
					sessionId: 'd1ae74',
					runId: 'post-fix-bold',
					hypothesisId: 'A-C',
					location: 'new_login.php:computed-styles',
					message: 'login_font_weight_post_fix',
					data: data,
					timestamp: Date.now()
				})
			}).catch(function () {});
		})();
		// #endregion
	})();
	</script>
</body>
</html>
