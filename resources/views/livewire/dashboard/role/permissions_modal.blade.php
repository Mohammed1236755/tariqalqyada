<div class="modal modalFade default_modal_wrapper" id="permissions_modal" data-backdrop="static" tabindex="-1" role="dialog"
    aria-labelledby="staticBackdrop" aria-hidden="true" wire:ignore.self>
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{__('Review Permissions')}}</h5>
                <button type="button" class="close" data-dismiss="modal" data-bs-dismiss="modal" aria-label="Close">
                </button>
            </div>
            <div class="modal-body">

                @foreach ($permissionsGrouped as $group => $permissions)


                    <div class="accordion roles-settings-mode" id="accordion_{{ $group }}">
                        <div class="card">
                            <div class="card-header" id="heading_{{ $group }}">
                                <h3 class="mb-0 d-flex align-items-center">
                                    <button class="btn btn-link @if ($loop->first)  @else collapsed @endif" type="button"
                                        data-toggle="collapse"data-target="#collapse_{{ $group }}" aria-expanded="true"
                                        aria-controls="collapse_{{ $group }}">

                                        <span class=""> {{ __('roles_tr.'.$group ) }}</span>
                                    </button>
                                </h3>
                            </div>

                            <div id="collapse_{{ $group }}" class="collapse @if ($loop->first) show @endif" aria-labelledby="heading_{{ $group }}" data-parent="#accordion_{{ $group }}">
                                <div class="permissions-wrapper">
                                    @foreach ($permissions as $permission)
                                        <div class="permissions-item">

                                            <div class="d-flex align-items-center">
                                                <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                                    <input type="checkbox" class="CheckedItem" disabled checked/>
                                                    <span></span>
                                                </label>
                                                <label for="permission_{{ $permission['id'] }}" class="mb-0 mr-3">
                                                    <span>
                                                        {{ __('roles_tr.permissions.'.implode('_', array_slice(explode('_', $permission['name']), 0, -1))) }}
                                                    </span>
                                                </label>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>


                    </div>

                @endforeach

                {{-- <div class="msg">

                    <button type="button" class="swal2-styled swal2-cancel" data-dismiss="modal" data-bs-dismiss="modal">{{__('Close')}}</button>
                </div> --}}
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-dismiss="modal" data-bs-dismiss="modal">{{__('Close')}}</button>
            </div>
        </div>
    </div>
</div>

@push('css')
<style>

    /* Modal Styling */
/* .modal-dialog.modal-lg {
    max-width: 80%;
} */
.permissions-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 15px;
        }


        .permissions-buttons {
            display: flex;
            gap: 10px;
        }

        .permissions-header h3 {
            margin: 0;
            font-size: 1rem;
        }

        .permissions-wrapper {
            padding: 25px 12px;
            display: flex;
            gap: 1rem;
            flex-wrap: wrap
        }
        .permissions-wrapper .permissions-item {
            flex: 0 0 calc(25% - 1rem); /* 4 items per row, accounting for gap */
            box-sizing: border-box; /* Ensure padding doesn't break the layout */
        }
</style>
@endpush
