@extends('admin.layouts.app')

@section('title', 'Hasil Skrining')

@section('content')
<div class="container">
    <h1>Daftar Hasil Skrining</h1>

    <table class="table table-bordered">
        <thead class="table-success text-center">
            <tr>
                <th>ID</th>
                <th>Nama Pengguna</th>
                <th>Skor</th>
                <th>Status</th>
                <th>Tanggal Skrining</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @foreach ($skrining as $data)
                <tr>
                    <td>{{ $data->id }}</td>
                    <td>{{ $data->user->username ?? '-' }}</td>
                    <td>{{ $data->total_skor }}</td>
                    <td>
                        @php
                            $total_skor = $data->total_skor;
                            if ($total_skor <= 15) {
                                $status = 'Aman';
                            } elseif ($total_skor <= 30) {
                                $status = 'Perlu Bimbingan';
                            } elseif ($total_skor <= 40) {
                                $status = 'Dalam Pengawasan';
                            } else {
                                $status = 'Harus dalam penanganan';
                            }
                        @endphp
                        {{ $status }}
                    </td>
                    <td>{{ $data->created_at->format('d-m-Y') }}</td>
                    <td>
                        <a href="{{ route('admin.hasiltes', $data->id) }}" class="btn btn-sm btn-info">Lihat</a>
                        <form action="{{ url('/skrining/' . $data->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus data ini?')" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
