<?php

use App\Http\Controllers\Admin\BeritaController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UsersController;
use App\Http\Controllers\WisataController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Middleware\AuthMiddleware;
use App\Models\WisataModel;
use Illuminate\Support\Facades\Route;

Route::get('/', [WisataController::class, 'index']);
Route::get('/kategori', [WisataController::class, 'kategori']);
Route::get('/moto-pelayanan', [WisataController::class, 'moto_pelayanan']);
Route::get('/struktur-organisasi', [WisataController::class, 'struktur_organisasi']);
Route::get('/visi-misi', [WisataController::class, 'visi_misi']);
Route::get('/detail/{id}', [WisataController::class, "detail_wisata"]);
Route::get('/populer', [WisataController::class, "populer"]);
Route::get('/berita/{slug}', [BeritaController::class, "detail_berita"]);
// Route::get('/wisata', [WisataController::class, "wisata"]);
Route::get('/wisata/search/{search?}', [WisataController::class, "search_wisata"]);

Route::get('/wisata/{kategori}', [WisataController::class, "kategori_wisata"]);

Route::get('/admin/dashboard', [DashboardController::class, "dashboard"]);
Route::get('/admin/wisata', [WisataController::class, "data_wisata"]);

Route::get('/admin/data-wisata/kategori/{kategori}', [WisataController::class, "data_wisata_kategori"]);

Route::get("/admin/form-tambah-wisata", [WisataController::class, 'form_tambah_wisata'])->name("admin-form-tambah-wisata");

Route::get("/admin/form-tambah-wisata/{kategori}", [WisataController::class, 'form_tambah_wisata_kategori']);


Route::post("/admin/tambah-wisata", [WisataController::class, "tambah_wisata"])->name("admin.tambah-wisata");
Route::get('/admin/data-users', [UsersController::class, "index"]);

Route::get('/admin/data-wisata/detail/{wisataId}', [WisataController::class, "admin_detail_wisata"]);
Route::get('/admin/data-wisata/komentar/generate/{wisatId}', [WisataController::class, "generate_komentar"]);
Route::post('/admin/data-wisata/edit', [WisataController::class, "edit_wisata"]);
Route::get('/admin/data-wisata/edit/{wisataId}', [WisataController::class, "form_edit_wisata"]);
Route::get('/admin/data-wisata/hapus/{wisataId}', [WisataController::class, 'delete_wisata']);
Route::get('/admin/wisata/generate-all-komentar', [WisataController::class, "generate_all_komentar"]);
Route::get('/admin/wisata/generate-all-komentar/{kategori}', [WisataController::class, 'generate_all_komentar_kategori']);

Route::get('/admin/berita', [BeritaController::class, "index"]);
Route::get('/admin/berita/tambah', [BeritaController::class, "form_tambah_berita"]);
Route::post('/admin/berita/tambah', [BeritaController::class, "tambah_berita"]);
Route::post('/admin/berita/edit', [BeritaController::class, "edit_berita"]);
Route::get('/admin/berita/edit/{beritaId}', [BeritaController::class, 'form_edit_berita']);
Route::get('/admin/berita/delete/{beritaId}', [BeritaController::class, 'delete_berita']);

Route::post('/user/tambah-komentar-wisata', [WisataController::class, "tambah_komentar_wisata"])->name("wisata.tambah-komentar")->middleware(AuthMiddleware::class);
Route::get("/like/{wisataId}", [WisataController::class, "like"])->middleware(AuthMiddleware::class);

Route::get('/login', [AuthController::class, "login"]);
Route::get('/auth/verifikasi/{id}', [AuthController::class, 'verifikasi_akun']);
Route::get('/registrasi', [AuthController::class, "registrasi"]);
Route::post("/register", [AuthController::class, "register"])->name("auth.register");
Route::post('/auth', [AuthController::class, "auth"])->name('auth.login');
Route::get('/logout', [AuthController::class, "logout"])->name("auth.logout");
