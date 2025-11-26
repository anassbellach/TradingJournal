<template>
    <div v-if="show" class="fixed inset-0 bg-black/75 backdrop-blur-sm flex items-center justify-center z-50 p-4">
        <div class="bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 rounded-2xl shadow-2xl border border-gray-700/50 max-w-4xl w-full max-h-screen flex flex-col text-white">
            <!-- Modal Header -->
            <div class="bg-gradient-to-r from-gray-800/50 to-gray-700/50 p-6 rounded-t-2xl border-b border-gray-700/30">
                <div class="flex items-center justify-between">
                    <div class="flex items-center">
                        <div class="p-2 bg-gradient-to-br from-blue-600/20 to-blue-500/10 rounded-lg border border-blue-500/30 mr-3">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 text-blue-400" viewBox="0 0 20 20" fill="currentColor">
                                <path d="M5 4a1 1 0 00-2 0v7.268a2 2 0 000 3.464V16a1 1 0 102 0v-1.268a2 2 0 000-3.464V4zM11 4a1 1 0 10-2 0v1.268a2 2 0 000 3.464V16a1 1 0 102 0V8.732a2 2 0 000-3.464V4zM16 3a1 1 0 011 1v7.268a2 2 0 010 3.464V16a1 1 0 11-2 0v-1.268a2 2 0 010-3.464V4a1 1 0 011-1z" />
                            </svg>
                        </div>
                        <div>
                            <h2 class="text-xl font-bold text-white">{{ props.editMode ? `Edit Trade #${props.tradeId}` : 'Add New Trade' }}</h2>
                            <p class="text-sm text-gray-400 mt-1">
                                {{ props.editMode ? 'Update trade details' : 'Enter your trade information' }}
                                <span v-if="isConfluenceTrade" class="text-blue-300 font-medium"> • Confluence Based</span>
                            </p>
                        </div>
                    </div>
                    <button @click="emit('close')" class="p-2 rounded-lg hover:bg-gray-700/50 transition-all duration-200 border border-gray-700/30 backdrop-blur-sm text-gray-400 hover:text-white">
                        <svg class="h-5 w-5" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <!-- Modal Body -->
            <div class="p-6 flex-1 overflow-y-auto">
                <!-- Tabs -->
                <div class="border-b border-gray-700/30 mb-6">
                    <nav class="-mb-px flex space-x-8">
                        <button
                            @click="activeTab = 'regular'"
                            class="py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200"
                            :class="activeTab === 'regular' ? 'border-blue-500 text-blue-400' : 'border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600'"
                        >
                            Regular Data
                        </button>
                        <button
                            @click="activeTab = 'advanced'"
                            class="py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200"
                            :class="activeTab === 'advanced' ? 'border-blue-500 text-blue-400' : 'border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600'"
                        >
                            Advanced Data
                        </button>
                        <button
                            @click="activeTab = 'screenshots'"
                            class="py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200"
                            :class="activeTab === 'screenshots' ? 'border-blue-500 text-blue-400' : 'border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600'"
                        >
                            Screenshots
                        </button>
                        <button
                            v-if="isConfluenceTrade"
                            @click="activeTab = 'confluence'"
                            class="py-4 px-1 border-b-2 font-medium text-sm transition-all duration-200"
                            :class="activeTab === 'confluence' ? 'border-blue-500 text-blue-400' : 'border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600'"
                        >
                            <div class="flex items-center space-x-1">
                                <span>Confluence Data</span>
                                <div class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                            </div>
                        </button>
                    </nav>
                </div>

                <!-- Regular Data Tab -->
                <div v-if="activeTab === 'regular'">
                    <h3 class="text-lg font-bold text-white mb-6">General Trade Data</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Left Column -->
                        <div>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Entry Date*</label>
                                <div class="flex space-x-2">
                                    <input
                                        type="date"
                                        class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                        v-model="formData.entry_date_date"
                                        required
                                    />
                                    <input
                                        type="time"
                                        class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                        v-model="formData.entry_date_time"
                                        required
                                    />
                                </div>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Instrument*</label>
                                <select
                                    class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.instrument"
                                    required
                                >
                                    <option value="EURUSD">EUR/USD</option>
                                    <option value="EURJPY">EUR/JPY</option>
                                    <option value="GBPUSD">GBP/USD</option>
                                    <option value="GBPJPY">GBP/JPY</option>
                                    <option value="USDJPY">USD/JPY</option>
                                    <option value="XAUUSD">XAU/USD</option>
                                    <option value="AUDUSD">AUD/USD</option>
                                    <option value="NZDUSD">NZD/USD</option>
                                    <option value="USDCAD">USD/CAD</option>
                                    <option value="USDCHF">USD/CHF</option>
                                </select>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Setup</label>
                                <select
                                    class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.setup"
                                >
                                    <option value="Default Setup">Default Setup</option>
                                    <option value="Confluence Analysis">Confluence Analysis</option>
                                    <option value="Price Action">Price Action</option>
                                    <option value="Trend Following">Trend Following</option>
                                    <option value="Breakout">Breakout</option>
                                    <option value="SR Bounce">SR Bounce</option>
                                </select>
                            </div>

                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Direction*</label>
                                <div class="flex rounded-lg shadow-sm">
                                    <button
                                        type="button"
                                        class="w-full inline-flex justify-center items-center py-3 px-4 border rounded-l-lg text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500/20 transition-all duration-200"
                                        :class="formData.direction === 'Long' ? 'bg-gradient-to-br from-green-900/30 to-green-800/20 text-green-300 border-green-700/50' : 'bg-gray-800/50 text-gray-300 border-gray-700/50 hover:bg-gray-700/50'"
                                        @click="formData.direction = 'Long'"
                                    >
                                        <div class="w-2 h-2 bg-green-400 rounded-full mr-2"></div>
                                        Long
                                    </button>
                                    <button
                                        type="button"
                                        class="w-full inline-flex justify-center items-center py-3 px-4 border rounded-r-lg text-sm font-medium focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500/20 transition-all duration-200"
                                        :class="formData.direction === 'Short' ? 'bg-gradient-to-br from-red-900/30 to-red-800/20 text-red-300 border-red-700/50' : 'bg-gray-800/50 text-gray-300 border-gray-700/50 hover:bg-gray-700/50'"
                                        @click="formData.direction = 'Short'"
                                    >
                                        <div class="w-2 h-2 bg-red-400 rounded-full mr-2"></div>
                                        Short
                                    </button>
                                </div>
                            </div>
                        </div>

                        <!-- Right Column -->
                        <div>
                            <div class="mb-6">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Trade Type*</label>
                                <select
                                    class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.trade_type"
                                    required
                                >
                                    <option value="Spot">Spot</option>
                                    <option value="Futures">Futures</option>
                                    <option value="Options">Options</option>
                                </select>
                            </div>

                            <div v-if="formData.trade_type === 'Options'" class="mb-6">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Option Type</label>
                                <select
                                    class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.option_type"
                                >
                                    <option value="Call">Call</option>
                                    <option value="Put">Put</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <div class="w-full h-px bg-gradient-to-r from-transparent via-gray-700/50 to-transparent my-8"></div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                        <!-- Trade Entry -->
                        <div class="bg-gradient-to-br from-gray-800/30 to-gray-900/30 rounded-xl p-6 border border-gray-700/30">
                            <h4 class="text-md font-semibold text-white mb-4 flex items-center">
                                <div class="w-2 h-2 bg-blue-400 rounded-full mr-2"></div>
                                Trade Entry
                            </h4>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Entry Price*</label>
                                <input
                                    type="number"
                                    step="0.00001"
                                    class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.entry_price"
                                    required
                                />
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Volume/Quantity*</label>
                                <input
                                    type="number"
                                    step="0.01"
                                    min="0.01"
                                    class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.volume"
                                    required
                                    placeholder="Enter trade volume (e.g., 0.10)"
                                />
                                <p class="text-xs text-gray-500 mt-1">This is your trade size/volume</p>
                            </div>
                        </div>

                        <!-- Trade Exit -->
                        <div class="bg-gradient-to-br from-gray-800/30 to-gray-900/30 rounded-xl p-6 border border-gray-700/30">
                            <h4 class="text-md font-semibold text-white mb-4 flex items-center">
                                <div class="w-2 h-2 bg-purple-400 rounded-full mr-2"></div>
                                Trade Exit
                            </h4>
                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Exit Date</label>
                                <div class="flex space-x-2">
                                    <input
                                        type="date"
                                        class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                        v-model="formData.exit_date_date"
                                    />
                                    <input
                                        type="time"
                                        class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                        v-model="formData.exit_date_time"
                                    />
                                </div>
                            </div>

                            <div class="mb-4">
                                <label class="block text-sm font-medium text-gray-300 mb-2">Exit Price</label>
                                <input
                                    type="number"
                                    step="0.00001"
                                    class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.exit_price"
                                />
                            </div>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 mt-6">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Stop Loss</label>
                            <input
                                type="number"
                                step="0.00001"
                                class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                v-model="formData.stop_loss"
                            />
                        </div>

                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Take Profit</label>
                            <input
                                type="number"
                                step="0.00001"
                                class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                v-model="formData.take_profit"
                            />
                        </div>
                    </div>

                    <div class="mt-8">
                        <label class="block text-sm font-medium text-gray-300 mb-2">Personal Notes</label>
                        <textarea
                            rows="4"
                            class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white shadow-sm focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                            v-model="formData.notes"
                            placeholder="Add your personal notes about this trade here..."
                        ></textarea>
                    </div>
                </div>

                <!-- Advanced Data Tab -->
                <div v-if="activeTab === 'advanced'">
                    <h3 class="text-lg font-bold text-white mb-6">Advanced Trade Information</h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
                        <div class="bg-gradient-to-br from-green-900/20 to-green-800/10 rounded-xl p-6 border border-green-700/30">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Profit</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-400 sm:text-sm">$</span>
                                </div>
                                <input
                                    type="number"
                                    step="0.01"
                                    class="block w-full pl-8 rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.profit"
                                />
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-blue-900/20 to-blue-800/10 rounded-xl p-6 border border-blue-700/30">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Pips</label>
                            <input
                                type="number"
                                step="0.1"
                                class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                v-model="formData.pips"
                            />
                        </div>

                        <div class="bg-gradient-to-br from-orange-900/20 to-orange-800/10 rounded-xl p-6 border border-orange-700/30">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Commissions</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-400 sm:text-sm">$</span>
                                </div>
                                <input
                                    type="number"
                                    step="0.01"
                                    class="block w-full pl-8 rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-orange-500/50 focus:ring-2 focus:ring-orange-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.commissions"
                                />
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-purple-900/20 to-purple-800/10 rounded-xl p-6 border border-purple-700/30">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Swap</label>
                            <div class="relative">
                                <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                                    <span class="text-gray-400 sm:text-sm">$</span>
                                </div>
                                <input
                                    type="number"
                                    step="0.01"
                                    class="block w-full pl-8 rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-purple-500/50 focus:ring-2 focus:ring-purple-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                    v-model="formData.swap"
                                />
                            </div>
                        </div>

                        <div class="bg-gradient-to-br from-blue-900/20 to-blue-800/10 rounded-xl p-6 border border-blue-700/30">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Grade Override</label>
                            <select
                                class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                v-model="formData.confluence_grade"
                            >
                                <option value="">Auto-calculated</option>
                                <option value="A+">A+</option>
                                <option value="A">A</option>
                                <option value="B+">B+</option>
                                <option value="B">B</option>
                                <option value="C+">C+</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>

                        <div class="bg-gradient-to-br from-purple-900/20 to-purple-800/10 rounded-xl p-6 border border-purple-700/30">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Risk Level Override</label>
                            <select
                                class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-purple-500/50 focus:ring-2 focus:ring-purple-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                v-model="formData.confluence_risk_level"
                            >
                                <option value="">Auto-calculated</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>

                    <!-- Confluence Factors Display -->
                    <div class="mt-6 p-6 bg-gradient-to-br from-gray-800/30 to-gray-900/30 rounded-xl border border-gray-700/30">
                        <h4 class="text-md font-semibold text-white mb-4">Active Confluence Factors</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                            <template v-if="formData.confluence_factors">
                                <div
                                    v-for="(value, factor) in formData.confluence_factors"
                                    :key="factor"
                                    v-if="value"
                                    class="px-3 py-2 bg-blue-900/30 text-blue-300 rounded-lg border border-blue-700/40 text-sm"
                                >
                                    {{ formatFactorName(factor) }}
                                </div>
                            </template>
                            <div v-if="!formData.confluence_factors || Object.keys(formData.confluence_factors).length === 0" class="text-gray-400 text-sm">
                                No confluence factors available
                            </div>
                        </div>
                    </div>

                    <!-- Note about confluence data -->
                    <div v-if="isConfluenceTrade" class="mt-6 p-4 bg-yellow-900/20 border border-yellow-700/40 rounded-lg">
                        <p class="text-yellow-300 text-sm">
                            <svg class="w-4 h-4 inline mr-2" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                            </svg>
                            This trade was created from confluence analysis. You can override the calculated values above if needed.
                        </p>
                    </div>
                </div>

                <!-- Screenshots Tab -->
                <div v-if="activeTab === 'screenshots'">
                    <h3 class="text-lg font-bold text-white mb-6">Trade Screenshots</h3>

                    <div class="border-2 border-gray-700/50 border-dashed rounded-2xl p-12 text-center bg-gradient-to-br from-gray-800/20 to-gray-900/20 backdrop-blur-sm">
                        <div class="p-4 bg-gradient-to-br from-gray-800/50 to-gray-700/30 rounded-xl inline-block mb-4">
                            <svg class="w-12 h-12 text-gray-400" stroke="currentColor" fill="none" viewBox="0 0 48 48" aria-hidden="true">
                                <path d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </div>
                        <div class="mt-4 flex text-sm text-gray-400 justify-center">
                            <label for="file-upload" class="relative cursor-pointer bg-gradient-to-r from-blue-600/20 to-blue-500/10 rounded-lg px-4 py-2 font-medium text-blue-400 hover:text-blue-300 focus-within:outline-none focus-within:ring-2 focus-within:ring-offset-2 focus-within:ring-blue-500/20 border border-blue-500/30 backdrop-blur-sm transition-all duration-200">
                                <span>Upload screenshots</span>
                                <input id="file-upload" name="file-upload" type="file" class="sr-only" multiple @change="handleFileUpload" />
                            </label>
                            <p class="pl-4 flex items-center">or drag and drop</p>
                        </div>
                        <p class="text-xs text-gray-500 mt-2">PNG, JPG, GIF up to 10MB</p>
                    </div>

                    <div class="mt-8 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                        <div v-for="(screenshot, index) in screenshots" :key="index" class="relative border border-gray-700/50 rounded-xl overflow-hidden bg-gradient-to-br from-gray-800/30 to-gray-900/30 backdrop-blur-sm">
                            <img :src="screenshot.url" alt="Trade screenshot" class="w-full h-40 object-cover" />
                            <button
                                @click="removeScreenshot(index)"
                                class="absolute top-2 right-2 bg-gradient-to-br from-red-600/80 to-red-700/80 text-white rounded-full p-1.5 hover:from-red-700 hover:to-red-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500/20 backdrop-blur-sm transition-all duration-200"
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Confluence Data Tab -->
                <div v-if="activeTab === 'confluence' && isConfluenceTrade">
                    <h3 class="text-lg font-bold text-white mb-6">Confluence Analysis Data</h3>

                    <!-- Confluence Summary -->
                    <div class="mb-6 p-6 bg-gradient-to-br from-blue-900/20 to-blue-800/10 rounded-xl border border-blue-700/30">
                        <h4 class="text-md font-semibold text-blue-300 mb-4">Analysis Summary</h4>
                        <div class="grid grid-cols-2 gap-4 text-sm">
                            <div>
                                <span class="text-gray-400">Score:</span>
                                <span class="text-white font-bold ml-2">{{ formData.confluence_score }}%</span>
                            </div>
                            <div>
                                <span class="text-gray-400">Grade:</span>
                                <span class="text-white font-bold ml-2">{{ formData.confluence_grade }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400">Risk Level:</span>
                                <span class="text-white font-medium ml-2">{{ formData.confluence_risk_level }}</span>
                            </div>
                            <div>
                                <span class="text-gray-400">Analysis Type:</span>
                                <span class="text-blue-300 font-medium ml-2">Confluence Based</span>
                            </div>
                        </div>
                    </div>

                    <!-- Manual Score Override -->
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                        <div class="bg-gradient-to-br from-green-900/20 to-green-800/10 rounded-xl p-6 border border-green-700/30">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Confluence Score Override</label>
                            <input
                                type="number"
                                min="0"
                                max="100"
                                class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-green-500/50 focus:ring-2 focus:ring-green-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                v-model="formData.confluence_score"
                                placeholder="Auto-filled from analysis"
                            />
                            <p class="text-xs text-gray-500 mt-1">Leave blank to use calculated score</p>
                        </div>

                        <div class="bg-gradient-to-br from-blue-900/20 to-blue-800/10 rounded-xl p-6 border border-blue-700/30">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Grade Override</label>
                            <select
                                class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-blue-500/50 focus:ring-2 focus:ring-blue-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                v-model="formData.confluence_grade"
                            >
                                <option value="">Auto-calculated</option>
                                <option value="A+">A+</option>
                                <option value="A">A</option>
                                <option value="B+">B+</option>
                                <option value="B">B</option>
                                <option value="C+">C+</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>

                        <div class="bg-gradient-to-br from-purple-900/20 to-purple-800/10 rounded-xl p-6 border border-purple-700/30">
                            <label class="block text-sm font-medium text-gray-300 mb-2">Risk Level Override</label>
                            <select
                                class="block w-full rounded-lg bg-gray-800/50 border border-gray-700/50 text-white focus:border-purple-500/50 focus:ring-2 focus:ring-purple-500/20 sm:text-sm backdrop-blur-sm transition-all duration-200"
                                v-model="formData.confluence_risk_level"
                            >
                                <option value="">Auto-calculated</option>
                                <option value="low">Low</option>
                                <option value="medium">Medium</option>
                                <option value="high">High</option>
                            </select>
                        </div>
                    </div>

                    <!-- Detailed Confluence Factors -->
                    <div class="mt-6 p-6 bg-gradient-to-br from-gray-800/30 to-gray-900/30 rounded-xl border border-gray-700/30">
                        <h4 class="text-md font-semibold text-white mb-4">Confluence Factors Breakdown</h4>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                            <template v-if="formData.confluence_factors">
                                <div
                                    v-for="(value, factor) in formData.confluence_factors"
                                    :key="factor"
                                    class="flex items-center justify-between px-4 py-3 rounded-lg border transition-all duration-200"
                                    :class="value ? 'bg-green-900/30 text-green-300 border-green-700/40' : 'bg-gray-800/30 text-gray-400 border-gray-700/40'"
                                >
                                    <span class="text-sm font-medium">{{ formatFactorName(factor) }}</span>
                                    <div class="flex items-center">
                                        <div
                                            class="w-3 h-3 rounded-full transition-all duration-200"
                                            :class="value ? 'bg-green-400' : 'bg-gray-500'"
                                        ></div>
                                    </div>
                                </div>
                            </template>
                            <div v-if="!formData.confluence_factors || Object.keys(formData.confluence_factors).length === 0" class="col-span-full text-gray-400 text-sm text-center py-8">
                                No confluence factors data available
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal Footer -->
            <div class="flex justify-between items-center px-6 py-4 bg-gradient-to-r from-gray-900/50 to-gray-800/50 border-t border-gray-700/30 rounded-b-2xl">
                <button
                    type="button"
                    class="inline-flex justify-center py-3 px-6 border border-gray-700/50 shadow-sm text-sm font-medium rounded-lg text-gray-300 bg-gray-800/50 hover:bg-gray-700/50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-gray-500/20 backdrop-blur-sm transition-all duration-200"
                    @click="emit('close')"
                >
                    Cancel
                </button>
                <button
                    type="button"
                    class="inline-flex justify-center py-3 px-8 border border-transparent shadow-sm text-sm font-medium rounded-lg text-white bg-gradient-to-r from-blue-600 to-blue-700 hover:from-blue-700 hover:to-blue-800 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500/20 transition-all duration-200"
                    @click="handleSubmit"
                    :disabled="isSubmitting"
                >
                    <svg v-if="isSubmitting" class="animate-spin -ml-1 mr-3 h-4 w-4 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    <svg v-else class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    {{ isSubmitting ? 'Saving...' : 'Save Trade' }}
                </button>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, reactive, onMounted, computed, watch } from 'vue'

