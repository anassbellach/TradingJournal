<template>
    <div :class="['rounded-xl shadow-xl border flex flex-col backdrop-blur-sm h-full', getThemeClass('evaluationCard')]">
        <!-- Header with calculated height optimization -->
        <div :class="['p-2 rounded-t-xl border-b flex-shrink-0', getThemeClass('chartHeader')]">
            <div class="flex justify-between items-center">
                <div>
                    <h2 :class="['text-sm font-bold', getThemeClass('textPrimary')]">Performance Evaluation</h2>
                    <p :class="['text-xs', getThemeClass('textSecondary')]">Advanced Trading Metrics</p>
                </div>
                <div class="flex items-center space-x-1">
                    <span :class="['text-sm font-bold', isDark ? 'text-blue-400' : 'text-blue-600']">{{ roi.toFixed(2) }}%</span>
                    <span :class="['text-xs', getThemeClass('textSecondary')]">ROI</span>
                </div>
            </div>
        </div>

        <!-- Main Content with original compact spacing -->
        <div class="p-2 flex-1 flex flex-col overflow-hidden min-h-0 space-y-1">
            <!-- Row 1: Core Metrics - Compact -->
            <div class="grid grid-cols-2 gap-2 flex-shrink-0" style="height: 18%;">
                <div :class="['rounded-lg p-2 border hover:shadow-lg transition-all duration-300 hover:scale-[1.02] flex flex-col justify-center', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-1', getThemeClass('textSecondary')]">Total Trades</h4>
                    <span :class="['text-lg font-bold', getThemeClass('textPrimary')]">{{ totalTrades }}</span>
                </div>
                <div :class="['rounded-lg p-2 border hover:shadow-lg transition-all duration-300 hover:scale-[1.02] flex flex-col justify-center', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-1', getThemeClass('textSecondary')]">Avg. Daily Profit</h4>
                    <span :class="['text-sm font-bold', isDark ? 'text-green-400' : 'text-green-600']">{{ formatCurrency(avgProfitPerTradingDay) }}</span>
                </div>
            </div>

            <!-- Row 2: Winners and Losers - Compact -->
            <div class="grid grid-cols-2 gap-2 flex-shrink-0" style="height: 18%;">
                <div :class="[
                    'rounded-lg p-2 border hover:shadow-lg transition-all duration-300 hover:scale-[1.02] flex items-center justify-between',
                    isDark ? 'bg-gradient-to-br from-green-900/20 to-green-800/10 border-green-700/30' : 'bg-gradient-to-br from-green-50 to-green-100/50 border-green-200'
                ]">
                    <div>
                        <h4 :class="['text-xs font-medium mb-1', isDark ? 'text-green-400' : 'text-green-600']">Biggest Winner</h4>
                        <span :class="['text-sm font-bold', isDark ? 'text-green-400' : 'text-green-600']">{{ formatCurrency(biggestWinner) }}</span>
                    </div>
                    <svg :class="['w-4 h-4', isDark ? 'text-green-400' : 'text-green-500']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div :class="[
                    'rounded-lg p-2 border hover:shadow-lg transition-all duration-300 hover:scale-[1.02] flex items-center justify-between',
                    isDark ? 'bg-gradient-to-br from-red-900/20 to-red-800/10 border-red-700/30' : 'bg-gradient-to-br from-red-50 to-red-100/50 border-red-200'
                ]">
                    <div>
                        <h4 :class="['text-xs font-medium mb-1', isDark ? 'text-red-400' : 'text-red-600']">Biggest Loser</h4>
                        <span :class="['text-sm font-bold', isDark ? 'text-red-400' : 'text-red-600']">{{ formatCurrency(biggestLoser) }}</span>
                    </div>
                    <svg :class="['w-4 h-4', isDark ? 'text-red-400' : 'text-red-500']" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                    </svg>
                </div>
            </div>

            <!-- Row 3: 3-column grid - Compact -->
            <div class="grid grid-cols-3 gap-1 flex-shrink-0" style="height: 18%;">
                <div :class="['rounded-lg p-2 border hover:shadow-lg transition-all duration-300 flex flex-col justify-center items-center text-center', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-1', getThemeClass('textSecondary')]">Total Fees</h4>
                    <span :class="['text-sm font-bold', isDark ? 'text-orange-400' : 'text-orange-600']">{{ formatCurrency(totalFees) }}</span>
                </div>
                <div :class="['rounded-lg p-2 border hover:shadow-lg transition-all duration-300 flex flex-col justify-center items-center text-center', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-1', getThemeClass('textSecondary')]">Win Rate w/o BE</h4>
                    <span :class="['text-sm font-bold', isDark ? 'text-purple-400' : 'text-purple-600']">{{ winRateWithoutBE.toFixed(1) }}%</span>
                </div>
                <div :class="['rounded-lg p-2 border hover:shadow-lg transition-all duration-300 flex flex-col justify-center items-center text-center', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-1', getThemeClass('textSecondary')]">Win / Loss Days</h4>
                    <div class="flex items-center space-x-1">
                        <span :class="['text-sm font-bold', isDark ? 'text-green-400' : 'text-green-600']">{{ winningDays }}</span>
                        <span :class="['text-sm font-bold', getThemeClass('textSecondary')]">/</span>
                        <span :class="['text-sm font-bold', isDark ? 'text-red-400' : 'text-red-600']">{{ losingDays }}</span>
                    </div>
                </div>
            </div>

            <!-- Row 4: Additional metrics - Compact -->
            <div class="grid grid-cols-3 gap-1 flex-shrink-0" style="height: 18%;">
                <div :class="['rounded-lg p-2 border hover:shadow-lg transition-all duration-300 flex flex-col justify-center items-center text-center', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-1', getThemeClass('textSecondary')]">Avg. Hold Time</h4>
                    <span :class="['text-sm font-bold', getThemeClass('textPrimary')]">{{ formatHoldTime(avgHoldTime) }}</span>
                </div>
                <div :class="['rounded-lg p-2 border hover:shadow-lg transition-all duration-300 flex flex-col justify-center items-center text-center', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-1', getThemeClass('textSecondary')]">Max Drawdown</h4>
                    <span :class="['text-sm font-bold', isDark ? 'text-red-400' : 'text-red-600']">{{ maxDrawdown.toFixed(1) }}%</span>
                </div>
                <div :class="['rounded-lg p-2 border hover:shadow-lg transition-all duration-300 flex flex-col justify-center items-center text-center', getThemeClass('card')]">
                    <h4 :class="['text-xs font-medium mb-1', getThemeClass('textSecondary')]">Trades / Day</h4>
                    <div class="flex flex-col items-center">
                        <span :class="['text-sm font-bold', getThemeClass('textPrimary')]">{{ tradesPerDay.toFixed(1) }}</span>
                        <span :class="['text-xs', getThemeClass('textSecondary')]">{{ tradesPerWeek.toFixed(1) }}/week</span>
                    </div>
                </div>
            </div>

            <!-- Current Streak - Compact -->
            <div :class="['rounded-lg p-2 border hover:shadow-lg transition-all duration-300 flex-shrink-0', getThemeClass('card')]" style="height: 28%;">
                <div class="flex justify-between items-center mb-1">
                    <h4 :class="['text-xs font-medium', getThemeClass('textSecondary')]">Current Streak</h4>
                    <span :class="['text-xs font-medium px-2 py-1 rounded-full', isDark ? 'bg-gray-700/50 text-gray-300' : 'bg-slate-100 text-slate-600']">
                        Last {{ currentStreak.length }} trades
                    </span>
                </div>
                <div class="flex justify-center items-center mb-1">
                    <div class="flex space-x-1">
                        <span
                            v-for="(result, index) in currentStreak"
                            :key="index"
                            :class="[
                                'w-6 h-6 flex items-center justify-center rounded text-white font-bold text-xs transition-all hover:scale-110 shadow-md',
                                result === 'W' ?
                                    (isDark ? 'bg-gradient-to-br from-green-500 to-green-600 shadow-green-500/25' : 'bg-gradient-to-br from-green-600 to-green-700 shadow-green-500/25') :
                                result === 'L' ?
                                    (isDark ? 'bg-gradient-to-br from-red-500 to-red-600 shadow-red-500/25' : 'bg-gradient-to-br from-red-600 to-red-700 shadow-red-500/25') :
                                    (isDark ? 'bg-gradient-to-br from-gray-500 to-gray-600 shadow-gray-500/25' : 'bg-gradient-to-br from-gray-600 to-gray-700 shadow-gray-500/25')
                            ]"
                        >
                            {{ result }}
                        </span>
                    </div>
                </div>

                <!-- Streak analysis -->
                <div class="pt-1 border-t border-opacity-20" :class="isDark ? 'border-gray-600' : 'border-slate-300'">
                    <div class="flex justify-between text-xs">
                        <span :class="getThemeClass('textSecondary')">
                            Current: {{ getCurrentStreakType() }}
                        </span>
                        <span :class="[
                            'font-medium',
                            getCurrentStreakType().includes('Win') ? (isDark ? 'text-green-400' : 'text-green-600') :
                            getCurrentStreakType().includes('Loss') ? (isDark ? 'text-red-400' : 'text-red-600') :
                            getThemeClass('textSecondary')
                        ]">
                            {{ getCurrentStreakCount() }} {{ getCurrentStreakCount() === 1 ? 'trade' : 'trades' }}
                        </span>
                    </div>
                </div>
            </div>

        </div>
    </div>
