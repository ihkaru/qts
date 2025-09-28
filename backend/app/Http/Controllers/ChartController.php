<?php

namespace App\Http\Controllers;

use App\Services\FinnhubService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;

class ChartController extends Controller
{
    protected $finnhubService;

    public function __construct(FinnhubService $finnhubService)
    {
        $this->finnhubService = $finnhubService;
    }

    public function getChartData(Request $request)
    {
        $request->validate([
            'symbol' => 'required|string',
            'resolution' => 'required|string',
            'from' => 'required|integer',
            'to' => 'required|integer',
        ]);

        $symbol = $request->input('symbol');
        $resolution = $request->input('resolution');
        $from = $request->input('from');
        $to = $request->input('to');

        $cacheKey = "chart_data_${\symbol}_${\resolution}_${\from}_${\to}";

        $candles = Cache::remember($cacheKey, 60 * 60, function () use ($symbol, $resolution, $from, $to) {
            return $this->finnhubService->getCandles($symbol, $resolution, $from, $to);
        });

        return response()->json($candles);
    }
}
