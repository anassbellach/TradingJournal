<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class ConfluenceAnalysis extends Model
{
    use HasFactory;

    // FIXED: Removed duplicate and problematic fields
    protected $fillable = [
        'user_id',
        'symbol',
        'market_structure',
        'confluence_factors', // Keep only this one, remove 'factors'
        'confidence_score',
        'grade',
        'is_valid_trade',
        'missing_requirements',
        'timeframe_sync',
        'required_aoi',
        'structure_shift',
        'engulfing_pattern',
        'overall_direction',
        'risk_level',
        'analysis_date',
        'status',
        'notes',
        'actual_outcome'
        // REMOVED: 'timeframe', 'direction', 'factors' - these are causing conflicts
    ];

    protected $casts = [
        'market_structure' => 'array',
        'confluence_factors' => 'array', // Keep only this one
        'missing_requirements' => 'array',
        'timeframe_sync' => 'boolean',
        'required_aoi' => 'boolean',
        'structure_shift' => 'boolean',
        'engulfing_pattern' => 'boolean',
        'is_valid_trade' => 'boolean',
        'analysis_date' => 'datetime',
        'confidence_score' => 'decimal:2'
    ];

    /**
     * Get the user that owns the analysis.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the trade associated with this analysis.
     */
    public function trade(): HasOne
    {
        return $this->hasOne(Trade::class, 'confluence_analysis_id');
    }

    /**
     * FIXED: Simplified accessor for confluence_factors only
     */
    public function getConfluenceFactorsAttribute($value)
    {
        return $value ? json_decode($value, true) : [];
    }

    /**
     * FIXED: Simplified mutator for confluence_factors only
     */
    public function setConfluenceFactorsAttribute($value)
    {
        $this->attributes['confluence_factors'] = is_array($value) ? json_encode($value) : $value;
    }

    /**
     * Check if this analysis has been exported to a trade.
     */
    public function hasAssociatedTrade(): bool
    {
        return $this->trade()->exists();
    }

    /**
     * Get the prediction accuracy based on associated trade outcome.
     */
    public function getPredictionAccuracy()
    {
        if (!$this->hasAssociatedTrade() || !$this->trade->profit) {
            return null;
        }

        $predictedDirection = $this->overall_direction;
        $actualDirection = $this->trade->profit > 0 ? 'bullish' : 'bearish';

        return $predictedDirection === $actualDirection ? 'correct' : 'incorrect';
    }

    /**
     * Update analysis status when associated trade is closed.
     */
    public function updateFromClosedTrade()
    {
        if ($this->hasAssociatedTrade() && !is_null($this->trade->profit)) {
            $this->update([
                'status' => 'completed',
                'actual_outcome' => $this->trade->profit > 0 ? 'profitable' : 'loss'
            ]);
        }
    }

    /**
     * Get the total confluence factors count.
     */
    public function getTotalFactorsCount(): int
    {
        $factors = $this->confluence_factors ?: [];
        return count(array_filter($factors, fn($value) => $value === true));
    }

    /**
     * Get the mandatory factors status.
     */
    public function getMandatoryFactorsStatus(): array
    {
        return [
            'timeframe_sync' => $this->timeframe_sync ?? false,
            'required_aoi' => $this->required_aoi ?? false,
            'structure_shift' => $this->structure_shift ?? false,
            'engulfing_pattern' => $this->engulfing_pattern ?? false
        ];
    }

    /**
     * Get formatted market structure string.
     */
    public function getFormattedMarketStructure(): string
    {
        $structure = [];

        if ($this->market_structure && is_array($this->market_structure)) {
            foreach ($this->market_structure as $timeframe => $direction) {
                if ($direction) {
                    $structure[] = "{$timeframe}: {$direction}";
                }
            }
        }

        return implode(', ', $structure);
    }

    /**
     * Get confluence factors summary.
     */
    public function getConfluenceFactorsSummary(): array
    {
        $factors = $this->confluence_factors ?: [];

        $summary = [
            'weekly' => [],
            'daily' => [],
            '4h' => [],
            '1h' => [],
            'entry' => [],
            'other' => []
        ];

        foreach ($factors as $factor => $value) {
            if ($value) {
                $factorName = str_replace(['weekly', 'daily', 'h4', 'h1', 'entry'], '', $factor);
                $factorName = ucfirst(str_replace('_', ' ', $factorName));

                if (str_starts_with($factor, 'weekly')) {
                    $summary['weekly'][] = $factorName;
                } elseif (str_starts_with($factor, 'daily')) {
                    $summary['daily'][] = $factorName;
                } elseif (str_starts_with($factor, 'h4')) {
                    $summary['4h'][] = $factorName;
                } elseif (str_starts_with($factor, 'h1')) {
                    $summary['1h'][] = $factorName;
                } elseif (str_starts_with($factor, 'entry')) {
                    $summary['entry'][] = $factorName;
                } else {
                    $summary['other'][] = $factorName;
                }
            }
        }

        return $summary;
    }

    /**
     * Scope to get analyses by confidence range.
     */
    public function scopeByConfidenceRange($query, $min, $max)
    {
        return $query->whereBetween('confidence_score', [$min, $max]);
    }

    /**
     * Scope to get valid trade analyses.
     */
    public function scopeValidTrades($query)
    {
        return $query->where('is_valid_trade', true);
    }

    /**
     * Scope to get analyses with associated trades.
     */
    public function scopeWithTrades($query)
    {
        return $query->whereHas('trade');
    }

    /**
     * Scope to get analyses by symbol.
     */
    public function scopeForSymbol($query, $symbol)
    {
        return $query->where('symbol', $symbol);
    }

    /**
     * Scope to get recent analyses.
     */
    public function scopeRecent($query, $days = 30)
    {
        return $query->where('analysis_date', '>=', now()->subDays($days));
    }

    /**
     * FIXED: Simplified boot method
     */
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($analysis) {
            // Ensure analysis_date is set
            if (!$analysis->analysis_date) {
                $analysis->analysis_date = now();
            }
        });
    }

    /**
     * Get performance metrics for a collection of analyses.
     */
    public static function getPerformanceMetrics($analyses)
    {
        if ($analyses->isEmpty()) {
            return [
                'total_analyses' => 0,
                'exported_to_trades' => 0,
                'avg_confidence' => 0,
                'prediction_accuracy' => 0,
                'high_confidence_count' => 0,
                'grade_distribution' => []
            ];
        }

        $exportedCount = $analyses->filter(fn($a) => $a->hasAssociatedTrade())->count();
        $avgConfidence = $analyses->avg('confidence_score');
        $highConfidenceCount = $analyses->filter(fn($a) => $a->confidence_score >= 80)->count();

        // Calculate prediction accuracy for completed trades
        $completedAnalyses = $analyses->filter(fn($a) => $a->hasAssociatedTrade() && !is_null($a->trade->profit));
        $accurateCount = $completedAnalyses->filter(fn($a) => $a->getPredictionAccuracy() === 'correct')->count();
        $predictionAccuracy = $completedAnalyses->count() > 0 ? ($accurateCount / $completedAnalyses->count()) * 100 : 0;

        // Grade distribution
        $gradeDistribution = $analyses->groupBy('grade')->map(fn($group) => $group->count())->toArray();

        return [
            'total_analyses' => $analyses->count(),
            'exported_to_trades' => $exportedCount,
            'avg_confidence' => round($avgConfidence, 1),
            'prediction_accuracy' => round($predictionAccuracy, 1),
            'high_confidence_count' => $highConfidenceCount,
            'grade_distribution' => $gradeDistribution
        ];
    }
}
