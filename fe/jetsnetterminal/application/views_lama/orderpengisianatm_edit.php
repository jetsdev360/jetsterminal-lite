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

    $dt2 = json_decode($mesin);
    $data_mesin = $dt2->data;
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
    <form action='' method='post' id='submitForm'>                   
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
    <td><input name='due_date' id='due_date' type='date' value='<?php echo $table_data[0]->due_date ?>' style='width:100%' readonly> </td>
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
            <td><input name='lembar' id='lembar' type='text' value='<?php echo $table_data[0]->lembar ?>' onkeypress="return /[0-9]/.test(event.key)" oninput="calculateMaxNominal();this.value = formatNumberLembar(this.value);" style='width:100%'  required> </td>
        </tr>
        <tr>
            <td style='width:40%' class='bg' > <b> Nominal Order:   </b> </td>
            <td><input name='nominal_order' name='nominal_order' type='text' value='<?php echo $table_data[0]->nominal_order ?>' style='width:100%' readonly > </td>
        </tr>
        <tr>
            <td style='width:40%' class='bg' > <b> Lembar Setuju:   </b> </td>
            <td><input name='lembar_setuju' type='text' value='<?php echo $table_data[0]->lembar_setuju ?>' onkeypress="return /[0-9]/.test(event.key)" style='width:100%'  oninput='calculateMaxNominalSetuju();this.value = formatNumberLembar(this.value);' required> </td>
        </tr>
        <tr>
            <td style='width:40%' class='bg' > <b> Nominal Setuju:   </b> </td>
            <td><input name='nominal_setuju' type='text' value='<?php echo $table_data[0]->nominal_setuju ?>' style='width:100%' readonly> </td>
        </tr>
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
            <td style='width:40%' class='bg' > <b> Keterangan:   </b> </td>
            <td><input name='keterangan' type='text' value='<?php echo $table_data[0]->keterangan ?>' style='width:100%' > </td>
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
        // adding format number
		document.querySelector('input[name="denom"]').value = formatNumber(document.querySelector('input[name="denom"]').value);
		document.querySelector('input[name="lembar"]').value = formatNumber(document.querySelector('input[name="lembar"]').value);
		document.querySelector('input[name="nominal_order"]').value = formatNumber(document.querySelector('input[name="nominal_order"]').value);
		document.querySelector('input[name="lembar_setuju"]').value = formatNumber(document.querySelector('input[name="lembar_setuju"]').value);
		document.querySelector('input[name="nominal_setuju"]').value = formatNumber(document.querySelector('input[name="nominal_setuju"]').value);

		var maxnom = document.querySelector('input[name="maxnom"]').value;


    });
</script>

<script type="text/javascript">

    function calculateMaxNominal() {
		var denom = unformatNumber(document.querySelector('input[name="denom"]').value);
		var lembar = unformatNumber(document.querySelector('input[name="lembar"]').value);
		var nominal_order = BigInt(denom * lembar);
		document.querySelector('input[name="nominal_order"]').value = formatNumber(nominal_order);

        // console.log("nominal_order:",nominal_order);
        // console.log("maxnom:",maxnom.value);

        if (nominal_order > maxnom.value) {
			Swal.fire({
			title: "Validasi gagal",
			text: "Jumlah lembar melebihi batas Maksimum Nominal!",
			showCancelButton: false,
			confirmButtonText: "Close",
			icon: "warning",
		}).then((result) => {
		if (result.isConfirmed) {
			document.querySelector('input[name="lembar"]').value="0";
			document.querySelector('input[name="nominal_order"]').value="0";
		} else {
			
			document.querySelector('input[name="lembar"]').value="0";
			document.querySelector('input[name="nominal_order"]').value="0";
			return false;
		}
		});
		}


	}

	function calculateMaxNominalSetuju() {
		var denoms = unformatNumber(document.querySelector('input[name="denom"]').value);
		var lembarsetuju = unformatNumber(document.querySelector('input[name="lembar_setuju"]').value);
		var nominal_setuju = BigInt(denoms * lembarsetuju);
		document.querySelector('input[name="nominal_setuju"]').value = formatNumber(nominal_setuju);


        if (nominal_setuju > maxnom.value) {
			Swal.fire({
			title: "Validasi gagal",
			text: "Jumlah lembar melebihi batas Maksimum Nominal setuju!",
			showCancelButton: false,
			confirmButtonText: "Close",
			icon: "warning",
		}).then((result) => {
            if (result.isConfirmed) {
                document.querySelector('input[name="lembar_setuju"]').value="0";
                document.querySelector('input[name="nominal_setuju"]').value="0";
            } else {
                
                document.querySelector('input[name="lembar_setuju"]').value="0";
                document.querySelector('input[name="nominal_setuju"]').value="0";
                return false;
            }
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
			return ""; // Handle cases where data-denom might be empty or missing.
		}

		num = num.toString().replace(/\./g, ''); // Remove existing periods
		return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
	}

	function formatNumberLembar(num) {
		if (num === null || num === undefined || num === "") {
			return ""; // Handle cases where data-denom might be empty or missing.
		}
		num = Number(num)
		num = num.toString().replace(/\./g, ''); // Remove existing periods
		
		return num.replace(/(\d)(?=(\d{3})+(?!\d))/g, "$1.");
		
	}
    
  // Function to unformat the number (remove commas) if needed for later processing
  function unformatNumber(numberString) {

	numberString = Number( numberString.replace(/\D/g, ''))

	 return  numberString;
  }

  // Format the initial value on load
  denom.value = formatNumber(initialValueDenom);
  lembar.value = formatNumber(initialValueLembar);
  nominal_order.value = formatNumber(initialValueNominal);
  lembar_setuju.value = formatNumber(initialValueLembarSetuju);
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


  // If you need to get the numeric value without commas later in your Javascript, use:
  const numericValueDenom = parseFloat(unformatNumber(denomInput.value));
  const numericValueLembar = parseFloat(unformatNumber(lembarInput.value));
  console.log("Numeric Value:", numericValueDenom); // Output: Numeric Value: 1234567 (without commas)
  console.log("Numeric Value:", numericValueLembar); // Output: Numeric Value: 1234567 (without commas)

</script>



 </body>
