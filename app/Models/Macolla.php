<?php

namespace App\Models;

use App\CustomTraits\FormatoFecha;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Wildside\Userstamps\Userstamps;

class Macolla extends Model
{
    use HasFactory;
    use Userstamps;
    use FormatoFecha;
    // use SoftDeletes;

    // protected $with = ['pozos'];

    protected $fillable = ['distrito_id', 'nombre', 'alias', 'cant_pozos', 'latitud', 'longitud'];

    public function distrito()
    {
        return $this->belongsTo(Distrito::class);
    }
    public function pozos()
    {
        return $this->hasMany(Pozo::class);
    }
    public function registroTaladros()
    {
        return $this->hasMany(RegistroTaladro::class);
    }
}
