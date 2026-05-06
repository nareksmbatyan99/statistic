<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::get('/data', function () {
    return \App\Models\Joke::all();
});

Route::post('/track', function (Request $request) {
    $ip = $request->input('ip');
    $city = $request->input('city');
    $device = $request->input('device') ?? $request->header('User-Agent');

    if (!$ip || $ip === 'Unknown') {
        $ip = $request->ip();
    }

    if (!$city || $city === 'Unknown') {
        // Simple external API call to resolve city (ip-api.com allows 45 req/min without API key)
        if ($ip && $ip !== '127.0.0.1' && $ip !== '::1') {
            try {
                $response = \Illuminate\Support\Facades\Http::timeout(3)->get("http://ip-api.com/json/{$ip}");
                if ($response->successful() && $response->json('status') === 'success') {
                    $city = $response->json('city');
                }
            } catch (\Exception $e) {
                $city = 'Unknown';
            }
        } else {
            $city = 'Localhost';
        }
    }

    \App\Models\Visit::create([
        'ip_address' => $ip,
        'city' => $city,
        'device' => substr($device, 0, 255), // limit length
    ]);

    return response()->json(['status' => 'success']);
});
