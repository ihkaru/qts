<?php

namespace App\Http\Controllers;

use App\Services\AlphaVantageService;
use App\Services\YahooFinanceService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ChartController extends Controller
{
    protected $alphaVantageService;
    protected $yahooFinanceService;

    public function __construct(AlphaVantageService $alphaVantageService, YahooFinanceService $yahooFinanceService)
    {
        $this->alphaVantageService = $alphaVantageService;
        $this->yahooFinanceService = $yahooFinanceService;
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

        $candles = Cache::remember($cacheKey, 60 * 60, function () use ($symbol, $resolution, $from, $to) {
            try {
                $data = $this->alphaVantageService->getCandles($symbol, $resolution, $from, $to);
                if (!empty($data)) {
                    return $data;
                }
            } catch (\Exception $e) {
                // Log the error, but try fallback
            }

            try {
                $data = $this->yahooFinanceService->getCandles($symbol, $resolution, $from, $to);
                if (!empty($data)) {
                    return $data;
                }
            } catch (\Exception $e) {
                // Log the error
            }

            return [];
        });

        return response()->json($candles);
    }
}
