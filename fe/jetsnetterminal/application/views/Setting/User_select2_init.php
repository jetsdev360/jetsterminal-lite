<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script src="<?= base_url('assets/'); ?>js/select2.js"></script>
<script>
// Same pattern as masterpjpurcabang.php: init Select2 after jQuery with dropdownParent only
$(function() {
	if (typeof initUserSelect2 !== 'function') {
		// #region agent log
		fetch('http://localhost:7696/ingest/070fa6db-52c3-4519-bbe9-feba394c109e',{method:'POST',headers:{'Content-Type':'application/json','X-Debug-Session-Id':'549cc7'},body:JSON.stringify({sessionId:'549cc7',runId:'user-select2-init',hypothesisId:'C',location:'Setting/User_select2_init.php',message:'initUserSelect2_missing',data:{hasJQuery:typeof $ !== 'undefined',hasSelect2:typeof $ !== 'undefined' && !!$.fn.select2},timestamp:Date.now()})}).catch(()=>{});
		// #endregion
		return;
	}

	initUserSelect2();

	$('#modal_modem').off('shown.bs.modal.userSelect2').on('shown.bs.modal.userSelect2', function() {
		initUserSelect2();
	});
});
</script>
