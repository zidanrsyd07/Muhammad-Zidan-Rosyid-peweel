<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MataKuliahController;

Route::get('/mata-kuliah', [MataKuliahController::class, 'index'])->name('matakuliah.index');
Route::get('/mata-kuliah/create', [MataKuliahController::class, 'create'])->name('matakuliah.create');
Route::post('/mata-kuliah', [MataKuliahController::class, 'store'])->name('matakuliah.store');
Route::get('/mata-kuliah/{id}/edit', [MataKuliahController::class, 'edit'])->name('matakuliah.edit');
Route::put('/mata-kuliah/{id}', [MataKuliahController::class, 'update'])->name('matakuliah.update');
Route::delete('/mata-kuliah/{id}', [MataKuliahController::class, 'destroy'])->name('matakuliah.destroy');
