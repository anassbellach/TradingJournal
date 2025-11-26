<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Carbon\Carbon;

class Trade extends Model
{
    use HasFactory;

    // FIXED: Added all missing fields that your controller is trying to save
    protected $fillable = [
        'user_id',
        'trade_date',
        'symbol',
        'type',
        'volume',
        'open_price',
        'close_price',
        'entry_price', // ADDED
        'exit_price',  // ADDED
        'stop_loss',
        'take_profit',
        'profit',
        'pips',
        'commissions',
        'swap',
        'duration',
        'open_time',
        'close_time',
        'screenshot',
        'notes',
        'confluence_analysis_id',
        'meta_position_id',
        // ADDED: Confluence fields
        'setup',
        'direction',
        'trade_type',
        'option_type',
        'is_favorite',
        'confluence_score',
        'confluence_grade',
        'confluence_factors',
        'confluence_risk_level'
    ];

    protected $casts = [
        'trade_date' => 'date',
        'open_time' => 'datetime',
        'close_time' => 'datetime',
        'profit' => 'decimal:2',
        'open_price' => 'decimal:5',
        'close_price' => 'decimal:5',
        'entry_price' => 'decimal:5', // ADDED
        'exit_price' => 'decimal:5',  // ADDED
        'stop_loss' => 'decimal:5',
        'take_profit' => 'decimal:5',
        'volume' => 'decimal:2',
        'pips' => 'decimal:1',
        'commissions' => 'decimal:2',
        'swap' => 'decimal:2',
        'confluence_factors' => 'array', // ADDED
        'is_favorite' => 'boolean' // ADDED
    ];

    /**
     * Get the user that owns the trade.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the confluence analysis associated with this trade.
     */
    public function confluenceAnalysis(): BelongsTo
    {
        return $this->belongsTo(ConfluenceAnalysis::class, 'confluence_analysis_id');
    }

    /**
     * Check if this trade was created from a confluence analysis.
     */
    public function hasConfluenceAnalysis(): bool
    {
        return !is_null($this->confluence_analysis_id);
    }

    /**
     * Get the prediction accuracy if trade was based on confluence analysis.
     */
    public function getPredictionAccuracy()
    {
        if (!$this->hasConfluenceAnalysis() || !$this->confluenceAnalysis) {
            return null;
        }

        $predicted = $this->confluenceAnalysis->overall_direction;
        $actual = $this->profit > 0 ? 'bullish' : 'bearish';

        return $predicted === $actual ? 'correct' : 'incorrect';
    }

    /**
     * Scope to get trades with confluence analysis.
     */
    public function scopeWithConfluenceAnalysis($query)
    {
        return $query->whereNotNull('confluence_analysis_id')->with('confluenceAnalysis');
    }

    /**
     * Scope to get profitable trades.
     */
    public function scopeProfitable($query)
    {
        return $query->where('profit', '>', 0);
    }

    /**
     * Scope to get losing trades.
     */
    public function scopeLosing($query)
    {
        return $query->where('profit', '<', 0);
    }

    /**
     * Scope to get trades by symbol.
     */
    public function scopeForSymbol($query, $symbol)
    {
        return $query->where('symbol', $symbol);
    }

    /**
     * Scope to get trades within date range.
     */
    public function scopeBetweenDates($query, $startDate, $endDate)
    {
        return $query->whereBetween('trade_date', [$startDate, $endDate]);
    }

    /**
     * Get the trade's risk/reward ratio.
     */
    public function getRiskRewardRatio()
    {
        // FIXED: Use entry_price for consistency
        $entryPrice = $this->entry_price ?: $this->open_price;

        if (!$entryPrice || !$this->stop_loss || !$this->take_profit) {
            return null;
        }

        $risk = abs($entryPrice - $this->stop_loss);
        $reward = abs($this->take_profit - $entryPrice);

        return $risk > 0 ? round($reward / $risk, 2) : null;
    }

    /**
     * Get the trade's duration in human readable format.
     */
    public function getHumanDuration()
    {
        if (!$this->open_time || !$this->close_time) {
            return null;
        }

        $duration = $this->close_time->diff($this->open_time);

        if ($duration->days > 0) {
            return $duration->days . 'd ' . $duration->h . 'h ' . $duration->i . 'm';
        } elseif ($duration->h > 0) {
            return $duration->h . 'h ' . $duration->i . 'm';
        } else {
            return $duration->i . 'm ' . $duration->s . 's';
        }
    }

