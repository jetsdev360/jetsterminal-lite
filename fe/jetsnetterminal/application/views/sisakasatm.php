<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<link href="<?= base_url(''); ?>/assets/css/validate.css" rel="stylesheet" />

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

	#datatablesSimple thead th {
		text-align: center !important;
		vertical-align: middle;
	}

	#datatablesSimple tbody td {
		text-align: center !important;
		vertical-align: middle;
	}

	#datatablesSimple tbody td div {
		text-align: right !important;
	}

	#datatablesSimple tbody td .sisa-input,
	#datatablesSimple tbody td.sisa-readonly {
		text-align: right !important;
	}

	.datatable-wrapper {
		padding: 0 1.5rem 1.5rem;
	}

	.sisa-input {
		font-family: tahoma;
		font-size: 12px;
		min-width: 110px;
		text-align: right;
	}

	.tanggal-display {
		font-family: tahoma;
		font-size: 12px;
		text-align: center;
	}

	.sisa-check-cell {
		text-align: center;
		vertical-align: middle;
		width: 40px;
	}

	.sisa-check,
	#checkAllSisa {
		width: 16px;
		height: 16px;
		cursor: pointer;
	}

	.sisa-readonly {
		font-family: tahoma;
		font-size: 12px;
		text-align: right;
	}
</style>

<?php
$dt = json_decode($list);
$table_data = (is_object($dt) && isset($dt->data) && is_array($dt->data)) ? $dt->data : array();
$is_pjpur = !empty($is_pjpur);
$is_jalin = !empty($is_jalin);
$is_operator = !empty($is_operator);
$is_supervisor = !empty($is_supervisor);
$show_checkbox = $is_operator || $is_supervisor || $is_jalin;
?>

