@extends('pembimbing.layouts.app')

@section('title', 'Jadwal') 

@section('content')
<div class="container">
    <h2 class="mb-4">➕ Tambah Jadwal Pembimbing</h2>

    <form action="{{ route('pembimbing.storejadwal') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="nip" class="form-label">NIP</label>
            <input type="text" name="nip" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="nama_pembimbing" class="form-label">Nama Pembimbing</label>
            <input type="text" name="nama_pembimbing" class="form-control" required>
        </div>

        <div class="mb-3">
            <label for="sesi" class="form-label">Sesi</label>
            <select name="sesi" class="form-select" required>
                <option value="">-- Pilih Sesi --</option>
                <option value="Pagi">Pagi</option>
                <option value="Siang">Siang</option>
                <option value="Sore">Sore</option>
                <option value="Malam">Malam</option>
            </select>
        </div>

        <div class="mb-3">
            <label for="ruangan" class="form-label">Ruangan</label>
            <select name="ruangan" class="form-control" required>
                <option value="">-- Pilih Ruangan --</option>
                <option value="a">A</option>
                <option value="b">B</option>
                <option value="c">C</option>
                <option value="d">D</option>
            </select>
        </div>


        <button type="submit" class="btn btn-success">Simpan Jadwal</button>
        <a href="{{ route('pembimbing.jadwalpembimbing') }}" class="btn btn-secondary">Kembali</a>
    </form>
</div>
@endsection
