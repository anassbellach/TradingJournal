<template>
    <Link
        :href="href"
        :class="[
            'flex items-center space-x-3 px-4 py-3 rounded-xl transition-all duration-200 group relative overflow-hidden',
            isActive
                ? `${getThemeClass('primaryButton')} shadow-lg transform scale-[1.02]`
                : `${getThemeClass('textSecondary')} ${getThemeClass('hoverBg')} hover:scale-[1.01]`,
            collapsed ? 'justify-center px-3' : ''
        ]"
    >
        <!-- Icon with enhanced styling -->
        <span
            :class="[
                'text-lg flex-shrink-0 transition-transform duration-200',
                isActive ? 'scale-110' : 'group-hover:scale-105'
            ]"
        >
            {{ icon }}
        </span>

        <!-- Label with smooth transition -->
        <span
            v-if="!collapsed"
            :class="[
                'font-medium transition-all duration-200',
                isActive
                    ? 'text-white font-semibold'
                    : isDark
                        ? 'text-gray-300 group-hover:text-white'
                        : 'text-gray-600 group-hover:text-gray-900'
            ]"
        >
            {{ label }}
        </span>

        <!-- Active indicator -->
        <div
            v-if="isActive && !collapsed"
            class="absolute right-2 w-2 h-2 bg-white rounded-full opacity-80"
        />

        <!-- Tooltip for collapsed state -->
        <div
            v-if="collapsed"
            class="absolute left-full ml-2 px-2 py-1 bg-gray-900 text-white text-xs rounded opacity-0 group-hover:opacity-100 transition-opacity duration-200 pointer-events-none whitespace-nowrap z-50"
        >
            {{ label }}
        </div>
    </Link>
</template>

<script setup>
import {computed} from 'vue'
import {Link, usePage} from '@inertiajs/vue3'
import {useTheme} from '@/composables/useTheme'

const props = defineProps({
    icon: String,
    label: String,
    href: String,
    collapsed: Boolean
})

const {isDark, getThemeClass} = useTheme()
const page = usePage()

// Check if this link is active
const isActive = computed(() => {
    const currentPath = page.url
    if (props.href === '/') {
        return currentPath === '/' || currentPath === '/dashboard'
    }
    return currentPath.startsWith(props.href)
})
</script>
