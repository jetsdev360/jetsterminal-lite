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
td div {
		font-family: tahoma;
		font-size: 12px;
		text-align: right;
	}
td.right {
    text-align: right;
}
th
{
font-family:tahoma;
font-size:12px;
font-weight:bold;
text-align: center !important;
}
</style>
<?php

$dt = json_decode($list);
$table_data = $dt->data;

$dt2 = json_decode($tid);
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
<h2 class="display-6 mb-0">Order Pengisian CRM</h2>

</div>
<div class="d-flex gap-2">

<button class='btn btn-block btn-success btn-sm' title='Add' data-toggle="modal" data-target="#modal_modem" >Add
<i class='fa fa-plus'></i>
</button>


</div>
</div>
</div>
<div class="card-body p-4">















</div>






<table id="datatablesSimple">
<thead>
<tr>

<th>TID</th>
<th>ORDER DATE</th>   
<th>DUE DATE</th> 
<th>REF ORDER</th>    
<th>DENOMINASI</th>
<th>LEMBAR</th>
<th>NOMINAL ORDER</th>  
<th>NOMINAL SETUJU</th>  
<th>STATUS ORDER</th> 
<th>ACTION </th>  

</tr>
</thead>



<tbody>

<?php 
// $posisi = $this->session->userdata('posisi');
// $bank = $this->session->userdata('nama');
// $depot = $this->session->userdata('depot_atm');
foreach($table_data as $d)
{
// 	if ($posisi == "BANK") {
// 	if ($d->nama_bank != $bank) {
// 		continue;
// 	}
// } elseif ($posisi == "PJPUR" || $posisi == "DEPO" ) {
// 	if ($d->depot_id != $depot) {
// 		continue;
// 	}
// }

echo "<tr>        
<td>$d->mesin_id</td>
<td>$d->order_date</td>            
<td>$d->due_date</td>
<td>$d->ref_order</td>
<td>
<table>
<tr><td class='right'>".number_format($d->denom1,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->denom2,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->denom3,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->denom4,0,',','.')."</td></tr>
</table>
</td>
<td>
<table>
<tr><td class='right'>".number_format($d->lembar1,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->lembar2,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->lembar3,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->lembar4,0,',','.')."</td></tr>
</table>
</td>

<td>
<table>
<tr><td class='right'>".number_format($d->nominal_order1,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->nominal_order2,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->nominal_order3,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->nominal_order4,0,',','.')."</td></tr>
</table>
</td>

<td>
<table>
<tr><td class='right'>".number_format($d->nominal_setuju1,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->nominal_setuju2,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->nominal_setuju3,0,',','.')."</td></tr>
<tr><td class='right'>".number_format($d->nominal_setuju4,0,',','.')."</td></tr>
</table>
</td>
<td>$d->status_order</td>

<td>
<center>
<table>
<tr>
<td> 
<form action='Orderpengisiancrm/view' method='GET' onsubmit='' style='display: inline;'>
<input name='ref_order' type='hidden' value='$d->ref_order'>
<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
</form>
</td>
<td> 
<form action='Orderpengisiancrm/edit' method='GET' onsubmit='return confirmEdit()' style='display: inline;'>
<input name='ref_order' type='hidden' value='$d->ref_order'>
<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
</form>
</td>
<td>	
<form action='' method='POST' onsubmit='return confirmDelete()'>
<input name='delete' type='hidden' value='true'>
<input name='ref_order' type='hidden' value='$d->ref_order'>
<button class='btn btn-block btn-danger btn-sm' title='Delete'><i class='fa fa-trash'></i></button>
</form>
</td>
</tr>
</table>
</center>
</td>
</tr>";
}
?>





</tbody>
</table>































</div>











</main>





























<div class="modal" id="modal_modem">
<div class="modal-dialog modal-lg">
<div class="modal-content">

<!-- Header Modal -->
<div class="modal-header">
<h4 class="modal-title">Tambah Order Pengisian CRM</h4>
<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
<i class="fa fa-times"></i> 
</button>

</div>

