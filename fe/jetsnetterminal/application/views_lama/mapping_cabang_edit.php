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
$dt2 = json_decode($bank);
$table_data2 = $dt2->data;
$dt3 = json_decode($pjpur);
$table_data3 = $dt3->data;
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Mapping Pooling Edit</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>                   
<!-- <input type='submit' value='Save'> -->
<!-- <button type="button"  onclick="history.back()">Back</button> -->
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


<!-- <tr>
<td style='width:40%' class='bg' > <b> Kode Cabang Pooling:   </b> </td>
<td><input name='kocab_pooling' type='text' value='<?php echo $table_data[0]->kocab_pooling ?>' disabled> </td>
</tr> -->

<tr>
<td style='width:40%' class='bg'><b>Kode Cabang Pooling:</b></td>
<td>
<select name="kocab_pooling" id="kocab_pooling" onchange="updateKocabPooling()" style='width:100%'>
    <option>Pilih Cabang Pooling</option>
    <?php if (!empty($table_data2)): ?>
        <?php foreach ($table_data2 as $item): 
            if ($item->tipe != 'cabang_pooling') {
                continue;
            }

            // Periksa apakah cabang sedang dipilih (untuk keperluan edit)
            $selected = ($item->kode_cabang == $table_data[0]->kocab_pooling) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

        ?>
        <option value="<?php echo $item->kode_cabang; ?>" data-nama_cabang_pooling="<?php echo $item->nama_cabang; ?>" <?php echo $selected; ?>>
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
<td style='width:40%' class='bg' > <b> Nama Cabang Pooling:   </b> </td>
<td><input name='nama_cabang_pooling' id='nama_cabang_pooling' type='text' value='<?php echo $table_data[0]->nama_cabang_pooling ?>' readonly> </td>
</tr>
<tr>
<td style='width:40%' class='bg'><b>Kode Cabang:</b></td>
<td>


<select name="kode_cabang" id="kode_cabang" onchange="updateKocab()" style='width:100%'>
    <option>Pilih Cabang</option>
    <?php if (!empty($table_data2)): ?>
        <?php foreach ($table_data2 as $item): 
            if ($item->tipe != 'cabang') {
                continue;
            }

            // Periksa apakah cabang sedang dipilih (untuk keperluan edit)
            $selected = ($item->kode_cabang == $table_data[0]->kode_cabang) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

        ?>
        <option value="<?php echo $item->kode_cabang; ?>" data-nama_cabang="<?php echo $item->nama_cabang; ?>" <?php echo $selected; ?>>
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
<td style='width:40%' class='bg' > <b> Nama Cabang:   </b> </td>
<td><input name='nama_cabang' id='nama_cabang' type='text' value='<?php echo $table_data[0]->nama_cabang ?>' readonly> </td>
</tr>
<tr>
		<td style='width:40%' class='bg'><b>Kode Depot:</b></td>
		<td>
		
		<select name="depot_id" id="depot_id" onchange="updateDepot()" style='width:100%'>
    <option>Pilih Depot</option>
    <?php if (!empty($table_data3)): ?>
        <?php foreach ($table_data3 as $item): 
            

            // Periksa apakah cabang sedang dipilih (untuk keperluan edit)
            $selected = ($item->depot_id == $table_data[0]->depot_id) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit

        ?>
        <option value="<?php echo $item->depot_id; ?>" data-depot="<?php echo $item->nama_pjpur; ?>" <?php echo $selected; ?>>
            <?php echo $item->depot_id; ?> - <?php echo $item->pjpur; ?>
        </option>
        <?php endforeach; ?>
    <?php else: ?>
        <option value="">No pickups available</option>
    <?php endif; ?>
</select>
		
		</td>
		</tr>
<tr>
<td style='width:40%' class='bg' > <b> PJPUR:   </b> </td>
<td><input name='pjpur' id='pjpur' type='text' value='<?php echo $table_data[0]->pjpur ?>' readonly> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Cut of Time:   </b> </td>
<td><input name='cut_off_time' type='time' value='<?php echo $table_data[0]->cut_off_time ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> ID:   </b> </td>
<td><input name='id' type='text' value='<?php echo $table_data[0]->id ?>' > </td>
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
function updateKocabPooling() {
    var select = document.getElementById('kocab_pooling');
    var ncInput = document.getElementById('nama_cabang_pooling');
    var selectedOption = select.options[select.selectedIndex];
    ncInput.value = selectedOption.getAttribute('data-nama_cabang_pooling');
}
</script>

<script>
function updateKocab() {
    var select = document.getElementById('kode_cabang');
    var ncInput = document.getElementById('nama_cabang');
    var selectedOption = select.options[select.selectedIndex];
    ncInput.value = selectedOption.getAttribute('data-nama_cabang');
}
</script>
<script>
function updateDepot() {
    var select = document.getElementById('depot_id');
    var dpInput = document.getElementById('pjpur');
    var selectedOption = select.options[select.selectedIndex];
    dpInput.value = selectedOption.getAttribute('data-depot');
}

$("#kocab_pooling").select2();
$("#kode_cabang").select2();
$("#depot_id").select2();
</script>
</body>
