<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Servicio extends Model
{
    use HasFactory;

    protected $fillable = ['nombre'];

    public function registroServicios()
    {
        return $this->hasMany(RegistroServicio::class);
    }
}
