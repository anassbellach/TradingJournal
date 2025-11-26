<template>
    <Head :title="`Trade #${trade.id} | ${trade.symbol}`" />

    <!-- Trade Detail View with Calendar-Style Design -->
    <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
            <!-- Header Section with Trade Symbol and Actions -->
            <div class="mb-6 flex flex-col md:flex-row md:items-center md:justify-between">
                <div class="flex items-center mb-4 md:mb-0">
                    <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-2xl p-6 mr-4 shadow-2xl border border-gray-700/30 backdrop-blur-sm">
                        <div :class="{
              'text-green-400': trade.profit > 0,
              'text-red-400': trade.profit < 0,
              'text-gray-400': trade.profit === 0
            }" class="text-3xl font-bold flex items-center space-x-2">
                            <span>{{ formatCurrency(trade.profit) }}</span>
                            <!-- Up arrow for profits -->
                            <svg v-if="trade.profit > 0" class="w-6 h-6 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                            </svg>
                            <!-- Down arrow for losses -->
                            <svg v-else-if="trade.profit < 0" class="w-6 h-6 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                            </svg>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-2xl font-bold text-white flex items-center space-x-3">
                            {{ trade.symbol }}
                            <span class="px-3 py-1 text-sm rounded-full font-medium border backdrop-blur-sm" :class="{
                'bg-gradient-to-br from-green-900/30 to-green-800/20 border-green-700/40 text-green-200': trade.type === 'BUY',
                'bg-gradient-to-br from-red-900/30 to-red-800/20 border-red-700/40 text-red-200': trade.type === 'SELL'
              }">
                {{ trade.type }}
              </span>
                        </h1>
                        <p class="text-gray-400 mt-1">
                            {{ formatDateTime(trade.trade_date) }}
                        </p>
                    </div>
                </div>

                <div class="flex space-x-3">
                    <button @click="editTrade" class="px-4 py-2 bg-gradient-to-br from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white rounded-xl transition-all duration-200 shadow-lg border border-blue-600/50 hover:scale-105 backdrop-blur-sm">
                        Edit Trade
                    </button>
                    <button @click="deleteTrade" class="px-4 py-2 bg-gradient-to-br from-red-600 to-red-500 hover:from-red-500 hover:to-red-400 text-white rounded-xl transition-all duration-200 shadow-lg border border-red-600/50 hover:scale-105 backdrop-blur-sm">
                        Delete
                    </button>
                    <Link href="/journal" class="px-4 py-2 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 text-white rounded-xl transition-all duration-200 shadow-lg border border-gray-600/50 hover:scale-105 backdrop-blur-sm">
                        Back to Trades
                    </Link>
                </div>
            </div>

            <!-- Main Content -->
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                <!-- Chart/Screenshot Section -->
                <div class="lg:col-span-2">
                    <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-2xl p-6 h-full shadow-2xl border border-gray-700/30 backdrop-blur-sm">
                        <div class="flex justify-between items-center mb-6">
                            <h2 class="text-lg font-bold text-white">Trade Chart</h2>
                            <button @click="uploadScreenshot" class="text-blue-400 hover:text-blue-300 text-sm font-medium px-3 py-1.5 bg-blue-900/20 hover:bg-blue-900/40 rounded-lg border border-blue-700/30 transition-all duration-200" v-if="!trade.screenshot">
                                Upload Screenshot
                            </button>
                        </div>

                        <!-- Screenshot Display -->
                        <div v-if="trade.screenshot" class="relative">
                            <img :src="trade.screenshot" alt="Trade chart" class="w-full rounded-xl shadow-lg border border-gray-700/30" />
                            <button @click="uploadScreenshot" class="absolute top-3 right-3 bg-gray-800/80 hover:bg-gray-800 p-3 rounded-full text-white transition-all duration-200 shadow-lg backdrop-blur-sm border border-gray-700/50">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                                    <path d="M13.586 3.586a2 2 0 112.828 2.828l-.793.793-2.828-2.828.793-.793zM11.379 5.793L3 14.172V17h2.828l8.38-8.379-2.83-2.828z" />
                                </svg>
                            </button>
                        </div>

                        <!-- No Screenshot Placeholder -->
                        <div v-else class="border-2 border-gray-700/50 border-dashed rounded-xl flex items-center justify-center h-64 lg:h-96 bg-gray-800/20 backdrop-blur-sm">
                            <div class="text-center p-6">
                                <svg xmlns="http://www.w3.org/2000/svg" class="mx-auto h-16 w-16 text-gray-500 mb-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                </svg>
                                <p class="text-sm text-gray-400 mb-4">No screenshot available</p>
                                <button @click="uploadScreenshot" class="px-4 py-2 bg-gradient-to-br from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white text-sm rounded-xl transition-all duration-200 shadow-lg border border-blue-600/50 font-medium">
                                    Upload Chart Screenshot
                                </button>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Trade Details Section -->
                <div class="lg:col-span-1">
                    <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-2xl p-6 h-full shadow-2xl border border-gray-700/30 backdrop-blur-sm">
                        <h2 class="text-lg font-bold text-white mb-6">Trade Details</h2>

                        <!-- Trade Stats -->
                        <div class="space-y-4">
                            <!-- Entry & Exit Info -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-lg p-4 border border-gray-600/30 backdrop-blur-sm">
                                    <p class="text-xs text-gray-400 mb-2 font-medium">Volume</p>
                                    <p class="text-white font-bold">{{ trade.volume }}</p>
                                </div>
                                <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-lg p-4 border border-gray-600/30 backdrop-blur-sm">
                                    <p class="text-xs text-gray-400 mb-2 font-medium">Pips</p>
                                    <p class="text-white font-bold">{{ trade.pips ?? '—' }}</p>
                                </div>
                            </div>

                            <!-- Duration -->
                            <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-lg p-4 border border-gray-600/30 backdrop-blur-sm">
                                <p class="text-xs text-gray-400 mb-2 font-medium">Duration</p>
                                <p class="text-white font-bold">{{ formatDuration(trade.duration_seconds) }}</p>
                            </div>

                            <!-- Costs -->
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-lg p-4 border border-gray-600/30 backdrop-blur-sm">
                                    <p class="text-xs text-gray-400 mb-2 font-medium">Commission</p>
                                    <p class="text-white font-bold">{{ formatCurrency(trade.commissions) }}</p>
                                </div>
                                <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-lg p-4 border border-gray-600/30 backdrop-blur-sm">
                                    <p class="text-xs text-gray-400 mb-2 font-medium">Swap</p>
                                    <p class="text-white font-bold">{{ formatCurrency(trade.swap) }}</p>
                                </div>
                            </div>

                            <!-- Net Profit -->
                            <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-lg p-4 border border-gray-600/30 backdrop-blur-sm">
                                <p class="text-xs text-gray-400 mb-2 font-medium">Net Profit</p>
                                <p class="font-bold text-lg flex items-center space-x-2" :class="{
                  'text-green-400': netProfit > 0,
                  'text-red-400': netProfit < 0,
                  'text-gray-400': netProfit === 0
                }">
                                    <span>{{ formatCurrency(netProfit) }}</span>
                                    <!-- Arrow indicators -->
                                    <svg v-if="netProfit > 0" class="w-4 h-4 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                    </svg>
                                    <svg v-else-if="netProfit < 0" class="w-4 h-4 text-red-400" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                    </svg>
                                </p>
                            </div>
                        </div>

                        <!-- Notes Section -->
                        <div class="mt-6">
                            <h3 class="text-sm font-bold text-white mb-3">Notes</h3>
                            <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-lg p-4 min-h-24 border border-gray-600/30 backdrop-blur-sm">
                                <p class="text-gray-300 text-sm" v-if="trade.notes">{{ trade.notes }}</p>
                                <p class="text-gray-500 text-sm italic" v-else>No notes for this trade.</p>
                            </div>
                        </div>

                        <!-- Tags Section -->
                        <div class="mt-6">
                            <h3 class="text-sm font-bold text-white mb-3">Tags</h3>
                            <div class="flex flex-wrap gap-2">
                                <span class="bg-gradient-to-br from-blue-900/30 to-blue-800/20 text-blue-300 text-xs px-3 py-1.5 rounded-full font-medium border border-blue-700/40 backdrop-blur-sm">{{ trade.symbol }}</span>
                                <span class="bg-gradient-to-br from-purple-900/30 to-purple-800/20 text-purple-300 text-xs px-3 py-1.5 rounded-full font-medium border border-purple-700/40 backdrop-blur-sm" v-if="trade.type === 'BUY'">Long</span>
                                <span class="bg-gradient-to-br from-pink-900/30 to-pink-800/20 text-pink-300 text-xs px-3 py-1.5 rounded-full font-medium border border-pink-700/40 backdrop-blur-sm" v-if="trade.type === 'SELL'">Short</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Trade Analysis Section -->
            <div class="mt-6">
                <div class="bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-2xl p-6 shadow-2xl border border-gray-700/30 backdrop-blur-sm">
                    <h2 class="text-lg font-bold text-white mb-6">Trade Analysis</h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                        <!-- Risk Information -->
                        <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-xl p-5 border border-gray-600/30 backdrop-blur-sm">
                            <h3 class="text-sm font-bold text-gray-300 mb-4">Risk Analysis</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-400 text-sm">Risk Amount:</span>
                                    <span class="text-white font-medium">$—</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400 text-sm">Risk %:</span>
                                    <span class="text-white font-medium">—%</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400 text-sm">R Multiple:</span>
                                    <span class="text-white font-medium">—</span>
                                </div>
                            </div>
                        </div>

                        <!-- Entry Analysis -->
                        <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-xl p-5 border border-gray-600/30 backdrop-blur-sm">
                            <h3 class="text-sm font-bold text-gray-300 mb-4">Entry Analysis</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-400 text-sm">Strategy:</span>
                                    <span class="text-white font-medium">—</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400 text-sm">Signal Quality:</span>
                                    <span class="text-white font-medium">—</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400 text-sm">Entry Quality:</span>
                                    <span class="text-white font-medium">—</span>
                                </div>
                            </div>
                        </div>

                        <!-- Management Analysis -->
                        <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-xl p-5 border border-gray-600/30 backdrop-blur-sm">
                            <h3 class="text-sm font-bold text-gray-300 mb-4">Trade Management</h3>
                            <div class="space-y-3">
                                <div class="flex justify-between">
                                    <span class="text-gray-400 text-sm">Management Score:</span>
                                    <span class="text-white font-medium">—</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400 text-sm">Adherence to Plan:</span>
                                    <span class="text-white font-medium">—</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-400 text-sm">Emotion Control:</span>
                                    <span class="text-white font-medium">—</span>
                                </div>
                            </div>
                        </div>

                        <!-- Mistakes/Lessons -->
                        <div class="bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-xl p-5 border border-gray-600/30 backdrop-blur-sm">
                            <h3 class="text-sm font-bold text-gray-300 mb-4">Mistakes & Lessons</h3>
                            <div class="flex items-center justify-center h-20">
                                <p class="text-gray-500 text-sm italic text-center">No data available</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Screenshot Upload Modal -->
        <div v-if="showScreenshotModal" class="fixed inset-0 bg-black/75 flex items-center justify-center z-50 backdrop-blur-sm">
            <div class="bg-gradient-to-br from-gray-800/90 to-gray-700/80 rounded-2xl max-w-lg w-full p-6 shadow-2xl border border-gray-700/50 backdrop-blur-sm">
                <h3 class="text-lg font-bold text-white mb-6">Upload Chart Screenshot</h3>

                <div class="mt-4 border-2 border-dashed border-gray-600/50 rounded-xl p-6 bg-gray-800/20">
                    <div class="text-center">
                        <svg class="mx-auto h-16 w-16 text-gray-400 mb-4" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                            <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>

                        <input type="file" id="screenshot-input" @change="handleFileUpload" accept="image/*" class="hidden" />

                        <div class="mt-4 flex text-sm text-gray-400 justify-center">
                            <label for="screenshot-input" class="relative cursor-pointer bg-gradient-to-br from-gray-700/50 to-gray-600/30 rounded-lg px-4 py-2 font-medium text-blue-400 hover:text-blue-300 border border-gray-600/30 transition-all duration-200">
                                <span>Upload a file</span>
                            </label>
                            <p class="pl-2 text-gray-400">or drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500 mt-3">PNG, JPG, GIF up to 10MB</p>
                    </div>
                </div>

                <div class="mt-6 flex justify-end space-x-3">
                    <button @click="showScreenshotModal = false" class="px-4 py-2 bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 text-white rounded-xl transition-all duration-200 shadow-lg border border-gray-600/50">
                        Cancel
                    </button>
                    <button @click="saveScreenshot" class="px-4 py-2 bg-gradient-to-br from-blue-600 to-blue-500 hover:from-blue-500 hover:to-blue-400 text-white rounded-xl transition-all duration-200 shadow-lg border border-blue-600/50">
                        Upload
                    </button>
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue'
import { Head, Link, useForm } from '@inertiajs/vue3'
import TradeModal from '@/Components/TradeModal.vue'
import MainLayout from "@/Layouts/MainLayout.vue";

