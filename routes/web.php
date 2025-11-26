<?php

use App\Livewire;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Auth\LogoutController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/
// Route::get('/', Livewire\ManageLogin::class)
//     ->middleware(['guest'])
//     ->name('login');

Route::get('/login', Livewire\ManageLogin::class)
    ->middleware(['guest'])
    ->name('login');

Route::view('/', 'fullViewDashboard');

// Route::view('dashboard', 'dashboard')
//     ->middleware(['auth'])
//     ->name('dashboard');

Route::post('logout', LogoutController::class)
    ->middleware(['auth'])
    ->name('logout');

// Route::view('profile', 'profile')
//     ->middleware(['auth'])
//     ->name('profile');

// require __DIR__.'/auth.php';

// require __DIR__.'/estaticas.php';


//              ADMIN //

Route::middleware('auth')->group(function () {

    Route::middleware('role:Administrador')->group(function () {
        Route::get('usuarios', Livewire\ManageUsers::class)
            ->name('usuarios');
    });

    Route::middleware('role:Administrador|Operador')->group(function () {
        // Route::get('divisiones', Livewire\ManageDivisiones::class)
        //     ->name('divisiones');
        Route::get('distritos', Livewire\ManageDistritos::class)
            ->name('distritos');
        Route::get('macollas', Livewire\ManageMacollas::class)
            ->name('macollas');
        Route::get('pozos', Livewire\ManagePozos::class)
            ->name('pozos');
        Route::get('taladros', Livewire\ManageTaladros::class)
            ->name('taladros');
        Route::get('planes', Livewire\ManagePlanes::class)
            ->name('planes');

        Route::get('registro-pozos', Livewire\ManageRegistroPozos::class)
            ->name('registro-pozos');
        Route::get('registro-taladros', Livewire\ManageRegistroTaladros::class)
            ->name('registro-taladros');
        Route::get('registro-servicios', Livewire\ManageRegistroServicios::class)
            ->name('registro-servicios');
        Route::get('registro-piezas-pozos', Livewire\ManageRegistroPiezasPozos::class)
            ->name('registro-piezas-pozos');
    });

    Route::get('dashboard', Livewire\Dashboard::class)
        ->name('dashboard');


    ///// consultas

    Route::get('potencial-por-distritos', Livewire\Consultas\PotencialPorDistritos::class)
        ->name('potencial-por-distritos');

    Route::get('potencial-por-macollas', Livewire\Consultas\PotencialPorMacollas::class)
        ->name('potencial-por-macollas');

    Route::get('detalle-macolla/{macolla}/{date}', Livewire\Consultas\DetalleMacolla::class)
        ->name('detalle-macolla');

    Route::get('lista-taladros', Livewire\Consultas\ListaTaladros::class)
        ->name('lista-taladros');
    Route::get('lista-servicios', Livewire\Consultas\ListaServicios::class)
        ->name('lista-servicios');

    //// graficas
    Route::get('grafica-pozos-rehabilitados', Livewire\Graficas\GraficaPozosRehabilitados::class)
        ->name('grafica-pozos-rehabilitados');

    // Route::get('grafica-lista-pozos-inactivos', Livewire\Graficas\GraficaListaPozosInactivos::class)
    //     ->name('grafica-lista-pozos-inactivos');

    // Route::get('grafica-potencial', Livewire\Graficas\GraficaPotencial::class)
    //     ->name('grafica-potencial');

    Route::get('grafica-potencial-diario', Livewire\Graficas\GraficaPotencialDiario::class)
        ->name('grafica-potencial-diario');
    Route::get('grafica-potencial-acumulado', Livewire\Graficas\GraficaPotencialAcumulado::class)
        ->name('grafica-potencial-acumulado');

});

/////// full views url /////

Route::get('fullview-pozos-rehabilitados', Livewire\FullViews\GPozosRehabilitados::class)
    ->name('fullview-gpozos-rehabilitados');

Route::get('fullview-potencial-diario', Livewire\FullViews\GPotencialDiario::class)
    ->name('fullview-gpotencial-diario');

Route::get('fullview-potencial-acumulado', Livewire\FullViews\GPotencialAcumulado::class)
    ->name('fullview-gpotencial-acumulado');



////////   STORAGE LINK   ///////////////
/*  Route::get('/link', function() {
    $origen = './../global-v10lw/storage/app/public/';
    $shortcut = './../public_html/storage';
    symlink($origen, $shortcut);
    dd('sip link');
}); */

