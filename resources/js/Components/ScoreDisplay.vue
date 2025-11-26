<template>
    <div class="space-y-3">
        <!-- Main Score Card -->
        <div class="bg-gradient-to-r from-slate-800/80 to-slate-900/80 rounded-lg p-3 border border-slate-700/50 backdrop-blur-sm">
            <div class="flex items-center gap-2 mb-2">
                <div class="w-2 h-2 rounded-full bg-cyan-400 animate-pulse"></div>
                <span class="text-slate-400 text-xs font-medium uppercase tracking-wider">Confluence Score</span>
                <button
                    @click="$emit('clearAll')"
                    class="ml-auto flex items-center gap-1 px-1.5 py-0.5 bg-red-500/10 hover:bg-red-500/20 border border-red-500/30 rounded transition-all duration-200 text-red-400 hover:text-red-300">
                    <svg class="w-2.5 h-2.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1-1H8a1 1 0 00-1 1v3M4 7h16"/>
                    </svg>
                    <span class="text-xs">Clear</span>
                </button>
            </div>

            <div class="text-center">
                <div v-if="isValidTrade" class="flex items-baseline justify-center gap-1 mb-2">
                    <span :class="['text-xl font-black', getScoreColor()]">
                        {{ scoreData.score }}%
                    </span>
                    <span :class="['text-sm font-bold', getGradeColor()]">
                        {{ grade }}
                    </span>
                </div>
                <div v-else class="mb-2">
                    <span class="text-base font-black text-red-400">NO TRADE</span>
                </div>

                <div v-if="isValidTrade" :class="['px-2 py-0.5 rounded text-xs font-bold uppercase tracking-wider', getQualityBadgeStyle()]">
                    {{ getQualityLevel() }}
                </div>

                <!-- Status message for invalid trades -->
                <div v-if="!isValidTrade">
                    <div class="px-2 py-0.5 bg-red-800/30 rounded border border-red-600/30">
                        <span class="text-red-200 text-xs font-medium">🚫 No trade recommended</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Setup Status - Only for invalid trades -->
        <div v-if="!isValidTrade" class="bg-gradient-to-r from-red-900/20 to-red-800/20 border border-red-500/30 rounded-lg p-2">
            <div class="flex items-center gap-2">
                <div class="w-4 h-4 bg-red-500/20 rounded-full flex items-center justify-center flex-shrink-0">
                    <svg class="w-2.5 h-2.5 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 class="text-red-300 font-bold text-xs">Setup Incomplete</h3>
                    <p class="text-red-200/80 text-xs">Complete all requirements below</p>
                </div>
            </div>
        </div>

        <!-- Success State Banner - Only for valid trades -->
        <div v-if="isValidTrade" :class="['rounded-lg p-2 border', getSuccessBannerStyle()]">
            <div class="flex items-center gap-2">
                <div :class="['w-5 h-5 rounded-full flex items-center justify-center', getSuccessIconStyle()]">
                    <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <div :class="['font-bold text-sm', getSuccessTextColor()]">{{ getSetupTitle() }}</div>
                    <div :class="['text-xs opacity-80', getSuccessTextColor()]">{{ getSetupDescription() }}</div>
                </div>
            </div>

            <!-- Quality stars for valid trades -->
            <div class="flex items-center justify-center gap-1 mt-2">
                <div v-for="n in getStars()" :key="n" class="w-2.5 h-2.5">
                    <svg class="w-2.5 h-2.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                    </svg>
                </div>
            </div>
        </div>

        <!-- Compact Trading Plan Validation -->
        <div class="bg-slate-800/50 rounded-lg p-3 border border-slate-700/50">
            <div class="flex items-center justify-between mb-2">
                <h4 class="text-slate-200 font-semibold text-sm">Trading Plan Validation</h4>
                <div class="flex items-center gap-1">
                    <div class="w-1.5 h-1.5 bg-cyan-400 rounded-full"></div>
                    <span class="text-slate-400 text-xs">{{ completedCount }}/{{ totalCount }}</span>
                </div>
            </div>

            <div class="space-y-1.5">
                <div v-for="(requirement, index) in checklistItems" :key="index"
                     :class="['flex items-center gap-2 p-2 rounded border transition-all duration-200', requirement.status ? 'bg-emerald-500/10 border-emerald-500/30' : 'bg-slate-700/30 border-slate-600/30']">
                    <div :class="['w-4 h-4 rounded flex items-center justify-center flex-shrink-0', requirement.status ? 'bg-emerald-500/20' : 'bg-red-500/20']">
                        <svg class="w-2.5 h-2.5" :class="requirement.status ? 'text-emerald-400' : 'text-red-400'" fill="currentColor" viewBox="0 0 20 20">
                            <path v-if="requirement.status" fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                            <path v-else fill-rule="evenodd" d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z" clip-rule="evenodd"/>
                        </svg>
                    </div>
                    <div class="flex-1 min-w-0">
                        <div :class="['font-medium text-sm', requirement.status ? 'text-emerald-300' : 'text-slate-300']">
                            {{ requirement.shortTitle }}
                        </div>
                        <div :class="['text-xs opacity-75', requirement.status ? 'text-emerald-400' : 'text-slate-400']">
                            {{ requirement.description }}
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { computed } from 'vue';

