<?php

namespace App\Http\Controllers;

use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{

    public function index()
    {
        $posts = Post::where('published', 'yes')
            ->orderByDesc('published_at')
            ->get();

        // Berita utama (headline) = berita terbaru
        $headline = $posts->first();

        // Sisanya ditampilkan dalam grid
        $others = $posts->skip(1);

        return view('index', compact('posts', 'headline', 'others'));
    }

  
    public function create()
    {
        //
    }


    public function store(Request $request)
    {
        //
    }


    public function show(string $id)
    {
        $post = Post::findOrFail($id);

        // Rekomendasi berita lain (selain yang sedang dibuka)
        $others = Post::where('published', 'yes')
            ->where('id', '!=', $post->id)
            ->orderByDesc('published_at')
            ->take(4)
            ->get();

        return view('show', compact('post', 'others'));
    }

    public function edit(string $id)
    {
        //
    }


    public function update(Request $request, string $id)
    {
        //
    }


    public function destroy(string $id)
    {
        //
    }
}
