import { describe, it, expect } from 'vitest';
import { mount } from '@vue/test-utils';
import ChartContainer from '../ChartContainer.vue';

describe('ChartContainer', () => {
  it('renders properly', () => {
    const wrapper = mount(ChartContainer);
    expect(wrapper.exists()).toBe(true);
  });
});
