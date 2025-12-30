<div>
    <div class="kt-content  kt-grid__item kt-grid__item--fluid" id="kt_content">
        <div class="kt-subheader   kt-grid__item" id="kt_subheader">
            <div class="kt-subheader__main">
                <h3 class="kt-subheader__title">{{__('Dashboard ')}}</h3>
                <span class="kt-subheader__separator kt-hidden"></span>
                <div class="kt-subheader__breadcrumbs">
                    <a wire__navigate href="/dashboard" class="kt-subheader__breadcrumbs-home">
                        <i class="icon-home"></i>
                        {{__('Home ')}}
                    </a>
                    <span class="kt-subheader__breadcrumbs-separator"></span>
                    <a wire:ignore href="#"
                        class="kt-subheader__breadcrumbs-link kt-subheader__breadcrumbs-link--active">
                        {{__('Chats')}}
                    </a>
                </div>
            </div>
        </div>
        <div class="kt-portlet">
            <div class="kt-portlet__head">
                <div class="kt-portlet__head-label">
                    <h3 class="kt-portlet__head-title">
                        <div class="back_wrapper">
                            <span>
                                {{__('Chats')}}
                            </span>
                        </div>
                    </h3>
                </div>
                <div class="kt-portlet__head-toolbar">
                    @can('create_chat')
                    <div class="kt-portlet__head-actions">
                        <a href="javascript:void(0)" class="btn btn-xs btn-main mr-2 has-spinner-link"
                            data-toggle="modal" data-target="#newChatMsgModal">
                            <div class="button_text">
                                <i class="fe-plus"></i>
                                <span>{{__('Add')}}</span>
                            </div>
                        </a>
                    </div>
                    @endcan
                </div>
            </div>
            <div class="kt-portlet__body">
                <div x-data="{ activeIndex: @entangle('client_id') , show: @entangle('showMessageBox') , show_backToTop: false }"
                    class="chat-card-wrapper">
                    <!--begin::Aside-->
                    <div class="chat_aside">
                        <!--begin::Card-->
                        <div class="card card-custom">
                            <!--begin::Body-->
                            <div class="card-body">
                                <!--begin:Search-->
                                <div class="input-group input-group-solid search_input">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text">
                                            <span class="svg-icon svg-icon-lg">
                                                <i class="icon-search-normal"></i>
                                            </span>
                                        </span>
                                    </div>
                                    <input wire:model.live.debounce.250ms='search' type="text" class="form-control"
                                        placeholder="{{__('Search for Client')}}" />
                                </div>
                                <!--end:Search-->
                                <!--begin:Users-->
                                <div class="scroll scroll-pull-clients">
                                    @forelse ($chats as $index => $item)
                                    <div @click='activeIndex = {{ optional($item->client)->id }}; setChat({{ $item->client_id }})'
                                        :class="{'active': activeIndex === {{ optional($item->client)->id }}}"
                                        class="client-chat-box d-flex align-items-center justify-content-between client-item">
                                        <div class="d-flex align-items-center">
                                            <a href="javascript:void(0)" class="symbol symbol-circle symbol-50 ml-3">
                                                <img alt="picture"
                                                    src="{{ optional($item->client)->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png') }}" />
                                            </a>
                                            <div class="d-flex flex-column">
                                                <a href="javascript:void(0)" class="text-dark-75 font-weight-bold">
                                                    {{
                                                    optional($item->client)->name ?? $item->client?->client_random_id
                                                    }}
                                                    @if(optional($item->client)->trashed())
                                                    <p class="m-0">
                                                        <small>
                                                            ( {{__('Deleted user')}} )
                                                        </small>
                                                    </p>
                                                    @endif
                                                </a>
                                                <span class="text-muted client-item-msg">
                                                    {{
                                                    $item->latestMessage ?
                                                    ($item->latestMessage->content ?? __('Attachment')) :
                                                    ''
                                                    }}
                                                </span>
                                            </div>
                                        </div>
                                        <div class="d-flex flex-column align-items-center msg-info">
                                            @if ($item->messages_count_dashboard > 0)
                                            <span class="badge badge-danger">
                                                {{ $item->messages_count_dashboard }}
                                            </span>
                                            @endif
                                            <span class="text-muted">{{ $item->latestMessage?->formatedDateForChat() }}
                                            </span>
                                        </div>
                                    </div>
                                    @empty
                                    <div class="p-4">
                                        <span class="fi-rr-info ml-2"></span>
                                        {{__('No Search Results')}}
                                    </div>
                                    @endforelse
                                </div>
                                <!--end:Users-->
                            </div>
                            <!--end::Body-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Aside-->
                    <!--begin::Content-->
                    <div x-show="show" class="chat_content">
                        <!--begin::Card-->
                        <div class="card">
                            <!--begin::Header-->
                            <div class="card-header">
                                <div class="flex-grow-1">
                                    <a wire__navigate
                                        href="{{ route('clients.show' ,  ['client' => $client->id ?? 0]) }}"
                                        class="text-dark font-weight-bold font-size-h5">
                                        <div class="symbol symbol-circle symbol-40 ml-3">
                                            <img alt="User Image"
                                                src="{{ $client?->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png') }}" />
                                        </div>
                                        <span class="d-inline-flex align-items-center">
                                            <span>
                                                {{ $client?->name ?? $client?->client_random_id }}
                                            </span>
                                            <i @if (app()->getLocale() == 'ar') class="icon-arrow-left-2 mr-1" @else
                                                class="icon-arrow-right-2 mr-1" @endif></i>
                                        </span>
                                    </a>
                                </div>
                            </div>
                            <!--end::Header-->
                            <!--begin::Body-->
                            <div class="card-body">
                                <!--begin::Scroll-->
                                <div style="display: none" id="load-more-messages"
                                    class="has-spinner-link loading chat-msg-loading"></div>
                                <div id="messages-scroll" class="scroll scroll-pull">
                                    <!--begin::Messages-->
                                    <div class="messages">
                                        @foreach ($messages as $item)
                                        <!--begin::Message In-->
                                        <div
                                            class="{{ $item->client_id ? 'user_reply' :'admin_reply' }} mt-3 mb-3 d-flex flex-column align-items-{{ $item->client_id ? 'end' :'start' }}">
                                            <div class="bg-light-success text-right max-w-400px">
                                                @if ($item->hasMedia())
                                                <div class="msg-attachment">
                                                    @foreach ($item->media as $medium)
                                                    @php
                                                    $mediumUrl = Storage::disk('public')->url($medium['url'])
                                                    @endphp
                                                    @if (is_image($medium['extension']))
                                                    <div class="item-attached">
                                                        <a href="{{ $mediumUrl  }}" target="_blank">
                                                            <img src="{{ $mediumUrl  }}" alt="image" />
                                                        </a>
                                                    </div>
                                                    @else
                                                    <div class="chat-file-item">
                                                        <div>
                                                            <span class="file-head">
                                                                <img src="{{asset('/dashboard_assets/assets/images/icon-'.$medium['extension'].'.svg')}}?v=2"
                                                                    alt="icon" width="20">
                                                                <span>
                                                                    {{ $medium['file_name'] }}
                                                                </span>
                                                            </span>
                                                            <span class="file-details">
                                                                {{ to_fixed($medium['size'] / 1024 / 1024) }} MP
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    aria-hidden="true" class="align-self-center"
                                                                    width="3" height="4" viewBox="0 0 3 4" fill="none">
                                                                    <circle cx="1.5" cy="2" r="1.5" fill="#6B7280">
                                                                    </circle>
                                                                </svg>
                                                                {{ $medium['extension'] }}
                                                                <svg xmlns="http://www.w3.org/2000/svg"
                                                                    aria-hidden="true" class="align-self-center"
                                                                    width="3" height="4" viewBox="0 0 3 4" fill="none">
                                                                    <circle cx="1.5" cy="2" r="1.5" fill="#6B7280">
                                                                    </circle>
                                                                </svg>
                                                                <div wire:click='downloadUrl("{{ $medium["url"] }}")'
                                                                    class="file-download">
                                                                    <button class="btn p-2 text-sm fw-medium text-dark"
                                                                        type="button">
                                                                        <i class="fe-download"></i>
                                                                    </button>
                                                                </div>
                                                            </span>
                                                        </div>
                                                    </div>
                                                    @endif
                                                    @endforeach
                                                </div>
                                                @endif
                                                {{ $item->content }}
                                                <div class="text-muted font-size-sm mt-2">
                                                    {{ $item->formatedDateForChat() }}
                                                </div>
                                            </div>
                                        </div>
                                        <!--end::Message In-->
                                        @endforeach
                                    </div>
                                    <!--end::Messages-->
                                </div>
                                <!--end::Scroll-->
                            </div>
                            <!--end::Body-->
                            <!--begin::Footer-->
                            <div class="card-footer">
                                <!--begin::Compose-->
                                <form wire:submit='storeMessage' class="chat-text-editor">
                                    <textarea id="content" wire:model='messageContent' class="form-control" rows="2"
                                        placeholder="{{__('Write a Message')}}" onkeydown="handleTextareaKeydown(event)"></textarea>
                                    <div class="chat-text-attachments">
                                        <div hidden wire:ignore class="progress-files">
                                            <div class="progress">
                                                <div id="progress-bar" class="progress-bar" role="progressbar"
                                                    style="width: 1%;" aria-valuenow="1" aria-valuemin="0"
                                                    aria-valuemax="100">
                                                    1%
                                                </div>
                                            </div>
                                        </div>
                                        @foreach ($media as $index => $item)
                                        @if (inImageArray($item->extension()))
                                        <div class="item-attached">
                                            <img src="{{ $item->temporaryUrl() }}" alt="image" />
                                            <button type="button" wire:click='deleteMedia({{ $index }})'
                                                class="remove_icon">
                                                <i class="fe-x"></i>
                                            </button>
                                        </div>
                                        @else
                                        <div class="chat-file-item">
                                            <div>
                                                <span class="file-head">
                                                    <img src="{{asset('/dashboard_assets/assets/images/icon-'.$item->extension().'.svg')}}?v=1.3"
                                                        alt="icon" width="20">
                                                    <span>
                                                        {{ $item->getClientOriginalName() }}
                                                    </span>
                                                </span>
                                                <span class="file-details">
                                                    {{ to_fixed($item->getSize() / 1024 / 1024) }} MP
                                                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                                        class="align-self-center" width="3" height="4" viewBox="0 0 3 4"
                                                        fill="none">
                                                        <circle cx="1.5" cy="2" r="1.5" fill="#6B7280"></circle>
                                                    </svg>
                                                    {{ $item->extension() }}
                                                    <svg xmlns="http://www.w3.org/2000/svg" aria-hidden="true"
                                                        class="align-self-center" width="3" height="4" viewBox="0 0 3 4"
                                                        fill="none">
                                                        <circle cx="1.5" cy="2" r="1.5" fill="#6B7280"></circle>
                                                    </svg>
                                                </span>
                                            </div>

                                            <button type="button" wire:click='deleteMedia({{ $index }})'
                                                class="remove_icon">
                                                <i class="fe-x"></i>
                                            </button>
                                        </div>
                                        @endif
                                        @endforeach
                                    </div>
                                </form>
                                <div>
                                    <button id="send-message-button" type="button"
                                        class="btn btn-main chat-send has-spinner-link" wire:loading.class="loading"
                                        wire:loading.attr="disabled">
                                        <div class="button_text">
                                            <span>{{__('Send')}}</span>
                                        </div>
                                    </button>
                                </div>
                                <div class="chat-actions-btns d-flex align-items-center">
                                    <button id="attach-image" onclick="document.getElementById('image-input').click()"
                                        class="btn btn-clean btn-icon" data-toggle="tooltip" data-placement="top"
                                        title="" data-original-title="{{__('Attach an Image')}}">
                                        <i class="icon-gallery-add"></i>
                                    </button>
                                    <button id="attach-file" onclick="document.getElementById('file-input').click()"
                                        class="btn btn-clean btn-icon" data-toggle="tooltip" data-placement="top"
                                        title="" data-original-title="{{__('Attach a File')}}">
                                        <i class="icon-paperclip-2"></i>
                                    </button>
                                    <!-- Hidden file inputs -->
                                    <input multiple type="file" id="image-input" accept=".png, .jpg, .jpeg"
                                        onchange="validateFiles(event)" style="display: none;">
                                    <input multiple type="file" id="file-input" accept=".doc, .docx,.txt,.pdf"
                                        onchange="validateFiles(event)" style="display: none;">
                                </div>
                                <!--begin::Compose-->
                            </div>
                            <!--end::Footer-->
                        </div>
                        <!--end::Card-->
                    </div>
                    <!--end::Content-->
                    <div x-show="!show" class="note note-info no-chats-opened">
                        <div class="no-chats-opened-item">
                            <span class="icon-messages-1 icon"></span>
                            {{__('No Conversations Currently')}}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div wire:ignore.self class="modal modalFade default_modal_wrapper" id="newChatMsgModal" tabindex="-1"
        aria-labelledby="exampleModalLabel" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">
                        {{__('Clients')}}
                    </h5>
                    <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                    </button>
                </div>
                <div class="modal-body p-0">
                    <div class="chat-card-wrapper newUserContact">
                        <div class="chat_aside">
                            <!--begin::Card-->
                            <div class="card card-custom">
                                <!--begin::Body-->
                                <div class="card-body">
                                    <!--begin:Search-->
                                    <div class="input-group input-group-solid search_input">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">
                                                <span class="svg-icon svg-icon-lg">
                                                    <i class="icon-search-normal"></i>
                                                </span>
                                            </span>
                                        </div>
                                        <input wire:model.live.debounce.250ms='clientSearch' type="text"
                                            class="form-control" placeholder="{{__('Search for Client')}}" />
                                    </div>
                                    <!--end:Search-->
                                    <!--begin:Users-->
                                    <div id="clients-scroll" class="scroll scroll-pull-clients">
                                        @forelse ($clients as $item)
                                        <a href="javascript:void(0)" wire:click='setChat({{ $item->id }})'
                                            class="d-flex align-items-center justify-content-between client-item">
                                            <div class="d-flex align-items-center">
                                                <div class="symbol symbol-circle symbol-50 ml-3">
                                                    <img alt="picture"
                                                        src="{{ $item?->image() ?? asset('/dashboard_assets/assets/images/user/default-user.png') }}" />
                                                </div>
                                                <div class="d-flex flex-column">
                                                    <span class="text-dark-75  font-weight-bold">
                                                        {{ $item?->name ?? $item?->client_random_id }}
                                                    </span>
                                                    <span class="text-muted client-item-msg">
                                                        {{ $item->phoneNumberWithCountryCode() }}
                                                    </span>
                                                </div>
                                            </div>
                                        </a>
                                        @empty
                                        <div class="userContact_noresult">
                                            <span class="fi-rr-info ml-2"></span>
                                            {{__('No Search Results')}}
                                        </div>
                                        @endforelse
                                        <div style="display: none" id="load-more-clients"
                                            class="has-spinner-link loading chat-msg-loading"></div>
                                    </div>
                                    <!--end:Users-->
                                </div>
                                <!--end::Body-->
                            </div>
                            <!--end::Card-->
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('css')
<style>
    .scroll {
        position: relative;
        overflow: hidden;
    }

    .scroll.scroll-pull {
        max-height: 400px;
        overflow-y: scroll;
        /* scroll-behavior: smooth; */
    }

    .scroll-pull-clients {
        max-height: calc(350px + 107.25px);
        overflow-y: scroll !important;
    }

    .ps {
        overflow-anchor: none;
        -ms-overflow-style: none;
        touch-action: auto;
        -ms-touch-action: auto;
    }

    .symbol.symbol-circle {
        border-radius: 50%;
    }

    .symbol {
        display: inline-block;
        -ms-flex-negative: 0;
        flex-shrink: 0;
        position: relative;
        border-radius: 0.42rem;
    }

    .symbol.symbol-50>img {
        width: 100%;
        max-width: 50px;
        height: 50px;
    }

    .symbol.symbol-40>img {
        width: 100%;
        max-width: 40px;
        height: 40px;
    }

    .symbol.symbol-circle>img {
        border-radius: 50%;
    }

    .max-w-400px {
        max-width: 400px;
    }
