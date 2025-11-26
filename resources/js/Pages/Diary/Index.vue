<template>
    <div :class="['rounded-2xl shadow-2xl border h-full flex flex-col backdrop-blur-sm', getThemeClass('card')]">
        <!-- Header - Matching calendar component style -->
        <header :class="['shadow-2xl flex items-center justify-between border-b p-4 rounded-t-2xl backdrop-blur-sm', getThemeClass('cardHeader')]">
            <div class="flex items-center space-x-4">
                <div>
                    <h1 :class="['text-xl font-bold', getThemeClass('textPrimary')]">Trading Diary</h1>
                    <p :class="['text-xs mt-1', getThemeClass('textSecondary')]">Document your trading journey</p>
                </div>
            </div>

            <button
                @click="showCreateModal = true"
                :class="[
                    'rounded-full w-10 h-10 flex items-center justify-center transition-all duration-200 shadow-lg border hover:scale-105',
                    isDark
                        ? 'bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 border-gray-600/50'
                        : 'bg-gradient-to-br from-gray-200 to-gray-300 hover:from-gray-300 hover:to-gray-400 border-gray-300'
                ]"
            >
                <svg :class="['w-5 h-5', getThemeClass('textPrimary')]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                </svg>
            </button>
        </header>

        <div class="p-4 flex-1 flex flex-col">
            <!-- Filtering tools - Enhanced styling -->
            <div :class="['rounded-2xl shadow-lg p-6 mb-6 border backdrop-blur-sm', getThemeClass('card')]">
                <div class="flex flex-wrap gap-4">
                    <div class="flex flex-col w-full md:w-64">
                        <label :class="['text-sm mb-1', getThemeClass('textSecondary')]">Date Range</label>
                        <div class="flex gap-2">
                            <input
                                type="date"
                                v-model="filters.fromDate"
                                :class="['border rounded px-3 py-2 text-sm w-full', getThemeClass('input')]"
                            />
                            <span :class="['self-center', getThemeClass('textSecondary')]">to</span>
                            <input
                                type="date"
                                v-model="filters.toDate"
                                :class="['border rounded px-3 py-2 text-sm w-full', getThemeClass('input')]"
                            />
                        </div>
                    </div>

                    <div class="flex flex-col w-full md:w-48">
                        <label :class="['text-sm mb-1', getThemeClass('textSecondary')]">Tag</label>
                        <select
                            v-model="filters.tag"
                            :class="['border rounded px-3 py-2 text-sm', getThemeClass('input')]"
                        >
                            <option value="">All Tags</option>
                            <option v-for="tag in availableTags" :key="tag" :value="tag">{{ tag }}</option>
                        </select>
                    </div>

                    <div class="flex items-end">
                        <button
                            @click="applyFilters"
                            :class="[
                                'px-4 py-2 border rounded-md font-medium transition-all duration-200 shadow-lg hover:scale-105 backdrop-blur-sm',
                                isDark
                                    ? 'bg-gradient-to-br from-gray-700 to-gray-600 hover:from-gray-600 hover:to-gray-500 text-white border-gray-600/50'
                                    : 'bg-gradient-to-br from-gray-200 to-gray-300 hover:from-gray-300 hover:to-gray-400 text-gray-700 border-gray-300'
                            ]"
                        >
                            Apply Filters
                        </button>
                        <button
                            @click="resetFilters"
                            :class="['ml-2 px-4 py-2 transition-all duration-200 font-medium', getThemeClass('textSecondary'), isDark ? 'hover:text-white' : 'hover:text-gray-900']"
                        >
                            Reset
                        </button>
                    </div>
                </div>
            </div>

            <!-- Stats cards - Enhanced with gradients and better visual hierarchy -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6" v-if="stats">
                <div :class="['rounded-lg shadow-sm p-4 border', getThemeClass('card')]">
                    <h3 :class="['text-sm uppercase', getThemeClass('textSecondary')]">Total Entries</h3>
                    <p :class="['text-2xl font-bold', getThemeClass('textPrimary')]">{{ stats.total_entries }}</p>
                </div>
                <div :class="['rounded-lg shadow-sm p-4 border', getThemeClass('card')]">
                    <h3 :class="['text-sm uppercase', getThemeClass('textSecondary')]">Average Mood</h3>
                    <p :class="['text-2xl font-bold', getThemeClass('textPrimary')]">{{ formattedMoodAverage }}</p>
                </div>
                <div :class="['rounded-lg shadow-sm p-4 border', getThemeClass('card')]">
                    <h3 :class="['text-sm uppercase', getThemeClass('textSecondary')]">This Month</h3>
                    <p :class="['text-2xl font-bold', getThemeClass('textPrimary')]">{{ getEntriesForCurrentMonth() }}</p>
                </div>
                <div :class="['rounded-lg shadow-sm p-4 border', getThemeClass('card')]">
                    <h3 :class="['text-sm uppercase', getThemeClass('textSecondary')]">Top Tag</h3>
                    <p v-if="stats.common_tags && stats.common_tags.length" :class="['text-2xl font-bold', getThemeClass('textPrimary')]">
                        {{ Object.keys(stats.common_tags)[0] }}
                    </p>
                    <p v-else :class="['text-lg', getThemeClass('textSecondary')]">No tags yet</p>
                </div>
            </div>

            <!-- Diary entries list - Enhanced grid -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <diary-entry-card
                    v-for="entry in entries.data"
                    :key="entry.id"
                    :entry="entry"
                    @click="viewEntry(entry)"
                    @edit="editEntry(entry)"
                    @delete="confirmDelete(entry)"
                />
            </div>

            <!-- Pagination - Enhanced styling -->
            <div class="flex justify-center mt-6" v-if="entries.data && entries.data.length">
                <diary-pagination :links="entries.links" @page-changed="changePage" />
            </div>

            <!-- Empty state - Enhanced with better visual hierarchy -->
            <div v-if="!loading && (!entries.data || entries.data.length === 0)" class="text-center py-10">
                <div :class="['mb-2', getThemeClass('textMuted')]">
                    <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V7a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h3 :class="['text-lg font-medium', getThemeClass('textPrimary')]">No diary entries yet</h3>
                <p :class="['mt-1', getThemeClass('textSecondary')]">Start documenting your trading journey by creating your first entry.</p>
                <div class="mt-6">
                    <button
                        @click="showCreateModal = true"
                        :class="['px-4 py-2 rounded-md shadow-sm', getThemeClass('primaryButton')]"
                    >
                        Create First Entry
                    </button>
                </div>
            </div>

            <!-- Loading state - Enhanced spinner -->
            <div v-if="loading" class="flex justify-center py-10">
                <div class="spinner" :class="isDark ? 'border-l-blue-400' : 'border-l-blue-600'"></div>
            </div>
        </div>

        <!-- Modals -->
        <diary-entry-form
            v-if="showCreateModal || showEditModal"
            :show="showCreateModal || showEditModal"
            :entry="currentEntry"
            @close="closeModal"
            @saved="entrySaved"
        />
        <diary-entry-detail
            v-if="showViewModal"
            :show="showViewModal"
            :entry="currentEntry"
            @close="showViewModal = false"
            @edit="startEdit"
        />
        <confirmation-modal
            v-if="showDeleteModal"
            :show="showDeleteModal"
            title="Delete Diary Entry"
            message="Are you sure you want to delete this diary entry? This action cannot be undone."
            @confirm="deleteEntry"
            @cancel="showDeleteModal = false"
        />
    </div>
