<?php

namespace App\Services;

use App\Repositories\WisataRepository;

class WisataService
{
    private WisataRepository $wisataRepository;
    public function __construct(WisataRepository $wisataRepository)
    {
        $this->wisataRepository = $wisataRepository;
    }
    public function tambahWisata($dataWisata)
    {
        $resultTambahWisata = $this->wisataRepository->tambahDataWisata($dataWisata);
        return $resultTambahWisata ? ["status" => 201, "message" => "Berhasil tambah data!", "path" => "/admin/data-wisata"] : ["status" => 403, "message" => "Gagal tambah data!", "path" => "/admin/data-wisata"];
    }
    public function tambah_komentar($dataKomentar)
    {
        return $this->wisataRepository->tambahKomentarWisata($dataKomentar);
    }
}
