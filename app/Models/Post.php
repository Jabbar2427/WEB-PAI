<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Post extends Model
{
    protected $fillable = [
        'judul',
        'slug',
        'kategori_id',
        'isi',
        'user_id',
        'status'
    ];

    //Relasi kebalikan
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    //Relasi kebalikan
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    //Relasi ke tabel galeries

    public function galeries()
    {
        return $this->hasMany(Galery::class);
    }
}
