@extends('layouts.app')

@section('content')
    <h1>Detail Mahasiswa</h1>
    <a href="{{ route('mahasiswas.index') }}">Kembali</a>

    <p><strong>NIM:</strong> {{ $mahasiswa->nim }}</p>
    <p><strong>Nama:</strong> {{ $mahasiswa->nama_mahasiswa }}</p>
    @if ($mahasiswa->foto)
        <p><strong>Foto:</strong></p>
        <img src="{{ asset('storage/' . $mahasiswa->foto) }}" alt="Foto Mahasiswa" width="200">
    @endif
@endsection
