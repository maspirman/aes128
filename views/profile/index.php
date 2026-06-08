<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= Security::escape($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-4 justify-content-center">
    <div class="col-lg-6">
        <div class="card shadow-sm mb-4">
            <div class="card-header"><i class="fas fa-user me-2"></i>Informasi Akun</div>
            <div class="card-body">
                <table class="table table-borderless mb-0">
                    <tr><th width="120">Nama</th><td><?= Security::escape($user['nama']) ?></td></tr>
                    <tr><th>Username</th><td><code><?= Security::escape($user['username']) ?></code></td></tr>
                    <tr><th>Role</th><td><span class="badge bg-accent"><?= Security::escape($user['role']) ?></span></td></tr>
                    <tr><th>Bergabung</th><td><?= Security::escape($user['created_at']) ?></td></tr>
                </table>
            </div>
        </div>

        <div class="card shadow-sm">
            <div class="card-header"><i class="fas fa-key me-2"></i>Ganti Password</div>
            <div class="card-body">
                <form method="POST" action="<?= $config['base_url'] ?>/profile/password" id="changePasswordForm">
                    <?= CSRF::field() ?>
                    <div class="mb-3">
                        <label class="form-label">Password Lama</label>
                        <input type="password" name="current_password" class="form-control" required autocomplete="current-password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Password Baru</label>
                        <input type="password" name="new_password" class="form-control" minlength="6" required autocomplete="new-password">
                        <small class="text-muted">Minimal 6 karakter</small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Konfirmasi Password Baru</label>
                        <input type="password" name="confirm_password" class="form-control" minlength="6" required autocomplete="new-password">
                    </div>
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-save me-2"></i>Simpan Password Baru
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>
