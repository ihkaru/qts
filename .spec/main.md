# **Project Specification: Quantitative Trading Signal Indicator**

## **Version 2.0 - Framework7 Vue with Script Setup**

## **1. Project Overview (Updated)**

### **1.1. Goal**

Mengembangkan aplikasi web charting pribadi yang mengimplementasikan sistem sinyal trading kuantitatif dengan visualisasi "3-Pixel Signal" yang menampilkan sinyal beli/jual berbasis analisis tren, momentum, dan volume dalam format intuitif di bawah grafik harga utama.

### **1.2. Core Features**

- Grafik candlestick interaktif untuk aset keuangan (saham, kripto, forex)
- Indikator kustom "3-Pixel Signal" dengan panel terpisah
- Identifikasi otomatis dan penandaan visual untuk sinyal trading
- Pergantian simbol aset dan timeframe secara dinamis
- Caching data historis untuk performa optimal
- Rate limiting dan error handling yang robust
- Reactive state management dengan Vue 3 Composition API

### **1.3. Tech Stack (Updated)**

- **Backend:** Laravel 11.x (in `/backend` folder)
- **Frontend:** Framework7 v8.x + Vue 3 with Script Setup (in `/frontend` folder)
- **State Management:** Pinia (Vue 3 official state management)
- **Build Tool:** Vite 5.x
- **Charting Library:** TradingView Lightweight Charts v4.x
- **Data Source:** Alpha Vantage (primary provider), [Yahoo Finance](https://github.com/scheb/yahoo-finance-api) as secondary provider
- **Database:** MySQL (untuk caching data historis dan state management)
- **Cache:** Redis (recommended) atau File-based
- **Development Environment:** Windows 11, VSCode, Laravel Herd
- **Package Manager:** Composer (PHP), PNPM/NPM (JavaScript)

### **1.4. Project Structure (New)**

```
quantitative-trading-signal/
├── frontend/                    # Framework7 Vue Application
│   ├── src/
│   │   ├── components/         # Vue components
│   │   │   ├── chart/
│   │   │   │   ├── ChartContainer.vue
│   │   │   │   ├── ChartControls.vue
│   │   │   │   └── SignalLegend.vue
│   │   │   └── common/
│   │   ├── pages/             # Vue pages
│   │   │   ├── HomePage.vue
│   │   │   ├── ChartPage.vue
│   │   │   └── SettingsPage.vue
│   │   ├── stores/            # Pinia stores
│   │   │   ├── chart.js
│   │   │   └── app.js
│   │   ├── services/          # API services & utilities
│   │   │   ├── api/
│   │   │   │   └── chartApi.js
│   │   │   └── chart/
│   │   │       └── chartManager.js
│   │   ├── composables/       # Vue composables
│   │   │   ├── useChart.js
│   │   │   └── useWebSocket.js
│   │   ├── router/
│   │   │   └── index.js
│   │   ├── App.vue
│   │   └── main.js
│   ├── public/
│   ├── package.json
│   ├── vite.config.js
│   └── .env
│
└── backend/                    # Laravel API Application
    ├── app/
    │   ├── Http/
    │   │   ├── Controllers/
    │   │   ├── Middleware/
    │   │   └── Resources/
    │   ├── Services/
    │   ├── Models/
    │   └── Jobs/
    ├── database/
    ├── routes/
    ├── composer.json
    └── .env
```

---

## **2. Technical Architecture (Updated)**

### **2.1. System Architecture Diagram**

```
┌─────────────┐     ┌──────────────────┐     ┌─────────────────┐
│   Browser   │────▶│  Framework7 Vue  │────▶│  Laravel API    │
│             │◀────│   Frontend       │◀────│   Backend       │
└─────────────┘     │   (Vite + Vue3)  │     │   (Port 8000)   │
                    └──────────────────┘     └─────────────────┘
                            │                         │
                            ├──────────┐             ├──────────┐
                            ▼          ▼             ▼          ▼
                    ┌──────────────┐  ┌──────┐  ┌─────────┐  ┌──────────┐
                    │ TradingView  │  │Pinia │  │  MySQL  │  │ Finnhub  │
                    │ Lightweight  │  │Store │  │   DB    │  │   API    │
                    │   Charts     │  └──────┘  └─────────┘  └──────────┘
                    └──────────────┘                │
                                                    ▼
                                            ┌─────────────┐
                                            │ Redis Cache │
                                            └─────────────┘
```

### **2.2. Frontend-Backend Communication**

```
Frontend (Port 5173)          Backend (Port 8000)
    │                              │
    ├──── HTTP/REST API ──────────▶│
    │     (Axios/Fetch)            │
    │                              │
    │◀─── JSON Response ───────────│
    │                              │
    └──── WebSocket (Future) ──────┤
          (Real-time updates)      │
```

---

## **3. Frontend Architecture (New Section)**

### **3.1. Vue 3 Composition API Structure**

The frontend will use Vue 3's Script Setup syntax for all components, providing:

- Better TypeScript support
- Cleaner component code
- Automatic reactivity
- Improved performance

### **3.2. Key Frontend Components**

#### **ChartPage.vue Structure**

```vue
<template>
  <!-- Page structure with Framework7 components -->
</template>

<script setup>
import { ref, computed, onMounted, onUnmounted } from "vue";
import { useChartStore } from "@/stores/chart";
import { useChart } from "@/composables/useChart";
// Component logic using Composition API
</script>
```

### **3.3. Pinia Store Structure**

```javascript
// stores/chart.js
import { defineStore } from "pinia";
import { ref, computed } from "vue";

export const useChartStore = defineStore("chart", () => {
  // State
  const symbol = ref("AAPL");
  const resolution = ref("D");
  const chartData = ref([]);
  const loading = ref(false);

  // Getters
  const hasData = computed(() => chartData.value.length > 0);

  // Actions
  async function fetchChartData(params) {
    // Implementation
  }

  return {
    symbol,
    resolution,
    chartData,
    loading,
    hasData,
    fetchChartData,
  };
});
```

### **3.4. Composables Pattern**

```javascript
// composables/useChart.js
import { ref, onMounted, onUnmounted } from "vue";
import { ChartManager } from "@/services/chart/chartManager";

export function useChart(containerRef) {
  const chartManager = ref(null);
  const isReady = ref(false);

  // Lifecycle and methods

  return {
    chartManager,
    isReady,
    // exposed methods
  };
}
```

---

## **4. Development Setup Instructions (Updated)**

### **4.1. Prerequisites**

- Windows 11
- Laravel Herd (includes PHP 8.2+, Composer, Node.js)
- Node.js 18+ with PNPM (recommended) or NPM
- MySQL 8.0+
- Redis (optional, untuk production)
- VSCode dengan extensions:
  - PHP Intelephense
  - Vue - Official (formerly Volar)
  - ESLint
  - Prettier

### **4.2. Installation Steps**

```bash
# 1. Clone repository
git clone https://github.com/your-repo/quantitative-trading-signal.git
cd quantitative-trading-signal

# 2. Setup Backend (Laravel)
cd backend
composer install
cp .env.example .env
php artisan key:generate
# Configure .env file with database and API keys
php artisan migrate
php artisan serve --port=8000

# 3. Setup Frontend (Framework7 Vue) - New terminal
cd ../frontend
pnpm install  # or npm install
cp .env.example .env
# Configure .env with backend URL (http://localhost:8000)

# 4. Development servers
# Backend: http://localhost:8000
# Frontend: http://localhost:5173
pnpm dev  # or npm run dev
```

### **4.3. Development Commands**

#### **Frontend Commands**

```bash
cd frontend

# Development server with hot reload
pnpm dev

# Build for production
pnpm build

# Preview production build
pnpm preview

# Run linting
pnpm lint

# Format code
pnpm format

# Run tests
pnpm test
```

#### **Backend Commands**

```bash
cd backend

# Run development server
php artisan serve

# Run tests
php artisan test

# Clear all caches
php artisan optimize:clear

# Queue worker
php artisan queue:work
```

---

## **5. API Communication Updates**

### **5.1. Frontend API Service**

```javascript
// frontend/src/services/api/chartApi.js
class ChartApi {
  constructor() {
    this.baseURL = import.meta.env.VITE_API_URL || "http://localhost:8000";
    this.timeout = 30000;
  }

  async getChartData(params) {
    // Implementation with proper error handling
  }
}

export default new ChartApi();
```

### **5.2. CORS Configuration**

Backend must be configured to accept requests from frontend development server:

```php
// backend/config/cors.php
'paths' => ['api/*'],
'allowed_origins' => [
    'http://localhost:5173',  // Vite dev server
    'http://localhost:3000',  // Alternative port
],
```

---

## **6. Build & Deployment Configuration**

### **6.1. Vite Configuration**

```javascript
// frontend/vite.config.js
import { defineConfig } from "vite";
import vue from "@vitejs/plugin-vue";
import path from "path";

export default defineConfig({
  plugins: [vue()],
  resolve: {
    alias: {
      "@": path.resolve(__dirname, "./src"),
    },
  },
  server: {
    port: 5173,
    proxy: {
      "/api": {
        target: "http://localhost:8000",
        changeOrigin: true,
      },
    },
  },
});
```

### **6.2. Environment Variables**

#### **Frontend (.env)**

```env
VITE_APP_NAME="Quantitative Trading Signal"
VITE_API_URL=http://localhost:8000
VITE_WS_URL=ws://localhost:8000
VITE_CHART_UPDATE_INTERVAL=5000
```

#### **Backend (.env)**

```env
# Same as original specification
# Plus CORS settings
FRONTEND_URL=http://localhost:5173
```

---

## **7. Testing Strategy Updates**

### **7.1. Frontend Testing**

#### **Component Testing with Vitest**

```javascript
// frontend/src/components/__tests__/ChartContainer.spec.js
import { describe, it, expect } from "vitest";
import { mount } from "@vue/test-utils";
import ChartContainer from "../ChartContainer.vue";

describe("ChartContainer", () => {
  it("renders properly", () => {
    const wrapper = mount(ChartContainer);
    expect(wrapper.exists()).toBe(true);
  });
});
```

### **7.2. E2E Testing**

- Use Cypress or Playwright for end-to-end testing
- Test critical user flows across frontend and backend

---

## **8. State Management with Pinia**

### **8.1. Store Modules**

```javascript
// frontend/src/stores/chart.js - Full reactive state management
// frontend/src/stores/app.js - Application-wide settings
// frontend/src/stores/user.js - User preferences (future)
```

### **8.2. Store Integration with Components**

Components will use stores through the Composition API:

- Direct store access via `useChartStore()`
- Computed properties for derived state
- Actions for async operations

---

## **9. Performance Optimizations for Vue**

### **9.1. Component Optimization**

- Use `shallowRef` for chart instances
- Implement virtual scrolling for large datasets
- Lazy load heavy components
- Use `v-memo` for list optimizations

### **9.2. Bundle Optimization**

- Code splitting with dynamic imports
- Tree shaking unused code
- Optimize dependencies
- Use CDN for large libraries when appropriate

---

## **10. Docker Configuration (Optional)**

```yaml
# docker-compose.yml
version: "3.8"
services:
  backend:
    build: ./backend
    ports:
      - "8000:8000"
    environment:
      - DB_HOST=mysql
      - REDIS_HOST=redis

  frontend:
    build: ./frontend
    ports:
      - "5173:5173"
    environment:
      - VITE_API_URL=http://backend:8000

  mysql:
    image: mysql:8.0
    environment:
      MYSQL_ROOT_PASSWORD: root
      MYSQL_DATABASE: trading_signals

  redis:
    image: redis:alpine
```

---

## **11. Technical Indicators - Detailed Implementation Guide**

### **11.1. Core Indicators Overview**

The system requires implementation of the following technical indicators:

| Indicator         | Type       | Purpose                                      | Used In               |
| ----------------- | ---------- | -------------------------------------------- | --------------------- |
| EMA (20, 50, 200) | Trend      | Identify short, medium, and long-term trends | All Pixels            |
| MACD              | Momentum   | Detect momentum changes and trend reversals  | Pixel 1               |
| Volume MA         | Volume     | Confirm price movements with volume          | Pixel 1               |
| ATR               | Volatility | Determine dynamic thresholds                 | Threshold Calculation |
| RSI               | Momentum   | Additional confirmation (optional)           | Signal Validation     |

### **11.2. Exponential Moving Average (EMA)**

#### **Mathematical Formula**

```
EMA(t) = α × Price(t) + (1 - α) × EMA(t-1)
where:
  α (alpha) = 2 / (period + 1)  [Smoothing factor]
  Price(t) = Current price (typically closing price)
  EMA(t-1) = Previous EMA value
```

#### **Implementation Details**

```javascript
// Frontend calculation example
function calculateEMA(prices, period) {
  const alpha = 2 / (period + 1);
  const ema = [];

  // First EMA value is SMA
  let sum = 0;
  for (let i = 0; i < period && i < prices.length; i++) {
    sum += prices[i];
  }
  ema[period - 1] = sum / Math.min(period, prices.length);

  // Calculate subsequent EMA values
  for (let i = period; i < prices.length; i++) {
    ema[i] = alpha * prices[i] + (1 - alpha) * ema[i - 1];
  }

  return ema;
}
```

#### **Required EMA Periods**

- **EMA 20**: Fast moving average for short-term trend
- **EMA 50**: Medium moving average for intermediate trend
- **EMA 200**: Slow moving average for long-term trend

### **11.3. MACD (Moving Average Convergence Divergence)**

#### **Components**

1. **MACD Line**: EMA(12) - EMA(26)
2. **Signal Line**: EMA(9) of MACD Line
3. **Histogram**: MACD Line - Signal Line

#### **Calculation Steps**

```javascript
function calculateMACD(prices) {
  // Step 1: Calculate EMAs
  const ema12 = calculateEMA(prices, 12);
  const ema26 = calculateEMA(prices, 26);

  // Step 2: Calculate MACD Line
  const macdLine = [];
  const startIdx = 25; // Start from index where both EMAs are available

  for (let i = startIdx; i < prices.length; i++) {
    macdLine.push(ema12[i] - ema26[i]);
  }

  // Step 3: Calculate Signal Line (9-period EMA of MACD)
  const signalLine = calculateEMA(macdLine, 9);

  // Step 4: Calculate Histogram
  const histogram = [];
  for (let i = 8; i < macdLine.length; i++) {
    histogram.push(macdLine[i] - signalLine[i]);
  }

  return { macdLine, signalLine, histogram };
}
```

#### **Signal Interpretation**

- **Bullish Signal**: MACD Line crosses above Signal Line
- **Bearish Signal**: MACD Line crosses below Signal Line
- **Strong Momentum**: Large histogram values (positive or negative)

### **11.4. Volume Moving Average (VMA)**

#### **Formula**

```
VMA(n) = Σ(Volume[i]) / n  for i = t-n+1 to t
```

#### **Implementation**

```javascript
function calculateVMA(volumes, period = 20) {
  const vma = [];

  for (let i = period - 1; i < volumes.length; i++) {
    let sum = 0;
    for (let j = 0; j < period; j++) {
      sum += volumes[i - j];
    }
    vma.push(sum / period);
  }

  return vma;
}
```

#### **Volume Confirmation Rules**

- **High Volume Confirmation**: Current Volume > 1.5 × VMA(20)
- **Normal Volume**: 0.8 × VMA(20) < Current Volume < 1.5 × VMA(20)
- **Low Volume Warning**: Current Volume < 0.8 × VMA(20)

### **11.5. ATR (Average True Range) - For Dynamic Thresholds**

#### **True Range Calculation**

```
TR = MAX(
  High - Low,                    // Current range
  |High - Previous Close|,       // Gap up
  |Low - Previous Close|         // Gap down
)
```

#### **ATR Formula**

```
ATR(n) = EMA(TR, n)  // Typically n=14
```

#### **Implementation**

```javascript
function calculateATR(candles, period = 14) {
  const trueRanges = [];

  // Calculate True Range for each candle
  for (let i = 1; i < candles.length; i++) {
    const high = candles[i].high;
    const low = candles[i].low;
    const prevClose = candles[i - 1].close;

    const tr = Math.max(
      high - low,
      Math.abs(high - prevClose),
      Math.abs(low - prevClose)
    );

    trueRanges.push(tr);
  }

  // Calculate ATR as EMA of True Ranges
  return calculateEMA(trueRanges, period);
}
```

#### **Dynamic Threshold Application**

```javascript
function calculateDynamicThreshold(price, atr, multiplier = 0.5) {
  // Instead of fixed 0.5% threshold, use ATR-based
  return atr * multiplier; // Dynamic threshold based on volatility
}
```

### **11.6. RSI (Relative Strength Index) - Optional Enhancement**

#### **Formula**

```
RSI = 100 - (100 / (1 + RS))
where RS = Average Gain / Average Loss
```

#### **Implementation**

```javascript
function calculateRSI(prices, period = 14) {
  const changes = [];
  const gains = [];
  const losses = [];

  // Calculate price changes
  for (let i = 1; i < prices.length; i++) {
    const change = prices[i] - prices[i - 1];
    changes.push(change);
    gains.push(change > 0 ? change : 0);
    losses.push(change < 0 ? -change : 0);
  }

  // Calculate initial averages (SMA)
  let avgGain = gains.slice(0, period).reduce((a, b) => a + b) / period;
  let avgLoss = losses.slice(0, period).reduce((a, b) => a + b) / period;

  const rsi = [];

  // Calculate RSI values
  for (let i = period; i < prices.length; i++) {
    avgGain = (avgGain * (period - 1) + gains[i - 1]) / period;
    avgLoss = (avgLoss * (period - 1) + losses[i - 1]) / period;

    const rs = avgLoss === 0 ? 100 : avgGain / avgLoss;
    rsi.push(100 - 100 / (1 + rs));
  }

  return rsi;
}
```

#### **RSI Levels**

- **Overbought**: RSI > 70
- **Oversold**: RSI < 30
- **Neutral**: 30 ≤ RSI ≤ 70

### **11.7. Indicator Calculation Pipeline**

#### **Backend Service Structure**

```php
// backend/app/Services/Indicators/IndicatorPipeline.php
class IndicatorPipeline {
    private array $indicators = [];

    public function addIndicator(IndicatorInterface $indicator) {
        $this->indicators[] = $indicator;
        return $this;
    }

    public function calculate(array $candles): array {
        $results = [];

        foreach ($this->indicators as $indicator) {
            $results[$indicator->getName()] = $indicator->calculate($candles);
        }

        return $results;
    }
}
```

#### **Frontend Calculation Service**

```javascript
// frontend/src/services/indicators/indicatorService.js
export class IndicatorService {
  constructor() {
    this.cache = new Map();
  }

  calculateAll(candles) {
    const closes = candles.map((c) => c.close);
    const volumes = candles.map((c) => c.volume);

    return {
      ema20: this.calculateEMA(closes, 20),
      ema50: this.calculateEMA(closes, 50),
      ema200: this.calculateEMA(closes, 200),
      macd: this.calculateMACD(closes),
      vma20: this.calculateVMA(volumes, 20),
      atr14: this.calculateATR(candles, 14),
      rsi14: this.calculateRSI(closes, 14),
    };
  }

  // Individual calculation methods...
}
```

### **11.8. Pixel State Calculation with Indicators**

#### **Enhanced Pixel Calculation**

```javascript
// Using all indicators for pixel determination
function calculatePixelStates(candle, indicators, index) {
  const { close, volume } = candle;
  const { ema20, ema50, ema200, macd, vma20, atr14 } = indicators;

  // Dynamic threshold based on ATR
  const threshold = atr14[index] * 0.3; // 30% of ATR

  // Pixel 3: Long-term trend with dynamic threshold
  const pixel3 = calculatePixel3(close, ema200[index], threshold);

  // Pixel 2: Medium-term trend
  const pixel2 = calculatePixel2(ema20[index], ema50[index], threshold);

  // Pixel 1: Short-term momentum with volume
  const pixel1 = calculatePixel1(
    macd.macdLine[index],
    macd.signalLine[index],
    macd.histogram[index],
    volume,
    vma20[index]
  );

  return { pixel1, pixel2, pixel3 };
}
```

### **11.9. Performance Considerations**

#### **Calculation Optimization**

1. **Incremental Updates**: Only calculate new values when new candles arrive
2. **Caching**: Store calculated values to avoid recalculation
3. **Web Workers**: Offload heavy calculations to background threads
4. **Batch Processing**: Process multiple indicators in single pass

#### **Memory Management**

```javascript
// Limit data buffer size
const MAX_CANDLES = 5000;

function maintainBufferSize(candles) {
  if (candles.length > MAX_CANDLES) {
    // Keep only recent data
    return candles.slice(-MAX_CANDLES);
  }
  return candles;
}
```

### **11.10. Indicator Validation & Testing**

#### **Test Cases for Each Indicator**

```javascript
// Example test for EMA
describe("EMA Calculation", () => {
  test("should calculate correct EMA values", () => {
    const prices = [10, 11, 12, 13, 14, 15];
    const ema = calculateEMA(prices, 3);

    // Verify first value is SMA
    expect(ema[2]).toBeCloseTo(11, 2);

    // Verify EMA formula application
    const alpha = 2 / 4;
    const expected = alpha * 13 + (1 - alpha) * 11;
    expect(ema[3]).toBeCloseTo(expected, 2);
  });
});
```

#### **Validation Rules**

- All indicator values must be finite numbers
- EMAs should smooth price data
- MACD histogram should oscillate around zero
- Volume averages should be positive
- ATR should increase with volatility

---

## **12. UI/UX Specification - Visual Indicator Implementation**

### **12.1. Chart Layout Structure**

Based on the actual implementation, the UI consists of three main visual areas:

| Component                 | Position            | Description                       |
| ------------------------- | ------------------- | --------------------------------- |
| **Main Chart**            | Top (80% height)    | Candlestick chart with overlays   |
| **Pixel Indicator Panel** | Bottom (20% height) | 3-row colored pixel visualization |
| **Info Panel**            | Right Sidebar       | Trading stats and controls        |

### **12.2. Pixel Indicator Visual Representation**

#### **Visual Design**

The pixel indicator is displayed as a **horizontal bar chart** beneath the main price chart, where:

- Each candle has a corresponding vertical column in the pixel panel
- Each column contains 3 stacked pixels (rectangular bars)
- Colors are synchronized with the candle positions on the time axis

#### **Color Coding System**

```javascript
const PIXEL_COLORS = {
  GREEN: "#26a69a", // Teal/Aqua - Bullish
  RED: "#ef5350", // Light Red - Bearish
  YELLOW: "#ffa726", // Orange/Amber - Neutral
};
```

#### **Visual Behavior**

- Pixels align perfectly with their corresponding candles
- Smooth transitions when zooming or panning the chart
- Real-time color updates as new data arrives
- Clear visual separation between each pixel row

### **12.3. Trading Indicators Overlay**

#### **Moving Averages on Main Chart**

```javascript
const MA_VISUAL_CONFIG = {
  ema20: {
    color: "#9c27b0", // Purple
    width: 2,
    style: "solid",
  },
  ema50: {
    color: "#ff9800", // Orange
    width: 2,
    style: "solid",
  },
  ema200: {
    color: "#2196f3", // Blue
    width: 2,
    style: "solid",
  },
};
```

#### **Support/Resistance Levels**

- **Horizontal lines** at key price levels
- **Adaptive bands** (like Bollinger Bands in orange)
- Dynamic adjustment based on timeframe

### **12.4. Signal Markers Implementation**

#### **Buy/Sell Signal Visual Markers**

```javascript
const SIGNAL_MARKERS = {
  buySignal: {
    shape: "arrowUp",
    position: "belowBar",
    color: "#4caf50",
    size: "large",
    label: "BUY",
  },
  sellSignal: {
    shape: "arrowDown",
    position: "aboveBar",
    color: "#f44336",
    size: "large",
    label: "SELL",
  },
  breakTopBox: {
    annotation: "Break Top Box",
    backgroundColor: "#4caf50",
    borderColor: "#2e7d32",
  },
};
```

### **12.5. Interactive Features**

#### **User Interactions**

1. **Hover Effects**

   - Crosshair showing exact price and time
   - Tooltip with OHLCV data
   - Pixel state information on hover

2. **Pan & Zoom**

   - Scroll to zoom in/out
   - Drag to pan through history
   - Pinch gestures on mobile

3. **Timeframe Switcher**
   - Quick toggle buttons (1m, 5m, 15m, 1h, 1D, 1W)
   - Maintains zoom level when switching

### **12.6. Info Panel Components**

#### **Real-time Price Display**

```vue
<div class="price-info">
  <div class="current-price">{{ currentPrice }}</div>
  <div class="price-change" :class="priceChangeClass">
    {{ priceChange }} ({{ priceChangePercent }}%)
  </div>
  <div class="volume">Vol: {{ formatVolume(volume) }}</div>
</div>
```

#### **Support/Resistance Table**

- Dynamic calculation of 4 support and 4 resistance levels
- Visual indicators for proximity to levels
- Click to add horizontal line on chart

### **12.7. Responsive Design Behavior**

#### **Desktop Layout (> 1024px)**

- Full sidebar with detailed information
- Large chart area with all overlays
- Hover tooltips enabled

#### **Tablet Layout (768-1024px)**

- Collapsible sidebar
- Maintained pixel indicator
- Touch-optimized controls

#### **Mobile Layout (< 768px)**

- Stacked layout (chart above, controls below)
- Simplified pixel indicator
- Swipe gestures for navigation

### **12.8. Performance Optimizations for UI**

#### **Rendering Optimization**

```javascript
// Use requestAnimationFrame for smooth updates
function updatePixelColors(data) {
  requestAnimationFrame(() => {
    // Batch DOM updates
    const fragment = document.createDocumentFragment();
    data.forEach((candle) => {
      const pixelColumn = createPixelColumn(candle);
      fragment.appendChild(pixelColumn);
    });
    pixelContainer.appendChild(fragment);
  });
}
```

#### **Data Windowing**

- Only render visible candles + buffer
- Virtual scrolling for large datasets
- Progressive loading as user scrolls

### **12.9. Color Themes**

#### **Default Theme (Light)**

```css
:root {
  --chart-bg: #ffffff;
  --grid-color: rgba(0, 0, 0, 0.1);
  --text-primary: #333333;
  --candle-up: #26a69a;
  --candle-down: #ef5350;
}
```

#### **Dark Theme**

```css
[data-theme="dark"] {
  --chart-bg: #1e1e1e;
  --grid-color: rgba(255, 255, 255, 0.1);
  --text-primary: #e0e0e0;
  --candle-up: #26a69a;
  --candle-down: #ef5350;
}
```

### **12.10. Animation & Transitions**

#### **Smooth Transitions**

```css
.pixel-bar {
  transition: background-color 0.3s ease;
}

.price-line {
  transition: opacity 0.2s ease-in-out;
}

.signal-marker {
  animation: pulse 2s infinite;
}

@keyframes pulse {
  0% {
    transform: scale(1);
  }
  50% {
    transform: scale(1.1);
  }
  100% {
    transform: scale(1);
  }
}
```

---

## **Migration Notes from Original Specification**

1. **Frontend Structure**: Completely reorganized to use Vue 3 SFCs with Script Setup
2. **State Management**: Replaced manual state with Pinia stores
3. **Build System**: Migrated from vanilla JS to Vite + Vue
4. **Component Architecture**: Converted to reactive Vue components
5. **API Layer**: Updated to use Vue composables and Pinia actions
6. **Development Workflow**: Separated frontend/backend with independent dev servers

All other specifications (Algorithm, Database Schema, Backend Implementation) remain the same as the original document.

---

**Version:** 2.0.0  
**Last Updated:** 2024  
**Framework:** Framework7 Vue 3 with Script Setup
