<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PengaduanController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::middleware(['auth', 'siswa'])->group(function () {
    Route::get('/dashboard/siswa', function () {
        $pengaduan = Auth::user()->pengaduan()->get();
        $totalPengaduan = $pengaduan->count();
        $sedangDiproses = $pengaduan->where('status', 'Diproses')->count();
        $selesai = $pengaduan->where('status', 'Selesai')->count();
        
        return view('dashboard_siswa', compact('totalPengaduan', 'sedangDiproses', 'selesai'));
    })->name('dashboard.siswa');

    // Pengaduan Routes untuk Siswa
    Route::get('/pengaduan/create', [PengaduanController::class, 'create'])->name('pengaduan.create');
    Route::post('/pengaduan', [PengaduanController::class, 'store'])->name('pengaduan.store');
    Route::get('/pengaduan', [PengaduanController::class, 'listSiswa'])->name('pengaduan.list');
    Route::get('/pengaduan/{id}', [PengaduanController::class, 'showSiswa'])->name('pengaduan.detail.siswa');
    Route::get('/pengaduan/{id}/edit', [PengaduanController::class, 'edit'])->name('pengaduan.edit');
    Route::put('/pengaduan/{id}', [PengaduanController::class, 'update'])->name('pengaduan.update');
    Route::delete('/pengaduan/{id}', [PengaduanController::class, 'destroy'])->name('pengaduan.destroy');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard/admin', function () {
        $pengaduan = \App\Models\Pengaduan::all();
        $totalPengaduan = $pengaduan->count();
        $menungguDitinjau = $pengaduan->where('status', 'Menunggu')->count();
        $selesai = $pengaduan->where('status', 'Selesai')->count();
        
        return view('dashboard_admin', compact('totalPengaduan', 'menungguDitinjau', 'selesai'));
    })->name('dashboard.admin');

    // Pengaduan Routes untuk Admin
    Route::get('/admin/pengaduan', [PengaduanController::class, 'listAdmin'])->name('pengaduan.list.admin');
    Route::get('/admin/pengaduan/{id}', [PengaduanController::class, 'showAdmin'])->name('pengaduan.detail.admin');
    Route::put('/admin/pengaduan/{id}/status', [PengaduanController::class, 'updateStatus'])->name('pengaduan.update.status');
});
