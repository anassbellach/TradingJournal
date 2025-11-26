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
            // Add confluence-specific fields for quick access (avoiding joins)
            if (!Schema::hasColumn('trades', 'confluence_score')) {
                $table->integer('confluence_score')->nullable()->after('confluence_analysis_id');
            }

            if (!Schema::hasColumn('trades', 'confluence_grade')) {
                $table->string('confluence_grade', 10)->nullable()->after('confluence_score');
            }

            if (!Schema::hasColumn('trades', 'confluence_factors')) {
                $table->json('confluence_factors')->nullable()->after('confluence_grade');
            }

            if (!Schema::hasColumn('trades', 'confluence_risk_level')) {
                $table->string('confluence_risk_level')->nullable()->after('confluence_factors');
            }

            // Add missing standard trading fields that your journal expects
            if (!Schema::hasColumn('trades', 'entry_price')) {
                $table->decimal('entry_price', 10, 5)->nullable()->after('confluence_risk_level');
            }

            if (!Schema::hasColumn('trades', 'exit_price')) {
                $table->decimal('exit_price', 10, 5)->nullable()->after('entry_price');
            }

            if (!Schema::hasColumn('trades', 'stop_loss')) {
                $table->decimal('stop_loss', 10, 5)->nullable()->after('exit_price');
            }

            if (!Schema::hasColumn('trades', 'take_profit')) {
                $table->decimal('take_profit', 10, 5)->nullable()->after('stop_loss');
            }

            if (!Schema::hasColumn('trades', 'open_price')) {
                $table->decimal('open_price', 10, 5)->nullable()->after('take_profit');
            }

            if (!Schema::hasColumn('trades', 'close_price')) {
                $table->decimal('close_price', 10, 5)->nullable()->after('open_price');
            }

            if (!Schema::hasColumn('trades', 'quantity')) {
                $table->decimal('quantity', 10, 2)->nullable()->after('close_price');
            }

            if (!Schema::hasColumn('trades', 'direction')) {
                $table->string('direction')->nullable()->after('quantity'); // Long, Short
            }

            if (!Schema::hasColumn('trades', 'setup')) {
                $table->string('setup')->nullable()->after('direction'); // Price Action, Breakout, etc.
            }

            if (!Schema::hasColumn('trades', 'trade_type')) {
                $table->string('trade_type')->nullable()->after('setup'); // Spot, Futures, Options
            }

            if (!Schema::hasColumn('trades', 'option_type')) {
                $table->string('option_type')->nullable()->after('trade_type'); // Call, Put (for options)
            }

            if (!Schema::hasColumn('trades', 'is_favorite')) {
                $table->boolean('is_favorite')->default(false)->after('option_type');
            }

            if (!Schema::hasColumn('trades', 'notes')) {
                $table->text('notes')->nullable()->after('is_favorite');
            }

            if (!Schema::hasColumn('trades', 'screenshot')) {
                $table->string('screenshot')->nullable()->after('notes');
            }

            // Add additional tracking fields
            if (!Schema::hasColumn('trades', 'open_time')) {
                $table->timestamp('open_time')->nullable()->after('screenshot');
            }

            if (!Schema::hasColumn('trades', 'close_time')) {
                $table->timestamp('close_time')->nullable()->after('open_time');
            }

            if (!Schema::hasColumn('trades', 'duration')) {
                $table->string('duration')->nullable()->after('close_time');
            }

            if (!Schema::hasColumn('trades', 'meta_position_id')) {
                $table->string('meta_position_id')->nullable()->after('duration');
            }
        });

        // Add indexes for better performance
        $this->addIndexIfNotExists('trades', 'trades_confluence_score_index', ['confluence_score']);
        $this->addIndexIfNotExists('trades', 'trades_confluence_grade_index', ['confluence_grade']);
        $this->addIndexIfNotExists('trades', 'trades_is_favorite_index', ['is_favorite']);
        $this->addIndexIfNotExists('trades', 'trades_direction_index', ['direction']);
        $this->addIndexIfNotExists('trades', 'trades_setup_index', ['setup']);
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
        $this->dropIndexIfExists('trades', 'trades_confluence_score_index');
        $this->dropIndexIfExists('trades', 'trades_confluence_grade_index');
        $this->dropIndexIfExists('trades', 'trades_is_favorite_index');
        $this->dropIndexIfExists('trades', 'trades_direction_index');
        $this->dropIndexIfExists('trades', 'trades_setup_index');

        Schema::table('trades', function (Blueprint $table) {
            $columnsToRemove = [
                'meta_position_id',
                'duration',
                'close_time',
                'open_time',
                'screenshot',
                'notes',
                'is_favorite',
                'option_type',
                'trade_type',
                'setup',
                'direction',
                'quantity',
                'close_price',
                'open_price',
                'take_profit',
                'stop_loss',
                'exit_price',
                'entry_price',
                'confluence_risk_level',
                'confluence_factors',
                'confluence_grade',
                'confluence_score'
            ];

            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('trades', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
