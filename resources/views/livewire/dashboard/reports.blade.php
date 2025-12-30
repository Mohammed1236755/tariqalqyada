<!-- resources/views/livewire/reports/section-reports.blade.php -->

<div id="vue-app"  >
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
        <!-- Vue.js Component -->
        <div  wire:ignore>

            <my-component :permissions="{{json_encode($sections)}}" selected="{{$selectedSection}}" />
        </div>

        {{-- <div class="row summery_card" id="printed_div">

            @can('client_report')
                @includeWhen($selectedSection === 'clients', 'livewire.dashboard.reports.clients')
            @endcan
            @can('booking_report')
                @includeWhen($selectedSection === 'bookings', 'livewire.dashboard.reports.bookings')
            @endcan
            @can('order_report')
                @includeWhen($selectedSection === 'orders', 'livewire.dashboard.reports.orders')
            @endcan
            @can('subscription_report')
                @includeWhen($selectedSection === 'subscriptions', 'livewire.dashboard.reports.subscriptions')
            @endcan
            @canAny(['place_report'])
                @includeWhen($selectedSection === 'places', 'livewire.dashboard.reports.places')
            @endcan
            @canAny(['advertisement_report'])
                @includeWhen($selectedSection === 'advertisements', 'livewire.dashboard.reports.advertisements')
            @endcan

        </div> --}}
    </div>
</div>
@push('css')
<link href="{{ asset('/dashboard_assets/assets/css/daterangepicker.css') }}" rel="stylesheet" type="text/css" />

<link href="{{ asset('/dashboard_assets/assets/css/summary-style.css?version=' . \Illuminate\Support\Str::random()) }}"
    rel="stylesheet" />
<style>
    @media print {
        #printed_div {
            word-wrap: normal;
            text-align: right;
            font-family: 'Amiri', serif;
            direction: rtl;
            overflow-wrap: break-word;
        }
    }

    .table_card .table-card-item,
    .table_card_head .table-card-item {
        font-size: 15px
    }

    .up-percent,
    .down-percent,
    .total-percent {
        display: flex;
        align-items: center;
        gap: 0.5rem;
        flex-direction: row-reverse;
        font-weight: 500
    }

    .up-percent-main {
        color: #000;
    }

    .up-percent.percent {

        color: #28a745;
    }

    .up-percent.percent,
    .down-percent.percent {
        font-size: 12px;
    }

    .up-percent.percent svg,
    .down-percent.percent svg {
        width: 15px;
        height: 15px;
    }

    .down-percent {
        color: #f1556c;
    }

    .up-percent {
        color: #28a745;
    }

    .down-percent.percent {
        font-size: 12px;
        color: #f1556c;
    }

    .down-percent.percent svg {
        transform: rotate(180deg) !important;
    }

    .login_card_item.horizontal {
        height: 100%;
    }
</style>
@endpush

