<?php

namespace App\Http\Controllers;

use App\Models\Jurusan;
use Illuminate\Http\Request;

class JurusanController extends Controller
{
    public function index()
    {
        $jurusans = Jurusan::all();
        return view('jurusan.index', compact('jurusans'));
    }

    public function create()
    {
        return view('jurusan.create');
    }

    public function store(Request $request)
{
    $request->validate([
        'nama_jurusan' => 'required',
        'nama_dekan' => 'required',
        'jumlah_mahasiswa' => 'required|integer',
        'file' => 'nullable|file'
    ]);

    if ($request->hasFile('file')) {
        $fileName = time().'.'.$request->file('file')->extension();
        $request->file('file')->move(public_path('uploads'), $fileName);
    } else {
        $fileName = null;
    }

    Jurusan::create([
        'nama_jurusan' => $request->nama_jurusan,
        'nama_dekan' => $request->nama_dekan,
        'jumlah_mahasiswa' => $request->jumlah_mahasiswa,
        'file' => $fileName
    ]);

    return redirect('/')->with('success', 'Jurusan berhasil ditambahkan');
}

    public function show(Jurusan $jurusan)
    {
        return view('jurusan.show', compact('jurusan'));
    }

    public function edit(Jurusan $jurusan)
    {
        return view('jurusan.edit', compact('jurusan'));
    }

    public function update(Request $request, Jurusan $jurusan)
    {
        $request->validate([
            'nama_jurusan' => 'required',
            'nama_dekan' => 'required',
            'jumlah_mahasiswa' => 'required|integer',
            'file' => 'nullable|file'
        ]);

        if ($request->hasFile('file')) {
            $fileName = time().'.'.$request->file('file')->extension();
            $request->file('file')->move(public_path('uploads'), $fileName);

            $jurusan->update(['file' => $fileName]);
        }

        $jurusan->update($request->only([
            'nama_jurusan',
            'nama_dekan',
            'jumlah_mahasiswa'
        ]));

        return redirect('/')->with('success', 'Jurusan berhasil diupdate');
    }

    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();
        return redirect('/')->with('success', 'Jurusan berhasil dihapus');
    }
}
