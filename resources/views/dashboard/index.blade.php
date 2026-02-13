@extends('dashboard.layouts.app')

@section('title', 'Home') 

@section('content') 
<div class="container">
    <div class="row">
        <div class="col-md-12 text-center">
            <h1 class="mt-4 text-primary">🏡 Beranda</h1>
            <p class="lead">Selamat datang di sistem informasi konsultasi kesehatan mental Pondok Pesantren Djannatul Huda.</p>
            <hr class="my-4">
        </div>
    </div>
    
    <div class="row mt-4">
        <div class="col-lg-6 col-md-6">
            <div class="card shadow-lg border-0 rounded-lg h-100">
                <div class="card-body">
                    <h2 class="text-success">📌 Ringkasan Layanan Konsultasi</h2>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">✅ Konsultasi dengan konselor atau ustaz pembimbing.</li>
                        <li class="list-group-item">✅ Sesi konsultasi online dan offline.</li>
                        <li class="list-group-item">✅ Privasi dan kenyamanan dijaga dalam setiap sesi.</li>
                        <li class="list-group-item">✅ Dukungan bagi santri dalam menjaga kesehatan mental.</li>
                        <li class="list-group-item">✅ Akses ke materi edukasi dan referensi kesehatan mental.</li>
                        <li class="list-group-item">✅ Ruang diskusi dan tanya-jawab seputar kesehatan mental.</li>
                    </ul>
                </div>
            </div>
        </div>
        
        <div class="col-lg-6 col-md-6">
            <div class="card shadow-lg border-0 rounded-lg h-100">
                <div class="card-body">
                    <h2 class="text-info">ℹ️ Informasi Penting</h2>
                    <p class="mb-2">Kesehatan mental adalah bagian penting dari kehidupan sehari-hari. Beberapa hal yang perlu diperhatikan:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">💡 Jangan ragu untuk berbicara dengan pembimbing jika merasa cemas atau stres.</li>
                        <li class="list-group-item">💡 Menjaga keseimbangan antara ibadah, belajar, dan istirahat sangat penting.</li>
                        <li class="list-group-item">💡 Ikuti sesi edukasi kesehatan mental yang tersedia.</li>
                        <li class="list-group-item">💡 Selalu dukung dan bantu teman yang membutuhkan.</li>
                        <li class="list-group-item">💡 Perhatikan pola tidur dan pola makan yang sehat.</li>
                        <li class="list-group-item">💡 Luangkan waktu untuk berolahraga atau melakukan aktivitas menyenangkan.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
    
    <div class="row mt-4 mb-4">
        <div class="col-md-12">
            <div class="card shadow-lg border-0 rounded-lg">
                <div class="card-body">
                    <h2 class="text-warning">🧘 Tips Menjaga Kesehatan Mental</h2>
                    <p class="mb-2">Beberapa kebiasaan yang dapat membantu menjaga kesehatan mental santri:</p>
                    <ul class="list-group list-group-flush">
                        <li class="list-group-item">🌿 Selalu bersyukur dan berdoa kepada Allah dalam setiap keadaan.</li>
                        <li class="list-group-item">🌿 Manajemen waktu yang baik antara belajar, ibadah, dan istirahat.</li>
                        <li class="list-group-item">🌿 Bersosialisasi dengan teman-teman untuk mengurangi rasa kesepian.</li>
                        <li class="list-group-item">🌿 Hindari tekanan berlebihan dengan membagi tugas menjadi bagian kecil.</li>
                        <li class="list-group-item">🌿 Jangan takut meminta bantuan ketika merasa sulit menghadapi sesuatu.</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
