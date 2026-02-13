@extends('pembimbing.layouts.app')

@section('title', 'Edit User') 

@section('content')
<div class="container">
    <h1>Edit User</h1>

    <form action="{{ url('/infousers/' . $users->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Username</label>
            <input type="text" name="username" class="form-control" value="{{ old('name', $users->username) }}" required>
        </div>

        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $users->email) }}" required>
        </div>
        <div class="mb-3">
            <label>Alamat</label>
            <input type="text" name="alamat" class="form-control" value="{{ old('alamat', $users->alamat) }}" required>
        </div>
        <div class="mb-3">
            <label>Tanggal Lahir</label>
            <input type="date" name="tgl_lahir" class="form-control" value="{{ old('tgl_lahir', $users->tgl_lahir) }}" required>
        </div>
        <div class="mb-3">
            <label>NO HP</label>
            <input type="text" name="no_hp" class="form-control" value="{{ old('no_hp', $users->no_hp) }}" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ url('/infouser') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
