<?php

namespace App\Http\Controllers;

use App\Models\ConfluenceAnalysis;
use App\Models\Trade;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;

class ConfluenceController extends Controller
{
    public function index()
    {
        return Inertia::render('Confluence/Index');
    }

    public function saveAnalysis(Request $request)
    {
        $validated = $request->validate([
            'analysis.symbol' => 'required|string|max:10',
            'analysis.market_structure' => 'required|array',
            'analysis.confluence_factors' => 'required|array',
            'analysis.confidence_score' => 'required|integer|min:0|max:100',
            'analysis.grade' => 'required|string',
            'analysis.is_valid_trade' => 'required|boolean',
            'analysis.missing_requirements' => 'nullable|array',
            'analysis.timeframe_sync' => 'required|boolean',
            'analysis.required_aoi' => 'required|boolean',
            'analysis.structure_shift' => 'required|boolean',
            'analysis.engulfing_pattern' => 'required|boolean',
            'analysis.overall_direction' => 'required|string',
            'analysis.risk_level' => 'required|string',
            'analysis.analysis_date' => 'required|string',
            'analysis.status' => 'required|string'
        ]);

        // Create confluence analysis record
        $analysis = ConfluenceAnalysis::create([
            'user_id' => Auth::id(),
            'symbol' => $validated['analysis']['symbol'],
            'market_structure' => $validated['analysis']['market_structure'],
            'confluence_factors' => $validated['analysis']['confluence_factors'],
            'confidence_score' => $validated['analysis']['confidence_score'],
            'grade' => $validated['analysis']['grade'],
            'is_valid_trade' => $validated['analysis']['is_valid_trade'],
            'missing_requirements' => $validated['analysis']['missing_requirements'] ?? [],
            'timeframe_sync' => $validated['analysis']['timeframe_sync'],
            'required_aoi' => $validated['analysis']['required_aoi'],
            'structure_shift' => $validated['analysis']['structure_shift'],
            'engulfing_pattern' => $validated['analysis']['engulfing_pattern'],
            'overall_direction' => $validated['analysis']['overall_direction'],
            'risk_level' => $validated['analysis']['risk_level'],
            'analysis_date' => Carbon::parse($validated['analysis']['analysis_date']),
            'status' => $validated['analysis']['status']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Confluence analysis saved successfully!',
            'analysis_id' => $analysis->id
        ]);
    }

