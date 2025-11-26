<template>
    <!-- Compact Market Structure Section -->
    <div class="bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-lg p-3 border border-slate-700/50 backdrop-blur-sm">
        <div class="flex items-center gap-2 mb-3">
            <div class="w-6 h-6 bg-gradient-to-br from-purple-500/20 to-pink-500/20 rounded-lg flex items-center justify-center">
                <svg class="w-4 h-4 text-purple-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                </svg>
            </div>
            <div>
                <h2 class="text-slate-200 font-bold text-base">Market Structure Analysis</h2>
                <p class="text-slate-400 text-xs">Timeframe synchronization for trend alignment</p>
            </div>
        </div>

        <!-- Timeframe Selection Grid - Compact -->
        <div class="grid grid-cols-3 gap-2 mb-3">
            <div v-for="timeframe in ['Weekly', 'Daily', '4H']" :key="timeframe" class="space-y-1">
                <div class="flex items-center gap-1 mb-1">
                    <div class="w-1.5 h-1.5 bg-purple-400 rounded-full"></div>
                    <span class="text-slate-300 font-semibold text-xs uppercase tracking-wider">{{ timeframe }}</span>
                </div>

                <div class="grid grid-cols-1 gap-1">
                    <button
                        v-for="direction in ['Bullish', 'Bearish']"
                        :key="`${timeframe}-${direction}`"
                        @click="$emit('updateStructure', timeframe, direction)"
                        :class="[
                            'px-2 py-1.5 rounded text-xs font-medium transition-all duration-200 border backdrop-blur-sm',
                            isMarketStructureSelected(timeframe, direction)
                                ? direction === 'Bullish'
                                    ? 'bg-gradient-to-r from-emerald-500/20 to-emerald-400/10 text-emerald-300 border-emerald-500/50 shadow-sm shadow-emerald-500/10'
                                    : 'bg-gradient-to-r from-red-500/20 to-red-400/10 text-red-300 border-red-500/50 shadow-sm shadow-red-500/10'
                                : 'bg-slate-700/30 text-slate-400 border-slate-600/30 hover:bg-slate-600/40 hover:text-slate-300'
                        ]">
                        <div class="flex items-center justify-center gap-1">
                            <svg v-if="direction === 'Bullish'" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M3.293 9.707a1 1 0 010-1.414l6-6a1 1 0 011.414 0l6 6a1 1 0 01-1.414 1.414L11 5.414V17a1 1 0 11-2 0V5.414L4.707 9.707a1 1 0 01-1.414 0z" clip-rule="evenodd"/>
                            </svg>
                            <svg v-else class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M16.707 10.293a1 1 0 010 1.414l-6 6a1 1 0 01-1.414 0l-6-6a1 1 0 111.414-1.414L9 14.586V3a1 1 0 012 0v11.586l4.293-4.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            </svg>
                            {{ direction }}
                        </div>
                    </button>
                </div>
            </div>
        </div>

        <!-- Compact Synchronization Status -->
        <div class="border-t border-slate-700/50 pt-2">
            <div class="flex items-center gap-1 mb-2">
                <div class="w-1.5 h-1.5 bg-cyan-400 rounded-full animate-pulse"></div>
                <h3 class="text-slate-300 font-semibold text-xs uppercase tracking-wider">Synchronization Status</h3>
            </div>

            <div class="grid grid-cols-3 gap-2">
                <!-- Daily + Weekly Sync -->
                <div :class="['p-2 rounded border backdrop-blur-sm transition-all duration-300', getSyncCardStyle('daily-weekly')]">
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-1">
                            <div :class="['w-3 h-3 rounded-full flex items-center justify-center', isDailyWeeklySync ? 'bg-emerald-500/20' : 'bg-slate-600/20']">
                                <svg class="w-2 h-2" :class="isDailyWeeklySync ? 'text-emerald-400' : 'text-slate-500'" fill="currentColor" viewBox="0 0 20 20">
                                    <path v-if="isDailyWeeklySync" fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    <path v-else fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span :class="['text-xs font-medium', isDailyWeeklySync ? 'text-emerald-300' : 'text-slate-400']">
                                W+D
                            </span>
                        </div>
                        <div :class="['px-1 py-0.5 rounded text-xs font-bold', isDailyWeeklySync ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-600/20 text-slate-500']">
                            {{ isDailyWeeklySync ? '+10%' : '0%' }}
                        </div>
                    </div>
                    <div :class="['text-xs', isDailyWeeklySync ? 'text-emerald-400/80' : 'text-slate-500']">
                        {{ isDailyWeeklySync ? 'Synced' : 'Not aligned' }}
                    </div>
                </div>

                <!-- 4H + Daily Sync -->
                <div :class="['p-2 rounded border backdrop-blur-sm transition-all duration-300', getSyncCardStyle('4h-daily')]">
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-1">
                            <div :class="['w-3 h-3 rounded-full flex items-center justify-center', is4HDailySync ? 'bg-emerald-500/20' : 'bg-slate-600/20']">
                                <svg class="w-2 h-2" :class="is4HDailySync ? 'text-emerald-400' : 'text-slate-500'" fill="currentColor" viewBox="0 0 20 20">
                                    <path v-if="is4HDailySync" fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    <path v-else fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span :class="['text-xs font-medium', is4HDailySync ? 'text-emerald-300' : 'text-slate-400']">
                                D+4H
                            </span>
                        </div>
                        <div :class="['px-1 py-0.5 rounded text-xs font-bold', is4HDailySync ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-600/20 text-slate-500']">
                            {{ is4HDailySync ? '+10%' : '0%' }}
                        </div>
                    </div>
                    <div :class="['text-xs', is4HDailySync ? 'text-emerald-400/80' : 'text-slate-500']">
                        {{ is4HDailySync ? 'Synced' : 'Not aligned' }}
                    </div>
                </div>

                <!-- All Timeframes Sync -->
                <div :class="['p-2 rounded border backdrop-blur-sm transition-all duration-300', getSyncCardStyle('all-sync')]">
                    <div class="flex items-center justify-between mb-1">
                        <div class="flex items-center gap-1">
                            <div :class="['w-3 h-3 rounded-full flex items-center justify-center', isAllTimefamesSync ? 'bg-emerald-500/20' : 'bg-slate-600/20']">
                                <svg class="w-2 h-2" :class="isAllTimefamesSync ? 'text-emerald-400' : 'text-slate-500'" fill="currentColor" viewBox="0 0 20 20">
                                    <path v-if="isAllTimefamesSync" fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    <path v-else fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                </svg>
                            </div>
                            <span :class="['text-xs font-medium', isAllTimefamesSync ? 'text-emerald-300' : 'text-slate-400']">
                                All
                            </span>
                        </div>
                        <div :class="['px-1 py-0.5 rounded text-xs font-bold', isAllTimefamesSync ? 'bg-emerald-500/20 text-emerald-400' : 'bg-slate-600/20 text-slate-500']">
                            {{ isAllTimefamesSync ? '+15%' : '0%' }}
                        </div>
                    </div>
                    <div :class="['text-xs', isAllTimefamesSync ? 'text-emerald-400/80' : 'text-slate-500']">
                        {{ isAllTimefamesSync ? 'Perfect' : 'Mixed' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { useTheme } from '@/composables/useTheme';

const { getThemeClass } = useTheme();

const props = defineProps({
    marketStructure: Object,
    isDailyWeeklySync: Boolean,
    is4HDailySync: Boolean,
    isAllTimefamesSync: Boolean
});

defineEmits(['updateStructure']);

const isMarketStructureSelected = (timeframe, direction) => {
    return props.marketStructure[timeframe] === direction;
};

const getSyncCardStyle = (syncType) => {
    let isActive = false;
    if (syncType === 'daily-weekly') isActive = props.isDailyWeeklySync;
    if (syncType === '4h-daily') isActive = props.is4HDailySync;
    if (syncType === 'all-sync') isActive = props.isAllTimefamesSync;

    return isActive
        ? 'bg-gradient-to-br from-emerald-500/10 to-emerald-400/5 border-emerald-500/30 shadow-emerald-500/10'
        : 'bg-slate-700/30 border-slate-600/30';
};
</script>

<style scoped>
/* Enhanced button hover effects */
.timeframe-btn:hover {
    transform: translateY(-1px);
}

.timeframe-btn:active {
    transform: translateY(0);
}

/* Sync card hover animations */
.sync-card:hover {
    transform: translateY(-1px);
}

/* Enhanced focus states for accessibility */
button:focus-visible {
    outline: 2px solid #3b82f6;
    outline-offset: 2px;
    border-radius: 0.375rem;
}

/* Reduced motion preferences */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }

    button:hover,
    .sync-card:hover {
        transform: none !important;
    }

    .animate-pulse {
        animation: none;
    }
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .bg-emerald-500\/10 {
        background-color: rgba(34, 197, 94, 0.3);
    }

    .bg-slate-700\/30 {
        background-color: rgba(51, 65, 85, 0.6);
    }

    .border-emerald-500\/30 {
        border-color: rgba(34, 197, 94, 0.6);
    }

    .border-slate-600\/30 {
        border-color: rgba(71, 85, 105, 0.6);
    }
}

/* Mobile touch improvements */
@media (hover: none) and (pointer: coarse) {
    button:hover {
        transform: none;
    }

    button:active {
        transform: scale(0.95);
        background-color: rgba(71, 85, 105, 0.5);
    }
}
</style>
