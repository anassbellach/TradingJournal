<template>
    <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto">
        <div class="flex items-center justify-center min-h-screen px-4">
            <!-- Backdrop -->
            <div class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
                 @click="$emit('close')"></div>

            <!-- Modal -->
            <div :class="['relative w-full max-w-lg p-6 rounded-2xl shadow-2xl', getThemeClass('card')]">
                <!-- Header -->
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h3 :class="['text-2xl font-bold', getThemeClass('textPrimary')]">
                            {{ isEditing ? '✏️ Edit Factor' : '➕ Add Factor' }}
                        </h3>
                        <p :class="['text-sm', getThemeClass('textSecondary')]">
                            {{ isEditing ? 'Update confluence factor details' : 'Add a new confluence factor to your checklist' }}
                        </p>
                    </div>
                    <button @click="$emit('close')"
                            :class="['p-2 rounded-lg hover:bg-gray-100', getThemeClass('textSecondary')]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Form -->
                <form @submit.prevent="saveFactor" class="space-y-6">
                    <!-- Factor Name -->
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                            Factor Name *
                        </label>
                        <input v-model="factorForm.name"
                               type="text"
                               required
                               placeholder="e.g., Higher Time Frame Trend, Support/Resistance Level"
                               :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                    </div>

                    <!-- Description -->
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                            Description (Optional)
                        </label>
                        <textarea v-model="factorForm.description"
                                  :class="['w-full p-3 rounded-lg border h-20', getThemeClass('input')]"
                                  placeholder="Describe what this factor means and when it's present..."></textarea>
                    </div>

                    <!-- Points -->
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                            Importance (1-100) *
                        </label>
                        <div class="flex items-center space-x-4">
                            <input v-model.number="factorForm.points"
                                   type="range"
                                   min="1"
                                   max="100"
                                   class="flex-1">
                            <div :class="['text-2xl font-bold w-16 text-center', getPointsColor(factorForm.points)]">
                                {{ factorForm.points }}
                            </div>
                        </div>
                        <div class="mt-2 text-sm text-gray-500">
                            <div class="grid grid-cols-2 gap-2">
                                <div>1-25: Low importance</div>
                                <div>26-50: Medium importance</div>
                                <div>51-75: High importance</div>
                                <div>76-100: Critical importance</div>
                            </div>
                        </div>
                    </div>

                    <!-- Quick Presets -->
                    <div v-if="!isEditing">
                        <label :class="['block text-sm font-medium mb-3', getThemeClass('textSecondary')]">
                            💡 Common Factors
                        </label>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-2">
                            <button type="button"
                                    v-for="preset in commonFactors"
                                    :key="preset.name"
                                    @click="loadPreset(preset)"
                                    :class="['p-2 text-left rounded border hover:shadow-md transition-all text-sm', getThemeClass('cardLight')]">
                                <div :class="['font-medium', getThemeClass('textPrimary')]">{{ preset.name }}</div>
                                <div :class="['text-xs', getThemeClass('textSecondary')]">{{ preset.points }} points</div>
                            </button>
                        </div>
                    </div>

                    <!-- Point Weight Visualization -->
                    <div :class="['p-4 rounded-lg border', getThemeClass('cardLight')]">
                        <h4 :class="['font-semibold mb-2', getThemeClass('textPrimary')]">Factor Impact</h4>
                        <div class="space-y-2">
                            <div class="flex justify-between text-sm">
                                <span :class="getThemeClass('textSecondary')">Weight in Analysis:</span>
                                <span :class="['font-bold', getPointsColor(factorForm.points)]">
                                    {{ factorForm.points }}% importance
                                </span>
                            </div>
                            <div :class="['w-full bg-gray-200 rounded-full h-2', isDark && 'bg-gray-700']">
                                <div :class="['h-2 rounded-full transition-all duration-300', getPointsBarColor(factorForm.points)]"
                                     :style="`width: ${factorForm.points}%`"></div>
                            </div>
                        </div>
                    </div>

                    <!-- Action Buttons -->
                    <div class="flex gap-4 pt-4">
                        <button type="button"
                                @click="$emit('close')"
                                :class="['flex-1 py-3 rounded-lg font-medium', getThemeClass('secondaryButton')]">
                            Cancel
                        </button>

                        <button type="submit"
                                :disabled="!canSave"
                                :class="['flex-1 py-3 rounded-lg font-medium', getThemeClass('primaryButton'),
                                       !canSave && 'opacity-50 cursor-not-allowed']">
                            {{ isEditing ? 'Update Factor' : 'Add Factor' }}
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
    confluence: Object
});

const emit = defineEmits(['close', 'saved']);

const { isDark, getThemeClass } = useTheme();

const factorForm = ref({
    name: '',
    description: '',
    points: 50
});

const isEditing = computed(() => !!props.confluence);

const canSave = computed(() => {
    return factorForm.value.name.trim() && factorForm.value.points > 0;
});

// Common preset factors
const commonFactors = ref([
    { name: 'Higher Time Frame Trend', description: 'H4/D1 trend alignment', points: 80 },
    { name: 'Support/Resistance Level', description: 'Key S/R level touch', points: 70 },
    { name: 'RSI Divergence', description: 'Bullish/Bearish divergence', points: 60 },
    { name: 'Volume Confirmation', description: 'Above average volume', points: 50 },
    { name: 'Moving Average Confluence', description: '20/50/200 EMA alignment', points: 45 },
    { name: 'Fibonacci Level', description: 'Key Fib retracement/extension', points: 40 },
    { name: 'Market Structure', description: 'BOS/CHoCH confirmation', points: 55 },
    { name: 'News Sentiment', description: 'Fundamental bias alignment', points: 35 },
    { name: 'Candlestick Pattern', description: 'Reversal/continuation pattern', points: 30 },
    { name: 'Trend Line Break', description: 'Significant trend line break', points: 45 },
    { name: 'Session Time', description: 'Active trading session', points: 25 },
    { name: 'Economic Calendar', description: 'High impact news event', points: 65 },
    { name: 'Market Correlation', description: 'Related markets alignment', points: 35 },
    { name: 'Volatility Level', description: 'Adequate volatility for strategy', points: 20 },
    { name: 'Risk/Reward Ratio', description: 'Favorable R:R ratio', points: 50 },
    { name: 'Position Sizing', description: 'Appropriate position size', points: 40 }
]);

// Watch for confluence prop changes
watch(() => props.confluence, (confluence) => {
    if (confluence) {
        factorForm.value = {
            name: confluence.name || '',
            description: confluence.description || '',
            points: confluence.points || 50
        };
    } else {
        factorForm.value = {
            name: '',
            description: '',
            points: 50
        };
    }
}, { immediate: true });

// Methods
const loadPreset = (preset) => {
    factorForm.value = { ...preset };
};

const saveFactor = () => {
    if (!canSave.value) return;

    const factor = {
        name: factorForm.value.name.trim(),
        description: factorForm.value.description.trim(),
        points: factorForm.value.points,
        index: props.confluence?.index
    };

    emit('saved', factor);
};

// Utility functions
const getPointsColor = (points) => {
    if (points >= 76) return 'text-red-600';
    if (points >= 51) return 'text-orange-600';
    if (points >= 26) return 'text-yellow-600';
    return 'text-green-600';
};

const getPointsBarColor = (points) => {
    if (points >= 76) return 'bg-red-500';
    if (points >= 51) return 'bg-orange-500';
    if (points >= 26) return 'bg-yellow-500';
    return 'bg-green-500';
};
</script>
