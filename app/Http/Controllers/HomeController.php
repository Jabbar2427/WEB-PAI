<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Models\Galery; 

class HomeController 
{
    public function beranda(){
    $posts = Post::where('status', 'published')
    ->with(['kategori', 'user', 'galeries.fotos'])
    ->latest()
    ->take(6)
    ->get();




    $galeries = Galery::whereHas('fotos')
    ->with(['fotos', 'post.user', 'post.kategori'])
    ->latest()
    ->take(5)
    ->get();

    $petaSekolah = Galery::whereHas('post.kategori', function ($query) {
        $query->where('judul', 'Peta Sekolah');
    })->with(['fotos', 'post'])->latest()->first();

    return view('beranda', compact('posts', 'galeries', 'petaSekolah'));
    
    }

    public function show(Post $post)
    {
        if ($post->status !== 'published') {
            abort(404);
        }

        $post->load(['kategori', 'user', 'galeries.fotos']);

        $allPhotos = collect();

        foreach ($post->galeries as $galery) {
            $allPhotos = $allPhotos->merge($galery->fotos);
        }
    

    $heroImage = $allPhotos->first()?->file;

    $relatedPosts = Post::where('status', 'published')
    ->where('id', '!=', $post->id)
    ->whereHas('kategori', function ($query){
        $query->where('judul', '!=', 'Peta Sekolah');
    })
    ->when($post->kategori_id, function ($query) use ($post){
        $query->where('kategori_id', $post->kategori_id);
    })
    ->with(['kategori', 'user', 'galeries.fotos'])
    ->latest()
    ->take(3)
    ->get();

    return view('post-detail', compact('post', 'allPhotos', 'heroImage', 'relatedPosts'));
}
}