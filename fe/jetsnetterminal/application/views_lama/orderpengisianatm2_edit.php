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
<h2 class="display-6 mb-0">Order Pengisian ATM Edit</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>                   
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
<td style='width:40%' class='bg' > <b>Tanggal:   </b> </td>
<td><input name='tanggal' type='date' value='<?php echo $table_data[0]->tanggal ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Bank:   </b> </td>
<td><input name='bank' type='text' value='<?php echo $table_data[0]->bank ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> PJPUR:   </b> </td>
<td><input name='pjpur' type='text' value='<?php echo $table_data[0]->pjpur ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Due Date:   </b> </td>
<td><input name='due_date' type='date' value='<?php echo $table_data[0]->due_date ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Ref Master:   </b> </td>
<td><input name='referenc_master' type='text' value='<?php echo $table_data[0]->referenc_master ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> State_ID:   </b> </td>
<td><input name='state_id' type='text' value='<?php echo $table_data[0]->state_id ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Cashp_ID:   </b> </td>
<td><input name='cashp_id' type='text' value='<?php echo $table_data[0]->cashp_id ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Nominal:   </b> </td>
<td><input name='nominal' type='text' value='<?php echo $table_data[0]->nominal ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
<td><input name='lembar' type='text' value='<?php echo $table_data[0]->lembar ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Denom:   </b> </td>
<td><input name='denom_id' type='text' value='<?php echo $table_data[0]->denom_id ?>' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Kode Cassette:   </b> </td>
<td><input name='kode_cassette' type='text' value='<?php echo $table_data[0]->kode_cassette ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> User Id:   </b> </td>
<td><input name='user_id' type='text' value='<?php echo $table_data[0]->user_id ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Sts Cassette:   </b> </td>
<td><input name='sts_cassette' type='text' value='<?php echo $table_data[0]->sts_cassette ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> User Svr:   </b> </td>
<td><input name='user_svr' type='text' value='<?php echo $table_data[0]->user_svr ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Type Cassette:   </b> </td>
<td><input name='type_cassette' type='text' value='<?php echo $table_data[0]->type_cassette ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Sts Isi:   </b> </td>
<td><input name='sts_isi' type='text' value='<?php echo $table_data[0]->sts_isi ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Emisi:   </b> </td>
<td><input name='emisi' type='text' value='<?php echo $table_data[0]->emisi ?>' > </td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Kualitas:   </b> </td>
<td><input name='kualitas' type='text' value='<?php echo $table_data[0]->kualitas ?>' > </td>
</tr>

</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   
 </body>
