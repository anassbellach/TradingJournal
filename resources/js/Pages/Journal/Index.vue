<template>
    <div :class="[
        'rounded-2xl shadow-2xl border h-full flex flex-col backdrop-blur-sm',
        isDark ? 'bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-100 border-gray-700/30' : 'bg-gradient-to-br from-white via-slate-50 to-blue-50 text-slate-900 border-slate-200/80'
    ]">
        <!-- Compact Premium Header -->
        <div :class="[
            'p-3 rounded-t-2xl border-b backdrop-blur-sm',
            isDark ? 'bg-gradient-to-r from-gray-800/80 via-gray-700/60 to-gray-800/80 border-gray-700/40' : 'bg-gradient-to-r from-slate-50/95 via-white/90 to-blue-50/95 border-slate-200/60'
        ]">
            <div class="flex items-center space-x-3">
                <!-- Compact Logo/Icon -->
                <div :class="[
                    'w-8 h-8 rounded-lg flex items-center justify-center shadow border backdrop-blur-sm',
                    isDark ? 'bg-gradient-to-br from-blue-600 to-blue-700 border-blue-500/30' : 'bg-gradient-to-br from-blue-500 to-blue-600 border-blue-400/30'
                ]">
                    <svg class="w-4 h-4 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                </div>
                <div>
                    <h1 :class="['text-lg font-bold bg-gradient-to-r bg-clip-text text-transparent', isDark ? 'from-white to-gray-300' : 'from-slate-900 to-slate-700']">
                        Trade Journal
                    </h1>
                    <p :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-slate-600']">
                        Professional Analytics
                    </p>
                </div>
            </div>
        </div>

        <!-- Compact Filters Panel -->
        <div v-if="showFilters" :class="[
            'p-3 border-b backdrop-blur-sm transition-all duration-300',
            isDark ? 'bg-gradient-to-r from-gray-800/50 via-gray-700/30 to-gray-800/50 border-gray-700/40' : 'bg-gradient-to-r from-slate-50/80 via-white/70 to-blue-50/80 border-slate-200/60'
        ]">
            <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                <div class="space-y-1">
                    <label :class="['block text-xs font-semibold', isDark ? 'text-gray-300' : 'text-slate-700']">Trade Type</label>
                    <select v-model="filters.tradeType" :class="[
                        'w-full rounded-lg border text-xs py-2 px-3 font-medium backdrop-blur-sm transition-all duration-200 focus:ring-2',
                        isDark ? 'bg-gray-800/80 border-gray-600/50 text-gray-200 focus:ring-blue-500' : 'bg-white/90 border-slate-300 text-slate-900 focus:ring-blue-500'
                    ]">
                        <option value="">All Types</option>
                        <option value="confluence">Confluence</option>
                        <option value="manual">Manual</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label :class="['block text-xs font-semibold', isDark ? 'text-gray-300' : 'text-slate-700']">Performance</label>
                    <select v-model="filters.confluenceScore" :class="[
                        'w-full rounded-lg border text-xs py-2 px-3 font-medium backdrop-blur-sm transition-all duration-200 focus:ring-2',
                        isDark ? 'bg-gray-800/80 border-gray-600/50 text-gray-200 focus:ring-blue-500' : 'bg-white/90 border-slate-300 text-slate-900 focus:ring-blue-500'
                    ]">
                        <option value="">All Performance</option>
                        <option value="high">High (80%+)</option>
                        <option value="medium">Medium (60-79%)</option>
                        <option value="low">Low (<60%)</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label :class="['block text-xs font-semibold', isDark ? 'text-gray-300' : 'text-slate-700']">Grade</label>
                    <select v-model="filters.grade" :class="[
                        'w-full rounded-lg border text-xs py-2 px-3 font-medium backdrop-blur-sm transition-all duration-200 focus:ring-2',
                        isDark ? 'bg-gray-800/80 border-gray-600/50 text-gray-200 focus:ring-blue-500' : 'bg-white/90 border-slate-300 text-slate-900 focus:ring-blue-500'
                    ]">
                        <option value="">All Grades</option>
                        <option value="A+">A+</option>
                        <option value="A">A</option>
                        <option value="B+">B+</option>
                        <option value="B">B</option>
                        <option value="C">C</option>
                    </select>
                </div>

                <div class="space-y-1">
                    <label :class="['block text-xs font-semibold', isDark ? 'text-gray-300' : 'text-slate-700']">Instrument</label>
                    <select v-model="filters.symbol" :class="[
                        'w-full rounded-lg border text-xs py-2 px-3 font-medium backdrop-blur-sm transition-all duration-200 focus:ring-2',
                        isDark ? 'bg-gray-800/80 border-gray-600/50 text-gray-200 focus:ring-blue-500' : 'bg-white/90 border-slate-300 text-slate-900 focus:ring-blue-500'
                    ]">
                        <option value="">All Instruments</option>
                        <option v-for="symbol in uniqueSymbols" :key="symbol" :value="symbol">{{ symbol }}</option>
                    </select>
                </div>
            </div>

            <!-- Compact Filter Actions -->
            <div class="mt-3 flex justify-between items-center">
                <div :class="['text-xs font-medium', isDark ? 'text-gray-400' : 'text-slate-600']">
                    {{ filteredTrades.length }} of {{ trades?.length || 0 }} trades
                </div>
                <button
                    @click="clearFilters"
                    :class="[
                        'px-3 py-1 rounded-lg transition-all duration-200 font-medium border text-xs hover:scale-105',
                        isDark ? 'bg-gray-700 hover:bg-gray-600 border-gray-600/50 text-gray-200' : 'bg-slate-200 hover:bg-slate-300 border-slate-300 text-slate-700'
                    ]"
                >
                    Clear Filters
                </button>
            </div>
        </div>

        <!-- Compact Statistics Dashboard -->
        <div v-if="filteredTrades && filteredTrades.length > 0" :class="[
            'p-3 border-b backdrop-blur-sm',
            isDark ? 'bg-gradient-to-r from-gray-800/30 via-gray-700/20 to-gray-800/30 border-gray-700/40' : 'bg-gradient-to-r from-slate-50/60 via-white/50 to-blue-50/60 border-slate-200/60'
        ]">
            <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-3">
                <!-- Total Trades -->
                <div :class="[
                    'text-center p-2 rounded-lg border backdrop-blur-sm shadow hover:shadow-lg transition-all duration-300',
                    isDark ? 'bg-gray-800/60 border-gray-600/40' : 'bg-white/80 border-slate-200/60'
                ]">
                    <div :class="['text-lg font-bold', isDark ? 'text-white' : 'text-slate-900']">
                        {{ stats.completedTrades }}
                    </div>
                    <div :class="['text-xs font-semibold uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-slate-600']">
                        Trades
                    </div>
                </div>

                <!-- Total P&L -->
                <div :class="[
                    'text-center p-2 rounded-lg border backdrop-blur-sm shadow hover:shadow-lg transition-all duration-300',
                    stats.totalPL >= 0 ?
                        (isDark ? 'bg-green-900/40 border-green-700/40' : 'bg-green-50/80 border-green-200/60') :
                        (isDark ? 'bg-red-900/40 border-red-700/40' : 'bg-red-50/80 border-red-200/60')
                ]">
                    <div :class="[
                        'text-lg font-bold',
                        stats.totalPL >= 0 ? 'text-green-400' : 'text-red-400'
                    ]">
                        {{ formatCurrency(stats.totalPL) }}
                    </div>
                    <div :class="['text-xs font-semibold uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-slate-600']">
                        P&L
                    </div>
                </div>

                <!-- Win Rate -->
                <div :class="[
                    'text-center p-2 rounded-lg border backdrop-blur-sm shadow hover:shadow-lg transition-all duration-300',
                    isDark ? 'bg-blue-900/40 border-blue-700/40' : 'bg-blue-50/80 border-blue-200/60'
                ]">
                    <div class="text-lg font-bold text-blue-400">
                        {{ stats.winRate }}
                    </div>
                    <div :class="['text-xs font-semibold uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-slate-600']">
                        Win Rate
                    </div>
                </div>

                <!-- Confluence Trades -->
                <div :class="[
                    'text-center p-2 rounded-lg border backdrop-blur-sm shadow hover:shadow-lg transition-all duration-300',
                    isDark ? 'bg-purple-900/40 border-purple-700/40' : 'bg-purple-50/80 border-purple-200/60'
                ]">
                    <div class="text-lg font-bold text-purple-400">
                        {{ stats.confluenceTrades }}
                    </div>
                    <div :class="['text-xs font-semibold uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-slate-600']">
                        Confluence
                    </div>
                </div>

                <!-- Confluence Win Rate -->
                <div :class="[
                    'text-center p-2 rounded-lg border backdrop-blur-sm shadow hover:shadow-lg transition-all duration-300',
                    isDark ? 'bg-emerald-900/40 border-emerald-700/40' : 'bg-emerald-50/80 border-emerald-200/60'
                ]">
                    <div class="text-lg font-bold text-emerald-400">
                        {{ stats.confluenceWinRate }}
                    </div>
                    <div :class="['text-xs font-semibold uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-slate-600']">
                        Conf Win%
                    </div>
                </div>

                <!-- Manual Win Rate -->
                <div :class="[
                    'text-center p-2 rounded-lg border backdrop-blur-sm shadow hover:shadow-lg transition-all duration-300',
                    isDark ? 'bg-amber-900/40 border-amber-700/40' : 'bg-amber-50/80 border-amber-200/60'
                ]">
                    <div class="text-lg font-bold text-amber-400">
                        {{ stats.manualWinRate }}
                    </div>
                    <div :class="['text-xs font-semibold uppercase tracking-wider', isDark ? 'text-gray-400' : 'text-slate-600']">
                        Manual Win%
                    </div>
                </div>
            </div>
        </div>

        <!-- Compact Professional Trading Table -->
        <div class="p-3 flex-1 flex flex-col overflow-hidden">
            <div v-if="filteredTrades && filteredTrades.length > 0" :class="[
                'rounded-xl border overflow-hidden backdrop-blur-sm shadow-lg hover:shadow-xl transition-all duration-300 flex-1 flex flex-col',
                isDark ? 'bg-gray-800/60 border-gray-600/40' : 'bg-white/90 border-slate-200/60'
            ]">
                <div class="overflow-x-auto flex-1">
                    <table class="min-w-full h-full">
                        <!-- Compact Table Header -->
                        <thead :class="[
                            'border-b backdrop-blur-sm sticky top-0 z-10',
                            isDark ? 'bg-gray-800/90 border-gray-600/50' : 'bg-slate-100/90 border-slate-300/60'
                        ]">
                        <tr>
                            <th :class="['px-3 py-2 text-left text-xs font-bold uppercase tracking-wider', isDark ? 'text-gray-300' : 'text-slate-700']">
                                Date
                            </th>
                            <th :class="['px-3 py-2 text-left text-xs font-bold uppercase tracking-wider', isDark ? 'text-gray-300' : 'text-slate-700']">
                                Instrument
                            </th>
                            <th :class="['px-3 py-2 text-left text-xs font-bold uppercase tracking-wider', isDark ? 'text-gray-300' : 'text-slate-700']">
                                Direction
                            </th>
                            <th :class="['px-3 py-2 text-left text-xs font-bold uppercase tracking-wider', isDark ? 'text-gray-300' : 'text-slate-700']">
                                Analysis
                            </th>
                            <th :class="['px-3 py-2 text-left text-xs font-bold uppercase tracking-wider', isDark ? 'text-gray-300' : 'text-slate-700']">
                                Volume
                            </th>
                            <th :class="['px-3 py-2 text-left text-xs font-bold uppercase tracking-wider', isDark ? 'text-gray-300' : 'text-slate-700']">
                                Pips
                            </th>
                            <th :class="['px-3 py-2 text-left text-xs font-bold uppercase tracking-wider', isDark ? 'text-gray-300' : 'text-slate-700']">
                                P&L
                            </th>
                        </tr>
                        </thead>

                        <!-- Compact Table Body -->
                        <tbody :class="['divide-y', isDark ? 'divide-gray-700/50' : 'divide-slate-200/60']">
                        <tr v-for="trade in filteredTrades"
                            :key="trade.id"
                            class="transition-all duration-200 group border-l-2 hover:scale-[1.005] hover:shadow-md"
                            :class="{
                                'bg-gradient-to-r border-green-500/60': trade.profit > 0,
                                'bg-gradient-to-r border-red-500/60': trade.profit < 0,
                                'bg-gradient-to-r border-gray-500/60': trade.profit === 0,
                                ...(isDark ? {
                                    'from-green-900/15 via-green-800/5 to-transparent hover:from-green-900/25': trade.profit > 0,
                                    'from-red-900/15 via-red-800/5 to-transparent hover:from-red-900/25': trade.profit < 0,
                                    'from-gray-800/10 via-gray-700/5 to-transparent hover:from-gray-800/20': trade.profit === 0
                                } : {
                                    'from-green-50/30 via-green-100/10 to-transparent hover:from-green-100/20': trade.profit > 0,
                                    'from-gray-50/20 via-gray-100/10 to-transparent hover:from-gray-100/15': trade.profit === 0
                                })
                            }"
                        >
                            <!-- Date Column -->
                            <td class="px-3 py-3">
                                <div class="flex flex-col">
                                    <span :class="['text-xs font-bold', isDark ? 'text-white' : 'text-slate-900']">
                                        {{ formatDate(trade.trade_date) }}
                                    </span>
                                    <span :class="['text-xs', isDark ? 'text-gray-400' : 'text-slate-500']">
                                        {{ formatTime(trade.trade_date) }}
                                    </span>
                                </div>
                            </td>

                            <!-- Instrument Column -->
                            <td class="px-3 py-3">
                                <div class="flex items-center space-x-2">
                                    <div :class="[
                                        'px-2 py-1 rounded-lg font-bold text-xs border backdrop-blur-sm',
                                        {
                                            'bg-green-800/60 border-green-600/50 text-green-200': trade.profit > 0 && isDark,
                                            'bg-green-100 border-green-300 text-green-800': trade.profit > 0 && !isDark,
                                            'bg-red-800/60 border-red-600/50 text-red-200': trade.profit < 0 && isDark,
                                            'bg-red-100 border-red-300 text-red-800': trade.profit < 0 && !isDark,
                                            'bg-gray-700/60 border-gray-600/50 text-gray-200': trade.profit === 0 && isDark,
                                            'bg-gray-200 border-gray-400 text-gray-800': trade.profit === 0 && !isDark
                                        }
                                    ]">
                                        {{ trade.symbol }}
                                    </div>

                                    <!-- Strategy Badge -->
                                    <div v-if="trade.confluence_analysis_id" :class="[
                                        'px-1.5 py-0.5 text-xs font-bold rounded border backdrop-blur-sm',
                                        isDark ? 'bg-blue-900/40 text-blue-300 border-blue-700/50' : 'bg-blue-100 text-blue-800 border-blue-300'
                                    ]">
                                        CONF
                                    </div>
                                </div>
                            </td>

                            <!-- Direction Column -->
                            <td class="px-3 py-3">
                                <div :class="[
                                    'inline-flex items-center space-x-1 px-2 py-1 rounded-lg font-bold text-xs border backdrop-blur-sm',
                                    {
                                        'bg-green-800/60 border-green-600/50 text-green-200': (trade.type === 'BUY' || trade.type === 'long') && isDark,
                                        'bg-green-100 border-green-300 text-green-800': (trade.type === 'BUY' || trade.type === 'long') && !isDark,
                                        'bg-red-800/60 border-red-600/50 text-red-200': (trade.type === 'SELL' || trade.type === 'short') && isDark,
                                        'bg-red-100 border-red-300 text-red-800': (trade.type === 'SELL' || trade.type === 'short') && !isDark
                                    }
                                ]">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path v-if="trade.type === 'BUY' || trade.type === 'long'" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                                        <path v-else stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 17h8m0 0V9m0 8l-8-8-4 4-6-6"></path>
                                    </svg>
                                    <span>{{ trade.type.toUpperCase() }}</span>
                                </div>
                            </td>

                            <!-- Analysis Column -->
                            <td class="px-3 py-3">
                                <div v-if="trade.confluence_analysis_id" class="space-y-1">
                                    <!-- Score & Grade Row -->
                                    <div class="flex items-center space-x-1">
                                        <div :class="[
                                            'px-2 py-0.5 text-xs font-bold rounded border backdrop-blur-sm',
                                            {
                                                'bg-green-900/40 text-green-300 border-green-700/50': trade.confluence_score >= 80,
                                                'bg-yellow-900/40 text-yellow-300 border-yellow-700/50': trade.confluence_score >= 60 && trade.confluence_score < 80,
                                                'bg-red-900/40 text-red-300 border-red-700/50': trade.confluence_score < 60
                                            }
                                        ]">
                                            {{ trade.confluence_score }}%
                                        </div>
                                        <div :class="[
                                            'px-2 py-0.5 text-xs font-bold rounded border backdrop-blur-sm',
                                            isDark ? 'bg-gray-700/50 text-gray-300 border-gray-600/50' : 'bg-gray-200 text-gray-800 border-gray-300'
                                        ]">
                                            {{ trade.confluence_grade }}
                                        </div>
                                    </div>
                                </div>
                                <div v-else :class="[
                                    'inline-flex items-center px-2 py-1 rounded text-xs font-medium border backdrop-blur-sm',
                                    isDark ? 'bg-gray-700/50 text-gray-400 border-gray-600/50' : 'bg-gray-100 text-gray-600 border-gray-300'
                                ]">
                                    Manual
                                </div>
                            </td>

                            <!-- Volume Column -->
                            <td class="px-3 py-3">
                                <div :class="[
                                    'inline-flex items-center px-2 py-1 rounded font-bold text-xs border backdrop-blur-sm',
                                    isDark ? 'bg-gray-800/60 border-gray-600/50 text-gray-200' : 'bg-white/80 border-slate-300 text-slate-900'
                                ]">
                                    {{ formatVolume(trade.volume) }}
                                </div>
                            </td>

                            <!-- Pips Column -->
                            <td class="px-3 py-3">
                                <div v-if="trade.pips" :class="[
                                    'inline-flex items-center px-2 py-1 rounded font-bold text-xs border backdrop-blur-sm',
                                    {
                                        'bg-green-800/60 border-green-600/50 text-green-200': trade.pips > 0 && isDark,
                                        'bg-green-100 border-green-300 text-green-800': trade.pips > 0 && !isDark,
                                        'bg-red-800/60 border-red-600/50 text-red-200': trade.pips < 0 && isDark,
                                        'bg-red-100 border-red-300 text-red-800': trade.pips < 0 && !isDark,
                                        'bg-gray-700/60 border-gray-600/50 text-gray-300': trade.pips === 0 && isDark,
                                        'bg-gray-200 border-gray-400 text-gray-700': trade.pips === 0 && !isDark
                                    }
                                ]">
                                    {{ trade.pips > 0 ? '+' : '' }}{{ trade.pips }}
                                </div>
                                <span v-else :class="['text-xs', isDark ? 'text-gray-500' : 'text-slate-500']">
                                    —
                                </span>
                            </td>

                            <!-- Profit/Loss Column -->
                            <td class="px-3 py-3">
                                <div class="flex items-center space-x-1">
                                    <div :class="[
                                        'inline-flex items-center space-x-1 px-2 py-1 rounded-lg font-bold text-sm border backdrop-blur-sm',
                                        {
                                            'bg-green-800/60 border-green-600/50 text-green-200': trade.profit > 0 && isDark,
                                            'bg-green-100 border-green-300 text-green-800': trade.profit > 0 && !isDark,
                                            'bg-red-800/60 border-red-600/50 text-red-200': trade.profit < 0 && isDark,
                                            'bg-red-100 border-red-300 text-red-800': trade.profit < 0 && !isDark,
                                            'bg-gray-700/60 border-gray-600/50 text-gray-300': trade.profit === 0 && isDark,
                                            'bg-gray-200 border-gray-400 text-gray-700': trade.profit === 0 && !isDark
                                        }
                                    ]">
                                        <span>{{ formatCurrency(trade.profit) }}</span>
                                        <!-- Profit/Loss Arrow -->
                                        <svg v-if="trade.profit > 0" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M14.707 12.707a1 1 0 01-1.414 0L10 9.414l-3.293 3.293a1 1 0 01-1.414-1.414l4-4a1 1 0 011.414 0l4 4a1 1 0 010 1.414z" clip-rule="evenodd"/>
                                        </svg>
                                        <svg v-else-if="trade.profit < 0" class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd"/>
                                        </svg>
                                        <svg v-else class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M3 10a1 1 0 011-1h12a1 1 0 110 2H4a1 1 0 01-1-1z" clip-rule="evenodd"/>
                                        </svg>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Compact Premium No Data State -->
            <div v-else :class="[
                'rounded-xl border p-8 text-center backdrop-blur-sm shadow-lg hover:shadow-xl transition-all duration-300 flex-1 flex flex-col justify-center',
                isDark ? 'bg-gray-800/60 border-gray-600/40' : 'bg-white/90 border-slate-200/60'
            ]">
                <!-- Compact Animated Icon -->
                <div class="w-16 h-16 mx-auto mb-4">
                    <div :class="[
                        'w-full h-full rounded-xl flex items-center justify-center shadow-lg border backdrop-blur-sm animate-pulse',
                        isDark ? 'bg-blue-800/60 border-blue-600/50' : 'bg-blue-500/80 border-blue-400/50'
                    ]">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 8v8m-4-5v5m-4-2v2m-2 4h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>

                <h3 :class="['text-xl font-bold mb-3 bg-gradient-to-r bg-clip-text text-transparent', isDark ? 'from-white to-gray-300' : 'from-slate-900 to-slate-700']">
                    {{ hasActiveFilters ? 'No trades match filters' : 'Ready to start trading?' }}
                </h3>

                <p :class="['text-sm mb-6 max-w-md mx-auto', isDark ? 'text-gray-400' : 'text-slate-600']">
                    {{ hasActiveFilters ? 'Adjust your filters or add new trades.' : 'Add your first trade to begin tracking performance.' }}
                </p>

                <!-- Compact Action Buttons -->
                <div class="flex flex-col sm:flex-row items-center justify-center space-y-3 sm:space-y-0 sm:space-x-4">
                    <button v-if="hasActiveFilters"
                            @click="clearFilters"
                            :class="[
                                'px-4 py-2 rounded-lg transition-all duration-200 font-semibold border backdrop-blur-sm hover:scale-105 text-sm',
                                isDark ? 'bg-gray-700 hover:bg-gray-600 border-gray-600/50 text-gray-200' : 'bg-slate-200 hover:bg-slate-300 border-slate-300 text-slate-700'
                            ]"
                    >
                        Clear Filters
                    </button>

                    <button
                        @click="openModal"
                        :class="[
                            'px-6 py-2 rounded-lg transition-all duration-200 font-semibold shadow-lg border backdrop-blur-sm hover:scale-105 text-sm',
                            isDark ? 'bg-blue-600 hover:bg-blue-700 border-blue-500/50 text-white' : 'bg-blue-500 hover:bg-blue-600 border-blue-400/50 text-white'
                        ]"
                    >
                        <div class="flex items-center space-x-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            </svg>
                            <span>{{ hasActiveFilters ? 'Add Trade' : 'Add First Trade' }}</span>
                        </div>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <!-- Trade Modal Component -->
    <TradeModal
        :show="showModal"
        :form="form"
        :editMode="editMode"
        :tradeId="editingTradeId"
        @close="closeModal"
        @submit="submit"
    />
