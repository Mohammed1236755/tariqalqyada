<div wire:ignore.self class="col-lg-4">
    <div wire:ignore class="reports-summary mb-3">
        <div wire:ignore.self class="summary_head">
            <form wire:submit wire:ignore method="get" id="filterForm">
                <div wire:ignore class="dateRange-input">
                    <div class="icon">
                        <i class="fi-rr-calendar"></i>
                    </div>
                    <div class="input">
                        <div wire:ignore id="summaryDateRange">
                            <input type="hidden" id="selected_start_date" value="{{ $start_date }}">
                            <input type="hidden" id="selected_end_date" value="{{ $end_date }}">
                            <span></span>
                            <div class="filterd inline-blocked"> ( {{__('Beginning')}} ) </div>
                            <i class="fi-rr-angle-down arrowIcon"></i>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

@assets
<script>
    let refresh_first = 1;
    let start;
    let end;
    function cb(start, end) {
    $('#from_date').val(moment(new Date(start)).format('DD-MM-YYYY'));
    $('#to_date').val(moment(new Date(end)).format('DD-MM-YYYY'));
    $('#moment_from_date').val(moment(new Date(start)).format('YYYY/MM/DD'));
    $('#moment_to_date').val(moment(new Date(end)).format('YYYY/MM/DD'));
    moment.updateLocale('ar', {
        months: [
            "{{ __('January') }}",
            "{{ __('February') }}",
            "{{ __('March') }}",
            "{{ __('April') }}",
            "{{ __('May') }}",
            "{{ __('June') }}",
            "{{ __('July') }}",
            "{{ __('August') }}",
            "{{ __('September') }}",
            "{{ __('October') }}",
            "{{ __('November') }}",
            "{{ __('December') }}"
        ]
    });
    var is_filter = $('#is_filter').val();
    if (is_filter == 1 && ($('#old_start_date').val() != moment(new Date(start)).format('YYYY/MM/DD') || $('#old_end_date').val() != moment(new Date(end)).format('YYYY/MM/DD'))) {
        // $('#op_type').val('explore');

        $('#filterForm').submit();


    }
    // $('#summaryDateRange span').html(moment(new Date(start)).format('MMMM D, YYYY') + ' - ' + moment(new Date(end)).format('MMMM D, YYYY'));
    if (moment(new Date(start)).format('MMMM D, YYYY') != moment(new Date(end)).format('MMMM D, YYYY')) {
        $('#summaryDateRange span').html(moment(new Date(start)).format('MMMM D, YYYY') + ' - ' + moment(new Date(end)).format('MMMM D, YYYY'));

    } else {
        $('#summaryDateRange span').html(moment(new Date(end)).format('MMMM D, YYYY'));

    }
    var val = '';
    if (moment(new Date(start)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD')) {
        val = '{{ __("Today") }}';

    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().subtract(1, 'days').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().subtract(1, 'days').format('YYYY/MM/DD')) {
        val = '{{ __("Yesterday") }}';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().subtract(6, 'days').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD')) {
        val = '{{__("Last 7 Days")}}';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().subtract(29, 'days').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD')) {
        val = '{{__("Last 30 Days")}}';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().startOf('month').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().endOf('month').format('YYYY/MM/DD')) {
        val = '{{__("This Month")}}';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().startOf('year').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD')) {
        val = '{{__("This Year")}}';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment('2020-01-01T00:00:02').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD')) {
        val = '{{__("Beginning")}}';
    } else {
        val = '{{__("Custom Range")}}';
    }
    if (val != '') {
        $('#summaryDateRange .filterd').text(' ( ' + val + ' ) ');
    }

    $('#is_filter').val(1);
    if (refresh_first == 1) {
        setDate(moment(new Date(start)).format('YYYY-MM-DD'), moment(new Date(end)).format('YYYY-MM-DD'));
    } else {
        refresh_first = 1;
    }
}
</script>
@endassets

@script
<script>
    if (document.getElementById('selected_start_date') && document.getElementById('selected_end_date')) {
        start = moment(document.getElementById('selected_start_date').value);
        refresh_first_input = document.getElementById('refresh_first');
        if (refresh_first_input) {
            refresh_first = document.getElementById('refresh_first').value;
        }
        end = moment(document.getElementById('selected_end_date').value);
    } else {
        start = moment('2020-01-01T00:00:02');
        end = moment();
    }

    jQuery(document).ready(function() {

        $('#summaryDateRange').daterangepicker({
            // parentEl: document.getElementById('summaryDateRange'),
            autoApply: false,
            startDate: start,
            todayHighlight: false,
            endDate: end,
            opens: "{{ app()->getLocale() == 'ar' ? 'left' : 'right' }}",
            linkedCalendars: true,
            ranges: {

                '{{__("Today")}}': [moment(), moment()],
                '{{__("Yesterday")}}': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
                '{{__("Last 7 Days")}}': [moment().subtract(6, 'days'), moment()],
                '{{__("Last 30 Days")}}': [moment().subtract(29, 'days'), moment()],
                '{{__("This Month")}}': [moment().startOf('month'), moment().endOf('month')],
                '{{__("This Year")}}': [moment().startOf('year'), moment()],
                '{{__("Beginning")}}': [moment('2020-01-01T00:00:02'), moment()],
                '{{__("Last Year")}}': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')],
                '{{__("Last Month")}}': [moment().subtract(1, 'months').startOf('month'), moment().subtract(1, 'months').endOf('month')],
            },
            "locale": {
                "direction": "{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}",
                "format": "DD/MM/YYYY",
                "separator": " - ",
                "applyLabel": "{{ __('Apply') }}",
                "cancelLabel": "{{ __('Reset') }}",
                "fromLabel": "{{ __('From') }}",
                "toLabel": "{{ __('To') }}",
                "customRangeLabel": "{{ __('Custom Range') }}",
                "weekLabel": "{{ __('Week') }}",
                "daysOfWeek": [
                   "{{ __('Sun') }}",
                    "{{ __('Mon') }}",
                    "{{ __('Tue') }}",
                    "{{ __('Wed') }}",
                    "{{ __('Thu') }}",
                    "{{ __('Fri') }}",
                    "{{ __('Sat') }}"

                ],
                "monthNames": [
                   "{{ __('January') }}",
                    "{{ __('February') }}",
                    "{{ __('March') }}",
                    "{{ __('April') }}",
                    "{{ __('May') }}",
                    "{{ __('June') }}",
                    "{{ __('July') }}",
                    "{{ __('August') }}",
                    "{{ __('September') }}",
                    "{{ __('October') }}",
                    "{{ __('November') }}",
                    "{{ __('December') }}"
                ]
            },
        }, cb)
    });

    cb(start, end);

    $('#summaryDateRange').on('cancel.daterangepicker', function (ev, picker) {
        //do something, like clearing an input
        $('#summaryDateRange').data('daterangepicker').setStartDate(new Date);
        $('#summaryDateRange').data('daterangepicker').setEndDate(new Date);

        $('#summaryDateRange .filterd').text('  ');
        return cb(start, end);
    });

    $('#summaryDateRange').on('show.daterangepicker', function (event, picker) {
        picker.container.find('.drp-calendar td').removeClass('active in-range start-date end-date');
    });


    $('body, html').on('click', '.daterangepicker .ranges li', function (e) {

        var val = $(this).attr("data-range-key");
        $('#summaryDateRange .filterd').text(' ( ' + val + ' ) ');
    });

    Livewire.on('rest-daterangepicker', function () {
        cb(start, end);
    });
</script>
@endscript
