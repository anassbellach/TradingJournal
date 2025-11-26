<template>
    <div :class="['min-h-screen flex', getThemeClass('mainBg')]">
        <!-- Mobile Sidebar Overlay -->
        <div
            v-if="sidebarOpen"
            :class="[
                'fixed inset-0 z-40 lg:hidden',
                getThemeClass('modalOverlay')
            ]"
            @click="toggleSidebar"
        ></div>

        <!-- Sidebar - Hover to expand, overlay style -->
        <div
            :class="[
                'transition-all duration-300 ease-in-out',
                // Always fixed positioning
                'fixed inset-y-0 left-0 z-50',
                // Always collapsed width by default, expands on hover
                'w-20 hover:w-64 group',
                // Mobile handling
                'lg:block',
                sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0',
            ]"
        >
            <Sidebar
                :initialCollapsed="true"
                :isMobileOpen="sidebarOpen"
                @toggle-collapse="handleSidebarCollapse"
                @close-mobile="toggleSidebar"
            />
        </div>

        <!-- Main Content - Fixed margin for overlay sidebar -->
        <div
            class="flex-1 flex flex-col min-h-screen transition-all duration-300 ml-20"
        >
            <!-- Top Bar - Compact and sticky -->
            <header :class="[
                'sticky top-0 z-30 shadow-xl flex items-center justify-between border-b p-1.5 sm:p-2 mb-2 mx-1 sm:mx-2 mt-1 rounded-xl backdrop-blur-sm',
                getThemeClass('cardHeader')
            ]">
                <div class="flex items-center space-x-2 sm:space-x-3 flex-1">
                    <!-- Mobile menu button -->
                    <button
                        @click="toggleSidebar"
                        :class="[
                            'lg:hidden p-1.5 rounded-lg transition-colors duration-200',
                            getThemeClass('textSecondary'),
                            isDark ? 'hover:text-white hover:bg-gray-700' : 'hover:text-gray-900 hover:bg-gray-100'
                        ]"
                    >
                        <svg class="w-4 h-4 sm:w-5 sm:h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                        </svg>
                    </button>

                    <!-- Logo/Title for mobile -->
                    <div class="lg:hidden">
                        <h1 :class="['text-sm font-bold', getThemeClass('textPrimary')]">Trade Journal</h1>
                    </div>

                    <!-- Journal/Trades Action Buttons -->
                    <div v-if="showJournalActions" class="flex items-center space-x-2 ml-auto mr-2">
                        <!-- Filter Button -->
                        <button
                            @click="toggleJournalFilters"
                            :class="[
                                'px-4 py-2 rounded-lg transition-all duration-200 font-medium border backdrop-blur-sm hover:scale-105',
                                journalFiltersOpen ?
                                    (isDark ? 'bg-blue-600 border-blue-500/50 text-white' : 'bg-blue-500 border-blue-400/50 text-white') :
                                    (isDark ? 'bg-gray-700 hover:bg-gray-600 border-gray-600/50 text-gray-200' : 'bg-slate-200 hover:bg-slate-300 border-slate-300 text-slate-700')
                            ]"
                        >
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                                </svg>
                                <span>Filters</span>
                                <div v-if="hasActiveJournalFilters" class="w-2 h-2 bg-blue-400 rounded-full animate-pulse"></div>
                            </div>
                        </button>

                        <!-- Add Trade Button -->
                        <button
                            @click="openAddTradeModal"
                            :class="[
                                'px-6 py-2 rounded-lg transition-all duration-200 font-semibold shadow border backdrop-blur-sm hover:scale-105',
                                isDark ? 'bg-blue-600 hover:bg-blue-700 border-blue-500/50 text-white' : 'bg-blue-500 hover:bg-blue-600 border-blue-400/50 text-white'
                            ]"
                        >
                            <div class="flex items-center space-x-2">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                </svg>
                                <span>Add Trade</span>
                            </div>
                        </button>
                    </div>

                    <!-- Dashboard Filters - Compact desktop version -->
                    <div v-if="showDashboardFilters" class="hidden lg:flex items-center space-x-2 ml-auto mr-3">
                        <!-- Date Range Filter -->
                        <div class="flex items-center space-x-1">
                            <label :class="['text-xs font-medium', getThemeClass('textSecondary')]">Period:</label>
                            <select
                                v-model="filters.dateRange"
                                @change="updateFilters"
                                :class="['text-xs rounded-md border px-1.5 py-1 min-w-[80px]', getThemeClass('input')]"
                            >
                                <option value="all">All Time</option>
                                <option value="7d">Last 7 Days</option>
                                <option value="30d">Last 30 Days</option>
                                <option value="90d">Last 90 Days</option>
                                <option value="ytd">Year to Date</option>
                                <option value="custom">Custom Range</option>
                            </select>
                        </div>

                        <!-- Trade Type Filter -->
                        <div class="flex items-center space-x-1">
                            <label :class="['text-xs font-medium', getThemeClass('textSecondary')]">Type:</label>
                            <select
                                v-model="filters.tradeType"
                                @change="updateFilters"
                                :class="['text-xs rounded-md border px-1.5 py-1 min-w-[90px]', getThemeClass('input')]"
                            >
                                <option value="all">All Trades</option>
                                <option value="confluence">Confluence</option>
                                <option value="manual">Manual</option>
                                <option value="profitable">Profitable Only</option>
                                <option value="losses">Losses Only</option>
                            </select>
                        </div>

                        <!-- Symbol Filter -->
                        <div class="flex items-center space-x-1">
                            <label :class="['text-xs font-medium', getThemeClass('textSecondary')]">Symbol:</label>
                            <select
                                v-model="filters.symbol"
                                @change="updateFilters"
                                :class="['text-xs rounded-md border px-1.5 py-1 min-w-[80px]', getThemeClass('input')]"
                            >
                                <option value="all">All Pairs</option>
                                <option v-for="symbol in availableSymbols" :key="symbol" :value="symbol">{{ symbol }}</option>
                            </select>
                        </div>

                        <!-- Grade Filter -->
                        <div class="flex items-center space-x-1">
                            <label :class="['text-xs font-medium', getThemeClass('textSecondary')]">Grade:</label>
                            <select
                                v-model="filters.grade"
                                @change="updateFilters"
                                :class="['text-xs rounded-md border px-1.5 py-1 min-w-[60px]', getThemeClass('input')]"
                            >
                                <option value="all">All</option>
                                <option value="A+">A+</option>
                                <option value="A">A</option>
                                <option value="B+">B+</option>
                                <option value="B">B</option>
                                <option value="C+">C+</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>

                        <!-- Confluence Score Filter -->
                        <div class="flex items-center space-x-1">
                            <label :class="['text-xs font-medium', getThemeClass('textSecondary')]">Score:</label>
                            <select
                                v-model="filters.confluenceScore"
                                @change="updateFilters"
                                :class="['text-xs rounded-md border px-1.5 py-1 min-w-[70px]', getThemeClass('input')]"
                            >
                                <option value="all">All</option>
                                <option value="90+">90%+</option>
                                <option value="80-89">80-89%</option>
                                <option value="70-79">70-79%</option>
                                <option value="60-69">60-69%</option>
                                <option value="50-59">50-59%</option>
                                <option value="<50"><50%</option>
                            </select>
                        </div>

                        <!-- Clear Filters Button -->
                        <button
                            @click="clearFilters"
                            :class="[
                                'text-xs px-1.5 py-1 rounded-md border transition-all duration-200',
                                getThemeClass('secondaryButton')
                            ]"
                            title="Clear all filters"
                        >
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    </div>

                    <!-- Compact filters for medium screens -->
                    <div v-if="showDashboardFilters" class="hidden sm:flex lg:hidden items-center space-x-1.5 ml-auto mr-3">
                        <!-- Period -->
                        <select
                            v-model="filters.dateRange"
                            @change="updateFilters"
                            :class="['text-xs rounded-md border px-1.5 py-1 min-w-[70px]', getThemeClass('input')]"
                            title="Time Period"
                        >
                            <option value="all">All</option>
                            <option value="7d">7D</option>
                            <option value="30d">30D</option>
                            <option value="90d">90D</option>
                            <option value="ytd">YTD</option>
                        </select>

                        <!-- Type -->
                        <select
                            v-model="filters.tradeType"
                            @change="updateFilters"
                            :class="['text-xs rounded-md border px-1.5 py-1 min-w-[70px]', getThemeClass('input')]"
                            title="Trade Type"
                        >
                            <option value="all">All</option>
                            <option value="confluence">Conf</option>
                            <option value="manual">Manual</option>
                            <option value="profitable">Wins</option>
                            <option value="losses">Loss</option>
                        </select>

                        <!-- Symbol -->
                        <select
                            v-model="filters.symbol"
                            @change="updateFilters"
                            :class="['text-xs rounded-md border px-1.5 py-1 min-w-[60px]', getThemeClass('input')]"
                            title="Symbol"
                        >
                            <option value="all">All</option>
                            <option v-for="symbol in availableSymbols" :key="symbol" :value="symbol">{{ symbol }}</option>
                        </select>

                        <!-- Clear Filters Button for compact view -->
                        <button
                            @click="clearFilters"
                            :class="[
                                'text-xs px-1.5 py-1 rounded-md border transition-all duration-200',
                                getThemeClass('secondaryButton')
                            ]"
                            title="Clear all filters"
                        >
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>

                        <!-- Mobile Filter Toggle for compact view -->
                        <button
                            @click="toggleMobileFilters"
                            :class="[
                                'p-1 rounded-md transition-colors duration-200',
                                getThemeClass('textSecondary'),
                                isDark ? 'hover:text-white hover:bg-gray-700' : 'hover:text-gray-900 hover:bg-gray-100'
                            ]"
                            title="More filters"
                        >
                            <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v.01M12 12v.01M12 19v.01M12 6a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2zm0 7a1 1 0 110-2 1 1 0 010 2z"></path>
                            </svg>
                        </button>
                    </div>
                </div>

                <div class="flex items-center gap-2">
                    <!-- User name display - hidden on mobile -->
                    <span v-if="$page.props.auth?.user" :class="['hidden md:block text-xs', getThemeClass('textSecondary')]">
                        Welcome, {{ $page.props.auth.user.name }}
                    </span>

                    <!-- User Profile Dropdown - Compact -->
                    <div v-if="$page.props.auth?.user" class="relative" ref="dropdownRef" style="z-index: 10000;">
                        <button
                            @click="toggleUserDropdown"
                            :class="[
                                'rounded-full w-7 h-7 sm:w-8 sm:h-8 flex items-center justify-center transition-all duration-200 shadow-lg border hover:scale-105',
                                isDark
                                    ? 'bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 border-gray-600/50'
                                    : 'bg-gradient-to-br from-gray-200 to-gray-300 hover:from-gray-300 hover:to-gray-400 border-gray-300'
                            ]"
                        >
                            <svg :class="['w-3 h-3 sm:w-4 sm:h-4', getThemeClass('textPrimary')]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            </svg>
                        </button>

                        <!-- User Dropdown Menu - Responsive -->
                        <Transition
                            enter-active-class="transition ease-out duration-200"
                            enter-from-class="transform opacity-0 scale-95"
                            enter-to-class="transform opacity-100 scale-100"
                            leave-active-class="transition ease-in duration-75"
                            leave-from-class="transform opacity-100 scale-100"
                            leave-to-class="transform opacity-0 scale-95"
                        >
                            <div
                                v-if="userDropdownOpen"
                                :class="[
                                    'absolute right-0 mt-2 w-48 backdrop-blur-sm rounded-xl shadow-2xl border overflow-hidden',
                                    getThemeClass('dropdown')
                                ]"
                                style="z-index: 9999;"
                            >
                                <!-- User Info Header -->
                                <div :class="['px-4 py-3 border-b', getThemeClass('divider')]">
                                    <div :class="['text-sm font-medium', getThemeClass('textPrimary')]">{{ $page.props.auth.user.name }}</div>
                                    <div :class="['text-xs', getThemeClass('textSecondary')]">{{ $page.props.auth.user.email }}</div>
                                </div>

                                <!-- Profile Link -->
                                <button
                                    @click="goToProfile"
                                    :class="[
                                        'block w-full text-left px-4 py-3 text-sm transition-all duration-200 border-b',
                                        getThemeClass('textPrimary'),
                                        getThemeClass('hoverBg'),
                                        getThemeClass('divider')
                                    ]"
                                >
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                        <span>Profile</span>
                                    </div>
                                </button>

                                <!-- Settings Link -->
                                <button
                                    @click="goToSettings"
                                    :class="[
                                        'block w-full text-left px-4 py-3 text-sm transition-all duration-200 border-b',
                                        getThemeClass('textPrimary'),
                                        getThemeClass('hoverBg'),
                                        getThemeClass('divider')
                                    ]"
                                >
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <span>Settings</span>
                                    </div>
                                </button>

                                <!-- Logout Button -->
                                <button
                                    @click="handleLogout"
                                    :class="[
                                        'block w-full text-left px-4 py-3 text-sm transition-all duration-200',
                                        getThemeClass('textPrimary'),
                                        'hover:bg-red-600/20 hover:text-red-300'
                                    ]"
                                >
                                    <div class="flex items-center space-x-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                                        </svg>
                                        <span>Logout</span>
                                    </div>
                                </button>
                            </div>
                        </Transition>
                    </div>

                    <!-- Login/Register Links (when not authenticated) - Responsive -->
                    <div v-else class="flex items-center space-x-2">
                        <Link
                            :href="route('login')"
                            :class="[
                                'transition-colors duration-200 text-xs',
                                getThemeClass('textSecondary'),
                                isDark ? 'hover:text-white' : 'hover:text-gray-900'
                            ]"
                        >
                            Login
                        </Link>
                        <Link
                            :href="route('register')"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-2 py-1 sm:px-3 sm:py-1.5 rounded-lg text-xs transition-colors duration-200"
                        >
                            <span class="hidden sm:inline">Register</span>
                            <span class="sm:hidden">Join</span>
                        </Link>
                    </div>
                </div>
            </header>

            <!-- Mobile Filters Panel - Compact -->
            <div
                v-if="showDashboardFilters && mobileFiltersOpen"
                :class="['mx-1 sm:mx-2 mb-3 p-3 rounded-xl border sm:hidden lg:hidden', getThemeClass('card')]"
            >
                <div class="space-y-2">
                    <div>
                        <label :class="['block text-xs font-medium mb-1', getThemeClass('textSecondary')]">Period</label>
                        <select
                            v-model="filters.dateRange"
                            @change="updateFilters"
                            :class="['w-full text-xs rounded-lg border px-2 py-1.5', getThemeClass('input')]"
                        >
                            <option value="all">All Time</option>
                            <option value="7d">Last 7 Days</option>
                            <option value="30d">Last 30 Days</option>
                            <option value="90d">Last 90 Days</option>
                            <option value="ytd">Year to Date</option>
                            <option value="custom">Custom Range</option>
                        </select>
                    </div>

                    <div>
                        <label :class="['block text-xs font-medium mb-1', getThemeClass('textSecondary')]">Trade Type</label>
                        <select
                            v-model="filters.tradeType"
                            @change="updateFilters"
                            :class="['w-full text-xs rounded-lg border px-2 py-1.5', getThemeClass('input')]"
                        >
                            <option value="all">All Trades</option>
                            <option value="confluence">Confluence</option>
                            <option value="manual">Manual</option>
                            <option value="profitable">Profitable Only</option>
                            <option value="losses">Losses Only</option>
                        </select>
                    </div>

                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <label :class="['block text-xs font-medium mb-1', getThemeClass('textSecondary')]">Symbol</label>
                            <select
                                v-model="filters.symbol"
                                @change="updateFilters"
                                :class="['w-full text-xs rounded-lg border px-2 py-1.5', getThemeClass('input')]"
                            >
                                <option value="all">All Pairs</option>
                                <option v-for="symbol in availableSymbols" :key="symbol" :value="symbol">{{ symbol }}</option>
                            </select>
                        </div>

                        <div>
                            <label :class="['block text-xs font-medium mb-1', getThemeClass('textSecondary')]">Grade</label>
                            <select
                                v-model="filters.grade"
                                @change="updateFilters"
                                :class="['w-full text-xs rounded-lg border px-2 py-1.5', getThemeClass('input')]"
                            >
                                <option value="all">All Grades</option>
                                <option value="A+">A+</option>
                                <option value="A">A</option>
                                <option value="B+">B+</option>
                                <option value="B">B</option>
                                <option value="C+">C+</option>
                                <option value="C">C</option>
                                <option value="D">D</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label :class="['block text-xs font-medium mb-1', getThemeClass('textSecondary')]">Confluence Score</label>
                        <select
                            v-model="filters.confluenceScore"
                            @change="updateFilters"
                            :class="['w-full text-xs rounded-lg border px-2 py-1.5', getThemeClass('input')]"
                        >
                            <option value="all">All Scores</option>
                            <option value="90+">90% and above</option>
                            <option value="80-89">80% - 89%</option>
                            <option value="70-79">70% - 79%</option>
                            <option value="60-69">60% - 69%</option>
                            <option value="50-59">50% - 59%</option>
                            <option value="<50">Below 50%</option>
                        </select>
                    </div>

                    <div class="flex justify-between items-center pt-2">
                        <button
                            @click="clearFilters"
                            :class="[
                                'text-xs px-3 py-1.5 rounded-lg border transition-all duration-200',
                                getThemeClass('secondaryButton')
                            ]"
                        >
                            Clear Filters
                        </button>

                        <button
                            @click="toggleMobileFilters"
                            :class="[
                                'text-xs px-3 py-1.5 rounded-lg transition-all duration-200',
                                getThemeClass('primaryButton')
                            ]"
                        >
                            Done
                        </button>
                    </div>
                </div>
            </div>

            <!-- Flash Messages - Compact -->
            <div v-if="$page.props.flash?.success" class="mx-1 sm:mx-2">
                <div :class="['px-3 py-2 rounded-lg backdrop-blur-sm text-xs', getThemeClass('successMessage')]">
                    {{ $page.props.flash.success }}
                </div>
            </div>

            <div v-if="$page.props.flash?.error" class="mx-1 sm:mx-2">
                <div :class="['px-3 py-2 rounded-lg backdrop-blur-sm text-xs', getThemeClass('errorMessage')]">
                    {{ $page.props.flash.error }}
                </div>
            </div>

            <div v-if="$page.props.flash?.warning" class="mx-1 sm:mx-2">
                <div :class="['px-3 py-2 rounded-lg backdrop-blur-sm text-xs', getThemeClass('warningMessage')]">
                    {{ $page.props.flash.warning }}
                </div>
            </div>

            <div v-if="$page.props.flash?.info" class="mx-1 sm:mx-2">
                <div :class="['px-3 py-2 rounded-lg backdrop-blur-sm text-xs', getThemeClass('infoMessage')]">
                    {{ $page.props.flash.info }}
                </div>
            </div>

            <!-- Slot Content - Compact top padding -->
            <main class="px-2 flex-1">
                <slot />
            </main>
        </div>
    </div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, provide, computed, reactive } from 'vue'
