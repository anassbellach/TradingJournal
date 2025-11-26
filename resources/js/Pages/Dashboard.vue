<template>
    <div class="flex flex-col space-y-4">
        <!-- Filter Status Banner (shows when filters are active) -->
        <div v-if="hasActiveFilters" :class="['p-3 rounded-lg border', getThemeClass('card')]">
            <div class="flex items-center justify-between">
                <div class="flex items-center space-x-2">
                    <svg class="w-4 h-4 text-blue-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                    </svg>
                    <span :class="['text-sm font-medium', getThemeClass('textPrimary')]">
                        Filters Active: {{ getActiveFiltersText() }}
                    </span>
                </div>
                <span :class="['text-xs', getThemeClass('textSecondary')]">
                    Showing {{ filteredTrades.length }} of {{ allTrades.length }} trades
                </span>
            </div>
        </div>

        <!-- Main Dashboard Row - First row with Performance Overview, Calendar, Evaluation -->
        <div class="grid grid-cols-1 md:grid-cols-12 lg:grid-cols-12 xl:grid-cols-12 gap-4 min-h-[400px] md:min-h-[350px] lg:min-h-[450px]">
            <!-- Stats Widgets / Performance Overview -->
            <div class="flex flex-col md:col-span-3 lg:col-span-4 xl:col-span-3">
                <StatsWidgets
                    :totalPL="totalPL"
                    :profitFactor="profitFactor"
                    :avgWin="avgWin"
                    :avgLoss="avgLoss"
                    :winRate="winRate"
                    :trades="filteredTrades"
                    class="h-full w-full"
                />
            </div>

            <!-- Calendar -->
            <div class="flex flex-col md:col-span-5 lg:col-span-8 xl:col-span-5">
                <Calendar
                    :calendarData="calendarData"
                    :daysInMonth="daysInMonth"
                    :currentMonth="currentMonth"
                    :goToPrevMonth="goToPrevMonth"
                    :goToNextMonth="goToNextMonth"
                    class="h-full w-full"
                />
            </div>

            <!-- Evaluation -->
            <div class="flex flex-col md:col-span-4 lg:col-span-12 xl:col-span-4">
                <Evaluation
                    :trades="filteredTrades"
                    :startingBalance="200000"
                    class="h-full w-full"
                />
            </div>
        </div>

        <!-- Performance Analysis Row - Second row with the components you showed -->
        <div class="grid grid-cols-1 md:grid-cols-12 lg:grid-cols-12 xl:grid-cols-12 gap-4 min-h-[400px] md:min-h-[350px] lg:min-h-[450px]">
            <!-- Instrument Performance -->
            <div class="flex flex-col md:col-span-3 lg:col-span-4 xl:col-span-3">
                <InstrumentPerformance
                    :tradeData="instrumentData"
                    class="h-full w-full"
                />
            </div>

            <!-- Weekday Performance -->
            <div class="flex flex-col md:col-span-5 lg:col-span-8 xl:col-span-5">
                <WeekdayPerformance
                    :weekdayData="weekdayData"
                    class="h-full w-full"
                />
            </div>

            <!-- Hourly Performance -->
            <div class="flex flex-col md:col-span-4 lg:col-span-12 xl:col-span-4">
                <HourlyPerformance
                    :tradeData="filteredTrades"
                    timezone="UTC"
                    class="h-full w-full"
                />
            </div>
        </div>

        <!-- P&L Chart - Third row (full width) -->
        <div class="flex flex-col min-h-[300px] md:min-h-[250px] lg:min-h-[300px] pb-4">
            <PLChart :trades="filteredTrades" class="w-full h-full"/>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch, onMounted, onUnmounted, reactive } from 'vue';
import dayjs from 'dayjs';
import { useTheme } from '@/composables/useTheme';
import StatsWidgets from "@/Components/StatsWidgets.vue";
import PLChart from "@/Components/PLChart.vue";
import AddTrade from "@/Components/AddTrade.vue";
import Calendar from "@/Components/Calendar.vue";
import TradeHistory from "@/Components/TradeHistory.vue";
import FileUpload from "@/Components/FileUpload.vue";
import ImportCSV from "@/Components/ImportCSV.vue";
import MainLayout from "@/Layouts/MainLayout.vue";
import MetaTraderConnect from "@/Components/MetaTraderConnect.vue";
import Evaluation from "@/Components/Evaluation.vue";
import MonthlyPLBarChart from "@/Components/MonthlyPLBarChart.vue";
import PerformanceMetrics from "@/Components/PerformanceMetrics.vue";
import InstrumentPerformance from "@/Components/PerformanceByInstrument.vue";
import WeekdayPerformance from "@/Components/PerformanceByWeekday.vue";
import HourlyPerformance from "@/Components/PerformanceByHour.vue";