@push('js')
    <script>

        // console.log(document.querySelector('#vue-app')); // Check if the element exists

        // function setDate(startDate, endDate) {

        //     var charts = window.charts || {};
        //     console.log('window.charts', charts);
        //     Object.keys(charts).forEach(function(key) {

        //         console.log(charts[key]);
        //         try {
        //             charts[key].destroy();
        //         } catch (error) {
        //             console.log('error', error);

        //         }
        //     });




        //     @this.set('start_date', startDate);
        //     @this.set('end_date', endDate);
        //     // Livewire.dispatch('loading');
        //     let checkedSection = $('.status_select_second:checked');
        //     @this.setSectionFilter(checkedSection.length ? checkedSection.val() : $('.status_select_second').first().val());
        // }

        // // Function to generate dynamic chart options
        // var createChartOptionsForReports = (type, titleText, seriesData, showLabels = true, categories = [], colors = [
        //         '#560dc4'
        //     ],

        //     isPieChart = false) => {

        //     var ChartType = type == 'multi_area' ? 'area' : type;

        //     var commonOptions = {
        //         chart: {
        //             type: ChartType,
        //             height: '90%',
        //             width: '100%',
        //             fontFamily: 'IBM Plex Sans Arabic',
        //             toolbar: {
        //                 show: false
        //             },
        //             zoom: {
        //                 enabled: false // Disables zooming on the chart
        //             },
        //             selection: {
        //                 enabled: false // Disables selection on the chart
        //             },
        //             offsetX: -15, // Removes any horizontal offsets
        //             offsetY: 0, // Removes any vertical offsets
        //             padding: {
        //                 left: 0,
        //                 right: 0
        //             }
        //         },
        //         grid: {
        //             show: false,
        //             padding: {
        //                 top: 0,
        //                 bottom: 0,
        //                 left: 60,
        //                 right: 20
        //             }
        //         },

        //         states: {
        //             hover: {
        //                 filter: {
        //                     type: 'none', // Disables the hover effect
        //                 }
        //             }
        //         },
        //         dataLabels: {
        //             // enabled: false,
        //             enabled: showLabels
        //         },
        //         stroke: {
        //             curve: 'smooth',
        //         },
        //         tooltip: {
        //             theme: '{{ modeStatus() }}',
        //             enabled: true,
        //             y: {
        //                 formatter: value => number_format_short(value)
        //             }
        //         },
        //         plotOptions: {
        //             bar: {
        //                 horizontal: false,
        //                 columnWidth: '30',
        //                 endingShape: 'rounded',
        //                 borderRadiusApplication: 'around',
        //                 borderRadius: 5,
        //             }
        //         },
        //         legend: {
        //             position: 'bottom',
        //             horizontalAlign: 'left',
        //             offsetY: 5,
        //             offsetX: 20,
        //             show: true,
        //         },

        //         responsive: [{
        //             breakpoint: 480,
        //             options: {
        //                 chart: {
        //                     width: '100%',
        //                     offsetX: -5,
        //                 },
        //                 title: {
        //                     align: 'left',
        //                     offsetY: 10,
        //                     offsetX: 100,
        //                 },
        //             },
        //         }]
        //     };

        //     if (type == 'donut') {


        //         return {
        //             ...commonOptions,
        //             series: seriesData,
        //             labels: categories,

        //             dataLabels: {
        //                 enabled: true,
        //                 offset: 30,
        //                 style: {
        //                     fontSize: "12px",
        //                     fontFamily: "IBM Plex Sans Arabic",
        //                     fontWeight: "500",
        //                     colors: ["#000"],
        //                 },
        //                 dropShadow: {
        //                     enabled: false,
        //                 },
        //                 textAnchor: 'start',
        //                 formatter: function(val, opts) {
        //                     return val.toFixed(1) + ' %'; // Formats the value as a percentage with one decimal
        //                 }
        //             },
        //             tooltip: {
        //                 enabled: false,
        //             },
        //             stroke: {
        //                 colors: ['transparent']
        //             },

        //             states: {
        //                 hover: {
        //                     filter: {
        //                         type: 'none', // Disables the hover effect
        //                     }
        //                 }
        //             },
        //             plotOptions: {
        //                 pie: {
        //                     expandOnClick: false,
        //                     customScale: 0.8,
        //                     donut: {
        //                         size: '75%',
        //                     },
        //                     dataLabels: {
        //                         offset: 40
        //                     }

        //                 }
        //             },
        //             stroke: {
        //                 width: 0
        //             },
        //             legend: {
        //                 position: "right",
        //                 offsetY: 40,
        //             },
        //             colors: [
        //                 '#4081ff',
        //                 '#eb4e3d',
        //                 '#a25bd8',
        //                 '#eff1f7',
        //                 '#f09937',
        //                 "#76c7f5",
        //                 '#FF4901'
        //             ],
        //             responsive: [{
        //                 breakpoint: 480,
        //                 options: {
        //                     chart: {
        //                         width: 200,
        //                     },
        //                     legend: {
        //                         position: "bottom",
        //                     },
        //                 },
        //             }, ],
        //         };
        //     } else if (type == 'multi_area') {
        //         return {
        //             ...commonOptions,
        //             stroke: {
        //                 curve: 'smooth',
        //             },
        //             series: seriesData,
        //             title: {
        //                 text: titleText,
        //                 align: 'left',
        //                 offsetY: 0,
        //                 offsetX: 75,
        //                 style: {
        //                     fontWeight: '600'
        //                 }
        //             },
        //             legend: {
        //                 position: 'bottom',
        //                 horizontalAlign: 'left',
        //                 offsetY: 5,
        //                 offsetX: 20,
        //                 show: true,
        //                 formatter: function(val, opts) {
        //                     return val + " : " + opts.w.globals.series[opts.seriesIndex].reduce((acc, num) => acc +
        //                         num, 0);
        //                 },
        //             },
        //             colors,
        //             // fill: {
        //             //     type: 'gradient',
        //             //     gradient: {
        //             //         shade: 'light',
        //             //         gradientToColors: ['#F9DD4C'],
        //             //         shadeIntensity: 0.5,
        //             //         type: 'horizontal',
        //             //         opacityFrom: 0.2,
        //             //         opacityTo: 0.3,
        //             //         stops: [0, 0, 0, 0]
        //             //     }
        //             // },
        //             yaxis: {
        //                 reversed: false,
        //                 // axisBorder: {
        //                 //     show: false,
        //                 //     color: '#e1e3e6',
        //                 //     offsetX: 37,
        //                 // },
        //             },
        //             xaxis: {
        //                 tickPlacement: 'on',
        //                 categories,
        //                 truncate: false,
        //                 labels: {

        //                     rotate: 0,
        //                     style: {
        //                         fontSize: '9px'
        //                     }
        //                 },
        //                 axisTicks: {
        //                     show: false
        //                 },
        //                 border: {
        //                     show: false
        //                 }
        //             },
        //         };
        //     } else {
        //         return {
        //             ...commonOptions,
        //             stroke: {
        //                 curve: 'smooth',
        //             },
        //             series: [{
        //                 name: titleText,
        //                 data: seriesData
        //             }],
        //             title: {
        //                 text: '', // titleText
        //                 align: 'left',
        //                 offsetY: 0,
        //                 offsetX: 75,
        //                 style: {
        //                     fontWeight: '600'
        //                 }
        //             },
        //             fill: {
        //                 opacity: 1
        //             },
        //             colors,
        //             // fill: {
        //             //     type: 'gradient',
        //             //     gradient: {
        //             //         shade: 'light',
        //             //         gradientToColors: ['#F9DD4C'],
        //             //         shadeIntensity: 0.5,
        //             //         type: 'horizontal',
        //             //         opacityFrom: 0.2,
        //             //         opacityTo: 0.3,
        //             //         stops: [0, 0, 0, 0]
        //             //     }
        //             // },
        //             yaxis: {
        //                 reversed: false,
        //                 labels: {
        //                     formatter: val => number_format_short(val)

        //                 },
        //                 offsetX: -20,
        //                 axisBorder: {
        //                     show: false,
        //                     color: '#e1e3e6',
        //                     offsetX: 37,
        //                 },
        //             },
        //             xaxis: {
        //                 tickPlacement: 'on',
        //                 categories,
        //                 truncate: false,
        //                 labels: {
        //                     rotate: 0,
        //                     style: {
        //                         fontSize: '9px'
        //                     }
        //                 },
        //                 axisTicks: {
        //                     show: false
        //                 },
        //                 border: {
        //                     show: false
        //                 }
        //             },
        //         };
        //     }
        // };

        // function delay(t, val) {
        //     return new Promise(resolve => setTimeout(resolve, t, val));
        // }

        // function renderCharts(chartsConfig) {
        //     window.charts = window.charts || {};

        //     chartsConfig.forEach(config => {

        //         if (window.charts?.[config.chartId]) {
        //             console.log(window.charts[config.chartId]);
        //             try {
        //                 window.charts[config.chartId].destroy();
        //             } catch (error) {}
        //             // Perform your actions here
        //         } else {
        //             window.charts[config.chartId] = {}; // Replace {} with the actual object to append
        //         }

        //         delay(1000).then(() => {
        //             if (config.data.length) {

        //                 let total_sum = 0;
        //                 // Render the Client Gender Distribution Chart
        //                 let options = createChartOptionsForReports(
        //                     config.type,
        //                     config.seriesName,
        //                     config.data,
        //                     config.showLabels ?? false,
        //                     config.labels, // labels for pie chart
        //                     config.colors, // colors for pie chart
        //                     config.type // indicate that this is a pie chart
        //                 );

        //                 if (config.type == 'multi_area') {
        //                     // Calculate the total sum
        //                     total_sum = config.data.reduce((acc, item) => {

        //                         let sumOfData = item.data.reduce((sum, num) => sum + num, 0);
        //                         return acc + sumOfData;
        //                     }, 0);

        //                 } else {
        //                     total_sum = config.data.reduce((acc, num) => acc + num, 0);
        //                 }
        //                 const formattedNumber = total_sum.toLocaleString('en-US', {
        //                     maximumFractionDigits: 0
        //                 });

        //                 $(`#label-${config.chartId}`).text(formattedNumber);

        //                 if (total_sum == 0) {
        //                     $('#' + config.chartId).show().html(`
        //                 <div class="col-md-12 note note-info">
        //                     <div class="alert-danger custom">
        //                         <span class="fi-rr-info ml-2"></span>
        //                         {{__('No Information Available')}}
        //                     </div>
        //                 </div>`);
        //                 } else {
        //                     try {
        //                         // Initialize or update the chart
        //                         window.charts[config.chartId] = new ApexCharts(document.querySelector(
        //                             `#${config.chartId}`), options);
        //                         document.querySelector(`#${config.chartId}`).innerHTML =
        //                             ''; // Clear previous chart
        //                         window.charts[config.chartId].render();
        //                     } catch (error) {
        //                         console.error(error);
        //                     }
        //                 }
        //             } else {

        //                 $('#' + config.chartId).show().html(`
        //             <div class="col-md-12 note note-info">
        //                 <div class="alert-danger custom">
        //                     <span class="fi-rr-info ml-2"></span>
        //                     {{__('No Information Available')}}
        //                 </div>
        //             </div>`);
        //             }
        //         });

        //     });
        // }
    </script>