const props = defineProps({
    show: {
        type: Boolean,
        default: false
    },
    form: {
        type: Object,
        required: true
    },
    editMode: {
        type: Boolean,
        default: false
    },
    tradeId: {
        type: [String, Number],
        default: null
    },
    // Add missing props that were causing warnings
    initialCollapsed: {
        type: Boolean,
        default: false
    },
    isMobileOpen: {
        type: Boolean,
        default: false
    }
})

// Add missing emits that were causing warnings
const emit = defineEmits([
    'close',
    'submit',
    'toggleCollapse',
    'closeMobile'
])

const activeTab = ref('regular')
const screenshots = ref([])
const isInitialized = ref(false)
const isSubmitting = ref(false)

// FIXED: Create a reactive form data object with proper field mapping
const formData = reactive({
    entry_date_date: '',
    entry_date_time: '',
    exit_date_date: '',
    exit_date_time: '',
    instrument: 'EURUSD',
    trade_type: 'Spot',
    option_type: null,
    setup: 'Default Setup',
    direction: 'Long',
    entry_price: '',
    exit_price: '',
    volume: '', // FIXED: Use volume instead of quantity
    stop_loss: null,
    take_profit: null,
    profit: null,
    pips: null,
    commissions: null,
    swap: null,
    notes: '',
    is_favorite: false,
    // Add confluence fields
    confluence_score: null,
    confluence_grade: null,
    confluence_factors: null,
    confluence_risk_level: null,
    confluence_analysis: false
})

