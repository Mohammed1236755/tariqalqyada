@include('livewire.dashboard.reports.dynamic-cards', [
    'cards' => $cardsData,
])


@include('livewire.dynamic-statistics', [
    'chartId' => 'subscriptions_statistics',
   'tableData' => $subscriptionsStatistics,
   'moreLink' => route('reports.show',['chart' => 'subscriptions_statistics'])
])


@include('livewire.dashboard.reports.dynamic-chart', [
    'chartTitle' => 'الاشتركات',
    'chartId' => 'subscriptions_total_prices_chart',
    // 'show_more' => route('reports.show',['chart' => 'subscriptions_total_prices_chart'])
])
@include('livewire.dynamic-table', [
   'tableId' => 'latest-subscriptions',
   'tableHeaders' => ['اسم العميل', 'قيمة الاشتراك', 'طريقة الدفع'],
   'tableData' => $this->subscriptions->map(function ($item) {
       return [
           'client' => $item->client ? '<a href="'.route('clients.show', $item->client).'">'.$item->client->name.'</a>' : 'حساب محذوف ('.$item->client_id.')',
           'total' => $item->totalAmount().' ر.س',
           'paymentMethod' => '<span class="paymentTypeImg"><img src="'.$item->paymentMethodImage().'" width="'.$item->paymentImageWidth().'"></span>',
           'rowActions' => [
                ['label' => 'عرض', 'url' => route('subscriptions.show', $item), 'icon' => 'icon-eye'],
            ],
       ];
   })->toArray(),
   'data' => $this->subscriptions,
   'width' => '6',
   'title' => 'أحدث الاشتراكات',
])



@include('livewire.dynamic-table', [
   'tableId' => 'latest-subscriptions-expire',
   'tableHeaders' => ['اسم العميل', 'قيمة الاشتراك', 'عدد الايام للانتهاء'],
   'tableData' => $this->latestSubscriptionsExpire->map(function ($item) {
       return [
           'client' => $item->client ? '<a href="'.route('clients.show', $item->client).'">'.$item->client->name.'</a>' : 'حساب محذوف ('.$item->client_id.')',
           'total' => $item->totalAmount().' ر.س',
           'daysLeft' => $item->daysLeft().' يوم',
           'rowActions' => [
                ['label' => 'عرض', 'url' => route('subscriptions.show', $item), 'icon' => 'icon-eye'],
            ],
       ];
   })->toArray(),
   'data' => $this->latestSubscriptionsExpire,
   'width' => '6',
   'title' => 'العضويات التي شارفت على الانتهاء',
])


@include('livewire.dynamic-table', [
   'tableId' => 'latest-subscriptions-expired',
   'tableHeaders' => ['اسم العميل', 'قيمة الاشتراك', 'تاريخ الانتهاء'],
   'tableData' => $this->latestSubscriptionsExpired->map(function ($item) {
       return [
           'client' => $item->client ? '<a href="'.route('clients.show', $item->client).'">'.$item->client->name.'</a>' : 'حساب محذوف ('.$item->client_id.')',
           'total' => $item->totalAmount().' ر.س',
           'expireDateFormated' => $item->expireDateFormated(),
           'rowActions' => [
                ['label' => 'عرض', 'url' => route('subscriptions.show', $item), 'icon' => 'icon-eye'],
            ],
       ];
   })->toArray(),
   'data' => $this->latestSubscriptionsExpired,
   'width' => '6',
   'title' => 'العضويات المنتهية',
])
