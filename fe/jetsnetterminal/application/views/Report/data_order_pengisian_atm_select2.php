<?php
    $updateStatusUrl = json_encode(base_url('Report/data_order_pengisian_atm/update_status_order'));
    $debugLogUrl = json_encode(base_url('Report/data_order_pengisian_atm/debug_client_log'));
?>
<script src="<?= base_url('assets/'); ?>js/select2.js"></script>
<script>
(function ($) {
    var filterAjaxUrl = <?= json_encode(base_url('Report/data_order_pengisian_atm/filter_options')); ?>;
    var updateStatusUrl = <?= $updateStatusUrl ?>;
    var debugLogUrl = <?= $debugLogUrl ?>;
    var select2Opts = {
        width: '100%',
        minimumResultsForSearch: 0
    };

    function debugClientLog(hypothesisId, message, data) {
        // #region agent log
        fetch(debugLogUrl, {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest'
            },
            body: JSON.stringify({
                hypothesisId: hypothesisId,
                message: message,
                data: data || {},
                runId: 'edit-modal-post-fix'
            })
        }).catch(function () {});
        // #endregion
    }

    function updateSelectOptions($el, options, selectedValue) {
        if (!$el || !$el.length) return;
        var keepValue = selectedValue || 'all';
        $el.empty();
        $el.append(new Option('ALL', 'all', false, keepValue === 'all'));
        (options || []).forEach(function (opt) {
            $el.append(new Option(opt.label, opt.value, false, String(opt.value) === String(keepValue)));
        });
        if (!$el.find('option[value="' + keepValue + '"]').length) {
            $el.val('all');
        } else {
            $el.val(keepValue);
        }
        $el.trigger('change.select2');
    }

    function refreshCascadeFilters(opts) {
        opts = opts || {};
        var $cabang = $('#cabang_pooling');
        var $servicer = $('#servicer');
        var $depot = $('#depot_id');
        if (!$cabang.length || !$servicer.length || !$depot.length) return;

        var cabangPooling = $cabang.val() || 'all';
        var servicer = opts.resetServicer ? 'all' : ($servicer.val() || 'all');
        var depot = opts.resetDepot ? 'all' : ($depot.val() || 'all');

        if (opts.resetServicer) {
            $servicer.val('all').trigger('change.select2');
        }
        if (opts.resetDepot) {
            $depot.val('all').trigger('change.select2');
        }

        var params = new URLSearchParams({
            cabang_pooling: cabangPooling,
            servicer: servicer
        });

        fetch(filterAjaxUrl + '?' + params.toString(), {
            method: 'GET',
            headers: { 'X-Requested-With': 'XMLHttpRequest' }
        })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (!data || data.status !== 'success') return;
                updateSelectOptions($servicer, data.servicers || [], servicer);
                updateSelectOptions($depot, data.depots || [], depot);
            })
            .catch(function () {});
    }

    var modalEl = document.getElementById('editStatusModal');
    var modalInstance = null;
    var initError = null;
    var refInput = document.getElementById('modal_ref_order');
    var statusList = document.getElementById('modal_status_order_list');
    var messageEl = document.getElementById('editStatusMessage');
    var saveBtn = document.getElementById('btnSaveStatusOrder');
    var currentRefOrder = '';

    function getModalInstance() {
        if (!modalEl) return null;
        if (modalInstance) return modalInstance;
        try {
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                modalInstance = new bootstrap.Modal(modalEl);
            } else if (typeof jQuery !== 'undefined' && jQuery.fn && jQuery.fn.modal) {
                modalInstance = {
                    show: function () { jQuery(modalEl).modal('show'); },
                    hide: function () { jQuery(modalEl).modal('hide'); }
                };
            }
        } catch (err) {
            initError = err && err.message ? err.message : String(err);
            modalInstance = null;
        }
        return modalInstance;
    }

    function showMessage(text, type) {
        if (!messageEl) return;
        messageEl.textContent = text;
        messageEl.className = 'alert alert-' + (type || 'info');
        messageEl.style.display = 'block';
    }

    function hideMessage() {
        if (!messageEl) return;
        messageEl.style.display = 'none';
        messageEl.textContent = '';
    }

    function getSelectedStatus() {
        if (!statusList) return '';
        var checked = statusList.querySelector('input[name="status_order"]:checked');
        return checked ? checked.value : '';
    }

    function setStatusValue(value) {
        if (!statusList) return;
        var radios = statusList.querySelectorAll('input[name="status_order"]');
        var labels = statusList.querySelectorAll('label');
        labels.forEach(function (label) {
            label.classList.remove('selected');
        });
        radios.forEach(function (radio) {
            radio.checked = (radio.value === value);
            if (radio.checked) {
                radio.closest('label').classList.add('selected');
            }
        });
    }

    if (statusList) {
        statusList.addEventListener('change', function (e) {
            if (e.target && e.target.name === 'status_order') {
                var labels = statusList.querySelectorAll('label');
                labels.forEach(function (label) {
                    label.classList.remove('selected');
                });
                if (e.target.checked) {
                    e.target.closest('label').classList.add('selected');
                }
            }
        });
    }

    document.addEventListener('click', function (e) {
        var btn = e.target.closest('.btn-edit-status');
        if (!btn) return;

        var modal = getModalInstance();
        debugClientLog('H3', 'edit_button_clicked', {
            refOrder: btn.getAttribute('data-ref-order') || '',
            statusOrder: btn.getAttribute('data-status-order') || '',
            modalReady: !!modal,
            initError: initError,
            bootstrapDefined: typeof bootstrap !== 'undefined'
        });

        if (!modal) return;

        currentRefOrder = btn.getAttribute('data-ref-order') || '';
        var currentStatus = btn.getAttribute('data-status-order') || '';

        if (refInput) refInput.value = currentRefOrder;
        setStatusValue(currentStatus);
        hideMessage();

        try {
            modal.show();
            debugClientLog('H4', 'modal_show_called', { refOrder: currentRefOrder });
        } catch (showErr) {
            debugClientLog('H4', 'modal_show_error', {
                error: showErr && showErr.message ? showErr.message : String(showErr)
            });
        }
    });

    if (saveBtn) {
        saveBtn.addEventListener('click', function () {
            var statusOrder = getSelectedStatus();
            if (!currentRefOrder) {
                showMessage('Ref Order tidak ditemukan', 'warning');
                return;
            }
            if (!statusOrder) {
                showMessage('Pilih status order terlebih dahulu', 'warning');
                return;
            }

            saveBtn.disabled = true;
            hideMessage();

            var formData = new URLSearchParams();
            formData.append('ref_order', currentRefOrder);
            formData.append('status_order', statusOrder);

            fetch(updateStatusUrl, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/x-www-form-urlencoded',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                body: formData.toString()
            })
                .then(function (res) { return res.json(); })
                .then(function (data) {
                    if (data && data.status === 'success') {
                        var cells = document.querySelectorAll('.status-order-cell[data-ref-order="' + currentRefOrder + '"]');
                        cells.forEach(function (cell) {
                            cell.textContent = statusOrder;
                        });
                        var buttons = document.querySelectorAll('.btn-edit-status[data-ref-order="' + currentRefOrder + '"]');
                        buttons.forEach(function (button) {
                            button.setAttribute('data-status-order', statusOrder);
                        });
                        showMessage(data.message || 'Status Order berhasil diperbarui', 'success');
                        setTimeout(function () {
                            var modal = getModalInstance();
                            if (modal) modal.hide();
                        }, 800);
                    } else {
                        showMessage((data && data.message) ? data.message : 'Gagal memperbarui Status Order', 'danger');
                    }
                })
                .catch(function () {
                    showMessage('Terjadi kesalahan saat menyimpan', 'danger');
                })
                .finally(function () {
                    saveBtn.disabled = false;
                });
        });
    }

    $(function () {
        $('.report-filter-select2').select2(select2Opts);

        $('#cabang_pooling').on('change', function () {
            refreshCascadeFilters({ resetServicer: true, resetDepot: true });
        });

        $('#servicer').on('change', function () {
            refreshCascadeFilters({ resetServicer: false, resetDepot: true });
        });

        var modal = getModalInstance();
        debugClientLog('H1', 'modal_init_after_bootstrap', {
            modalElFound: !!modalEl,
            modalCreated: !!modal,
            initError: initError,
            bootstrapDefined: typeof bootstrap !== 'undefined',
            editBtnCount: document.querySelectorAll('.btn-edit-status').length
        });
    });
})(jQuery);
</script>
