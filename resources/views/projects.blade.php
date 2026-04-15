@extends('layouts.app')

@section('title', '- Projects')

@section('content')
<div class="container">
    <div class="header">
        <h1>Proyek Saya</h1>
        <p>My Projects</p>
    </div>

    <div class="content">
        <style>
            .project-card {
                background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
                color: white;
                padding: 30px;
                border-radius: 15px;
                transition: transform 0.3s ease;
            }
            .project-card:hover {
                transform: translateY(-5px);
                box-shadow: 0 15px 40px rgba(102,126,234,0.4);
            }
            .project-score {
                display: inline-block;
                background: rgba(255,255,255,0.2);
                padding: 5px 15px;
                border-radius: 20px;
                font-size: 0.9rem;
                margin: 15px 0;
            }
            .project-tag {
                background: rgba(255,255,255,0.2);
                padding: 5px 10px;
                border-radius: 5px;
                font-size: 0.8rem;
                display: inline-block;
                margin-right: 10px;
            }
        </style>

        <h2 style="color: #667eea; margin-bottom: 30px;">🎮 PROJECTS</h2>
        
        <div class="project-card">
            <h3 style="font-size: 1.8rem;">Crash Bandicoot!</h3>
            <div class="project-score">🏆 Score: 0</div>
            <p style="line-height: 1.8; margin-bottom: 20px;">
                Crash Bandicoot! adalah game platformer dimana kita harus melewati berbagai rintangan 
                untuk mencapai pintu kemenangan. Pemain ditantang untuk melompat, menghindar, dan mengatur timing 
                dengan tepat agar bisa menyelesaikan setiap level.
            </p>
            <div>
                <span class="project-tag">🎯 Platformer</span>
                <span class="project-tag">🔥 Action</span>
                <span class="project-tag">🎮 Game</span>
            </div>
        </div>
    </div>
</div>
@endsection