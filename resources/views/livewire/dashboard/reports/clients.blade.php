<!-- resources/views/livewire/reports/partials/clients.blade.php -->

@include('livewire.dashboard.reports.dynamic-cards', [
'cards' => $cardsData,
])



@include('livewire.dashboard.reports.dynamic-chart', [
'chartTitle' => 'العملاء',
'chartId' => 'clients_chart',
'isBackground' => true
// 'show_more' => route('reports.show',['chart' => 'clients_chart'])
])

{{-- @include('livewire.dashboard.reports.dynamic-chart', [
'chartTitle' => 'جنس العملاء',
'chartId' => 'clients_genders_chart',
'show_more' => route('reports.show',['chart' => 'clients_genders_chart'])
]) --}}

@include('livewire.dashboard.reports.dynamic-chart', [
'chartTitle' => 'اكثر المدن تسجيلاً',
'chartId' => 'clients_cities_chart',
// 'show_more' => route('reports.show',['chart' => 'clients_cities_chart'])
])
<div   class="col-md-12">
    <div class="card mini-chart-item latest-subscriptions" style="min-height: auto;">
        <div class="card-body">
            <h3 class="mb-4">جنس العملاء</h3>
            <div class="has-spinner-link " wire:loading.class='loading' wire:target='loadData'  class="gendar-progress-chart">
                @isset($genderData['1'])
                <div class="progress gendarProgress">
                    <div class="progress-bar mensBar" role="progressbar"
                        style="width: {{$genderData['1']['percentage']}}%"
                        aria-valuenow="{{$genderData['1']['percentage']}}" aria-valuemin="0" aria-valuemax="100"></div>
                    <div class="progress-bar womansBar" role="progressbar"
                        style="width: {{$genderData['2']['percentage']}}%"
                        aria-valuenow="{{$genderData['2']['percentage']}}" aria-valuemin="0" aria-valuemax="100"></div>
                    <div class="progress-bar othersBar" role="progressbar"
                        style="width: {{$genderData['3']['percentage']}}%"
                        aria-valuenow="{{$genderData['3']['percentage']}}" aria-valuemin="0" aria-valuemax="100"></div>
                </div>
                <div class="progress_labels">
                    <div class="label_item">
                        <span class="circle mens"></span>
                        <div class="text">
                            رجال
                            {{$genderData['1']['count']}}
                        </div>
                    </div>
                    <div class="label_item">
                        <span class="circle womans"></span>
                        <div class="text">
                            نساء
                            {{$genderData['2']['count']}}
                        </div>
                    </div>
                    <div class="label_item">
                        <span class="circle others"></span>
                        <div class="text">
                            غير معروف
                            {{$genderData['3']['count']}}
                        </div>
                    </div>
                </div>
                @endisset
            </div>
        </div>
    </div>
</div>
