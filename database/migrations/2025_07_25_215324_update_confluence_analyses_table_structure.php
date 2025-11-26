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
        Schema::table('confluence_analyses', function (Blueprint $table) {
            // Check if columns exist before adding them
            if (!Schema::hasColumn('confluence_analyses', 'trade_id')) {
                $table->foreignId('trade_id')->nullable()->constrained()->onDelete('set null');
            }

            if (!Schema::hasColumn('confluence_analyses', 'overall_direction')) {
                $table->enum('overall_direction', ['bullish', 'bearish'])->after('direction');
            }

            if (!Schema::hasColumn('confluence_analyses', 'quality_score')) {
                $table->decimal('quality_score', 4, 2)->nullable()->after('confidence_score');
            }

            if (!Schema::hasColumn('confluence_analyses', 'direction_alignment')) {
                $table->boolean('direction_alignment')->default(true)->after('quality_score');
            }

            if (!Schema::hasColumn('confluence_analyses', 'setup_data')) {
                $table->json('setup_data')->nullable()->after('direction_alignment');
            }

            if (!Schema::hasColumn('confluence_analyses', 'risk_reward_ratio')) {
                $table->decimal('risk_reward_ratio', 8, 2)->nullable()->after('setup_data');
            }

            if (!Schema::hasColumn('confluence_analyses', 'recommended_position_size')) {
                $table->decimal('recommended_position_size', 8, 4)->nullable()->after('risk_reward_ratio');
            }

            if (!Schema::hasColumn('confluence_analyses', 'risk_level')) {
                $table->enum('risk_level', ['low', 'medium', 'high'])->default('medium')->after('recommended_position_size');
            }

            if (!Schema::hasColumn('confluence_analyses', 'analyzed_at')) {
                $table->timestamp('analyzed_at')->nullable()->after('notes');
            }

            if (!Schema::hasColumn('confluence_analyses', 'trade_executed')) {
                $table->boolean('trade_executed')->default(false)->after('analyzed_at');
            }

            if (!Schema::hasColumn('confluence_analyses', 'prediction_accuracy')) {
                $table->enum('prediction_accuracy', ['correct', 'incorrect'])->nullable()->after('trade_executed');
            }

            if (!Schema::hasColumn('confluence_analyses', 'actual_profit')) {
                $table->decimal('actual_profit', 10, 2)->nullable()->after('prediction_accuracy');
            }
        });

        // Add indexes separately using raw SQL to check for existence
        $this->addIndexIfNotExists('confluence_analyses', 'confluence_analyses_user_id_symbol_index', ['user_id', 'symbol']);
        $this->addIndexIfNotExists('confluence_analyses', 'confluence_analyses_user_id_analyzed_at_index', ['user_id', 'analyzed_at']);
        $this->addIndexIfNotExists('confluence_analyses', 'confluence_analyses_confidence_score_index', ['confidence_score']);
        $this->addIndexIfNotExists('confluence_analyses', 'confluence_analyses_trade_executed_index', ['trade_executed']);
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
     * Reverse the migrations.
     */
    public function down(): void
    {
        // First drop indexes
        $this->dropIndexIfExists('confluence_analyses', 'confluence_analyses_user_id_symbol_index');
        $this->dropIndexIfExists('confluence_analyses', 'confluence_analyses_user_id_analyzed_at_index');
        $this->dropIndexIfExists('confluence_analyses', 'confluence_analyses_confidence_score_index');
        $this->dropIndexIfExists('confluence_analyses', 'confluence_analyses_trade_executed_index');

        Schema::table('confluence_analyses', function (Blueprint $table) {
            // Remove added columns in reverse order
            $columnsToRemove = [
                'actual_profit',
                'prediction_accuracy',
                'trade_executed',
                'analyzed_at',
                'risk_level',
                'recommended_position_size',
                'risk_reward_ratio',
                'setup_data',
                'direction_alignment',
                'quality_score',
                'overall_direction'
            ];

            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('confluence_analyses', $column)) {
                    $table->dropColumn($column);
                }
            }

            // Drop foreign key if it exists
            if (Schema::hasColumn('confluence_analyses', 'trade_id')) {
                try {
                    $table->dropForeign(['trade_id']);
                } catch (Exception $e) {
                    // Foreign key might not exist
                }
                $table->dropColumn('trade_id');
            }
        });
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
};