    /**
     * Check if the trade is currently open.
     */
    public function isOpen()
    {
        return is_null($this->close_time) || is_null($this->profit);
    }

    /**
     * Check if the trade hit stop loss.
     */
    public function hitStopLoss()
    {
        $closePrice = $this->exit_price ?: $this->close_price;
        $entryPrice = $this->entry_price ?: $this->open_price;

        if (!$closePrice || !$this->stop_loss || !$entryPrice) {
            return false;
        }

        $tolerance = 0.00001; // Small tolerance for price comparison

        return abs($closePrice - $this->stop_loss) <= $tolerance;
    }

    /**
     * Check if the trade hit take profit.
     */
    public function hitTakeProfit()
    {
        $closePrice = $this->exit_price ?: $this->close_price;
        $entryPrice = $this->entry_price ?: $this->open_price;

        if (!$closePrice || !$this->take_profit || !$entryPrice) {
            return false;
        }

        $tolerance = 0.00001; // Small tolerance for price comparison

        return abs($closePrice - $this->take_profit) <= $tolerance;
    }

    /**
     * Get trade performance metrics for a collection of trades.
     */
    public static function getPerformanceMetrics($trades)
    {
        if ($trades->isEmpty()) {
            return [
                'total_trades' => 0,
                'winning_trades' => 0,
                'losing_trades' => 0,
                'win_rate' => 0,
                'total_profit' => 0,
                'avg_win' => 0,
                'avg_loss' => 0,
                'profit_factor' => 0,
                'largest_win' => 0,
                'largest_loss' => 0,
                'avg_risk_reward' => 0
            ];
        }

        $winningTrades = $trades->filter(fn($trade) => $trade->profit > 0);
        $losingTrades = $trades->filter(fn($trade) => $trade->profit < 0);

        $totalProfit = $trades->sum('profit');
        $grossProfit = $winningTrades->sum('profit');
        $grossLoss = abs($losingTrades->sum('profit'));

        $profitFactor = $grossLoss > 0 ? $grossProfit / $grossLoss : ($grossProfit > 0 ? 999 : 0);

        // Calculate average risk/reward ratio
        $tradesWithRR = $trades->filter(fn($trade) => $trade->getRiskRewardRatio() !== null);
        $avgRiskReward = $tradesWithRR->isEmpty() ? 0 : $tradesWithRR->avg(fn($trade) => $trade->getRiskRewardRatio());

        return [
            'total_trades' => $trades->count(),
            'winning_trades' => $winningTrades->count(),
            'losing_trades' => $losingTrades->count(),
            'win_rate' => round(($winningTrades->count() / $trades->count()) * 100, 2),
            'total_profit' => round($totalProfit, 2),
            'avg_win' => $winningTrades->isEmpty() ? 0 : round($winningTrades->avg('profit'), 2),
            'avg_loss' => $losingTrades->isEmpty() ? 0 : round($losingTrades->avg('profit'), 2),
            'profit_factor' => round($profitFactor, 2),
            'largest_win' => $winningTrades->isEmpty() ? 0 : round($winningTrades->max('profit'), 2),
            'largest_loss' => $losingTrades->isEmpty() ? 0 : round($losingTrades->min('profit'), 2),
            'avg_risk_reward' => round($avgRiskReward, 2),
            'total_volume' => round($trades->sum('volume'), 2),
            'avg_duration' => self::calculateAverageDuration($trades)
        ];
    }

    /**
     * Calculate average trade duration.
     */
    private static function calculateAverageDuration($trades)
    {
        $tradesWithDuration = $trades->filter(function ($trade) {
            return $trade->open_time && $trade->close_time;
        });

        if ($tradesWithDuration->isEmpty()) {
            return null;
        }

        $totalSeconds = $tradesWithDuration->sum(function ($trade) {
            return $trade->close_time->diffInSeconds($trade->open_time);
        });

        $avgSeconds = $totalSeconds / $tradesWithDuration->count();

        return gmdate('H:i:s', $avgSeconds);
    }

