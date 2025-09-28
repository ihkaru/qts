import { mount } from '@vue/test-utils';
import ChartContainer from '../../src/components/chart/ChartContainer.vue';
import { describe, it, expect } from 'vitest';

describe('ChartContainer', () => {
  it('renders correctly', () => {
    const wrapper = mount(ChartContainer, {
      props: {
        chartData: {
          candles: [],
          signals: [],
        },
      },
    });
    expect(wrapper.exists()).toBe(true);
  });
});
