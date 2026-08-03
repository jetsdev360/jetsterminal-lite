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
$posisi_lower = strtolower((string) $posisi);
$status_ps_lower = strtolower((string) $status_ps);
$is_pjpur = ($posisi_lower === 'pjpur');
$is_cabang = in_array($posisi_lower, ['cabang', 'cabang_pooling'], true);
$hide_setuju_view = $is_pjpur;
$can_edit_setuju_view = $is_cabang;
$input_lock = $can_edit_setuju_view ? 'readonly' : 'disabled';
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
<h2 class="display-6 mb-0">Persetujuan Order Pengisian ATM</h2>
</div>
<div class="d-flex gap-2">
<form action='<?php echo $can_edit_setuju_view ? site_url('PersetujuanOrderpengisianatm/edit?ref_order=' . urlencode($table_data[0]->ref_order) . '&mesin_id=' . urlencode($table_data[0]->mesin_id)) : ''; ?>' method='post'>                   
<?php if ($can_edit_setuju_view): ?>
<button class="btn btn-block btn-success btn-sm" type="submit">
<i class="fa fa-check"></i> Submit
</button>
<?php endif; ?>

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
<input type='hidden' name='sumber_dana' id='sumber_dana' value='<?php echo htmlspecialchars((string) ($table_data[0]->sumber_dana ?? ''), ENT_QUOTES, 'UTF-8'); ?>'>
<input type='hidden' name='sumber_dana2' id='sumber_dana2' value='<?php echo htmlspecialchars((string) ($table_data[0]->sumber_dana2 ?? ''), ENT_QUOTES, 'UTF-8'); ?>'>
<input type='hidden' name='lembar1' id='lembar1' value='<?php echo htmlspecialchars((string) ($table_data[0]->lembar1 ?? '0'), ENT_QUOTES, 'UTF-8'); ?>'>
<input type='hidden' name='lembar2' id='lembar2' value='<?php echo htmlspecialchars((string) ($table_data[0]->lembar2 ?? '0'), ENT_QUOTES, 'UTF-8'); ?>'>
                
                 
<tr>
<td style='width:40%' class='bg' > <b> Mesin Id:   </b> </td>
<td>
	<input name='mesin_id' type='text' value='<?php echo $table_data[0]->mesin_id ?>' style='width:100%' <?php echo $input_lock; ?>> 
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
<td><input name='ref_order' type='text' value='<?php echo $table_data[0]->ref_order ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Order Date:   </b> </td>
<td><input name='order_date' type='date' value='<?php echo $table_data[0]->order_date ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Due Date:   </b> </td>
<td><input name='due_date' type='date' value='<?php echo $table_data[0]->due_date ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>


<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Nama Bank:   </b> </td>
<td><input name='nama_bank' type='text' value='<?php echo $table_data[0]->nama_bank ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Jenis:   </b> </td>
<td>
	<select name='jenis' style='width:100%' disabled>
<option value='<?php echo $table_data[0]->jenis ?>'><?php echo $table_data[0]->jenis ?></option>
<option value='ATM'>ATM</option>
<option value='CRM'>CRM</option>
</select>
</td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Alamat:   </b> </td>
<td><input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b>    </b> </td>
<td><input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b>    </b> </td>
<td><input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Kode Pos:   </b> </td>
<td><input name='kode_pos' type='text' value='<?php echo $table_data[0]->kode_pos ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Mata Uang:   </b> </td>
<td><input name='mata_uang' type='text' value='<?php echo $table_data[0]->mata_uang ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Denom:   </b> </td>
<td><input name='denom' id='denom' type='text' value='<?php echo $table_data[0]->denom ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
<td><input name='lembar' id='lembar' type='text' value='<?php echo $table_data[0]->lembar ?>'  onchange='calculateMaxNominal()' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nominal Order:   </b> </td>
<td><input name='nominal_order' id ='nominal_order' type='text' value='<?php echo $table_data[0]->nominal_order ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<?php if (!$hide_setuju_view): ?>
<tr>
<td style='width:40%' class='bg' > <b> Lembar Setuju:   </b> </td>
<td><input name='lembar_setuju' id='lembar_setuju' type='text' value='<?php echo $table_data[0]->lembar_setuju ?>' style='width:100%'
<?php if ($can_edit_setuju_view): ?>
 onkeypress="return /[0-9]/.test(event.key)" oninput='onLembarSetujuInput(this)' inputmode='numeric'