</template>

<script setup>
import {computed} from 'vue';
import {useTheme} from '@/composables/useTheme';
import dayjs from 'dayjs';

const {isDark, getThemeClass} = useTheme();

const props = defineProps({
    trades: {
        type: Array,
        required: true
    },
    startingBalance: {
        type: Number,
        default: 10000
    }
});

const totalTrades = computed(() => props.trades.length);

const totalProfit = computed(() => {
    return props.trades.reduce((sum, trade) => sum + (parseFloat(trade.profit) || 0), 0);
});

const totalFees = computed(() => {
    return props.trades.reduce((total, trade) => {
        const commissions = parseFloat(trade.commissions || 0);
        const swap = parseFloat(trade.swap || 0);
        return total + Math.abs(commissions) + Math.abs(swap);
    }, 0);
});

const roi = computed(() => {
    return props.startingBalance > 0 ? (totalProfit.value / props.startingBalance) * 100 : 0;
});

const avgProfitPerTradingDay = computed(() => {
    const dailyProfits = getDailyProfits();
    const tradingDays = Object.keys(dailyProfits).length;
    return tradingDays > 0 ? totalProfit.value / tradingDays : 0;
});

const biggestWinner = computed(() => {
    if (!props.trades.length) return 0;
    return Math.max(...props.trades.map(trade => parseFloat(trade.profit) || 0));
});

