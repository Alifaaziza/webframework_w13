@extends('layouts.app')


@section('content')
<div class="container">
<div class="card">
<div class="card-header">Edit Jurusan</div>


<div class="card-body">
<form action="{{ url('/jurusans/'.$jurusan->id) }}" method="POST">
@csrf
@method('PUT')


<div class="mb-3">
<label>Nama Jurusan</label>
<input type="text" name="nama_jurusan" class="form-control" value="{{ $jurusan->nama_jurusan }}" required>
</div>


<div class="mb-3">
<label>Nama Dekan</label>
<input type="text" name="nama_dekan" class="form-control" value="{{ $jurusan->nama_dekan }}" required>
</div>


<div class="mb-3">
<label>Jumlah Mahasiswa</label>
<input type="number" name="jumlah_mahasiswa" class="form-control" value="{{ $jurusan->jumlah_mahasiswa }}" required>
</div>


<button class="btn btn-warning">Update</button>
<a href="{{ url('/') }}" class="btn btn-secondary">Kembali</a>
</form>
</div>
</div>
</div>
@endsection