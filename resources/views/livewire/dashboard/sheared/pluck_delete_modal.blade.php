<div class="modal modalFade" id="pluck_delete_modal" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore>
    <div class="modal-dialog modal-dialog-centered" role="document">

        <div class="modal-content">
            <div class="modal-body">
                <div class="swal2-icon swal2-info swal2-animate-info-icon" style="display: flex;"></div>
                <div class="msg">
                    <h3>{{__('Are you sure?')}}</h3>
                    <p>{{__('Are you sure you want to delete all items?')}}</p>
                    <button type="button" class="swal2-styled swal2-confirm" data-dismiss="modal" data-bs-dismiss="modal"
                        wire:click='pluckDestroy'>{{__('Yes, delete')}}</button>
                    <button type="button" class="swal2-styled swal2-cancel" data-dismiss="modal" data-bs-dismiss="modal">
                        {{__('No, cancel')}}
                    </button>
                </div>
            </div>

        </div>
    </div>
</div>
