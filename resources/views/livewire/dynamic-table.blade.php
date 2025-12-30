<div id="{{ isset($tableId) ? $tableId : '' }}" class="col-md-{{ $width ?? '12' }} page-break-before full-in-print">
    <div class="card mini-chart-item latest-subscriptions">
        <div class="card-body">
            <div class="top_sub_head">
                <h3 class="mb-4">{{ $title }}</h3>
                @isset($moreLink)
                    <a wire__navigate href="{{ $moreLink }}" class="more-arrow no-print">
                        {{__('Show More')}}
                        <i class="icon-arrow-left-2"></i>
                    </a>
                @endisset
            </div>
            @if (count($tableData))
                <div class="table-responsive">
                    <table class="table table-bordered table-hover mb-0">
                        <thead>
                            <tr>
                                @foreach ($tableHeaders as $header)
                                    <th>{{ $header }}</th>
                                @endforeach
                                @isset($showAction)
                                @if ($showAction)
                                <th class="no-print">{{__('Actions')}}</th>
                                @endif
                                @else
                                <th class="no-print">{{__('Actions')}}</th>
                                @endisset
                            </tr>
                        </thead>
                        <tbody>
                            @foreach ($tableData as $item)
                                <tr>
                                    @foreach ($item as $key => $value)
                                        @if ($key != 'rowActions' && is_array($value))
                                           @if ($value['type'] == 'image')

                                            @switch($value['type'])
                                                @case('image')
                                                    <td>
                                                        <div class="cursor-move-wrapper">
                                                            <span>
                                                                <img src="{{$value['value']}}"
                                                                    class="user-image-circle mini with-shadow">
                                                            </span>
                                                        </div>
                                                    </td>
                                                    @break


                                                @default

                                            @endswitch
                                           @endif
                                        @else

                                            @if ($key != 'rowActions')
                                                <td>{!! $value !!}</td>
                                            @else
                                                <td class="text-center no-print">
                                                    <div class="itemOptinos">
                                                        <div class="dropdown">
                                                            <a href="javascript:void(0)" class="dropdown-toggle arrow-none"
                                                                data-toggle="dropdown" aria-expanded="false">
                                                                <i class="mdi mdi-dots-horizontal m-0 text-muted h3"></i>
                                                            </a>
                                                            <div class="dropdown-menu dropdown-menu-right">
                                                                @foreach ($value as $action)
                                                                    <a wire__navigate href="{{ $action['url'] }}"
                                                                        class="dropdown-item action-icon">
                                                                        <i class="{{ $action['icon'] }}"></i>
                                                                        {{ $action['label'] }}
                                                                    </a>
                                                                @endforeach
                                                            </div>
                                                        </div>
                                                    </div>
                                                </td>
                                            @endif
                                        @endif
                                    @endforeach
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @isset($data)
                        @if ($data->hasMorePages())
                            <div id="{{ isset($tableId) ? $tableId .'-loading' : '' }}" wire:loading.class="loading" wire:target="loadMore" class="text-center py-4">
                               جاري التحميل
                            </div>
                        @endif
                    @endisset
                </div>
            @else
                <div class="col-md-12 note note-info">
                    <div class="alert-danger custom">
                        <span class="fi-rr-info ml-2"></span>
                        {{__('No Information Available')}}
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>


<script>
    document.addEventListener('DOMContentLoaded', () => {
        const container = document.querySelector('#{{ $tableId }} .latest-subscriptions');

        container.addEventListener('scroll', () => {
            var isLoading = document.querySelector('#{{ $tableId }}-loading');
            if (!isLoading) return;

            const scrollHeight = container.scrollHeight;
            const scrollTop = container.scrollTop;
            const offsetHeight = container.offsetHeight;

            if (scrollTop + offsetHeight >= scrollHeight - 10) { // Threshold of 10px
                // isLoading = true;
                console.log('loding {{$tableId}}');

                @this.loadMore();

                // Livewire.emit("loadMoreSubscriptions-{{ $tableId }}");
                // Livewire.hook('message.processed', () => {
                //     isLoading = false;
                // });
            }
        });
    });
</script>
