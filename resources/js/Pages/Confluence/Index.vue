<template>
    <Head title="Confluence Calculator" />

    <div :class="['h-[calc(100vh-6rem)] p-2 sm:p-3', getThemeClass('background')]">
        <div class="max-w-full mx-auto h-full flex flex-col">

            <!-- Compact Header -->
            <div class="mb-2">
                <h1 :class="['text-lg sm:text-xl lg:text-2xl font-bold', getThemeClass('textPrimary')]">
<!--                    Confluence Calculator-->
                </h1>
            </div>

            <!-- Main Layout: Fixed height with proper scrolling -->
            <div class="grid grid-cols-1 xl:grid-cols-4 gap-3 flex-1 min-h-0">

                <!-- Left Column: Score Display - Compact -->
                <div class="xl:col-span-1 order-2 xl:order-1">
                    <div class="h-full overflow-y-auto confluence-scroll">
                        <ScoreDisplay
                            :scoreData="currentScoreData"
                            :grade="currentGrade"
                            :lastUpdated="lastUpdated"
                            :isValidTrade="isValidTrade"
                            :missingRequirements="missingRequirements"
                            :hasTimefameSync="hasTimefameSync"
                            :hasRequiredAOI="hasRequiredAOI"
                            :hasStructureShift="hasStructureShift"
                            :hasEngulfing="hasEngulfing"
                            @clearAll="clearAllConfluences"
                        />

                        <!-- Compact Action Buttons -->
                        <div class="space-y-2 mt-3 p-3 bg-slate-800/30 rounded-lg">
                            <button
                                @click="saveAnalysis"
                                :class="[
                                    'w-full px-3 py-2 rounded-lg font-medium transition-all duration-200 border backdrop-blur-sm text-sm',
                                    isValidTrade
                                        ? 'bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 text-white border-blue-500/50 shadow-md'
                                        : 'bg-slate-700/50 text-slate-400 border-slate-600/30 cursor-not-allowed'
                                ]"
                                :disabled="!isValidTrade">
                                <div class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"/>
                                    </svg>
                                    <span class="text-xs">{{ isValidTrade ? 'Save Analysis' : 'Setup Required' }}</span>
                                </div>
                            </button>

                            <button
                                @click="exportToJournal"
                                :class="[
                                    'w-full px-3 py-2 rounded-lg font-medium transition-all duration-200 border backdrop-blur-sm text-sm',
                                    isValidTrade
                                        ? 'bg-gradient-to-r from-emerald-600 to-emerald-700 hover:from-emerald-700 hover:to-emerald-800 text-white border-emerald-500/50 shadow-md'
                                        : 'bg-slate-700/50 text-slate-400 border-slate-600/30 cursor-not-allowed'
                                ]"
                                :disabled="!isValidTrade">
                                <div class="flex items-center justify-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <span class="text-xs">{{ isValidTrade ? 'Export to Journal' : 'Invalid Setup' }}</span>
                                </div>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Right Column: Market Structure and Confluence Sections -->
                <div class="xl:col-span-3 order-1 xl:order-2 min-h-0 flex flex-col">

                    <!-- Market Structure Section - Compact -->
                    <div class="mb-2 flex-shrink-0">
                        <MarketStructureSection
                            :marketStructure="marketStructure"
                            :isDailyWeeklySync="isDailyWeeklySync"
                            :is4HDailySync="is4HDailySync"
                            :isAllTimefamesSync="isAllTimefamesSync"
                            @updateStructure="setMarketStructure"
                        />
                    </div>

                    <!-- Confluence Sections - Scrollable -->
                    <div class="flex-1 min-h-0">
                        <div class="h-full overflow-y-auto confluence-scroll bg-gradient-to-br from-slate-800/50 to-slate-900/50 rounded-xl border border-slate-700/50 backdrop-blur-sm">
                            <div class="p-3">
                                <ConfluenceSections
                                    :confluenceFactors="confluenceFactors"
                                    @toggleFactor="toggleFactor"
                                />
                            </div>
                        </div>
                    </div>

                </div>

            </div>

        </div>
    </div>

    <!-- Compact Export Modal -->
    <div v-if="showExportModal" class="fixed inset-0 bg-black/75 backdrop-blur-sm flex items-center justify-center z-50 p-3">
        <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-xl shadow-2xl border border-gray-700/50 max-w-2xl w-full max-h-[90vh] overflow-y-auto text-white">
            <!-- Compact Modal Header -->
            <div class="bg-gradient-to-r from-gray-800/50 to-gray-700/50 p-3 rounded-t-xl border-b border-gray-700/30">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-white">Export to Journal</h2>
                        <p class="text-sm text-gray-400">Quick export with confluence data</p>
                    </div>
                    <button @click="showExportModal = false" class="p-2 rounded-lg hover:bg-gray-700/50 transition-all duration-200 text-gray-400 hover:text-white">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Compact Modal Body -->
            <div class="p-4">
                <!-- Confluence Summary -->
                <div class="mb-4 p-3 bg-gradient-to-br from-blue-900/20 to-blue-800/10 rounded-lg border border-blue-700/30">
                    <h3 class="text-base font-semibold text-blue-300 mb-2">Analysis Summary</h3>
                    <div class="grid grid-cols-2 gap-3 text-sm">
                        <div>
                            <span class="text-gray-400 block text-xs">Symbol:</span>
                            <span class="text-white font-medium">{{ currentSymbol }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-xs">Score:</span>
                            <span class="text-white font-bold">{{ currentScore }}% ({{ currentGrade }})</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-xs">Direction:</span>
                            <span class="text-white font-medium">{{ determineOverallDirection() }}</span>
                        </div>
                        <div>
                            <span class="text-gray-400 block text-xs">Risk:</span>
                            <span class="text-white font-medium">
                                {{ currentScore >= 85 ? 'Low' : currentScore >= 70 ? 'Medium' : 'High' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Compact Trade Setup -->
                <div class="space-y-3">
                    <h3 class="text-base font-semibold text-white">Trade Setup</h3>

                    <!-- Trade Direction -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Direction</label>
                        <div class="grid grid-cols-2 gap-2">
                            <button
                                type="button"
                                class="py-2 px-3 border rounded-lg text-sm font-medium focus:outline-none transition-all duration-200"
                                :class="exportForm.direction === 'Long' ? 'bg-gradient-to-br from-green-900/30 to-green-800/20 text-green-300 border-green-700/50' : 'bg-gray-800/50 text-gray-300 border-gray-700/50 hover:bg-gray-700/50'"
                                @click="exportForm.direction = 'Long'"
                            >
                                Long
                            </button>
                            <button
                                type="button"
                                class="py-2 px-3 border rounded-lg text-sm font-medium focus:outline-none transition-all duration-200"
                                :class="exportForm.direction === 'Short' ? 'bg-gradient-to-br from-red-900/30 to-red-800/20 text-red-300 border-red-700/50' : 'bg-gray-800/50 text-gray-300 border-gray-700/50 hover:bg-gray-700/50'"
                                @click="exportForm.direction = 'Short'"
                            >
                                Short
                            </button>
                        </div>
                    </div>

                    <!-- Entry Price and Volume -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Entry Price</label>
                            <input
                                type="number"
                                step="0.00001"
                                v-model="exportForm.entry_price"
                                class="block w-full py-2 px-3 rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 text-sm backdrop-blur-sm transition-all duration-200"
                                placeholder="1.23456"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Volume</label>
                            <input
                                type="number"
                                step="0.01"
                                v-model="exportForm.quantity"
                                class="block w-full py-2 px-3 rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 text-sm backdrop-blur-sm transition-all duration-200"
                                placeholder="1.00"
                            />
                        </div>
                    </div>

                    <!-- Stop Loss and Take Profit -->
                    <div class="grid grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Stop Loss</label>
                            <input
                                type="number"
                                step="0.00001"
                                v-model="exportForm.stop_loss"
                                class="block w-full py-2 px-3 rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 text-sm backdrop-blur-sm transition-all duration-200"
                            />
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-300 mb-1">Take Profit</label>
                            <input
                                type="number"
                                step="0.00001"
                                v-model="exportForm.take_profit"
                                class="block w-full py-2 px-3 rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 text-sm backdrop-blur-sm transition-all duration-200"
                            />
                        </div>
                    </div>

                    <!-- Additional Notes -->
                    <div>
                        <label class="block text-sm font-medium text-gray-300 mb-1">Additional Notes</label>
                        <textarea
                            rows="3"
                            v-model="exportForm.notes"
                            class="block w-full py-2 px-3 rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-1 focus:ring-blue-500/20 text-sm backdrop-blur-sm transition-all duration-200 resize-none"
                            placeholder="Any additional notes for this trade..."
                        ></textarea>
                    </div>
                </div>
            </div>

            <!-- Compact Modal Footer -->
            <div class="flex justify-between items-center px-4 py-3 bg-gradient-to-r from-gray-900/50 to-gray-800/50 border-t border-gray-700/30 rounded-b-xl">
                <button
                    type="button"
                    class="py-2 px-4 border border-gray-700/50 shadow-sm text-sm font-medium rounded-lg text-gray-300 bg-gray-800/50 hover:bg-gray-700/50 focus:outline-none transition-all duration-200"
                    @click="showExportModal = false"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    class="py-2 px-6 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:outline-none transition-all duration-200"
                    @click="confirmExportToJournal"
                >
                    Export to Journal
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, computed, watch, reactive} from 'vue';
import {Head} from '@inertiajs/vue3';
import {useTheme} from '@/composables/useTheme';
import MainLayout from "@/Layouts/MainLayout.vue";
import ScoreDisplay from '@/Components/ScoreDisplay.vue';
import MarketStructureSection from '@/Components/MarketStructureSection.vue';
import ConfluenceSections from '@/Components/ConfluenceSections.vue';

defineOptions({
    layout: MainLayout
});

const {isDark, getThemeClass} = useTheme();

// State
const currentSymbol = ref('GBPJPY');
const showExportModal = ref(false);

const exportForm = reactive({
    direction: 'Long',
    entry_price: null,
    quantity: null,
    stop_loss: null,
    take_profit: null,
    notes: ''
});

const marketStructure = ref({
    Weekly: null,
    Daily: null,
    '4H': null
});

const confluenceFactors = ref({
    // Weekly factors - Mandatory AOI when Weekly is trending
    weeklyAOI: false,
    weeklyEMA: false,
    weeklyCandlestickAOI: false,
    weeklyStructureRejection: false,
    weeklyPsychological: false,
    weeklyPattern: false,

    // Daily factors - Mandatory AOI when Daily is trending
    dailyAOI: false,
    dailyEMA: false,
    dailyCandlestickAOI: false,
    dailyStructureRejection: false,
    dailyPsychological: false,
    dailyPattern: false,

    // 4H factors - Mandatory AOI when 4H is trending
    h4AOI: false,
    h4EMA: false,
    h4CandlestickAOI: false,
    h4StructureRejection: false,
    h4Psychological: false,
    h4Pattern: false,

    // 1H factors - Additional confluence
    h1AOI: false,
    h1EMA: false,
    h1CandlestickAOI: false,
    h1StructureRejection: false,
    h1Pattern: false,

    // Entry factors - MANDATORY
    entryStructureShift: false,
    entryEngulfing: false,
});

// Computed properties for timeframe sync
const isDailyWeeklySync = computed(() => {
    return marketStructure.value.Daily && marketStructure.value.Weekly &&
        marketStructure.value.Daily === marketStructure.value.Weekly;
});

const is4HDailySync = computed(() => {
    return marketStructure.value['4H'] && marketStructure.value.Daily &&
        marketStructure.value['4H'] === marketStructure.value.Daily;
});

const isAllTimefamesSync = computed(() => {
    return marketStructure.value.Weekly && marketStructure.value.Daily && marketStructure.value['4H'] &&
        marketStructure.value.Weekly === marketStructure.value.Daily &&
        marketStructure.value.Daily === marketStructure.value['4H'];
});

// Check if has minimum timeframe sync (mandatory requirement)
const hasTimefameSync = computed(() => {
    return isDailyWeeklySync.value || is4HDailySync.value || isAllTimefamesSync.value;
});

// Check if has required AOI on trending timeframes (mandatory requirement)
const hasRequiredAOI = computed(() => {
    if (isAllTimefamesSync.value) {
        return confluenceFactors.value.weeklyAOI ||
            confluenceFactors.value.dailyAOI ||
            confluenceFactors.value.h4AOI;
    } else if (isDailyWeeklySync.value) {
        return confluenceFactors.value.weeklyAOI || confluenceFactors.value.dailyAOI;
    } else if (is4HDailySync.value) {
        return confluenceFactors.value.dailyAOI || confluenceFactors.value.h4AOI;
    }
    return false;
});

// Check mandatory entry requirements
const hasStructureShift = computed(() => confluenceFactors.value.entryStructureShift);
const hasEngulfing = computed(() => confluenceFactors.value.entryEngulfing);

// Updated scoring logic based on trading plan
const currentScoreData = computed(() => {
    let score = 0;
    let hasMinimumRequirements = true;
    let missingRequirements = [];

    // MANDATORY REQUIREMENTS CHECK
    if (!hasTimefameSync.value) {
        hasMinimumRequirements = false;
        missingRequirements.push("Minimum 2 consecutive timeframes must be in sync");
    }

    if (!hasRequiredAOI.value) {
        hasMinimumRequirements = false;
        if (isAllTimefamesSync.value) {
            missingRequirements.push("AOI required on at least one trending timeframe (Weekly, Daily, or 4H)");
        } else if (isDailyWeeklySync.value) {
            missingRequirements.push("AOI required on at least one trending timeframe (Weekly or Daily)");
        } else if (is4HDailySync.value) {
            missingRequirements.push("AOI required on at least one trending timeframe (Daily or 4H)");
        }
    }

    if (!hasStructureShift.value) {
        hasMinimumRequirements = false;
        missingRequirements.push("Shift of Structure on lower timeframe required");
    }

    if (!hasEngulfing.value) {
        hasMinimumRequirements = false;
        missingRequirements.push("Engulfing candlestick pattern required");
    }

    // If missing ANY mandatory requirements, score is 0
    if (!hasMinimumRequirements) {
        return {
            score: 0,
            missingRequirements: missingRequirements,
            hasMinimumRequirements: false
        };
    }

    // BASE SCORE: If all mandatory requirements are met, start with 70%
    score = 70;

    // TIMEFRAME SYNC BONUSES
    if (isAllTimefamesSync.value) {
        score += 15;
    } else if (isDailyWeeklySync.value || is4HDailySync.value) {
        score += 10;
    }

    // ADDITIONAL CONFLUENCE BONUSES
    const bonusFactors = {
        weeklyEMA: 3, dailyEMA: 3, h4EMA: 3, h1EMA: 3,
        weeklyCandlestickAOI: 5, dailyCandlestickAOI: 5, h4CandlestickAOI: 5, h1CandlestickAOI: 4,
        weeklyStructureRejection: 4, dailyStructureRejection: 4, h4StructureRejection: 4, h1StructureRejection: 4,
        weeklyPsychological: 3, dailyPsychological: 3, h4Psychological: 3,
        weeklyPattern: 4, dailyPattern: 4, h4Pattern: 4, h1Pattern: 4,
        h1AOI: 3
    };

    Object.entries(bonusFactors).forEach(([key, points]) => {
        if (confluenceFactors.value[key]) {
            score += points;
        }
    });

    return {
        score: Math.min(100, Math.round(score)),
        missingRequirements: [],
        hasMinimumRequirements: true
    };
});

// Current score for display
const currentScore = computed(() => currentScoreData.value.score);

// Updated grade calculation
const currentGrade = computed(() => {
    if (!currentScoreData.value.hasMinimumRequirements) return 'NO TRADE';
    const score = currentScoreData.value.score;
    if (score >= 95) return 'A+';
    if (score >= 90) return 'A';
    if (score >= 85) return 'B+';
    if (score >= 80) return 'B';
    if (score >= 75) return 'C+';
    if (score >= 70) return 'C';
    return 'D';
});

// Check if trade is valid according to trading plan
const isValidTrade = computed(() => currentScoreData.value.hasMinimumRequirements);

// Get missing requirements for display
const missingRequirements = computed(() => currentScoreData.value.missingRequirements || []);

const lastUpdated = computed(() => {
    return new Date().toLocaleDateString() + ', ' + new Date().toLocaleTimeString();
});

// Methods
const setMarketStructure = (timeframe, direction) => {
    marketStructure.value[timeframe] = marketStructure.value[timeframe] === direction ? null : direction;
};

const toggleFactor = (factor) => {
    confluenceFactors.value[factor] = !confluenceFactors.value[factor];
};

const clearAllConfluences = () => {
    Object.keys(confluenceFactors.value).forEach(key => {
        confluenceFactors.value[key] = false;
    });
    Object.keys(marketStructure.value).forEach(key => {
        marketStructure.value[key] = null;
    });
};

const determineOverallDirection = () => {
    const directions = Object.values(marketStructure.value).filter(d => d);
    if (directions.length === 0) return 'neutral';
    const bullishCount = directions.filter(d => d === 'Bullish').length;
    const bearishCount = directions.filter(d => d === 'Bearish').length;
    if (bullishCount > bearishCount) return 'bullish';
    if (bearishCount > bullishCount) return 'bearish';
    return 'neutral';
};

const generateConfluenceNotes = () => {
    let notes = `🎯 CONFLUENCE ANALYSIS TRADE\n\n`;
    notes += `📊 Score: ${currentScore.value}% (${currentGrade.value})\n`;
    notes += `🔄 Market Structure:\n`;

    Object.entries(marketStructure.value).forEach(([timeframe, direction]) => {
        if (direction) {
            notes += `  • ${timeframe}: ${direction}\n`;
        }
    });

    notes += `\n⚡ Risk Level: ${currentScore.value >= 85 ? 'Low' : currentScore.value >= 70 ? 'Medium' : 'High'}\n`;
    notes += `📈 Overall Direction: ${determineOverallDirection()}\n\n`;
    notes += `✅ ACTIVE CONFLUENCE FACTORS:\n`;

    Object.entries(confluenceFactors.value).forEach(([factor, value]) => {
        if (value) {
            const factorName = factor.replace(/([A-Z])/g, ' $1')
                .replace(/^./, str => str.toUpperCase())
                .replace(/_/g, ' ');
            notes += `• ${factorName}\n`;
        }
    });

    return notes;
};

const saveAnalysis = async () => {
    if (!isValidTrade.value) {
        alert('Cannot save analysis - setup does not meet trading plan requirements!');
        return;
    }

    try {
        const analysisData = {
            analysis: {
                symbol: currentSymbol.value,
                market_structure: marketStructure.value,
                confluence_factors: confluenceFactors.value,
                confidence_score: currentScore.value,
                grade: currentGrade.value,
                is_valid_trade: isValidTrade.value,
                missing_requirements: missingRequirements.value,
                timeframe_sync: hasTimefameSync.value,
                required_aoi: hasRequiredAOI.value,
                structure_shift: hasStructureShift.value,
                engulfing_pattern: hasEngulfing.value,
                overall_direction: determineOverallDirection(),
                risk_level: currentScore.value >= 85 ? 'low' : currentScore.value >= 70 ? 'medium' : 'high',
                analysis_date: new Date().toISOString(),
                status: 'saved'
            }
        };

        const response = await fetch('/confluence/save-analysis', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
            },
            body: JSON.stringify(analysisData)
        });

        const result = await response.json();

        if (result.success) {
            alert('✅ Analysis saved successfully!');
        } else {
            alert('❌ Failed to save analysis: ' + (result.message || 'Unknown error'));
        }
    } catch (error) {
        console.error('Save analysis error:', error);
        alert('❌ Failed to save analysis. Please try again.');
    }
};

