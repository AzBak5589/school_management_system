<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('timetable', function (Blueprint $table) {
            $table->id('timetable_id');
            $table->foreignId('class_subject_id')->constrained('class_subjects', 'class_subject_id')->onDelete('cascade');
            $table->integer('day_of_week')->check('day_of_week >= 0 AND day_of_week <= 6');
            $table->time('start_time');
            $table->time('end_time');
            $table->string('room')->nullable();
            $table->timestamps();
            
            $table->unique(['class_subject_id', 'day_of_week', 'start_time']); // No overlapping classes
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('timetable');
    }
};
