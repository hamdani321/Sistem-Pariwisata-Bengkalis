<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeritaModel extends Model
{

    public $table = "berita";
    protected $fillable = [
        'id',
        "slug",
        "thumbnail",
        "judul",
        "deskripsi",
        "lokasi",
        'created_at',
        'updated_at'
    ];
}