const exportToJournal = () => {
    if (!isValidTrade.value) {
        alert('Cannot export invalid setup - complete trading plan requirements first!');
        return;
    }
    showExportModal.value = true;
};

const confirmExportToJournal = () => {
    try {
        const confluenceData = {
            confluence_analysis: 'true',
            symbol: currentSymbol.value,
            score: currentScore.value.toString(),
            grade: currentGrade.value,
            direction: determineOverallDirection(),
            risk_level: currentScore.value >= 85 ? 'low' : currentScore.value >= 70 ? 'medium' : 'high',
            market_structure: JSON.stringify(marketStructure.value),
            confluence_factors: JSON.stringify(confluenceFactors.value),
            notes_prefix: encodeURIComponent(generateConfluenceNotes()),
            timeframe_sync: hasTimefameSync.value.toString(),
            required_aoi: hasRequiredAOI.value.toString(),
            structure_shift: hasStructureShift.value.toString(),
            engulfing_pattern: hasEngulfing.value.toString(),
            ...exportForm
        };

        const params = new URLSearchParams(confluenceData);
        window.location.href = `/journal?${params.toString()}`;
        showExportModal.value = false;

    } catch (error) {
        console.error('Export error:', error);
        alert('❌ Failed to prepare export data. Please try again.');
    }
};
</script>

