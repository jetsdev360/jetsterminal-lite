<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<meta http-equiv="refresh" content="<?= config_item('sess_expiration') ?>">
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

$dtdepot = json_decode($depot);
$table_datadepot = $dtdepot->data;

$dtservicer = json_decode($servicer);
$table_dataservicer = $dtservicer->data;

$dtsentrakas = json_decode($sentrakas);
$table_datasentrakas = $dtsentrakas->data;

$dttipemerk = json_decode($tipemerk);
$table_datatipemerk = $dttipemerk->data;
?>

<div id="layoutDrawer_content">
<?= $this->session->flashdata('message');?>
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">Master CRM Edit</h2>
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
<td style='width:40%' class='bg' > <b> Cashpoint ID:   </b> </td>
<td><input name='cashpoint_id' type='text' value='<?php echo $table_data[0]->cashpoint_id ?>' style='width:100%' readonly> </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Cashpoint Name:   </b> </td>
<td><input name='cashpoint_name' type='text' value='<?php echo $table_data[0]->cashpoint_name ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Servicer:   </b> </td>
<td><input name='servicer' type='text' value='<?php echo $table_data[0]->servicer ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg'><b>Depot :</b></td>
<td>
<select  name='depot' id='depot' onchange="generateID();" style='width:100%'>
<option value="Pilih Depot">Pilih Depot</option>
	<?php if (!empty($table_datadepot)): ?>
		<?php foreach ($table_datadepot as $item): 
			// Periksa apakah cabang sedang dipilih (untuk keperluan edit)
		$selected = ($item->depot == $table_data[0]->depot) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit
		?>
			<option value="<?php echo $item->depot; ?>"  <?php echo $selected; ?> data-depot_name="<?php echo $item->depot_name; ?>" data-servicer="<?php echo $item->servicer; ?>" data-depot="<?php echo $item->depot; ?>">
			<?php echo $item->depot; ?> - <?php echo $item->depot_name; ?>
			</option>
		<?php endforeach; ?>
	<?php else: ?>
		<option value="">No pickups available</option>
	<?php endif; ?>
</select>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Bank:   </b> </td>
<td><input name='bank' type='text' value='<?php echo $table_data[0]->bank ?>' style='width:100%' > </td>
</tr>

<tr>
	<td style='width:40%' class='bg'><b>Sentra Kas:</b></td>
	<td>
		<select  name='sentra_kas' id='sentra_kas' onchange="generateID();" style='width:100%'>
		<option value="Pilih Sentra Kas">Pilih Sentra Kas</option>
			<?php if (!empty($table_datasentrakas)): ?>
				<?php foreach ($table_datasentrakas as $item): 
				   $selected = ($item->kode_cabang == $table_data[0]->sentra_kas) ? 'selected' : ''; // $selected_kode_cabang adalah kode yang dipilih saat edit
				?>
					<option value="<?php echo $item->kode_cabang; ?>" <?php echo $selected; ?> data-bank_name="<?php echo $item->nama_bank; ?>" data-singkatan="<?php echo $item->singkatan; ?>" >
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
<td style='width:40%' class='bg' > <b> Depot ID:   </b> </td>
<td><input name='depot_id' id='depot_id' type='text' value='<?php echo $table_data[0]->depot_id ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Merk:   </b> </td>
<td><input name='merk' type='text' value='<?php echo $table_data[0]->merk ?>' style='width:100%' > </td>
</tr>

<tr>
	<td style='width:40%' class='bg'><b>Tipe Merk :</b></td>
	<td>
		<select  name='tipe_merk' id='tipe_merk' onchange="" style='width:100%'>
		<option value="Pilih Tipe Merk">Pilih Tipe Merk</option>
			<?php if (!empty($table_datatipemerk)): ?>
				<?php foreach ($table_datatipemerk as $item): 
				 $selected = ($item->tipe_merk == $table_data[0]->tipe_merk) ? 'selected' : '';
				?>
					<option value="<?php echo $item->tipe_merk; ?>" <?php echo $selected; ?>>
						<?php echo $item->tipe_merk; ?>
					</option>
				<?php endforeach; ?>
			<?php else: ?>
				<option value="">No pickups available</option>
			<?php endif; ?>
		</select>
		
	</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Jenis:   </b> </td>
<td><input name='jenis' type='text' value='<?php echo $table_data[0]->jenis ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Denom:   </b> </td>
<td> 
	<table style='width:100%'>
		<tr>
		<td >
			<select name='denom1' onchange="calculateMaxNominal1()" style='width:100%'>
			<option value='<?php echo $table_data[0]->denom1 ?>'><?php echo $table_data[0]->denom1 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		<td >
			<select name='denom2' onchange="calculateMaxNominal2()" style='width:100%'>
			<option value='<?php echo $table_data[0]->denom2 ?>'><?php echo $table_data[0]->denom2 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		<td >
			<select name='denom3' onchange="calculateMaxNominal3()" style='width:100%' >
			<option value='<?php echo $table_data[0]->denom3 ?>'><?php echo $table_data[0]->denom3 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		<td >
			<select name='denom4' onchange="calculateMaxNominal4()" style='width:100%'>
			<option value='<?php echo $table_data[0]->denom4 ?>'><?php echo $table_data[0]->denom4 ?></option>
			<option value='100000'>100000</option>
			<option value='50000'>50000</option>
			</select>
		</td>
		</tr>
	</table>
	 
