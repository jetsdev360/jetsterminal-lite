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
<h2 class="display-6 mb-0">Master Terminal Edit</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>                   
<input type='submit' value='Save'>
<button type="button"  onclick="history.back()">Back</button>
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
<td><input name='cashpoint_id' type='text' value='<?php echo $table_data[0]->cashpoint_id ?>' readonly> </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Kode Bank:   </b> </td>
<td><input name='kode_bank' type='text' value='<?php echo $table_data[0]->kode_bank ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nama Bank:   </b> </td>
<td><input name='nama_bank' type='text' value='<?php echo $table_data[0]->nama_bank ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Kode Cabang:   </b> </td>
<td><input name='kode_cabang' type='text' value='<?php echo $table_data[0]->kode_cabang ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nama Cabang:   </b> </td>
<td><input name='nama_cabang' type='text' value='<?php echo $table_data[0]->nama_cabang ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Singkatan:   </b> </td>
<td><input name='singkatan' type='text' value='<?php echo $table_data[0]->singkatan ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Alamat B1:   </b> </td>
<td><input name='alamatb1' type='text' value='<?php echo $table_data[0]->alamatb1 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat B2:   </b> </td>
<td><input name='alamatb2' type='text' value='<?php echo $table_data[0]->alamatb2 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat B3:   </b> </td>
<td><input name='alamatb3' type='text' value='<?php echo $table_data[0]->alamatb3 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Merk:   </b> </td>
<td><input name='merk' type='text' value='<?php echo $table_data[0]->merk ?>' > </td>
</tr>

<td style='width:40%' class='bg' > <b> Jenis:   </b> </td>
<td>
<select name='jenis'>
<option value='<?php echo $table_data[0]->jenis ?>'><?php echo $table_data[0]->jenis ?></option>
<option value='ATM'>ATM</option>
<option value='CRM'>CRM</option>
</select>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Denom:   </b> </td>
<td>
<select name='denom'>
<option value='<?php echo $table_data[0]->denom ?>'><?php echo $table_data[0]->denom ?></option>
<option value='100000'>100.000</option>
<option value='50000'>50.000</option>
</select>
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
<td><input name='lembar' type='text' value='<?php echo $table_data[0]->lembar ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Max Nominal:   </b> </td>
<td><input name='max_nominal' type='text' value='<?php echo $table_data[0]->max_nominal ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat A1:   </b> </td>
<td><input name='alamata1' type='text' value='<?php echo $table_data[0]->alamata1 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat A2:   </b> </td>
<td><input name='alamata2' type='text' value='<?php echo $table_data[0]->alamata2 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Alamat A3:   </b> </td>
<td><input name='alamata3' type='text' value='<?php echo $table_data[0]->alamata3 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Kode Pos:   </b> </td>
<td><input name='kodeposa' type='text' value='<?php echo $table_data[0]->kodeposa ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Depot Id:   </b> </td>
<td><input name='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Nama Pjpur:   </b> </td>
<td><input name='nama_pjpur' type='text' value='<?php echo $table_data[0]->nama_pjpur ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Pjpur:   </b> </td>
<td><input name='pjpur' type='text' value='<?php echo $table_data[0]->pjpur ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> alamat P1:   </b> </td>
<td><input name='alamatp1' type='text' value='<?php echo $table_data[0]->alamatp1 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> alamat P2:   </b> </td>
<td><input name='alamatp2' type='text' value='<?php echo $table_data[0]->alamatp2 ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> alamat P3:   </b> </td>
<td><input name='alamatp3' type='text' value='<?php echo $table_data[0]->alamatp3 ?>' > </td>
</tr>
				             
</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   
 </body>
