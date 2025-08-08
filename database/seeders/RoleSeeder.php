<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        $roles = [
            [
                'name' => 'super_admin',
                'display_name' => 'Super Administrator',
                'description' => 'Full system access and control',
                'permissions' => [
                    'users.manage',
                    'roles.manage',
                    'students.manage',
                    'teachers.manage',
                    'families.manage',
                    'events.manage',
                    'assets.manage',
                    'reports.view',
                    'system.settings'
                ],
            ],
            [
                'name' => 'yayasan',
                'display_name' => 'Yayasan',
                'description' => 'Foundation administrator with high-level access',
                'permissions' => [
                    'students.manage',
                    'teachers.manage',
                    'families.manage',
                    'events.manage',
                    'assets.manage',
                    'reports.view',
                ],
            ],
            [
                'name' => 'principal',
                'display_name' => 'Principal',
                'description' => 'School principal with administrative access',
                'permissions' => [
                    'students.view',
                    'students.edit',
                    'teachers.view',
                    'teachers.edit',
                    'events.manage',
                    'reports.view',
                ],
            ],
            [
                'name' => 'teacher',
                'display_name' => 'Teacher',
                'description' => 'Teaching staff with classroom management access',
                'permissions' => [
                    'students.view',
                    'students.grades',
                    'events.view',
                    'events.create',
                    'assets.view',
                ],
            ],
            [
                'name' => 'parent',
                'display_name' => 'Parent',
                'description' => 'Parent or guardian with limited student access',
                'permissions' => [
                    'students.view.own',
                    'events.view',
                    'events.register',
                ],
            ],
            [
                'name' => 'student',
                'display_name' => 'Student',
                'description' => 'Student with basic access to their own information',
                'permissions' => [
                    'profile.view',
                    'profile.edit.basic',
                    'events.view',
                    'events.register',
                ],
            ],
        ];

        foreach ($roles as $roleData) {
            Role::updateOrCreate(
                ['name' => $roleData['name']],
                $roleData
            );
        }
    }
}