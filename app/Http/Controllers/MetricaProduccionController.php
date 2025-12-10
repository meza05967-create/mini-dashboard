<?php


namespace App\Http\Controllers;

use App\Models\MetricaProduccion;

class MetricaProduccionController extends Controller
{
    public function index()
    {
        // Obtener todos los registros de la tabla
        $datos = MetricaProduccion::all();

        // Enviar a la vista metricas.blade.php
        return view('metricas', compact('datos'));
    }

    public function api()
    { //EndPoint api para obtener los datos en formato JSON 
        return MetricaProduccion::all();
    }
}
