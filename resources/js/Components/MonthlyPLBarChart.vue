<script setup>
import VueApexCharts from 'vue3-apexcharts';
import { computed } from 'vue';

const props = defineProps(['trades']);

// Group trades by month and calculate win/loss counts
const monthlyStats = computed(() => {
    const stats = {};

    props.trades.forEach(trade => {
        const date = new Date(trade.trade_date);
        const monthYear = `${date.getFullYear()}-${String(date.getMonth() + 1).padStart(2, '0')}`;

        if (!stats[monthYear]) {
            stats[monthYear] = { wins: 0, losses: 0 };
        }

        if (parseFloat(trade.profit) > 0) {
            stats[monthYear].wins++;
        } else {
            stats[monthYear].losses++;
        }
    });

    return stats;
});

// Format month names for display
const formattedMonths = computed(() => {
    return Object.keys(monthlyStats.value).map(key => {
        const [year, month] = key.split('-');
        const date = new Date(parseInt(year), parseInt(month) - 1);
        return date.toLocaleString('default', { month: 'short', year: 'numeric' });
    });
});

// Prepare series data for the chart
const chartSeries = computed(() => [
    {
        name: 'Wins',
        data: Object.values(monthlyStats.value).map(stat => stat.wins)
    },
    {
        name: 'Losses',
        data: Object.values(monthlyStats.value).map(stat => stat.losses)
    }
]);

// Calculate win rate percentage for each month
const winRates = computed(() => {
    return Object.values(monthlyStats.value).map(stat => {
        const total = stat.wins + stat.losses;
        return total > 0 ? parseFloat(((stat.wins / total) * 100).toFixed(1)) : 0;
    });
});

// Chart options
const chartOptions = computed(() => ({
    chart: {
        type: 'bar',
        height: 300,
        background: 'transparent',
        toolbar: { show: false },
        stacked: false
    },
    theme: {
        mode: 'dark'
    },
    plotOptions: {
        bar: {
            horizontal: false,
            columnWidth: '55%',
            borderRadius: 2
        }
    },
    dataLabels: {
        enabled: false
    },
    xaxis: {
        categories: formattedMonths.value,
        labels: { style: { colors: "#d1d5db" } },
        title: {
            text: "Month",
            style: { color: "#d1d5db" }
        }
    },
    yaxis: {
        labels: { style: { colors: "#d1d5db" } },
        title: {
            text: "Number of Trades",
            style: { color: "#d1d5db" }
        }
    },
    tooltip: {
        theme: 'dark',
        y: {
            formatter: function(val) {
                return val.toString();
            }
        }
    },
    grid: {
        borderColor: "#374151"
    },
    colors: ["#10b981", "#ef4444"], // Green for wins, red for losses
    legend: {
        position: 'top',
        horizontalAlign: 'right',
        labels: {
            colors: "#d1d5db"
        }
    },
    annotations: {
        yaxis: [{
            y: 0,
            strokeDashArray: 0,
            borderColor: '#374151',
            borderWidth: 1
        }]
    }
}));
</script>

<template>
    <div class="bg-gray-900 text-white shadow-inner rounded-lg p-6">
        <h3 class="text-lg font-medium mb-4">Monthly Performance</h3>
        <div v-if="props.trades.length">
            <VueApexCharts type="bar" height="300" :options="chartOptions" :series="chartSeries" />

            <!-- Win Rate Indicators -->
            <div class="grid grid-cols-3 md:grid-cols-4 lg:grid-cols-6 gap-2 mt-4">
                <div v-for="(rate, index) in winRates" :key="index" class="text-center">
                    <div class="text-sm text-gray-400">{{ formattedMonths[index] }}</div>
                    <div class="text-lg font-bold" :class="rate >= 50 ? 'text-green-500' : 'text-red-500'">
                        {{ rate }}%
                    </div>
                    <div class="text-xs text-gray-400">Win Rate</div>
                </div>
            </div>
        </div>
        <div v-else class="text-center text-gray-500 py-12">No data to display.</div>
    </div>
</template>
