@push('js')
    <script>

        // jQuery(document).ready(function() {
        //     Livewire.on('updateOrdersCharts', function(data) {
        //         setTimeout(() => {
        //             renderOrderCharts(data);
        //         }, 1000);
        //     });
        // });


        function renderOrderCharts(data = null) {
            renderCharts([{
                    chartId: 'orders_total_prices_chart',
                    type: 'bar',
                    title: 'الطلبات',
                    showLabels: false,
                    seriesName: 'الطلبات',
                    data: data.trendTotalPricesData ? data.trendTotalPricesData.map(item => item
                        .aggregate) : [],
                    labels: data.trendTotalPricesData ? data.trendTotalPricesData.map(item => item
                        .date) : [],
                    colors: ['#507ff7']
                },
                {
                    chartId: 'orders_count_chart',
                    type: 'bar',
                    title: 'عدد الطلبات',
                    seriesName: 'عدد الطلبات',
                    data: data.trendCountData ? data.trendCountData.map(item => item
                        .aggregate) : [],
                    labels: data.trendCountData ? data.trendCountData.map(item => item
                        .date) : [],
                    colors: ['#f09937']
                },
                {
                    chartId: 'orders_delivered_count_chart',
                    type: 'bar',
                    title: 'عدد الطلبات المكتملة',
                    seriesName: 'عدد الطلبات المكتملة',
                    data: data.trendDeliveredCountData ? data.trendDeliveredCountData.map(item => item
                        .aggregate) : [],
                    labels: data.trendDeliveredCountData ? data.trendDeliveredCountData.map(item => item
                        .date) : [],
                    colors: ['#76c7f5']
                },
            ]);


        }
    </script>
@endpush
