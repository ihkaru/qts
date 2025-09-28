<template>
  <f7-block>
    <f7-list strong inset>
      <f7-list-input
        label="Symbol"
        type="text"
        :value="symbol"
        @input="updateSymbol($event.target.value)"
      ></f7-list-input>
      <f7-list-input
        label="Resolution"
        type="select"
        :value="resolution"
        @change="updateResolution($event.target.value)"
      >
        <option value="1">1 minute</option>
        <option value="5">5 minutes</option>
        <option value="15">15 minutes</option>
        <option value="30">30 minutes</option>
        <option value="60">1 hour</option>
        <option value="D">1 day</option>
        <option value="W">1 week</option>
        <option value="M">1 month</option>
      </f7-list-input>
    </f7-list>
  </f7-block>
</template>

<script setup>
import { useChartStore } from '../../stores/chart';
import { storeToRefs } from 'pinia';

const chartStore = useChartStore();
const { symbol, resolution } = storeToRefs(chartStore);

const updateSymbol = (value) => {
  chartStore.symbol = value.toUpperCase();
};

const updateResolution = (value) => {
  chartStore.resolution = value;
};
</script>
