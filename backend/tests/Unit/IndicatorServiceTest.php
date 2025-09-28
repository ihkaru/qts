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

    public function test_ema_calculation()
    {
        $prices = [10, 11, 12, 13, 14, 15];
        $period = 3;
        $ema = $this->indicatorService->calculateEma($prices, $period);
        $this->assertEquals(11, $ema[2]);
        $this->assertEquals(12, $ema[3]);
        $this->assertEquals(13, $ema[4]);
        $this->assertEquals(14, $ema[5]);
    }

    public function test_macd_calculation()
    {
        $prices = [22.27, 22.19, 22.08, 22.17, 22.18, 22.13, 22.23, 22.43, 22.24, 22.29, 22.15, 22.39, 22.38, 22.61, 23.36, 24.05, 23.75, 23.83, 23.95, 23.63, 23.82, 23.87, 23.65, 23.19, 23.1, 23.33, 22.68, 23.1, 22.4, 22.17];
        [$macdLine, $signalLine, $histogram] = $this->indicatorService->calculateMacd($prices);
        $this->assertCount(count($prices), $macdLine);
        $this->assertCount(count($prices), $signalLine);
        $this->assertCount(count($prices), $histogram);
        $this->assertEquals(0.12, round($macdLine[25], 2));
        $this->assertEquals(0.08, round($signalLine[25], 2));
        $this->assertEquals(0.04, round($histogram[25], 2));
    }

    public function test_atr_calculation()
    {
        $candles = [
            ['h' => 10, 'l' => 8, 'c' => 9],
            ['h' => 11, 'l' => 9, 'c' => 10],
            ['h' => 12, 'l' => 10, 'c' => 11],
            ['h' => 13, 'l' => 11, 'c' => 12],
            ['h' => 14, 'l' => 12, 'c' => 13],
            ['h' => 15, 'l' => 13, 'c' => 14],
        ];
        $atr = $this->indicatorService->calculateAtr($candles, 3);
        $this->assertCount(2, $atr);
        $this->assertEquals(2, round($atr[1], 2));
    }

    public function test_three_pixel_signal_calculation()
    {
        $candles = json_decode(file_get_contents(__DIR__ . '/aapl.json'), true);
        $signals = $this->indicatorService->calculateThreePixelSignal($candles);
        $this->assertCount(count($candles), $signals);
        $this->assertEquals(1, $signals[50]['pixel1']);
        $this->assertEquals(1, $signals[50]['pixel2']);
        $this->assertEquals(1, $signals[50]['pixel3']);
    }
}