<?php

namespace App\Models;

use App\CustomTraits\FormatoFecha;
use Wildside\Userstamps\Userstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class RegistroTaladro extends Model
{
    use HasFactory;
    use Userstamps;
    use FormatoFecha;

    protected $fillable = ['macolla_id', 'taladro_id', 'nombre', 'is_active', 'observacion'];

    protected $with = ['taladro'];

    protected $attributes = [
        'is_active' => true,
    ];

    public function taladro()
    {
        return $this->belongsTo(Taladro::class);
    }

    public function macolla()
    {
        return $this->belongsTo(Macolla::class);
    }
}
