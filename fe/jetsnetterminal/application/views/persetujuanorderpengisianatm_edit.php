<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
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
    $posisi = $this->session->userdata('posisi');
    $status_ps = $this->session->userdata('status_ps');
    $kd_depo = $this->session->userdata('kd_depo');
    $posisi_lower = strtolower((string)$posisi);
    $is_pjpur = $posisi_lower === 'pjpur';
    $is_cabang = in_array($posisi_lower, ['cabang', 'cabang_pooling'], true);
    $is_supervisor = strtolower((string)$status_ps) === 'supervisor';
    $show_editable_sumber_dana = $is_supervisor && in_array($posisi_lower, ['depo', 'bank'], true);
    $is_operator_edit = ($posisi_lower === 'pjpur' && strtolower((string) $status_ps) === 'operator');
    $is_pjpur_operator = $is_operator_edit;
    $is_pjpur_supervisor = $is_pjpur && $is_supervisor;

    
    $dt2 = json_decode($mesin);
    $data_mesin = isset($dt2->data) ? $dt2->data : array();

    $lembar_setuju_val = (int) ($table_data[0]->lembar_setuju ?? 0);
    $nominal_setuju_val = ($lembar_setuju_val > 0) ? (float) ($table_data[0]->nominal_setuju ?? 0) : 0;
    if ($is_pjpur) {
        $lembar_setuju_val = 0;
        $nominal_setuju_val = 0;
    }
    $max_nominal_val = isset($data_mesin[0]->max_nominal) ? $data_mesin[0]->max_nominal : 0;
    $keterangan_label = keterangan_field_label();
    
?>


<div id="layoutDrawer_content">
    <?= $this->session->flashdata('message');?>
    <main>
    <div class="container-xl p-1">
    <form action='' method='post' onsubmit="return validateKeteranganForm();">
    <input name='update' type='hidden' value='true'>
    <div class="card card-raised mb-5">
    <div class="card-header bg-transparent px-4">
    <div class="d-flex justify-content-between align-items-center">
    <div class="me-4">
    <h2 class="display-6 mb-0">Persetujuan Order Pengisian ATM</h2>
    </div>
    <div class="d-flex gap-2">
    <button class="btn btn-block btn-success btn-sm" type="submit">
    <i class="fa fa-check"></i> Submit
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
                
                 
<tr>
<td style='width:40%' class='bg' > <b> Mesin Id:   </b> </td>
<td>
	<input name='mesin_id' type='text' value='<?php echo $table_data[0]->mesin_id ?>' style='width:100%' readonly> 
	 <!-- <select name="mesin_id" id="mesin_id">
	<?php if (!empty($table_data2)): ?>
			<?php foreach ($table_data2 as $item): ?>
					<option value="<?php echo $item->cashpoint_id; ?>">
							<?php echo $item->cashpoint_id; ?>	<?php echo $item->merk; ?>
					</option>
			<?php endforeach; ?>
	<?php else: ?>
			<option value="">No pickups available</option>
	<?php endif; ?>
	</select> -->
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Ref Order:   </b> </td>
<td><input name='ref_order' type='text' value='<?php echo $table_data[0]->ref_order ?>' style='width:100%' readonly> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Order Date:   </b> </td>
<td><input name='order_date' type='date' value='<?php echo $table_data[0]->order_date ?>' style='width:100%' readonly> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Due Date:   </b> </td>
<td><input name='due_date' id='due_date' type='date' value='<?php echo $table_data[0]->due_date ?>' style='width:100%' readonly> </td>
</tr>


<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Nama Bank:   </b> </td>
<td><input name='nama_bank' type='text' value='<?php echo $table_data[0]->nama_bank ?>' style='width:100%' readonly> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Jenis:   </b> </td>
<td>
	<select name='jenis' style='width:100%' readonly>
