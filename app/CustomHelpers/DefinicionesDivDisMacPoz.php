<?php

namespace App\CustomHelpers;

use Exception;
use App\Models\Pozo;
use App\Models\Macolla;
use App\Models\Distrito;
use App\Models\Division;
use Illuminate\Support\Collection;

class DefinicionesDivDisMacPoz
{
    private Collection $divisiones;
    private Collection $distritos;
    private Collection $macollas;
    private Collection $pozos;

    public function __construct()
    {
        $this->divisiones = Division::orderBy('nombre')->get();
        $this->distritos = Distrito::orderBy('nombre')->get();
        $this->macollas = Macolla::orderBy('nombre')->get();
        $this->pozos = Pozo::orderBy('nombre')->get();
    }

    public function getDivisiones(): Collection
    {
        return $this->divisiones;
    }

    public function getDistritosByDivision(int $division): Collection
    {
        return $this->distritos->filter(function ($distrito) use ($division) {
            return $distrito->division_id == $division;
        })->values();
    }

    public function getMacollasByDistrito(int $distrito): Collection
    {
        return $this->macollas->filter(function ($macolla) use ($distrito) {
            return $macolla->distrito_id == $distrito;
        })->values();
    }

    public function getPozosByMacolla(int $macolla): Collection
    {
        return $this->pozos->filter(function ($pozo) use ($macolla) {
            return $pozo->macolla_id == $macolla;
        })->values();
    }
}
