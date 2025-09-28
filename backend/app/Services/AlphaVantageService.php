<?php

namespace App\Services;

use GuzzleHttp\Client;

class AlphaVantageService
{
    protected $client;
    protected $baseUrl = 'https://www.alphavantage.co/query';
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('ALPHA_VANTAGE_API_KEY');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
        ]);
    }

    public function getCandles(string $symbol, string $resolution, int $from, int $to)
    {
        $function = $this->mapResolutionToFunction($resolution);
        if (!$function) {
            return []; // Unsupported resolution
        }

        $response = $this->client->get('', [
            'query' => [
                'function' => $function,
                'symbol' => $symbol,
                'interval' => $this->mapResolutionToInterval($resolution), // Only for intraday
                'outputsize' => 'full',
                'apikey' => $this->apiKey,
            ],
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        if (isset($data['Error Message']) || isset($data['Note'])) {
            return [];
        }

        $timeSeries = [];
        if ($function === 'TIME_SERIES_INTRADAY') {
            $key = "Time Series ({$this->mapResolutionToInterval($resolution)})";
            $timeSeries = $data[$key] ?? [];
        } elseif ($function === 'TIME_SERIES_DAILY') {
            $timeSeries = $data['Time Series (Daily)'] ?? [];
        }

        $candles = [];
        foreach ($timeSeries as $date => $values) {
            $timestamp = strtotime($date);
            if ($timestamp >= $from && $timestamp <= $to) {
                $candles[] = [
                    't' => $timestamp,
                    'o' => (float) $values['1. open'],
                    'h' => (float) $values['2. high'],
                    'l' => (float) $values['3. low'],
                    'c' => (float) $values['4. close'],
                    'v' => (float) $values['5. volume'],
                ];
            }
        }

        // Sort by timestamp ascending
        usort($candles, function ($a, $b) {
            return $a['t'] - $b['t'];
        });

        return $candles;
    }

    private function mapResolutionToFunction(string $resolution): ?string
    {
        switch ($resolution) {
            case '1':
            case '5':
            case '15':
            case '30':
            case '60':
                return 'TIME_SERIES_INTRADAY';
            case 'D':
                return 'TIME_SERIES_DAILY';
            default:
                return null;
        }
    }

    private function mapResolutionToInterval(string $resolution): ?string
    {
        switch ($resolution) {
            case '1': return '1min';
            case '5': return '5min';
            case '15': return '15min';
            case '30': return '30min';
            case '60': return '60min';
            default: return null;
        }
    }
}
