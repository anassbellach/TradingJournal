<template>
    <div class="p-4 bg-white rounded-lg shadow space-y-4">
        <h2 class="text-lg font-semibold">Connect MetaTrader Account</h2>

        <!-- Connection Form -->
        <div v-if="!connected" class="space-y-2">
            <input v-model="login" placeholder="Login" class="input" />
            <input v-model="password" placeholder="Password" type="password" class="input" />
            <input v-model="server" placeholder="Broker Server" class="input" />
            <input v-model="magic" placeholder="Magic Number (EA identifier)" type="number" class="input" />
            <button @click="connectAccount" class="btn btn-primary">Connect</button>
        </div>

        <!-- Account Info -->
        <div v-if="connected" class="space-y-2">
            <div class="flex justify-between items-center">
                <div>
                    <p class="font-semibold">Account Connected</p>
                    <p class="text-sm text-gray-600">Login: {{ login }}</p>
                    <p class="text-sm text-gray-600">Server: {{ server }}</p>
                    <p class="text-sm text-gray-600">Account ID: {{ accountId }}</p>
                </div>
                <div class="space-x-2">
                    <button @click="fetchTrades(false)" class="btn btn-primary">Fetch Trades</button>
                    <button @click="disconnectAccount" class="btn btn-secondary">Disconnect</button>
                </div>
            </div>
        </div>

        <!-- Debug Controls -->
        <div class="space-y-2 mt-4 border-t pt-2">
            <h3 class="text-sm font-medium">Debug Options</h3>
            <div class="space-x-2">
                <button @click="testApiResponse" class="btn btn-secondary text-sm">Debug API Response</button>
                <button @click="fetchTradesWithDates" class="btn btn-primary text-sm">Fetch With Date Range</button>
                <label class="inline-flex items-center ml-2">
                    <input type="checkbox" v-model="showRawResponse" class="form-checkbox h-4 w-4 text-blue-600">
                    <span class="ml-2 text-sm text-gray-700">Show Raw Response</span>
                </label>
            </div>

            <!-- Date Range Controls -->
            <div class="grid grid-cols-2 gap-2 mt-2">
                <div>
                    <label class="block text-xs text-gray-700 mb-1">Start Date</label>
                    <input type="date" v-model="startDate" class="input" />
                </div>
                <div>
                    <label class="block text-xs text-gray-700 mb-1">End Date</label>
                    <input type="date" v-model="endDate" class="input" />
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="space-x-2">
            <button @click="fetchTrades(false)" class="btn btn-primary">Preview Trades</button>
            <button @click="fetchTrades(true)" class="btn btn-success">Import Trades</button>
        </div>

        <!-- Status Messages -->
        <p v-if="error" class="text-red-500">{{ error }}</p>
        <p v-if="successMessage" class="text-green-500">{{ successMessage }}</p>

        <!-- Loading Indicator -->
        <div v-if="loading" class="flex justify-center py-4">
            <div class="animate-spin rounded-full h-8 w-8 border-b-2 border-blue-600"></div>
        </div>

        <!-- Raw API Response -->
        <div v-if="rawResponse && showRawResponse" class="mt-4">
            <h3 class="font-medium mb-2">Raw API Response</h3>
            <div class="bg-gray-100 p-2 rounded overflow-auto max-h-60">
                <pre class="text-xs">{{ JSON.stringify(rawResponse, null, 2) }}</pre>
            </div>
        </div>

        <!-- Preview Trades -->
        <div v-if="previewTrades.length > 0" class="mt-4">
            <h3 class="font-medium mb-2">Preview Trades ({{ previewTrades.length }})</h3>
            <div class="max-h-60 overflow-y-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead>
                    <tr>
                        <th class="px-2 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Date</th>
                        <th class="px-2 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Symbol</th>
                        <th class="px-2 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Type</th>
                        <th class="px-2 py-1 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Profit</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    <tr v-for="(trade, index) in previewTrades" :key="index">
                        <td class="px-2 py-1 whitespace-nowrap text-xs">{{ formatDate(trade.trade_date) }}</td>
                        <td class="px-2 py-1 whitespace-nowrap text-xs">{{ trade.symbol }}</td>
                        <td class="px-2 py-1 whitespace-nowrap text-xs">{{ trade.type }}</td>
                        <td class="px-2 py-1 whitespace-nowrap text-xs" :class="trade.profit > 0 ? 'text-green-500' : 'text-red-500'">{{ trade.profit }}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
            <div class="mt-2 flex justify-end">
                <button @click="importPreviewedTrades" class="btn btn-success text-sm">Import These Trades</button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted } from 'vue';