defineOptions({
    layout: MainLayout
});

const props = defineProps({
    trade: Object
})

const showScreenshotModal = ref(false)
const selectedFile = ref(null)
const showEditModal = ref(false)

// Calculate net profit (profit - commissions - swap)
const netProfit = computed(() => {
    const profit = props.trade.profit || 0
    const commissions = props.trade.commissions || 0
    const swap = props.trade.swap || 0
    return profit - commissions - swap
})

// Edit form
const tradeForm = useForm({
    id: props.trade.id,
    trade_date: props.trade.trade_date,
    symbol: props.trade.symbol,
    volume: props.trade.volume,
    profit: props.trade.profit,
    pips: props.trade.pips,
    duration_seconds: props.trade.duration_seconds,
    commissions: props.trade.commissions,
    swap: props.trade.swap,
    type: props.trade.type,
    notes: props.trade.notes || ''
})

// Helper functions
const formatCurrency = (value) => {
    if (value === null || value === undefined) return '—'
    return (value >= 0 ? '+' : '') + '$' + Math.abs(Number(value)).toFixed(2)
}

const formatDateTime = (dateString) => {
    const date = new Date(dateString)
    return date.toLocaleDateString() + ' ' + date.toLocaleTimeString([], { hour: '2-digit', minute: '2-digit' })
}

