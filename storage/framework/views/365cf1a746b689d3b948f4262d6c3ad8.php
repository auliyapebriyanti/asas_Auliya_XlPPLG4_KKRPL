<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Profil Pembuat - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f8fafc; color: #1e293b; line-height: 1.6; min-height: 100vh; display: flex; flex-direction: column; }
        a { text-decoration: none; }

        /* Navbar */
        .navbar { background-color: #1e3a8a; color: white; padding: 18px 40px; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .nav-container { max-width: 1440px; margin: auto; display: flex; justify-content: space-between; align-items: center; }
        .brand-title { font-weight: 800; font-size: 1.3rem; letter-spacing: 0.5px; color: white; }
        .brand-sub { font-size: 0.8rem; color: #bfdbfe; }
        .nav-links { display: flex; align-items: center; gap: 24px; }
        .nav-links a { color: white; font-size: 0.95rem; font-weight: 500; }
        .nav-links a:hover { color: #93c5fd; }
        .btn-admin { background-color: #f59e0b; color: #0f172a !important; font-weight: 700 !important; padding: 10px 20px; border-radius: 8px; }

        /* Main Container */
        .container { max-width: 1100px; width: 100%; margin: 48px auto; padding: 0 24px; flex: 1; }
        .profile-wrapper { background: white; border-radius: 20px; border: 1px solid #e2e8f0; box-shadow: 0 10px 25px rgba(0,0,0,0.05); overflow: hidden; }
        
        /* Banner Header */
        .profile-banner { background: linear-gradient(135deg, #1e3a8a, #312e81); height: 180px; position: relative; }
        .profile-body { padding: 0 40px 40px; position: relative; }
        .avatar-circle { width: 120px; height: 120px; background: linear-gradient(135deg, #2563eb, #1d4ed8); color: white; border: 5px solid white; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 2.6rem; font-weight: 800; margin-top: -60px; box-shadow: 0 6px 16px rgba(0,0,0,0.12); }
        
        .header-info { display: flex; justify-content: space-between; align-items: flex-end; flex-wrap: wrap; gap: 16px; margin-top: 16px; padding-bottom: 24px; border-bottom: 1px solid #f1f5f9; }
        .student-name { font-size: 1.85rem; font-weight: 800; color: #0f172a; }
        .student-role { font-size: 1rem; color: #2563eb; font-weight: 700; margin-top: 2px; }
        .badge-school { background-color: #eff6ff; color: #1e40af; padding: 8px 16px; border-radius: 99px; font-size: 0.85rem; font-weight: 700; }

        /* Grid Biodata & Keahlian */
        .detail-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 32px; margin-top: 28px; }
        @media (max-width: 768px) { .detail-grid { grid-template-columns: 1fr; } }
        
        .info-card { background: #f8fafc; padding: 24px; border-radius: 14px; border: 1px solid #e2e8f0; }
        .info-card h3 { font-size: 1.1rem; color: #0f172a; margin-bottom: 16px; display: flex; align-items: center; gap: 8px; }
        .bio-table { width: 100%; border-collapse: collapse; font-size: 0.95rem; }
        .bio-table td { padding: 8px 0; border-bottom: 1px dashed #cbd5e1; }
        .bio-table tr:last-child td { border-bottom: none; }
        .bio-label { font-weight: 700; color: #475569; width: 38%; }
        .bio-val { color: #0f172a; }

        /* Skill Tags */
        .skill-list { display: flex; flex-wrap: wrap; gap: 10px; margin-top: 8px; }
        .skill-pill { background: white; border: 1px solid #cbd5e1; color: #1e3a8a; font-weight: 700; font-size: 0.85rem; padding: 8px 14px; border-radius: 8px; }
        .about-text { font-size: 0.95rem; color: #475569; margin-bottom: 16px; }

        .btn-home { display: inline-block; margin-top: 28px; background-color: #1e3a8a; color: white; padding: 12px 24px; border-radius: 8px; font-weight: 700; font-size: 0.95rem; transition: 0.2s; }
        .btn-home:hover { background-color: #172554; }

        /* Footer */
        footer { background-color: #0f172a; color: #cbd5e1; padding: 32px 40px; text-align: center; font-size: 0.85rem; }
    </style>
</head>
<body>

    <nav class="navbar">
        <div class="nav-container">
            <a href="<?php echo e(route('pengunjung')); ?>">
                <div class="brand-title">PPLG SMKN 4 TASIKMALAYA</div>
                <div class="brand-sub">Pengembangan Perangkat Lunak dan Gim</div>
            </a>
            <div class="nav-links">
                <a href="<?php echo e(route('pengunjung')); ?>">Beranda</a>
                <a href="<?php echo e(route('pengunjung')); ?>#profil">Profil Jurusan</a>
                <a href="<?php echo e(route('pengunjung')); ?>#karya">Karya Siswa</a>
                <a href="<?php echo e(route('pembuat')); ?>" style="color: #93c5fd; font-weight: 700;">Profil Pembuat</a>
                <a href="<?php echo e(route('admin')); ?>" class="btn-admin">Panel Admin</a>
            </div>
        </div>
    </nav>

    <div class="container">
        <div class="profile-wrapper">
            <div class="profile-banner"></div>
            <div class="profile-body">
                <div class="avatar-circle">A</div>
                
                <div class="header-info">
                    <div>
                        <h1 class="student-name">Auliya</h1>
                        <div class="student-role">Siswa & Web Developer &bull; Kelas XI PPLG 4</div>
                    </div>
                    <span class="badge-school">SMKN 4 Tasikmalaya</span>
                </div>

                <div class="detail-grid">
                    <!-- Kolom Biodata -->
                    <div class="info-card">
                        <h3>Biodata Lengkap</h3>
                        <table class="bio-table">
                            <tr>
                                <td class="bio-label">Nama Lengkap</td>
                                <td class="bio-val">Auliya</td>
                            </tr>
                            <tr>
                                <td class="bio-label">Kelas</td>
                                <td class="bio-val">XI PPLG 4</td>
                            </tr>
                            <tr>
                                <td class="bio-label">Kompetensi Keahlian</td>
                                <td class="bio-val">Pengembangan Perangkat Lunak dan Gim</td>
                            </tr>
                            <tr>
                                <td class="bio-label">Sekolah</td>
                                <td class="bio-val">SMKN 4 Tasikmalaya</td>
                            </tr>
                            <tr>
                                <td class="bio-label">Alamat Sekolah</td>
                                <td class="bio-val">Jl. Depok, Sukamenak, Purbaratu, Tasikmalaya</td>
                            </tr>
                        </table>
                    </div>

                    <!-- Kolom Tentang & Keahlian -->
                    <div class="info-card">
                        <h3>Tentang Proyek & Keahlian</h3>
                        <p class="about-text">
                            Website Portal Jurusan PPLG SMKN 4 Tasikmalaya ini dibuat untuk menampilkan profil kompetensi keahlian, galeri karya siswa, serta dilengkapi halaman administrator untuk pengelolaan konten secara dinamis menggunakan framework Laravel.
                        </p>
                        <div style="font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #64748b; margin-bottom: 8px;">
                            Teknologi yang Dikuasai:
                        </div>
                        <div class="skill-list">
                            <span class="skill-pill">HTML5 & CSS3</span>
                            <span class="skill-pill">PHP 8</span>
                            <span class="skill-pill">Laravel 11</span>
                            <span class="skill-pill">MySQL</span>
                            <span class="skill-pill">UI/UX Design</span>
                        </div>
                    </div>
                </div>

                <a href="<?php echo e(route('pengunjung')); ?>" class="btn-home">&larr; Kembali ke Halaman Utama</a>
            </div>
        </div>
    </div>

    <footer>
        &copy; <?php echo e(date('Y')); ?> Dibuat oleh <strong>Auliya (XI PPLG 4)</strong> &bull; Jurusan PPLG SMKN 4 Tasikmalaya.
    </footer>

</body>
</html>
<?php /**PATH C:\laragon\www\auliya_XIPPLG4\resources\views/pembuat.blade.php ENDPATH**/ ?>