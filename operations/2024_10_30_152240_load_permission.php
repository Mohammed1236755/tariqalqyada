<?php

// use App\Models\Client;
use App\Models\Permission;
use Modules\Banner\Models\Banner;
use Modules\Onboarding\Models\Onboarding;
use Modules\Tiding\Models\Tiding;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;

return new class extends OneTimeOperation
{
    /**
     * Determine if the operation is being processed asynchronously.
     */
    protected bool $async = true;

    /**
     * The queue that the job will be dispatched to.
     */
    protected string $queue = 'default';

    /**
     * A tag name, that this operation can be filtered by.
     */
    protected ?string $tag = null;

    /**
     * Process the operation.
     */
    public function process(): void
    {

        Permission::getQuery()->delete();

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        $modules = [
            'client'            => \App\Models\Client::class,
            'onboarding'        => Onboarding::class,
            'service'           => \App\Models\Service::class,
            'service_category'  => \App\Models\ServiceCategory::class,
            'booking'           => \App\Models\Booking::class,
            // 'tiding'            => Tiding::class,
            'section'           => \App\Models\Section::class,
            'service_coupon'    => \App\Models\Coupon::class,
            'contact'           => \App\Models\Contact::class,
            'about'             => \App\Models\About::class,
            'banner'            => Banner::class,
            'api_version'       => \App\Models\ApiVersion::class,
            'notice'            => \App\Models\Notice::class,
            'page'              => \App\Models\Page::class,
            'role'              => \App\Models\Role::class,
            'user'              => \App\Models\User::class,
            'chat'              => \App\Models\Mongodb\Chat::class,
            'setting'           => \App\Settings\GeneralSettings::class,
        ];



        foreach ($modules as $moduleName => $moduleClass) {
            $permissions = $moduleClass::getCrudPermissions();

            foreach ($permissions as $permission) {
                Permission::firstOrCreate(
                    ['name' => $permission . '_' . $moduleName, 'guard_name' => 'web'],
                    ['group_name' => $moduleName]
                );
            }
        }

        $new_permissions = [
            'report'            => [
                'view',
                'client',
                'booking',
            ],
        ];

        foreach ($new_permissions as $key => $permissions) {
            foreach ($permissions as $permission) {
                Permission::firstOrCreate(
                    ['name' => $permission . '_' . $key, 'guard_name' => 'web'],
                    ['group_name' => $key]
                );
            }
        }

        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();
    }
};
