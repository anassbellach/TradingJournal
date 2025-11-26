<template>
    <div class="bg-gray-900 text-white p-4 rounded-lg">
        <!-- Header with filters -->
        <div class="flex flex-col sm:flex-row justify-between items-center mb-6 gap-4">
            <h2 class="text-2xl font-bold">Equity Curve</h2>

            <!-- Timeframe selectors -->
            <div class="flex space-x-2">
                <button
                    v-for="period in timeframes"
                    :key="period.value"
                    @click="changeTimeframe(period.value)"
                    :class="[
                        'px-3 py-1 rounded text-sm',
                        selectedTimeframe === period.value
                            ? 'bg-blue-600 text-white'
                            : 'bg-gray-700 hover:bg-gray-600'
                    ]"
                >
                    {{ period.label }}
                </button>

                <!-- Custom date range selector -->
                <button
                    @click="showDatePicker = !showDatePicker"
                    :class="[
                        'px-3 py-1 rounded text-sm',
                        isCustomRange ? 'bg-blue-600 text-white' : 'bg-gray-700 hover:bg-gray-600'
                    ]"
                >
                    <span>Custom</span>
                </button>
            </div>
        </div>

        <!-- Date picker -->
        <div v-if="showDatePicker" class="mb-4 flex flex-col sm:flex-row gap-4">
            <div class="flex items-center gap-2">
                <label class="text-gray-400">Start:</label>
                <input
                    type="date"
                    v-model="customDateRange.start"
                    class="bg-gray-800 border border-gray-700 rounded p-1 text-sm"
                />
            </div>
            <div class="flex items-center gap-2">
                <label class="text-gray-400">End:</label>
                <input
                    type="date"
                    v-model="customDateRange.end"
                    class="bg-gray-800 border border-gray-700 rounded p-1 text-sm"
                />
            </div>
            <button
                @click="applyCustomRange"
                class="px-3 py-1 bg-blue-600 rounded text-sm"
            >
                Apply
            </button>
        </div>

        <!-- Scale toggle -->
        <div class="mb-4 flex items-center justify-end">
            <span class="text-gray-400 text-sm mr-2">Scale:</span>
            <div class="flex bg-gray-800 rounded overflow-hidden">
                <button
                    @click="toggleScale('linear')"
                    :class="[
                        'px-3 py-1 text-xs',
                        chartScale === 'linear' ? 'bg-gray-600' : 'bg-gray-800 hover:bg-gray-700'
                    ]"
                >
                    Linear
                </button>
                <button
                    @click="toggleScale('logarithmic')"
                    :class="[
                        'px-3 py-1 text-xs',
                        chartScale === 'logarithmic' ? 'bg-gray-600' : 'bg-gray-800 hover:bg-gray-700'
                    ]"
                >
                    Log
                </button>
            </div>
        </div>

        <!-- Loading state -->
        <div v-if="loading" class="h-64 w-full flex items-center justify-center">
            <div class="text-gray-400">Loading chart data...</div>
        </div>

        <!-- Chart Area -->
        <div v-else class="h-64 w-full">
            <VueApexCharts
                type="area"
                height="100%"
                :options="chartOptions"
                :series="series"
            />
        </div>

        <!-- Metrics Summary -->
        <div class="mt-4 border-t border-gray-700 pt-4">
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 mb-4">
                <div class="text-gray-400">
                    Starting: <span class="text-white font-medium">{{ formatCurrency(startingEquity) }}</span>
                </div>
                <div class="text-gray-400">
                    Current: <span class="text-white font-medium">{{ formatCurrency(currentEquity) }}</span>
                </div>
                <div :class="totalProfit >= 0 ? 'text-green-400 font-bold' : 'text-red-400 font-bold'">
                    {{ totalProfit >= 0 ? '+' : '' }}{{ profitPercentage }}%
                    ({{ formatCurrency(totalProfit) }})
                </div>
                <div class="text-gray-400">
                    Max DD: <span class="text-red-400 font-medium">{{ maxDrawdown }}%</span>
                </div>
            </div>

            <!-- Additional metrics -->
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
                <div class="text-gray-400">
                    Win Rate: <span class="text-white">{{ winRate }}%</span>
                </div>
                <div class="text-gray-400">
                    Profit Factor: <span class="text-white">{{ profitFactor }}</span>
                </div>
                <div class="text-gray-400">
                    Avg Win: <span class="text-green-400">{{ formatCurrency(avgWin) }}</span>
                </div>
                <div class="text-gray-400">
                    Avg Loss: <span class="text-red-400">{{ formatCurrency(avgLoss) }}</span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, onMounted, watch } from 'vue';
import VueApexCharts from 'vue3-apexcharts';