<div id="layoutDrawer_content">

	<?= $this->session->flashdata('message'); ?>

	<main>

		<div class="container-xl p-1">

			<div class="card card-raised mb-5">
				<div class="card-header bg-transparent px-4">
					<div class="d-flex justify-content-between align-items-center">
						<div class="me-4">
							<h2 class="display-6 mb-0">Sisa Kas ATM</h2>
						</div>
						<div class="d-flex gap-2 align-items-center">
							<?php if ($is_operator): ?>
								<button type="button" class="btn btn-block btn-success btn-sm" id="btnSaveAllSisa" title="Save">
									Save
									<i class="fa fa-save"></i>
								</button>
							<?php endif; ?>
							<?php if ($is_supervisor): ?>
								<button type="button" class="btn btn-block btn-primary btn-sm" id="btnApproveAllSisa" title="Approve">
									Approve
									<i class="fa fa-check"></i>
								</button>
							<?php endif; ?>
							<?php if ($is_jalin): ?>
								<button type="button" class="btn btn-block btn-warning btn-sm" id="btnReleaseSisa" title="Release">
									Release
									<i class="fa fa-unlock"></i>
								</button>
							<?php endif; ?>
						</div>
					</div>
				</div>
				<div class="card-body p-0">

				<table id="datatablesSimple" class="table table-bordered table-striped">
					<thead>
						<tr>
							<?php if ($show_checkbox): ?>
								<th class="sisa-check-cell" data-sortable="false">
									<input type="checkbox" id="checkAllSisa" title="Pilih semua">
								</th>
							<?php endif; ?>
							<th>DUE DATE</th>
							<th>REF ORDER</th>
							<th>TID</th>
							<?php if ($is_jalin): ?>
								<th>PJPUR</th>
							<?php endif; ?>
							<th>DENOMINASI</th>
							<th>LEMBAR</th>
							<th>NOMINAL</th>
							<th>STATUS ORDER</th>
							<th>TANGGAL INPUT</th>
							<th data-sortable="false">SISA KAS</th>
						</tr>
					</thead>
					<tbody>
						<?php
						foreach ($table_data as $d) {
							$stsIsi = isset($d->sts_isi) ? (string) $d->sts_isi : '';
							$isSubmitted = ($stsIsi === '1');
							$orderNominal = (int) ($d->nominal ?? 0);
							$sisaKasValue = (isset($d->sisa_kas) && $d->sisa_kas !== null && $d->sisa_kas !== '')
								? number_format((int) $d->sisa_kas, 0, '', '.')
								: '';
							$sisaKasDisplay = $sisaKasValue !== '' ? $sisaKasValue : '-';
							$canPjpurEdit = $is_operator && !$isSubmitted;
							$canSupervisorApprove = $is_supervisor && $stsIsi === '0' && $sisaKasValue !== '';
							$canJalinRelease = $is_jalin && $isSubmitted;
							$tanggalDisplay = (!empty($d->sisa_tanggal)) ? $d->sisa_tanggal : ($canPjpurEdit ? $today : '-');
							$rowId = preg_replace('/[^a-zA-Z0-9_-]/', '_', $d->ref_order);
							$rowDataAttrs = "data-ref-order='" . htmlspecialchars($d->ref_order, ENT_QUOTES, 'UTF-8') . "' data-mesin-id='" . htmlspecialchars($d->mesin_id, ENT_QUOTES, 'UTF-8') . "' data-denom='" . htmlspecialchars((string) ($d->denom ?? ''), ENT_QUOTES, 'UTF-8') . "'";

							if ($canPjpurEdit) {
								$checkCell = "<td class='sisa-check-cell'><input type='checkbox' class='sisa-check sisa-check-editable' id='check_$rowId' $rowDataAttrs></td>";
							} elseif ($canSupervisorApprove) {
								$checkCell = "<td class='sisa-check-cell'><input type='checkbox' class='sisa-check sisa-check-editable sisa-check-approve' id='check_$rowId' $rowDataAttrs></td>";
							} elseif ($canJalinRelease) {
								$checkCell = "<td class='sisa-check-cell'><input type='checkbox' class='sisa-check sisa-check-editable sisa-check-release' id='check_$rowId' $rowDataAttrs></td>";
							} elseif ($show_checkbox) {
								$checkCell = "<td class='sisa-check-cell'></td>";
							} else {
								$checkCell = '';
							}

							if ($canPjpurEdit) {
								$sisaKasCell = "<td>
	<input type='text' inputmode='numeric' class='form-control form-control-sm sisa-input'
		data-ref-order='$d->ref_order'
		data-mesin-id='$d->mesin_id'
		data-denom='$d->denom'
		data-nominal='$orderNominal'
		id='sisa_$rowId' value='$sisaKasValue' placeholder='0'>
</td>";
							} else {
								$sisaKasCell = "<td class='sisa-readonly'><div>$sisaKasDisplay</div></td>";
							}

							$pjpurCell = $is_jalin ? "<td>$d->pjpur</td>" : '';
							$rowClass = $isSubmitted ? 'sisa-row sisa-row-submitted' : 'sisa-row';

							echo "<tr class='$rowClass'
	data-ref-order='$d->ref_order'
	data-mesin-id='$d->mesin_id'
	data-denom='$d->denom'
	data-nominal='$orderNominal'
	data-sts-isi='$stsIsi'
	data-row-id='$rowId'>
$checkCell
<td>$d->due_date</td>
<td>$d->ref_order</td>
<td>$d->mesin_id</td>
$pjpurCell
<td style='text-align: right;'><div>" . number_format((int) ($d->denom ?? 0), 0, '', '.') . "</div></td>
<td style='text-align: right;'><div>" . number_format((int) ($d->lembar ?? 0), 0, '', '.') . "</div></td>
<td style='text-align: right;'><div>" . number_format((int) ($d->nominal ?? 0), 0, '', '.') . "</div></td>
<td>$d->status_order</td>
<td class='tanggal-display'>$tanggalDisplay</td>
$sisaKasCell
</tr>";
						}
						?>
					</tbody>
				</table>

				</div>

			</div>

		</div>

	</main>

