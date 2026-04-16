@extends('layouts.frontend')

@section('content')
@include('layouts.ucer.header')

<!-- Hero Section -->
<div class="site-blocks-cover overlay d-flex justify-content-center align-items-center" 
     style="background-image: url({{ asset('storage/ASET/kiki.jpg') }});" 
     id="hero-section">
  <div class="container text-left">
    <h1 class="text-uppercase text-white fw-bold" data-aos="fade-up">
      Berita
    </h1>
  </div>
</div>

<div class="container py-5">
  @if ($beritas->count() > 0)

    {{-- Berita utama --}}
    <div class="card border-0 shadow-lg mb-5 main-news">
      <div class="row g-0">
        {{-- Gambar --}}
        <div class="col-md-6">
          <img src="{{ asset('storage/' . $beritas[0]->gambar) }}"
               class="img-fluid h-100 w-100 main-news-img"
               alt="{{ $beritas[0]->judul }}">
        </div>

        {{-- Isi --}}
        <div class="col-md-6 d-flex flex-column justify-content-center p-5 bg-light">
          <h3 class="fw-bold mb-3">{{ $beritas[0]->judul }}</h3>
          <p class="text-muted mb-4">
            {{ Str::limit($beritas[0]->isi, 200) }}
          </p>
          <a href="{{ route('user.berita.show', $beritas[0]->id) }}"
             class="btn btn-dark px-4 py-2 fw-bold text-uppercase"
             style="font-size: 14px;">
             Baca Selengkapnya
          </a>
        </div>
      </div>
    </div>

    {{-- Berita lainnya --}}
    <h4 class="mb-4 fw-bold text-uppercase">Berita Lainnya</h4>
    <div class="row g-4">
      @foreach($beritas->skip(1) as $berita)
        <div class="col-lg-3 col-md-6">
          <div class="card news-card h-100 shadow-sm border-0">
            <img src="{{ asset('storage/' . $berita->gambar) }}"
                 class="card-img-top"
                 alt="{{ $berita->judul }}">
            <div class="card-body">
              <h6 class="fw-bold">{{ $berita->judul }}</h6>
              <p>{{ Str::limit($berita->isi, 100) }}</p>
              <a href="{{ route('user.berita.show', $berita->id) }}"
                 class="stretched-link text-warning small fw-bold">
                Baca selengkapnya →
              </a>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    {{-- Pagination --}}
    <div class="d-flex justify-content-center mt-5">
      {{ $beritas->links() }}
    </div>
  @endif
</div>

{{-- CSS --}}
<style>
  /* Hero Section */
  .site-blocks-cover {
    height: 50vh;
    background-size: cover;
    background-position: center;
    position: relative;
    display: flex;
    align-items: center;
  }

  /* Berita utama */
  .main-news-img {
    max-height: 400px;
    object-fit: cover;
    border-top-left-radius: .5rem;
    border-bottom-left-radius: .5rem;
  }

  @media (max-width: 768px) {
    .main-news-img {
      max-height: 250px;
      border-radius: .5rem .5rem 0 0;
    }
  }

  .main-news h3 {
    font-size: 1.6rem;
    text-transform: uppercase;
  }

  /* Berita kecil */
  .news-card {
    border-radius: 14px;
    overflow: hidden;
    transition: all 0.3s ease;
  }
  .news-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 20px rgba(0,0,0,0.15);
  }
  .news-card img {
    height: 200px;
    object-fit: cover;
  }
  .news-card h6 {
    font-weight: 600;
    font-size: 16px;
    margin-bottom: 8px;
    text-transform: uppercase;
  }
  .news-card p {
    font-size: 13px;
    color: #6c757d;
  }
</style>
@endsection
