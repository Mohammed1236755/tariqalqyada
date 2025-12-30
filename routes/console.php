<?php

use Illuminate\Support\Facades\Schedule;

Schedule::command('app:send-scheduled-notices')
    ->everyMinute()
    ->evenInMaintenanceMode()
    ->withoutOverlapping();

// Schedule::command('cache:all-services')->everyTenMinutes()->at('00:00')->withoutOverlapping();

// Schedule::command('queue:work --queue=low --sleep=20 --tries=1 --max-jobs=20')->everyMinute()->withoutOverlapping();
Schedule::command('app:verify-tamara-payments')->everyFifteenMinutes()->withoutOverlapping();

Schedule::command('app:check-coupon-value')->daily()->at('05:00');

Schedule::command('model:prune')->daily()->at('05:00');

Schedule::command('abuseip:update')->daily();
