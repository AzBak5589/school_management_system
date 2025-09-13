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
        Schema::create('fee_reminders', function (Blueprint $table) {
            $table->id('reminder_id');
            $table->foreignId('student_id')->constrained('students', 'student_id')->onDelete('cascade');
            $table->enum('reminder_type', ['overdue', 'upcoming', 'all', 'individual', 'first_notice', 'second_notice', 'final_notice']);
            $table->date('reminder_date');
            $table->decimal('amount_due', 10, 2);
            $table->foreignId('sent_by')->constrained('users', 'user_id')->onDelete('cascade');
            $table->string('sent_via')->default('email');
            $table->text('message');
            $table->enum('status', ['sent', 'pending', 'failed'])->default('sent');
            $table->dateTime('sent_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_reminders');
    }
};
