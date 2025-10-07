<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\MataKuliahController;

// ====================
// Rute untuk User
// ====================
Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
Route::post('/user', [UserController::class, 'store'])->name('user.store');
Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');

// ====================
// Rute untuk Mata Kuliah
// ====================
// Gunakan nama yang konsisten — di controller dan redirect juga "mata-kuliah"
Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])->name('matakuliah.index');
Route::get('/mata-kuliah/create', [MataKuliahController::class, 'create'])->name('matakuliah.create');
Route::post('/mata-kuliah', [MataKuliahController::class, 'store'])->name('matakuliah.store');