<form action='<?=base_url("Orderpengisiancrm/add")?>' id='submitForm' method='POST'enctype="multipart/form-data">
<input type='hidden' name='add' value='true'>
<div class="modal-body">
<table class='search' style='width:100%'>

<tr>
<td style='width:20%' class='bg' > <b> Mesin Id:   </b> </td>
<td> 


<!-- <select  name='mesin_id' id='mesin_id' onchange="updateDenom();calculateMaxNominal(); valTIDDate();getRekomendasi();" style='width:100%'> -->
	<select  name='mesin_id' id='mesin_id' style='width:100%' onchange="updateDenom();">
		<option value="Pilih TID">Pilih TID</option>
            <?php if (!empty($table_data2)): ?>
                <?php foreach ($table_data2 as $item): 
					
					?>
					<option value="<?php echo $item->Cashpoint_id; ?>" 
					    data-denom1="<?php echo $item->Denom1; ?>" 
						data-denom2="<?php echo $item->Denom2; ?>" 
						data-denom3="<?php echo $item->Denom3; ?>" 
						data-denom4="<?php echo $item->Denom4; ?>"  
						data-depot="<?php echo $item->Depot_Id; ?>"
						data-sentra_kas="<?php echo $item->Sentra_kas; ?>"
					
						>

                        <?php echo $item->Cashpoint_id; ?> - <?php echo $item->Merk; ?> - <?php echo $item->Cashpoint_Name; ?> 
                    </option>
                <?php endforeach; ?>
            <?php else: ?>
                <option value="">No pickups available</option>
            <?php endif; ?>
        </select>
</td>
</tr>

<tr>
<td style='width:20%' class='bg'> <b> Referensi: </b> </td>
<!-- <td> <input name='ref_order' type='' style='width:100%' value="<?="JN-OPA-".rand(100, 10000)?>" readonly></td> -->
<td> <input name='ref_order' type='' style='width:100%' value="<?= $generateref ?>" readonly></td>
</tr>



<tr>
<td style='width:20%' class='bg' > <b> Order Date:   </b> </td>
<td> <input name='order_date' id='order_date' type='date' style='width:100%'></td>
</tr>

<tr>
<td style='width:20%' class='bg' > <b> Due Date:   </b> </td>
<td> <input name='due_date' id='due_date' type='date' style='width:100%'></td>
</tr>

<tr hidden ='true'>
<td style='width:20%' class='bg' > <b> Cabang:   </b> </td>
<td> <input name='nama_bank' type='' style='width:100%'></td>
</tr>

<tr hidden ='true'>
<td style='width:20%' class='bg' > <b> Jenis Terminal:   </b> </td>
<td> 
<select name='jenis'>
<option value='CRM'>CRM</option>
</select>
</td>
</tr>


<tr hidden ='true'>
<td style='width:20%' class='bg' > <b> Alamat:   </b> </td>
<td> <input name='alamat1' type='' style='width:100%'></td>
</tr>

<tr hidden ='true'>
<td >  </td>
<td> <input name='alamat2' type='' style='width:100%'></td>
</tr>
<tr hidden ='true'>
<td style='width:40%' >  </td>
<td> <input name='alamat3' type='' style='width:100%'></td>
</tr>

<tr hidden ='true'>
<td style='width:20%' class='bg' > <b> Kode Pos:   </b> </td>
<td> <input name='kode_pos' type='' style='width:100%'></td>
</tr>



<tr>
<td style='width:20%' class='bg' > <b> Mata Uang:   </b> </td>
<td> <input name='mata_uang' type='' style='width:100%' value='IDR'></td>
</tr>

<tr>
<td style='width:20%' class='bg'> <b> Denom: </b> </td>
<td>
<table>
<td><input name='denom1' id='denom1' type='text' style='width:100%; text-align: right;'  readonly></td>
<td><input name='denom2' id='denom2' type='text' style='width:100%; text-align: right;' readonly></td>
<td><input name='denom3' id='denom3' type='text' style='width:100%; text-align: right;' readonly></td>
<td><input name='denom4' id='denom4' type='text' style='width:100%; text-align: right;' readonly></td>
</tr>

