@extends('layouts.frontend')

@section('content')
@include('layouts.ucer.header')

<!-- Hero Section -->
<div class="site-blocks-cover overlay d-flex justify-content-center align-items-center"
    style="background-image: url({{ asset('storage/ASET/code.jpg') }}); height: 60vh;"
    data-aos="fade" id="hero-section">
    <div class="container text-left">
        <h1 class="text-uppercase text-white fw-bold" data-aos="fade-up">
            EduKis
        </h1>
        <p class="text-white mt-2">Platform Kuis Interaktif untuk Pembelajaran Digital</p>
    </div>
</div>

<!-- Section Tentang EduKis -->
<section class="site-section py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <h2 class="fw-bold">TENTANG EDUKIS</h2>
                <p>
                    EduKis adalah platform pembelajaran berbasis kuis interaktif yang dirancang untuk membantu
                    pengguna memahami materi dengan cara yang lebih menyenangkan dan efektif. Dengan sistem
                    kuis yang dinamis, pengguna dapat menguji pengetahuan mereka secara real-time.
                </p>
                <p>
                    EduKis juga menyediakan fitur leaderboard, penilaian otomatis, serta berbagai kategori soal
                    yang dapat digunakan oleh siswa maupun pengajar untuk meningkatkan kualitas belajar.
                </p>
            </div>
            <div class="col-md-6">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="{{ asset('storage/ASET/kiw.jpg') }}"
                            class="img-fluid rounded-3 shadow" alt="EduKis 1">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('storage/ASET/Study photo.jpg') }}"
                            class="img-fluid rounded-3 shadow" alt="EduKis 2">
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Section Visi -->
<section class="site-section bg-light py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <div class="row g-3">
                    <div class="col-6">
                        <img src="{{ asset('storage/ASET/study.jpg') }}"
                            class="img-fluid rounded-3 shadow" alt="Visi 1">
                    </div>
                    <div class="col-6">
                        <img src="{{ asset('storage/ASET/download (14).jpg') }}"
                            class="img-fluid rounded-3 shadow" alt="Visi 2">
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h2 class="fw-bold">VISI</h2>
                <p>
                    Menjadi platform pembelajaran digital terbaik yang memanfaatkan teknologi interaktif
                    untuk meningkatkan minat belajar serta pemahaman pengguna secara luas.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Section Misi -->
<section class="site-section py-5">
    <div class="container">
        <div class="row align-items-center mb-5">
            <div class="col-md-6">
                <h2 class="fw-bold">MISI</h2>
                <ul>
                    <li>Menyediakan sistem kuis interaktif yang mudah digunakan.</li>
                    <li>Membantu pengguna memahami materi dengan cara yang menyenangkan.</li>
                    <li>Menyediakan fitur penilaian otomatis dan leaderboard.</li>
                    <li>Mendukung pembelajaran digital yang fleksibel dan modern.</li>
                </ul>
            </div>
            <div class="col-md-6">
                <img src="{{ asset('storage/ASET/koko.jpg') }}"
                    class="img-fluid rounded-3 shadow" alt="Misi">
            </div>
        </div>
    </div>
</section>

@endsection