@extends('admin.layouts.app')

@section('title', 'User') 

@section('content')

<div class="container">
    <h1>Daftar User</h1>
    <div class="mb-3">
        <a href="{{ url('/tambahuser') }}" class="btn btn-primary">+ Tambah User</a>
    </div>
    <table class="table table-bordered">
        <thead class="table-success text-center">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Email</th>
                <th>Alamat</th>
                <th>Tanggal Lahir</th>
                <th>Nomor HP</th>
                <th>Peran</th>
                <th>Tanggal Dibuat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($users as $user)
                <tr>
                    <td>{{ $user->id }}</td>
                    <td>{{ $user->username }}</td>
                    <td>{{ $user->email }}</td>
                    <td>{{ $user->alamat }}</td>
                    <td>{{ \Carbon\Carbon::parse($user->tgl_lahir)->format('d-m-Y') }}</td>
                    <td>{{ $user->no_hp }}</td>
                    <td>{{ $user->role }}</td>
                    <td>{{ $user->created_at->format('d-m-Y') }}</td>
                    <td>
                        <a href="{{ url('/users/' . $user->id . '/edit') }}" class="btn btn-sm btn-warning">Edit</a>
                        <form action="{{ url('/users/' . $user->id) }}" method="POST" style="display:inline-block;">
                            @csrf
                            @method('DELETE')
                            <button onclick="return confirm('Yakin hapus user ini?')" class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