<tr hidden='true'>
<td style='width:20%' class='bg'> <b> Denom: </b> </td>
<td>
<td><input name='denom1x' id='denom1x' type='number' style='width:100%'></td>
<td><input name='denom2x' id='denom2x' type='number' style='width:100%'></td>
<td><input name='denom3x' id='denom3x' type='number' style='width:100%'></td>
<td><input name='denom4x' id='denom4x' type='number' style='width:100%'></td>
</tr>
</table>
</td>
</tr>



<tr>
<td style='width:20%' class='bg'> <b> Lembar: </b> </td>
<td>
<table>
<tr>
<td><input name='lembar1' id='lembar1' type='number' style='width:100%; text-align: right;'
oninput="calculateMaxNominal1(); this.value = formatNumberLembar(this.value);"></td>
<td><input name='lembar2' id='lembar2' type='number' style='width:100%; text-align: right;'
oninput="calculateMaxNominal2(); this.value = formatNumberLembar(this.value);"></td>
<td><input name='lembar3' id='lembar3' type='number' style='width:100%; text-align: right;'
oninput="calculateMaxNominal3(); this.value = formatNumberLembar(this.value);"></td>
<td><input name='lembar4' id='lembar4' type='number' style='width:100%; text-align: right;'
oninput="calculateMaxNominal4(); this.value = formatNumberLembar(this.value);"></td>
</tr>
</table>
</td>
</tr>

<tr>
<td style='width:20%' class='bg'> <b> Nominal Order: </b> </td>
<td>
<table>
<tr>
<td><input name='nominal_order1' id='nominal_order1' type='' style='width:100%; text-align: right;'
oninput="this.value = formatNumber(this.value);"></td>
<td><input name='nominal_order2' id='nominal_order2' type='' style='width:100%; text-align: right;'
oninput="this.value = formatNumber(this.value);"></td>
<td><input name='nominal_order3' id='nominal_order3' type='' style='width:100%; text-align: right;'
oninput="this.value = formatNumber(this.value);"></td>
<td><input name='nominal_order4' id='nominal_order4' type='' style='width:100%; text-align: right;'
oninput="this.value = formatNumber(this.value);"></td>
</tr>
</table>
</td>
</tr>

<tr  hidden='true'>
<td style='width:20%' class='bg'> <b> Max Lembar: </b> </td>
<td>

<table>
<tr>
<td><input name='nominal1' type='' style='width:100%'></td>
<td><input name='nominal2' type='' style='width:100%'></td>
<td><input name='nominal3' type='' style='width:100%'></td>
<td><input name='nominal4' type='' style='width:100%'></td>
</tr>
</table>
</td>
</tr>

<tr hidden ='true'>
<td style='width:20%' class='bg' > <b> Depot Id:   </b> </td>
<td> <input name='depot_id' id='depot_id' type='' style='width:100%'></td>
</tr>

<tr hidden ='true'>
<td style='width:20%' class='bg' > <b> Nama PJPUR:   </b> </td>
<td> <input name='nama_pjpur' type='' style='width:100%'></td>
</tr>



<!-- <tr >
<td style='width:40%' class='bg' > <b> Nominal Order:   </b> </td>
<td> <input name='nominal_order' type='' style='width:100%'></td>
</tr> -->
<tr>
<td style='width:20%' class='bg'> <b> Total Order: </b> </td>
<td> <input name='total' id='total' type='text'  style='width:100%' ></td>
</tr>
<tr>
<td style='width:20%' class='bg'> <b> Rekomendasi: </b> </td>
<td> <input name='rekomendasi' id='rekomendasi' type='text'  style='width:100%' ></td>
</tr>
<tr>
<td style='width:20%' class='bg'> <b> Keterangan: </b> </td>
<td> <input name='keterangan' id='keterangan' placeholder='-' value='-' type='' style='width:100%'></td>
</tr>



<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Kode RCC:   </b> </td>
<td> <input name='kode_rcc' id='kode_rcc' type='' style='width:100%'></td>
</tr>

