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
        Schema::create('students', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('family_id')->nullable()->constrained()->onDelete('set null');
            $table->string('student_number')->unique();
            $table->string('grade_level');
            $table->string('class_name')->nullable();
            $table->date('enrollment_date');
            $table->string('status')->default('active'); // active, inactive, graduated, transferred
            $table->json('medical_info')->nullable();
            $table->json('academic_info')->nullable();
            $table->timestamps();
            
            $table->index(['student_number', 'status']);
            $table->index(['grade_level', 'class_name']);
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('students');
    }
};