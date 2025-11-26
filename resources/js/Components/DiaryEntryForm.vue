<template>
    <div v-if="show" class="fixed inset-0 z-50 overflow-y-auto" @click.self="$emit('close')">
        <div class="flex items-center justify-center min-h-screen px-4">
            <div class="fixed inset-0 bg-black/60 backdrop-blur-sm"></div>

            <div class="relative bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-2xl border border-gray-700/30 max-w-4xl w-full max-h-screen overflow-hidden text-gray-100 backdrop-blur-sm">
                <!-- Header - Matching calendar header style -->
                <div class="bg-gradient-to-r from-gray-800/50 to-gray-700/50 shadow-2xl flex items-center justify-between border-b border-gray-700/30 p-6 rounded-t-2xl backdrop-blur-sm">
                    <div class="flex items-center space-x-4">
                        <div>
                            <h3 class="text-xl font-bold text-white">
                                {{ isEditing ? 'Edit Diary Entry' : 'Create New Diary Entry' }}
                            </h3>
                            <p class="text-xs text-gray-400 mt-1">Trading Journal</p>
                        </div>
                    </div>
                    <button @click="$emit('close')"
                            class="rounded-full w-10 h-10 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 flex items-center justify-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105">
                        <svg class="w-5 h-5 text-gray-200" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-6 overflow-y-auto max-h-[calc(100vh-150px)]">
                    <form @submit.prevent="saveEntry">
                        <!-- Date and Title Section -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl p-4 border border-gray-700/40 backdrop-blur-sm shadow-lg">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Date</label>
                                <input
                                    type="date"
                                    v-model="form.entry_date"
                                    class="w-full bg-gray-800/60 border border-gray-600/50 rounded-lg px-3 py-2 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 backdrop-blur-sm transition-all duration-200"
                                    required
                                />
                            </div>

                            <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl p-4 border border-gray-700/40 backdrop-blur-sm shadow-lg">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Title</label>
                                <input
                                    type="text"
                                    v-model="form.title"
                                    placeholder="Title of your diary entry"
                                    class="w-full bg-gray-800/60 border border-gray-600/50 rounded-lg px-3 py-2 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 backdrop-blur-sm transition-all duration-200"
                                    required
                                />
                            </div>
                        </div>

                        <!-- Content Section -->
                        <div class="mb-6">
                            <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl p-4 border border-gray-700/40 backdrop-blur-sm shadow-lg">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Content</label>
                                <textarea
                                    v-model="form.content"
                                    rows="6"
                                    placeholder="Write your thoughts, observations, and analysis about your trading day..."
                                    class="w-full bg-gray-800/60 border border-gray-600/50 rounded-lg px-3 py-2 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 backdrop-blur-sm transition-all duration-200 resize-none"
                                    required
                                ></textarea>
                            </div>
                        </div>

                        <!-- Mood and Market Conditions -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                            <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl p-4 border border-gray-700/40 backdrop-blur-sm shadow-lg">
                                <label class="block text-sm font-medium text-gray-300 mb-2">
                                    Mood Rating (1-10)
                                </label>
                                <div class="flex items-center">
                                    <input
                                        type="range"
                                        v-model.number="form.mood_rating"
                                        min="1"
                                        max="10"
                                        class="w-full h-2 bg-gray-700/50 rounded-lg appearance-none cursor-pointer slider"
                                    />
                                    <span class="ml-3 text-lg font-bold px-2 py-1 rounded-lg border border-gray-600/50 bg-gray-800/60 backdrop-blur-sm" :class="moodColor">
                                        {{ form.mood_rating }}
                                    </span>
                                </div>
                                <div class="flex justify-between text-xs text-gray-400 mt-2">
                                    <span>Poor</span>
                                    <span>Excellent</span>
                                </div>
                            </div>

                            <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl p-4 border border-gray-700/40 backdrop-blur-sm shadow-lg">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Market Conditions</label>
                                <div class="flex flex-wrap gap-2">
                                    <button
                                        type="button"
                                        v-for="condition in marketConditionOptions"
                                        :key="condition"
                                        @click="toggleMarketCondition(condition)"
                                        class="px-3 py-1 text-sm rounded-full font-medium border transition-all duration-200 hover:scale-105 backdrop-blur-sm"
                                        :class="isMarketConditionSelected(condition) ?
                                            'bg-gradient-to-br from-blue-900/50 to-blue-800/30 text-blue-300 border-blue-700/40 shadow-lg' :
                                            'bg-gray-800/60 text-gray-400 border-gray-700/50 hover:bg-gray-700/60 hover:text-gray-300'"
                                    >
                                        {{ condition }}
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Tags Section -->
                        <div class="mb-6">
                            <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl p-4 border border-gray-700/40 backdrop-blur-sm shadow-lg">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Tags</label>
                                <div class="relative mb-3">
                                    <input
                                        type="text"
                                        v-model="tagInput"
                                        @keydown.enter.prevent="addTag"
                                        placeholder="Add tags and press Enter"
                                        class="w-full bg-gray-800/60 border border-gray-600/50 rounded-lg px-3 py-2 pr-10 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 backdrop-blur-sm transition-all duration-200"
                                    />
                                    <button
                                        type="button"
                                        @click="addTag"
                                        class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-400 transition-colors duration-200"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <div
                                        v-for="(tag, index) in form.tags"
                                        :key="index"
                                        class="bg-gray-800/60 text-gray-300 px-3 py-1 rounded-full text-sm flex items-center border border-gray-700/50 backdrop-blur-sm shadow-sm"
                                    >
                                        {{ tag }}
                                        <button
                                            type="button"
                                            @click="removeTag(index)"
                                            class="ml-2 text-gray-400 hover:text-red-400 transition-colors duration-200"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Key Lessons Section -->
                        <div class="mb-6">
                            <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl p-4 border border-gray-700/40 backdrop-blur-sm shadow-lg">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Key Lessons</label>
                                <div v-for="(lesson, index) in form.key_lessons" :key="index" class="flex items-center mb-3">
                                    <input
                                        type="text"
                                        v-model="form.key_lessons[index]"
                                        placeholder="What did you learn today?"
                                        class="w-full bg-gray-800/60 border border-gray-600/50 rounded-lg px-3 py-2 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 backdrop-blur-sm transition-all duration-200"
                                    />
                                    <button
                                        type="button"
                                        @click="removeLesson(index)"
                                        class="ml-2 rounded-full w-8 h-8 bg-gray-700/50 hover:bg-red-600/50 flex items-center justify-center transition-all duration-200 border border-gray-600/50"
                                    >
                                        <svg class="w-4 h-4 text-gray-400 hover:text-red-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                        </svg>
                                    </button>
                                </div>
                                <button
                                    type="button"
                                    @click="addLesson"
                                    class="px-3 py-2 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 text-gray-200 rounded-lg text-sm flex items-center transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105 backdrop-blur-sm"
                                >
                                    <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                    </svg>
                                    Add Lesson
                                </button>
                            </div>
                        </div>

                        <!-- Screenshots Section -->
                        <div class="mb-6">
                            <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl p-4 border border-gray-700/40 backdrop-blur-sm shadow-lg">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Screenshots</label>
                                <div class="border-2 border-dashed border-gray-600/50 rounded-xl p-4 backdrop-blur-sm">
                                    <input
                                        type="file"
                                        ref="fileInput"
                                        @change="handleFileUpload"
                                        multiple
                                        accept="image/*"
                                        class="hidden"
                                    />
                                    <div class="text-center" v-if="!previewImages.length && !existingImages.length">
                                        <svg class="mx-auto h-12 w-12 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                                        </svg>
                                        <button
                                            type="button"
                                            @click="$refs.fileInput.click()"
                                            class="mt-3 px-4 py-2 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 border border-gray-600/50 rounded-lg text-sm font-medium text-gray-200 transition-all duration-200 shadow-lg hover:scale-105 backdrop-blur-sm"
                                        >
                                            Upload Screenshots
                                        </button>
                                        <p class="mt-2 text-xs text-gray-500">
                                            PNG, JPG, GIF up to 10MB
                                        </p>
                                    </div>

                                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4 mt-2" v-else>
                                        <!-- Existing images -->
                                        <div
                                            v-for="(path, index) in existingImages"
                                            :key="`existing-${index}`"
                                            class="relative rounded-xl overflow-hidden h-24 bg-gray-800/60 border border-gray-700/40 shadow-lg backdrop-blur-sm"
                                        >
                                            <img :src="`/storage/${path}`" class="w-full h-full object-cover" />
                                            <button
                                                type="button"
                                                @click="removeExistingImage(path)"
                                                class="absolute top-1 right-1 bg-red-600/80 text-white rounded-full p-1 hover:bg-red-700/80 transition-all duration-200 backdrop-blur-sm"
                                            >
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- New images -->
                                        <div
                                            v-for="(image, index) in previewImages"
                                            :key="`new-${index}`"
                                            class="relative rounded-xl overflow-hidden h-24 bg-gray-800/60 border border-gray-700/40 shadow-lg backdrop-blur-sm"
                                        >
                                            <img :src="image.preview" class="w-full h-full object-cover" />
                                            <button
                                                type="button"
                                                @click="removeNewImage(index)"
                                                class="absolute top-1 right-1 bg-red-600/80 text-white rounded-full p-1 hover:bg-red-700/80 transition-all duration-200 backdrop-blur-sm"
                                            >
                                                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            </button>
                                        </div>

                                        <!-- Add more button -->
                                        <div
                                            @click="$refs.fileInput.click()"
                                            class="flex items-center justify-center border-2 border-dashed border-gray-600/50 rounded-xl h-24 cursor-pointer hover:bg-gray-700/30 transition-all duration-200 backdrop-blur-sm"
                                        >
                                            <svg class="w-8 h-8 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Related Trades Section -->
                        <div class="mb-6">
                            <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl p-4 border border-gray-700/40 backdrop-blur-sm shadow-lg">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Related Trades</label>
                                <div class="relative mb-3">
                                    <input
                                        type="text"
                                        v-model="tradeIdInput"
                                        @keydown.enter.prevent="addTradeId"
                                        placeholder="Enter trade ID and press Enter"
                                        class="w-full bg-gray-800/60 border border-gray-600/50 rounded-lg px-3 py-2 pr-10 text-white placeholder-gray-400 focus:ring-2 focus:ring-blue-500/50 focus:border-blue-500/50 backdrop-blur-sm transition-all duration-200"
                                    />
                                    <button
                                        type="button"
                                        @click="addTradeId"
                                        class="absolute right-2 top-1/2 transform -translate-y-1/2 text-gray-400 hover:text-blue-400 transition-colors duration-200"
                                    >
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                    </button>
                                </div>

                                <div class="flex flex-wrap gap-2">
                                    <div
                                        v-for="(tradeId, index) in form.related_trades"
                                        :key="index"
                                        class="bg-gradient-to-br from-blue-900/50 to-blue-800/30 text-blue-300 px-3 py-1 rounded-full text-sm flex items-center border border-blue-700/40 shadow-lg backdrop-blur-sm"
                                    >
                                        Trade #{{ tradeId }}
                                        <button
                                            type="button"
                                            @click="removeTradeId(index)"
                                            class="ml-2 text-blue-400 hover:text-blue-200 transition-colors duration-200"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex justify-end pt-4 border-t border-gray-700/30">
                            <button
                                type="button"
                                @click="$emit('close')"
                                class="px-6 py-2 text-gray-300 bg-gradient-to-br from-gray-800/60 to-gray-700/40 border border-gray-600/50 rounded-lg mr-3 hover:from-gray-700/60 hover:to-gray-600/40 transition-all duration-200 shadow-lg backdrop-blur-sm"
                            >
                                Cancel
                            </button>
                            <button
                                type="submit"
                                class="px-6 py-2 bg-gradient-to-br from-blue-600 to-blue-700 hover:from-blue-500 hover:to-blue-600 text-white rounded-lg transition-all duration-200 shadow-lg hover:scale-105 backdrop-blur-sm border border-blue-500/30"
                                :disabled="loading"
                            >
                                {{ loading ? 'Saving...' : (isEditing ? 'Update Entry' : 'Save Entry') }}
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import {ref, reactive, computed, watch, toRefs, defineEmits} from 'vue'
import axios from 'axios'

