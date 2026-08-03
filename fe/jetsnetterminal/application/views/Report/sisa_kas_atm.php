<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>


<style>
table.search
{
    border-spacing: 3px;
    width: 100%;
}
table.search td.bg
{
    font-family:tahoma;
    font-size:12px;
    padding:0.3em;
    background-color:#e8ecef;
    color: #2f4052;
    border:4px solid white;
    white-space: nowrap;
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
#datatablesSimple thead th { text-align:center !important; }
#datatablesSimple tbody td { text-align:center !important; }
#datatablesSimple tbody td div{ text-align:right !important; }

.report-filter-panel {
    max-width: 560px;
    width: 100%;
    padding: 14px 16px;
    background-color: #ffffff;
    border: 1px solid #e2e6ea;
    border-radius: 6px;
}

.report-filter-grid {
    display: flex;
    flex-direction: column;
    gap: 10px;
    width: 100%;
}

.report-filter-field {
    display: grid;
    grid-template-columns: 130px 10px minmax(0, 1fr);
    align-items: center;
    column-gap: 4px;
    width: 100%;
}

.report-filter-field.report-filter-range {
    grid-template-columns: 130px 10px minmax(0, 1fr) 24px minmax(0, 1fr);
}

.report-filter-sep {
    font-family: tahoma;
    font-size: 12px;
    font-weight: bold;
    text-align: center;
}

.report-filter-field.report-filter-servicer .report-filter-control {
    max-width: 100%;
}

.report-filter-field.report-filter-action {
    display: block;
    padding-top: 4px;
}

.report-filter-label {
    font-family: tahoma;
    font-size: 12px;
    padding: 0.3em 0.5em;
    background-color: #e8ecef;
    color: #2f4052;
    border: 4px solid white;
    white-space: nowrap;
    font-weight: bold;
    margin: 0;
    text-align: left;
}

.report-filter-colon {
    font-family: tahoma;
    font-size: 12px;
    font-weight: bold;
    text-align: center;
}

.report-filter-control select,
.report-filter-control input[type="date"],
.report-filter-field .select2-container {
    font-family: tahoma;
    font-size: 12px;
    width: 100% !important;
    box-sizing: border-box;
}

.report-filter-control select,
.report-filter-control input[type="date"] {
    min-height: 30px;
}

.report-filter-field .select2-container .select2-selection--single {
    min-height: 30px;
    display: flex;
    align-items: center;
    border: 1px solid #ced4da;
    border-radius: 4px;
}

.report-filter-field .select2-container--default .select2-selection--single .select2-selection__rendered {
    line-height: 28px;
    font-size: 12px;
}

.report-filter-field .select2-container--default .select2-selection--single .select2-selection__arrow {
    height: 28px;
}

.report-filter-action input[type="submit"] {
    font-family: tahoma;
    font-size: 12px;
    min-height: 30px;
    padding: 0.35em 1.5em;
    cursor: pointer;
}

.btn-edit-status {
    font-family: tahoma;
    font-size: 11px;
    padding: 0.25em 0.6em;
    cursor: pointer;
}

.status-order-list {
    display: flex;
    flex-direction: column;
    gap: 8px;
    margin: 0;
    padding: 0;
    list-style: none;
}

.status-order-list label {
    display: flex;
    align-items: center;
    gap: 10px;
    font-family: tahoma;
    font-size: 13px;
    padding: 8px 12px;
    border: 1px solid #dee2e6;
    border-radius: 4px;
    cursor: pointer;
    margin: 0;
}

.status-order-list label:hover {
    background-color: #f8f9fa;
}

.status-order-list input[type="radio"] {
    margin: 0;
    cursor: pointer;
}

.status-order-list label.selected {
    border-color: #0d6efd;
    background-color: #e7f1ff;
}

@media (max-width: 575px) {
    .report-filter-panel {
        max-width: 100%;
        padding: 12px;
    }

    .report-filter-field {
        grid-template-columns: 120px 8px minmax(0, 1fr);
    }

    .report-filter-field.report-filter-range {
        grid-template-columns: 120px 8px minmax(0, 1fr);
    }

    .report-filter-field.report-filter-range .report-filter-sep {
        display: none;
    }

    .report-filter-field.report-filter-servicer .report-filter-control {
        max-width: 100%;
    }

    .report-filter-action input[type="submit"] {
        width: 100%;
    }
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

    $due_date_from = isset($_POST['due_date_from']) ? $_POST['due_date_from'] : '';
    $due_date_to = isset($_POST['due_date_to']) ? $_POST['due_date_to'] : '';

    $table_data = NULL;
    $dt = json_decode($list);
    if (isset($dt->data) && $dt->data !== null){
        $table_data = $dt->data;
    }

    $posisi = $this->session->userdata('posisi');
    $kd_rcc = $this->session->userdata('kd_rcc');
    $jalin_view_all_filters = ($posisi === 'JALIN');

    $cabang_pooling_selected = '';
    $filter_servicer = '';
    $filter_depot_id = '';
    $filter_servicer_options = isset($filter_servicer_options) ? $filter_servicer_options : array();
    $filter_depot_options = isset($filter_depot_options) ? $filter_depot_options : array();

    if ($posisi != "PJPUR") {
        $dtbank = json_decode($bank);
        $table_databank = (isset($dtbank->data) && $dtbank->data !== null) ? $dtbank->data : array();

        $cabang_pooling_selected = isset($_POST['cabang_pooling']) ? $_POST['cabang_pooling'] : '';
        $filter_servicer = isset($_POST['servicer']) ? $_POST['servicer'] : '';
        $filter_depot_id = isset($_POST['depot_id']) ? $_POST['depot_id'] : '';
    }

    $status_order_options = array(
        'Ordered',
        'Approved',
        'Received',
        'Confirmed',
        'Rejected',
        'Cancel',
    );

?>


<div id="layoutDrawer_content">
  
    <?= $this->session->flashdata('message');?>
  
<main>
          
<div class="container-xl p-1">
  
  <div class="card card-raised mb-5">
      <div class="card-header bg-transparent px-4">
          <div  class="d-flex justify-content-between align-items-center">
              <div class="me-4">
                  <h2 class="display-6 mb-0">Laporan Sisa Kas ATM</h2>
              </div>
              <div class="d-flex gap-2">
                <button id="btnExport" onclick="fnExcelReport('Laporan_Sisa_Kas_Atm');"> Export </button>
              </div>
          </div>
      </div>

<div class="card-body p-2">
    
    <form action="" method="POST" target="" enctype="multipart/form-data" id="reportFilterForm">
        <input name='Search' type='hidden' value='true'>
        <div class="report-filter-panel">
        <div class="report-filter-grid">
            <?php if ($posisi != "PJPUR"): ?>
            <div class="report-filter-field">
                <label class="report-filter-label" for="cabang_pooling">Cabang</label>
                <span class="report-filter-colon">:</span>
                <div class="report-filter-control">
                    <select name="cabang_pooling" id="cabang_pooling" class="report-filter-select2">
                        <option value="all" <?= ($cabang_pooling_selected === '' || $cabang_pooling_selected === 'all') ? 'selected' : ''; ?>>ALL</option>
                        <?php if (!empty($table_databank)): ?>
                            <?php foreach ($table_databank as $item): ?>
                                <?php
                                $show_cabang_pooling = $jalin_view_all_filters
                                    ? (isset($item->tipe) && strtolower($item->tipe) == 'cabang_pooling')
                                    : (isset($item->tipe) && strtolower($item->tipe) == 'cabang_pooling' && $item->kode_cabang == $kd_rcc);
                                if ($show_cabang_pooling):
                                ?>
                                    <option
                                        value="<?= htmlspecialchars($item->kode_cabang); ?>"
                                        <?= ($cabang_pooling_selected == $item->kode_cabang) ? 'selected' : ''; ?>>
                                        <?= htmlspecialchars($item->kode_cabang . ' - ' . $item->nama_cabang); ?>
                                    </option>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </select>
                </div>
            </div>
            <div class="report-filter-field report-filter-servicer">
                <label class="report-filter-label" for="servicer">Servicer</label>
                <span class="report-filter-colon">:</span>
                <div class="report-filter-control">
                    <select name="servicer" id="servicer" class="report-filter-select2">
                        <option value="all" <?= ($filter_servicer === '' || $filter_servicer === 'all') ? 'selected' : ''; ?>>ALL</option>
                        <?php foreach ($filter_servicer_options as $svc): ?>
                            <option
                                value="<?= htmlspecialchars($svc['value']); ?>"
                                <?= ($filter_servicer !== '' && $filter_servicer !== 'all' && $filter_servicer == $svc['value']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($svc['label']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <div class="report-filter-field">
                <label class="report-filter-label" for="depot_id">Depot</label>
                <span class="report-filter-colon">:</span>
                <div class="report-filter-control">
                    <select name="depot_id" id="depot_id" class="report-filter-select2">
                        <option value="all" <?= ($filter_depot_id === '' || $filter_depot_id === 'all') ? 'selected' : ''; ?>>ALL</option>
                        <?php foreach ($filter_depot_options as $depot): ?>
                            <option
                                value="<?= htmlspecialchars($depot['value']); ?>"
                                <?= ($filter_depot_id !== '' && $filter_depot_id !== 'all' && $filter_depot_id == $depot['value']) ? 'selected' : ''; ?>>
                                <?= htmlspecialchars($depot['label']); ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
            </div>
            <?php endif; ?>
            <div class="report-filter-field report-filter-range">
                <label class="report-filter-label" for="from_date">Tanggal Input</label>
                <span class="report-filter-colon">:</span>
                <div class="report-filter-control">
                    <input name="from_date" id="from_date" value="<?= htmlspecialchars($from_date); ?>" type="date">
                </div>
                <span class="report-filter-sep">-</span>
                <div class="report-filter-control">
                    <input name="to_date" id="to_date" value="<?= htmlspecialchars($to_date); ?>" type="date">
                </div>
            </div>
            <div class="report-filter-field report-filter-range">
                <label class="report-filter-label" for="due_date_from">Due Date</label>
                <span class="report-filter-colon">:</span>
                <div class="report-filter-control">
                    <input name="due_date_from" id="due_date_from" value="<?= htmlspecialchars($due_date_from); ?>" type="date">
                </div>
                <span class="report-filter-sep">-</span>
                <div class="report-filter-control">
                    <input name="due_date_to" id="due_date_to" value="<?= htmlspecialchars($due_date_to); ?>" type="date">
                </div>
            </div>
            <div class="report-filter-field report-filter-action">
                <input name="submit" type="submit" value="Search">
            </div>
        </div>
        </div>
    </form>

    <br>
</div>



<table id="datatablesSimple">
    <thead>
      <tr>
        <th>Tanggal Input</th>
        <th>Tanggal Due Date</th>
        <th>No. Ref</th>
        <th>Cashpoint ID</th>
        <th>Merk Mesin</th>
        <th>Bank</th>
        <th>PJPUR</th>
        <th>Currency</th>
        <th>Denominasi</th>
        <th>Lembar Order</th>
        <th>Nominal Order</th>
        <th>Lembar Sisa</th>
        <th>Nominal Sisa Kas</th>
        <th>Status Order</th>
        <th>Status Sisa</th>
      </tr>
    </thead>
<tbody>
                                       
                <?php 

    if($table_data!== null){
          foreach($table_data as $d){
          $lembar_order = isset($d->Lembar_order) ? $d->Lembar_order : 0;
          $nominal_order = isset($d->Nominal_order) ? $d->Nominal_order : 0;
          $lembar_sisa = isset($d->Lembar_sisa) ? $d->Lembar_sisa : 0;
          $nominal_sisa = isset($d->Nominal_sisa) ? $d->Nominal_sisa : 0;
          $bank = isset($d->Bank) ? $d->Bank : '';
          $status_order = isset($d->Status_order) ? $d->Status_order : '';
          $status_sisa = isset($d->Status_sisa) ? $d->Status_sisa : '';

          echo "<tr>       
            <td>$d->Tanggal</td>
            <td>$d->Due_date</td>
            <td>$d->Referensi</td>
            <td>$d->Cashpoint_id</td>
            <td>$d->Merk_mesin</td>
            <td>" . htmlspecialchars($bank, ENT_QUOTES, 'UTF-8') . "</td>
            <td>$d->PJPUR</td>
            <td>$d->Currency</td>
            <td><div>".number_format($d->Denominasi,0,',','.')."</div></td>
            <td><div>".number_format($lembar_order,0,',','.')."</div></td>
            <td><div>".number_format($nominal_order,0,',','.')."</div></td>
            <td><div>".number_format($lembar_sisa,0,',','.')."</div></td>
            <td><div>".number_format($nominal_sisa,0,',','.')."</div></td>
            <td>" . htmlspecialchars($status_order, ENT_QUOTES, 'UTF-8') . "</td>
            <td>" . htmlspecialchars($status_sisa, ENT_QUOTES, 'UTF-8') . "</td>
          </tr>";
          }
        }
          ?>
                                      
              </tbody>
          </table>
    </div>
</main>

<!-- SheetJS for Excel Export -->
<script src="https://cdn.jsdelivr.net/npm/xlsx@0.18.5/dist/xlsx.full.min.js"></script>

<script>

function fnExcelReport(fileName) {
    const headers = Array.from(datatablesSimple.querySelectorAll('thead th')).map(th => th.textContent);
    const allData = dataTable.data.data;
    const rows = allData.map(row => {
        let obj = {};
        row.forEach((cell, index) => {
            let cellText = '';
            if (typeof cell === 'object' && cell !== null) {
                cellText = cell.text || '';
            } else {
                cellText = String(cell);
            }
            obj[headers[index]] = cellText;
        });
        return obj;
    });
    
    const worksheet = XLSX.utils.json_to_sheet(rows);
    const colWidths = Object.keys(rows[0]).map((key) => {
        let maxLength = key.length;
        rows.forEach(row => {
            const cellValue = row[key];
            if (cellValue) {
                const cellLength = String(cellValue).length;
                if (cellLength > maxLength) {
                    maxLength = cellLength;
                }
            }
        });
        return { wch: maxLength + 2 };
    });
    worksheet['!cols'] = colWidths;
    
    const workbook = XLSX.utils.book_new();
    XLSX.utils.book_append_sheet(workbook, worksheet, 'Sheet1');
    XLSX.writeFile(workbook, fileName+'.xlsx');
}

</script>
