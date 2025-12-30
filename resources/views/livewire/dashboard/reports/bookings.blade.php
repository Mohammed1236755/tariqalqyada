<!-- resources/views/livewire/reports/partials/bookings.blade.php -->
@include('livewire.dashboard.reports.dynamic-cards', [
    'cards' => $cardsData,
])



@include('livewire.dynamic-statistics', [
    'chartId' => 'bookings_statistics',
   'tableData' => $bookingsStatistics,
   'moreLink' => route('reports.show',['chart' => 'bookings_statistics'])
])


@include('livewire.dashboard.reports.dynamic-chart', [
    'chartTitle' => 'الحجوزات',
    'chartId' => 'bookings_total_prices_chart',
    // 'show_more' => route('reports.show',['chart' => 'bookings_total_prices_chart'])
])
@include('livewire.dashboard.reports.dynamic-chart', [
    'chartTitle' => 'عدد الحجوزات',
    'chartId' => 'bookings_count_chart',
    // 'show_more' => route('reports.show',['chart' => 'bookings_count_chart'])
])
@include('livewire.dashboard.reports.dynamic-chart', [
    'chartTitle' => 'عدد الحجوزات المكتملة',
    'chartId' => 'bookings_arrived_count_chart',
    'width' => 12
    // 'show_more' => route('reports.show',['chart' => 'bookings_arrived_count_chart'])
])
