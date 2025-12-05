<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InfoTempatsampahController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContainerController;
use App\Http\Controllers\PenugasanController;
use App\Http\Controllers\WilayahController;

/*
|--------------------------------------------------------------------------
| ROUTES UTAMA
|--------------------------------------------------------------------------
*/

// Dashboard utama
Route::get('/dashboard', [InfoTempatsampahController::class, 'index'])->name('dashboard');

// Halaman Info Tempat Sampah
Route::get('/info', [InfoTempatsampahController::class, 'info'])->name('info');

// ====================== DATA TONG ======================
Route::get('/data-tong', [AdminController::class, 'datatong'])->name('data.tong');
Route::get('/tambah-tong', [AdminController::class, 'tambahTong'])->name('tambah.tong');
Route::post('/tambah-tong', [AdminController::class, 'storeTong'])->name('tambah.tong.post');

// ✅ AJAX: ambil kelurahan berdasarkan kecamatan
Route::get('/get-kelurahan/{id_kecamatan}', [AdminController::class, 'getKelurahan'])->name('get.kelurahan');

// ✅ AJAX: filter data tong
Route::get('/filter-tong', [AdminController::class, 'filterTong'])->name('filter.tong');

// Edit / Hapus Data Tong
Route::get('/admin/edit-tong/{id}', [AdminController::class, 'editTong'])->name('edit.tong');
Route::put('/admin/update-tong/{id}', [AdminController::class, 'updateTong'])->name('update.tong');
Route::delete('/admin/delete-tong/{id}', [AdminController::class, 'deleteTong'])->name('delete.tong');

// ====================== LOGIN / AUTH ======================
Route::get('/', [AuthController::class, 'showLogin'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ====================== ADMIN DASHBOARD ======================
Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::get('/admin/status/{status}', [AdminController::class, 'status'])->name('admin.status');
Route::get('/admin/status-total', [AdminController::class, 'total'])->name('admin.total');

// ====================== PENGGUNA ======================
Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
Route::get('/tambah-pengguna', [PenggunaController::class, 'create'])->name('pengguna.create');
Route::post('/tambah-pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
Route::get('/pengguna/edit/{id}', [PenggunaController::class, 'edit'])->name('pengguna.edit');
Route::put('/pengguna/update/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');

Route::get('/get-pengguna/{id}', [PenugasanController::class, 'getPengguna']);
Route::get('/get-tong/{id_kecamatan}/{id_kelurahan}', [PenugasanController::class, 'getTong']);

//penugasan




// ====================== PENUGASAN ======================
Route::get('/penugasan', [PenugasanController::class, 'index'])->name('penugasans.index');
Route::post('/penugasan', [PenugasanController::class, 'store'])->name('penugasans.store');
Route::delete('/penugasan/{id}', [PenugasanController::class, 'destroy'])->name('penugasans.destroy');

// ====================== WILAYAH ======================
Route::get('/wilayah', [WilayahController::class, 'index'])->name('wilayah');
Route::post('/wilayah', [WilayahController::class, 'store'])->name('wilayah.store');
Route::post('/tambah-kelurahan', [WilayahController::class, 'tambahKelurahan'])->name('wilayah.tambahKelurahan');
Route::delete('/wilayah/hapus-kelurahan/{id}', [WilayahController::class, 'hapusKelurahan'])->name('wilayah.hapusKelurahan');
Route::delete('/wilayah/hapus-kecamatan/{id}', [WilayahController::class, 'hapusKecamatan'])->name('wilayah.hapusKecamatan');

// ====================== INFO KETINGGIAN SAMPAH ======================
Route::get('/infokosong', [InfoTempatsampahController::class, 'kosong'])->name('infokosong');
Route::get('/infoberisi', [InfoTempatsampahController::class, 'berisi'])->name('infoberisi');
Route::get('/infohampirpenuh', [InfoTempatsampahController::class, 'hampirPenuh'])->name('infohampirpenuh');
Route::get('/infopenuh', [InfoTempatsampahController::class, 'penuh'])->name('infopenuh');
Route::get('/infototal', [InfoTempatsampahController::class, 'total'])->name('infototal');

// API dashboard
Route::get('/api/dashboard', [ContainerController::class, 'getDashboardData']);
