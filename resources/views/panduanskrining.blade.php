@extends('layouts.app')

@section('title', 'Panduan Tes Skrining')

@section('content')
<section class="container py-5" id="panduan-skrining">
  <div class="row justify-content-center">
    <div class="col-md-10 text-center">
      <h2 class="mb-4 fw-bold">🧠 Cara Melakukan Tes Skrining</h2>
      <p class="mb-5 text-muted">Ikuti langkah-langkah berikut untuk mengakses dan menyelesaikan tes skrining secara online melalui platform <strong>SIKonsul</strong>.</p>
    </div>
  </div>

  <div class="row g-4">
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow rounded-4 text-center">
        <div class="card-body">
          <h5 class="card-title">1. Login ke Akun Anda</h5>
          <p class="card-text">Masuk menggunakan akun yang telah terdaftar di platform SIKonsul.</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow rounded-4 text-center">
        <div class="card-body">
          <h5 class="card-title">2. Pilih Menu Tes Skrining</h5>
          <p class="card-text">Klik pada menu <strong>"Tes Skrining"</strong> yang tersedia di halaman dashboard pengguna.</p>
        </div>
      </div>
    </div>
    
    
    <div class="col-md-6 col-lg-4">
      <div class="card h-100 shadow rounded-4 text-center">
        <div class="card-body">
          <h5 class="card-title">3. Jawab Semua Pertanyaan</h5>
          <p class="card-text">Isi pertanyaan dengan jujur sesuai kondisi Anda saat ini.</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-6">
      <div class="card h-100 shadow rounded-4 text-center">
        <div class="card-body">
          <h5 class="card-title">4. Kirim Jawaban</h5>
          <p class="card-text">Klik tombol <strong>"Kirim"</strong> setelah semua pertanyaan terisi untuk mendapatkan hasilnya.</p>
        </div>
      </div>
    </div>
    
    <div class="col-md-6 col-lg-6">
      <div class="card h-100 shadow rounded-4 text-center">
        <div class="card-body">
          <h5 class="card-title">5. Lihat Hasil Tes</h5>
          <p class="card-text">Hasil tes akan ditampilkan secara otomatis.</p>
        </div>
      </div>
    </div>
  </div>
</section>
@endsection
