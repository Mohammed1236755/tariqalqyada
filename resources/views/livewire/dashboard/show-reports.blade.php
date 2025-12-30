<!-- resources/views/livewire/reports/section-reports.blade.php -->

<div>
    <div class="kt-subheader   kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">{{__('Dashboard ')}}</h3>
            <span class="kt-subheader__separator kt-hidden"></span>
            <div class="kt-subheader__breadcrumbs">
                <a wire__navigate href="/dashboard" class="kt-subheader__breadcrumbs-home">
                    <i class="icon-home"></i>
                    {{__('Home ')}}
                </a>
                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a wire:ignore href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    التقارير
                </a>
            </div>
        </div>
    </div>

    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        <span wire:ignore>
                            {{isset($sections[$chart]) ? $sections[$chart] : 'التقارير'}}
                        </span>

                    </h3>
                </div>

                <div wire:ignore class="kt-portlet__head-toolbar">

                    <div class="kt-portlet__head-actions">
                        <button class="btn btn-xs btn-main mr-2 has-spinner-link"
                            onclick="printDiv('{{ $chart }}')">
                            <div class="button_text">
                                <i class="fe-plus"></i>
                                <span>طباعة</span>
                            </div>
                        </button>

                    </div>
                </div>
            </div>

            <div class="kt-portlet__body">
                <div class="row">
                    <div wire:ignore.self class="col-lg-4">
                        <div wire:ignore class="reports-summary mb-4">
                            <div wire:ignore.self class="summary_head">
                                <form wire:submit wire:ignore method="get" id="filterForm">
                                    <div wire:ignore class="dateRange-input">
                                        <div class="icon">
                                            <i class="fi-rr-calendar"></i>
                                        </div>
                                        <input type="hidden" id="selected_start_date"
                                            wire:model.live='start_date'>
                                        <input type="hidden" id="selected_end_date" wire:model.live='end_date'>

                                        <div class="input">
                                            <div wire:ignore id="summaryDateRange">
                                                <span></span>
                                                <div class="filterd inline-blocked"> ( منذ البداية ) </div>
                                                <i class="fi-rr-angle-down arrowIcon"></i>
                                            </div>
                                        </div>
                                    </div>
                                </form>
                            </div>
                        </div>
                    </div>

                </div>


                <div class="row">

                    @foreach ([
                    'clients_chart' => 'العملاء',
                    'clients_genders_chart' => 'جنس العملاء',
                    'clients_cities_chart' => 'اكثر المدن تسجيلاً',
                    'bookings_total_prices_chart' => 'الحجوزات',
                    'bookings_count_chart' => 'عدد الحجوزات',
                    'bookings_arrived_count_chart' => 'عدد الحجوزات المكتملة',
                    'orders_total_prices_chart' => 'الطلبات',
                    'orders_count_chart' => 'عدد الطلبات',
                    'orders_delivered_count_chart' => 'عدد الطلبات المكتملة',
                    'subscriptions_total_prices_chart' => 'الاشتركات',
                    ] as $chartId => $chartTitle)
                    @includeWhen($chart === $chartId, 'livewire.dashboard.reports.dynamic-chart', [
                    'chartTitle' => $chartTitle,
                    'chartId' => $chartId,
                    ])
                    @endforeach
                    @foreach ([
                    'bookings_statistics' => 'تقرير الحجوزات',
                    'subscriptions_statistics' => 'تقرير الاشتركات',
                    'orders_statistics' => 'تقرير الطلبات',
                    ] as $chartId => $chartTitle)
                    @includeWhen($chart === $chartId, 'livewire.dynamic-statistics', [
                    'chartTitle' => $chartTitle,
                    'chartId' => $chart,
                    'tableData' => $data,
                    ]
                    )
                    @endforeach


                </div>
            </div>
        </div>


    </div>

</div>

@push('js')