const biggestLoser = computed(() => {
    if (!props.trades.length) return 0;
    return Math.min(...props.trades.map(trade => parseFloat(trade.profit) || 0));
});

const avgHoldTime = computed(() => {
    if (!props.trades.length) return {hours: 0, minutes: 0, days: 0};
    const tradesWithDuration = props.trades.filter(trade => trade.duration_seconds);
    if (!tradesWithDuration.length) return {hours: 0, minutes: 0, days: 0};

    const totalSeconds = tradesWithDuration.reduce((total, trade) => {
        return total + (parseInt(trade.duration_seconds, 10) || 0);
    }, 0);

    const avgSeconds = totalSeconds / tradesWithDuration.length;
    const days = Math.floor(avgSeconds / 86400);
    const hours = Math.floor((avgSeconds % 86400) / 3600);
    const minutes = Math.floor((avgSeconds % 3600) / 60);

    return {days, hours, minutes};
});

const winRateWithoutBE = computed(() => {
    const nonBreakEvenTrades = props.trades.filter(trade => {
        const profit = parseFloat(trade.profit) || 0;
        return Math.abs(profit) > 0.01;
    });

    if (nonBreakEvenTrades.length === 0) return 0;

    const winningTrades = nonBreakEvenTrades.filter(trade => parseFloat(trade.profit) > 0);
    return (winningTrades.length / nonBreakEvenTrades.length) * 100;
});

