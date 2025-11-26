<?php

namespace App\CustomTraits;

use Exception;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\Builder;

trait Searcheable
{
    public function scopeSearch(Builder $builder, string $searchString = '')
    {
        if (!$this->searcheableFields) {
            throw new Exception('Debe definir la propiedad searchebleFields en el modelo');
        }

        foreach ($this->searcheableFields as $field) {
            if (str_contains($field, '.')) {
                $relation = Str::beforeLast($field, '.');
                $column = Str::afterLast($field, '.');

                $builder->orWhereRelation($relation, $column, $this->operatorByDBCOnnection(), '%' . $searchString . '%');
            }

            $builder->orWhere($field, $this->operatorByDBCOnnection(), '%' . $searchString . '%');
        }

        return $builder;
    }

    protected function operatorByDBConnection(): string
    {
        return (env('DB_CONNECTION') == 'pgsql')
            ? 'ilike'
            : 'like'
        ;
    }
}
