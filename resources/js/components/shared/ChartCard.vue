<template>
    <div :class="`col-md-${width} col-lg-${width}`" :id="chartId">
        <div class="card mini-chart-item" :style="chartStyle">
            <div class="card-body">
                <div class="top_sub_head d-flex align-items-center justify-content-between">
                    <h3 class="mb-4">{{ translatedTitle }} : {{ total }}</h3>
                </div>
                <!-- Show Loader While Loading -->
                <Loader v-if="loading" />
                <div v-else style="height: 300px;">
                    <!-- ApexChart -->

                    <apexchart v-if="total > 0" :type="chartOptions.chart.type" :height="chartOptions.chart.height"
                        :width="chartOptions.chart.width" :options="chartOptions" :series="chartOptions.series" />


                    <div v-else class="col-md-12 note note-info">
                        <div class="alert-danger custom">
                            <span class="fi-rr-info ml-2"></span>
                            <!-- {{__('No Information Available')}} -->
                           {{ $t('No Information Available') }}
                        </div>
                    </div>
                    <!-- <apexchart width="100%" type="bar" :options="options" :series="series" /> -->
                </div>
            </div>
        </div>
    </div>
</template>

<script>
    import Loader from "@/components/shared/Loader.vue";
    import VueApexCharts from "vue3-apexcharts";

    export default {
        components: {
            Loader,
            apexchart: VueApexCharts,
        },
        props: {

            type: {
                type: String,
                required: true
            },
            isTransparent: {
                type: Boolean,
                default: false
            },
            titleText: {
                type: String,
                default: ""
            },
            seriesData: {
                type: Array,
                required: true
            },
            showLabels: {
                type: Boolean,
                default: true
            },
            categories: {
                type: Array,
                default: () => []
            },
            colors: {
                type: Array,
                default: () => ["#560dc4"]
            },
            isPieChart: {
                type: Boolean,
                default: false
            },

            // chartId: {
            //     type: String,
            //     required: true,
            // },
            title: {
                type: String,
                default: 'Grand Total'
            },
            // data: {
            //     type: Array,
            //     default: () => [],
            // },
            // labels: {
            //     type: Array,
            //     default: () => [],
            // },
            loading: {
                type: Boolean,
                default: false,
            },
            width: {
                type: Number,
                default: 12,
            },
        },

        data() {
            return {
                total: 0,
                options: {
                    chart: {
                        id: "vuechart-example",
                        toolbar: {
                            show: false, // Disable toolbar for cleaner UI
                        },
                    },
                    xaxis: {
                        categories: [],
                        title: {
                            text: "Years",
                        },
                    },
                    yaxis: {
                        title: {
                            text: "Values",
                        },
                    },
                    colors: ["#0d6efd"], // Customize bar color
                },
                series: [{
                    name: "Series 1",
                    data: [],
                }, ],
            };
        },

        computed: {
            translatedTitle() {
                return this.$t(this.title); // يتم جلب الترجمة هنا بعد تحميل Vue
            },
            chartOptions() {
                const ChartType = this.type === "multi_area" ? "area" : this.type;


                var colors = this.colors;
                var categories = this.categories;

                var commonOptions = {
                    chart: {
                        type: ChartType,
                        height: "100%",
                        // height: '250',
                        width: '100%',
                        style: {
                            direction: 'rtl'
                        },
                        fontFamily: 'IBM Plex Sans Arabic',
                        toolbar: {
                            show: false
                        },
                        zoom: {
                            enabled: false // Disables zooming on the chart
                        },
                        selection: {
                            enabled: false // Disables selection on the chart
                        },
                        offsetX: -15, // Removes any horizontal offsets
                        offsetY: 0, // Removes any vertical offsets
                        padding: {
                            left: 0,
                            right: 0
                        }
                    },
                    grid: {
                        show: false,
                        padding: {
                            top: 0,
                            bottom: 0,
                            left: 60,
                            right: 20
                        }
                    },

                    states: {
                        hover: {
                            filter: {
                                type: 'none', // Disables the hover effect
                            }
                        }
                    },
                    dataLabels: {
                        enabled: false,
                        // enabled: this.showLabels
                    },
                    stroke: {
                        curve: 'smooth',
                    },
                    tooltip: {
                        theme: this.modeStatus(),
                        enabled: true,
                        y: {
                            formatter: value => number_format_short(value)
                        }
                    },
                    plotOptions: {
                        bar: {
                            horizontal: false,
                            columnWidth: '15',
                            endingShape: 'rounded',
                            borderRadiusApplication: 'around',
                            borderRadius: 5,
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
                                width: '100%',
                                offsetX: -5,
                            },
                            title: {
                                align: 'left',
                                offsetY: 10,
                                offsetX: 100,
                            },
                        },
                    }]
                };

                if (this.type == 'donut') {


                    return {
                        ...commonOptions,
                        series: this.seriesData,
                        labels: categories,

                        dataLabels: {
                            enabled: true,
                            offset: 30,
                            style: {
                                fontSize: "12px",
                                fontFamily: "IBM Plex Sans Arabic",
                                fontWeight: "500",
                                colors: ["#000"],
                            },
                            dropShadow: {
                                enabled: false,
                            },
                            textAnchor: 'start',
                            formatter: function(val, opts) {
                                return val.toFixed(1) + ' %'; // Formats the value as a percentage with one decimal
                            }
                        },
                        tooltip: {
                            enabled: false,
                        },
                        stroke: {
                            colors: ['transparent']
                        },

                        states: {
                            hover: {
                                filter: {
                                    type: 'none', // Disables the hover effect
                                }
                            }
                        },
                        plotOptions: {
                            pie: {
                                expandOnClick: false,
                                customScale: 0.8,
                                donut: {
                                    size: '75%',
                                },
                                dataLabels: {
                                    offset: 40
                                }

                            }
                        },
                        stroke: {
                            width: 0
                        },
                        legend: {
                            position: "right",
                            offsetY: 40,
                        },
                        colors: [
                            '#4081ff',
                            '#eb4e3d',
                            '#a25bd8',
                            '#eff1f7',
                            '#f09937',
                            "#76c7f5",
                            '#FF4901'
                        ],
                        responsive: [{
                            breakpoint: 480,
                            options: {
                                chart: {
                                    width: 200,
                                },
                                legend: {
                                    position: "bottom",
                                },
                            },
                        }, ],
                    };
                } else if (this.type == 'multi_area') {
                    return {
                        ...commonOptions,
                        stroke: {
                            curve: 'smooth',
                        },
                        series: this.seriesData,
                        title: {
                            text: this.titleText,
                            align: 'left',
                            offsetY: 0,
                            offsetX: 75,
                            style: {
                                fontWeight: '600'
                            }
                        },
                        legend: {
                            position: 'bottom',
                            horizontalAlign: 'left',
                            offsetY: 5,
                            offsetX: 20,
                            show: true,
                            formatter: function(val, opts) {
                                return val + " : " + opts.w.globals.series[opts.seriesIndex].reduce((acc, num) =>
                                    acc +
                                    num, 0);
                            },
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

                        colors,
                        // fill: {
                        //     type: 'gradient',
                        //     gradient: {
                        //         shade: 'light',
                        //         gradientToColors: ['#F9DD4C'],
                        //         shadeIntensity: 0.5,
                        //         type: 'horizontal',
                        //         opacityFrom: 0.2,
                        //         opacityTo: 0.3,
                        //         stops: [0, 0, 0, 0]
                        //     }
                        // },
                        yaxis: {
                            reversed: false,
                            // axisBorder: {
                            //     show: false,
                            //     color: '#e1e3e6',
                            //     offsetX: 37,
                            // },
                        },
                        xaxis: {
                            tickPlacement: 'on',
                            categories,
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
                    };
                } else {
                    return {
                        ...commonOptions,
                        stroke: {
                            curve: 'smooth',
                        },
                        series: [{
                            name: this.titleText,
                            data: this.seriesData
                        }],
                        title: {
                            text: '', // titleText
                            align: 'left',
                            offsetY: 0,
                            offsetX: 75,
                            style: {
                                fontWeight: '600'
                            }
                        },
                        fill: {
                            opacity: 1
                        },
                        colors,
                        // // fill: {
                        // //     type: 'gradient',
                        // //     gradient: {
                        // //         shade: 'light',
                        // //         gradientToColors: ['#F9DD4C'],
                        // //         shadeIntensity: 0.5,
                        // //         type: 'horizontal',
                        // //         opacityFrom: 0.2,
                        // //         opacityTo: 0.3,
                        // //         stops: [0, 0, 0, 0]
                        // //     }
                        // // },
                        yaxis: {
                            reversed: false,
                            labels: {
                                formatter: val => number_format_short(val)

                            },
                            offsetX: -20,
                            axisBorder: {
                                show: false,
                                color: '#e1e3e6',
                                offsetX: 37,
                            },
                        },
                        xaxis: {
                            tickPlacement: 'on',
                            categories,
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
                    };
                }
            },
            chartStyle() {

                return this.isTransparent ? {
                    backgroundColor: 'transparent',
                    border: '1px solid transparent',
                } : {

                };
            },
        },
        watch: {
            // Watch for changes to selectedSection and resolve the component
            categories(newLabels) {
                if (newLabels) {
                    // this.categories = newLabels;
                }
            },
            // Watch for changes to selectedSection and resolve the component
            seriesData(newData) {
                if (newData) {
                    this.total = newData.reduce((sum, item) => {
                        // إذا كان sum أو item كائناً يحتوي على بيانات، احسب مجموع القيم
                        if (typeof sum === 'object' && sum !== null) {
                            sum = sum.data.reduce((s, i) => s + i, 0);
                        }

                        if (typeof item === 'object' && item !== null) {
                            item = item.data.reduce((s, i) => s + i, 0);
                        }

                        // تحويل النتيجة إلى رقم صحيح وإزالة أي أصفار بادئة
                        return parseInt(sum, 10) + parseInt(item, 10);
                    }, 0);
                }

            },
        },

        async mounted() {
            console.log('this', this.chartOptions);

            try {
                // this.series.data = this.data;
                // this.options.xaxis.categories = this.labels;

            } catch (error) {
                console.error(error);
            } finally {}
        },
        methods: {
            modeStatus() {
                // Implement your logic here
                return "light"; // or "dark"
            },
            numberFormatShort(value) {
                if (value >= 1e9) return (value / 1e9).toFixed(1) + "B";
                if (value >= 1e6) return (value / 1e6).toFixed(1) + "M";
                if (value >= 1e3) return (value / 1e3).toFixed(1) + "K";
                return value.toString();
            },
            // Format a numeric value to two decimal places
            formatValue(value) {
                return parseFloat(value).toFixed(2);
            },
        },
    };
</script>

<style scoped>
    .page-break-after {
        margin-bottom: 20px;
    }

    /* .card.mini-chart-item {
        height: calc(100% - 13.5px);
} */


    .apexcharts-canvas {
        direction: rtl !important;
    }

    .mini-chart-item .has-spinner-link {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: #fff;
        width: 100%;
        height: 100%;
        border-radius: 20px;
    }
</style>
