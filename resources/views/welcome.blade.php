@extends('layouts.frontend')

@section('content')
@include('layouts.front.header')

{{-- HERO SECTION --}}
<div class="container-fluid hero-section">
    <div class="row align-items-center min-vh-100">
        <div class="col-md-6 text-start">
            <h6 class="text-uppercase hero-subtitle">Platform Edukasi</h6>
            <h1 class="hero-title">EduKis</h1>
            <p class="hero-description">
                EduKis adalah platform kuis interaktif yang membantu pengguna belajar dengan cara yang
                lebih menyenangkan, cepat, dan efektif melalui soal-soal berbasis digital.
            </p>
            <a href="#about-section" class="btn btn-primary btn-lg px-4 py-2">Tentang Kami</a>
        </div>
    </div>
</div>

{{-- TENTANG KAMI --}}
<section class="about-section py-5" id="about-section">
    <div class="container text-center">
        <h2 class="section-title">Tentang EduKis</h2>
        <p class="section-description">
            EduKis merupakan aplikasi pembelajaran digital berbasis kuis yang dirancang untuk meningkatkan
            pemahaman pengguna melalui latihan soal interaktif. Dengan fitur real-time scoring dan leaderboard,
            EduKis membantu pengguna belajar secara kompetitif dan menyenangkan.
        </p>
    </div>
</section>

{{-- BERITA --}}
<section class="py-5 bg-light" id="news-section">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Berita EduKis</h2>
        </div>

        <div class="row g-4">
            @if ($beritas->count() > 0)
                <div class="col-lg-6">
                    <div class="card news-card">
                        @if ($beritas[0]->gambar)
                            <a href="{{ route('user.berita.show', $beritas[0]->id) }}">
                                <img src="{{ asset('storage/' . $beritas[0]->gambar) }}"
                                    class="card-img-top news-img">
                            </a>
                        @endif

                        <div class="card-body d-flex flex-column">
                            <h4 class="fw-bold">
                                <a href="{{ route('user.berita.show', $beritas[0]->id) }}"
                                    class="text-decoration-none text-dark">
                                    {{ $beritas[0]->judul }}
                                </a>
                            </h4>
                            <p class="text-muted">{{ Str::limit($beritas[0]->isi, 150) }}</p>
                            <a href="{{ route('user.berita.show', $beritas[0]->id) }}"
                                class="mt-auto btn btn-outline-primary btn-sm">
                                Baca Selengkapnya →
                            </a>
                        </div>
                    </div>
                </div>
            @endif

            <div class="col-lg-6">
                <div class="row g-4">
                    @foreach ($beritas->skip(1)->take(4) as $berita)
                        <div class="col-md-6">
                            <div class="card news-card">
                                @if ($berita->gambar)
                                    <a href="{{ route('user.berita.show', $berita->id) }}">
                                        <img src="{{ asset('storage/' . $berita->gambar) }}"
                                            class="card-img-top news-img-small">
                                    </a>
                                @endif

                                <div class="card-body d-flex flex-column">
                                    <h6 class="fw-bold">
                                        <a href="{{ route('user.berita.show', $berita->id) }}"
                                            class="text-dark text-decoration-none">
                                            {{ $berita->judul }}
                                        </a>
                                    </h6>
                                    <p class="text-muted">{{ Str::limit($berita->isi, 80) }}</p>
                                    <a href="{{ route('user.berita.show', $berita->id) }}"
                                        class="mt-auto btn btn-outline-primary btn-sm">
                                        Baca →
                                    </a>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('user.berita.index') }}" class="btn btn-primary">
                Lihat Semua Berita
            </a>
        </div>
    </div>
</section>

{{-- GALERI --}}
<section class="gallery-section py-5">
    <div class="container">
        <div class="text-center mb-5">
            <h2 class="section-title">Galeri EduKis</h2>
            <p class="section-description">Dokumentasi kegiatan EduKis</p>
        </div>

        <div class="gallery-grid">
            @foreach ($galeris->take(6) as $galeri)
                <div class="gallery-item">
                    <img src="{{ asset('storage/' . $galeri->gambar) }}" class="gallery-image">
                </div>
            @endforeach
        </div>

        <div class="text-center mt-5">
            <a href="{{ route('user.galeri.index') }}" class="btn btn-outline-primary">
                Lihat Semua Galeri
            </a>
        </div>
    </div>
</section>

{{-- STYLE --}}
<style>
:root {
    --primary: #2563eb;
    --secondary: #1e40af;
    --light: #f1f5f9;
}

.hero-section {
    background: linear-gradient(135deg, #dbeafe, #bfdbfe);
}

.hero-title {
    font-size: 3rem;
    font-weight: bold;
    color: var(--secondary);
}

.hero-subtitle {
    color: #6b7280;
    letter-spacing: 2px;
}

.hero-description {
    color: #4b5563;
    max-width: 500px;
}

.section-title {
    font-size: 2.3rem;
    font-weight: bold;
    color: var(--secondary);
}

.section-description {
    color: #6b7280;
    max-width: 600px;
    margin: auto;
}

.btn-primary {
    background: var(--primary);
    border: none;
}

.btn-primary:hover {
    background: var(--secondary);
}

.news-card {
    border-radius: 15px;
    overflow: hidden;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.news-card:hover {
    transform: translateY(-5px);
}

.news-img {
    height: 300px;
    object-fit: cover;
}

.news-img-small {
    height: 150px;
    object-fit: cover;
}

.gallery-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
    gap: 15px;
}

.gallery-image {
    width: 100%;
    height: 200px;
    object-fit: cover;
    border-radius: 10px;
}
</style>

@endsection