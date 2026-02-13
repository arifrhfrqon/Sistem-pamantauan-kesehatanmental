@extends('pembimbing.layouts.app')

@section('title', 'Profil') 

@section('content') 
<div class="container text-center">
    <div class="row">
        <div class="container">
            <div class="card mt-3">
                <div class="card-body">
                    <div class="card-title" style="text-align: center">Profil Saya</div>
                    <div class="row">
                    </div>

                    <div class="row">
                        <div class="col">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <thead class="table-success text-center">
                                        <tr>
                                            <th>Username</th>
                                            <th>Email</th>
                                            <th>Tanggal Lahir</th>
                                            <th>Alamat</th>
                                            <th>No HP</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <tr>
                                            <td>{{ $user->username }}</td>
                                            <td>{{ $user->email }}</td>
                                            <td>{{ \Carbon\Carbon::parse($user->tgl_lahir)->locale('id')->translatedFormat('j F Y') }}</td>
                                            <td>{{ $user->alamat }}</td>
                                            <td>{{ $user->no_hp }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection