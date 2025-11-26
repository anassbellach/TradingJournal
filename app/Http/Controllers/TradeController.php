<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use App\Models\Trade;
use App\Models\ConfluenceAnalysis;

class TradeController extends Controller
{
    /**
     * NEW: Handle journal index with optional confluence data from URL
     */
    public function indexWithConfluence(Request $request)
    {
        // Get trades for the authenticated user with confluence analysis data
        $trades = Auth::user()->trades()
            ->with('confluenceAnalysis')
            ->latest()
            ->get()
            ->map(function ($trade) {
                // Add confluence data directly to trade object for easier access in frontend
                if ($trade->confluenceAnalysis) {
                    $trade->confluence_score = $trade->confluenceAnalysis->confidence_score;
                    $trade->confluence_grade = $trade->confluenceAnalysis->grade;
                    $trade->confluence_risk_level = $trade->confluenceAnalysis->risk_level;
                    $trade->confluence_factors = $trade->confluenceAnalysis->confluence_factors;
                    $trade->confluence_analysis = true;
                } else {
                    $trade->confluence_analysis = false;
                }
                return $trade;
            });

        // Check if we have confluence data in the URL parameters
        $confluenceData = null;
        if ($request->get('confluence_analysis') === 'true') {
            try {
                // Parse confluence data from URL parameters
                $confluenceData = [
                    'symbol' => $request->get('symbol', 'GBPJPY'),
                    'score' => (int) $request->get('score', 0),
                    'grade' => $request->get('grade', 'C'),
                    'direction' => $request->get('direction', 'bullish'),
                    'risk_level' => $request->get('risk_level', 'medium'),
                    'market_structure' => $request->get('market_structure') ? json_decode($request->get('market_structure'), true) : [],
                    'confluence_factors' => $request->get('confluence_factors') ? json_decode($request->get('confluence_factors'), true) : [],
                    'notes_prefix' => $request->get('notes_prefix') ? urldecode($request->get('notes_prefix')) : '',
                    'timeframe_sync' => $request->get('timeframe_sync') === 'true',
                    'required_aoi' => $request->get('required_aoi') === 'true',
                    'structure_shift' => $request->get('structure_shift') === 'true',
                    'engulfing_pattern' => $request->get('engulfing_pattern') === 'true'
                ];

                \Log::info('Confluence data parsed from URL:', $confluenceData);
            } catch (\Exception $e) {
                \Log::error('Error parsing confluence data from URL: ' . $e->getMessage());
                $confluenceData = null;
            }
        }

        return Inertia::render('Journal/Index', [
            'trades' => $trades,
            'confluenceData' => $confluenceData // Pass confluence data to the frontend
        ]);
    }

    public function index()
    {
        // Get trades for the authenticated user with confluence analysis data
        $trades = Auth::user()->trades()
            ->with('confluenceAnalysis')
            ->latest()
            ->get()
            ->map(function ($trade) {
                // Add confluence data directly to trade object for easier access in frontend
                if ($trade->confluenceAnalysis) {
                    $trade->confluence_score = $trade->confluenceAnalysis->confidence_score;
                    $trade->confluence_grade = $trade->confluenceAnalysis->grade;
                    $trade->confluence_risk_level = $trade->confluenceAnalysis->risk_level;
                    $trade->confluence_factors = $trade->confluenceAnalysis->confluence_factors;
                    $trade->confluence_analysis = true;
                } else {
                    $trade->confluence_analysis = false;
                }
                return $trade;
            });

        return Inertia::render('Journal/Index', [
            'trades' => $trades
        ]);
    }

