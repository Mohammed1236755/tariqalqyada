<template>
    <div class="dashboard col-md-12 row">
        <!-- Cards Section -->
        <CardList :loading="loading" :cards="cards" />



        <ChartCard type="area" titleText="النقاط" title="النقاط" :width="12" :loading="loading"
            :seriesData="trendData.map(item => item.aggregate)" :categories="trendData.map(item => item.date)"
            :colors="['#4081ff']" />



        <AdvancedTable width="12" tableId="mast-client-ratings" title="المستخدمين الأكثر نقاطاً"
            :moreLink="'/more-places'" :tableHeaders="['الصورة', 'العميل', 'عدد النقاط']"
            :tableData="ClientsMustPointings.data" :hasMorePages="ClientsMustPointings.hasMorePages" :showAction="false"
            @load-more="fetchMoreClientsMustPointing" />



    </div>
</template>

<script>
import { fetchReport } from "@/services/reportService";
import CardList from "@/components/shared/CardList.vue";
import ChartCard from "@/components/shared/ChartCard.vue";
import AdvancedTable from "@/components/shared/AdvancedTable.vue";
import { fetchModel } from "@/services/fetchModel";

export default {
    components: {
        CardList,
        ChartCard,
        AdvancedTable,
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
                    this.fetchMoreClientsMustPointing( 1);
                }
            },
            deep: true,
        },

        countryId: {
            handler(countryId) {
                this.fetchData(this.start_date, this.end_date);
            this.fetchMoreClientsMustPointing( 1);
            },
            deep: true,
        },
    },
    data() {
        return {
            points: {
                data: [],
                hasMorePages: true,
                next_page: 1,
            },
            ClientsMustPointings: {
                data: [],
                hasMorePages: true,
                next_page: 1,
            },
            cards: [],
            trendData: [],
            loading: true,
            error: null,
        };
    },
    async mounted() {
        this.fetchData(this.start_date, this.end_date);
        this.fetchMoreClientsMustPointing();
    },
    methods: {
        async fetchMoreClientsMustPointing(page = null) {



            if (page) {
                this.ClientsMustPointings.next_page = page;
            }
            const { data, is_more_page, next_page } = await fetchModel('report/clients_must_pointing', {
                start_date: this.start_date, end_date: this.end_date, page: this.ClientsMustPointings.next_page, country_id: this.countryId
            });

            if (page == 1) {
                this.ClientsMustPointings.data = [];
            }
            console.log('page',page);

            console.log([...this.ClientsMustPointings.data, ...data]);

            this.ClientsMustPointings.data = [...this.ClientsMustPointings.data, ...data];

            this.ClientsMustPointings.hasMorePages = is_more_page; // Set to `false` when no more data is available
            this.ClientsMustPointings.next_page = next_page; // Set to `false` when no more data is available

        },
        async fetchData(startDate, endDate) {
            this.loading = true;
            this.error = null;

            try {

                const { data } = await fetchReport('points', {
                    start_date: startDate, end_date: endDate, country_id: this.countryId
                });
                this.cards = data.cardsData || [];

                this.trendData = data.trendData || [];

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

<style scoped></style>
