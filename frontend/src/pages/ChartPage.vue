<template>
  <f7-page name="chart">
    <f7-navbar title="Chart" back-link="Back"></f7-navbar>
    <ChartControls />
    <ChartContainer :chartData="chartData" />
    <SignalLegend />
  </f7-page>
</template>

<script setup>
import { onMounted, watch, computed } from 'vue';
import { useChartStore } from '../stores/chart';
import ChartContainer from '../components/chart/ChartContainer.vue';
import ChartControls from '../components/chart/ChartControls.vue';
import SignalLegend from '../components/chart/SignalLegend.vue';

const chartStore = useChartStore();
const chartData = computed(() => chartStore.chartData);

// Fetch data when component mounts or when symbol/resolution changes
onMounted(() => {
  chartStore.fetchChartData(chartStore.symbol, chartStore.resolution);
});

watch(() => [chartStore.symbol, chartStore.resolution], ([newSymbol, newResolution]) => {
  chartStore.fetchChartData(newSymbol, newResolution);
});
</script>
