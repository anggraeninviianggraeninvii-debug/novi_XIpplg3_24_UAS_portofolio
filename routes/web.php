<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PortfolioController;

// Route untuk setiap halaman
Route::get('/', [PortfolioController::class, 'home'])->name('home');
Route::get('/portfolio', [PortfolioController::class, 'home'])->name('portfolio');
Route::get('/about', [PortfolioController::class, 'about'])->name('about');
Route::get('/skills', [PortfolioController::class, 'skills'])->name('skills');
Route::get('/experiences', [PortfolioController::class, 'experiences'])->name('experiences');
Route::get('/projects', [PortfolioController::class, 'projects'])->name('projects');
Route::get('/contact', [PortfolioController::class, 'contact'])->name('contact');
Route::get('/login', [PortfolioController::class, 'login'])->name('login');

// Route untuk proses form
Route::post('/login', [PortfolioController::class, 'postLogin'])->name('login.post');

// Route logout
Route::post('/logout', [PortfolioController::class, 'logout'])->name('logout');