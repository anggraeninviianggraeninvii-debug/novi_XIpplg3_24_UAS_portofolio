<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Novi Anggraeni</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
        }

        .navbar {
            background: white;
            padding: 1rem 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .logo {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(135deg, #667eea, #764ba2);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
        }

        .nav-links {
            display: flex;
            gap: 2rem;
            align-items: center;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
        }

        .logout-btn {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
        }

        .container {
            max-width: 1200px;
            margin: 40px auto;
            padding: 0 20px;
        }

        .dashboard-card {
            background: white;
            border-radius: 20px;
            padding: 40px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            text-align: center;
        }

        .dashboard-card h1 {
            color: #667eea;
            margin-bottom: 20px;
        }

        .dashboard-card p {
            color: #666;
            line-height: 1.8;
        }

        .welcome {
            font-size: 1.2rem;
            margin-top: 20px;
            color: #333;
        }
    </style>
</head>
<body>
    <nav class="navbar">
        <div class="logo">Novi Anggraeni</div>
        <div class="nav-links">
            <a href="{{ route('portfolio') }}">Home</a>
            <a href="{{ route('login') }}" class="logout-btn">Logout</a>
        </div>
    </nav>

    <div class="container">
        <div class="dashboard-card">
            <h1>🎉 Selamat Datang di Dashboard! 🎉</h1>
            <p>Anda berhasil login ke sistem.</p>
            <p>Ini adalah halaman dashboard yang hanya bisa diakses setelah login.</p>
            <div class="welcome">
                <strong>Novi Anggraeni</strong> - Terima kasih sudah login!
            </div>
        </div>
    </div>
</body>
</html>