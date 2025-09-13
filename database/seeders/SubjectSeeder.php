<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubjectSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $subjects = [
            [
                'subject_name' => 'Mathematics',
                'subject_code' => 'MATH',
                'description' => 'Core mathematics including algebra, geometry, and arithmetic',
                'type' => 'core',
            ],
            [
                'subject_name' => 'English Language',
                'subject_code' => 'ENG',
                'description' => 'English language and literature',
                'type' => 'core',
            ],
            [
                'subject_name' => 'Science',
                'subject_code' => 'SCI',
                'description' => 'General science including physics, chemistry, and biology',
                'type' => 'core',
            ],
            [
                'subject_name' => 'Social Studies',
                'subject_code' => 'SOC',
                'description' => 'Study of society and social relationships',
                'type' => 'core',
            ],
            [
                'subject_name' => 'Computer Science',
                'subject_code' => 'CS',
                'description' => 'Introduction to computer science and programming',
                'type' => 'elective',
            ],
            [
                'subject_name' => 'Physical Education',
                'subject_code' => 'PE',
                'description' => 'Physical fitness and sports activities',
                'type' => 'elective',
            ],
        ];

        foreach ($subjects as $subject) {
            \App\Models\Subject::create($subject);
        }
    }
}