<script type="text/javascript">
(function () {
	const isPjpur = <?= $is_pjpur ? 'true' : 'false' ?>;
	const isOperator = <?= $is_operator ? 'true' : 'false' ?>;
	const isSupervisor = <?= $is_supervisor ? 'true' : 'false' ?>;
	const isJalin = <?= $is_jalin ? 'true' : 'false' ?>;
	const saveAllUrl = '<?= base_url('Sisakasatm/save_all') ?>';
	const approveAllUrl = '<?= base_url('Sisakasatm/approve_all') ?>';
	const releaseAllUrl = '<?= base_url('Sisakasatm/release_all') ?>';
	const saveButton = document.getElementById('btnSaveAllSisa');
	const approveButton = document.getElementById('btnApproveAllSisa');
	const releaseButton = document.getElementById('btnReleaseSisa');
	const todayInput = '<?= $today ?>';

	function getCheckAll() {
		return document.getElementById('checkAllSisa');
	}

	function getRowCheckboxes() {
		return document.querySelectorAll('#datatablesSimple input.sisa-check-editable, .datatable-wrapper input.sisa-check-editable');
	}

	function getSisaInputs() {
		return document.querySelectorAll('#datatablesSimple input.sisa-input, .datatable-wrapper input.sisa-input');
	}

	function syncCheckAllState() {
		const checkAll = getCheckAll();
		if (!checkAll) {
			return;
		}
		const boxes = getRowCheckboxes();
		if (boxes.length === 0) {
			checkAll.checked = false;
			checkAll.indeterminate = false;
			return;
		}
		const checkedCount = Array.from(boxes).filter(function (box) {
			return box.checked;
		}).length;
		checkAll.checked = checkedCount === boxes.length;
		checkAll.indeterminate = checkedCount > 0 && checkedCount < boxes.length;
	}

	document.addEventListener('change', function (event) {
		const target = event.target;
		if (!target) {
			return;
		}

		if (target.id === 'checkAllSisa') {
			const checked = target.checked;
			getRowCheckboxes().forEach(function (box) {
				box.checked = checked;
			});
			target.indeterminate = false;
			return;
		}

		if (target.classList.contains('sisa-check-editable')) {
			syncCheckAllState();
		}
	});

	function parseAmount(value) {
		return Number(String(value || '').replace(/[.,;\s]/g, '').replace(/[^\d-]/g, '').trim() || 0);
	}

	function formatAmountInput(value) {
		var digits = String(value || '').replace(/[^\d]/g, '');
		if (!digits) {
			return '';
		}
		return digits.replace(/\B(?=(\d{3})+(?!\d))/g, '.');
	}

	function formatSisaInputElement(el) {
		if (!el || !el.classList.contains('sisa-input')) {
			return;
		}
		var formatted = formatAmountInput(el.value);
		if (el.value !== formatted) {
			el.value = formatted;
		}
	}

	function formatAllSisaInputs() {
		getSisaInputs().forEach(formatSisaInputElement);
	}

	function bindSisaInputFormatting() {
		formatAllSisaInputs();
	}

	document.addEventListener('input', function (event) {
		var el = event.target;
		if (!el || !el.classList.contains('sisa-input')) {
			return;
		}
		var start = el.selectionStart;
		var before = el.value;
		el.value = formatAmountInput(el.value);
		var diff = el.value.length - before.length;
		if (typeof start === 'number') {
			var pos = Math.max(0, start + diff);
			el.setSelectionRange(pos, pos);
		}
	});

	document.addEventListener('blur', function (event) {
		formatSisaInputElement(event.target);
	}, true);

	document.addEventListener('paste', function (event) {
		var el = event.target;
		if (!el || !el.classList.contains('sisa-input')) {
			return;
		}
		setTimeout(function () {
			formatSisaInputElement(el);
		}, 0);
	});

	function validateSisaKasAgainstOrder(items) {
		var overs = [];
		items.forEach(function (item) {
			var orderNominal = Number(item.order_nominal || 0);
			if (orderNominal > 0 && Number(item.sisa_kas || 0) > orderNominal) {
				overs.push(item.ref_order + ' (sisa ' + formatAmountInput(item.sisa_kas) + ' > nominal ' + formatAmountInput(orderNominal) + ')');
			}
		});
		return overs;
	}

	function bootSisaKasControls() {
		syncCheckAllState();
		bindSisaInputFormatting();
		setTimeout(function () {
			syncCheckAllState();
			formatAllSisaInputs();
		}, 350);
		setTimeout(formatAllSisaInputs, 800);
		setTimeout(formatAllSisaInputs, 1500);
	}

	window.addEventListener('load', function () {
		formatAllSisaInputs();
		setTimeout(formatAllSisaInputs, 600);
	});

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', bootSisaKasControls);
	} else {
		bootSisaKasControls();
	}

	function collectRowItemData(sourceEl) {
		const row = sourceEl ? sourceEl.closest('tr') : null;
		if (!row) {
			return { ref_order: '', mesin_id: '', denom: '' };
		}

		const readData = function (el, key) {
			if (!el) {
				return '';
			}
			const attr = el.getAttribute('data-' + key);
			if (attr) {
				return attr;
			}
			const camelKey = key.replace(/-([a-z])/g, function (_, c) {
				return c.toUpperCase();
			});
			return el.dataset[camelKey] || '';
		};

		let refOrder = readData(sourceEl, 'ref-order') || readData(row, 'ref-order');
		let mesinId = readData(sourceEl, 'mesin-id') || readData(row, 'mesin-id');
		let denom = readData(sourceEl, 'denom') || readData(row, 'denom');

		if (!refOrder || !mesinId) {
			const cells = row.querySelectorAll('td');
			if (cells.length >= 4) {
				if (!refOrder) {
					refOrder = (cells[2].textContent || '').trim();
				}
				if (!mesinId) {
					mesinId = (cells[3].textContent || '').trim();
				}
				if (!denom) {
					const denomCell = cells[isJalin ? 5 : 4];
					if (denomCell) {
						denom = String(parseAmount((denomCell.textContent || '').trim()) || '');
					}
				}
			}
		}

		return {
			ref_order: refOrder,
			mesin_id: mesinId,
			denom: denom
		};
	}

	function collectCheckedRowItems() {
		const items = [];
		getRowCheckboxes().forEach(function (checkEl) {
			if (!checkEl.checked) {
				return;
			}
			items.push(collectRowItemData(checkEl));
		});
		return items;
	}

	function collectPjpurSaveItems() {
		const items = [];
		getSisaInputs().forEach(function (sisaEl) {
			const row = sisaEl.closest('tr');
			const checkEl = row ? row.querySelector('input.sisa-check-editable') : null;

			if (checkEl && !checkEl.checked) {
				return;
			}

			const sisaKas = parseAmount(sisaEl.value);
			if (sisaKas <= 0) {
				return;
			}

			const orderNominal = parseAmount(
				(row && row.dataset.nominal) || sisaEl.dataset.nominal || 0
			);

			items.push({
				ref_order: sisaEl.dataset.refOrder || '',
				mesin_id: sisaEl.dataset.mesinId || '',
				denom: sisaEl.dataset.denom || '',
				tanggal: todayInput,
				sisa_kas: sisaKas,
				order_nominal: orderNominal
			});
		});
		return items;
	}

	async function postJson(url, items, button, loadingText, successHandler) {
		const originalHtml = button.innerHTML;
		button.disabled = true;
		button.innerHTML = loadingText;

		try {
			const response = await fetch(url, {
				method: 'POST',
				headers: {
					'Content-Type': 'application/json',
					'X-Requested-With': 'XMLHttpRequest'
				},
				credentials: 'same-origin',
				body: JSON.stringify({ items: items })
			});

			const rawText = await response.text();
			let payload = null;
			try {
				payload = rawText ? JSON.parse(rawText) : null;
			} catch (parseError) {
				Swal.fire('Gagal', 'Respon server tidak valid. Silakan coba lagi.', 'error');
				return;
			}

			successHandler(payload);
		} catch (error) {
			Swal.fire('Gagal', error.message || 'Terjadi kesalahan.', 'error');
		} finally {
			button.disabled = false;
			button.innerHTML = originalHtml;
		}
	}

	if (saveButton) {
		saveButton.addEventListener('click', function () {
			const items = collectPjpurSaveItems();
			const checkedCount = document.querySelectorAll('#datatablesSimple input.sisa-check-editable:checked, .datatable-wrapper input.sisa-check-editable:checked').length;

			if (checkedCount === 0) {
				Swal.fire('Perhatian', 'Centang minimal satu baris yang ingin disimpan.', 'warning');
				return;
			}

			if (items.length === 0) {
				Swal.fire('Perhatian', 'Baris yang dicentang harus memiliki nilai Sisa Kas.', 'warning');
				return;
			}

			const overs = validateSisaKasAgainstOrder(items);
			if (overs.length > 0) {
				Swal.fire({
					icon: 'warning',
					title: 'Sisa kas melebihi nominal order',
					html: overs.join('<br>') + '<br><small>Jika nominal order = 0, limit tidak berlaku.</small>',
					confirmButtonText: 'OK'
				});
				return;
			}

			// #region agent log
			fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'c3fb06'},body:JSON.stringify({sessionId:'c3fb06',runId:'sisa-format',hypothesisId:'H2',location:'sisakasatm.php:save',message:'sisa_kas_save_payload',data:{items:items.map(function(i){return{ref_order:i.ref_order,sisa_kas:i.sisa_kas,type:typeof i.sisa_kas};})},timestamp:Date.now()})}).catch(function(){});
			// #endregion

			Swal.fire({
				title: 'Simpan ' + items.length + ' data sisa kas?',
				text: 'Hanya baris yang dicentang dan sudah diisi Sisa Kas akan disimpan.',
				showCancelButton: true,
				confirmButtonText: 'Yes',
				cancelButtonText: 'No',
				icon: 'question'
			}).then(function (result) {
				if (!result.isConfirmed) {
					return;
				}

				postJson(saveAllUrl, items, saveButton, "<i class='fa fa-spinner fa-spin'></i> Saving...", function (payload) {
					if (payload && payload.status === 'success') {
						Swal.fire({
							icon: 'success',
							title: 'Berhasil',
							text: 'Berhasil menyimpan ' + payload.saved_count + ' dari ' + payload.total_count + ' data sisa kas.',
							confirmButtonText: 'OK'
						}).then(function () {
							window.location.reload();
						});
					} else {
						const message = (payload && payload.error) ? payload.error : 'Gagal menyimpan sisa kas.';
						Swal.fire('Gagal', message, 'error');
					}
				});
			});
		});
	}

	if (approveButton) {
		approveButton.addEventListener('click', function () {
			const items = collectCheckedRowItems();

			if (items.length === 0) {
				Swal.fire('Perhatian', 'Centang minimal satu baris yang ingin di-approve.', 'warning');
				return;
			}

			// #region agent log
			fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'c3fb06'},body:JSON.stringify({sessionId:'c3fb06',runId:'supervisor-approve',hypothesisId:'H1',location:'sisakasatm.php:approve',message:'sisa_kas_approve_payload',data:{items:items},timestamp:Date.now()})}).catch(function(){});
			// #endregion

			Swal.fire({
				title: 'Approve ' + items.length + ' data sisa kas?',
				text: 'Data yang di-approve akan disubmit (sts_isi = 1).',
				showCancelButton: true,
				confirmButtonText: 'Yes',
				cancelButtonText: 'No',
				icon: 'question'
			}).then(function (result) {
				if (!result.isConfirmed) {
					return;
				}

				postJson(approveAllUrl, items, approveButton, "<i class='fa fa-spinner fa-spin'></i> Approving...", function (payload) {
					if (payload && payload.status === 'success') {
						Swal.fire({
							icon: 'success',
							title: 'Berhasil',
							text: 'Berhasil approve ' + payload.approved_count + ' dari ' + payload.total_count + ' data sisa kas.',
							confirmButtonText: 'OK'
						}).then(function () {
							window.location.reload();
						});
					} else {
						const message = (payload && payload.error) ? payload.error : 'Gagal approve sisa kas.';
						Swal.fire('Gagal', message, 'error');
					}
				});
			});
		});
	}

	if (releaseButton) {
		releaseButton.addEventListener('click', function () {
			const items = collectCheckedRowItems();

			if (items.length === 0) {
				Swal.fire('Perhatian', 'Centang minimal satu baris yang ingin di-release.', 'warning');
				return;
			}

			Swal.fire({
				title: 'Release ' + items.length + ' data sisa kas?',
				text: 'Data yang di-release akan kembali bisa diedit oleh PJPUR (sts_isi = 0).',
				showCancelButton: true,
				confirmButtonText: 'Yes',
				cancelButtonText: 'No',
				icon: 'warning'
			}).then(function (result) {
				if (!result.isConfirmed) {
					return;
				}

				postJson(releaseAllUrl, items, releaseButton, "<i class='fa fa-spinner fa-spin'></i> Releasing...", function (payload) {
					if (payload && payload.status === 'success') {
						Swal.fire({
							icon: 'success',
							title: 'Berhasil',
							text: 'Berhasil release ' + payload.released_count + ' dari ' + payload.total_count + ' data sisa kas.',
							confirmButtonText: 'OK'
						}).then(function () {
							window.location.reload();
						});
					} else {
						const message = (payload && payload.error) ? payload.error : 'Gagal release sisa kas.';
						Swal.fire('Gagal', message, 'error');
					}
				});
			});
		});
	}
})();
</script>

