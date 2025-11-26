<template>
    <div :class="[
        'rounded-xl shadow-xl border flex flex-col backdrop-blur-sm h-full',
        getThemeClass('chartCard')
    ]">
        <!-- Header - Compact -->
        <div :class="['p-2 rounded-t-xl border-b flex-shrink-0', getThemeClass('chartHeader')]">
            <div class="flex justify-between items-center">
                <div>
                    <h2 :class="['text-sm font-bold', getThemeClass('textPrimary')]">Performance by Instrument</h2>
                    <p :class="['text-xs', getThemeClass('textSecondary')]">Trading Results by Symbol</p>
                </div>

                <div class="flex items-center space-x-2">
                    <!-- Total P/L -->
                    <div class="flex items-center space-x-1">
                        <span :class="[
                            'text-xs font-bold',
                            totalMetrics.totalProfit >= 0 ?
                                (isDark ? 'text-green-400' : 'text-green-600') :
                                (isDark ? 'text-red-400' : 'text-red-600')
                        ]">
                            {{ totalMetrics.totalProfit >= 0 ? '+' : '' }}{{ formatCurrency(totalMetrics.totalProfit) }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content area - uses remaining height -->
        <div class="p-1.5 flex-1 flex flex-col overflow-hidden min-h-0">
            <!-- Performance Chart - compact height -->
            <div class="mb-1 flex-shrink-0" style="height: 35%;">
                <div class="flex items-center justify-between mb-0.5">
                    <h3 :class="['text-xs font-semibold', getThemeClass('textPrimary')]">Profit/Loss by Symbol</h3>
                </div>
                <div :class="['w-full rounded-lg p-0.5 border transition-all duration-300', getThemeClass('card')]" style="height: calc(100% - 20px);">
                    <apexchart
                        :key="chartKey"
                        width="100%"
                        height="100%"
                        type="bar"
                        :options="chartOptions"
                        :series="chartSeries"
                    ></apexchart>
                </div>
            </div>

            <!-- Quick Stats Row - compact -->
            <div class="grid grid-cols-3 gap-1 mb-1 flex-shrink-0" style="height: 15%;">
                <!-- Best Performer -->
                <div :class="[
                    'rounded-lg p-1 border transition-all duration-300 hover:scale-[1.02] flex flex-col',
                    isDark ? 'bg-gradient-to-br from-green-900/20 to-green-800/10 border-green-700/30' : 'bg-gradient-to-br from-green-50 to-green-100/50 border-green-200'
                ]">
                    <h4 :class="['text-xs font-medium mb-0.5', isDark ? 'text-green-400' : 'text-green-600']">Best</h4>
                    <div class="flex-1 flex flex-col items-center justify-center">
                        <span :class="['text-xs font-bold', isDark ? 'text-green-400' : 'text-green-600']">{{ bestPerformer?.symbol || '--' }}</span>
                        <span :class="['text-xs', getThemeClass('textSecondary')]">
                            {{ bestPerformer ? formatCurrency(bestPerformer.profit) : '--' }}
                        </span>
                    </div>
                </div>

                <!-- Worst Performer -->
                <div :class="[
                    'rounded-lg p-1 border transition-all duration-300 hover:scale-[1.02] flex flex-col',
                    isDark ? 'bg-gradient-to-br from-red-900/20 to-red-800/10 border-red-700/30' : 'bg-gradient-to-br from-red-50 to-red-100/50 border-red-200'
                ]">
                    <h4 :class="['text-xs font-medium mb-0.5', isDark ? 'text-red-400' : 'text-red-600']">Worst</h4>
                    <div class="flex-1 flex flex-col items-center justify-center">
                        <span :class="['text-xs font-bold', isDark ? 'text-red-400' : 'text-red-600']">{{ worstPerformer?.symbol || '--' }}</span>
                        <span :class="['text-xs', getThemeClass('textSecondary')]">
                            {{ worstPerformer ? formatCurrency(worstPerformer.profit) : '--' }}
                        </span>
                    </div>
                </div>

                <!-- Total Symbols -->
                <div :class="['rounded-lg p-1 border transition-all duration-300 hover:scale-[1.02] flex flex-col', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-0.5', getThemeClass('textSecondary')]">Symbols</h4>
                    <div class="flex-1 flex flex-col items-center justify-center">
                        <span :class="['text-xs font-bold', getThemeClass('textPrimary')]">{{ sortedData.length }}</span>
                        <span :class="['text-xs', getThemeClass('textSecondary')]">traded</span>
                    </div>
                </div>
            </div>

            <!-- Detailed Breakdown - uses remaining height with scroll -->
            <div class="flex-1 overflow-hidden min-h-0">
                <h3 :class="['text-xs font-semibold mb-1', getThemeClass('textPrimary')]">Detailed Breakdown</h3>

                <div class="h-full overflow-y-auto space-y-0.5 pr-1" style="height: calc(100% - 20px);">
                    <div
                        v-for="(instrument, index) in sortedData.slice(0, 8)"
                        :key="`${instrument.symbol}-${instrument.profit}`"
                        :class="[
                            'p-1 rounded-lg border transition-all duration-300 hover:scale-[1.01] hover:shadow-lg flex-shrink-0',
                            getBgColor(instrument.profit),
                            isDark ? 'hover:shadow-black/20' : 'hover:shadow-gray-500/20'
                        ]"
                    >
                        <div class="flex justify-between items-center">
                            <div class="flex items-center space-x-1">
                                <div class="flex items-center space-x-1">
                                    <div class="w-1.5 h-1.5 rounded-full"
                                         :class="getIndicatorColor(instrument.profit)">
                                    </div>
                                    <span :class="['text-xs font-bold', getThemeClass('textPrimary')]">{{
                                            instrument.symbol
                                        }}</span>
                                </div>

                                <div :class="['text-xs', getThemeClass('textSecondary')]">
                                    {{ instrument.trades }}t
                                </div>
                            </div>

                            <div class="flex items-center space-x-1">
                                <div class="text-right">
                                    <div :class="['text-xs', getThemeClass('textSecondary')]">{{ instrument.winRate }}%</div>
                                </div>

                                <div class="text-right min-w-[50px]">
                                    <div :class="['text-xs font-bold', getProfitColor(instrument.profit)]">
                                        {{ formatCurrency(instrument.profit) }}
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Compact Win Rate Progress Bar -->
                        <div class="mt-0.5">
                            <div
                                :class="['w-full h-0.5 rounded-full overflow-hidden', isDark ? 'bg-gray-700/50' : 'bg-gray-200']">
                                <div
                                    :class="[
                                        'h-full transition-all duration-700 ease-out',
                                        isDark ? 'bg-gradient-to-r from-blue-400 to-blue-500' : 'bg-gradient-to-r from-blue-500 to-blue-600'
                                    ]"
                                    :style="`width: ${instrument.winRate}%`"
                                ></div>
                            </div>
                        </div>
                    </div>

                    <!-- Show more indicator if there are more than 8 symbols -->
                    <div v-if="sortedData.length > 8" :class="['text-center py-1', getThemeClass('textSecondary')]">
                        <span class="text-xs">+{{ sortedData.length - 8 }} more symbols</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, onMounted, computed, watch, nextTick} from 'vue';
