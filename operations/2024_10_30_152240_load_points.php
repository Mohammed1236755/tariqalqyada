<?php

use Modules\Point\Models\Point;
use TimoKoerber\LaravelOneTimeOperations\OneTimeOperation;
use Illuminate\Support\Facades\Storage;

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
        // collect([
        //     'affiliate-point' => [
        //         'name' => [
        //             'ar' => 'نقاط دعوة لانضمام عميل جديد',
        //             'en' => 'New join invitation',
        //         ],
        //         'key' => 'affiliate-point',
        //         'points' => 100,
        //     ],
        //     'client-affiliate-point' => [
        //         'name' => [
        //             'ar' => 'نقاط دعوة لانضمام عميل جديد',
        //             'en' => 'New join invitation',
        //         ],
        //         'key' => 'client-affiliate-point',
        //         'points' => 100,
        //     ],
        //     'settlement-affiliate-point' => [
        //         'name' => [
        //             'ar' => 'تسوية رصيد الدعوات',
        //             'en' => 'Invitation balance settlement',
        //         ],
        //         'key' => 'settlement-affiliate-point',
        //         'points' => 0,
        //     ],
        //     'complete-profile-point' => [
        //         'name' => [
        //             'ar' => 'نقاط لاكمال الملف الشخصي',
        //             'en' => 'Complete Profile Data Points',
        //         ],
        //         'per_count' => null,
        //         'dark_icon' => 'resources/assets/points/user-edit-linear.svg',
        //         'icon' => 'resources/assets/points/user-edit-linear-dark.svg',
        //     ],
        //     'first-order-point' => [
        //         'name' => [
        //             'ar' => 'نقاط للطلب',
        //             'en' => 'Order Points',
        //         ],
        //         'per_count' => 3,
        //         'icon' => 'resources/assets/points/bag-2-linear-dark.svg',
        //         'dark_icon' => 'resources/assets/points/bag-2-linear.svg',
        //     ],
        //     'first-booking-point' => [
        //         'name' => [
        //             'ar' => 'نقاط للحجز',
        //             'en' => 'Booking Points',
        //         ],
        //         'visible' => \App\Enums\Status::INACTIVE,
        //         'per_count' => 5,
        //         'icon' => 'resources/assets/points/calendar-tick-linear-dark.svg',
        //         'dark_icon' => 'resources/assets/points/calendar-tick-linear.svg',
        //     ],
        //     'first-rating-point' => [
        //         'name' => [
        //             'ar' => 'نقاط للتقيم',
        //             'en' => 'Rating Points',
        //         ],
        //         'visible' => \App\Enums\Status::INACTIVE,
        //         'per_count' => 6,
        //         'icon' => 'resources/assets/points/star-linear-dark.svg',
        //         'dark_icon' => 'resources/assets/points/star-linear.svg',
        //     ],
        //     'first-subscription-point' => [
        //         'name' => [
        //             'ar' => 'نقاط اشتراك العضوية',
        //             'en' => 'Membership Points',
        //         ],
        //         'visible' => \App\Enums\Status::INACTIVE,
        //         'points' => 200,
        //         'per_count' => null,
        //         'icon' => 'resources/assets/points/pints-icon-dark.svg',
        //         'dark_icon' => 'resources/assets/points/pints-icon.svg',
        //     ],
        //     'remove-point' => [
        //         'name' => [
        //             'ar' => 'حذف نقاط',
        //             'en' => 'remove points',
        //         ],
        //         'points' => 200,
        //         'per_count' => null
        //     ],
        //     'add-point' => [
        //         'name' => [
        //             'ar' => 'اضافة نقاط',
        //             'en' => 'add points',
        //         ],
        //         'points' => 200,
        //         'per_count' => null
        //     ],
        //     'settlement-point' => [
        //         'name' => [
        //             'ar' => 'استبدال نقاط',
        //             'en' => 'Points redemption',
        //         ],
        //         'points' => 0,
        //         'per_count' => null
        //     ],
        // ])->each(function ($config, $key) {
        //     $point = Point::updateOrCreate(
        //         ['key' => $key],
        //         array_merge([
        //             'visible' => \App\Enums\Status::ACTIVE,
        //             'points' => 500,
        //             'conversion_rate' => 0.1,
        //         ], $config)
        //     );

        //     $config = array_merge([
        //         'visible' => \App\Enums\Status::ACTIVE,
        //         'points' => 500,
        //         'conversion_rate' => 0.1,
        //         'icon' => 'resources/assets/points/star-linear-dark.svg',
        //         'dark_icon' => 'resources/assets/points/star-linear.svg',
        //     ], $config);

        //     // Handle media uploads properly
        //     if (isset($config['icon']) && file_exists(base_path($config['icon']))) {
        //         $iconContent = file_get_contents(base_path($config['icon']));
        //         $point->addMediaFromString($iconContent)
        //             ->usingFileName(basename($config['icon']))
        //             ->toMediaCollection('icon');
        //     }

        //     if (isset($config['dark_icon']) && file_exists(base_path($config['dark_icon']))) {
        //         $darkIconContent = file_get_contents(base_path($config['dark_icon']));
        //         $point->addMediaFromString($darkIconContent)
        //             ->usingFileName(basename($config['dark_icon']))
        //             ->toMediaCollection('dark_icon');
        //     }
        // });
    }
};
