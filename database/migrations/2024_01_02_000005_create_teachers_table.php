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
        Schema::create('teachers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('teacher_number')->unique();
            $table->string('department')->nullable();
            $table->string('position')->nullable();
            $table->date('hire_date');
            $table->decimal('salary', 15, 2)->nullable();
            $table->json('subjects')->nullable(); // Array of subjects they teach
            $table->json('qualifications')->nullable();
            $table->string('employment_status')->default('active'); // active, inactive, terminated
            $table->timestamps();
            
            $table->index('teacher_number');
            $table->index(['department', 'employment_status']);
            $table->index('employment_status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teachers');
    }
};