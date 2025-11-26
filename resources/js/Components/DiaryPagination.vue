<template>
    <div class="flex items-center justify-center">
        <nav class="flex items-center gap-1">
            <button
                v-for="(link, index) in links"
                :key="index"
                class="px-3 py-1 rounded-md"
                :class="getLinkClasses(link)"
                @click="handleClick(link)"
                v-html="link.label"
                :disabled="!link.url || link.active"
            ></button>
        </nav>
    </div>
</template>

<script setup>
import { defineProps, defineEmits } from 'vue';

const props = defineProps({
    links: {
        type: Array,
        required: true
    }
});

const emit = defineEmits(['page-changed']);

const getLinkClasses = (link) => {
    if (!link.url) {
        return 'text-gray-300 cursor-not-allowed';
    }

    if (link.active) {
        return 'bg-indigo-600 text-white';
    }

    return 'bg-white text-gray-700 hover:bg-gray-100';
};

const handleClick = (link) => {
    if (link.url && !link.active) {
        // Extract page number from URL
        const url = new URL(link.url, window.location.origin);
        const page = url.searchParams.get('page') || 1;
        emit('page-changed', parseInt(page));
    }
};
</script>
