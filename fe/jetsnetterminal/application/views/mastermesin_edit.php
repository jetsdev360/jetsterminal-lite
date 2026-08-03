<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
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

<?php
$dt = json_decode($detail);
$table_data = $dt->data;

$dtdepot = json_decode($depot);
$table_datadepot = (is_object($dtdepot) && isset($dtdepot->data)) ? $dtdepot->data : [];

$dtservicer = json_decode($servicer);
$table_dataservicer = (is_object($dtservicer) && isset($dtservicer->data)) ? $dtservicer->data : [];

$dtsentrakas = json_decode($sentrakas);
$table_datasentrakas = (is_object($dtsentrakas) && isset($dtsentrakas->data)) ? $dtsentrakas->data : [];

$dttipemerk = json_decode($tipemerk);
$table_datatipemerk = $dttipemerk->data;

$merk_brands = array();
if (!empty($table_datatipemerk)) {
	foreach ($table_datatipemerk as $item) {
		$parts = explode(' ', $item->tipe_merk, 2);
		$brand = isset($parts[0]) ? trim($parts[0]) : '';
		if ($brand !== '' && !in_array($brand, $merk_brands, true)) {
			$merk_brands[] = $brand;
		}
	}
}
$current_merk = trim((string) $table_data[0]->merk);

$dtdaftarbank = json_decode(isset($daftar_bank) ? $daftar_bank : (isset($bank) ? $bank : '{}'));
$table_datadaftarbank = (is_object($dtdaftarbank) && isset($dtdaftarbank->data) && is_array($dtdaftarbank->data))
	? $dtdaftarbank->data
	: array();
$bank_selected_kode = isset($bank_selected_kode) ? trim((string) $bank_selected_kode) : trim((string) $table_data[0]->bank);
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Master ATM Edit</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post' onsubmit="return confirmEditMesin(event)">                   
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
<input name='record_id' type='hidden' value='<?php echo $table_data[0]->id ?? '' ?>'>
<input name='original_cashpoint_id' type='hidden' value='<?php echo $table_data[0]->cashpoint_id ?>'>
<input type='hidden' name='tipe_merk_asal' id='tipe_merk_asal' value="<?php echo htmlspecialchars($table_data[0]->tipe_merk); ?>">
<input type='hidden' name='denom_asal' id='denom_asal' value="<?php echo (int) $table_data[0]->denom; ?>">
                
                 
<tr>
<td style='width:40%' class='bg' > <b> Cashpoint ID:   </b> </td>
<td><input name='cashpoint_id' type='text' value='<?php echo $table_data[0]->cashpoint_id ?>' style='width:100%' readonly> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Cashpoint Name:   </b> </td>
<td><input name='cashpoint_name' type='text' value='<?php echo $table_data[0]->cashpoint_name ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Servicer:   </b> </td>
<td>
<select name='servicer' id='servicer' onchange="generateID();" style='width:100%' required>
<option value="">Pilih Servicer</option>
	<?php if (!empty($table_dataservicer)): ?>
		<?php foreach ($table_dataservicer as $item):
		$selected = ($item->servicer == $table_data[0]->servicer) ? 'selected' : '';
		?>
			<option value="<?php echo $item->servicer; ?>" <?php echo $selected; ?> data-servicer="<?php echo $item->servicer; ?>">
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
<td style='width:40%' class='bg'><b>Depot :</b></td>
<td>
<select name='depot' id='depot' onchange="generateID();" style='width:100%' required>
<option value="">Pilih Depot</option>
	<?php if (!empty($table_datadepot)): ?>
		<?php foreach ($table_datadepot as $item):
		$selected = ($item->depot == $table_data[0]->depot) ? 'selected' : '';
		?>
			<option value="<?php echo $item->depot; ?>" <?php echo $selected; ?> data-depot_name="<?php echo $item->depot_name; ?>" data-servicer="<?php echo $item->servicer; ?>" data-depot="<?php echo $item->depot; ?>">
			<?php echo $item->depot; ?> - <?php echo $item->depot_name; ?>
			</option>
		<?php endforeach; ?>
	<?php else: ?>
		<option value="">No pickups available</option>
	<?php endif; ?>
</select>
</td>
</tr>

