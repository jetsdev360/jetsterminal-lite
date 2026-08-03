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
<h2 class="display-6 mb-0"> Terima Order Alokasi Uang Tunai</h2>
</div>
<div class="d-flex gap-2">
<form action='' method='post'>           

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
    <td style='width:40%' class='bg' > <b> Ref Order:   </b> </td>
    <td><input name='ref_atm' type='text' value='<?php echo $table_data[0]->ref_atm ?>' style='width:100%' disabled> </td>
    </tr>
    <tr>
    <td style='width:40%' class='bg' > <b> Depot ID:   </b> </td>
    <td><input name='fs_depot_id' type='text' value='<?php echo $table_data[0]->fs_depot_id ?>' style='width:100%' disabled> </td>
    </tr>
    <tr>
    <td style='width:40%' class='bg' > <b> Order Date:   </b> </td>
    <td><input name='tanggal' type='date' value='<?php echo $table_data[0]->tanggal ?>' style='width:100%' disabled> </td>
    </tr>
    <tr>
    <td style='width:40%' class='bg' > <b> Due Date:   </b> </td>
    <td><input name='due_date' type='date' value='<?php echo $table_data[0]->due_date ?>' style='width:100%' disabled> </td>
    </tr>
    <tr>
    <td style='width:40%' class='bg' > <b> Mata Uang:   </b> </td>
    <td><input name='crncy_id' type='text' value='<?php echo $table_data[0]->crncy_id ?>' style='width:100%' disabled> </td>
    </tr>
    <tr>
    <td style='width:40%' class='bg' > <b> Denom:   </b> </td>
    <td><input name='denom_id' id='denom' type='text' value='<?php echo $table_data[0]->denom_id ?>' style='width:100%' disabled> </td>
    </tr>
    <tr>
    <td style='width:40%' class='bg' > <b> Alokasi:   </b> </td>
    <td><input name='alokasi' id='alokasi' type='text' value='<?php echo $table_data[0]->alokasi ?>' style='width:100%' disabled> </td>
    </tr>
    </table>          
    </td>
    </tr>
    </table>                 
    </form>
    </div>
</main>   
 </body>

<script>
     
    const denom = document.getElementById('denom');
    const initialValueDenom = denom.value; // Store the initial value

    const alokasi = document.getElementById('alokasi');
    const initialValuealokasi = alokasi.value; // Store the initial value


  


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
  


    // Format the initial value on load
    denom.value = formatNumber(initialValueDenom);
    alokasi.value = formatNumber(initialValuealokasi);

</script>
