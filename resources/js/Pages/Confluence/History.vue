<template>
    <Head title="Confluence History" />

    <div :class="['min-h-screen p-4', getThemeClass('mainBg')]">
        <div class="max-w-7xl mx-auto">
            <!-- Header -->
            <div class="mb-6 flex justify-between items-center">
                <div>
                    <h1 :class="['text-3xl font-bold mb-2', getThemeClass('textPrimary')]">
                        Confluence Analysis History
                    </h1>
                    <p :class="['text-lg', getThemeClass('textSecondary')]">
                        Review your past confluence calculations and insights
                    </p>
                </div>
                <Link
                    href="/confluence"
                    :class="['px-4 py-2 rounded-lg font-medium transition-all duration-200', getThemeClass('primaryButton')]"
                >
                    <svg class="w-4 h-4 inline mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    New Analysis
                </Link>
            </div>

            <!-- Filters -->
            <div :class="['rounded-2xl shadow-2xl border p-4 mb-6', getThemeClass('card')]">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textPrimary')]">Symbol</label>
                        <input
                            v-model="filters.symbol"
                            type="text"
                            placeholder="Filter by symbol..."
                            :class="['w-full px-3 py-2 rounded-lg', getThemeClass('input')]"
                        />
                    </div>
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textPrimary')]">Direction</label>
                        <select
                            v-model="filters.direction"
                            :class="['w-full px-3 py-2 rounded-lg', getThemeClass('input')]"
                        >
                            <option value="">All Directions</option>
                            <option value="bullish">Bullish</option>
                            <option value="bearish">Bearish</option>
                            <option value="neutral">Neutral</option>
                        </select>
                    </div>
                    <div>
                        <label :class="['block text-sm font-medium mb-2', getThemeClass('textPrimary')]">Confidence Level</label>
                        <select
                            v-model="filters.confidence"
                            :class="['w-full px-3 py-2 rounded-lg', getThemeClass('input')]"
                        >
                            <option value="">All Levels</option>
                            <option value="strong">Strong (70%+)</option>
                            <option value="moderate">Moderate (50-69%)</option>
                            <option value="weak">Weak (<50%)</option>
                        </select>
                    </div>
                    <div class="flex items-end">
                        <button
                            @click="clearFilters"
                            :class="['px-4 py-2 rounded-lg font-medium transition-all duration-200', getThemeClass('secondaryButton')]"
                        >
                            Clear Filters
                        </button>
                    </div>
                </div>
            </div>

            <!-- Analysis Grid -->
            <div v-if="filteredAnalyses.length > 0" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div
                    v-for="analysis in filteredAnalyses"
                    :key="analysis.id"
                    :class="['rounded-2xl shadow-lg border p-6 hover:shadow-xl transition-all duration-300 cursor-pointer', getThemeClass('card')]"
                    @click="viewAnalysis(analysis)"
                >
                    <!-- Header -->
                    <div class="flex justify-between items-start mb-4">
                        <div>
                            <h3 :class="['text-xl font-bold', getThemeClass('textPrimary')]">{{ analysis.symbol }}</h3>
                            <p :class="['text-sm', getThemeClass('textSecondary')]">{{ analysis.timeframe }} • {{ formatDate(analysis.created_at) }}</p>
                        </div>
                        <div class="flex items-center space-x-2">
                            <!-- Confidence Score -->
                            <div :class="[
                                'px-3 py-1 rounded-full text-sm font-bold',
                                getConfidenceClass(analysis.confidence_score, analysis.direction)
                            ]">
                                {{ analysis.confidence_score }}%
                            </div>
                            <!-- Delete Button -->
                            <button
                                @click.stop="deleteAnalysis(analysis.id)"
                                class="p-1 text-red-500 hover:bg-red-50 rounded transition-all duration-200"
                            >
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                            </button>
                        </div>
                    </div>

                    <!-- Direction Indicator -->
                    <div class="mb-4">
                        <div :class="[
                            'inline-flex items-center px-3 py-1 rounded-full text-sm font-medium',
                            analysis.direction === 'bullish' ? (isDark ? 'bg-green-900/30 text-green-400' : 'bg-green-100 text-green-700') :
                            analysis.direction === 'bearish' ? (isDark ? 'bg-red-900/30 text-red-400' : 'bg-red-100 text-red-700') :
                            (isDark ? 'bg-gray-700 text-gray-300' : 'bg-gray-100 text-gray-700')
                        ]">
                            <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path v-if="analysis.direction === 'bullish'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                <path v-else-if="analysis.direction === 'bearish'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                                <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14"></path>
                            </svg>
                            {{ analysis.direction.toUpperCase() }}
                        </div>
                    </div>

                    <!-- Factor Summary -->
                    <div class="mb-4">
                        <h4 :class="['text-sm font-semibold mb-2', getThemeClass('textPrimary')]">
                            Factors ({{ analysis.factors?.length || 0 }})
                        </h4>
                        <div class="space-y-1">
                            <div
                                v-for="(factor, index) in (analysis.factors || []).slice(0, 3)"
                                :key="index"
                                class="flex justify-between items-center text-xs"
                            >
                                <span :class="getThemeClass('textSecondary')">{{ factor.name }}</span>
                                <span :class="[
                                    'font-medium',
                                    factor.status === 'bullish' ? 'text-green-600' :
                                    factor.status === 'bearish' ? 'text-red-600' :
                                    'text-gray-600'
                                ]">
                                    {{ factor.status }}
                                </span>
                            </div>
                            <div v-if="(analysis.factors?.length || 0) > 3" :class="['text-xs', getThemeClass('textMuted')]">
                                +{{ (analysis.factors?.length || 0) - 3 }} more factors
                            </div>
                        </div>
                    </div>

                    <!-- Notes Preview -->
                    <div v-if="analysis.notes" class="mb-4">
                        <h4 :class="['text-sm font-semibold mb-1', getThemeClass('textPrimary')]">Notes</h4>
                        <p :class="['text-xs line-clamp-2', getThemeClass('textSecondary')]">
                            {{ analysis.notes }}
                        </p>
                    </div>

                    <!-- Footer -->
                    <div class="flex justify-between items-center pt-4 border-t border-gray-200">
                        <span :class="['text-xs', getThemeClass('textMuted')]">
                            {{ formatTimeAgo(analysis.created_at) }}
                        </span>
                        <span :class="['text-xs font-medium', getThemeClass('textAccent')]">
                            View Details →
                        </span>
                    </div>
                </div>
            </div>

            <!-- Empty State -->
            <div v-else :class="['text-center py-16', getThemeClass('card'), 'rounded-2xl']">
                <svg class="w-16 h-16 mx-auto mb-4 opacity-50" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                </svg>
                <h3 :class="['text-xl font-semibold mb-2', getThemeClass('textPrimary')]">No analyses found</h3>
                <p :class="['mb-6', getThemeClass('textSecondary')]">
                    {{ Object.values(filters).some(v => v) ? 'No analyses match your current filters.' : 'Start by creating your first confluence analysis.' }}
                </p>
                <Link
                    href="/confluence"
                    :class="['inline-flex items-center px-4 py-2 rounded-lg font-medium transition-all duration-200', getThemeClass('primaryButton')]"
                >
                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Create Analysis
                </Link>
            </div>

            <!-- Pagination -->
            <div v-if="analyses.links && analyses.links.length > 3" class="mt-8">
                <nav class="flex justify-center">
                    <div class="flex space-x-1">
                        <Link
                            v-for="link in analyses.links"
                            :key="link.label"
                            :href="link.url"
                            :class="[
                                'px-3 py-2 rounded-lg text-sm font-medium transition-all duration-200',
                                link.active ?
                                    getThemeClass('primaryButton') :
                                    getThemeClass('secondaryButton'),
                                !link.url ? 'opacity-50 cursor-not-allowed' : ''
                            ]"
                            v-html="link.label"
                        />
                    </div>
                </nav>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link, router } from '@inertiajs/vue3'
