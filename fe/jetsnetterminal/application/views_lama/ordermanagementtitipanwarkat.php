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

$dt = json_decode($list);
$table_data = $dt->data;

$dt2 = json_decode($mesin);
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
<h2 class="display-6 mb-0">Order Management Titipan Warkat</h2>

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

<th>TANGGAL</th>
<th>CASHPOINT ID</th>   
<th>REF ORDER</th>  
<th>CURRENCY</th>
<th>NOMINAL</th>   
<th>ACTION </th>  

</tr>
</thead>



<tbody>

<?php 
foreach($table_data as $d)
{
$cmtpData = base64url_encode($d->cashp_id."__JETS__".$d->ref_order);
echo "<tr>        
<td>$d->tanggal</td>
<td>$d->cashp_id</td>            
<td>$d->ref_order</td>
<td>$d->currency</td>
<td>".number_format($d->nominal,2,',','.')."</td>
<td>
<center>
<table>
<tr>
<td> 
<form action='Ordermanagementtitipanwarkat/view' method='POST' onsubmit='' style='display: inline;'>
<input name='cashp_id' type='hidden' value='$cmtpData'>
<button class='btn btn-block btn-info btn-sm' title='Detail'><i class='fa fa-eye'></i></button>
</form>
</td>
<td> 
<form action='Ordermanagementtitipanwarkat/edit' method='POST' onsubmit='return confirmEdit(event, this)' style='display: inline;'>
<input name='cashp_id' type='hidden' value='$cmtpData'>
<button class='btn btn-block btn-primary btn-sm' title='Edit'><i class='fa fa-edit'></i></button>
</form>
</td>
<td>	
<form action='' method='POST' onsubmit='return confirmDelete(event, this)' style='display: inline;'>
<input name='delete' type='hidden' value='true'>
<input name='cashp_id' type='hidden' value='$cmtpData'>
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
<div class="modal-dialog">
<div class="modal-content"  style='width: 100%;'>

<!-- Header Modal -->
<div class="modal-header">
<h4 class="modal-title">Order Management Titipan Warkat</h4>
<button class="btn btn-block btn-danger btn-sm" type="button" class="close" data-dismiss="modal">
<i class="fa fa-times"></i> 
</button>
</div>

<form action='' id='submitForm' method='POST'>
<input type='hidden' name='add' value='true'>
<div class="modal-body">
<table class='search' style='width:100%'>


						<tr>
						<td style='width:40%' class='bg' > <b> Cashpoint Id:   </b> </td>
						<td> 
						<select name="cashp_id" id="cashp_id">
																						<?php if (!empty($table_data2)): ?>
																								<?php foreach ($table_data2 as $item): ?>
																										<option value="<?php echo $item->cashpoint_id; ?>">
																												<?php echo $item->cashpoint_id; ?>	<?php echo $item->merk; ?>
																										</option>
																								<?php endforeach; ?>
																						<?php else: ?>
																								<option value="">No pickups available</option>
																						<?php endif; ?>
																				</select></td>
						</tr>

						

						<tr>
						<td style='width:40%' class='bg' > <b> Tanggal:   </b> </td>
						<td> <input name='tanggal' id='tanggal' type='date' style='width:100%'></td>
						</tr>

						<tr>
						<td style='width:40%' class='bg' > <b> Reff Order:   </b> </td>
						<td> <input name='ref_order' id='ref_order' type='' style='width:100%'></td>
						</tr>

							<tr >
						<td style='width:40%' class='bg' > <b> Due Date :   </b> </td>
						<td> <input name='due_date' id='due_date' type='date' style='width:100%'></td>
						</tr>

						 <tr>
							<td style='width:40%' class='bg' > <b> Currency :   </b> </td>
							<td> 
							<select name='mata_uang'>
								<option value='IDR'>IDR</option>
								<option value='USD'>USD</option>
								</select>
						</td>
							</tr>

							<tr>
							<td style='width:40%' class='bg' > <b> Denom :   </b> </td>
							<td> 
							<select name='denom' onchange="calculateMaxNominal()">
								<option value='100000'>100000</option>
								<option value='50000'>50000</option>
								</select>
						</td>
							</tr>

							<tr>
						<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
						<td> <input name='lembar' type='' style='width:100%' onchange="calculateMaxNominal()"></td>
						</tr>

						<tr>
						<td style='width:40%' class='bg' > <b> Nominal:   </b> </td>
						<td> <input name='nominal' type='' style='width:100%'></td>
						</tr>

							<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='sub_corporate_name' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='wl_hari_kerja' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='wl_sabtu_minggu' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='wl_hari_libur' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='bank_nasabah' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='rekening_debit' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='pjpur' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='nama_pjpur' type='' style='width:100%'></td>
						</tr>

							<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='currency' type='' style='width:100%'></td>
						</tr>

							<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='status' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='bank_approved' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='pjpur_approved' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='user_id' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='kode_depo' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='kode_rcc' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='over_time' type='' style='width:100%'></td>
						</tr>

							<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='batas_jam_operasional' type='' style='width:100%'></td>
						</tr>

							<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='sts_over_time' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='email_pjpur_bank' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='email_pjpur_pjpur' type='' style='width:100%'></td>
						</tr>

						<tr hidden='true'>
						<td style='width:40%' class='bg' > <b>   </b> </td>
						<td> <input name='status_order' type='' style='width:100%'></td>
						</tr>


						




				
						
						<tr>
<td>
</td>
<td>
</td>
<td>
</td>
<td>
</td>
<td>
</td>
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
 <script>
        // JavaScript to set current date as the default value
        document.addEventListener('DOMContentLoaded', function() {
            const today = new Date().toISOString().split('T')[0];
            document.getElementById('tanggal').value = today;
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
        // JavaScript to set ref_order automatically
        document.addEventListener('DOMContentLoaded', function() {
            // Simulate fetching the last used number (e.g., from a database or a file)
            let lastUsedNumber = 1; // Example value, in a real scenario you would retrieve this from a database or other storage

            // Function to generate the new ref_order
            function generateRefOrder(number) {
                return `JN-OCD-01-${String(number).padStart(5, '0')}`;
            }

            // Generate the new ref_order
            let newRefOrder = generateRefOrder(lastUsedNumber);

            // Set the value to the input field
            document.getElementById('ref_order').value = newRefOrder;
        });
    </script>
		
<script type="text/javascript">
	//1	
	function calculateMaxNominal() {
		var denom = document.querySelector('select[name="denom"]').value;
		var lembar = document.querySelector('input[name="lembar"]').value;
		var nominal = denom * lembar;
		document.querySelector('input[name="nominal"]').value = nominal;
	}
</script>

<script type="text/javascript">
	function confirmApprove(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Approve This?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
	}
	function confirmCancel(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Cancel This?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
				icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
	}
</script>
<script type="text/javascript">
function confirmDelete(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Delete This?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
	}
	function confirmEdit(e, form) {
		e.preventDefault();
		Swal.fire({
			title: "Are You Sure Want to Edit This?",
			// showDenyButton: true,
			showCancelButton: true,
			confirmButtonText: "Yes",
			cancelButtonText: "No",
			icon: "question"
		}).then((result) => {
			if (result.isConfirmed) {
				form.submit();
			} else {
				return false;
			}
		});
	}
</script>


</body>
