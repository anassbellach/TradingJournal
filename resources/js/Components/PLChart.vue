<script setup>
import VueApexCharts from 'vue3-apexcharts';
import { computed, ref, watch } from 'vue';
import { useTheme } from '@/composables/useTheme';

const { isDark } = useTheme();

const props = defineProps({
    trades: {
        type: Array,
        default: () => []
    },
    initialBalance: {
        type: Number,
        default: 0
    },
    showDrawdown: {
        type: Boolean,
        default: true
    },
    showPnLBars: {
        type: Boolean,
        default: false
    }
});

const emit = defineEmits(['period-change', 'chart-interaction']);

// Chart controls
const selectedPeriod = ref('all');
const showStats = ref(true);
const chartType = ref('equity'); // 'equity', 'pnl', 'drawdown'

// Sort trades by date
const sortedTrades = computed(() => {
    return [...props.trades].sort((a, b) => new Date(a.trade_date) - new Date(b.trade_date));
});

// Filter trades based on selected period
const filteredTrades = computed(() => {
    if (selectedPeriod.value === 'all') return sortedTrades.value;

    const now = new Date();
    const cutoff = new Date();

    switch (selectedPeriod.value) {
        case '7d':
            cutoff.setDate(now.getDate() - 7);
            break;
        case '30d':
            cutoff.setDate(now.getDate() - 30);
            break;
        case '90d':
            cutoff.setDate(now.getDate() - 90);
            break;
        case '1y':
            cutoff.setFullYear(now.getFullYear() - 1);
            break;
        default:
            return sortedTrades.value;
    }

    return sortedTrades.value.filter(trade => new Date(trade.trade_date) >= cutoff);
});

// Calculate daily data with running balance
const dailyData = computed(() => {
    // If no trades, return initial balance point
    if (filteredTrades.value.length === 0) {
        const today = new Date().toISOString().split('T')[0];
        return [{
            date: today,
            profit: 0,
            trades: 0,
            winners: 0,
            losers: 0,
            balance: props.initialBalance,
            drawdown: 0,
            peak: props.initialBalance
        }];
    }

    const dataByDate = {};
    let runningBalance = props.initialBalance;
    let peak = props.initialBalance;

    // Group trades by date
    filteredTrades.value.forEach(trade => {
        const date = trade.trade_date;
        const profit = parseFloat(trade.profit) || 0;

        if (!dataByDate[date]) {
            dataByDate[date] = {
                date,
                profit: 0,
                trades: 0,
                winners: 0,
                losers: 0
            };
        }

        dataByDate[date].profit += profit;
        dataByDate[date].trades += 1;

        if (profit > 0) dataByDate[date].winners += 1;
        else if (profit < 0) dataByDate[date].losers += 1;
    });

    // Get sorted dates and add initial balance point if needed
    const sortedDates = Object.keys(dataByDate).sort();
    const result = [];

    // Add starting point with initial balance if first trade is not on day 1
    const firstTradeDate = sortedDates[0];
    if (firstTradeDate) {
        // Add a point before the first trade to show initial balance
        const startDate = new Date(firstTradeDate);
        startDate.setDate(startDate.getDate() - 1);
        const startDateString = startDate.toISOString().split('T')[0];

        result.push({
            date: startDateString,
            profit: 0,
            trades: 0,
            winners: 0,
            losers: 0,
            balance: props.initialBalance,
            drawdown: 0,
            peak: props.initialBalance
        });
    }

    // Calculate running balance and drawdown for each trading day
    sortedDates.forEach(date => {
        const dayData = dataByDate[date];
        runningBalance += dayData.profit;

        if (runningBalance > peak) {
            peak = runningBalance;
        }

        const drawdown = peak > 0 ? ((peak - runningBalance) / peak) * 100 : 0;

        result.push({
            ...dayData,
            balance: parseFloat(runningBalance.toFixed(2)),
            drawdown: parseFloat(drawdown.toFixed(2)),
            peak: parseFloat(peak.toFixed(2))
        });
    });

    return result;
});

