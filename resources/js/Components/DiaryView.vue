<template>
    <div class="container mx-auto px-4 py-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Trading Diary</h1>
            <button
                @click="showCreateModal = true"
                class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 shadow-sm"
            >
                New Entry
            </button>
        </div>

        <!-- Filtering tools -->
        <div class="bg-white rounded-lg shadow-sm p-4 mb-6">
            <div class="flex flex-wrap gap-4">
                <div class="flex flex-col w-full md:w-64">
                    <label class="text-sm text-gray-600 mb-1">Date Range</label>
                    <div class="flex gap-2">
                        <input
                            type="date"
                            v-model="filters.fromDate"
                            class="border border-gray-300 rounded px-3 py-2 text-sm w-full"
                        />
                        <span class="self-center">to</span>
                        <input
                            type="date"
                            v-model="filters.toDate"
                            class="border border-gray-300 rounded px-3 py-2 text-sm w-full"
                        />
                    </div>
                </div>

                <div class="flex flex-col w-full md:w-48">
                    <label class="text-sm text-gray-600 mb-1">Tag</label>
                    <select
                        v-model="filters.tag"
                        class="border border-gray-300 rounded px-3 py-2 text-sm"
                    >
                        <option value="">All Tags</option>
                        <option v-for="tag in availableTags" :key="tag" :value="tag">{{ tag }}</option>
                    </select>
                </div>

                <div class="flex items-end">
                    <button
                        @click="applyFilters"
                        class="px-4 py-2 bg-gray-100 text-gray-800 border border-gray-300 rounded-md hover:bg-gray-200"
                    >
                        Apply Filters
                    </button>
                    <button
                        @click="resetFilters"
                        class="ml-2 px-4 py-2 text-gray-600 hover:text-gray-800"
                    >
                        Reset
                    </button>
                </div>
            </div>
        </div>

        <!-- Stats cards -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6" v-if="stats">
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h3 class="text-sm text-gray-500 uppercase">Total Entries</h3>
                <p class="text-2xl font-bold">{{ stats.total_entries }}</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h3 class="text-sm text-gray-500 uppercase">Average Mood</h3>
                <p class="text-2xl font-bold">{{ stats.mood_average ? stats.mood_average.toFixed(1) : 'N/A' }}/10</p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h3 class="text-sm text-gray-500 uppercase">This Month</h3>
                <p class="text-2xl font-bold">
                    {{ getEntriesForCurrentMonth() }}
                </p>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-4">
                <h3 class="text-sm text-gray-500 uppercase">Top Tag</h3>
                <p class="text-2xl font-bold" v-if="stats.common_tags && stats.common_tags.length">
                    {{ Object.keys(stats.common_tags)[0] }}
                </p>
                <p class="text-lg text-gray-500" v-else>No tags yet</p>
            </div>
        </div>

        <!-- Diary entries list -->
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

        <!-- Pagination -->
        <div class="flex justify-center mt-6" v-if="entries.data && entries.data.length">
            <diary-pagination :links="entries.links" @page-changed="changePage" />
        </div>

        <!-- Empty state -->
        <div v-if="!loading && (!entries.data || entries.data.length === 0)" class="text-center py-10">
            <div class="text-gray-400 mb-2">
                <svg class="w-16 h-16 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V7a2 2 0 012-2h14a2 2 0 012 2v12a2 2 0 01-2 2z"></path>
                </svg>
            </div>
            <h3 class="text-lg font-medium text-gray-900">No diary entries yet</h3>
            <p class="mt-1 text-gray-500">Start documenting your trading journey by creating your first entry.</p>
            <div class="mt-6">
                <button
                    @click="showCreateModal = true"
                    class="px-4 py-2 bg-indigo-600 text-white rounded-md hover:bg-indigo-700 shadow-sm"
                >
                    Create First Entry
                </button>
            </div>
        </div>

        <!-- Loading state -->
        <div v-if="loading" class="flex justify-center py-10">
            <div class="spinner"></div>
        </div>

        <!-- Create/Edit Modal -->
        <diary-entry-form
            v-if="showCreateModal || showEditModal"
            :show="showCreateModal || showEditModal"
            :entry="currentEntry"
            @close="closeModal"
            @saved="entrySaved"
        />

        <!-- View Modal -->
        <diary-entry-detail
            v-if="showViewModal"
            :show="showViewModal"
            :entry="currentEntry"
            @close="showViewModal = false"
            @edit="startEdit"
        />

        <!-- Delete Confirmation Modal -->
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
import { ref, onMounted } from 'vue';
import axios from 'axios';

