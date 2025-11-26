<template>
  <AppLayout title="Trade Analytics">
    <template #header>
      <h2 class="font-semibold text-xl text-gray-800 leading-tight">
        Trade Analytics
      </h2>
    </template>

    <div class="py-12">
      <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
        <!-- Overview Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
          <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900">Win Rate</h3>
            <p class="mt-2 text-3xl font-bold">{{ metrics.winRate }}%</p>
            <p class="text-sm text-gray-500">
              {{ metrics.winningTrades }} winning / {{ metrics.totalTrades }} total
            </p>
          </div>

          <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900">Total Profit</h3>
            <p class="mt-2 text-3xl font-bold" :class="metrics.totalProfit >= 0 ? 'text-green-600' : 'text-red-600'">
              ${{ metrics.totalProfit.toFixed(2) }}
            </p>
            <p class="text-sm text-gray-500">
              Avg: ${{ metrics.avgProfit.toFixed(2) }} per trade
            </p>
          </div>

          <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900">Total Trades</h3>
            <p class="mt-2 text-3xl font-bold">{{ metrics.totalTrades }}</p>
            <p class="text-sm text-gray-500">
              {{ metrics.winningTrades }} W / {{ metrics.losingTrades }} L / {{ metrics.breakEvenTrades }} B/E
            </p>
          </div>

          <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900">Profit Factor</h3>
            <p class="mt-2 text-3xl font-bold">{{ profitFactor }}</p>
            <p class="text-sm text-gray-500">Gross Win / Gross Loss</p>
          </div>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
          <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Equity Curve</h3>
            <div class="h-64">
              <EquityCurveChart :data="cumulativeProfit" />
            </div>
          </div>

          <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Daily Profit</h3>
            <div class="h-64">
              <DailyProfitChart :data="profitByDate" />
            </div>
          </div>

          <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Win/Loss Distribution</h3>
            <div class="h-64">
              <WinLossDistributionChart
                  :winning="metrics.winningTrades"
                  :losing="metrics.losingTrades"
                  :breakEven="metrics.breakEvenTrades"
              />
            </div>
          </div>

          <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
            <h3 class="text-lg font-medium text-gray-900 mb-4">Monthly Performance</h3>
            <div class="h-64">
              <MonthlyPerformanceChart :data="monthlyPerformance" />
            </div>
          </div>
        </div>
      </div>
    </div>
  </AppLayout>
</template>

<script setup>
import { computed } from 'vue';
import AppLayout from '@/Layouts/AppLayout.vue';
import EquityCurveChart from '@/Components/EquityCurveChart.vue';
import DailyProfitChart from '@/Components/DailyProfitChart.vue';
import WinLossDistributionChart from '@/Components/WinLossDistributionChart.vue';
import MonthlyPerformanceChart from '@/Components/MonthlyPerformanceChart.vue';

defineProps({
  metrics: Object,
  profitByDate: Array,
  cumulativeProfit: Array
});

const profitFactor = computed(() => {
  const grossWin = profitByDate
      .filter(day => day.profit > 0)
      .reduce((sum, day) => sum + day.profit, 0);

  const grossLoss = Math.abs(profitByDate
      .filter(day => day.profit < 0)
      .reduce((sum, day) => sum + day.profit, 0));

  if (grossLoss === 0) return 'Inf';
  return (grossWin / grossLoss).toFixed(2);
});

const monthlyPerformance = computed(() => {
  const monthlyData = {};

  profitByDate.forEach(day => {
    const date = new Date(day.date);
    const monthYear = `${date.getFullYear()}-${date.getMonth() + 1}`;

    if (!monthlyData[monthYear]) {
      monthlyData[monthYear] = {
        month: new Date(date.getFullYear(), date.getMonth(), 1).toLocaleDateString('en-US', {
          month: 'short',
          year: 'numeric'
        }),
        profit: 0,
        trades: 0
      };
    }

    monthlyData[monthYear].profit += day.profit;
    monthlyData[monthYear].trades += day.count;
  });

  return Object.values(monthlyData);
});
</script>