<script>
    function printDiv(chartId) {
        const divToPrint = document.getElementById(chartId);
        if (!divToPrint) {
            console.error(`No element found with ID: ${chartId}`);
            return;
        }

        // Clone the content of the div and capture inline styles
        const clonedContent = divToPrint.cloneNode(true);

        // Retrieve the title text from .kt-portlet__head-title span
        const titleElement = document.querySelector('.kt-portlet__head-title span');
        const titleText = titleElement ? titleElement.textContent : "Title Not Found";

        // Retrieve the start and end dates from the input fields
        const startDateElement = document.getElementById('selected_start_date');
        const endDateElement = document.getElementById('selected_end_date');
        const startDate = startDateElement ? startDateElement.value : "Start Date Not Set";
        const endDate = endDateElement ? endDateElement.value : "End Date Not Set";


        // Get all the stylesheets and apply them to the print window
        const styles = Array.from(document.styleSheets)
            .map((styleSheet) => {
                try {
                    return Array.from(styleSheet.cssRules)
                        .map((rule) => rule.cssText)
                        .join(" ");
                } catch (e) {
                    // Catch any CORS-related errors when accessing stylesheets
                    console.warn("Error accessing stylesheet:", e);
                    return "";
                }
            })
            .join(" ");

        const newWindow = window.open("", "_blank", "width=600,height=400");

        newWindow.document.write(`
            <html dir="rtl">
                <head>
                    <title>Print</title>
                    <style>
                        ${styles}  /* Insert the captured styles */
                        body {
                            font-family: Arial, sans-serif;
                            text-align: right; /* Ensure text aligns for RTL */
                        }
                        .header {
                            margin-bottom: 20px;
                            text-align: center;
                        }
                    </style>
                </head>
                <body>
                    <!-- Add title and date information -->
                    <div class="header">
                        <h2>${titleText}</h2>
                        <p>من ${startDate} إلى ${endDate}</p>
                    </div>

                    ${clonedContent.outerHTML}  <!-- Insert the cloned div -->
                </body>
            </html>
        `);

        newWindow.document.close();
        setTimeout(() => {
            newWindow.print();
            newWindow.close();
        }, 500);
    }
</script>

<script>
    function setDate(startDate, endDate) {
            @this.set('start_date', startDate);
            @this.set('end_date', endDate);
            let checkedSection = $('.status_select_second:checked');
            @this.setSectionFilter(checkedSection.length ? checkedSection.val() : $('.status_select_second').first().val());
        }
        jQuery(document).ready(function() {
            $('.status_select_second').on('change', function(e) {
                @this.setSectionFilter($(this).val());
            });
        });
</script>

