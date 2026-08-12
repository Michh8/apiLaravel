<?php

use App\Http\Controllers\Api\MenuItemController;
use Illuminate\Support\Facades\Route;

Route::get('menu-items/category/{category}', [MenuItemController::class, 'byCategory'])
    ->name('menu-items.by-category');

Route::apiResource('menu-items', MenuItemController::class)
    ->parameters(['menu-items' => 'menuItem']);
