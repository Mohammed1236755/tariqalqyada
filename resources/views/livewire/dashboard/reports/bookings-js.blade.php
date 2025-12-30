@push('js')
<script>
    // jQuery(document).ready(function() {
    //         Livewire.on('updateBookingCharts', function(data) {
    //             setTimeout(() => {
    //                 renderBookingCharts(data);
    //             }, 1000);
    //         });
    //     });


        function renderBookingCharts(data = null) {
            renderCharts([{
                    chartId: 'bookings_total_prices_chart',
                    type: 'bar',
                    showLabels: false,
                    title: 'الحجوزات',
                    seriesName: 'الحجوزات',
                    data: data.trendTotalPricesData ? data.trendTotalPricesData.map(item => item
                        .aggregate) : [],
                    labels: data.trendTotalPricesData ? data.trendTotalPricesData.map(item => item
                        .date) : [],
                    colors: ['#4081ff']
                },
                {
                    chartId: 'bookings_count_chart',
                    type: 'bar',
                    title: 'عدد الحجوزات',
                    seriesName: 'عدد الحجوزات',
                    data: data.trendCountData ? data.trendCountData.map(item => item
                        .aggregate) : [],
                    labels: data.trendCountData ? data.trendCountData.map(item => item
                        .date) : [],
                    colors: ['#eb4e3d']
                },
                {
                    chartId: 'bookings_arrived_count_chart',
                    type: 'bar',
                    title: 'عدد الحجوزات المكتملة',
                    seriesName: 'عدد الحجوزات المكتملة',
                    data: data.trendArrivedCountData ? data.trendArrivedCountData.map(item => item
                        .aggregate) : [],
                    labels: data.trendArrivedCountData ? data.trendArrivedCountData.map(item => item
                        .date) : [],
                    colors: ['#a25bd8']
                },
            ]);


        }
</script>
@endpush