</template>

<script setup>
import { ref, computed, reactive, onMounted, nextTick } from 'vue';
import { Head, Link, useForm } from '@inertiajs/vue3';
import { useTheme } from '@/composables/useTheme';
import TradeModal from '@/Components/TradeModal.vue';
import MainLayout from "@/Layouts/MainLayout.vue";

defineOptions({
    layout: MainLayout
});

const props = defineProps({
    trades: Array,
    confluenceData: Object
});

const { isDark, getThemeClass } = useTheme();
const showModal = ref(false);
const showFilters = ref(false);
const editMode = ref(false);
const editingTradeId = ref(null);

// Confluence data handling
const confluenceData = ref(null);

// Filtering
const filters = reactive({
    tradeType: '',
    confluenceScore: '',
    grade: '',
    symbol: ''
});

// Form with all fields that TradeModal expects
const form = useForm({
    // Basic trade data
    trade_date: '',
    symbol: '',
    type: '',
    volume: 0,
    quantity: 0,
    pips: 0,
    profit: 0,
    entry_price: null,
    exit_price: null,
    stop_loss: null,
    take_profit: null,
    setup: 'Default Setup',
    direction: 'Long',
    trade_type: 'Spot',
    notes: '',
    commissions: null,
    swap: null,
    option_type: null,
    is_favorite: false,

    // Confluence fields
    confluence_analysis: false,
    confluence_score: null,
    confluence_grade: null,
    confluence_factors: null,
    confluence_risk_level: null,
    confluence_analysis_data: null,

    // Additional fields for the modal's internal use
    instrument: 'EURUSD',
    entry_date_date: '',
    entry_date_time: '',
    exit_date_date: '',
    exit_date_time: '',
});

