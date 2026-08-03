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
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0"> Persetujuan Order management Kas Keluar  Cabang Pooling ke Cabang</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>                   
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
<input name='update' type='hidden' value='true'>
                
                 
<tr >
<td style='width:40%' class='bg' > <b> Order Date:   </b> </td>
<td><input name='order_date' type='date' value='<?php echo $table_data[0]->order_date ?>' readonly> </td>
</tr>
<tr >
<td style='width:40%' class='bg' > <b> Ref. Order:   </b> </td>
<td><input name='ref_order' type='text' value='<?php echo $table_data[0]->ref_order ?>' readonly> </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Kode Cabang Asal:   </b> </td>
<td><input name='kode_cabang_asal' type='text' value='<?php echo $table_data[0]->kode_cabang_asal ?>' > </td>
</tr>

<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Nama Cabang Asal:   </b> </td>
<td><input name='nama_cabang_asal' type='text' value='<?php echo $table_data[0]->nama_cabang_asal ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Kode Cabang Tujuan:   </b> </td>
<td><input name='kode_cabang_tujuan' type='text' value='<?php echo $table_data[0]->kode_cabang_tujuan ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Nama Cabang Tujuan:   </b> </td>
<td><input name='nama_cabang_tujuan' type='text' value='<?php echo $table_data[0]->nama_cabang_tujuan ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> CIT BY:   </b> </td>
<td><input name='cit_by' type='text' value='<?php echo $table_data[0]->cit_by ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Depot ID:   </b> </td>
<td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> PJPUR:   </b> </td>
<td><input name='pjpur' type='text' value='<?php echo $table_data[0]->pjpur ?>' > </td>
</tr>
<tr >
<td style='width:40%' class='bg' > <b> Denom:   </b> </td>
<td><input name='denom' type='text' value='<?php echo $table_data[0]->denom ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Currency:   </b> </td>
<td><input name='currency' type='text' value='<?php echo $table_data[0]->currency ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Type:   </b> </td>
<td><input name='type' type='text' value='<?php echo $table_data[0]->type ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
<td><input name='lembar' type='text' value='<?php echo $table_data[0]->lembar ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nominal:   </b> </td>
<td><input name='nominal' type='text' value='<?php echo $table_data[0]->nominal ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Kualitas:   </b> </td>
<td><input name='kualitas' type='text' value='<?php echo $table_data[0]->kualitas ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Total Order:   </b> </td>
<td><input name='total_order' type='text' value='<?php echo $table_data[0]->total_order ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> User ID:   </b> </td>
<td><input name='userid' type='text' value='<?php echo $table_data[0]->userid ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Bank Apporved:   </b> </td>
<td><input name='bank_approved' type='text' value='<?php echo $table_data[0]->bank_approved ?>' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Status:   </b> </td>
<td><input name='status' type='text' value='3' > </td>
</tr>
<tr hidden='true'>
<td style='width:40%' class='bg' > <b> Status Order:   </b> </td>
<td><input name='status_order' type='text' value='Accepted' > </td>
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
<td style='width:40%' class='bg' > <b> Atas Beban:   </b> </td>
<td><input name='atas_beban' type='text' value='<?php echo $table_data[0]->atas_beban ?>' > </td>
</tr>
</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   
 </body>
