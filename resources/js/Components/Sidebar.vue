<template>
    <aside
        @mouseenter="expandSidebar"
        @mouseleave="collapseSidebar"
        :class="[
            'fixed z-40 top-0 left-0 min-h-screen shadow-2xl transform transition-all duration-300 flex flex-col',
            collapsed ? 'w-20' : 'w-64',
            getThemeClass('sidebarBg')
        ]"
    >
        <!-- Header with gradient background -->
        <div :class="['px-6 py-4 border-b', getThemeClass('sidebarHeader')]">
            <div class="flex items-center justify-between">
                <h1 v-if="!collapsed" :class="['text-xl font-bold whitespace-nowrap', getThemeClass('textPrimary')]">Trade Journal</h1>
                <button
                    @click="togglePinned"
                    :class="['p-2 rounded-lg transition-all duration-300 hover:scale-105',
                             getThemeClass('textSecondary'),
                             getThemeClass('hoverBg'),
                             isDark ? 'hover:text-white' : 'hover:text-gray-900',
                             pinned ? 'text-blue-500' : '']"
                    :title="pinned ? 'Unpin sidebar' : 'Pin sidebar'"
                >
                    <svg v-if="pinned" class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24">
                        <path d="M16,12V4H17V2H7V4H8V12L6,14V16H11.2V22H12.8V16H18V14L16,12Z"/>
                    </svg>
                    <svg v-else class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"></path>
                    </svg>
                </button>
            </div>
        </div>

        <!-- Navigation with enhanced styling -->
        <nav class="p-4 space-y-2 flex-1">
            <SidebarLink icon="📊" label="Dashboard" href="/" :collapsed="collapsed"/>
            <SidebarLink icon="📈" label="Journal" href="/journal" :collapsed="collapsed"/>
            <SidebarLink icon="📝" label="Diary" href="/diary" :collapsed="collapsed"/>

            <!-- Confluence Calculator -->
            <div>
                <SidebarLink
                    icon="🎯"
                    label="Confluence"
                    href="/confluence"
                    :collapsed="collapsed"
                    :isActive="$page.url.startsWith('/confluence')"
                />

                <!-- Submenu for Confluence (when expanded and active) -->
                <div v-if="!collapsed && $page.url.startsWith('/confluence')" class="ml-4 mt-2 space-y-1">
                    <Link
                        href="/confluence"
                        :class="[
                            'group flex items-center px-4 py-2 text-xs font-medium rounded-lg transition-all duration-200',
                            $page.url === '/confluence'
                                ? (isDark ? 'bg-blue-500/20 text-blue-400 border-l-2 border-blue-400' : 'bg-blue-100 text-blue-700 border-l-2 border-blue-500')
                                : (isDark ? 'text-gray-400 hover:text-gray-300 hover:bg-gray-700/30' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50')
                        ]"
                    >
                        <svg class="mr-2 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 4v16m8-8H4"></path>
                        </svg>
                        New Analysis
                    </Link>

                    <Link
                        href="/confluence/history"
                        :class="[
                            'group flex items-center px-4 py-2 text-xs font-medium rounded-lg transition-all duration-200',
                            $page.url === '/confluence/history'
                                ? (isDark ? 'bg-blue-500/20 text-blue-400 border-l-2 border-blue-400' : 'bg-blue-100 text-blue-700 border-l-2 border-blue-500')
                                : (isDark ? 'text-gray-400 hover:text-gray-300 hover:bg-gray-700/30' : 'text-gray-500 hover:text-gray-700 hover:bg-gray-50')
                        ]"
                    >
                        <svg class="mr-2 h-3 w-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        History
                    </Link>
                </div>
            </div>

            <!--            <SidebarLink icon="💹" label="Equity" href="/equity" :collapsed="collapsed" />-->
        </nav>

        <!-- Theme Switcher -->
        <div :class="['p-4 border-t', getThemeClass('sidebarHeader')]">
            <div v-if="collapsed" class="flex justify-center">
                <button
                    @click="toggleTheme"
                    :class="[
                        'p-3 rounded-xl transition-all duration-200 transform hover:scale-105',
                        isDark
                            ? 'bg-yellow-500/20 text-yellow-400 hover:bg-yellow-500/30'
                            : 'bg-gray-700/20 text-gray-700 hover:bg-gray-700/30'
                    ]"
                    :title="isDark ? 'Switch to Light Theme' : 'Switch to Dark Theme'"
                >
                    <svg v-if="isDark" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364 6.364l-.707-.707M6.343 6.343l-.707-.707m12.728 0l-.707.707M6.343 17.657l-.707.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <svg v-else class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>
            </div>
            <div v-else class="flex items-center justify-between">
                <span :class="['text-sm font-medium', getThemeClass('textPrimary')]">
                    {{ isDark ? 'Dark Theme' : 'Light Theme' }}
                </span>
                <button
                    @click="toggleTheme"
                    :class="[
                        'relative inline-flex h-6 w-11 items-center rounded-full transition-colors duration-200',
                        isDark ? 'bg-blue-600' : 'bg-gray-300'
                    ]"
                >
                    <span
                        :class="[
                            'inline-block h-4 w-4 transform rounded-full bg-white transition-transform duration-200',
                            isDark ? 'translate-x-6' : 'translate-x-1'
                        ]"
                    />
                    <span class="sr-only">Toggle theme</span>
                </button>
            </div>
        </div>

        <!-- Add Trade Button at Bottom -->
        <div :class="['p-4 border-t', getThemeClass('sidebarHeader')]">
            <button
                @click="openAddTradeModal"
                :class="[
                    'w-full rounded-xl transition-all duration-200 font-medium shadow-lg transform hover:scale-[1.02]',
                    collapsed ? 'px-3 py-3' : 'px-4 py-3',
                    getThemeClass('primaryButton')
                ]"
            >
                <div v-if="collapsed" class="flex justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                </div>
                <div v-else class="flex items-center justify-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    <span>Add Trade</span>
                </div>
            </button>
        </div>

        <!--        &lt;!&ndash; Optional: Live Trading Indicator &ndash;&gt;-->
        <!--        <div v-if="!collapsed" class="px-4 pb-4">-->
        <!--            <div class="flex items-center justify-center space-x-2 text-xs">-->
        <!--                <div class="w-2 h-2 bg-green-400 rounded-full animate-pulse"></div>-->
        <!--                <span :class="getThemeClass('textMuted')">Live Trading</span>-->
        <!--            </div>-->
        <!--        </div>-->
    </aside>

    <!-- Add Trade Modal -->
    <TradeModal
        :show="showAddTradeModal"
        :form="addTradeForm"
        @close="closeAddTradeModal"
        @submit="submitTrade"
    />
