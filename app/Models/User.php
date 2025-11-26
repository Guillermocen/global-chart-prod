<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use App\CustomTraits\Searcheable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Wildside\Userstamps\Userstamps;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;
    use SoftDeletes;
    use HasRoles;
    use Userstamps;
    use Searcheable;

    const ROLE_USUARIO = 1;
    const ROLE_CONSULTOR = 2;
    const ROLE_OPERADOR = 3;
    const ROLE_ADMIN = 4;

    protected $with = ['roles', 'gerencia'];
    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'gerencia_id',

        'nombre1',
        // 'nombre2',
        // 'apellido1',
        // 'apellido2',
        // 'cedula',

        'usuario',
        // 'email',

        'foto'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        // 'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        // 'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    protected $searcheableFields = [
        'nombre1',
        // 'apellido1',
        // 'apellido2',
        // 'cedula',
        'usuario',
    ];

    protected function usuario(): Attribute
    {
        return Attribute::make(
            get: fn($value) => strtoupper($value),
            // set: fn ($value) => strtoupper($value),
        );
    }

    public function registros()
    {
        return $this->hasMany(Registro::class);
    }

    public function gerencia()
    {
        return $this->belongsTo(Gerencia::class);
    }

    public function fullName()
    {
        return $this->usuario;
        // $this->nombre1 . ' ' .
        // substr($this->nombre2, 0, 1) . '. ' .
        // $this->apellido1 . ' ' .
        // substr($this->apellido2, 0, 1) . '.';

    }

    public function fotoUrl()
    {
        return is_null($this->foto)
            ? asset('images/default-user-photo.jpg')
            : asset('storage/' . $this->foto)
        ;
    }
}
