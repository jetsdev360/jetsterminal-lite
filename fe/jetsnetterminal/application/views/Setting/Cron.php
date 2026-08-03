<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">

<style>
	.cron-job-card {
		border: 1px solid #e3e6f0;
		border-radius: 0.75rem;
		height: 100%;
		transition: box-shadow 0.2s ease, transform 0.2s ease;
	}

	.cron-job-card:hover {
		box-shadow: 0 0.35rem 1rem rgba(58, 59, 69, 0.12);
		transform: translateY(-1px);
	}

	.cron-job-icon {
		width: 48px;
		height: 48px;
		border-radius: 12px;
		display: inline-flex;
		align-items: center;
		justify-content: center;
		font-size: 24px;
	}

	.cron-job-icon.received {
		background: rgba(54, 185, 204, 0.15);
		color: #2c9faf;
	}

	.cron-job-icon.expired {
		background: rgba(246, 194, 62, 0.18);
		color: #d39e00;
	}

	.cron-summary-grid {
		display: grid;
		grid-template-columns: repeat(auto-fit, minmax(140px, 1fr));
		gap: 12px;
	}

	.cron-summary-item {
		background: #f8f9fc;
		border: 1px solid #e3e6f0;
		border-radius: 0.5rem;
		padding: 12px;
	}

	.cron-summary-item .label {
		font-size: 12px;
		color: #858796;
		margin-bottom: 4px;
	}

	.cron-summary-item .value {
		font-size: 20px;
		font-weight: 700;
		color: #3a3b45;
	}

	.cron-ref-list {
		max-height: 160px;
		overflow-y: auto;
		font-size: 12px;
		background: #fff;
		border: 1px solid #e3e6f0;
		border-radius: 0.5rem;
		padding: 10px 12px;
		margin-top: 10px;
	}

	.cron-ref-list:empty {
		display: none;
	}

	.cron-json-toggle {
		font-size: 12px;
		cursor: pointer;
		color: #4e73df;
	}

	.cron-json-body {
		display: none;
		font-size: 12px;
		background: #1e1e2f;
		color: #e9ecef;
		border-radius: 0.5rem;
		padding: 12px;
		margin-top: 8px;
		max-height: 260px;
		overflow: auto;
		white-space: pre-wrap;
		word-break: break-word;
	}

	.cron-json-body.show {
		display: block;
	}

	.cron-empty-state {
		color: #858796;
		font-size: 13px;
	}
</style>

<div id="layoutDrawer_content">
	<main>
		<div class="container-xl p-1">
			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center flex-wrap gap-2">
						<div class="me-4">
							<h2 class="display-6 mb-0">Setting</h2>
							<div class="text-muted small mt-1">Auto Job Pengisian ATM</div>
						</div>
						<div class="text-muted small">
							<i class="material-icons align-middle" style="font-size:16px;">schedule</i>
							<span id="cronLastRun">Belum ada job dijalankan</span>
						</div>
					</div>
				</div>

				<div class="card-body p-4">
					<div class="row g-4 mb-4">
						<div class="col-lg-6">
							<div class="cron-job-card p-4">
								<div class="d-flex align-items-start gap-3">
									<div class="cron-job-icon received">
										<i class="material-icons">move_to_inbox</i>
									</div>
									<div class="flex-grow-1">
										<h5 class="mb-2">Auto Received</h5>
										<p class="text-muted small mb-3">
											Memproses order Approved menjadi Received (PBK → TOD),
											termasuk order pengosongan (nominal/lembar 0),
											lalu order Received dengan due date hari ini menjadi Confirmed (TOD → Confirmed).
										</p>
										<button type="button" class="btn btn-primary btn-sm px-4" id="btnRunAutoReceived">
											<i class="material-icons align-middle" style="font-size:16px;">play_arrow</i>
											RUN AUTO RECEIVED
										</button>
									</div>
								</div>
							</div>
						</div>

						<div class="col-lg-6">
							<div class="cron-job-card p-4">
								<div class="d-flex align-items-start gap-3">
									<div class="cron-job-icon expired">
										<i class="material-icons">event_busy</i>
									</div>
									<div class="flex-grow-1">
										<h5 class="mb-2">Auto Expired</h5>
										<p class="text-muted small mb-3">
											Memproses order yang sudah melewati due date:
											Ordered/Approved → REJECTED, Received/Confirmed → CANCEL.
										</p>
										<button type="button" class="btn btn-warning btn-sm px-4" id="btnRunAutoExpired">
											<i class="material-icons align-middle" style="font-size:16px;">play_arrow</i>
											RUN AUTO EXPIRED
										</button>
									</div>
								</div>
							</div>
						</div>
					</div>

					<div id="cronResultPanel" class="d-none">
						<div class="border rounded p-4 bg-light">
							<div class="d-flex justify-content-between align-items-start flex-wrap gap-2 mb-3">
								<div>
									<h5 class="mb-1" id="cronResultTitle">Hasil Job</h5>
									<div class="small text-muted" id="cronResultMeta"></div>
								</div>
								<span class="badge rounded-pill px-3 py-2" id="cronResultBadge">Success</span>
							</div>

							<div id="cronSummaryWrap"></div>

							<div class="mt-3">
								<span class="cron-json-toggle" id="cronJsonToggle">Tampilkan detail JSON</span>
								<pre class="cron-json-body" id="cronResultBody"></pre>
							</div>
						</div>
					</div>

					<div id="cronEmptyState" class="cron-empty-state text-center py-4">
						Pilih salah satu job di atas untuk memulai proses otomatis.
					</div>
				</div>
			</div>
		</div>
	</main>

