@extends('admin.layouts.app')

@section('title', 'Skrining')

@section('content')
<div class="container">
    <h3 class="mb-4">Hasil Tes Pengguna</h3>

    @if(session('error'))
        <div class="alert alert-warning">
            {{ session('error') }}
        </div>
    @endif

    <a href="{{ route('admin.hasiltes-pdf') }}" class="btn btn-sm btn-success mb-3">
        <i class="bi bi-file-earmark-pdf"></i> Cetak PDF
    </a>

    @foreach($hasiltes as $result)
    <div class="card mb-3">
        <div class="card-header bg-primary text-white">
            <strong>{{ $result->user->username ?? 'User tidak ditemukan' }}</strong> 
            | {{ $result->created_at->format('d M Y') }} 
            | Skor: {{ $result->total_skor }}
        </div>
        <div class="card-body">
            @foreach($result->jawaban as $key => $jawaban)
                <p><strong>P{{ $key + 1 }}:</strong> {{ $pertanyaan[$key] ?? '-' }}<br>
                   <strong>Jawaban:</strong> {{ $jawaban }}</p>
            @endforeach
        </div>
    </div>
    @endforeach

</div>

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
@endsection
