<?php

namespace Database\Seeders;

use App\Models\User;
use Database\Seeders\AcademicYearSeeder;
use Database\Seeders\ClassSeeder;
use Database\Seeders\ExaminationSeeder;
use Database\Seeders\FeeTypeSeeder;
use Database\Seeders\RolesAndPermissionsSeeder;
use Database\Seeders\SubjectSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            AcademicYearSeeder::class,
            SubjectSeeder::class,
            FeeTypeSeeder::class,
            ClassSeeder::class,
            RolesAndPermissionsSeeder::class,
            UserSeeder::class,
            ExaminationSeeder::class,
        ]);
    }
}
