<?php

use App\Http\Controllers\Api\PriceController;
use Illuminate\Support\Facades\Route;

Route::post('/calculate', [PriceController::class, 'calculate']);
