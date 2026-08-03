<script src="<?= base_url('assets/'); ?>js/select2.js"></script>
<script>
(function ($) {
    var filterAjaxUrl = <?= json_encode(base_url('Report/order_pengisian_atm/filter_options')); ?>;
    var select2Opts = {
        width: '100%',
        minimumResultsForSearch: 0
    };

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

    $(function () {
        $('.report-filter-select2').select2(select2Opts);

        $('#cabang_pooling').on('change', function () {
            refreshCascadeFilters({ resetServicer: true, resetDepot: true });
        });

        $('#servicer').on('change', function () {
            refreshCascadeFilters({ resetServicer: false, resetDepot: true });
        });
    });
})(jQuery);
</script>
