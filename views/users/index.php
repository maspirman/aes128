<?php if (!empty($success)): ?>

    <div class="alert alert-success alert-dismissible fade show"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>

<?php endif; ?>

<?php if (!empty($error)): ?>

    <div class="alert alert-danger alert-dismissible fade show"><?= Security::escape($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>

<?php endif; ?>



<div class="row g-4">

    <div class="col-lg-4">

        <div class="card shadow-sm">

            <div class="card-header"><i class="fas fa-user-plus me-2"></i>Tambah User</div>

            <div class="card-body">

                <form method="POST" action="<?= $config['base_url'] ?>/users/store">

                    <?= CSRF::field() ?>

                    <div class="mb-3">

                        <label class="form-label">Nama Lengkap</label>

                        <input type="text" name="nama" class="form-control" maxlength="100" required placeholder="Nama lengkap user">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Username</label>

                        <input type="text" name="username" class="form-control" maxlength="50" pattern="[a-zA-Z0-9_]+" required placeholder="contoh: user_baru">

                        <small class="text-muted">Huruf, angka, underscore saja</small>

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Password</label>

                        <input type="password" name="password" class="form-control" minlength="6" required placeholder="Min. 6 karakter">

                    </div>

                    <div class="mb-3">

                        <label class="form-label">Role</label>

                        <select name="role" class="form-select" required>

                            <option value="Peneliti">Peneliti</option>

                            <option value="Admin">Admin</option>

                        </select>

                    </div>

                    <button type="submit" class="btn btn-primary w-100">

                        <i class="fas fa-plus me-2"></i>Tambah User

                    </button>

                </form>

            </div>

        </div>

        <div class="card shadow-sm mt-4">

            <div class="card-body small">

                <h6 class="mb-2"><i class="fas fa-info-circle me-1"></i> Hak Akses Role</h6>

                <ul class="mb-0 ps-3">

                    <li><strong>Admin</strong> — semua fitur + hapus file + kelola user</li>

                    <li><strong>Peneliti</strong> — upload, enkripsi, dekripsi, pengujian</li>

                </ul>

            </div>

        </div>

    </div>

    <div class="col-lg-8">

        <div class="card shadow-sm">

            <div class="card-header"><i class="fas fa-users me-2"></i>Daftar User</div>

            <div class="card-body">

                <table class="table table-hover datatable">

                    <thead>

                        <tr>

                            <th>No</th>

                            <th>Nama</th>

                            <th>Username</th>

                            <th>Role</th>

                            <th>Dibuat</th>

                            <th>Aksi</th>

                        </tr>

                    </thead>

                    <tbody>

                        <?php $no = 1; foreach ($users as $user): ?>

                        <tr>

                            <td><?= $no++ ?></td>

                            <td><?= Security::escape($user['nama']) ?></td>

                            <td><code><?= Security::escape($user['username']) ?></code></td>

                            <td>

                                <?php if ((int) $user['id'] === Session::userId()): ?>

                                    <span class="badge bg-accent"><?= Security::escape($user['role']) ?></span>

                                <?php else: ?>

                                <form method="POST" action="<?= $config['base_url'] ?>/users/role" class="d-flex gap-1 role-form">

                                    <?= CSRF::field() ?>

                                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">

                                    <select name="role" class="form-select form-select-sm" style="width: auto;">

                                        <option value="Peneliti" <?= $user['role'] === 'Peneliti' ? 'selected' : '' ?>>Peneliti</option>

                                        <option value="Admin" <?= $user['role'] === 'Admin' ? 'selected' : '' ?>>Admin</option>

                                    </select>

                                    <button type="submit" class="btn btn-sm btn-outline-primary" title="Simpan role">

                                        <i class="fas fa-check"></i>

                                    </button>

                                </form>

                                <?php endif; ?>

                            </td>

                            <td><small><?= Security::escape($user['created_at']) ?></small></td>

                            <td class="text-nowrap">
                                <?php if ((int) $user['id'] !== Session::userId()): ?>
                                <form method="POST" action="<?= $config['base_url'] ?>/users/reset-password" class="d-inline-flex gap-1 align-items-center reset-password-form mb-1">
                                    <?= CSRF::field() ?>
                                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                    <input type="password" name="password" class="form-control form-control-sm" style="width: 110px;" minlength="6" placeholder="Pwd baru" required title="Password baru min. 6 karakter">
                                    <button type="submit" class="btn btn-sm btn-outline-warning" title="Reset password">
                                        <i class="fas fa-key"></i>
                                    </button>
                                </form>
                                <form method="POST" action="<?= $config['base_url'] ?>/users/delete" class="d-inline delete-user-form">
                                    <?= CSRF::field() ?>
                                    <input type="hidden" name="user_id" value="<?= $user['id'] ?>">
                                    <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus user">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                                <?php else: ?>
                                    <span class="text-muted small">(Anda)</span>
                                <?php endif; ?>
                            </td>

                        </tr>

                        <?php endforeach; ?>

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

