<?php

namespace App\Models;

use App\CustomTraits\Searcheable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registro extends Model
{
    use HasFactory;
    use Searcheable;

    protected $with = ['user'];

    protected $fillable = [
        'user_id',
        
        'pozos_activos',
        'pozos_inactivos',
        'pozos_rehabilitados',

        'produccion_diaria',
        'produccion_acumulada',

    ];

    protected $searcheableFields = [
        'created_at'
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