<script>
    // Function to generate dynamic chart options
        let createChartOptions = (type, titleText, seriesData, categories = [], colors = ['#560dc4'], isPieChart =
            false) => {


            let ChartType = type == 'multi_area' ? 'area' : type;

            // Chart Total
            var options_orders = {
                chart: {
                    height: 350,
                    type: ChartType,
                    fontFamily: "IBM Plex Sans Arabic",
                    toolbar: {
                        show: false
                    },
                },
                grid: {
                    show: false,
                    padding: {
                        top: 0,
                        bottom: 0,
                        left: 50
                    }
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    curve: 'smooth',
                },
                title: {
                    text: titleText,
                    align: 'left',
                    offsetY: 0,
                    offsetX: 75,
                    style: {
                        fontWeight: '600'
                    }
                },
                tooltip: {
                    theme: '{{ modeStatus() }}',
                    enabled: true,
                    y: {
                        formatter: function(value) {
                            return number_format_short(value);
                        }
                    }
                },
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'left',
                    offsetY: 5,
                    offsetX: 20,
                    show: true,
                },
                colors: ['#560dc4'],
                fill: {
                    type: 'gradient',
                    gradient: {
                        shade: 'light',
                        gradientToColors: ['#F9DD4C'], // Use your gradient colors here
                        shadeIntensity: .5,
                        type: 'horizontal',
                        opacityFrom: 0.2,
                        opacityTo: 0.3,
                        stops: [0, 0, 0, 0]
                    }
                },
                yaxis: {
                    reversed: false,
                    labels: {
                        formatter: function(val) {
                            return number_format_short(val);
                        }
                    },
                    axisBorder: {
                        show: false,
                        color: '#e1e3e6',
                        offsetX: 37,
                    },
                },
                xaxis: {
                    tickPlacement: 'on',
                    truncate: false,
                    labels: {
                        rotate: 0,
                        style: {
                            fontSize: '9px'
                        }
                    },
                    axisTicks: {
                        show: false
                    },
                    border: {
                        show: false
                    }
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 370,
                        },
                        title: {
                            align: 'left',
                            offsetY: 10,
                            offsetX: 100,
                        },
                    },
                }, ]
            };

            let commonOptions = {
                chart: {
                    type: ChartType,
                    height: 350,
                    fontFamily: 'IBM Plex Sans Arabic',
                    toolbar: {
                        show: false
                    }
                },
                grid: {
                    show: false,
                    padding: {
                        top: 0,
                        bottom: 20,
                        left: 50
                    }
                },
                dataLabels: {
                    enabled: false
                },
                tooltip: {
                    theme: '{{ modeStatus() }}',
                    enabled: true,
                    y: {
                        formatter: value => number_format_short(value)
                    }
                },
                legend: {
                    position: 'bottom',
                    horizontalAlign: 'left',
                    offsetY: 5,
                    offsetX: 20,
                    show: true,
                },
                responsive: [{
                    breakpoint: 480,
                    options: {
                        chart: {
                            width: 370,
                        },
                        title: {
                            align: 'left',
                            offsetY: 10,
                            offsetX: 100,
                        },
                    },
                }]
            };

            if (type == 'pie') {
                return {
                    ...commonOptions,
                    series: seriesData,
                    labels: categories,
                };
            } else if (type == 'multi_area') {
                return {
                    ...options_orders,
                    series: seriesData,
                    labels: categories,
                    colors,
                };
            } else {
                return {
                    ...options_orders,
                    series: [{
                        name: titleText,
                        data: seriesData
                    }],
                    colors,
                };
            }
        };

        function renderCharts(chartsConfig) {
            chartsConfig.forEach(config => {

                // Render the Client Gender Distribution Chart
                let options = createChartOptions(
                    config.type,
                    config.seriesName,
                    config.data,
                    config.labels, // labels for pie chart
                    config.colors, // colors for pie chart
                    config.type == 'pie' // indicate that this is a pie chart
                );

                // Initialize or update the chart
                let chart = new ApexCharts(document.querySelector(`#${config.chartId}`), options);
                document.querySelector(`#${config.chartId}`).innerHTML = ''; // Clear previous chart
                chart.render();
            });
        }

        jQuery(document).ready(function() {

            Livewire.on('update-url', event => {
                history.pushState(null, '', event.url);
            });


            // Helper function to get a nested property value from an object based on a string path
            function getNestedValue(obj, path) {
                return path.split('.').reduce((acc, part) => acc && acc[part], obj);
            }

                var colors = [
                    '#76c7f5',
                    '#eb4e3d',
                    '#a25bd8',
                    '#eff1f7',
                    '#f09937'
                ];

                Livewire.on('updateCharts', function(data) {

                    if (data.data.length) {
                        setTimeout(() => {
                            if (data.type == 'multi_area') {



                            renderCharts([{
                                chartId: data.chartId,
                                type: data.type,
                                title: data.title,
                                seriesName: data.title,
                                data: data.data.map(item => ({
                                    name: getNestedValue(item, data
                                        .varObject
                                    ), // Arabic name of the membership
                                    data: item[data.dataObject].map(item =>
                                        item[data.var]
                                    ) // Array of aggregate values
                                })),

                                labels: data.data[0] ? data.data[0][data.labelObject]
                                    .map(item => item[data.label]) : [],
                                colors: colors,
                                gradientTo: '#F9DD4C'
                            }]);

                        } else {
                            renderCharts([{
                                chartId: data.chartId,
                                type: data.type,
                                title: data.title,
                                seriesName: data.title,
                                data: data.data && data.data.length > 0 ?
                                    data.data.map(item => item[data.var]) : ["0"],
                                labels: data.data && data.data.length > 0 ?
                                    data.data.map(item => item[data.label]) : [
                                        "لا يوجد بيانات"
                                    ],

                                colors: ['#560dc4'],
                                gradientTo: '#F9DD4C'
                            }]);

                        }

                    }, 1000);
                } else {
                    setTimeout(() => {
                        $('#' + data.chartId).show().html(`<div class="col-md-12 note note-info">
                                <div class="alert-danger custom">
                                    <span class="fi-rr-info ml-2"></span>
                                    {{__('No Information Available')}}
                                </div>
                            </div>`);
                    }, 1000);
                }
            });
        });
</script>
@endpush