// Computed properties
const isConfluenceTrade = computed(() => {
    return formData.confluence_analysis === true;
})

// Helper function to format factor names
const formatFactorName = (factor) => {
    return factor.replace(/([A-Z])/g, ' $1')
        .replace(/^./, str => str.toUpperCase())
        .replace(/_/g, ' ');
}

// Function to update formData with confluence data
const updateFormDataWithConfluence = (form) => {
    console.log('🔄 Updating formData with confluence data:', form);

    // Map all the basic fields
    formData.entry_date_date = form.entry_date_date || formData.entry_date_date;
    formData.entry_date_time = form.entry_date_time || formData.entry_date_time;
    formData.instrument = form.instrument || form.symbol || formData.instrument;
    formData.setup = form.setup || formData.setup;
    formData.direction = form.direction || formData.direction;
    formData.trade_type = form.trade_type || formData.trade_type;
    formData.notes = form.notes || formData.notes;
    formData.volume = form.volume || form.quantity || formData.volume; // FIXED: Handle both volume and quantity

    // CRITICAL: Set confluence fields
    formData.confluence_analysis = form.confluence_analysis;
    formData.confluence_score = form.confluence_score;
    formData.confluence_grade = form.confluence_grade;
    formData.confluence_factors = form.confluence_factors;
    formData.confluence_risk_level = form.confluence_risk_level;

    console.log('✅ FormData updated with confluence data:', {
        confluence_analysis: formData.confluence_analysis,
        confluence_score: formData.confluence_score,
        confluence_grade: formData.confluence_grade,
        instrument: formData.instrument,
        direction: formData.direction,
        setup: formData.setup,
        volume: formData.volume // FIXED: Log volume
    });
}

