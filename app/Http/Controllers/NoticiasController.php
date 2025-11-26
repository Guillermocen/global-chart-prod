<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class NoticiasController extends Controller
{
    public function index(Request $request)
    {   
        $posts = Post::orderBy('created_at','desc')->get();
        $requestPath = $request->path() . '/';

        return view(
            $this->vistaPorIdioma($request->path()), 
            compact('posts','requestPath')
        );
    }

    public function show(string $slug, Request $request)
    {
        $post = Post::where('slug', $slug)->firstOrFail();

        return view(
            $this->vistaPorIdioma($request->path(), onlyFirstSegment: true),
            compact('post')
        );
    }

    private function vistaPorIdioma(string $requestPath, bool $onlyFirstSegment = false): string
    {
        if ($onlyFirstSegment) {
            $segmentPath = explode('/', $requestPath);

            return match($segmentPath[0]) {
                'news.es' => '1_es.noticias.show',
                'news' => '2_en.noticias.show',
                'news.ru' => '3_ru.noticias.show',
                'news.cn' => '4_cn.noticias.show'
            } ;
        } else {

            return match($requestPath) {
                'news.es' => '1_es.noticias.listar',
                'news' => '2_en.noticias.listar',
                'news.ru' => '3_ru.noticias.listar',
                'news.cn' => '4_cn.noticias.listar'
            } ;
        }
    }
}
