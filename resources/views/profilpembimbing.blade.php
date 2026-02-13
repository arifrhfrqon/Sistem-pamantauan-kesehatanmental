@extends('layouts.app')

@section('title', 'Lihat Profil') 

@section('content')
<section class="container py-5" id="profil-pembimbing">
  <div class="text-center mb-5">
    <h2 class="fw-bold">👩‍🏫 Daftar Pembimbing</h2>
    <p class="text-muted">Kenali para pembimbing yang siap membantu Anda dalam sesi konsultasi.</p>
  </div>
  
  <div class="row g-4">

    <div class="col-md-6 col-lg-4">
      <div class="card shadow-lg border-0 rounded-4 h-100 text-center">
        <img src="img\logo potrait.png" class="card-img-top rounded-top-4" alt="Foto Pembimbing">
        <div class="card-body">
          <h5 class="card-title">Ust. M. Atho'ilah Habibi</h5>
          <p class="text-muted mb-2">Pengasuh Pondok</p>
          <p class="card-text">Berpengalaman dalam konseling remaja & anak anak.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card shadow-lg border-0 rounded-4 h-100 text-center">
        <img src="img\logo potrait.png" class="card-img-top rounded-top-4" alt="Foto Pembimbing">
        <div class="card-body">
          <h5 class="card-title">Ust. Ahmad Rijal</h5>
          <p class="text-muted mb-2">Pembimbing</p>
          <p class="card-text">Sebutkan keluh kesahmu dan saya mendengerkanmu.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card shadow-lg border-0 rounded-4 h-100 text-center">
        <img src="img\logo potrait.png" class="card-img-top rounded-top-4" alt="Foto Pembimbing">
        <div class="card-body">
          <h5 class="card-title">Ust. Thariq Akbar</h5>
          <p class="text-muted mb-2">Pembimbing</p>
          <p class="card-text">Membantu menangani masalah emosi dan keseimbangan kehidupan.</p>
        </div>
      </div>
    </div>

    <div class="col-md-6 col-lg-4">
      <div class="card shadow-lg border-0 rounded-4 h-100 text-center">
        <img src="img\logo potrait.png" class="card-img-top rounded-top-4" alt="Foto Pembimbing">
        <div class="card-body">
          <h5 class="card-title">Ust. M. Faisal Rizky</h5>
          <p class="text-muted mb-2">Pembimbing</p>
          <p class="card-text">Membantu menangani masalah kecemasan berlebih.</p>
        </div>
      </div>
    </div>
  </div>
</section>

@endsection