    public function exportToJournal(Request $request)
    {
        $validated = $request->validate([
            // Trade data validation (matching your TradeModal structure)
            'trade.trade_date' => 'required|string',
            'trade.symbol' => 'required|string|max:10',
            'trade.type' => 'required|string|in:BUY,SELL',
            'trade.volume' => 'required|numeric|min:0.01',
            'trade.entry_price' => 'nullable|numeric',
            'trade.exit_price' => 'nullable|numeric',
            'trade.stop_loss' => 'nullable|numeric',
            'trade.take_profit' => 'nullable|numeric',
            'trade.profit' => 'nullable|numeric',
            'trade.pips' => 'nullable|numeric',
            'trade.commissions' => 'nullable|numeric',
            'trade.swap' => 'nullable|numeric',
            'trade.setup' => 'nullable|string',
            'trade.direction' => 'nullable|string',
            'trade.trade_type' => 'nullable|string',
            'trade.option_type' => 'nullable|string',
            'trade.is_favorite' => 'nullable|boolean',
            'trade.notes' => 'nullable|string|max:2000',
            'trade.confluence_score' => 'required|integer',
            'trade.confluence_grade' => 'required|string',
            'trade.confluence_factors' => 'required|array',
            'trade.confluence_risk_level' => 'required|string',

            // Analysis data validation
            'analysis.symbol' => 'required|string|max:10',
            'analysis.market_structure' => 'required|array',
            'analysis.confluence_factors' => 'required|array',
            'analysis.confidence_score' => 'required|integer|min:0|max:100',
            'analysis.grade' => 'required|string',
            'analysis.is_valid_trade' => 'required|boolean',
            'analysis.missing_requirements' => 'nullable|array',
            'analysis.timeframe_sync' => 'required|boolean',
            'analysis.required_aoi' => 'required|boolean',
            'analysis.structure_shift' => 'required|boolean',
            'analysis.engulfing_pattern' => 'required|boolean',
            'analysis.overall_direction' => 'required|string',
            'analysis.risk_level' => 'required|string',
            'analysis.analysis_date' => 'required|string',
            'analysis.status' => 'required|string'
        ]);

        try {
            // First create the confluence analysis
            $analysis = ConfluenceAnalysis::create([
                'user_id' => Auth::id(),
                'symbol' => $validated['analysis']['symbol'],
                'market_structure' => $validated['analysis']['market_structure'],
                'confluence_factors' => $validated['analysis']['confluence_factors'],
                'confidence_score' => $validated['analysis']['confidence_score'],
                'grade' => $validated['analysis']['grade'],
                'is_valid_trade' => $validated['analysis']['is_valid_trade'],
                'missing_requirements' => $validated['analysis']['missing_requirements'] ?? [],
                'timeframe_sync' => $validated['analysis']['timeframe_sync'],
                'required_aoi' => $validated['analysis']['required_aoi'],
                'structure_shift' => $validated['analysis']['structure_shift'],
                'engulfing_pattern' => $validated['analysis']['engulfing_pattern'],
                'overall_direction' => $validated['analysis']['overall_direction'],
                'risk_level' => $validated['analysis']['risk_level'],
                'analysis_date' => Carbon::parse($validated['analysis']['analysis_date']),
                'status' => $validated['analysis']['status']
            ]);

            // Create the trade entry in journal (matching your existing Trade model structure)
            $trade = Trade::create([
                'user_id' => Auth::id(),
                'trade_date' => Carbon::parse($validated['trade']['trade_date']),
                'symbol' => $validated['trade']['symbol'],
                'type' => $validated['trade']['type'],
                'volume' => $validated['trade']['volume'],
                'profit' => $validated['trade']['profit'] ?? 0,
                'pips' => $validated['trade']['pips'],
                'duration_seconds' => null, // Will be calculated if exit data is provided
                'commissions' => $validated['trade']['commissions'] ?? 0,
                'swap' => $validated['trade']['swap'] ?? 0,

                // New fields from your migration
                'entry_price' => $validated['trade']['entry_price'],
                'exit_price' => $validated['trade']['exit_price'],
                'stop_loss' => $validated['trade']['stop_loss'],
                'take_profit' => $validated['trade']['take_profit'],
                'quantity' => $validated['trade']['volume'], // Map volume to quantity
                'direction' => $validated['trade']['direction'],
                'setup' => $validated['trade']['setup'],
                'trade_type' => $validated['trade']['trade_type'],
                'option_type' => $validated['trade']['option_type'],
                'is_favorite' => $validated['trade']['is_favorite'] ?? false,
                'notes' => $validated['trade']['notes'],

                // Confluence relationship and quick-access fields
                'confluence_analysis_id' => $analysis->id,
                'confluence_score' => $validated['trade']['confluence_score'],
                'confluence_grade' => $validated['trade']['confluence_grade'],
                'confluence_factors' => $validated['trade']['confluence_factors'],
                'confluence_risk_level' => $validated['trade']['confluence_risk_level']
            ]);

            return response()->json([
                'success' => true,
                'message' => 'Trade exported to journal successfully!',
                'trade_id' => $trade->id,
                'analysis_id' => $analysis->id,
                'redirect_url' => route('journal.index')
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to export trade to journal: ' . $e->getMessage()
            ], 500);
        }
    }

    public function history()
    {
        $analyses = ConfluenceAnalysis::where('user_id', Auth::id())
            ->with('trade')
            ->latest('analysis_date')
            ->paginate(20);

        return Inertia::render('Confluence/History', [
            'analyses' => $analyses
        ]);
    }

    public function destroy(ConfluenceAnalysis $analysis)
    {
        // Ensure user owns this analysis
        if ($analysis->user_id !== Auth::id()) {
            abort(403);
        }

        $analysis->delete();

        return redirect()->back()->with('success', 'Analysis deleted successfully!');
    }

    public function getAnalysisPerformance()
    {
        $userId = Auth::id();

        // Get confluence vs manual trade performance
        $performance = Trade::getDetailedConfluenceComparison($userId);

        // Get recent confluence analyses
        $recentAnalyses = ConfluenceAnalysis::where('user_id', $userId)
            ->with('trade')
            ->latest('analysis_date')
            ->take(10)
            ->get();

        // Get insights
        $insights = Trade::generateConfluenceInsights($userId);

        return Inertia::render('Confluence/Performance', [
            'performance' => $performance,
            'recent_analyses' => $recentAnalyses,
            'insights' => $insights
        ]);
    }

    /**
     * Get templates for future implementation
     */
    public function getTemplates()
    {
        // Placeholder for confluence analysis templates
        return response()->json([
            'templates' => []
        ]);
    }

    /**
     * Save template for future implementation
     */
    public function saveTemplate(Request $request)
    {
        // Placeholder for saving confluence analysis templates
        return response()->json([
            'success' => true,
            'message' => 'Template functionality coming soon!'
        ]);
    }
}
