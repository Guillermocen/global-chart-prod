<?php

namespace App\Models;

use App\CustomTraits\FormatoFecha;
use Wildside\Userstamps\Userstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RegistroPozo extends Model
{
    use HasFactory;
    use Userstamps;
    use FormatoFecha;

    protected $fillable = ['pozo_id', 'is_active', 'observacion', 'potencial_diario', 'potencial_acumulado'];

    protected $with = ['pozo'];

    protected $attributes = [
        'is_active' => true,
        'potencial_diario' => 0,
        'potencial_acumulado' => 0,
        'observacion' => ''
    ];
    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function pozo()
    {
        return $this->belongsTo(Pozo::class);
    }
}