const maxDrawdown = computed(() => {
    if (!props.trades.length) return 0;

    const sortedTrades = [...props.trades].sort((a, b) =>
        dayjs(a.trade_date).valueOf() - dayjs(b.trade_date).valueOf()
    );

    let balance = props.startingBalance;
    let peak = balance;
    let maxDrawdown = 0;

    sortedTrades.forEach(trade => {
        balance += parseFloat(trade.profit) || 0;

        if (balance > peak) {
            peak = balance;
        }

        const drawdown = peak > 0 ? ((peak - balance) / peak) * 100 : 0;
        if (drawdown > maxDrawdown) {
            maxDrawdown = drawdown;
        }
    });

    return maxDrawdown;
});

const getDailyProfits = () => {
    const dailyProfits = {};
    props.trades.forEach(trade => {
        const date = dayjs(trade.trade_date).format('YYYY-MM-DD');
        dailyProfits[date] = (dailyProfits[date] || 0) + (parseFloat(trade.profit) || 0);
    });
    return dailyProfits;
};

const winningDays = computed(() => {
    const dailyProfits = getDailyProfits();
    return Object.values(dailyProfits).filter(profit => profit > 0).length;
});

const losingDays = computed(() => {
    const dailyProfits = getDailyProfits();
    return Object.values(dailyProfits).filter(profit => profit < 0).length;
});

const tradesPerDay = computed(() => {
    const dailyProfits = getDailyProfits();
    const tradingDays = Object.keys(dailyProfits).length;
    return tradingDays > 0 ? totalTrades.value / tradingDays : 0;
});

const tradesPerWeek = computed(() => {
    return tradesPerDay.value * 7;
});

const currentStreak = computed(() => {
    if (!props.trades.length) return [];

    const sortedTrades = [...props.trades]
        .sort((a, b) => dayjs(b.trade_date).valueOf() - dayjs(a.trade_date).valueOf())
        .slice(0, 5)
        .reverse();

    return sortedTrades.map(trade => {
        const profit = parseFloat(trade.profit) || 0;
        if (profit > 0) return 'W';
        if (profit < 0) return 'L';
        return 'BE';
    });
});

const getCurrentStreakType = () => {
    if (!props.trades.length) return 'No trades';

    const sortedTrades = [...props.trades].sort((a, b) =>
        dayjs(b.trade_date).valueOf() - dayjs(a.trade_date).valueOf()
    );

    const lastTrade = sortedTrades[0];
    const lastProfit = parseFloat(lastTrade.profit) || 0;

    if (lastProfit > 0) return 'Winning Streak';
    if (lastProfit < 0) return 'Losing Streak';
    return 'Break-even';
};

const getCurrentStreakCount = () => {
    if (!props.trades.length) return 0;

    const sortedTrades = [...props.trades].sort((a, b) =>
        dayjs(b.trade_date).valueOf() - dayjs(a.trade_date).valueOf()
    );

    const lastTrade = sortedTrades[0];
    const lastProfit = parseFloat(lastTrade.profit) || 0;
    const lastType = lastProfit > 0 ? 'W' : lastProfit < 0 ? 'L' : 'BE';

    let count = 0;
    for (const trade of sortedTrades) {
        const profit = parseFloat(trade.profit) || 0;
        const type = profit > 0 ? 'W' : profit < 0 ? 'L' : 'BE';

        if (type === lastType) {
            count++;
        } else {
            break;
        }
    }

    return count;
};

const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount);
};

const formatHoldTime = (time) => {
    const parts = [];
    if (time.days > 0) parts.push(`${time.days}d`);
    if (time.hours > 0) parts.push(`${time.hours}h`);
    if (time.minutes > 0) parts.push(`${time.minutes}m`);
    return parts.join(' ') || '0m';
};
</script>
