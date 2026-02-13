<?php

use App\Http\Controllers\AdminController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\auth\LoginController;
use App\Http\Controllers\JadwalController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\SkriningController;
use App\Http\Controllers\KonsultasiController;
use App\Http\Controllers\PembimbingController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider and all of them will
| be assigned to the "web" middleware group. Make something great!
|
*/

Route::get('/', function () {
    return view('welcome');
})->name('welcome');

Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', [LoginController::class, 'login']);

Route::get('/register', [LoginController::class, 'show'])->name('register');
Route::post('/register', [LoginController::class, 'store'])->name('register');

Route::post('/', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/index', function () {
    return view('dashboard.index');
});

Route::get('/petunjukkonsultasionline', function () {
    return view('panduankonsultasi');
});

Route::get('/petunjukskrining', function () {
    return view('panduanskrining');
});

Route::get('/lihatprofil', function () {
    return view('profilpembimbing');
});


Route::middleware(['auth'])->group(function () {
    Route::get('/index', function () {
        return view('dashboard.index');
    });
    Route::get('/jadwal', [JadwalController::class, 'index']);
    Route::get('/profil', [UserController::class, 'index'])->name('index');
    Route::get('/skrining', [SkriningController::class, 'index'])->name('skrining');
    Route::post('/skrining', [SkriningController::class, 'submit'])->name('skrining.submit');
    Route::get('/hasilskrining', [SkriningController::class, 'showProfile'])->name('skriningResult');
    Route::get('/konsultasi', [KonsultasiController::class, 'create'])->name('konsultasi.create');
    Route::post('/konsultasi', [KonsultasiController::class, 'store'])->name('konsultasi.store');
    Route::get('/konsultasisaya', [KonsultasiController::class, 'konsultasi'])->name('dashboard.datakonsultasi');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/admin', [AdminController::class, 'index'])->name('admin.index');    
    Route::get('/tambahuser', [AdminController::class, 'createuser']);
    Route::post('/tambahuser', [AdminController::class, 'storeadmin'])->name('storeadmin');
    Route::get('/user', [AdminController::class, 'user'])->name('user');
    Route::get('/users/{id}/edit', [AdminController::class, 'edituser']);
    Route::put('/users/{id}', [AdminController::class, 'updateuser']);
    Route::delete('/users/{id}', [AdminController::class, 'destroyuser']);
    Route::get('/datakonsultasi', [AdminController::class, 'datakonsultasi'])->name('datakonsultasi');
    Route::get('/datahasilskrining', [AdminController::class, 'datahasilskrining'])->name('datahasilskrining');
    Route::get('/profiladmin', [AdminController::class, 'profil'])->name('profilx');
    Route::get('/admin/hasiltes-semua', [AdminController::class, 'semuaHasilTes'])
     ->name('admin.hasiltes');
    Route::get('/admin/cetak-pdf', [AdminController::class, 'exportPDF'])
     ->name('admin.hasiltes-pdf');
});

Route::middleware(['auth'])->group(function () {
    Route::get('/pembimbing', [PembimbingController::class, 'index'])->name('pembimbing.index'); 
    Route::get('/infouser', [PembimbingController::class, 'userpembimbing'])->name('user');
    Route::get('/infousers/{id}/edit', [PembimbingController::class, 'edituserpembimbing']);
    Route::put('/infousers/{id}', [PembimbingController::class, 'updateuserpembimbing']);
    Route::get('/datakonsultasipembimbing', [PembimbingController::class, 'datakonsultasipembimbing'])->name('datakonsultasipembimbing');
    Route::get('/konsultasi/{id}/edit', [PembimbingController::class, 'editkonsultasi'])->name('pembimbing.editkonsultasi');
    Route::put('/konsultasi/{id}', [PembimbingController::class, 'updatekonsultasi'])->name('pembimbing.updatekonsultasi');
    Route::get('/hasilskriningpembimbing', [PembimbingController::class, 'datahasilskriningpembimbing'])->name('datahasilskriningpembimbing');
    Route::delete('/skrining/{id}', [PembimbingController::class, 'destroyhasilskrining']);
    Route::get('/profilpembimbing', [PembimbingController::class, 'profilpembimbing'])->name('profilpembimbing');
    Route::get('/jadwalpembimbing', [PembimbingController::class, 'showjadwal'])->name('pembimbing.jadwalpembimbing');
    Route::get('/tambahjadwal', [PembimbingController::class, 'createjadwal'])->name('pembimbing.tambahjadwal');
    Route::post('/tambahjadwal', [PembimbingController::class, 'storejadwal'])->name('pembimbing.storejadwal');
    Route::get('/jadwal/{id}/edit', [PembimbingController::class, 'editjadwal'])->name('pembimbing.editjadwal');
    Route::put('/jadwal/{id}', [PembimbingController::class, 'updatejadwal'])->name('pembimbing.updatejadwal');
    Route::delete('/jadwal/{id}', [PembimbingController::class, 'destroyjadwal'])->name('destroyjadwal');
    Route::get('/pembimbing/cetak-pdf', [PembimbingController::class, 'exportPDF'])->name('pembimbing.hasiltes-pdf');
});
