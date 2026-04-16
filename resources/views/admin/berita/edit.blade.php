@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Edit Berita</h2>

    <form action="{{ route('admin.berita.update', $berita) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- Judul --}}
        <div class="form-group">
            <label>Judul</label>
            <input type="text" name="judul" class="form-control" 
                   value="{{ old('judul', $berita->judul) }}" required>
            @error('judul') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Kategori --}}
        <div class="form-group">
            <label>Kategori</label>
            <select name="kategori_id" class="form-control" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}"
                        {{ old('kategori_id', $berita->kategori_id) == $kategori->id ? 'selected' : '' }}>
                        {{ $kategori->nama_kategori }}
                    </option>
                @endforeach
            </select>
            @error('kategori_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Isi Berita --}}
        <div class="form-group">
            <label>Isi Berita</label>
            <textarea name="isi" class="form-control" rows="6" required>{{ old('isi', $berita->isi) }}</textarea>
            @error('isi') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Gambar --}}
        <div class="form-group">
            <label>Gambar</label><br>
            @if($berita->gambar)
                <img src="{{ asset('storage/' . $berita->gambar) }}" width="150" class="mb-2"><br>
            @endif
            <input type="file" name="gambar" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
            @error('gambar') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Tombol --}}
        <button type="submit" class="btn btn-primary mt-2">Update</button>
        <a href="{{ route('admin.berita.index') }}" class="btn btn-secondary mt-2">Batal</a>
    </form>
</div>
@endsection
