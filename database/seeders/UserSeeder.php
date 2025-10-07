<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Administrator;
use App\Models\Teacher;
use App\Models\Student;

class UserSeeder extends Seeder
{
    public function run()
    {
        // Admin Users
        $this->createAdminUsers();
        
        // Teacher Users
        $this->createTeacherUsers();
        
        // Student Users
        $this->createStudentUsers();
    }
    
    private function createAdminUsers()
    {
        $admins = [
            [
                'username' => 'admin',
                'email' => 'admin@school.com',
                'password' => 'password123',
                'first_name' => 'System',
                'last_name' => 'Administrator',
                'phone' => '1234567890',
                'role_name' => 'Owner',
            ],
            [
                'username' => 'principal',
                'email' => 'principal@school.com',
                'password' => 'principal123',
                'first_name' => 'John',
                'last_name' => 'Principal',
                'phone' => '1234567891',
                'role_name' => 'Admin',
            ]
        ];
        
        foreach ($admins as $adminData) {
            $user = User::where('username', $adminData['username'])->first();
            if (!$user) {
                $user = User::create([
                    'username' => $adminData['username'],
                    'email' => $adminData['email'],
                    'password' => Hash::make($adminData['password']),
                    'role' => 'admin',
                    'is_active' => true,
                ]);

                Administrator::create([
                    'user_id' => $user->user_id,
                    'first_name' => $adminData['first_name'],
                    'last_name' => $adminData['last_name'],
                    'phone' => $adminData['phone'],
                ]);
                $this->command->info("Admin user '{$adminData['username']}' created successfully");
            }
            // Ensure Spatie role for permissions
            if (!empty($adminData['role_name']) && !$user->hasRole($adminData['role_name'])) {
                $user->assignRole($adminData['role_name']);
            }
        }
    }
    
    private function createTeacherUsers()
    {
        $teachers = [
            [
                'username' => 'teacher1',
                'email' => 'sarah.johnson@school.com',
                'password' => 'teacher123',
                'employee_id' => 'TCH001',
                'first_name' => 'Sarah',
                'last_name' => 'Johnson',
                'gender' => 'female',
                'date_of_birth' => '1985-03-15',
                'join_date' => '2020-08-01',
                'qualification' => 'M.Ed Mathematics',
                'phone' => '2345678901',
                'address' => '123 Teacher Lane, City',
            ],
            [
                'username' => 'teacher2',
                'email' => 'michael.smith@school.com',
                'password' => 'teacher123',
                'employee_id' => 'TCH002',
                'first_name' => 'Michael',
                'last_name' => 'Smith',
                'gender' => 'male',
                'date_of_birth' => '1982-07-22',
                'join_date' => '2019-09-01',
                'qualification' => 'M.A English Literature',
                'phone' => '2345678902',
                'address' => '456 Education St, City',
            ],
            [
                'username' => 'teacher3',
                'email' => 'emma.davis@school.com',
                'password' => 'teacher123',
                'employee_id' => 'TCH003',
                'first_name' => 'Emma',
                'last_name' => 'Davis',
                'gender' => 'female',
                'date_of_birth' => '1988-11-08',
                'join_date' => '2021-01-15',
                'qualification' => 'M.Sc Physics',
                'phone' => '2345678903',
                'address' => '789 Science Ave, City',
            ],
            [
                'username' => 'teacher4',
                'email' => 'robert.wilson@school.com',
                'password' => 'teacher123',
                'employee_id' => 'TCH004',
                'first_name' => 'Robert',
                'last_name' => 'Wilson',
                'gender' => 'male',
                'date_of_birth' => '1980-05-12',
                'join_date' => '2018-07-01',
                'qualification' => 'M.A History',
                'phone' => '2345678904',
                'address' => '321 History Blvd, City',
            ]
        ];
        
        foreach ($teachers as $teacherData) {
            $user = User::where('username', $teacherData['username'])->first();
            if (!$user) {
                $user = User::create([
                    'username' => $teacherData['username'],
                    'email' => $teacherData['email'],
                    'password' => Hash::make($teacherData['password']),
                    'role' => 'teacher',
                    'is_active' => true,
                ]);

                Teacher::create([
                    'user_id' => $user->user_id,
                    'employee_id' => $teacherData['employee_id'],
                    'first_name' => $teacherData['first_name'],
                    'last_name' => $teacherData['last_name'],
                    'gender' => $teacherData['gender'],
                    'date_of_birth' => $teacherData['date_of_birth'],
                    'join_date' => $teacherData['join_date'],
                    'qualification' => $teacherData['qualification'],
                    'phone' => $teacherData['phone'],
                    'address' => $teacherData['address'],
                ]);
                $this->command->info("Teacher '{$teacherData['username']}' created successfully");
            }
            // Ensure Spatie role
            if (!$user->hasRole('Teacher')) {
                $user->assignRole('Teacher');
            }
        }
    }
    