    /**
     * Get confluence-based vs manual trade performance comparison.
     */
    public static function getConfluenceVsManualPerformance($userId)
    {
        $confluenceTrades = self::where('user_id', $userId)
            ->whereNotNull('confluence_analysis_id')
            ->get();

        $manualTrades = self::where('user_id', $userId)
            ->whereNull('confluence_analysis_id')
            ->get();

        return [
            'confluence_based' => self::getPerformanceMetrics($confluenceTrades),
            'manual_trades' => self::getPerformanceMetrics($manualTrades),
            'confluence_accuracy' => self::getConfluenceAccuracy($confluenceTrades)
        ];
    }

    /**
     * Calculate confluence prediction accuracy.
     */
    private static function getConfluenceAccuracy($confluenceTrades)
    {
        if ($confluenceTrades->isEmpty()) {
            return null;
        }

        $accurateCount = 0;
        $totalCount = 0;

        foreach ($confluenceTrades as $trade) {
            if ($trade->confluenceAnalysis) {
                $totalCount++;
                if ($trade->getPredictionAccuracy() === 'correct') {
                    $accurateCount++;
                }
            }
        }

        return $totalCount > 0 ? round(($accurateCount / $totalCount) * 100, 2) : 0;
    }

    /**
     * Update the related confluence analysis when trade is closed.
     */
    public function updateConfluenceAnalysis()
    {
        if ($this->hasConfluenceAnalysis() && $this->confluenceAnalysis && !is_null($this->profit)) {
            $this->confluenceAnalysis->updateFromClosedTrade();
        }
    }

    /**
     * Boot method to handle model events.
     */
    protected static function boot()
    {
        parent::boot();

        // Update confluence analysis when trade is updated
        static::updated(function ($trade) {
            if ($trade->wasChanged('profit') || $trade->wasChanged('close_time')) {
                $trade->updateConfluenceAnalysis();
            }
        });
    }

    /**
     * Get trades that were based on confluence analysis.
     */
    public static function getConfluenceBasedTrades($userId)
    {
        return self::where('user_id', $userId)
            ->whereNotNull('confluence_analysis_id')
            ->with(['confluenceAnalysis'])
            ->orderBy('trade_date', 'desc')
            ->get();
    }

    /**
     * Get manual trades (not based on confluence analysis).
     */
    public static function getManualTrades($userId)
    {
        return self::where('user_id', $userId)
            ->whereNull('confluence_analysis_id')
            ->orderBy('trade_date', 'desc')
            ->get();
    }

    /**
     * Get comprehensive confluence vs manual performance comparison.
     */
    public static function getDetailedConfluenceComparison($userId)
    {
        $confluenceTrades = self::getConfluenceBasedTrades($userId);
        $manualTrades = self::getManualTrades($userId);

        $comparison = [
            'confluence_based' => [
                'performance' => self::getPerformanceMetrics($confluenceTrades),
                'confidence_breakdown' => self::getConfidenceBreakdown($confluenceTrades),
                'prediction_accuracy' => self::getConfluenceAccuracy($confluenceTrades),
                'avg_confidence' => $confluenceTrades->avg(fn($t) => $t->confluenceAnalysis ? $t->confluenceAnalysis->confidence_score : 0),
                'risk_assessment_accuracy' => self::getRiskAssessmentAccuracy($confluenceTrades)
            ],
            'manual_trades' => [
                'performance' => self::getPerformanceMetrics($manualTrades),
                'total_trades' => $manualTrades->count()
            ],
            'overall_comparison' => [
                'confluence_advantage' => self::calculateConfluenceAdvantage($confluenceTrades, $manualTrades),
                'recommendation' => self::generateTradingRecommendation($confluenceTrades, $manualTrades)
            ]
        ];

        return $comparison;
    }

    /**
     * Get confidence level breakdown for confluence trades.
     */
    private static function getConfidenceBreakdown($confluenceTrades)
    {
        $breakdown = [
            '90-100%' => ['trades' => collect(), 'range' => [90, 100]],
            '80-89%' => ['trades' => collect(), 'range' => [80, 89]],
            '70-79%' => ['trades' => collect(), 'range' => [70, 79]],
            '60-69%' => ['trades' => collect(), 'range' => [60, 69]],
            '50-59%' => ['trades' => collect(), 'range' => [50, 59]]
        ];

        foreach ($confluenceTrades as $trade) {
            if ($trade->confluenceAnalysis) {
                $confidence = $trade->confluenceAnalysis->confidence_score;

                foreach ($breakdown as $range => &$data) {
                    if ($confidence >= $data['range'][0] && $confidence <= $data['range'][1]) {
                        $data['trades']->push($trade);
                        break;
                    }
                }
            }
        }

        // Calculate metrics for each range
        foreach ($breakdown as $range => &$data) {
            if ($data['trades']->isNotEmpty()) {
                $data['performance'] = self::getPerformanceMetrics($data['trades']);
                $data['count'] = $data['trades']->count();
            } else {
                $data['performance'] = null;
                $data['count'] = 0;
            }
            unset($data['trades']); // Remove trades collection from output
        }

        return $breakdown;
    }

