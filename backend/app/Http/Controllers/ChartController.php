<?php

namespace App\Http\Controllers;

use App\Services\FinnhubService;
use App\Services\AlphaVantageService;
use App\Services\YahooFinanceService;
use App\Services\IndicatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ChartController extends Controller
{
    protected $finnhubService;
    protected $alphaVantageService;
    protected $yahooFinanceService;
    protected $indicatorService;

    public function __construct(
        FinnhubService $finnhubService,
        AlphaVantageService $alphaVantageService,
        YahooFinanceService $yahooFinanceService,
        IndicatorService $indicatorService
    )
    {
        $this->finnhubService = $finnhubService;
        $this->alphaVantageService = $alphaVantageService;
        $this->yahooFinanceService = $yahooFinanceService;
        $this->indicatorService = $indicatorService;
    }

    public function getChartData(Request $request, $symbol)
    {
        $request->validate([
            'resolution' => 'required|string',
            'from' => 'required|integer',
            'to' => 'required|integer',
        ]);

        $resolution = $request->input('resolution');
        $from = $request->input('from');
        $to = $request->input('to');

        $cacheKey = "chart_data_{$symbol}_{$resolution}_{$from}_{$to}";

        $data = Cache::remember($cacheKey, 60 * 60, function () use ($symbol, $resolution, $from, $to) {
            try {
                $candles = $this->finnhubService->getCandles($symbol, $resolution, $from, $to);
                if (!empty($candles)) {
                    return $candles;
                }
            } catch (\Exception $e) {
                // Log the error, but try fallback
            }

            try {
                $candles = $this->alphaVantageService->getCandles($symbol, $resolution, $from, $to);
                if (!empty($candles)) {
                    return $candles;
                }
            } catch (\Exception $e) {
                // Log the error, but try fallback
            }

            try {
                $candles = $this->yahooFinanceService->getCandles($symbol, $resolution, $from, $to);
                if (!empty($candles)) {
                    return $candles;
                }
            } catch (\Exception $e) {
                // Log the error
            }

            return [];
        });

        $signals = $this->indicatorService->calculateThreePixelSignal($data);

        return response()->json([
            'candles' => $data,
            'signals' => $signals,
        ]);
    }
}