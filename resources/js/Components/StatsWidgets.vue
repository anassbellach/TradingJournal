<template>
    <div :class="[
        'rounded-xl shadow-xl border flex flex-col backdrop-blur-sm h-full',
        isDark ? 'bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white border-gray-700/50' : 'bg-gradient-to-br from-white via-slate-50 to-blue-50 text-slate-900 border-slate-200/80'
    ]">
        <!-- Header - Fixed height -->
        <div :class="[
            'p-2 rounded-t-xl border-b flex-shrink-0',
            isDark ? 'bg-gradient-to-r from-gray-800/50 to-gray-700/50 border-gray-700/30' : 'bg-gradient-to-r from-slate-50/80 to-white/90 border-slate-200/80'
        ]">
            <div class="flex justify-between items-center">
                <div>
                    <h2 :class="['text-sm font-bold', isDark ? 'text-white' : 'text-slate-900']">Performance Overview</h2>
                    <p :class="['text-xs', isDark ? 'text-gray-400' : 'text-slate-600']">Trading Statistics</p>
                </div>
                <div class="flex items-center space-x-1">
                    <span :class="[
                        'text-sm font-bold',
                        totalPL >= 0 ? (isDark ? 'text-green-400' : 'text-green-600') : (isDark ? 'text-red-400' : 'text-red-500')
                    ]">
                        {{ totalPL >= 0 ? '+' : '' }}{{ formatCurrency(totalPL) }}
                    </span>
                    <svg :class="[totalPL >= 0 ? (isDark ? 'text-green-400' : 'text-green-500') : (isDark ? 'text-red-400' : 'text-red-500'), 'w-3 h-3']" fill="currentColor" viewBox="0 0 20 20">
                        <path v-if="totalPL >= 0" fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                        <path v-else fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Main content area with tighter spacing -->
        <div class="p-1.5 flex-1 flex flex-col gap-1.5 overflow-hidden min-h-0">
            <!-- Chart section - 45% of available space -->
            <div class="flex-[0_0_45%] min-h-0">
                <div class="flex items-center justify-between mb-0.5">
                    <h3 :class="['text-xs font-semibold', isDark ? 'text-white' : 'text-slate-900']">Portfolio Growth</h3>
                    <span :class="['text-xs', isDark ? 'text-gray-400' : 'text-slate-600']">Last 30 Days</span>
                </div>
                <div :class="[
                    'w-full rounded-lg p-1 border transition-all duration-300 hover:scale-[1.01] flex-1 min-h-0',
                    isDark ? 'bg-gray-800/30 border-gray-700/30 hover:shadow-lg hover:shadow-black/20' : 'bg-white/80 border-slate-200/60 hover:shadow-xl hover:shadow-slate-200/50'
                ]" style="height: calc(100% - 24px);">
                    <apexchart
                        width="100%"
                        height="100%"
                        type="area"
                        :options="chartOptions"
                        :series="chartSeries"
                    ></apexchart>
                </div>
            </div>

            <!-- Metrics grid - 18% of available space -->
            <div class="grid grid-cols-3 gap-0.5 flex-[0_0_18%] min-h-0">
                <!-- Win Rate Circle -->
                <div :class="[
                    'rounded-lg p-0.5 border transition-all duration-300 hover:scale-[1.02] flex flex-col min-h-0',
                    isDark ? 'bg-gray-800/30 border-gray-700/30 hover:shadow-lg hover:shadow-black/20' : 'bg-white/80 border-slate-200/60 hover:shadow-xl hover:shadow-slate-200/50'
                ]">
                    <h4 :class="['text-xs font-medium text-center mb-0.5 flex-shrink-0', isDark ? 'text-gray-400' : 'text-slate-600']">Win Rate</h4>
                    <div class="flex-1 flex items-center justify-center min-h-0">
                        <div class="w-full h-full max-w-10 max-h-10">
                            <apexchart
                                width="100%"
                                height="100%"
                                type="radialBar"
                                :options="winRateChartOptions"
                                :series="winRateChartSeries"
                            ></apexchart>
                        </div>
                    </div>
                </div>

                <!-- Profit Factor -->
                <div :class="[
                    'rounded-lg p-0.5 border transition-all duration-300 hover:scale-[1.02] flex flex-col justify-center min-h-0',
                    isDark ? 'bg-gray-800/30 border-gray-700/30 hover:shadow-lg hover:shadow-black/20' : 'bg-white/80 border-slate-200/60 hover:shadow-xl hover:shadow-slate-200/50'
                ]">
                    <h4 :class="['text-xs font-medium text-center mb-0.5', isDark ? 'text-gray-400' : 'text-slate-600']">Profit Factor</h4>
                    <div class="text-center">
                        <span :class="['text-xs font-bold block', isDark ? 'text-white' : 'text-slate-900']">{{ profitFactor }}</span>
                        <span class="text-xs px-1 py-0.5 rounded font-medium inline-block"
                              :class="profitFactor >= 2 ?
                                (isDark ? 'bg-green-500/20 text-green-400' : 'bg-green-100 text-green-700') :
                                profitFactor >= 1.5 ?
                                (isDark ? 'bg-yellow-500/20 text-yellow-400' : 'bg-yellow-100 text-yellow-700') :
                                (isDark ? 'bg-red-500/20 text-red-400' : 'bg-red-100 text-red-700')">
                            {{ profitFactor >= 2 ? 'Excellent' : profitFactor >= 1.5 ? 'Good' : 'Poor' }}
                        </span>
                    </div>
                </div>

                <!-- Total Trades -->
                <div :class="[
                    'rounded-lg p-0.5 border transition-all duration-300 hover:scale-[1.02] flex flex-col justify-center min-h-0',
                    isDark ? 'bg-gray-800/30 border-gray-700/30 hover:shadow-lg hover:shadow-black/20' : 'bg-white/80 border-slate-200/60 hover:shadow-xl hover:shadow-slate-200/50'
                ]">
                    <h4 :class="['text-xs font-medium text-center mb-0.5', isDark ? 'text-gray-400' : 'text-slate-600']">Total Trades</h4>
                    <div class="text-center">
                        <span :class="['text-xs font-bold block', isDark ? 'text-white' : 'text-slate-900']">{{ actualTrades.length }}</span>
                        <div :class="['text-xs', isDark ? 'text-gray-400' : 'text-slate-600']">
                            <span :class="isDark ? 'text-green-400' : 'text-green-600'">{{ winningTradesCount }}W</span> /
                            <span :class="isDark ? 'text-red-400' : 'text-red-500'">{{ losingTradesCount }}L</span>
                            <span v-if="breakEvenTradesCount > 0" :class="['text-xs', isDark ? 'text-gray-500' : 'text-gray-400']">
                                ({{ breakEvenTradesCount }}BE)
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Win/loss cards - 10% of available space -->
            <div class="grid grid-cols-2 gap-0.5 flex-[0_0_10%] min-h-0">
                <div :class="[
                    'rounded-lg p-0.5 border transition-all duration-300 hover:scale-[1.02] flex items-center justify-between min-h-0',
                    isDark ? 'bg-gradient-to-br from-green-900/20 to-green-800/10 border-green-700/30' : 'bg-gradient-to-br from-green-50 to-green-100/50 border-green-200'
                ]">
                    <div>
                        <h4 :class="['text-xs font-medium', isDark ? 'text-green-400' : 'text-green-600']">Avg Win</h4>
                        <span :class="['text-xs font-bold', isDark ? 'text-green-400' : 'text-green-600']">{{ formatCurrency(avgWin) }}</span>
                    </div>
                    <svg :class="['w-2.5 h-2.5', isDark ? 'text-green-400' : 'text-green-500']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>

                <div :class="[
                    'rounded-lg p-0.5 border transition-all duration-300 hover:scale-[1.02] flex items-center justify-between min-h-0',
                    isDark ? 'bg-gradient-to-br from-red-900/20 to-red-800/10 border-red-700/30' : 'bg-gradient-to-br from-red-50 to-red-100/50 border-red-200'
                ]">
                    <div>
                        <h4 :class="['text-xs font-medium', isDark ? 'text-red-400' : 'text-red-600']">Avg Loss</h4>
                        <span :class="['text-xs font-bold', isDark ? 'text-red-400' : 'text-red-600']">{{ formatCurrency(avgLoss) }}</span>
                    </div>
                    <svg :class="['w-2.5 h-2.5', isDark ? 'text-red-400' : 'text-red-500']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                    </svg>
                </div>
            </div>

            <!-- Trade distribution - Remaining space (37%) -->
            <div :class="[
                'rounded-lg p-1.5 border transition-all duration-300 flex-1 min-h-0',
                isDark ? 'bg-gray-800/30 border-gray-700/30 hover:shadow-lg hover:shadow-black/20' : 'bg-white/80 border-slate-200/60 hover:shadow-xl hover:shadow-slate-200/50'
            ]">
                <div class="flex justify-between items-center mb-2">
                    <h4 :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-slate-600']">Trade Distribution</h4>
                    <span :class="[
                        'text-xs px-2 py-1 rounded font-medium border',
                        isDark ? 'bg-gray-700/50 text-gray-300 border-gray-700/30' : 'bg-slate-100/80 text-slate-600 border-slate-200/60'
                    ]">{{ actualTrades.length }} trades</span>
                </div>

                <div class="mb-3">
                    <div :class="[
                        'w-full h-3 flex rounded-full overflow-hidden',
                        isDark ? 'bg-gray-700/50' : 'bg-slate-200/80'
                    ]">
                        <div
                            class="bg-gradient-to-r from-green-400 to-green-500 h-full transition-all duration-700 ease-out"
                            :style="`width: ${winPercentage}%`"
                        ></div>
                        <div
                            class="bg-gradient-to-r from-red-400 to-red-500 h-full transition-all duration-700 ease-out"
                            :style="`width: ${lossPercentage}%`"
                        ></div>
                    </div>
                </div>

                <div class="flex justify-between">
                    <div class="flex items-center space-x-1">
                        <div class="w-2 h-2 bg-green-400 rounded-full"></div>
                        <span :class="['text-xs font-medium', isDark ? 'text-green-400' : 'text-green-600']">{{ winningTradesCount }} wins</span>
                    </div>
                    <div class="flex items-center space-x-1">
                        <div class="w-2 h-2 bg-red-400 rounded-full"></div>
                        <span :class="['text-xs font-medium', isDark ? 'text-red-400' : 'text-red-500']">{{ losingTradesCount }} losses</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, onMounted, computed, watch} from 'vue';
