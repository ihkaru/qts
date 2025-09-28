<?php

namespace Tests\Unit;

use App\Services\IndicatorService;
use PHPUnit\Framework\TestCase;

class IndicatorServiceTest extends TestCase
{
    protected $indicatorService;

    protected function setUp(): void
    {
        parent::setUp();
        $this->indicatorService = new IndicatorService();
    }

    /**
     * Test EMA calculation.
     *
     * @return void
     */
    public function test_ema_calculation()
    {
        $prices = [10, 11, 12, 13, 14, 15];
        $period = 3;
        $expectedEma = [null, null, 11.0, 12.0, 13.0, 14.0];

        $ema = $this->indicatorService->calculateEma($prices, $period);

        $this->assertEquals($expectedEma[$period - 1], $ema[$period - 1]);
        $this->assertEquals($expectedEma[$period], $ema[$period]);
        $this->assertEquals($expectedEma[$period + 1], $ema[$period + 1]);
    }

    public function test_macd_calculation()
    {
        $prices = [10, 11, 12, 13, 14, 15, 16, 17, 18, 19, 20, 21, 22, 23, 24, 25, 26, 27, 28, 29, 30];
        [$macdLine, $signalLine, $histogram] = $this->indicatorService->calculateMacd($prices);

        // These are just example values, they should be replaced with real calculated values
        $this->assertIsArray($macdLine);
        $this->assertIsArray($signalLine);
        $this->assertIsArray($histogram);
    }

    public function test_three_pixel_signal_calculation()
    {
        $candles = [
            ['c' => 10, 'v' => 100],
            ['c' => 11, 'v' => 110],
            ['c' => 12, 'v' => 120],
            ['c' => 13, 'v' => 130],
            ['c' => 14, 'v' => 140],
            ['c' => 15, 'v' => 150],
            ['c' => 16, 'v' => 160],
            ['c' => 17, 'v' => 170],
            ['c' => 18, 'v' => 180],
            ['c' => 19, 'v' => 190],
            ['c' => 20, 'v' => 200],
            ['c' => 21, 'v' => 210],
            ['c' => 22, 'v' => 220],
            ['c' => 23, 'v' => 230],
            ['c' => 24, 'v' => 240],
            ['c' => 25, 'v' => 250],
            ['c' => 26, 'v' => 260],
            ['c' => 27, 'v' => 270],
            ['c' => 28, 'v' => 280],
            ['c' => 29, 'v' => 290],
            ['c' => 30, 'v' => 300],
        ];

        $signals = $this->indicatorService->calculateThreePixelSignal($candles);

        $this->assertIsArray($signals);
        $this->assertCount(count($candles), $signals);
    }
}
