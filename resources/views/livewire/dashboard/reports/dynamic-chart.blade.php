<!-- resources/views/livewire/reports/partials/dynamic-chart.blade.php -->

<div  class="col-md-{{$width ?? '6'}} page-break-before full-in-print">
    <div class="card mini-chart-item latest-subscriptions {{isset($isBackground) && $isBackground ? 'chart-bg-transparent' : ''}}">
        <div class="card-body pl-0  has-spinner-link " wire:loading.class='loading' wire:target='loadData' >
            <div class="top_sub_head">
                <!-- Dynamic title for the chart -->
                <h3 class="mb-4" >{{ $chartTitle ?? 'Default Title' }} : <span id="label-{{$chartId}}"></span></h3>
                @isset($show_more)

                <a wire__navigate href="{{ $show_more ?? '#' }}" class="more-arrow">
                    {{__('Show More')}}
                    <i class="icon-arrow-left-2"></i>
                </a>
                @endisset
            </div>
            <!-- Dynamic ID for the chart container -->
            <div id="{{ $chartId ?? 'dynamic_chart' }}"  class=" " style="width: 100%;margin: 0;padding: 0; ">

            </div>
        </div>
    </div>
</div>