defineOptions({layout: MainLayout})

const props = defineProps(['trades']);
const {isDark, getThemeClass} = useTheme();

// Store all trades including those from MetaTrader
const allTrades = ref([...(props.trades || [])]);

// Dashboard filters state (synced with MainLayout)
const dashboardFilters = reactive({
    dateRange: 'all',
    tradeType: 'all',
    symbol: 'all',
    grade: 'all',
    confluenceScore: 'all'
});

// Listen for filter changes from MainLayout
const handleFiltersChanged = (event) => {
    Object.assign(dashboardFilters, event.detail);
};

// Handle trades fetched or synced from MetaTrader
const handleTradesFetched = (metaTraderTrades) => {
    if (!metaTraderTrades) return;

    // Check if metaTraderTrades is an array before spreading
    if (Array.isArray(metaTraderTrades)) {
        // Filter out duplicates when adding new trades
        const newTrades = metaTraderTrades.filter(newTrade => {
            // Skip trades that already exist in allTrades
            // First check by meta_position_id if available
            if (newTrade.meta_position_id) {
                const exists = allTrades.value.some(existingTrade =>
                    existingTrade.meta_position_id === newTrade.meta_position_id
                );
                if (exists) return false;
            }

            // Then try to match by combination of symbol, open_time, close_time and volume
            // This helps identify the same trade even if meta_position_id is not available
            return !allTrades.value.some(existingTrade =>
                existingTrade.symbol === newTrade.symbol &&
                existingTrade.open_time === newTrade.open_time &&
                existingTrade.close_time === newTrade.close_time &&
                existingTrade.volume === newTrade.volume
            );
        });

        // Add filtered new trades to our existing trades
        if (newTrades.length > 0) {
            allTrades.value = [...allTrades.value, ...newTrades];
            console.log("Added new MetaTrader trades:", newTrades.length);

            // Update charts and stats (triggering recalculations)
            updateStats();
        }
    } else if (metaTraderTrades && typeof metaTraderTrades === 'object') {
        // If it's an object but not an array, log it for debugging
        console.warn("Received MetaTrader trades in unexpected format:", metaTraderTrades);

        // Try to find trades array in the response object
        if (metaTraderTrades.trades && Array.isArray(metaTraderTrades.trades)) {
            // Use the same duplicate filtering logic
            const newTrades = metaTraderTrades.trades.filter(newTrade => {
                if (newTrade.meta_position_id) {
                    const exists = allTrades.value.some(existingTrade =>
                        existingTrade.meta_position_id === newTrade.meta_position_id
                    );
                    if (exists) return false;
                }

                return !allTrades.value.some(existingTrade =>
                    existingTrade.symbol === newTrade.symbol &&
                    existingTrade.open_time === newTrade.open_time &&
                    existingTrade.close_time === newTrade.close_time &&
                    existingTrade.volume === newTrade.volume
                );
            });

            if (newTrades.length > 0) {
                allTrades.value = [...allTrades.value, ...newTrades];
                console.log("Added MetaTrader trades from trades property:", newTrades.length);
                updateStats();
            }
        }
    } else {
        console.error("Invalid MetaTrader trades data:", metaTraderTrades);
    }
};

// Function to manually trigger updates to reactive computations
const updateStats = () => {
    // This forces Vue to re-evaluate computed properties related to trades
    allTrades.value = [...allTrades.value];
};

// Additional event handlers for the optional import/export section
const handleTradeAdded = (newTrade) => {
    allTrades.value.push(newTrade);
    updateStats();
};

const handleTradesImported = (importedTrades) => {
    allTrades.value = [...allTrades.value, ...importedTrades];
    updateStats();
};

const handleFileUpload = (uploadedData) => {
    // Handle file upload logic
    console.log("File uploaded:", uploadedData);
};

