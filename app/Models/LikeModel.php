<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LikeModel extends Model
{
    public $table = "like";
    protected $fillable = [
        'id',
        "user_id",
        "wisata_id"
    ];
}
