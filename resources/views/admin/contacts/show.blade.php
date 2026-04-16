@extends('layouts.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Detail Pesan</h2>

    <div class="card shadow-sm">
        <div class="card-body">
            <p><strong>Nama:</strong> {{ $contact->name }}</p>
            <p><strong>Email:</strong> {{ $contact->email }}</p>
            <p><strong>Subject:</strong> {{ $contact->subject }}</p>
            <p><strong>Pesan:</strong></p>
            <p>{{ $contact->message }}</p>
        </div>
    </div>

    <div class="mt-3">
        <a href="{{ route('admin.contacts.index') }}" class="btn btn-secondary">Kembali</a>
        <form action="{{ route('admin.contacts.destroy', $contact->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin hapus pesan ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-danger">Hapus</button>
        </form>
    </div>
</div>
@endsection
