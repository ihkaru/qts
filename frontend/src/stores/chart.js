import { defineStore } from 'pinia';
import { ref, computed } from 'vue';

export const useChartStore = defineStore('chart', () => {
  // State
  const symbol = ref('AAPL');
  const resolution = ref('D');
  const chartData = ref([]);
  const loading = ref(false);

  // Getters
  const hasData = computed(() => chartData.value.length > 0);

  // Actions
  async function fetchChartData(newSymbol, newResolution) {
    loading.value = true;
    try {
      const now = Math.floor(Date.now() / 1000);
      const oneMonthAgo = now - (30 * 24 * 60 * 60); // Approximately one month ago

      const data = await chartApi.getChartData(newSymbol || symbol.value, newResolution || resolution.value, oneMonthAgo, now);
      chartData.value = data;
    } catch (error) {
      console.error('Failed to fetch chart data:', error);
      chartData.value = [];
    } finally {
      loading.value = false;
    }
  }

  return {
    symbol,
    resolution,
    chartData,
    loading,
    hasData,
    fetchChartData,
  };
});
