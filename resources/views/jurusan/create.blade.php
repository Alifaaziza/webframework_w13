@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Tambah Jurusan</div>
        <div class="card-body">
            <form action="{{ route('jurusans.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                <div class="mb-3">
                    <label class="form-label">Nama Jurusan</label>
                    <input type="text" name="nama_jurusan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Nama Dekan</label>
                    <input type="text" name="nama_dekan" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Jumlah Mahasiswa</label>
                    <input type="number" name="jumlah_mahasiswa" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label class="form-label">Upload File</label>
                    <input type="file" name="file" class="form-control">
                </div>

                <button type="submit" class="btn btn-primary">Simpan</button>
                <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
            </form>
        </div>
    </div>
</div>
@endsection
