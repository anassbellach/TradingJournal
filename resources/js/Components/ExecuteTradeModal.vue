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
                            📊 Journal Trade
                        </h3>
                        <p :class="['text-sm', getThemeClass('textSecondary')]">
                            Add this trade to your journal with confluence data
                        </p>
                    </div>
                    <button @click="$emit('close')"
                            :class="['p-2 rounded-lg hover:bg-gray-100', getThemeClass('textSecondary')]">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Confluence Summary -->
                <div v-if="confluenceData"
                     :class="['p-4 rounded-lg mb-6 border-l-4', getConfidenceBorderColor(confluenceData.confidence_score), getThemeClass('cardLight')]">
                    <h4 :class="['font-semibold mb-2', getThemeClass('textPrimary')]">Confluence Analysis</h4>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span :class="getThemeClass('textSecondary')">Symbol:</span>
                            <span :class="['font-medium ml-2', getThemeClass('textPrimary')]">
                                {{ confluenceData.symbol }}
                            </span>
                        </div>
                        <div>
                            <span :class="getThemeClass('textSecondary')">Direction:</span>
                            <span :class="['font-medium ml-2', confluenceData.direction === 'bullish' ? 'text-green-500' : 'text-red-500']">
                                {{ confluenceData.direction.toUpperCase() }}
                            </span>
                        </div>
                        <div>
                            <span :class="getThemeClass('textSecondary')">Confidence:</span>
                            <span :class="['font-medium ml-2', getConfidenceColor(confluenceData.confidence_score)]">
                                {{ confluenceData.confidence_score }}%
                            </span>
                        </div>
                        <div v-if="confluenceData.quality_score">
                            <span :class="getThemeClass('textSecondary')">Quality:</span>
                            <span :class="['font-medium ml-2', getThemeClass('textPrimary')]">
                                {{ confluenceData.quality_score }}/10
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Trade Entry Form -->
                <form @submit.prevent="saveTrade" class="space-y-4">
                    <!-- Basic Trade Information -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                                Trade Date & Time
                            </label>
                            <input v-model="tradeForm.trade_date"
                                   type="datetime-local"
                                   required
                                   :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                        </div>

                        <div>
                            <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                                Trade Type
                            </label>
                            <select v-model="tradeForm.type"
                                    required
                                    :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                                <option value="BUY">Buy (Long)</option>
                                <option value="SELL">Sell (Short)</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                                Volume/Lot Size
                            </label>
                            <input v-model.number="tradeForm.volume"
                                   type="number"
                                   step="0.01"
                                   min="0.01"
                                   placeholder="0.10"
                                   required
                                   :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                        </div>

                        <div>
                            <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                                Profit/Loss ($)
                            </label>
                            <input v-model.number="tradeForm.profit"
                                   type="number"
                                   step="0.01"
                                   placeholder="150.00"
                                   required
                                   :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                        </div>
                    </div>

                    <!-- Optional Fields -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div>
                            <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                                Pips (Optional)
                            </label>
                            <input v-model.number="tradeForm.pips"
                                   type="number"
                                   step="0.1"
                                   placeholder="25.5"
                                   :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                        </div>

                        <div>
                            <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                                Commissions ($)
                            </label>
                            <input v-model.number="tradeForm.commissions"
                                   type="number"
                                   step="0.01"
                                   placeholder="-7.50"
                                   :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                        </div>

                        <div>
                            <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                                Swap ($)
                            </label>
                            <input v-model.number="tradeForm.swap"
                                   type="number"
                                   step="0.01"
                                   placeholder="-2.30"
                                   :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                        </div>
                    </div>

                    <!-- Duration -->
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                            Duration (seconds) - Optional
                        </label>
                        <input v-model.number="tradeForm.duration_seconds"
                               type="number"
                               placeholder="3600"
                               :class="['w-full p-3 rounded-lg border', getThemeClass('input')]">
                        <p :class="['text-xs mt-1', getThemeClass('textMuted')]">
                            Example: 3600 = 1 hour, 1800 = 30 minutes
                        </p>
                    </div>

                    <!-- Trade Notes -->
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textSecondary')]">
                            Trade Notes (Optional)
                        </label>
                        <textarea v-model="tradeForm.notes"
                                  :class="['w-full p-3 rounded-lg border h-20', getThemeClass('input')]"
                                  placeholder="Market conditions, entry/exit reasons, lessons learned..."></textarea>
                    </div>

                    <!-- Performance Preview -->
                    <div v-if="tradeForm.profit !== null && tradeForm.profit !== ''"
                         :class="['p-4 rounded-lg border', getThemeClass('cardLight')]">
                        <h5 :class="['font-semibold mb-2', getThemeClass('textPrimary')]">Trade Summary</h5>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span :class="getThemeClass('textSecondary')">P&L:</span>
                                <span :class="['font-bold ml-2', tradeForm.profit >= 0 ? 'text-green-600' : 'text-red-600']">
                                    {{ tradeForm.profit >= 0 ? '+' : '' }}${{ tradeForm.profit }}
                                </span>
                            </div>
                            <div>
                                <span :class="getThemeClass('textSecondary')">Type:</span>
                                <span :class="['font-medium ml-2', getThemeClass('textPrimary')]">
                                    {{ tradeForm.type }}
                                </span>
                            </div>
                            <div>
                                <span :class="getThemeClass('textSecondary')">Volume:</span>
                                <span :class="['font-medium ml-2', getThemeClass('textPrimary')]">
                                    {{ tradeForm.volume }} lots
                                </span>
                            </div>
                            <div v-if="tradeForm.pips">
                                <span :class="getThemeClass('textSecondary')">Pips:</span>
                                <span :class="['font-medium ml-2', tradeForm.pips >= 0 ? 'text-green-600' : 'text-red-600']">
                                    {{ tradeForm.pips >= 0 ? '+' : '' }}{{ tradeForm.pips }}
                                </span>
                            </div>
                        </div>
                    </div>

                    <!-- Confluence Prediction Accuracy -->
                    <div v-if="confluenceData && tradeForm.profit !== null && tradeForm.profit !== ''"
                         :class="['p-4 rounded-lg border', getThemeClass('cardLight')]">
                        <h5 :class="['font-semibold mb-2', getThemeClass('textPrimary')]">Confluence Prediction</h5>
                        <div class="flex justify-between items-center">
                            <span :class="getThemeClass('textSecondary')">
                                Predicted {{ confluenceData.direction }} with {{ confluenceData.confidence_score }}% confidence
                            </span>
                            <span :class="['px-3 py-1 rounded text-sm font-medium', getPredictionAccuracyColor()]">
                                {{ getPredictionAccuracy() }}
                            </span>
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
                                :disabled="!canSubmit || loading"
                                :class="['flex-1 py-3 rounded-lg font-medium', getThemeClass('primaryButton'),
                                       (!canSubmit || loading) && 'opacity-50 cursor-not-allowed']">
                            {{ loading ? 'Saving...' : 'Save Trade' }}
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
import axios from 'axios';

