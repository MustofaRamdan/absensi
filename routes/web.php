<?php

use App\Http\Controllers\AbsensiController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\SiswaController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth'])->group(function(){

    Route::get('/', [AbsensiController::class, 'index'])->name('absensi');
    Route::post('/kelas', [AbsensiController::class, 'index'])->name('absensi.kelas');
    Route::get("/tambah-guru", [GuruController::class, "tambahGuruPage"])->name("tambah.guru.page");
    Route::post("/guru/tambah/submit", [GuruController::class, 'tambahGuru'])->name("tambah.guru.submit");
    Route::get("/guru", [GuruController::class, 'guruPage'])->name("guru.page");
    Route::get("/guru/edit/{id}", [GuruController::class, 'editGuruPage'])->name("edit.guru.page");
    Route::post("/guru/edit/submit/{id}", [GuruController::class, 'editGuru'])->name("edit.guru.submit");
    Route::delete("/guru/delete/{id}", [GuruController::class, "hapusGuru"])->name("guru.hapus");
    Route::get("/siswa", [SiswaController::class, 'siswaPage'])->name("siswa.page");
    Route::get("/siswa/tambah", [SiswaController::class, 'tambahSiswaPage'])->name("tambah.siswa.page");
    Route::post("/siswa/tambah/submit", [SiswaController::class, "tambahSiswa"])->name("tambah.siswa");
    Route::delete("/siswa/hapus/{id}", [SiswaController::class, 'hapusSiswa'])->name("siswa.hapus");
    Route::get("/siswa/edit/{id}", [SiswaController::class, "editSiswaPage"])->name("edit.siswa.page");
    Route::post("/siswa/edit/submit/{id}", [SiswaController::class, "editSiswa"])->name("edit.siswa.submit");
    Route::post("/absensi/submit", [AbsensiController::class, "absen"])->name("absen.submit");
    Route::post("/logout", [AuthController::class, "logout"])->name("logout");
});

Route::middleware(['guest'])->group(function(){
    Route::get("/login", [AuthController::class, "loginPage"])->name("login.page");
    Route::post("/login/submit", [AuthController::class, "login"])->name("login.submit");
});

