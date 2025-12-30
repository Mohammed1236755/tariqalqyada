<div class="kt-grid__item kt-grid__item--fluid kt-grid kt-grid--hor">
    <div class="kt-subheader   kt-grid__item" id="kt_subheader">
        <div class="kt-subheader__main">
            <h3 class="kt-subheader__title">{{__('Dashboard ')}}</h3>
            <span class="kt-subheader__separator kt-hidden"></span>
            <div class="kt-subheader__breadcrumbs">
                <a wire__navigate href="{{ route('dashboard') }}" class="kt-subheader__breadcrumbs-home">
                    <i class="icon-home"></i>
                    {{__('Home ')}}
                </a>
                <a wire__navigate href="{{ route('bookings.index') }}" class="kt-subheader__breadcrumbs-home">
                    <i class="icon-note-favorite"></i>
                    <span>{{__('Bookings')}}</span>
                </a>

                <span class="kt-subheader__breadcrumbs-separator"></span>
                <a href="#" class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                    {{__('Reservations - Calender')}}
                </a>
            </div>
        </div>
    </div>
    <!-- begin:: Content -->
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <!--Begin::Dashboard 1-->
        <!--Begin::Section-->
 <!--begin::Portlet-->
 <div class="kt-portlet">
    <div class="kt-portlet__head">
        <div class="kt-portlet__head-label">
            <h3 class="kt-portlet__head-title">
                <div class="back_wrapper">
                    <a wire__navigate href="{{ route('bookings.index') }}" class="backIcon">
                        <i class="fi-rr-angle-right"></i>
                    </a>
                    <span>
                        {{__('Reservations - Calender')}}
                    </span>
               </div>
            </h3>
        </div>
        <div wire:ignore="" class="kt-portlet__head-toolbar">
            <div class="btn-group" role="group">
                <div style="min-width: 160px;">

                    <div wire:ignore.self class="form-group  mb-0">
                        <select
                            name="type_select" class="form-control itemCountSelect width-auto"
                            id="type">
                            <option value="0">{{__('Select By Service')}}</option>
                            @foreach ($services as $item)
                            <option @selected($type == 'service' && $item->id == $service->id) value="{{$item->id}}">
                                {{$item->name}}
                            </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

        </div>


    </div>
    <div class="kt-portlet__body">
        <div class="row">
            <div wire:ignore class="col-md-12">
                <div id="kt_calendar"></div>
            </div>
        </div>
    </div>
</div>
    </div>






</div>
@push('js')
    <script src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

    <script>
        initItemCountSelect2();
        setInterval(() => {
            // Find the element with class .fc-license-message
            const licenseMessage = document.querySelector('.fc-license-message');

            // If the element exists, remove it
            if (licenseMessage) {
                licenseMessage.remove();
            }
        }, 1000);
    </script>
@endpush
@push('css')
<style>
    :root{

        --fc-event-text-color: #134fa2;
    }
    a.fc-h-event .fc-event-main{
        color: #fff !important;
        font-size: 1rem;
    }
a.fc-event:not([tabindex]):not(.fc-h-event):not(.fc-daygrid-dot-event){

    font-size: 0.8rem;

    color: #fff !important;

}
.fc-timegrid-col a.fc-event:not([tabindex]):not(.fc-h-event){

    font-size: 1rem;

    color: #fff !important;

}
.fc-timegrid-event .fc-event-main{
    color: #fff !important;

}
.fc .fc-button-group > .fc-button:last-child {
    border-top-left-radius: 10px;
    border-bottom-left-radius: 10px;
}

.fc .fc-button-group > .fc-button:first-child {
    border-top-right-radius: 10px;
    border-bottom-right-radius: 10px;
}

.fc .fc-button {
    height: 40px;
    display: flex;
    align-items: center;
    padding: 0.4em 1em
}

.fc-today-button {
    display: none !important;
}
.fc-bg-event{
    background-color: rgba(57, 213, 173, .1);
}

.fc .fc-button-primary {
    background: #f5f7f9;
    border: 1px solid #ebedf2;
    color: #000;
}

.fc .fc-button-primary:not(:disabled).fc-button-active,
.fc .fc-button-primary:not(:disabled):active,
.fc .fc-button-primary:hover {
    background-color: var(--globalColor);
    border-color: var(--globalColor);
}