<option value='<?php echo $table_data[0]->jenis ?>'><?php echo $table_data[0]->jenis ?></option>
<option value='ATM'>ATM</option>
<option value='CRM'>CRM</option>
</select>
</td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Alamat:   </b> </td>
        <td><input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' style='width:100%' > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b>    </b> </td>
        <td><input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' style='width:100%' > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b>    </b> </td>
        <td><input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' style='width:100%' > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Kode Pos:   </b> </td>
        <td><input name='kode_pos' type='text' value='<?php echo $table_data[0]->kode_pos ?>' style='width:100%' > </td>
    </tr>
    <tr>
        <td style='width:40%' class='bg' > <b> Mata Uang:   </b> </td>
        <td><input name='mata_uang' type='text' value='<?php echo $table_data[0]->mata_uang ?>' style='width:100%' readonly> </td>
    </tr>
    <tr>
        <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
        <td><input name='denom' id='denom' type='text' value='<?php echo $table_data[0]->denom ?>' style='width:100%' readonly> </td>
    </tr>
    <tr>
        <td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
        <td><input name='lembar' id='lembar' type='text' value='<?php echo $table_data[0]->lembar ?>' style='width:100%'
            <?php if ($is_pjpur_operator): ?>
            onkeypress="return /[0-9]/.test(event.key)" oninput="calculateNominalOrderFromLembar();this.value = formatNumberLembar(this.value); syncOperatorSetujuFromOrder();" inputmode='numeric'
            <?php elseif ($is_pjpur_supervisor): ?>
            onkeypress="return /[0-9]/.test(event.key)" oninput="onLembarOrderInput(this)" inputmode='numeric'
            <?php else: ?>
            readonly
            <?php endif; ?>
        > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Depot Id:   </b> </td>
        <td><input name='depot_id' id='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' style='width:100%' > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Nama Pjpur:   </b> </td>
        <td><input name='nama_pjpur' type='text' value='<?php echo $table_data[0]->nama_pjpur ?>' style='width:100%' > </td>
    </tr>

    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Alasan:   </b> </td>
        <td><input name='alasan' type='text' value='<?php echo $table_data[0]->alasan ?>' style='width:100%' > </td>
    </tr>
    <tr>
        <td style='width:40%' class='bg' > <b> Nominal Order:   </b> </td>
        <td><input name='nominal_order' id='nominal_order' type='text' value='<?php echo $table_data[0]->nominal_order ?>' style='width:100%'
            <?php if ($is_pjpur_supervisor): ?>
            onkeypress="return /[0-9]/.test(event.key)" oninput='onNominalOrderInput(this)' inputmode='numeric'
            <?php else: ?>
            readonly
            <?php endif; ?>
        > </td>
    </tr>
    <?php if (!$is_pjpur): ?>
    <tr>
        <td style='width:40%' class='bg' > <b> Lembar Setuju:   </b> </td>
        <td><input name='lembar_setuju' id='lembar_setuju' type='text' value='<?php echo $lembar_setuju_val ?>' style='width:100%'
            <?php if ($is_pjpur): ?>
            readonly
            <?php elseif ($is_cabang || $show_editable_sumber_dana): ?>
            onkeypress="return /[0-9]/.test(event.key)" oninput='onLembarSetujuInput(this)' inputmode='numeric'
            <?php else: ?>
            readonly
            <?php endif; ?>
        > </td>
    </tr>
    <tr>
        <td style='width:40%' class='bg' > <b> Nominal Setuju:   </b> </td>
        <td><input name='nominal_setuju' id='nominal_setuju' type='text' value='<?php echo $nominal_setuju_val ?>' style='width:100%'
            <?php if ($is_pjpur): ?>
            readonly
            <?php elseif ($is_cabang || $show_editable_sumber_dana): ?>
            onkeypress="return /[0-9]/.test(event.key)" oninput='onNominalSetujuInput(this)' inputmode='numeric'
            <?php else: ?>
            readonly
            <?php endif; ?>
        > </td>
    </tr>
    <?php else: ?>
    <input type='hidden' name='lembar_setuju' id='lembar_setuju' value='<?php echo htmlspecialchars((string) $lembar_setuju_val, ENT_QUOTES, 'UTF-8'); ?>'>
    <input type='hidden' name='nominal_setuju' id='nominal_setuju' value='<?php echo htmlspecialchars((string) $nominal_setuju_val, ENT_QUOTES, 'UTF-8'); ?>'>
    <?php endif; ?>
    <tr>
        <td style='width:40%' class='bg' > <b> Rekomendasi:   </b> </td>
        <td><input name='rekomendasi' type='text' value='<?php echo $table_data[0]->rekomendasi ?>' style='width:100%' readonly> </td>
    </tr>
    <input type='hidden' name='sumber_dana' id='sumber_dana' value='<?php echo htmlspecialchars((string) ($table_data[0]->sumber_dana ?? ''), ENT_QUOTES, 'UTF-8'); ?>'>
    <input type='hidden' name='sumber_dana2' id='sumber_dana2' value='<?php echo htmlspecialchars((string) ($table_data[0]->sumber_dana2 ?? ''), ENT_QUOTES, 'UTF-8'); ?>'>
    <input type='hidden' name='lembar1' id='lembar1' value='<?php echo htmlspecialchars((string) ($table_data[0]->lembar1 ?? '0'), ENT_QUOTES, 'UTF-8'); ?>'>
    <input type='hidden' name='lembar2' id='lembar2' value='<?php echo htmlspecialchars((string) ($table_data[0]->lembar2 ?? '0'), ENT_QUOTES, 'UTF-8'); ?>'>

    <tr>
        <td style='width:40%' class='bg' > <b> <?= htmlspecialchars($keterangan_label, ENT_QUOTES, 'UTF-8') ?>:   </b> </td>
        <td><input name='keterangan' id='keterangan' type='text' value='<?php echo htmlspecialchars((string) ($table_data[0]->keterangan ?? ''), ENT_QUOTES, 'UTF-8'); ?>' style='width:100%'
            <?php if (is_bmri_bank()): ?>
            maxlength="19" inputmode="numeric" placeholder="19 digit (opsional)"
            onkeypress="return /[0-9]/.test(event.key)"
            oninput="this.value=this.value.replace(/\D/g,'').slice(0,19)"
            <?php endif; ?>
        > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Status Isi:   </b> </td>
        <td><input name='status_isi' type='text' value='<?php echo $table_data[0]->status_isi ?>' style='width:100%' readonly> </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> keterangan_batal:   </b> </td>
        <td><input name='keterangan_batal' type='text' value='<?php echo $table_data[0]->keterangan_batal ?>' style='width:100%' > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> servicer:   </b> </td>
        <td><input name='servicer' type='text' value='<?php echo $table_data[0]->servicer ?>' style='width:100%' readonly> </td>
    </tr>

    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Kode RCC:   </b> </td>
        <td><input name='kode_rcc' type='text' value='<?php echo $table_data[0]->kode_rcc ?>' style='width:100%' > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Kode Depo:   </b> </td>
        <td><input name='kode_depo' type='text' value='<?php echo $table_data[0]->kode_depo ?>' style='width:100%' > </td>
    </tr>

    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Status Order:   </b> </td>
        <td><input name='status_order' type='text' value='Ordered' style='width:100%' readonly > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Status:   </b> </td>
        <td><input name='status' type='text' value='1' style='width:100%'  readonly> </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> User Id:   </b> </td>
        <td><input name='userid' type='text' value='<?php echo $table_data[0]->userid ?>' style='width:100%' > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Bank Approved:   </b> </td>
        <td><input name='bank_approved' type='text' value='<?php echo $table_data[0]->bank_approved ?>' style='width:100%' > </td>
    </tr>
    <tr hidden='true'>
        <td style='width:40%' class='bg' > <b> Pjpur Approved:   </b> </td>
        <td><input name='pjpur_approved' type='text' value='<?php echo $table_data[0]->pjpur_approved ?>' style='width:100%' > </td>
    </tr>
    
    <tr hidden="true">
        <td style='width:40%' class='bg'> <b> Max: </b> </td>
        <td><input name='maxnom' id='maxnom' type='text' style='width:100%' value="<?php echo $max_nominal_val ?>"  ></td>
    </tr>