import axios from 'axios';

// For date formatting
const formatDate = (dateString) => {
    const date = new Date(dateString);
    return date.toLocaleDateString();
};

// Get date 30 days ago for default startDate
const getDefaultStartDate = () => {
    const date = new Date();
    date.setDate(date.getDate() - 30);
    return date.toISOString().split('T')[0];
};

// Form data
const login = ref('');
const password = ref('');
const server = ref('');
const magic = ref(123456); // Default magic number

// Debug options
const startDate = ref(getDefaultStartDate());
const endDate = ref(new Date().toISOString().split('T')[0]); // Today
const showRawResponse = ref(false);
const rawResponse = ref(null);

// Status variables
const error = ref(null);
const successMessage = ref('');
const loading = ref(false);
const accountId = ref(null);
const connected = ref(false);
const previewTrades = ref([]);

onMounted(() => {
    // Check if we have a stored account ID in localStorage
    const storedAccountId = localStorage.getItem('metatrader_account_id');
    const storedLogin = localStorage.getItem('metatrader_login');
    const storedServer = localStorage.getItem('metatrader_server');

    if (storedAccountId && storedLogin && storedServer) {
        accountId.value = storedAccountId;
        login.value = storedLogin;
        server.value = storedServer;
        connected.value = true;

        successMessage.value = "Reconnected to previously saved account.";
    }
});

const connectAccount = async () => {
    try {
        loading.value = true;
        error.value = null;
        successMessage.value = '';
        rawResponse.value = null;

        if (!login.value || !password.value || !server.value) {
            error.value = "Please fill in all required fields.";
            loading.value = false;
            return;
        }

        console.log("Sending MetaTrader connection data:", {
            login: login.value,
            password: password.value,
            server: server.value,
            magic: magic.value
        });

        const response = await axios.post('/metatrader/connect', {
            login: login.value,
            password: password.value,
            server: server.value,
            magic: parseInt(magic.value)
        }, {
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
            }
        });

        console.log("MetaTrader Connection Response:", response.data);
        rawResponse.value = response.data;

        if (response.data.success) {
            successMessage.value = 'MetaTrader connection successful!';
            accountId.value = response.data.data.id; // Store the account ID
            connected.value = true;
            error.value = null;

            // Store in localStorage for persistence
            localStorage.setItem('metatrader_account_id', response.data.data.id);
            localStorage.setItem('metatrader_login', login.value);
            localStorage.setItem('metatrader_server', server.value);
        } else {
            error.value = "Something went wrong with the MetaTrader connection. Please try again.";
        }
    } catch (err) {
        console.error("MetaTrader connection error:", err.response ? err.response.data : err);
        rawResponse.value = err.response ? err.response.data : {error: err.message};
        error.value = err.response?.data?.error?.message || err.response?.data?.error || "Error connecting to MetaTrader. Please try again.";
        successMessage.value = '';
    } finally {
        loading.value = false;
    }
};