<script>
(function () {
	const endpoints = {
		autoReceived: '<?= base_url('Setting/Cron/run_autoreceived') ?>',
		autoExpired: '<?= base_url('Setting/Cron/run_autoexpired') ?>'
	};

	const labels = {
		autoReceived: 'Auto Received',
		autoExpired: 'Auto Expired'
	};

	const buttons = [
		document.getElementById('btnRunAutoReceived'),
		document.getElementById('btnRunAutoExpired')
	];

	let jsonVisible = false;

	function setLoading(isLoading, activeButton) {
		buttons.forEach(function (button) {
			button.disabled = isLoading;
			if (isLoading && button === activeButton) {
				button.dataset.originalHtml = button.dataset.originalHtml || button.innerHTML;
				button.innerHTML = '<span class="spinner-border spinner-border-sm me-1" role="status" aria-hidden="true"></span> Processing...';
			} else if (!isLoading && button.dataset.originalHtml) {
				button.innerHTML = button.dataset.originalHtml;
			}
		});
	}

	function formatDateTime(value) {
		if (!value) return '-';
		const date = new Date(value);
		if (Number.isNaN(date.getTime())) return value;
		return date.toLocaleString('id-ID');
	}

	function renderRefList(title, items) {
		if (!items || !items.length) return '';
		const rows = items.map(function (item) {
			return '<div>' + item + '</div>';
		}).join('');
		return '<div class="mt-3"><div class="small fw-bold mb-1">' + title + '</div><div class="cron-ref-list">' + rows + '</div></div>';
	}

	function renderAutoReceivedSummary(payload) {
		const pbk = payload.pbk_to_tod || {};
		const tod = payload.tod_to_confirmed || payload.tod_to_mnf || {};
		return ''
			+ '<div class="cron-summary-grid">'
			+ summaryItem('PBK → TOD', pbk.updated_rows || 0)
			+ summaryItem('TOD → Confirmed', tod.updated_rows || 0)
			+ summaryItem('Due Date', payload.due_date || '-', true)
			+ '</div>'
			+ renderRefList('Ref Order PBK → TOD', pbk.ref_orders)
			+ renderRefList('Ref Order TOD → Confirmed', tod.ref_orders);
	}

	function renderAutoExpiredSummary(payload) {
		const steps = [
			['OPA → REJECTED', payload.opa_to_rejected],
			['PBK → REJECTED', payload.pbk_to_rejected],
			['Received → CANCEL', payload.received_to_cancel],
			['Confirmed → CANCEL', payload.confirmed_to_cancel]
		];
		let html = '<div class="cron-summary-grid">';
		let total = 0;
		steps.forEach(function (step) {
			const count = step[1] && step[1].updated_rows ? step[1].updated_rows : 0;
			total += count;
			html += summaryItem(step[0], count);
		});
		html += summaryItem('Total', total) + '</div>';
		steps.forEach(function (step) {
			if (step[1] && step[1].ref_orders && step[1].ref_orders.length) {
				html += renderRefList(step[0], step[1].ref_orders);
			}
		});
		html += '<div class="small text-muted mt-3">Cutoff: ' + (payload.due_date_cutoff || '-') + '</div>';
		return html;
	}

	function summaryItem(label, value, isText) {
		return '<div class="cron-summary-item"><div class="label">' + label + '</div><div class="value">' + (isText ? value : Number(value || 0)) + '</div></div>';
	}

	function showResult(jobKey, payload) {
		const isSuccess = payload && payload.status === 'success';
		const panel = document.getElementById('cronResultPanel');
		const emptyState = document.getElementById('cronEmptyState');
		const badge = document.getElementById('cronResultBadge');
		const title = document.getElementById('cronResultTitle');
		const meta = document.getElementById('cronResultMeta');
		const summaryWrap = document.getElementById('cronSummaryWrap');
		const body = document.getElementById('cronResultBody');
		const lastRun = document.getElementById('cronLastRun');

		panel.classList.remove('d-none');
		emptyState.classList.add('d-none');

		badge.className = 'badge rounded-pill px-3 py-2 ' + (isSuccess ? 'bg-success' : 'bg-danger');
		badge.textContent = isSuccess ? 'Success' : 'Failed';
		title.textContent = labels[jobKey] + ' — ' + (isSuccess ? 'Berhasil' : 'Gagal');
		meta.textContent = 'Dieksekusi: ' + formatDateTime(payload.executed_at || new Date().toISOString());
		lastRun.textContent = labels[jobKey] + ' • ' + formatDateTime(payload.executed_at || new Date().toISOString());

		if (jobKey === 'autoReceived') {
			summaryWrap.innerHTML = renderAutoReceivedSummary(payload);
		} else {
			summaryWrap.innerHTML = renderAutoExpiredSummary(payload);
		}

		body.textContent = JSON.stringify(payload, null, 2);
		jsonVisible = false;
		body.classList.remove('show');
		document.getElementById('cronJsonToggle').textContent = 'Tampilkan detail JSON';

		if (typeof Swal !== 'undefined') {
			Swal.fire({
				icon: isSuccess ? 'success' : 'error',
				title: isSuccess ? 'Job selesai' : 'Job gagal',
				text: isSuccess ? labels[jobKey] + ' berhasil dijalankan.' : ((payload && payload.error) ? payload.error : 'Terjadi kesalahan saat menjalankan job.'),
				timer: isSuccess ? 1800 : undefined,
				showConfirmButton: !isSuccess
			});
		}
	}

	function confirmRun(jobKey) {
		if (typeof Swal === 'undefined') {
			return Promise.resolve(window.confirm('Jalankan ' + labels[jobKey] + '?'));
		}
		return Swal.fire({
			title: 'Jalankan ' + labels[jobKey] + '?',
			text: 'Proses ini akan mengubah status order sesuai aturan auto job.',
			icon: 'question',
			showCancelButton: true,
			confirmButtonText: 'Ya, jalankan',
			cancelButtonText: 'Batal'
		}).then(function (result) {
			return result.isConfirmed;
		});
	}

	async function runJob(button, jobKey) {
		const confirmed = await confirmRun(jobKey);
		if (!confirmed) return;

		setLoading(true, button);
		try {
			const response = await fetch(endpoints[jobKey], {
				method: 'GET',
				headers: { 'X-Requested-With': 'XMLHttpRequest' },
				credentials: 'same-origin'
			});
			const payload = await response.json();
			showResult(jobKey, payload);
		} catch (error) {
			showResult(jobKey, { status: 'failed', error: error.message || String(error) });
		} finally {
			setLoading(false, button);
		}
	}

	document.getElementById('btnRunAutoReceived').addEventListener('click', function () {
		runJob(this, 'autoReceived');
	});

	document.getElementById('btnRunAutoExpired').addEventListener('click', function () {
		runJob(this, 'autoExpired');
	});

	document.getElementById('cronJsonToggle').addEventListener('click', function () {
		jsonVisible = !jsonVisible;
		document.getElementById('cronResultBody').classList.toggle('show', jsonVisible);
		this.textContent = jsonVisible ? 'Sembunyikan detail JSON' : 'Tampilkan detail JSON';
	});
})();
</script>
