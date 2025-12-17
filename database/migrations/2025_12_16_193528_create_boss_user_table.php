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
        Schema::create('boss_user', function (Blueprint $table) {
            $table->id();

            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('boss_id')->constrained()->cascadeOnDelete();

            $table->boolean('defeated')->default(false);
            $table->boolean('favourite')->default(false);
            $table->string('difficulty_rating')->nullable(); // easy/medium/hard
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'boss_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('boss_user');
    }
};
