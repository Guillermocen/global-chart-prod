<?php

namespace App\CustomTraits;

use Carbon\Carbon;

trait FormatoFecha
{
    public function createdAtToFormatedDate()
    {
        return $this->created_at?->format(env('GLOBAL_FLATPICKER_FORMAT_DATE'));
    }
    public function formatedDateToCreatedAt($date)
    {
        return Carbon::createFromFormat(env('GLOBAL_FLATPICKER_FORMAT_DATE'), $date);
    }
    public function formatedDateTimeToCreatedAt($date)
    {
        return Carbon::createFromFormat(env('GLOBAL_FLATPICKER_FORMAT_DATE_TIME'), $date);
    }
}
