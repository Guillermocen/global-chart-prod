<?php

namespace App\CustomHelpers;

use App\Models\Pozo;
use App\Models\Macolla;
use App\Models\Taladro;
use App\Models\Distrito;
use Illuminate\Support\Collection;

class GetDefinicionesDisMacPozTal
{

    public function __construct()
    {
    }

    public function getDistritosByDivision(int $divisionId): Collection
    {
        return Distrito::query()
            ->where('division_id', $divisionId)
            ->orderBy('nombre')
            ->get();
    }

    public function getMacollasByDistrito(int $distritoId): Collection
    {
        return Macolla::query()
            ->where('distrito_id', $distritoId)
            ->orderBy('nombre')
            ->get();
    }

    public function getPozosByMacolla(int $macollaId): Collection
    {
        return Pozo::query()
            ->where('macolla_id', $macollaId)
            ->orderBy('nombre')
            ->get();
    }

    public function getTaladrosByMacolla(int $macollaId): Collection
    {
        return Taladro::query()
            ->where('macolla_id', $macollaId)
            ->orderBy('nombre')
            ->get();
    }
}
