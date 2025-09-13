<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Examination;
use App\Models\ExamSchedule;
use Carbon\Carbon;

class ExaminationSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a test examination
        $examination = Examination::create([
            'academic_year_id' => 1, // 2025-2026 academic year
            'exam_name' => 'Mid-Term Examination',
            'description' => 'Mid-term examination for all grades covering core subjects',
            'start_date' => Carbon::now()->addDays(7)->format('Y-m-d'), // Start in 1 week
            'end_date' => Carbon::now()->addDays(14)->format('Y-m-d'), // End in 2 weeks
            'created_by' => 1, // Admin user
        ]);

        // Create exam schedules for different classes and subjects
        $schedules = [
            // Grade 1A schedules
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 1, // Grade 1A
                'subject_id' => 1, // Mathematics
                'exam_date' => Carbon::now()->addDays(8)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '10:30',
                'room' => 'Room 101',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 1, // Grade 1A
                'subject_id' => 2, // English Language
                'exam_date' => Carbon::now()->addDays(9)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '10:30',
                'room' => 'Room 101',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 1, // Grade 1A
                'subject_id' => 3, // Science
                'exam_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '10:30',
                'room' => 'Room 101',
            ],

            // Grade 1B schedules
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 2, // Grade 1B
                'subject_id' => 1, // Mathematics
                'exam_date' => Carbon::now()->addDays(8)->format('Y-m-d'),
                'start_time' => '11:00',
                'end_time' => '12:30',
                'room' => 'Room 102',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 2, // Grade 1B
                'subject_id' => 2, // English Language
                'exam_date' => Carbon::now()->addDays(9)->format('Y-m-d'),
                'start_time' => '11:00',
                'end_time' => '12:30',
                'room' => 'Room 102',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 2, // Grade 1B
                'subject_id' => 3, // Science
                'exam_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'start_time' => '11:00',
                'end_time' => '12:30',
                'room' => 'Room 102',
            ],

            // Grade 2A schedules
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 3, // Grade 2A
                'subject_id' => 1, // Mathematics
                'exam_date' => Carbon::now()->addDays(8)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '15:30',
                'room' => 'Room 201',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 3, // Grade 2A
                'subject_id' => 2, // English Language
                'exam_date' => Carbon::now()->addDays(9)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '15:30',
                'room' => 'Room 201',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 3, // Grade 2A
                'subject_id' => 3, // Science
                'exam_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '15:30',
                'room' => 'Room 201',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 3, // Grade 2A
                'subject_id' => 4, // Social Studies
                'exam_date' => Carbon::now()->addDays(11)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '15:30',
                'room' => 'Room 201',
            ],

            // Grade 2B schedules
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 4, // Grade 2B
                'subject_id' => 1, // Mathematics
                'exam_date' => Carbon::now()->addDays(8)->format('Y-m-d'),
                'start_time' => '16:00',
                'end_time' => '17:30',
                'room' => 'Room 202',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 4, // Grade 2B
                'subject_id' => 2, // English Language
                'exam_date' => Carbon::now()->addDays(9)->format('Y-m-d'),
                'start_time' => '16:00',
                'end_time' => '17:30',
                'room' => 'Room 202',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 4, // Grade 2B
                'subject_id' => 3, // Science
                'exam_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'start_time' => '16:00',
                'end_time' => '17:30',
                'room' => 'Room 202',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 4, // Grade 2B
                'subject_id' => 4, // Social Studies
                'exam_date' => Carbon::now()->addDays(11)->format('Y-m-d'),
                'start_time' => '16:00',
                'end_time' => '17:30',
                'room' => 'Room 202',
            ],

            // Grade 3A schedules (more comprehensive)
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 5, // Grade 3A
                'subject_id' => 1, // Mathematics
                'exam_date' => Carbon::now()->addDays(8)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '11:00',
                'room' => 'Room 301',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 5, // Grade 3A
                'subject_id' => 2, // English Language
                'exam_date' => Carbon::now()->addDays(9)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '11:00',
                'room' => 'Room 301',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 5, // Grade 3A
                'subject_id' => 3, // Science
                'exam_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '11:00',
                'room' => 'Room 301',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 5, // Grade 3A
                'subject_id' => 4, // Social Studies
                'exam_date' => Carbon::now()->addDays(11)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '11:00',
                'room' => 'Room 301',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 5, // Grade 3A
                'subject_id' => 5, // Computer Science
                'exam_date' => Carbon::now()->addDays(12)->format('Y-m-d'),
                'start_time' => '09:00',
                'end_time' => '10:30',
                'room' => 'Computer Lab',
            ],

            // Grade 3B schedules (comprehensive)
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 6, // Grade 3B
                'subject_id' => 1, // Mathematics
                'exam_date' => Carbon::now()->addDays(8)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '16:00',
                'room' => 'Room 302',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 6, // Grade 3B
                'subject_id' => 2, // English Language
                'exam_date' => Carbon::now()->addDays(9)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '16:00',
                'room' => 'Room 302',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 6, // Grade 3B
                'subject_id' => 3, // Science
                'exam_date' => Carbon::now()->addDays(10)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '16:00',
                'room' => 'Room 302',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 6, // Grade 3B
                'subject_id' => 4, // Social Studies
                'exam_date' => Carbon::now()->addDays(11)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '16:00',
                'room' => 'Room 302',
            ],
            [
                'exam_id' => $examination->exam_id,
                'class_id' => 6, // Grade 3B
                'subject_id' => 5, // Computer Science
                'exam_date' => Carbon::now()->addDays(12)->format('Y-m-d'),
                'start_time' => '14:00',
                'end_time' => '15:30',
                'room' => 'Computer Lab',
            ],
        ];

        // Create all exam schedules
        foreach ($schedules as $schedule) {
            ExamSchedule::create($schedule);
        }

        echo "Test examination 'Mid-Term Examination' created with " . count($schedules) . " schedules.\n";
    }
}
