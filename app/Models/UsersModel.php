<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class UsersModel extends Authenticatable
{
    use HasFactory, Notifiable;

    public $table = "users";
    protected $fillable = [
        'id',
        'role_id',
        "username",
        "email",
        "password",
        "status",
        "created_at",
        "updated_at"
    ];
}
