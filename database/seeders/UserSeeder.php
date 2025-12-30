<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = \App\Models\User::factory()->create([
            'email' => 'a@a.a'
        ]);


        // التأكد من وجود دور Admin
        $adminRole = Role::firstOrCreate(
            ['name' => 'Admin'], // اسم الدور
            ['guard_name' => 'web', 'custom_name' => [
                'ar' => 'مدير عام',
                'en' => 'Admin',
            ],] // الحرس الافتراضي
        );

        // إعطاء المستخدم دور Admin
        $user->assignRole('Admin');

        $this->command->info('User with email "a@a.a" has been assigned the Admin role.');


    }
}
