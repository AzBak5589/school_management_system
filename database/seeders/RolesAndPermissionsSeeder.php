<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;
use Spatie\Permission\Models\Role;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run(): void
    {
        // Define permissions
        $permissions = [
            // Fees & payments
            'fee.manage', 'fee.view', 'payment.manage', 'payment.view_reports',
            // Academics & exams
            'academics.manage', 'exams.manage', 'timetable.manage',
            // Enrollment & users
            'enrollment.manage', 'student.view_profiles',
            // Announcements
            'announcement.manage',
            // Audit & impersonation & settings
            'audit.view_logs', 'impersonation.start', 'settings.manage_roles', 'settings.manage_permissions',
        ];

        foreach ($permissions as $perm) {
            Permission::firstOrCreate(['name' => $perm]);
        }

        // Define roles and assign permissions
        $roles = [
            'Owner' => $permissions, // all
            'Admin' => [
                'fee.manage','fee.view','payment.manage','payment.view_reports',
                'academics.manage','exams.manage','timetable.manage',
                'enrollment.manage','student.view_profiles',
                'announcement.manage','audit.view_logs'
            ],
            'Bursar' => ['fee.manage','fee.view','payment.manage','payment.view_reports'],
            'Registrar' => ['enrollment.manage','student.view_profiles'],
            'Academics Lead' => ['academics.manage','exams.manage','timetable.manage'],
            'Auditor' => ['audit.view_logs','fee.view','payment.view_reports','student.view_profiles'],
            'Support' => ['audit.view_logs'],
            'Teacher' => [],
            'Student' => [],
            'Parent' => [],
        ];

        foreach ($roles as $roleName => $perms) {
            $role = Role::firstOrCreate(['name' => $roleName]);
            if (!empty($perms)) {
                $role->syncPermissions($perms);
            }
        }
    }
}
