<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KomentarModel extends Model
{
    public $table = "komentar";
    protected $fillable = [
        'id',
        "user_id",
        "wisata_id",
        "komentar"
    ];

    public function wisata(): HasOne
    {
        return $this->hasOne(WisataModel::class, "id", "wisata_id");
    }

    public function user(): HasOne
    {
        return $this->hasOne(UsersModel::class, "id", "user_id");
    }
}
