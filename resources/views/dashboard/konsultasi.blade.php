@extends('dashboard.layouts.app')

@section('title', 'Konsultasi') 

@section('content') 
<div class="container mt-4">
    <h4 class="mb-4 text-primary">Form Konsultasi Online</h4>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('konsultasi.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="pembimbing_id" class="form-label">Pilih Pembimbing</label>
            <select name="pembimbing_id" id="pembimbing_id" class="form-select" required>
                <option value="">-- Pilih --</option>
                @foreach($pembimbings as $pembimbing)
                    <option value="{{ $pembimbing->id }}">{{ $pembimbing->username }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label for="pesan" class="form-label">Curhat / Pesan Konsultasi</label>
            <textarea name="pesan" id="pesan" rows="6" class="form-control" required placeholder="Tulis pesanmu di sini..."></textarea>
        </div>

        <input type="hidden" name="status" value="tersampaikan">

        <button type="submit" class="btn btn-success">Kirim Konsultasi</button>
    </form>
</div>
@endsection
