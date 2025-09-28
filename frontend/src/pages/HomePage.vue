<template>
  <f7-page name="home">
    <f7-navbar large :sliding="false">
      <f7-nav-left>
        <f7-link icon-ios="f7:menu" icon-md="material:menu" panel-open="left" />
      </f7-nav-left>
      <f7-nav-title sliding>QTA</f7-nav-title>
      <f7-nav-right>
        <f7-link icon-ios="f7:menu" icon-md="material:menu" panel-open="right" />
      </f7-nav-right>
      <f7-nav-title-large>Quantitative Trading Signal Indicator</f7-nav-title-large>
    </f7-navbar>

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
