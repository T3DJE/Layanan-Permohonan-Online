<?php

use App\Http\Controllers\FormPermohonanController;
use App\Http\Controllers\TipeSuratPermohonanController;
use Illuminate\Support\Facades\Route;

//Route for ADMIN -> Tipe Surat Permohonan
Route::get('/dashboard-admin', [TipeSuratPermohonanController::class, 'index'])->name('index_dashboard_admin');
Route::post('/store', [TipeSuratPermohonanController::class, 'store'])->name('store');
Route::get('/show/{id}', [TipeSuratPermohonanController::class, 'show_id'])->name('show');
Route::delete('/delete/{id}', [TipeSuratPermohonanController::class, 'delete'])->name('delete');
Route::put('/update/{id}', [TipeSuratPermohonanController::class, 'update'])->name('update');


//Route for USER -> Form Permohonan
Route::get('/', [FormPermohonanController::class, 'index'])->name('form_pendaftaran');
Route::post('/create-form', [FormPermohonanController::class, 'store'])->name('tambah_data_pendaftaran');
