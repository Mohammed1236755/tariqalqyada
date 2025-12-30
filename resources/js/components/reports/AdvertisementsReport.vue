<template>
    <div class="dashboard col-md-12 row">
        <!-- Cards Section -->
        <CardList :loading="loading" :cards="cards" />


        <AdvancedTable width="6" tableId="mast-client-ratings" title="أحدث الإعلانات"
            :moreLink="'/more-places'" :tableHeaders="['الصورة','النوع', 'عدد المشاهدات', 'عدد النقرات', 'حالة العرض']"
            :tableData="advertisements.data" :hasMorePages="advertisements.hasMorePages" :showAction="false"
            @load-more="fetchMoreAdvertisements" />

        <AdvancedTable width="6" tableId="mast-client-ratings" title="أحدث الحالات"
            :moreLink="'/more-places'" :tableHeaders="['الصورة', 'عدد المشاهدات', 'عدد النقرات', 'حالة العرض']"
            :tableData="status.data" :hasMorePages="status.hasMorePages" :showAction="false"
            @load-more="fetchMoreStatus" />

    </div>
</template>

<script>
import { fetchReport } from "@/services/reportService";
import CardList from "@/components/shared/CardList.vue";
import AdvancedTable from "@/components/shared/AdvancedTable.vue";
import { fetchModel } from "@/services/fetchModel";

export default {
    components: {
        CardList,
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
                    this.fetchMoreAdvertisements(1);

                }
            },
            deep: true,
        },

        countryId: {
            handler(countryId) {
                this.fetchData(this.start_date, this.end_date);
                this.fetchMoreAdvertisements(1);

            },
            deep: true,
        },
    },
    data() {
        return {
            advertisements: {
                data: [],
                hasMorePages: true,
                next_page: 1,
            },
            status: {
                data: [],
                hasMorePages: true,
                next_page: 1,
            },
            cards: [],
            loading: true,
            error: null,
        };
    },
    async mounted() {
        this.fetchData(this.start_date, this.end_date);
        this.fetchMoreAdvertisements();
        this.fetchMoreStatus();

    },
    methods: {

        async fetchMoreStatus(page = null) {
            if (page) {
                this.status.next_page = page;
            }

            const { data, is_more_page, next_page } = await fetchModel('report/status', {
                start_date: this.start_date, end_date: this.end_date, page: this.status.next_page , country_id : this.countryId
            });

            if (page == 1) {
                this.status.data = [];
            }
            this.status.data = [...this.status.data, ...data];

            this.status.hasMorePages = is_more_page; // Set to `false` when no more data is available
            this.status.next_page = next_page; // Set to `false` when no more data is available

        },
        async fetchMoreAdvertisements(page = null) {
            if (page) {
                this.advertisements.next_page = page;
            }
            const { data, is_more_page, next_page } = await fetchModel('report/get_advertisements', {
                start_date: this.start_date, end_date: this.end_date, page: this.advertisements.next_page , country_id : this.countryId
            });

            if (page == 1) {
                this.advertisements.data = [];
            }
            this.advertisements.data = [...this.advertisements.data, ...data];

            this.advertisements.hasMorePages = is_more_page; // Set to `false` when no more data is available
            this.advertisements.next_page = next_page; // Set to `false` when no more data is available

        },
        async fetchData(startDate, endDate) {
            this.loading = true;
            this.error = null;

            try {

                const { data } = await fetchReport('advertisements', {
                    start_date : startDate, end_date : endDate, country_id : this.countryId
                });
                this.cards = data.cardsData || [];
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
