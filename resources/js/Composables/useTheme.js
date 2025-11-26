// resources/js/composables/useTheme.js
import { ref, watch } from 'vue'

const isDark = ref(false) // Default to light theme

// Update CSS classes based on theme
const updateTheme = () => {
    if (typeof window === 'undefined') return

    if (isDark.value) {
        document.documentElement.classList.add('dark')
        document.documentElement.classList.remove('light')
    } else {
        document.documentElement.classList.add('light')
        document.documentElement.classList.remove('dark')
    }
}

// Initialize theme from localStorage or system preference
const initTheme = () => {
    if (typeof window === 'undefined') return

    const savedTheme = localStorage.getItem('theme')
    if (savedTheme) {
        isDark.value = savedTheme === 'dark'
    } else {
        // Check system preference
        isDark.value = window.matchMedia('(prefers-color-scheme: dark)').matches
    }
    updateTheme()
}

// Watch for theme changes and update localStorage
watch(isDark, (newValue) => {
    if (typeof window !== 'undefined') {
        localStorage.setItem('theme', newValue ? 'dark' : 'light')
        updateTheme()
    }
})

// Toggle theme
const toggleTheme = () => {
    isDark.value = !isDark.value
}

// Theme classes for different components
const themeClasses = {
    // Main backgrounds
    mainBg: {
        dark: 'bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-gray-100',
        light: 'bg-gradient-to-br from-slate-50 via-white to-blue-50 text-gray-900'
    },

    // Sidebar
    sidebarBg: {
        dark: 'bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white border-gray-700/50',
        light: 'bg-gradient-to-br from-white via-slate-50 to-blue-50 text-gray-900 border-slate-200 shadow-2xl'
    },

    sidebarHeader: {
        dark: 'bg-gradient-to-r from-gray-800/50 to-gray-700/50 border-gray-700/30',
        light: 'bg-gradient-to-r from-white/80 to-slate-100/60 border-slate-200/80'
    },

    // Cards
    card: {
        dark: 'bg-gray-800/50 border-gray-700/50 backdrop-blur-sm',
        light: 'bg-white/90 border-slate-200/80 backdrop-blur-sm shadow-xl'
    },

    cardHeader: {
        dark: 'bg-gradient-to-r from-gray-800/50 to-gray-700/50 border-gray-700/30',
        light: 'bg-gradient-to-r from-slate-50/80 to-white/90 border-slate-200/60'
    },

    // Dashboard specific cards
    dashboardCard: {
        dark: 'bg-gradient-to-br from-gray-800/50 to-gray-700/30 border-gray-700/30 shadow-2xl backdrop-blur-sm',
        light: 'bg-gradient-to-br from-white/95 to-slate-50/90 border-slate-200/60 shadow-2xl backdrop-blur-sm'
    },

    // Stats widgets
    statsCard: {
        dark: 'bg-gray-800/40 border-gray-700/40 hover:bg-gray-800/60',
        light: 'bg-white/90 border-slate-200/60 hover:bg-white/95 shadow-lg hover:shadow-xl'
    },

    // Calendar component
    calendarCard: {
        dark: 'bg-gradient-to-br from-gray-800/50 to-gray-700/30 border-gray-700/30',
        light: 'bg-gradient-to-br from-white/95 to-slate-50/80 border-slate-200/50'
    },

    calendarHeader: {
        dark: 'bg-gradient-to-r from-gray-800/60 to-gray-700/40 border-gray-700/40',
        light: 'bg-gradient-to-r from-slate-50/90 to-white/80 border-slate-200/60'
    },

    calendarDay: {
        dark: 'hover:bg-gray-700/30 border-gray-700/20',
        light: 'hover:bg-slate-50/80 border-slate-200/30'
    },

    // Calendar weekend cells
    calendarWeekend: {
        dark: 'bg-gray-800/20 border border-gray-700/20 opacity-60',
        light: 'bg-slate-100/40 border border-slate-300/30 opacity-70'
    },

    // Calendar profit/loss cells
    calendarProfit: {
        dark: 'bg-gradient-to-br from-green-900/30 to-green-800/20 border border-green-700/40',
        light: 'bg-gradient-to-br from-green-50/80 to-emerald-50/60 border border-green-200/60'
    },

    calendarLoss: {
        dark: 'bg-gradient-to-br from-red-900/30 to-red-800/20 border border-red-700/40',
        light: 'bg-gradient-to-br from-red-50/80 to-rose-50/60 border border-red-200/60'
    },

    calendarToday: {
        dark: 'ring-2 ring-blue-500 bg-gradient-to-br from-blue-900/30 to-blue-800/20',
        light: 'ring-2 ring-blue-500 bg-gradient-to-br from-blue-50/80 to-indigo-50/60'
    },

    // Performance charts
    chartCard: {
        dark: 'bg-gradient-to-br from-gray-800/40 to-gray-700/20 border-gray-700/30',
        light: 'bg-gradient-to-br from-white/95 to-slate-50/80 border-slate-200/50'
    },

    chartHeader: {
        dark: 'bg-gradient-to-r from-gray-800/50 to-gray-700/30 border-gray-700/30',
        light: 'bg-gradient-to-r from-slate-50/80 to-white/90 border-slate-200/50'
    },

    // Chart background and controls
    chartBackground: {
        dark: 'bg-gradient-to-br from-gray-900 to-gray-800',
        light: 'bg-gradient-to-br from-white to-slate-50'
    },

    chartControlsBg: {
        dark: 'bg-gray-800/50 backdrop-blur-sm border-gray-700',
        light: 'bg-white/80 backdrop-blur-sm border-slate-200'
    },

    chartButton: {
        dark: 'bg-gray-700/50 text-gray-300 hover:text-white hover:bg-gray-600',
        light: 'bg-slate-100/80 text-slate-600 hover:text-slate-900 hover:bg-slate-200'
    },

    chartButtonActive: {
        dark: 'bg-blue-600 text-white shadow-lg',
        light: 'bg-blue-500 text-white shadow-lg'
    },

    chartSelect: {
        dark: 'bg-gray-700 border-gray-600 text-white',
        light: 'bg-white border-slate-300 text-slate-900'
    },

    chartStatsCard: {
        dark: 'bg-gray-700/50',
        light: 'bg-slate-100/80'
    },

    // Evaluation component
    evaluationCard: {
        dark: 'bg-gradient-to-br from-gray-800/50 to-gray-700/30 border-gray-700/40',
        light: 'bg-gradient-to-br from-white/95 to-slate-50/80 border-slate-200/60'
    },

    // Performance overview card
    performanceCard: {
        dark: 'bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 text-white border-gray-700/50',
        light: 'bg-gradient-to-br from-white via-slate-50 to-blue-50 text-slate-900 border-slate-200/80'
    },

    performanceHeader: {
        dark: 'bg-gradient-to-r from-gray-800/50 to-gray-700/50 border-gray-700/30',
        light: 'bg-gradient-to-r from-slate-50/80 to-white/90 border-slate-200/80'
    },

    performanceStatsCard: {
        dark: 'bg-gray-800/30 border-gray-700/30 hover:shadow-lg hover:shadow-black/20',
        light: 'bg-white/80 border-slate-200/60 hover:shadow-xl hover:shadow-slate-200/50'
    },

    // Buttons
    primaryButton: {
        dark: 'bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white border-blue-600/30',
        light: 'bg-gradient-to-r from-blue-500 to-indigo-500 hover:from-blue-600 hover:to-indigo-600 text-white border-blue-400/30 shadow-lg hover:shadow-xl'
    },

    secondaryButton: {
        dark: 'bg-gradient-to-r from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 text-white border-gray-600/50',
        light: 'bg-gradient-to-r from-slate-200 to-slate-300 hover:from-slate-300 hover:to-slate-400 text-slate-700 border-slate-300 shadow-sm hover:shadow-md'
    },

    // Navigation buttons (for calendar, etc.)
    navButton: {
        dark: 'bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 border-gray-600/50 text-gray-200',
        light: 'bg-gradient-to-br from-slate-200 to-slate-300 hover:from-slate-300 hover:to-slate-400 border-slate-300 text-slate-700'
    },

    // Form inputs
    input: {
        dark: 'bg-gray-700/50 border-gray-600 text-gray-100 placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500',
        light: 'bg-white/95 border-slate-300 text-slate-900 placeholder-slate-400 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500 shadow-sm'
    },

    // Text colors
    textPrimary: {
        dark: 'text-gray-100',
        light: 'text-slate-900'
    },

    textSecondary: {
        dark: 'text-gray-400',
        light: 'text-slate-600'
    },

    textMuted: {
        dark: 'text-gray-500',
        light: 'text-slate-500'
    },

    textAccent: {
        dark: 'text-blue-400',
        light: 'text-blue-600'
    },

    // Market status text
    textMarketClosed: {
        dark: 'text-gray-500',
        light: 'text-slate-500'
    },

    // Profit/Loss text colors
    textProfit: {
        dark: 'text-green-400',
        light: 'text-green-600'
    },

    textLoss: {
        dark: 'text-red-400',
        light: 'text-red-500'
    },

    // Trade type indicators
    textLong: {
        dark: 'text-green-400',
        light: 'text-green-600'
    },

    textShort: {
        dark: 'text-red-400',
        light: 'text-red-500'
    },

    // Hover states
    hoverBg: {
        dark: 'hover:bg-gray-700/50',
        light: 'hover:bg-slate-100/80'
    },

    // Flash messages
    successMessage: {
        dark: 'bg-green-900/50 border-green-500/50 text-green-200',
        light: 'bg-green-50 border-green-300 text-green-700'
    },

    errorMessage: {
        dark: 'bg-red-900/50 border-red-500/50 text-red-200',
        light: 'bg-red-50 border-red-300 text-red-700'
    },

    warningMessage: {
        dark: 'bg-yellow-900/50 border-yellow-500/50 text-yellow-200',
        light: 'bg-yellow-50 border-yellow-300 text-yellow-700'
    },

    infoMessage: {
        dark: 'bg-blue-900/50 border-blue-500/50 text-blue-200',
        light: 'bg-blue-50 border-blue-300 text-blue-700'
    },

    // Table styles
    tableHeader: {
        dark: 'bg-gradient-to-r from-gray-800/80 to-gray-700/80 border-gray-700/30 text-gray-300',
        light: 'bg-gradient-to-r from-slate-50/90 to-white/80 border-slate-200/60 text-slate-700'
    },

    tableRow: {
        dark: 'divide-gray-700/50',
        light: 'divide-slate-200/60'
    },

    tableCell: {
        dark: 'border-gray-700/30',
        light: 'border-slate-200/40'
    },

    // Dropdown
    dropdown: {
        dark: 'bg-gray-800 border-gray-700/50',
        light: 'bg-white border-slate-200 shadow-2xl'
    },

    // Modal
    modal: {
        dark: 'bg-gray-800/95 border-gray-700/50',
        light: 'bg-white/95 border-slate-200/60'
    },

    // Progress indicators
    progressBar: {
        dark: 'bg-gray-700/50',
        light: 'bg-slate-200/80'
    },

    progressFill: {
        dark: 'bg-gradient-to-r from-blue-600 to-purple-600',
        light: 'bg-gradient-to-r from-blue-500 to-indigo-500'
    },

    // Trade Modal specific classes
    modalOverlay: {
        dark: 'bg-black/75',
        light: 'bg-slate-900/50'
    },

    modalContainer: {
        dark: 'bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900 border-gray-700/50 text-white',
        light: 'bg-gradient-to-br from-white via-slate-50 to-blue-50 border-slate-200/80 text-slate-900'
    },

    modalHeader: {
        dark: 'bg-gradient-to-r from-gray-800/50 to-gray-700/50 border-gray-700/30',
        light: 'bg-gradient-to-r from-slate-50/90 to-white/80 border-slate-200/80'
    },

    modalIconContainer: {
        dark: 'bg-gradient-to-br from-blue-600/20 to-blue-500/10 border-blue-500/30',
        light: 'bg-gradient-to-br from-blue-100/80 to-blue-50/60 border-blue-200/60'
    },

    modalIcon: {
        dark: 'text-blue-400',
        light: 'text-blue-600'
    },

    modalCloseButton: {
        dark: 'hover:bg-gray-700/50 border-gray-700/30 text-gray-400 hover:text-white',
        light: 'hover:bg-slate-100/80 border-slate-200/60 text-slate-500 hover:text-slate-900'
    },

    modalTabBorder: {
        dark: 'border-gray-700/30',
        light: 'border-slate-200/60'
    },

    modalTabActive: {
        dark: 'border-blue-500 text-blue-400',
        light: 'border-blue-500 text-blue-600'
    },

    modalTabInactive: {
        dark: 'border-transparent text-gray-400 hover:text-gray-300 hover:border-gray-600',
        light: 'border-transparent text-slate-500 hover:text-slate-700 hover:border-slate-400'
    },

    modalFormInput: {
        dark: 'bg-gray-800/50 border-gray-700/50 text-white focus:border-blue-500/50',
        light: 'bg-white/95 border-slate-300 text-slate-900 focus:border-blue-500'
    },

    modalFormLabel: {
        dark: 'text-gray-300',
        light: 'text-slate-700'
    },

    modalSectionCard: {
        dark: 'bg-gradient-to-br from-gray-800/30 to-gray-900/30 border-gray-700/30',
        light: 'bg-gradient-to-br from-white/95 to-slate-50/80 border-slate-200/60'
    },

    modalDirectionButtonLong: {
        dark: 'bg-gradient-to-br from-green-900/30 to-green-800/20 text-green-300 border-green-700/50',
        light: 'bg-gradient-to-br from-green-50/90 to-green-100/70 text-green-700 border-green-200/60'
    },

    modalDirectionButtonShort: {
        dark: 'bg-gradient-to-br from-red-900/30 to-red-800/20 text-red-300 border-red-700/50',
        light: 'bg-gradient-to-br from-red-50/90 to-red-100/70 text-red-700 border-red-200/60'
    },

    modalDirectionButtonInactive: {
        dark: 'bg-gray-800/50 text-gray-300 border-gray-700/50 hover:bg-gray-700/50',
        light: 'bg-white/95 text-slate-700 border-slate-300 hover:bg-slate-50'
    },

    modalAdvancedCardGreen: {
        dark: 'bg-gradient-to-br from-green-900/20 to-green-800/10 border-green-700/30',
        light: 'bg-gradient-to-br from-green-50/90 to-green-100/70 border-green-200/60'
    },

    modalAdvancedCardBlue: {
        dark: 'bg-gradient-to-br from-blue-900/20 to-blue-800/10 border-blue-700/30',
        light: 'bg-gradient-to-br from-blue-50/90 to-blue-100/70 border-blue-200/60'
    },

    modalAdvancedCardOrange: {
        dark: 'bg-gradient-to-br from-orange-900/20 to-orange-800/10 border-orange-700/30',
        light: 'bg-gradient-to-br from-orange-50/90 to-orange-100/70 border-orange-200/60'
    },

    modalAdvancedCardPurple: {
        dark: 'bg-gradient-to-br from-purple-900/20 to-purple-800/10 border-purple-700/30',
        light: 'bg-gradient-to-br from-purple-50/90 to-purple-100/70 border-purple-200/60'
    },

    modalScreenshotArea: {
        dark: 'border-gray-700/50 bg-gradient-to-br from-gray-800/20 to-gray-900/20',
        light: 'border-slate-300/60 bg-gradient-to-br from-slate-50/80 to-white/60'
    },

    modalScreenshotIcon: {
        dark: 'bg-gradient-to-br from-gray-800/50 to-gray-700/30',
        light: 'bg-gradient-to-br from-slate-100/80 to-slate-200/60'
    },

    modalUploadButton: {
        dark: 'bg-gradient-to-r from-blue-600/20 to-blue-500/10 text-blue-400 hover:text-blue-300 border-blue-500/30',
        light: 'bg-gradient-to-r from-blue-100/80 to-blue-50/60 text-blue-600 hover:text-blue-700 border-blue-200/60'
    },

    modalFooter: {
        dark: 'bg-gradient-to-r from-gray-900/50 to-gray-800/50 border-gray-700/30',
        light: 'bg-gradient-to-r from-slate-50/80 to-white/90 border-slate-200/60'
    },

    modalCancelButton: {
        dark: 'border-gray-700/50 text-gray-300 bg-gray-800/50 hover:bg-gray-700/50 focus:ring-gray-500/20',
        light: 'border-slate-300 text-slate-700 bg-white/90 hover:bg-slate-50 focus:ring-slate-500/20'
    },

    // Trade Detail View specific classes
    tradeDetailBackground: {
        dark: 'bg-gradient-to-br from-gray-900 via-gray-800 to-gray-900',
        light: 'bg-gradient-to-br from-slate-50 via-white to-blue-50'
    },

    tradeDetailCard: {
        dark: 'bg-gradient-to-br from-gray-800/50 to-gray-700/30 border-gray-700/30',
        light: 'bg-gradient-to-br from-white/95 to-slate-50/80 border-slate-200/60 shadow-xl'
    },

    tradeDetailProfitCard: {
        dark: 'bg-gradient-to-br from-gray-800/50 to-gray-700/30 border-gray-700/30',
        light: 'bg-gradient-to-br from-white/95 to-slate-50/80 border-slate-200/60 shadow-lg'
    },

    tradeDetailStatsCard: {
        dark: 'bg-gradient-to-br from-gray-700/50 to-gray-600/30 border-gray-600/30',
        light: 'bg-gradient-to-br from-white/90 to-slate-50/70 border-slate-200/60 shadow-md'
    },

    tradeDetailAnalysisCard: {
        dark: 'bg-gradient-to-br from-gray-700/50 to-gray-600/30 border-gray-600/30',
        light: 'bg-gradient-to-br from-white/90 to-slate-50/70 border-slate-200/60 shadow-md'
    },

    tradeDetailTag: {
        dark: 'backdrop-blur-sm',
        light: 'backdrop-blur-sm shadow-sm'
    },

    tradeDetailTagBlue: {
        dark: 'bg-gradient-to-br from-blue-900/30 to-blue-800/20 text-blue-300 border-blue-700/40',
        light: 'bg-gradient-to-br from-blue-50/90 to-blue-100/70 text-blue-700 border-blue-200/60'
    },

    tradeDetailTagPurple: {
        dark: 'bg-gradient-to-br from-purple-900/30 to-purple-800/20 text-purple-300 border-purple-700/40',
        light: 'bg-gradient-to-br from-purple-50/90 to-purple-100/70 text-purple-700 border-purple-200/60'
    },

    tradeDetailTagPink: {
        dark: 'bg-gradient-to-br from-pink-900/30 to-pink-800/20 text-pink-300 border-pink-700/40',
        light: 'bg-gradient-to-br from-pink-50/90 to-pink-100/70 text-pink-700 border-pink-200/60'
    },

    tradeDetailNoScreenshot: {
        dark: 'border-gray-700/50 bg-gray-800/20',
        light: 'border-slate-300/60 bg-slate-50/40'
    },

    tradeDetailUploadButton: {
        dark: 'text-blue-400 hover:text-blue-300 bg-blue-900/20 hover:bg-blue-900/40 border-blue-700/30',
        light: 'text-blue-600 hover:text-blue-700 bg-blue-50/80 hover:bg-blue-100/60 border-blue-200/60'
    },

    tradeDetailImageButton: {
        dark: 'bg-gray-800/80 hover:bg-gray-800 border-gray-700/50',
        light: 'bg-white/90 hover:bg-white border-slate-200/60 text-slate-700'
    },

    tradeDetailModalOverlay: {
        dark: 'bg-black/75',
        light: 'bg-slate-900/50'
    },

    tradeDetailModal: {
        dark: 'bg-gradient-to-br from-gray-800/90 to-gray-700/80 border-gray-700/50',
        light: 'bg-gradient-to-br from-white/95 to-slate-50/90 border-slate-200/60'
    },

    tradeDetailUploadArea: {
        dark: 'border-gray-600/50 bg-gray-800/20',
        light: 'border-slate-300/60 bg-slate-50/40'
    },

    tradeDetailUploadLabel: {
        dark: 'bg-gradient-to-br from-gray-700/50 to-gray-600/30 text-blue-400 hover:text-blue-300 border-gray-600/30',
        light: 'bg-gradient-to-br from-white/90 to-slate-50/70 text-blue-600 hover:text-blue-700 border-slate-200/60'
    },

    // Status badges/pills
    statusPill: {
        dark: 'bg-gray-700/50 text-gray-300 border-gray-700/30',
        light: 'bg-slate-100/80 text-slate-600 border-slate-200/60'
    },

    // Gradient backgrounds for profit indicators
    profitGradient: {
        dark: 'bg-gradient-to-br from-green-900/20 to-green-800/10 border-green-700/30',
        light: 'bg-gradient-to-br from-green-50/90 to-emerald-50/70 border-green-200/60'
    },

    lossGradient: {
        dark: 'bg-gradient-to-br from-red-900/20 to-red-800/10 border-red-700/30',
        light: 'bg-gradient-to-br from-red-50/90 to-rose-50/70 border-red-200/60'
    },

    // Icons and arrows
    iconProfit: {
        dark: 'text-green-400',
        light: 'text-green-500'
    },

    iconLoss: {
        dark: 'text-red-400',
        light: 'text-red-500'
    },

    // Chart specific colors for ApexCharts theme switching
    chartTheme: {
        dark: 'dark',
        light: 'light'
    },

    chartGridColor: {
        dark: '#374151',
        light: '#e2e8f0'
    },

    chartTextColor: {
        dark: '#9ca3af',
        light: '#64748b'
    },

    chartBorderColor: {
        dark: '#4b5563',
        light: '#cbd5e1'
    },

    // Hover overlays
    hoverOverlay: {
        dark: 'bg-gradient-to-br from-white/5 to-transparent',
        light: 'bg-gradient-to-br from-slate-900/5 to-transparent'
    }
}

