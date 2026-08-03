<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$dt = json_decode($history);
$rows = ($dt && isset($dt->data)) ? $dt->data : [];
$cashpoint_id = $this->input->get('cashpoint_id');
?>

<div id="layoutDrawer_content">
<main>
<div class="container-xl p-1">
<div class="card card-raised mb-5">
<div class="card-header bg-transparent px-4">
<div class="d-flex justify-content-between align-items-center">
<div class="me-4">
<h2 class="display-6 mb-0">History Master ATM - <?= htmlspecialchars($cashpoint_id) ?></h2>
</div>
<div class="d-flex gap-2">
<button class="btn btn-block btn-secondary btn-sm" type="button" onclick="history.back()">
    <i class="fa fa-arrow-left"></i> Back
</button>
</div>
</div>
</div>
<div class="card-body p-3">
<div class="table-responsive">
<table class="table table-bordered table-striped">
<thead>
<tr>
<th>Cashpoint ID</th>
<th>Merk</th>
<th>Denom</th>
<th>Status</th>
<th>Expired</th>
<th>ID ATM Lama</th>
</tr>
</thead>
<tbody>
<?php if (!empty($rows)): ?>
<?php foreach ($rows as $row): ?>
<tr>
<td><?= htmlspecialchars($row->cashpoint_id ?? '') ?></td>
<td><?= htmlspecialchars($row->merk ?? '') ?></td>
<td><?= number_format((float)($row->denom ?? 0), 0, ',', '.') ?></td>
<td><?= htmlspecialchars($row->status ?? '') ?></td>
<td><?= !empty($row->expired) ? htmlspecialchars($row->expired) : '-' ?></td>
<td><?= htmlspecialchars($row->id_atm_lama ?? '') ?></td>
</tr>
<?php endforeach; ?>
<?php else: ?>
<tr><td colspan="6" class="text-center">Belum ada history.</td></tr>
<?php endif; ?>
</tbody>
</table>
</div>
</div>
</div>
</div>
</main>
</div>
