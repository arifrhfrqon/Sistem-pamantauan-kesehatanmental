@extends('admin.layouts.app')

@section('title', 'Home') 

@section('content') 
<div class="container">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1 class="mt-4 text-primary">🏡 Dashboard Admin</h1>
            <p class="lead">Selamat datang di dashboard admin Sistem Informasi Konsultasi Kesehatan Mental.</p>
            <hr class="my-4">
        </div>
    </div>

    <div class="row mt-4">
        <!-- Statistik Konsultasi -->
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-lg border-0 rounded-lg h-100">
                <div class="card-body">
                    <h2 class="text-success">📊 Statistik Konsultasi</h2>
                    <p class="lead">Menampilkan jumlah sesi konsultasi yang telah dilakukan, jumlah pengguna aktif, dan status konsultasi.</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">✅ Total Konsultasi: {{ $totalKonsultasi }}</li>
                        <li class="list-group-item">✅ Konsultasi dalam Proses: {{ $konsultasiInProgress }}</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Pengelolaan Pengguna -->
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-lg border-0 rounded-lg h-100">
                <div class="card-body">
                    <h2 class="text-info">👥 Pengelolaan Pengguna</h2>
                    <p class="lead">Pantau dan kelola pengguna yang terdaftar dalam sistem.</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">✅ Total Pengguna Terdaftar: {{ $totalUsers }}</li>
                        <li class="list-group-item">✅ Pengguna Baru Terdaftar: {{ $newUsers }}</li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Pengelolaan Pembimbing -->
        <div class="col-lg-4 col-md-6">
            <div class="card shadow-lg border-0 rounded-lg h-100">
                <div class="card-body">
                    <h2 class="text-warning">👨‍🏫 Pengelolaan Pembimbing</h2>
                    <p class="lead">Kelola pembimbing dan pantau sesi konsultasi yang mereka tangani.</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">✅ Total Pembimbing: {{ $totalPembimbing }}</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4 mb-4">
        <!-- Laporan Evaluasi -->
        <div class="col-md-12">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-body">
                    <h2 class="text-danger">📋 Laporan Evaluasi</h2>
                    <p class="lead">Laporan evaluasi sesi konsultasi dan hasil skrining yang telah dilakukan.</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">
                            <a class="text-decoration-none" href="{{ route('datakonsultasi') }}">
                                ✅ Evaluasi Konsultasi
                            </a>
                        </li>
                        <li class="list-group-item">
                            <a class="text-decoration-none" href="{{ route('datahasilskrining') }}">
                                ✅ Hasil Skrining Mental
                            </a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection
