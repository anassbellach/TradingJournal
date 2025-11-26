<script setup>
import VueApexCharts from 'vue3-apexcharts';
import { computed, ref } from 'vue';

const props = defineProps(['trades']);
const timeRange = ref('all'); // 'all', 'week', 'month', '3months', '6months', 'year'

// Filter trades based on selected time range
const filteredTrades = computed(() => {
    if (timeRange.value === 'all') {
        return props.trades;
    }

    const now = new Date();
    let cutoffDate = new Date();

    switch (timeRange.value) {
        case 'week':
            cutoffDate.setDate(now.getDate() - 7);
            break;
        case 'month':
            cutoffDate.setMonth(now.getMonth() - 1);
            break;
        case '3months':
            cutoffDate.setMonth(now.getMonth() - 3);
            break;
        case '6months':
            cutoffDate.setMonth(now.getMonth() - 6);
            break;
        case 'year':
            cutoffDate.setFullYear(now.getFullYear() - 1);
            break;
    }

    return props.trades.filter(trade => new Date(trade.trade_date) >= cutoffDate);
});

// Top traded symbols
const topSymbols = computed(() => {
    const trades = filteredTrades.value;
    const symbolCounts = {};
    const symbolProfits = {};
    const symbolVolumes = {};

    trades.forEach(trade => {
        symbolCounts[trade.symbol] = (symbolCounts[trade.symbol] || 0) + 1;
        symbolProfits[trade.symbol] = (symbolProfits[trade.symbol] || 0) + parseFloat(trade.profit);
        symbolVolumes[trade.symbol] = (symbolVolumes[trade.symbol] || 0) + parseFloat(trade.volume);
    });

    return Object.keys(symbolCounts)
        .map(symbol => ({
            symbol,
            count: symbolCounts[symbol],
            profit: parseFloat(symbolProfits[symbol].toFixed(2)),
            volume: parseFloat(symbolVolumes[symbol].toFixed(2)),
            percentage: parseFloat(((symbolCounts[symbol] / trades.length) * 100).toFixed(1))
        }))
        .sort((a, b) => b.count - a.count)
        .slice(0, 5);
});

// Profit distribution calculation
const profitDistribution = computed(() => {
    // Get all profit values from trades
    const profits = filteredTrades.value.map(trade => parseFloat(trade.profit));

    // Find min and max profit for dynamic range calculation
    const minProfit = Math.min(...profits);
    const maxProfit = Math.max(...profits);

    // Create ranges dynamically based on data
    // If we have extreme values, add special ranges for them
    const ranges = [];
    const normalRangeCount = 10; // Number of normal distribution ranges

    // Handle very negative values
    if (minProfit < -1000) {
        ranges.push('< -1000');
    }

    // Standard distribution ranges
    const baseMin = Math.max(-1000, Math.floor(minProfit / 100) * 100);
    const baseMax = Math.min(1000, Math.ceil(maxProfit / 100) * 100);
    const step = Math.max(50, Math.ceil((baseMax - baseMin) / normalRangeCount / 50) * 50);

    for (let i = baseMin; i < baseMax; i += step) {
        ranges.push(`${i} to ${i + step - 1}`);
    }

    // Handle very positive values
    if (maxProfit > 1000) {
        ranges.push('≥ 1000');
    }

    // Count trades in each range
    const distribution = {};
    ranges.forEach(range => {
        distribution[range] = 0;
    });

    profits.forEach(profit => {
        if (profit < -1000 && ranges.includes('< -1000')) {
            distribution['< -1000']++;
        } else if (profit >= 1000 && ranges.includes('≥ 1000')) {
            distribution['≥ 1000']++;
        } else {
            // Find the correct range for this profit
            const rangeIndex = Math.floor((profit - baseMin) / step);
            const rangeStart = baseMin + (rangeIndex * step);
            const rangeEnd = rangeStart + step - 1;
            const rangeKey = `${rangeStart} to ${rangeEnd}`;

            if (distribution[rangeKey] !== undefined) {
                distribution[rangeKey]++;
            }
        }
    });

    // Convert to format needed for chart
    return {
        labels: ranges,
        data: ranges.map(range => distribution[range] || 0)
    };
});

