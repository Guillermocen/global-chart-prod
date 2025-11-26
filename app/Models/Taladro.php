<?php

namespace App\Models;

use App\CustomTraits\Searcheable;
use App\CustomTraits\FormatoFecha;
use Wildside\Userstamps\Userstamps;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Taladro extends Model
{
    use HasFactory;
    use Userstamps;
    use FormatoFecha;

    // use Searcheable;
    // use SoftDeletes;

    protected $fillable = ['nombre'];

    protected $searcheableFields = ['nombre'];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registroTaladros()
    {
        return $this->hasMany(RegistroTaladro::class);
    }
}