// Function to update formData with regular data
const updateFormDataRegular = (form) => {
    console.log('🔄 Updating formData with regular data:', form);

    // Handle date fields
    if (form.trade_date) {
        const date = new Date(form.trade_date);
        formData.entry_date_date = date.toISOString().split('T')[0];
        formData.entry_date_time = date.toTimeString().slice(0, 5);
    }

    // Map basic fields
    if (form.symbol) formData.instrument = form.symbol;
    if (form.instrument) formData.instrument = form.instrument;
    if (form.direction) formData.direction = form.direction;
    if (form.volume) formData.volume = form.volume; // FIXED: Map volume properly
    if (form.quantity) formData.volume = form.quantity; // FIXED: Map quantity to volume
    if (form.setup) formData.setup = form.setup;
    if (form.trade_type) formData.trade_type = form.trade_type;
    if (form.notes) formData.notes = form.notes;
    if (form.entry_price) formData.entry_price = form.entry_price;
    if (form.exit_price) formData.exit_price = form.exit_price;
    if (form.stop_loss) formData.stop_loss = form.stop_loss;
    if (form.take_profit) formData.take_profit = form.take_profit;
    if (form.profit) formData.profit = form.profit;
    if (form.pips) formData.pips = form.pips;
    if (form.commissions) formData.commissions = form.commissions;
    if (form.swap) formData.swap = form.swap;

    // Map confluence fields if they exist
    if (form.confluence_analysis !== undefined) formData.confluence_analysis = form.confluence_analysis;
    if (form.confluence_score) formData.confluence_score = form.confluence_score;
    if (form.confluence_grade) formData.confluence_grade = form.confluence_grade;
    if (form.confluence_factors) formData.confluence_factors = form.confluence_factors;
    if (form.confluence_risk_level) formData.confluence_risk_level = form.confluence_risk_level;
}

