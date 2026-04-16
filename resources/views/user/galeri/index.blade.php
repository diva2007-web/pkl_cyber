@extends('layouts.frontend')

@section('content')
@include('layouts.ucer.header')

<!-- Hero Section -->
<div class="site-blocks-cover overlay d-flex justify-content-center align-items-center" 
     style="background-image: url({{ asset('storage/ASET/img-5.png') }}); height: 60vh;" 
     data-aos="fade" 
     id="hero-section">
  <div class="container text-left">
    <h1 class="text-uppercase text-white fw-bold" data-aos="fade-up">
      GALERI
    </h1>
  </div>
</div>

<style>
  .gallery-card {
    border-radius: 14px;
    overflow: hidden;
    transition: all 0.3s ease;
    cursor: pointer;
  }
  .gallery-card:hover {
    transform: scale(1.03);
    box-shadow: 0 10px 25px rgba(0,0,0,0.15);
  }
  .gallery-card img {
    width: 100%;
    height: 250px;
    object-fit: cover;
  }
</style>

<div class="container my-5">
  <div class="row g-4">
    @foreach($galeris as $galeri)
      <div class="col-md-3 col-sm-6">
        <div class="gallery-card shadow-sm">
          <img src="{{ asset('storage/' . $galeri->gambar) }}" alt="Galeri">
        </div>
      </div>
    @endforeach
  </div>

  <!-- Pagination -->
  <div class="d-flex justify-content-center mt-5">
    {{ $galeris->links() }}
  </div>
</div>
@endsection
