<?php

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Route;

Route::prefix('ajax')->group(function() {

    Route::get('test', function() {
        return response()->json([
            'message' => 'ajax test success'
        ]);
    });

    Route::get('/gempa', function () {
    $data = Cache::remember('bmkg_autogempa', now()->addMinutes(2), function () {
        $response = Http::timeout(10)->get('https://data.bmkg.go.id/DataMKG/TEWS/autogempa.json');
        $response->throw();

        return $response->json();
    });

        return response()->json($data);
    });

});
