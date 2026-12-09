<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin PPLG - SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background-color: #f1f5f9; color: #1e293b; min-height: 100vh; }
        a { text-decoration: none; }

        /* Topbar Desktop Penuh */
        .topbar { background-color: #0f172a; color: white; padding: 18px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 2px 8px rgba(0,0,0,0.15); }
        .topbar-left { display: flex; align-items: center; gap: 14px; }
        .badge-admin { background-color: #2563eb; padding: 5px 12px; border-radius: 6px; font-weight: 700; font-size: 0.85rem; letter-spacing: 0.5px; }
        .topbar-title { font-size: 1.15rem; font-weight: 700; }
        .btn-back { background-color: #334155; color: white; padding: 10px 18px; border-radius: 8px; font-size: 0.9rem; font-weight: 600; transition: 0.2s; }
        .btn-back:hover { background-color: #475569; }

        /* Kontainer Lebar Desktop */
        .container { width: 100%; max-width: 1520px; margin: 32px auto; padding: 0 40px; }
        .alert { background-color: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 14px 20px; border-radius: 10px; margin-bottom: 24px; font-size: 0.95rem; font-weight: 600; }
        
        /* Grid Desktop: Form 380px tetap di kiri, Tabel memenuhi sisa layar */
        .grid-admin { display: grid; grid-template-columns: 380px 1fr; gap: 32px; align-items: start; }
        @media (max-width: 900px) { .grid-admin { grid-template-columns: 1fr; } }

        /* Card & Form */
        .card { background: white; padding: 28px; border-radius: 14px; border: 1px solid #e2e8f0; box-shadow: 0 2px 6px rgba(0,0,0,0.04); }
        .card h2 { font-size: 1.25rem; margin-bottom: 20px; color: #0f172a; }
        .form-group { margin-bottom: 16px; }
        label { display: block; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #475569; margin-bottom: 6px; }
        input, select, textarea { width: 100%; padding: 11px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.1); }
        .btn-submit { width: 100%; background-color: #1d4ed8; color: white; border: none; padding: 13px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.95rem; transition: 0.2s; }
        .btn-submit:hover { background-color: #1e40af; }

        /* Table Desktop */
        table { width: 100%; border-collapse: collapse; font-size: 0.95rem; }
        th { text-align: left; padding: 14px 12px; border-bottom: 2px solid #e2e8f0; font-size: 0.8rem; text-transform: uppercase; color: #64748b; background-color: #f8fafc; }
        td { padding: 16px 12px; border-bottom: 1px solid #f1f5f9; vertical-align: middle; }
        tr:hover td { background-color: #f8fafc; }
        .tag { background: #eff6ff; color: #1d4ed8; font-size: 0.8rem; padding: 5px 10px; border-radius: 6px; font-weight: 600; display: inline-block; }
        .btn-delete { background-color: #fee2e2; color: #dc2626; padding: 6px 12px; border-radius: 6px; font-weight: 700; font-size: 0.85rem; transition: 0.2s; }
        .btn-delete:hover { background-color: #fecaca; }
    </style>
</head>
<body>

    <nav class="topbar">
        <div class="topbar-left">
            <span class="badge-admin">ADMIN PANEL</span>
            <span class="topbar-title">Kelola Konten Jurusan PPLG SMKN 4 Tasikmalaya</span>
        </div>
        <a href="<?php echo e(route('pengunjung')); ?>" class="btn-back">&larr; Lihat Web Pengunjung</a>
    </nav>

    <div class="container">

        <?php if(session('sukses')): ?>
            <div class="alert"><?php echo e(session('sukses')); ?></div>
        <?php endif; ?>

        <div class="grid-admin">
            <!-- Form Tambah -->
            <div class="card">
                <h2>Tambah Karya Siswa</h2>
                <form action="<?php echo e(route('admin.tambah')); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <div class="form-group">
                        <label>Judul Aplikasi / Gim</label>
                        <input type="text" name="judul" required placeholder="Contoh: Web Kasir Kantin">
                    </div>
                    <div class="form-group">
                        <label>Nama Pembuat & Kelas</label>
                        <input type="text" name="pembuat" required placeholder="Contoh: Auliya - XI PPLG 4">
                    </div>
                    <div class="form-group">
                        <label>Kategori</label>
                        <select name="kategori">
                            <option value="Web Development">Web Development</option>
                            <option value="Mobile Apps">Mobile Apps</option>
                            <option value="Game Development">Game Development</option>
                            <option value="UI/UX Design">UI/UX Design</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Deskripsi Singkat</label>
                        <textarea name="deskripsi" rows="4" required placeholder="Jelaskan fitur singkat aplikasi..."></textarea>
                    </div>
                    <button type="submit" class="btn-submit">+ Simpan ke Halaman Web</button>
                </form>
            </div>

            <!-- Tabel Daftar Karya -->
            <div class="card">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
                    <h2 style="margin: 0;">Daftar Karya Terpublikasi</h2>
                    <span style="background: #eff6ff; color: #1d4ed8; padding: 6px 14px; border-radius: 99px; font-size: 0.85rem; font-weight: 700;">
                        Total: <?php echo e(count($karya)); ?> Karya
                    </span>
                </div>

                <table>
                    <thead>
                        <tr>
                            <th style="width: 28%;">Judul Karya</th>
                            <th style="width: 18%;">Kategori</th>
                            <th style="width: 22%;">Pembuat</th>
                            <th style="width: 22%;">Deskripsi</th>
                            <th style="width: 10%; text-align: right;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $karya; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr>
                            <td><strong><?php echo e($item['judul']); ?></strong></td>
                            <td><span class="tag"><?php echo e($item['kategori']); ?></span></td>
                            <td><?php echo e($item['pembuat']); ?></td>
                            <td style="color: #64748b; font-size: 0.88rem;"><?php echo e($item['deskripsi']); ?></td>
                            <td style="text-align: right;">
                                <a href="<?php echo e(route('admin.hapus', $item['id'])); ?>"
                                   onclick="return confirm('Yakin ingin menghapus karya ini?')"
                                   class="btn-delete">Hapus</a>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="5" style="text-align: center; padding: 32px; color: #94a3b8;">Belum ada data karya siswa.</td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\auliya_XIPPLG4\resources\views/admin.blade.php ENDPATH**/ ?>