// Watch for confluence analysis changes and auto-switch tab
watch(() => formData.confluence_analysis, (newValue) => {
    if (newValue && activeTab.value === 'regular') {
        // Auto-switch to confluence tab when confluence data is loaded
        setTimeout(() => {
            activeTab.value = 'confluence';
        }, 100);
    }
})

// CRITICAL: Watch for form changes and update formData accordingly
watch(() => props.form, (newForm) => {
    if (!newForm) return;

    console.log('👀 Form changed, updating formData...', newForm);

    // Check if this is confluence data being passed in
    if (newForm.confluence_analysis === true) {
        console.log('🎯 Confluence data detected in form change!');
        updateFormDataWithConfluence(newForm);
        activeTab.value = 'confluence';
    } else {
        // Regular form update
        updateFormDataRegular(newForm);
    }
}, { deep: true, immediate: true })

// Simplified onMounted - just set defaults if needed
onMounted(() => {
    console.log('🔧 TradeModal onMounted');

    // Only set defaults if we're creating a new trade and no form data exists
    if (!props.editMode && (!props.form || Object.keys(props.form).length === 0)) {
        const today = new Date()
        formData.entry_date_date = today.toISOString().split('T')[0]
        formData.entry_date_time = today.toTimeString().slice(0, 5)
        console.log('⏰ Set default date/time for new trade');
    }

    isInitialized.value = true;
})