    public function store(Request $request)
    {
        // FIXED: Updated validation rules - removed trade_count, made volume required
        $validated = $request->validate([
            'trade_date' => 'required|date',
            'symbol' => 'required|string|max:10',
            'type' => 'required|string|in:BUY,SELL,long,short',
            'volume' => 'required|numeric|min:0.01', // This is the main field Laravel expects
            'profit' => 'nullable|numeric',
            'pips' => 'nullable|numeric',
            'entry_price' => 'required|numeric|min:0.01', // Made required for better validation
            'exit_price' => 'nullable|numeric',
            'stop_loss' => 'nullable|numeric',
            'take_profit' => 'nullable|numeric',
            'commissions' => 'nullable|numeric',
            'swap' => 'nullable|numeric',
            'setup' => 'nullable|string',
            'direction' => 'nullable|string',
            'trade_type' => 'nullable|string',
            'option_type' => 'nullable|string',
            'is_favorite' => 'nullable|boolean',
            'notes' => 'nullable|string|max:2000',

            // Confluence fields
            'confluence_analysis' => 'nullable|boolean',
            'confluence_score' => 'nullable|integer|min:0|max:100',
            'confluence_grade' => 'nullable|string|max:10',
            'confluence_factors' => 'nullable|array',
            'confluence_risk_level' => 'nullable|string|in:low,medium,high',
            'confluence_analysis_data' => 'nullable|array'
        ]);

        try {
            $confluenceAnalysisId = null;

            // FIXED: If this is a confluence trade, save the analysis first with correct field mapping
            if ($validated['confluence_analysis'] && isset($validated['confluence_analysis_data'])) {
                $analysisData = $validated['confluence_analysis_data'];

                // CRITICAL: Only use fields that exist in your confluence_analyses table
                $confluenceAnalysis = ConfluenceAnalysis::create([
                    'user_id' => Auth::id(),
                    'symbol' => $validated['symbol'],
                    'market_structure' => $analysisData['market_structure'] ?? [],
                    'confluence_factors' => $validated['confluence_factors'] ?? $analysisData['confluence_factors'] ?? [],
                    'confidence_score' => $validated['confluence_score'] ?? $analysisData['score'],
                    'grade' => $validated['confluence_grade'] ?? $analysisData['grade'],
                    'is_valid_trade' => true, // If we're creating a trade, it was valid
                    'missing_requirements' => [],
                    'timeframe_sync' => $analysisData['timeframe_sync'] ?? true,
                    'required_aoi' => $analysisData['required_aoi'] ?? true,
                    'structure_shift' => $analysisData['structure_shift'] ?? true,
                    'engulfing_pattern' => $analysisData['engulfing_pattern'] ?? true,
                    'overall_direction' => $analysisData['direction'] ?? 'neutral',
                    'risk_level' => $validated['confluence_risk_level'] ?? $analysisData['risk_level'] ?? 'medium',
                    'analysis_date' => now(),
                    'status' => 'exported_to_journal'
                    // REMOVED: Any fields that don't exist in the database
                ]);

                $confluenceAnalysisId = $confluenceAnalysis->id;
            }

            // FIXED: Create the trade with proper field mapping
            $trade = Auth::user()->trades()->create([
                'trade_date' => $validated['trade_date'],
                'symbol' => $validated['symbol'],
                'type' => $validated['type'],
                'volume' => $validated['volume'], // Use volume as the main field
                'profit' => $validated['profit'] ?? 0,
                'pips' => $validated['pips'],
                'entry_price' => $validated['entry_price'],
                'exit_price' => $validated['exit_price'],
                'stop_loss' => $validated['stop_loss'],
                'take_profit' => $validated['take_profit'],
                'commissions' => $validated['commissions'] ?? 0,
                'swap' => $validated['swap'] ?? 0,
                'setup' => $validated['setup'],
                'direction' => $validated['direction'],
                'trade_type' => $validated['trade_type'],
                'option_type' => $validated['option_type'],
                'is_favorite' => $validated['is_favorite'] ?? false,
                'notes' => $validated['notes'],

                // Confluence fields
                'confluence_analysis_id' => $confluenceAnalysisId,
                'confluence_score' => $validated['confluence_score'],
                'confluence_grade' => $validated['confluence_grade'],
                'confluence_factors' => $validated['confluence_factors'],
                'confluence_risk_level' => $validated['confluence_risk_level']
            ]);

            $message = $confluenceAnalysisId ?
                'Confluence trade added successfully!' :
                'Trade added successfully!';

            return redirect()->back()->with('success', $message);

        } catch (\Exception $e) {
            \Log::error('Trade creation failed: ' . $e->getMessage(), [
                'validated_data' => $validated,
                'user_id' => Auth::id()
            ]);

            return redirect()->back()->with('error', 'Failed to save trade: ' . $e->getMessage());
        }
    }

