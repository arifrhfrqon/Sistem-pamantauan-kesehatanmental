@extends('pembimbing.layouts.app')

@section('title', 'Edit Jadwal')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mt-4">✏️ Edit Jadwal Pembimbing</h1>

            <form action="{{ route('pembimbing.updatejadwal', $jadwal->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="nip" class="form-label">NIP Pembimbing</label>
                    <input type="text" name="nip" class="form-control" value="{{ old('nip', $jadwal->nip) }}" required>
                </div>

                <div class="mb-3">
                    <label for="nama_pembimbing" class="form-label">Nama Pembimbing</label>
                    <input type="text" name="nama_pembimbing" class="form-control" value="{{ old('nama_pembimbing', $jadwal->nama_pembimbing) }}" required>
                </div>

                <div class="mb-3">
                    <label for="sesi" class="form-label">Sesi</label>
                    <input type="text" name="sesi" class="form-control" value="{{ old('sesi', $jadwal->sesi) }}" required>
                </div>

                <div class="mb-3">
                    <label for="ruangan" class="form-label">Ruangan</label>
                    <select name="ruangan" class="form-control" required>
                        <option value="a" {{ old('ruangan', $jadwal->ruangan) == 'A' ? 'selected' : '' }}>A</option>
                        <option value="b" {{ old('ruangan', $jadwal->ruangan) == 'B' ? 'selected' : '' }}>B</option>
                        <option value="c" {{ old('ruangan', $jadwal->ruangan) == 'C' ? 'selected' : '' }}>C</option>
                        <option value="d" {{ old('ruangan', $jadwal->ruangan) == 'D' ? 'selected' : '' }}>D</option>
                    </select>
                </div>

                <div class="mb-3">
                    <button type="submit" class="btn btn-primary">Simpan</button>
                    <a href="{{ route('pembimbing.jadwalpembimbing') }}" class="btn btn-secondary">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection