<script setup>
defineProps(['sortedTrades']);
</script>

<template>
    <div class="bg-gray-900 text-white shadow-inner rounded-lg p-6">
        <h2 class="text-xl font-semibold mb-4 text-white">Trade History</h2>
        <div class="overflow-x-auto">
            <table class="w-full table-auto text-sm text-left">
                <thead>
                <tr class="bg-gray-800 text-gray-400 uppercase text-xs">
                    <th class="px-4 py-2">Date</th>
                    <th class="px-4 py-2">Trades</th>
                    <th class="px-4 py-2">Profit/Loss</th>
                </tr>
                </thead>
                <tbody>
                <tr
                    v-for="(trade, index) in sortedTrades"
                    :key="index"
                    class="border-t border-gray-700 hover:bg-gray-800 transition"
                >
                    <td class="px-4 py-2">{{ trade.trade_date }}</td>
                    <td class="px-4 py-2">{{ trade.trade_count }}</td>
                    <td
                        class="px-4 py-2 font-semibold"
                        :class="parseFloat(trade.profit) >= 0 ? 'text-green-400' : 'text-red-400'"
                    >
                        ${{ (parseFloat(trade.profit) || 0).toFixed(2) }}
                    </td>
                </tr>
                <tr v-if="sortedTrades.length === 0">
                    <td colspan="3" class="text-center py-4 text-gray-500">No trades yet.</td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
</template>
