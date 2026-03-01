<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // Create Super Admin
        $superAdmin = User::firstOrCreate(
            ['email' => 'admin@edusmartify.com'],
            [
                'first_name' => 'مدير',
                'last_name' => 'النظام',
                'password' => 'password',
                'email_verified_at' => now(),
                'locale' => 'ar',
                'timezone' => 'Asia/Riyadh',
                'is_active' => true,
            ]
        );
        $superAdmin->assignRole(UserRole::SuperAdmin->value);

        // Create Demo Teacher
        $teacher = User::firstOrCreate(
            ['email' => 'teacher@edusmartify.com'],
            [
                'first_name' => 'أحمد',
                'last_name' => 'المعلم',
                'password' => 'password',
                'email_verified_at' => now(),
                'locale' => 'ar',
                'timezone' => 'Asia/Riyadh',
                'is_active' => true,
            ]
        );
        $teacher->assignRole(UserRole::Teacher->value);

        // Create Demo Student
        $student = User::firstOrCreate(
            ['email' => 'student@edusmartify.com'],
            [
                'first_name' => 'محمد',
                'last_name' => 'الطالب',
                'password' => 'password',
                'email_verified_at' => now(),
                'locale' => 'ar',
                'timezone' => 'Asia/Riyadh',
                'is_active' => true,
            ]
        );
        $student->assignRole(UserRole::Student->value);

        // Create Demo Parent
        $parent = User::firstOrCreate(
            ['email' => 'parent@edusmartify.com'],
            [
                'first_name' => 'خالد',
                'last_name' => 'ولي الأمر',
                'password' => 'password',
                'email_verified_at' => now(),
                'locale' => 'ar',
                'timezone' => 'Asia/Riyadh',
                'is_active' => true,
            ]
        );
        $parent->assignRole(UserRole::Parent->value);
    }
}