</table>          
</td>
<td valign='TOP' hidden='true' style='display:none;'>
<style>
#vaultList {
    width: 100%;
    border-collapse: collapse;
}

#vaultList table.search {
    border-spacing: 3px;
}

#vaultList table.search td.bg {
    font-family: tahoma;
    font-size: 12px;
    padding: 0.3em;
    background-color: #e8ecef;
    color: #2f4052;
    border: 4px solid black;
}

#vaultList td {
    font-family: tahoma;
    font-size: 12px;
    padding: 8px;
    border: 1px solid #ddd;
}

#vaultList th {
    font-family: tahoma;
    font-size: 12px;
    font-weight: bold;
    padding: 8px;
    background-color: #f4f4f4;
    border: 1px solid #ddd;
    text-align: left;
}

#vaultList tr:nth-child(even) {
    background-color: #f9f9f9;
}

#vaultList tr:hover {
    background-color: #f1f1f1;
}
</style>
<style>
#vaultList2 {
    width: 100%;
    border-collapse: collapse;
}

#vaultList2 table.search {
    border-spacing: 3px;
}

#vaultList2 table.search td.bg {
    font-family: tahoma;
    font-size: 12px;
    padding: 0.3em;
    background-color: #e8ecef;
    color: #2f4052;
    border: 4px solid black;
}

#vaultList2 td {
    font-family: tahoma;
    font-size: 12px;
    padding: 8px;
    border: 1px solid #ddd;
}

#vaultList2 th {
    font-family: tahoma;
    font-size: 12px;
    font-weight: bold;
    padding: 8px;
    background-color: #f4f4f4;
    border: 1px solid #ddd;
    text-align: left;
}

#vaultList2 tr:nth-child(even) {
    background-color: #f9f9f9;
}

#vaultList2 tr:hover {
    background-color: #f1f1f1;
}
</style>
<table class='vault' style='width:100%' id='vaultList'>
	<tr><th colspan="4">Vault Sumber Dana 1</th></tr>
  <tr>
  <th class='vault'> 
  Denom
</th>
<th class='vault'>
  Emisi
</th>
<th class='vault'>
Kualitas
</th>
<th class='vault'>
Lembar
</th>
</tr>
</table>
<BR>
<table class='vault2' style='width:100%' id='vaultList2'>
	<tr><th class='vault2' colspan="4">Vault Sumber Dana 2</th></tr>
  <tr>
  <th class='vault2'> 
  Denom
</th>
<th class='vault2'>
  Emisi
</th>
<th class='vault2'>
Kualitas
</th>
<th class='vault2'>
Lembar
</th>
</tr>
</table>
</td>
</tr>
</table>                 
</form>
    </div>
<div>
	
