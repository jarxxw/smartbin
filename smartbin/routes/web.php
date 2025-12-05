<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TongController;
use Illuminate\Pagination\LengthAwarePaginator;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\InfoTempatsampahController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\PenggunaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContainerController;
use App\Http\Controllers\PenugasanController;

// Default halaman welcome → bisa kamu ganti ke dashboard
Route::get('/dashboard', [InfoTempatsampahController::class, 'index'])->name('dashboard');

// Halaman info tempat sampah dengan data dari database
Route::get('/info', [InfoTempatsampahController::class, 'info'])->name('info');


// Route::get('/penugasan', [PenugasanController::class, 'index']);
// Route::post('/penugasan', [PenugasanController::class, 'store'])->name('penugasans.store');


Route::get('/penugasan', [PenugasanController::class, 'index'])->name('penugasans.index');
Route::post('/penugasan', [PenugasanController::class, 'store'])->name('penugasans.store');

// ajax
Route::get('/get-pengguna/{id}', [PenugasanController::class, 'getPengguna']);
Route::get('/get-tong/{id_kecamatan}/{id_kelurahan}', [PenugasanController::class, 'getTong']);


// Login page
Route::get('/', function () {
    return view('auth.login');
});

Route::get('/get-kelurahan/{id}', function($id) {
    return \App\Models\Kelurahan::where('id_kecamatan', $id)->get();
});

//Route::get('/get-kelurahan/{id}', [PenggunaController::class, 'getKelurahan']);

Route::get('/tambah-tong', [AdminController::class, 'tambahTong'])->name('tambah.tong');
Route::post('/tambah-tong', [AdminController::class, 'storeTong'])->name('tambah.tong.post');
Route::get('/get-kelurahan/{id}', [AdminController::class, 'getKelurahan']);

//Route::get('/tambah-tong', [AdminController::class, 'tambahTong'])->name('tambah.tong');


Route::get('/logout', [AuthController::class, 'logout'])->name('logout');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

Route::get('/admin', [AdminController::class, 'index'])->name('admin');
Route::get('/admin/status-total', [AdminController::class, 'total'])->name('admin.total');
//Route::get('/infototal', [ContainerController::class, 'statusTotal'])->name('infototal');

// Halaman status (dinamis: Kosong, Berisi, Hampir Penuh, Penuh)
//Route::get('/status/{status}', [AdminController::class, 'status'])->name('status');
Route::get('/admin/status/{status}', [AdminController::class, 'status'])->name('admin.status');


Route::get('/data-tong', [AdminController::class, 'datatong'])->name('data.tong');

Route::get('/admin/edit-tong/{id}', [AdminController::class, 'editTong'])->name('edit.tong');
Route::put('/admin/update-tong/{id}', [AdminController::class, 'updateTong'])->name('update.tong');
Route::delete('/admin/delete-tong/{id}', [AdminController::class, 'deleteTong'])->name('delete.tong');

// Route::get('tambah-tong', function () {
//     return view('tambahtong_admin');
// })->name('tambah.tong');
// Route::post('tambah-tong', [AdminController::class, 'storeTong'])->name('tambah.tong.post');

Route::get('/pengguna', [PenggunaController::class, 'index'])->name('pengguna.index');
Route::get('/tambah-pengguna', [PenggunaController::class, 'create'])->name('pengguna.create');
Route::post('/tambah-pengguna', [PenggunaController::class, 'store'])->name('pengguna.store');
Route::get('/pengguna/edit/{id}', [PenggunaController::class, 'edit'])->name('pengguna.edit');
Route::put('/pengguna/update/{id}', [PenggunaController::class, 'update'])->name('pengguna.update');
Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy'])->name('pengguna.destroy');

Route::get('/penugasan', [AdminController::class, 'penugasan'])->name('penugasan');
Route::get('/get-pengguna-by-kecamatan/{id}', [AdminController::class, 'getPenggunaByKecamatan']);
Route::get('/get-tong-by-kecamatan/{id}', [AdminController::class, 'getTongByKecamatan']);
Route::post('/store-penugasan', [AdminController::class, 'storePenugasan'])->name('store.penugasan');
Route::delete('/penugasan/{id}', [PenugasanController::class, 'destroy'])->name('penugasans.destroy');
Route::resource('penugasans', PenugasanController::class);


Route::get('/infokosong', [InfoTempatsampahController::class, 'kosong'])->name('infokosong');
Route::get('/infoberisi', [InfoTempatsampahController::class, 'berisi'])->name('infoberisi');
Route::get('/infohampirpenuh', [InfoTempatsampahController::class, 'hampirPenuh'])->name('infohampirpenuh');
Route::get('/infopenuh', [InfoTempatsampahController::class, 'penuh'])->name('infopenuh');
Route::get('/infototal', [InfoTempatsampahController::class, 'total'])->name('infototal');



// Dashboard (tampilan user)
 
Route::get('/api/dashboard', [ContainerController::class, 'getDashboardData']);



Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
Route::post('/register', [AuthController::class, 'register']);
