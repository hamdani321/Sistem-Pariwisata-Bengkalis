<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class WisataModel extends Model
{
    public $table = "wisata";
    protected $fillable = [
        'id',
        "nama",
        "lokasi",
        "deskripsi",
        "kategori",
        "latitude",
        "longitude",
        "link_google_map",
        'created_at',
        "updated_at"
    ];

    public function komentar(): HasMany
    {
        return $this->hasMany(KomentarModel::class, "wisata_id", "id");
    }

    public function like(): HasMany
    {
        return $this->hasMany(LikeModel::class, "wisata_id", "id");
    }

    public function foto_wisata(): HasMany
    {
        return $this->hasMany(FotoWisataModel::class, "wisata_id", "id");
    }
}