</div>
</main>   
<script type="text/javascript">
    $(document).ready(function() {
    
        const denom = document.getElementById('denom');
        const initialValueDenom = denom.value;

        const lembar = document.getElementById('lembar');
        const initialValueLembar = lembar.value;

        const lembar1 = document.getElementById('lembar1');
        const initialValueLembar1 = lembar1 ? lembar1.value : '0';

        const lembar2 = document.getElementById('lembar2');
        const initialValueLembar2 = lembar2 ? lembar2.value : '0';

        const nominal_order = document.getElementById('nominal_order');
        const initialValueNominal = nominal_order.value;

        const lembar_setuju = document.getElementById('lembar_setuju');
        const initialValueLembarSetuju = lembar_setuju ? lembar_setuju.value : '0';

        const nominal_setuju = document.getElementById('nominal_setuju');
        const initialValueNominalSetuju = nominal_setuju ? nominal_setuju.value : '0';

        var maxnom = document.querySelector('input[name="maxnom"]').value;

        denom.value = formatNumber(initialValueDenom);
        lembar.value = formatNumberLembar(initialValueLembar);
        if (lembar1) lembar1.value = formatNumber(initialValueLembar1);
        if (lembar2) lembar2.value = formatNumber(initialValueLembar2);
        nominal_order.value = formatNumber(initialValueNominal);
        if (lembar_setuju) {
            lembar_setuju.value = lembar_setuju.type === 'hidden'
                ? initialValueLembarSetuju
                : formatNumberLembar(initialValueLembarSetuju || '0');
        }
        if (nominal_setuju) {
            nominal_setuju.value = nominal_setuju.type === 'hidden'
                ? initialValueNominalSetuju
                : formatNumber(initialValueNominalSetuju || '0');
        }


        const dueDateInput = document.getElementById('due_date');
        const today = new Date().toISOString().split('T')[0];
        dueDateInput.setAttribute('min', today);

        dueDateInput.addEventListener('input', function() {
            if (dueDateInput.value < today) {
            alert('Tanggal tidak boleh kurang dari tanggal hari ini.');
            dueDateInput.value = today;
            }
        });

        // #region agent log
        fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'fb0872'},body:JSON.stringify({sessionId:'fb0872',location:'persetujuanorderpengisianatm_edit.php:document.ready',message:'edit page loaded',data:{isPjpurSupervisor:isPjpurSupervisor,lembarReadonly:document.getElementById('lembar')?document.getElementById('lembar').readOnly:null,nominalOrderReadonly:document.getElementById('nominal_order')?document.getElementById('nominal_order').readOnly:null,denom:document.getElementById('denom')?document.getElementById('denom').value:null,lembar:document.getElementById('lembar')?document.getElementById('lembar').value:null,nominalOrder:document.getElementById('nominal_order')?document.getElementById('nominal_order').value:null},timestamp:Date.now(),hypothesisId:'H2',runId:'pre-fix'})}).catch(function(){});
        // #endregion
        if (isPjpurSupervisor) {
            calculateLembarFromNominalOrder();
        }

    });

    </script>
