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
}
