<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MetricaProduccion extends Model
{
    use HasFactory;

    // Nombre de la tabla en la base de datos
    protected $table = 'metricas_produccion';

    // Campos que se pueden asignar en masa (mass assignment)
    protected $fillable = [
        'fecha',
        'piezas_producidas',
        'piezas_defectuosas',
        'tiempo_operacion',
        'scrap',
        'eficiencia',
    ];

    // Si tu tabla NO usa created_at / updated_at, podríamos desactivar timestamps:
    public $timestamps = false;
}
