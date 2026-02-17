<?php
use Illuminate\Support\Facades\Http;

function getLatLngFromAddress($address)
{
    $apiKey = env('GOOGLE_MAPS_API_KEY'); // apna key .env me rakho
    $address = urlencode($address);
    $url = "https://maps.googleapis.com/maps/api/geocode/json?address={$address}&key={$apiKey}";

    try {
        $response = Http::get($url)->json();

        if(!empty($response['results'][0]['geometry']['location'])) {
            return [
                'lat' => $response['results'][0]['geometry']['location']['lat'],
                'lng' => $response['results'][0]['geometry']['location']['lng'],
            ];
        }
    } catch (\Exception $e) {
        return null;
    }

    return null;
}
