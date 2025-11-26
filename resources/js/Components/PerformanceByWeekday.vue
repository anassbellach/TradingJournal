<template>
    <div :class="[
        'rounded-xl shadow-xl border flex flex-col backdrop-blur-sm h-full',
        getThemeClass('chartCard')
    ]">
        <!-- Header - Compact -->
        <div :class="['p-1.5 rounded-t-xl border-b flex-shrink-0', getThemeClass('chartHeader')]">
            <div class="flex justify-between items-center">
                <div>
                    <h2 :class="['text-xs font-bold', getThemeClass('textPrimary')]">Performance by Weekday</h2>
                    <p :class="['text-xs', getThemeClass('textSecondary')]">Trading Results by Day of Week</p>
                </div>

                <div class="flex items-center space-x-2">
                    <!-- Best Day -->
                    <div v-if="totalMetrics.bestDay !== 'N/A'" class="flex items-center space-x-1">
                        <span :class="['text-xs', getThemeClass('textSecondary')]">Best Day:</span>
                        <span :class="['text-xs font-bold', isDark ? 'text-purple-400' : 'text-purple-600']">{{ totalMetrics.bestDay }}</span>
                    </div>
                    <div v-else :class="['text-xs', getThemeClass('textSecondary')]">No data available</div>
                </div>
            </div>
        </div>

        <!-- Main content area - uses remaining height -->
        <div class="p-1.5 flex-1 flex flex-col overflow-hidden min-h-0">
            <!-- Show message when no data -->
            <div v-if="sortedData.length === 0" class="text-center py-4 flex-1 flex flex-col justify-center">
                <div :class="['text-sm mb-1', getThemeClass('textSecondary')]">No trading data available</div>
                <div :class="['text-xs', getThemeClass('textMuted')]">Start adding trades to see your weekday performance</div>
            </div>

            <!-- Show chart and data when available -->
            <template v-else>
                <!-- Performance Chart - compact height -->
                <div class="mb-1.5 flex-shrink-0" style="height: 40%;">
                    <div class="flex items-center justify-between mb-1">
                        <h3 :class="['text-xs font-semibold', getThemeClass('textPrimary')]">Daily P/L Distribution</h3>
                    </div>
                    <div :class="['w-full rounded-lg p-1 border', getThemeClass('card')]" style="height: calc(100% - 20px);">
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

                <!-- Current Day Detail with Pagination - uses remaining height -->
                <div class="flex-1 flex flex-col min-h-0" v-if="currentDay">
                    <div class="flex items-center justify-between mb-1">
                        <h3 :class="['text-xs font-semibold', getThemeClass('textPrimary')]">Day Detail</h3>

                        <!-- Navigation buttons -->
                        <div class="flex space-x-0.5">
                            <button @click="goToPrevDay"
                                    :disabled="currentDayIndex === 0"
                                    :class="[
                                        'p-1 rounded-lg transition-all duration-200 border backdrop-blur-sm disabled:opacity-30 disabled:cursor-not-allowed',
                                        getThemeClass('hoverBg'),
                                        getThemeClass('border')
                                    ]">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </button>
                            <button @click="goToNextDay"
                                    :disabled="currentDayIndex === sortedData.length - 1"
                                    :class="[
                                        'p-1 rounded-lg transition-all duration-200 border backdrop-blur-sm disabled:opacity-30 disabled:cursor-not-allowed',
                                        getThemeClass('hoverBg'),
                                        getThemeClass('border')
                                    ]">
                                <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Current Day Card - takes remaining height -->
                    <div
                        :class="[
                            'flex-1 p-1.5 rounded-lg border transition-all duration-300 hover:scale-[1.01] hover:shadow-lg min-h-0 flex flex-col',
                            getBgColor(currentDay.profit),
                            isDark ? 'hover:shadow-black/20' : 'hover:shadow-gray-500/20'
                        ]">
                        <div class="flex justify-between items-start mb-2">
                            <div class="flex items-center space-x-1.5">
                                <div class="flex items-center space-x-1">
                                    <div class="w-2.5 h-2.5 rounded-full"
                                         :class="currentDay.profit > 0 ?
                                             (isDark ? 'bg-green-400' : 'bg-green-500') :
                                             currentDay.profit < 0 ?
                                             (isDark ? 'bg-red-400' : 'bg-red-500') :
                                             (isDark ? 'bg-gray-400' : 'bg-gray-500')">
                                    </div>
                                    <span :class="['text-sm font-bold', getThemeClass('textPrimary')]">{{ currentDay.day }}</span>
                                </div>

                                <div :class="['text-xs', getThemeClass('textSecondary')]">
                                    {{ currentDay.trades }} trades
                                </div>
                            </div>

                            <div class="text-right">
                                <div :class="['text-xs', getThemeClass('textSecondary')]">Total P/L</div>
                                <div :class="['text-sm font-bold', getProfitColor(currentDay.profit)]">
                                    {{ formatCurrency(currentDay.profit) }}
                                </div>
                            </div>
                        </div>

                        <!-- Enhanced Metrics Grid - compact -->
                        <div class="grid grid-cols-2 gap-2 mb-2 flex-shrink-0">
                            <div :class="['text-center rounded-lg p-2', isDark ? 'bg-gray-800/30' : 'bg-white/50']">
                                <div :class="['text-xs mb-0.5', getThemeClass('textSecondary')]">Win Rate</div>
                                <div :class="['text-sm font-semibold', isDark ? 'text-purple-400' : 'text-purple-600']">{{ currentDay.winRate }}%</div>
                                <div class="mt-1">
                                    <div :class="['w-full h-1.5 rounded-full overflow-hidden', isDark ? 'bg-gray-700/50' : 'bg-gray-200']">
                                        <div
                                            :class="[
                                                'h-full transition-all duration-700 ease-out',
                                                isDark ? 'bg-gradient-to-r from-purple-400 to-purple-500' : 'bg-gradient-to-r from-purple-500 to-purple-600'
                                            ]"
                                            :style="`width: ${currentDay.winRate}%`"
                                        ></div>
                                    </div>
                                </div>
                            </div>

                            <div :class="['text-center rounded-lg p-2', isDark ? 'bg-gray-800/30' : 'bg-white/50']">
                                <div :class="['text-xs mb-0.5', getThemeClass('textSecondary')]">Avg P/L</div>
                                <div :class="['text-sm font-semibold', getProfitColor(currentDay.avgProfit)]">
                                    {{ formatCurrency(currentDay.avgProfit) }}
                                </div>
                                <div class="mt-1 flex items-center justify-center">
                                    <svg v-if="currentDay.avgProfit > 0" :class="['w-4 h-4', isDark ? 'text-green-400' : 'text-green-500']" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    <svg v-else-if="currentDay.avgProfit < 0" :class="['w-4 h-4', isDark ? 'text-red-400' : 'text-red-500']" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    <svg v-else :class="['w-4 h-4', getThemeClass('textSecondary')]" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M4 9h12v2H4z" clip-rule="evenodd"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- Enhanced Performance Analysis - compact -->
                        <div class="flex-1 space-y-2 min-h-0 overflow-y-auto">
                            <!-- Performance Status -->
                            <div :class="['rounded-lg p-2 border', getBgColor(currentDay.profit)]">
                                <div class="flex items-center justify-between mb-1">
                                    <h5 :class="['text-xs font-semibold', getThemeClass('textPrimary')]">Performance Status</h5>
                                    <div class="flex items-center space-x-1">
                                        <svg v-if="currentDay.profit > 0" :class="['w-3 h-3', isDark ? 'text-green-400' : 'text-green-500']" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                        <svg v-else-if="currentDay.profit < 0" :class="['w-3 h-3', isDark ? 'text-red-400' : 'text-red-500']" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                        <svg v-else :class="['w-3 h-3', getThemeClass('textSecondary')]" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M4 9h12v2H4z" clip-rule="evenodd"/>
                                        </svg>
                                        <span :class="['text-xs font-medium', getThemeClass('textSecondary')]">
                                            {{ currentDay.profit > 0 ? 'Profitable' : currentDay.profit < 0 ? 'Loss Day' : 'Break Even' }}
                                        </span>
                                    </div>
                                </div>

                                <div class="text-xs space-y-0.5">
                                    <div class="flex justify-between">
                                        <span :class="getThemeClass('textSecondary')">Risk:</span>
                                        <span :class="['font-medium', currentDay.winRate >= 60 ? (isDark ? 'text-green-400' : 'text-green-600') : currentDay.winRate >= 40 ? (isDark ? 'text-yellow-400' : 'text-yellow-600') : (isDark ? 'text-red-400' : 'text-red-600')]">
                                            {{ currentDay.winRate >= 60 ? 'Low' : currentDay.winRate >= 40 ? 'Medium' : 'High' }}
                                        </span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span :class="getThemeClass('textSecondary')">Rating:</span>
                                        <span :class="['font-medium', currentDay.profit > 0 && currentDay.winRate > 50 ? (isDark ? 'text-green-400' : 'text-green-600') : (isDark ? 'text-yellow-400' : 'text-yellow-600')]">
                                            {{ currentDay.profit > 0 && currentDay.winRate > 50 ? 'Excellent' : currentDay.profit > 0 ? 'Good' : currentDay.winRate > 50 ? 'Mixed' : 'Poor' }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- Trading Activity Summary -->
                            <div :class="['rounded-lg p-2 border', getThemeClass('card')]">
                                <h5 :class="['text-xs font-semibold mb-1', getThemeClass('textPrimary')]">Trading Activity</h5>
                                <div class="grid grid-cols-2 gap-2 text-xs">
                                    <div class="space-y-1">
                                        <div class="flex justify-between">
                                            <span :class="getThemeClass('textSecondary')">Total:</span>
                                            <span :class="['font-semibold', getThemeClass('textPrimary')]">{{ currentDay.trades }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span :class="getThemeClass('textSecondary')">Wins:</span>
                                            <span :class="['font-semibold', isDark ? 'text-green-400' : 'text-green-600']">{{ Math.round(currentDay.trades * currentDay.winRate / 100) }}</span>
                                        </div>
                                    </div>
                                    <div class="space-y-1">
                                        <div class="flex justify-between">
                                            <span :class="getThemeClass('textSecondary')">Losses:</span>
                                            <span :class="['font-semibold', isDark ? 'text-red-400' : 'text-red-600']">{{ currentDay.trades - Math.round(currentDay.trades * currentDay.winRate / 100) }}</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span :class="getThemeClass('textSecondary')">Success:</span>
                                            <span :class="['font-semibold', isDark ? 'text-purple-400' : 'text-purple-600']">{{ currentDay.winRate.toFixed(1) }}%</span>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- Day indicator dots -->
                            <div class="flex justify-center pt-1">
                                <div class="flex space-x-1">
                                    <div v-for="(day, index) in sortedData" :key="day.day"
                                         class="w-1.5 h-1.5 rounded-full transition-all duration-300"
                                         :class="index === currentDayIndex ?
                                             (isDark ? 'bg-purple-400' : 'bg-purple-500') :
                                             (isDark ? 'bg-gray-600' : 'bg-gray-300')">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </template>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, computed, watch, nextTick } from 'vue';
import { useTheme } from '@/composables/useTheme';

const { isDark, getThemeClass } = useTheme();

const props = defineProps({
    weekdayData: {
        type: Array,
        required: true,
        default: () => []
    }
});

// Add a key to force chart re-render when needed
const chartKey = ref(0);

// Sort data by day of week (Monday first)
const dayOrder = ['Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday'];
const sortedData = computed(() => {
    return [...props.weekdayData].sort((a, b) => {
        return dayOrder.indexOf(a.day) - dayOrder.indexOf(b.day);
    });
});

// Chart colors computed based on sorted data
const chartColors = computed(() => {
    return sortedData.value.map(item =>
        item.profit >= 0 ? '#10B981' : '#EF4444'
    );
});

// Get current day of week
const getCurrentDayIndex = () => {
    const today = new Date();
    const currentDayName = today.toLocaleDateString('en-US', { weekday: 'long' });
    const currentIndex = sortedData.value.findIndex(item => item.day === currentDayName);

    if (currentIndex >= 0) {
        return currentIndex;
    }

    const todayIndex = today.getDay();
    let ourDayIndex;
    if (todayIndex === 0) {
        ourDayIndex = -1;
    } else {
        ourDayIndex = todayIndex - 1;
    }

    if (ourDayIndex >= 0 && ourDayIndex < dayOrder.length) {
        const dayName = dayOrder[ourDayIndex];
        const fallbackIndex = sortedData.value.findIndex(item => item.day === dayName);
        if (fallbackIndex >= 0) {
            return fallbackIndex;
        }
    }

    return 0;
};

// Pagination for daily breakdown - set to current day
const currentDayIndex = ref(0);
const currentDay = computed(() => sortedData.value[currentDayIndex.value]);

const goToPrevDay = () => {
    if (currentDayIndex.value > 0) {
        currentDayIndex.value--;
    }
};

const goToNextDay = () => {
    if (currentDayIndex.value < sortedData.value.length - 1) {
        currentDayIndex.value++;
    }
};

// Get day abbreviation
const getDayAbbr = (day) => {
    return day.substring(0, 3);
};

// Chart data for profit by weekday
const chartOptions = computed(() => ({
    chart: {
        type: 'column',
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
            borderRadius: 3,
            columnWidth: '60%',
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
        categories: sortedData.value.map(item => getDayAbbr(item.day)),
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
            formatter: function(val) {
                return '$' + (val / 1000).toFixed(1) + 'k';
            }
        }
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
    legend: {
        show: false
    },
    tooltip: {
        theme: isDark.value ? 'dark' : 'light',
        y: {
            formatter: function(val) {
                return val >= 0 ? `$${val.toFixed(2)}` : `-$${Math.abs(val).toFixed(2)}`;
            }
        }
    }
}));

// Make chart series computed for better reactivity
const chartSeries = computed(() => [
    {
        name: 'Daily P/L',
        data: sortedData.value.map(item => item.profit)
    }
]);

// Utility function to format currency
const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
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

// Calculate total metrics
const totalMetrics = computed(() => {
    if (props.weekdayData.length === 0) {
        return {
            totalTrades: 0,
            totalProfit: 0,
            avgWinRate: 0,
            bestDay: 'N/A'
        };
    }

    const totalTrades = props.weekdayData.reduce((sum, item) => sum + item.trades, 0);
    const totalProfit = props.weekdayData.reduce((sum, item) => sum + item.profit, 0);
    const avgWinRate = props.weekdayData.reduce((sum, item) => sum + item.winRate, 0) / props.weekdayData.length;
    const bestDay = props.weekdayData.reduce((best, current) =>
        current.profit > best.profit ? current : best
    );

    return {
        totalTrades,
        totalProfit,
        avgWinRate: Math.round(avgWinRate),
        bestDay: bestDay.day
    };
});

// Force chart update when data changes significantly
const forceChartUpdate = () => {
    chartKey.value += 1;
};

// Set current day index to today's day when data is available
const setCurrentDayIndex = () => {
    if (sortedData.value.length > 0) {
        const newIndex = getCurrentDayIndex();
        currentDayIndex.value = newIndex;
    }
};

onMounted(() => {
    setCurrentDayIndex();
});

// Watch for prop changes and update chart accordingly
watch(() => props.weekdayData, (newData, oldData) => {
    setCurrentDayIndex();
    nextTick(() => {
        forceChartUpdate();
    });
}, {deep: true});

// Also watch for sortedData changes to ensure we update the current day index
watch(sortedData, () => {
    setCurrentDayIndex();
});
</script>