    /**
     * Calculate risk assessment accuracy.
     */
    private static function getRiskAssessmentAccuracy($confluenceTrades)
    {
        $accuracyData = [
            'low_risk_accuracy' => 0,
            'medium_risk_accuracy' => 0,
            'high_risk_accuracy' => 0,
            'overall_accuracy' => 0
        ];

        $riskGroups = [
            'low' => ['trades' => collect(), 'correct' => 0],
            'medium' => ['trades' => collect(), 'correct' => 0],
            'high' => ['trades' => collect(), 'correct' => 0]
        ];

        foreach ($confluenceTrades as $trade) {
            if ($trade->confluenceAnalysis && isset($trade->confluenceAnalysis->risk_level)) {
                $riskLevel = $trade->confluenceAnalysis->risk_level;
                $riskGroups[$riskLevel]['trades']->push($trade);

                // Assess if risk assessment was accurate
                $wasAccurate = self::assessRiskAccuracy($trade, $riskLevel);
                if ($wasAccurate) {
                    $riskGroups[$riskLevel]['correct']++;
                }
            }
        }

        // Calculate accuracy percentages
        $totalCorrect = 0;
        $totalTrades = 0;

        foreach ($riskGroups as $risk => $data) {
            $count = $data['trades']->count();
            if ($count > 0) {
                $accuracy = round(($data['correct'] / $count) * 100, 2);
                $accuracyData[$risk . '_risk_accuracy'] = $accuracy;
                $totalCorrect += $data['correct'];
                $totalTrades += $count;
            }
        }

        if ($totalTrades > 0) {
            $accuracyData['overall_accuracy'] = round(($totalCorrect / $totalTrades) * 100, 2);
        }

        return $accuracyData;
    }

    /**
     * Assess if risk assessment was accurate for a trade.
     */
    private static function assessRiskAccuracy($trade, $riskLevel)
    {
        if (!$trade->profit) {
            return null; // Can't assess incomplete trades
        }

        $profitPercent = abs($trade->profit / 1000) * 100; // Assuming $1000 base for percentage calc

        switch ($riskLevel) {
            case 'low':
                // Low risk should have smaller losses and more consistent profits
                return $trade->profit >= -50; // Max $50 loss for low risk
            case 'medium':
                // Medium risk can have moderate losses
                return $trade->profit >= -150; // Max $150 loss for medium risk
            case 'high':
                // High risk can have larger losses but should be compensated by larger wins
                return true; // Always accurate for high risk (expected volatility)
            default:
                return false;
        }
    }

    /**
     * Calculate the advantage of using confluence analysis.
     */
    private static function calculateConfluenceAdvantage($confluenceTrades, $manualTrades)
    {
        if ($confluenceTrades->isEmpty() || $manualTrades->isEmpty()) {
            return null;
        }

        $confluenceMetrics = self::getPerformanceMetrics($confluenceTrades);
        $manualMetrics = self::getPerformanceMetrics($manualTrades);

        return [
            'win_rate_improvement' => round($confluenceMetrics['win_rate'] - $manualMetrics['win_rate'], 2),
            'profit_factor_improvement' => round($confluenceMetrics['profit_factor'] - $manualMetrics['profit_factor'], 2),
            'avg_win_improvement' => round($confluenceMetrics['avg_win'] - $manualMetrics['avg_win'], 2),
            'total_profit_difference' => round($confluenceMetrics['total_profit'] - $manualMetrics['total_profit'], 2),
            'avg_risk_reward_improvement' => round($confluenceMetrics['avg_risk_reward'] - $manualMetrics['avg_risk_reward'], 2)
        ];
    }

