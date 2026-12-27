<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\AbsensiController as AdminAbsensiController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\JamAbsensiController;
use App\Http\Controllers\Admin\KelasController;
use App\Http\Controllers\Admin\KioskController;
use App\Http\Controllers\Admin\LaporanController;
use App\Http\Controllers\Admin\PengajuanIzinController as AdminPengajuanIzinController;
use App\Http\Controllers\Admin\SiswaController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Wali\AbsensiController as WaliAbsensiController;
use App\Http\Controllers\Wali\DashboardController as WaliDashboardController;
use App\Http\Controllers\Wali\PengajuanIzinController as WaliPengajuanIzinController;
use Illuminate\Support\Facades\Route;

Route::get('/', fn () => redirect()->route('login'));

Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:6,1');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboardController::class, 'index'])->name('dashboard');

    Route::resource('kelas', KelasController::class)->except(['show']);
    Route::post('/kelas/{kela}/clear-students', [KelasController::class, 'clearStudents'])->name('kelas.clear-students');
    Route::post('/kelas/{kela}/import-students', [KelasController::class, 'importStudents'])->name('kelas.import-students');
    Route::resource('users', UserController::class)->except(['show']);

    Route::resource('siswa', SiswaController::class)->except(['show']);
    Route::get('/siswa/{siswa}/face', [SiswaController::class, 'enrollFace'])->name('siswa.face');
    Route::post('/siswa/{siswa}/face', [SiswaController::class, 'storeFace'])->name('siswa.face.store');
    Route::delete('/siswa/{siswa}/face/{faceProfile}', [SiswaController::class, 'deleteFace'])->name('siswa.face.destroy');

    Route::get('/jam-absensi', [JamAbsensiController::class, 'index'])->name('jam-absensi.index');
    Route::put('/jam-absensi/{jamAbsensi}', [JamAbsensiController::class, 'update'])->name('jam-absensi.update');

    Route::get('/kiosk', [KioskController::class, 'index'])->name('kiosk.index');
    Route::post('/kiosk/recognize', [KioskController::class, 'recognize'])->name('kiosk.recognize');

    Route::resource('absensi', AdminAbsensiController::class)->except(['show']);

    Route::prefix('pengajuan-izin')->name('pengajuan-izin.')->group(function () {
        Route::get('/', [AdminPengajuanIzinController::class, 'index'])->name('index');
        Route::get('/{pengajuanIzin}', [AdminPengajuanIzinController::class, 'show'])->name('show');
        Route::post('/{pengajuanIzin}/approve', [AdminPengajuanIzinController::class, 'approve'])->name('approve');
        Route::post('/{pengajuanIzin}/reject', [AdminPengajuanIzinController::class, 'reject'])->name('reject');
    });

    Route::prefix('laporan')->name('laporan.')->group(function () {
        Route::get('/', [LaporanController::class, 'index'])->name('index');
        Route::get('/harian', [LaporanController::class, 'harian'])->name('harian');
        Route::get('/bulanan', [LaporanController::class, 'bulanan'])->name('bulanan');
    });
});

Route::middleware(['auth', 'wali'])->prefix('wali')->name('wali.')->group(function () {
    Route::get('/dashboard', [WaliDashboardController::class, 'index'])->name('dashboard');
    Route::get('/absensi', [WaliAbsensiController::class, 'index'])->name('absensi.index');
    Route::get('/rekap', [WaliAbsensiController::class, 'rekap'])->name('absensi.rekap');
    Route::get('/pengajuan-izin', [WaliPengajuanIzinController::class, 'index'])->name('pengajuan-izin.index');
    Route::get('/pengajuan-izin/create', [WaliPengajuanIzinController::class, 'create'])->name('pengajuan-izin.create');
    Route::post('/pengajuan-izin', [WaliPengajuanIzinController::class, 'store'])->name('pengajuan-izin.store');
});
