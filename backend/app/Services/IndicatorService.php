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

    public function calculateAtr(array $candles, int $period = 14): array
    {
        $tr = [];
        for ($i = 1; $i < count($candles); $i++) {
            $high = $candles[$i]['h'];
            $low = $candles[$i]['l'];
            $prevClose = $candles[$i - 1]['c'];
            $tr[] = max($high - $low, abs($high - $prevClose), abs($low - $prevClose));
        }

        return $this->calculateEma($tr, $period);
    }

    public function calculateThreePixelSignal(array $candles): array
    {
        $prices = array_column($candles, 'c');
        $volumes = array_column($candles, 'v');

        $ema20 = $this->calculateEma($prices, 20);
        $ema50 = $this->calculateEma($prices, 50);
        $ema200 = $this->calculateEma($prices, 200);
        [$macdLine, $signalLine, $histogram] = $this->calculateMacd($prices);
        $vma20 = $this->calculateSma($volumes, 20);
        $atr14 = $this->calculateAtr($candles, 14);

        $signals = [];
        for ($i = 0; $i < count($candles); $i++) {
            $threshold = isset($atr14[$i - 1]) ? $atr14[$i - 1] * 0.3 : 0;

            $pixel3 = 0; // Neutral
            if (isset($ema200[$i]) && $prices[$i] > $ema200[$i] + $threshold) {
                $pixel3 = 1; // Green
            } elseif (isset($ema200[$i]) && $prices[$i] < $ema200[$i] - $threshold) {
                $pixel3 = -1; // Red
            }

            $pixel2 = 0; // Neutral
            if (isset($ema20[$i], $ema50[$i]) && $ema20[$i] > $ema50[$i] + $threshold) {
                $pixel2 = 1; // Green
            } elseif (isset($ema20[$i], $ema50[$i]) && $ema20[$i] < $ema50[$i] - $threshold) {
                $pixel2 = -1; // Red
            }

            $pixel1 = 0; // Neutral
            if (isset($macdLine[$i], $signalLine[$i], $volumes[$i], $vma20[$i])) {
                if ($macdLine[$i] > $signalLine[$i] && $volumes[$i] > $vma20[$i] * 1.5) {
                    $pixel1 = 1; // Green
                } elseif ($macdLine[$i] < $signalLine[$i] && $volumes[$i] < $vma20[$i] * 0.8) {
                    $pixel1 = -1; // Red
                }
            }

            $signals[] = [
                'pixel1' => $pixel1,
                'pixel2' => $pixel2,
                'pixel3' => $pixel3,
            ];
        }

        return $signals;
    }
}