import { Link, router, usePage } from '@inertiajs/vue3'
import { useTheme } from '@/composables/useTheme'
import Sidebar from '@/Components/Sidebar.vue'

const { isDark, getThemeClass } = useTheme()
const page = usePage()

const sidebarOpen = ref(false)
const sidebarCollapsed = ref(false)
const userDropdownOpen = ref(false)
const mobileFiltersOpen = ref(false)
const journalFiltersOpen = ref(false)
const dropdownRef = ref(null)

// Dashboard filters state
const filters = reactive({
    dateRange: 'all',
    tradeType: 'all',
    symbol: 'all',
    grade: 'all',
    confluenceScore: 'all'
})

// Journal filters state
const journalFilters = reactive({
    tradeType: '',
    confluenceScore: '',
    grade: '',
    symbol: ''
})

// Check if we should show dashboard filters (only on dashboard/home page)
const showDashboardFilters = computed(() => {
    const currentRoute = page.url
    return currentRoute === '/' || currentRoute === '/dashboard'
})

// Check if we should show journal actions (filters and add trade)
const showJournalActions = computed(() => {
    const currentRoute = page.url
    return currentRoute === '/trades' || currentRoute.startsWith('/journal')
})

// Check if journal filters are active
const hasActiveJournalFilters = computed(() => {
    return Object.values(journalFilters).some(value => value !== '')
})

