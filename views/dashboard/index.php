<!-- Identitas Mahasiswa -->
<div class="card shadow-sm mb-4 student-identity-card">
    <div class="card-body">
        <div class="row align-items-center">
            <div class="col-auto">
                <div class="student-avatar">
                    <i class="fas fa-user-graduate"></i>
                </div>
            </div>
            <div class="col">
                <h6 class="mb-1 text-primary fw-bold">Identitas Mahasiswa</h6>
                <div class="row g-2 student-identity-grid">
                    <div class="col-md-6 col-lg-4">
                        <small class="text-muted d-block">Nama Mahasiswa</small>
                        <strong><?= Security::escape($config['student']['nama']) ?></strong>
                    </div>
                    <div class="col-md-6 col-lg-2">
                        <small class="text-muted d-block">NIM</small>
                        <strong><?= Security::escape($config['student']['nim']) ?></strong>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <small class="text-muted d-block">Program Studi</small>
                        <strong><?= Security::escape($config['student']['prodi']) ?></strong>
                    </div>
                    <div class="col-md-6 col-lg-3">
                        <small class="text-muted d-block">Fakultas</small>
                        <strong><?= Security::escape($config['student']['fakultas']) ?></strong>
                    </div>
                    <div class="col-12">
                        <small class="text-muted d-block">Universitas</small>
                        <strong><?= Security::escape($config['student']['universitas']) ?></strong>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Stat Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-primary">
            <div class="stat-icon"><i class="fas fa-file"></i></div>
            <div class="stat-info">
                <h3><?= $totalFiles ?></h3>
                <p>Total File</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-success">
            <div class="stat-icon"><i class="fas fa-lock"></i></div>
            <div class="stat-info">
                <h3><?= $totalEncrypted ?></h3>
                <p>File Terenkripsi</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="fas fa-lock-open"></i></div>
            <div class="stat-info">
                <h3><?= $totalDecrypted ?></h3>
                <p>File Terdekripsi</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-info">
            <div class="stat-icon"><i class="fas fa-clock-rotate-left"></i></div>
            <div class="stat-info">
                <h3><?= $totalActivities ?></h3>
                <p>Total Aktivitas</p>
            </div>
        </div>
    </div>
</div>

<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header"><i class="fas fa-chart-bar me-2"></i>Aktivitas Enkripsi Bulanan</div>
            <div class="card-body">
                <canvas id="encryptChart" height="250"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm">
            <div class="card-header"><i class="fas fa-chart-line me-2"></i>Aktivitas Dekripsi Bulanan</div>
            <div class="card-body">
                <canvas id="decryptChart" height="250"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Recent Activity -->
<div class="card shadow-sm">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-history me-2"></i>Aktivitas Terbaru</span>
        <a href="<?= $config['base_url'] ?>/activity" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>Waktu</th>
                        <th>User</th>
                        <th>Aktivitas</th>
                        <th>Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php if (empty($recentActivities)): ?>
                        <tr><td colspan="4" class="text-center text-muted py-4">Belum ada aktivitas</td></tr>
                    <?php else: ?>
                        <?php foreach ($recentActivities as $act): ?>
                        <tr>
                            <td><small><?= Security::escape($act['created_at']) ?></small></td>
                            <td><?= Security::escape($act['user_nama']) ?></td>
                            <td>
                                <?php
                                $actBadges = ['Upload File' => 'bg-info', 'Enkripsi File' => 'bg-success', 'Dekripsi File' => 'bg-warning text-dark', 'Download File' => 'bg-primary'];
                                $badge = $actBadges[$act['aktivitas']] ?? 'bg-secondary';
                                ?>
                                <span class="badge <?= $badge ?>"><?= Security::escape($act['aktivitas']) ?></span>
                            </td>
                            <td><small><?= Security::escape($act['keterangan']) ?></small></td>
                        </tr>
                        <?php endforeach; ?>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const primaryColor = '#3B5BDB';
    const accentColor  = '#F59E0B';

    new Chart(document.getElementById('encryptChart'), {
        type: 'bar',
        data: {
            labels: <?= $encryptLabels ?>,
            datasets: [{
                label: 'Enkripsi',
                data: <?= $encryptData ?>,
                backgroundColor: primaryColor,
                borderRadius: 6,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });

    new Chart(document.getElementById('decryptChart'), {
        type: 'line',
        data: {
            labels: <?= $decryptLabels ?>,
            datasets: [{
                label: 'Dekripsi',
                data: <?= $decryptData ?>,
                borderColor: accentColor,
                backgroundColor: 'rgba(245,158,11,0.1)',
                fill: true,
                tension: 0.4,
            }]
        },
        options: { responsive: true, plugins: { legend: { display: false } }, scales: { y: { beginAtZero: true, ticks: { stepSize: 1 } } } }
    });
});
</script>
