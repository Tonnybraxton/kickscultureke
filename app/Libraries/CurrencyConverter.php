<?php

namespace App\Libraries;

class CurrencyConverter
{
    private string $apiKey;
    private string $baseCurrency;

    public function __construct()
    {
        $this->apiKey       = env('EXCHANGE_RATE_API_KEY', '');
        $this->baseCurrency = 'KES';
    }

    public function getRate(string $from = 'KES', string $to = 'USD'): float
    {
        $cacheKey = "exchange_rate_{$from}_{$to}";
        $cached = cache($cacheKey);
        if ($cached) {
            return (float) $cached;
        }

        $rate = $this->fetchLiveRate($from, $to);

        if ($rate > 0) {
            cache()->save($cacheKey, $rate, 21600);
        }

        return $rate;
    }

    private function fetchLiveRate(string $from, string $to): float
    {
        if (empty($this->apiKey)) {
            return $this->getFallbackRate($from, $to);
        }

        $url = "https://v6.exchangerate-api.com/v6/{$this->apiKey}/pair/{$from}/{$to}";

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
            CURLOPT_TIMEOUT        => 10,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode !== 200) {
            return $this->getFallbackRate($from, $to);
        }

        $data = json_decode($response, true);
        return (float) ($data['conversion_rate'] ?? $this->getFallbackRate($from, $to));
    }

    private function getFallbackRate(string $from, string $to): float
    {
        $rates = [
            'KES_USD' => 0.0077,
            'KES_EUR' => 0.0071,
            'KES_GBP' => 0.0061,
            'USD_KES' => 129.50,
            'EUR_KES' => 141.00,
            'GBP_KES' => 163.00,
        ];

        return $rates["{$from}_{$to}"] ?? 1.0;
    }

    public function convert(float $amount, string $from = 'KES', string $to = 'USD'): float
    {
        $rate = $this->getRate($from, $to);
        return round($amount * $rate, 2);
    }

    public function kesToUsd(float $kes): float
    {
        return $this->convert($kes, 'KES', 'USD');
    }

    public function usdToKes(float $usd): float
    {
        return $this->convert($usd, 'USD', 'KES');
    }
}
