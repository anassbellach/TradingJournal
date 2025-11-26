<template>
    <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto" @click.self="$emit('close')">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black opacity-50"></div>

            <!-- Modal with calendar-matching styling -->
            <div class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-2xl max-w-4xl w-full max-h-screen overflow-hidden border border-gray-700/30 text-white backdrop-blur-sm">
                <!-- Header matching calendar header style -->
                <header class="bg-gradient-to-r from-gray-800/50 to-gray-700/50 shadow-2xl flex items-center justify-between border-b border-gray-700/30 p-6 rounded-t-2xl backdrop-blur-sm">
                    <div class="flex items-center space-x-4">
                        <div>
                            <h3 class="text-xl font-bold text-white">{{ entry.title }}</h3>
                            <p class="text-xs text-gray-400 mt-1">Journal Entry Details</p>
                        </div>
                    </div>

                    <div class="flex items-center gap-2">
                        <!-- Edit button with calendar button styling -->
                        <button
                            @click="$emit('edit')"
                            class="rounded-full w-10 h-10 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 flex items-center justify-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105"
                        >
                            <svg class="w-5 h-5 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </button>

                        <!-- Close button with calendar button styling -->
                        <button
                            @click="$emit('close')"
                            class="rounded-full w-10 h-10 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 flex items-center justify-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105"
                        >
                            <svg class="w-5 h-5 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>
                </header>

                <!-- Content area with padding matching calendar -->
                <div class="p-6 overflow-y-auto max-h-[calc(100vh-150px)]">
                    <!-- Date and mood section with enhanced styling -->
                    <div class="flex items-center mb-6 space-x-6">
                        <div class="flex items-center text-gray-300">
                            <div class="rounded-full w-8 h-8 bg-gradient-to-br from-gray-700 to-gray-600 flex items-center justify-center mr-3 shadow-lg border border-gray-600/50">
                                <svg class="w-4 h-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <span class="font-medium">{{ formatDate(entry.entry_date) }}</span>
                        </div>

                        <div v-if="entry.mood_rating" class="flex items-center text-gray-300">
                            <div class="rounded-full w-8 h-8 bg-gradient-to-br from-gray-700 to-gray-600 flex items-center justify-center mr-3 shadow-lg border border-gray-600/50">
                                <svg class="w-4 h-4 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <div class="flex items-center">
                                <span class="mr-2 font-medium">Mood:</span>
                                <span class="font-bold text-lg" :class="moodColor">{{ entry.mood_rating }}/10</span>
                            </div>
                        </div>
                    </div>

                    <!-- Content section with card styling -->
                    <div class="mb-6 bg-gradient-to-br from-gray-800/50 to-gray-700/30 border border-gray-700/40 rounded-2xl p-6 shadow-lg backdrop-blur-sm">
                        <div class="prose prose-invert max-w-none">
                            <p class="whitespace-pre-line text-gray-200 leading-relaxed">{{ entry.content }}</p>
                        </div>
                    </div>

                    <!-- Key Lessons section with enhanced card styling -->
                    <div v-if="entry.key_lessons && entry.key_lessons.length" class="mb-6 bg-gradient-to-br from-blue-900/20 to-blue-800/10 border border-blue-700/30 rounded-2xl p-6 shadow-lg backdrop-blur-sm">
                        <div class="flex items-center mb-4">
                            <div class="rounded-full w-8 h-8 bg-gradient-to-br from-blue-600 to-blue-500 flex items-center justify-center mr-3 shadow-lg">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.663 17h4.673M12 3v1m6.364 1.636l-.707.707M21 12h-1M4 12H3m3.343-5.657l-.707-.707m2.828 9.9a5 5 0 117.072 0l-.548.547A3.374 3.374 0 0014 18.469V19a2 2 0 11-4 0v-.531c0-.895-.356-1.754-.988-2.386l-.548-.547z"></path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-blue-300 text-lg">Key Lessons</h4>
                        </div>
                        <ul class="space-y-3">
                            <li v-for="(lesson, index) in entry.key_lessons" :key="index" class="flex items-start">
                                <div class="w-2 h-2 bg-blue-400 rounded-full mt-2 mr-3 flex-shrink-0 shadow-sm"></div>
                                <span class="text-gray-200 leading-relaxed">{{ lesson }}</span>
                            </li>
                        </ul>
                    </div>

                    <!-- Market Conditions section -->
                    <div v-if="entry.market_conditions && entry.market_conditions.length" class="mb-6">
                        <div class="flex items-center mb-4">
                            <div class="rounded-full w-8 h-8 bg-gradient-to-br from-green-600 to-green-500 flex items-center justify-center mr-3 shadow-lg">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-200 text-lg">Market Conditions</h4>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <span
                                v-for="condition in entry.market_conditions"
                                :key="condition"
                                class="px-4 py-2 bg-gradient-to-br from-green-900/30 to-green-800/20 text-green-300 rounded-full text-sm font-medium border border-green-700/40 shadow-lg backdrop-blur-sm transition-all duration-200 hover:scale-105"
                            >
                                {{ condition }}
                            </span>
                        </div>
                    </div>

                    <!-- Tags section -->
                    <div v-if="entry.tags && entry.tags.length" class="mb-6">
                        <div class="flex items-center mb-4">
                            <div class="rounded-full w-8 h-8 bg-gradient-to-br from-purple-600 to-purple-500 flex items-center justify-center mr-3 shadow-lg">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-200 text-lg">Tags</h4>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <span
                                v-for="tag in entry.tags"
                                :key="tag"
                                class="px-4 py-2 bg-gradient-to-br from-gray-800/50 to-gray-700/30 text-gray-300 rounded-full text-sm font-medium border border-gray-700/40 shadow-lg backdrop-blur-sm transition-all duration-200 hover:scale-105"
                            >
                                {{ tag }}
                            </span>
                        </div>
                    </div>

                    <!-- Related Trades section -->
                    <div v-if="entry.related_trades && entry.related_trades.length" class="mb-6">
                        <div class="flex items-center mb-4">
                            <div class="rounded-full w-8 h-8 bg-gradient-to-br from-yellow-600 to-yellow-500 flex items-center justify-center mr-3 shadow-lg">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-200 text-lg">Related Trades</h4>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <span
                                v-for="tradeId in entry.related_trades"
                                :key="tradeId"
                                class="px-4 py-2 bg-gradient-to-br from-yellow-900/30 to-yellow-800/20 text-yellow-300 rounded-full text-sm font-medium border border-yellow-700/40 shadow-lg backdrop-blur-sm transition-all duration-200 hover:scale-105 flex items-center"
                            >
                                Trade #{{ tradeId }}
                                <div v-if="getTrade(tradeId)" class="ml-2 flex items-center">
                                    <svg v-if="getTrade(tradeId).profit > 0" class="w-3 h-3 text-green-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    <svg v-else class="w-3 h-3 text-red-400 mr-1" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    <span v-if="getTrade(tradeId).profit > 0" class="text-green-400 font-bold">+${{ getTrade(tradeId).profit }}</span>
                                    <span v-else class="text-red-400 font-bold">-${{ Math.abs(getTrade(tradeId).profit) }}</span>
                                </div>
                            </span>
                        </div>
                    </div>

                    <!-- Screenshots section with enhanced styling -->
                    <div v-if="entry.screenshots && entry.screenshots.length" class="mb-6">
                        <div class="flex items-center mb-4">
                            <div class="rounded-full w-8 h-8 bg-gradient-to-br from-indigo-600 to-indigo-500 flex items-center justify-center mr-3 shadow-lg">
                                <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                </svg>
                            </div>
                            <h4 class="font-bold text-gray-200 text-lg">Screenshots</h4>
                        </div>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            <div
                                v-for="(screenshot, index) in entry.screenshots"
                                :key="index"
                                class="relative rounded-2xl overflow-hidden shadow-lg border border-gray-700/40 group transition-all duration-300 hover:scale-[1.02] hover:shadow-2xl hover:shadow-black/20 backdrop-blur-sm"
                            >
                                <img
                                    :src="`/storage/${screenshot}`"
                                    class="w-full h-48 object-cover cursor-pointer"
                                    @click="openImageViewer(index)"
                                />
                                <div class="absolute inset-0 bg-gradient-to-t from-black/60 via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center">
                                    <button
                                        @click.stop="openImageViewer(index)"
                                        class="rounded-full w-12 h-12 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 flex items-center justify-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105"
                                    >
                                        <svg class="w-5 h-5 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Enhanced Image viewer modal -->
        <div
            v-if="showImageViewer"
            class="fixed inset-0 z-60 bg-black bg-opacity-95 flex items-center justify-center backdrop-blur-sm"
            @click="showImageViewer = false"
        >
            <!-- Navigation buttons with calendar styling -->
            <button
                @click.stop="prevImage"
                class="absolute left-6 rounded-full w-12 h-12 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 flex items-center justify-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105"
            >
                <svg class="w-6 h-6 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </button>

            <img
                v-if="entry.screenshots && entry.screenshots[currentImageIndex]"
                :src="`/storage/${entry.screenshots[currentImageIndex]}`"
                class="max-h-screen max-w-screen p-8 rounded-2xl shadow-2xl"
                @click.stop
            />

            <button
                @click.stop="nextImage"
                class="absolute right-6 rounded-full w-12 h-12 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 flex items-center justify-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105"
            >
                <svg class="w-6 h-6 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </button>

            <button
                @click.stop="showImageViewer = false"
                class="absolute top-6 right-6 rounded-full w-12 h-12 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 flex items-center justify-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105"
            >
                <svg class="w-6 h-6 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>

            <!-- Enhanced counter with calendar styling -->
            <div class="absolute bottom-6 left-1/2 transform -translate-x-1/2">
                <div class="bg-gradient-to-br from-gray-800/90 to-gray-700/80 backdrop-blur-sm px-6 py-3 rounded-full text-white shadow-lg border border-gray-600/50">
                    <span class="font-medium">
                        {{ currentImageIndex + 1 }} / {{ entry.screenshots ? entry.screenshots.length : 0 }}
                    </span>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed, toRefs } from 'vue'

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    entry: {
        type: Object,
        required: true
    },
    trades: {
        type: Array,
        default: () => []
    }
})

const {entry} = toRefs(props)

const showImageViewer = ref(false)
const currentImageIndex = ref(0)

const formatDate = (dateString) => {
    const date = new Date(dateString)
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'long',
        day: 'numeric',
        weekday: 'long'
    }).format(date)
}

const moodColor = computed(() => {
    const rating = entry.value.mood_rating
    if (!rating) return ''
    if (rating >= 8) return 'text-green-400'
    if (rating >= 5) return 'text-amber-400'
    return 'text-red-400'
})

const getTrade = (tradeId) => {
    return props.trades?.find(t => t.id === tradeId)
}

const openImageViewer = (index) => {
    currentImageIndex.value = index
    showImageViewer.value = true
}

const nextImage = () => {
    if (!entry.value.screenshots) return
    currentImageIndex.value = (currentImageIndex.value + 1) % entry.value.screenshots.length
}

const prevImage = () => {
    if (!entry.value.screenshots) return
    currentImageIndex.value = (currentImageIndex.value - 1 + entry.value.screenshots.length) % entry.value.screenshots.length
}
</script>
