@extends('layouts.frontend')

@section('content')
@include('layouts.ucer.header')
<div class="site-blocks-cover overlay d-flex justify-content-center align-items-center" 
     style="background-image: url({{ asset('storage/ASET/img-5.png') }}); height: 60vh;" 
     data-aos="fade" 
     id="hero-section">
  <div class="container text-left">
    <h1 class="text-uppercase text-white fw-bold" data-aos="fade-up">
      Kontak Kami
    </h1>
  </div>
</div>



<!-- Contact Section -->
<section class="site-section bg-light" id="contact-section" data-aos="fade">
  <div class="container">
    <!-- Judul -->
    <div class="row mb-5">
      <div class="col-12 text-center">
        <h2 class="section-title mb-3">KONTAK KAMI</h2>
      </div>
    </div>

    {{-- Alert jika sukses --}}
    @if(session('success'))
      <div class="alert alert-success text-center">
        {{ session('success') }}
      </div>
    @endif

    <!-- Form -->
    <div class="row justify-content-center">
      <div class="col-md-12">
        <form action="{{ route('user.contact.store') }}" method="POST" class="p-4 bg-white rounded shadow-sm">
          @csrf
          <div class="row">
            <!-- Kiri -->
            <div class="col-md-6">
              <div class="form-group mb-3">
                <input type="text" name="subject" class="form-control" placeholder="Subject" required>
              </div>
              <div class="form-group mb-3">
                <input type="text" name="name" class="form-control" placeholder="Nama" required>
              </div>
              <div class="form-group mb-3">
                <input type="email" name="email" class="form-control" placeholder="Email" required>
              </div>
            </div>

            <!-- Kanan -->
            <div class="col-md-6">
              <div class="form-group h-100">
                <textarea name="message" rows="7" class="form-control h-100" placeholder="Message" required></textarea>
              </div>
            </div>
          </div>

          <div class="form-group mt-3">
            <button type="submit" class="btn btn-dark w-100 py-2">KIRIM</button>
          </div>
        </form>
      </div>
    </div>

    <!-- Info Kontak -->
    <div class="row text-center mt-5">
      <div class="col-md-4 mb-4">
        <div class="p-3">
          <div class="mb-3">
            <img src="{{ asset('storage/ASET/email.png') }}" alt="Email Icon" class="mb-3" style="width:60px;">
          </div>
          <h5>EMAIL</h5>
          <p>tastyfoods@gmail.com</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="p-3">
          <div class="mb-3">
            <img src="{{ asset('storage/ASET/telepon.png') }}" alt="Phone Icon" class="mb-3" style="width:60px;">
          </div>
          <h5>PHONE</h5>
          <p>+62 819 3456 7890</p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="p-3">
          <div class="mb-3">
            <img src="{{ asset('storage/ASET/location.png') }}" alt="Location Icon" class="mb-3" style="width:60px;">
          </div>
          <h5>LOCATION</h5>
          <p>Kota Bandung, Jawa Barat</p>
        </div>
      </div>
    </div>

    <!-- Google Maps -->
    <div class="row mt-5">
      <div class="col-12">
        <iframe 
          src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3959.195649711793!2d107.60981!3d-6.914744!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e65d1bb00e8f%3A0x301e8f1fc28a6c0!2sBandung!5e0!3m2!1sid!2sid!4v1662629637852!5m2!1sid!2sid" 
          width="100%" height="350" 
          style="border:0;" 
          allowfullscreen="" 
          loading="lazy">
        </iframe>
      </div>
    </div>
  </div>
</section>
@endsection
