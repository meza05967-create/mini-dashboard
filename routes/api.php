<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\MetricaProduccionController;

Route::get('/metricas', [MetricaProduccionController::class, 'api']);
