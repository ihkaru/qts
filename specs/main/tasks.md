# Tasks: Quantitative Trading Signal Indicator

**Input**: Design documents from `/specs/main/`
**Prerequisites**: plan.md (required), research.md, data-model.md, contracts/

## Phase 3.1: Setup
- [x] T001 [P] Set up Alpha Vantage API key in `backend/.env`.
- [x] T002 [P] Set up Yahoo Finance API key in `backend/.env`.

## Phase 3.2: Backend (Laravel)
- [x] T003 [P] Create `Candle` model in `backend/app/Models/Candle.php`.
- [x] T004 [P] Create `Signal` model in `backend/app/Models/Signal.php`.
- [x] T005 [P] Create `Indicator` model in `backend/app/Models/Indicator.php`.
- [x] T006 Create `AlphaVantageService` in `backend/app/Services/AlphaVantageService.php` to fetch data from Alpha Vantage.
- [x] T007 Create `YahooFinanceService` in `backend/app/Services/YahooFinanceService.php` to fetch data from Yahoo Finance.
- [x] T008 Create `IndicatorService` in `backend/app/Services/IndicatorService.php` to calculate the "3-Pixel Signal".
- [x] T009 Create `ChartController` in `backend/app/Http/Controllers/ChartController.php` with a method to get chart data.
- [x] T010 Create API route `GET /api/chart/{symbol}` in `backend/routes/api.php`.
- [x] T011 [P] Create feature test for `ChartController` in `backend/tests/Feature/ChartControllerTest.php`.
- [x] T012 [P] Create unit test for `IndicatorService` in `backend/tests/Unit/IndicatorServiceTest.php`.

## Phase 3.3: Frontend (Vue)
- [x] T013 Create `chart.js` store in `frontend/src/stores/chart.js` to manage chart data.
- [x] T014 Create an API service in `frontend/src/services/api/` to fetch chart data from the backend.
- [x] T015 Create a chart component in `frontend/src/components/chart/` to display the candlestick chart and the "3-Pixel Signal" indicator.
- [x] T016 Update `ChartPage.vue` in `frontend/src/pages/ChartPage.vue` to use the new chart component and store.
- [x] T017 [P] Create unit test for the `chart.js` store.
- [x] T018 [P] Create component test for the chart component.

## Dependencies
- T003, T004, T005 can be done in parallel.
- T006, T007 can be done in parallel.
- T008 depends on T006, T007.
- T009 depends on T008.
- T010 depends on T009.
- T011 depends on T010.
- T012 depends on T008.
- T013, T014 can be done in parallel.
- T015 depends on T013, T014.
- T016 depends on T015.
- T017 depends on T013.
- T018 depends on T015.
