<?php

namespace App\Repositories;

use App\Models\KomentarModel;
use App\Models\UsersModel;
use App\Models\WisataModel;
use Illuminate\Support\Facades\Auth;

class WisataRepository
{
    public function tambahDataWisata($dataWisata)
    {
        return WisataModel::create($dataWisata);
    }

    public function tambahKomentarWisata($dataKomentar)
    {
        return KomentarModel::create($dataKomentar);
    }
}
