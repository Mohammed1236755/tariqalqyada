<div wire:ignore.self class="kt-header__topbar-item dropdown">
    <div class="kt-header__topbar-wrapper  dropdown-toggle NotificationBellBtn NotificationBill" data-toggle="dropdown"
        data-offset="30px,0px" aria-expanded="true">
        <span class="kt-header__topbar-icon kt-pulse kt-pulse--brand">
            <span class="btn NotificationCount">
                {{ notificationCount() }}
            </span>
            <img src="{{ asset('/dashboard_assets/assets/images/icons/Notification.svg?version=1') }}" alt="" width="20">
            <span class="kt-pulse__ring"></span>
        </span>
    </div>
    <div wire:ignore.self
        class="dropdown-menu dropdown-menu-fit dropdown-menu-right dropdown-menu-anim dropdown-menu-lg dropdown-menu-notification">
        <form>
            <div class="dropdown-notification-wrapper">
                <div class="kt-notification kt-aside-menu kt-custom-notification NotificationItems"
                    style="height: 300px!important; background: #fff;" data-height="300" data-mobile-height="200">
                    @if (isset($notifications) && count($notifications))
                    @foreach ($notifications as $notification)
                    @if (notificationRoute($notification))
                    <a @if (isset($notification->data['file_path']) && $notification->data['file_path'])
                        wire:click='markAsReadAndDownloadFile({{ $notification }})'
                        @else
                        wire:click='markAsRead({{ $notification }})'
                        @endif
                        onclick="setTimeout(() => { location.href = '{{ notificationRoute($notification) }}' }, 300);"
                        class="kt-notification__item">
                        <div class="kt-notification__item-icon">

                            <span class="notifi_icon">
                                @if(isset($notification->data['icon']) && filter_var($notification->data['icon'], FILTER_VALIDATE_URL))
                                <img src="{{$notification->data['icon']}}">
                                @else
                                <i class="{{$notification->data['icon']}}"></i>
                                @endif
                            </span>
                        </div>
                        <div class="kt-notification__item-details">
                            <div class="kt-notification__item-title">
                                {{$notification->data['text']}}
                            </div>
                            <div class="kt-notification__item-time">
                                {{ $notification->created_at->diffForHumans() }}
                            </div>
                        </div>
                    </a>
                    @endif
                    @endforeach
                    @else
                    <span class="no-notification">
                       {{__('No Notifications')}}
                    </span>
                    @endif
                    @if ($showLoader)
                    <div class="spinner-border" role="status">
                        <span class="sr-only">{{__('Loading')}}</span>
                    </div>
                    @endif
                </div>
                <div class="AjaxLoad2">
                    <div class="kt-loader kt-loader--brand"></div>
                </div>
                <a wire__navigate href="{{ route('notifications.index') }}" class="more-notificatons">
                   {{__('View All')}}
                </a>
            </div>
        </form>
    </div>
</div>
@push('js')
<audio id="PlAyAuDiO" src="/dashboard_assets/assets/sound/notification-new.mp3" autostart="false"></audio>
<script>
    $('.NotificationItems').scroll(function() {
        if (this.offsetHeight + this.scrollTop >= this.scrollHeight) {

            @this.set('showLoader', true);

            setTimeout(() => {
                @this.loadMore()
            }, 500);
        }
    });

    function renderNotifications()
    {
        var sound = document.getElementById("PlAyAuDiO");
        sound.play();
    }

    Livewire.on('sound', (event) => {
        renderNotifications();
    });
</script>


<script>
    // Dark Mode
// const btn = document.querySelector("#dark-theme-toggle");
var btnIcon = document.querySelector(".toggle-theme i");

// const currentTheme = localStorage.getItem("theme");

@if (session()->has('dark_mode_enabled_flag'))
    document.body.classList.add("dark-theme");
    if (btnIcon) {
        btnIcon.classList.toggle("fi-rr-opacity");
    }
@endif

</script>
@endpush
