<template>
    <div class="dashboard col-md-12 row">
        <!-- Cards Section -->
        <CardList :loading="loading" :cards="cards" />
        <StatisticsCard chartId="summary-chart" title="إحصائيات المبيعات" :tableData="statsData" :loading="loading" />

        <ChartCard type="bar" :colors="['#4081ff']" :width="6" titleText="المبيعات" title="المبيعات" :seriesData="trendTotalPricesData.map(item => item.aggregate)" :categories="trendTotalPricesData.map(item => item.date)" :loading="loading" />
        <ChartCard type="bar" :colors="['#eb4e3d']" :width="6" titleText="عدد المبيعات" title="عدد المبيعات" :seriesData="trendCountData.map(item => item.aggregate)" :categories="trendCountData.map(item => item.date)" :loading="loading" />
        <ChartCard type="bar" :colors="['#a25bd8']" :width="12" titleText="عدد الطلبات المكتملة" title="عدد الطلبات المكتملة" :seriesData="trendDeliveredCountData.map(item => item.aggregate)" :categories="trendDeliveredCountData.map(item => item.date)" :loading="loading" />


    </div>
</template>

<script>
import { fetchReport } from "@/services/reportService";
import CardList from "@/components/shared/CardList.vue";
import StatisticsCard from "@/components/shared/StatisticsCard.vue";
import ChartCard from "@/components/shared/ChartCard.vue";
import GenderProgressChart from "@/components/shared/GenderProgressChart.vue";
import Loader from "@/components/shared/Loader.vue";

export default {
    components: {
        CardList,
        GenderProgressChart,
        StatisticsCard,
        ChartCard,
        Loader,
    },
    props: {
        start_date: {
            type: String,
        },
        end_date: {
            type: String,
        },
        countryId: {
            type: Number,
        },
    },


    computed: {
        dateRange() {
            return { start_date: this.start_date, end_date: this.end_date };
        },
    },
    watch: {
        dateRange: {
            handler(newDateRange) {
                if (newDateRange.start_date && newDateRange.end_date) {
                    this.fetchData(newDateRange.start_date, newDateRange.end_date);
                }
            },
            deep: true,
        },

        countryId: {
            handler(countryId) {
                this.fetchData(this.start_date, this.end_date);
            },
            deep: true,
        },
    },
    data() {
        return {
            cards: [],
            trendTotalPricesData: [],
            trendCountData: [],
            trendDeliveredCountData: [],
            statsData: [],
            loading: true,
            error: null,
        };
    },
    async mounted() {
        this.fetchData(this.start_date, this.end_date);
    },
    methods: {
        async fetchData(startDate, endDate) {
            this.loading = true;
            this.error = null;

            try {

                const { data } = await fetchReport('orders', {
                    start_date : startDate, end_date : endDate, country_id : this.countryId
                });
                this.cards = data.cardsData || [];
                this.trendTotalPricesData = data.trendTotalPricesData || [];
                this.trendCountData = data.trendCountData || [];
                this.trendDeliveredCountData = data.trendDeliveredCountData || [];
                this.statsData = data.statistics || [];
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

</style>