// FILTERED TRADES - Apply dashboard filters
const filteredTrades = computed(() => {
    let filtered = [...allTrades.value];

    // Apply date range filter
    if (dashboardFilters.dateRange !== 'all') {
        const now = dayjs();
        let startDate;

        switch (dashboardFilters.dateRange) {
            case '7d':
                startDate = now.subtract(7, 'days');
                break;
            case '30d':
                startDate = now.subtract(30, 'days');
                break;
            case '90d':
                startDate = now.subtract(90, 'days');
                break;
            case 'ytd':
                startDate = now.startOf('year');
                break;
            default:
                startDate = null;
        }

        if (startDate) {
            filtered = filtered.filter(trade =>
                dayjs(trade.trade_date).isAfter(startDate) || dayjs(trade.trade_date).isSame(startDate, 'day')
            );
        }
    }

    // Apply trade type filter
    if (dashboardFilters.tradeType !== 'all') {
        switch (dashboardFilters.tradeType) {
            case 'confluence':
                filtered = filtered.filter(trade => trade.confluence_analysis_id);
                break;
            case 'manual':
                filtered = filtered.filter(trade => !trade.confluence_analysis_id);
                break;
            case 'profitable':
                filtered = filtered.filter(trade => parseFloat(trade.profit || 0) > 0);
                break;
            case 'losses':
                filtered = filtered.filter(trade => parseFloat(trade.profit || 0) < 0);
                break;
        }
    }

    // Apply symbol filter
    if (dashboardFilters.symbol !== 'all') {
        filtered = filtered.filter(trade => trade.symbol === dashboardFilters.symbol);
    }

    // Apply grade filter
    if (dashboardFilters.grade !== 'all') {
        filtered = filtered.filter(trade => {
            // Check confluence_grade first, then fall back to grade from confluenceAnalysis
            const tradeGrade = trade.confluence_grade ||
                (trade.confluenceAnalysis && trade.confluenceAnalysis.grade);
            return tradeGrade === dashboardFilters.grade;
        });
    }

    // Apply confluence score filter
    if (dashboardFilters.confluenceScore !== 'all') {
        filtered = filtered.filter(trade => {
            // Get confluence score from trade or analysis
            const score = trade.confluence_score ||
                (trade.confluenceAnalysis && trade.confluenceAnalysis.confidence_score);

            if (!score) return false; // If no score, exclude from confluence score filters

            const numScore = parseInt(score);

            switch (dashboardFilters.confluenceScore) {
                case '90+':
                    return numScore >= 90;
                case '80-89':
                    return numScore >= 80 && numScore <= 89;
                case '70-79':
                    return numScore >= 70 && numScore <= 79;
                case '60-69':
                    return numScore >= 60 && numScore <= 69;
                case '50-59':
                    return numScore >= 50 && numScore <= 59;
                case '<50':
                    return numScore < 50;
                default:
                    return true;
            }
        });
    }

    return filtered;
});

// Check if any filters are active
const hasActiveFilters = computed(() => {
    return dashboardFilters.dateRange !== 'all' ||
        dashboardFilters.tradeType !== 'all' ||
        dashboardFilters.symbol !== 'all' ||
        dashboardFilters.grade !== 'all' ||
        dashboardFilters.confluenceScore !== 'all';
});

// Get text description of active filters
const getActiveFiltersText = () => {
    const activeFilters = [];

    if (dashboardFilters.dateRange !== 'all') {
        const dateLabels = {
            '7d': 'Last 7 days',
            '30d': 'Last 30 days',
            '90d': 'Last 90 days',
            'ytd': 'Year to date'
        };
        activeFilters.push(dateLabels[dashboardFilters.dateRange] || dashboardFilters.dateRange);
    }

    if (dashboardFilters.tradeType !== 'all') {
        const typeLabels = {
            'confluence': 'Confluence trades',
            'manual': 'Manual trades',
            'profitable': 'Profitable only',
            'losses': 'Losses only'
        };
        activeFilters.push(typeLabels[dashboardFilters.tradeType] || dashboardFilters.tradeType);
    }

    if (dashboardFilters.symbol !== 'all') {
        activeFilters.push(`Symbol: ${dashboardFilters.symbol}`);
    }

    if (dashboardFilters.grade !== 'all') {
        activeFilters.push(`Grade ${dashboardFilters.grade}`);
    }

    if (dashboardFilters.confluenceScore !== 'all') {
        const scoreLabels = {
            '90+': 'Score 90%+',
            '80-89': 'Score 80-89%',
            '70-79': 'Score 70-79%',
            '60-69': 'Score 60-69%',
            '50-59': 'Score 50-59%',
            '<50': 'Score <50%'
        };
        activeFilters.push(scoreLabels[dashboardFilters.confluenceScore] || `Score ${dashboardFilters.confluenceScore}`);
    }

    return activeFilters.join(', ');
};

const currentDate = ref(dayjs());
const currentMonth = computed(() => currentDate.value.startOf('month'));

const goToPrevMonth = () => {
    currentDate.value = currentDate.value.subtract(1, 'month');
};

const goToNextMonth = () => {
    currentDate.value = currentDate.value.add(1, 'month');
};

const daysInMonth = computed(() => {
    const days = [];
    const startDay = currentMonth.value.startOf('month').day();
    const totalDays = currentMonth.value.daysInMonth();

    for (let i = 0; i < startDay; i++) {
        days.push(null); // empty cells before month starts
    }

    for (let day = 1; day <= totalDays; day++) {
        const date = currentMonth.value.date(day).format("YYYY-MM-DD");
        days.push({
            day,
            date
        });
    }

    return days;
});