<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Kode Depo:   </b> </td>
<td> <input name='kode_depo' type='' style='width:100%'></td>
</tr>





<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Alasan Tidak Sesuai Rekomendasi :   </b> </td>
<td> 
<select name='alasan'>
<option value='KEBUTUHAN TINGGI'>KEBUTUHAN TINGGI</option>
<option value='KEBUTUHAN RENDAH'>KEBUTUHAN RENDAH</option>
<option value='KEBUTUHAN KHUSUS'>KEBUTUHAN KHUSUS</option>
<option value='-'>-</option>
</select>
</td>
</tr>

<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Status:   </b> </td>
<td> <input name='status' type='' style='width:100%' value='1'></td>
</tr>

<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Status Order:   </b> </td>
<td> <input name='status_order' type='' style='width:100%' ></td>
</tr>

<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> User:   </b> </td>
<td> <input name='userid' type='' value='<?=$this->session->userdata('user_id')?>'style='width:100%'></td>
</tr>

<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Bank Approved:   </b> </td>
<td> <input name='bank_approved' type='' style='width:100%'></td>
</tr>

<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> PJPUR Approved:   </b> </td>
<td> <input name='pjpur_approved' type='' style='width:100%'></td>
</tr>

<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Setuju 1:   </b> </td>
<td> <input name='setuju1' type='' style='width:100%'></td>
</tr>
<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Setuju 2:   </b> </td>
<td> <input name='setuju2' type='' style='width:100%'></td>
</tr>
<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Setuju 3:   </b> </td>
<td> <input name='setuju3' type='' style='width:100%'></td>
</tr>
<tr hidden ='true'>
<td style='width:40%' class='bg' > <b> Setuju 4:   </b> </td>
<td> <input name='setuju4' type='' style='width:100%'></td>
</tr>



<tr>
<td>

</td>
<td style='text-align:right'>
<button class="btn btn-block btn-success btn-sm" type="button" onclick="addUser()">
<i class="fa fa-save"></i> Save
</button>
</td>
</tr>
</table>

</form>

<script>

function addUser()
{
document.getElementById('submitForm').submit();
}

</script>

</div>


<div class="modal-footer">


</div>

</div>
</div>
</div>




<div class="modal" id="modal_router1">
<div class="modal-dialog">
<div class="modal-content">

<!-- Header Modal -->
<div class="modal-header">
<h4 class="modal-title">Tambah Sensor Router</h4>
<button type="button" class="close" data-dismiss="modal">&times;</button>
</div>

<div class="modal-body">
<div class="form-group">
<label for="exampleFormControlInput1">Tag Sensor</label>
<select  class="form-control" id="tag_add_router" name="tag_add_router"  required>
<option Value = "">Pilih</option>
<?php foreach($Tag_router as $tr){ ?>
<option value="<?= $tr->tag?>"><?php echo ($tr->tag);?></option>
<?php  } ?>
</select>
</div>

<div class="form-group">
<label for="exampleFormControlInput1"> Nama Sensor</label>
<input class='form-control' type='text' id="sensor_name_add_router" name="sensor_name_add_router"  required>
</div>

<div class="form-group">
<label for="exampleFormControlInput1"> OID</label>
<input class='form-control' type='text' id="oid_add_router" name="oid_add_router"  required>
</div>

</div>


<div class="modal-footer">
<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
<button type="button" onclick="onrouter()"  class="btn btn-primary">Simpan</button>
</div>

</div>
</div>
</div>


<script src="<?=base_url('assets/');?>js/select2.js"></script>
<script>
    
	// In your Javascript (external .js resource or <script> tag)


$("#mesin_id").select2({
		dropdownParent:$("#modal_modem")});
</script>
<script>/*
function showModal() {
var tagSensor = document.getElementById('tag_add_modem').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value=''; 
var nilaiOID = document.getElementById('oid_add_modem').value=''; 
$('#modal_modem').modal('show');
}
function showModal1() {
var tagSensor = document.getElementById('tag_add_router').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value=''; 
var nilaiOID = document.getElementById('oid_add_router').value=''; 
$('#modal_router1').modal('show');
}*/
</script>


