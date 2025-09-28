import { describe, it, expect, vi } from 'vitest';
import { mount } from '@vue/test-utils';
import ChartContainer from '../ChartContainer.vue';

vi.mock('lightweight-charts', () => ({
  createChart: vi.fn(() => ({
    addCandlestickSeries: vi.fn(() => ({ setData: vi.fn() })),
    addHistogramSeries: vi.fn(() => ({ setData: vi.fn() })),
    remove: vi.fn(),
    applyOptions: vi.fn(),
  })),
  ColorType: {
    Solid: 'solid',
  },
}));

global.ResizeObserver = vi.fn().mockImplementation(() => ({
    observe: vi.fn(),
    unobserve: vi.fn(),
    disconnect: vi.fn(),
}));

describe('ChartContainer', () => {
  it('renders properly', () => {
    const wrapper = mount(ChartContainer);
    expect(wrapper.exists()).toBe(true);
  });
});
