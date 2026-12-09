<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PPLG - SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; scroll-behavior: smooth; }
        body { background-color: #f8fafc; color: #1e293b; line-height: 1.6; }
        a { text-decoration: none; }
        
        /* Navbar Desktop Penuh */
        .navbar { background-color: #1e3a8a; color: white; padding: 18px 40px; position: sticky; top: 0; z-index: 50; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .nav-container { max-width: 1440px; margin: auto; display: flex; justify-content: space-between; align-items: center; }
        .brand-title { font-weight: 800; font-size: 1.3rem; letter-spacing: 0.5px; }
        .brand-sub { font-size: 0.8rem; color: #bfdbfe; }
        .nav-links { display: flex; align-items: center; gap: 24px; }
        .nav-links a { color: white; font-size: 0.95rem; font-weight: 500; }
        .nav-links a:hover { color: #93c5fd; }
        .btn-admin { background-color: #f59e0b; color: #0f172a !important; font-weight: 700 !important; padding: 10px 20px; border-radius: 8px; transition: 0.2s; }
        .btn-admin:hover { background-color: #d97706; }

        /* Hero Desktop */
        .hero { background: linear-gradient(135deg, #1e3a8a, #312e81); color: white; text-align: center; padding: 100px 40px; }
        .hero-badge { background-color: rgba(255,255,255,0.15); padding: 7px 16px; border-radius: 99px; font-size: 0.8rem; text-transform: uppercase; letter-spacing: 1px; }
        .hero h1 { font-size: 3.1rem; max-width: 900px; margin: 20px auto; line-height: 1.2; }
        .hero p { max-width: 750px; margin: 0 auto 36px; color: #dbeafe; font-size: 1.15rem; }
        .hero-btns { display: flex; justify-content: center; gap: 16px; }
        .btn-white { background: white; color: #1e3a8a; font-weight: 700; padding: 14px 28px; border-radius: 8px; font-size: 1rem; }
        .btn-outline { border: 1px solid rgba(255,255,255,0.6); color: white; padding: 14px 28px; border-radius: 8px; font-size: 1rem; }

        /* Section Desktop */
        .container { max-width: 1440px; margin: auto; padding: 72px 40px; }
        .section-title { text-align: center; font-size: 1.9rem; font-weight: 800; margin-bottom: 44px; color: #0f172a; }
        .grid-2 { display: grid; grid-template-columns: 1.2fr 1fr; gap: 36px; align-items: stretch; }
        .grid-4 { display: grid; grid-template-columns: repeat(4, 1fr); gap: 24px; }
        .grid-3 { display: grid; grid-template-columns: repeat(3, 1fr); gap: 24px; }
        @media (max-width: 1024px) { .grid-4, .grid-3, .grid-2 { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 640px) { .grid-4, .grid-3, .grid-2 { grid-template-columns: 1fr; } }

        /* Profil Section */
        .profil-box { background: white; padding: 36px; border-radius: 16px; border: 1px solid #e2e8f0; box-shadow: 0 2px 8px rgba(0,0,0,0.04); }
        .profil-label { display: inline-block; background: #eff6ff; color: #1d4ed8; font-size: 0.78rem; font-weight: 700; padding: 5px 12px; border-radius: 99px; text-transform: uppercase; margin-bottom: 12px; }
        .profil-box h3 { font-size: 1.5rem; color: #0f172a; margin-bottom: 14px; }
        .profil-box p { color: #475569; font-size: 0.98rem; margin-bottom: 14px; }
        .visi-misi-list { list-style: none; margin-top: 12px; }
        .visi-misi-list li { padding-left: 22px; position: relative; margin-bottom: 10px; color: #334155; font-size: 0.95rem; }
        .visi-misi-list li::before { content: "✓"; position: absolute; left: 0; color: #2563eb; font-weight: 800; }
        .stat-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 14px; margin-top: 24px; padding-top: 20px; border-top: 1px solid #f1f5f9; }
        .stat-item { background: #f8fafc; padding: 14px; border-radius: 10px; text-align: center; }
        .stat-num { font-size: 1.4rem; font-weight: 800; color: #1e3a8a; }
        .stat-desc { font-size: 0.78rem; color: #64748b; font-weight: 600; }

        /* Cards */
        .card { background: white; padding: 28px; border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 2px 6px rgba(0,0,0,0.04); display: flex; flex-direction: column; justify-content: space-between; }
        .num-badge { width: 44px; height: 44px; background: #dbeafe; color: #1d4ed8; font-weight: 800; font-size: 1.05rem; border-radius: 10px; display: flex; align-items: center; justify-content: center; margin-bottom: 16px; }
        .card h3 { font-size: 1.2rem; margin-bottom: 10px; color: #0f172a; }
        .card p { font-size: 0.95rem; color: #475569; }

        /* Karya Section */
        .bg-gray { background-color: #f1f5f9; }
        .tag { display: inline-block; width: fit-content; background: #dbeafe; color: #1e40af; font-size: 0.8rem; font-weight: 700; padding: 5px 14px; border-radius: 99px; margin-bottom: 12px; }
        .card-footer { margin-top: 22px; padding-top: 14px; border-top: 1px solid #f1f5f9; font-size: 0.85rem; color: #64748b; }

        /* Footer */
        footer { background-color: #0f172a; color: #cbd5e1; padding: 44px 40px; }
        .footer-container { max-width: 1440px; margin: auto; display: flex; justify-content: space-between; align-items: center; flex-wrap: wrap; gap: 16px; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <div>
                <div class="brand-title">PPLG SMKN 4 TASIKMALAYA</div>
                <div class="brand-sub">Pengembangan Perangkat Lunak dan Gim</div>
            </div>
            <div class="nav-links">
                <a href="#profil">Profil Jurusan</a>
                <a href="#kompetensi">Kompetensi</a>
                <a href="#karya">Karya Siswa</a>
                <a href="<?php echo e(route('pembuat')); ?>">Profil Pembuat</a>
                <a href="<?php echo e(route('admin')); ?>" class="btn-admin">Panel Admin</a>
            </div>
        </div>
    </nav>

    <header class="hero">
        <span class="hero-badge">Kompetensi Keahlian Unggulan</span>
        <h1>Mencetak Programmer & Game Developer Masa Depan</h1>
        <p>Jurusan PPLG SMKN 4 Tasikmalaya membekali siswa dengan keahlian pemrograman web, aplikasi mobile, basis data, UI/UX design, dan pengembangan gim.</p>
        <div class="hero-btns">
            <a href="#karya" class="btn-white">Lihat Karya Siswa</a>
            <a href="#profil" class="btn-outline">Tentang Jurusan</a>
        </div>
    </header>

    <!-- Bagian Profil Jurusan -->
    <section id="profil" class="container">
        <h2 class="section-title">Profil Jurusan PPLG</h2>
        <div class="grid-2">
            <div class="profil-box">
                <span class="profil-label">Tentang Kompetensi Keahlian</span>
                <h3>Pengembangan Perangkat Lunak dan Gim</h3>
                <p>
                    Konsentrasi Keahlian <strong>Pengembangan Perangkat Lunak dan Gim (PPLG)</strong> di SMKN 4 Tasikmalaya merupakan program keahlian di bidang teknologi informasi yang berfokus pada perancangan, pembuatan, pengujian, dan pemeliharaan aplikasi maupun gim digital.
                </p>
                <p>
                    Pembelajaran dirancang berbasis proyek nyata (<em>Project-Based Learning</em>) bersama industri teknologi agar lulusan siap bekerja sebagai programmer profesional, melanjutkan kuliah, maupun berwirausaha di bidang digital.
                </p>
                <div class="stat-grid">
                    <div class="stat-item">
                        <div class="stat-num">3 Tahun</div>
                        <div class="stat-desc">Masa Pendidikan</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">4 Lab</div>
                        <div class="stat-desc">Komputer & Gim</div>
                    </div>
                    <div class="stat-item">
                        <div class="stat-num">100%</div>
                        <div class="stat-desc">Praktik Industri</div>
                    </div>
                </div>
            </div>

            <div class="profil-box">
                <span class="profil-label">Visi & Prospek Karir</span>
                <h3>Visi & Misi Jurusan</h3>
                <p>
                    <em>"Menghasilkan lulusan yang kompeten, kreatif, berkarakter industri, dan mampu bersaing di era transformasi digital."</em>
                </p>
                <ul class="visi-misi-list">
                    <li>Menguasai pengembangan aplikasi Web Full-Stack (Laravel, JavaScript, MySQL).</li>
                    <li>Mampu merancang antarmuka pengguna (UI/UX) yang modern dan ramah pengguna.</li>
                    <li>Membangun aplikasi Mobile serta aset dan mekanik Gim 2D/3D.</li>
                    <li><strong>Prospek Karir:</strong> Web Developer, Mobile App Developer, Game Developer, UI/UX Designer, Database Administrator, dan IT Freelancer.</li>
                </ul>
            </div>
        </div>
    </section>

    <!-- Bagian Kompetensi Keahlian -->
    <section id="kompetensi" class="bg-gray">
        <div class="container">
            <h2 class="section-title">Bidang Keahlian yang Dipelajari</h2>
            <div class="grid-4">
                <div class="card">
                    <div>
                        <div class="num-badge">01</div>
                        <h3>Web Development</h3>
                        <p>Membangun aplikasi web modern menggunakan HTML, CSS, JavaScript, PHP, dan Laravel.</p>
                    </div>
                </div>
                <div class="card">
                    <div>
                        <div class="num-badge">02</div>
                        <h3>Mobile Apps</h3>
<?php /**PATH C:\laragon\www\auliya_XIPPLG4\resources\views/pengunjung.blade.php ENDPATH**/ ?>