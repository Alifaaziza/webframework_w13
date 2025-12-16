@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card">
        <div class="card-header">Detail Jurusan</div>
        <div class="card-body">
            <p><strong>Nama Jurusan:</strong> {{ $jurusan->nama_jurusan }}</p>
            <p><strong>Nama Dekan:</strong> {{ $jurusan->nama_dekan }}</p>
            <p><strong>Jumlah Mahasiswa:</strong> {{ $jurusan->jumlah_mahasiswa }}</p>

            @if($jurusan->file)
                <p>
                    <strong>File:</strong>
                    <a href="{{ asset('uploads/'.$jurusan->file) }}" target="_blank">
                        Download / Lihat File
                    </a>
                </p>
            @endif

            <a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </div>
</div>
@endsection
