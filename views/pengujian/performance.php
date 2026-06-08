<?php if (!empty($error)): ?>
    <div class="alert alert-danger"><?= Security::escape($error) ?></div>
<?php endif; ?>

<?php if (empty($rows)): ?>
<div class="card shadow-sm">
    <div class="card-body text-center py-5">
        <i class="fas fa-chart-column fa-3x text-muted mb-3"></i>
        <h5>Belum Ada Data Performa</h5>
        <p class="text-muted">Jalankan pengujian terlebih dahulu untuk mengisi data perbandingan performa.</p>
        <a href="<?= $config['base_url'] ?>/pengujian" class="btn btn-primary">
            <i class="fas fa-flask me-2"></i>Ke Halaman Pengujian
        </a>
    </div>
</div>
<?php else: ?>

<!-- Ringkasan Bab 4 -->
<div class="alert alert-info mb-4">
    <i class="fas fa-graduation-cap me-2"></i>
    <strong>Hasil Pengujian Performa AES-128-CTR</strong> — Data pada halaman ini dapat langsung digunakan sebagai bahan <strong>Bab 4 (Hasil dan Pengujian)</strong> skripsi.
</div>

<!-- Summary Cards -->
<div class="row g-4 mb-4">
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-primary">
            <div class="stat-icon"><i class="fas fa-file"></i></div>
            <div class="stat-info">
                <h3><?= $summary['total_file'] ?></h3>
                <p>File Diuji</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-success">
            <div class="stat-icon"><i class="fas fa-lock"></i></div>
            <div class="stat-info">
                <h3><?= $summary['avg_encrypt_time'] ?>s</h3>
                <p>Rata-rata Enkripsi</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-warning">
            <div class="stat-icon"><i class="fas fa-lock-open"></i></div>
            <div class="stat-info">
                <h3><?= $summary['avg_decrypt_time'] ?>s</h3>
                <p>Rata-rata Dekripsi</p>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-xl-3">
        <div class="stat-card stat-info">
            <div class="stat-icon"><i class="fas fa-gauge-high"></i></div>
            <div class="stat-info">
                <h3><?= $summary['avg_encrypt_tp'] ?></h3>
                <p>Rata-rata Throughput Enc</p>
            </div>
        </div>
    </div>
</div>

<!-- Tabel Perbandingan Performa -->
<div class="card shadow-sm mb-4">
    <div class="card-header d-flex justify-content-between align-items-center">
        <span><i class="fas fa-table me-2"></i>Tabel Perbandingan Performa Enkripsi & Dekripsi</span>
        <a href="<?= $config['base_url'] ?>/pengujian/report" class="btn btn-sm btn-accent">
            <i class="fas fa-file-pdf me-1"></i>Export PDF
        </a>
    </div>
    <div class="card-body">
        <div class="table-responsive">
            <table class="table table-bordered table-hover datatable" id="perfTable">
                <thead class="table-primary">
                    <tr>
                        <th>No</th>
                        <th>Nama File</th>
                        <th>Ukuran File</th>
                        <th>Waktu Enkripsi (s)</th>
                        <th>Waktu Dekripsi (s)</th>
                        <th>Throughput Enc</th>
                        <th>Throughput Dec</th>
                        <th>Total Waktu (s)</th>
                    </tr>
                </thead>
                <tbody>
                    <?php $no = 1; foreach ($rows as $row): ?>
                    <tr>
                        <td class="text-center"><?= $no++ ?></td>
                        <td><?= Security::escape($row['nama_file']) ?></td>
                        <td class="text-end" data-order="<?= $row['ukuran'] ?>"><?= $row['ukuran_fmt'] ?></td>
                        <td class="text-center" data-order="<?= $row['encryption_time'] ?>"><?= $row['encryption_time'] ?></td>
                        <td class="text-center" data-order="<?= $row['decryption_time'] ?>"><?= $row['decryption_time'] ?></td>
                        <td class="text-end text-success fw-semibold" data-order="<?= $row['encrypt_throughput_raw'] ?>">
                            <?= $row['encrypt_throughput'] ?>
                        </td>
                        <td class="text-end text-warning fw-semibold" data-order="<?= $row['decrypt_throughput_raw'] ?>">
                            <?= $row['decrypt_throughput'] ?>
                        </td>
                        <td class="text-center" data-order="<?= $row['total_time'] ?>"><?= $row['total_time'] ?></td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
                <tfoot class="table-light fw-bold">
                    <tr>
                        <td colspan="3" class="text-end">Rata-rata</td>
                        <td class="text-center"><?= $summary['avg_encrypt_time'] ?></td>
                        <td class="text-center"><?= $summary['avg_decrypt_time'] ?></td>
                        <td class="text-end"><?= $summary['avg_encrypt_tp'] ?> MB/s*</td>
                        <td class="text-end"><?= $summary['avg_decrypt_tp'] ?> MB/s*</td>
                        <td class="text-center"><?= round($summary['avg_encrypt_time'] + $summary['avg_decrypt_time'], 4) ?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <small class="text-muted">* Rata-rata throughput dihitung dari seluruh sampel uji. Satuan otomatis KB/s atau MB/s per baris.</small>
    </div>