import {useTheme} from '@/composables/useTheme';
import dayjs from 'dayjs';

const {isDark, getChartThemeOptions, getChartColors} = useTheme();

const props = defineProps({
    totalPL: {type: Number, default: 0},
    profitFactor: {type: [Number, String], default: 0},
    avgWin: {type: Number, default: 0},
    avgLoss: {type: Number, default: 0},
    winRate: {type: String, default: '0%'},
    trades: {
        type: Array,
        default: () => []
    }
});

// Use actual trades instead of simulated data
const actualTrades = computed(() => props.trades || []);

// Calculate real statistics from actual trades - OPTION 1: Count BE as wins
const winningTradesCount = computed(() => {
    // Count both profitable trades AND break-even trades as wins
    return actualTrades.value.filter(trade => parseFloat(trade.profit || 0) >= 0).length;
});

const losingTradesCount = computed(() => {
    return actualTrades.value.filter(trade => parseFloat(trade.profit || 0) < 0).length;
});

// Keep separate count for actual break-even trades for internal tracking
const breakEvenTradesCount = computed(() => {
    return actualTrades.value.filter(trade => parseFloat(trade.profit || 0) === 0).length;
});

const winPercentage = computed(() => {
    if (actualTrades.value.length === 0) return 0;
    return (winningTradesCount.value / actualTrades.value.length) * 100;
});

