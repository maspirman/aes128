<?php $config = require __DIR__ . '/../../config/app.php'; ?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - <?= Security::escape($config['name']) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css" rel="stylesheet">
    <link href="<?= $config['base_url'] ?>/assets/css/style.css" rel="stylesheet">
</head>
<body class="login-page">
    <div class="login-container">
        <div class="login-card">
            <div class="login-header">
                <div class="login-icon"><i class="fas fa-shield-halved"></i></div>
                <h3>Sistem Keamanan File</h3>
                <p class="text-muted">AES-128 Counter Mode</p>
            </div>
            <div class="company-info">
                <strong><?= Security::escape($config['company']) ?></strong><br>
                <small class="text-muted"><?= Security::escape($config['brand']) ?></small>
            </div>

            <div class="student-info">
                <div class="student-info-title"><i class="fas fa-user-graduate me-1"></i> Identitas Mahasiswa</div>
                <table class="student-info-table">
                    <tr><td>Nama</td><td><?= Security::escape($config['student']['nama']) ?></td></tr>
                    <tr><td>NIM</td><td><?= Security::escape($config['student']['nim']) ?></td></tr>
                    <tr><td>Program Studi</td><td><?= Security::escape($config['student']['prodi']) ?></td></tr>
                    <tr><td>Fakultas</td><td><?= Security::escape($config['student']['fakultas']) ?></td></tr>
                    <tr><td>Universitas</td><td><?= Security::escape($config['student']['universitas']) ?></td></tr>
                </table>
            </div>

            <?php if (!empty($error)): ?>
                <div class="alert alert-danger alert-sm"><?= Security::escape($error) ?></div>
            <?php endif; ?>
            <?php if (!empty($success)): ?>
                <div class="alert alert-success alert-sm"><?= Security::escape($success) ?></div>
            <?php endif; ?>

            <form method="POST" action="<?= $config['base_url'] ?>/login">
                <?= CSRF::field() ?>
                <div class="mb-3">
                    <label class="form-label">Username</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-user"></i></span>
                        <input type="text" name="username" class="form-control" placeholder="Masukkan username" required autofocus>
                    </div>
                </div>
                <div class="mb-4">
                    <label class="form-label">Password</label>
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-lock"></i></span>
                        <input type="password" name="password" class="form-control" placeholder="Masukkan password" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 btn-login">
                    <i class="fas fa-sign-in-alt me-2"></i> Login
                </button>
            </form>
            <div class="login-footer mt-4">
                <small class="text-muted">Skripsi &mdash; Implementasi AES-128-CTR</small>
            </div>
        </div>
    </div>
</body>
</html>
