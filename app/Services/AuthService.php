<?php

namespace App\Services;

use App\Repositories\AuthRepository;

class AuthService
{

    private AuthRepository $authRepository;
    public function __construct(AuthRepository $authRepository)
    {
        $this->authRepository = $authRepository;
    }
    public function login($credentials)
    {
        $user = $this->authRepository->getDataLogin($credentials);
        if ($user) {


            if ($user->status == "Suspend") {
                return ['status' => 403, "path" => "/login", 'message' => "Akun belum diverifikasi! silahkan verifikasi akun ini terlebih dahulu!"];
            }


            session(["id" => $user->id, "username" => $user->username, "email" => $user->email]);
            return $user->role_id == 1 ? ['status' => 200, "path" => "/admin/dashboard"] : ['status' => 200, "path" => "/"];
        }
        return ['status' => 404, "path" => '/login', 'message' => "Gagal login, user tidak ditemukan!"];
    }

    public function registrasi($dataRegistrasi)
    {
        return $this->authRepository->storeDataRegistrasi($dataRegistrasi);
    }
}
