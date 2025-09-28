<?php

namespace App\Services;

class IndicatorService
{
    public function calculateEma(array $prices, int $period): array
    {
        $ema = array_fill(0, count($prices), null);
        if (count($prices) < $period) {
            return $ema;
        }

        // First EMA value is SMA
        $sum = 0;
        for ($i = 0; $i < $period; $i++) {
            $sum += $prices[$i];
        }
        $ema[$period - 1] = $sum / $period;

        // Calculate subsequent EMA values
        $multiplier = 2 / ($period + 1);
        for ($i = $period; $i < count($prices); $i++) {
            $ema[$i] = ($prices[$i] - $ema[$i - 1]) * $multiplier + $ema[$i - 1];
        }

        return $ema;
    }

    public function calculateMacd(array $prices, int $shortPeriod = 12, int $longPeriod = 26, int $signalPeriod = 9): array
    {
        $macdLine = [];
        $signalLine = [];
        $histogram = [];

        if (count($prices) < $longPeriod) {
            return [$macdLine, $signalLine, $histogram];
        }

        $emaShort = $this->calculateEma($prices, $shortPeriod);
        $emaLong = $this->calculateEma($prices, $longPeriod);

        for ($i = 0; $i < count($prices); $i++) {
            if ($emaShort[$i] !== null && $emaLong[$i] !== null) {
                $macdLine[$i] = $emaShort[$i] - $emaLong[$i];
            } else {
                $macdLine[$i] = null;
            }
        }

        $macdLineForSignal = [];
        foreach ($macdLine as $value) {
            if ($value !== null) {
                $macdLineForSignal[] = $value;
            }
        }
        $signalLineRaw = $this->calculateEma($macdLineForSignal, $signalPeriod);
        $signalLine = array_fill(0, count($prices), null);
        $signalIndex = 0;
        for ($i = 0; $i < count($prices); $i++) {
            if ($macdLine[$i] !== null) {
                if (isset($signalLineRaw[$signalIndex])) {
                    $signalLine[$i] = $signalLineRaw[$signalIndex];
                }
                $signalIndex++;
            }
        }

        for ($i = 0; $i < count($prices); $i++) {
            if ($macdLine[$i] !== null && $signalLine[$i] !== null) {
                $histogram[$i] = $macdLine[$i] - $signalLine[$i];
            } else {
                $histogram[$i] = null;
            }
        }

        return [$macdLine, $signalLine, $histogram];
    }

    public function calculateSma(array $values, int $period): array
    {
        $sma = array_fill(0, count($values), null);
        if (count($values) < $period) {
            return $sma;
        }

        for ($i = $period - 1; $i < count($values); $i++) {
            $sum = 0;
            for ($j = 0; $j < $period; $j++) {
                $sum += $values[$i - $j];
            }
            $sma[$i] = $sum / $period;
        }

        return $sma;
    }

    public function calculateThreePixelSignal(array $candles): array
    {
        $prices = array_column($candles, 'c');
        $volumes = array_column($candles, 'v');

        $ema50 = $this->calculateEma($prices, 50);
        [$macdLine, $signalLine, $histogram] = $this->calculateMacd($prices);
        $volumeSma20 = $this->calculateSma($volumes, 20);

        $signals = [];
        for ($i = 0; $i < count($candles); $i++) {
            $trend = null;
            if ($ema50[$i] !== null) {
                $trend = $prices[$i] > $ema50[$i] ? 1 : ($prices[$i] < $ema50[$i] ? -1 : 0);
            }

            $momentum = null;
            if (isset($histogram[$i]) && $histogram[$i] !== null) {
                $momentum = $histogram[$i] > 0 ? 1 : ($histogram[$i] < 0 ? -1 : 0);
            }

            $volume = null;
            if ($volumeSma20[$i] !== null) {
                $volume = $volumes[$i] > $volumeSma20[$i] ? 1 : ($volumes[$i] < $volumeSma20[$i] ? -1 : 0);
            }

            $signals[] = [
                'trend' => $trend,
                'momentum' => $momentum,
                'volume' => $volume,
            ];
        }

        return $signals;
    }
}
