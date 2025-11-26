<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PiezasPozo extends Model
{
    use HasFactory;

    const PIEZAS = ['Bomba', 'Cabezal', 'Variador'];
    const BOMBA = 'Bomba';
    const CABEZAL = 'Cabezal';
    const VARIADOR = 'Variador';

    protected $fillable = [
        'tipo_pieza',
        'marca',
        'modelo',
        'serial',
        'condicion',
        'proveedor',
        'potencia',
        'caudal',
        'fecha_instalacion',
        'fecha_averia'
    ];

    protected $with = ['pozo'];

    protected $casts = [
        'fecha_instalacion' => 'datetime:Y-m-d',
        'fecha_averia' => 'datetime:Y-m-d',
    ];

    protected $attributes = [
        'tipo_pieza' => null,
        'marca' => null,
        'modelo' => null,
        'serial' => null,
        'condicion' => null,
        'proveedor' => null,

        'potencia' => null,
        'caudal' => null,

        'fecha_instalacion' => null,
        'fecha_averia' => null,
    ];

    public function pozo()
    {
        return $this->belongsTo(Pozo::class);
    }
}
