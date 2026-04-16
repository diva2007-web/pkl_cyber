@extends('layouts.admin')
@section('content')
<div class="page-breadcrumb mb-4">
  <div class="row">
      <div class="col-12 d-flex no-block align-items-center">
          <h4 class="page-title">Dashboard</h4>
      </div>
  </div>
</div>

<div class="container-fluid">
  <div class="row">
      <!-- Total Berita -->
      <div class="col-md-6 col-lg-4">
          <div class="card shadow border-0 rounded-lg">
              <div class="card-body d-flex align-items-center">
                  <div class="icon bg-success text-white rounded-circle p-3 mr-3">
                      <i class="mdi mdi-newspaper" style="font-size: 28px;"></i>
                  </div>
                  <div>
                      <h5 class="mb-0">Total Berita</h5>
                      <h2 class="font-weight-bold text-success">{{ $jumlahBerita }}</h2>
                  </div>
              </div>
          </div>
      </div>

      <!-- Total Galeri -->
      <div class="col-md-6 col-lg-4">
          <div class="card shadow border-0 rounded-lg">
              <div class="card-body d-flex align-items-center">
                  <div class="icon bg-info text-white rounded-circle p-3 mr-3">
                      <i class="mdi mdi-image-multiple" style="font-size: 28px;"></i>
                  </div>
                  <div>
                      <h5 class="mb-0">Total Gambar Galeri</h5>
                      <h2 class="font-weight-bold text-info">{{ $jumlahGaleri }}</h2>
                  </div>
              </div>
          </div>
      </div>

      <!-- Card tambahan (opsional) -->
      
  </div>
  <div>
    <h4>Selamat datang admin</h4>
  </div>
</div>
@endsection