.fc .fc-button-primary:disabled {
    color: #212529;
    background-color: #e1e1ef;
    border-color: #e1e1ef;
}
.fc .fc-button .fc-icon {
    font-size: 12px;
}
.fc .fc-col-header-cell-cushion {
    padding: 15px 5px;
    font-size: 12px;
}
.fc-theme-standard td, .fc-theme-standard th {
    border: 1px solid #ebedf3;
}

.fc .fc-cell-shaded, .fc .fc-day-disabled {
    background: #f5f7f9;
}

.fc .fc-multimonth {
    border: 1px solid #eceef4;
    border-radius: 8px;
}

.fc .fc-multimonth-title {
    font-size: 15px;
}

.fc .fc-multimonth-multicol .fc-daygrid-more-link {
    border: 1px solid var(--globalColor);
}
.fc .fc-popover-header {
    padding: 10px 5px;
}

.fc .fc-popover {
    box-shadow: rgba(0, 0, 0, 0.15) 0px 2px 6px;
    position: absolute;
    z-index: 9999;
    max-height: 350px;
    overflow: scroll;
    border-radius: 10px;
}

.fc-theme-standard .fc-popover-header {
    background: #f5f7f9;
}

.fc-theme-standard .fc-popover {
    border: 1px solid #eaecf2;
}

.fc-h-event {
    background-color: var(--globalColor);
    border: 1px solid var(--globalColor);
}

.fc-daygrid-block-event .fc-event-time, .fc-daygrid-block-event .fc-event-title {
    padding: 5px;
    color: #000;
}

.fc .fc-multimonth-multicol .fc-daygrid-more-link {
    white-space: break-spaces;
}

.fc .fc-button-primary:not(:disabled).fc-button-active:focus, .fc .fc-button-primary:not(:disabled):active:focus {
    box-shadow: none;
}

.fc-event-title, .fc-event-time {
  white-space: normal; /* Allow text to wrap */
  overflow: visible;   /* Prevent text cut-off */
  display: block;      /* Ensure full display */
}

.fc .fc-timegrid-slot {
    height: 2.5em;

}

.fc-timegrid-event-harness {
    height: 30px;
}

.fc-direction-rtl .fc-daygrid-event .fc-event-time {
    white-space: nowrap;
    margin-left: 8px;
}
.fc-daygrid-dot-event .fc-event-title {
    text-align: right;
    font-weight: 500;
    font-size: 11px
}

.fc-daygrid-block-event .fc-event-time, .fc-daygrid-block-event .fc-event-title {
    font-weight: 500;
    font-size: 11px
}

@media(max-width: 576px) {
    .fc .fc-toolbar-title {
        font-size: 12px;
        margin-right: 8px;
    }

    .fc .fc-daygrid-more-link {
        white-space: pre-wrap;
    }
}



@if($service && $service->time_type == \App\Models\Service::HOUR)
.fc-daygrid-day:has(.fc-daygrid-event-harness.fc-daygrid-event-harness-abs) {
  background-color: rgba(57, 213, 173, .1);

}
@endif

</style>
@endpush

@push('js')


<script>
"use strict";