<script>


	function formatNumber(num) {
		if (num === null || num === undefined || num === "") {
			return ""; // Handle cases where data-denom might be empty or missing.
		}

		num = num.toString().replace(/\./g, ''); // Remove existing periods
		return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
	}

	function formatNumberLembar(num) {
		if (num === null || num === undefined || num === "") {
			return "";
		}
		// #region agent log
		var _rawInput = String(num);
		// #endregion
		num = num.toString().replace(/\./g, '');
		var _result = num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
		// #region agent log
		fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'eb5c7c'},body:JSON.stringify({sessionId:'eb5c7c',location:'persetujuanorderpengisianatm_edit.php:formatNumberLembar',message:'formatNumberLembar fixed',data:{rawInput:_rawInput,afterStrip:num,result:_result,parsed:unformatNumber(_result)},timestamp:Date.now(),hypothesisId:'H1',runId:'post-fix'})}).catch(function(){});
		// #endregion
		return _result;
	}
    
  // Function to unformat the number (remove commas) if needed for later processing
  function unformatNumber(numberString) {
	if (numberString === null || numberString === undefined || numberString === '') {
		return 0;
	}
	return Number(String(numberString).replace(/\D/g, '')) || 0;
  }

  function sanitizeDigitsOnly(value) {
    return String(value || '').replace(/\D/g, '');
  }

  function digitsOnlyKeypress(event) {
    return /[0-9]/.test(event.key);
  }

  var _syncLembarNominal = false;

  function onLembarSetujuInput(el) {
	if (_syncLembarNominal) return;
	var _raw = el.value;
	var _digits = sanitizeDigitsOnly(_raw);
	el.value = formatNumberLembar(_digits);
	// #region agent log
	fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'eb5c7c'},body:JSON.stringify({sessionId:'eb5c7c',location:'persetujuanorderpengisianatm_edit.php:onLembarSetujuInput',message:'cabang lembar_setuju input',data:{raw:_raw,digits:_digits,formatted:el.value},timestamp:Date.now(),hypothesisId:'H4',runId:'post-fix'})}).catch(function(){});
	// #endregion
	_syncLembarNominal = true;
	calculateNominalFromLembar();
	_syncLembarNominal = false;
  }

  function onNominalSetujuInput(el) {
	if (_syncLembarNominal) return;
	var _raw = el.value;
	var _digits = sanitizeDigitsOnly(_raw);
	el.value = formatNumber(_digits);
	// #region agent log
	fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'eb5c7c'},body:JSON.stringify({sessionId:'eb5c7c',location:'persetujuanorderpengisianatm_edit.php:onNominalSetujuInput',message:'cabang nominal_setuju input',data:{raw:_raw,digits:_digits,formatted:el.value},timestamp:Date.now(),hypothesisId:'H4',runId:'post-fix'})}).catch(function(){});
	// #endregion
	_syncLembarNominal = true;
	calculateLembarFromNominal();
	_syncLembarNominal = false;
  }



  var _syncLembarNominalOrder = false;
  var isPjpur = <?= $is_pjpur ? 'true' : 'false' ?>;
  var isPjpurSupervisor = <?= $is_pjpur_supervisor ? 'true' : 'false' ?>;
  var isCabang = <?= $is_cabang ? 'true' : 'false' ?>;



  function validateMaxNominalOrder(nominalOrder) {
    var maxnomEl = document.querySelector('input[name="maxnom"]');
    var maxnomVal = maxnomEl ? Number(unformatNumber(maxnomEl.value)) : 0;
    if (maxnomVal > 0 && nominalOrder > maxnomVal) {
      Swal.fire({
        title: "Validasi gagal",
        text: "Nominal order melebihi batas maksimum!",
        showCancelButton: false,
        confirmButtonText: "Close",
        icon: "warning",
      }).then(function() {
        document.querySelector('input[name="lembar"]').value = "0";
        document.querySelector('input[name="nominal_order"]').value = "0";
      });
      return false;
    }
    return true;
  }

  function syncOperatorSetujuFromOrder() {
    var lembarSetujuEl = document.querySelector('input[name="lembar_setuju"]');
    var nominalSetujuEl = document.querySelector('input[name="nominal_setuju"]');
    if (!lembarSetujuEl || !nominalSetujuEl || lembarSetujuEl.type !== 'hidden') return;
    var lembarVal = unformatNumber(document.querySelector('input[name="lembar"]').value);
    var nominalVal = unformatNumber(document.querySelector('input[name="nominal_order"]').value);
    lembarSetujuEl.value = lembarVal;
    nominalSetujuEl.value = nominalVal;
  }

  function calculateNominalOrderFromLembar() {
    var denoms = unformatNumber(document.querySelector('input[name="denom"]').value);
    var lembarVal = unformatNumber(document.querySelector('input[name="lembar"]').value);
    if (!denoms || denoms <= 0) return;
    var nominalOrder = lembarVal * denoms;
    // #region agent log
    fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'eb5c7c'},body:JSON.stringify({sessionId:'eb5c7c',location:'persetujuanorderpengisianatm_edit.php:calculateNominalOrderFromLembar',message:'PJPUR lembar->nominal_order',data:{denoms:denoms,lembar:lembarVal,nominal_order:nominalOrder,isPjpur:isPjpur},timestamp:Date.now(),hypothesisId:'H2',runId:'pre-fix'})}).catch(function(){});
    // #endregion
    document.querySelector('input[name="nominal_order"]').value = formatNumber(nominalOrder);
    validateMaxNominalOrder(nominalOrder);
    syncOperatorSetujuFromOrder();
  }

  function calculateLembarFromNominalOrder() {
    var denoms = unformatNumber(document.querySelector('input[name="denom"]').value);
    var nominalOrder = unformatNumber(document.querySelector('input[name="nominal_order"]').value);
    if (!denoms || denoms <= 0) return;
    var lembarVal = Math.floor(nominalOrder / denoms);
    // #region agent log
    fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'fb0872'},body:JSON.stringify({sessionId:'fb0872',location:'persetujuanorderpengisianatm_edit.php:calculateLembarFromNominalOrder',message:'supervisor nominal_order->lembar',data:{denoms:denoms,nominal_order:nominalOrder,lembar:lembarVal,isPjpurSupervisor:isPjpurSupervisor},timestamp:Date.now(),hypothesisId:'H3',runId:'pre-fix'})}).catch(function(){});
    // #endregion
    document.querySelector('input[name="lembar"]').value = formatNumberLembar(lembarVal);
    validateMaxNominalOrder(lembarVal * denoms);
    syncOperatorSetujuFromOrder();
  }

  function onLembarOrderInput(el) {
    if ((!isPjpur && !isPjpurSupervisor) || _syncLembarNominalOrder) return;
    var _raw = el.value;
    var _digits = sanitizeDigitsOnly(_raw);
    el.value = formatNumberLembar(_digits);
    // #region agent log
    if (_raw !== _digits && /\D/.test(_raw.replace(/\./g, ''))) {
      fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'eb5c7c'},body:JSON.stringify({sessionId:'eb5c7c',location:'persetujuanorderpengisianatm_edit.php:onLembarOrderInput',message:'non-digit stripped from lembar',data:{raw:_raw,digits:_digits,formatted:el.value},timestamp:Date.now(),hypothesisId:'H3',runId:'post-fix'})}).catch(function(){});
    }
    // #endregion
    _syncLembarNominalOrder = true;
    calculateNominalOrderFromLembar();
    _syncLembarNominalOrder = false;
  }

  function onNominalOrderInput(el) {
    if (!isPjpurSupervisor || _syncLembarNominalOrder) return;
    var _raw = el.value;
    var _digits = sanitizeDigitsOnly(_raw);
    el.value = formatNumber(_digits);
    // #region agent log
    fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'fb0872'},body:JSON.stringify({sessionId:'fb0872',location:'persetujuanorderpengisianatm_edit.php:onNominalOrderInput',message:'supervisor nominal_order input',data:{raw:_raw,digits:_digits,formatted:el.value},timestamp:Date.now(),hypothesisId:'H1',runId:'pre-fix'})}).catch(function(){});
    // #endregion
    _syncLembarNominalOrder = true;
    calculateLembarFromNominalOrder();
    _syncLembarNominalOrder = false;
  }


    function resetLembarNominalSetuju() {
        document.querySelector('input[name="lembar_setuju"]').value = "0";
        document.querySelector('input[name="nominal_setuju"]').value = "0";
        var lembar1El = document.querySelector('input[name="lembar1"]');
        var lembar2El = document.querySelector('input[name="lembar2"]');
        if (lembar1El) lembar1El.value = "0";
        if (lembar2El) lembar2El.value = "0";
    }

    function validateMaxNominalSetuju(nominalSetuju) {
        var maxnomEl = document.querySelector('input[name="maxnom"]');
        var maxnomVal = maxnomEl ? Number(unformatNumber(maxnomEl.value)) : 0;
        if (maxnomVal > 0 && nominalSetuju > maxnomVal) {
            Swal.fire({
                title: "Validasi gagal",
                text: "Nominal setuju melebihi batas maksimum!",
                showCancelButton: false,
                confirmButtonText: "Close",
                icon: "warning",
            }).then(function() {
                resetLembarNominalSetuju();
            });
            return false;
        }
        return true;
    }

    function calculateNominalFromLembar() {
        var denoms = unformatNumber(document.querySelector('input[name="denom"]').value);
        var lembarRaw = document.querySelector('input[name="lembar_setuju"]').value;
        var lembarsetuju = unformatNumber(lembarRaw);
        if (!denoms || denoms <= 0) return;
        var nominal_setuju = lembarsetuju * denoms;
        // #region agent log
        fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'2fd820'},body:JSON.stringify({sessionId:'2fd820',location:'persetujuanorderpengisianatm_edit.php:calculateNominalFromLembar',message:'nominal calculation',data:{lembarRaw:lembarRaw,lembarsetuju:lembarsetuju,denoms:denoms,nominal_setuju:nominal_setuju,expected:lembarsetuju*denoms},timestamp:Date.now(),hypothesisId:'H2',runId:'pre-fix'})}).catch(function(){});
        // #endregion
        document.querySelector('input[name="nominal_setuju"]').value = formatNumber(nominal_setuju);
        validateMaxNominalSetuju(nominal_setuju);
    }

    function calculateLembarFromNominal() {
        var denoms = unformatNumber(document.querySelector('input[name="denom"]').value);
        var nominal = unformatNumber(document.querySelector('input[name="nominal_setuju"]').value);
        if (!denoms || denoms <= 0) return;
        var lembarsetuju = Math.floor(nominal / denoms);
        document.querySelector('input[name="lembar_setuju"]').value = formatNumberLembar(lembarsetuju);
        validateMaxNominalSetuju(nominal);
    }

    function calculateMaxNominalSetuju() {
        calculateNominalFromLembar();
    }
	
	function calculateLembar() {
        var lembar1 = unformatNumber(document.querySelector('input[name="lembar1"]').value);
        var lembar2 = unformatNumber(document.querySelector('input[name="lembar2"]').value);

		// 🔹 validasi lembar1 tidak boleh lebih besar dari vault
		if (lembar1 > lembarVault1Max) {
			Swal.fire({
				title: "Validasi gagal",
				text: "Lembar 1 tidak boleh lebih besar dari stok vault (" + formatNumber(lembarVault1Max) + ")",
				icon: "warning",
				confirmButtonText: "Close"
			}).then(() => {
				document.querySelector('input[name="lembar1"]').value = formatNumber(lembarVault1Max);
				lembar1 = lembarVault1Max;
			});
		}

		 // 🔹 validasi lembar2
		if (lembar2 > lembarVault2Max) {
			Swal.fire({
				title: "Validasi gagal",
				text: "Lembar 2 tidak boleh lebih besar dari stok vault sumber dana 2 (" + formatNumber(lembarVault2Max) + ")",
				icon: "warning",
				confirmButtonText: "Close"
			}).then(() => {
				document.querySelector('input[name="lembar2"]').value = formatNumber(lembarVault2Max);
				lembar2 = lembarVault2Max;
			});
		}

        var lembar_setuju = lembar1 + lembar2;
        document.querySelector('input[name="lembar_setuju"]').value = formatNumberLembar(lembar_setuju);
        calculateNominalFromLembar();
    } 

	var lembarVault1Max = 0; // global
	var lembarVault2Max = 0;

    function getVaultDenom()
    {
    $("#vaultList").empty();
        // Menggunakan AJAX untuk mengambil data
        denom = document.getElementById('denom').value;
        pjpur = document.getElementById('depot_id').value;
        sumber_dana = document.getElementById('sumber_dana').value;

		// --- clear format denom ---
		// Hilangkan semua karakter selain angka
		denom = denom.replace(/[^0-9]/g, '');

        if (sumber_dana === 'VAULT SISA KAS ATM') {
           vault = 4;
        } else if (sumber_dana === 'BATAL ISI ATM') {
            vault = 'BATAL ISI ATM';
        } else if (sumber_dana === 'IDLE VAULT SORTED') {
            vault = 'IDLE VAULT SORTED';
        } else {
            vaultdd = 0;
        }
        
    // vault = v.substring(v.length - 1);
        //alert(vault);
        //bank =3
        //sisa kas =4

        //alert(denom);
        //alert(pjpur);
        $.ajax({
            url: '<?php echo base_url(''); ?>Atm/General/vault_sorted_denom_kancako?denom='+denom+'&pjpur='+pjpur+'&vault='+vault, // Ganti dengan URL tempat data Anda
            type: 'GET',
            dataType: 'json',
            success:function(response){
                var len = response.length;
				lembarVault1Max = 0; // reset



                $("#vaultList").append("<tr>" +
										"<th class='vault' colspan='4'>Vault Sumber Dana 1 " + '(' + sumber_dana +')' + "</th>" +
										"<tr>" +
										"<th class='vault'>Denom</td>" +
										"<th class='vault'>Emisi</td>" +
										"<th class='vault'>Kualitas</td>" +
										"<th class='vault'>Lembar</td>" +
                                        "</tr>");



                for(var i=0; i<len; i++){
					let denomFormatted = Number(response[i]['DENOM_ID']).toLocaleString('id-ID');
    				let lembarFormatted = Number(response[i]['LEMBAR']).toLocaleString('id-ID');

					// simpan maksimum lembar (total dari semua kualitas)
                	lembarVault1Max += Number(response[i]['LEMBAR']);
            
                    //alert(response[i]['DENOM_ID']);
                    $("#vaultList").append("<tr>" +
                                                    "<td class='vault'>" + denomFormatted + "</td>" +
                                                    "<td class='vault'>" + response[i]['EMISI'] + "</td>" +
                                                    "<td class='vault'>" + response[i]['KUALITAS'] + "</td>" +
                                                    "<td class='vault'>" + lembarFormatted + "</td>" +
                                                    
                                                "</tr>");



                }
            }
        });
    }

	function getVaultDenom2()
    {
	//	alert('test');
    $("#vaultList2").empty();
        // Menggunakan AJAX untuk mengambil data
        denom2 = document.getElementById('denom').value;
        pjpur2 = document.getElementById('depot_id').value;
        sumber_dana2 = document.getElementById('sumber_dana2').value;

		// --- clear format denom ---
		// Hilangkan semua karakter selain angka
		denom2 = denom2.replace(/[^0-9]/g, '');

         if (sumber_dana2 === 'VAULT SISA KAS ATM') {
           vault2 = 4;
        } else if (sumber_dana2 === 'BATAL ISI ATM') {
            vault2 = 'BATAL ISI ATM';
        } else if (sumber_dana2 === 'IDLE VAULT SORTED') {
            vault2 = 'IDLE VAULT SORTED';
        } else {
            vault2dd = 0;
        }
        
    // vault = v.substring(v.length - 1);
        //alert(vault);
        //bank =3
        //sisa kas =4

        //alert(denom);
        //alert(pjpur);
        $.ajax({
            url: '<?php echo base_url(''); ?>Atm/General/vault_sorted_denom_kancako?denom='+denom2+'&pjpur='+pjpur2+'&vault='+vault2, // Ganti dengan URL tempat data Anda
            type: 'GET',
            dataType: 'json',
            success:function(response){
                var len = response.length;
         		lembarVault2Max = 0; // reset


                $("#vaultList2").append("<tr>" +
										"<th class='vault2' colspan='4'>Vault Sumber Dana 2 " + '(' + sumber_dana2 +')' + "</th>" +
                                        "</tr>" +
										"<tr>" +
										"<th class='vault2'>Denom</td>" +
										"<th class='vault2'>Emisi</td>" +
										"<th class='vault2'>Kualitas</td>" +
										"<th class='vault2'>Lembar</td>" +
                                        "</tr>");



                for(var i=0; i<len; i++){
					let denomFormatted = Number(response[i]['DENOM_ID']).toLocaleString('id-ID');
    				let lembarFormatted = Number(response[i]['LEMBAR']).toLocaleString('id-ID');

					// 🔹 simpan maksimum lembar sumber dana 2
                    lembarVault2Max += Number(response[i]['LEMBAR']);
            
                    //alert(response[i]['DENOM_ID']);
                    $("#vaultList2").append("<tr>" +
                                                    "<td class='vault2'>" + denomFormatted + "</td>" +
                                                    "<td class='vault2'>" + response[i]['EMISI'] + "</td>" +
                                                    "<td class='vault2'>" + response[i]['KUALITAS'] + "</td>" +
                                                    "<td class='vault2'>" + lembarFormatted + "</td>" +
                                                    
                                                "</tr>");



                }
            }
        });
    }



	
