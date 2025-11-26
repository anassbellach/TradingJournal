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
        // Check if user_id column already exists
        if (!Schema::hasColumn('trades', 'user_id')) {
            // Add the user_id column as nullable first
            Schema::table('trades', function (Blueprint $table) {
                $table->foreignId('user_id')->nullable()->after('id');
            });
        }

        // Create a default user if no users exist
        $defaultUser = User::first();
        if (!$defaultUser) {
            $defaultUser = User::create([
                'name' => 'Default User',
                'email' => 'admin@tradejournal.com',
                'password' => bcrypt('password123'), // Change this password!
            ]);
        }

        // Assign all existing trades with null user_id to the default user
        DB::table('trades')->whereNull('user_id')->update([
            'user_id' => $defaultUser->id
        ]);

        // Check if foreign key constraint already exists
        $foreignKeyExists = DB::select("
            SELECT COUNT(*) as count
            FROM information_schema.KEY_COLUMN_USAGE
            WHERE TABLE_SCHEMA = DATABASE()
            AND TABLE_NAME = 'trades'
            AND CONSTRAINT_NAME = 'trades_user_id_foreign'
        ");

        if ($foreignKeyExists[0]->count == 0) {
            // Add the foreign key constraint if it doesn't exist
            Schema::table('trades', function (Blueprint $table) {
                $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('trades', function (Blueprint $table) {
            $table->dropForeign(['user_id']);
            $table->dropColumn('user_id');
        });
    }
};
