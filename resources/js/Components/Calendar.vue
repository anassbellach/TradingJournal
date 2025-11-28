<template>
    <div :class="[
        'rounded-xl shadow-xl border flex flex-col backdrop-blur-sm h-full',
        isDark ? 'bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-100 border-gray-700/30' : 'bg-gradient-to-br from-white via-slate-50 to-blue-50 text-slate-900 border-slate-200/80'
    ]">
        <!-- Header - Responsive -->
        <header :class="[
            'flex flex-col sm:flex-row sm:items-center sm:justify-between border-b p-2 sm:p-3 rounded-t-xl backdrop-blur-sm flex-shrink-0 gap-2 sm:gap-0',
            isDark ? 'bg-gradient-to-r from-gray-800/50 to-gray-700/50 border-gray-700/30' : 'bg-gradient-to-r from-slate-50/90 to-white/80 border-slate-200/60'
        ]">
            <div class="flex-1">
                <h2 :class="['text-sm sm:text-base font-bold', isDark ? 'text-white' : 'text-slate-900']">
                    {{ currentMonth.format("MMMM YYYY") }}
                </h2>
                <p :class="['text-xs hidden sm:block', isDark ? 'text-gray-400' : 'text-slate-600']">Trading Calendar</p>
            </div>

            <div class="flex space-x-1">
                <button @click="goToPrevMonth"
                        :class="[
                            'rounded-full w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center transition-all duration-200 shadow-lg hover:scale-105 active:scale-95 border',
                            isDark ? 'bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 border-gray-600/50 text-gray-200' : 'bg-gradient-to-br from-slate-200 to-slate-300 hover:from-slate-300 hover:to-slate-400 border-slate-300 text-slate-700'
                        ]">
                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
                <button @click="goToNextMonth"
                        :class="[
                            'rounded-full w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center transition-all duration-200 shadow-lg hover:scale-105 active:scale-95 border',
                            isDark ? 'bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 border-gray-600/50 text-gray-200' : 'bg-gradient-to-br from-slate-200 to-slate-300 hover:from-slate-300 hover:to-slate-400 border-slate-300 text-slate-700'
                        ]">
                    <svg class="w-3 h-3 sm:w-4 sm:h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </button>
            </div>
        </header>

        <!-- Calendar content area - uses remaining screen space -->
        <div class="p-1 sm:p-2 flex-1 flex flex-col overflow-hidden min-h-0">
            <!-- Calendar grid with responsive columns -->
            <div :class="['grid gap-0.5 sm:gap-1 flex-1', gridColsClass]">
                <!-- Day headers - responsive -->
                <div v-for="(day, index) in dayLabels"
                     :key="day"
                     :class="['text-center text-xs sm:text-sm font-medium flex items-center justify-center h-4 sm:h-5 md:h-6', isDark ? 'text-gray-400' : 'text-slate-600']">
                    {{ day }}
                </div>

                <!-- Calendar cells - Responsive size -->
                <template v-for="(cell, index) in 42" :key="index">
                    <!-- Empty or non-existent cell -->
                    <div v-if="!daysInMonth[index]"
                         :class="[
                             'min-h-12 sm:min-h-16 md:min-h-20 rounded-lg opacity-30 backdrop-blur-sm border',
                             isDark ? 'bg-gray-800/30 border-gray-700/30' : 'bg-white/80 border-slate-200/60'
                         ]"></div>

                    <!-- Day cell with responsive sizing -->
                    <div v-else
                         class="min-h-12 sm:min-h-16 md:min-h-20 relative rounded-lg overflow-hidden transition-all duration-300 hover:scale-[1.02] active:scale-95 cursor-pointer group shadow-lg backdrop-blur-sm"
                         :class="[
                            calendarData[daysInMonth[index]?.date]?.profit > 0 ?
                            (isDark ? 'bg-gradient-to-br from-green-900/30 to-green-800/20 border border-green-700/40' : 'bg-gradient-to-br from-green-50/80 to-emerald-50/60 border border-green-200/60') :
                            calendarData[daysInMonth[index]?.date]?.profit < 0 ?
                            (isDark ? 'bg-gradient-to-br from-red-900/30 to-red-800/20 border border-red-700/40' : 'bg-gradient-to-br from-red-50/80 to-rose-50/60 border border-red-200/60') :
                            (isDark ? 'bg-gradient-to-br from-gray-800/50 to-gray-700/30 border border-gray-700/40' : 'bg-gradient-to-br from-white/95 to-slate-50/90 border border-slate-200/60'),
                            daysInMonth[index]?.date === today ?
                                (isDark ? 'ring-1 ring-blue-500 bg-gradient-to-br from-blue-900/30 to-blue-800/20 opacity-100' : 'ring-1 ring-blue-500 bg-gradient-to-br from-blue-50/80 to-indigo-50/60 opacity-100') : '',
                            isDark ? 'hover:shadow-lg hover:shadow-black/20' : 'hover:shadow-lg hover:shadow-slate-200/50'
                         ]">

                        <!-- Day content - responsive padding -->
                        <div class="flex flex-col h-full p-0.5 sm:p-1 md:p-1.5">
                            <!-- Previous month indicator -->
                            <div v-if="daysInMonth[index]?.isPreviousMonth"
                                 :class="[
                                     'rounded p-0.5 sm:p-1 text-xs backdrop-blur-sm border flex-1 flex flex-col justify-center',
                                     isDark ? 'bg-gray-800/50 text-gray-500 border-gray-700/30' : 'bg-white/80 text-slate-500 border-slate-200/60'
                                 ]">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-xs">{{ daysInMonth[index].day }}</span>
                                    <span class="text-xs hidden sm:inline opacity-70">Prev</span>
                                </div>
                            </div>

                            <!-- Next month indicator -->
                            <div v-else-if="daysInMonth[index]?.isNextMonth"
                                 :class="[
                                     'rounded p-0.5 sm:p-1 text-xs backdrop-blur-sm border flex-1 flex flex-col justify-center',
                                     isDark ? 'bg-gray-800/50 text-gray-500 border-gray-700/30' : 'bg-white/80 text-slate-500 border-slate-200/60'
                                 ]">
                                <div class="flex items-center justify-between gap-1">
                                    <span class="text-xs">{{ daysInMonth[index].day }}</span>
                                    <span class="text-xs hidden sm:inline opacity-70">Next</span>
                                </div>
                            </div>

                            <!-- Current month day - responsive -->
                            <div v-else class="h-full flex flex-col justify-between">
                                <!-- Day number -->
                                <div class="flex items-center justify-between mb-0.5 sm:mb-1">
                                    <span class="text-xs sm:text-sm font-semibold"
                                          :class="[
                                              daysInMonth[index].date === today ? (isDark ? 'text-blue-400' : 'text-blue-600') :
                                              (isDark ? 'text-gray-100' : 'text-slate-900')
                                          ]">
                                        {{ daysInMonth[index].day }}
                                    </span>
                                    <div v-if="daysInMonth[index].date === today"
                                         :class="[
                                             'text-xs px-1 py-0.5 rounded font-medium border',
                                             isDark ? 'bg-blue-500/20 text-blue-400 border-blue-500/30' : 'bg-blue-100 text-blue-600 border-blue-300'
                                         ]">
                                        •
                                    </div>
                                </div>

                                <!-- Trading data - responsive layout -->
                                <div v-if="calendarData[daysInMonth[index]?.date]"
                                     class="flex-1 flex flex-col justify-center items-center text-center gap-0.5">
                                    <!-- Profit display - responsive text -->
                                    <div class="flex items-center justify-center gap-0.5">
                                        <span class="text-xs sm:text-sm font-bold leading-tight"
                                              :class="calendarData[daysInMonth[index].date].profit >= 0 ?
                                                (isDark ? 'text-green-400' : 'text-green-600') :
                                                (isDark ? 'text-red-400' : 'text-red-500')">
                                            {{
                                                calendarData[daysInMonth[index].date].profit >= 0 ? '+' : '-'
                                            }}{{ formatCurrency(calendarData[daysInMonth[index].date].profit, screenSize) }}
                                        </span>
                                        <!-- Up/Down arrows - responsive size -->
                                        <svg v-if="calendarData[daysInMonth[index].date].profit > 0"
                                             :class="['w-2 h-2 sm:w-2.5 sm:h-2.5 flex-shrink-0', isDark ? 'text-green-400' : 'text-green-500']"
                                             fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                        <svg v-else-if="calendarData[daysInMonth[index].date].profit < 0"
                                             :class="['w-2 h-2 sm:w-2.5 sm:h-2.5 flex-shrink-0', isDark ? 'text-red-400' : 'text-red-500']"
                                             fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd"
                                                  d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                                  clip-rule="evenodd"/>
                                        </svg>
                                    </div>

                                    <!-- Trade count - responsive -->
                                    <div class="flex justify-center">
                                        <span :class="[
                                            'text-xs px-1 py-0.5 rounded font-medium border backdrop-blur-sm',
                                            isDark ? 'bg-gray-700/50 text-gray-300 border-gray-700/30' : 'bg-slate-100/80 text-slate-600 border-slate-200/60'
                                        ]">
                                            {{ calendarData[daysInMonth[index].date].count }}
                                        </span>
                                    </div>

                                    <!-- Trade types - hide on very small screens -->
                                    <div v-if="screenSize !== 'xs'" class="flex gap-0.5 justify-center items-center text-xs">
                                        <div v-if="getTradeCountsByType(calendarData[daysInMonth[index].date]).long > 0"
                                             class="flex items-center gap-0.5">
                                            <div class="w-1.5 h-1.5 bg-green-400 rounded-full shadow-sm"></div>
                                            <span :class="['hidden sm:inline font-medium', isDark ? 'text-green-400' : 'text-green-600']">
                                                {{ getTradeCountsByType(calendarData[daysInMonth[index].date]).long }}
                                            </span>
                                        </div>
                                        <div v-if="getTradeCountsByType(calendarData[daysInMonth[index].date]).short > 0"
                                             class="flex items-center gap-0.5">
                                            <div class="w-1.5 h-1.5 bg-red-400 rounded-full shadow-sm"></div>
                                            <span :class="['hidden sm:inline font-medium', isDark ? 'text-red-400' : 'text-red-500']">
                                                {{ getTradeCountsByType(calendarData[daysInMonth[index].date]).short }}
                                            </span>
                                        </div>
                                    </div>
                                </div>

                                <!-- No-data state - responsive -->
                                <div v-else class="flex-1 flex flex-col items-center justify-center text-center">
                                    <div :class="['w-3 h-3 sm:w-4 sm:h-4 mx-auto mb-0.5 sm:mb-1 opacity-30', isDark ? 'text-gray-500' : 'text-slate-500']">
                                        <svg fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                        </svg>
                                    </div>
                                    <span :class="['text-xs hidden sm:inline font-medium', isDark ? 'text-gray-500' : 'text-slate-500']">
                                        No trades
                                    </span>
                                </div>
                            </div>
                        </div>

                        <!-- Subtle hover overlay -->
                        <div :class="[
                            'absolute inset-0 opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-lg',
                            isDark ? 'bg-gradient-to-br from-white/5 to-transparent' : 'bg-gradient-to-br from-slate-900/5 to-transparent'
                        ]"></div>
                    </div>
                </template>
            </div>
        </div>
    </div>