    /**
     * Generate trading recommendation based on performance comparison.
     */
    private static function generateTradingRecommendation($confluenceTrades, $manualTrades)
    {
        if ($confluenceTrades->isEmpty() && $manualTrades->isEmpty()) {
            return 'Insufficient data to generate recommendations.';
        }

        if ($confluenceTrades->isEmpty()) {
            return 'Start using confluence analysis to improve your trading decisions.';
        }

        if ($manualTrades->isEmpty()) {
            return 'Continue using confluence analysis and consider analyzing more factors.';
        }

        $advantage = self::calculateConfluenceAdvantage($confluenceTrades, $manualTrades);

        if ($advantage['win_rate_improvement'] > 10) {
            return 'Confluence analysis significantly improves your win rate. Prioritize confluence-based trades.';
        } elseif ($advantage['win_rate_improvement'] > 5) {
            return 'Confluence analysis shows moderate improvement. Continue using it while refining your factors.';
        } elseif ($advantage['win_rate_improvement'] > 0) {
            return 'Confluence analysis shows slight improvement. Focus on higher-confidence setups.';
        } else {
            return 'Review your confluence factors and methodology. Consider adjusting your analysis approach.';
        }
    }

    /**
     * Get trades with confluence analysis grouped by performance.
     */
    public static function getConfluenceTradesByPerformance($userId)
    {
        $trades = self::getConfluenceBasedTrades($userId);

        return [
            'high_performers' => $trades->filter(function ($trade) {
                return $trade->confluenceAnalysis &&
                    $trade->confluenceAnalysis->confidence_score >= 80 &&
                    $trade->profit > 0;
            }),
            'medium_performers' => $trades->filter(function ($trade) {
                return $trade->confluenceAnalysis &&
                    $trade->confluenceAnalysis->confidence_score >= 60 &&
                    $trade->confluenceAnalysis->confidence_score < 80;
            }),
            'low_performers' => $trades->filter(function ($trade) {
                return $trade->confluenceAnalysis &&
                    $trade->confluenceAnalysis->confidence_score < 60;
            }),
            'failed_predictions' => $trades->filter(function ($trade) {
                return $trade->getPredictionAccuracy() === 'incorrect';
            })
        ];
    }

    /**
     * Get monthly confluence vs manual comparison.
     */
    public static function getMonthlyConfluenceComparison($userId, $months = 6)
    {
        $startDate = now()->subMonths($months)->startOfMonth();

        $monthlyData = [];

        for ($i = 0; $i < $months; $i++) {
            $monthStart = $startDate->copy()->addMonths($i);
            $monthEnd = $monthStart->copy()->endOfMonth();

            $confluenceTrades = self::where('user_id', $userId)
                ->whereNotNull('confluence_analysis_id')
                ->whereBetween('trade_date', [$monthStart, $monthEnd])
                ->get();

            $manualTrades = self::where('user_id', $userId)
                ->whereNull('confluence_analysis_id')
                ->whereBetween('trade_date', [$monthStart, $monthEnd])
                ->get();

            $monthlyData[] = [
                'month' => $monthStart->format('Y-m'),
                'month_name' => $monthStart->format('F Y'),
                'confluence' => self::getPerformanceMetrics($confluenceTrades),
                'manual' => self::getPerformanceMetrics($manualTrades)
            ];
        }

        return $monthlyData;
    }

    /**
     * Get confidence score effectiveness over time.
     */
    public static function getConfidenceEffectivenessOverTime($userId, $months = 3)
    {
        $startDate = now()->subMonths($months);

        $trades = self::where('user_id', $userId)
            ->whereNotNull('confluence_analysis_id')
            ->where('trade_date', '>=', $startDate)
            ->with('confluenceAnalysis')
            ->get();

        $effectivenessData = [];

        // Group by confidence ranges
        $confidenceRanges = [
            '90+' => [90, 100],
            '80-89' => [80, 89],
            '70-79' => [70, 79],
            '60-69' => [60, 69],
            '50-59' => [50, 59]
        ];

        foreach ($confidenceRanges as $range => $bounds) {
            $rangeTrades = $trades->filter(function ($trade) use ($bounds) {
                if (!$trade->confluenceAnalysis) return false;
                $confidence = $trade->confluenceAnalysis->confidence_score;
                return $confidence >= $bounds[0] && $confidence <= $bounds[1];
            });

            if ($rangeTrades->isNotEmpty()) {
                $successfulTrades = $rangeTrades->filter(fn($t) => $t->profit > 0);

                $effectivenessData[] = [
                    'confidence_range' => $range,
                    'total_trades' => $rangeTrades->count(),
                    'successful_trades' => $successfulTrades->count(),
                    'success_rate' => round(($successfulTrades->count() / $rangeTrades->count()) * 100, 2),
                    'avg_profit' => round($rangeTrades->avg('profit'), 2),
                    'total_profit' => round($rangeTrades->sum('profit'), 2)
                ];
            }
        }

        return $effectivenessData;
    }

