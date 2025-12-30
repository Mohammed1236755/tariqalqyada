<?php

use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

use App\Livewire\Dashboard\Home;
use App\Livewire\Dashboard\Reports;
use App\Livewire\Dashboard\Profile;
use App\Livewire\Dashboard\ChangePassword;

use App\Livewire\Dashboard\Section\Index as SectionIndex;
use App\Livewire\Dashboard\Section\Create as SectionCreate;
use App\Livewire\Dashboard\Section\Edit as SectionEdit;

use App\Livewire\Dashboard\Page\Index as PageIndex;
use App\Livewire\Dashboard\Page\Edit as PageEdit;

use App\Livewire\Dashboard\Client\Index as ClientIndex;
use App\Livewire\Dashboard\Client\Create as ClientCreate;
use App\Livewire\Dashboard\Client\Edit as ClientEdit;
use App\Livewire\Dashboard\Client\Show as ClientShow;

use App\Livewire\Dashboard\Service\Index as ServiceIndex;
use App\Livewire\Dashboard\Service\Time as ServiceTime;
use App\Livewire\Dashboard\Service\Calender as ServiceCalender;
use App\Livewire\Dashboard\Service\Create as ServiceCreate;
use App\Livewire\Dashboard\Service\Edit as ServiceEdit;

use App\Livewire\Dashboard\Coupon\Index as CouponIndex;
use App\Livewire\Dashboard\Coupon\Create as CouponCreate;
use App\Livewire\Dashboard\Coupon\Edit as CouponEdit;

use App\Livewire\Dashboard\User\Index as UserIndex;
use App\Livewire\Dashboard\User\Create as UserCreate;
use App\Livewire\Dashboard\User\Edit as UserEdit;

use App\Livewire\Dashboard\Role\Index as RoleIndex;
use App\Livewire\Dashboard\Role\Create as RoleCreate;
use App\Livewire\Dashboard\Role\Edit as RoleEdit;

use App\Livewire\Dashboard\About\Index as AboutIndex;
use App\Livewire\Dashboard\About\Create as AboutCreate;
use App\Livewire\Dashboard\About\Edit as AboutEdit;

use App\Livewire\Dashboard\ServiceCategory\Index as ServiceCategoryIndex;
use App\Livewire\Dashboard\ServiceCategory\Create as ServiceCategoryCreate;
use App\Livewire\Dashboard\ServiceCategory\Edit as ServiceCategoryEdit;

use App\Livewire\Dashboard\Booking\Index as BookingIndex;
use App\Livewire\Dashboard\Booking\Create as BookingCreate;
use App\Livewire\Dashboard\Booking\Show as BookingShow;
use App\Livewire\Dashboard\Booking\Arrived as BookingArrived;

use App\Livewire\Dashboard\Notice\Index as NoticeIndex;
use App\Livewire\Dashboard\Notice\Create as NoticeCreate;

use App\Livewire\Dashboard\Contact\Index as ContactIndex;

use App\Livewire\Dashboard\Settings;
use App\Livewire\Dashboard\VacationSettings;
use App\Livewire\Dashboard\SiteSettings;
use App\Livewire\Dashboard\GeneralSettings;
use App\Livewire\Dashboard\Notifications;
use App\Livewire\Dashboard\CustomizeLanding;
use App\Livewire\Dashboard\ShowReports;
use App\Livewire\Dashboard\Assistance\Chat;
use App\Livewire\Dashboard\ApplicationSettings;
use App\Livewire\Dashboard\ApiVersion\Index as ApiVersionIndex;

