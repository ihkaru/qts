# Tasks: Quantitative Trading Signal Indicator

**Input**: Design documents from `/specs/001-read-from-spec/`

## Phase 3.1: Setup
- [x] T001 [P] Initialize Laravel project in `backend/`.
- [x] T002 [P] Initialize Vue project with Framework7 and Vite in `frontend/`.
- [x] T003 [P] Install dependencies for backend (e.g., Guzzle).
- [x] T004 [P] Install dependencies for frontend (e.g., Pinia, TradingView Lightweight Charts, Axios).
- [x] T005 [P] Configure linting and formatting for both projects.

## Phase 3.2: Backend Development
### Tests First (TDD)
- [x] T006 [P] Write feature test for the `/api/chart` endpoint in `backend/tests/Feature/ChartControllerTest.php`.
- [x] T007 [P] Write unit tests for the indicator calculation service in `backend/tests/Unit/IndicatorServiceTest.php`.

### Core Implementation
- [x] T008 [P] Create `Candle`, `Signal`, and `Indicator` models in `backend/app/Models/`.
- [x] T009.2 Create `AlphaVantageService` to fetch data from Alpha Vantage API in `backend/app/Services/`.
- [x] T009.3 Create `YahooFinanceService` to fetch data from Yahoo Finance API in `backend/app/Services/`.
- [x] T010 Create `IndicatorService` to calculate technical indicators in `backend/app/Services/`.
- [x] T011 Create `ChartController` to handle requests for chart data using Alpha Vantage and Yahoo Finance in `backend/app/Http/Controllers/`.
- [x] T012 Define the `/api/chart` route in `backend/routes/api.php`.

## Phase 3.3: Frontend Development
### Tests First (TDD)
- [x] T013 [P] Write unit test for the chart store in `frontend/src/stores/__tests__/chart.spec.js`.
- [x] T014 [P] Write component test for `ChartContainer.vue` in `frontend/src/components/chart/__tests__/ChartContainer.spec.js`.

### Core Implementation
- [x] T015 [P] Create Pinia store for chart data and state in `frontend/src/stores/chart.js`.
- [x] T016 [P] Create `ChartContainer.vue` component to display the TradingView chart in `frontend/src/components/chart/`.
- [x] T017 [P] Create `ChartControls.vue` component for symbol and resolution selection in `frontend/src/components/chart/`.
- [x] T018 [P] Create `SignalLegend.vue` component to display the 3-pixel signal in `frontend/src/components/chart/`.
- [x] T019 Create `chartApi.js` service to fetch data from the backend in `frontend/src/services/api/`.
- [x] T020 Create `ChartPage.vue` to assemble the chart components in `frontend/src/pages/`.

## Phase 3.4: Integration
- [x] T021 Connect the frontend `chartApi.js` service to the backend `/api/chart` endpoint.
- [x] T022 Pass data from the `ChartPage.vue` to the `ChartContainer.vue` component.
- [x] T023 Implement the logic to display the 3-pixel signal based on the calculated indicators.
  - [x] T023.1 Implement EMA calculation in `frontend/src/composables/useIndicators.js`.
  - [x] T023.2 Implement MACD calculation in `frontend/src/composables/useIndicators.js`.
  - [x] T023.3 Implement VMA calculation in `frontend/src/composables/useIndicators.js`.
  - [x] T023.4 Implement ATR calculation in `frontend/src/composables/useIndicators.js`.
  - [x] T023.5 Implement RSI calculation in `frontend/src/composables/useIndicators.js`.
  - [x] T023.6 Create a composable `useIndicators` in `frontend/src/composables/useIndicators.js` to calculate all indicators.
  - [x] T023.7 Modify `ChartContainer.vue` to display the 3-pixel signal.

## Phase 3.5: Polish
- [x] T024 [P] Add error handling and loading states to the frontend.
- [x] T025 [P] Implement caching for chart data on the backend.
- [x] T026 [P] Write documentation for the API and frontend components.
- [ ] T027 Perform manual testing based on `quickstart.md`.

## Dependencies
- Backend tests (T006, T007) must be written before backend implementation (T008-T012).
- Frontend tests (T013, T014) must be written before frontend implementation (T015-T020).
- Backend implementation must be complete before frontend integration.

## Parallel Example
```
# Launch setup tasks together:
Task: "[P] Initialize Laravel project in backend/."
Task: "[P] Initialize Vue project with Framework7 and Vite in frontend/."

# Launch backend test tasks together:
Task: "[P] Write feature test for the /api/chart endpoint in backend/tests/Feature/ChartControllerTest.php."
Task: "[P] Write unit tests for the indicator calculation service in backend/tests/Unit/IndicatorServiceTest.php."
```
