<template>
    <div>
        <div class="row" id="app">
            <div class="col-lg-12">
                <div class="kt-portlet">
                    <div class="kt-portlet__head">
                        <div class="kt-portlet__head-label">
                            <h3 class="kt-portlet__head-title">
                                <span>{{ $t('Reports') }}</span>
                            </h3>
                        </div>
                    </div>
                    <div class="kt-portlet__body">
                        <div class="row align-items-center">
                            <div class="col-lg-5">
                                <div class="reports-summary mb-4">
                                    <div class="summary_head">
                                        <!-- <form @submit.prevent="filterReports" id="filterForm">

                                            <div class="dateRange-input">
                                                <div class="icon">
                                                    <i class="fi-rr-calendar"></i>
                                                </div>
                                                <input type="hidden" id="selected_start_date" v-model="start_date" />
                                                <input type="hidden" id="refresh_first" value="1" />
                                                <input type="hidden" id="selected_end_date" v-model="end_date" />
                                                <div class="input">
                                                    <div id="summaryDateRange">
                                                        <div class="filterd inline-blocked">( منذ بداية السنة )</div>
                                                        <i class="fi-rr-angle-small-down arrowIcon"></i>
                                                    </div>
                                                </div>
                                            </div>
                                        </form> -->

                                        <DateRangeInput v-model="dateRange" />
                                    </div>
                                </div>
                            </div>


                            <div class="col-lg-7">
                                <div class="d-flex justify-content-end align-items-center flex-wrap-mb">
                                    <!-- <div class="form-group" style="width: 200px;">
                                        <label for="type">
                                            <span>

                                                {{ $t('Country') }}
                                            </span>
                                        </label>
                                        <div class="input-group input-group-solid">
                                            <select class="form-control" ref="country" name="country" id="country">
                                                <option value="">
                                                     {{ $t('Choose Country') }}
                                                </option>

                                            </select>
                                        </div>
                                    </div> -->
                                    <div class="mb-3 mt-4">
                                        <button @click="printReports"
                                            class="btn btn-xs btn-secondary mr-2 d-inline-block printerBtn">
                                            <i class="icon-printer"></i>
                                            <span>{{ $t('Print') }}</span>
                                        </button>
                                    </div>
                                </div>

                            </div>
                        </div>

                        <!-- Radio Button Section Filter -->
                        <div class="radio-status-inputs mb-0 p-0">
                            <label v-for="(icon, section) in sections" :key="section"
                                :class="'radio chartState-' + section">
                                <input type="radio" name="status_select_second" :value="section"
                                    class="status_select_second" v-model="selectedSection" />
                                <span class="name">
                                    <span class="icon">
                                        <i :class="icon"></i>
                                    </span>
                                    <span class="stats">
                                        <span>
                                            <span class="circle" :class="'chartState' + section"></span>
                                            {{ translateSection(section) }}
                                        </span>
                                        <span class="arrow">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="7.272" height="12.136"
                                                viewBox="0 0 7.272 12.136">
                                                <g transform="translate(7.272 12.136) rotate(90deg)">
                                                    <path
                                                        d="M.342,5.206a1.186,1.186,0,0,1,.2-.158l4.7-4.7A1.176,1.176,0,0,1,6.907,2.007L2.856,6.057l4.072,4.072a1.175,1.175,0,1,1-1.662,1.662L.541,7.067a1.22,1.22,0,0,1-.2-1.861Z"
                                                        fill="#d0d5dc"></path>
                                                </g>
                                            </svg>
                                        </span>
                                    </span>
                                </span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>


        </div>
        <!-- Dynamic Section Rendering -->
        <div class="row" id="printed_div" v-if="resolvedComponent">
            <component :is="resolvedComponent" :countryId="country_id" :start_date="dateRange.startDate"
                :end_date="dateRange.endDate" />
        </div>
    </div>
</template>

<script>

// import DateRangePicker from 'vue3-daterange-picker'

import DateRangeInput from "@/components/shared/DateRangeInput.vue";
import { ajax } from "@/services/ajaxService";
import $ from "jquery";
import select2 from 'select2';

select2(); // <-- select2 must be called