    public function update(Request $request, $id)
    {
        $trade = Auth::user()->trades()->findOrFail($id);

        // FIXED: Updated validation rules for update
        $validated = $request->validate([
            'trade_date' => 'required|date',
            'symbol' => 'required|string|max:10',
            'type' => 'required|string|in:BUY,SELL,long,short',
            'volume' => 'required|numeric|min:0.01',
            'profit' => 'nullable|numeric',
            'pips' => 'nullable|numeric',
            'entry_price' => 'required|numeric|min:0.01',
            'exit_price' => 'nullable|numeric',
            'stop_loss' => 'nullable|numeric',
            'take_profit' => 'nullable|numeric',
            'commissions' => 'nullable|numeric',
            'swap' => 'nullable|numeric',
            'setup' => 'nullable|string',
            'direction' => 'nullable|string',
            'trade_type' => 'nullable|string',
            'option_type' => 'nullable|string',
            'is_favorite' => 'nullable|boolean',
            'notes' => 'nullable|string|max:2000',

            // Confluence fields
            'confluence_analysis' => 'nullable|boolean',
            'confluence_score' => 'nullable|integer|min:0|max:100',
            'confluence_grade' => 'nullable|string|max:10',
            'confluence_factors' => 'nullable|array',
            'confluence_risk_level' => 'nullable|string|in:low,medium,high'
        ]);

        // FIXED: Update confluence fields if they exist
        $updateData = [
            'trade_date' => $validated['trade_date'],
            'symbol' => $validated['symbol'],
            'type' => $validated['type'],
            'volume' => $validated['volume'],
            'profit' => $validated['profit'],
            'pips' => $validated['pips'],
            'entry_price' => $validated['entry_price'],
            'exit_price' => $validated['exit_price'],
            'stop_loss' => $validated['stop_loss'],
            'take_profit' => $validated['take_profit'],
            'commissions' => $validated['commissions'],
            'swap' => $validated['swap'],
            'setup' => $validated['setup'],
            'direction' => $validated['direction'],
            'trade_type' => $validated['trade_type'],
            'option_type' => $validated['option_type'],
            'is_favorite' => $validated['is_favorite'],
            'notes' => $validated['notes']
        ];

        // Add confluence fields if they exist
        if (isset($validated['confluence_score'])) {
            $updateData['confluence_score'] = $validated['confluence_score'];
        }
        if (isset($validated['confluence_grade'])) {
            $updateData['confluence_grade'] = $validated['confluence_grade'];
        }
        if (isset($validated['confluence_factors'])) {
            $updateData['confluence_factors'] = $validated['confluence_factors'];
        }
        if (isset($validated['confluence_risk_level'])) {
            $updateData['confluence_risk_level'] = $validated['confluence_risk_level'];
        }

        $trade->update($updateData);

        return redirect()->back()->with('success', 'Trade updated successfully!');
    }

    public function destroy($id)
    {
        $trade = Auth::user()->trades()->findOrFail($id);
        $trade->delete();

        return redirect()->back()->with('success', 'Trade deleted successfully!');
    }