const formatDuration = (seconds) => {
    if (!seconds) return '—'

    const hours = Math.floor(seconds / 3600)
    const minutes = Math.floor((seconds % 3600) / 60)
    const remainingSeconds = seconds % 60

    if (hours > 0) {
        return `${hours}h ${minutes}m ${remainingSeconds}s`
    } else if (minutes > 0) {
        return `${minutes}m ${remainingSeconds}s`
    } else {
        return `${remainingSeconds}s`
    }
}

// Actions
const editTrade = () => {
    showEditModal.value = true
}

const deleteTrade = () => {
    if (confirm('Are you sure you want to delete this trade?')) {
        tradeForm.delete(`/trades/${props.trade.id}`)
    }
}

const uploadScreenshot = () => {
    showScreenshotModal.value = true
}

const handleFileUpload = (event) => {
    selectedFile.value = event.target.files[0]
}

const saveScreenshot = () => {
    if (!selectedFile.value) return

    const form = new FormData()
    form.append('screenshot', selectedFile.value)

    // Save screenshot - this would need an endpoint in your Laravel backend
    // axios.post(`/trades/${props.trade.id}/screenshot`, form)
    //   .then(response => {
    //     // Update the trade with the new screenshot URL
    //     trade.screenshot = response.data.url
    //     showScreenshotModal.value = false
    //   })
    //   .catch(error => {
    //     console.error('Error uploading screenshot:', error)
    //   })

    // For demonstration purposes:
    showScreenshotModal.value = false
    alert('Screenshot upload functionality would need to be implemented in your backend.')
}
</script>