</script>
<script>
function toggleSumberDana2_BU() {
    var sumber1 = document.getElementById("sumber_dana").value;
    var sumber2 = document.getElementById("sumber_dana2");
    var lembar2 = document.getElementById("lembar2");
	var sd2 = document.getElementById("sd2");
    var lb2 = document.getElementById("lb2");

    if (sumber1 === "BANK") {
        sumber2.value = "-";   // kosongkan agar tidak tersimpan nilai lama
        lembar2.value = "0";   // kosongkan juga
        sumber2.style.display = "none";
        lembar2.style.display = "none";
		sd2.style.display = "none";
        lb2.style.display = "none";
    } else {
        sumber2.style.display = "";
        lembar2.style.display = "";
		sd2.style.display = "";
        lb2.style.display = "";
    }
}

function toggleSumberDana2() {
    var sumber1 = document.getElementById("sumber_dana").value;
    var sumber2 = document.getElementById("sumber_dana2");
    var lembar2 = document.getElementById("lembar2");
    var sd2 = document.getElementById("sd2");
    var lb2 = document.getElementById("lb2");

    // ------------------------------
    // 1. Logika lama → jika BANK, hide sumber_dana2 & lembar2
    // ------------------------------
    if (sumber1 === "BANK") {
        sumber2.value = "-";        // kosongkan agar tidak tersimpan nilai lama
        lembar2.value = "0";        // kosongkan lembar2
        sumber2.style.display = "none";
        lembar2.style.display = "none";
        sd2.style.display = "none";
        lb2.style.display = "none";
    } else {
        sumber2.style.display = "";
        lembar2.style.display = "";
        sd2.style.display = "";
        lb2.style.display = "";
    }

    // ------------------------------
    // 2. Logika baru → sumber_dana2 tidak boleh pilih sama dengan sumber_dana1
    // ------------------------------

    // Enable semua option dulu
    for (let opt of sumber2.options) {
        opt.disabled = false;
    }

    // Disable opsi yang sama dengan sumber1
    if (sumber1 !== "") {
        for (let opt of sumber2.options) {
            if (opt.value === sumber1) {
                opt.disabled = true;
            }
        }

        // Jika sumber2 kebetulan nilainya sama → reset
        if (sumber2.value === sumber1) {
            sumber2.value = "";
        }
    }
}


