<?php

namespace App\Services;

use Scheb\YahooFinanceApi\ApiClient;
use Scheb\YahooFinanceApi\ApiClientFactory;
use GuzzleHttp\Client;
use Illuminate\Support\Facades\Log;

class YahooFinanceService {
    protected $client;

    public function __construct() {
        // Define the Guzzle client options as an array
        $clientOptions = [
            'base_uri' => 'https://query1.finance.yahoo.com/',
        ];

        // Pass the array of options to the factory
        $this->client = ApiClientFactory::createApiClient($clientOptions);
    }

    public function getCandles(string $symbol, string $resolution, int $from, int $to) {
        $interval = $this->mapResolutionToInterval($resolution);
        if (!$interval) {
            Log::warning("Unsupported resolution requested: {$resolution}");
            return []; // Unsupported resolution
        }

        try {
            // CORRECTED METHOD NAME
            $quotes = $this->client->getHistoricalQuoteData(
                $symbol,
                $interval,
                \DateTime::createFromFormat('U', (string) $from),
                \DateTime::createFromFormat('U', (string) $to)
            );
        } catch (\Exception $e) {
            // Log the actual error for better debugging
            Log::error('Yahoo Finance API Error: ' . $e->getMessage());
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

    /**
     * Maps resolution to the interval string required by the NEW library version.
     * Note: Intraday intervals are NO LONGER SUPPORTED by the library.
     */
    private function mapResolutionToInterval(string $resolution): ?string {
        switch ($resolution) {
            // Use the constants from the new ApiClient if they exist, or the strings directly
            case 'D':
                return ApiClient::INTERVAL_1_DAY; // '1d'
            case 'W':
                return ApiClient::INTERVAL_1_WEEK; // '1wk'
            case 'M':
                return ApiClient::INTERVAL_1_MONTH; // '1mo'
                // Cases for '1', '5', '15', '30', '60' are removed as they are unsupported
            default:
                return null;
        }
    }
}
