<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Foto;
use App\Models\Post;

class Galery extends Model
{
    protected $fillable = [
        'post_id',
        'position',
        'status',
    ];

    //Relasi kebalikan
    public function post()
    {
        return $this->belongsTo(Post::class);
    }
    
    //Relasi ke tabel fotos 

    public function fotos()
    {
        return $this->hasMany(Foto::class);
    }
}
