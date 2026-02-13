@extends('layouts.app')

@section('title', 'Panduan') 

@section('content')

<section class="container py-5" id="panduan-konsultasi">
  <div class="row justify-content-center">
    <div class="col-md-10 text-center">
      <h2 class="mb-4 fw-bold">🔍 Cara Mengakses Konsultasi Online</h2>
      <p class="mb-5 text-muted">Ikuti langkah mudah berikut untuk memulai konsultasi secara online melalui platform <strong>SIKonsul</strong>.</p>
    </div>
  </div>
  
  <div class="row g-4">
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow rounded-4">
        <div class="card-body text-center">
          <h5 class="card-title">1. Buka Website</h5>
          <p class="card-text">Kunjungi <strong>situs web atau datang ke ruang komputer</strong> dan akses.</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow rounded-4">
        <div class="card-body text-center">
          <h5 class="card-title">2. Login ke Akun</h5>
          <p class="card-text">Masukkan username & password Anda. Belum punya akun? Klik <em>Daftar</em> dan lengkapi data.</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow rounded-4">
        <div class="card-body text-center">
          <h5 class="card-title">3. Masuk ke Menu Konsultasi</h5>
          <p class="card-text">Pilih <strong>Konsultasi Online</strong> di menu utama dan pilih pembimbing yang cocok.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow rounded-4">
        <div class="card-body text-center">
          <h5 class="card-title">4. Isi Curahan Hati Kamu</h5>
          <p class="card-text">Curhat sepuasnya ya, jangan sampe kelewat.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow rounded-4">
        <div class="card-body text-center">
          <h5 class="card-title">5. Sampaikan Pertanyaan</h5>
          <p class="card-text">Tulis pertanyaan Anda atau mulai sesi konsultasi secara offline jika diperlukan.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow rounded-4">
        <div class="card-body text-center">
          <h5 class="card-title">6. Dapatkan Respon</h5>
          <p class="card-text">Tunggu balasan dari pembimbing. Notifikasi akan dikirimkan jika ada tanggapan baru. Stay tune ya.</p>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection