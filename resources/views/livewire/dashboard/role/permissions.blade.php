<div class="col-md-12">
    <div x-data="permissions(@entangle('selectedPermissions'), @entangle('permissionsGrouped'))" class="permissions-container">
        <div class="permissions-header">
            <h3 class="mb-0">{{__('Employee Permissions')}}</h3>
            <div class="permissions-buttons">
                <button type="button" class="btn btn-xs btn-main" wire:click="toggleSelectAll">
                    <i class="fe-check"></i>
                    {{__('Choose All')}}
                </button>
                <button type="button" class="btn btn-xs btn-secondary" wire:click="toggleDeselectAll">
                    <i class="fe-x"></i>
                    {{__('Deselect All')}}
                </button>
            </div>
        </div>

        @foreach ($permissionsGrouped as $group => $permissions)
            <div wire:ignore class="accordion roles-settings-mode" id="accordion_{{ $group }}">
                <div class="card">
                    <div class="card-header" id="heading_{{ $group }}">
                        <h3 class="mb-0 d-flex align-items-center">
                            <label class="kt-checkbox kt-checkbox--success kt-size-table mr-3">
                                <input type="checkbox" :checked="isGroupFullySelected('{{ $group }}')"
                                    @click.stop="toggleGroupSelection('{{ $group }}')" class="CheckedItem" />
                                <span></span>
                            </label>
                            <button class="btn btn-link @if ($loop->first)  @else collapsed @endif" type="button"
                                data-toggle="collapse"data-target="#collapse_{{ $group }}" aria-expanded="true"
                                aria-controls="collapse_{{ $group }}">

                                <span class="">{{ __('roles_tr.' . $group) }}</span>
                            </button>
                        </h3>
                    </div>

                    <div id="collapse_{{ $group }}"
                        class="collapse @if ($loop->first) show @endif"
                        aria-labelledby="heading_{{ $group }}" data-parent="#accordion_{{ $group }}">
                        <div class="permissions-wrapper">
                            @foreach ($permissions as $permission)
                                <div class="permissions-item">

                                    <div class="d-flex align-items-center">
                                        <label class="kt-checkbox kt-checkbox--success kt-size-table">
                                            <input type="checkbox" wire:model.defer="selectedPermissions"
                                                value="{{ $permission['id'] }}" class="CheckedItem"
                                                id="permission_{{ $permission['id'] }}" />
                                            <span></span>
                                        </label>
                                        <label for="permission_{{ $permission['id'] }}" class="mb-0 mr-3">
                                            <span>
                                                {{ __('roles_tr.permissions.' . implode('_', array_slice(explode('_', $permission['name']), 0, -1))) }}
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
    </div>

</div>


@push('css')
    <style>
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

@push('js')
    <script>
        function permissions(selectedPermissions, permissionsGrouped) {
            return {
                selectedPermissions,
                permissionsGrouped,
                openGroups: {},

                toggleGroup(group) {
                    this.openGroups[group] = !this.openGroups[group];
                },

                isGroupOpen(group) {
                    return this.openGroups[group] ?? false;
                },

                toggleGroupSelection(group) {
                    const groupPermissions = this.permissionsGrouped[group].map(permission => permission.id);
                    const isFullySelected = groupPermissions.every(id => this.selectedPermissions.includes(id));

                    if (isFullySelected) {
                        this.selectedPermissions = this.selectedPermissions.filter(id => !groupPermissions.includes(id));
                    } else {
                        this.selectedPermissions = [...new Set([...this.selectedPermissions, ...groupPermissions])];
                    }
                },

                isGroupFullySelected(group) {
                    const groupPermissions = this.permissionsGrouped[group].map(permission => permission.id);
                    return groupPermissions.every(id => this.selectedPermissions.includes(id));
                }, // Automatically open parent collapse if any item is selected in the group
                autoOpenGroups() {
                    Object.keys(this.permissionsGrouped).forEach(group => {
                        const groupPermissions = this.permissionsGrouped[group].map(permission => permission.id);

                        const hasSelected = groupPermissions.some(id => this.selectedPermissions.includes(id));

                        if (hasSelected) {
                            console.log(groupPermissions);

                            $('#collapse_' + group).addClass('show');
                            // this.openGroups[group] = true; // Open the group
                        } else {
                            // this.openGroups[group] = false; // Close the group
                        }
                    });
                },

                init() {
                    // Watch for changes in selectedPermissions
                    this.$watch('selectedPermissions', () => {
                        this.autoOpenGroups();
                    });

                    // Initialize open groups based on selected permissions
                    this.autoOpenGroups();
                },

            };
        }
    </script>
@endpush
