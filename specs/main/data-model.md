# Data Model

## Candle
- **Open**: `float`
- **High**: `float`
- **Low**: `float`
- **Close**: `float`
- **Volume**: `integer`
- **Timestamp**: `datetime`

## Signal
- **Type**: `enum('Buy', 'Sell')`
- **Timestamp**: `datetime`
- **Price**: `float`

## Indicator
- **Name**: `string`
- **Value**: `float`
- **Timestamp**: `datetime`
