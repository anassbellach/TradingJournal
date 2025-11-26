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
        Schema::create('trades', function (Blueprint $table) {
            $table->id();
            $table->timestamp('trade_date');
            $table->string('symbol');
            $table->decimal('volume', 10, 2);
            $table->decimal('profit', 12, 2);
            $table->decimal('pips', 12, 2)->nullable();
            $table->integer('duration_seconds')->nullable();
            $table->decimal('commissions', 10, 2)->nullable();
            $table->decimal('swap', 10, 2)->nullable();
            $table->string('type');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trades');
    }
};
