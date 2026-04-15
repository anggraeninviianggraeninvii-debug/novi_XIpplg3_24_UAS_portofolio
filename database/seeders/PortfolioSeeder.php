<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Portfolio;
use App\Models\Skill;
use App\Models\Experience;
use App\Models\Project;

class PortfolioSeeder extends Seeder
{
    public function run()
    {
        // 1. Portfolio
        Portfolio::create([
            'name' => 'Siti Maryam Yunus',
            'title' => 'Database & Web Developer',
            'about' => 'Halo! Saya Siti Maryam Yunus, siswa kelas 11 jurusan PPLG di SMKN 4 Tasikmalaya. Saya memiliki passion di bidang database dan data management. Saya percaya bahwa data yang terkelola dengan baik dapat membantu menyelesaikan masalah nyata di masyarakat, terutama dalam hal penyaluran bantuan sosial, pendataan warga, dan analisis kemiskinan.',
            'profile_image' => 'images/foto.jpeg',
            'footer_text' => 'SMKN 4 Tasikmalaya - PPLG',
            'motto' => 'Mengelola data untuk masa depan yang lebih baik'
        ]);

        // 2. Skills
        Skill::create([
            'category' => 'Database & SQL',
            'icon' => '🗄️',
            'level' => 75,
            'description' => 'Keahlian dalam mengelola database',
            'skills_list' => ['MySQL / MariaDB', 'PostgreSQL (Dasar)', 'SQLite', 'Query (JOIN, Subquery, CTE)', 'Database Design & ERD']
        ]);

        Skill::create([
            'category' => 'Frontend',
            'icon' => '🎨',
            'level' => 80,
            'description' => 'Keahlian dalam tampilan website',
            'skills_list' => ['HTML5', 'CSS3', 'JavaScript (Dasar)', 'Responsive Design']
        ]);

        Skill::create([
            'category' => 'Tools & Lainnya',
            'icon' => '🛠️',
            'level' => 65,
            'description' => 'Tools yang dikuasai',
            'skills_list' => ['phpMyAdmin', 'Git & GitHub', 'XAMPP / Laragon', 'Figma (Database Diagram)']
        ]);

        // 3. Experiences
        Experience::create([
            'title' => 'Database Pendataan Warga (Proyek Sekolah)',
            'description' => 'Mendesain dan mengimplementasikan database MySQL untuk mendata warga penerima bantuan sosial. Proyek ini mencakup pembuatan tabel, relasi, dan query untuk menentukan prioritas bantuan berdasarkan penghasilan dan jumlah tanggungan.',
            'tech_tags' => ['MySQL', 'ERD', 'Query Optimization']
        ]);

        Experience::create([
            'title' => 'Database Skor Game "Gadget Girl Go!"',
            'description' => 'Mengintegrasikan database untuk menyimpan skor pemain, membuat leaderboard, dan sistem peringkat. Pengalaman ini mengajarkan saya pentingnya indexing untuk query cepat pada data yang besar.',
            'tech_tags' => ['SQLite', 'Leaderboard System']
        ]);

        Experience::create([
            'title' => 'Debugging & Problem Solving',
            'description' => 'Berpengalaman dalam menemukan dan memperbaiki error pada query SQL, seperti kesalahan sintaks, relasi yang salah, hingga optimasi query lambat. Saya belajar bahwa membaca error message adalah skill kunci dalam database development.',
            'tech_tags' => ['Debugging', 'SQL Optimization']
        ]);

        // 4. Projects
        Project::create([
            'title' => 'Sistem Database Bantuan Sosial',
            'description' => 'Database untuk mendata warga miskin dan menyalurkan bantuan tepat sasaran. Proyek ini dirancang untuk membantu kelurahan/desa dalam pengelolaan data warga penerima bantuan.',
            'sql_code' => '-- Query menentukan prioritas bantuan
SELECT nama_lengkap, 
       penghasilan_per_bulan,
       jumlah_tanggungan,
       penghasilan_per_bulan/jumlah_tanggungan AS pendapatan_per_kapita
FROM warga
WHERE penghasilan_per_bulan < 1000000
ORDER BY pendapatan_per_kapita ASC
LIMIT 10;',
            'tech_tags' => ['MySQL', 'Database Design', 'Social Impact']
        ]);

        Project::create([
            'title' => 'Leaderboard Game "Gadget Girl Go!"',
            'description' => 'Sistem database untuk menyimpan skor pemain game platformer. Fitur utama: penyimpanan skor, peringkat harian/mingguan, dan reset leaderboard periodik.',
            'sql_code' => '-- Top 5 pemain dengan skor tertinggi
SELECT username, 
       MAX(score) as highest_score,
       COUNT(level_completed) as levels_done
FROM gameplay
GROUP BY username
ORDER BY highest_score DESC
LIMIT 5;',
            'tech_tags' => ['SQLite', 'Game Analytics']
        ]);

        Project::create([
            'title' => 'Form Kontak + Database',
            'description' => 'Website portofolio dengan form kontak yang menyimpan pesan ke database MySQL. Bisa dikembangkan menjadi sistem pengaduan warga online.',
            'sql_code' => '-- Tabel penyimpanan pesan
CREATE TABLE pesan (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nama VARCHAR(100),
    email VARCHAR(100),
    pesan TEXT,
    tanggal TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);',
            'tech_tags' => ['MySQL', 'PHP', 'CRUD']
        ]);
    }
}