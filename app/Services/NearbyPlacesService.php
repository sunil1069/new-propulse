<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use App\Models\Property;

class NearbyPlacesService
{
    public function getNearby(Property $property, string $type, int $radius = 1500): array
    {
        if (!$property->latitude || !$property->longitude) {
            return [];
        }

        $response = Http::get(
            'https://maps.googleapis.com/maps/api/place/nearbysearch/json',
            [
                'location' => $property->latitude . ',' . $property->longitude,
                'radius'   => $radius,
                'type'     => $type, // school | hospital
                'key'      => config('services.google.key'),
            ]
        );

        if ($response->failed()) {
            return [];
        }

        return collect($response->json('results', []))
            ->take(5)
            ->map(fn ($place) => [
                'name'    => $place['name'] ?? '',
                'rating'  => $place['rating'] ?? null,
                'open'    => $place['opening_hours']['open_now'] ?? null,
                'lat'     => $place['geometry']['location']['lat'] ?? null,
                'lng'     => $place['geometry']['location']['lng'] ?? null,
            ])
            ->toArray();
    }
}