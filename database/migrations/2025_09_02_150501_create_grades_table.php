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
        Schema::create('grades', function (Blueprint $table) {
            $table->id('grade_id');
            $table->foreignId('assessment_id')->constrained('assessments', 'assessment_id')->onDelete('cascade');
            $table->foreignId('student_id')->constrained('students', 'student_id')->onDelete('cascade');
            $table->decimal('marks_obtained', 5, 2);
            $table->decimal('percentage', 5, 2)->nullable();
            $table->char('letter_grade', 2)->nullable(); // A+, A, B+, B, C+, C, D, F
            $table->decimal('grade_points', 3, 2)->nullable(); // For GPA calculation
            $table->text('remarks')->nullable();
            $table->enum('status', ['pending', 'submitted', 'graded', 'absent'])->default('pending');
            $table->timestamp('submitted_at')->nullable();
            $table->timestamp('graded_at')->nullable();
            $table->foreignId('graded_by')->nullable()->constrained('users', 'id')->onDelete('set null');
            $table->timestamps();
            
            // Unique constraint to prevent duplicate grades for same student-assessment
            $table->unique(['assessment_id', 'student_id']);
            
            // Indexes for better performance
            $table->index(['student_id', 'assessment_id']);
            $table->index(['assessment_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('grades');
    }
};
