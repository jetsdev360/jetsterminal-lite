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

    $posisi = strtolower((string) $this->session->userdata('posisi'));
    $status_ps = strtolower((string) $this->session->userdata('status_ps'));
    $is_operator_edit = ($posisi === 'pjpur' && $status_ps === 'operator');

    $dt2 = json_decode($mesin);
    $data_mesin = $dt2->data;
    $keterangan_label = keterangan_field_label();
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
    <div class="card card-raised mb-5">
    <div class="card-header bg-transparent px-4">
    <div class="d-flex justify-content-between align-items-center">
    <div class="me-4">
    <h2 class="display-6 mb-0">Order Pengisian ATM Edit</h2>
    </div>
    <div class="d-flex gap-2">
    <form action='' method='post' id='submitForm' onsubmit="return validateKeteranganForm();">                   
        <button class="btn btn-block btn-success btn-sm" type="submit" >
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
    <td><input name='due_date' id='due_date' type='date' value='<?php echo $table_data[0]->due_date ?>' style='width:100%' <?php echo $is_operator_edit ? '' : 'readonly'; ?>> </td>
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
            <td><input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' style='width:100%' readonly> </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b>    </b> </td>
            <td><input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' style='width:100%' readonly> </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b>    </b> </td>
            <td><input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' style='width:100%' readonly> </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Kode Pos:   </b> </td>
            <td><input name='kode_pos' type='text' value='<?php echo $table_data[0]->kode_pos ?>' style='width:100%' readonly> </td>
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
            <td><input name='lembar' id='lembar' type='text' value='<?php echo $table_data[0]->lembar ?>' inputmode='numeric' onkeypress="return /[0-9]/.test(event.key)" oninput="this.value = formatNumberLembar(this.value); calculateMaxNominal();" style='width:100%'  required> </td>
        </tr>
        <tr>
            <td style='width:40%' class='bg' > <b> Nominal Order:   </b> </td>
            <td><input name='nominal_order' id='nominal_order' type='text' value='<?php echo $table_data[0]->nominal_order ?>' style='width:100%' <?php if ($is_operator_edit): ?>inputmode='numeric' onkeypress="return /[0-9]/.test(event.key)" oninput="filterNominalOrderInput(this);"<?php else: ?>readonly<?php endif; ?>> </td>
        </tr>
        <?php if (!$is_operator_edit): ?>
        <tr>
            <td style='width:40%' class='bg' > <b> Lembar Setuju:   </b> </td>
            <td><input name='lembar_setuju' id='lembar_setuju' type='text' value='<?php echo $table_data[0]->lembar_setuju ?>' inputmode='numeric' onkeypress="return /[0-9]/.test(event.key)" style='width:100%'  oninput='this.value = formatNumberLembar(this.value); calculateMaxNominalSetuju();' required> </td>
        </tr>
        <tr>
            <td style='width:40%' class='bg' > <b> Nominal Setuju:   </b> </td>
            <td><input name='nominal_setuju' id='nominal_setuju' type='text' value='<?php echo $table_data[0]->nominal_setuju ?>' style='width:100%' readonly> </td>
        </tr>
        <?php else: ?>
        <input type='hidden' name='lembar_setuju' id='lembar_setuju' value='<?php echo htmlspecialchars((string) ($table_data[0]->lembar_setuju ?? '0'), ENT_QUOTES, 'UTF-8'); ?>'>
        <input type='hidden' name='nominal_setuju' id='nominal_setuju' value='<?php echo htmlspecialchars((string) ($table_data[0]->nominal_setuju ?? '0'), ENT_QUOTES, 'UTF-8'); ?>'>
        <?php endif; ?>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Depot Id:   </b> </td>
            <td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' style='width:100%' readonly> </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Nama Pjpur:   </b> </td>
            <td><input name='nama_pjpur' type='text' value='<?php echo $table_data[0]->nama_pjpur ?>' style='width:100%' readonly> </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Sumber Dana:   </b> </td>
            <td><input name='sumber_dana' type='text' value='<?php echo $table_data[0]->sumber_dana ?>' style='width:100%' readonly> </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Status Isi:   </b> </td>
            <td><input name='status_isi' type='text' value='<?php echo $table_data[0]->status_isi ?>' style='width:100%' > </td>
        </tr>

        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Alasan:   </b> </td>
            <td><input name='alasan' type='text' value='<?php echo $table_data[0]->alasan ?>' style='width:100%' > </td>
        </tr>

        <tr>
            <td style='width:40%' class='bg' > <b> Rekomendasi:   </b> </td>
            <td><input name='rekomendasi' type='text' value='<?php echo $table_data[0]->rekomendasi ?>' style='width:100%' readonly> </td>
        </tr>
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
            <td style='width:40%' class='bg' > <b> Kode RCC:   </b> </td>
            <td><input name='kode_rcc' type='text' value='<?php echo $table_data[0]->kode_rcc ?>' style='width:100%' > </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Kode Depo:   </b> </td>
            <td><input name='kode_depo' type='text' value='<?php echo $table_data[0]->kode_depo ?>' style='width:100%' > </td>
        </tr>

        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Status Order:   </b> </td>
            <td><input name='status_order' type='text' value='<?php echo $table_data[0]->status_order ?>' style='width:100%' > </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Status:   </b> </td>
            <td><input name='status' type='text' value='<?php echo $table_data[0]->status ?>' style='width:100%' > </td>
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
            <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Keterangan Batal:   </b> </td>
            <td><input name='keterangan_batal' type='text' value='<?php echo $table_data[0]->keterangan_batal ?>' style='width:100%' > </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg' > <b> Servicer:   </b> </td>
            <td><input name='servicer' type='text' value='<?php echo $table_data[0]->servicer ?>' style='width:100%' > </td>
        </tr>
        <tr hidden='true'>
            <td style='width:40%' class='bg'> <b> Max: </b> </td>
            <td><input name='maxnom' id='maxnom' type='text' style='width:100%' value="<?php echo $data_mesin[0]->max_nominal?>"  ></td>
        </tr>
    </table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   

