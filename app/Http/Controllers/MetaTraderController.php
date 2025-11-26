<?php

namespace App\Http\Controllers;

use App\Models\Trade;
use Illuminate\Support\Facades\Http;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Cache;

class MetaTraderController extends Controller
{
    protected $metaApiToken;
    protected $apiBaseUrl = 'https://mt-client-api-v1.agiliumtrade.agiliumtrade.ai';
    protected $provisioningUrl = 'https://mt-provisioning-api-v1.agiliumtrade.agiliumtrade.ai';

    public function __construct()
    {
        // Load token from environment variable
        $this->metaApiToken = env('META_API_TOKEN');
    }

    /**
     * Connect to a MetaTrader account
     */
    public function connect(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'login' => 'required|string',
                'password' => 'required|string',
                'server' => 'required|string',
                'magic' => 'nullable|integer'
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            Log::info('Connecting to MetaTrader account', [
                'login' => $request->input('login'),
                'server' => $request->input('server')
            ]);

            $response = Http::withHeaders([
                'auth-token' => $this->metaApiToken,
                'Content-Type' => 'application/json'
            ])
                ->post($this->provisioningUrl . '/users/current/accounts', [
                    'name' => 'MT5 Trading Account - ' . $request->input('login'),
                    'login' => $request->input('login'),
                    'password' => $request->input('password'),
                    'server' => $request->input('server'),
                    'type' => 'cloud',
                    'platform' => 'mt5',
                    'magic' => $request->input('magic', 123456),
                    'application' => 'Trading Journal',
                    'connectionStatus' => 'CONNECTED'
                ]);

            if ($response->failed()) {
                Log::error('MetaAPI connection error', [
                    'status' => $response->status(),
                    'body' => $response->body()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to connect to MetaTrader',
                    'error' => $response->json() ?: $response->body()
                ], $response->status());
            }

            $accountData = $response->json();

            // Cache the account information
            $this->cacheAccountInfo($accountData);

            return response()->json([
                'success' => true,
                'message' => 'MetaTrader account connected successfully',
                'data' => $accountData
            ]);
        } catch (\Exception $e) {
            Log::error('MetaTrader connection exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error connecting to MetaTrader',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Import all historical trades from the connected account
     */
    public function importAllTrades(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'accountId' => 'required|string',
                'startTime' => 'nullable|date',
                'endTime' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $accountId = $request->input('accountId');

            // Get account info and deploy if needed
            $accountInfo = $this->getAccountInfo($accountId);
            if (!$accountInfo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account not found or access denied'
                ], 404);
            }

            // Deploy the account if needed
            if ($accountInfo['state'] !== 'DEPLOYED') {
                $deployedSuccessfully = $this->deployAccount($accountId);
                if (!$deployedSuccessfully) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Failed to deploy account'
                    ], 500);
                }
            }

            // Build query parameters
            $queryParams = [];
            if ($request->filled('startTime')) {
                $queryParams['startTime'] = $request->input('startTime');
            }
            if ($request->filled('endTime')) {
                $queryParams['endTime'] = $request->input('endTime');
            }

            // Fetch all deals from MetaAPI
            $dealsResponse = Http::withoutVerifying()->withHeaders([
                'auth-token' => $this->metaApiToken
            ])->get("{$this->apiBaseUrl}/users/current/accounts/{$accountId}/history/deals", $queryParams);

            if ($dealsResponse->failed()) {
                $errorInfo = $dealsResponse->json() ?: ['message' => 'Unknown error'];
                Log::error('Failed to fetch deals', [
                    'status' => $dealsResponse->status(),
                    'error' => $errorInfo,
                    'accountId' => $accountId
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch trading history: ' . ($errorInfo['message'] ?? 'Unknown error')
                ], $dealsResponse->status());
            }

            $deals = $dealsResponse->json();

            if (empty($deals) || !is_array($deals)) {
                return response()->json([
                    'success' => true,
                    'message' => 'No trading deals found',
                    'trades' => []
                ]);
            }

            // Transform deals into trades
            $trades = $this->transformDealsToTrades($deals);

            // Save trades to database
            $savedCount = 0;
            if (!empty($trades)) {
                $savedCount = $this->saveTradesToDatabase($trades);
            }

            return response()->json([
                'success' => true,
                'message' => "{$savedCount} trades imported successfully",
                'trades' => $trades,
                'count' => count($trades)
            ]);
        } catch (\Exception $e) {
            Log::error('Trade import exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error importing trades: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get account information
     */
    private function getAccountInfo($accountId)
    {
        // Check cache first
        $cacheKey = "mt_account_{$accountId}";
        if (Cache::has($cacheKey)) {
            return Cache::get($cacheKey);
        }

        // Get from API if not in cache
        $response = Http::withoutVerifying()->withHeaders([
            'auth-token' => $this->metaApiToken
        ])->get("{$this->provisioningUrl}/users/current/accounts/{$accountId}");

        if ($response->successful()) {
            $accountInfo = $response->json();
            // Cache for 5 minutes
            Cache::put($cacheKey, $accountInfo, 300);
            return $accountInfo;
        }

        return null;
    }

    /**
     * Cache account information
     */
    private function cacheAccountInfo($accountData)
    {
        if (isset($accountData['id'])) {
            $cacheKey = "mt_account_{$accountData['id']}";
            Cache::put($cacheKey, $accountData, 300); // Cache for 5 minutes
        }
    }

    /**
     * Deploy account and wait for it to be ready
     */
    private function deployAccount($accountId)
    {
        Log::info("Deploying account {$accountId}");

        // Request deployment
        $deployResponse = Http::withoutVerifying()->withHeaders([
            'auth-token' => $this->metaApiToken
        ])->post("{$this->provisioningUrl}/users/current/accounts/{$accountId}/deploy");

        if ($deployResponse->failed()) {
            Log::error('Deploy request failed', [
                'status' => $deployResponse->status(),
                'response' => $deployResponse->body()
            ]);
            return false;
        }

        // Wait for deployment to complete
        $maxAttempts = 5;
        $attempts = 0;
        $isDeployed = false;

        while ($attempts < $maxAttempts && !$isDeployed) {
            sleep(2); // Wait between checks

            $statusResponse = Http::withoutVerifying()->withHeaders([
                'auth-token' => $this->metaApiToken
            ])->get("{$this->provisioningUrl}/users/current/accounts/{$accountId}");

            if ($statusResponse->successful()) {
                $accountData = $statusResponse->json();
                $isDeployed = ($accountData['state'] ?? '') === 'DEPLOYED';

                if ($isDeployed) {
                    Log::info("Account {$accountId} successfully deployed");
                    // Update cache
                    $this->cacheAccountInfo($accountData);
                    break;
                }
            }

            $attempts++;
            Log::info("Waiting for deployment, attempt {$attempts}/{$maxAttempts}");
        }

        return $isDeployed;
    }

    /**
     * Transform deals data from MetaAPI format to trades
     */
    private function transformDealsToTrades($deals)
    {
        if (!is_array($deals)) {
            Log::error('Invalid deals data provided to transformDealsToTrades', [
                'type' => gettype($deals)
            ]);
            return [];
        }

        Log::info('Processing ' . count($deals) . ' deals');

        // Sort deals by time (oldest first)
        usort($deals, function($a, $b) {
            return strtotime($a['time']) - strtotime($b['time']);
        });

        $openPositions = [];
        $completedTrades = [];

        foreach ($deals as $deal) {
            // Skip deals without position ID (like deposits/withdrawals)
            $positionId = $deal['positionId'] ?? null;
            if (!$positionId) {
                continue;
            }

            // Handle position opening
            if ($deal['entryType'] === 'DEAL_ENTRY_IN') {
                $openPositions[$positionId] = $deal;
            }
            // Handle position closing
            elseif ($deal['entryType'] === 'DEAL_ENTRY_OUT' && isset($openPositions[$positionId])) {
                $openDeal = $openPositions[$positionId];
                $closeDeal = $deal;

                // Calculate trade metrics
                $openTime = strtotime($openDeal['time']);
                $closeTime = strtotime($closeDeal['time']);
                $duration = $closeTime - $openTime;

                // Determine trade type
                $tradeType = ($openDeal['type'] === 'DEAL_TYPE_SELL') ? 'sell' : 'buy';

                // Calculate pips
                $pips = $this->calculatePips(
                    $openDeal['symbol'],
                    $openDeal['price'],
                    $closeDeal['price'],
                    $tradeType
                );

                // Create trade record
                $completedTrades[] = [
                    'trade_date' => $closeDeal['time'],
                    'open_time' => $openDeal['time'],
                    'close_time' => $closeDeal['time'],
                    'type' => $tradeType,
                    'symbol' => $openDeal['symbol'],
                    'volume' => $openDeal['volume'],
                    'open_price' => $openDeal['price'],
                    'close_price' => $closeDeal['price'],
                    'profit' => $closeDeal['profit'],
                    'pips' => $pips,
                    'duration_seconds' => $duration,
                    'commissions' => ($openDeal['commission'] ?? 0) + ($closeDeal['commission'] ?? 0),
                    'swap' => ($openDeal['swap'] ?? 0) + ($closeDeal['swap'] ?? 0),
                    'meta_position_id' => $positionId
                ];

                // Remove from open positions
                unset($openPositions[$positionId]);
            }
        }

        Log::info('Transformed ' . count($completedTrades) . ' complete trades');
        return $completedTrades;
    }

    /**
     * Calculate pips based on symbol and prices
     */
    private function calculatePips($symbol, $openPrice, $closePrice, $type)
    {
        // Default pip divisor (for most forex pairs)
        $pipDivisor = 0.0001;

        // Adjust pip value based on symbol
        if (strpos($symbol, 'JPY') !== false) {
            $pipDivisor = 0.01;
        } elseif (strpos($symbol, 'XAU') !== false || strpos($symbol, 'GOLD') !== false) {
            $pipDivisor = 0.01;
        } elseif (strpos($symbol, 'XAG') !== false || strpos($symbol, 'SILVER') !== false) {
            $pipDivisor = 0.0001;
        }

        // Calculate price difference based on trade type
        $priceDifference = $type === 'buy'
            ? $closePrice - $openPrice
            : $openPrice - $closePrice;

        return round($priceDifference / $pipDivisor, 2);
    }

    /**
     * Save trades to database
     */
    private function saveTradesToDatabase($trades)
    {
        $savedCount = 0;
        foreach ($trades as $tradeData) {
            // Skip trades that might already exist (based on meta_position_id if available)
            if (isset($tradeData['meta_position_id'])) {
                $exists = Trade::where('meta_position_id', $tradeData['meta_position_id'])->exists();
                if ($exists) {
                    continue;
                }
            }

            try {
                Trade::create($tradeData);
                $savedCount++;
            } catch (\Exception $e) {
                Log::warning('Failed to save trade', [
                    'error' => $e->getMessage(),
                    'trade' => $tradeData
                ]);
            }
        }

        return $savedCount;
    }

    /**
     * Auto-sync trades from MetaTrader account
     */
    public function autoSyncTrades(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'accountId' => 'required|string',
                'lastSyncTime' => 'nullable|date',
            ]);

            if ($validator->fails()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Validation failed',
                    'errors' => $validator->errors()
                ], 422);
            }

            $accountId = $request->input('accountId');
            $lastSyncTime = $request->input('lastSyncTime');

            // Get account info and deploy if needed
            $accountInfo = $this->getAccountInfo($accountId);
            if (!$accountInfo) {
                return response()->json([
                    'success' => false,
                    'message' => 'Account not found or access denied'
                ], 404);
            }

            // Build query parameters - only sync trades since last sync
            $queryParams = [];
            if ($lastSyncTime) {
                $queryParams['startTime'] = $lastSyncTime;
            } else {
                // If no last sync time provided, default to last 24 hours
                $queryParams['startTime'] = date('Y-m-d\TH:i:s\Z', strtotime('-24 hours'));
            }

            // Fetch deals from MetaAPI
            $dealsResponse = Http::withoutVerifying()->withHeaders([
                'auth-token' => $this->metaApiToken
            ])->get("{$this->apiBaseUrl}/users/current/accounts/{$accountId}/history/deals", $queryParams);

            if ($dealsResponse->failed()) {
                $errorInfo = $dealsResponse->json() ?: ['message' => 'Unknown error'];
                Log::error('Failed to fetch deals during auto-sync', [
                    'status' => $dealsResponse->status(),
                    'error' => $errorInfo,
                    'accountId' => $accountId
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch trading history: ' . ($errorInfo['message'] ?? 'Unknown error')
                ], $dealsResponse->status());
            }

            $deals = $dealsResponse->json();

            // Enhanced error handling in autoSyncTrades method
            if ($dealsResponse->failed()) {
                $errorInfo = $dealsResponse->json() ?: ['message' => 'Unknown error'];
                $statusCode = $dealsResponse->status();
                $errorBody = $dealsResponse->body();

                Log::error('Failed to fetch deals during auto-sync', [
                    'status' => $statusCode,
                    'error' => $errorInfo,
                    'body' => $errorBody,
                    'accountId' => $accountId,
                    'request_url' => "{$this->apiBaseUrl}/users/current/accounts/{$accountId}/history/deals",
                    'request_params' => $queryParams
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Failed to fetch trading history: ' .
                        ($errorInfo['message'] ?? $errorBody ?: 'Unknown error'),
                    'status_code' => $statusCode
                ], $dealsResponse->status());
            }

            if (empty($deals) || !is_array($deals)) {
                return response()->json([
                    'success' => true,
                    'message' => 'No new trades found for sync',
                    'trades' => [],
                    'syncTime' => now()->toIso8601String()
                ]);
            }

            // Transform deals into trades
            $trades = $this->transformDealsToTrades($deals);

            // Save trades to database
            $savedCount = 0;
            if (!empty($trades)) {
                $savedCount = $this->saveTradesToDatabase($trades);
            }

            // Return the current time as the new lastSyncTime
            return response()->json([
                'success' => true,
                'message' => "{$savedCount} new trades synced successfully",
                'trades' => $trades,
                'count' => count($trades),
                'syncTime' => now()->toIso8601String()
            ]);
        } catch (\Exception $e) {
            Log::error('Auto-sync exception', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Error syncing trades: ' . $e->getMessage()
            ], 500);
        }
    }
}