</template>

<script setup>
import {ref, inject, watch} from 'vue'
import {useForm, Link} from '@inertiajs/vue3'
import {useTheme} from '@/composables/useTheme'
import SidebarLink from '@/Components/SidebarLink.vue'
import TradeModal from '@/Components/TradeModal.vue'

const collapsed = ref(true) // Start collapsed by default
const pinned = ref(false) // Track if sidebar is pinned open
const showAddTradeModal = ref(false)

// Theme management
const {isDark, toggleTheme, getThemeClass} = useTheme()

// Get the sidebarCollapsed ref from MainLayout
const sidebarCollapsed = inject('sidebarCollapsed')

// Watch for changes in collapsed state and sync with parent
watch(collapsed, (newValue) => {
    if (sidebarCollapsed) {
        sidebarCollapsed.value = newValue
    }
})

const addTradeForm = useForm({
    trade_date: '',
    symbol: '',
    type: '',
    volume: 0,
    pips: 0,
    profit: 0,
})

const expandSidebar = () => {
    collapsed.value = false
}

const collapseSidebar = () => {
    // Only collapse if not pinned
    if (!pinned.value) {
        collapsed.value = true
    }
}

const togglePinned = () => {
    pinned.value = !pinned.value
    // If unpinning and mouse is not over sidebar, collapse it
    if (!pinned.value) {
        collapsed.value = true
    }
}

const openAddTradeModal = () => {
    addTradeForm.reset()
    showAddTradeModal.value = true
}

const closeAddTradeModal = () => {
    showAddTradeModal.value = false
}

const submitTrade = () => {
    addTradeForm.post('/trades', {
        preserveScroll: true,
        onSuccess: () => {
            closeAddTradeModal()
        }
    })
}
</script>