Route::middleware(['auth', 'dashboard', 'dashboard.local'])
    ->group(function () {

        Route::get('/dashboard/{locale}/language', [HomeController::class, 'swichLanguage'])->name('dashboard.lang');

        Route::get('/dashboard', Home::class)->name('dashboard');

        // clients Search (Ajax request).
        Route::get('/clients/search', [HomeController::class, 'clientSearch'])->name('clients.search');

        Route::get('/icons/search', [HomeController::class, 'iconSearch'])->name('icons.search');

        Route::get('/customize-landing', CustomizeLanding::class);

        Route::get('/reports', Reports::class)->name('reports');

        Route::get('/reports/{chart}', ShowReports::class)->name('reports.show');

        Route::get('/profile', Profile::class)->name('users.profile');

        Route::get('/change-password', ChangePassword::class)->name('users.change-password');

        Route::get('/logout', [HomeController::class, 'logout']);

        Route::get('/settings', Settings::class)->name('settings');

        Route::get('/application', ApplicationSettings::class)->name('application');

        Route::get('/website', SiteSettings::class)->name('site');

        Route::get('/general-settings', GeneralSettings::class)->name('general.settings');

        // Users.
        Route::get('/users', UserIndex::class)->name('users.index');

        Route::get('/users/create', UserCreate::class)->name('users.create');

        Route::get('/users/{user}/edit', UserEdit::class)->name('users.edit');

        // roles.
        Route::get('/roles', RoleIndex::class)->name('roles.index');

        Route::get('/roles/create', RoleCreate::class)->name('roles.create');

        Route::get('/roles/{role}/edit', RoleEdit::class)->name('roles.edit');

        // Abouts.
        Route::get('/abouts', AboutIndex::class)->name('abouts.index');

        Route::get('/abouts/create', AboutCreate::class)->name('abouts.create');

        Route::get('/abouts/{about}/edit', AboutEdit::class)->name('abouts.edit');

        // Api versions.
        Route::get('/api-versions', ApiVersionIndex::class)->name('api-versions');

        // Service Categories.
        Route::get('/service-categories', ServiceCategoryIndex::class)->name('servicecategories.index');

        Route::get('/service-categories/create', ServiceCategoryCreate::class)->name('servicecategories.create');

        Route::get('/service-categories/{category}/edit', ServiceCategoryEdit::class)->name('servicecategories.edit');

        // Services.
        Route::get('/services', ServiceIndex::class)->name('services.index');

        Route::get('/services/create', ServiceCreate::class)->name('services.create');

        Route::get('/services/{service}/edit', ServiceEdit::class)->name('services.edit');

        Route::get('/services/{service}/times', ServiceTime::class)->name('services.time');

        Route::get('/service/{type}/{service_id}/calenders', ServiceCalender::class)->name('services.show.calender');

        // Notices.
        Route::get('/notices', NoticeIndex::class)->name('notices.index');

        Route::get('/notices/create', NoticeCreate::class)->name('notices.create');

        // Coupons.
        Route::get('{model_name}/coupons', CouponIndex::class)->name('coupons.index');

        Route::get('{model_name}/coupons/create', CouponCreate::class)->name('coupons.create');

        Route::get('{model_name}/coupons/{coupon}/edit', CouponEdit::class)->name('coupons.edit');

        // Bookings.
        Route::get('/bookings', BookingIndex::class)->name('bookings.index');

        Route::get('/bookings/create', BookingCreate::class)->name('bookings.create');

        Route::get('/bookings/arrived', BookingArrived::class)->name('bookings.arrived');

        Route::get('/bookings/{booking}', BookingShow::class)->name('bookings.show');

        // Sections.
        Route::get('/sections', SectionIndex::class)->name('sections.index');

        Route::get('/sections/create', SectionCreate::class)->name('sections.create');

        Route::get('/sections/{section}/edit', SectionEdit::class)->name('sections.edit');

        // Clients.
        Route::get('/clients', ClientIndex::class)->name('clients.index');

        Route::get('/clients/create', ClientCreate::class)->name('clients.create');

        Route::get('/clients/{client}/edit', ClientEdit::class)->name('clients.edit');

        Route::get('/clients/{client}', ClientShow::class)->name('clients.show');

        // Contacts.
        Route::get('/contacts', ContactIndex::class)->name('contacts.index');

        // Pages.
        Route::get('/pages', PageIndex::class)->name('pages.index');

        Route::get('/pages/{page}/edit', PageEdit::class)->name('pages.edit');

        // chat page
        Route::get('/assistance/chat', Chat::class)->name('assistance.chat');

        // Notifications page.
        Route::get('/notifications', Notifications::class)->name('notifications.index');
    });