// Generate colors for the profit distribution chart
const profitDistributionColors = computed(() => {
    return profitDistribution.value.labels.map(label => {
        const lowerBound = parseInt(label.split('to')[0]);
        if (isNaN(lowerBound)) {
            // Handle special ranges
            if (label.includes('<')) return '#ef4444'; // red for negative
            if (label.includes('≥')) return '#10b981'; // green for positive
            return '#6b7280'; // gray for unknown
        }

        return lowerBound < 0 ? '#ef4444' : '#10b981'; // red for negative, green for positive
    });
});

// Profit distribution chart options
const chartOptions = computed(() => ({
    chart: {
        type: 'bar',
        height: 250,
        background: 'transparent',
        toolbar: {show: false}
    },
    theme: {
        mode: 'dark'
    },
    plotOptions: {
        bar: {
            distributed: true,
            borderRadius: 2,
            columnWidth: '80%'
        }
    },
    dataLabels: {
        enabled: false
    },
    xaxis: {
        categories: profitDistribution.value.labels,
        labels: {
            style: {colors: "#d1d5db"},
            rotate: -45,
            trim: true
        },
        title: {
            text: "Profit Range",
            style: {color: "#d1d5db"}
        }
    },
    yaxis: {
        labels: {style: {colors: "#d1d5db"}},
        title: {
            text: "Number of Trades",
            style: {color: "#d1d5db"}
        }
    },
    tooltip: {
        theme: 'dark',
        y: {
            formatter: function (value) {
                return `${value} trades`;
            }
        },
        x: {
            formatter: function (value) {
                return `Profit: ${value}`;
            }
        }
    },
    grid: {
        borderColor: "#374151"
    },
    colors: profitDistributionColors.value
}));

const chartSeries = computed(() => [{
    name: 'Trades',
    data: profitDistribution.value.data
}]);

// Calculate some summary statistics
const profitStats = computed(() => {
    const trades = filteredTrades.value;
    if (!trades.length) return null;

    const profits = trades.map(t => parseFloat(t.profit));
    const totalProfit = profits.reduce((sum, profit) => sum + profit, 0);
    const winningTrades = profits.filter(p => p > 0);
    const losingTrades = profits.filter(p => p <= 0);

    return {
        totalTrades: trades.length,
        profitableTrades: winningTrades.length,
        unprofitableTrades: losingTrades.length,
        winRate: ((winningTrades.length / trades.length) * 100).toFixed(1),
        totalProfit: totalProfit.toFixed(2),
        averageProfit: (totalProfit / trades.length).toFixed(2),
        maxProfit: Math.max(...profits).toFixed(2),
        maxLoss: Math.min(...profits).toFixed(2)
    };
});
</script>

