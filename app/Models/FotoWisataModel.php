<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FotoWisataModel extends Model
{
    public $table = "foto_wisata";
    protected $fillable = ['id', "wisata_id", "path", "created_at", "updated_at"];
}