// Props - simplified to match your working component pattern
const props = defineProps({
    trades: {
        type: Array,
        default: () => []
    },
    initialBalance: {
        type: Number,
        default: 200000
    }
});

const loading = ref(false);
const processedData = ref([]);
const showDatePicker = ref(false);
const chartScale = ref('linear');

// Date ranges
const selectedTimeframe = ref('1M');
const isCustomRange = ref(false);
const customDateRange = ref({
    start: '',
    end: ''
});

const timeframes = [
    { label: '1W', value: '1W' },
    { label: '1M', value: '1M' },
    { label: '3M', value: '3M' },
    { label: 'YTD', value: 'YTD' },
    { label: 'ALL', value: 'ALL' }
];

// Filter trades based on selected timeframe
const filteredTrades = computed(() => {
    if (!props.trades || props.trades.length === 0) return [];

    if (selectedTimeframe.value === 'ALL' && !isCustomRange.value) {
        return props.trades;
    }

    const now = new Date();
    let cutoffDate = new Date();

    if (isCustomRange.value) {
        if (customDateRange.value.start && customDateRange.value.end) {
            const startDate = new Date(customDateRange.value.start);
            const endDate = new Date(customDateRange.value.end);
            return props.trades.filter(trade => {
                const tradeDate = new Date(trade.trade_date);
                return tradeDate >= startDate && tradeDate <= endDate;
            });
        }
        return props.trades;
    }

    switch (selectedTimeframe.value) {
        case '1W':
            cutoffDate.setDate(now.getDate() - 7);
            break;
        case '1M':
            cutoffDate.setMonth(now.getMonth() - 1);
            break;
        case '3M':
            cutoffDate.setMonth(now.getMonth() - 3);
            break;
        case 'YTD':
            cutoffDate = new Date(now.getFullYear(), 0, 1);
            break;
        default:
            return props.trades;
    }

    return props.trades.filter(trade => new Date(trade.trade_date) >= cutoffDate);
});

// Calculate equity curve data
const equityData = computed(() => {
    if (!filteredTrades.value || filteredTrades.value.length === 0) {
        return [{ x: new Date().getTime(), y: props.initialBalance }];
    }

    // Sort trades by date
    const sortedTrades = [...filteredTrades.value].sort((a, b) =>
        new Date(a.trade_date) - new Date(b.trade_date)
    );

    let runningBalance = props.initialBalance;
    const equityPoints = [{ x: new Date(sortedTrades[0].trade_date).getTime(), y: runningBalance }];

    sortedTrades.forEach(trade => {
        runningBalance += parseFloat(trade.profit);
        equityPoints.push({
            x: new Date(trade.trade_date).getTime(),
            y: runningBalance,
            tradeId: trade.id,
            tradeDetails: trade
        });
    });

    return equityPoints;
});

// Chart configuration
const chartOptions = computed(() => ({
    chart: {
        type: 'area',
        height: '100%',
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
        background: 'transparent',
        foreColor: '#9ca3af',
        animations: {
            enabled: true
        }
    },
    stroke: {
        curve: 'smooth',
        width: 2
    },
    colors: ['#10b981'],
    fill: {
        type: 'gradient',
        gradient: {
            shadeIntensity: 1,
            opacityFrom: 0.5,
            opacityTo: 0.1,
            stops: [0, 90, 100]
        }
    },
    dataLabels: {
        enabled: false
    },
    grid: {
        borderColor: '#374151',
        strokeDashArray: 3,
        xaxis: {
            lines: {
                show: false
            }
        },
        yaxis: {
            lines: {
                show: true
            }
        }
    },
    xaxis: {
        type: 'datetime',
        labels: {
            style: {
                colors: '#9ca3af',
            },
            datetimeFormatter: {
                year: 'yyyy',
                month: 'MMM \'yy',
                day: 'dd MMM',
                hour: 'HH:mm'
            }
        }
    },
    yaxis: {
        logarithmic: chartScale.value === 'logarithmic',
        min: function (min) {
            return min * 0.9;
        },
        max: function (max) {
            return max * 1.1;
        },
        labels: {
            style: {
                colors: '#9ca3af',
            },
            formatter: function (value) {
                return '$' + value.toFixed(0)
            }
        }
    },
    tooltip: {
        theme: 'dark',
        x: {
            show: true,
            format: 'dd MMM yyyy'
        },
        y: {
            formatter: function (value) {
                return '$' + value.toFixed(2)
            }
        },
        custom: function({series, seriesIndex, dataPointIndex, w}) {
            const dataPoint = equityData.value[dataPointIndex];
            if (dataPoint?.tradeDetails) {
                return '<div class="p-2">' +
                    '<div>Date: ' + new Date(dataPoint.x).toLocaleDateString() + '</div>' +
                    '<div>Equity: $' + dataPoint.y.toFixed(2) + '</div>' +
                    '<div class="mt-1 pt-1 border-t border-gray-700">' +
                    '<div>Symbol: ' + dataPoint.tradeDetails.symbol + '</div>' +
                    '<div>Profit: ' + (dataPoint.tradeDetails.profit >= 0 ? '+' : '') +
                    '$' + parseFloat(dataPoint.tradeDetails.profit).toFixed(2) + '</div>' +
                    '</div>' +
                    '</div>';
            }
            return '<div class="p-2">' +
                '<div>Date: ' + new Date(dataPoint.x).toLocaleDateString() + '</div>' +
                '<div>Equity: $' + dataPoint.y.toFixed(2) + '</div>' +
                '</div>';
        }
    },
    markers: {
        size: 0,
        hover: {
            size: 5
        }
    }
}));

