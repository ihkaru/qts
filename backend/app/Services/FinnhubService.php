<?php

namespace App\Services;

use GuzzleHttp\Client;
use GuzzleHttp\Exception\ClientException;

class FinnhubService
{
    protected $client;
    protected $baseUrl = 'https://finnhub.io/api/v1/';
    protected $apiKey;
    protected $alphaVantageService;
    protected $yahooFinanceService;

    public function __construct(AlphaVantageService $alphaVantageService, YahooFinanceService $yahooFinanceService)
    {
        $this->apiKey = env('FINNHUB_API_KEY');
        $this->client = new Client([
            'base_uri' => $this->baseUrl,
            'query' => [
                'token' => $this->apiKey,
            ],
        ]);
        $this->alphaVantageService = $alphaVantageService;
        $this->yahooFinanceService = $yahooFinanceService;
    }

    public function getCandles(string $symbol, string $resolution, int $from, int $to)
    {
        try {
            $response = $this->client->get('stock/candle', [
                'query' => [
                    'symbol' => $symbol,
                    'resolution' => $resolution,
                    'from' => $from,
                    'to' => $to,
                    'token' => $this->apiKey, // Include API key here as well
                ],
            ]);

            $data = json_decode($response->getBody()->getContents(), true);

            // Finnhub returns 's' as 'ok' or 'no_data'
            if (isset($data['s']) && $data['s'] === 'no_data') {
                return [];
            }

            // Map Finnhub data to a more readable format
            $candles = [];
            for ($i = 0; $i < count($data['t']); $i++) {
                $candles[] = [
                    't' => $data['t'][$i], // timestamp
                    'o' => $data['o'][$i], // open
                    'h' => $data['h'][$i], // high
                    'l' => $data['l'][$i], // low
                    'c' => $data['c'][$i], // close
                    'v' => $data['v'][$i], // volume
                ];
            }

            return $candles;
        } catch (ClientException $e) {
            // If Finnhub returns 403 Forbidden, try Alpha Vantage as fallback
            if ($e->getCode() === 403) {
                try {
                    return $this->alphaVantageService->getCandles($symbol, $resolution, $from, $to);
                } catch (ClientException $e) {
                    // If Alpha Vantage also fails, try Yahoo Finance
                    return $this->yahooFinanceService->getCandles($symbol, $resolution, $from, $to);
                }
            }
            throw $e;
        }
    }
}
