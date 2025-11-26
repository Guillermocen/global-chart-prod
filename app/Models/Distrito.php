<?php

namespace App\Models;

use App\CustomTraits\FormatoFecha;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Wildside\Userstamps\Userstamps;

class Distrito extends Model
{
    use HasFactory;
    use Userstamps;
    use FormatoFecha;

    // protected $with = ['macollas'];

    protected $fillable = ['division_id', 'nombre'];


    public function division()
    {
        return $this->belongsTo(Division::class);
    }
    public function macollas()
    {
        return $this->hasMany(Macolla::class);
    }
}