</template>

<script setup>
import {useTheme} from '@/composables/useTheme';
import {ref, computed, onMounted, onUnmounted} from 'vue';
import dayjs from 'dayjs';

const {isDark} = useTheme();

defineProps({
    calendarData: Object,
    daysInMonth: Array,
    currentMonth: Object,
    goToPrevMonth: Function,
    goToNextMonth: Function,
    viewType: {
        type: String,
        default: 'Month'
    },
    setViewType: Function
});

const today = dayjs().format("YYYY-MM-DD");
const screenSize = ref('md');

const dayLabels = computed(() => {
    if (screenSize.value === 'xs') {
        return ['S', 'M', 'T', 'W', 'T', 'F', 'S'];
    }
    return ['Sun', 'Mon', 'Tue', 'Wed', 'Thu', 'Fri', 'Sat'];
});

const gridColsClass = computed(() => {
    switch(screenSize.value) {
        case 'xs':
            return 'grid-cols-4';
        case 'sm':
            return 'grid-cols-5';
        case 'md':
            return 'grid-cols-6';
        default:
            return 'grid-cols-7';
    }
});

const updateScreenSize = () => {
    const width = window.innerWidth;
    if (width < 380) {
        screenSize.value = 'xs';
    } else if (width < 640) {
        screenSize.value = 'sm';
    } else if (width < 768) {
        screenSize.value = 'md';
    } else {
        screenSize.value = 'lg';
    }
};

onMounted(() => {
    updateScreenSize();
    window.addEventListener('resize', updateScreenSize);
});

onUnmounted(() => {
    window.removeEventListener('resize', updateScreenSize);
});

// Helper function to calculate total trades by type
const getTradeCountsByType = (dayData) => {
    if (!dayData) return {long: 0, short: 0};

    const long = dayData.trades?.filter(t => t.type === 'long')?.length || 0;
    const short = dayData.trades?.filter(t => t.type === 'short')?.length || 0;

    return {long, short, total: dayData.count || 0};
};

// Helper function to format currency - responsive
const formatCurrency = (amount, size = 'lg') => {
    const absAmount = Math.abs(amount);

    if (size === 'xs' && absAmount >= 1000) {
        return (absAmount / 1000).toFixed(0) + 'K';
    }

    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 0,
        maximumFractionDigits: 0
    }).format(absAmount);
};
</script>