    public function getEquityData(Request $request = null)
    {
        // Get REAL trades for the authenticated user only
        $userTrades = Auth::user()->trades()
            ->with('confluenceAnalysis')
            ->orderBy('trade_date', 'asc')
            ->get();

        // If no trades exist, return empty data
        if ($userTrades->isEmpty()) {
            return Inertia::render('EquityGraph/Index', [
                'equityData' => [],
                'rawTradeData' => [],
                'initialBalance' => 200000,
                'metrics' => $this->getEmptyMetrics()
            ]);
        }

        // Convert real trades to the format your frontend expects
        $equityData = [];
        $rawTradeData = [];
        $cumulativeProfit = 0;
        $initialBalance = 200000;

        foreach ($userTrades as $trade) {
            $cumulativeProfit += $trade->profit;

            $equityData[] = [
                'date' => $trade->trade_date->format('Y-m-d'),
                'equity' => round($cumulativeProfit, 2),
                'tradeId' => $trade->id,
                'isConfluenceBased' => !is_null($trade->confluence_analysis_id)
            ];

            $rawTradeData[] = [
                'id' => $trade->id,
                'trade_date' => $trade->trade_date->format('Y-m-d H:i:s'),
                'open_time' => $trade->trade_date->format('Y-m-d H:i:s'),
                'close_time' => $trade->trade_date->format('Y-m-d H:i:s'),
                'symbol' => $trade->symbol,
                'volume' => $trade->volume,
                'profit' => $trade->profit,
                'pips' => $trade->pips ?? 0,
                'type' => $trade->type,
                'commissions' => $trade->commissions ?? 0,
                'swap' => $trade->swap ?? 0,
                'confluence_analysis_id' => $trade->confluence_analysis_id,
                'confluence_score' => $trade->confluenceAnalysis ? $trade->confluenceAnalysis->confidence_score : null,
                'confluence_grade' => $trade->confluenceAnalysis ? $trade->confluenceAnalysis->grade : null
            ];
        }

        // Calculate metrics based on real user data
        $metrics = $this->calculateEquityMetrics(collect($rawTradeData));

        return Inertia::render('EquityGraph/Index', [
            'equityData' => $equityData,
            'rawTradeData' => $rawTradeData,
            'initialBalance' => $initialBalance,
            'metrics' => $metrics,
            'confluenceMetrics' => $this->getConfluenceMetrics($userTrades)
        ]);
    }

    /**
     * Filter equity data based on date range for the authenticated user
     */
    public function filterEquityData(Request $request)
    {
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $tradeType = $request->get('trade_type'); // 'all', 'confluence', 'manual'

        $query = Auth::user()->trades()
            ->with('confluenceAnalysis')
            ->orderBy('trade_date', 'asc');

        if ($startDate && $endDate) {
            $query->whereBetween('trade_date', [$startDate, $endDate]);
        }

        // Filter by trade type
        if ($tradeType === 'confluence') {
            $query->whereNotNull('confluence_analysis_id');
        } elseif ($tradeType === 'manual') {
            $query->whereNull('confluence_analysis_id');
        }

        $userTrades = $query->get();

        // Process filtered trades the same way as getEquityData
        $equityData = [];
        $rawTradeData = [];
        $cumulativeProfit = 0;

        foreach ($userTrades as $trade) {
            $cumulativeProfit += $trade->profit;

            $equityData[] = [
                'date' => $trade->trade_date->format('Y-m-d'),
                'equity' => round($cumulativeProfit, 2),
                'tradeId' => $trade->id,
                'isConfluenceBased' => !is_null($trade->confluence_analysis_id)
            ];

            $rawTradeData[] = [
                'id' => $trade->id,
                'trade_date' => $trade->trade_date->format('Y-m-d H:i:s'),
                'open_time' => $trade->trade_date->format('Y-m-d H:i:s'),
                'close_time' => $trade->trade_date->format('Y-m-d H:i:s'),
                'symbol' => $trade->symbol,
                'volume' => $trade->volume,
                'profit' => $trade->profit,
                'pips' => $trade->pips ?? 0,
                'type' => $trade->type,
                'commissions' => $trade->commissions ?? 0,
                'swap' => $trade->swap ?? 0,
                'confluence_analysis_id' => $trade->confluence_analysis_id,
                'confluence_score' => $trade->confluenceAnalysis ? $trade->confluenceAnalysis->confidence_score : null,
                'confluence_grade' => $trade->confluenceAnalysis ? $trade->confluenceAnalysis->grade : null
            ];
        }

        $metrics = $this->calculateEquityMetrics(collect($rawTradeData));

        return response()->json([
            'equityData' => $equityData,
            'rawTradeData' => $rawTradeData,
            'metrics' => $metrics,
            'confluenceMetrics' => $this->getConfluenceMetrics($userTrades)
        ]);
    }

