@extends('layouts.app')

@section('content')
<h2 class="mb-3">Daftar Mahasiswa</h2>

<a href="{{ route('mahasiswas.create') }}" class="btn btn-primary mb-3">Tambah Mahasiswa</a>

<table class="table table-bordered table-striped">
    <thead class="table-dark">
        <tr>
            <th>ID</th>
            <th>NIM</th>
            <th>Nama</th>
            <th>Foto</th>
            <th>Aksi</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($mahasiswas as $m)
        <tr>
            <td>{{ $m->id }}</td>
            <td>{{ $m->nim }}</td>
            <td>{{ $m->nama_mahasiswa }}</td>
            <td>
                @if($m->foto)
                    <img src="{{ asset('storage/' . $m->foto) }}" alt="Foto Mahasiswa" style="width: 70px; height: auto;">
                @else
                    <span class="text-muted">Tidak ada foto</span>
                @endif
            </td>
            <td>
                <a href="{{ route('mahasiswas.show', $m->id) }}" class="btn btn-info btn-sm">Detail</a>
                <a href="{{ route('mahasiswas.edit', $m->id) }}" class="btn btn-warning btn-sm">Edit</a>
                <form action="{{ route('mahasiswas.destroy', $m->id) }}" method="POST" style="display:inline" onsubmit="return confirm('Yakin ingin menghapus data ini?');">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<!-- Pagination -->
<div class="d-flex justify-content-center">
    {{ $mahasiswas->links() }}
</div>
@endsection