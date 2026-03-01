<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RoleAndPermissionSeeder extends Seeder
{
    public function run(): void
    {
        // Reset cached roles and permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─────────────────────────────────────────────
        // Create Permissions
        // ─────────────────────────────────────────────
        $permissions = [
            // Users
            'users.view',
            'users.create',
            'users.edit',
            'users.delete',
            'users.import',

            // Courses (future sprint)
            'courses.view',
            'courses.create',
            'courses.edit',
            'courses.delete',

            // Quizzes (future sprint)
            'quizzes.grade',

            // Assignments (future sprint)
            'assignments.grade',

            // Payments (future sprint)
            'payments.view',
            'payments.process',
            'payments.refund',

            // Settings
            'settings.view',
            'settings.edit',

            // Reports
            'reports.view',
            'reports.export',
        ];

        $createdPermissions = [];
        foreach ($permissions as $permission) {
            $createdPermissions[] = Permission::findOrCreate($permission, 'web');
        }

        // Force clear cache after creating all permissions
        app()[\Spatie\Permission\PermissionRegistrar::class]->forgetCachedPermissions();

        // ─────────────────────────────────────────────
        // Create Roles
        // ─────────────────────────────────────────────

        // Super Admin — also gets all permissions for middleware compatibility
        $superAdmin = Role::findOrCreate(UserRole::SuperAdmin->value, 'web');
        $superAdmin->givePermissionTo($createdPermissions);

        // Admin
        $admin = Role::findOrCreate(UserRole::Admin->value, 'web');
        $admin->givePermissionTo([
            'users.view', 'users.create', 'users.edit', 'users.delete', 'users.import',
            'courses.view', 'courses.create', 'courses.edit', 'courses.delete',
            'quizzes.grade', 'assignments.grade',
            'payments.view', 'payments.process', 'payments.refund',
            'settings.view', 'settings.edit',
            'reports.view', 'reports.export',
        ]);

        // Teacher
        $teacher = Role::findOrCreate(UserRole::Teacher->value, 'web');
        $teacher->givePermissionTo([
            'courses.view', 'courses.create', 'courses.edit',
            'quizzes.grade', 'assignments.grade',
            'reports.view',
        ]);

        // Student
        $student = Role::findOrCreate(UserRole::Student->value, 'web');
        $student->givePermissionTo([
            'courses.view',
        ]);

        // Parent
        $parent = Role::findOrCreate(UserRole::Parent->value, 'web');
        $parent->givePermissionTo([
            'courses.view',
            'reports.view',
        ]);
    }
}