<tr>
<td style='width:40%' class='bg'><b>Bank :</b></td>
<td>
	<select name='bank' id='bank' style='width:100%' required>
		<option value="">Pilih Bank</option>
		<?php if (!empty($table_datadaftarbank)): ?>
			<?php foreach ($table_datadaftarbank as $item): ?>
				<?php
				$bankSelected = (isset($item->kode_bank) && (string) $item->kode_bank === (string) $bank_selected_kode) ? 'selected' : '';
				?>
				<option value="<?php echo htmlspecialchars($item->kode_bank, ENT_QUOTES, 'UTF-8'); ?>"
					<?php echo $bankSelected; ?>
					data-bank_name="<?php echo htmlspecialchars($item->nama_bank, ENT_QUOTES, 'UTF-8'); ?>"
					data-kode_kliring="<?php echo isset($item->kode_kliring) ? htmlspecialchars($item->kode_kliring, ENT_QUOTES, 'UTF-8') : ''; ?>">
					<?php echo htmlspecialchars($item->kode_bank, ENT_QUOTES, 'UTF-8'); ?> - <?php echo htmlspecialchars($item->nama_bank, ENT_QUOTES, 'UTF-8'); ?>
				</option>
			<?php endforeach; ?>
		<?php else: ?>
			<option value="">No bank available</option>
		<?php endif; ?>
	</select>
</td>
</tr>

<tr>
	<td style='width:40%' class='bg'><b>Sentra Kas:</b></td>
	<td>
		<select name='sentra_kas' id='sentra_kas' onchange="generateID();" style='width:100%' required>
		<option value="">Pilih Sentra Kas</option>
			<?php if (!empty($table_datasentrakas)): ?>
				<?php foreach ($table_datasentrakas as $item):
				   $selected = ($item->kode_cabang == $table_data[0]->sentra_kas) ? 'selected' : '';
				?>
					<option value="<?php echo $item->kode_cabang; ?>" <?php echo $selected; ?> data-bank_name="<?php echo $item->nama_bank; ?>" data-singkatan="<?php echo $item->singkatan; ?>" >
						<?php echo $item->kode_cabang; ?> - <?php echo $item->nama_cabang; ?>
					</option>
				<?php endforeach; ?>
			<?php else: ?>
				<option value="">No pickups available</option>
			<?php endif; ?>
		</select>
	</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Depot ID:   </b> </td>
<td><input name='depot_id' id='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Merk:   </b> </td>
<td>
	<select name='merk' id='merk' style='width:100%' required>
		<option value="">Pilih Merk</option>
		<?php if (!empty($merk_brands)): ?>
			<?php foreach ($merk_brands as $brand):
				$merkSelected = ($brand === $current_merk) ? 'selected' : '';
			?>
				<option value="<?php echo htmlspecialchars($brand, ENT_QUOTES, 'UTF-8'); ?>" <?php echo $merkSelected; ?>>
					<?php echo htmlspecialchars($brand, ENT_QUOTES, 'UTF-8'); ?>
				</option>
			<?php endforeach; ?>
		<?php endif; ?>
		<?php if ($current_merk !== '' && !in_array($current_merk, $merk_brands, true)): ?>
			<option value="<?php echo htmlspecialchars($current_merk, ENT_QUOTES, 'UTF-8'); ?>" selected>
				<?php echo htmlspecialchars($current_merk, ENT_QUOTES, 'UTF-8'); ?>
			</option>
		<?php endif; ?>
	</select>
</td>
</tr>

<tr>
	<td style='width:40%' class='bg'><b>Tipe Merk :</b></td>
	<td>
		<select name="tipe_merk" id="tipe_merk" style="width:100%">
			<option value="">Pilih Tipe Merk</option>
			<?php if (!empty($table_datatipemerk)): ?>
				<?php foreach ($table_datatipemerk as $item):
				 $selected = ($item->tipe_merk == $table_data[0]->tipe_merk) ? 'selected' : '';
				 $brand_prefix = explode(' ', $item->tipe_merk, 2)[0];
				?>
					<option value="<?php echo htmlspecialchars($item->tipe_merk, ENT_QUOTES, 'UTF-8'); ?>"
						data-merk="<?php echo htmlspecialchars($brand_prefix, ENT_QUOTES, 'UTF-8'); ?>"
						<?php echo $selected; ?>>
						<?php echo htmlspecialchars($item->tipe_merk, ENT_QUOTES, 'UTF-8'); ?>
					</option>
				<?php endforeach; ?>
			<?php else: ?>
				<option value="">No pickups available</option>
			<?php endif; ?>
		</select>
		<small class="text-muted">Perubahan tipe merk/denom akan membuat record baru (Ganti Mesin).</small>
	</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Jenis:   </b> </td>
<td><input name='jenis' type='text' value='<?php echo $table_data[0]->jenis ?>' style='width:100%' > </td>
</tr>