<?php else: ?>
 onchange='calculateMaxNominal()' <?php echo $input_lock; ?>
<?php endif; ?>
> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nominal Setuju:   </b> </td>
<td><input name='nominal_setuju' id='nominal_setuju' type='text' value='<?php echo $table_data[0]->nominal_setuju ?>' style='width:100%'
<?php if ($can_edit_setuju_view): ?>
 onkeypress="return /[0-9]/.test(event.key)" oninput='onNominalSetujuInput(this)' inputmode='numeric'
<?php else: ?>
 <?php echo $input_lock; ?>
<?php endif; ?>
> </td>
</tr>
<?php endif; ?>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Depot Id:   </b> </td>
<td><input name='depot_id' id='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Nama Pjpur:   </b> </td>
<td><input name='nama_pjpur' type='text' value='<?php echo $table_data[0]->nama_pjpur ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>

<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Alasan:   </b> </td>
<td><input name='alasan' type='text' value='<?php echo $table_data[0]->alasan ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Rekomendasi:   </b> </td>
<td><input name='rekomendasi' type='text' value='<?php echo $table_data[0]->rekomendasi ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> <?= htmlspecialchars($keterangan_label, ENT_QUOTES, 'UTF-8') ?>:   </b> </td>
<td><input name='keterangan' type='text' value='<?php echo $table_data[0]->keterangan ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Status Isi:   </b> </td>
<td><input name='status_isi' type='text' value='<?php echo $table_data[0]->status_isi ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> keterangan_batal:   </b> </td>
<td><input name='keterangan_batal' type='text' value='<?php echo $table_data[0]->keterangan_batal ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> servicer:   </b> </td>
<td><input name='servicer' type='text' value='<?php echo $table_data[0]->servicer ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>

<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Kode RCC:   </b> </td>
<td><input name='kode_rcc' type='text' value='<?php echo $table_data[0]->kode_rcc ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Kode Depo:   </b> </td>
<td><input name='kode_depo' type='text' value='<?php echo $table_data[0]->kode_depo ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>

<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Status Order:   </b> </td>
<td><input name='status_order' type='text' value='Accepted' style='width:100%' <?php echo $input_lock; ?> > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Status:   </b> </td>
<td><input name='status' type='text' value='2' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> User Id:   </b> </td>
<td><input name='userid' type='text' value='<?php echo $table_data[0]->userid ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Bank Approved:   </b> </td>
<td><input name='bank_approved' type='text' value='<?php echo $table_data[0]->bank_approved ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Pjpur Approved:   </b> </td>
<td><input name='pjpur_approved' type='text' value='<?php echo $table_data[0]->pjpur_approved ?>' style='width:100%' <?php echo $input_lock; ?>> </td>
</tr>