    /**
     * Display the specified trade (only if it belongs to the authenticated user).
     */
    public function show($id)
    {
        $trade = Auth::user()->trades()
            ->with('confluenceAnalysis')
            ->findOrFail($id);

        // Add confluence data for easier frontend access
        if ($trade->confluenceAnalysis) {
            $trade->confluence_score = $trade->confluenceAnalysis->confidence_score;
            $trade->confluence_grade = $trade->confluenceAnalysis->grade;
            $trade->confluence_risk_level = $trade->confluenceAnalysis->risk_level;
            $trade->confluence_factors = $trade->confluenceAnalysis->confluence_factors;
            $trade->confluence_market_structure = $trade->confluenceAnalysis->market_structure;
            $trade->confluence_analysis = true;
        } else {
            $trade->confluence_analysis = false;
        }

        return Inertia::render('Journal/Show', [
            'trade' => $trade
        ]);
    }

    /**
     * Upload a screenshot for a specific trade (only if it belongs to the authenticated user)
     */
    public function uploadScreenshot(Request $request, $id)
    {
        $trade = Auth::user()->trades()->findOrFail($id);

        $request->validate([
            'screenshot' => 'required|image|max:10240' // Max 10MB
        ]);

        if ($request->hasFile('screenshot')) {
            $path = $request->file('screenshot')->store('trade-screenshots', 'public');
            $trade->screenshot = '/storage/' . $path;
            $trade->save();

            return response()->json([
                'url' => $trade->screenshot
            ]);
        }

        return response()->json(['error' => 'No file uploaded'], 400);
    }

    /**
     * Get confluence-specific metrics
     */
    private function getConfluenceMetrics($trades)
    {
        $confluenceTrades = $trades->filter(fn($trade) => !is_null($trade->confluence_analysis_id));
        $manualTrades = $trades->filter(fn($trade) => is_null($trade->confluence_analysis_id));

        $confluenceMetrics = $this->calculateBasicMetrics($confluenceTrades);
        $manualMetrics = $this->calculateBasicMetrics($manualTrades);

        // Calculate prediction accuracy
        $accurateCount = 0;
        $totalPredictions = 0;

        foreach ($confluenceTrades as $trade) {
            if ($trade->confluenceAnalysis && !is_null($trade->profit)) {
                $totalPredictions++;
                $predicted = $trade->confluenceAnalysis->overall_direction;
                $actual = $trade->profit > 0 ? 'bullish' : 'bearish';

                if ($predicted === $actual) {
                    $accurateCount++;
                }
            }
        }

        $predictionAccuracy = $totalPredictions > 0 ? round(($accurateCount / $totalPredictions) * 100, 2) : 0;

        return [
            'confluence' => $confluenceMetrics,
            'manual' => $manualMetrics,
            'prediction_accuracy' => $predictionAccuracy,
            'confluence_count' => $confluenceTrades->count(),
            'manual_count' => $manualTrades->count(),
            'advantage' => [
                'win_rate_difference' => $confluenceMetrics['winRate'] - $manualMetrics['winRate'],
                'profit_factor_difference' => $confluenceMetrics['profitFactor'] - $manualMetrics['profitFactor'],
                'total_profit_difference' => $confluenceMetrics['totalProfit'] - $manualMetrics['totalProfit']
            ]
        ];
    }

    /**
     * Calculate basic metrics for a collection of trades
     */
    private function calculateBasicMetrics($trades)
    {
        if ($trades->isEmpty()) {
            return $this->getEmptyMetrics();
        }

        $winningTrades = $trades->filter(fn($trade) => $trade->profit > 0);
        $losingTrades = $trades->filter(fn($trade) => $trade->profit < 0);

        $grossProfit = $winningTrades->sum('profit');
        $grossLoss = abs($losingTrades->sum('profit'));
        $totalProfit = $trades->sum('profit');

        $profitFactor = $grossLoss > 0 ? $grossProfit / $grossLoss : ($grossProfit > 0 ? 'Infinite' : 0);
        $winRate = $trades->count() > 0 ? $winningTrades->count() / $trades->count() : 0;

        return [
            'totalTrades' => $trades->count(),
            'winningTrades' => $winningTrades->count(),
            'losingTrades' => $losingTrades->count(),
            'winRate' => round($winRate * 100, 2),
            'profitFactor' => is_numeric($profitFactor) ? round($profitFactor, 2) : $profitFactor,
            'totalProfit' => round($totalProfit, 2)
        ];
    }