// Props
const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    entry: {
        type: Object,
        default: null
    }
})

const emit = defineEmits(['close'])

// Reactive State
const form = reactive({
    entry_date: new Date().toISOString().substr(0, 10),
    title: '',
    content: '',
    mood_rating: 5,
    market_conditions: [],
    tags: [],
    key_lessons: [''],
    related_trades: []
})

const tagInput = ref('')
const tradeIdInput = ref('')
const loading = ref(false)
const files = ref([])
const previewImages = ref([])
const existingImages = ref([])
const imagesToRemove = ref([])

const marketConditionOptions = [
    'Bullish', 'Bearish', 'Sideways',
    'Volatile', 'Trending', 'Ranging',
    'Low Volume', 'High Volume',
    'News Driven', 'Technical'
]

const isEditing = computed(() => !!props.entry)

const moodColor = computed(() => {
    const rating = form.mood_rating
    if (rating >= 8) return 'text-green-400'
    if (rating >= 5) return 'text-amber-400'
    return 'text-red-400'
})

// Watchers
watch(
    () => props.entry,
    (newVal) => {
        if (newVal) initializeForm(newVal)
        else resetForm()
    },
    {immediate: true}
)

// Methods
function initializeForm(entry) {
    Object.assign(form, {
        entry_date: entry.entry_date,
        title: entry.title,
        content: entry.content,
        mood_rating: entry.mood_rating || 5,
        market_conditions: entry.market_conditions || [],
        tags: entry.tags || [],
        key_lessons: entry.key_lessons?.length ? entry.key_lessons : [''],
        related_trades: entry.related_trades || []
    })

    existingImages.value = entry.screenshots || []
    previewImages.value = []
    imagesToRemove.value = []
}