    private function createStudentUsers()
    {
        $students = [
            [
                'username' => 'student1',
                'email' => 'alice.brown@student.school.com',
                'password' => 'student123',
                'admission_number' => 'STU001',
                'first_name' => 'Alice',
                'last_name' => 'Brown',
                'gender' => 'female',
                'date_of_birth' => '2008-04-10',
                'admission_date' => '2023-09-01',
                'current_class_id' => 1,
                'phone' => '3456789012',
                'address' => '111 Student St, City',
                'emergency_contact_name' => 'Mary Brown',
                'emergency_contact_phone' => '3456789013',
            ],
            [
                'username' => 'student2',
                'email' => 'james.taylor@student.school.com',
                'password' => 'student123',
                'admission_number' => 'STU002',
                'first_name' => 'James',
                'last_name' => 'Taylor',
                'gender' => 'male',
                'date_of_birth' => '2007-09-15',
                'admission_date' => '2023-09-01',
                'current_class_id' => 2,
                'phone' => '3456789014',
                'address' => '222 Learning Ave, City',
                'emergency_contact_name' => 'David Taylor',
                'emergency_contact_phone' => '3456789015',
            ],
            [
                'username' => 'student3',
                'email' => 'sophia.garcia@student.school.com',
                'password' => 'student123',
                'admission_number' => 'STU003',
                'first_name' => 'Sophia',
                'last_name' => 'Garcia',
                'gender' => 'female',
                'date_of_birth' => '2009-01-20',
                'admission_date' => '2024-01-15',
                'current_class_id' => 1,
                'phone' => '3456789016',
                'address' => '333 Knowledge Rd, City',
                'emergency_contact_name' => 'Maria Garcia',
                'emergency_contact_phone' => '3456789017',
            ],
            [
                'username' => 'student4',
                'email' => 'ethan.martinez@student.school.com',
                'password' => 'student123',
                'admission_number' => 'STU004',
                'first_name' => 'Ethan',
                'last_name' => 'Martinez',
                'gender' => 'male',
                'date_of_birth' => '2008-12-05',
                'admission_date' => '2023-09-01',
                'current_class_id' => 2,
                'phone' => '3456789018',
                'address' => '444 Education Blvd, City',
                'emergency_contact_name' => 'Carlos Martinez',
                'emergency_contact_phone' => '3456789019',
            ],
            [
                'username' => 'student5',
                'email' => 'olivia.anderson@student.school.com',
                'password' => 'student123',
                'admission_number' => 'STU005',
                'first_name' => 'Olivia',
                'last_name' => 'Anderson',
                'gender' => 'female',
                'date_of_birth' => '2007-06-30',
                'admission_date' => '2022-09-01',
                'current_class_id' => 3,
                'phone' => '3456789020',
                'address' => '555 Study Lane, City',
                'emergency_contact_name' => 'Jennifer Anderson',
                'emergency_contact_phone' => '3456789021',
            ]
        ];
        
        foreach ($students as $studentData) {
            $user = User::where('username', $studentData['username'])->first();
            if (!$user) {
                $user = User::create([
                    'username' => $studentData['username'],
                    'email' => $studentData['email'],
                    'password' => Hash::make($studentData['password']),
                    'role' => 'student',
                    'is_active' => true,
                ]);

                Student::create([
                    'user_id' => $user->user_id,
                    'admission_number' => $studentData['admission_number'],
                    'first_name' => $studentData['first_name'],
                    'last_name' => $studentData['last_name'],
                    'gender' => $studentData['gender'],
                    'date_of_birth' => $studentData['date_of_birth'],
                    'admission_date' => $studentData['admission_date'],
                    'current_class_id' => $studentData['current_class_id'],
                    'phone' => $studentData['phone'],
                    'address' => $studentData['address'],
                    'emergency_contact_name' => $studentData['emergency_contact_name'],
                    'emergency_contact_phone' => $studentData['emergency_contact_phone'],
                ]);
                $this->command->info("Student '{$studentData['username']}' created successfully");
            }
            // Ensure Spatie role
            if (!$user->hasRole('Student')) {
                $user->assignRole('Student');
            }
        }
    }
}