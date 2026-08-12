<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'La Buena Mesa API',
        'status' => 'available',
        'documentation' => '/api/menu-items',
    ]);
});
