@php
$unreadMessages = \App\Models\Mongodb\Chat::unreadMessages();
@endphp
<span @if(!$unreadMessages) style="display: none" @endif class="chats_unread_count">
    {{ $unreadMessages }}
</span>