function resetForm() {
    Object.assign(form, {
        entry_date: new Date().toISOString().substr(0, 10),
        title: '',
        content: '',
        mood_rating: 5,
        market_conditions: [],
        tags: [],
        key_lessons: [''],
        related_trades: []
    })

    tagInput.value = ''
    tradeIdInput.value = ''
    files.value = []
    previewImages.value = []
    existingImages.value = []
    imagesToRemove.value = []
}

function addTag() {
    const tag = tagInput.value.trim()
    if (tag && !form.tags.includes(tag)) {
        form.tags.push(tag)
        tagInput.value = ''
    }
}

function removeTag(index) {
    form.tags.splice(index, 1)
}

function addLesson() {
    form.key_lessons.push('')
}

function removeLesson(index) {
    form.key_lessons.length > 1
        ? form.key_lessons.splice(index, 1)
        : (form.key_lessons = [''])
}

function addTradeId() {
    const id = tradeIdInput.value.trim()
    if (id && !form.related_trades.includes(id)) {
        form.related_trades.push(id)
        tradeIdInput.value = ''
    }
}

function removeTradeId(index) {
    form.related_trades.splice(index, 1)
}

function toggleMarketCondition(condition) {
    const index = form.market_conditions.indexOf(condition)
    if (index === -1) form.market_conditions.push(condition)
    else form.market_conditions.splice(index, 1)
}

