@extends('pembimbing.layouts.app')

@section('title', 'User') 

@section('content')

<div class="container">
    <h1>Daftar User</h1>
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
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