// Performance statistics
const stats = computed(() => {
    if (!dailyData.value.length) return null;

    const totalTrades = dailyData.value.reduce((sum, day) => sum + day.trades, 0);
    const totalWinners = dailyData.value.reduce((sum, day) => sum + day.winners, 0);
    const totalLosers = dailyData.value.reduce((sum, day) => sum + day.losers, 0);
    const finalBalance = dailyData.value[dailyData.value.length - 1].balance;
    const totalProfit = finalBalance - props.initialBalance;
    const maxDrawdown = Math.max(...dailyData.value.map(day => day.drawdown));

    const winRate = totalTrades > 0 ? (totalWinners / totalTrades) * 100 : 0;

    // Calculate profit factor correctly
    const grossProfit = filteredTrades.value
        .filter(trade => parseFloat(trade.profit) > 0)
        .reduce((sum, trade) => sum + parseFloat(trade.profit), 0);
    const grossLoss = Math.abs(filteredTrades.value
        .filter(trade => parseFloat(trade.profit) < 0)
        .reduce((sum, trade) => sum + parseFloat(trade.profit), 0));

    const profitFactor = grossLoss > 0 ? grossProfit / grossLoss : (grossProfit > 0 ? grossProfit : 0);

    return {
        totalTrades,
        winRate: parseFloat(winRate.toFixed(1)),
        totalProfit: parseFloat(totalProfit.toFixed(2)),
        maxDrawdown: parseFloat(maxDrawdown.toFixed(2)),
        profitFactor: parseFloat(profitFactor.toFixed(2))
    };
});

// Chart series based on selected type
const chartSeries = computed(() => {
    if (!dailyData.value.length) return [];

    switch (chartType.value) {
        case 'equity':
            return [{
                name: "Account Balance",
                data: dailyData.value.map(day => day.balance),
                color: "#10b981"
            }];
        case 'pnl':
            return [{
                name: "Daily P&L",
                data: dailyData.value.map(day => day.profit),
                color: "#f59e0b",
                type: 'column'
            }];
        case 'drawdown':
            return [{
                name: "Drawdown %",
                data: dailyData.value.map(day => -day.drawdown),
                color: "#ef4444"
            }];
        default:
            return [];
    }
});

const chartOptions = computed(() => {
    const categories = dailyData.value.map(day => day.date);
    const isColumnChart = chartType.value === 'pnl';

    return {
        chart: {
            type: isColumnChart ? "bar" : "line",
            height: 380,
            background: "transparent",
            toolbar: {
                show: true,
                tools: {
                    download: true,
                    selection: true,
                    zoom: true,
                    zoomin: true,
                    zoomout: true,
                    pan: true,
                    reset: true
                }
            },
            zoom: {enabled: true},
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            }
        },
        theme: {
            mode: isDark.value ? "dark" : "light"
        },
        dataLabels: {
            enabled: false
        },
        stroke: {
            curve: "smooth",
            width: isColumnChart ? 0 : 3
        },
        grid: {
            borderColor: isDark.value ? '#374151' : '#e2e8f0',
            strokeDashArray: 3,
            xaxis: {
                lines: {show: false}
            }
        },
        xaxis: {
            categories,
            labels: {
                style: {
                    colors: isDark.value ? '#9ca3af' : '#64748b',
                    fontSize: '11px'
                },
                rotate: -45,
                rotateAlways: false
            },
            axisBorder: {color: isDark.value ? '#4b5563' : '#cbd5e1'},
            axisTicks: {color: isDark.value ? '#4b5563' : '#cbd5e1'}
        },
        yaxis: {
            labels: {
                style: {
                    colors: isDark.value ? '#9ca3af' : '#64748b',
                    fontSize: '11px'
                },
                formatter: (value) => {
                    if (chartType.value === 'drawdown') {
                        return value.toFixed(1) + '%';
                    }
                    return '$' + value.toFixed(0);
                }
            },
            axisBorder: {color: isDark.value ? '#4b5563' : '#cbd5e1'},
            // Force Y-axis to start from a reasonable minimum
            min: chartType.value === 'equity' ? Math.min(props.initialBalance * 0.95, Math.min(...dailyData.value.map(d => d.balance)) * 0.95) : undefined
        },
        tooltip: {
            theme: isDark.value ? "dark" : "light",
            backgroundColor: isDark.value ? "#1f2937" : "#ffffff",
            borderColor: isDark.value ? "#374151" : "#e2e8f0",
            style: {
                color: isDark.value ? "#f9fafb" : "#1f2937"
            },
            custom: ({series, seriesIndex, dataPointIndex}) => {
                const day = dailyData.value[dataPointIndex];
                const bgColor = isDark.value ? 'bg-gray-800' : 'bg-white';
                const borderColor = isDark.value ? 'border-gray-600' : 'border-gray-200';
                const textColor = isDark.value ? 'text-white' : 'text-gray-900';
                const profitColor = day.profit >= 0 ? 'text-green-400' : 'text-red-400';

                return `
                    <div class="p-3 ${bgColor} rounded-lg border ${borderColor} ${textColor}">
                        <div class="text-sm font-semibold mb-2">${day.date}</div>
                        <div class="space-y-1 text-xs">
                            <div>Balance: <span class="text-green-400">$${day.balance}</span></div>
                            <div>Daily P&L: <span class="${profitColor}">$${day.profit}</span></div>
                            <div>Trades: ${day.trades}</div>
                            <div>Win Rate: ${day.trades > 0 ? ((day.winners / day.trades) * 100).toFixed(1) : 0}%</div>
                            <div>Drawdown: <span class="text-red-400">${day.drawdown.toFixed(1)}%</span></div>
                        </div>
                    </div>
                `;
            }
        },
        legend: {
            labels: {colors: isDark.value ? '#9ca3af' : '#64748b'}
        },
        colors: chartSeries.value.map(s => s.color)
    };
});