// Get available symbols from props or page data
const availableSymbols = computed(() => {
    // Try to get symbols from page props
    const trades = page.props.trades || []
    const symbols = [...new Set(trades.map(trade => trade.symbol))].sort()
    return symbols.length > 0 ? symbols : ['EURUSD', 'GBPJPY', 'GBPUSD', 'USDJPY', 'XAUUSD']
})

// Provide sidebar state and filters to child components
provide('sidebarCollapsed', sidebarCollapsed)
provide('dashboardFilters', filters)
provide('journalFilters', journalFilters)
provide('journalFiltersOpen', journalFiltersOpen)

const toggleSidebar = () => {
    sidebarOpen.value = !sidebarOpen.value
}

const toggleUserDropdown = () => {
    userDropdownOpen.value = !userDropdownOpen.value
}

const toggleMobileFilters = () => {
    mobileFiltersOpen.value = !mobileFiltersOpen.value
}

const toggleJournalFilters = () => {
    journalFiltersOpen.value = !journalFiltersOpen.value
    // Emit event for journal component to listen to
    window.dispatchEvent(new CustomEvent('toggleJournalFilters', {
        detail: { open: journalFiltersOpen.value }
    }))
}

const openAddTradeModal = () => {
    // Emit event for journal component to listen to
    window.dispatchEvent(new CustomEvent('openAddTradeModal'))
}

