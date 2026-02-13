@extends('dashboard.layouts.app')

@section('title', 'Skrining') 

@section('content') 
<div class="container mt-5">
    <div class="card shadow rounded-4">
        <div class="card-header bg-primary text-white text-center">
            <h4>Skrining Kesehatan Mental</h4>
            <p class="mb-0">Silakan isi pertanyaan di bawah ini sesuai kondisi Anda dalam 7 hari terakhir</p>
        </div>
        <div class="card-body p-4">
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            <form action="{{ route('skrining.submit') }}" method="POST">
                @csrf

                @php
                    $pertanyaan = [
                        'Saya merasa cemas tanpa alasan yang jelas.',
                        'Saya merasa sedih atau putus asa.',
                        'Saya sulit tidur atau sering terbangun di malam hari.',
                        'Saya merasa mudah marah atau tersinggung.',
                        'Saya kehilangan minat dalam aktivitas yang biasa saya nikmati.',
                        'Saya merasa lelah tanpa melakukan banyak hal.',
                        'Saya merasa sulit untuk berkonsentrasi.',
                        'Saya sering merasa takut terhadap sesuatu yang tidak jelas.',
                        'Saya mengalami sakit kepala atau gangguan fisik tanpa sebab medis.',
                        'Saya merasa diri saya tidak berharga.',
                        'Saya menarik diri dari keluarga atau teman.',
                        'Saya merasa hidup ini tidak berarti.',
                        'Saya merasa terlalu gelisah untuk duduk diam.',
                        'Saya mengalami perubahan nafsu makan.',
                        'Saya merasa sulit mengendalikan emosi saya.',
                    ];
                    shuffle($pertanyaan);
                @endphp

                <style>
                    .option-btn input[type="radio"] {
                        display: none;
                    }
                    .option-btn label {
                        display: block;
                        padding: 10px;
                        border-radius: 8px;
                        border: 2px solid #ccc;
                        text-align: center;
                        cursor: pointer;
                        transition: 0.3s;
                    }
                    .option-btn input[type="radio"]:checked + label {
                        background-color: #0d6efd;
                        color: white;
                        border-color: #0d6efd;
                    }
                </style>

                @foreach($pertanyaan as $i => $text)
                    <div class="mb-4 p-3 border rounded bg-light">
                        <label class="fw-bold fs-5 d-block mb-3">{{ $i+1 }}. {{ $text }}</label>
                        <div class="row option-btn">
                            <div class="col-md-3 col-6 mb-2">
                                <input type="radio" id="q{{ $i }}a" name="jawaban[{{ $i }}]" value="1" required>
                                <label for="q{{ $i }}a">A. Tidak Pernah</label>
                            </div>
                            <div class="col-md-3 col-6 mb-2">
                                <input type="radio" id="q{{ $i }}b" name="jawaban[{{ $i }}]" value="2">
                                <label for="q{{ $i }}b">B. Kadang-kadang</label>
                            </div>
                            <div class="col-md-3 col-6 mb-2">
                                <input type="radio" id="q{{ $i }}c" name="jawaban[{{ $i }}]" value="3">
                                <label for="q{{ $i }}c">C. Sering</label>
                            </div>
                            <div class="col-md-3 col-6 mb-2">
                                <input type="radio" id="q{{ $i }}d" name="jawaban[{{ $i }}]" value="4">
                                <label for="q{{ $i }}d">D. Selalu</label>
                            </div>
                        </div>
                    </div>
                @endforeach


                <button type="submit" class="btn btn-primary w-100 py-2 fs-5">Kirim Jawaban</button>
            </form>
        </div>
    </div>
</div>
@endsection
