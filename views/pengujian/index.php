<?php if (!empty($success)): ?>
    <div class="alert alert-success alert-dismissible fade show"><?= Security::escape($success) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>
<?php if (!empty($error)): ?>
    <div class="alert alert-danger alert-dismissible fade show"><?= Security::escape($error) ?><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
<?php endif; ?>

<div class="row g-4 mb-4">
    <div class="col-lg-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <i class="fas fa-flask me-2"></i>Modul Pengujian AES-128 CTR
            </div>
            <div class="card-body">
                <p class="mb-3">Pilih file dari <strong>Manajemen File</strong> yang ingin diuji enkripsi & dekripsinya:</p>

                <?php if (empty($availableFiles)): ?>
                    <div class="alert alert-warning mb-0">
                        Belum ada file tersedia. <a href="<?= $config['base_url'] ?>/files">Upload file</a> terlebih dahulu.
                    </div>
                <?php else: ?>
                <form method="POST" action="<?= $config['base_url'] ?>/pengujian/run" id="runTestForm">
                    <?= CSRF::field() ?>
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <small class="text-muted"><span id="selectedCount">0</span> file dipilih</small>
                        <div class="btn-group btn-group-sm">
                            <button type="button" class="btn btn-outline-secondary" id="btnSelectAll">Pilih Semua</button>
                            <button type="button" class="btn btn-outline-secondary" id="btnDeselectAll">Batal Pilih</button>
                        </div>
                    </div>
                    <div class="file-picker-list mb-4">
                        <?php foreach ($availableFiles as $file): ?>
                        <?php
                        $ext = strtoupper(pathinfo($file['nama_asli'], PATHINFO_EXTENSION) ?: '-');
                        $statusLabels = ['uploaded' => 'Uploaded', 'encrypted' => 'Terenkripsi', 'decrypted' => 'Terdekripsi'];
                        $statusLabel = $statusLabels[$file['status']] ?? $file['status'];
                        ?>
                        <label class="file-picker-item">
                            <input type="checkbox" name="file_ids[]" value="<?= $file['id'] ?>" class="form-check-input file-pick-checkbox">
                            <span class="file-picker-info">
                                <span class="file-picker-name" title="<?= Security::escape($file['nama_asli']) ?>">
                                    <i class="fas fa-file text-primary me-1"></i><?= Security::escape($file['nama_asli']) ?>
                                </span>
                                <span class="file-picker-meta">
                                    <span class="badge bg-light text-dark border"><?= Security::escape($ext) ?></span>
                                    <small class="text-muted"><?= Security::formatBytes((int) $file['ukuran']) ?></small>
                                    <small class="text-muted">· <?= Security::escape($statusLabel) ?></small>
                                </span>
                            </span>
                        </label>
                        <?php endforeach; ?>
                    </div>
                    <div class="d-flex flex-wrap gap-2">
                        <button type="submit" class="btn btn-primary" id="btnRunTest" disabled>
                            <i class="fas fa-play me-2"></i>Jalankan Pengujian
                        </button>
                        <a href="<?= $config['base_url'] ?>/pengujian/performance" class="btn btn-outline-primary">
                            <i class="fas fa-chart-column me-2"></i>Perbandingan Performa
                        </a>
                        <a href="<?= $config['base_url'] ?>/pengujian/report" class="btn btn-accent" id="btnReport">
                            <i class="fas fa-file-pdf me-2"></i>Generate Laporan PDF
                        </a>
                    </div>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="card shadow-sm">
            <div class="card-header"><i class="fas fa-info-circle me-2"></i>Informasi Pengujian</div>
            <div class="card-body">
                <ul class="small mb-0">
                    <li>Algoritma: <strong>AES-128-CTR</strong></li>
                    <li>Key: 128-bit (random)</li>
                    <li>IV: 128-bit (random)</li>
                    <li>Sumber file: upload di Manajemen File</li>
                    <li>Metode: Enkripsi → Dekripsi → Verifikasi integritas</li>
                    <li>Output: Laporan PDF (DomPDF)</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-header"><i class="fas fa-table me-2"></i>Hasil Pengujian</div>
    <div class="card-body">
        <?php if (empty($results)): ?>
            <p class="text-muted text-center py-4">Belum ada hasil pengujian. Pilih file lalu klik "Jalankan Pengujian".</p>
        <?php else: ?>
        <table class="table table-hover datatable">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama File</th>
                    <th>Ukuran</th>
                    <th>Waktu Enkripsi</th>
                    <th>Waktu Dekripsi</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php $no = 1; foreach ($results as $r): ?>
                <tr>
                    <td><?= $no++ ?></td>
                    <td><?= Security::escape($r['nama_file']) ?></td>
                    <td><?= Security::formatBytes((int)$r['ukuran']) ?></td>
                    <td><?= $r['encryption_time'] ?> dtk</td>
                    <td><?= $r['decryption_time'] ?> dtk</td>
                    <td>
                        <span class="badge <?= $r['status'] === 'Berhasil' ? 'bg-success' : 'bg-danger' ?>">
                            <?= Security::escape($r['status']) ?>
                        </span>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
        <?php endif; ?>
    </div>
</div>

<script>
(function () {
    const checkboxes = document.querySelectorAll('.file-pick-checkbox');
    const btnRun = document.getElementById('btnRunTest');
    const countEl = document.getElementById('selectedCount');
    if (!checkboxes.length || !btnRun) return;

    function updateState() {
        const n = document.querySelectorAll('.file-pick-checkbox:checked').length;
        countEl.textContent = n;
        btnRun.disabled = n === 0;
    }

    checkboxes.forEach(cb => cb.addEventListener('change', updateState));
    document.getElementById('btnSelectAll')?.addEventListener('click', () => {
        checkboxes.forEach(cb => { cb.checked = true; });
        updateState();
    });
    document.getElementById('btnDeselectAll')?.addEventListener('click', () => {
        checkboxes.forEach(cb => { cb.checked = false; });
        updateState();
    });
})();
</script>
