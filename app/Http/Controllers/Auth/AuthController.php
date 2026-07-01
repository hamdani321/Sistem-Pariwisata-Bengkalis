<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\RegistrasiRequest;
use App\Mail\VerifikasiEmail;
use App\Models\UsersModel;
use App\Services\AuthService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;

class AuthController extends Controller
{
    private AuthService $authService;
    public function __construct(AuthService $authService)
    {
        $this->authService = $authService;
    }

    public function login()
    {
        return view("auth.login");
    }

    public function registrasi()
    {
        return view('auth.registrasi');
    }

    public function verifikasi_akun($id)
    {

        $user = UsersModel::find($id);

        if ($user) {
            $user->status = "Active";
            $user->save();
            return redirect('/login')->with('message', "Berhasil verifikasi akun!");
        }
        return redirect('/login')->with('failed', "Gagal verifikasi akun!");
    }
    public function register(RegistrasiRequest $request)
    {
        $dataRegistrasi = $request->validated();
        $dataRegistrasi['password'] = bcrypt($dataRegistrasi['password']);
        $dataRegistrasi['role_id'] = 2;
        $resultStoreRegistrasi = $this->authService->registrasi($dataRegistrasi);
        // return response()->json($resultStoreRegistrasi);
        if ($resultStoreRegistrasi) {

            Mail::to($resultStoreRegistrasi->email)->send(new VerifikasiEmail($resultStoreRegistrasi));

            return redirect('/login')->with("message", "Berhasil simpan data registrasi! silahkan verifikasi email anda melalui email yang sudah dikirimkan!");
        }
        return back()->with("message", "Gagal simpan data registrasi!");
    }

    public function auth(Request $request)
    {
        $credentials = $request->only(['email', 'password']);
        $resultLogin = $this->authService->login($credentials);
        if ($resultLogin['status'] == 200) {
            return redirect($resultLogin['path']);
        }
        return back()->with('error-message', $resultLogin['message']);
    }

    public function logout()
    {
        session()->flush();
        return redirect('/');
    }
}