<script>
function updateDenom() {
    var select = document.getElementById('mesin_id');
    var denomInput1 = document.getElementById('denom1');
	var denomInput2 = document.getElementById('denom2');
	var denomInput3 = document.getElementById('denom3');
	var denomInput4 = document.getElementById('denom4');
	//var denomInput2 = document.getElementById('denom1x');
	 var depotInput = document.getElementById('depot_id');
	// var maxnomInput = document.getElementById('maxnom');
	var kode_rccInput = document.getElementById('kode_rcc');
    var selectedOption = select.options[select.selectedIndex];
    denomInput1.value = selectedOption.getAttribute('data-denom1');
	denomInput2.value = selectedOption.getAttribute('data-denom2');
	denomInput3.value = selectedOption.getAttribute('data-denom3');
	denomInput4.value = selectedOption.getAttribute('data-denom4');
	//denomInput2.value = selectedOption.getAttribute('data-denom');
	var denomValue1 = selectedOption.getAttribute('data-denom1');
	var denomValue2 = selectedOption.getAttribute('data-denom2');
	var denomValue3 = selectedOption.getAttribute('data-denom3');
	var denomValue4 = selectedOption.getAttribute('data-denom4');
	 depotInput.value = selectedOption.getAttribute('data-depot');
	// maxnomInput.value = selectedOption.getAttribute('data-maxnom');
	kode_rccInput.value = selectedOption.getAttribute('data-sentra_kas');

	denomInput1.value = formatNumber(denomValue1);
	denomInput2.value = formatNumber(denomValue2);
	denomInput3.value = formatNumber(denomValue3);
	denomInput4.value = formatNumber(denomValue4);
}	
function formatNumber(num) {
    if (num === null || num === undefined || num === "") {
        return ""; // Handle cases where data-denom might be empty or missing.
    }

    num = num.toString().replace(/\./g, ''); // Remove existing periods
    return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
}

function formatNumberLembar(num) {
    if (num === null || num === undefined || num === "") {
        return ""; // Handle cases where data-denom might be empty or missing.
    }

    num = num.toString().replace(/\./g, ''); // Remove existing periods
    return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
}

function onmodem() {
$('#modal_modem').modal('hide');
var tagSensor = document.getElementById('tag_add_modem').value; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value; 
var nilaiOID = document.getElementById('oid_add_modem').value; 
var tbody = $('#b'); 
event.preventDefault();
$('<tr class="added-container1">' +
'<td>' +
'<input type="text" class="form-control" name="tag_sensorm[]" value="' + tagSensor + '" hidden>' +
'' + tagSensor + '</td>' +
'<td>' +
'<input type="text" class="form-control" name="nsensorm[]" value="' + nilaiNamaSensor + '" hidden>' +
'' + nilaiNamaSensor + '</td>' +
'<td>' +
'<input type="text" class="form-control" name="oidm[]" value="' + nilaiOID + '" hidden>' +
'' + nilaiOID + '</td>' +
'<td>' +
'<button class="btn btn-danger remove-button">x</button>' +
'</td>' +
'</tr>').appendTo(tbody);

var tagSensor = document.getElementById('tag_add_modem').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_modem').value=''; 
var nilaiOID = document.getElementById('oid_add_modem').value=''; 
}

$('body').on('click', '.remove-button', function () {
$(this).closest('.added-container1').remove();
});


function onrouter() {
$('#modal_router1').modal('hide');
var tagSensor = document.getElementById('tag_add_router').value; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value; 
var nilaiOID = document.getElementById('oid_add_router').value; 
var tbody = $('#c'); 
event.preventDefault();
$('<tr class="added-container">' +
'<td>' +
'<input type="text" class="form-control" name="tag_sensorr[]" value="' + tagSensor + '" hidden>' +
'' + tagSensor + '</td>' +
'<td>' +
'<input type="text" class="form-control" name="nsensorr[]" value="' + nilaiNamaSensor + '" hidden>' +
'' + nilaiNamaSensor + '</td>' +
'<td>' +
'<input type="text" class="form-control" name="oidr[]" value="' + nilaiOID + '" hidden>' +
'' + nilaiOID + '</td>' +
'<td>' +
'<button class="btn btn-danger remove-button1">x</button>' +
'</td>' +
'</tr>').appendTo(tbody);

var tagSensor = document.getElementById('tag_add_router').value=''; 
var nilaiNamaSensor = document.getElementById('sensor_name_add_router').value=''; 
var nilaiOID = document.getElementById('oid_add_router').value=''; 
}

