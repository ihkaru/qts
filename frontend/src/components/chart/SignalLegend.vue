<template>
  <f7-block-title>3-Pixel Signal Legend</f7-block-title>
  <f7-block strong inset>
    <div class="signal-legend">
      <div class="signal-item">
        <span class="pixel green"></span>
        <span>Bullish Signal</span>
      </div>
      <div class="signal-item">
        <span class="pixel red"></span>
        <span>Bearish Signal</span>
      </div>
      <div class="signal-item">
        <span class="pixel yellow"></span>
        <span>Neutral / Sideways</span>
      </div>
    </div>
  </f7-block>
</template>

<script setup>
// No script logic needed for a static legend
</script>

<style scoped>
.signal-legend {
  display: flex;
  flex-direction: column;
  gap: 10px;
}

.signal-item {
  display: flex;
  align-items: center;
  gap: 10px;
}

.pixel {
  width: 20px;
  height: 20px;
  border-radius: 4px;
}

.green {
  background-color: #26a69a;
}

.red {
  background-color: #ef5350;
}

.yellow {
  background-color: #ffa726;
}
</style>
