<template>
    <form @submit.prevent="submitCSV" enctype="multipart/form-data" class="space-y-4">
        <input type="file" @change="handleFile" accept=".csv" />
        <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded">Import CSV</button>
    </form>
</template>

<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const file = ref(null);

const handleFile = (e) => {
    file.value = e.target.files[0];
};

const submitCSV = () => {
    if (!file.value) return;

    const formData = new FormData();
    formData.append('csv_file', file.value);

    router.post('/trades/import', formData, {
        onSuccess: () => alert('CSV Imported!'),
        onError: () => alert('Import failed. Check console.'),
    });
};
</script>
