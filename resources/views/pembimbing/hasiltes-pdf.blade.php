<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Hasil Tes PDF</title>
    <style>
        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background-color: #f8f9fa;
            color: #333;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
        }
        .title {
            text-align: center;
            color: #2e7d32;
            margin-bottom: 40px;
        }
        .card {
            background: #ffffff;
            border: 1px solid #c8e6c9;
            border-left: 6px solid #66bb6a;
            margin-bottom: 25px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }
        .card-header {
            background-color: #a5d6a7;
            color: #1b5e20;
            padding: 12px 20px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            flex-wrap: wrap;
        }
        .card-body {
            padding: 15px 20px;
        }
        .question {
            font-weight: 600;
            margin-top: 10px;
        }
        .answer {
            margin-left: 15px;
            font-style: italic;
            color: #555;
        }
        hr {
            margin-top: 30px;
            margin-bottom: 30px;
            border: 0;
            height: 1px;
            background: #e0e0e0;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="title">Laporan Hasil Tes Pengguna</h2>

        @foreach($hasiltes as $result)
            <div class="card">
                <div class="card-header">
                    <div><strong>{{ $result->user->username ?? 'User tidak ditemukan' }}</strong></div>
                    <div>{{ $result->created_at->format('d M Y') }}</div>
                    <div>Skor: <strong>{{ $result->total_skor }}</strong></div>
                </div>
                <div class="card-body">
                    @foreach($result->jawaban as $key => $jawaban)
                        <p class="question">Pertanyaan {{ $key + 1 }}: {{ $pertanyaan[$key] ?? 'Pertanyaan tidak ditemukan' }}</p>
                        <p class="answer">Jawaban: {{ $jawaban }}</p>
                    @endforeach
                </div>
            </div>
        @endforeach
    </div>
</body>
</html>
