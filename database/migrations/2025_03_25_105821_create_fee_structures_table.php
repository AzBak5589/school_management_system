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
        Schema::create('fee_structure', function (Blueprint $table) {
            $table->id('fee_structure_id');
            $table->foreignId('academic_year_id')->constrained('academic_years', 'academic_year_id')->onDelete('cascade');
            $table->foreignId('class_id')->constrained('classes', 'class_id')->onDelete('cascade');
            $table->foreignId('fee_type_id')->constrained('fee_types', 'fee_type_id')->onDelete('cascade');
            $table->decimal('amount', 10, 2);
            
            $table->unique(['academic_year_id', 'class_id', 'fee_type_id']); // Each fee type should be unique per class and academic year
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fee_structure');
    }
};
