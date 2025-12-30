// var start = moment('2020-01-01T00:00:00'),
//     end = moment();

//.startOf('month'),
refresh_first = 1;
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

function cb(start, end) {
    $('#from_date').val(moment(new Date(start)).format('DD-MM-YYYY'));
    $('#to_date').val(moment(new Date(end)).format('DD-MM-YYYY'));
    $('#moment_from_date').val(moment(new Date(start)).format('YYYY/MM/DD'));
    $('#moment_to_date').val(moment(new Date(end)).format('YYYY/MM/DD'));
    moment.updateLocale('ar', {
        months: [
            'يناير',
            'فبراير',
            'مارس',
            'إبريل',
            'مايو',
            'يونيو',
            'يوليو',
            'أغسطس',
            'سبتمبر',
            'أكتوبر',
            'نوفمبر',
            'ديسمبر',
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
        val = 'اليوم';

    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().subtract(1, 'days').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().subtract(1, 'days').format('YYYY/MM/DD')) {
        val = 'بالأمس';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().subtract(6, 'days').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD')) {
        val = 'آخر 7 أيام';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().subtract(29, 'days').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD')) {
        val = 'آخر 30 يوم';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().startOf('month').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().endOf('month').format('YYYY/MM/DD')) {
        val = 'منذ بداية الشهر';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment().startOf('year').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD')) {
        val = 'منذ بداية السنة';
    } else if (moment(new Date(start)).format('YYYY/MM/DD') == moment('2020-01-01T00:00:02').format('YYYY/MM/DD') && moment(new Date(end)).format('YYYY/MM/DD') == moment().format('YYYY/MM/DD')) {
        val = 'منذ البداية';
    } else {
        val = 'مدة محددة';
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

$('#summaryDateRange').daterangepicker({
    autoApply: false,
    startDate: start,
    todayHighlight: false,
    endDate: end,
    opens: 'left',
    linkedCalendars: true,
    ranges: {

        'اليوم': [moment(), moment()],
        'بالأمس': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
        'آخر 7 أيام': [moment().subtract(6, 'days'), moment()],
        'آخر 30 يوم': [moment().subtract(29, 'days'), moment()],
        'منذ بداية الشهر': [moment().startOf('month'), moment().endOf('month')],
        'منذ بداية السنة': [moment().startOf('year'), moment()],
        'منذ البداية': [moment('2020-01-01T00:00:02'), moment()],
        'السنة الماضية': [moment().subtract(1, 'year').startOf('year'), moment().subtract(1, 'year').endOf('year')],
        'الشهر الماضي': [moment().subtract(1, 'months').startOf('month'), moment().subtract(1, 'months').endOf('month')],
    },
    "locale": {
        "direction": 'rtl',
        "format": "DD/MM/YYYY",
        "separator": " - ",
        "applyLabel": "تطبيق",
        "cancelLabel": "اعادة تعيين",
        "fromLabel": "من",
        "toLabel": "الى",
        "customRangeLabel": "مدة محددة",
        "weekLabel": "W",
        "daysOfWeek": [
            'الأحد',
            'الأثنين',
            'الثلاثاء',
            'الاربعاء',
            'الخميس',
            'الجمعة',
            'السبت',
        ],
        "monthNames": [
            'يناير',
            'فبراير',
            'مارس',
            'إبريل',
            'مايو',
            'يونيو',
            'يوليو',
            'أغسطس',
            'سبتمبر',
            'أكتوبر',
            'نوفمبر',
            'ديسمبر',
        ]
    },
}, cb)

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
    // $('<b>' + val + '</b>').appendTo('#summaryDateRange .filterd');
});

Livewire.on('rest-daterangepicker', function () {
    cb(start, end);
});
