<template>
    <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-2xl shadow-2xl overflow-hidden hover:shadow-2xl hover:shadow-black/20 transition-all duration-300 cursor-pointer border border-gray-700/40 backdrop-blur-sm hover:scale-[1.02] group h-full flex flex-col"
         @click="$emit('click')">
        <div class="px-6 py-4 flex-1 flex flex-col">
            <div class="flex justify-between items-start mb-3">
                <div class="flex-1">
                    <h3 class="font-bold text-xl text-white mb-2">{{ entry.title }}</h3>
                    <!-- Tags moved under the title -->
                    <div class="flex flex-wrap gap-1" v-if="entry.tags && entry.tags.length">
                        <span v-for="tag in entry.tags.slice(0, 3)" :key="tag"
                              class="px-2 py-0.5 bg-gradient-to-br from-gray-700/50 to-gray-600/30 text-gray-300 text-xs rounded-full font-medium border border-gray-600/40 backdrop-blur-sm">
                            {{ tag }}
                        </span>
                        <span v-if="entry.tags.length > 3"
                              class="px-2 py-0.5 bg-gradient-to-br from-gray-700/50 to-gray-600/30 text-gray-400 text-xs rounded-full font-medium border border-gray-600/40 backdrop-blur-sm">
                            +{{ entry.tags.length - 3 }}
                        </span>
                    </div>
                </div>
                <div class="flex space-x-1 ml-4">
                    <button @click.stop="$emit('edit')"
                            class="rounded-full w-8 h-8 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 flex items-center justify-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105 text-gray-300 hover:text-blue-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                        </svg>
                    </button>
                    <button @click.stop="$emit('delete')"
                            class="rounded-full w-8 h-8 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-red-600 hover:to-red-500 flex items-center justify-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105 text-gray-300 hover:text-red-400">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Metadata row with date and mood -->
            <div class="flex items-center space-x-3 text-sm text-gray-400 mb-4">
                <div class="flex items-center bg-gray-700/50 px-2 py-1 rounded-full border border-gray-700/30 backdrop-blur-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                    <span class="font-medium">{{ formatDate(entry.entry_date) }}</span>
                </div>

                <div v-if="entry.mood_rating" class="flex items-center bg-gray-700/50 px-2 py-1 rounded-full border border-gray-700/30 backdrop-blur-sm">
                    <svg class="w-4 h-4 mr-1.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M14.828 14.828a4 4 0 01-5.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                    </svg>
                    <div class="flex items-center">
                        <span class="font-medium">Mood:</span>
                        <span class="ml-1.5 font-bold" :class="moodColor">{{ entry.mood_rating }}/10</span>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-800/30 to-gray-700/20 rounded-xl p-4 mb-4 border border-gray-700/30 backdrop-blur-sm">
                <p class="text-gray-200 text-sm leading-relaxed line-clamp-3">{{ entry.content }}</p>
            </div>



            <!-- Key lessons section -->
            <div class="bg-gradient-to-br from-amber-900/20 to-amber-800/10 rounded-xl p-3 mb-3 border border-amber-700/30 backdrop-blur-sm"
                 v-if="entry.key_lessons && entry.key_lessons.length">
                <div class="flex items-start">
                    <div class="bg-amber-500/20 rounded-full p-1.5 mr-3 border border-amber-500/30">
                        <svg class="w-4 h-4 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd"
                                  d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-8.707l-3-3a1 1 0 00-1.414 0l-3 3a1 1 0 001.414 1.414L9 9.414V13a1 1 0 102 0V9.414l1.293 1.293a1 1 0 001.414-1.414z"
                                  clip-rule="evenodd" />
                        </svg>
                    </div>
                    <div class="flex-1">
                        <div class="flex items-center mb-1">
                            <span class="font-semibold text-amber-400 text-sm">Key Lesson</span>
                            <span v-if="entry.key_lessons.length > 1"
                                  class="ml-2 text-xs px-1.5 py-0.5 bg-amber-500/20 text-amber-300 rounded-full font-medium border border-amber-500/30">
                                +{{ entry.key_lessons.length - 1 }} more
                            </span>
                        </div>
                        <p class="text-sm text-gray-200 leading-relaxed">
                            {{ entry.key_lessons[0] }}
                        </p>
                    </div>
                </div>
            </div>

            <!-- Screenshots section - pushed to bottom -->
            <div class="flex items-center bg-gray-700/30 px-3 py-2 rounded-xl border border-gray-700/30 backdrop-blur-sm mt-auto"
                 v-if="entry.screenshots && entry.screenshots.length">
                <div class="bg-gray-600/30 rounded-full p-1.5 mr-2.5 border border-gray-600/40">
                    <svg class="w-3.5 h-3.5 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                    </svg>
                </div>
                <span class="text-sm text-gray-300 font-medium">
                    {{ entry.screenshots.length }} screenshot{{ entry.screenshots.length === 1 ? '' : 's' }}
                </span>
            </div>
        </div>

        <!-- Subtle hover overlay matching calendar -->
        <div class="absolute inset-0 bg-gradient-to-br from-white/5 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300 rounded-2xl pointer-events-none"></div>
    </div>
</template>

<script setup>
import {computed} from 'vue'
import {toRefs} from 'vue'

const props = defineProps({
    entry: {
        type: Object,
        required: true
    }
})

const {entry} = toRefs(props)

const formatDate = (dateString) => {
    const date = new Date(dateString)
    return new Intl.DateTimeFormat('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    }).format(date)
}

const moodColor = computed(() => {
    const rating = entry.value.mood_rating
    if (!rating) return ''
    if (rating >= 8) return 'text-green-400'
    if (rating >= 5) return 'text-amber-400'
    return 'text-red-400'
})
</script>