import DiaryEntryCard from "@/Components/DiaryEntryCard.vue";
import DiaryEntryForm from "@/Components/DiaryEntryForm.vue";
import DiaryEntryDetail from "@/Components/DiaryEntryDetail.vue";
import ConfirmationModal from "@/Components/ConfirmationModal.vue";
import DiaryPagination from "@/Components/DiaryPagination.vue";

const entries = ref({
    data: [],
    links: []
});

const stats = ref(null);
const loading = ref(true);

const showCreateModal = ref(false);
const showEditModal = ref(false);
const showViewModal = ref(false);
const showDeleteModal = ref(false);

const currentEntry = ref(null);
const currentPage = ref(1);

const availableTags = ref([]);

const filters = ref({
    fromDate: '',
    toDate: '',
    tag: ''
});

const fetchEntries = async (page = 1) => {
    loading.value = true;

    try {
        const params = { page };

        if (filters.value.fromDate && filters.value.toDate) {
            params.from_date = filters.value.fromDate;
            params.to_date = filters.value.toDate;
        }

        if (filters.value.tag) {
            params.tag = filters.value.tag;
        }

        const response = await axios.get('/api/diary-entries', { params });
        entries.value = response.data;

        collectAvailableTags();
    } catch (error) {
        console.error('Error fetching diary entries:', error);
    } finally {
        loading.value = false;
    }
};

const fetchStats = async () => {
    try {
        const response = await axios.get('/api/diary-entries/stats');
        stats.value = response.data;
    } catch (error) {
        console.error('Error fetching diary stats:', error);
    }
};

const collectAvailableTags = () => {
    const tagsSet = new Set();

    if (entries.value.data) {
        entries.value.data.forEach(entry => {
            if (entry.tags) {
                entry.tags.forEach(tag => tagsSet.add(tag));
            }
        });
    }

    availableTags.value = Array.from(tagsSet);
};

const changePage = (page) => {
    currentPage.value = page;
    fetchEntries(page);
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

const deleteEntry = async () => {
    try {
        await axios.delete(`/api/diary-entries/${currentEntry.value.id}`);
        fetchEntries(currentPage.value);
        fetchStats();
        showDeleteModal.value = false;
    } catch (error) {
        console.error('Error deleting diary entry:', error);
    }
};

const closeModal = () => {
    showCreateModal.value = false;
    showEditModal.value = false;
    currentEntry.value = null;
};

const entrySaved = () => {
    closeModal();
    fetchEntries(currentPage.value);
    fetchStats();
};

const applyFilters = () => {
    fetchEntries(1);
};

const resetFilters = () => {
    filters.value = {
        fromDate: '',
        toDate: '',
        tag: ''
    };
    fetchEntries(1);
};

const getEntriesForCurrentMonth = () => {
    if (!stats.value || !stats.value.entries_by_month) return 0;

    const currentMonth = new Date().getMonth() + 1;
    const monthData = stats.value.entries_by_month.find(item => item.month === currentMonth);

    return monthData ? monthData.count : 0;
};

onMounted(() => {
    fetchEntries();
    fetchStats();
});
</script>


<style scoped>
.spinner {
    border: 3px solid rgba(0, 0, 0, 0.1);
    width: 36px;
    height: 36px;
    border-radius: 50%;
    border-left-color: #4f46e5;
    animation: spin 1s linear infinite;
}

@keyframes spin {
    0% { transform: rotate(0deg); }
    100% { transform: rotate(360deg); }
}
</style>