const fetchTrades = async (saveDirectly = false) => {
    // Allow fetching without an account ID for testing
    if (!accountId.value) {
        error.value = "No account connected. Please connect your account first.";
        return;
    }

    try {
        loading.value = true;
        error.value = null;
        successMessage.value = '';
        previewTrades.value = []; // Clear previous preview
        rawResponse.value = null;

        // Log the URL we're attempting to access
        console.log("Attempting to fetch trades from:", `/metatrader/deals?accountId=${accountId.value}&saveDirectly=${saveDirectly}`);

        const response = await axios.get('/metatrader/deals', {
            params: {
                accountId: accountId.value,
                saveDirectly: saveDirectly,
                debug: false,
                raw: showRawResponse.value
            },
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        console.log("Trade fetch response:", response.data);
        rawResponse.value = response.data;

        if (response.data.success) {
            // Check for different response formats
            if (saveDirectly) {
                successMessage.value = response.data.message || `Successfully imported trades!`;

                // If trades are returned with save direct, use them
                if (response.data.trades && Array.isArray(response.data.trades)) {
                    emit('trades-fetched', response.data.trades);
                }
            } else if (response.data.trades && Array.isArray(response.data.trades)) {
                // Standard response with trades array
                previewTrades.value = response.data.trades;
                successMessage.value = `Successfully fetched ${response.data.trades.length} trades!`;
            } else if (response.data.raw_data) {
                // Raw data response
                successMessage.value = "Received raw data response.";
                if (Array.isArray(response.data.raw_data)) {
                    previewTrades.value = transformRawDataToTrades(response.data.raw_data);
                    successMessage.value += ` Transformed ${previewTrades.value.length} trades from raw data.`;
                }
            } else {
                error.value = "No trades found in the response. The account may not have any trade history.";
            }
        } else {
            error.value = response.data.message || "Failed to fetch trades. Please try again.";
        }
    } catch (err) {
        console.error("Error fetching trades:", err);
        if (err.response) {
            console.error("Response status:", err.response.status);
            console.error("Response data:", err.response.data);
            rawResponse.value = err.response.data;
            error.value = err.response.data?.message || err.response.statusText || "Error fetching trades. Please try again.";
        } else if (err.request) {
            console.error("No response received:", err.request);
            error.value = "No response received from server. Please check your connection.";
        } else {
            console.error("Error message:", err.message);
            error.value = err.message || "Error fetching trades. Please try again.";
        }
    } finally {
        loading.value = false;
    }
};

const fetchTradesWithDates = async () => {
    if (!accountId.value) {
        error.value = "No account connected. Please connect your account first.";
        return;
    }

    try {
        loading.value = true;
        error.value = null;
        successMessage.value = '';
        previewTrades.value = []; // Clear previous preview
        rawResponse.value = null;

        console.log(`Fetching trades with date range: ${startDate.value} to ${endDate.value}`);

        const response = await axios.get('/metatrader/deals', {
            params: {
                accountId: accountId.value,
                startDate: startDate.value,
                endDate: endDate.value,
                debug: false,
                raw: showRawResponse.value
            },
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        console.log("Trade fetch response with dates:", response.data);
        rawResponse.value = response.data;

        if (response.data.success) {
            if (response.data.trades && Array.isArray(response.data.trades)) {
                previewTrades.value = response.data.trades;
                successMessage.value = `Successfully fetched ${response.data.trades.length} trades for the date range!`;
            } else if (response.data.raw_data) {
                successMessage.value = "Received raw data response.";
                if (Array.isArray(response.data.raw_data)) {
                    previewTrades.value = transformRawDataToTrades(response.data.raw_data);
                    successMessage.value += ` Transformed ${previewTrades.value.length} trades from raw data.`;
                }
            } else {
                error.value = "No trades found in the response for the selected date range.";
            }
        } else {
            error.value = response.data.message || "Failed to fetch trades. Please try again.";
        }
    } catch (err) {
        console.error("Error fetching trades with dates:", err);
        if (err.response) {
            rawResponse.value = err.response.data;
            error.value = err.response.data?.message || err.response.statusText || "Error fetching trades. Please try again.";
        } else {
            error.value = err.message || "Error fetching trades. Please try again.";
        }
    } finally {
        loading.value = false;
    }
};

const testApiResponse = async () => {
    try {
        loading.value = true;
        error.value = null;
        successMessage.value = '';
        rawResponse.value = null;

        // We'll intentionally use debug=true to get detailed response
        const response = await axios.get('/metatrader/deals', {
            params: {
                accountId: accountId.value || 'test_account',
                debug: true
            },
            headers: {
                "Accept": "application/json",
                "X-Requested-With": "XMLHttpRequest"
            }
        });

        console.log("TEST API RESPONSE:", response.data);
        rawResponse.value = response.data;
        showRawResponse.value = true;

        successMessage.value = "Debug API response received. Check the data below.";

    } catch (err) {
        console.error("Test API error:", err);
        error.value = "Error testing API. See console for details.";
        if (err.response) {
            rawResponse.value = err.response.data;
        }
    } finally {
        loading.value = false;
    }
};

const importPreviewedTrades = () => {
    if (previewTrades.value.length > 0) {
        // Emit the previewed trades to the parent component
        emit('trades-fetched', previewTrades.value);
        successMessage.value = `${previewTrades.value.length} trades imported successfully!`;

        // Optional: Save the trades to the database via API
        saveTradesToDatabase(previewTrades.value);
    } else {
        error.value = "No trades to import.";
    }
};

const saveTradesToDatabase = async (trades) => {
    try {
        loading.value = true;

        const response = await axios.post('/metatrader/save-trades', {
            trades: trades
        }, {
            headers: {
                "Content-Type": "application/json",
                "Accept": "application/json",
            }
        });

        rawResponse.value = response.data;

        if (response.data.success) {
            successMessage.value = response.data.message || "Trades saved successfully!";
        } else {
            console.warn("Trade save warning:", response.data);
            // Don't show error for this since we already imported the trades in memory
        }
    } catch (err) {
        console.error("Error saving trades:", err);
        // Don't show error for this since we already imported the trades in memory
    } finally {
        loading.value = false;
    }
};

const transformRawDataToTrades = (rawData) => {
    // This function attempts to transform raw MetaAPI data to our trade format
    // This is a fallback in case the backend transformation fails
    if (!Array.isArray(rawData)) return [];

    let transformedTrades = [];
    try {
        // Simple transformation that works with many formats
        rawData.forEach(item => {
            // Basic properties that most trade APIs would have
            const trade = {
                trade_date: item.time || item.openTime || item.date || new Date().toISOString(),
                symbol: item.symbol || 'Unknown',
                type: item.type || 'Unknown',
                volume: item.volume || item.lot || 1,
                profit: item.profit || 0,
                pips: item.pips || 0,
                open_price: item.openPrice || item.price || 0,
                close_price: item.closePrice || 0
            };

            transformedTrades.push(trade);
        });
    } catch (e) {
        console.error("Error transforming raw data:", e);
    }

    return transformedTrades;
};

const disconnectAccount = () => {
    accountId.value = null;
    connected.value = false;
    previewTrades.value = [];
    rawResponse.value = null;

    // Remove from localStorage
    localStorage.removeItem('metatrader_account_id');
    localStorage.removeItem('metatrader_login');
    localStorage.removeItem('metatrader_server');

    successMessage.value = "Account disconnected.";
};

// Define the emit for the parent component
const emit = defineEmits(['trades-fetched']);
</script>

<style scoped>
.input {
    @apply border p-2 rounded w-full;
}

.btn {
    @apply px-4 py-2 rounded font-medium;
}

.btn-primary {
    @apply bg-blue-600 text-white hover:bg-blue-700;
}

.btn-secondary {
    @apply bg-gray-200 text-gray-800 hover:bg-gray-300;
}

.btn-success {
    @apply bg-green-600 text-white hover:bg-green-700;
}
</style>