    /**
     * Get the most profitable confluence setup.
     */
    public static function getMostProfitableConfluenceSetup($userId)
    {
        $trades = self::getConfluenceBasedTrades($userId);

        if ($trades->isEmpty()) {
            return null;
        }

        $mostProfitable = $trades->sortByDesc('profit')->first();

        if ($mostProfitable && $mostProfitable->confluenceAnalysis) {
            return [
                'trade' => $mostProfitable,
                'analysis' => $mostProfitable->confluenceAnalysis,
                'factors' => $mostProfitable->confluenceAnalysis->confluence_factors,
                'confidence' => $mostProfitable->confluenceAnalysis->confidence_score,
                'profit' => $mostProfitable->profit,
                'symbol' => $mostProfitable->symbol,
                'direction' => $mostProfitable->confluenceAnalysis->overall_direction
            ];
        }

        return null;
    }

    /**
     * Generate confluence trading insights.
     */
    public static function generateConfluenceInsights($userId)
    {
        $insights = [];

        // Get all confluence trades
        $confluenceTrades = self::getConfluenceBasedTrades($userId);

        if ($confluenceTrades->count() < 5) {
            return ['message' => 'Need at least 5 confluence-based trades to generate insights.'];
        }

        // Confidence vs Success correlation
        $highConfidenceTrades = $confluenceTrades->filter(fn($t) => $t->confluenceAnalysis && $t->confluenceAnalysis->confidence_score >= 80);
        $lowConfidenceTrades = $confluenceTrades->filter(fn($t) => $t->confluenceAnalysis && $t->confluenceAnalysis->confidence_score < 60);

        if ($highConfidenceTrades->isNotEmpty() && $lowConfidenceTrades->isNotEmpty()) {
            $highSuccess = $highConfidenceTrades->filter(fn($t) => $t->profit > 0)->count() / $highConfidenceTrades->count();
            $lowSuccess = $lowConfidenceTrades->filter(fn($t) => $t->profit > 0)->count() / $lowConfidenceTrades->count();

            if ($highSuccess > $lowSuccess + 0.2) {
                $insights[] = [
                    'type' => 'confidence_correlation',
                    'message' => 'Your high-confidence analyses (80%+) significantly outperform lower confidence setups.',
                    'recommendation' => 'Focus on trades with 80%+ confluence confidence.',
                    'data' => [
                        'high_confidence_success' => round($highSuccess * 100, 1),
                        'low_confidence_success' => round($lowSuccess * 100, 1)
                    ]
                ];
            }
        }

        // Most profitable setup
        $bestSetup = self::getMostProfitableConfluenceSetup($userId);
        if ($bestSetup) {
            $insights[] = [
                'type' => 'best_setup',
                'message' => "Your most profitable confluence trade was {$bestSetup['symbol']} with {$bestSetup['confidence']}% confidence.",
                'recommendation' => 'Look for similar setups with comparable factor combinations.',
                'data' => $bestSetup
            ];
        }

        // Symbol performance insights
        $symbolPerformance = $confluenceTrades->groupBy('symbol')->map(function ($trades, $symbol) {
            $profitable = $trades->filter(fn($t) => $t->profit > 0);
            return [
                'symbol' => $symbol,
                'total_trades' => $trades->count(),
                'success_rate' => round(($profitable->count() / $trades->count()) * 100, 2),
                'total_profit' => round($trades->sum('profit'), 2)
            ];
        })->sortByDesc('success_rate');

        $bestSymbol = $symbolPerformance->first();
        if ($bestSymbol && $bestSymbol['total_trades'] >= 3) {
            $insights[] = [
                'type' => 'symbol_performance',
                'message' => "Your confluence analysis works best on {$bestSymbol['symbol']} with {$bestSymbol['success_rate']}% success rate.",
                'recommendation' => 'Consider focusing more confluence analyses on this symbol.',
                'data' => $bestSymbol
            ];
        }

        return $insights;
    }
}
