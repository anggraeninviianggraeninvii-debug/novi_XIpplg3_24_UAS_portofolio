<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class PortfolioController extends Controller
{
    // Halaman Home
    public function home()
    {
        return view('home');
    }

    // Halaman About
    public function about()
    {
        return view('about');
    }

    // Halaman Skills
    public function skills()
    {
        return view('skills');
    }

    // Halaman Experiences
    public function experiences()
    {
        return view('experiences');
    }

    // Halaman Projects
    public function projects()
    {
        return view('projects');
    }

    // Halaman Contact
    public function contact()
    {
        return view('contact');
    }

    // Halaman Login
    public function login()
    {
        return view('login');
    }

    // Halaman Register
    public function register()
    {
        return view('register');
    }

    // Proses Login
    public function postLogin(Request $request)
    {
        // Validasi input
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        // Data login yang valid - dengan password yang lebih aman
        $validUsers = [
            'admin@example.com' => 'Admin@2024Secure',
            'user@example.com' => 'User@2024Secure',
            'beahan.loma@example.com' => 'Loma@2024Secure'
        ];

        // Cek apakah email dan password cocok
        if (isset($validUsers[$request->email]) && $validUsers[$request->email] === $request->password) {
            // Set session login
            Session::put('user_logged_in', true);
            Session::put('user_email', $request->email);
            
            return redirect()->route('home')->with('success', 'Login berhasil! Selamat datang, ' . $request->email);
        }

        return back()->with('error', 'Email atau password salah!')->withInput($request->only('email'));
    }

    // Proses Register
    public function postRegister(Request $request)
    {
        $request->validate([
            'name' => 'required|min:3',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        // Untuk sementara registrasi langsung berhasil
        return redirect()->route('login')->with('success', 'Registrasi berhasil! Silakan login dengan akun Anda.');
    }

    // Proses Logout
    public function logout(Request $request)
    {
        Session::flush();
        return redirect()->route('login')->with('success', 'Anda telah logout.');
    }
}