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
            // Add new fields needed for the confluence calculator

            // Market structure data (replaces single timeframe/direction)
            if (!Schema::hasColumn('confluence_analyses', 'market_structure')) {
                $table->json('market_structure')->nullable()->after('symbol');
            }

            // Rename existing factors column to confluence_factors if needed
            if (Schema::hasColumn('confluence_analyses', 'factors') && !Schema::hasColumn('confluence_analyses', 'confluence_factors')) {
                $table->renameColumn('factors', 'confluence_factors');
            } elseif (!Schema::hasColumn('confluence_analyses', 'confluence_factors')) {
                $table->json('confluence_factors')->nullable()->after('market_structure');
            }

            // Grade system
            if (!Schema::hasColumn('confluence_analyses', 'grade')) {
                $table->string('grade', 10)->nullable()->after('confidence_score');
            }

            // Validation fields
            if (!Schema::hasColumn('confluence_analyses', 'is_valid_trade')) {
                $table->boolean('is_valid_trade')->default(false)->after('grade');
            }

            if (!Schema::hasColumn('confluence_analyses', 'missing_requirements')) {
                $table->json('missing_requirements')->nullable()->after('is_valid_trade');
            }

            // Mandatory requirements tracking
            if (!Schema::hasColumn('confluence_analyses', 'timeframe_sync')) {
                $table->boolean('timeframe_sync')->default(false)->after('missing_requirements');
            }

            if (!Schema::hasColumn('confluence_analyses', 'required_aoi')) {
                $table->boolean('required_aoi')->default(false)->after('timeframe_sync');
            }

            if (!Schema::hasColumn('confluence_analyses', 'structure_shift')) {
                $table->boolean('structure_shift')->default(false)->after('required_aoi');
            }

            if (!Schema::hasColumn('confluence_analyses', 'engulfing_pattern')) {
                $table->boolean('engulfing_pattern')->default(false)->after('structure_shift');
            }

            // Overall direction (different from single timeframe direction)
            if (!Schema::hasColumn('confluence_analyses', 'overall_direction')) {
                $table->string('overall_direction')->default('neutral')->after('engulfing_pattern');
            }

            // Risk assessment
            if (!Schema::hasColumn('confluence_analyses', 'risk_level')) {
                $table->string('risk_level')->default('medium')->after('overall_direction');
            }

            // Analysis metadata
            if (!Schema::hasColumn('confluence_analyses', 'analysis_date')) {
                $table->timestamp('analysis_date')->nullable()->after('risk_level');
            }

            if (!Schema::hasColumn('confluence_analyses', 'status')) {
                $table->string('status')->default('saved')->after('analysis_date');
            }

            // Trade execution tracking
            if (!Schema::hasColumn('confluence_analyses', 'actual_outcome')) {
                $table->string('actual_outcome')->nullable()->after('notes');
            }
        });

        // Update existing data to work with new structure
        $this->migrateExistingData();

        // Add new indexes for performance
        $this->addIndexIfNotExists('confluence_analyses', 'confluence_analyses_is_valid_trade_index', ['is_valid_trade']);
        $this->addIndexIfNotExists('confluence_analyses', 'confluence_analyses_grade_index', ['grade']);
        $this->addIndexIfNotExists('confluence_analyses', 'confluence_analyses_risk_level_index', ['risk_level']);
        $this->addIndexIfNotExists('confluence_analyses', 'confluence_analyses_status_index', ['status']);
    }

    /**
     * Migrate existing data to new structure
     */
    private function migrateExistingData()
    {
        // Get all existing confluence analyses
        $analyses = DB::table('confluence_analyses')->get();

        foreach ($analyses as $analysis) {
            $updateData = [];

            // Convert single timeframe/direction to market_structure
            if ($analysis->timeframe && $analysis->direction) {
                $marketStructure = [
                    'Weekly' => null,
                    'Daily' => null,
                    '4H' => null
                ];

                // Map timeframe to our structure
                switch (strtolower($analysis->timeframe)) {
                    case 'weekly':
                    case 'w':
                        $marketStructure['Weekly'] = ucfirst($analysis->direction);
                        break;
                    case 'daily':
                    case 'd':
                        $marketStructure['Daily'] = ucfirst($analysis->direction);
                        break;
                    case '4h':
                    case '4hour':
                        $marketStructure['4H'] = ucfirst($analysis->direction);
                        break;
                }

                $updateData['market_structure'] = json_encode($marketStructure);
            }

            // Set default values for new fields
            $updateData['grade'] = $this->calculateGradeFromScore($analysis->confidence_score);
            $updateData['is_valid_trade'] = $analysis->confidence_score >= 70;
            $updateData['overall_direction'] = strtolower($analysis->direction ?? 'neutral');
            $updateData['risk_level'] = $this->calculateRiskLevel($analysis->confidence_score);
            $updateData['analysis_date'] = $analysis->created_at;
            $updateData['status'] = 'migrated';

            // Set basic mandatory requirements based on existing data
            $updateData['timeframe_sync'] = true; // Assume existing analyses had this
            $updateData['required_aoi'] = $analysis->confidence_score >= 70;
            $updateData['structure_shift'] = $analysis->confidence_score >= 70;
            $updateData['engulfing_pattern'] = $analysis->confidence_score >= 70;

            // Update the record
            DB::table('confluence_analyses')
                ->where('id', $analysis->id)
                ->update($updateData);
        }
    }

    /**
     * Calculate grade from confidence score
     */
    private function calculateGradeFromScore($score)
    {
        if ($score >= 95) return 'A+';
        if ($score >= 90) return 'A';
        if ($score >= 85) return 'B+';
        if ($score >= 80) return 'B';
        if ($score >= 75) return 'C+';
        if ($score >= 70) return 'C';
        return 'D';
    }

    /**
     * Calculate risk level from confidence score
     */
    private function calculateRiskLevel($score)
    {
        if ($score >= 85) return 'low';
        if ($score >= 70) return 'medium';
        return 'high';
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
        // Drop new indexes
        $this->dropIndexIfExists('confluence_analyses', 'confluence_analyses_is_valid_trade_index');
        $this->dropIndexIfExists('confluence_analyses', 'confluence_analyses_grade_index');
        $this->dropIndexIfExists('confluence_analyses', 'confluence_analyses_risk_level_index');
        $this->dropIndexIfExists('confluence_analyses', 'confluence_analyses_status_index');

        Schema::table('confluence_analyses', function (Blueprint $table) {
            // Remove added columns in reverse order
            $columnsToRemove = [
                'actual_outcome',
                'status',
                'analysis_date',
                'risk_level',
                'overall_direction',
                'engulfing_pattern',
                'structure_shift',
                'required_aoi',
                'timeframe_sync',
                'missing_requirements',
                'is_valid_trade',
                'grade',
                'market_structure'
            ];

            foreach ($columnsToRemove as $column) {
                if (Schema::hasColumn('confluence_analyses', $column)) {
                    $table->dropColumn($column);
                }
            }

            // Rename confluence_factors back to factors if it was renamed
            if (Schema::hasColumn('confluence_analyses', 'confluence_factors') && !Schema::hasColumn('confluence_analyses', 'factors')) {
                $table->renameColumn('confluence_factors', 'factors');
            }
        });
    }
};