// Get theme-specific class
const getThemeClass = (component) => {
    const theme = isDark.value ? 'dark' : 'light'
    return themeClasses[component]?.[theme] || ''
}

// Get chart theme options for ApexCharts
const getChartThemeOptions = () => {
    return {
        theme: isDark.value ? 'dark' : 'light',
        gridColor: isDark.value ? '#374151' : '#e2e8f0',
        textColor: isDark.value ? '#9ca3af' : '#64748b',
        borderColor: isDark.value ? '#4b5563' : '#cbd5e1',
        backgroundColor: isDark.value ? '#1f2937' : '#ffffff',
        tooltipBorderColor: isDark.value ? '#374151' : '#e2e8f0',
        tooltipTextColor: isDark.value ? '#f9fafb' : '#1f2937'
    }
}

// Get chart colors based on theme
const getChartColors = () => {
    return {
        primary: isDark.value ? '#3b82f6' : '#2563eb',
        success: isDark.value ? '#10b981' : '#059669',
        danger: isDark.value ? '#ef4444' : '#dc2626',
        warning: isDark.value ? '#f59e0b' : '#d97706',
        info: isDark.value ? '#06b6d4' : '#0891b2',
        purple: isDark.value ? '#8b5cf6' : '#7c3aed'
    }
}

// Global theme state
let isInitialized = false

export function useTheme() {
    // Initialize theme only once
    if (!isInitialized && typeof window !== 'undefined') {
        initTheme()
        isInitialized = true
    }

    return {
        isDark,
        toggleTheme,
        getThemeClass,
        getChartThemeOptions,
        getChartColors,
        themeClasses
    }
}