// Watch for period changes
watch(selectedPeriod, (newPeriod) => {
    emit('period-change', newPeriod);
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(value);
};
</script>

<template>
    <div :class="[
        'rounded-xl shadow-2xl overflow-hidden',
        isDark ? 'bg-gradient-to-br from-gray-900 to-gray-800 text-white' : 'bg-gradient-to-br from-white to-slate-50 text-slate-900'
    ]">
        <!-- Header with Controls -->
        <div :class="[
            'backdrop-blur-sm border-b p-6',
            isDark ? 'bg-gray-800/50 border-gray-700' : 'bg-white/80 border-slate-200'
        ]">
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div class="flex items-center gap-4">
                    <h2 class="text-xl font-bold bg-gradient-to-r from-blue-400 to-purple-500 bg-clip-text text-transparent">
                        Performance Chart
                    </h2>

                    <!-- Chart Type Selector -->
                    <div :class="[
                        'flex rounded-lg p-1',
                        isDark ? 'bg-gray-700/50' : 'bg-slate-100/80'
                    ]">
                        <button
                            @click="chartType = 'equity'"
                            :class="[
                                'px-3 py-1 rounded-md text-sm font-medium transition-all',
                                chartType === 'equity'
                                    ? (isDark ? 'bg-blue-600 text-white shadow-lg' : 'bg-blue-500 text-white shadow-lg')
                                    : (isDark ? 'text-gray-300 hover:text-white hover:bg-gray-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200')
                            ]"
                        >
                            Equity
                        </button>
                        <button
                            @click="chartType = 'pnl'"
                            :class="[
                                'px-3 py-1 rounded-md text-sm font-medium transition-all',
                                chartType === 'pnl'
                                    ? (isDark ? 'bg-blue-600 text-white shadow-lg' : 'bg-blue-500 text-white shadow-lg')
                                    : (isDark ? 'text-gray-300 hover:text-white hover:bg-gray-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200')
                            ]"
                        >
                            Daily P&L
                        </button>
                        <button
                            @click="chartType = 'drawdown'"
                            :class="[
                                'px-3 py-1 rounded-md text-sm font-medium transition-all',
                                chartType === 'drawdown'
                                    ? (isDark ? 'bg-blue-600 text-white shadow-lg' : 'bg-blue-500 text-white shadow-lg')
                                    : (isDark ? 'text-gray-300 hover:text-white hover:bg-gray-600' : 'text-slate-600 hover:text-slate-900 hover:bg-slate-200')
                            ]"
                        >
                            Drawdown
                        </button>
                    </div>
                </div>

                <!-- Period Selector -->
                <div class="flex items-center gap-2">
                    <select
                        v-model="selectedPeriod"
                        :class="[
                            'border rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500',
                            isDark ? 'bg-gray-700 border-gray-600 text-white' : 'bg-white border-slate-300 text-slate-900'
                        ]"
                    >
                        <option value="7d">Last 7 Days</option>
                        <option value="30d">Last 30 Days</option>
                        <option value="90d">Last 90 Days</option>
                        <option value="1y">Last Year</option>
                        <option value="all">All Time</option>
                    </select>

                    <button
                        @click="showStats = !showStats"
                        :class="[
                            'p-2 rounded-lg transition-all',
                            showStats ?
                                (isDark ? 'bg-blue-600 text-white' : 'bg-blue-500 text-white') :
                                (isDark ? 'bg-gray-700 text-gray-300 hover:bg-gray-600' : 'bg-slate-100 text-slate-600 hover:bg-slate-200')
                        ]"
                        title="Toggle Statistics"
                    >
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <!-- Statistics Panel -->
        <div v-if="showStats && stats" :class="[
            'border-b p-6',
            isDark ? 'bg-gray-800/30 border-gray-700' : 'bg-white/80 border-slate-200'
        ]">
            <div class="grid grid-cols-2 md:grid-cols-5 gap-4">
                <div :class="[
                    'rounded-lg p-4 text-center',
                    isDark ? 'bg-gray-700/50' : 'bg-slate-100/80'
                ]">
                    <div :class="['text-2xl font-bold', isDark ? 'text-blue-400' : 'text-blue-600']">
                        {{ stats.totalTrades }}
                    </div>
                    <div :class="['text-sm', isDark ? 'text-gray-400' : 'text-slate-600']">Total Trades</div>
                </div>
                <div :class="[
                    'rounded-lg p-4 text-center',
                    isDark ? 'bg-gray-700/50' : 'bg-slate-100/80'
                ]">
                    <div class="text-2xl font-bold text-green-400">{{ stats.winRate }}%</div>
                    <div :class="['text-sm', isDark ? 'text-gray-400' : 'text-slate-600']">Win Rate</div>
                </div>
                <div :class="[
                    'rounded-lg p-4 text-center',
                    isDark ? 'bg-gray-700/50' : 'bg-slate-100/80'
                ]">
                    <div :class="['text-2xl font-bold', stats.totalProfit >= 0 ? 'text-green-400' : 'text-red-400']">
                        {{ formatCurrency(stats.totalProfit) }}
                    </div>
                    <div :class="['text-sm', isDark ? 'text-gray-400' : 'text-slate-600']">Total P&L</div>
                </div>
                <div :class="[
                    'rounded-lg p-4 text-center',
                    isDark ? 'bg-gray-700/50' : 'bg-slate-100/80'
                ]">
                    <div class="text-2xl font-bold text-red-400">{{ stats.maxDrawdown }}%</div>
                    <div :class="['text-sm', isDark ? 'text-gray-400' : 'text-slate-600']">Max Drawdown</div>
                </div>
                <div :class="[
                    'rounded-lg p-4 text-center',
                    isDark ? 'bg-gray-700/50' : 'bg-slate-100/80'
                ]">
                    <div class="text-2xl font-bold text-purple-400">{{ stats.profitFactor }}</div>
                    <div :class="['text-sm', isDark ? 'text-gray-400' : 'text-slate-600']">Profit Factor</div>
                </div>
            </div>
        </div>

        <!-- Chart -->
        <div class="p-6">
            <div v-if="dailyData.length" class="relative">
                <VueApexCharts
                    :type="chartType === 'pnl' ? 'bar' : 'line'"
                    height="380"
                    :options="chartOptions"
                    :series="chartSeries"
                />
            </div>
            <div v-else :class="[
                'flex flex-col items-center justify-center py-16',
                isDark ? 'text-gray-400' : 'text-slate-600'
            ]">
                <svg class="w-16 h-16 mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                          d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                <p :class="['text-lg font-medium', isDark ? 'text-white' : 'text-slate-900']">No trading data
                    available</p>
                <p :class="['text-sm mt-1', isDark ? 'text-gray-400' : 'text-slate-600']">Start adding trades to see
                    your performance metrics</p>
            </div>
        </div>
    </div>
</template>
