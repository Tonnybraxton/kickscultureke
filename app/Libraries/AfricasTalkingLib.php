<?php

namespace App\Libraries;

class AfricasTalkingLib
{
    private string $username;
    private string $apiKey;
    private string $baseUrl;
    private string $senderId;

    public function __construct()
    {
        $this->username = env('AT_USERNAME', 'sandbox');
        $this->apiKey   = env('AT_API_KEY', '');
        $this->senderId = env('AT_SENDER_ID', 'KicksCKE');
        $this->baseUrl  = $this->username === 'sandbox'
            ? 'https://api.sandbox.africastalking.com'
            : 'https://api.africastalking.com';
    }

    public function sendSMS(string $to, string $message): array
    {
        $url = $this->baseUrl . '/version1/messaging';

        $data = [
            'username' => $this->username,
            'to'       => $to,
            'message'  => $message,
            'from'     => $this->senderId,
        ];

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_HTTPHEADER     => [
                'apiKey: ' . $this->apiKey,
                'Content-Type: application/x-www-form-urlencoded',
                'Accept: application/json',
            ],
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => http_build_query($data),
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_SSL_VERIFYPEER => false,
        ]);

        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        return json_decode($response, true) ?? [];
    }

    public function sendOrderConfirmation(string $phone, string $orderRef, float $total): void
    {
        $message = "Ndizi! Your order #{$orderRef} confirmed. Total: KSh " . number_format($total) .
                   ". Pay via M-Pesa to complete. Track at kickscultureke.com/orders/{$orderRef}";
        $this->sendSMS($phone, $message);
    }

    public function sendPaymentConfirmation(string $phone, string $orderRef, int $estimatedDays): void
    {
        $message = "M-Pesa confirmed for #{$orderRef}. Seller notified. Estimated delivery: {$estimatedDays} days. " .
                   "Track at kickscultureke.com/orders/{$orderRef}";
        $this->sendSMS($phone, $message);
    }

    public function sendShippingNotification(string $phone, string $orderRef, string $courier, string $trackingNumber): void
    {
        $message = "Your kicks are on the way! Order #{$orderRef} shipped via {$courier}. " .
                   "Track: {$trackingNumber}";
        $this->sendSMS($phone, $message);
    }

    public function sendDropReminder(string $phone, string $dropName, string $time): void
    {
        $message = "Tomorrow: {$dropName} drops at {$time}! Set your alarms. " .
                   "Enter raffle or cop at kickscultureke.com/drops";
        $this->sendSMS($phone, $message);
    }
}
