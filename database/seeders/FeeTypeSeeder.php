<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FeeTypeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $feeTypes = [
            [
                'name' => 'Tuition Fee',
                'description' => 'Regular monthly tuition fee',
                'frequency' => 'monthly',
            ],
            [
                'name' => 'Registration Fee',
                'description' => 'One-time registration fee for new students',
                'frequency' => 'one_time',
            ],
            [
                'name' => 'Laboratory Fee',
                'description' => 'Fee for using laboratory facilities',
                'frequency' => 'term',
            ],
            [
                'name' => 'Library Fee',
                'description' => 'Annual library usage fee',
                'frequency' => 'annual',
            ],
            [
                'name' => 'Examination Fee',
                'description' => 'Fee for term examinations',
                'frequency' => 'term',
            ],
        ];

        foreach ($feeTypes as $feeType) {
            \App\Models\FeeType::create($feeType);
        }
    }
}
