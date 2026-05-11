<?php

use Illuminate\Support\Facades\Route;

Route::get('/status', function () {
    return response()->json([
        'app' => config('app.name'),
        'status' => 'ok',
        'timestamp' => now()->toIso8601String(),
    ]);
});
