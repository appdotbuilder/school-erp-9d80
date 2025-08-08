<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeder.
     */
    public function run(): void
    {
        // Get roles
        $superAdminRole = Role::where('name', 'super_admin')->first();
        $yayasanRole = Role::where('name', 'yayasan')->first();
        $principalRole = Role::where('name', 'principal')->first();
        $teacherRole = Role::where('name', 'teacher')->first();
        $parentRole = Role::where('name', 'parent')->first();
        $studentRole = Role::where('name', 'student')->first();

        // Create Super Administrator
        User::updateOrCreate(
            ['email' => 'admin@edumanage.com'],
            [
                'name' => 'System Administrator',
                'password' => Hash::make('admin123'),
                'user_type' => 'admin',
                'role_id' => $superAdminRole->id,
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Yayasan User
        User::updateOrCreate(
            ['email' => 'yayasan@edumanage.com'],
            [
                'name' => 'Yayasan Manager',
                'password' => Hash::make('yayasan123'),
                'user_type' => 'yayasan',
                'role_id' => $yayasanRole->id,
                'phone' => '+62-21-1234567',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Principal
        User::updateOrCreate(
            ['email' => 'principal@edumanage.com'],
            [
                'name' => 'School Principal',
                'password' => Hash::make('principal123'),
                'user_type' => 'admin',
                'role_id' => $principalRole->id,
                'phone' => '+62-21-2345678',
                'employee_id' => 'EMP001',
                'is_active' => true,
                'email_verified_at' => now(),
            ]
        );

        // Create Sample Teachers
        $teachers = [
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.johnson@edumanage.com',
                'phone' => '+62-21-3456789',
                'employee_id' => 'TCH001',
                'gender' => 'female',
                'date_of_birth' => '1985-06-15',
            ],
            [
                'name' => 'Michael Chen',
                'email' => 'michael.chen@edumanage.com',
                'phone' => '+62-21-4567890',
                'employee_id' => 'TCH002',
                'gender' => 'male',
                'date_of_birth' => '1982-09-22',
            ],
            [
                'name' => 'Lisa Rodriguez',
                'email' => 'lisa.rodriguez@edumanage.com',
                'phone' => '+62-21-5678901',
                'employee_id' => 'TCH003',
                'gender' => 'female',
                'date_of_birth' => '1988-12-08',
            ],
        ];

        foreach ($teachers as $teacher) {
            User::updateOrCreate(
                ['email' => $teacher['email']],
                array_merge($teacher, [
                    'password' => Hash::make('teacher123'),
                    'user_type' => 'teacher',
                    'role_id' => $teacherRole->id,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ])
            );
        }

        // Create Sample Parents
        $parents = [
            [
                'name' => 'Robert Smith',
                'email' => 'robert.smith@parent.com',
                'phone' => '+62-812-1111111',
                'gender' => 'male',
                'date_of_birth' => '1975-03-10',
            ],
            [
                'name' => 'Emma Wilson',
                'email' => 'emma.wilson@parent.com',
                'phone' => '+62-812-2222222',
                'gender' => 'female',
                'date_of_birth' => '1980-07-25',
            ],
            [
                'name' => 'David Brown',
                'email' => 'david.brown@parent.com',
                'phone' => '+62-812-3333333',
                'gender' => 'male',
                'date_of_birth' => '1978-11-18',
            ],
        ];

        foreach ($parents as $parent) {
            User::updateOrCreate(
                ['email' => $parent['email']],
                array_merge($parent, [
                    'password' => Hash::make('parent123'),
                    'user_type' => 'parent',
                    'role_id' => $parentRole->id,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ])
            );
        }

        // Create Sample Students
        $students = [
            [
                'name' => 'Alice Smith',
                'email' => 'alice.smith@student.com',
                'student_id' => 'STD001',
                'gender' => 'female',
                'date_of_birth' => '2010-05-12',
            ],
            [
                'name' => 'Bob Wilson',
                'email' => 'bob.wilson@student.com',
                'student_id' => 'STD002',
                'gender' => 'male',
                'date_of_birth' => '2011-08-30',
            ],
            [
                'name' => 'Charlie Brown',
                'email' => 'charlie.brown@student.com',
                'student_id' => 'STD003',
                'gender' => 'male',
                'date_of_birth' => '2009-12-03',
            ],
            [
                'name' => 'Diana Lee',
                'email' => 'diana.lee@student.com',
                'student_id' => 'STD004',
                'gender' => 'female',
                'date_of_birth' => '2012-02-14',
            ],
        ];

        foreach ($students as $student) {
            User::updateOrCreate(
                ['email' => $student['email']],
                array_merge($student, [
                    'password' => Hash::make('student123'),
                    'user_type' => 'student',
                    'role_id' => $studentRole->id,
                    'is_active' => true,
                    'email_verified_at' => now(),
                ])
            );
        }
    }
}