const props = defineProps({
    scoreData: Object,
    grade: String,
    lastUpdated: String,
    isValidTrade: Boolean,
    missingRequirements: Array,
    hasTimefameSync: Boolean,
    hasRequiredAOI: Boolean,
    hasStructureShift: Boolean,
    hasEngulfing: Boolean
});

defineEmits(['clearAll']);

// Computed properties
const formatLastUpdated = computed(() => {
    const date = new Date(props.lastUpdated);
    return date.toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
});

const checklistItems = computed(() => [
    {
        shortTitle: "Timeframe Sync",
        title: "Timeframe Synchronization",
        description: "Min 2 consecutive timeframes aligned",
        status: props.hasTimefameSync
    },
    {
        shortTitle: "Area of Interest",
        title: "Area of Interest",
        description: "AOI on trending timeframes",
        status: props.hasRequiredAOI
    },
    {
        shortTitle: "Structure Shift",
        title: "Structure Shift",
        description: "Lower timeframe break confirmed",
        status: props.hasStructureShift
    },
    {
        shortTitle: "Entry Signal",
        title: "Entry Signal",
        description: "Engulfing pattern present",
        status: props.hasEngulfing
    }
]);

const completedCount = computed(() => {
    return checklistItems.value.filter(item => item.status).length;
});

const totalCount = computed(() => {
    return checklistItems.value.length;
});

// Utility functions
const getScoreColor = () => {
    if (!props.isValidTrade) return 'text-red-400';
    if (props.scoreData.score >= 90) return 'text-emerald-400';
    if (props.scoreData.score >= 80) return 'text-blue-400';
    if (props.scoreData.score >= 70) return 'text-amber-400';
    return 'text-slate-400';
};

const getGradeColor = () => {
    if (props.grade === 'NO TRADE') return 'text-red-400';
    if (['A+', 'A'].includes(props.grade)) return 'text-emerald-400';
    if (['B+', 'B'].includes(props.grade)) return 'text-blue-400';
    if (['C+', 'C'].includes(props.grade)) return 'text-amber-400';
    return 'text-slate-400';
};

const getQualityBadgeStyle = () => {
    if (['A+', 'A'].includes(props.grade)) return 'bg-emerald-500/20 text-emerald-300';
    if (['B+', 'B'].includes(props.grade)) return 'bg-blue-500/20 text-blue-300';
    if (['C+', 'C'].includes(props.grade)) return 'bg-amber-500/20 text-amber-300';
    return 'bg-slate-500/20 text-slate-300';
};

const getQualityLevel = () => {
    if (props.scoreData.score >= 95) return 'Excellent';
    if (props.scoreData.score >= 85) return 'High';
    if (props.scoreData.score >= 75) return 'Good';
    return 'Basic';
};

const getStars = () => {
    if (props.scoreData.score >= 95) return 5;
    if (props.scoreData.score >= 85) return 4;
    if (props.scoreData.score >= 75) return 3;
    if (props.scoreData.score >= 70) return 2;
    return 1;
};

const getSuccessBannerStyle = () => {
    if (['A+', 'A'].includes(props.grade)) return 'bg-gradient-to-r from-emerald-500/10 to-emerald-400/10 border-emerald-500/30';
    if (['B+', 'B'].includes(props.grade)) return 'bg-gradient-to-r from-blue-500/10 to-blue-400/10 border-blue-500/30';
    if (['C+', 'C'].includes(props.grade)) return 'bg-gradient-to-r from-amber-500/10 to-amber-400/10 border-amber-500/30';
    return 'bg-gradient-to-r from-slate-500/10 to-slate-400/10 border-slate-500/30';
};

const getSuccessIconStyle = () => {
    if (['A+', 'A'].includes(props.grade)) return 'bg-emerald-500/20 text-emerald-400';
    if (['B+', 'B'].includes(props.grade)) return 'bg-blue-500/20 text-blue-400';
    if (['C+', 'C'].includes(props.grade)) return 'bg-amber-500/20 text-amber-400';
    return 'bg-slate-500/20 text-slate-400';
};

const getSuccessTextColor = () => {
    if (['A+', 'A'].includes(props.grade)) return 'text-emerald-300';
    if (['B+', 'B'].includes(props.grade)) return 'text-blue-300';
    if (['C+', 'C'].includes(props.grade)) return 'text-amber-300';
    return 'text-slate-300';
};

const getSetupTitle = () => {
    if (props.grade === 'A+') return 'Premium A+ Setup';
    if (props.grade === 'A') return 'Excellent A Setup';
    if (props.grade === 'B+') return 'High Quality B+ Setup';
    if (props.grade === 'B') return 'Good B Setup';
    if (props.grade === 'C+') return 'Acceptable C+ Setup';
    if (props.grade === 'C') return 'Basic C Setup';
    return 'Standard Setup';
};

const getSetupDescription = () => {
    if (['A+', 'A'].includes(props.grade)) return 'Exceptional confluence';
    if (['B+', 'B'].includes(props.grade)) return 'Strong confluence';
    if (['C+', 'C'].includes(props.grade)) return 'Meets requirements';
    return 'Basic setup';
};
</script>