import {useTheme} from '@/composables/useTheme';

const {isDark, getThemeClass} = useTheme();

const props = defineProps({
    tradeData: {
        type: Array,
        default: () => []
    }
});

// Add a key to force chart re-render when needed
const chartKey = ref(0);

// Sort data by profit descending
const sortedData = computed(() => {
    return [...props.tradeData].sort((a, b) => b.profit - a.profit);
});

// Best and worst performers
const bestPerformer = computed(() => {
    if (sortedData.value.length === 0) return null;
    return sortedData.value[0];
});

const worstPerformer = computed(() => {
    if (sortedData.value.length === 0) return null;
    return sortedData.value[sortedData.value.length - 1];
});

// Chart colors computed based on sorted data
const chartColors = computed(() => {
    return sortedData.value.map(item =>
        item.profit >= 0 ? '#10B981' : '#EF4444'
    );
});

// Chart data for profit by instrument
const chartOptions = computed(() => ({
    chart: {
        type: 'bar',
        height: '100%',
        toolbar: {
            show: false
        },
        background: 'transparent',
        fontFamily: 'inherit',
        animations: {
            enabled: true,
            easing: 'easeinout',
            speed: 800
        }
    },
    colors: chartColors.value,
    plotOptions: {
        bar: {
            borderRadius: 2,
            horizontal: false,
            columnWidth: '70%',
            dataLabels: {
                position: 'top'
            },
            distributed: true
        }
    },
    dataLabels: {
        enabled: false
    },
    xaxis: {
        categories: sortedData.value.map(item => item.symbol),
        labels: {
            show: true,
            style: {
                colors: isDark.value ? '#9CA3AF' : '#6b7280',
                fontSize: '8px'
            },
            rotate: -45
        },
        axisBorder: {
            show: false
        },
        axisTicks: {
            show: false
        }
    },
    yaxis: {
        labels: {
            show: true,
            style: {
                colors: isDark.value ? '#9CA3AF' : '#6b7280',
                fontSize: '8px'
            },
            formatter: function (val) {
                return '$' + (val / 1000).toFixed(1) + 'K';
            }
        }
    },
    grid: {
        show: true,
        borderColor: isDark.value ? '#374151' : '#e5e7eb',
        strokeDashArray: 0,
        yaxis: {
            lines: {
                show: true
            }
        },
        xaxis: {
            lines: {
                show: false
            }
        },
        padding: {
            left: 0,
            right: 0,
            top: 2,
            bottom: 0
        }
    },
    legend: {
        show: false
    },
    tooltip: {
        theme: isDark.value ? 'dark' : 'light',
        style: {
            fontSize: '10px',
            fontFamily: 'inherit'
        },
        y: {
            formatter: function (val) {
                return val >= 0 ? `$${val.toFixed(2)}` : `-$${Math.abs(val).toFixed(2)}`;
            }
        }
    }
}));