</template>

<script setup>
import { ref, onMounted, computed } from 'vue';
import { Inertia } from '@inertiajs/inertia';
import { usePage } from '@inertiajs/vue3';
import { useTheme } from '@/composables/useTheme';

import DiaryEntryCard from '@/Components/DiaryEntryCard.vue';
import DiaryEntryForm from '@/Components/DiaryEntryForm.vue';
import DiaryEntryDetail from '@/Components/DiaryEntryDetail.vue';
import ConfirmationModal from '@/Components/ConfirmationModal.vue';
import DiaryPagination from '@/Components/DiaryPagination.vue';
import MainLayout from '@/Layouts/MainLayout.vue';

defineOptions({ layout: MainLayout });

const props = defineProps({
    entries: Object,
    filters: Object,
    stats: Object,
});

const { isDark, getThemeClass } = useTheme();

const loading = ref(false);
const showCreateModal = ref(false);
const showEditModal = ref(false);
const showViewModal = ref(false);
const showDeleteModal = ref(false);

const currentEntry = ref(null);
const currentPage = ref(1);
const availableTags = ref([]);

const filters = ref({
    fromDate: props.filters?.from_date || '',
    toDate: props.filters?.to_date || '',
    tag: props.filters?.tag || '',
});

const formattedMoodAverage = computed(() => {
    const value = props.stats?.mood_average;
    return typeof value === 'number' ? `${value.toFixed(1)}/10` : 'N/A';
});

const collectAvailableTags = () => {
    const tagsSet = new Set();
    if (props.entries.data) {
        props.entries.data.forEach((entry) => {
            if (entry.tags) {
                entry.tags.forEach((tag) => tagsSet.add(tag));
            }
        });
    }
    availableTags.value = Array.from(tagsSet);
};

const applyFilters = () => {
    changePage(1);
};

const resetFilters = () => {
    filters.value = { fromDate: '', toDate: '', tag: '' };
    changePage(1);
};

const changePage = (page) => {
    loading.value = true;
    currentPage.value = page;
    const params = { page };

    if (filters.value.fromDate && filters.value.toDate) {
        params.from_date = filters.value.fromDate;
        params.to_date = filters.value.toDate;
    }
    if (filters.value.tag) {
        params.tag = filters.value.tag;
    }

    Inertia.get('/diary', params, {
        preserveState: true,
        preserveScroll: true,
        onFinish: () => (loading.value = false),
    });
};

const viewEntry = (entry) => {
    currentEntry.value = entry;
    showViewModal.value = true;
};

const editEntry = (entry) => {
    currentEntry.value = entry;
    showEditModal.value = true;
};

const startEdit = () => {
    showViewModal.value = false;
    showEditModal.value = true;
};

const confirmDelete = (entry) => {
    currentEntry.value = entry;
    showDeleteModal.value = true;
};

const deleteEntry = () => {
    Inertia.delete(`/diary/${currentEntry.value.id}`, {
        onSuccess: () => (showDeleteModal.value = false),
    });
};

const closeModal = () => {
    showCreateModal.value = false;
    showEditModal.value = false;
    currentEntry.value = null;
};

const entrySaved = () => {
    closeModal();
};

const getEntriesForCurrentMonth = () => {
    if (!props.stats?.entries_by_month) return 0;
    const currentMonth = new Date().getMonth() + 1;
    const monthData = props.stats.entries_by_month.find((item) => item.month === currentMonth);
    return monthData ? monthData.count : 0;
};

onMounted(() => {
    collectAvailableTags();
});
</script>

<style scoped>
.spinner {
    border: 3px solid rgba(0, 0, 0, 0.1);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    animation: spin 1s linear infinite;
}

.dark .spinner {
    border: 3px solid rgba(255, 255, 255, 0.1);
}

@keyframes spin {
    0% {
        transform: rotate(0deg);
    }
    100% {
        transform: rotate(360deg);
    }
}
</style>
