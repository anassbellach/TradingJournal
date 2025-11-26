<!-- resources/js/Components/FileUpload.vue -->
<script setup>
import Papa from 'papaparse';
import { router } from '@inertiajs/vue3';

const handleFileUpload = (e) => {
    const file = e.target.files[0];
    if (!file) return;

    Papa.parse(file, {
        header: true,
        skipEmptyLines: true,
        complete: (results) => {
            const trades = results.data.map(row => ({
                trade_date: row['Close Time'],
                symbol: row['Symbol'],
                volume: parseFloat(row['Volume']),
                profit: parseFloat(row['Profit']),
                pips: parseFloat(row['Pips']),
                duration_seconds: parseFloat(row['Trade duration in seconds']),
                commissions: parseFloat(row['Commissions']),
                swap: parseFloat(row['Swap']),
                type: row['Type'],
            }));

            router.post('/trades/import', { trades });
        }
    });
};
</script>

<template>
    <div class="my-4">
        <label class="block font-bold mb-2">Import CSV:</label>
        <input type="file" @change="handleFileUpload" accept=".csv" />
    </div>
</template>