const handleFileUpload = (event) => {
    const files = event.target.files
    if (!files.length) return

    // In a real app, you would upload the files to your server
    // For demo purposes, we'll just create local URLs
    for (let i = 0; i < files.length; i++) {
        const file = files[i]
        const reader = new FileReader()

        reader.onload = (e) => {
            screenshots.value.push({
                name: file.name,
                url: e.target.result
            })
        }

        reader.readAsDataURL(file)
    }
}

const removeScreenshot = (index) => {
    screenshots.value.splice(index, 1)
}

// FIXED: Enhanced handleSubmit with better validation and field mapping
const handleSubmit = () => {
    console.log('🚀 Starting handleSubmit with formData:', formData);

    // Set submitting state
    isSubmitting.value = true;

    try {
        // CRITICAL: Ensure required fields are present and valid
        const volume = parseFloat(formData.volume);
        const entry_price = parseFloat(formData.entry_price);

        if (!formData.instrument) {
            throw new Error('Instrument/Symbol is required');
        }

        if (!formData.entry_date_date || !formData.entry_date_time) {
            throw new Error('Entry date and time are required');
        }

        if (!volume || volume <= 0) {
            throw new Error('Volume/Quantity must be greater than 0');
        }

        if (!entry_price || entry_price <= 0) {
            throw new Error('Entry price must be greater than 0');
        }

        // Format the data for submission with proper field mapping
        const formattedData = {
            trade_date: `${formData.entry_date_date}T${formData.entry_date_time}:00`,
            symbol: formData.instrument, // Map instrument to symbol for Laravel
            type: formData.direction === 'Long' ? 'BUY' : 'SELL',
            volume: volume, // CRITICAL: This is what Laravel expects
            entry_price: entry_price,
            exit_price: formData.exit_price ? parseFloat(formData.exit_price) : null,
            stop_loss: formData.stop_loss ? parseFloat(formData.stop_loss) : null,
            take_profit: formData.take_profit ? parseFloat(formData.take_profit) : null,
            profit: formData.profit ? parseFloat(formData.profit) : null,
            pips: formData.pips ? parseFloat(formData.pips) : null,
            commissions: formData.commissions ? parseFloat(formData.commissions) : null,
            swap: formData.swap ? parseFloat(formData.swap) : null,
            setup: formData.setup,
            direction: formData.direction,
            trade_type: formData.trade_type,
            option_type: formData.option_type,
            is_favorite: formData.is_favorite,
            notes: formData.notes,

            // CRITICAL: Include ALL confluence data
            confluence_analysis: formData.confluence_analysis || false,
            confluence_score: formData.confluence_score,
            confluence_grade: formData.confluence_grade,
            confluence_factors: formData.confluence_factors,
            confluence_risk_level: formData.confluence_risk_level,

            // Include confluence analysis data if it's a confluence trade
            confluence_analysis_data: formData.confluence_analysis ? {
                ...(props.form.confluence_analysis_data || {}),
                confluence_factors: formData.confluence_factors,
                score: formData.confluence_score,
                grade: formData.confluence_grade,
                risk_level: formData.confluence_risk_level
            } : null,

            screenshots: screenshots.value
        }

        console.log('✅ Final formatted data for submission:', formattedData);

        // Update the parent form with all the formatted data
        Object.keys(formattedData).forEach(key => {
            props.form[key] = formattedData[key];
        });

        console.log('🎯 Final parent form state before emit:', props.form);

        // Emit the submit event
        emit('submit');

    } catch (error) {
        console.error('❌ Form validation error:', error.message);
        alert(`Please fix the following error: ${error.message}`);
    } finally {
        // Reset submitting state after a delay
        setTimeout(() => {
            isSubmitting.value = false;
        }, 1000);
    }
}
</script>

<style scoped>
.transition-all {
    transition: all 0.2s ease;
}

/* Custom scrollbar styles */
::-webkit-scrollbar {
    width: 6px;
    height: 6px;
}

::-webkit-scrollbar-track {
    background: rgba(31, 41, 55, 0.2);
    border-radius: 3px;
}

::-webkit-scrollbar-thumb {
    background: rgba(107, 114, 128, 0.5);
    border-radius: 3px;
}

::-webkit-scrollbar-thumb:hover {
    background: rgba(107, 114, 128, 0.7);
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
    box-shadow: 0 0 0 3px rgba(59, 130, 246, 0.1);
}

/* Loading states */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Responsive design improvements */
@media (max-width: 768px) {
    .trade-modal {
        margin: 1rem;
        max-height: calc(100vh - 2rem);
    }

    .grid-cols-2 {
        grid-template-columns: 1fr;
    }
}
</style>