</td>
</tr>
<tr>
<td style='width:40%' class='bg' > <b> Lembar:   </b> </td>
<td>
	<table>
		<tr>
			<td><input name='lembar1' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar1 ?>'  oninput="calculateMaxNominal1()"></td>
			<td><input name='lembar2' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar2 ?>'  oninput="calculateMaxNominal2()"></td>
			<td><input name='lembar3' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar3 ?>'  oninput="calculateMaxNominal3()"></td>
			<td><input name='lembar4' type='number' style='width:100%' value='<?php echo $table_data[0]->lembar4 ?>'  oninput="calculateMaxNominal4()"></td>
		</tr>
    </table>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Nominal:   </b> </td>
<td>
	<table>
		<tr>
			<td><input name='max_nominal1' type='' style='width:100%' value='<?php echo $table_data[0]->max_nominal1 ?>'></td>
			<td><input name='max_nominal2' type='' style='width:100%' value='<?php echo $table_data[0]->max_nominal2 ?>'></td>
			<td><input name='max_nominal3' type='' style='width:100%' value='<?php echo $table_data[0]->max_nominal3 ?>'></td>
			<td><input name='max_nominal4' type='' style='width:100%' value='<?php echo $table_data[0]->max_nominal4 ?>'></td>
		</tr>
    </table>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Alamat1:   </b> </td>
<td>
	<textarea name='alamat1' type='text' value='<?php echo $table_data[0]->alamat1 ?>' style='width:100%'><?php echo $table_data[0]->alamat1 ?></textarea>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Alamat2:   </b> </td>
<td>
	<textarea name='alamat2' type='text' value='<?php echo $table_data[0]->alamat2 ?>' style='width:100%'><?php echo $table_data[0]->alamat2 ?></textarea>
 </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Alamat3:   </b> </td>
<td>
	<textarea name='alamat3' type='text' value='<?php echo $table_data[0]->alamat3 ?>' style='width:100%'><?php echo $table_data[0]->alamat3 ?></textarea>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Kode Pos:   </b> </td>
<td><input name='kode_pos' type='text' value='<?php echo $table_data[0]->kode_pos ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Date Status:   </b> </td>
<td><input name='date_status' id='date_status' type='date' value='<?php echo $table_data[0]->date_status ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Status :   </b> </td>
<td>
<select name='status' style='width:100%' >
<option value='<?php echo $table_data[0]->status ?>'><?php echo $table_data[0]->status ?></option>
<option value='AKTIF'>AKTIF</option>
<option value='TIDAK AKTIF'>TIDAK AKTIF</option>
</select>
</td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> ID ATM Lama:   </b> </td>
<td><input name='id_atm_lama' type='text' value='<?php echo $table_data[0]->id_atm_lama ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 1:   </b> </td>
<td><input name='info1' type='text' value='<?php echo $table_data[0]->info1 ?>' style='width:100%'  > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 2:   </b> </td>
<td><input name='info2' type='text' value='<?php echo $table_data[0]->info2 ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 3:   </b> </td>
<td><input name='info3' type='text' value='<?php echo $table_data[0]->info3 ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 4:   </b> </td>
<td><input name='info4' type='text' value='<?php echo $table_data[0]->info4 ?>' style='width:100%' > </td>
</tr>

<tr>
<td style='width:40%' class='bg' > <b> Info 5:   </b> </td>
<td><input name='info5' type='text' value='<?php echo $table_data[0]->info5 ?>' style='width:100%' > </td>
</tr>

</table>          
</td>
</tr>
</table>                 
</form>
</div>
</main>   
<script src="<?=base_url('assets/');?>js/select2.js"></script>
<script type="text/javascript">

	function calculateMaxNominal() {
		// Get the value of denom
		var denom = document.querySelector('select[name="denom"]').value;
		// Get the value of lembar
		var lembar = unformatNumber(document.querySelector('input[name="lembar"]').value);
		// Calculate max_nominal
		var max_nominal = denom * lembar;
		// Set the value of max_nominal input field
		document.querySelector('input[name="max_nominal"]').value = formatNumber(max_nominal);
	}


    // Function to format the number with thousands separators
    function formatNumber(number) {
        return number.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ".");
    }

    // Function to unformat the number (remove commas) if needed for later processing
    function unformatNumber(numberString) {
        return numberString.replace(/[.,]/g, '');
    }

    function formatNumberLembar(num) {
    if (num === null || num === undefined || num === "") {
           return ""; // Handle cases where data-denom might be empty or missing.
        }

        num = num.toString().replace(/\./g, ''); // Remove existing periods
        return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
    }
  

    const lembar = document.getElementById('lembar');
    const initialValueLembar = lembar.value; // Store the initial value

	const maxNominal = document.getElementById('max_nominal');
    const initialValuemaxNominal = maxNominal.value; // Store the initial value

    // Format the initial value on load
    lembar.value = formatNumber(initialValueLembar);
    maxNominal.value = formatNumber(initialValuemaxNominal);




$("#depot").select2();
$("#sentra_kas").select2();
$("#tipe_merk").select2();

function generateID() {
    var select = document.getElementById('sentra_kas');
	var select2 = document.getElementById('depot');
    var depotInput = document.getElementById('depot_id');
	var selectedOption = select.options[select.selectedIndex];
    var selectedOption2 = select2.options[select2.selectedIndex];
	depotInput.value = (selectedOption2.getAttribute('data-depot')+"_"+selectedOption.getAttribute('data-singkatan'));
	
}
</script>
 </body>