// Handle confluence data from props or URL
onMounted(() => {
    if (props.confluenceData) {
        console.log('🔍 Found confluence data from controller:', props.confluenceData);
        confluenceData.value = props.confluenceData;
        handleConfluenceData();
    } else {
        // Fallback: Check URL parameters
        const urlParams = new URLSearchParams(window.location.search);
        if (urlParams.get('confluence_analysis') === 'true') {
            try {
                const confluenceFactorsRaw = urlParams.get('confluence_factors');
                const marketStructureRaw = urlParams.get('market_structure');

                confluenceData.value = {
                    symbol: urlParams.get('symbol') || 'GBPJPY',
                    score: parseInt(urlParams.get('score')) || 0,
                    grade: urlParams.get('grade') || 'C',
                    direction: urlParams.get('direction') || 'bullish',
                    risk_level: urlParams.get('risk_level') || 'medium',
                    market_structure: marketStructureRaw ? JSON.parse(marketStructureRaw) : {},
                    confluence_factors: confluenceFactorsRaw ? JSON.parse(confluenceFactorsRaw) : {},
                    notes_prefix: urlParams.get('notes_prefix') ? decodeURIComponent(urlParams.get('notes_prefix')) : '',
                    timeframe_sync: urlParams.get('timeframe_sync') === 'true',
                    required_aoi: urlParams.get('required_aoi') === 'true',
                    structure_shift: urlParams.get('structure_shift') === 'true',
                    engulfing_pattern: urlParams.get('engulfing_pattern') === 'true'
                };

                handleConfluenceData();
            } catch (error) {
                console.error('❌ Error parsing confluence data:', error);
                confluenceData.value = null;
            }

            // Clean up URL
            window.history.replaceState({}, document.title, window.location.pathname);
        }
    }
});