<script>
    var isOperatorEdit = <?= $is_operator_edit ? 'true' : 'false'; ?>;
    document.addEventListener('DOMContentLoaded', function() {
        // #region agent log
        fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'eb5c7c'},body:JSON.stringify({sessionId:'eb5c7c',location:'orderpengisianatm_edit.php:DOMContentLoaded',message:'operator_edit_fields',data:{isOperatorEdit:isOperatorEdit,dueDateReadonly:document.getElementById('due_date').readOnly,nominalReadonly:document.getElementById('nominal_order').readOnly},timestamp:Date.now(),hypothesisId:'H1',runId:'operator-edit-fields'})}).catch(function(){});
        // #endregion
        const dueDateInput = document.getElementById('due_date');
        const d = new Date();
        const pad = n => String(n).padStart(2, '0');
        const today = `${d.getFullYear()}-${pad(d.getMonth() + 1)}-${pad(d.getDate())}`;
        if (isOperatorEdit) {
            dueDateInput.removeAttribute('readonly');
            dueDateInput.setAttribute('min', today);
            dueDateInput.addEventListener('input', function() {
                if (dueDateInput.value < today) {
                    alert('Tanggal tidak boleh kurang dari tanggal hari ini.');
                    dueDateInput.value = today;
                }
            });
        }
        // adding format number
		document.querySelector('input[name="denom"]').value = formatNumber(document.querySelector('input[name="denom"]').value);
		document.querySelector('input[name="lembar"]').value = formatNumberLembar(document.querySelector('input[name="lembar"]').value);
		document.querySelector('input[name="nominal_order"]').value = formatNumber(document.querySelector('input[name="nominal_order"]').value);
		var lembarSetujuInit = document.querySelector('input[name="lembar_setuju"]');
		if (lembarSetujuInit && lembarSetujuInit.type !== 'hidden') {
			lembarSetujuInit.value = formatNumberLembar(lembarSetujuInit.value);
		}
		document.querySelector('input[name="nominal_setuju"]').value = formatNumber(document.querySelector('input[name="nominal_setuju"]').value);

    });
</script>

