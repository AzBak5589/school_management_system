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
        Schema::create('classes', function (Blueprint $table) {
            $table->id('class_id');
            $table->foreignId('academic_year_id')->constrained('academic_years', 'academic_year_id')->onDelete('cascade');
            $table->string('class_name');
            $table->string('section');
            $table->integer('capacity');
            $table->foreignId('class_teacher_id')->nullable()->constrained('teachers', 'teacher_id')->onDelete('set null');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('classes');
    }
};