// Handle confluence data
const handleConfluenceData = async () => {
    if (!confluenceData.value) return;

    console.log('🎯 Processing confluence data...', confluenceData.value);

    const today = new Date();
    const dateStr = today.toISOString().split('T')[0];
    const timeStr = today.toTimeString().slice(0, 5);

    form.reset();
    await nextTick();

    form.entry_date_date = dateStr;
    form.entry_date_time = timeStr;
    form.trade_date = `${dateStr}T${timeStr}:00`;
    form.symbol = confluenceData.value.symbol;
    form.instrument = confluenceData.value.symbol;
    form.setup = 'Confluence Analysis';

    if (confluenceData.value.direction === 'bullish') {
        form.direction = 'Long';
        form.type = 'BUY';
    } else if (confluenceData.value.direction === 'bearish') {
        form.direction = 'Short';
        form.type = 'SELL';
    }

    form.confluence_analysis = true;
    form.confluence_score = confluenceData.value.score;
    form.confluence_grade = confluenceData.value.grade;
    form.confluence_factors = confluenceData.value.confluence_factors;
    form.confluence_risk_level = confluenceData.value.risk_level;
    form.notes = confluenceData.value.notes_prefix || '';

    form.confluence_analysis_data = {
        market_structure: confluenceData.value.market_structure,
        confluence_factors: confluenceData.value.confluence_factors,
        score: confluenceData.value.score,
        grade: confluenceData.value.grade,
        direction: confluenceData.value.direction,
        risk_level: confluenceData.value.risk_level,
        timeframe_sync: confluenceData.value.timeframe_sync,
        required_aoi: confluenceData.value.required_aoi,
        structure_shift: confluenceData.value.structure_shift,
        engulfing_pattern: confluenceData.value.engulfing_pattern
    };

    await nextTick();

    setTimeout(() => {
        editMode.value = false;
        editingTradeId.value = null;
        showModal.value = true;
    }, 200);
};