<script type="text/javascript">

	function syncOperatorSetujuFields(lembar, nominal) {
		var lembarSetujuEl = document.querySelector('input[name="lembar_setuju"]');
		var nominalSetujuEl = document.querySelector('input[name="nominal_setuju"]');
		if (lembarSetujuEl && nominalSetujuEl) {
			lembarSetujuEl.value = lembar;
			nominalSetujuEl.value = nominal;
		}
	}

	function resetOrderNominalFields() {
		document.querySelector('input[name="lembar"]').value = "0";
		document.querySelector('input[name="nominal_order"]').value = "0";
		syncOperatorSetujuFields(0, 0);
	}

    function calculateMaxNominal() {
		var denom = unformatNumber(document.querySelector('input[name="denom"]').value);
		var lembar = unformatNumber(document.querySelector('input[name="lembar"]').value);
		var maxnom = unformatNumber(document.querySelector('input[name="maxnom"]').value);
		var nominal_order = denom * lembar;

		document.querySelector('input[name="nominal_order"]').value = formatNumber(nominal_order);
		syncOperatorSetujuFields(lembar, nominal_order);

        if (maxnom > 0 && nominal_order > maxnom) {
			Swal.fire({
			title: "Validasi gagal",
			text: "Jumlah lembar melebihi batas Maksimum Nominal!",
			showCancelButton: false,
			confirmButtonText: "Close",
			icon: "warning",
		}).then(function() {
			resetOrderNominalFields();
		});
		}
	}

	function filterNominalOrderInput(el) {
		if (!isOperatorEdit) {
			return;
		}
		el.value = formatNumber(el.value);
		calculateLembar();
	}

	function calculateLembar() {
		var denom = unformatNumber(document.querySelector('input[name="denom"]').value);
		var nominal = unformatNumber(document.querySelector('input[name="nominal_order"]').value);
		var maxnom = unformatNumber(document.querySelector('input[name="maxnom"]').value);

		if (denom <= 0 || nominal <= 0) {
			document.querySelector('input[name="lembar"]').value = "";
			return;
		}

		if (maxnom > 0 && nominal > maxnom) {
			Swal.fire({
				title: "Validasi gagal",
				text: "Nominal order melebihi batas Maksimum!",
				icon: "warning",
				confirmButtonText: "Close"
			}).then(function() {
				resetOrderNominalFields();
			});
			return;
		}

		var lembar = Math.floor(nominal / denom);
		document.querySelector('input[name="lembar"]').value = formatNumberLembar(String(lembar));
		syncOperatorSetujuFields(lembar, lembar * denom);
	}

	function calculateMaxNominalSetuju() {
		var denoms = unformatNumber(document.querySelector('input[name="denom"]').value);
		var lembarsetuju = unformatNumber(document.querySelector('input[name="lembar_setuju"]').value);
		var maxnom = unformatNumber(document.querySelector('input[name="maxnom"]').value);
		var nominal_setuju = denoms * lembarsetuju;

		document.querySelector('input[name="nominal_setuju"]').value = formatNumber(nominal_setuju);

        if (maxnom > 0 && nominal_setuju > maxnom) {
			Swal.fire({
			title: "Validasi gagal",
			text: "Jumlah lembar melebihi batas Maksimum Nominal setuju!",
			showCancelButton: false,
			confirmButtonText: "Close",
			icon: "warning",
		}).then(function() {
                document.querySelector('input[name="lembar_setuju"]').value = "0";
                document.querySelector('input[name="nominal_setuju"]').value = "0";
            });
        }
	}
	
</script>

 <script>
  const denom = document.getElementById('denom');
  const initialValueDenom = denom.value; // Store the initial value

  const lembar = document.getElementById('lembar');
  const initialValueLembar = lembar.value; // Store the initial value

  const nominal_order = document.getElementById('nominal_order');
  const initialValueNominal = nominal_order.value; // Store the initial value

  const lembar_setuju = document.getElementById('lembar_setuju');
  const initialValueLembarSetuju = lembar_setuju.value; // Store the initial value

  const nominal_setuju = document.getElementById('nominal_setuju');
  const initialValueNominalSetuju = nominal_setuju.value; // Store the initial value

  

	function formatNumber(num) {
		if (num === null || num === undefined || num === "") {
			return "";
		}

		num = num.toString().replace(/\D/g, '');
		return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
	}

	function formatNumberLembar(num) {
		if (num === null || num === undefined || num === "") {
			return "";
		}

		num = num.toString().replace(/\./g, '');
		return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
	}

	function unformatNumber(value) {
		return Number(String(value || '').replace(/\./g, '').replace(/\D/g, '')) || 0;
	}

  // Format the initial value on load
  denom.value = formatNumber(initialValueDenom);
  lembar.value = formatNumberLembar(initialValueLembar);
  nominal_order.value = formatNumber(initialValueNominal);
  if (lembar_setuju.type !== 'hidden') {
    lembar_setuju.value = formatNumberLembar(initialValueLembarSetuju);
  }
  nominal_setuju.value = formatNumber(initialValueNominalSetuju);


  // You might want to add an event listener if the value could change dynamically (e.g., via AJAX)
  // For example, if you have a button that updates the denom value:
  /*
  const updateButton = document.getElementById('updateDenomButton'); // Replace with your button ID

  updateButton.addEventListener('click', function() {
      // ... your code to fetch the new denom value ...
      const newDenomValue =  1234567; // Example. Replace with actual fetched value

      denomInput.value = formatNumber(newDenomValue);
  });
  */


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