// Make chart series computed for better reactivity
const chartSeries = computed(() => [
    {
        name: 'Profit/Loss',
        data: sortedData.value.map(item => item.profit)
    }
]);

// Utility function to format currency
const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount);
};

// Get color based on profit
const getProfitColor = (profit) => {
    if (profit > 0) return isDark.value ? 'text-green-400' : 'text-green-600';
    if (profit < 0) return isDark.value ? 'text-red-400' : 'text-red-600';
    return getThemeClass('textSecondary');
};

// Get background color based on profit
const getBgColor = (profit) => {
    if (profit > 0) {
        return isDark.value ? 'bg-green-500/10 border-green-500/20' : 'bg-green-50 border-green-200';
    }
    if (profit < 0) {
        return isDark.value ? 'bg-red-500/10 border-red-500/20' : 'bg-red-50 border-red-200';
    }
    return isDark.value ? 'bg-gray-500/10 border-gray-500/20' : 'bg-gray-50 border-gray-200';
};

// Get indicator dot color based on profit
const getIndicatorColor = (profit) => {
    if (profit > 0) return isDark.value ? 'bg-green-400' : 'bg-green-500';
    if (profit < 0) return isDark.value ? 'bg-red-400' : 'bg-red-500';
    return isDark.value ? 'bg-gray-400' : 'bg-gray-500';
};

// Calculate total metrics
const totalMetrics = computed(() => {
    const totalTrades = props.tradeData.reduce((sum, item) => sum + item.trades, 0);
    const totalProfit = props.tradeData.reduce((sum, item) => sum + item.profit, 0);
    const avgWinRate = props.tradeData.reduce((sum, item) => sum + item.winRate, 0) / props.tradeData.length;

    return {
        totalTrades,
        totalProfit,
        avgWinRate: Math.round(avgWinRate)
    };
});

// Force chart update when data changes significantly
const forceChartUpdate = () => {
    chartKey.value += 1;
};

// Watch for changes in tradeData and force update if needed
watch(() => props.tradeData, (newData, oldData) => {
    nextTick(() => {
        forceChartUpdate();
    });
}, {deep: true});

onMounted(() => {
    console.log('Component mounted with data:', props.tradeData);
});
</script>