// Computed properties
const uniqueSymbols = computed(() => {
    if (!props.trades) return [];
    return [...new Set(props.trades.map(trade => trade.symbol))];
});

const filteredTrades = computed(() => {
    if (!props.trades) return [];

    let filtered = [...props.trades];

    if (filters.tradeType === 'confluence') {
        filtered = filtered.filter(trade => trade.confluence_analysis_id);
    } else if (filters.tradeType === 'manual') {
        filtered = filtered.filter(trade => !trade.confluence_analysis_id);
    }

    if (filters.confluenceScore && filters.confluenceScore !== '') {
        filtered = filtered.filter(trade => {
            if (!trade.confluence_score) return false;

            switch (filters.confluenceScore) {
                case 'high':
                    return trade.confluence_score >= 80;
                case 'medium':
                    return trade.confluence_score >= 60 && trade.confluence_score < 80;
                case 'low':
                    return trade.confluence_score < 60;
                default:
                    return true;
            }
        });
    }

    if (filters.grade) {
        filtered = filtered.filter(trade => trade.confluence_grade === filters.grade);
    }

    if (filters.symbol) {
        filtered = filtered.filter(trade => trade.symbol === filters.symbol);
    }

    return filtered;
});

const hasActiveFilters = computed(() => {
    return Object.values(filters).some(value => value !== '');
});

