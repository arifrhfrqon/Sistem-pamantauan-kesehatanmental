@extends('dashboard.layouts.app')

@section('title', 'Hasil Tes') 

@section('content') 
<div class="container mt-5">
    <h3 class="mb-4 text-primary"><i class="bi bi-clipboard-heart"></i> Riwayat Skrining Kesehatan Mental</h3>

    @forelse($skriningResults as $result)
        <div class="card shadow-sm border-0 mb-4">
            <div class="card-header bg-success text-white d-flex justify-content-between align-items-center">
                <span><i class="bi bi-calendar-event"></i> {{ $result->created_at->format('d M Y') }}</span>
                <span class="badge bg-light text-dark">
                    Total Skor: <strong>{{ $result->total_skor }}</strong>
                </span>
            </div>
            <div class="card-body">
                <p class="fw-bold text-secondary mb-2"><i class="bi bi-question-circle"></i> Jawaban:</p>
                <div class="row row-cols-1 row-cols-md-3 g-2">
                    @foreach($result->jawaban as $key => $jawaban)
                        <div class="col">
                            <div class="alert alert-secondary py-2 px-3 mb-1">
                                <strong>P{{ $key + 1 }}:</strong> {{ $pertanyaan[$key] }}<br>
                                <strong>Jawaban:</strong> {{ $jawaban }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @empty
        <div class="alert alert-info text-center">
            Belum ada hasil skrining ditemukan.
        </div>
    @endforelse
</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">

@endsection
