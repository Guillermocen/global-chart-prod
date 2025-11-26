<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class InicioController extends Controller
{

    public function __invoke(Request $request)
    {
        $posts = Post::orderBy('created_at','desc')->get();

        return view(
            $this->vistaPorIdioma($request->path()), 
            compact('posts')
        );
    }

    private function vistaPorIdioma(string $requestPath): string
    {
        return match($requestPath) {
            'home.es' => '1_es.1_inicio',
            'home' => '2_en.1_inicio',
            'home.ru' => '3_ru.1_inicio',
            'home.cn' => '4_cn.1_inicio'
        } ;
    }
}