// Calculate statistics
const stats = computed(() => {
    const trades = filteredTrades.value;
    if (!trades || trades.length === 0) {
        return {
            totalPL: 0,
            profitFactor: 0,
            avgWin: 0,
            avgLoss: 0,
            winRate: '0%',
            completedTrades: 0,
            winningTrades: 0,
            losingTrades: 0,
            confluenceTrades: 0,
            confluenceWinRate: '0%',
            manualWinRate: '0%'
        };
    }

    const totalPL = trades.reduce((sum, trade) => sum + Number(trade.profit), 0);
    const winningTrades = trades.filter(trade => Number(trade.profit) > 0);
    const losingTrades = trades.filter(trade => Number(trade.profit) < 0);

    const totalWins = winningTrades.reduce((sum, trade) => sum + Number(trade.profit), 0);
    const totalLosses = Math.abs(losingTrades.reduce((sum, trade) => sum + Number(trade.profit), 0));

    const avgWin = winningTrades.length > 0 ? totalWins / winningTrades.length : 0;
    const avgLoss = losingTrades.length > 0 ? -totalLosses / losingTrades.length : 0;
    const profitFactor = totalLosses > 0 ? totalWins / totalLosses : totalWins > 0 ? 999 : 0;
    const winRate = trades.length > 0 ? Math.round((winningTrades.length / trades.length) * 100) : 0;

    const confluenceTrades = trades.filter(trade => trade.confluence_analysis_id);
    const manualTrades = trades.filter(trade => !trade.confluence_analysis_id);

    const confluenceWinning = confluenceTrades.filter(trade => Number(trade.profit) > 0);
    const manualWinning = manualTrades.filter(trade => Number(trade.profit) > 0);

    const confluenceWinRate = confluenceTrades.length > 0 ?
        Math.round((confluenceWinning.length / confluenceTrades.length) * 100) : 0;
    const manualWinRate = manualTrades.length > 0 ?
        Math.round((manualWinning.length / manualTrades.length) * 100) : 0;

    return {
        totalPL,
        profitFactor: Number(profitFactor.toFixed(2)),
        avgWin,
        avgLoss,
        winRate: `${winRate}%`,
        completedTrades: trades.length,
        winningTrades: winningTrades.length,
        losingTrades: losingTrades.length,
        confluenceTrades: confluenceTrades.length,
        confluenceWinRate: `${confluenceWinRate}%`,
        manualWinRate: `${manualWinRate}%`
    };
});

