<template>
    <div class="dashboard row col-md-12">
      <!-- Cards Section -->
      <CardList :loading="loading" :cards="cards" />





      <ChartCard
            type="bar"
            titleText="العملاء"
            title="العملاء"
            :width="12"
            :loading="loading"
            :seriesData="trendData.map(item => item.aggregate)"
            :categories="trendData.map(item => item.date)"
            :colors="['#560dc4']"
        />

      <!-- <ChartCard
            type="donut"
            titleText="اكثر المدن تسجيلاً"
            title="اكثر المدن تسجيلاً"
            :width="6"
            :loading="loading"
            :seriesData="TopCitisSeriesData"
            :categories="TopCitisCategories"
            :colors="['#FF4560']"
        /> -->

      <!-- Gender Progress Chart -->
      <GenderProgressChart :genderData="genderData" :loading="loading" />
    </div>
  </template>

  <script>
  import { fetchReport } from "@/services/reportService";
  import CardList from "@/components/shared/CardList.vue";
  import GenderProgressChart from "@/components/shared/GenderProgressChart.vue";
  import Loader from "@/components/shared/Loader.vue";
  import ChartCard from "@/components/shared/ChartCard.vue";

  export default {
    components: {
      CardList,
      GenderProgressChart,
      Loader,
      ChartCard,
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
        genderData: [],
        trendData: [],
        TopCitisSeriesData: [],
        TopCitisCategories: [],
        topCitiesData: [],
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
                console.log('this.countryId',this.countryId);

                const { data } = await fetchReport('clients', {
                    start_date : startDate, end_date : endDate, country_id : this.countryId
                });

                this.cards = data.cardsData || [];
                this.genderData = data.genderData || [];
                this.trendData = data.trendData || [];
                // this.topCitiesData = data.topCitiesData || [];

                // this.TopCitisSeriesData= data.topCitiesData.map(item => item.count);

                // this.TopCitisCategories= data.topCitiesData.map(item => {
                //         // Parse the JSON strings to access Arabic names
                //         const country = JSON.parse(item.country_name);
                //         const city = JSON.parse(item.city_name);
                //         // Return the concatenated string in "country_name : city_name" format
                //         return `${country.ar} : ${city.ar}`;
                //     });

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
    .apexcharts-legend-series {
        flex-direction: row-reverse;
    }
</style>
