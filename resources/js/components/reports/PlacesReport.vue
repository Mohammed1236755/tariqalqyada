<template>
    <div class="dashboard col-md-12 row">
        <!-- Cards Section -->
        <CardList :loading="loading" :cards="cards" />



            <ChartCard type="bar" titleText="التقييمات" title="التقييمات" :width="12" :loading="loading"
            :seriesData="trendData.map(item => item.aggregate)" :categories="trendData.map(item => item.date)"
            :colors="['#4081ff']" />


        <AdvancedTable width="6" tableId="latest-places" title="الكائنات الاكثر تقييماً" :moreLink="'/more-places'"
            :tableHeaders="['الصورة', 'الكائن', 'عدد التقييمات', 'التقييم']" :tableData="places.data"
            :hasMorePages="places.hasMorePages" :showAction="false" @load-more="fetchMorePlaces" />



        <AdvancedTable width="6" tableId="mast-client-ratings" title="المستخدمين الأكثر تقييماً" :moreLink="'/more-places'"
            :tableHeaders="['الصورة','العميل','عدد التقييمات']" :tableData="ClientsMustRatings.data"
            :hasMorePages="ClientsMustRatings.hasMorePages" :showAction="false" @load-more="fetchMoreClientsMustRating" />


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
                    this.fetchMorePlaces( 1);
                    this.fetchMoreClientsMustRating( 1);
                }
            },
            deep: true,
        },

        countryId: {
            handler(countryId) {
                this.fetchData(this.start_date, this.end_date);
                this.fetchMorePlaces( 1);
                this.fetchMoreClientsMustRating( 1);
            },
            deep: true,
        },
    },
    data() {
        return {
            places: {
                data: [],
                hasMorePages: true,
                next_page: 1,
            },
            ClientsMustRatings: {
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
        this.fetchMorePlaces();
        this.fetchMoreClientsMustRating();

    },
    methods: {
        async fetchMoreClientsMustRating(page = null) {



            if (page) {
                this.ClientsMustRatings.next_page = page;
            }
            const { data, is_more_page, next_page } = await fetchModel('report/clients_must_rating', {
                start_date: this.start_date, end_date: this.end_date, page: this.ClientsMustRatings.next_page , country_id : this.countryId
            });

            if (page == 1) {
                this.ClientsMustRatings.data = [];
            }
            this.ClientsMustRatings.data = [...this.ClientsMustRatings.data, ...data];

            this.ClientsMustRatings.hasMorePages = is_more_page; // Set to `false` when no more data is available
            this.ClientsMustRatings.next_page = next_page; // Set to `false` when no more data is available

        },
        async fetchMorePlaces(page = null) {



            if (page) {
                this.places.next_page = page;
            }
            const { data, is_more_page, next_page } = await fetchModel('report/get_places', {
                start_date: this.start_date, end_date: this.end_date, page: this.places.next_page , country_id : this.countryId
            });
            if (page == 1) {
                this.places.data = [];
            }

            this.places.data = [...this.places.data, ...data];

            this.places.hasMorePages = is_more_page; // Set to `false` when no more data is available
            this.places.next_page = next_page; // Set to `false` when no more data is available

        },
        async fetchData(startDate, endDate) {
            this.loading = true;
            this.error = null;

            try {

                const { data } = await fetchReport('places', {
                    start_date : startDate, end_date : endDate, country_id : this.countryId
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

<style scoped>

</style>
