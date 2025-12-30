<template>
    <form @submit.prevent="filterReports" id="filterForm">
        <div class="dateRange-input">
            <div class="icon">
                <i class="fi-rr-calendar"></i>
            </div>
            <!-- المكون المخصص للتاريخ -->
            <DateRangePicker v-model="dateRange" :dateRange="dateRange" :locale="locale" :opens="'lift'"
                :ranges="predefinedRanges" :auto-apply="true" :linkedCalendars="true" :always-show-calendars="false"
                @select="applyDateRange" @apply="applyDateRange">
                <template #input="picker">
                    <div class="input">
                        <input type="hidden" :value="formattedStart" id="range_start">
                        <input type="hidden" :value="formattedEnd" id="range_end">
                        <div id="summaryDateRange">
                            <span>{{ picker . startDate }} - {{ picker . endDate }}</span>
                            <div class="filterd inline-blocked">( {{ currentRangeText }} )</div>
                            <i class="fi-rr-angle-small-down arrowIcon"></i>
                        </div>
                    </div>
                </template>
            </DateRangePicker>
        </div>
    </form>

</template>
<script>
    import DateRangePicker from '@/laibary/vue3-daterange-picker'

    export default {
        components: {
            DateRangePicker,
        },
        emits: ['update:modelValue','onSetDate'],
        props: {
            modelValue: {
                type: Object,
            },
        },
        data() {
            return {
                formattedStart: null,
                formattedEnd: null,
                dateRange: {
                    startDate: new Date("2020-01-01T00:00:02"),
                    endDate: new Date(),
                    opens: 'left',
                    linkedCalendars: true,
                },
                locale: {
                    direction: "rtl",
                    format: "yyyy-mm-dd",
                    separator: " - ",
                    applyLabel: "تطبيق",
                    cancelLabel: "إعادة تعيين",
                    fromLabel: "من",
                    toLabel: "إلى",
                    customRangeLabel: "مدة محددة",
                    weekLabel: "W",
                    daysOfWeek: ["الأحد", "الاثنين", "الثلاثاء", "الأربعاء", "الخميس", "الجمعة", "السبت"],
                    monthNames: [
                        "يناير",
                        "فبراير",
                        "مارس",
                        "أبريل",
                        "مايو",
                        "يونيو",
                        "يوليو",
                        "أغسطس",
                        "سبتمبر",
                        "أكتوبر",
                        "نوفمبر",
                        "ديسمبر",
                    ],
                },
                predefinedRanges: {
                    "اليوم": [new Date(), new Date()],
                    "بالأمس": [
                        new Date(new Date().setDate(new Date().getDate() - 1)),
                        new Date(new Date().setDate(new Date().getDate() - 1)),
                    ],
                    "آخر 7 أيام": [
                        new Date(new Date().setDate(new Date().getDate() - 6)),
                        new Date(),
                    ],
                    "آخر 30 يوم": [
                        new Date(new Date().setDate(new Date().getDate() - 29)),
                        new Date(),
                    ],
                    "منذ بداية الشهر": [
                        new Date(new Date().getFullYear(), new Date().getMonth(), 1),
                        new Date(new Date().getFullYear(), new Date().getMonth() + 1, 0),
                    ],
                    "منذ بداية السنة": [
                        new Date(new Date().getFullYear(), 0, 1),
                        new Date(),
                    ],
                    "منذ البداية": [
                        new Date("2020-01-01T00:00:02"),
                        new Date(),
                    ],
                    "السنة الماضية": [
                        new Date(new Date().getFullYear() - 1, 0, 1),
                        new Date(new Date().getFullYear() - 1, 11, 31),
                    ],
                    "الشهر الماضي": [
                        new Date(new Date().getFullYear(), new Date().getMonth() - 1, 1),
                        new Date(new Date().getFullYear(), new Date().getMonth(), 0),
                    ],
                }

            };
        },
        methods: {
            applyDateRange(date) {
                // Debugging: Log the received inputs

                // Helper function to format date to yyyy-MM-dd
                const formatDate = (date) => {


                    if (!(date instanceof Date) || isNaN(date.getTime())) {
                        console.error("Invalid date:", date); // Log invalid date
                        return "Invalid Date";
                    }
                    const year = date.getFullYear();
                    const month = String(date.getMonth() + 1).padStart(2, "0");
                    const day = String(date.getDate()).padStart(2, "0");
                    return `${year}-${month}-${day}`;
                };

                const formattedStart = formatDate(date.startDate);
                const formattedEnd = formatDate(date.endDate);



                if (formattedStart === "Invalid Date" || formattedEnd === "Invalid Date") {
                    console.error("Cannot apply invalid date range:", date);
                    return;
                }

                // Emit the formatted date range
                this.$emit("update:modelValue", {
                    startDate: formattedStart,
                    endDate: formattedEnd,
                });
                // console.log('send onSetDate');
                // this.formattedStart = formattedStart;
                this.formattedEnd = formattedEnd;
                // this.$emit('onSetDate', {startDate: formattedStart, endDate: formattedEnd})

                this.$nextTick(() => {

                    $('#range_start').val(formattedStart)
                    .trigger('change');

                    console.log("new Event('change')",formattedStart);

                    // rangeStartInput.dispatchEvent(new Event('change'));
                    // rangeEndInput.dispatchEvent(new Event('change'));
                });

                // range_start
                // range_end

            },

            filterReports() {
                // قم بتنفيذ العمليات المطلوبة بعد تقديم النموذج
            },
        },

        computed: {
            currentRangeText() {
                const ranges = Object.keys(this.predefinedRanges);
                const currentRange = ranges.find((key) => {
                    const [start, end] = this.predefinedRanges[key];
                    return (
                        new Date(this.dateRange.startDate).toDateString() === new Date(start)
                        .toDateString() &&
                        new Date(this.dateRange.endDate).toDateString() === new Date(end).toDateString()
                    );
                });
                return currentRange || "مدة محددة";
            },
        },
    };
</script>

<style scoped>

    .daterangepicker {
            right: 20px !important;
    }

    .dateRange-input {
        display: flex;
        align-items: center;
        cursor: pointer;
    }

    .daterangepicker-popup {
        position: absolute;
        background: white;
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        z-index: 1000;
        padding: 1rem;
        border-radius: 5px;
        top: 50px;
    }

    .daterangepicker-buttons {
        margin-top: 10px;
        display: flex;
        justify-content: space-between;
    }

    .vue-daterange-picker,
    .vue-daterange-picker .form-control,
    .vue-daterange-picker .reportrange-text {
        all: unset !important;
        /* Resets all inherited and applied styles */
        box-sizing: border-box !important;
        /* Ensures consistent box-sizing */

    }



    .daterangepicker .ranges ul {
            margin: 0;
        width: 100% !important;
    }

    .daterangepicker:before {
            right: 4px;
    }
    .daterangepicker::after {
              right: 5px;
    }
</style>
