@extends('layouts.admin')

@section('content')
<div class="container">
    <h1>Daftar Berita</h1>
    <a href="{{ route('admin.berita.create') }}" class="btn btn-primary mb-3">+ Tambah Berita</a>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>No</th>
                <th>Gambar</th>
                <th>Judul</th>
                <th>Kategori</th>
                <th>Tanggal Publish</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($beritas as $index => $berita)
                <tr>
                    <td>{{ $index + $beritas->firstItem() }}</td>
                    <td>
                        @if($berita->gambar)
                            <img src="{{ asset('storage/' . $berita->gambar) }}" alt="{{ $berita->judul }}" width="100">
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $berita->judul }}</td>
                    <td>{{ $berita->kategori?->nama_kategori ?? '-' }}</td>
                    <td>{{ $berita->tanggal_publish ?? '-' }}</td>
                    <td>
                        <a href="{{ route('admin.berita.edit', $berita) }}" class="btn btn-warning btn-sm">Edit</a>
                        <form action="{{ route('admin.berita.destroy', $berita) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button type="submit" onclick="return confirm('Hapus berita ini?')" class="btn btn-danger btn-sm">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada berita</td></tr>
            @endforelse
        </tbody>
    </table>

    {{ $beritas->links() }}
</div>
@endsection
