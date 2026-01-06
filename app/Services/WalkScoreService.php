<?php

namespace App\Services;

use App\Models\Property;
use Illuminate\Support\Facades\Http;

class WalkScoreService
{
    protected string $endpoint;

    protected ?string $apiKey;

    public function __construct()
    {
        $this->endpoint = config('services.walkscore.endpoint', 'https://api.walkscore.com/score');
        $this->apiKey = config('services.walkscore.api_key');
    }

    public function getWalkScore(Property $property): array
    {
        
        if (empty($this->apiKey)) {
            return [
                'status' => 'missing_key',
                'message' => 'Walk Score API key is not configured.',
            ];
        }

        [$lat, $lon] = $this->extractCoordinates($property);

        $address = $this->buildAddress($property);
       //echo '<pre>';print_r($address);die;
        if ($lat === null || $lon === null) {
            return [
                'status' => 'missing_location',
                'message' => 'Latitude and longitude are required to fetch a Walk Score.',
                'address' => $address,
            ];
        }

        $response = Http::timeout(10)
            ->acceptJson()
            ->get($this->endpoint, [
                'format' => 'json',
                'lat' => $lat,
                'lon' => $lon,
                'address' => $address,
                'wsapikey' => $this->apiKey,
            ]);

        if ($response->failed()) {
            return [
                'status' => 'error',
                'message' => 'Unable to reach Walk Score.',
                'address' => $address,
            ];
        }

        $data = $response->json();
        $statusCode = (int) data_get($data, 'status', 0);
        $status = match ($statusCode) {
            1 => 'ok',
            2 => 'not_found',
            30, 31 => 'invalid_location',
            40 => 'invalid_key',
            41 => 'rate_limited',
            42, 43 => 'forbidden',
            default => 'error',
        };

        if ($status !== 'ok') {
            return [
                'status' => $status,
                'status_code' => $statusCode,
                'message' => data_get($data, 'status_description') ?? data_get($data, 'status', 'Unavailable'),
                'address' => $address,
            ];
        }

        return [
            'status' => 'ok',
            'status_code' => $statusCode,
            'score' => data_get($data, 'walkscore'),
            'description' => data_get($data, 'description'),
            'logo_url' => data_get($data, 'logo_url'),
            'more_info_link' => data_get($data, 'more_info_link') ?? data_get($data, 'ws_link'),
            'help_link' => data_get($data, 'help_link'),
            'updated' => data_get($data, 'updated'),
            'address' => $address,
            'snapped_lat' => data_get($data, 'snapped_lat'),
            'snapped_lon' => data_get($data, 'snapped_lon'),
            'transit' => $this->formatSubScore(data_get($data, 'transit')),
            'bike' => $this->formatSubScore(data_get($data, 'bike')),
            'raw' => $data,
        ];
    }

protected function extractCoordinates(Property $property): array
{

    if ($property->latitude && $property->longitude) {
        return [(float) $property->latitude, (float) $property->longitude];
    }


    $candidates = [
        $property->google_map_pin,
        $property->address1,
    ];

    foreach ($candidates as $value) {
        if (!$value) {
            continue;
        }

        if (preg_match('/(-?\d+(?:\.\d+)?)[\s,]+(-?\d+(?:\.\d+)?)/', $value, $matches)) {
            return [(float) $matches[1], (float) $matches[2]];
        }
    }

    return [null, null];
}


protected function buildAddress(Property $property): string
{
    return implode(', ', array_filter([
        $property->address1,
        $property->address2,
        $property->city,
        $property->state,
        $property->pincode,
        $property->country,
    ]));
}

    protected function formatSubScore($subScore): ?array
    {
        if (!is_array($subScore)) {
            return null;
        }

        $score = data_get($subScore, 'score');

        return [
            'score' => $score !== null ? (int) $score : null,
            'description' => data_get($subScore, 'description'),
            'summary' => data_get($subScore, 'summary'),
        ];
    }

    



}