@extends('layouts.frontend')

@section('content')
<section class="py-5 bg-light">
  <div class="container">
    <div class="row justify-content-center">
      <div class="col-lg-10">

        <!-- Card Berita -->
        <div class="card border-0 shadow-lg rounded-3">
          @if($berita->gambar)
            <img src="{{ asset('storage/' . $berita->gambar) }}" 
                 class="card-img-top rounded-top" 
                 alt="{{ $berita->judul }}" 
                 style="max-height:450px; object-fit:cover;">
          @endif

          <div class="card-body p-4 p-lg-5">
            <!-- Judul -->
            <h2 class="fw-bold mb-3">{{ $berita->judul }}</h2>

            <!-- Info -->
            <p class="text-muted mb-4">
              <i class="bi bi-calendar-event"></i> 
              {{ $berita->created_at->translatedFormat('d F Y') }}
              <span class="mx-2">|</span>
              <i class="bi bi-person-circle"></i> Admin
            </p>

            <!-- Isi Berita -->
            <div class="fs-5 lh-lg" style="text-align: justify;">
              {!! nl2br(e($berita->isi)) !!}
            </div>

            <!-- Tombol Kembali -->
            <div class="mt-5">
              <a href="{{ url()->previous() }}" class="btn btn-outline-primary">
                ← Kembali
              </a>
            </div>
          </div>
        </div>

        <!-- Berita Lainnya -->
      

      </div>
    </div>
  </div>
</section>
@endsection