<tr>
<tr>
<td style='width:40%' class='bg' > <b> Denom :   </b> </td>
<td>
<select name="denom" id="denom" style="width:100%" onchange="calculateMaxNominal()">
    <?php 
        $selected_denom = (int) $table_data[0]->denom;
    ?>

    <option value="100000" <?= ($selected_denom === 100000) ? 'selected' : '' ?>>100.000</option>
    <option value="50000" <?= ($selected_denom === 50000) ? 'selected' : '' ?>>50.000</option>
</select>

</td>
</tr>

<tr>
<tr>
<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
<td><input name='lembar' id='lembar' type='text' value='<?php echo $table_data[0]->lembar ?>' oninput='if(this.value.length > 6) this.value = this.value.slice(0,6);calculateMaxNominal();this.value = formatNumberLembar(this.value);' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Max Nominal:   </b> </td>
<td><input name='max_nominal' id='max_nominal' type='text' value='<?php echo $table_data[0]->max_nominal ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Alamat1:   </b> </td>
<td>
	<textarea name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' style='width:100%'><?php echo $table_data[0]->alamat1 ?></textarea>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Alamat2:   </b> </td>
<td>
	<textarea name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' style='width:100%'><?php echo $table_data[0]->alamat2 ?></textarea>
 </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Alamat3:   </b> </td>
<td>
	<textarea name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' style='width:100%'><?php echo $table_data[0]->alamat3 ?></textarea>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Kode Pos:   </b> </td>
<td><input name='kode_pos' id='kode_pos' type='text' maxlength='5' value='<?php echo htmlspecialchars($table_data[0]->kode_pos, ENT_QUOTES, 'UTF-8'); ?>' style='width:100%'
	onkeypress="return /[0-9]/.test(event.key)"
	oninput="this.value = this.value.replace(/\D/g, '').slice(0, 5);"> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Date Status:   </b> </td>
<td><input name='date_status' id='date_status' type='date' value='<?php echo $table_data[0]->date_status ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Status :   </b> </td>
<td>
<select name='status' style='width:100%' >
<option value='<?php echo $table_data[0]->status ?>'><?php echo $table_data[0]->status ?></option>
<option value='AKTIF'>AKTIF</option>
<option value='TIDAK AKTIF'>TIDAK AKTIF</option>
</select>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> ID ATM Lama:   </b> </td>
<td><input name='id_atm_lama' type='text' value='<?php echo $table_data[0]->id_atm_lama ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 1:   </b> </td>
<td><input name='info1' type='text' value='<?php echo $table_data[0]->info1 ?>' style='width:100%'  > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 2:   </b> </td>
<td><input name='info2' type='text' value='<?php echo $table_data[0]->info2 ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 3:   </b> </td>
<td><input name='info3' type='text' value='<?php echo $table_data[0]->info3 ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 4:   </b> </td>
<td><input name='info4' type='text' value='<?php echo $table_data[0]->info4 ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 5:   </b> </td>
<td><input name='info5' type='text' value='<?php echo $table_data[0]->info5 ?>' style='width:100%' > </td>
</tr>

</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   
<script src="<?=base_url('assets/');?>js/select2.js"></script>
<script type="text/javascript">