// Methods
const toggleFilters = () => {
    showFilters.value = !showFilters.value;
};

const clearFilters = () => {
    filters.tradeType = '';
    filters.confluenceScore = '';
    filters.grade = '';
    filters.symbol = '';
};

// Utility functions
const formatCurrency = (amount) => {
    return new Intl.NumberFormat('en-US', {
        style: 'currency',
        currency: 'USD',
        minimumFractionDigits: 2,
        maximumFractionDigits: 2
    }).format(amount);
};

const formatDate = (dateString) => {
    return new Date(dateString).toLocaleDateString('en-US', {
        year: 'numeric',
        month: 'short',
        day: 'numeric'
    });
};

const formatTime = (dateString) => {
    return new Date(dateString).toLocaleTimeString('en-US', {
        hour: '2-digit',
        minute: '2-digit',
        hour12: true
    });
};

const formatVolume = (volume) => {
    if (volume >= 1000000) {
        return (volume / 1000000).toFixed(1) + 'M';
    } else if (volume >= 1000) {
        return (volume / 1000).toFixed(1) + 'K';
    }
    return volume.toString();
};

// Modal operations
const openModal = () => {
    editMode.value = false;
    editingTradeId.value = null;
    form.reset();

    const today = new Date();
    form.entry_date_date = today.toISOString().split('T')[0];
    form.entry_date_time = today.toTimeString().slice(0, 5);
    form.trade_date = `${form.entry_date_date}T${form.entry_date_time}:00`;
    form.instrument = 'EURUSD';
    form.direction = 'Long';
    form.type = 'BUY';
    form.setup = 'Default Setup';
    form.trade_type = 'Spot';
    form.volume = 1;
    form.quantity = 1;

    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    editMode.value = false;
    editingTradeId.value = null;
    confluenceData.value = null;
};

