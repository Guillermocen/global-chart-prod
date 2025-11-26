<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AcercaController;
use App\Http\Controllers\InicioController;
use App\Http\Controllers\ContactoController;
use App\Http\Controllers\NoticiasController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
|
*/

//                     INDEX                    //
Route::view('/','0_index.index');

//                SITEMAP                    //
// Route::view('/sitemap.xml','sitemap');
Route::get('/sitemap.xml', function() {
    return response()->view('sitemap')
        ->header('Content-Type', 'text/xml');
});

//                     INICIO               //
Route::get('/home.es', InicioController::class);
Route::get('/home', InicioController::class);
Route::get('/home.ru', InicioController::class);
Route::get('/home.cn', InicioController::class);   


//                     ACERCA DE                      //
// Route::view('/about-global.es','1_es.2_acercaDe');
// Route::view('/about-global','2_en.2_acercaDe');
// Route::view('/about-global.ru','3_ru.2_acercaDe');
// Route::view('/about-global.cn','4_cn.2_acercaDe');

Route::get('/about-global.es', [AcercaController::class, 'index']);
Route::get('/about-global', [AcercaController::class, 'index']);
Route::get('/about-global.ru', [AcercaController::class, 'index']);
Route::get('/about-global.cn', [AcercaController::class, 'index']);

Route::get('/about-global.es/{manager}', [AcercaController::class, 'show']);
Route::get('/about-global/{manager}', [AcercaController::class, 'show']);
Route::get('/about-global.ru/{manager}', [AcercaController::class, 'show']);
Route::get('/about-global.cn/{manager}', [AcercaController::class, 'show']);


// ////// /////////////////// SERVICIOS ////////////////////  //



    //                     INGENIERIA                            //
    Route::view('/services/engineering.es','1_es.servicios.3-1_ingenieria');
    Route::view('/services/engineering','2_en.servicios.3-1_ingenieria');
    Route::view('/services/engineering.ru','3_ru.servicios.3-1_ingenieria');
    Route::view('/services/engineering.cn','4_cn.servicios.3-1_ingenieria');


    //                     PROCURA                            //
    Route::view('/services/procurement.es','1_es.servicios.3-2_procura');
    Route::view('/services/procurement','2_en.servicios.3-2_procura');
    Route::view('/services/procurement.ru','3_ru.servicios.3-2_procura');
    Route::view('/services/procurement.cn','4_cn.servicios.3-2_procura');


    //                     CONSTRUCCION                            //
    Route::view('/services/construction.es','1_es.servicios.3-3_construccion');
    Route::view('/services/construction','2_en.servicios.3-3_construccion');
    Route::view('/services/construction.ru','3_ru.servicios.3-3_construccion');
    Route::view('/services/construction.cn','4_cn.servicios.3-3_construccion');


    //                     MANTENIMIENTO                            //
    Route::view('/services/maintenance.es','1_es.servicios.3-4_mantenimiento');
    Route::view('/services/maintenance','2_en.servicios.3-4_mantenimiento');
    Route::view('/services/maintenance.ru','3_ru.servicios.3-4_mantenimiento');
    Route::view('/services/maintenance.cn','4_cn.servicios.3-4_mantenimiento');


    //                     CONSULTORIA                            //
    Route::view('/services/consultancy.es','1_es.servicios.3-5_consultoria');
    Route::view('/services/consultancy','2_en.servicios.3-5_consultoria');
    Route::view('/services/consultancy.ru','3_ru.servicios.3-5_consultoria');
    Route::view('/services/consultancy.cn','4_cn.servicios.3-5_consultoria');


    //                     SEGURIDAD INDUSTRIAL                            //
    Route::view('/services/industrial-security.es','1_es.servicios.3-6_seguridad_industrial');
    Route::view('/services/industrial-security','2_en.servicios.3-6_seguridad_industrial');
    Route::view('/services/industrial-security.ru','3_ru.servicios.3-6_seguridad_industrial');
    Route::view('/services/industrial-security.cn','4_cn.servicios.3-6_seguridad_industrial');


    //                     LOGISTICA                            //
    Route::view('/services/logistics.es','1_es.servicios.3-7_logistica');
    Route::view('/services/logistics','2_en.servicios.3-7_logistica');
    Route::view('/services/logistics.ru','3_ru.servicios.3-7_logistica');
    Route::view('/services/logistics.cn','4_cn.servicios.3-7_logistica');


    //                     A TALADROS Y POZOS                           //
    Route::view('/services/to-drills-and-wells.es','1_es.servicios.3-8_a_taladros_pozos');
    Route::view('/services/to-drills-and-wells','2_en.servicios.3-8_a_taladros_pozos');
    Route::view('/services/to-drills-and-wells.ru','3_ru.servicios.3-8_a_taladros_pozos');
    Route::view('/services/to-drills-and-wells.cn','4_cn.servicios.3-8_a_taladros_pozos');


    //                     ESTUDIOS ESPECIALIZADOS                           //
    Route::view('/services/specialized-studies.es','1_es.servicios.3-9_estudios_especializados');
    Route::view('/services/specialized-studies','2_en.servicios.3-9_estudios_especializados');
    Route::view('/services/specialized-studies.ru','3_ru.servicios.3-9_estudios_especializados');
    Route::view('/services/specialized-studies.cn','4_cn.servicios.3-9_estudios_especializados');


    //                     PROYECTOS                      //
    Route::view('/projects.es','1_es.4_proyectos');
    Route::view('/projects','2_en.4_proyectos');
    Route::view('/projects.ru','3_ru.4_proyectos');
    Route::view('/projects.cn','4_cn.4_proyectos');


    //                     NOTICIAS                      //
    Route::get('/news.es', [NoticiasController::class, 'index']);
    Route::get('/news', [NoticiasController::class, 'index']);
    Route::get('/news.ru', [NoticiasController::class, 'index']);
    Route::get('/news.cn', [NoticiasController::class, 'index']);

    Route::get('/news.es/{slug}', [NoticiasController::class, 'show']);
    Route::get('/news/{slug}', [NoticiasController::class, 'show']);
    Route::get('/news.ru/{slug}', [NoticiasController::class, 'show']);
    Route::get('/news.cn/{slug}', [NoticiasController::class, 'show']);


    //                   CONTACTO                      //
    Route::view('/contact.es','1_es.5_contacto');
    Route::view('/contact','2_en.5_contacto');
    Route::view('/contact.ru','3_ru.5_contacto');
    Route::view('/contact.cn','4_cn.5_contacto');


    //                     REGISTRO EMPRESA                   //
    Route::view('/company-register.es','1_es.6_registro_empresa');
    Route::view('/company-register','2_en.6_registro_empresa');
    Route::view('/company-register.ru','3_ru.6_registro_empresa');
    Route::view('/company-register.cn','4_cn.6_registro_empresa');

    Route::post('/contact.es', ContactoController::class);
    Route::post('/contact', ContactoController::class);
    Route::post('/contact.ru', ContactoController::class);
    Route::post('/contact.cn', ContactoController::class);

    Route::post('/company-register.es', ContactoController::class);
    Route::post('/company-register', ContactoController::class);
    Route::post('/company-register.ru', ContactoController::class);
    Route::post('/company-register.cn', ContactoController::class);