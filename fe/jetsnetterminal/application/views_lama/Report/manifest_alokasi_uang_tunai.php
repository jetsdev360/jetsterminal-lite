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

    if(isset($_POST['from_date']))
    {
        $from_date = $_POST['from_date'];
    }else{
        $from_date = date('Y-m-d');
    }


    if(isset($_POST['to_date']))
    {
        $to_date = $_POST['to_date'];
    }else{
        $to_date = date('Y-m-d');
    }

    $table_data = NULL;
    $dt = json_decode($list);
    if (isset($dt->data) && $dt->data !== null){
        $table_data = $dt->data;
    }

    if ($this->session->userdata('posisi') != "PJPUR"){

        $table_servicer = NULL;
        $dt = json_decode($data_servicer);
        if (isset($dt->data) && $dt->data !== null){
            $table_servicer = $dt->data;
        }

        $table_rcc = NULL;
        $dt = json_decode($data_rcc);
        if (isset($dt->data) && $dt->data !== null){
            $table_rcc = $dt->data;
        }

        $table_depot = NULL;
        $dt = json_decode($data_depot);
        if (isset($dt->data) && $dt->data !== null){
            $table_depot = $dt->data;
        }
    }
    
?>
    
<div id="layoutDrawer_content">
  
    <?= $this->session->flashdata('message');?>
  
<main>
          
<div class="container-xl p-1">
  
  <div class="card card-raised mb-5">
      <div class="card-header bg-transparent px-4">
          <div  class="d-flex justify-content-between align-items-center">
              <div class="me-4">
                  <h2 class="display-6 mb-0">Laporan Manifest Alokasi Uang Tunai</h2>
                  
              </div>
              <div class="d-flex gap-2">
              <button id="btnExport" onclick="fnExcelReport('Laporan_Manifest_Alokasi_Uang_tunai');"> Export </button>

      
              </div>
          </div>
      </div>

<div class="card-body p-2">
  
    <form action="" method="POST" target="" enctype="multipart/form-data">
        <input name='Search'  type='hidden' value='true'></input>
        <?php
            if ($this->session->userdata('posisi') != "PJPUR"){
        ?>
		<table>
		 <tr>
            <td style='width:80px' class='bg'> <b>Sentra Kas </b> </td>
            <td style='width:10px' > <b> :  </b> </td>
            <td> 
            <select name='s_kd_rcc'  style='width:75%'>
                <option value='all' class='text-box'>ALL</option>									  
                <?php 
                    if($table_rcc!== null){
                        foreach($table_rcc as $d){
                        echo "<option value='$d->id'>$d->val</option>";
                        }
                    }
                ?>
            </select>
		    </td>
            <td style='width:80px' class='bg'> <b>Servicer </b> </td>
            <td style='width:10px' > <b> :  </b> </td>
            <td>
                <select name='s_servicer'  >
                    <option value='all'>ALL</option>
                <?php 
                    if($table_servicer!== null){
                        foreach($table_servicer as $d){
                            echo "<option value='$d->id'>$d->val</option>";
                        }
                     }
                ?>
                </select>
            </td>

            <td style='width:10px' ></td>
            <td style='width:100px' class='bg' > <b>Cabang PJPUR </b> </td>
            <td style='width:10px' > <b> :   </b> </td>
            <td> 
                <select name='s_depot'>
                    <option value='all'>ALL</option>
                    <?php 
                        if($table_depot!== null){
                            foreach($table_depot as $d){
                                echo "<option value='$d->id'>$d->val</option>";
                            }
                        }
                    ?>
                </select>
            </td>
            <br>
            <td style='width: 20px' class='bg'> </td>
            </tr>
        <table>
		<hr>
		
		<?php
            }
        ?>
        <table>
            <tr>
                <td style='width:80px' class='bg'> <b>From Date </b> </td>
                <td style='width:10px' > <b> :  </b> </td>
                <td> <input name='from_date' id='from_date' value='<?php echo $from_date; ?>' type='date' style='width:100%' ></td>

                <td style='width:10px' ></td>
                <td style='width:60px' class='bg' > <b>To Date </b> </td>
                <td style='width:10px' > <b> :   </b> </td>
                <td> <input name='to_date' id='to_date' value='<?php echo $to_date; ?>' type='date' style='width:100%'></td>
            
                <br>
                <td style='width: 20px' class='bg'> </td>
                <td><input name='submit' type='submit' style='width: 110%' value="Search"></input></td>
            </tr>
        <table>
    </form>

    <br>
