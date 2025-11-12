<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\TugasController;

// ========== ROUTE AUTH ==========
Route::get('/', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'loginPost'])->name('login.post');
Route::get('/logout', [AuthController::class, 'logout'])->name('logout');

// ========== REDIRECT BERDASARKAN ROLE ==========
Route::get('/redirect-role', function () {
    $user = auth()->user();

    if (!$user) {
        return redirect()->route('login');
    }

    if ($user->role === 'guru') {
        return redirect()->route('guru.dashboard');
    } elseif ($user->role === 'siswa') {
        return redirect()->route('siswa.dashboard');
    }

    abort(403, 'Role tidak dikenali');
})->middleware('auth')->name('role.redirect');

// ========== DASHBOARD GURU (ADMIN) ==========
Route::middleware(['auth', 'role:guru'])->prefix('guru')->group(function () {
    Route::get('/dashboard', [GuruController::class, 'dashboard'])->name('guru.dashboard');

    // CRUD User (Guru/Admin mengelola user)
    // Route::resource('users', App\Http\Controllers\UserController::class);

    // CRUD Kelas
    // Route::resource('kelas', App\Http\Controllers\KelasController::class);

    // CRUD Mata Pelajaran
    // Route::resource('mapel', App\Http\Controllers\MapelController::class);

    // CRUD Materi (termasuk upload PDF, Video, Audio)
    // Route::resource('materi', MateriController::class);

    // CRUD Tugas (Short Term / Long Term)
    // Route::resource('tugas', TugasController::class);

    // Penilaian tugas
    // Route::get('/penilaian', [GuruController::class, 'penilaian'])->name('guru.penilaian');
    // Route::post('/penilaian/simpan', [GuruController::class, 'simpanNilai'])->name('guru.penilaian.simpan');

    // Report hasil belajar
    // Route::get('/report', [GuruController::class, 'report'])->name('guru.report');
});

// ========== DASHBOARD SISWA ==========
Route::middleware(['auth', 'role:siswa'])->prefix('siswa')->group(function () {
    Route::get('/dashboard', [SiswaController::class, 'dashboard'])->name('siswa.dashboard');

    // Jadwal
    Route::get('/jadwal', [SiswaController::class, 'jadwal'])->name('siswa.jadwal');

    // Materi dan Tugas
    // Route::get('/materi', [MateriController::class, 'indexSiswa'])->name('siswa.materi');
    // Route::get('/materi/{id}', [MateriController::class, 'showSiswa'])->name('siswa.materi.detail');

    // Route::get('/tugas', [TugasController::class, 'indexSiswa'])->name('siswa.tugas');
    // Route::get('/tugas/{id}', [TugasController::class, 'showSiswa'])->name('siswa.tugas.detail');
    // Route::post('/tugas/{id}/submit', [TugasController::class, 'submit'])->name('siswa.tugas.submit');

    // Nilai & Report
    // Route::get('/nilai', [SiswaController::class, 'nilai'])->name('siswa.nilai');
    // Route::get('/report', [SiswaController::class, 'report'])->name('siswa.report');
});
