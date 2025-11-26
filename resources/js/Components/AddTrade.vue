<script setup>
import { ref } from 'vue';
import { router } from '@inertiajs/vue3';

const emit = defineEmits(['submitted']);

const form = ref({
    trade_date: '',
    trade_count: 1,
    profit: 0,
});

const submitTrade = () => {
    router.post('/trades', form.value, {
        preserveScroll: true,
        onSuccess: () => {
            emit('submitted');
            form.value = { trade_date: '', trade_count: 1, profit: 0 };
        }
    });
};
</script>

<template>
    <form @submit.prevent="submitTrade" class="bg-white shadow rounded p-6 space-y-4">
        <h2 class="text-lg font-semibold mb-2">Add a Trade</h2>
        <div class="grid md:grid-cols-3 gap-4">
            <!-- Trade Date -->
            <div>
                <label class="block text-sm font-medium mb-1">Date</label>
                <input type="date" v-model="form.trade_date" class="w-full border px-3 py-2 rounded" required />
            </div>
            <!-- Trade Count -->
            <div>
                <label class="block text-sm font-medium mb-1">Trades</label>
                <input type="number" v-model="form.trade_count" min="1" class="w-full border px-3 py-2 rounded" required />
            </div>
            <!-- Profit -->
            <div>
                <label class="block text-sm font-medium mb-1">Profit</label>
                <input type="number" v-model="form.profit" step="0.01" class="w-full border px-3 py-2 rounded" required />
            </div>
        </div>
        <div class="text-right">
            <button type="submit" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Save Trade</button>
        </div>
    </form>
</template>
