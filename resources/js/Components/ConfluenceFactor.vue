<template>
    <div
        @click="$emit('toggle')"
        :class="[
            'flex items-center justify-between p-2 rounded border cursor-pointer transition-all',
            checked
                ? 'border-emerald-500/50 bg-emerald-500/10'
                : 'border-slate-600/30 bg-slate-700/30 hover:bg-slate-600/40'
        ]">

        <div class="flex items-center gap-2 flex-1 min-w-0">
            <!-- Checkbox -->
            <div :class="[
                'w-4 h-4 rounded border flex items-center justify-center flex-shrink-0',
                checked
                    ? 'bg-emerald-500 border-emerald-500'
                    : 'border-slate-400'
            ]">
                <svg v-if="checked" class="w-3 h-3 text-white" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                </svg>
            </div>

            <!-- Title -->
            <div class="flex-1 min-w-0">
                <div class="flex items-center gap-1">
                    <span :class="['text-sm font-medium', checked ? 'text-emerald-300' : 'text-slate-300']">
                        {{ truncateTitle(title) }}
                    </span>
                    <div v-if="isMandatory" class="w-1 h-1 bg-red-400 rounded-full flex-shrink-0 animate-pulse"></div>
                </div>
            </div>
        </div>

        <!-- Percentage -->
        <div :class="[
            'px-2 py-0.5 rounded text-xs font-bold flex-shrink-0',
            checked
                ? 'bg-emerald-500/20 text-emerald-400'
                : 'bg-slate-600/30 text-slate-400'
        ]">
            +{{ percentage }}%
        </div>
    </div>
</template>

<script setup>
defineProps({
    title: String,
    percentage: Number,
    checked: Boolean,
    isMandatory: Boolean
});

defineEmits(['toggle']);

// Truncate long titles for better responsive display
const truncateTitle = (title) => {
    if (title.length > 30) {
        return title.substring(0, 30) + '...';
    }
    return title;
};
</script>
