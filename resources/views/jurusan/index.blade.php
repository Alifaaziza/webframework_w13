@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between mb-3">
        <h3>Tabel Jurusan</h3>
        <a href="{{ route('jurusans.create') }}" class="btn btn-primary">Tambah Jurusan</a>
    </div>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Jurusan</th>
                <th>Nama Dekan</th>
                <th>Jumlah Mahasiswa</th>
                <th>File</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach($jurusans as $j)
            <tr>
                <td>{{ $loop->iteration }}</td>
                <td>{{ $j->nama_jurusan }}</td>
                <td>{{ $j->nama_dekan }}</td>
                <td>{{ $j->jumlah_mahasiswa }}</td>
                <td>
                    @if($j->file)
                        <a href="{{ asset('uploads/'.$j->file) }}" target="_blank">
                            Lihat File
                        </a>
                    @else
                        -
                    @endif
                </td>
                <td>
                    <a href="{{ route('jurusans.show', $j->id) }}" class="btn btn-info btn-sm">Detail</a>
                    <a href="{{ route('jurusans.edit', $j->id) }}" class="btn btn-warning btn-sm">Edit</a>

                    <form action="{{ route('jurusans.destroy', $j->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button class="btn btn-danger btn-sm" onclick="return confirm('Yakin?')">
                            Hapus
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
