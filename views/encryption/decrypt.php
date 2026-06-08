<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= $success ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= Security::escape($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-4">
    <div class="col-lg-5">
        <div class="card shadow-sm">
            <div class="card-header bg-warning text-dark">
                <i class="fas fa-lock-open me-2"></i>Dekripsi File (AES-128-CTR)
            </div>
            <div class="card-body">
                <form method="POST" action="<?= $config['base_url'] ?>/decrypt" id="decryptForm">
                    <?= CSRF::field() ?>
                    <div class="mb-3">
                        <label class="form-label">Pilih File Terenkripsi</label>
                        <select name="log_id" class="form-select" id="selectEncrypted" required>
                            <option value="">-- Pilih file terenkripsi --</option>
                            <?php foreach ($encryptedFiles as $ef): ?>
                                <option value="<?= $ef['id'] ?>"
                                    data-key="<?= Security::escape($ef['aes_key']) ?>"
                                    data-iv="<?= Security::escape($ef['iv']) ?>">
                                    <?= Security::escape($ef['nama_asli']) ?>
                                    (<?= $ef['encryption_time'] ?> dtk)
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">AES Key (Base64)</label>
                        <input type="text" name="aes_key" id="inputKey" class="form-control font-monospace" placeholder="Auto-fill dari database atau input manual">
                    </div>
                    <div class="mb-3">
                        <label class="form-label">IV (Base64)</label>
                        <input type="text" name="iv" id="inputIv" class="form-control font-monospace" placeholder="Auto-fill dari database atau input manual">
                    </div>
                    <?php if (empty($encryptedFiles)): ?>
                        <div class="alert alert-warning">Tidak ada file terenkripsi. <a href="<?= $config['base_url'] ?>/encrypt">Enkripsi file</a> terlebih dahulu.</div>
                    <?php else: ?>
                        <button type="submit" class="btn btn-warning w-100" id="btnDecrypt">
                            <i class="fas fa-lock-open me-2"></i>Dekripsi & Download
                        </button>
                    <?php endif; ?>
                </form>
            </div>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="card shadow-sm">
            <div class="card-header"><i class="fas fa-list me-2"></i>File Terenkripsi</div>
            <div class="card-body">
                <?php if (empty($encryptedFiles)): ?>
                    <p class="text-muted text-center py-4">Belum ada file terenkripsi</p>
                <?php else: ?>
                <table class="table table-hover datatable">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama File</th>
                            <th>Ukuran Asli</th>
                            <th>Ukuran Enc</th>
                            <th>Waktu Enc</th>
                            <th>Waktu Dec</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $no = 1; foreach ($encryptedFiles as $ef): ?>
                        <tr>
                            <td><?= $no++ ?></td>
                            <td><?= Security::escape($ef['nama_asli']) ?></td>
                            <td><?= Security::formatBytes((int)($ef['original_size'] ?? $ef['ukuran'])) ?></td>
                            <td><?= Security::formatBytes((int)($ef['encrypted_size'] ?? 0)) ?></td>
                            <td><?= $ef['encryption_time'] ?> dtk</td>
                            <td><?= $ef['decryption_time'] ? $ef['decryption_time'] . ' dtk' : '-' ?></td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('selectEncrypted')?.addEventListener('change', function() {
    const opt = this.options[this.selectedIndex];
    document.getElementById('inputKey').value = opt.dataset.key || '';
    document.getElementById('inputIv').value  = opt.dataset.iv || '';
});
</script>
