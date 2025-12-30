<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        // Define roles with hierarchy levels and department associations
        $roles = [
            [
                'name' => [
                    'ar' => 'مدير عام',
                    'en' => 'Admin',
                ],
            ],
        ];

        // Insert roles into the database
        foreach ($roles as $roleData) {
            $Role = Role::firstOrCreate(
                ['name' => $roleData['name']['ar']],
                ['custom_name' => $roleData['name']],
            );

            // جلب جميع الصلاحيات الموجودة في النظام
            $permissions = Permission::all();

            // إعطاء جميع الصلاحيات لدور Admin
            $Role->syncPermissions($permissions);


            foreach (\App\Models\User::with('roles')->get() as $key => $user) {
                $user->assignRole($Role);
            }

            $this->command->info('Admin role has been granted all permissions.');
        }


    }
}
