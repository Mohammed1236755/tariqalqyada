<template>
    <div class="dashboard col-md-12 row">
        <!-- Cards Section -->
        <CardList :loading="loading" :cards="cards" />
        <StatisticsCard chartId="summary-chart" title="إحصائيات الاشتركات" :tableData="statsData" :loading="loading" />

        <ChartCard type="multi_area" :colors="[
            '#76c7f5',
            '#eb4e3d',
            '#a25bd8',
            '#eff1f7',
            '#f09937'
        ]" :width="12" titleText="الاشتركات" title="الاشتركات" :seriesData="TrendTotalSubscriptionsPricesData"
            :categories="TrendTotalSubscriptionsPricesCategories" :loading="loading" />

        <AdvancedTable width="6" tableId="subscriptions-table" title="أحدث الاشتراكات" :moreLink="'/more-subscriptions'"
            :tableHeaders="['طريقة الدفع', 'المبلغ', 'العميل']" :tableData="subscriptions.data"
            :hasMorePages="subscriptions.hasMorePages" :showAction="false" @load-more="fetchMoreSubscriptions" />

        <AdvancedTable width="6" tableId="latestSubscriptionsExpire-table" title="العضويات التي شارفت على الانتهاء" :moreLink="'/more-latestSubscriptionsExpire'"
            :tableHeaders="['اسم العميل', 'قيمة الاشتراك', 'عدد الايام للانتهاء']" :tableData="LatestSubscriptionsExpire.data"
            :hasMorePages="LatestSubscriptionsExpire.hasMorePages" :showAction="false" @load-more="fetchMoreLatestSubscriptionsExpire" />

        <AdvancedTable width="12" tableId="latestSubscriptionsExpired-table" title="العضويات المنتهية" :moreLink="'/more-latestSubscriptionsExpired'"
            :tableHeaders="['اسم العميل', 'قيمة الاشتراك', 'تاريخ الانتهاء']" :tableData="LatestSubscriptionsExpired.data"
            :hasMorePages="LatestSubscriptionsExpired.hasMorePages" :showAction="false" @load-more="fetchMoreLatestSubscriptionsExpired" />

    </div>
</template>

<script>
import { fetchReport } from "@/services/reportService";
import { fetchModel } from "@/services/fetchModel";
import CardList from "@/components/shared/CardList.vue";
import StatisticsCard from "@/components/shared/StatisticsCard.vue";
import ChartCard from "@/components/shared/ChartCard.vue";
import AdvancedTable from "@/components/shared/AdvancedTable.vue";

export default {
    components: {
        CardList,
        StatisticsCard,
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
                    this.fetchMoreSubscriptions( 1);
                    this.fetchMoreLatestSubscriptionsExpire( 1);
                    this.fetchMoreLatestSubscriptionsExpired( 1);

                }
            },
            deep: true,
        },

        countryId: {
            handler(countryId) {
                this.fetchData(this.start_date, this.end_date);
                this.fetchMoreSubscriptions( 1);
                    this.fetchMoreLatestSubscriptionsExpire( 1);
                    this.fetchMoreLatestSubscriptionsExpired( 1);
            },
            deep: true,
        },
    },
    data() {
        return {
            cards: [],
            TrendTotalSubscriptionsPricesData: [],
            TrendTotalSubscriptionsPricesCategories: [],
            statsData: [],
            subscriptions: {
                data: [],
                hasMorePages: true,
                next_page: 1,
            },
            LatestSubscriptionsExpire: {
                data: [],
                hasMorePages: true,
                next_page: 1,
            },
            LatestSubscriptionsExpired: {
                data: [],
                hasMorePages: true,
                next_page: 1,
            },
            hasMorePages: true,
            loading: true,
            error: null,
        };
    },
    async mounted() {
        this.fetchData(this.start_date, this.end_date);
        this.fetchMoreSubscriptions();
        this.fetchMoreLatestSubscriptionsExpire();
        this.fetchMoreLatestSubscriptionsExpired();
    },
    methods: {
        async fetchMoreLatestSubscriptionsExpire(page = null) {

            if (page) {
                this.LatestSubscriptionsExpire.next_page = page;
            }

            const { data, is_more_page, next_page } = await fetchModel('report/latest_subscriptions_expire', {
                start_date: this.start_date, end_date: this.end_date, page: this.LatestSubscriptionsExpire.next_page , country_id : this.countryId
            });

            if (page == 1) {
                this.LatestSubscriptionsExpire.data = [];
            }
            this.LatestSubscriptionsExpire.data = [...this.LatestSubscriptionsExpire.data, ...data];

            this.LatestSubscriptionsExpire.hasMorePages = is_more_page; // Set to `false` when no more data is available
            this.LatestSubscriptionsExpire.next_page = next_page; // Set to `false` when no more data is available


        },
        async fetchMoreLatestSubscriptionsExpired(page = null) {

            if (page) {
                this.LatestSubscriptionsExpired.next_page = page;
            }

            const { data, is_more_page, next_page } = await fetchModel('report/latest_subscriptions_expired', {
                start_date: this.start_date, end_date: this.end_date, page: this.LatestSubscriptionsExpired.next_page , country_id : this.countryId
            });

            if (page == 1) {
                this.LatestSubscriptionsExpired.data = [];
            }
            this.LatestSubscriptionsExpired.data = [...this.LatestSubscriptionsExpired.data, ...data];

            this.LatestSubscriptionsExpired.hasMorePages = is_more_page; // Set to `false` when no more data is available
            this.LatestSubscriptionsExpired.next_page = next_page; // Set to `false` when no more data is available


        },
        async fetchMoreSubscriptions(page = null) {

            if (page) {
                this.subscriptions.next_page = page;
            }

            const { data, is_more_page, next_page } = await fetchModel('report/get_subscriptions', {
                start_date: this.start_date, end_date: this.end_date, page: this.subscriptions.next_page , country_id : this.countryId
            });

            if (page == 1) {
                this.subscriptions.data = [];
            }
            this.subscriptions.data = [...this.subscriptions.data, ...data];

            // this.subscriptions.data = data; // Set to `false` when no more data is available
            this.subscriptions.hasMorePages = is_more_page; // Set to `false` when no more data is available
            this.subscriptions.next_page = next_page; // Set to `false` when no more data is available


        },
        async fetchData(startDate, endDate) {
            this.loading = true;
            this.error = null;

            try {

                const { data } = await fetchReport('subscriptions', {
                    start_date : startDate, end_date : endDate, country_id : this.countryId
                });
                this.cards = data.cardsData || [];

                this.TrendTotalSubscriptionsPricesData = data.TrendTotalSubscriptionsPrices.map(membershipTrend => ({
                    name: membershipTrend.membership.name.ar, // Arabic name of the membership
                    data: membershipTrend.trend_data.map(item => item.aggregate) // Array of aggregate values
                })),

                    this.TrendTotalSubscriptionsPricesCategories = data.TrendTotalSubscriptionsPrices[0] ? data.TrendTotalSubscriptionsPrices[0].trend_data.map(item => item
                        .date) : [],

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
