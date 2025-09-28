import { setActivePinia, createPinia } from 'pinia';
import { useChartStore } from '../chart';
import { describe, it, expect, beforeEach } from 'vitest';

describe('Chart Store', () => {
  beforeEach(() => {
    setActivePinia(createPinia());
  });

  it('initializes with default values', () => {
    const chart = useChartStore();
    expect(chart.symbol).toBe('AAPL');
    expect(chart.resolution).toBe('D');
    expect(chart.chartData).toEqual([]);
    expect(chart.loading).toBe(false);
  });

  it('correctly sets symbol and resolution', () => {
    const chart = useChartStore();
    chart.symbol = 'GOOG';
    chart.resolution = 'W';
    expect(chart.symbol).toBe('GOOG');
    expect(chart.resolution).toBe('W');
  });

  it('hasData getter works correctly', () => {
    const chart = useChartStore();
    expect(chart.hasData).toBe(false);
    chart.chartData = [{ t: 1, o: 1, h: 1, l: 1, c: 1, v: 1 }];
    expect(chart.hasData).toBe(true);
  });

  // Mocking fetchChartData will be done once the API service is implemented
});
