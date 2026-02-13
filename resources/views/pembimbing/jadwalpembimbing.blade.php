@extends('pembimbing.layouts.app')

@section('title', 'Data Konsultasi')

@section('content')

<div class="container">
    <div class="row">
        <h1>📋 Daftar Jadwal Pembimbing</h1>
        <div class="col-md-12 d-flex justify-content-between align-items-center mt-4">
            <a href="{{ route('pembimbing.tambahjadwal') }}" class="btn btn-success">➕ Tambah Jadwal</a>
        </div>

        <div class="col-md-12 mt-3">
            <table class="table table-bordered table-striped">
                <thead class="table-dark text-center">
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Pembimbing</th>
                        <th>Sesi</th>
                        <th>Ruangan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jadwals as $key => $jadwal)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $jadwal->nip }}</td>
                            <td>{{ $jadwal->nama_pembimbing }}</td>
                            <td>{{ $jadwal->sesi }}</td>
                            <td>{{ strtoupper($jadwal->ruangan) }}</td>
                            <td class="text-center">
                                <a href="{{ route('pembimbing.editjadwal', $jadwal->id) }}" class="btn btn-primary btn-sm">✏️ Edit</a>
                                {{-- Optional: Tambahkan delete jika diperlukan --}}
                                 <form action="{{ route('destroyjadwal', $jadwal->id) }}" method="POST" class="d-inline">
                                    @csrf
                                    @method('DELETE')
                                    <button class="btn btn-danger btn-sm">🗑 Hapus</button>
                                </form> 
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>


@endsection