const props = defineProps({
    show: Boolean,
    confluenceData: Object
});

const emit = defineEmits(['close', 'trade-saved']);

const { getThemeClass } = useTheme();

// Form data
const tradeForm = ref({
    trade_date: new Date().toISOString().slice(0, 16),
    symbol: '',
    type: 'BUY',
    volume: 0.10,
    profit: null,
    pips: null,
    commissions: null,
    swap: null,
    duration_seconds: null,
    notes: ''
});

const loading = ref(false);

// Initialize form with confluence data
watch(() => props.confluenceData, (data) => {
    if (data) {
        tradeForm.value.symbol = data.symbol;
        tradeForm.value.type = data.direction === 'bullish' ? 'BUY' : 'SELL';

        // Pre-fill notes with confluence info if no existing notes
        if (!tradeForm.value.notes && data.notes) {
            tradeForm.value.notes = `Confluence Analysis: ${data.confidence_score}% confidence. ${data.notes}`;
        }
    }
}, { immediate: true });

// Computed properties
const canSubmit = computed(() => {
    return tradeForm.value.symbol &&
        tradeForm.value.type &&
        tradeForm.value.volume > 0 &&
        tradeForm.value.profit !== null &&
        tradeForm.value.profit !== '';
});

// Methods
const saveTrade = async () => {
    if (!canSubmit.value) return;

    loading.value = true;

    try {
        const tradeData = {
            ...tradeForm.value,
            // Link to confluence analysis if available
            confluence_analysis_id: props.confluenceData?.analysis_id || null
        };

        const response = await axios.post('/trades', tradeData);

        emit('trade-saved', response.data.trade);

    } catch (error) {
        console.error('Failed to save trade:', error);

        let errorMessage = 'Failed to save trade. ';
        if (error.response && error.response.data) {
            if (error.response.data.errors) {
                const errorMessages = Object.values(error.response.data.errors).flat();
                errorMessage += errorMessages.join(' ');
            } else {
                errorMessage += error.response.data.message || 'Please try again.';
            }
        } else {
            errorMessage += 'Please check your connection and try again.';
        }

        alert(errorMessage);
    } finally {
        loading.value = false;
    }
};

const getPredictionAccuracy = () => {
    if (!props.confluenceData || tradeForm.value.profit === null || tradeForm.value.profit === '') {
        return 'Pending';
    }

    const predicted = props.confluenceData.direction;
    const actual = tradeForm.value.profit >= 0 ? 'bullish' : 'bearish';

    return predicted === actual ? 'Correct' : 'Incorrect';
};

const getPredictionAccuracyColor = () => {
    const accuracy = getPredictionAccuracy();

    switch (accuracy) {
        case 'Correct':
            return 'bg-green-100 text-green-800';
        case 'Incorrect':
            return 'bg-red-100 text-red-800';
        default:
            return 'bg-gray-100 text-gray-800';
    }
};

// Utility functions
const getConfidenceColor = (confidence) => {
    if (confidence >= 80) return 'text-green-600';
    if (confidence >= 60) return 'text-blue-600';
    if (confidence >= 40) return 'text-yellow-600';
    return 'text-red-600';
};

const getConfidenceBorderColor = (confidence) => {
    if (confidence >= 80) return 'border-green-500';
    if (confidence >= 60) return 'border-blue-500';
    if (confidence >= 40) return 'border-yellow-500';
    return 'border-red-500';
};
</script>