import { useTheme } from '@/composables/useTheme'
import MainLayout from '@/Layouts/MainLayout.vue'
import axios from 'axios'

defineOptions({ layout: MainLayout })

const { isDark, getThemeClass } = useTheme()

const props = defineProps({
    analyses: {
        type: Object,
        required: true
    }
})

// Filters
const filters = ref({
    symbol: '',
    direction: '',
    confidence: ''
})

// Computed
const filteredAnalyses = computed(() => {
    let filtered = props.analyses.data || []

    if (filters.value.symbol) {
        filtered = filtered.filter(a =>
            a.symbol.toLowerCase().includes(filters.value.symbol.toLowerCase())
        )
    }

    if (filters.value.direction) {
        filtered = filtered.filter(a => a.direction === filters.value.direction)
    }

    if (filters.value.confidence) {
        filtered = filtered.filter(a => {
            const score = a.confidence_score
            switch (filters.value.confidence) {
                case 'strong': return score >= 70
                case 'moderate': return score >= 50 && score < 70
                case 'weak': return score < 50
                default: return true
            }
        })
    }

    return filtered
})

// Methods
const clearFilters = () => {
    filters.value = {
        symbol: '',
        direction: '',
        confidence: ''
    }
}

const viewAnalysis = (analysis) => {
    // Navigate to confluence calculator with pre-loaded data
    router.get('/confluence', {
        load: analysis.id
    })
}

const deleteAnalysis = async (id) => {
    if (!confirm('Are you sure you want to delete this analysis?')) return

    try {
        await axios.delete(`/confluence/${id}`)
        // Refresh the page or remove from list
        router.reload()
    } catch (error) {
        console.error('Error deleting analysis:', error)
    }
}

const getConfidenceClass = (score, direction) => {
    if (score >= 70) {
        if (direction === 'bullish') return 'bg-green-100 text-green-800'
        if (direction === 'bearish') return 'bg-red-100 text-red-800'
        return isDark.value ? 'bg-gray-700 text-gray-100' : 'bg-gray-100 text-gray-800'
    } else if (score >= 50) {
        if (direction === 'bullish') return 'bg-green-50 text-green-700'
        if (direction === 'bearish') return 'bg-red-50 text-red-700'
        return isDark.value ? 'bg-gray-700 text-gray-200' : 'bg-gray-50 text-gray-700'
    } else {
        return 'bg-yellow-50 text-yellow-700'
    }
}

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric',
        hour: '2-digit',
        minute: '2-digit'
    })
}

const formatTimeAgo = (dateString) => {
    const now = new Date()
    const date = new Date(dateString)
    const diffMs = now - date
    const diffMins = Math.floor(diffMs / 60000)
    const diffHours = Math.floor(diffMs / 3600000)
    const diffDays = Math.floor(diffMs / 86400000)

    if (diffMins < 60) return `${diffMins}m ago`
    if (diffHours < 24) return `${diffHours}h ago`
    if (diffDays < 7) return `${diffDays}d ago`
    return formatDate(dateString)
}
</script>

<style scoped>
.line-clamp-2 {
    display: -webkit-box;
    -webkit-line-clamp: 2;
    -webkit-box-orient: vertical;
    overflow: hidden;
}
</style>
