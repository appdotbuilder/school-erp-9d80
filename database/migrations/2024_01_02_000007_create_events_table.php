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
        Schema::create('events', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('event_type'); // meeting, workshop, conference, celebration
            $table->datetime('start_datetime');
            $table->datetime('end_datetime');
            $table->string('location')->nullable();
            $table->integer('max_participants')->nullable();
            $table->boolean('is_public')->default(false);
            $table->boolean('requires_registration')->default(true);
            $table->decimal('registration_fee', 10, 2)->default(0);
            $table->json('metadata')->nullable();
            $table->string('status')->default('active'); // active, cancelled, completed
            $table->foreignId('created_by')->constrained('users');
            $table->timestamps();
            
            $table->index(['start_datetime', 'status']);
            $table->index(['is_public', 'status']);
            $table->index('event_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('events');
    }
};