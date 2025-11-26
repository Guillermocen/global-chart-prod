<?php

namespace App\Models;

use App\CustomTraits\Searcheable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Wildside\Userstamps\Userstamps;

class Division extends Model
{
    use HasFactory;
    use Userstamps;
    use Searcheable;

    // protected $with = ['distritos'];
    protected $table = 'divisiones';
    protected $fillable = ['nombre'];

    protected $searcheableFields = ['nombre'];

    public function distritos()
    {
        return $this->hasMany(Distrito::class);
    }
}
