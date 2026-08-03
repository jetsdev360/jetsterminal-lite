<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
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
	white-space: nowrap;
	width: 160px;
}
table.search td.field-value {
	width: auto;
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
$row = $table_data[0];

$dtdepot = json_decode($depot);
$table_datadepot = $dtdepot->data;

$dtservicer = json_decode($servicer);
$table_dataservicer = $dtservicer->data;

$dtsentrakas = json_decode($sentrakas);
$table_datasentrakas = (is_object($dtsentrakas) && isset($dtsentrakas->data) && is_array($dtsentrakas->data))
	? $dtsentrakas->data
	: array();

$recordKodeBank = isset($row->bank) ? $row->bank : '';
$bank_nama_display = isset($bank_nama_resolved) && $bank_nama_resolved !== ''
	? $bank_nama_resolved
	: $this->session->userdata('nama_bank');
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message'); ?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Master Cabang PJPUR Edit</h2>
</div>
<div class="d-flex gap-2">
<button class="btn btn-block btn-secondary btn-sm" type="button" onclick="history.back()">
<i class="fa fa-arrow-left"></i> Back
</button>
</div>
</div>
</div>
<div class="card-body p-4">

<form action='' id='editForm' onsubmit="return validateMasterPjpurCabangEdit(event, this)" method='post'>
<input name='update' type='hidden' value='true'>

<table class='search' style='width:800px; max-width:100%'>

<tr>
<td style='width:160px' class='bg'><b>Servicer :</b></td>
<td class='field-value'>
	<select name='pjpur' id='pjpur' onchange="generateID();" style='width:100%'>
		<option value="">Pilih Servicer</option>
		<?php if (!empty($table_dataservicer)): ?>
			<?php foreach ($table_dataservicer as $item): ?>
				<option value="<?php echo $item->servicer; ?>"
					data-depot_name="<?php echo $item->depot_name; ?>"
					data-servicer="<?php echo $item->servicer; ?>"
					data-depot="<?php echo $item->depot; ?>"
					<?php echo ($row->pjpur === $item->servicer) ? 'selected' : ''; ?>>
					<?php echo $item->servicer; ?> - <?php echo $item->servicer_name; ?>
				</option>
			<?php endforeach; ?>
		<?php else: ?>
			<option value="">No pickups available</option>
		<?php endif; ?>
	</select>
</td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Depot :</b></td>
<td class='field-value'>
	<select name='depot' id='depot' onchange="generateID();" style='width:100%'>
		<option value="">Pilih Depot</option>
		<?php if (!empty($table_datadepot)): ?>
			<?php foreach ($table_datadepot as $item): ?>
				<option value="<?php echo $item->depot; ?>"
					data-depot_name="<?php echo $item->depot_name; ?>"
					data-servicer="<?php echo $item->servicer; ?>"
					data-depot="<?php echo $item->depot; ?>"
					data-alamat="<?php echo $item->alamat; ?>"
					<?php echo ($row->depot === $item->depot) ? 'selected' : ''; ?>>
					<?php echo $item->depot; ?> - <?php echo $item->depot_name; ?>
				</option>
			<?php endforeach; ?>
		<?php else: ?>
			<option value="">No pickups available</option>
		<?php endif; ?>
	</select>
</td>
</tr>

<tr hidden>
<td style='width:160px' class='bg'><b>Bank:</b></td>
<td class='field-value'>
	<input name='bank' id='bank' value='<?php echo htmlspecialchars($recordKodeBank, ENT_QUOTES, 'UTF-8'); ?>' type='text' style='width:100%' readonly>
</td>
</tr>
<tr>
<td style='width:160px' class='bg'><b>Bank:</b></td>
<td class='field-value'>
	<input name='bank_display' id='bank_display'
		value='<?php echo htmlspecialchars($recordKodeBank, ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($bank_nama_display, ENT_QUOTES, 'UTF-8'); ?>'
		type='text' style='width:100%' readonly>
</td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Sentra Kas:</b></td>
<td class='field-value'>
	<select name='sentra_kas' id='sentra_kas' onchange="generateID();" style='width:100%'>
		<option value="">Pilih Sentra Kas</option>
		<?php if (!empty($table_datasentrakas)): ?>
			<?php foreach ($table_datasentrakas as $item): ?>
				<?php if (isset($item->tipe) && strtolower($item->tipe) == 'cabang_pooling'): ?>
					<option value="<?php echo $item->kode_cabang; ?>"
						data-kode_bank="<?php echo $item->kode_bank; ?>"
						data-bank_name="<?php echo $item->nama_bank; ?>"
						data-singkatan="<?php echo $item->singkatan; ?>"
						data-tipe="<?php echo $item->tipe; ?>"
						<?php echo ($row->sentra_kas === $item->kode_cabang) ? 'selected' : ''; ?>>
						<?php echo $item->kode_cabang; ?> - <?php echo $item->nama_cabang; ?>-<?php echo $item->tipe; ?>
					</option>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php else: ?>
			<option value="">No pickups available</option>
		<?php endif; ?>
	</select>
</td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Pengelola ATM:</b></td>
<td class='field-value'>
	<select name='pengelola_atm' id='pengelola_atm' onchange="generateID();" style='width:100%'>
		<option value="">Pilih Pengelola ATM</option>
		<?php if (!empty($table_datasentrakas)): ?>
			<?php foreach ($table_datasentrakas as $item): ?>
				<?php if (isset($item->tipe) && strtolower($item->tipe) == 'cabang'): ?>
					<option value="<?php echo $item->kode_cabang; ?>"
						data-kode_bank="<?php echo $item->kode_bank; ?>"
						data-bank_name="<?php echo $item->nama_bank; ?>"
						data-singkatan="<?php echo $item->singkatan; ?>"
						data-tipe="<?php echo $item->tipe; ?>"
						<?php echo ($row->pengelola_atm === $item->kode_cabang) ? 'selected' : ''; ?>>
						<?php echo $item->kode_cabang; ?> - <?php echo $item->nama_cabang; ?>-<?php echo $item->tipe; ?>
					</option>
				<?php endif; ?>
			<?php endforeach; ?>
		<?php else: ?>
			<option value="">No pickups available</option>
		<?php endif; ?>
	</select>
</td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Depot Id:</b></td>
<td class='field-value'>
	<input name='depot_id' id='depot_id' type='text'
		value='<?php echo htmlspecialchars($row->depot_id, ENT_QUOTES, 'UTF-8'); ?>'
		style='width:100%' readonly>
</td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Depot Name:</b></td>
<td class='field-value'>
	<input name='nama_pjpur' id='nama_pjpur' type='text'
		value='<?php echo htmlspecialchars($row->nama_pjpur, ENT_QUOTES, 'UTF-8'); ?>'
		style='width:100%' readonly>
</td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Alamat 1:</b></td>
<td class='field-value'><input name='alamat1' id='alamat1' type='text' value='<?php echo htmlspecialchars($row->alamat1, ENT_QUOTES, 'UTF-8'); ?>' style='width:100%' required></td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Alamat 2:</b></td>
<td class='field-value'><input name='alamat2' id='alamat2' type='text' value='<?php echo htmlspecialchars($row->alamat2, ENT_QUOTES, 'UTF-8'); ?>' style='width:100%' required></td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Alamat 3:</b></td>
<td class='field-value'><input name='alamat3' id='alamat3' type='text' value='<?php echo htmlspecialchars($row->alamat3, ENT_QUOTES, 'UTF-8'); ?>' style='width:100%' required></td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Telepon:</b></td>
<td class='field-value'><input name='telepon' id='telepon' type='text' maxlength="15"
	value='<?php echo htmlspecialchars($row->telepon, ENT_QUOTES, 'UTF-8'); ?>' style='width:100%' required
	onkeypress="return /[0-9+]/.test(event.key)"
	oninput="this.value = this.value.replace(/[^\d+]/g, '').slice(0, 15);"></td>
</tr>

<tr>
<td style='width:160px' class='bg'><b>Email:</b></td>
<td class='field-value'><input name='email' id='email' type='email'
	value='<?php echo htmlspecialchars($row->email, ENT_QUOTES, 'UTF-8'); ?>' style='width:100%' required></td>
</tr>

<tr>
<td></td>
<td style='text-align:right'>
	<button class="btn btn-block btn-success btn-sm" type="submit">
		<i class="fa fa-save mx-1"></i> Save
	</button>
</td>
</tr>

</table>
</form>

</div>
</div>
</div>
</main>
</div>

<script src="<?= base_url('assets/'); ?>js/select2.js"></script>
<script>
$("#depot").select2();
$("#sentra_kas").select2();
$("#pengelola_atm").select2();
$("#pjpur").select2();

function generateID() {
	var select = document.getElementById('sentra_kas');
	var bankInput = document.getElementById('bank');
	var selectedOption = select.options[select.selectedIndex];

	if (bankInput && selectedOption && selectedOption.value) {
		var kodeBank = selectedOption.getAttribute('data-kode_bank');
		var bankName = selectedOption.getAttribute('data-bank_name');
		if (kodeBank) {
			bankInput.value = kodeBank;
		}
		var bankDisplayInput = document.getElementById('bank_display');
		if (bankDisplayInput && kodeBank) {
			bankDisplayInput.value = kodeBank + ' - ' + (bankName || '');
		}
	}
}

function validateMasterPjpurCabangEdit(e, form) {
	e.preventDefault();

	var requiredFields = [
		{ name: 'pjpur', label: 'Servicer' },
		{ name: 'depot', label: 'Depot' },
		{ name: 'sentra_kas', label: 'Sentra Kas' },
		{ name: 'pengelola_atm', label: 'Pengelola ATM' },
		{ name: 'depot_id', label: 'Depot Id' },
		{ name: 'nama_pjpur', label: 'Depot Name' },
		{ name: 'alamat1', label: 'Alamat 1' },
		{ name: 'alamat2', label: 'Alamat 2' },
		{ name: 'alamat3', label: 'Alamat 3' },
		{ name: 'telepon', label: 'Telepon' },
		{ name: 'email', label: 'Email' },
	];

	for (var i = 0; i < requiredFields.length; i++) {
		var field = form[requiredFields[i].name];
		if (!field || !(field.value || '').trim()) {
			alert('Mohon isi ' + requiredFields[i].label + '!');
			return false;
		}
	}

	var telepon = (form.telepon.value || '').replace(/[\s\-()]/g, '');
	var email = (form.email.value || '').trim();
	var telDigits = telepon.startsWith('+') ? telepon.slice(1) : telepon;
	if (!/^\d+$/.test(telDigits) || telDigits.length < 8 || telDigits.length > 15) {
		alert('Telepon harus berupa angka (8-15 digit)');
		return false;
	}
	if (!/^[a-zA-Z0-9._%+\-]+@[a-zA-Z0-9.\-]+\.[a-zA-Z]{2,}$/.test(email)) {
		alert('Format email tidak valid');
		return false;
	}

	Swal.fire({
		title: "Apakah Anda Yakin Ingin Menyimpan Perubahan Ini?",
		showCancelButton: true,
		confirmButtonText: "Yes",
		cancelButtonText: "No",
		icon: "question"
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		}
	});
	return false;
}

