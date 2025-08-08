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
        Schema::create('family_members', function (Blueprint $table) {
            $table->id();
            $table->foreignId('family_id')->constrained()->onDelete('cascade');
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('relationship'); // father, mother, guardian, student
            $table->boolean('is_primary_contact')->default(false);
            $table->boolean('can_pickup')->default(false);
            $table->json('permissions')->default('[]');
            $table->timestamps();
            
            $table->unique(['family_id', 'user_id']);
            $table->index(['family_id', 'relationship']);
            $table->index(['user_id', 'relationship']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('family_members');
    }
};