// function toggleSumberDana2() {
//     var sumber1 = document.getElementById("sumber_dana").value;
//     var sumber2 = document.getElementById("sumber_dana2");
//     var lembar2 = document.getElementById("lembar2");
//  	var sd2 = document.getElementById("sd2");
//     var lb2 = document.getElementById("lb2");

//     if (sumber1 === "BANK") {
//         // simpan value lama ke dataset sebelum dikosongkan
//         sumber2.dataset.oldValue = sumber2.value;
//         lembar2.dataset.oldValue = lembar2.value;

//         // kosongkan agar tidak terkirim
//         sumber2.value = "";
//         lembar2.value = "";

//         // sembunyikan
//         sumber2.style.display = "none";
//         lembar2.style.display = "none";
// 		sd2.style.display = "none";
//         lb2.style.display = "none";
//     } else {
//         // kembalikan value lama kalau ada
//         if (sumber2.dataset.oldValue !== undefined) {
//             sumber2.value = sumber2.dataset.oldValue;
//         }
//         if (lembar2.dataset.oldValue !== undefined) {
//             lembar2.value = lembar2.dataset.oldValue;
//         }

//         // tampilkan lagi
//         sumber2.style.display = "";
//         lembar2.style.display = "";
// 		sd2.style.display = "";
//         lb2.style.display = "";
//     }
// }




// panggil sekali saat load halaman (hanya jika elemen sumber dana ada)
window.onload = function() {
    if (document.getElementById("sumber_dana")) {
        toggleSumberDana2();
    }
};

function validateKeteranganForm() {
    <?php if (is_bmri_bank()): ?>
    var el = document.getElementById('keterangan');
    if (!el) return true;
    var val = (el.value || '').trim();
    if (val !== '' && (!/^\d{19}$/.test(val))) {
      alert('No. Ref Bank harus 19 digit angka atau dikosongkan.');
      el.focus();
      return false;
    }
    <?php endif; ?>
    return true;
}
</script>

 </body>
