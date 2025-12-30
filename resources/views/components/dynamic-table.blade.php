<div class="col-md-12">
    <div class="card mini-chart-item latest-subscriptions">
        <div class="card-body">
            <div class="top_sub_head">
                <h3 class="mb-4">{{ $title }}</h3>
                @if ($moreLink)
                <a wire__navigate href="{{ $moreLink }}" class="more-arrow">
                    {{__('Show More')}}
                    <i  @if (app()->getLocale() == 'ar') class="icon-arrow-left-2" @else
                        class="icon-arrow-right-2" @endif></i>
                </a>
                @endif
            </div>
            @if (count($tableData))
            <div class="table-responsive">
                <table class="table table-bordered table-hover mb-0">
                    <thead>
                        <tr>
                            @foreach ($tableHeaders as $header)
                            <th>{{ $header }}</th>
                            @endforeach
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tableData as $item)
                        <tr>
                            @foreach ($item as $key => $value)
                            <td>{!! $value !!}</td>
                            @endforeach
                            <td class="text-center">
                                <div class="itemOptinos">
                                    <div class="dropdown">
                                        <a href="javascript:void(0)" class="dropdown-toggle arrow-none"
                                            data-toggle="dropdown" aria-expanded="false">
                                            <i class="mdi mdi-dots-horizontal m-0 text-muted h3"></i>
                                        </a>
                                        <div class="dropdown-menu dropdown-menu-right">
                                            @foreach ($rowActions as $action)
                                            <a wire__navigate href="{{ $action['url']($item) }}"
                                                class="dropdown-item action-icon">
                                                <i class="{{ $action['icon'] }}"></i>
                                                {{ $action['label'] }}
                                            </a>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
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