</div>


<table id="datatablesSimple">
    <thead>
      <tr>
        <th><div style='text-align: center;'>Tanggal</th>
        <th><div style='text-align: center;'>Referensi</th>

        <th><div style='text-align: center;'>Kode Cabang</th> 
        <th><div style='text-align: center;'>Nama Cabang</th>
        <th><div style='text-align: center;'>PJPUR</th> 
        
        <th><div style='text-align: center;'>Currency</th> 
        <th><div style='text-align: center;'>Denominasi</th>
        <th><div style='text-align: center;'>Nominal Angkut</th>

        <th><div style='text-align: center;'>Custodian</th>
        <th><div style='text-align: center;'>NIP</th> 
        <th><div style='text-align: center;'>Driver</th> 
        
        <th><div style='text-align: center;'>NIP</th> 
        <th><div style='text-align: center;'>Petugas Keamanan</th> 
        <th><div style='text-align: center;'>Kartu Tanda Anggota</th> 
        
        <th><div style='text-align: center;'>Kendaraan</th> 
        <th><div style='text-align: center;'>No kendaraan</th> 
      </tr>
    </thead>
<tbody>
                                       
                <?php 
                

    if($table_data!== null){
          foreach($table_data as $d){

          echo "<tr>       
            <td>$d->Tanggal</td>
            <td>$d->Referensi</td>

            <td>$d->Kode_cabang</td>
            <td>$d->Nama_cabang</td>
            <td>$d->PJPUR</td>

            <td>$d->Currency</td>
            <td>".number_format($d->Denominasi,0,',','.')."</td>
            <td>".number_format($d->Nominal_angkut,0,',','.')."</td>

            <td>$d->Custodian</td>
            <td>$d->Nip_custodian</td>
            <td>$d->Driver</td>
            
            <td>$d->Nip_driver</td>
            <td>$d->Petugas_keamanan</td>
            <td>$d->Kartu_tanda_anggota</td>
            
            <td>$d->Kendaraan</td>
            <td>$d->No_kendaraan</td>
            
          </tr>";
          }
        }
          ?>
                                      
              </tbody>
          </table>
    </div>
</main>

</body>

  <!-- SheetJS for Excel Export -->
  <script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>

function fnExcelReport(fileName) {
    // Step 1: Get headers
    const headers = Array.from(datatablesSimple.querySelectorAll('thead th')).map(th => th.textContent);

    // Step 2: Get all data rows (including hidden by paging)
    const allData = dataTable.data.data;
    // Step 3: Convert data into an array of objects
    const rows = allData.map(row => {
        let obj = {};
        row.forEach((cell, index) => {
            let cellText = '';

            if (typeof cell === 'object' && cell !== null) {
                // Simple-Datatables keeps {text: ..., data: ...} format
                cellText = cell.text || '';
            } else {
                // If not an object, just convert to string
                cellText = String(cell);
            }

            obj[headers[index]] = cellText;
            });
        return obj;
    });
    
    // Step 4: Generate Excel file using SheetJS
    const worksheet = XLSX.utils.json_to_sheet(rows);
    
    // Auto-size columns
    const colWidths = Object.keys(rows[0]).map((key, colIndex) => {
        let maxLength = key.length; // Start with header length

        rows.forEach(row => {
            const cellValue = row[key];
            if (cellValue) {
                const cellLength = String(cellValue).length;
                if (cellLength > maxLength) {
                    maxLength = cellLength;
                }
            }
        });

        return { wch: maxLength + 2 }; // +2 for padding
    });
    worksheet['!cols'] = colWidths;
    
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');

    XLSX.writeFile(workbook, fileName+'.xlsx');
}

</script>