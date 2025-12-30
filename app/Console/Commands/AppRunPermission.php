<?php

namespace App\Console\Commands;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Config;

class AppRunPermission extends Command
{
    protected $signature = 'app:run-permission';
    protected $description = 'reRun permission sequence';

    public function handle()
    {
        // الحفاظ على الإعداد الأصلي للطابور
        $originalQueueConnection = Config::get('queue.default');

        try {
            $this->call('optimize:clear');
            $this->call('optimize');

            // تغيير إعداد الطابور إلى sync قبل تشغيل العمليات
            Config::set('queue.default', 'sync');
            $this->call('queue:restart');

            $this->info('Running permission in 3');
            for ($i = 0; $i < 2; $i++) {
                $this->info(2 - $i);
                sleep(1);
            }

            // تشغيل العمليات مع إعداد sync
            $this->call('operations:process', ['name' => '2024_10_30_152240_load_permission','--sync' => true,'--env' => 'production','--silent' => true]);

            // تحديث الأدوار والصلاحيات
            $this->refreshRolesAndPermissions();

        } finally {
            // إعادة الإعداد الأصلي للطابور بغض النظر عن النتيجة
            Config::set('queue.default', $originalQueueConnection);

            $this->call('optimize:clear');
            $this->call('optimize');
        }

        $this->info('Deployment completed successfully!');
    }

        /**
     * تحديث الأدوار والصلاحيات.
     */
    protected function refreshRolesAndPermissions()
    {
        $this->info('Refreshing roles and permissions...');

        // الحصول على جميع الأدوار
        $roles = Role::all();

        // الحصول على جميع الصلاحيات
        $permissions = Permission::all();

        // مزامنة الصلاحيات مع كل دور
        foreach ($roles as $role) {
            $role->syncPermissions($permissions);
            $this->info("Synced all permissions with role: {$role->name}");
        }

        $this->info('Roles and permissions refreshed successfully!');
    }
}
