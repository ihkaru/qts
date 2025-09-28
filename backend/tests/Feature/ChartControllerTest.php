<?php

namespace Tests\Feature;

use App\Services\FinnhubService;
use App\Services\AlphaVantageService;
use App\Services\YahooFinanceService;
use App\Services\IndicatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Mockery\MockInterface;
use Tests\TestCase;

class ChartControllerTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test retrieving chart data.
     *
     * @return void
     */
    public function test_can_retrieve_chart_data()
    {
        $this->mock(FinnhubService::class, function (MockInterface $mock) {
            $mock->shouldReceive('getCandles')->andReturn([
                [
                    't' => 1735689600,
                    'o' => 248.93,
                    'h' => 249.1,
                    'l' => 241.8201,
                    'c' => 243.85,
                    'v' => 55740731,
                ]
            ]);
        });

        $this->mock(IndicatorService::class, function (MockInterface $mock) {
            $mock->shouldReceive('calculateThreePixelSignal')->andReturn([
                [
                    'pixel1' => 1,
                    'pixel2' => 1,
                    'pixel3' => 1,
                ]
            ]);
        });

        $response = $this->getJson('/api/chart/AAPL?resolution=D&from=1735689600&to=1735776000');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'candles' => [
                    '*' => [
                        't',
                        'o',
                        'h',
                        'l',
                        'c',
                        'v',
                    ]
                ],
                'signals' => [
                    '*' => [
                        'pixel1',
                        'pixel2',
                        'pixel3',
                    ]
                ]
            ]);
    }
}