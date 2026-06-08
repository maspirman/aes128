<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= Security::escape($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-lock me-2"></i>Enkripsi File (AES-128-CTR)
            </div>
            <div class="card-body">
                <div class="info-box mb-4">
                    <h6><i class="fas fa-info-circle me-1"></i> Informasi Algoritma</h6>
                    <ul class="small mb-0">
                        <li>Cipher: <strong>AES-128-CTR</strong></li>
                        <li>Key: 128-bit (auto-generate)</li>
                        <li>IV: 128-bit (auto-generate)</li>
                        <li>Output: folder <code>encrypted/</code></li>
                    </ul>
                </div>
                <form method="POST" action="<?= $config['base_url'] ?>/encrypt" id="encryptForm">
                    <?= CSRF::field() ?>
                    <div class="mb-3">
                        <label class="form-label">Pilih File</label>
                        <select name="file_id" class="form-select" required>
                            <option value="">-- Pilih file untuk dienkripsi --</option>
                            <?php foreach ($files as $file): ?>
                                <option value="<?= $file['id'] ?>">
                                    <?= Security::escape($file['nama_asli']) ?> (<?= Security::formatBytes((int)$file['ukuran']) ?>)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <?php if (empty($files)): ?>
                        <div class="alert alert-warning">Tidak ada file yang siap dienkripsi. <a href="<?= $config['base_url'] ?>/files">Upload file</a> terlebih dahulu.</div>
                    <?php else: ?>
                        <button type="submit" class="btn btn-primary w-100" id="btnEncrypt">
                            <i class="fas fa-lock me-2"></i>Enkripsi File
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header"><i class="fas fa-list me-2"></i>File Siap Enkripsi</div>
            <div class="card-body">
                <?php if (empty($files)): ?>
                    <p class="text-muted text-center py-4">Belum ada file</p>
                <?php else: ?>
                <table class="table table-hover datatable">
                    <thead>
                        <tr><th>No</th><th>Nama File</th><th>Ukuran</th><th>Tipe</th><th>Upload</th></tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($files as $file): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= Security::escape($file['nama_asli']) ?></td>
                            <td><?= Security::formatBytes((int)$file['ukuran']) ?></td>
                            <td><small><?= Security::escape(pathinfo($file['nama_asli'], PATHINFO_EXTENSION)) ?></small></td>
                            <td><small><?= Security::escape($file['created_at']) ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
