@include('livewire.dashboard.reports.dynamic-cards', [
    'cards' => $cardsData,
])


@can('view_rating')
    @include('livewire.dashboard.reports.dynamic-chart', [
        'chartTitle' => 'التقييمات',
        'chartId' => 'ratings_chart',
        'width' => '12',
    ])
@endcan



@can('view_place')
@include('livewire.dynamic-table', [
    'tableId' => 'latest-places',
    'tableHeaders' => ['الصورة','الكائن', 'عدد التقييمات','التقييم'],
    'tableData' => $this->places->map(function ($item) {
            return [
                'client' => [
                    'type' => 'image',
                    'value' =>
                        $item->thumbnail() ??
                        ($item->image() ?? asset('/dashboard_assets/assets/images/default-featured-image.jpg')),
                ],
                'name' => $item->name,
                'ratings_count' => to_fixed($item->ratings_count),
                'rating' => '<span class="d-flex align-items-center gap-05"><span wire:ignore class="rate-yo" data-value="'.($item->avg_stars ? round(truncatedNumber($item->avg_stars ?? 0),1) : 0) .'"></span>
                                                            <span>
                                                                ( '. ($item->avg_stars ? round(truncatedNumber($item->avg_stars ?? 0),1) : 0) .' )
                                                            </span></span>',


            ];
        })->toArray(),
    'data' => $this->places,
    'width' => '6',
    'showAction' => false,
    'title' => 'الكائنات الاكثر تقييماً',
])
@endcan
@can('view_rating')
@include('livewire.dynamic-table', [
    'tableId' => 'mast-client-ratings',
    'tableHeaders' => ['الصورة','العميل','عدد التقييمات'],
    'tableData' => $this->clientsMustRating->map(function ($item) {
            return [
                'client' => [
                    'type' => 'image',
                    'value' =>
                        $item->thumbnail() ??
                        ($item->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png')),
                ],
                'name' => ($item->isVerified()
                ? '<img alt="user" src="'. asset('/dashboard_assets/assets/images/user/verify.png') .'"
                        width="20" data-toggle="tooltip" data-placement="top"
                        title="" data-original-title="مستخدم موثوق"> '
                : '') . $item->name,

                'ratings_count' => to_fixed($item->ratings_count),

            ];
        })->toArray(),
    'data' => $this->clientsMustRating,
    'width' => '6',
    'showAction' => false,
    'title' => 'المستخدمين الأكثر تقييما',
])
@endcan


{{-- @can('view_rating')
@include('livewire.dynamic-table', [
    'tableId' => 'latest-advertisements',
    'tableHeaders' => ['الصورة','النوع', 'عدد المشاهدات', 'عدد النقرات', 'حالة العرض'],
    'tableData' => $this->advertisements->map(function ($item) {
            return [
                'client' => [
                    'type' => 'image',
                    'value' =>
                        $item->thumbnail() ??
                        ($item->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png')),
                ],
                'tyoe' => $item->type == 'bannar'
                    ? '<span class="badge badge-success">{{__('Banner')}}</span>'
                    : '<span class="badge badge-info">{{__('Popup')}}</span>',
                'seens_count' => to_fixed($item->seens_count),
                'clicks_count' => to_fixed($item->clicks_count),
                'visible' => $item->visible
                    ? '<span class="badge badge-success">{{__('Active')}}</span>'
                    : '<span class="badge badge-danger">{{__('Inactive')}}</span>',
            ];
        })->toArray(),
    'data' => $this->advertisements,
    'width' => '6',
    'showAction' => false,
    'title' => 'أحدث الإعلانات',
])
@endcan --}}


{{-- @can('view_advertisement')
@include('livewire.dynamic-table', [
    'tableId' => 'latest-advertisements',
    'tableHeaders' => ['الصورة','النوع', 'عدد المشاهدات', 'عدد النقرات', 'حالة العرض'],
    'tableData' => $this->advertisements->map(function ($item) {
            return [
                'client' => [
                    'type' => 'image',
                    'value' =>
                        $item->thumbnail() ??
                        ($item->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png')),
                ],
                'tyoe' => $item->type == 'bannar'
                    ? '<span class="badge badge-success">{{__('Banner')}}</span>'
                    : '<span class="badge badge-info">{{__('Popup')}}</span>',
                'seens_count' => to_fixed($item->seens_count),
                'clicks_count' => to_fixed($item->clicks_count),
                'visible' => $item->visible
                    ? '<span class="badge badge-success">{{__('Active')}}</span>'
                    : '<span class="badge badge-danger">{{__('Inactive')}}</span>',
            ];
        })->toArray(),
    'data' => $this->advertisements,
    'width' => '6',
    'showAction' => false,
    'title' => 'أحدث الإعلانات',
])
@endcan



@can('view_status')
@include('livewire.dynamic-table', [
    'tableId' => 'latest-status',
    'tableHeaders' => ['الصورة', 'عدد المشاهدات', 'عدد النقرات', 'حالة العرض'],
    'tableData' => $this->status->map(function ($item) {
            return [
                'client' => [
                    'type' => 'image',
                    'value' =>
                        $item->thumbnail() ??
                        ($item->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png')),
                ],
                'seens_count' => to_fixed($item->seens_count),
                'clicks_count' => to_fixed($item->clicks_count),
                'visible' => $item->visible
                    ? '<span class="badge badge-success">{{__('Active')}}</span>'
                    : '<span class="badge badge-danger">{{__('Inactive')}}</span>',
            ];
        })->toArray(),
    'data' => $this->status,
    'width' => '6',
    'showAction' => false,
    'title' => 'أحدث الحالات',
])
@endcan


 --}}
