<template>
    <div :class="[
        'rounded-xl shadow-xl border flex flex-col backdrop-blur-sm h-full',
        getThemeClass('chartCard')
    ]">
        <!-- Header - Compact -->
        <div :class="['p-2 rounded-t-xl border-b flex-shrink-0', getThemeClass('chartHeader')]">
            <div class="flex justify-between items-center">
                <div>
                    <h2 :class="['text-sm font-bold', getThemeClass('textPrimary')]">Performance by Hour</h2>
                    <p :class="['text-xs', getThemeClass('textSecondary')]">Trading Activity Throughout the Day</p>
                </div>

                <div class="flex items-center space-x-1.5">
                    <!-- Timezone indicator -->
                    <div class="flex items-center space-x-0.5">
                        <svg :class="['w-2.5 h-2.5', getThemeClass('textSecondary')]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <span :class="['text-xs', getThemeClass('textSecondary')]">{{ timezone }}</span>
                    </div>

                    <!-- Total trades indicator -->
                    <div class="flex items-center space-x-0.5">
                        <span :class="['text-xs', getThemeClass('textSecondary')]">Total:</span>
                        <span :class="['text-xs font-semibold', getThemeClass('textPrimary')]">{{ totalTrades }}t</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Main content area - uses remaining height -->
        <div class="p-1.5 flex-1 flex flex-col overflow-hidden min-h-0">
            <!-- Metric Selection Tabs - compact -->
            <div :class="['flex space-x-0.5 mb-1 rounded-lg p-0.5 flex-shrink-0', isDark ? 'bg-gray-800/30' : 'bg-gray-100/80']">
                <button
                    @click="changeMetric('profit')"
                    :class="[
                        'flex-1 py-0.5 px-1 rounded text-xs font-medium transition-all duration-200',
                        selectedMetric === 'profit'
                            ? 'bg-blue-500 text-white shadow-lg'
                            : getThemeClass('textSecondary') + ' ' + getThemeClass('hoverBg')
                    ]"
                >
                    P/L
                </button>
                <button
                    @click="changeMetric('trades')"
                    :class="[
                        'flex-1 py-0.5 px-1 rounded text-xs font-medium transition-all duration-200',
                        selectedMetric === 'trades'
                            ? 'bg-blue-500 text-white shadow-lg'
                            : getThemeClass('textSecondary') + ' ' + getThemeClass('hoverBg')
                    ]"
                >
                    Count
                </button>
                <button
                    @click="changeMetric('winRate')"
                    :class="[
                        'flex-1 py-0.5 px-1 rounded text-xs font-medium transition-all duration-200',
                        selectedMetric === 'winRate'
                            ? 'bg-blue-500 text-white shadow-lg'
                            : getThemeClass('textSecondary') + ' ' + getThemeClass('hoverBg')
                    ]"
                >
                    WR
                </button>
            </div>

            <!-- Chart Section - compact -->
            <div class="mb-1 flex-shrink-0" style="height: 35%;">
                <div :class="['w-full rounded-lg p-0.5 border transition-all duration-300 hover:scale-[1.01] h-full', getThemeClass('card')]">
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

            <!-- Key Insights Grid - compact -->
            <div class="grid grid-cols-3 gap-1 mb-1 flex-shrink-0" style="height: 15%;">
                <!-- Best Hour -->
                <div :class="[
                    'rounded-lg p-1 border transition-all duration-300 hover:scale-[1.02] flex flex-col',
                    isDark ? 'bg-gradient-to-br from-green-900/20 to-green-800/10 border-green-700/30' : 'bg-gradient-to-br from-green-50 to-green-100/50 border-green-200'
                ]">
                    <h4 :class="['text-xs font-medium mb-0.5', isDark ? 'text-green-400' : 'text-green-600']">Best</h4>
                    <div class="flex-1 flex flex-col items-center justify-center">
                        <span :class="['text-xs font-bold', isDark ? 'text-green-400' : 'text-green-600']">{{ bestHour?.hourDisplay || '--' }}</span>
                        <span :class="['text-xs', getThemeClass('textSecondary')]">
                            {{ bestHour ? formatMetricValue(bestHour[selectedMetric], selectedMetric) : '--' }}
                        </span>
                    </div>
                </div>

                <!-- Worst Hour -->
                <div :class="[
                    'rounded-lg p-1 border transition-all duration-300 hover:scale-[1.02] flex flex-col',
                    isDark ? 'bg-gradient-to-br from-red-900/20 to-red-800/10 border-red-700/30' : 'bg-gradient-to-br from-red-50 to-red-100/50 border-red-200'
                ]">
                    <h4 :class="['text-xs font-medium mb-0.5', isDark ? 'text-red-400' : 'text-red-600']">Worst</h4>
                    <div class="flex-1 flex flex-col items-center justify-center">
                        <span :class="['text-xs font-bold', isDark ? 'text-red-400' : 'text-red-600']">{{ worstHour?.hourDisplay || '--' }}</span>
                        <span :class="['text-xs', getThemeClass('textSecondary')]">
                            {{ worstHour ? formatMetricValue(worstHour[selectedMetric], selectedMetric) : '--' }}
                        </span>
                    </div>
                </div>

                <!-- Average per Hour -->
                <div :class="['rounded-lg p-1 border transition-all duration-300 hover:scale-[1.02] flex flex-col', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-0.5', getThemeClass('textSecondary')]">Avg/Hr</h4>
                    <div class="flex-1 flex flex-col items-center justify-center">
                        <span :class="['text-xs font-bold', getThemeClass('textPrimary')]">
                            {{
                                selectedMetric === 'profit' ? formatCurrency(totalProfit / 24) :
                                    selectedMetric === 'winRate' ? ((hourlyData.reduce((sum, h) => sum + h.winRate, 0) / 24).toFixed(1) + '%') :
                                        (totalTrades / 24).toFixed(1)
                            }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Trading Session Summary - uses remaining height -->
            <div :class="['rounded-lg p-1 border transition-all duration-300 flex-1 min-h-0 flex flex-col', getThemeClass('card')]">
                <div class="flex justify-between items-center mb-1">
                    <h4 :class="['text-xs font-semibold', getThemeClass('textSecondary')]">Session Analysis</h4>
                    <span :class="[
                        'text-xs px-1 py-0.5 rounded-full font-medium',
                        isDark ? 'bg-blue-500/20 text-blue-400 border border-blue-500/30' : 'bg-blue-100 text-blue-600 border border-blue-300'
                    ]">
                        {{ hourlyData.filter(h => h.trades > 0).length }} active
                    </span>
                </div>

                <!-- Compact Session breakdown - 2x2 grid -->
                <div class="grid grid-cols-2 gap-1 flex-1">
                    <!-- Morning Session -->
                    <div :class="['rounded-lg p-1.5 border', isDark ? 'bg-gradient-to-br from-orange-900/20 to-orange-800/10 border-orange-700/30' : 'bg-gradient-to-br from-orange-50 to-orange-100/50 border-orange-200']">
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center space-x-1">
                                <svg :class="['w-2.5 h-2.5', isDark ? 'text-orange-400' : 'text-orange-600']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                <h5 :class="['text-xs font-semibold', isDark ? 'text-orange-400' : 'text-orange-600']">Morning</h5>
                            </div>
                            <span :class="['text-xs', getThemeClass('textSecondary')]">07-11</span>
                        </div>
                        <div class="space-y-0.5">
                            <div class="flex justify-between items-center">
                                <span :class="['text-xs', getThemeClass('textSecondary')]">Trades:</span>
                                <span :class="['text-xs font-bold', getThemeClass('textPrimary')]">
                                    {{ hourlyData.slice(7, 12).reduce((sum, h) => sum + h.trades, 0) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span :class="['text-xs', getThemeClass('textSecondary')]">P/L:</span>
                                <span :class="['text-xs font-bold', hourlyData.slice(7, 12).reduce((sum, h) => sum + h.profit, 0) >= 0 ? (isDark ? 'text-green-400' : 'text-green-600') : (isDark ? 'text-red-400' : 'text-red-600')]">
                                    {{ formatCurrency(hourlyData.slice(7, 12).reduce((sum, h) => sum + h.profit, 0)) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Afternoon Session -->
                    <div :class="['rounded-lg p-1.5 border', isDark ? 'bg-gradient-to-br from-yellow-900/20 to-yellow-800/10 border-yellow-700/30' : 'bg-gradient-to-br from-yellow-50 to-yellow-100/50 border-yellow-200']">
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center space-x-1">
                                <svg :class="['w-2.5 h-2.5', isDark ? 'text-yellow-400' : 'text-yellow-600']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"></path>
                                </svg>
                                <h5 :class="['text-xs font-semibold', isDark ? 'text-yellow-400' : 'text-yellow-600']">Afternoon</h5>
                            </div>
                            <span :class="['text-xs', getThemeClass('textSecondary')]">13-16</span>
                        </div>
                        <div class="space-y-0.5">
                            <div class="flex justify-between items-center">
                                <span :class="['text-xs', getThemeClass('textSecondary')]">Trades:</span>
                                <span :class="['text-xs font-bold', getThemeClass('textPrimary')]">
                                    {{ hourlyData.slice(13, 17).reduce((sum, h) => sum + h.trades, 0) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span :class="['text-xs', getThemeClass('textSecondary')]">P/L:</span>
                                <span :class="['text-xs font-bold', hourlyData.slice(13, 17).reduce((sum, h) => sum + h.profit, 0) >= 0 ? (isDark ? 'text-green-400' : 'text-green-600') : (isDark ? 'text-red-400' : 'text-red-600')]">
                                    {{ formatCurrency(hourlyData.slice(13, 17).reduce((sum, h) => sum + h.profit, 0)) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Evening Session -->
                    <div :class="['rounded-lg p-1.5 border', isDark ? 'bg-gradient-to-br from-blue-900/20 to-blue-800/10 border-blue-700/30' : 'bg-gradient-to-br from-blue-50 to-blue-100/50 border-blue-200']">
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center space-x-1">
                                <svg :class="['w-2.5 h-2.5', isDark ? 'text-blue-400' : 'text-blue-600']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                </svg>
                                <h5 :class="['text-xs font-semibold', isDark ? 'text-blue-400' : 'text-blue-600']">Evening</h5>
                            </div>
                            <span :class="['text-xs', getThemeClass('textSecondary')]">17-21</span>
                        </div>
                        <div class="space-y-0.5">
                            <div class="flex justify-between items-center">
                                <span :class="['text-xs', getThemeClass('textSecondary')]">Trades:</span>
                                <span :class="['text-xs font-bold', getThemeClass('textPrimary')]">
                                    {{ hourlyData.slice(17, 22).reduce((sum, h) => sum + h.trades, 0) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span :class="['text-xs', getThemeClass('textSecondary')]">P/L:</span>
                                <span :class="['text-xs font-bold', hourlyData.slice(17, 22).reduce((sum, h) => sum + h.profit, 0) >= 0 ? (isDark ? 'text-green-400' : 'text-green-600') : (isDark ? 'text-red-400' : 'text-red-600')]">
                                    {{ formatCurrency(hourlyData.slice(17, 22).reduce((sum, h) => sum + h.profit, 0)) }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Night Session -->
                    <div :class="['rounded-lg p-1.5 border', isDark ? 'bg-gradient-to-br from-indigo-900/20 to-indigo-800/10 border-indigo-700/30' : 'bg-gradient-to-br from-indigo-50 to-indigo-100/50 border-indigo-200']">
                        <div class="flex items-center justify-between mb-1">
                            <div class="flex items-center space-x-1">
                                <svg :class="['w-2.5 h-2.5', isDark ? 'text-indigo-400' : 'text-indigo-600']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"></path>
                                </svg>
                                <h5 :class="['text-xs font-semibold', isDark ? 'text-indigo-400' : 'text-indigo-600']">Night</h5>
                            </div>
                            <span :class="['text-xs', getThemeClass('textSecondary')]">22-06</span>
                        </div>
                        <div class="space-y-0.5">
                            <div class="flex justify-between items-center">
                                <span :class="['text-xs', getThemeClass('textSecondary')]">Trades:</span>
                                <span :class="['text-xs font-bold', getThemeClass('textPrimary')]">
                                    {{ [...hourlyData.slice(22, 24), ...hourlyData.slice(0, 7)].reduce((sum, h) => sum + h.trades, 0) }}
                                </span>
                            </div>
                            <div class="flex justify-between items-center">
                                <span :class="['text-xs', getThemeClass('textSecondary')]">P/L:</span>
                                <span :class="['text-xs font-bold', [...hourlyData.slice(22, 24), ...hourlyData.slice(0, 7)].reduce((sum, h) => sum + h.profit, 0) >= 0 ? (isDark ? 'text-green-400' : 'text-green-600') : (isDark ? 'text-red-400' : 'text-red-600')]">
                                    {{ formatCurrency([...hourlyData.slice(22, 24), ...hourlyData.slice(0, 7)].reduce((sum, h) => sum + h.profit, 0)) }}
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, onMounted, computed, watch, nextTick} from 'vue';
import {useTheme} from '@/composables/useTheme';
import dayjs from 'dayjs';

const {isDark, getThemeClass} = useTheme();

const props = defineProps({
    tradeData: {
        type: Array,
        default: () => []
    },
    timezone: {
        type: String,
        default: 'UTC'
    }
});

// Performance data by hour
const selectedMetric = ref('profit'); // 'profit', 'trades', 'winRate'
const chartKey = ref(0);

// Process real trade data by hour
const hourlyData = computed(() => {
    // Initialize hours array (0-23)
    const hoursStats = Array.from({length: 24}, (_, hour) => ({
        hour: hour,
        hourDisplay: hour.toString().padStart(2, '0') + ':00',
        trades: 0,
        profit: 0,
        wins: 0,
        losses: 0,
        winRate: 0
    }));

    // Process each trade
    props.tradeData.forEach(trade => {
        let hour;

        // Try to extract hour from available time fields
        if (trade.close_time && trade.close_time !== '00:00:00' && trade.close_time !== null) {
            hour = dayjs(trade.close_time).hour();
        } else if (trade.open_time && trade.open_time !== '00:00:00' && trade.open_time !== null) {
            hour = dayjs(trade.open_time).hour();
        } else if (trade.trade_date) {
            const tradeDateTime = dayjs(trade.trade_date);
            if (tradeDateTime.format('HH:mm:ss') !== '00:00:00') {
                hour = tradeDateTime.hour();
            } else {
                return;
            }
        } else {
            return;
        }

        if (hour < 0 || hour > 23) return;

        const profit = parseFloat(trade.profit) || 0;
        const isWin = profit > 0;

        hoursStats[hour].trades++;
        hoursStats[hour].profit += profit;

        if (isWin) {
            hoursStats[hour].wins++;
        } else {
            hoursStats[hour].losses++;
        }
    });

    // Calculate win rates
    hoursStats.forEach(hourStat => {
        if (hourStat.trades > 0) {
            hourStat.winRate = (hourStat.wins / hourStat.trades) * 100;
        }
    });

    return hoursStats;
});

// Chart configuration for hourly performance
const chartOptions = computed(() => ({
    chart: {
        type: 'bar',
        height: '100%',
        toolbar: {
            show: false
        },
        animations: {
            enabled: true,
            easing: 'easeinout',
            speed: 800
        },
        background: 'transparent',
        fontFamily: 'inherit'
    },
    colors: chartColors.value,
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '70%',
            borderRadius: 2,
            distributed: true
        }
    },
    dataLabels: {
        enabled: false
    },
    stroke: {
        show: false
    },
    grid: {
        borderColor: isDark.value ? '#374151' : '#e5e7eb',
        strokeDashArray: 0,
        xaxis: {
            lines: {
                show: false
            }
        },
        yaxis: {
            lines: {
                show: true
            }
        },
        padding: {
            left: 0,
            right: 0,
            top: 2,
            bottom: 0
        }
    },
    xaxis: {
        categories: hourlyData.value.map(hour => hour.hourDisplay),
        labels: {
            style: {
                colors: isDark.value ? '#9CA3AF' : '#6b7280',
                fontSize: '8px'
            }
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
            style: {
                colors: isDark.value ? '#9CA3AF' : '#6b7280',
                fontSize: '8px'
            },
            formatter: (value) => {
                if (selectedMetric.value === 'profit') {
                    return '$' + (value / 1000).toFixed(1) + 'K';
                } else if (selectedMetric.value === 'winRate') {
                    return value.toFixed(0) + '%';
                } else {
                    return value.toString();
                }
            }
        }
    },
    tooltip: {
        theme: isDark.value ? 'dark' : 'light',
        style: {
            fontSize: '10px',
            fontFamily: 'inherit'
        },
        y: {
            formatter: (value) => {
                if (selectedMetric.value === 'profit') {
                    return '$' + value.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                } else if (selectedMetric.value === 'winRate') {
                    return value.toFixed(1) + '%';
                } else {
                    return value.toString() + ' trades';
                }
            }
        }
    },
    legend: {
        show: false
    }
}));

// Chart colors based on values
const chartColors = computed(() => {
    return hourlyData.value.map(hour => {
        const value = hour[selectedMetric.value];
        if (selectedMetric.value === 'profit') {
            return value >= 0 ? '#10B981' : '#EF4444';
        } else if (selectedMetric.value === 'winRate') {
            return value >= 50 ? '#10B981' : '#EF4444';
        } else {
            return '#3B82F6';
        }
    });
});

const chartSeries = computed(() => [
    {
        name: 'Performance',
        data: hourlyData.value.map(hour => hour[selectedMetric.value])
    }
]);

// Computed properties
const totalTrades = computed(() => {
    return hourlyData.value.reduce((sum, hour) => sum + hour.trades, 0);
});

const totalProfit = computed(() => {
    return hourlyData.value.reduce((sum, hour) => sum + hour.profit, 0);
});

const bestHour = computed(() => {
    if (hourlyData.value.length === 0) return null;

    return hourlyData.value.reduce((best, current) => {
        if (selectedMetric.value === 'profit') {
            return current.profit > best.profit ? current : best;
        } else if (selectedMetric.value === 'winRate') {
            return current.winRate > best.winRate ? current : best;
        } else {
            return current.trades > best.trades ? current : best;
        }
    });
});

const worstHour = computed(() => {
    if (hourlyData.value.length === 0) return null;

    return hourlyData.value.reduce((worst, current) => {
        if (selectedMetric.value === 'profit') {
            return current.profit < worst.profit ? current : worst;
        } else if (selectedMetric.value === 'winRate') {
            return current.winRate < worst.winRate ? current : worst;
        } else {
            return current.trades < worst.trades ? current : worst;
        }
    });
});

// Utility function to format currency
const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(amount);
};

// Format metric value for display
const formatMetricValue = (value, metric) => {
    if (metric === 'profit') {
        return formatCurrency(value);
    } else if (metric === 'winRate') {
        return value.toFixed(1) + '%';
    } else {
        return value.toString();
    }
};

// Change metric and force chart update
const changeMetric = (metric) => {
    selectedMetric.value = metric;
    nextTick(() => {
        chartKey.value += 1;
    });
};

// Watch for data changes and update chart
watch(() => props.tradeData, () => {
    nextTick(() => {
        chartKey.value += 1;
    });
}, {deep: true});

// Watch for metric changes
watch(selectedMetric, () => {
    nextTick(() => {
        chartKey.value += 1;
    });
});

onMounted(() => {
    console.log('HourlyPerformance mounted with trades:', props.tradeData.length);
});
</script>
