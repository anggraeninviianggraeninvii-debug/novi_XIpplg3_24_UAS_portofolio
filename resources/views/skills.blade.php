@extends('layouts.app')

@section('title', '- Skills')

@section('content')
<div class="container">
    <div class="header">
        <h1>Keahlian Saya</h1>
        <p>My Skills & Expertise</p>
    </div>

    <div class="content">
        <style>
            .skill-item {
                margin-bottom: 25px;
            }
            .skill-header {
                display: flex;
                justify-content: space-between;
                margin-bottom: 8px;
                color: #333;
                font-weight: 500;
            }
            .progress-bar {
                background: #e0e0e0;
                height: 12px;
                border-radius: 6px;
                overflow: hidden;
            }
            .progress {
                background: linear-gradient(90deg, #667eea, #764ba2);
                height: 100%;
                border-radius: 6px;
                width: 0;
                animation: slideIn 1s ease forwards;
            }
            @keyframes slideIn {
                from { width: 0; }
                to { width: var(--width); }
            }
        </style>

        <h2 style="color: #667eea; margin-bottom: 30px;">💻 SKILLS</h2>
        
        <div class="skill-item">
            <div class="skill-header">
                <span>JavaScript / HTML / CSS</span>
                <span>45%</span>
            </div>
            <div class="progress-bar">
                <div class="progress" style="--width: 45%; width: 45%"></div>
            </div>
        </div>
        
        <div class="skill-item">
            <div class="skill-header">
                <span>Bermain Basket</span>
                <span>45%</span>
            </div>
            <div class="progress-bar">
                <div class="progress" style="--width: 45%; width: 45%"></div>
            </div>
        </div>

        <div class="skill-item">
            <div class="skill-header">
                <span>PHP / Laravel</span>
                <span>30%</span>
            </div>
            <div class="progress-bar">
                <div class="progress" style="--width: 30%; width: 30%"></div>
            </div>
        </div>
    </div>
</div>
@endsection