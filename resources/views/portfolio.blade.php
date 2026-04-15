<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portfolio - Novi Anggraeni</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            line-height: 1.6;
        }

        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .nav-container {
            max-width: 1200px;
            margin: 0 auto;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1rem 2rem;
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
            list-style: none;
        }

        .nav-links a {
            text-decoration: none;
            color: #333;
            font-weight: 500;
            transition: color 0.3s;
        }

        .nav-links a:hover {
            color: #667eea;
        }

        .nav-buttons {
            display: flex;
            gap: 1rem;
        }

        .btn-nav {
            padding: 0.5rem 1.5rem;
            border-radius: 25px;
            text-decoration: none;
            transition: all 0.3s;
        }

        .btn-login {
            border: 2px solid #667eea;
            color: #667eea;
        }

        .btn-login:hover {
            background: #667eea;
            color: white;
        }

        .btn-register {
            background: linear-gradient(135deg, #667eea, #764ba2);
            color: white;
        }

        .btn-register:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(102,126,234,0.4);
        }

        /* Main Container */
        .container {
            max-width: 1200px;
            margin: 40px auto;
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
        }

        /* Header */
        .header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            text-align: center;
            padding: 60px 20px;
        }

        .header h1 {
            font-size: 3rem;
            margin-bottom: 10px;
            animation: fadeInDown 0.8s ease;
        }

        .header p {
            font-size: 1.2rem;
            opacity: 0.9;
        }

        /* Content */
        .content {
            padding: 40px;
        }

        /* About Section */
        .about {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            transition: transform 0.3s ease;
        }

        .about:hover {
            transform: translateY(-5px);
        }

        .about h2, .skills h2, .experiences h2, .projects h2, .contact h2 {
            color: #667eea;
            margin-bottom: 20px;
            border-left: 4px solid #667eea;
            padding-left: 15px;
            font-size: 1.5rem;
        }

        .about p {
            color: #555;
            line-height: 1.8;
        }

        /* Skills Section */
        .skills {
            margin-bottom: 30px;
        }

        .skill-item {
            margin-bottom: 20px;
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
            height: 10px;
            border-radius: 5px;
            overflow: hidden;
        }

        .progress {
            background: linear-gradient(90deg, #667eea, #764ba2);
            height: 100%;
            border-radius: 5px;
            animation: slideIn 1s ease;
        }

        /* Experiences Section */
        .experiences {
            margin-bottom: 30px;
        }

        .experience-card {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 10px;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .experience-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .experience-card p {
            color: #555;
            line-height: 1.8;
        }

        /* Projects Section */
        .projects {
            margin-bottom: 30px;
        }

        .project-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 20px;
            transition: transform 0.3s ease;
        }

        .project-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(102,126,234,0.3);
        }

        .project-card h3 {
            font-size: 1.8rem;
            margin-bottom: 10px;
        }

        .project-score {
            display: inline-block;
            background: rgba(255,255,255,0.2);
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 0.9rem;
            margin-bottom: 15px;
        }

        .project-card p {
            line-height: 1.8;
            margin-bottom: 15px;
        }

        /* Contact Section */
        .contact {
            background: #f8f9fa;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
        }

        .contact-info {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 20px;
        }

        .contact-item {
            text-align: center;
            flex: 1;
            min-width: 200px;
            padding: 20px;
            background: white;
            border-radius: 10px;
            transition: transform 0.3s ease;
        }

        .contact-item:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .contact-item .icon {
            font-size: 2rem;
            margin-bottom: 10px;
        }

        .contact-item .label {
            font-weight: bold;
            color: #667eea;
            margin-bottom: 5px;
            font-size: 1rem;
        }

        .contact-item .value {
            color: #555;
            font-size: 1.1rem;
        }

        /* Footer */
        .footer {
            background: #333;
            color: white;
            text-align: center;
            padding: 25px;
            font-size: 0.9rem;
        }

        .footer p {
            margin: 5px 0;
        }

        .footer .credit {
            font-size: 0.8rem;
            opacity: 0.7;
            margin-top: 10px;
        }

        /* Animations */
        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @keyframes slideIn {
            from {
                width: 0;
            }
        }

        /* Responsive */
        @media (max-width: 768px) {
            .nav-container {
                flex-direction: column;
                gap: 1rem;
            }
            
            .nav-links {
                flex-direction: column;
                text-align: center;
                gap: 1rem;
            }
            
            .content {
                padding: 20px;
            }
            
            .header h1 {
                font-size: 2rem;
            }
            
            .contact-info {
                flex-direction: column;
            }
            
            .contact-item {
                min-width: auto;
            }
            
            .project-card h3 {
                font-size: 1.3rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar">
        <div class="nav-container">
            <div class="logo">Novi Anggraeni</div>
            <ul class="nav-links">
                <li><a href="#home">Home</a></li>
                <li><a href="#about">About</a></li>
                <li><a href="#skills">Skills</a></li>
                <li><a href="#experiences">Experiences</a></li>
                <li><a href="#projects">Projects</a></li>
                <li><a href="#contact">Contact</a></li>
            </ul>
            <div class="nav-buttons">
                <a href="{{ route('login') }}" class="btn-nav btn-login">Login</a>
                <a href="{{ route('register') }}" class="btn-nav btn-register">Register</a>
            </div>
        </div>
    </nav>

    <!-- Main Container -->
    <div class="container" id="home">
        <!-- Header -->
        <div class="header">
            <h1>Novi Anggraeni</h1>
            <p>Pengembang Perangkat Lunak & Game</p>
        </div>

        <!-- Content -->
        <div class="content">
            <!-- About Me -->
            <div id="about" class="about">
                <h2>📖 ABOUT ME</h2>
                <p>Nama saya Novi Anggraeni. Saya sekolah di SMKN 4 Tasikmalaya dan sekarang lagi di kelas XI. Saya ambil jurusan Pengembangan Perangkat Lunak dan Game (PPLG). Saya suka banget sama dunia teknologi, terutama bikin aplikasi dan game. Saya juga suka belajar hal-hal baru tentang coding dan terus pengen ningkatin skill saya. Harapannya sih ke depan bisa jadi developer yang keren.</p>
            </div>

            <!-- Skills -->
            <div id="skills" class="skills">
                <h2>💻 SKILLS</h2>
                <div class="skill-item">
                    <div class="skill-header">
                        <span>JavaScript / HTML / CSS</span>
                        <span>45%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress" style="width: 45%"></div>
                    </div>
                </div>
                <div class="skill-item">
                    <div class="skill-header">
                        <span>Bermain Basket</span>
                        <span>45%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress" style="width: 45%"></div>
                    </div>
                </div>
            </div>

            <!-- Experiences -->
            <div id="experiences" class="experiences">
                <h2>📝 EXPERIENCES</h2>
                <div class="experience-card">
                    <p>💡 "Saya pernah membuat website sederhana menggunakan HTML, CSS, dan sedikit JavaScript. Website tersebut berisi profil pribadi dan form kontak. Tantangan terbesar adalah membuat tampilan yang responsif, tetapi dengan mencoba dan mencari referensi, saya berhasil menyelesaikannya."</p>
                </div>
                <div class="experience-card">
                    <p>💡 "Saat mengerjakan program, saya sering mengalami error yang membuat program tidak berjalan. Salah satu pengalaman yang berkesan adalah ketika saya menghabiskan waktu berjam-jam hanya karena kesalahan kecil seperti kurang tanda titik koma. Dari situ saya belajar pentingnya ketelitian dan cara membaca error message."</p>
                </div>
            </div>

            <!-- Projects -->
            <div id="projects" class="projects">
                <h2>🎮 PROJECTS</h2>
                <div class="project-card">
                    <h3>Crash Bandicoot!</h3>
                    <div class="project-score">🏆 Score: 0</div>
                    <p>Crash Bandicoot! adalah game platformer dimana kita harus melewati berbagai rintangan untuk mencapai pintu kemenangan. Pemain ditantang untuk melompat, menghindar, dan mengatur timing dengan tepat agar bisa menyelesaikan setiap level.</p>
                    <div style="margin-top: 15px;">
                        <span style="background: rgba(255,255,255,0.2); padding: 5px 10px; border-radius: 5px; font-size: 0.8rem;">🎯 Platformer</span>
                        <span style="background: rgba(255,255,255,0.2); padding: 5px 10px; border-radius: 5px; font-size: 0.8rem; margin-left: 10px;">🔥 Action</span>
                    </div>
                </div>
            </div>

            <!-- Contact Me -->
            <div id="contact" class="contact">
                <h2>📞 CONTACT ME</h2>
                <div class="contact-info">
                    <div class="contact-item">
                        <div class="icon">📷</div>
                        <div class="label">Instagram</div>
                        <div class="value">@GRAANEIVII</div>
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

        <!-- Footer -->
        <div class="footer">
            <p>&copy; 2026 Novi Anggraeni - Portfolio</p>
            <p class="credit">BY : NOVI ANGGRAENI</p>
        </div>
    </div>
</body>
</html>