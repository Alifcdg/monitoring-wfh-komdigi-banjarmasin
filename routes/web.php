<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardGuestController;
use App\Http\Controllers\DashboardPegawaiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\PengajuanWfhController;
use App\Http\Controllers\PelaksanaanWfhController;
use App\Http\Controllers\MonitoringEfisiensiController;
use App\Http\Controllers\ProfilPegawaiController;
use App\Http\Controllers\DashboardAdminController;
use App\Http\Controllers\Admin\PegawaiController;
use App\Http\Controllers\Admin\PengajuanWfhController as AdminPengajuanWfhController;
use App\Http\Controllers\Admin\KendaraanController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\ProfilAdminController;
use App\Http\Controllers\KepalaBalai\DashboardKepalaBalaiController;
use App\Http\Controllers\KepalaBalai\MonitoringWfhController;
use App\Http\Controllers\KepalaBalai\ProfilKepalaBalaiController;

Route::get('/', function () {
    return view('welcome');
});

// Dashboard Guest
Route::get('/guest', [DashboardGuestController::class, 'index'])
    ->name('guest.dashboard');

// Autentikasi
Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'show'])
        ->name('login');

    Route::post('/login', [LoginController::class, 'login'])
        ->name('login.process');
});

Route::post('/logout', [LoginController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

// Dashboard Pegawai

Route::middleware(['auth', 'role:Pegawai'])->group(function () {
    Route::get('/pegawai/dashboard', [DashboardPegawaiController::class, 'index'])
        ->name('pegawai.dashboard');

    // Pelaksanaan WFH
    Route::get('/pegawai/pelaksanaan-wfh', [PelaksanaanWfhController::class, 'index'])
        ->name('pegawai.pelaksanaan-wfh.index');

    Route::patch(
    '/pegawai/pelaksanaan-wfh/{id}/konfirmasi',
    [PelaksanaanWfhController::class, 'konfirmasi'])
        ->name('pegawai.pelaksanaan-wfh.konfirmasi');

    // Pengajuan WFH
    Route::get('/pegawai/pengajuan-wfh', [PengajuanWfhController::class, 'index'])
        ->name('pegawai.pengajuan-wfh.index');

    Route::get('/pegawai/pengajuan-wfh/buat', [PengajuanWfhController::class, 'create'])
        ->name('pegawai.pengajuan-wfh.create');

    Route::post('/pegawai/pengajuan-wfh', [PengajuanWfhController::class, 'store'])
        ->name('pegawai.pengajuan-wfh.store');

    // Edit, Update, dan Hapus Pengajuan WFH
    Route::get('/pegawai/pengajuan-wfh/{id}/edit', [PengajuanWfhController::class, 'edit'])
        ->name('pegawai.pengajuan-wfh.edit');

    Route::put('/pegawai/pengajuan-wfh/{id}', [PengajuanWfhController::class, 'update'])
        ->name('pegawai.pengajuan-wfh.update');

    Route::delete('/pegawai/pengajuan-wfh/{id}', [PengajuanWfhController::class, 'destroy'])
        ->name('pegawai.pengajuan-wfh.destroy');

    // Monitoring Efisiensi
    Route::get('/pegawai/monitoring-efisiensi', [MonitoringEfisiensiController::class, 'index'])
        ->name('pegawai.monitoring-efisiensi.index');

    // Profil Saya
    Route::get('/pegawai/profil', [ProfilPegawaiController::class, 'index'])
        ->name('pegawai.profil.index');

    Route::get('/pegawai/profil/edit', [ProfilPegawaiController::class, 'edit'])
        ->name('pegawai.profil.edit');

    Route::put('/pegawai/profil', [ProfilPegawaiController::class, 'update'])
        ->name('pegawai.profil.update');

    // Ganti Password
    Route::put('/pegawai/profil/password', [ProfilPegawaiController::class, 'updatePassword'])
        ->name('pegawai.profil.password');
});

// Dashboard Admin
Route::middleware(['auth', 'role:Admin'])->group(function () {
    Route::get('/admin/dashboard', [DashboardAdminController::class, 'index'])
        ->name('admin.dashboard');

    // Profil Saya
    Route::get('/admin/profil', [ProfilAdminController::class, 'index'])
        ->name('admin.profil.index');

    // Ganti Password
    Route::put('/admin/profil/password', [ProfilAdminController::class, 'updatePassword'])
        ->name('admin.profil.password');

    // Data Pegawai
    Route::resource('/admin/pegawai', PegawaiController::class)
        ->names('admin.pegawai');

    // Pengajuan WFH
    Route::resource('/admin/pengajuan-wfh', AdminPengajuanWfhController::class)
        ->only(['index', 'show'])
        ->names('admin.pengajuan-wfh');

    Route::post('/admin/pengajuan-wfh/{id}/verifikasi', [
    AdminPengajuanWfhController::class,'verifikasi'])
        ->name('admin.pengajuan-wfh.verifikasi');

    // Data Kendaraan
    Route::resource('/admin/kendaraan', KendaraanController::class)
        ->names('admin.kendaraan');

    // Manajemen Pengguna
    Route::resource('/admin/pengguna', UserController::class)
        ->only(['index', 'create', 'store', 'edit', 'update'])
        ->names('admin.pengguna');

    // Hapus Pengguna
    Route::delete('/admin/pengguna/{id}', [UserController::class, 'destroy'])
        ->name('admin.pengguna.destroy');

    // Reset Password Pengguna
    Route::put('/admin/pengguna/{id}/reset-password', [UserController::class, 'resetPassword'])
        ->name('admin.pengguna.reset-password');
});

Route::middleware(['auth', 'role:Kepala Balai'])->prefix('kepala-balai')->name('kepala-balai.')->group(function () {
    Route::get('/dashboard', [DashboardKepalaBalaiController::class, 'index'])
        ->name('dashboard');

    Route::get('/monitoring-wfh', [MonitoringWfhController::class, 'index'])
        ->name('monitoring-wfh.index');

    Route::get('/profil', [ProfilKepalaBalaiController::class, 'index'])
        ->name('profil.index');

    Route::put('/profil/password', [ProfilKepalaBalaiController::class, 'updatePassword'])
        ->name('profil.password');

    Route::get('/monitoring-wfh/{id}', [MonitoringWfhController::class, 'show'])
        ->name('monitoring-wfh.show');
});