</style>
@endpush

@push('js')
<script>
    function handleTextareaKeydown(event) {
            if (event.key === 'Enter') {
                if (!event.shiftKey) {
                    event.preventDefault();
                    @this.storeMessage().then(function(){
                        setTimeout(() => {
                            scrollToBottom();
                        }, 300);
                    })
                }
            }
        }

    var sentButton = document.getElementById('send-message-button');

    sentButton.addEventListener('click' , function(){
        @this.storeMessage().then(function(){
            setTimeout(() => {
                scrollToBottom();
            }, 300);
        })
    });
</script>
<script>
    var messageScroll = document.getElementById('messages-scroll');
    var messageLoader = document.getElementById('load-more-messages');

    var hasRun = false;

    function loadMoreMessages() {
      if (messageScroll.scrollTop === 0 && !hasRun) {
        hasRun = true;

        messageLoader.style.display = "block"

        @this.increaseNumberOfMessages()
        .then(function(){
            messageLoader.style.display = "none"
        });
      } else if (messageScroll.scrollTop > 0) {
        hasRun = false;
      }
    }

    messageScroll.addEventListener('scroll', loadMoreMessages);

    var clientScroll = document.getElementById('clients-scroll')
    var clientLoader = document.getElementById('load-more-clients');

    function loadMoreClients() {

        const modal = this;

        if (clientScroll.scrollTop + clientScroll.clientHeight >= clientScroll.scrollHeight && !hasRun) {
        hasRun = true;

        clientLoader.style.display = "block"

        @this.increaseNumberOfClients().then(function(){
            clientLoader.style.display = "none"
        });
      } else if (clientScroll.scrollTop + clientScroll.clientHeight < clientScroll.scrollHeight) {
        hasRun = false;
      }
    }

    clientScroll.addEventListener('scroll', loadMoreClients);

    function scrollToBottom() {
        messageScroll.scrollTop = messageScroll.scrollHeight;
    }

    function setChat(chat_id)
    {
        scrollToBottom();

        @this.setChat(chat_id)
        .then(function(){
            scrollToBottom();
        });
    }