</div>

<!-- Charts -->
<div class="row g-4 mb-4">
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header"><i class="fas fa-chart-bar me-2"></i>Perbandingan Waktu Proses (detik)</div>
            <div class="card-body">
                <canvas id="timeChart" height="280"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-6">
        <div class="card shadow-sm h-100">
            <div class="card-header"><i class="fas fa-chart-bar me-2"></i>Perbandingan Throughput (MB/s)</div>
            <div class="card-body">
                <canvas id="throughputChart" height="280"></canvas>
            </div>
        </div>
    </div>
</div>

<div class="row g-4 mb-4">
    <div class="col-lg-12">
        <div class="card shadow-sm">
            <div class="card-header"><i class="fas fa-chart-line me-2"></i>Korelasi Ukuran File vs Waktu Enkripsi</div>
            <div class="card-body">
                <canvas id="scalabilityChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

<!-- Analisis Bab 4 -->
<div class="card shadow-sm mb-4">
    <div class="card-header bg-secondary text-white">
        <i class="fas fa-book me-2"></i>Analisis Hasil Pengujian (Bab 4)
    </div>
    <div class="card-body">
        <div class="row g-4">
            <div class="col-md-6">
                <h6 class="text-primary"><i class="fas fa-lock me-1"></i> Analisis Waktu Enkripsi</h6>
                <ul class="small">
                    <li>Waktu enkripsi tercepat: <strong><?= $summary['min_encrypt_time'] ?> detik</strong></li>
                    <li>Waktu enkripsi terlama: <strong><?= $summary['max_encrypt_time'] ?> detik</strong></li>
                    <li>Rata-rata: <strong><?= $summary['avg_encrypt_time'] ?> detik</strong></li>
                    <li>File tercepat: <code><?= Security::escape($summary['fastest_encrypt']) ?></code></li>
                    <li>File terlama: <code><?= Security::escape($summary['slowest_encrypt']) ?></code></li>
                </ul>
                <p class="small text-muted mb-0">
                    Waktu enkripsi dipengaruhi ukuran file. Semakin besar file, semakin lama proses enkripsi AES-128-CTR karena jumlah byte yang diproses lebih banyak.
                </p>
            </div>
            <div class="col-md-6">
                <h6 class="text-warning"><i class="fas fa-lock-open me-1"></i> Analisis Waktu Dekripsi</h6>
                <ul class="small">
                    <li>Waktu dekripsi tercepat: <strong><?= $summary['min_decrypt_time'] ?> detik</strong></li>
                    <li>Waktu dekripsi terlama: <strong><?= $summary['max_decrypt_time'] ?> detik</strong></li>
                    <li>Rata-rata: <strong><?= $summary['avg_decrypt_time'] ?> detik</strong></li>
                    <li>File terkecil: <code><?= Security::escape($summary['smallest_file']) ?></code></li>
                    <li>File terbesar: <code><?= Security::escape($summary['largest_file']) ?></code></li>
                </ul>
                <p class="small text-muted mb-0">
                    Mode CTR memungkinkan pemrosesan paralel per blok. Waktu dekripsi cenderung sebanding dengan enkripsi pada ukuran file yang sama.
                </p>
            </div>
        </div>
        <hr>
        <h6 class="text-success"><i class="fas fa-gauge-high me-1"></i> Analisis Throughput</h6>
        <p class="small mb-2">
            Throughput dihitung dengan rumus: <code>Throughput = Ukuran File (KB) / Waktu Proses (detik)</code>.
            Rata-rata throughput enkripsi: <strong><?= $summary['avg_encrypt_tp'] ?> MB/s</strong>,
            dekripsi: <strong><?= $summary['avg_decrypt_tp'] ?> MB/s</strong>.
        </p>
        <div class="conclusion-box">
            <strong>Kesimpulan:</strong> Algoritma AES-128-CTR pada sistem ini mampu memproses <?= $summary['total_file'] ?> jenis file operasional
            PT Adhikari Eka Nusantara dengan performa yang konsisten. Hasil pengujian menunjukkan bahwa sistem layak
            diimplementasikan untuk keamanan dokumen perusahaan dengan efisiensi waktu proses yang baik.
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const labels     = <?= $chartLabels ?>;
    const encTimes   = <?= $encryptTimes ?>;
    const decTimes   = <?= $decryptTimes ?>;
    const encTp      = <?= $encryptTp ?>;
    const decTp      = <?= $decryptTp ?>;
    const fileSizes  = <?= $fileSizes ?>;
    const primary    = '#3B5BDB';
    const accent     = '#F59E0B';
    const success    = '#10B981';

    new Chart(document.getElementById('timeChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                { label: 'Enkripsi (s)', data: encTimes, backgroundColor: primary, borderRadius: 4 },
                { label: 'Dekripsi (s)', data: decTimes, backgroundColor: accent, borderRadius: 4 }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true, title: { display: true, text: 'Detik' } } }
        }
    });

    new Chart(document.getElementById('throughputChart'), {
        type: 'bar',
        data: {
            labels: labels,
            datasets: [
                { label: 'Throughput Enc (MB/s)', data: encTp, backgroundColor: success, borderRadius: 4 },
                { label: 'Throughput Dec (MB/s)', data: decTp, backgroundColor: '#06B6D4', borderRadius: 4 }
            ]
        },
        options: {
            responsive: true,
            plugins: { legend: { position: 'top' } },
            scales: { y: { beginAtZero: true, title: { display: true, text: 'MB/s' } } }
        }
    });

    new Chart(document.getElementById('scalabilityChart'), {
        type: 'line',
        data: {
            labels: labels,
            datasets: [{
                label: 'Ukuran File (KB)',
                data: fileSizes,
                borderColor: primary,
                backgroundColor: 'rgba(59,91,219,0.1)',
                yAxisID: 'y',
                tension: 0.3,
                fill: true
            }, {
                label: 'Waktu Enkripsi (s)',
                data: encTimes,
                borderColor: accent,
                yAxisID: 'y1',
                tension: 0.3
            }]
        },
        options: {
            responsive: true,
            interaction: { mode: 'index', intersect: false },
            scales: {
                y:  { type: 'linear', position: 'left',  title: { display: true, text: 'KB' } },
                y1: { type: 'linear', position: 'right', title: { display: true, text: 'Detik' }, grid: { drawOnChartArea: false } }
            }
        }
    });
});
</script>

<?php endif; ?>
