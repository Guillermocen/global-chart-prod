<?php

namespace App\Models;

use App\CustomTraits\FormatoFecha;
use Wildside\Userstamps\Userstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Plan extends Model
{
    use HasFactory;
    use Userstamps;
    use FormatoFecha;

    protected $table = 'planes';

    protected $fillable = [
        'nombre',
        'cant_pozos',
        'fecha_creacion',
        'esta_completado'
    ];

    protected $casts = [
        'esta_completado' => 'boolean',
        'fecha_creacion' => 'datetime:Y-m-d',
    ];

    protected $attributes = [
        'esta_completado' => false
    ];

    public function pozos()
    {
        return $this->hasMany(Pozo::class);
    }
}
