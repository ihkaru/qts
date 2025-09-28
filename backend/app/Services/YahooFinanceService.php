<?php

namespace App\Services;

use Scheb\YahooFinanceApi\ApiClient;
use Scheb\YahooFinanceApi\ApiClientFactory;
use GuzzleHttp\Client;

class YahooFinanceService
{
    protected $client;

    public function __construct()
    {
        // Create a new Guzzle client with a base URI
        $guzzleClient = new Client([
            'base_uri' => 'https://query1.finance.yahoo.com/',
        ]);
        $this->client = ApiClientFactory::createApiClient([
            'httpClient' => $guzzleClient,
        ]);
    }

    public function getCandles(string $symbol, string $resolution, int $from, int $to)
    {
        $interval = $this->mapResolutionToInterval($resolution);
        if (!$interval) {
            return []; // Unsupported resolution
        }

        try {
            $quotes = $this->client->getHistoricalData(
                $symbol,
                $interval,
                \DateTime::createFromFormat('U', $from),
                \DateTime::createFromFormat('U', $to)
            );
        } catch (\Exception $e) {
            // Log the error or handle it as needed
            return [];
        }

        $candles = [];
        foreach ($quotes as $quote) {
            $candles[] = [
                't' => $quote->getDate()->getTimestamp(),
                'o' => $quote->getOpen(),
                'h' => $quote->getHigh(),
                'l' => $quote->getLow(),
                'c' => $quote->getClose(),
                'v' => $quote->getVolume(),
            ];
        }

        return $candles;
    }

    private function mapResolutionToInterval(string $resolution): ?string
    {
        switch ($resolution) {
            case '1': return ApiClient::INTERVAL_1_MINUTE;
            case '5': return ApiClient::INTERVAL_5_MINUTES;
            case '15': return ApiClient::INTERVAL_15_MINUTES;
            case '30': return ApiClient::INTERVAL_30_MINUTES;
            case '60': return ApiClient::INTERVAL_60_MINUTES;
            case 'D': return ApiClient::INTERVAL_1_DAY;
            case 'W': return ApiClient::INTERVAL_1_WEEK;
            case 'M': return ApiClient::INTERVAL_1_MONTH;
            default: return null;
        }
    }
}
