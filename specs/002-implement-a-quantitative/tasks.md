# Tasks: Quantitative Trading Signal Indicator

**Input**: Design documents from `/specs/002-implement-a-quantitative/`
**Prerequisites**: plan.md (required), research.md, data-model.md, contracts/

## Phase 3.1: Setup
- [x] T001 [P] Verify Alpha Vantage API key is set in `backend/.env`.
- [x] T002 [P] Install and verify Yahoo Finance API client `scheb/yahoo-finance-api` in `backend`.
- [x] T003 [P] Verify Finnhub API key is set in `backend/.env`.

## Phase 3.2: Backend (Laravel)
- [x] T004 [P] Create or Update `Candle` model in `backend/app/Models/Candle.php`.
- [x] T004a: Create a migration for the `candles` table in `backend/database/migrations`.
- [x] T004b: Update the `Candle` model in `backend/app/Models/Candle.php` to use `time` instead of `timestamp`.
- [x] T005 [P] Create or Update `Signal` model in `backend/app/Models/Signal.php`.
- [x] T005a: Create a migration for the `signals` table in `backend/database/migrations`.
- [x] T005b: Update the `Signal` model in `backend/app/Models/Signal.php`.
- [x] T006 [P] Create or Update `Indicator` model in `backend/app/Models/Indicator.php`.
- [x] T006a: Create a migration for the `indicators` table in `backend/database/migrations`.
- [x] T006b: Update the `Indicator` model in `backend/app/Models/Indicator.php`.
- [x] T007 Create or Update `FinnhubService` in `backend/app/Services/FinnhubService.php` to fetch data from Finnhub API.
- [x] T008 Create or Update `YahooFinanceService` in `backend/app/Services/YahooFinanceService.php` to fetch data from Yahoo Finance API.
- [x] T009 Create or Update `IndicatorService` in `backend/app/Services/IndicatorService.php` to calculate the "3-Pixel Signal".
- [x] T010 Create or Update `ChartController` in `backend/app/Http/Controllers/ChartController.php` with a `getChartData` method.
- [x] T011 Create or Update API route `GET /api/chart/{symbol}` in `backend/routes/api.php`.
- [x] T012 [P] Create or Update feature test for `ChartController` in `backend/tests/Feature/ChartControllerTest.php`.
- [x] T013 [P] Create or Update unit test for `IndicatorService` in `backend/tests/Unit/IndicatorServiceTest.php`.

## Phase 3.3: Frontend (Vue)
- [x] T014 Create or Update `chart.js` store in `frontend/src/stores/chart.js`.
- [x] T015 Create or Update an API service in `frontend/src/services/api/` to fetch chart data from the backend.
- [x] T016 Create or Update a chart component in `frontend/src/components/chart/` to display the candlestick chart and the "3-Pixel Signal" indicator.
- [x] T017 Create or Update `ChartPage.vue` in `frontend/src/pages/ChartPage.vue` to use the new chart component and store.
- [x] T018 Create `frontend/tests` directory.
- [x] T019 [P] Create or Update unit test for the `chart.js` store in `frontend/tests/stores/chart.spec.js`.
- [x] T020 [P] Create or Update component test for the chart component in `frontend/tests/components/chart.spec.js`.

## Dependencies
- T002 depends on Composer being installed.
- Backend implementation tasks (T004-T011) can be done in parallel.
- Backend test tasks (T012, T013) depend on the backend implementation tasks.
- Frontend implementation tasks (T014-T017) can be done in parallel.
- T018 must be done before T019 and T020.
- Frontend test tasks (T019, T020) depend on the frontend implementation tasks.