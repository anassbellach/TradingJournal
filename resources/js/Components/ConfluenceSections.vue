<template>
    <!-- Responsive Confluence Sections -->
    <div class="space-y-3">

        <!-- Weekly Timeframe -->
        <TimeframeSection
            title="WEEKLY"
            subtitle="Higher timeframe trend analysis"
            :factors="weeklyFactors"
            :confluenceFactors="confluenceFactors"
            iconColor="from-red-500/20 to-red-400/20"
            textColor="text-red-400"
            @toggleFactor="$emit('toggleFactor', $event)"
        />

        <!-- Daily Timeframe -->
        <TimeframeSection
            title="DAILY"
            subtitle="Primary trend confirmation"
            :factors="dailyFactors"
            :confluenceFactors="confluenceFactors"
            iconColor="from-blue-500/20 to-blue-400/20"
            textColor="text-blue-400"
            @toggleFactor="$emit('toggleFactor', $event)"
        />

        <!-- 4 Hour Timeframe -->
        <TimeframeSection
            title="4 HOUR"
            subtitle="Intermediate trend analysis"
            :factors="h4Factors"
            :confluenceFactors="confluenceFactors"
            iconColor="from-green-500/20 to-green-400/20"
            textColor="text-green-400"
            @toggleFactor="$emit('toggleFactor', $event)"
        />

        <!-- 1 Hour Timeframe -->
        <TimeframeSection
            title="1 HOUR"
            subtitle="Entry refinement signals"
            :factors="h1Factors"
            :confluenceFactors="confluenceFactors"
            iconColor="from-yellow-500/20 to-yellow-400/20"
            textColor="text-yellow-400"
            @toggleFactor="$emit('toggleFactor', $event)"
        />

        <!-- Entry Requirements -->
        <TimeframeSection
            title="ENTRY REQUIREMENTS"
            subtitle="Mandatory execution criteria"
            :factors="entryFactors"
            :confluenceFactors="confluenceFactors"
            iconColor="from-purple-500/20 to-purple-400/20"
            textColor="text-purple-400"
            isMandatory="true"
            @toggleFactor="$emit('toggleFactor', $event)"
        />

    </div>
</template>

<script setup>
import TimeframeSection from '@/Components/TimeframeSection.vue';

defineProps({
    confluenceFactors: Object
});

defineEmits(['toggleFactor']);

// Define factors for each timeframe
const weeklyFactors = [
    { key: 'weeklyAOI', title: 'At AOI/Rejected', percentage: 10, isMandatory: true, description: 'Price at weekly area of interest' },
    { key: 'weeklyEMA', title: 'Touching EMA', percentage: 3, description: 'Price interaction with exponential moving average' },
    { key: 'weeklyCandlestickAOI', title: 'Candlestick rejection from AOI', percentage: 5, description: 'Reversal pattern at key level' },
    { key: 'weeklyStructureRejection', title: 'Rejection from previous structure point', percentage: 4, description: 'Bounce from previous support/resistance' },
    { key: 'weeklyPsychological', title: 'Round psychological Level', percentage: 3, description: 'Major round number confluence' },
    { key: 'weeklyPattern', title: 'Pattern (Break and retest, Head and shoulders)', percentage: 4, description: 'Classic chart pattern formation' }
];

const dailyFactors = [
    { key: 'dailyAOI', title: 'At AOI/Rejected', percentage: 10, isMandatory: true, description: 'Price at daily area of interest' },
    { key: 'dailyEMA', title: 'Touching EMA', percentage: 3, description: 'Price interaction with exponential moving average' },
    { key: 'dailyCandlestickAOI', title: 'Candlestick rejection from AOI', percentage: 5, description: 'Reversal pattern at key level' },
    { key: 'dailyStructureRejection', title: 'Rejection from previous structure point', percentage: 4, description: 'Bounce from previous support/resistance' },
    { key: 'dailyPsychological', title: 'Round psychological Level', percentage: 3, description: 'Round number confluence' },
    { key: 'dailyPattern', title: 'Pattern (Break and retest, Head and shoulders)', percentage: 4, description: 'Classic chart pattern formation' }
];

const h4Factors = [
    { key: 'h4AOI', title: 'At AOI/Rejected', percentage: 10, isMandatory: true, description: 'Price at 4H area of interest' },
    { key: 'h4EMA', title: 'Touching EMA', percentage: 3, description: 'Price interaction with exponential moving average' },
    { key: 'h4CandlestickAOI', title: 'Candlestick rejection from AOI', percentage: 5, description: 'Reversal pattern at key level' },
    { key: 'h4StructureRejection', title: 'Rejection from previous structure point', percentage: 4, description: 'Bounce from previous support/resistance' },
    { key: 'h4Psychological', title: 'Round psychological Level', percentage: 3, description: 'Round number confluence' },
    { key: 'h4Pattern', title: 'Pattern (Break and retest, Head and shoulders)', percentage: 4, description: 'Classic chart pattern formation' }
];

const h1Factors = [
    { key: 'h1AOI', title: 'At AOI/Rejected', percentage: 3, description: 'Price at 1H area of interest' },
    { key: 'h1EMA', title: 'Touching EMA', percentage: 3, description: 'Price interaction with exponential moving average' },
    { key: 'h1CandlestickAOI', title: 'Candlestick rejection from AOI', percentage: 4, description: 'Reversal pattern at key level' },
    { key: 'h1StructureRejection', title: 'Rejection from Previous structure point', percentage: 4, description: 'Bounce from previous support/resistance' },
    { key: 'h1Pattern', title: 'Pattern (Break and retest, Head and shoulders)', percentage: 4, description: 'Classic chart pattern formation' }
];

const entryFactors = [
    { key: 'entryStructureShift', title: 'Shift of structure on the lower time frame', percentage: 10, isMandatory: true, description: 'Market structure break on lower timeframe' },
    { key: 'entryEngulfing', title: 'Engulfing candlestick (5 min, 15 min, 30 min)', percentage: 10, isMandatory: true, description: 'Engulfing pattern for entry confirmation' }
];
</script>
