<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin - PPLG SMKN 4 Tasikmalaya</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif; }
        body { background: linear-gradient(135deg, #0f172a, #1e3a8a); min-height: 100vh; display: flex; align-items: center; justify-content: center; padding: 20px; }
        .login-card { background: white; width: 100%; max-width: 420px; padding: 40px 36px; border-radius: 16px; box-shadow: 0 20px 40px rgba(0,0,0,0.3); }
        .badge { display: inline-block; background: #dbeafe; color: #1e40af; font-size: 0.75rem; font-weight: 800; padding: 5px 12px; border-radius: 99px; text-transform: uppercase; letter-spacing: 0.5px; margin-bottom: 12px; }
        h1 { font-size: 1.5rem; color: #0f172a; margin-bottom: 6px; }
        .subtitle { font-size: 0.9rem; color: #64748b; margin-bottom: 24px; }
        
        .alert-error { background-color: #fee2e2; border: 1px solid #fca5a5; color: #991b1b; padding: 12px 14px; border-radius: 8px; font-size: 0.88rem; font-weight: 600; margin-bottom: 18px; }
        .alert-sukses { background-color: #d1fae5; border: 1px solid #6ee7b7; color: #065f46; padding: 12px 14px; border-radius: 8px; font-size: 0.88rem; font-weight: 600; margin-bottom: 18px; }

        .form-group { margin-bottom: 18px; }
        label { display: block; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; color: #475569; margin-bottom: 6px; }
        input { width: 100%; padding: 12px 14px; border: 1px solid #cbd5e1; border-radius: 8px; font-size: 0.95rem; transition: 0.2s; }
        input:focus { outline: none; border-color: #2563eb; box-shadow: 0 0 0 3px rgba(37,99,235,0.15); }
        
        .btn-login { width: 100%; background-color: #1d4ed8; color: white; border: none; padding: 13px; border-radius: 8px; font-weight: 700; font-size: 1rem; cursor: pointer; transition: 0.2s; margin-top: 6px; }
        .btn-login:hover { background-color: #1e40af; }

        .hint-box { background-color: #f8fafc; border: 1px dashed #cbd5e1; padding: 12px; border-radius: 8px; margin-top: 22px; font-size: 0.82rem; color: #475569; text-align: center; }
        .back-link { display: block; text-align: center; margin-top: 18px; font-size: 0.88rem; color: #2563eb; text-decoration: none; font-weight: 600; }
        .back-link:hover { text-decoration: underline; }
    </style>
</head>
<body>

    <div class="login-card">
        <span class="badge">Area Pengurus Jurusan</span>
        <h1>Login Admin PPLG</h1>
        <p class="subtitle">SMKN 4 Tasikmalaya</p>

        <?php if(session('error')): ?>
            <div class="alert-error"><?php echo e(session('error')); ?></div>
        <?php endif; ?>

        <?php if(session('sukses')): ?>
            <div class="alert-sukses"><?php echo e(session('sukses')); ?></div>
        <?php endif; ?>

        <form action="<?php echo e(route('login.proses')); ?>" method="POST">
            <?php echo csrf_field(); ?>
            <div class="form-group">
                <label>Username</label>
                <input type="text" name="username" required placeholder="Masukkan username admin" autofocus>
            </div>
            <div class="form-group">
                <label>Password</label>
                <input type="password" name="password" required placeholder="Masukkan password">
            </div>
            <button type="submit" class="btn-login">Masuk ke Dasbor Admin</button>
        </form>

        <div class="hint-box">
            <strong>Akun Demo:</strong><br>
            Username: <code>admin</code> &bull; Password: <code>pplgsmkn4</code>
        </div>

        <a href="<?php echo e(route('pengunjung')); ?>" class="back-link">&larr; Kembali ke Halaman Pengunjung</a>
    </div>

</body>
</html>
<?php /**PATH C:\laragon\www\auliya_XIPPLG4\resources\views/login.blade.php ENDPATH**/ ?>