$('body').on('click', '.remove-button1', function () {
$(this).closest('.added-container').remove();
});
/*
function onrouter1() {
var tambahkotak1 = $('#c');
event.preventDefault();

$('<div id="e" class="added-container">' +
'<div class="form-group col-md-3">' +
'<label for="exampleFormControlInput1">Tag Sensor</label>' +
'<select  class="form-control" id="tag_sensorr[]" name="tag_sensorr[]"  required>'+
'<option Value = "">Pilih</option>'+
'<?php foreach($Tag_router as $tr){ ?>'+
'<option value="<?= $tr->tag?>"><?php echo ($tr->tag);?></option>'+
'<?php  } ?>'+
'</select>'+
'</div>' +
'<div class="form-group col-md-3">' +
'<label for="exampleFormControlInput1">Nama Sensor</label>' +
'<input type="text" class="form-control" id="nsensorr[]" name="nsensorr[]">' +
'</div>' +
'<div class="form-group col-md-3">' +
'<label for="exampleFormControlInput1">OID</label>' +
'<input type="text" class="form-control" id="oidr[]" name="oidr[]">' +
'</div>' +
'<div class="form-group col-md-3">' +
'<button class="btn btn-danger remove-button1" style="height:35px; width:35px; float:right;">x</button>' +
'</div>' +
'</div>').appendTo(tambahkotak1);
}

$('body').on('click', '.remove-button1', function () {
$(this).closest('.added-container').remove();
});*/
</script>
<script type="text/javascript">
function confirmDelete() {
return confirm('Are you sure you want to Delete this item?');
}
//  function confirmEdit() {
//   return confirm('Are you sure you want to Edit this item?');
// }
</script>
<script>
document.getElementById('editButton').addEventListener('click', function() {
if (confirmEdit()) {
const mesinId = this.getAttribute('data-mesin-id');
window.location.href = `Orderpengisianatm/edit?mesin_id=${mesinId}`;
}
});

function confirmEdit() {
return confirm('Are you sure you want to edit this?');
}
</script>
<script type="text/javascript">
//1	
function updateTotalOrder() {
    // Ambil nilai nominal order, hilangkan titik, dan konversi ke integer
    var n1 = parseInt(document.getElementById('nominal_order1').value.replace(/\./g, '') || 0);
    var n2 = parseInt(document.getElementById('nominal_order2').value.replace(/\./g, '') || 0);
    var n3 = parseInt(document.getElementById('nominal_order3').value.replace(/\./g, '') || 0);
    var n4 = parseInt(document.getElementById('nominal_order4').value.replace(/\./g, '') || 0);
    var total = n1 + n2 + n3 + n4;
    // Format total dengan titik ribuan
    document.getElementById('total').value = total.toLocaleString('id-ID');
}

// Panggil updateTotalOrder setiap kali nominal order berubah
document.getElementById('lembar1').addEventListener('input', updateTotalOrder);
document.getElementById('lembar2').addEventListener('input', updateTotalOrder);
document.getElementById('lembar3').addEventListener('input', updateTotalOrder);
document.getElementById('lembar4').addEventListener('input', updateTotalOrder);

