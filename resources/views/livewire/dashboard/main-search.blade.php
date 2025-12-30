<div class="search-item-main">
    <label wire:ignore.self class="label">
        <div class="icon-search">
            <i class="icon-search-normal"></i>
        </div>
        <span class="typing-placeholder">
           {{__('Search for (clients, reservations)')}}
        </span>
        <input wire:model.live.debounce.250ms='search_bar' type="text" class="search_bar" placeholder="" />
        <div wire:ignore.self>
            <div class="item-search-results" wire:loading.class='loading'>
                @if ($searchResults)
                    <ul>
                        @forelse ($searchResults->groupByType() as $type => $modelSearchResults)
                        <li>
                            <span class="search_label">{{ __($type) }}</span>
                            <ul>
                                @foreach($modelSearchResults as $searchResult)
                                <li>
                                    <a href="{{ $searchResult->url }}"> 
                                        <span class="search_icon">
                                            @if ($type == 'Clients')
                                                <i class="icon-profile-2user"></i>
                                            @endif

                                            @if ($type == 'Bookings')
                                                <i class="icon-calendar-tick"></i>
                                            @endif

                                            @if ($type == 'Subscriptions')
                                                <i class="icon-card"></i>
                                            @endif

                                            @if ($type == 'Orders')
                                                <i class="icon-box"></i>
                                            @endif
                                        </span>
                                        {{ $searchResult->title }}     
                                    </a>
                                </li>
                                @endforeach
                            </ul>
                        </li>
                        @empty
                        <div class="no-search-result">
                            <span class="search_label">{{__('No Search Results')}}</span>
                        </div>
                        @endforelse
                    </ul>
                    @else 
                    <div class="no-search-result">
                        <span class="search_label">{{__('No Search Results')}}</span>
                    </div>
                @endif
            </div>
        </div>
        <div class="shortcut">cmd + k</div>
    </label>
</div>