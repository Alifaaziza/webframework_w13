<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth'); // semua method wajib login
    }

    public function daftar()
    {
        return view('halaman', ['judul' => 'Daftar Mahasiswa']);
    }

    public function tabel()
    {
        return view('halaman', ['judul' => 'Tabel Mahasiswa']);
    }

    public function blog()
    {
        return view('halaman', ['judul' => 'Blog Mahasiswa']);
    }
}
