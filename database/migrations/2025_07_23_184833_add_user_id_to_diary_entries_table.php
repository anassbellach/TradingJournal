<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use App\Models\User;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // First, add the user_id column as nullable (without foreign key constraint)
        Schema::table('diary_entries', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable()->after('id');
        });

        // Get the default user (should exist from trades migration)
        $defaultUser = User::first();
        if (!$defaultUser) {
            $defaultUser = User::create([
                'name' => 'Default User',
                'email' => 'admin@tradejournal.com',
                'password' => bcrypt('password123'), // Change this password!
            ]);
        }

        // Assign all existing diary entries to the default user
        DB::table('diary_entries')->whereNull('user_id')->update([
            'user_id' => $defaultUser->id
        ]);

        // Now make the user_id column non-nullable and add the foreign key constraint
        Schema::table('diary_entries', function (Blueprint $table) {
            $table->foreignId('user_id')->nullable(false)->change();
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('diary_entries', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
