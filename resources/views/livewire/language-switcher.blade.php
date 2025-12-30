<a href="{{ route('dashboard.lang', ['locale' => app()->getLocale() === 'en' ? 'ar' : 'en']) }}" class="kt-notification__item" id="language-toggle">
    <div class="kt-notification__item-icon">
        
        @if(app()->getLocale() === 'en')
            <i class="icon-language-circle"></i>
        @else
            <i class="icon-language-circle"></i>
        @endif
    </div>
    <div class="kt-notification__item-details">
        <div class="kt-notification__item-title kt-font-bold">
            {{ app()->getLocale() === 'en' ? 'العربية' : 'English' }}
        </div>
    </div>
</a>