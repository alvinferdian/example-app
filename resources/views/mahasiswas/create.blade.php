@extends('layouts.app')

@section('content')
<h2 class="mb-3">Tambah Mahasiswa</h2>
<a href="{{ route('mahasiswas.index') }}" class="btn btn-secondary mb-3">Kembali</a>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('mahasiswas.store') }}" method="POST" enctype="multipart/form-data">
    @csrf
    <div class="mb-3">
        <label class="form-label">NIM</label>
        <input type="text" name="nim" class="form-control" value="{{ old('nim') }}">
    </div>
    <div class="mb-3">
    <label for="nama_mahasiswa" class="form-label">Nama Mahasiswa</label>
    <input type="text" name="nama_mahasiswa" class="form-control" value="{{ old('nama_mahasiswa') }}">
</div>
    <div class="mb-3">
        <label class="form-label">Jurusan</label>
        <input type="text" name="jurusan" class="form-control" value="{{ old('jurusan') }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Foto</label>
        <input type="file" name="foto" class="form-control" accept="image/*">
    </div>
    <button type="submit" class="btn btn-primary">Simpan</button>
</form>
@endsection