function calculateMaxNominal1() {
    var denom1 = document.getElementById('denom1').value.replace(/\./g, '');
    var lembar1Input = document.getElementById('lembar1');
    var lembar1 = lembar1Input.value;
    var nominal_order1 = 0;

    // Batasi lembar1 maksimal 2500
    if (lembar1 > 2500) {
        lembar1 = 2500;
        lembar1Input.value = 2500;
        alert('Lembar maksimal hanya 2500');
    }

    if (denom1 && lembar1) {
        nominal_order1 = parseInt(denom1) * parseInt(lembar1);
    }
    document.getElementById('nominal_order1').value = nominal_order1;

	var formattedNominal1 = nominal_order1.toLocaleString('id-ID'); // Indonesian Rupiah
        console.log(formattedNominal1);
		document.querySelector('input[name="nominal_order1"]').value = formattedNominal;
		updateTotalOrder();
		
}
//2
function calculateMaxNominal2() {
    var denom2 = document.getElementById('denom2').value.replace(/\./g, '');
    var lembar2Input = document.getElementById('lembar2');
    var lembar2 = lembar2Input.value;
    var nominal_order2 = 0;

    // Batasi lembar1 maksimal 2500
    if (lembar2 > 2500) {
        lembar2 = 2500;
        lembar2Input.value = 2500;
        alert('Lembar maksimal hanya 2500');
    }

    if (denom2 && lembar2) {
        nominal_order2 = parseInt(denom2) * parseInt(lembar2);
    }
    document.getElementById('nominal_order2').value = nominal_order2;

	var formattedNominal2 = nominal_order2.toLocaleString('id-ID'); // Indonesian Rupiah
        console.log(formattedNominal2);
		document.querySelector('input[name="nominal_order2"]').value = formattedNominal;
		updateTotalOrder();
}
//3
function calculateMaxNominal3() {
    var denom3 = document.getElementById('denom3').value.replace(/\./g, '');
    var lembar3Input = document.getElementById('lembar3');
    var lembar3 = lembar3Input.value;
    var nominal_order3 = 0;

    // Batasi lembar1 maksimal 2500
    if (lembar3 > 2500) {
        lembar3 = 2500;
        lembar3Input.value = 2500;
        alert('Lembar maksimal hanya 2500');
    }

    if (denom3 && lembar3) {
        nominal_order3 = parseInt(denom3) * parseInt(lembar3);
    }
    document.getElementById('nominal_order3').value = nominal_order3;

	var formattedNominal3 = nominal_order3.toLocaleString('id-ID'); // Indonesian Rupiah
        console.log(formattedNominal3);
		document.querySelector('input[name="nominal_order3"]').value = formattedNominal;
		updateTotalOrder();

}
//4
function calculateMaxNominal4() {
    var denom4 = document.getElementById('denom4').value.replace(/\./g, '');
    var lembar4Input = document.getElementById('lembar4');
    var lembar4 = lembar4Input.value;
    var nominal_order4 = 0;

    // Batasi lembar1 maksimal 2500
    if (lembar4 > 2500) {
        lembar4 = 2500;
        lembar4Input.value = 2500;
        alert('Lembar maksimal hanya 2500');
    }

    if (denom4 && lembar4) {
        nominal_order4 = parseInt(denom4) * parseInt(lembar4);
    }
    document.getElementById('nominal_order4').value = nominal_order4;

	var formattedNominal4 = nominal_order4.toLocaleString('id-ID'); // Indonesian Rupiah
        console.log(formattedNominal4);
		document.querySelector('input[name="nominal_order4"]').value = formattedNominal;
		updateTotalOrder();

}
</script>
<script>
        // JavaScript to set current date as the default value
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('order_date').value = today;
        });
    </script>

		 <script>
        // JavaScript to set current date as the default value
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('due_date').value = today;
        });
    </script>

	<script>
    document.addEventListener('DOMContentLoaded', function() {
        const dueDateInput = document.getElementById('due_date');
        const today = new Date().toISOString().split('T')[0]; // Mengambil tanggal hari ini dalam format YYYY-MM-DD
        dueDateInput.setAttribute('min', today); // Menetapkan atribut min dengan tanggal hari ini

        dueDateInput.addEventListener('input', function() {
            if (dueDateInput.value < today) {
                alert('Tanggal tidak boleh kurang dari tanggal hari ini.');
                dueDateInput.value = today; // Mengatur ulang tanggal ke hari ini jika tanggal tidak valid
            }
        });
    });
</script>


</body>
