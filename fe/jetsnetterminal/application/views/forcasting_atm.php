4<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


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

    // if ($this->session->userdata('posisi') != "PJPUR"){

    //     $table_servicer = NULL;
    //     $dt = json_decode($data_servicer);
    //     if (isset($dt->data) && $dt->data !== null){
    //         $table_servicer = $dt->data;
    //     }

    //     $table_rcc = NULL;
    //     $dt = json_decode($data_rcc);
    //     if (isset($dt->data) && $dt->data !== null){
    //         $table_rcc = $dt->data;
    //     }

    //     $table_depot = NULL;
    //     $dt = json_decode($data_depot);
    //     if (isset($dt->data) && $dt->data !== null){
    //         $table_depot = $dt->data;
    //     }
    // }
    
?>
    
    
    
<div id="layoutDrawer_content">
  
    <?= $this->session->flashdata('message');?>
  
<main>
          
<div class="container-xl p-1">
  
  <div class="card card-raised mb-5">
      <div class="card-header bg-transparent px-4">
          <div  class="d-flex justify-content-between align-items-center">
              <div class="me-4">
                  <h2 class="display-6 mb-0">Forcasting ATM</h2>
                  
              </div>
              <div class="d-flex gap-2">
              <button id="btnExport" onclick="fnExcelReport('Forcasting ATM');"> Export </button>

      
              </div>
          </div>
      </div>

<div class="card-body p-2">
    
</div>



<table id="datatablesSimple">
<!-- <table > -->
    <thead>
    <tr>
        <th>TID</th>
        <th>Lokasi</th>
        <th>PJPUR</th>
        <th>Bank</th>

        <th>H7</th>
        <th>H6</th>
        <th>H5</th>
        <th>H4</th>
        <th>H3</th>
        <th>H2</th>
        <th>H1</th>
        
        <th>Amount Last Cash In</th>
        <th>Date Last Cash In</th>
        <th>Saldo Awal Hari</th>
        
        <th>Tartun Forcast Hari Ini</th>
        <th>% Saldo Forcast</th>
        
        <th>Tartun Actual Hari Ini</th>
        <th>% Saldo Actual</th>
        <th>Info</th>
        
        <th>Saldo Awal Forcast Besok</th>
        <th>Tartun Forcast Besok</th>
        <th>% Saldo Forcast Besok</th>
        
        <th>Info</th>
        <th>Rekomendasi Pengisian</th>
        <th>Amount Pengisian</th>
    </tr>
    </thead>
    
    <tbody>
                                       
<?php 
                
    if($table_data!== null){
          foreach($table_data as $d){
        echo "<tr>       
            <td>$d->TID</td>
            <td>$d->Lokasi</td>
            <td>$d->PJPUR</td>

            <td>$d->Bank</td>
            <td>$d->H7</td>
            <td>$d->H6</td>
            <td>$d->H5</td>
            <td>$d->H4</td>
            <td>$d->H3</td>
            <td>$d->H2</td>
            <td>$d->H1</td>
            
            <td>$d->AmountLastCashIn</td>
            <td>$d->DateLastCashIn</td>

            <td>$d->SaldoAwalHari</td>
            <td>$d->TartunForcastHariIni</td>
            ";
            
        echo "<td >$d->PersenSaldoForcast %</td>";
        // if ($d->PersenSaldoForcast > 50) {
        //     echo "<td style='background-color:green' >$d->PersenSaldoForcast</td>";
        // } elseif ($d->PersenSaldoForcast < 20) {
        //     echo "<td style='background-color:yellow' >$d->PersenSaldoForcast</td>";
        // }

        echo "<td>$d->TartunActualHariIni</td>";

        
        echo "<td >$d->PersenSaldoActual %</td>";
        // if ($d->PersenSaldoActual > 50) {
        //     echo "<td style='background-color:green' >$d->PersenSaldoActual</td>";
        // } elseif ($d->PersenSaldoActual < 20) {
        //     echo "<td style='background-color:yellow' >$d->PersenSaldoActual</td>";
        // }

        echo "
            <td>$d->Info</td>
            <td>$d->SaldoAwalForcastBesok</td>
            <td>$d->TartunForcastBesok</td>
            ";
        echo "<td >$d->PersenSaldoForcastBesok %</td>";
       
        // if ($d->PersenSaldoForcastBesok > 50) {
        //     echo "<td style='background-color:green' >$d->PersenSaldoForcastBesok</td>";
        // } elseif ($d->PersenSaldoForcastBesok < 20) {
        //     echo "<td style='background-color:yellow'>$d->PersenSaldoForcastBesok</td>";
        // }
            
        echo "
            <td>$d->Keterangan</td>

            <td>$d->RekomendasiPengisian</td>
            <td>$d->AmountPengisian</td>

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

    // // Document ready function to apply conditional coloring
    // document.addEventListener('DOMContentLoaded', function() {
    //     // Get all table rows
    //     const tableRows = document.querySelectorAll('#datatablesSimple tbody tr');
        
    //     tableRows.forEach(function(row) {
    //         // Get the PersenSaldoForcast cell (15th column, index 14)
    //         const persenCell = row.cells[14]; // 0-indexed, so 15th column is index 14
            
    //         if (persenCell) {
    //             // Extract the numeric value from the cell text (remove % symbol)
    //             const cellText = persenCell.textContent.trim();
    //             const numericValue = parseFloat(cellText.replace('%', ''));
                
    //             // Apply conditional styling
    //             if (numericValue > 20) {
    //                 persenCell.style.backgroundColor = 'green';
    //                 persenCell.style.color = 'white';
    //             } else {
    //                 persenCell.style.backgroundColor = 'red';
    //                 persenCell.style.color = 'white';
    //             }
    //         }
    //     });
    // });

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