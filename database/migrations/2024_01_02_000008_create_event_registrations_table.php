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
        Schema::create('event_registrations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('event_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            $table->string('attendee_name');
            $table->string('attendee_email');
            $table->string('attendee_phone')->nullable();
            $table->json('registration_data')->nullable();
            $table->string('registration_code')->unique();
            $table->string('qr_code')->nullable();
            $table->string('status')->default('registered'); // registered, confirmed, attended, no_show, cancelled
            $table->datetime('registered_at')->nullable();
            $table->datetime('attended_at')->nullable();
            $table->timestamps();
            
            $table->unique(['event_id', 'user_id']);
            $table->index(['event_id', 'status']);
            $table->index('registration_code');
            $table->index('qr_code');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_registrations');
    }
};