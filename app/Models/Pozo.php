<?php

namespace App\Models;

use App\CustomTraits\Searcheable;
use App\CustomTraits\FormatoFecha;
use Wildside\Userstamps\Userstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pozo extends Model
{
    use HasFactory;
    use Userstamps;
    // use Searcheable;
    use FormatoFecha;

    // use SoftDeletes;

    protected $fillable = ['nombre'];

    protected $searcheableFields = ['nombre'];

    public function macolla()
    {
        return $this->belongsTo(Macolla::class);
    }

    public function registroPozos()
    {
        return $this->hasMany(RegistroPozo::class);
    }
    public function registroServicios()
    {
        return $this->hasMany(RegistroServicio::class);
    }
    public function piezasPozos()
    {
        return $this->hasMany(PiezasPozo::class);
    }

    // public function planes()
    // {
    //     return $this->belongsToMany(Plan::class);
    // }
    public function plan()
    {
        return $this->belongsTo(Plan::class);
    }
}