const editTrade = (trade) => {
    editMode.value = true;
    editingTradeId.value = trade.id;

    form.trade_date = trade.trade_date;
    form.symbol = trade.symbol;
    form.instrument = trade.symbol;
    form.type = trade.type;
    form.volume = trade.volume;
    form.quantity = trade.volume;
    form.pips = trade.pips;
    form.profit = trade.profit;
    form.entry_price = trade.entry_price;
    form.exit_price = trade.exit_price;
    form.stop_loss = trade.stop_loss;
    form.take_profit = trade.take_profit;
    form.setup = trade.setup;
    form.direction = trade.direction;
    form.trade_type = trade.trade_type;
    form.notes = trade.notes;

    if (trade.confluence_analysis_id) {
        form.confluence_analysis = true;
        form.confluence_score = trade.confluence_score;
        form.confluence_grade = trade.confluence_grade;
        form.confluence_factors = trade.confluence_factors;
        form.confluence_risk_level = trade.confluence_risk_level;
    }

    showModal.value = true;
};

// Submit form
const submit = () => {
    console.log('📤 Journal submitting form with data:', form.data());

    if (form.confluence_analysis) {
        console.log('🎯 Submitting confluence trade with factors:', form.confluence_factors);
        console.log('🎯 Confluence analysis data:', form.confluence_analysis_data);
    }

    const method = editMode.value ? 'put' : 'post';
    const url = editMode.value ? `/trades/${editingTradeId.value}` : '/trades';

    form[method](url, {
        preserveScroll: true,
        onStart: () => {
            console.log('🚀 Starting form submission...');
        },
        onSuccess: (response) => {
            console.log('✅ Trade saved successfully', response);
            closeModal();
        },
        onError: (errors) => {
            console.error('❌ Error saving trade:', errors);
            Object.entries(errors).forEach(([field, messages]) => {
                console.error(`Validation error for ${field}:`, messages);
            });
        },
        onFinish: () => {
            console.log('🏁 Form submission finished');
        }
    });
};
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

/* For Firefox */
* {
    scrollbar-width: thin;
    scrollbar-color: rgba(107, 114, 128, 0.5) rgba(31, 41, 55, 0.2);
}

/* Table hover effects */
tbody tr:hover {
    transform: translateY(-1px);
}

/* Badge animations */
.bg-gradient-to-r {
    background-size: 200% 200%;
    animation: gradient-shift 3s ease infinite;
}

@keyframes gradient-shift {
    0% { background-position: 0% 50%; }
    50% { background-position: 100% 50%; }
    100% { background-position: 0% 50%; }
}

/* Filter panel animations */
.filters-enter-active, .filters-leave-active {
    transition: all 0.3s ease;
    max-height: 200px;
    opacity: 1;
}

.filters-enter-from, .filters-leave-to {
    max-height: 0;
    opacity: 0;
    overflow: hidden;
}

/* Button hover effects */
button:hover {
    transform: translateY(-1px);
}

button:active {
    transform: translateY(0);
}

/* Loading states */
.loading {
    opacity: 0.6;
    pointer-events: none;
}

/* Empty state animations */
.empty-state svg {
    animation: float 3s ease-in-out infinite;
}

@keyframes float {
    0%, 100% { transform: translateY(0px); }
    50% { transform: translateY(-10px); }
}

/* Statistics cards */
.stats-card {
    transition: all 0.2s ease;
}

.stats-card:hover {
    transform: scale(1.05);
}

/* Table responsive design */
@media (max-width: 768px) {
    .table-container {
        font-size: 0.875rem;
    }

    .px-6 {
        padding-left: 1rem;
        padding-right: 1rem;
    }

    .py-4 {
        padding-top: 0.75rem;
        padding-bottom: 0.75rem;
    }
}

/* Dark mode specific adjustments */
.dark .confluence-badge {
    box-shadow: 0 0 10px rgba(59, 130, 246, 0.3);
}

.dark .profit-positive {
    text-shadow: 0 0 5px rgba(34, 197, 94, 0.3);
}

.dark .profit-negative {
    text-shadow: 0 0 5px rgba(239, 68, 68, 0.3);
}

/* Print styles */
@media print {
    .no-print {
        display: none !important;
    }

    .print-only {
        display: block !important;
    }

    table {
        break-inside: avoid;
    }

    tr {
        break-inside: avoid;
    }
}
</style>
