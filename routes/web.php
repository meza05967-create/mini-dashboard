<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MetricaProduccionController;

Route::get('/', function () {
    return view('welcome'); // Pagina de bienvenida 
});

Route::get('/metricas', [MetricaProduccionController::class, 'index']);
// NUEVA RUTA TIPO API (JSON)
Route::get('/metricas-json', [MetricaProduccionController::class, 'api']);