    /**
     * Get empty metrics structure
     */
    private function getEmptyMetrics()
    {
        return [
            'totalTrades' => 0,
            'winningTrades' => 0,
            'losingTrades' => 0,
            'breakEvenTrades' => 0,
            'winRate' => 0,
            'profitFactor' => 0,
            'avgWin' => 0,
            'avgLoss' => 0,
            'largestWin' => 0,
            'largestLoss' => 0,
            'expectancy' => 0,
            'maxDrawdown' => 0,
            'totalProfit' => 0
        ];
    }

    /**
     * Calculate trading performance metrics
     */
    private function calculateEquityMetrics($trades)
    {
        if ($trades->isEmpty()) {
            return $this->getEmptyMetrics();
        }

        $winningTrades = $trades->filter(fn($trade) => $trade['profit'] > 0);
        $losingTrades = $trades->filter(fn($trade) => $trade['profit'] < 0);
        $breakEvenTrades = $trades->filter(fn($trade) => $trade['profit'] == 0);

        $grossProfit = $winningTrades->sum('profit');
        $grossLoss = abs($losingTrades->sum('profit'));
        $totalProfit = $trades->sum('profit');

        $profitFactor = $grossLoss > 0 ? $grossProfit / $grossLoss : ($grossProfit > 0 ? 'Infinite' : 0);

        $avgWin = $winningTrades->count() > 0 ? $grossProfit / $winningTrades->count() : 0;
        $avgLoss = $losingTrades->count() > 0 ? $grossLoss / $losingTrades->count() : 0;

        $largestWin = $winningTrades->count() > 0 ? $winningTrades->max('profit') : 0;
        $largestLoss = $losingTrades->count() > 0 ? abs($losingTrades->min('profit')) : 0;

        $maxDrawdown = $this->calculateMaxDrawdown($trades);

        $winRate = $trades->count() > 0 ? $winningTrades->count() / $trades->count() : 0;
        $lossRate = 1 - $winRate;
        $expectancy = ($winRate * $avgWin) - ($lossRate * $avgLoss);

        return [
            'totalTrades' => $trades->count(),
            'winningTrades' => $winningTrades->count(),
            'losingTrades' => $losingTrades->count(),
            'breakEvenTrades' => $breakEvenTrades->count(),
            'winRate' => round($winRate * 100, 2),
            'profitFactor' => is_numeric($profitFactor) ? round($profitFactor, 2) : $profitFactor,
            'avgWin' => round($avgWin, 2),
            'avgLoss' => round($avgLoss, 2),
            'largestWin' => round($largestWin, 2),
            'largestLoss' => round($largestLoss, 2),
            'expectancy' => round($expectancy, 2),
            'maxDrawdown' => round($maxDrawdown, 2),
            'totalProfit' => round($totalProfit, 2)
        ];
    }

    /**
     * Calculate maximum drawdown percentage
     */
    private function calculateMaxDrawdown($trades)
    {
        if ($trades->isEmpty()) {
            return 0;
        }

        $equityValues = [];
        $cumulativeProfit = 0;
        $initialBalance = 200000;

        foreach ($trades as $trade) {
            $cumulativeProfit += $trade['profit'] - ($trade['commissions'] ?? 0) - ($trade['swap'] ?? 0);
            $equityValues[] = $initialBalance + $cumulativeProfit;
        }

        $maxDrawdown = 0;
        $peak = $equityValues[0];

        foreach ($equityValues as $equity) {
            if ($equity > $peak) {
                $peak = $equity;
            } else {
                $drawdown = ($peak - $equity) / $peak * 100;
                if ($drawdown > $maxDrawdown) {
                    $maxDrawdown = $drawdown;
                }
            }
        }

        return $maxDrawdown;
    }

    /**
     * Helper method to convert duration strings to seconds
     */
    private function convertDurationToSeconds($duration)
    {
        $seconds = 0;

        if (preg_match('/(\d+)h/', $duration, $hours)) {
            $seconds += $hours[1] * 3600;
        }

        if (preg_match('/(\d+)m/', $duration, $minutes)) {
            $seconds += $minutes[1] * 60;
        }

        if (preg_match('/(\d+)s/', $duration, $secs)) {
            $seconds += $secs[1];
        }

        return $seconds;
    }
}
