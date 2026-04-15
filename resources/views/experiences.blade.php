@extends('layouts.app')

@section('title', '- Experiences')

@section('content')
<div class="container">
    <div class="header">
        <h1>Pengalaman Saya</h1>
        <p>My Experiences</p>
    </div>

    <div class="content">
        <style>
            .experience-card {
                background: #f8f9fa;
                padding: 25px;
                border-radius: 15px;
                margin-bottom: 25px;
                transition: transform 0.3s ease;
            }
            .experience-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }
        </style>

        <h2 style="color: #667eea; margin-bottom: 30px;">📝 EXPERIENCES</h2>
        
        <div class="experience-card">
            <p style="color: #555; line-height: 1.8;">
                💡 "Saya pernah membuat website sederhana menggunakan HTML, CSS, dan sedikit JavaScript. 
                Website tersebut berisi profil pribadi dan form kontak. 
                Tantangan terbesar adalah membuat tampilan yang responsif, tetapi dengan mencoba dan mencari referensi, 
                saya berhasil menyelesaikannya."
            </p>
        </div>
        
        <div class="experience-card">
            <p style="color: #555; line-height: 1.8;">
                💡 "Saat mengerjakan program, saya sering mengalami error yang membuat program tidak berjalan. 
                Salah satu pengalaman yang berkesan adalah ketika saya menghabiskan waktu berjam-jam hanya karena 
                kesalahan kecil seperti kurang tanda titik koma. Dari situ saya belajar pentingnya ketelitian 
                dan cara membaca error message."
            </p>
        </div>
    </div>
</div>
@endsection