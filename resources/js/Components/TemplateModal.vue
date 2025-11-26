<template>
    <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
                 @click="$emit('close')"></div>

            <!-- Modal -->
            <div :class="['relative w-full max-w-2xl p-6 rounded-2xl shadow-2xl', getThemeClass('card')]">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 :class="['text-2xl font-bold', getThemeClass('textPrimary')]">
                            {{ isEditing ? '✏️ Edit Template' : '📝 Create Template' }}
                        </h3>
                        <p :class="['text-sm', getThemeClass('textSecondary')]">
                            {{ isEditing ? 'Update your trading plan template' : 'Create a reusable confluence checklist for your trading plan' }}
                        </p>
                    </div>
                    <button @click="$emit('close')"
                            :class="['p-2 rounded-lg hover:bg-gray-100', getThemeClass('textSecondary')]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Template Form -->
                <form @submit.prevent="saveTemplate" class="space-y-6">
                    <!-- Template Name -->
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                            Template Name *
                        </label>
                        <input v-model="templateForm.name"
                               type="text"
                               required
                               placeholder="e.g., Swing Trading Setup, Scalping Plan, Breakout Strategy"
                               :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                    </div>

                    <!-- Template Description -->
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                            Description (Optional)
                        </label>
                        <textarea v-model="templateForm.description"
                                  :class="['w-full p-3 rounded-lg border h-20', getThemeClass('input')]"
                                  placeholder="Describe when and how to use this template..."></textarea>
                    </div>

                    <!-- Confluence Factors -->
                    <div>
                        <div class="flex justify-between items-center mb-4">
                            <label :class="['text-sm font-medium', getThemeClass('textSecondary')]">
                                Confluence Factors *
                            </label>
                            <button type="button"
                                    @click="addFactor"
                                    :class="['px-3 py-1 rounded text-sm font-medium', getThemeClass('primaryButton')]">
                                ➕ Add Factor
                            </button>
                        </div>

                        <div v-if="templateForm.confluences.length === 0"
                             :class="['text-center py-8 border-2 border-dashed rounded-lg', getThemeClass('border')]">
                            <p :class="['text-sm', getThemeClass('textMuted')]">
                                No factors added yet. Click "Add Factor" to get started.
                            </p>
                        </div>

                        <div v-else class="space-y-3 max-h-60 overflow-y-auto">
                            <div v-for="(factor, index) in templateForm.confluences" :key="index"
                                 :class="['p-4 rounded-lg border', getThemeClass('cardLight')]">
                                <div class="flex items-start space-x-3">
                                    <div class="flex-1 space-y-3">
                                        <!-- Factor Name -->
                                        <div>
                                            <input v-model="factor.name"
                                                   type="text"
                                                   placeholder="Factor name (e.g., Higher Time Frame Trend)"
                                                   :class="['w-full p-2 rounded border text-sm', getThemeClass('input')]"
                                                   required>
                                        </div>

                                        <!-- Factor Description -->
                                        <div>
                                            <input v-model="factor.description"
                                                   type="text"
                                                   placeholder="Description (e.g., H4/D1 trend alignment)"
                                                   :class="['w-full p-2 rounded border text-sm', getThemeClass('input')]">
                                        </div>

                                        <!-- Points -->
                                        <div class="flex items-center space-x-2">
                                            <label class="text-sm text-gray-500">Importance:</label>
                                            <input v-model.number="factor.points"
                                                   type="number"
                                                   min="1"
                                                   max="100"
                                                   :class="['w-20 p-2 rounded border text-sm', getThemeClass('input')]"
                                                   required>
                                            <span class="text-xs text-gray-500">(1-100 based on importance)</span>
                                        </div>
                                    </div>

                                    <!-- Remove Button -->
                                    <button type="button"
                                            @click="removeFactor(index)"
                                            class="p-1 text-red-500 hover:bg-red-50 rounded">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Total Points Display -->
                        <div v-if="templateForm.confluences.length > 0"
                             :class="['mt-4 p-3 rounded-lg bg-blue-50 dark:bg-blue-900/20 border border-blue-200 dark:border-blue-800']">
                            <div class="flex justify-between items-center">
                                <span class="text-sm font-medium text-blue-800 dark:text-blue-200">
                                    Total Points:
                                </span>
                                <span class="text-lg font-bold text-blue-900 dark:text-blue-100">
                                    {{ totalPoints }}
                                </span>
                            </div>
                            <div class="text-xs text-blue-600 dark:text-blue-300 mt-1">
                                {{ templateForm.confluences.length }} factors •
                                A+ = {{ Math.round(totalPoints * 0.95) }}+ points •
                                A = {{ Math.round(totalPoints * 0.90) }}+ points
                            </div>
                        </div>
                    </div>

                    <!-- Preset Templates -->
                    <div v-if="!isEditing">
                        <label :class="['block text-sm font-medium mb-3', getThemeClass('textSecondary')]">
                            💡 Quick Start Templates
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <button type="button"
                                    @click="loadPreset('swing')"
                                    :class="['p-3 rounded-lg border text-left hover:shadow-md transition-all', getThemeClass('cardLight')]">
                                <div :class="['font-medium', getThemeClass('textPrimary')]">📈 Swing Trading</div>
                                <div :class="['text-sm', getThemeClass('textSecondary')]">8 factors, multi-timeframe</div>
                            </button>
                            <button type="button"
                                    @click="loadPreset('scalping')"
                                    :class="['p-3 rounded-lg border text-left hover:shadow-md transition-all', getThemeClass('cardLight')]">
                                <div :class="['font-medium', getThemeClass('textPrimary')]">⚡ Scalping</div>
                                <div :class="['text-sm', getThemeClass('textSecondary')]">7 factors, speed focused</div>
                            </button>
                            <button type="button"
                                    @click="loadPreset('breakout')"
                                    :class="['p-3 rounded-lg border text-left hover:shadow-md transition-all', getThemeClass('cardLight')]">
                                <div :class="['font-medium', getThemeClass('textPrimary')]">🚀 Breakout</div>
                                <div :class="['text-sm', getThemeClass('textSecondary')]">6 factors, momentum based</div>
                            </button>
                            <button type="button"
                                    @click="loadPreset('reversal')"
                                    :class="['p-3 rounded-lg border text-left hover:shadow-md transition-all', getThemeClass('cardLight')]">
                                <div :class="['font-medium', getThemeClass('textPrimary')]">🔄 Reversal</div>
                                <div :class="['text-sm', getThemeClass('textSecondary')]">9 factors, counter-trend</div>
                            </button>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4 pt-6 border-t">
                        <button type="button"
                                @click="$emit('close')"
                                :class="['flex-1 py-3 rounded-lg font-medium', getThemeClass('secondaryButton')]">
                            Cancel
                        </button>

                        <button type="submit"
                                :disabled="!canSave"
                                :class="['flex-1 py-3 rounded-lg font-medium', getThemeClass('primaryButton'),
                                       !canSave && 'opacity-50 cursor-not-allowed']">
                            {{ isEditing ? 'Update Template' : 'Create Template' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, watch } from 'vue';
import { useTheme } from '@/composables/useTheme';

const props = defineProps({
    show: Boolean,
    template: Object
});

const emit = defineEmits(['close', 'saved']);

const { getThemeClass } = useTheme();

const templateForm = ref({
    name: '',
    description: '',
    confluences: []
});

const isEditing = computed(() => !!props.template);

const totalPoints = computed(() => {
    return templateForm.value.confluences.reduce((sum, factor) => sum + (factor.points || 0), 0);
});

const canSave = computed(() => {
    return templateForm.value.name.trim() &&
        templateForm.value.confluences.length > 0 &&
        templateForm.value.confluences.every(f => f.name.trim() && f.points > 0);
});

// Watch for template prop changes
watch(() => props.template, (template) => {
    if (template) {
        templateForm.value = {
            name: template.name,
            description: template.description || '',
            confluences: [...template.confluences]
        };
    } else {
        templateForm.value = {
            name: '',
            description: '',
            confluences: []
        };
    }
}, { immediate: true });

// Methods
const addFactor = () => {
    templateForm.value.confluences.push({
        name: '',
        description: '',
        points: 50
    });
};

const removeFactor = (index) => {
    templateForm.value.confluences.splice(index, 1);
};

const loadPreset = (type) => {
    const presets = {
        swing: {
            name: 'Swing Trading Setup',
            description: 'Multi-timeframe analysis for swing trades lasting days to weeks',
            confluences: [
                { name: 'Higher Time Frame Trend', description: 'H4/D1 trend alignment', points: 80 },
                { name: 'Support/Resistance Level', description: 'Key S/R level', points: 70 },
                { name: 'RSI Divergence', description: 'Bullish/Bearish divergence', points: 60 },
                { name: 'Volume Confirmation', description: 'Above average volume', points: 50 },
                { name: 'Moving Average Confluence', description: '20/50/200 EMA alignment', points: 45 },
                { name: 'Fibonacci Level', description: '38.2%, 50%, 61.8% retracement', points: 40 },
                { name: 'Market Structure', description: 'BOS/CHoCH confirmation', points: 55 },
                { name: 'News Sentiment', description: 'Fundamental bias alignment', points: 35 }
            ]
        },
        scalping: {
            name: 'Scalping Setup',
            description: 'Fast-paced trading for quick profits on lower timeframes',
            confluences: [
                { name: '5-Minute Trend', description: 'Clear 5M trend direction', points: 70 },
                { name: '1-Minute Entry Signal', description: 'Precise 1M entry', points: 80 },
                { name: 'Support/Resistance', description: 'Intraday S/R level', points: 60 },
                { name: 'Volume Spike', description: 'Unusual volume activity', points: 45 },
                { name: 'Spread Conditions', description: 'Low spread environment', points: 35 },
                { name: 'Session Time', description: 'Active trading session', points: 30 },
                { name: 'Market Volatility', description: 'Adequate volatility', points: 25 }
            ]
        },
        breakout: {
            name: 'Breakout Setup',
            description: 'Trading momentum breakouts from consolidation patterns',
            confluences: [
                { name: 'Consolidation Pattern', description: 'Clear range/triangle/flag', points: 80 },
                { name: 'Volume Breakout', description: 'Volume expansion on break', points: 70 },
                { name: 'False Break Test', description: 'Previous false break tested', points: 60 },
                { name: 'Time of Day', description: 'High volume trading session', points: 50 },
                { name: 'ATR Expansion', description: 'Increasing volatility', points: 45 },
                { name: 'News Catalyst', description: 'Fundamental trigger present', points: 40 }
            ]
        },
        reversal: {
            name: 'Reversal Setup',
            description: 'Counter-trend trading at key reversal points',
            confluences: [
                { name: 'Overextended Move', description: 'RSI >80 or <20', points: 75 },
                { name: 'Divergence Signal', description: 'Price vs indicator divergence', points: 85 },
                { name: 'Key Level Test', description: 'Major S/R level touch', points: 80 },
                { name: 'Reversal Candlestick', description: 'Doji, hammer, shooting star', points: 50 },
                { name: 'Volume Climax', description: 'Exhaustion volume spike', points: 65 },
                { name: 'Fibonacci Extension', description: '127%, 161.8% level', points: 45 },
                { name: 'Trend Channel Break', description: 'Break of trend channel', points: 40 },
                { name: 'Time Cycle', description: 'Expected reversal time', points: 35 },
                { name: 'Sentiment Extreme', description: 'Fear/greed index extreme', points: 30 }
            ]
        }
    };

    const preset = presets[type];
    if (preset) {
        templateForm.value = { ...preset };
    }
};

const saveTemplate = () => {
    if (!canSave.value) return;

    const template = {
        ...templateForm.value,
        totalPoints: totalPoints.value,
        id: props.template?.id || null
    };

    emit('saved', template);
};
</script>