const lossPercentage = computed(() => {
    if (actualTrades.value.length === 0) return 0;
    return (losingTradesCount.value / actualTrades.value.length) * 100;
});

// Generate REAL equity curve from actual trades
const generateRealEquityCurve = () => {
    if (!actualTrades.value || actualTrades.value.length === 0) {
        return {
            dates: [],
            values: []
        };
    }

    // Sort trades by date
    const sortedTrades = [...actualTrades.value].sort((a, b) =>
        new Date(a.trade_date) - new Date(b.trade_date)
    );

    const dates = [];
    const values = [];
    let cumulativeProfit = 0;

    sortedTrades.forEach(trade => {
        cumulativeProfit += parseFloat(trade.profit || 0);

        // Format date for display
        const tradeDate = dayjs(trade.trade_date);
        dates.push(tradeDate.format('MMM DD'));
        values.push(cumulativeProfit);
    });

    return { dates, values };
};

// Chart data based on real trades
const chartData = ref({ dates: [], values: [] });

const chartOptions = computed(() => {
    const themeOptions = getChartThemeOptions();
    const chartColors = getChartColors();

    return {
        chart: {
            type: 'area',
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
        theme: {
            mode: themeOptions.theme
        },
        colors: [chartColors.success],
        stroke: {
            curve: 'smooth',
            width: 2
        },
        grid: {
            borderColor: themeOptions.gridColor,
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
                top: 5,
                bottom: 0
            }
        },
        markers: {
            size: 0,
            hover: {
                size: 3
            }
        },
        tooltip: {
            theme: themeOptions.theme,
            style: {
                fontSize: '10px',
                fontFamily: 'inherit'
            },
            x: {
                show: true
            },
            y: {
                formatter: (value) => {
                    return value.toLocaleString('en-US', {minimumFractionDigits: 2, maximumFractionDigits: 2});
                }
            }
        },
        xaxis: {
            categories: chartData.value.dates,
            labels: {
                style: {
                    colors: themeOptions.textColor,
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
                    colors: themeOptions.textColor,
                    fontSize: '8px'
                },
                formatter: (value) => {
                    return (value / 1000).toFixed(1) + 'K';
                }
            }
        },
        dataLabels: {
            enabled: false
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: isDark.value ? 'dark' : 'light',
                type: "vertical",
                shadeIntensity: 0.4,
                gradientToColors: [isDark.value ? '#065F46' : '#047857'],
                inverseColors: false,
                opacityFrom: 0.8,
                opacityTo: 0.2
            }
        }
    };
});

