@extends('layouts.app')

@section('title', '- Home')

@section('content')
<div class="container">
    <div class="header">
        <!-- Foto Profil dengan huruf N -->
        <div style="width: 150px; height: 150px; margin: 0 auto 20px; background: linear-gradient(135deg, #667eea, #764ba2); border-radius: 50%; display: flex; align-items: center; justify-content: center; overflow: hidden;">
            <span style="font-size: 70px; color: white; font-weight: bold;">N</span>
        </div>
        
        <h1>Novi Anggraeni</h1>
        <p>Pengembang Perangkat Lunak & Game</p>
    </div>

    <div class="content">
        <div style="text-align: center; padding: 40px;">
            <h2 style="color: #667eea; margin-bottom: 20px;">✨ Selamat Datang di Portfolio Saya ✨</h2>
            <p style="color: #555; max-width: 600px; margin: 0 auto;">
                Halo! Selamat datang di website portfolio saya. 
                Silakan jelajahi halaman About, Skills, Experiences, Projects, dan Contact untuk mengenal saya lebih lanjut.
            </p>
        </div>
    </div>
</div>
@endsection