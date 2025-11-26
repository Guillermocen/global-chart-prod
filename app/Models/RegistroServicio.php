<?php

namespace App\Models;

use Wildside\Userstamps\Userstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RegistroServicio extends Model
{
    use HasFactory;
    use Userstamps;

    protected $fillable = ['pozo_id', 'servicio_id', 'fecha_inicio', 'fecha_fin', 'observación'];

    protected $with = ['pozo', 'servicio'];

    protected $casts = [
        'fecha_inicio' => 'datetime:Y-m-d',
        'fecha_fin' => 'datetime:Y-m-d',
    ];

    public function pozo()
    {
        return $this->belongsTo(Pozo::class);
    }

    public function servicio()
    {
        return $this->belongsTo(Servicio::class);
    }

}