var KTCalendarBackgroundEvents = function() {

    return {
        //main function to initiate the module
        init: function() {
            var todayDate = moment().startOf('day');
            var YM = todayDate.format('YYYY-MM');
            var YESTERDAY = todayDate.clone().subtract(1, 'day').format('YYYY-MM-DD');
            var TODAY = todayDate.format('YYYY-MM-DD');
            var TOMORROW = todayDate.clone().add(1, 'day').format('YYYY-MM-DD');
            // Define colors
            // var green = KTUtil.getCssVariableValue('--bs-active-success');
            // var red = KTUtil.getCssVariableValue('--bs-active-danger');



            var calendarEl = document.getElementById('kt_calendar');
            window.calendar = new FullCalendar.Calendar(calendarEl, {
                buttonText: {
                    today: '{{__("Today")}}'
                },
                dayHeaderContent: function(arg) {
                    return arg.view.calendar.formatDate(arg.date, { weekday: 'long' }); // Ensures full day name
                },
                allDayText: '{{__("All Today")}}',
                dayMaxEventRows: true,
                moreLinkContent: function(arg) {
                    console.log(arg , arg.view.calendar.currentData.eventStore.defs);
                    /* .calendar.currentData.eventStore */
                    // Access the eventStore defs
                    const eventDefs = Object.values(arg.view.calendar.currentData.eventStore.defs);
                    let num = arg.num;

                    // Get the last event definition
                    const lastEvent = eventDefs[eventDefs.length - 1];
                    if(lastEvent.extendedProps?.count > 0){
                        num = num -1 + lastEvent.extendedProps?.count;
                        // Log the last event to check it
                        console.log('Last Event:', lastEvent,num);
                    }

                    return '+' + num + ' {{__('More')}}';
                },
                headerToolbar: {
                    left: 'prev,next today',
                    center: 'title',
                    right: 'multiMonthYear,dayGridMonth,timeGridWeek,timeGridDay'
                },
                firstDay: 7,
                initialView: 'dayGridMonth',
                themeSystem: 'bootstrap',
                slotDuration: {
                    minutes: "{{$service ? $service->period_time : 60}}",
                },
                locale: '{{ app()->getLocale() }}',
                direction: '{{ app()->getLocale() == 'ar' ? 'rtl' : 'ltr' }}',
                views: {
                    multiMonthYear: { buttonText: '{{__("Year")}}' },
                    dayGridMonth: { buttonText: '{{__("Month")}}' },
                    timeGridWeek: { buttonText: '{{__("Week")}}' },
                    timeGridDay: { buttonText: '{{__("Day")}}' }
                },
                eventDidMount: function (info) {

                    console.log('Mounted Event:', info.event.extendedProps);

                    let parent = info.el.closest('.fc-daygrid-day');
                    if (info.event.extendedProps.isFree) {
                        if(parent){
                            parent.style.background = 'rgba(57, 213, 173, .1)';
                        }
                        info.el.style.background = 'transparent';
                        info.el.style.borderColor = 'transparent';


                    }else{

                        if (info.event.extendedProps.background && parent) {
                            parent.style.background = info.event.extendedProps.background;
                            parent.style.borderColor = info.event.extendedProps.background;
                        }
                    }



                },
                datesSet: function (info) {
                    console.log(info.startStr)
                     /* @this.setDate(info.startStr) */



                },
                events: [

                @php
                    $colors = [
                       'primary' => 'rgba(74, 76, 164, 0.1)',
                        'success' => 'rgba(57, 213, 173, 0.1)',
                        'warning' => 'rgba(252, 199, 57, 0.1)',
                        'info' => 'rgba(64, 129, 255, 0.1)',

                    ];


                    @endphp
                @foreach ($bookings as $booking)
                        @php
                        // Get random color key
                    $randomKey = array_rand($colors);

                    // Get the color value
                    $randomColor = $colors[$randomKey];

                    // Unset the random color from the array
                        @endphp

                    {

                        @if ($type == 'service')
                        title: '{{$booking->client ? $booking->client->name : "عميل غير موجود"}}  {{$service->time_type == \App\Models\Service::HOUR ? " - " . Carbon\Carbon::parse($booking->start_date)->locale("en")->translatedFormat("h:i A") . " - " . Carbon\Carbon::parse($booking->end_date)->locale("en")->translatedFormat("h:i A") : ""}} ',
                        @else
                        title: '{{$booking->service ? $booking->service->name : "خدمة غير موجود"}}  {{$booking->service->time_type == \App\Models\Service::HOUR ? " - " . Carbon\Carbon::parse($booking->start_date)->locale("en")->translatedFormat("h:i A") . " - " . Carbon\Carbon::parse($booking->end_date)->locale("en")->translatedFormat("h:i A") : Carbon\Carbon::parse($booking->end_date)->locale("en")->translatedFormat("m-d") . " - " .Carbon\Carbon::parse($booking->start_date)->locale("en")->translatedFormat("m-d")}} ',
                        @endif
                        url: "{{route('bookings.show',$booking)}}",
                        @if ($type == 'service')
                        start: '{{$service->time_type == \App\Models\Service::HOUR ? $booking->start_date : Carbon\Carbon::parse($booking->start_date)->locale("en")->translatedFormat("Y-m-d")}}',
                        end: '{{$service->time_type == \App\Models\Service::HOUR ? $booking->end_date : Carbon\Carbon::parse($booking->end_date)->addDay()->locale("en")->translatedFormat("Y-m-d")}}',
                        @else
                        end: '{{$booking->service->time_type == \App\Models\Service::HOUR ? $booking->end_date : Carbon\Carbon::parse($booking->end_date)->addDay()->locale("en")->translatedFormat("Y-m-d")}}',
                        start: '{{$booking->service->time_type == \App\Models\Service::HOUR ? $booking->start_date : Carbon\Carbon::parse($booking->start_date)->locale("en")->translatedFormat("Y-m-d")}}',
                        @endif

                        background: "{{$randomColor}}"
                    },
                @endforeach

                @foreach ($have_more as $date => $count)

                    @php
                            // Get random color key
                        $randomKey = array_rand($colors);

                        // Get the color value
                        $randomColor = $colors[$randomKey];

                        // Unset the random color from the array
                    @endphp

                        {

                            title: '{{__("There Are")}} {{$count}} {{__("Other Bookings")}}',
                            count: {{$count}},
                            url: "{!! route('bookings.index', [
                                'start_date' => \Carbon\Carbon::parse($date)->locale('en')->translatedFormat('Y-m-d'),
                                'end_date' => \Carbon\Carbon::parse($date)->addDay()->locale('en')->translatedFormat('Y-m-d')
                            ]) !!}",
                            @if ($type == 'service')
                            start: '{{$service->time_type == \App\Models\Service::HOUR ? $date : Carbon\Carbon::parse($date)->locale("en")->translatedFormat("Y-m-d")}}',
                            end: '{{$service->time_type == \App\Models\Service::HOUR ? $date : Carbon\Carbon::parse($date)->addDay()->locale("en")->translatedFormat("Y-m-d")}}',
                            @else
                            end: '{{Carbon\Carbon::parse($date)->addDay()->locale("en")->translatedFormat("Y-m-d")}}',
                            start: '{{Carbon\Carbon::parse($date)->locale("en")->translatedFormat("Y-m-d")}}',
                            @endif

                            background: "{{$randomColor}}"
                        },
                @endforeach

                @if ($type == 'service')
                    @if ($service->time_type == \App\Models\Service::HOUR)

                        @foreach ($service->availableDates() as $date)

                            @php
                                $start_date = date('Y-m-d 00:00:00', strtotime($date));
                                $end_date = date('Y-m-d 23:59:59', strtotime($date));

                            @endphp
                            @if (!$bookings->whereBetween('start_date',[
                                    $start_date,
                                    $end_date
                                ])->count())

                                {
                                    title: '{{__("Available")}}',
                                    start: '{{$date}}',
                                    groupId: 'availableForMeeting',
                                    background: "#fff",
                                    isFree: true

                                },
                            @endif
                        @endforeach
                    @else
                    @foreach ($service->availableDates() as $date)
                        @php
                            $date = Carbon\Carbon::parse($date); // Start time
                        @endphp
                        @if (!$bookings->where(function ($query) use ($date) {
                                // Check for overlaps with existing bookings
                                $query->where(function ($query) use ($date) {
                                    $query->where('start_date', $date->toDateString())
                                        ->orWhere('end_date', $date->toDateString())
                                        ->orWhere(function ($query) use ($date) {
                                            // Check if the existing booking covers the entire requested range
                                            $query->where('start_date', '<=', $date->toDateString())
                                                ->Where('end_date', '>=', $date->toDateString());
                                        });
                                });
                            })->count())

                            {
                                title: '{{__("Available")}}',
                                start: '{{$date->toDateString()}}',
                                groupId: 'availableForMeeting',
                                background: "#fff",
                                isFree: true

                            },
                        @endif
                        @endforeach
                    @endif
                @endif
			    ]
            });
            calendar.render();


        }
    };
}();

jQuery(document).ready(function() {
    KTCalendarBackgroundEvents.init();
});


 $('#type').on('change', function(e) {

    @this.goToService(e.target.value);
 });


 jQuery(document).ready(function() {

    Livewire.on('serviceChanged', (data) => {
        /* serviceId = data.serviceId; */
        /* console.log('serviceChanged ',data.uri) */
        window.location.href = data.uri;


    });

});


</script>

@endpush
