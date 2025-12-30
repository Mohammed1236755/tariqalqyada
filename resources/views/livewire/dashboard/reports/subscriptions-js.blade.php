@push('js')
    <script>

        // jQuery(document).ready(function() {
        //     Livewire.on('updateSubscriptionCharts', function(data) {
        //         setTimeout(() => {
        //             renderSubscriptionCharts(data);
        //         }, 1000);
        //     });
        // });

        var colors = [
            '#76c7f5',
            '#eb4e3d',
            '#a25bd8',
            '#eff1f7',
            '#f09937'
        ];

        function renderSubscriptionCharts(data = null) {
            console.log(data.TrendTotalSubscriptionsPrices);


            renderCharts([{
                    chartId: 'subscriptions_total_prices_chart',
                    type: 'multi_area',
                    title: 'الحجوزات',
                    showLabels:false,
                    seriesName: 'الحجوزات',
                    data: data.TrendTotalSubscriptionsPrices.map(membershipTrend => ({
                        name: membershipTrend.membership.name.ar, // Arabic name of the membership
                        data: membershipTrend.trend_data.map(item => item.aggregate) // Array of aggregate values
                    })),
                    // data: data.TrendTotalSubscriptionsPrices[0] ? data.TrendTotalSubscriptionsPrices[0].trend_data.map(item => item
                    //     .aggregate) : [],
                    labels: data.TrendTotalSubscriptionsPrices[0] ? data.TrendTotalSubscriptionsPrices[0].trend_data.map(item => item
                        .date) : [],
                    colors: colors,
                    gradientTo: '#F9DD4C'
                },

            ]);


        }
    </script>
@endpush