document.addEventListener("DOMContentLoaded", function () {
    $("#bank").select2();
    $("#servicer").select2();
    $("#depot").select2();
    $("#merk").select2();
    $("#sentra_kas").select2();
    $("#tipe_merk").select2();

    var currentDepot = "<?php echo htmlspecialchars($table_data[0]->depot, ENT_QUOTES, 'UTF-8'); ?>";
    var currentTipeMerk = "<?php echo htmlspecialchars($table_data[0]->tipe_merk, ENT_QUOTES, 'UTF-8'); ?>";

    var servicerSelect = document.getElementById("servicer");
    var depotSelect = document.getElementById("depot");
    if (servicerSelect && depotSelect) {
        var allDepotOptions = Array.from(depotSelect.options);
        function filterDepotByServicer(preserveValue) {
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
                if (opt.getAttribute("data-servicer") === selectedServicer) {
                    depotSelect.appendChild(opt.cloneNode(true));
                }
            });
            if (depotSelect.options.length === 1) {
                var noOpt = document.createElement("option");
                noOpt.value = "";
                noOpt.textContent = "No depot available";
                depotSelect.appendChild(noOpt);
            } else if (preserveValue) {
                for (var i = 0; i < depotSelect.options.length; i++) {
                    if (depotSelect.options[i].value === preserveValue) {
                        depotSelect.options[i].selected = true;
                        break;
                    }
                }
            }
            $("#depot").trigger("change.select2");
        }
        servicerSelect.addEventListener("change", function () {
            filterDepotByServicer("");
            document.getElementById("depot_id").value = "";
        });
        filterDepotByServicer(currentDepot);
    }

    var merkSelect = document.getElementById("merk");
    var tipeMerkSelect = document.getElementById("tipe_merk");
    if (merkSelect && tipeMerkSelect) {
        var allTipeMerkOptions = Array.from(tipeMerkSelect.options);
        function filterTipeMerkByMerk(preserveValue) {
            var selectedMerk = merkSelect.value;
            tipeMerkSelect.innerHTML = "";
            var defaultOpt = document.createElement("option");
            defaultOpt.value = "";
            defaultOpt.textContent = "Pilih Tipe Merk";
            tipeMerkSelect.appendChild(defaultOpt);
            allTipeMerkOptions.forEach(function (opt) {
                if (!opt.value) {
                    return;
                }
                if (!selectedMerk || opt.getAttribute("data-merk") === selectedMerk) {
                    tipeMerkSelect.appendChild(opt.cloneNode(true));
                }
            });
            if (tipeMerkSelect.options.length === 1) {
                var noOpt = document.createElement("option");
                noOpt.value = "";
                noOpt.textContent = "No tipe merk available";
                tipeMerkSelect.appendChild(noOpt);
            } else if (preserveValue) {
                for (var j = 0; j < tipeMerkSelect.options.length; j++) {
                    if (tipeMerkSelect.options[j].value === preserveValue) {
                        tipeMerkSelect.options[j].selected = true;
                        break;
                    }
                }
            }
            $("#tipe_merk").trigger("change.select2");
        }
        merkSelect.addEventListener("change", function () {
            filterTipeMerkByMerk("");
        });
        filterTipeMerkByMerk(currentTipeMerk);
    }
});

	function confirmEditMesin(e) {
		var kodePos = (document.getElementById('kode_pos').value || '').trim();
		if (!/^\d{5}$/.test(kodePos)) {
			alert('Kode pos harus 5 digit angka');
			return false;
		}
		var tipeAsal = document.getElementById('tipe_merk_asal').value;
		var denomAsal = document.getElementById('denom_asal').value;
		var tipeBaru = document.getElementById('tipe_merk').value;
		var denomBaru = document.getElementById('denom').value;
		if (tipeBaru === tipeAsal && denomBaru === denomAsal) {
			return true;
		}
		return confirm(
			'Perubahan tipe merk atau denom akan men-EXPIRED mesin lama dan membuat record mesin baru (Ganti Mesin). Lanjutkan?'
		);
	}

	function calculateMaxNominal() {
		// Get the value of denom
		var denom = document.querySelector('select[name="denom"]').value;
		// Get the value of lembar
		var lembar = unformatNumber(document.querySelector('input[name="lembar"]').value);
		// Calculate max_nominal
		var max_nominal = denom * lembar;
		// Set the value of max_nominal input field
		document.querySelector('input[name="max_nominal"]').value = formatNumber(max_nominal);
	}


    // Function to format the number with thousands separators
    function formatNumber(number) {
        return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Function to unformat the number (remove commas) if needed for later processing
    function unformatNumber(numberString) {
        return numberString.replace(/[.,]/g, '');
    }

    function formatNumberLembar(num) {
    if (num === null || num === undefined || num === "") {
           return ""; // Handle cases where data-denom might be empty or missing.
        }

        num = num.toString().replace(/\./g, ''); // Remove existing periods
        return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
    }
  

    const lembar = document.getElementById('lembar');
    const initialValueLembar = lembar.value; // Store the initial value

	const maxNominal = document.getElementById('max_nominal');
    const initialValuemaxNominal = maxNominal.value; // Store the initial value

    // Format the initial value on load
    lembar.value = formatNumber(initialValueLembar);
    maxNominal.value = formatNumber(initialValuemaxNominal);

function generateID() {
    var select = document.getElementById('sentra_kas');
	var select2 = document.getElementById('depot');
    var depotInput = document.getElementById('depot_id');
	var selectedOption = select.options[select.selectedIndex];
    var selectedOption2 = select2.options[select2.selectedIndex];
	depotInput.value = (selectedOption2.getAttribute('data-depot')+"_"+selectedOption.getAttribute('data-singkatan'));
	
}
</script>
 </body>
