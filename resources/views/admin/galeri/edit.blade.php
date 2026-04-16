@extends('layouts.admin')

@section('content')
<div class="container">
    <h2>Edit Gambar</h2>
    <div class="mb-3">
        <img src="{{ asset('storage/'.$galeri->gambar) }}" class="img-fluid mb-3" alt="Gambar Lama">
    </div>
    <form action="{{ route('admin.galeri.update', $galeri->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="mb-3">
            <label>Ganti Gambar</label>
            <input type="file" name="gambar" class="form-control">
            <small class="text-muted">Kosongkan jika tidak ingin mengganti gambar.</small>
        </div>
        <button type="submit" class="btn btn-success">Update</button>
        <a href="{{ route('admin.galeri.index') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
