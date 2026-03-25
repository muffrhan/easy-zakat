<?php

use App\Http\Controllers\ZakatController;
use Illuminate\Support\Facades\Route;

Route::get('/', [ZakatController::class,'indexDaftar']);
Route::post('/', [ZakatController::class,'inputDaftar']);
Route::put('/', [ZakatController::class,'editNamaDaftar']);

Route::get('/ajax/daftar-nama', [ZakatController::class,'getNamaDaftar']);
Route::get('/ajax/detail-zakat', [ZakatController::class,'getDetailZakat']);
Route::get('/ajax/hapus-zakat', [ZakatController::class,'hapusZakat']);
Route::get('/ajax/row-zakat', [ZakatController::class,'rowZakat']);
Route::get('/ajax/get-nourut', [ZakatController::class,'getNoUrut']);
Route::get('/ajax/pembagian-zakat', [ZakatController::class,'pembagianZakat']);

Route::get('/cetak/laporan-zakat/{id}', [ZakatController::class,'cetakLaporan']);


Route::get('/ramadhan/{id}',[ZakatController::class, 'detailDaftar']);
Route::delete('/ramadhan/{id}',[ZakatController::class, 'deleteDaftar']);
Route::post('/ramadhan/{id}',[ZakatController::class, 'InputZakat']);
