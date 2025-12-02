@extends('layouts.app')

@section('content')
    <h1>Edit Data Mahasiswa</h1>
    <a href="{{ route('mahasiswas.index') }}">Kembali</a>

    @if ($errors->any())
        <div>
            <ul>
                @foreach ($errors->all() as $e)
                    <li>{{ $e }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('mahasiswas.update', $mahasiswa->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div>
            <label>NIM</label>
            <input type="text" name="nim" value="{{ old('nim', $mahasiswa->nim) }}">
        </div>
        <div>
            <label>Nama</label>
            <input type="text" name="nama_mahasiswa" value="{{ old('nama_mahasiswa', $mahasiswa->nama_mahasiswa) }}">
        </div>
        <div>
            <label>Foto</label>
            <br>
            @if ($mahasiswa->foto)
                <img src="{{ asset('storage/' . $mahasiswa->foto) }}" alt="Foto Mahasiswa" width="150">
            @endif
            <input type="file" name="foto" accept="image/*">
        </div>
        <button type="submit">Update</button>
    </form>
@endsection