const closeUserDropdown = () => {
    userDropdownOpen.value = false
}

// Handle logout
const handleLogout = () => {
    closeUserDropdown()
    router.post(route('logout'))
}

// Handle profile navigation
const goToProfile = () => {
    closeUserDropdown()
    console.log('Profile clicked - implement profile route')
}

// Handle settings navigation
const goToSettings = () => {
    closeUserDropdown()
    console.log('Settings clicked - implement settings route')
}

// Update filters and emit to dashboard component
const updateFilters = () => {
    // Emit custom event that dashboard can listen to
    window.dispatchEvent(new CustomEvent('dashboardFiltersChanged', {
        detail: { ...filters }
    }))
}

// Clear all filters
const clearFilters = () => {
    filters.dateRange = 'all'
    filters.tradeType = 'all'
    filters.symbol = 'all'
    filters.grade = 'all'
    filters.confluenceScore = 'all'
    updateFilters()
}

// Clear journal filters
const clearJournalFilters = () => {
    journalFilters.tradeType = ''
    journalFilters.confluenceScore = ''
    journalFilters.grade = ''
    journalFilters.symbol = ''
    // Emit event for journal component
    window.dispatchEvent(new CustomEvent('clearJournalFilters'))
}

// Close dropdown when clicking outside
const handleClickOutside = (event) => {
    if (dropdownRef.value && !dropdownRef.value.contains(event.target)) {
        closeUserDropdown()
    }
}

// Close dropdown on escape key
const handleKeydown = (event) => {
    if (event.key === 'Escape') {
        closeUserDropdown()
        sidebarOpen.value = false
        mobileFiltersOpen.value = false
        journalFiltersOpen.value = false
    }
}

// Handle sidebar collapse
const handleSidebarCollapse = (collapsed) => {
    sidebarCollapsed.value = collapsed
}

// Add event listeners when component mounts
onMounted(() => {
    document.addEventListener('click', handleClickOutside)
    document.addEventListener('keydown', handleKeydown)

    // Handle window resize to close mobile sidebar
    const handleResize = () => {
        if (window.innerWidth >= 1024) {
            sidebarOpen.value = false
        }
        if (window.innerWidth >= 640) {
            mobileFiltersOpen.value = false
        }
    }
    window.addEventListener('resize', handleResize)
})

// Remove event listeners when component unmounts
onUnmounted(() => {
    document.removeEventListener('click', handleClickOutside)
    document.removeEventListener('keydown', handleKeydown)
    window.removeEventListener('resize', handleResize)
})
</script>
