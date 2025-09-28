<template>
  <div ref="chartContainer" class="chart-container" />
</template>

<script setup>
import { CandlestickSeries, ColorType, createChart, HistogramSeries } from 'lightweight-charts';
import { nextTick, onMounted, onUnmounted, ref, watch } from 'vue';

const props = defineProps({
  chartData: {
    type: Object,
    default: () => ({ candles: [], signals: [] }),
  },
});

const chartContainer = ref(null);
const chart = ref(null);
const candlestickSeries = ref(null);
const pixelSeries1 = ref(null);
const pixelSeries2 = ref(null);
const pixelSeries3 = ref(null);
let resizeObserver = null;

const PIXEL_COLORS = {
  GREEN: '#26a69a',
  RED: '#ef5350',
  YELLOW: '#ffa726',
};

const initChart = async () => {
  if (!chartContainer.value) {
    console.error('Chart container not available');
    return;
  }

  try {
    const chartOptions = {
      width: chartContainer.value.clientWidth,
      height: 300,
      layout: {
        background: { type: ColorType.Solid, color: '#131722' },
        textColor: '#d1d4dc',
      },
      grid: {
        vertLines: { color: '#363c4e' },
        horzLines: { color: '#363c4e' },
      },
      timeScale: {
        timeVisible: true,
        secondsVisible: false,
      },
    };

    chart.value = createChart(chartContainer.value, chartOptions);
    console.log('Chart created successfully:', !!chart.value);

    if (chart.value) {
      try {
        // Add candlestick series using the new API
        candlestickSeries.value = chart.value.addSeries(CandlestickSeries, {
          upColor: '#26a69a',
          downColor: '#ef5350',
          borderVisible: false,
          wickUpColor: '#26a69a',
          wickDownColor: '#ef5350',
        });
        console.log('Candlestick series added successfully');

        // Add histogram series for pixels using the new API
        pixelSeries1.value = chart.value.addSeries(HistogramSeries, {
          color: PIXEL_COLORS.YELLOW,
          priceFormat: { type: 'volume' },
          overlay: true,
          scaleMargins: { top: 0.9, bottom: 0.8 },
        });

        pixelSeries2.value = chart.value.addSeries(HistogramSeries, {
          color: PIXEL_COLORS.YELLOW,
          priceFormat: { type: 'volume' },
          overlay: true,
          scaleMargins: { top: 0.8, bottom: 0.7 },
        });

        pixelSeries3.value = chart.value.addSeries(HistogramSeries, {
          color: PIXEL_COLORS.YELLOW,
          priceFormat: { type: 'volume' },
          overlay: true,
          scaleMargins: { top: 0.7, bottom: 0.6 },
        });

        console.log('All series added successfully');

        if (props.chartData) {
          updateChartData(props.chartData);
        }
      } catch (seriesError) {
        console.error('Error adding series to chart:', seriesError);
      }
    }
  } catch (error) {
    console.error('Error creating chart:', error);
  }
};

const updateChartData = (newChartData) => {
  if (!chart.value || !candlestickSeries.value || !newChartData.candles.length) return;

  try {
    const candleData = newChartData.candles.map(d => ({
      time: d.t,
      open: d.o,
      high: d.h,
      low: d.l,
      close: d.c
    }));
    candlestickSeries.value.setData(candleData);

    if (newChartData.signals && newChartData.signals.length > 0) {
      const maxIndex = Math.min(newChartData.signals.length, newChartData.candles.length);

      const pixelData1 = [];
      const pixelData2 = [];
      const pixelData3 = [];

      for (let i = 0; i < maxIndex; i++) {
        const signal = newChartData.signals[i];
        const time = newChartData.candles[i].t;

        pixelData1.push({
          time,
          value: 1,
          color: signal.pixel1 === 1 ? PIXEL_COLORS.GREEN :
            signal.pixel1 === -1 ? PIXEL_COLORS.RED : PIXEL_COLORS.YELLOW
        });

        pixelData2.push({
          time,
          value: 1,
          color: signal.pixel2 === 1 ? PIXEL_COLORS.GREEN :
            signal.pixel2 === -1 ? PIXEL_COLORS.RED : PIXEL_COLORS.YELLOW
        });

        pixelData3.push({
          time,
          value: 1,
          color: signal.pixel3 === 1 ? PIXEL_COLORS.GREEN :
            signal.pixel3 === -1 ? PIXEL_COLORS.RED : PIXEL_COLORS.YELLOW
        });
      }

      if (pixelSeries1.value) pixelSeries1.value.setData(pixelData1);
      if (pixelSeries2.value) pixelSeries2.value.setData(pixelData2);
      if (pixelSeries3.value) pixelSeries3.value.setData(pixelData3);
    }
  } catch (error) {
    console.error('Error updating chart data:', error);
  }
};

onMounted(async () => {
  await nextTick();
  await initChart();

  if (chartContainer.value) {
    resizeObserver = new ResizeObserver(() => {
      if (chart.value && chartContainer.value) {
        chart.value.applyOptions({
          width: chartContainer.value.clientWidth
        });
      }
    });
    resizeObserver.observe(chartContainer.value);
  }
});

onUnmounted(() => {
  if (resizeObserver) {
    resizeObserver.disconnect();
    resizeObserver = null;
  }
  if (chart.value) {
    chart.value.remove();
    chart.value = null;
  }
});

watch(
  () => props.chartData,
  (newChartData) => {
    if (newChartData && chart.value) {
      updateChartData(newChartData);
    }
  },
  { immediate: true, deep: true }
);
</script>

<style scoped>
.chart-container {
  width: 100%;
  height: 300px;
}
</style>