const chartSeries = computed(() => [
    {
        name: 'P/L',
        data: chartData.value.values
    }
]);

// For the win rate circle chart using ApexCharts
const winRateNumber = computed(() => {
    return parseInt(props.winRate.replace('%', ''));
});

const winRateChartOptions = computed(() => {
    const themeOptions = getChartThemeOptions();
    const chartColors = getChartColors();

    return {
        chart: {
            type: 'radialBar',
            height: '100%',
            background: 'transparent',
            sparkline: {
                enabled: true
            },
            animations: {
                enabled: true,
                easing: 'easeinout',
                speed: 800
            },
        },
        theme: {
            mode: themeOptions.theme
        },
        colors: [chartColors.primary],
        plotOptions: {
            radialBar: {
                startAngle: -90,
                endAngle: 270,
                hollow: {
                    size: '70%',
                },
                track: {
                    background: isDark.value ? '#374151' : '#e2e8f0',
                    strokeWidth: '97%',
                    margin: 2,
                    dropShadow: {
                        enabled: false
                    }
                },
                dataLabels: {
                    name: {
                        show: false
                    },
                    value: {
                        show: true,
                        offsetY: 2,
                        color: isDark.value ? '#ffffff' : '#1f2937',
                        fontSize: '10px',
                        fontWeight: '600',
                        formatter: function (val) {
                            return val + '%';
                        }
                    }
                }
            }
        },
        fill: {
            type: 'gradient',
            gradient: {
                shade: isDark.value ? 'dark' : 'light',
                type: 'horizontal',
                shadeIntensity: 0.5,
                gradientToColors: [isDark.value ? '#1D4ED8' : '#1e40af'],
                inverseColors: false,
                opacityFrom: 1,
                opacityTo: 1,
                stops: [0, 100]
            }
        },
        stroke: {
            lineCap: 'round'
        }
    };
});

const winRateChartSeries = computed(() => {
    return [winRateNumber.value];
});

// Utility function to format currency
const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount);
};

// Watch for changes in trades and update chart data
watch(() => props.trades, () => {
    chartData.value = generateRealEquityCurve();
}, {immediate: true, deep: true});

onMounted(() => {
    chartData.value = generateRealEquityCurve();
});
</script>