function isMarketConditionSelected(condition) {
    return form.market_conditions.includes(condition)
}

function handleFileUpload(event) {
    const newFiles = Array.from(event.target.files)
    for (const file of newFiles) {
        if (!file.type.startsWith('image/')) continue

        files.value.push(file)
        const reader = new FileReader()

        reader.onload = (e) => {
            previewImages.value.push({
                file,
                preview: e.target.result
            })
        }

        reader.readAsDataURL(file)
    }

    event.target.value = ''
}

function removeNewImage(index) {
    const file = previewImages.value[index].file
    files.value = files.value.filter(f => f !== file)
    previewImages.value.splice(index, 1)
}

function removeExistingImage(path) {
    existingImages.value = existingImages.value.filter(p => p !== path)
    imagesToRemove.value.push(path)
}

async function saveEntry() {
    loading.value = true
    try {
        const formData = new FormData()

        for (const key in form) {
            if (Array.isArray(form[key])) {
                // For arrays, append each item with bracket notation
                form[key].forEach((item, index) => {
                    formData.append(`${key}[${index}]`, item);
                });
            } else {
                formData.append(key, form[key]);
            }
        }

        files.value.forEach(file => {
            formData.append('screenshots[]', file)
        })

        formData.append('remove_screenshots', JSON.stringify(imagesToRemove.value))

        if (isEditing.value) {
            await axios.post(`/diary/${props.entry.id}?_method=PUT`, formData)
        } else {
            await axios.post('/diary', formData)
        }

        emit('close')
    } catch (error) {
        console.error(error)
    } finally {
        loading.value = false
    }
}
</script>

<style scoped>
/* Custom slider styling to match the calendar component theme */
.slider::-webkit-slider-thumb {
    appearance: none;
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: linear-gradient(to bottom right, #3b82f6, #1d4ed8);
    cursor: pointer;
    border: 2px solid #374151;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(59, 130, 246, 0.3);
    transition: all 0.2s ease;
}

.slider::-webkit-slider-thumb:hover {
    background: linear-gradient(to bottom right, #2563eb, #1e40af);
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4), 0 0 0 2px rgba(59, 130, 246, 0.5);
}

.slider::-moz-range-thumb {
    width: 20px;
    height: 20px;
    border-radius: 50%;
    background: linear-gradient(to bottom right, #3b82f6, #1d4ed8);
    cursor: pointer;
    border: 2px solid #374151;
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3), 0 0 0 1px rgba(59, 130, 246, 0.3);
    transition: all 0.2s ease;
}

.slider::-moz-range-thumb:hover {
    background: linear-gradient(to bottom right, #2563eb, #1e40af);
    transform: scale(1.1);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.4), 0 0 0 2px rgba(59, 130, 246, 0.5);
}

.slider::-webkit-slider-track {
    background: linear-gradient(to right, #374151, #4b5563);
    height: 8px;
    border-radius: 4px;
    border: 1px solid rgba(75, 85, 99, 0.3);
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2);
}

.slider::-moz-range-track {
    background: linear-gradient(to right, #374151, #4b5563);
    height: 8px;
    border-radius: 4px;
    border: 1px solid rgba(75, 85, 99, 0.3);
    box-shadow: inset 0 1px 3px rgba(0, 0, 0, 0.2);
}

/* Focus states for accessibility */
.slider:focus {
    outline: none;
}

.slider:focus::-webkit-slider-thumb {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3), 0 0 0 3px rgba(59, 130, 246, 0.4);
}

.slider:focus::-moz-range-thumb {
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.3), 0 0 0 3px rgba(59, 130, 246, 0.4);
}
</style>
