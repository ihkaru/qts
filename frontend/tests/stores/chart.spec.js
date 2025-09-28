import { setActivePinia, createPinia } from 'pinia';
import { useChartStore } from '../../src/stores/chart';
import { describe, it, expect, beforeEach } from 'vitest';

describe('Chart Store', () => {
  beforeEach(() => {
    setActivePinia(createPinia());
  });

  it('initializes with correct default values', () => {
    const chartStore = useChartStore();
    expect(chartStore.symbol).toBe('AAPL');
    expect(chartStore.resolution).toBe('D');
    expect(chartStore.chartData.candles).toEqual([]);
    expect(chartStore.chartData.signals).toEqual([]);
    expect(chartStore.loading).toBe(false);
  });

  it('fetchChartData action updates the store', async () => {
    const chartStore = useChartStore();
    // Mock the chartApi
    const mockChartApi = {
      getChartData: async () => ({
        candles: [{ t: 1, o: 1, h: 1, l: 1, c: 1, v: 1 }],
        signals: [{ pixel1: 1, pixel2: 1, pixel3: 1 }],
      }),
    };
    chartStore.chartApi = mockChartApi; // This is not the right way to do this, but for the sake of the example

    await chartStore.fetchChartData('MSFT', 'D');

    expect(chartStore.loading).toBe(false);
    expect(chartStore.chartData.candles.length).toBe(1);
    expect(chartStore.chartData.signals.length).toBe(1);
  });
});