function confirmUpdate(e, form) {
	e.preventDefault();
	Swal.fire({
		title: "Apakah Anda Yakin Ingin Menyimpan Perubahan Ini?",
		showCancelButton: true,
		confirmButtonText: "Yes",
		cancelButtonText: "No",
		icon: "question"
	}).then((result) => {
		if (result.isConfirmed) {
			form.submit();
		}
	});
}

document.addEventListener("DOMContentLoaded", function () {
	var servicerSelect = document.getElementById("pjpur");
	var depotSelect = document.getElementById("depot");
	var selectedDepot = "<?php echo htmlspecialchars($row->depot, ENT_QUOTES, 'UTF-8'); ?>";
	var allDepotOptions = Array.from(depotSelect.options);

	function filterDepotByServicer() {
		var selectedServicer = servicerSelect.value;
		depotSelect.innerHTML = "";

		var defaultOpt = document.createElement("option");
		defaultOpt.value = "";
		defaultOpt.textContent = "Pilih Depot";
		depotSelect.appendChild(defaultOpt);

		allDepotOptions.forEach(function (opt) {
			if (!opt.value) {
				return;
			}
			var servicerAttr = opt.getAttribute("data-servicer");
			if (servicerAttr === selectedServicer) {
				depotSelect.appendChild(opt.cloneNode(true));
			}
		});

		if (depotSelect.options.length === 1) {
			var noOpt = document.createElement("option");
			noOpt.value = "";
			noOpt.textContent = "No depot available";
			depotSelect.appendChild(noOpt);
		}

		if (selectedDepot) {
			depotSelect.value = selectedDepot;
		}
		$("#depot").trigger('change.select2');
	}

	servicerSelect.addEventListener("change", filterDepotByServicer);
	if (servicerSelect.value) {
		filterDepotByServicer();
	}
});
</script>
