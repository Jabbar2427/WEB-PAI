<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    //Mendaftarkan kolom yang boleh di isi
    protected $fillable = [
        'judul',
    ];
    //Relasi ke tabel post
    public function posts()
    {
        return $this->hasMany(Post::class);
    }
}
