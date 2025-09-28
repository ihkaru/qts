# Frontend Application Documentation

This is the frontend application for the Quantitative Trading Signal Indicator project, built with Framework7, Vue 3, and Vite.

## Components

### ChartContainer.vue
Displays the interactive candlestick chart using Lightweight Charts and renders the 3-pixel signal.

### ChartControls.vue
Provides controls for selecting the financial symbol and chart resolution.

### SignalLegend.vue
Displays a legend for the 3-pixel signal colors.

### ChartPage.vue
Assembles the chart components and handles data fetching and state management.

## Stores

### chart.js (Pinia Store)
Manages the state for chart data, selected symbol, resolution, and loading status. Includes the `fetchChartData` action to retrieve data from the backend.

## Services

### chartApi.js
Provides methods for interacting with the backend API to fetch chart data.

## Composables

### useIndicators.js
Contains functions for calculating various technical indicators (EMA, MACD, VMA, ATR, RSI) and a composable `useIndicators` to calculate all indicators for a given set of candles.
