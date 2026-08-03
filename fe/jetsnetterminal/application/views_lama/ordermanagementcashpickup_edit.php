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

$dt2 = json_decode($pickup);
$table_data2 = $dt2->data;
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Order Management Cash Pick Up Edit</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>                   
<input type="hidden" name="<?=$this->security->get_csrf_token_name();?>" value="<?=$this->security->get_csrf_hash();?>" style="display: none">				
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
                
                 

<tr>						
<td style='width:40%' class='bg' > <b> Cashpoint Id:   </b> </td>
<td> 
<select name="cashp_id" id="cashp_id" style='width:100%' onchange="updateCashpId()">
<?php if (!empty($table_data2)): ?>
<?php foreach ($table_data2 as $item): 
	 // Periksa apakah cashp_id sedang dipilih (untuk keperluan edit)
            $selected = ($item->cashp_id == $table_data[0]->cashp_id) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

	?>
<option value="<?php echo $item->cashp_id; ?>" data-sub_corporate_name="<?php echo $item->sub_corporate_name; ?>" <?php echo $selected; ?>>
<?php echo $item->cashp_id; ?> - <?php echo $item->sub_corporate_name; ?>
</option>
<?php endforeach; ?>
<?php else: ?>
<option value="">No pickups available</option>
<?php endif; ?>
</select>


</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Order Date:   </b> </td>
<td><input name='tanggal' type='date' style='width:100%' value='<?php echo $table_data[0]->tanggal ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Due Date:   </b> </td>
<td><input name='due_date' type='date' style='width:100%' value='<?php echo $table_data[0]->due_date ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Ref Order:   </b> </td>
<td><input name='ref_order' type='text' style='width:100%' value='<?php echo $table_data[0]->ref_order ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Nama Bank:   </b> </td>
<td><input name='nama_bank' type='text' style='width:100%' value='<?php echo $table_data[0]->nama_bank ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Jenis:   </b> </td>
<td>
	<select name='jenis' style='width:100%'>
<option value='<?php echo $table_data[0]->jenis ?>'><?php echo $table_data[0]->jenis ?></option>
<option value='ATM'>ATM</option>
<option value='CRM'>CRM</option>
</select>
</td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Alamat:   </b> </td>
<td><input name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b>    </b> </td>
<td><input name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b>    </b> </td>
<td><input name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Kode Pos:   </b> </td>
<td><input name='kode_pos' type='text' value='<?php echo $table_data[0]->kode_pos ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg'> <b> Mata Uang : </b> </td>
<td>
<select name='currency' style='width:100%'>
<option value='Pilih Mata Uang'>Pilih Mata Uang</option>
<option value='<?php echo $table_data[0]->currency ?>' <?php if ($table_data[0]->currency == 'IDR') echo 'selected'; ?>>IDR</option>
<option value='<?php echo $table_data[0]->currency ?>' <?php if ($table_data[0]->currency == 'USD') echo 'selected'; ?>>USD</option>
</select>
</td>
</tr>
<tr>
<td style='width:40%' class='bg'> <b> Denom : </b> </td>
<td>
<select name='denom' style='width:100%'>
<option value='Pilih Denom'>Pilih Denom</option>
<option value='<?php echo $table_data[0]->denom ?>' <?php if ($table_data[0]->denom == '100000') echo 'selected'; ?>>100000</option>
<option value='<?php echo $table_data[0]->denom ?>' <?php if ($table_data[0]->denom == '50000') echo 'selected'; ?>>50000</option>
</select>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
<td><input name='lembar' type='text' style='width:100%' value='<?php echo $table_data[0]->lembar ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nominal:   </b> </td>
<td><input name='nominal' type='text' style='width:100%' value='<?php echo $table_data[0]->nominal ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Depot Id:   </b> </td>
<td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Nama Pjpur:   </b> </td>
<td><input name='nama_pjpur' type='text' value='<?php echo $table_data[0]->nama_pjpur ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Rekomendasi:   </b> </td>
<td><input name='rekomendasi' type='text' value='<?php echo $table_data[0]->rekomendasi ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Alasan:   </b> </td>
<td><input name='alasan' type='text' value='<?php echo $table_data[0]->alasan ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Nominal Order:   </b> </td>
<td><input name='nominal_order' type='text' value='<?php echo $table_data[0]->nominal_order ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Nominal Setuju:   </b> </td>
<td><input name='nominal_setuju' type='text' value='<?php echo $table_data[0]->nominal_setuju ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Kode RCC:   </b> </td>
<td><input name='kode_rcc' type='text' value='<?php echo $table_data[0]->kode_rcc ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Kode Depo:   </b> </td>
<td><input name='kode_depo' type='text' value='<?php echo $table_data[0]->kode_depo ?>' > </td>
</tr>

<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Status Order:   </b> </td>
<td><input name='status_order' type='text' value='<?php echo $table_data[0]->status_order ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Status:   </b> </td>
<td><input name='status' type='text' value='<?php echo $table_data[0]->status ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> User Id:   </b> </td>
<td><input name='userid' type='text' value='<?php echo $table_data[0]->userid ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Bank Approved:   </b> </td>
<td><input name='bank_approved' type='text' value='<?php echo $table_data[0]->bank_approved ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Pjpur Approved:   </b> </td>
<td><input name='pjpur_approved' type='text' value='<?php echo $table_data[0]->pjpur_approved ?>' > </td>
</tr>

</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   

<script src="<?=base_url('assets/');?>js/select2.js"></script>
<script>
	function updateCashpId() {
    var select = document.getElementById('cashp_id');
    var ncInput = document.getElementById('sub_corporate_name');
    var selectedOption = select.options[select.selectedIndex];
    ncInput.value = selectedOption.getAttribute('data-sub_corporate_name');
}
$("#cashp_id").select2();
</script>
 </body>
