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
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->constrained()->onDelete('set null');
            $table->string('user_type')->default('student'); // student, parent, teacher, yayasan, admin
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->date('date_of_birth')->nullable();
            $table->string('gender')->nullable();
            $table->string('employee_id')->nullable()->unique();
            $table->string('student_id')->nullable()->unique();
            $table->boolean('is_active')->default(true);
            $table->json('profile_data')->nullable();
            $table->timestamp('last_activity')->nullable();
            
            $table->index(['user_type', 'is_active']);
            $table->index('employee_id');
            $table->index('student_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn([
                'role_id', 'user_type', 'phone', 'address', 'date_of_birth',
                'gender', 'employee_id', 'student_id', 'is_active', 'profile_data', 'last_activity'
            ]);
        });
    }
};