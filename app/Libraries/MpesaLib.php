<?php

namespace App\Libraries;

class MpesaLib
{
    private string $consumerKey;
    private string $consumerSecret;
    private string $passkey;
    private string $shortcode;
    private string $callbackUrl;
    private string $baseUrl;

    public function __construct()
    {
        $this->consumerKey    = env('MPESA_CONSUMER_KEY', '');
        $this->consumerSecret = env('MPESA_CONSUMER_SECRET', '');
        $this->passkey        = env('MPESA_PASSKEY', '');
        $this->shortcode      = env('MPESA_SHORTCODE', '174379');
        $this->callbackUrl    = env('MPESA_CALLBACK_URL', base_url('api/mpesa/callback'));
        $this->baseUrl        = env('MPESA_ENV', 'sandbox') === 'production'
            ? 'https://api.safaricom.co.ke'
            : 'https://sandbox.safaricom.co.ke';
    }

    public function getAccessToken(): string
    {
        $cached = cache('mpesa_token');
        if ($cached) {
            return $cached;
        }

        $url = $this->baseUrl . '/oauth/v1/generate?grant_type=client_credentials';
        $credentials = base64_encode($this->consumerKey . ':' . $this->consumerSecret);

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER     => ['Authorization: Basic ' . $credentials],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        $result = json_decode($response, true);
        $token  = $result['access_token'] ?? '';

        if ($token) {
            cache()->save('mpesa_token', $token, 3300);
        }

        return $token;
    }

    public function stkPush(string $phone, float $amount, string $accountReference): array
    {
        $token    = $this->getAccessToken();
        $timestamp = date('YmdHis');
        $password  = base64_encode($this->shortcode . $this->passkey . $timestamp);

        $payload = [
            'BusinessShortCode' => $this->shortcode,
            'Password'          => $password,
            'Timestamp'         => $timestamp,
            'TransactionType'   => 'CustomerPayBillOnline',
            'Amount'            => (int) ceil($amount),
            'PartyA'            => $phone,
            'PartyB'            => $this->shortcode,
            'PhoneNumber'       => $phone,
            'CallBackURL'       => $this->callbackUrl,
            'AccountReference'  => $accountReference,
            'TransactionDesc'   => 'KicksCultureKE Order ' . $accountReference,
        ];

        $url = $this->baseUrl . '/mpesa/stkpush/v1/processrequest';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
            ],
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        $result = json_decode($response, true);

        if ($httpCode !== 200 || empty($result['ResponseCode']) || $result['ResponseCode'] !== '0') {
            log_message('error', 'M-Pesa STK Push failed: ' . $response);
            throw new \Exception('M-Pesa STK Push failed: ' . ($result['errorMessage'] ?? 'Unknown error'));
        }

        return $result;
    }

    public function queryStatus(string $checkoutRequestId): array
    {
        $token    = $this->getAccessToken();
        $timestamp = date('YmdHis');
        $password  = base64_encode($this->shortcode . $this->passkey . $timestamp);

        $payload = [
            'BusinessShortCode' => $this->shortcode,
            'Password'          => $password,
            'Timestamp'         => $timestamp,
            'CheckoutRequestID' => $checkoutRequestId,
        ];

        $url = $this->baseUrl . '/mpesa/stkpushquery/v1/query';

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER     => [
                'Authorization: Bearer ' . $token,
                'Content-Type: application/json',
            ],
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => json_encode($payload),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }
}
