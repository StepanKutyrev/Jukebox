<?php

declare(strict_types=1);

namespace App\Analytics;

class AnalyticsClient
{
    private string $baseUrl;

    public function __construct(string $baseUrl = 'http://localhost:8000/api/v1')
    {
        $this->baseUrl = rtrim($baseUrl, '/');
    }

    public function logPlayback(int $trackId, float $amountPaid): void
    {
        $url = $this->baseUrl . '/logs';
        $payload = json_encode([
            'track_id' => $trackId,
            'amount_paid' => $amountPaid,
        ]);

        $this->post($url, $payload);
    }

    public function updatePrice(int $trackId, float $newPrice): void
    {
        $url = $this->baseUrl . "/tracks/{$trackId}/price";
        $payload = json_encode([
            'new_price' => $newPrice,
        ]);

        $this->patch($url, $payload);
    }

    public function getTopTracks(): array
    {
        $url = $this->baseUrl . '/stats/top';
        $response = file_get_contents($url);
        
        if ($response === false) {
            return [];
        }

        return json_decode($response, true);
    }

    private function post(string $url, string $payload): void
    {
        $options = [
            'http' => [
                'method' => 'POST',
                'header' => "Content-Type: application/json\r\n",
                'content' => $payload,
                'ignore_errors' => true,
            ],
        ];

        $context = stream_context_create($options);
        file_get_contents($url, false, $context);
    }

    private function patch(string $url, string $payload): void
    {
        $options = [
            'http' => [
                'method' => 'PATCH',
                'header' => "Content-Type: application/json\r\n",
                'content' => $payload,
                'ignore_errors' => true,
            ],
        ];

        $context = stream_context_create($options);
        file_get_contents($url, false, $context);
    }
}