@endpush


{{-- @script
    <script>
        setTimeout(() => {
            // Livewire.dispatch('loading');
            @this.loadData();
        }, 300);
        Livewire.on('print', event => {

            const newWindow = window.open("", "_blank", "width=800,height=600");

            if (!newWindow) {
                console.error("Failed to open new window for printing.");
                Alpine.$wire.emit("loading-complete");
                return;
            }

            // Write the fetched HTML content into the new window
            newWindow.document.open();
            newWindow.document.write(`
                <html>
                    <head>
                        <title>Print Preview</title>
                        <style>
                            /* Add print styles */
                            body { font-family: Arial, sans-serif; margin: 20px; }
                            table { border-collapse: collapse; width: 100%; }
                            table th, table td { border: 1px solid #ddd; padding: 8px; }
                            table th { background-color: #f4f4f4; text-align: left; }
                        </style>
                    </head>
                    <body>
                        ${event.html}
                    </body>
                </html>
            `);
            newWindow.document.close();

            // Wait for the document to load before printing
            newWindow.onload = () => {
                newWindow.print();
                newWindow.close();
                Alpine.$wire.emit("loading-complete");
            };

        });

        Livewire.on('update-url', event => {
            history.pushState(null, '', event.url);
            @this.loadData();
        });

        Livewire.on('updateBookingCharts', function(data) {
            setTimeout(() => {
                renderBookingCharts(data);
            }, 1000);
        });

        Livewire.on('updatePlaceCharts', function(data) {
            setTimeout(() => {
                renderPlaceCharts(data);
            }, 1000);
        });

        Livewire.on('updateClientCharts', function(data) {
            setTimeout(() => {
                renderClientCharts(data);
            }, 1000);
        });

        Livewire.on('updateOrdersCharts', function(data) {
            setTimeout(() => {
                renderOrderCharts(data);
            }, 1000);
        });

        Livewire.on('updateSubscriptionCharts', function(data) {
            setTimeout(() => {
                renderSubscriptionCharts(data);
            }, 1000);
        });

        $('.status_select_second').on('change', function(e) {

            // Livewire.dispatch('loading');

            @this.setSectionFilter($(this).val());
        });
    </script>
@endscript --}}




{{-- @include('livewire.dashboard.reports.bookings-js')
@include('livewire.dashboard.reports.clients-js')
@include('livewire.dashboard.reports.orders-js')
@include('livewire.dashboard.reports.subscriptions-js')
@include('livewire.dashboard.reports.places-js') --}}
