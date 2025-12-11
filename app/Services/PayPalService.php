<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;

class PayPalService
{
    private $clientId;
    private $secret;
    private $baseUrl;

    public function __construct()
    {
        $this->clientId = env('PAYPAL_CLIENT_ID');
        $this->secret = env('PAYPAL_SECRET');
        $this->baseUrl = env('PAYPAL_MODE') === 'sandbox'
            ? "https://api-m.sandbox.paypal.com"
            : "https://api-m.paypal.com";
    }

    private function getAccessToken()
    {
        $response = Http::asForm()
            ->withBasicAuth($this->clientId, $this->secret)
            ->post($this->baseUrl . "/v1/oauth2/token", [
                'grant_type' => 'client_credentials',
            ]);

        return $response['access_token'];
    }

    public function createOrder($total)
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)->post($this->baseUrl . "/v2/checkout/orders", [
            "intent" => "CAPTURE",
            "purchase_units" => [
                [
                    "amount" => [
                        "currency_code" => "PHP",
                        "value" => $total,
                    ],
                ],
            ],
        ]);

        return $response->json();
    }

    public function captureOrder($orderId)
    {
        $token = $this->getAccessToken();

        $response = Http::withToken($token)
            ->post($this->baseUrl . "/v2/checkout/orders/{$orderId}/capture");

        return $response->json();
    }
}
