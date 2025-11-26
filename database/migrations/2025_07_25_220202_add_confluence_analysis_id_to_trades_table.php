<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('trades', function (Blueprint $table) {
            // Add foreign key to link trades with confluence analyses
            // Don't specify 'after' position since 'notes' column might not exist
            if (!Schema::hasColumn('trades', 'confluence_analysis_id')) {
                $table->foreignId('confluence_analysis_id')
                    ->nullable()
                    ->constrained('confluence_analyses')
                    ->onDelete('set null');
            }
        });

        // Add indexes separately to avoid conflicts
        $this->addIndexIfNotExists('trades', 'trades_user_id_confluence_analysis_id_index', ['user_id', 'confluence_analysis_id']);
        $this->addIndexIfNotExists('trades', 'trades_profit_index', ['profit']);
        $this->addIndexIfNotExists('trades', 'trades_trade_date_user_id_index', ['trade_date', 'user_id']);
    }

    /**
     * Helper method to add index only if it doesn't exist
     */
    private function addIndexIfNotExists($table, $indexName, $columns)
    {
        $exists = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);

        if (empty($exists)) {
            $columnList = implode(', ', array_map(fn($col) => "`{$col}`", $columns));
            DB::statement("ALTER TABLE `{$table}` ADD INDEX `{$indexName}` ({$columnList})");
        }
    }

    /**
     * Helper method to drop index only if it exists
     */
    private function dropIndexIfExists($table, $indexName)
    {
        $exists = DB::select("SHOW INDEX FROM {$table} WHERE Key_name = ?", [$indexName]);

        if (!empty($exists)) {
            DB::statement("ALTER TABLE `{$table}` DROP INDEX `{$indexName}`");
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes first
        $this->dropIndexIfExists('trades', 'trades_user_id_confluence_analysis_id_index');
        $this->dropIndexIfExists('trades', 'trades_profit_index');
        $this->dropIndexIfExists('trades', 'trades_trade_date_user_id_index');

        Schema::table('trades', function (Blueprint $table) {
            if (Schema::hasColumn('trades', 'confluence_analysis_id')) {
                // Drop foreign key constraint first
                try {
                    $table->dropForeign(['confluence_analysis_id']);
                } catch (Exception $e) {
                    // Foreign key might not exist
                }

                // Then drop the column
                $table->dropColumn('confluence_analysis_id');
            }
        });
    }
};
