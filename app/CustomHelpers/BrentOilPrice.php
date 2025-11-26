<?php

namespace App\CustomHelpers;

use Exception;
use DOMDocument;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class BrentOilPrice
{
    public function getFromWebPageByClassName(?string $url = null, ?string $className = null): string
    {
        if (is_null($url)) {
            throw new Exception('La url es requerida');
        }
        if (is_null($className)) {
            throw new Exception('La clase es requerida');
        }

        $response = $this->getHttpResponse($url);

        // dd($response);
        $dom = new DOMDocument;
        @$dom->loadHTML($response->body());

        foreach ($dom->getElementsByTagName('div') as $element) {
            if ($element->getAttribute('class') == $className) {
                $brentPrice = $element->nodeValue;
            }
        }
        // dd($brentPrice);
        if (str_contains($brentPrice, '$')) {
            $brentPrice = str_replace('$', '', $brentPrice);
        }
        return $brentPrice;
    }

    public function checkIfLastSampleExpired(?string $sampleDate = null, int $interval = 15): bool
    {
        if (is_null($sampleDate)) {
            return true;
        }

        return Carbon::createFromFormat('Y-m-d H:i:s', $sampleDate)
            ->addMinutes($interval)
            ->lt(Carbon::now());
    }

    public function getHttpResponse(?string $url = null)
    {
        try {
            $response = Http::get($url);
        } catch (\Throwable $th) {
            $response = false;
        }

        return $response;
    }
}
