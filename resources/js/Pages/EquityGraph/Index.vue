<template>
  <div title="Equity Curve">
      <div class="w-full mx-auto gap-1">
        <EquityChart :initial-balance="initialBalance" :server-data="equityData" />
      </div>
  </div>
</template>

<script setup>
import EquityChart from '@/Components/EquityChart.vue'
import MainLayout from "@/Layouts/MainLayout.vue";

defineOptions({
  layout: MainLayout
});

defineProps({
  equityData: Array,
  rawTradeData: Array,
  initialBalance: Number
})
</script>
