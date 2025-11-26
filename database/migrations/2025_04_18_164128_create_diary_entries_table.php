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
        Schema::create('diary_entries', function (Blueprint $table) {
            $table->id();$table->date('entry_date');
            $table->string('title');
            $table->text('content');
            $table->integer('mood_rating')->nullable(); // 1-10 rating similar to Edgewonk
            $table->json('market_conditions')->nullable(); // Store market conditions as JSON
            $table->json('tags')->nullable(); // For categorizing entries
            $table->json('screenshots')->nullable(); // Store paths to screenshots
            $table->json('related_trades')->nullable(); // Link to trade IDs
            $table->json('key_lessons')->nullable(); // Store key learnings
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('diary_entries');
    }
};