<template>
    <div class="bg-gray-900 text-white shadow-inner rounded-lg p-6">
        <div class="flex justify-between items-center mb-4">
            <h3 class="text-lg font-medium">Trading Analysis</h3>
            <div class="inline-flex bg-gray-800 rounded-md">
                <button
                    v-for="option in ['week', 'month', '3months', '6months', 'year', 'all']"
                    :key="option"
                    @click="timeRange = option"
                    :class="[
            'px-3 py-1 text-sm rounded-md',
            timeRange === option ? 'bg-blue-600 text-white' : 'text-gray-400 hover:bg-gray-700'
          ]"
                >
                    {{
                        option === 'all' ? 'All' :
                            option === 'week' ? '1W' :
                                option === 'month' ? '1M' :
                                    option === '3months' ? '3M' :
                                        option === '6months' ? '6M' : '1Y'
                    }}
                </button>
            </div>
        </div>

        <div v-if="filteredTrades.length">
            <!-- Summary stats in grid -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-6">
                <div class="bg-gray-800 rounded-lg p-3">
                    <div class="text-gray-400 text-xs">Win Rate</div>
                    <div class="text-xl font-bold"
                         :class="parseFloat(profitStats.winRate) >= 50 ? 'text-green-500' : 'text-red-500'">
                        {{ profitStats.winRate }}%
                    </div>
                </div>

                <div class="bg-gray-800 rounded-lg p-3">
                    <div class="text-gray-400 text-xs">Total Profit</div>
                    <div class="text-xl font-bold"
                         :class="parseFloat(profitStats.totalProfit) >= 0 ? 'text-green-500' : 'text-red-500'">
                        ${{ profitStats.totalProfit }}
                    </div>
                </div>

                <div class="bg-gray-800 rounded-lg p-3">
                    <div class="text-gray-400 text-xs">Best Trade</div>
                    <div class="text-xl font-bold text-green-500">
                        ${{ profitStats.maxProfit }}
                    </div>
                </div>

                <div class="bg-gray-800 rounded-lg p-3">
                    <div class="text-gray-400 text-xs">Worst Trade</div>
                    <div class="text-xl font-bold text-red-500">
                        ${{ profitStats.maxLoss }}
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Distribution chart -->
                <div>
                    <h4 class="text-sm text-gray-400 mb-2">Profit Distribution</h4>
                    <VueApexCharts type="bar" height="250" :options="chartOptions" :series="chartSeries"/>

                    <div class="mt-2 text-sm text-gray-400 flex justify-between">
                        <div>Total trades: {{ profitStats.totalTrades }}</div>
                        <div>
                            <span class="text-green-500">{{ profitStats.profitableTrades }} profitable</span> /
                            <span class="text-red-500">{{ profitStats.unprofitableTrades }} unprofitable</span>
                        </div>
                    </div>
                </div>

                <!-- Top Traded Symbols -->
                <div>
                    <h4 class="text-sm text-gray-400 mb-2">Top Traded Symbols</h4>
                    <div class="bg-gray-800 rounded-lg">
                        <div class="text-xs text-gray-400 grid grid-cols-12 gap-1 p-3 border-b border-gray-700">
                            <div class="col-span-3">Symbol</div>
                            <div class="col-span-2 text-center">Trades</div>
                            <div class="col-span-2 text-center">%</div>
                            <div class="col-span-2 text-center">Volume</div>
                            <div class="col-span-3 text-right">Profit</div>
                        </div>

                        <div
                            v-for="(symbol, index) in topSymbols"
                            :key="index"
                            class="grid grid-cols-12 gap-1 p-3 border-b border-gray-700 last:border-b-0 items-center hover:bg-gray-700"
                        >
                            <div class="col-span-3 font-medium">{{ symbol.symbol }}</div>
                            <div class="col-span-2 text-center">{{ symbol.count }}</div>
                            <div class="col-span-2 text-center">{{ symbol.percentage }}%</div>
                            <div class="col-span-2 text-center">{{ symbol.volume }}</div>
                            <div :class="symbol.profit >= 0 ? 'text-green-500' : 'text-red-500'"
                                 class="col-span-3 text-right font-bold">
                                ${{ symbol.profit }}
                            </div>
                        </div>
                    </div>

                    <!-- No data messaging -->
                    <div v-if="topSymbols.length === 0" class="text-center text-gray-500 py-8">
                        No symbol data available.
                    </div>

                    <!-- Additional metrics box can be added here if needed -->
                    <div class="mt-4 bg-gray-800 rounded-lg p-4">
                        <div class="text-sm text-gray-400 mb-2">Trading Activity</div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <div class="text-xs text-gray-400">Symbols Traded</div>
                                <div class="text-xl font-medium">{{
                                        Object.keys(filteredTrades.reduce((acc, trade) => {
                                            acc[trade.symbol] = true;
                                            return acc;
                                        }, {})).length }}</div>
                            </div>
                            <div>
                                <div class="text-xs text-gray-400">Avg. Volume/Trade</div>
                                <div class="text-xl font-medium">{{ (filteredTrades.reduce((sum, trade) =>
                                    sum + parseFloat(trade.volume), 0) / filteredTrades.length).toFixed(2) }}</div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div v-else class="text-center text-gray-500 py-12">No data to display.</div>
    </div>
</template>
