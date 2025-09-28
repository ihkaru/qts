export function useIndicators(candles) {
  const prices = candles.map(c => c.c);
  const volumes = candles.map(c => c.v);

  const ema20 = calculateEMA(prices, 20);
  const ema50 = calculateEMA(prices, 50);
  const ema200 = calculateEMA(prices, 200);
  const macd = calculateMACD(prices);
  const vma20 = calculateVMA(volumes, 20);
  const atr14 = calculateATR(candles, 14);
  const rsi14 = calculateRSI(prices, 14);

  return {
    ema20,
    ema50,
    ema200,
    macd,
    vma20,
    atr14,
    rsi14,
  };
}