<template>
    <ChartCardWithoutDivs :type="type" :isPayment="isPayment" :start_date="start_date" :end_date="end_date"  :isTransparent="isTransparent" :colors="[color]" :width="12"  :seriesData="seriesData" :categories="categories" :loading="loading" />
</template>

<script>
import ChartCardWithoutDivs from "@/components/shared/ChartCardWithoutDivs.vue";
import { ajax } from "@/services/ajaxService";

export default {
    components: {
        ajax,
        ChartCardWithoutDivs,
    },
    props: {
        start_date: String,
        end_date: String,
        isTransparent: { type: Boolean, default: false },
        isPayment: { type: Boolean, default: false },
        type: { type: String, default: 'bar', },
        color: { type: String, default: '#000', },
        apiUrl: { type: String, required: true, },
    },
    data() {
        return {
            seriesData: [],
            categories: [],
            loading: true,
        };
    },
    computed: {
      dateRange() {
        return { start_date: this.start_date, end_date: this.end_date };
      },
    },
    watch: {
    //   dateRange: {
    //     handler(newRange) {
    //       if (newRange.start_date && newRange.end_date) {
    //         this.refreshData();
    //       }
    //     },
    //     deep: true,
    //   },
    //   countryId(newCountryId) {
    //     if (newCountryId !== undefined) {
    //       this.refreshData();
    //     }
    //   },
    },
    async mounted() {
        try {

            this.fetchData();
        } catch (error) {
            console.error(error);
        } finally { }
    },
    methods: {
        async fetchData() {
            this.loading = true;
            this.error = null;

            try {
                const { data } = await ajax(this.apiUrl,{
                    start_date : this.start_date, end_date : this.end_date
                });

                this.seriesData = data.data.trendData.map(item => item.aggregate) || [];
                this.categories = data.data.trendData.map(item => item.date) || [];


            } catch (error) {
                this.error = "Failed to fetch data.";
                console.error(error);
            } finally {
                this.loading = false;
            }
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
