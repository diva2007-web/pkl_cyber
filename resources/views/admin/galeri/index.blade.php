    @extends('layouts.admin')

    @section('content')
    <div class="container">
        <h2>Galeri</h2>
        <a href="{{ route('admin.galeri.create') }}" class="btn btn-primary mb-3">Tambah Gambar</a>
        <div class="row">
            @foreach($galeris as $item)
            <div class="col-md-4 mb-3">
                <div class="card">
                    <img src="{{ asset('storage/'.$item->gambar) }}" class="card-img-top" alt="Gambar Galeri">
                    <div class="card-body text-center">
                        <a href="{{ route('admin.galeri.edit', $item->id) }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ route('admin.galeri.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus gambar ini?')">Hapus</button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
    @endsection