const componentsMap = {
    clients: () => import('./reports/ClientsReport.vue'),
    bookings: () => import('./reports/BookingsReport.vue'),
    orders: () => import('./reports/OrdersReport.vue'),
    subscriptions: () => import('./reports/SubscriptionsReport.vue'),
    places: () => import('./reports/PlacesReport.vue'),
    points: () => import('./reports/PointsReport.vue'),
    advertisements: () => import('./reports/AdvertisementsReport.vue'),
};
//
// /
export default {
    components: { DateRangeInput },
    props: {
        selected: {
            type: String,
            default: 'clients'
        },
        permissions: {
            type: Array,
            default: [],
        },
    },
    data() {
        return {
            dateRange: {
                startDate: "2020-01-01",
                endDate: "2024-12-31",
            },
            selectedSection: null,
            country_id: 0,
            countries: [],
            sections: {
                clients: "icon-profile-2user",
                bookings: "icon-calendar-tick",
                orders: "icon-box",
                subscriptions: "icon-card",
                places: "icon-moneys",
                advertisements: "icon-note-2",
                points: "icon-moneys",
            },
            resolvedComponent: null, // Holds the resolved component
        };
    },
    mounted() {
        this.dateRange.endDate = this.getTodayDate(); // تحديث `endDate` بعد التحميل
        this.initializeCountries();

        this.sections = this.permissions;
        this.selectedSection = this.selected ?? "clients";

        // Make the setDate method globally accessible
    },
    beforeUnmount() {
        // $(this.$refs.select).select2("destroy");
    },
    watch: {
        country_id(newValue) {
            $(this.$refs.country).val(newValue).trigger("change");
        },
        // Watch for changes to selectedSection and resolve the component
        selectedSection(newSection) {
            if (newSection) {
                componentsMap[newSection]().then((component) => {
                    this.resolvedComponent = component.default || component;
                });
            } else {
                this.resolvedComponent = null;
            }
        },
        // Watch for changes to selectedSection and resolve the component
        dateRange(newValue) {

        },
    },
    methods: {
        getTodayDate() {
            const today = new Date();
            return today.toISOString().split("T")[0]; // إرجاع التاريخ بتنسيق `YYYY-MM-DD`
        },
        async initializeCountries() {


            const { data } = await ajax("countries", {
                with_saudi : true,
            });

            console.log($(this.$refs.country));
            this.$nextTick(() => {
                console.log('data.data,', data.data);


                const mappedData = data.data.map(item => ({
                    id: item.id,    // Replace 'id' with the key in your data representing the ID
                    text: item.name // Replace 'name' with the key in your data representing the text
                }));

                // Add "الكل" option at the beginning
                mappedData.unshift({
                    id: 0,
                    text: 'الكل'
                });

                $(this.$refs.country).select2({
                    data: mappedData,
                    placeholder: 'اختر الدولة',
                    allowClear: false,
                    multiple: false,
                });
            });

            $(this.$refs.country).on("change", (event) => {
                this.country_id = $(event.target).val();
                // this.$emit("update:value", this.multiple ? selectedValue || [] : selectedValue);
            });
        },
        translateSection(section) {
            const translations = {
                clients:    this.$t('Clients'),
                bookings:   this.$t('Bookings'),
                orders: this.$t('Orders'),
                subscriptions:  this.$t('Subscriptions'),
                places: this.$t('Places'),
                points: this.$t('Points'),
                advertisements: this.$t('Advertisements'),
            };
            return translations[section] || section;
        },
        setDate(startDate, endDate) {
            this.start_date = startDate;
            this.end_date = endDate;
        },
        getSlectedSection() {
            return this.selectedSection;
        },
        filterReports() {
        },
        async printReports() {
            // Open the window first
            const newWindow = window.open(
                "",
                "",
                "left=0,top=0,width=800,height=900,toolbar=0,scrollbars=0,status=0"
            );



            // Write initial loading content to the new window
            newWindow.document.write(`
                <html>
                    <head>
                        <title>Print Preview</title>
                        <style>
                            body { margin: 20px; text-align: center; }
                            .loading-spinner {
                                display: inline-block;

                            }
                            .loader-dots {
                                display: block;
                                width: 40px;
                                aspect-ratio: 4;
                                --_g: no-repeat radial-gradient(circle closest-side,#000 90%,#0000);
                                background:
                                var(--_g) 0%   50%,
                                var(--_g) 50%  50%,
                                var(--_g) 100% 50%;
                                background-size: calc(100%/3) 100%;
                                animation: l7 1s infinite linear;
                            }

                            @keyframes l7 {
                                33%{background-size:calc(100%/3) 0%  ,calc(100%/3) 100%,calc(100%/3) 100%}
                                50%{background-size:calc(100%/3) 100%,calc(100%/3) 0%  ,calc(100%/3) 100%}
                                66%{background-size:calc(100%/3) 100%,calc(100%/3) 100%,calc(100%/3) 0%  }
                            }
                        </style>
                    </head>
                    <body>
                        <p>يتم تحميل البيانات الان...</p>
                        <div class="loading-spinner">
                        <div class="loader-dots"></div>
                        </div>

                    </body>
                </html>
            `);


            if (!newWindow) {
                console.error("Failed to open new window for printing.");
                return;
            }

            try {
                // Fetch the data asynchronously
                const { data } = await ajax("report/print", {
                    start_date: this.dateRange.startDate,
                    end_date: this.dateRange.endDate,
                    country_id: this.country_id,
                    selected_section: this.getSlectedSection(),
                });

                let html = data; // Use the fetched data
                // Optional: Use placeholder content if the data is empty
                if (!html) {
                    html = "<p>No data available to print.</p>";
                }

                // Write the fetched HTML content into the new window
                newWindow.document.open();
                newWindow.document.write(`
                    <html>
                        <head>
                            <title>Print Preview</title>
                            <style>
                                body { font-family: Arial, sans-serif; margin: 20px; }
                                table { border-collapse: collapse; width: 100%; }
                                table th, table td { border: 1px solid #ddd; padding: 8px; }
                                table th { background-color: #f4f4f4; text-align: left; }
                            </style>
                        </head>
                        <body>
                            ${html}
                        </body>
                    </html>
                `);
                newWindow.document.close();

                // Wait for the document to load before printing
                newWindow.onload = () => {
                    newWindow.print();
                    newWindow.close();
                };

            } catch (error) {
                console.error("Error fetching print data:", error);
                // Close the window if the data fetch fails
                newWindow.close();
            }
        },

        capitalize(str) {
            return str.charAt(0).toUpperCase() + str.slice(1);
        },
    },
};
</script>
