@extends('dashboard.layouts.app')

@section('title', 'Data Konsultasi Saya')

@section('content')
<div class="container">
    <h1>Daftar Konsultasi</h1>

    <table class="table table-bordered">
        <thead class="table-success text-center">
            <tr>
                <th>ID</th>
                <th>Pengguna</th>
                <th>Pembimbing</th>
                <th>Pesan</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th>Balasan</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($konsultasi as $item)
                <tr>
                    <td>{{ $item->id }}</td>
                    <td>{{ $item->user->username ?? '-' }}</td>
                    <td>{{ $item->pembimbing->username ?? '-' }}</td>
                    <td>{{ Str::limit($item->pesan, 50) }}</td>
                    <td>{{ ucfirst($item->status) }}</td>
                    <td>{{ $item->created_at->format('d-m-Y') }}</td>
                    <td>{{ $item->balasan }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
