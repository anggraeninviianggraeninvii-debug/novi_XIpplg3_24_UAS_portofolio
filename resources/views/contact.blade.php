@extends('layouts.app')

@section('title', '- Contact')

@section('content')
<div class="container">
    <div class="header">
        <h1>Hubungi Saya</h1>
        <p>Contact Me</p>
    </div>

    <div class="content">
        <style>
            .contact-info {
                display: flex;
                justify-content: space-around;
                flex-wrap: wrap;
                gap: 25px;
            }
            .contact-item {
                text-align: center;
                flex: 1;
                min-width: 200px;
                padding: 25px;
                background: #f8f9fa;
                border-radius: 15px;
                transition: transform 0.3s ease;
            }
            .contact-item:hover {
                transform: translateY(-5px);
                box-shadow: 0 10px 30px rgba(0,0,0,0.1);
            }
            .contact-item .icon {
                font-size: 2.5rem;
                margin-bottom: 10px;
            }
            .contact-item .label {
                font-weight: bold;
                color: #667eea;
                margin-bottom: 8px;
                font-size: 1rem;
            }
            .contact-item .value {
                color: #555;
                font-size: 1.1rem;
            }
        </style>

        <h2 style="color: #667eea; margin-bottom: 30px;">📞 CONTACT ME</h2>
        
        <div class="contact-info">
            <div class="contact-item">
                <div class="icon">📷</div>
                <div class="label">Instagram</div>
                <div class="value">@GRAANEIIVII</div>
            </div>
            <div class="contact-item">
                <div class="icon">📱</div>
                <div class="label">Phone</div>
                <div class="value">087745148452</div>
            </div>
            <div class="contact-item">
                <div class="icon">✉️</div>
                <div class="label">Email</div>
                <div class="value">novi@example.com</div>
            </div>
        </div>
    </div>
</div>
@endsection