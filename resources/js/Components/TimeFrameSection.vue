<template>
    <div :class="['bg-slate-800/50 rounded-lg border border-slate-700/50', borderColor]">
        <!-- Collapsible Header -->
        <div
            @click="toggleCollapse"
            class="flex items-center justify-between p-4 cursor-pointer hover:bg-slate-700/30 transition-colors">
            <div class="flex items-center gap-2">
                <div :class="['w-6 h-6 rounded flex items-center justify-center', iconColor]">
                    <svg class="w-4 h-4" :class="textColor" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                </div>
                <div class="flex-1 min-w-0">
                    <h3 :class="['font-semibold text-sm', textColor]">{{ title }}</h3>
                    <p class="text-slate-400 text-xs">{{ subtitle }}</p>
                </div>
                <div v-if="isMandatory" class="px-2 py-1 bg-red-500/20 text-red-400 text-xs font-bold rounded">
                    MANDATORY
                </div>
            </div>

            <!-- Collapse indicator -->
            <div class="flex items-center gap-2">
                <!-- Active count -->
                <div v-if="activeCount > 0" class="px-2 py-1 bg-emerald-500/20 text-emerald-400 text-xs font-bold rounded">
                    {{ activeCount }}/{{ factors.length }}
                </div>
                <!-- Chevron -->
                <svg
                    class="w-4 h-4 text-slate-400 transition-transform duration-200"
                    :class="{ 'rotate-180': isCollapsed }"
                    fill="none"
                    stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                </svg>
            </div>
        </div>

        <!-- Collapsible Content with Scrollable Container -->
        <div
            v-show="!isCollapsed"
            class="border-t border-slate-700/50">
            <!-- Scrollable content area with SMALLER max height -->
            <div class="max-h-48 overflow-y-auto custom-scrollbar p-4 pt-3">
                <!-- Grid layout for factors - responsive -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-2">
                    <ConfluenceFactor
                        v-for="factor in factors"
                        :key="factor.key"
                        :title="factor.title"
                        :percentage="factor.percentage"
                        :checked="confluenceFactors[factor.key]"
                        :isMandatory="factor.isMandatory"
                        @toggle="$emit('toggleFactor', factor.key)"
                    />
                </div>
            </div>
        </div>
    </div>
</template>

<script setup>
import { ref, computed } from 'vue';
import ConfluenceFactor from '@/Components/ConfluenceFactor.vue';

const props = defineProps({
    title: String,
    subtitle: String,
    factors: Array,
    confluenceFactors: Object,
    iconColor: String,
    textColor: String,
    borderColor: String,
    isMandatory: Boolean
});

defineEmits(['toggleFactor']);

// Collapsible state
const isCollapsed = ref(true); // Start collapsed by default

// Count active factors
const activeCount = computed(() => {
    return props.factors.filter(factor => props.confluenceFactors[factor.key]).length;
});

const toggleCollapse = () => {
    isCollapsed.value = !isCollapsed.value;
};
</script>

<style scoped>
/* Custom scrollbar styling to match your project's dark theme */
.custom-scrollbar::-webkit-scrollbar {
    width: 6px;
}

.custom-scrollbar::-webkit-scrollbar-track {
    background: rgba(30, 41, 59, 0.3); /* slate-800 with opacity */
    border-radius: 3px;
}

.custom-scrollbar::-webkit-scrollbar-thumb {
    background: rgba(71, 85, 105, 0.8); /* slate-600 with opacity */
    border-radius: 3px;
    transition: background 0.2s ease;
}

.custom-scrollbar::-webkit-scrollbar-thumb:hover {
    background: rgba(100, 116, 139, 0.9); /* slate-500 with opacity */
}

/* Firefox scrollbar styling */
.custom-scrollbar {
    scrollbar-width: thin;
    scrollbar-color: rgba(71, 85, 105, 0.8) rgba(30, 41, 59, 0.3);
}
</style>
