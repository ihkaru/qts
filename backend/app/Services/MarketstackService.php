<?php

namespace App\Services;

use GuzzleHttp\Client;

class MarketstackService
{
    protected $client;
    protected $baseUrl = 'http://api.marketstack.com/v1/';
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = env('MARKETSTACK_API_KEY');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'query' => [
                'access_key' => $this->apiKey,
            ],
        ]);
    }

    public function getCandles(string $symbol, string $resolution, int $from, int $to)
    {
        // Marketstack resolutions are 1min, 5min, 10min, 15min, 30min, 1hour, 3hour, 6hour, 12hour, 1day, 1week, 1month
        // Finnhub resolutions are 1, 5, 15, 30, 60, D, W, M
        // Need to map Finnhub resolutions to Marketstack resolutions
        $marketstackResolution = $this->mapResolution($resolution);

        if (!$marketstackResolution) {
            return []; // Unsupported resolution
        }

        $response = $this->client->get('eod', [
            'query' => [
                'symbols' => $symbol,
                'date_from' => date('Y-m-d', $from),
                'date_to' => date('Y-m-d', $to),
                'interval' => $marketstackResolution,
                'access_key' => $this->apiKey, // Include API key here as well
            ],
        ]);

        $data = json_decode($response->getBody()->getContents(), true);

        if (empty($data['data'])) {
            return [];
        }

        $candles = [];
        foreach ($data['data'] as $item) {
            $candles[] = [
                't' => strtotime($item['date']), // timestamp
                'o' => $item['open'], // open
                'h' => $item['high'], // high
                'l' => $item['low'], // low
                'c' => $item['close'], // close
                'v' => $item['volume'], // volume
            ];
        }

        return $candles;
    }

    private function mapResolution(string $resolution): ?string
    {
        switch ($resolution) {
            case '1': return '1min';
            case '5': return '5min';
            case '15': return '15min';
            case '30': return '30min';
            case '60': return '1hour';
            case 'D': return '1day';
            case 'W': return '1week';
            case 'M': return '1month';
            default: return null;
        }
    }
}
