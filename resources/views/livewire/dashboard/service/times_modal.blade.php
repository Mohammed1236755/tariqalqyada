<div wire:ignore.self class="modal modalFade" id="times_modal" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore>
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">

        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="content">
                    <div class="time-body">
                        <br>
                        @foreach($days as $hour)
                        <h1>{{$hour->id}} - - </h1>

                        @endforeach
                    </div>
                </div>
                <div class="approve-buttons">

                    <button type="button" class="swal2-styled swal2-cancel" data-dismiss="modal"
                        data-bs-dismiss="modal">{{__('Close')}}</button>
                </div>
            </div>
        </div>
    </div>
</div>