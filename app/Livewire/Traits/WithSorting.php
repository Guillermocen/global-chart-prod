<?php

namespace App\Livewire\Traits;

trait WithSorting
{
    public string $sortField = 'id';
    public string $sortDirection = 'desc';

    public function sortBy(string $field): void
    {
        if ($this->sortField != $field) {
            $this->sortDirection = 'asc';
            $this->sortAsc = true;
        }

        $this->sortDirection = (($this->sortField == $field) && ($this->sortDirection == 'asc'))
            ? 'desc'
            : 'asc'
        ;

        $this->sortField = $field;
    }
}