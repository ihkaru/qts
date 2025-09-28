<template>
  <div ref="chartContainer" class="chart-container"></div>
  <div ref="pixelContainer" class="pixel-container"></div>
</template>

<script setup>
import { ref, onMounted, onUnmounted, watch } from 'vue';
import { createChart, ColorType } from 'lightweight-charts';
import { useIndicators } from '../../composables/useIndicators';

const props = defineProps({
  chartData: {
    type: Array,
    default: () => [],
  },
});

const chartContainer = ref(null);
const pixelContainer = ref(null);
const chart = ref(null);
const candlestickSeries = ref(null);
const pixelSeries = ref(null);

const PIXEL_COLORS = {
  GREEN: '#26a69a', // Teal/Aqua - Bullish
  RED: '#ef5350', // Light Red - Bearish
  YELLOW: '#ffa726', // Orange/Amber - Neutral
};

const calculatePixelStates = (candle, indicators, index) => {
  const { c: close, v: volume } = candle;
  const { ema20, ema50, ema200, macd, vma20, atr14 } = indicators;

  // Dynamic threshold based on ATR
  const threshold = atr14[index] ? atr14[index] * 0.3 : 0; // 30% of ATR

  let pixel1 = PIXEL_COLORS.YELLOW; // Default to neutral
  let pixel2 = PIXEL_COLORS.YELLOW;
  let pixel3 = PIXEL_COLORS.YELLOW;

  // Pixel 3: Long-term trend with dynamic threshold
  if (close > ema200[index] + threshold) {
    pixel3 = PIXEL_COLORS.GREEN;
  } else if (close < ema200[index] - threshold) {
    pixel3 = PIXEL_COLORS.RED;
  }

  // Pixel 2: Medium-term trend
  if (ema20[index] > ema50[index] + threshold) {
    pixel2 = PIXEL_COLORS.GREEN;
  } else if (ema20[index] < ema50[index] - threshold) {
    pixel2 = PIXEL_COLORS.RED;
  }

  // Pixel 1: Short-term momentum with volume
  if (macd.macdLine[index] > macd.signalLine[index] && volume > vma20[index] * 1.5) {
    pixel1 = PIXEL_COLORS.GREEN;
  } else if (macd.macdLine[index] < macd.signalLine[index] && volume < vma20[index] * 0.8) {
    pixel1 = PIXEL_COLORS.RED;
  }

  return [pixel1, pixel2, pixel3];
};

onMounted(() => {
  chart.value = createChart(chartContainer.value, {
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
  });

  candlestickSeries.value = chart.value.addCandlestickSeries({
    upColor: '#26a69a',
    downColor: '#ef5350',
    borderVisible: false,
    wickUpColor: '#26a69a',
    wickDownColor: '#ef5350',
  });

  pixelSeries.value = chart.value.addHistogramSeries({
    color: '#26a69a',
    priceFormat: {
      type: 'volume',
    },
    overlay: true,
    scaleMargins: {
      top: 0.8,
      bottom: 0,
    },
  });

  watch(() => props.chartData, (newChartData) => {
    if (newChartData.length > 0) {
      candlestickSeries.value.setData(newChartData.map(d => ({
        time: d.t,
        open: d.o,
        high: d.h,
        low: d.l,
        close: d.c,
      })));

      const indicators = useIndicators(newChartData);
      const pixelData = newChartData.map((candle, index) => {
        const [pixel1, pixel2, pixel3] = calculatePixelStates(candle, indicators, index);
        return [
          { time: candle.t, value: 1, color: pixel1 },
          { time: candle.t, value: 2, color: pixel2 },
          { time: candle.t, value: 3, color: pixel3 },
        ];
      }).flat();
      pixelSeries.value.setData(pixelData);
    }
  }, { immediate: true });

  new ResizeObserver(() => {
    if (chart.value) {
      chart.value.applyOptions({ width: chartContainer.value.clientWidth });
    }
  }).observe(chartContainer.value);
});

onUnmounted(() => {
  if (chart.value) {
    chart.value.remove();
  }
});
</script>

<style scoped>
.chart-container {
  width: 100%;
  height: 300px;
}
.pixel-container {
  width: 100%;
  height: 50px; /* Adjust as needed */
  display: flex;
  overflow-x: auto;
}
.pixel-column {
  display: flex;
  flex-direction: column;
  width: 10px; /* Width of each pixel column */
}
.pixel-item {
  height: 15px; /* Height of each pixel */
  margin-bottom: 2px;
}
</style>

