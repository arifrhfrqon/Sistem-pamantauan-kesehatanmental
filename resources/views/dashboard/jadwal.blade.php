@extends('dashboard.layouts.app')

@section('title', 'Jadwal') 

@section('content') 
<div class="container">
    <div class="row">
        <div class="col-md-12">
            <h1 class="mt-4">📋 Daftar Pembimbing</h1>
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>No</th>
                        <th>NIP</th>
                        <th>Nama Pembimbing</th>
                        <th>Sesi</th>
                        <th>Ruangan</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($jadwals as $key => $jadwals)
                        <tr>
                            <td>{{ $key + 1 }}</td>
                            <td>{{ $jadwals->nip }}</td>
                            <td>{{ $jadwals->nama_pembimbing }}</td>
                            <td>{{ $jadwals->sesi }}</td>
                            <td>{{ strtoupper($jadwals->ruangan) }}</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
