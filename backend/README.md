# Backend API Documentation

This Laravel application serves as the backend API for the Quantitative Trading Signal Indicator project.

## Endpoints

### GET /api/chart
Retrieves historical candlestick data for a given financial symbol.

#### Parameters
- `symbol` (string, required): The financial symbol (e.g., `AAPL`).
- `resolution` (string, required): The chart resolution (e.g., `D` for daily, `1` for 1 minute).
- `from` (integer, required): The start timestamp (Unix timestamp).
- `to` (integer, required): The end timestamp (Unix timestamp).

#### Responses
- `200 OK`: Returns a JSON array of candlestick data.

```json
[
  {
    "t": 1672531200,
    "o": 172.0,
    "h": 173.5,
    "l": 171.5,
    "c": 173.0,
    "v": 1000000
  }
]
```

## Services

### FinnhubService
Fetches data from the Finnhub.io API. Includes fallback logic to `MarketstackService` if Finnhub historical data access is forbidden.

### MarketstackService
Fetches historical data from the Marketstack API, used as a fallback when Finnhub historical data is unavailable.

### IndicatorService
Provides methods for calculating various technical indicators such as EMA.

## Environment Variables
- `FINNHUB_API_KEY`: Your API key for Finnhub.io.
- `MARKETSTACK_API_KEY`: Your API key for Marketstack.