<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Galery;


class Foto extends Model
{
    protected $fillable = [
        'galery_id',
        'file',
        'judul',
    ];

    //Relasi kebalikan
    public function galery()
    {
        return $this->belongsTo(Galery::class);
    }
}