const series = computed(() => [
    {
        name: 'Equity',
        data: equityData.value
    }
]);

// Change timeframe function
const changeTimeframe = (period) => {
    selectedTimeframe.value = period;
    isCustomRange.value = false;
    showDatePicker.value = false;
};

// Apply custom date range
const applyCustomRange = () => {
    if (!customDateRange.value.start || !customDateRange.value.end) {
        return;
    }

    isCustomRange.value = true;
    selectedTimeframe.value = null;
    showDatePicker.value = false;
};

// Toggle between linear and logarithmic scale
const toggleScale = (scale) => {
    chartScale.value = scale;
};

// Calculate metrics
const startingEquity = computed(() => props.initialBalance);

const currentEquity = computed(() => {
    if (!equityData.value || equityData.value.length === 0) return props.initialBalance;
    return equityData.value[equityData.value.length - 1].y;
});

const totalProfit = computed(() => {
    return currentEquity.value - startingEquity.value;
});

const profitPercentage = computed(() => {
    return ((totalProfit.value / startingEquity.value) * 100).toFixed(2);
});

// Calculate max drawdown
const maxDrawdown = computed(() => {
    if (!equityData.value || equityData.value.length <= 1) return '0.00';

    let maxDD = 0;
    let peak = equityData.value[0].y;

    for (let i = 1; i < equityData.value.length; i++) {
        const current = equityData.value[i].y;
        peak = Math.max(peak, current);

        const drawdown = ((peak - current) / peak) * 100;
        maxDD = Math.max(maxDD, drawdown);
    }

    return maxDD.toFixed(2);
});

// Calculate win rate
const winRate = computed(() => {
    if (!filteredTrades.value || filteredTrades.value.length === 0) return '0.00';

    const winningTrades = filteredTrades.value.filter(trade => parseFloat(trade.profit) > 0);
    return ((winningTrades.length / filteredTrades.value.length) * 100).toFixed(2);
});

// Calculate profit factor
const profitFactor = computed(() => {
    if (!filteredTrades.value || filteredTrades.value.length === 0) return '0.00';

    const grossProfit = filteredTrades.value
        .filter(trade => parseFloat(trade.profit) > 0)
        .reduce((sum, trade) => sum + parseFloat(trade.profit), 0);

    const grossLoss = Math.abs(filteredTrades.value
        .filter(trade => parseFloat(trade.profit) < 0)
        .reduce((sum, trade) => sum + parseFloat(trade.profit), 0));

    if (grossLoss === 0) return grossProfit > 0 ? 'Inf' : '0.00';
    return (grossProfit / grossLoss).toFixed(2);
});

// Calculate average win
const avgWin = computed(() => {
    if (!filteredTrades.value || filteredTrades.value.length === 0) return 0;

    const winningTrades = filteredTrades.value.filter(trade => parseFloat(trade.profit) > 0);
    if (winningTrades.length === 0) return 0;

    const totalWinAmount = winningTrades.reduce((sum, trade) => sum + parseFloat(trade.profit), 0);
    return totalWinAmount / winningTrades.length;
});

// Calculate average loss
const avgLoss = computed(() => {
    if (!filteredTrades.value || filteredTrades.value.length === 0) return 0;

    const losingTrades = filteredTrades.value.filter(trade => parseFloat(trade.profit) < 0);
    if (losingTrades.length === 0) return 0;

    const totalLossAmount = losingTrades.reduce((sum, trade) => sum + parseFloat(trade.profit), 0);
    return totalLossAmount / losingTrades.length;
});

const formatCurrency = (value) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD'
    }).format(value);
};

// Watch for data changes
watch(() => props.trades, () => {
    processedData.value = equityData.value;
}, { immediate: true, deep: true });

onMounted(() => {
    processedData.value = equityData.value;
});
</script>
