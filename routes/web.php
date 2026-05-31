<?php

use App\Http\Controllers\MuridController;
use Illuminate\Support\Facades\Route;

Route::get('/', [MuridController::class, 'index'])->name('home');
Route::get('/daftar', [MuridController::class, 'create'])->name('murid.create');
Route::post('/daftar', [MuridController::class, 'store'])->name('murid.store');
Route::get('/sukses', [MuridController::class, 'sukses'])->name('murid.sukses');
Route::get('/cek-status', [MuridController::class, 'cekStatus'])->name('murid.cek-status');

Route::get('/export', [MuridController::class, 'export']);
Route::get('/admin/murid-barus/{murid}/print', [MuridController::class, 'print'])->name('murid-barus.print');
