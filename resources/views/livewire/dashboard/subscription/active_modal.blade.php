<div class="modal modalFade" id="active_modal" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore>
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">
                <div class="content">
                    <div class="swal2-icon swal2-info swal2-animate-info-icon border-0" style="display: flex;">
                        <img src="{{ asset('/dashboard_assets/assets/images/payments/bank-transfer.png') }}" alt=""
                            width="60">
                    </div>
                    <div class="msg">
                        <h3>{{__('Are you sure?')}}</h3>
                        <p>{{__('You will confirm the payment status ?')}}</p>
                    </div>
                </div>
                <div class="approve-buttons">
                    <button type="button" class="swal2-styled swal2-confirm" data-dismiss="modal"
                        data-bs-dismiss="modal" wire:click='activeSubscription'>{{__('Accept')}}</button>
                    <button type="button" class="swal2-styled swal2-cancel" wire:click='cancelSubscription'
                        data-dismiss="modal" data-bs-dismiss="modal">{{__('Reject')}}</button>
                </div>
            </div>
        </div>
    </div>
</div>