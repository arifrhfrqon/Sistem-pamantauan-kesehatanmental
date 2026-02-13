@extends('dashboard.layouts.app')

@section('title', 'Skor') 

@section('content') 
<div class="container mt-5 text-center">
    <div class="card p-4 shadow rounded-4">
        <h3>Hasil Skrining Anda</h3>
        <p>Total Skor Anda: <strong>{{ $totalSkor }}</strong></p>

        @if ($totalSkor <= 25)
            <p class="text-success">✅ Kesehatan mental Anda dalam kondisi baik.</p>
        @elseif ($totalSkor <= 40)
            <p class="text-warning">⚠️ Perlu perhatian lebih terhadap kondisi mental Anda.</p>
        @else
            <p class="text-danger">🚨 Disarankan untuk berkonsultasi dengan tenaga profesional.</p>
        @endif

        <a href="{{ route('skrining') }}" class="btn btn-outline-primary mt-3">Ulangi Tes</a>
    </div>
</div>
@endsection
