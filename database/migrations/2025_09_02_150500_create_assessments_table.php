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
        Schema::create('assessments', function (Blueprint $table) {
            $table->id('assessment_id');
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('subject_id')->constrained('subjects', 'subject_id')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes', 'class_id')->onDelete('cascade');
            $table->foreignId('teacher_id')->constrained('teachers', 'teacher_id')->onDelete('cascade');
            $table->foreignId('academic_year_id')->constrained('academic_years', 'academic_year_id')->onDelete('cascade');
            $table->enum('type', ['CA1', 'CA2', 'CA3', 'assignment', 'quiz', 'project', 'test', 'other']);
            $table->decimal('max_marks', 5, 2);
            $table->decimal('weightage', 5, 2)->default(0); // Percentage weight in final grade
            $table->date('assessment_date');
            $table->date('due_date')->nullable();
            $table->enum('status', ['draft', 'published', 'completed', 'graded'])->default('draft');
            $table->text('instructions')->nullable();
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            // Indexes for better performance
            $table->index(['class_id', 'subject_id', 'academic_year_id']);
            $table->index(['teacher_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('assessments');
    }
};
