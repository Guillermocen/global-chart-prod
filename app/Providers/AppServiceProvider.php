<?php

namespace App\Providers;

use Carbon\Carbon;
use Livewire\Livewire;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Livewire::setUpdateRoute(function ($handle) {
            return Route::post(env('LIVEWIRE_ENDPOINT_SEGMENT_APP_URL', '.') . '/livewire/update', $handle);
        });

        if (env('APP_DEBUG')) {
            $assetUrl = '/livewire/livewire.js';
        } else {
            $assetUrl = '/livewire/livewire.min.js';
        }

        Livewire::setScriptRoute(function ($handle) use ($assetUrl) {
            return Route::get(url($assetUrl), $handle);
        });


        // Livewire::setScriptRoute(function ($handle) {
        //     return Route::get(str_replace("public/", "", url('/vendor/livewire/livewire.js')), $handle);
        // });
        // Livewire::setScriptRoute(function ($handle) {
        //     return \Route::get('/vendor/livewire/livewire.js', $handle);
        // });
    }
}
