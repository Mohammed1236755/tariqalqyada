@push('js')
    <script>
        // jQuery(document).ready(function() {
        //     Livewire.on('updateClientCharts', function(data) {
        //         setTimeout(() => {
        //             renderClientCharts(data);

        //         }, 1000);
        //     });
        // });

        function renderClientCharts(data = null) {


            renderCharts([{
                    chartId: 'clients_chart',
                    type: 'bar',
                    title: 'العملاء',
                    seriesName: 'العملاء',
                    data: data.trendData ? data.trendData.map(item => item
                        .aggregate) : [],
                    labels: data.trendData ? data.trendData.map(item => item
                        .date) : [],
                    gradientTo: '#F9DD4C',

                },
                {
                    chartId: 'clients_cities_chart',
                    type: 'donut',
                    title: 'اكثر المدن تسجيلاً',
                    seriesName: 'اكثر المدن تسجيلاً',
                    data: data.topCitiesData ? data.topCitiesData.map(item => item
                        .count) : [],
                    labels: data.topCitiesData ? data.topCitiesData.map(item => {
                        // Parse the JSON strings to access Arabic names
                        const country = JSON.parse(item.country_name);
                        const city = JSON.parse(item.city_name);
                        // Return the concatenated string in "country_name : city_name" format
                        return `${country.ar} : ${city.ar}`;
                    }) : [],

                    colors: ['#FF4560']
                },
                // {
                //     chartId: 'clients_genders_chart',
                //     type: 'pie',
                //     title: 'جنس العملاء',
                //     seriesName: 'عدد العملاء',
                //     data: data.genderData ? data.genderData.map(item => item
                //         .count) : [],
                //     labels: data.genderData ? data.genderData.map(item => item
                //         .name) : [],
                //     colors: ['#FF4560']
                // }
            ]);
        }
    </script>
@endpush