<style scoped>
.confluence-scroll {
    scrollbar-width: thin;
    scrollbar-color: rgba(107, 114, 128, 0.5) rgba(31, 41, 55, 0.2);
}

.confluence-scroll::-webkit-scrollbar {
    width: 6px;
}

.confluence-scroll::-webkit-scrollbar-track {
    background: rgba(31, 41, 55, 0.2);
    border-radius: 3px;
}

.confluence-scroll::-webkit-scrollbar-thumb {
    background: rgba(107, 114, 128, 0.5);
    border-radius: 3px;
}

.confluence-scroll::-webkit-scrollbar-thumb:hover {
    background: rgba(107, 114, 128, 0.7);
}

/* Enhanced transitions */
.transition-all {
    transition: all 0.2s ease;
}

/* Button hover effects */
button:hover {
    transform: translateY(-1px);
}

button:active {
    transform: translateY(0);
}

/* Form field focus effects */
input:focus, textarea:focus, select:focus {
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
}

/* Modal animations */
.modal-enter-active, .modal-leave-active {
    transition: all 0.3s ease;
}

.modal-enter-from, .modal-leave-to {
    opacity: 0;
    transform: scale(0.9);
}

/* Responsive design improvements */
@media (max-width: 640px) {
    .h-\[calc\(100vh-6rem\)\] {
        height: calc(100vh - 4rem);
    }
}

@media (min-width: 1280px) {
    .xl\:col-span-1 {
        min-width: 280px;
        max-width: 320px;
    }
}

/* Loading states */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Accessibility improvements */
@media (prefers-reduced-motion: reduce) {
    * {
        animation-duration: 0.01ms !important;
        animation-iteration-count: 1 !important;
        transition-duration: 0.01ms !important;
    }
}

/* High contrast mode support */
@media (prefers-contrast: high) {
    .border-slate-700\/50 {
        border-color: rgba(55, 65, 81, 0.8);
    }

    .bg-slate-800\/50 {
        background-color: rgba(30, 41, 59, 0.8);
    }
}
</style>
