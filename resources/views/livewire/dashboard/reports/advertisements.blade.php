@include('livewire.dashboard.reports.dynamic-cards', [
    'cards' => $cardsData,
])



@can('view_advertisement')
@include('livewire.dynamic-table', [
    'tableId' => 'latest-advertisements',
    'tableHeaders' => ['الصورة','النوع', 'عدد المشاهدات', 'عدد النقرات', 'حالة العرض'],
    'tableData' => $this->advertisements->map(function ($item) {
            return [
                'client' => [
                    'type' => 'image',
                    'value' =>
                        $item->thumbnail() ??
                        ($item->image() ?? asset('/dashboard_assets/assets/images/default-featured-image.jpg')),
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
                        ($item->image() ?? asset('/dashboard_assets/assets/images/default-featured-image.jpg')),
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