// Use filteredTrades instead of allTrades for calendar data
const calendarData = computed(() => {
    const data = {};

    filteredTrades.value.forEach(trade => {
        const date = dayjs(trade.trade_date).format("YYYY-MM-DD");
        const profit = !isNaN(parseFloat(trade.profit)) ? parseFloat(trade.profit) : 0;

        if (!data[date]) {
            data[date] = {
                count: 1,
                profit: profit,
            };
        } else {
            data[date].count += 1;
            data[date].profit += profit;
        }
    });

    return data;
});

// Sort trades by date - use filteredTrades
const sortedTrades = computed(() => {
    return [...filteredTrades.value].sort((a, b) => new Date(b.trade_date) - new Date(a.trade_date));
});

// Stats Calculations - use filteredTrades
const totalPL = computed(() => {
    return filteredTrades.value.reduce((sum, trade) => sum + (parseFloat(trade.profit) || 0), 0);
});

const winningTrades = computed(() => filteredTrades.value.filter(t => parseFloat(t.profit) > 0));
const losingTrades = computed(() => filteredTrades.value.filter(t => parseFloat(t.profit) < 0));

const profitFactor = computed(() => {
    const totalWin = winningTrades.value.reduce((sum, t) => sum + parseFloat(t.profit) || 0, 0);
    const totalLoss = losingTrades.value.reduce((sum, t) => sum + Math.abs(parseFloat(t.profit) || 0), 0);
    return totalLoss === 0 ? '∞' : (totalWin / totalLoss).toFixed(2);
});

const avgWin = computed(() => {
    if (winningTrades.value.length === 0) return 0;
    return (winningTrades.value.reduce((sum, t) => sum + parseFloat(t.profit) || 0, 0) / winningTrades.value.length).toFixed(2);
});

const avgLoss = computed(() => {
    if (losingTrades.value.length === 0) return 0;
    return (losingTrades.value.reduce((sum, t) => sum + parseFloat(t.profit) || 0, 0) / losingTrades.value.length).toFixed(2);
});

const winRate = computed(() => {
    if (filteredTrades.value.length === 0) return '0%';
    return ((winningTrades.value.length / filteredTrades.value.length) * 100).toFixed(2) + '%';
});

// Computed data for the performance components - use filteredTrades
const instrumentData = computed(() => {
    const symbolStats = {};

    filteredTrades.value.forEach(trade => {
        const symbol = trade.symbol;
        const profit = parseFloat(trade.profit) || 0;
        const isWin = profit > 0;

        if (!symbolStats[symbol]) {
            symbolStats[symbol] = {
                symbol: symbol,
                trades: 0,
                profit: 0,
                wins: 0,
                losses: 0
            };
        }

        symbolStats[symbol].trades++;
        symbolStats[symbol].profit += profit;

        if (isWin) {
            symbolStats[symbol].wins++;
        } else {
            symbolStats[symbol].losses++;
        }
    });

    return Object.values(symbolStats).map(stat => ({
        ...stat,
        winRate: stat.trades > 0 ? Math.round((stat.wins / stat.trades) * 100) : 0
    }));
});

const weekdayData = computed(() => {
    const weekdayStats = {
        Monday: {day: 'Monday', trades: 0, profit: 0, wins: 0, losses: 0},
        Tuesday: {day: 'Tuesday', trades: 0, profit: 0, wins: 0, losses: 0},
        Wednesday: {day: 'Wednesday', trades: 0, profit: 0, wins: 0, losses: 0},
        Thursday: {day: 'Thursday', trades: 0, profit: 0, wins: 0, losses: 0},
        Friday: {day: 'Friday', trades: 0, profit: 0, wins: 0, losses: 0}
    };

    filteredTrades.value.forEach(trade => {
        const tradeDate = dayjs(trade.trade_date);
        const dayName = tradeDate.format('dddd');
        const profit = parseFloat(trade.profit) || 0;

        if (weekdayStats[dayName]) {
            weekdayStats[dayName].trades++;
            weekdayStats[dayName].profit += profit;

            if (profit > 0) {
                weekdayStats[dayName].wins++;
            } else {
                weekdayStats[dayName].losses++;
            }
        }
    });

    return Object.values(weekdayStats).map(stat => ({
        ...stat,
        winRate: stat.trades > 0 ? Math.round((stat.wins / stat.trades) * 100) : 0,
        avgProfit: stat.trades > 0 ? stat.profit / stat.trades : 0
    }));
});

// Lifecycle hooks
onMounted(() => {
    // Listen for filter changes from MainLayout
    window.addEventListener('dashboardFiltersChanged', handleFiltersChanged);
});

onUnmounted(() => {
    // Clean up event listener
    window.removeEventListener('dashboardFiltersChanged', handleFiltersChanged);
});
</script>
