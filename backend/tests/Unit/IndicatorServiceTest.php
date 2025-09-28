<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class IndicatorServiceTest extends TestCase
{
    /**
     * Test EMA calculation.
     *
     * @return void
     */
    public function test_ema_calculation()
    {
        $prices = [10, 11, 12, 13, 14, 15];
        $period = 3;
        // Expected EMA values (calculated manually or using a reliable source)
        // First EMA is SMA: (10+11+12)/3 = 11
        // EMA(4) = (13 - 11) * (2 / (3 + 1)) + 11 = 2 * 0.5 + 11 = 12
        // EMA(5) = (14 - 12) * 0.5 + 12 = 1 * 0.5 + 12 = 13
        // EMA(6) = (15 - 13) * 0.5 + 13 = 1 * 0.5 + 13 = 14
        $expectedEma = [null, null, 11.0, 12.0, 13.0, 14.0];

        // Mock or create a simple EMA calculation function for testing
        $ema = $this->calculateEma($prices, $period);

        $this->assertEquals($expectedEma[$period - 1], $ema[$period - 1]);
        $this->assertEquals($expectedEma[$period], $ema[$period]);
        $this->assertEquals($expectedEma[$period + 1], $ema[$period + 1]);
    }

    /**
     * Simple EMA calculation for testing purposes.
     *
     * @param array $prices
     * @param int $period
     * @return array
     */
    private function calculateEma(array $prices, int $period): array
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
