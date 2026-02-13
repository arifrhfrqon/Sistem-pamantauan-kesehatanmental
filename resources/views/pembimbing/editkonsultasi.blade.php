@extends('pembimbing.layouts.app')

@section('title', 'Edit Konsultasi')

@section('content')
<div class="container">
    <h1>Edit Konsultasi</h1>

    <form action="{{ route('pembimbing.updatekonsultasi', $konsultasi->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="user_id" class="form-label">Pengguna</label>
            <select class="form-control" readonly>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $user->id == $konsultasi->user_id ? 'selected' : '' }}>
                        {{ $user->username }}
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="user_id" value="{{ $konsultasi->user_id }}">
        </div>

        <div class="mb-3">
            <label for="pembimbing_id" class="form-label">Pembimbing</label>
            <select class="form-control" readonly>
                @foreach($pembimbing as $bimbing)
                    <option value="{{ $bimbing->id }}" {{ $bimbing->id == $konsultasi->pembimbing_id ? 'selected' : '' }}>
                        {{ $bimbing->username }}
                    </option>
                @endforeach
            </select>
            <input type="hidden" name="pembimbing_id" value="{{ $konsultasi->pembimbing_id }}">
        </div>


        <div class="mb-3">
            <label for="pesan" class="form-label">Pesan</label>
            <textarea name="pesan" class="form-control" readonly>{{ old('pesan', $konsultasi->pesan) }}</textarea>
        </div>
        <div class="mb-3">
            <label for="status" class="form-label">Status</label>
            <select name="status" class="form-control" required>
                <option value="tersampaikan" {{ $konsultasi->status == 'tersampaikan' ? 'selected' : '' }}>Tersampaikan</option>
                <option value="pending" {{ $konsultasi->status == 'pending' ? 'selected' : '' }}>Pending</option>
                <option value="selesai" {{ $konsultasi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="balasan" class="form-label">Balasan</label>
            <textarea name="balasan" class="form-control" required>{{ old('balasan', $konsultasi->balasan) }}</textarea>
        </div>

        <div class="mb-3">
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('datakonsultasipembimbing') }}" class="btn btn-secondary">Batal</a>
        </div>
    </form>
</div>
@endsection