</table>          
</td>
<td valign='TOP'>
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
<table class='vault' style='width:100%' id='vaultList'>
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
</table></td>
</tr>
</table>                 
</form>
</div>
</main>   
<script type="text/javascript">

  const denom = document.getElementById('denom');
  const lembar = document.getElementById('lembar');
  const lembar1 = document.getElementById('lembar1');
  const lembar2 = document.getElementById('lembar2');
  const nominal_order = document.getElementById('nominal_order');
  const lembar_setuju = document.getElementById('lembar_setuju');
  const nominal_setuju = document.getElementById('nominal_setuju');

  function formatNumber(number) {
    return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
  }

  function unformatNumber(numberString) {
      return numberString.replace(/[.,]/g, '');
  }

  function formatNumberLembar(num) {
    var digits = String(num).replace(/\D/g, '');
    if (!digits) return '0';
    return formatNumber(digits);
  }

  function onLembarSetujuInput(el) {
    var digits = el.value.replace(/\D/g, '');
    el.value = formatNumberLembar(digits);
    calculateMaxNominal();
  }

  function onNominalSetujuInput(el) {
    var digits = el.value.replace(/\D/g, '');
    el.value = formatNumber(digits);
  }

  if (denom && denom.value) denom.value = formatNumber(denom.value);
  if (lembar && lembar.value) lembar.value = formatNumber(lembar.value);
  if (lembar1 && lembar1.type !== 'hidden' && lembar1.value) lembar1.value = formatNumber(lembar1.value);
  if (lembar2 && lembar2.type !== 'hidden' && lembar2.value) lembar2.value = formatNumber(lembar2.value);
  if (nominal_order && nominal_order.value) nominal_order.value = formatNumber(nominal_order.value);
  if (lembar_setuju && lembar_setuju.value) lembar_setuju.value = formatNumber(lembar_setuju.value);
  if (nominal_setuju && nominal_setuju.value) nominal_setuju.value = formatNumber(nominal_setuju.value);
    
	 $(document).ready(function() {
            getVaultDenom();
            // #region agent log
            fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'fb0872'},body:JSON.stringify({sessionId:'fb0872',location:'persetujuanorderpengisianatm_view.php:document.ready',message:'view page loaded',data:{hideSetuju:<?= $hide_setuju_view ? 'true' : 'false' ?>,canEditSetuju:<?= $can_edit_setuju_view ? 'true' : 'false' ?>,sumberDana1Visible:!!document.querySelector('td b')&&Array.from(document.querySelectorAll('td b')).some(function(el){return el.textContent.indexOf('Sumber Dana 1')>=0}),lembar1Visible:!!document.querySelector('input[name="lembar1"][type="text"]'),lembarSetujuVisible:!!document.getElementById('lembar_setuju')},timestamp:Date.now(),hypothesisId:'H1',runId:'pre-fix'})}).catch(function(){});
            // #endregion
        });

  
function calculateMaxNominal() {
    var denomEl = document.querySelector('input[name="denom"]');
    var lembarSetujuEl = document.querySelector('input[name="lembar_setuju"]');
    var nominalSetujuEl = document.querySelector('input[name="nominal_setuju"]');
    if (!denomEl || !lembarSetujuEl || !nominalSetujuEl) return;
    var denomVal = unformatNumber(denomEl.value);
    var lembarVal = unformatNumber(lembarSetujuEl.value);
    nominalSetujuEl.value = formatNumber(denomVal * lembarVal);
}

function getVaultDenom()
{
  $("#vaultList").empty();
    // Menggunakan AJAX untuk mengambil data
    denom = document.getElementById('denom').value;
    pjpur = document.getElementById('depot_id').value;
	sumber_dana = document.getElementById('sumber_dana').value;

	if (sumber_dana === 'BANK') {
    vault = 3;
	} else if (sumber_dana === 'PINDAH VAULT SISA KAS ATM') {
		vault = 4;
	} else if (sumber_dana === 'BATAL ISI ATM') {
		vault = 0;
	} else {
		vault = 0;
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



            $("#vaultList").append("<tr>" +
                                                "<th class='vault'>Denom</td>" +
                                                "<th class='vault'>Emisi</td>" +
                                                "<th class='vault'>Kualitas</td>" +
                                                "<th class='vault'>Lembar</td>" +
                                                
                                            "</tr>");



            for(var i=0; i<len; i++){
          
                //alert(response[i]['DENOM_ID']);
                $("#vaultList").append("<tr>" +
                                                "<td class='vault'>" + response[i]['DENOM_ID'] + "</td>" +
                                                "<td class='vault'>" + response[i]['EMISI'] + "</td>" +
                                                "<td class='vault'>" + response[i]['KUALITAS'] + "</td>" +
                                                "<td class='vault'>" + response[i]['LEMBAR'] + "</td>" +
                                                
                                            "</tr>");



            }
        }
    });
  }
	
</script>
 </body>
