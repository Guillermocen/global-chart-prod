<?php

namespace App\Http\Middleware;

use Closure;
use DOMDocument;
use App\Models\PrecioBrent;
use Illuminate\Http\Request;
use App\CustomHelpers\BrentOilPrice;
use Illuminate\Support\Facades\Http;
use Symfony\Component\HttpFoundation\Response;

class CheckBrentOilPriceByDate
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {

        $brentOilPrice = new BrentOilPrice;
        $checkIfLastSampleExpired = $brentOilPrice->checkIfLastSampleExpired(session('precioBrent["sampleDate"]'));

        if (is_null(session('precioBrent["sampleDate"]')) || $checkIfLastSampleExpired) {
            $brentPrice = $brentOilPrice->getFromWebPageByClassName(
                url:'https://www.google.com/finance/quote/BZW00:NYMEX?sa=X&ved=2ahUKEwiq9OrgofyFAxW1lIQIHbvyBPEQ3ecFegQIFRAX',
                className: 'YMlKec fxKbKc'
            );

            $Brent = PrecioBrent::updateOrCreate(
                ['id' => 1],
                ['valor' => $brentPrice, 
                    'updated_at' => session('precioBrent["sampleDate"]')
                ]
            );

            session()->put('brentSampleDate', $Brent->updated_at);
            session()->put('brentPrice', $Brent->valor);

            // dd(session()->all());

                // $response = null;
                // system("ping -c 1 google.com", $response);
                // if($response == 0)
                // {
                //     // this means you are connected
                // }
        }
        return $next($request);
    }
}