</script>

<script>
    document.getElementById("content").
        addEventListener("paste", async (e) => {

    const files  =[];
    const items = e.clipboardData.items;
    for (let item of items) {
        if (item.type.startsWith("image/")) {
            files.push(item.getAsFile());
        }
    }

    if (files.length !== 0) {
        uploadFiles(files);
    }
})
</script>

{{-- // handle files and images --}}
<script>
    function validateFiles(event)
    {
      const files = event.target.files;
      const maxFileSize = 5 * 1024 * 1024;
      const allowedExtensions = ['png', 'jpg', 'jpeg' , 'doc' , 'doc' , 'docx' , 'txt' , 'pdf' ,'mp4'];

      for (const file of files) {
        const fileSize = file.size;
        const fileExtension = file.name.split('.').pop().toLowerCase();

        if (!allowedExtensions.includes(fileExtension)) {
            toastr.error(`${file.name} {{ __('has an invalid extension. Allowed') }}: ${allowedExtensions.join(', ')}\n`);
            event.target.value = '';
            return ;
        } else if (fileSize > maxFileSize) {
            toastr.error(`${file.name} {{ __('exceeds the 5 MB size limit.')}}\n`);
            event.target.value = '';
            return;
        }
      }

     sentButton.disabled = true;
     sentButton.classList.add('loading');

     uploadFiles(event.target.files);
    }

    function uploadFiles(files)
    {
        const progress = document.querySelector('#progress-bar');
        const progressDiv = document.querySelector('.progress-files');

        progressDiv.removeAttribute('hidden');

        @this.uploadMultiple('media', files, function(){
        sentButton.disabled = false;
        sentButton.classList.remove('loading');
     }, function(){
        sentButton.disabled = false;
        sentButton.classList.remove('loading');
        toastr.error("{{ __('An error occurred') }}");
     },function(event){
        sentButton.disabled = true;
        sentButton.classList.add('loading');
        progress.setAttribute('aria-valuenow' , event.detail.progress);
        progress.style.width = event.detail.progress + '%';
        progress.style.opacity = 1;
        progress.textContent = event.detail.progress + '%';

        setTimeout(() => {
            if (event.detail.progress == 100) {
                progress.style.opacity = 0;
                progress.setAttribute('aria-valuenow' , 1);
                progress.style.width = '1' + '%'
                progress.textContent = 1 + '%';
                progressDiv.setAttribute('hidden');
            }
        }, 200);
     })
    }
</script>
@endpush
