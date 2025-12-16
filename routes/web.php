<?php

use App\Http\Controllers\JurusanController;

Route::get('/', [JurusanController::class, 'index'])->middleware('auth');
Route::resource('jurusans', JurusanController::class)->middleware('auth');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// HALAMAN KHUSUS LOGIN
Route::get('/daftar-mahasiswa', [MahasiswaController::class, 'daftar']);
Route::get('/tabel-mahasiswa', [MahasiswaController::class, 'tabel']);
Route::get('/blog-mahasiswa', [MahasiswaController::class, 'blog']);

