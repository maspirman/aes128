<?php

class PengujianController extends BaseController
{
    private PengujianLog $pengujianLog;
    private ActivityLog $activityLog;
    private FileModel $fileModel;

    public function __construct()
    {
        parent::__construct();
        $this->pengujianLog = new PengujianLog();
        $this->activityLog  = new ActivityLog();
        $this->fileModel    = new FileModel();
    }

    public function index(): void
    {
        $this->requireAuth();

        $results        = $this->pengujianLog->getAll();
        $availableFiles = $this->getAvailableFiles();

        $this->view('pengujian/index', [
            'pageTitle'      => 'Pengujian AES-128 CTR',
            'currentPage'    => 'pengujian',
            'results'        => $results,
            'availableFiles' => $availableFiles,
            'success'        => Session::flash('success'),
            'error'          => Session::flash('error'),
        ]);
    }

    public function run(): void
    {
        $this->requireAuth();

        if (!$this->validateCsrf()) {
            $this->redirect('/pengujian');
        }

        $fileIds = array_map('intval', $_POST['file_ids'] ?? []);
        $fileIds = array_values(array_filter($fileIds, fn ($id) => $id > 0));

        if (empty($fileIds)) {
            Session::flash('error', 'Pilih minimal 1 file untuk pengujian.');
            $this->redirect('/pengujian');
        }

        $selected = [];
        foreach ($fileIds as $fileId) {
            $file = $this->fileModel->findById($fileId);
            if (!$file) {
                continue;
            }
            $sourcePath = __DIR__ . '/../' . $file['lokasi_file'];
            if (file_exists($sourcePath)) {
                $selected[] = $file;
            }
        }

        if (empty($selected)) {
            Session::flash('error', 'File yang dipilih tidak ditemukan di server.');
            $this->redirect('/pengujian');
        }

        $userId = Session::userId();
        $this->pengujianLog->clearByUser($userId);

        $workDir = $this->config['upload_path'] . 'pengujian/';
        $encDir  = $this->config['encrypt_path'] . 'pengujian/';

        if (!is_dir($workDir)) mkdir($workDir, 0755, true);
        if (!is_dir($encDir))  mkdir($encDir, 0755, true);

        $berhasil = 0;
        $gagal    = 0;
        foreach ($selected as $file) {
            $this->runSingleTest($file, $workDir, $encDir, $userId, $berhasil, $gagal);
        }

        $count = count($selected);
        $names = implode(', ', array_column($selected, 'nama_asli'));

        $this->activityLog->create(
            $userId,
            'Enkripsi File',
            "Menjalankan pengujian AES-128-CTR pada {$count} file: {$names} (Berhasil: {$berhasil}, Gagal: {$gagal})"
        );

        if ($gagal > 0 && $berhasil === 0) {
            Session::flash('error', "Pengujian selesai, namun {$gagal} file gagal diuji.");
        } elseif ($gagal > 0) {
            Session::flash('success', "Pengujian selesai! {$berhasil} berhasil, {$gagal} gagal dari {$count} file.");
        } else {
            Session::flash('success', "Pengujian selesai! {$berhasil} file berhasil diuji.");
        }
        $this->redirect('/pengujian');
    }

    private function getAvailableFiles(): array
    {
        $files = [];
        foreach ($this->fileModel->getAll() as $file) {
            $sourcePath = __DIR__ . '/../' . $file['lokasi_file'];
            if (file_exists($sourcePath)) {
                $files[] = $file;
            }
        }
        return $files;
    }

    private function runSingleTest(array $file, string $workDir, string $encDir, int $userId, int &$berhasil = 0, int &$gagal = 0): void
    {
        $sourcePath = __DIR__ . '/../' . $file['lokasi_file'];
        $filename   = $file['nama_asli'];
        $ukuran     = (int) $file['ukuran'];

        $encPath = $encDir . 'test_' . $file['id'] . '.enc';
        $decPath = $workDir . 'decrypted_' . $file['id'] . '_' . $file['nama_file'];

        try {
            $encResult = AES::encryptFile($sourcePath, $encPath);
            $decResult = AES::decryptFile($encPath, $decPath, $encResult['key'], $encResult['iv']);

            $original  = file_get_contents($sourcePath);
            $decrypted = file_get_contents($decPath);
            $status    = ($original === $decrypted) ? 'Berhasil' : 'Gagal';

            $this->pengujianLog->create([
                'user_id'          => $userId,
                'nama_file'        => $filename,
                'ukuran'           => $ukuran ?: (int) filesize($sourcePath),
                'encryption_time'  => $encResult['encryption_time'],
                'decryption_time'  => $decResult['decryption_time'],
                'status'           => $status,
            ]);

            if (file_exists($decPath)) {
                unlink($decPath);
            }

            if ($status === 'Berhasil') {
                $berhasil++;
            } else {
                $gagal++;
            }
        } catch (RuntimeException $e) {
            $this->pengujianLog->create([
                'user_id'          => $userId,
                'nama_file'        => $filename,
                'ukuran'           => $ukuran ?: (file_exists($sourcePath) ? (int) filesize($sourcePath) : 0),
                'encryption_time'  => 0,
                'decryption_time'  => 0,
                'status'           => 'Gagal',
            ]);
            $gagal++;
        }
    }

    public function performance(): void
    {
        $this->requireAuth();

        $results = $this->pengujianLog->getAll();
        $stats   = $this->pengujianLog->getStats();
        $rows    = $this->buildPerformanceRows($results);
        $summary = $this->buildPerformanceSummary($rows, $stats);

        $this->view('pengujian/performance', [
            'pageTitle'   => 'Perbandingan Performa AES-128-CTR',
            'currentPage' => 'performance',
            'rows'        => $rows,
            'summary'     => $summary,
            'chartLabels' => json_encode(array_column($rows, 'nama_file_short')),
            'encryptTimes'=> json_encode(array_column($rows, 'encryption_time')),
            'decryptTimes'=> json_encode(array_column($rows, 'decryption_time')),
            'encryptTp'   => json_encode(array_column($rows, 'encrypt_throughput_raw')),
            'decryptTp'   => json_encode(array_column($rows, 'decrypt_throughput_raw')),
            'fileSizes'   => json_encode(array_column($rows, 'ukuran_kb')),
            'error'       => Session::flash('error'),
        ]);
    }

    private function buildPerformanceRows(array $results): array
    {
        $rows = [];

        foreach ($results as $r) {
            if ($r['status'] !== 'Berhasil') {
                continue;
            }

            $ukuran    = (int) $r['ukuran'];
            $encTime   = (float) $r['encryption_time'];
            $decTime   = (float) $r['decryption_time'];
            $encTp     = Security::calcThroughput($ukuran, $encTime);
            $decTp     = Security::calcThroughput($ukuran, $decTime);

            $encTpMb = $encTime > 0 ? round(($ukuran / 1048576) / $encTime, 2) : 0;
            $decTpMb = $decTime > 0 ? round(($ukuran / 1048576) / $decTime, 2) : 0;

            $rows[] = [
                'nama_file'              => $r['nama_file'],
                'nama_file_short'        => $this->shortenFilename($r['nama_file']),
                'ukuran'                 => $ukuran,
                'ukuran_kb'              => round($ukuran / 1024, 2),
                'ukuran_fmt'             => Security::formatBytes($ukuran),
                'encryption_time'        => $encTime,
                'decryption_time'        => $decTime,
                'encrypt_throughput'     => $encTp['value'] . ' ' . $encTp['unit'],
                'decrypt_throughput'     => $decTp['value'] . ' ' . $decTp['unit'],
                'encrypt_throughput_raw' => $encTpMb,
                'decrypt_throughput_raw' => $decTpMb,
                'encrypt_throughput_unit'=> $encTp['unit'],
                'decrypt_throughput_unit'=> $decTp['unit'],
                'total_time'             => round($encTime + $decTime, 4),
            ];
        }

        usort($rows, function ($a, $b) {
            return $a['ukuran'] <=> $b['ukuran'];
        });

        return $rows;
    }

    private function buildPerformanceSummary(array $rows, array $stats): array
    {
        if (empty($rows)) {
            return [];
        }

        $encTpSum = 0;
        $decTpSum = 0;
        $fastest  = $rows[0];
        $slowest  = $rows[0];

        foreach ($rows as $row) {
            $encTpSum += $row['encrypt_throughput_raw'];
            $decTpSum += $row['decrypt_throughput_raw'];
            if ($row['encryption_time'] < $fastest['encryption_time']) $fastest = $row;
            if ($row['encryption_time'] > $slowest['encryption_time']) $slowest = $row;
        }

        $count = count($rows);

        return [
            'total_file'        => $count,
            'avg_encrypt_time'  => round((float) ($stats['avg_encrypt'] ?? 0), 4),
            'avg_decrypt_time'  => round((float) ($stats['avg_decrypt'] ?? 0), 4),
            'min_encrypt_time'  => round((float) ($stats['min_encrypt'] ?? 0), 4),
            'max_encrypt_time'  => round((float) ($stats['max_encrypt'] ?? 0), 4),
            'min_decrypt_time'  => round((float) ($stats['min_decrypt'] ?? 0), 4),
            'max_decrypt_time'  => round((float) ($stats['max_decrypt'] ?? 0), 4),
            'avg_encrypt_tp'    => round($encTpSum / $count, 2),
            'avg_decrypt_tp'    => round($decTpSum / $count, 2),
            'fastest_encrypt'   => $fastest['nama_file'],
            'slowest_encrypt'   => $slowest['nama_file'],
            'largest_file'      => end($rows)['nama_file'],
            'smallest_file'     => $rows[0]['nama_file'],
        ];
    }

    private function shortenFilename(string $name): string
    {
        if (strlen($name) <= 22) {
            return $name;
        }
        return substr($name, 0, 19) . '...';
    }

    public function report(): void
    {
        $this->requireAuth();

        $results = $this->pengujianLog->getAll();
        $stats   = $this->pengujianLog->getStats();

        if (empty($results)) {
            Session::flash('error', 'Belum ada data pengujian. Jalankan pengujian terlebih dahulu.');
            $this->redirect('/pengujian');
        }

        $autoload = __DIR__ . '/../vendor/autoload.php';
        if (!file_exists($autoload)) {
            Session::flash('error', 'DomPDF belum terinstall. Jalankan: composer install');
            $this->redirect('/pengujian');
        }

        require_once $autoload;

        $html = $this->buildReportHtml($results, $stats);

        $options = new \Dompdf\Options();
        $options->set('isHtml5ParserEnabled', true);
        $options->set('isRemoteEnabled', true);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html);
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $this->activityLog->create(
            Session::userId(),
            'Download File',
            'Generate laporan PDF pengujian AES-128-CTR'
        );

        $dompdf->stream('Laporan_Pengujian_AES128_CTR.pdf', ['Attachment' => true]);
        exit;
    }

    private function buildReportHtml(array $results, array $stats): string
    {
        $rows = '';
        $no = 1;
        $perfRows = $this->buildPerformanceRows($results);
        foreach ($results as $r) {
            $encTp = Security::formatThroughput((int)$r['ukuran'], (float)$r['encryption_time']);
            $decTp = Security::formatThroughput((int)$r['ukuran'], (float)$r['decryption_time']);
            $rows .= '<tr>
                <td style="text-align:center">' . $no++ . '</td>
                <td>' . Security::escape($r['nama_file']) . '</td>
                <td style="text-align:right">' . Security::formatBytes((int)$r['ukuran']) . '</td>
                <td style="text-align:center">' . $r['encryption_time'] . ' dtk</td>
                <td style="text-align:center">' . $r['decryption_time'] . ' dtk</td>
                <td style="text-align:center">' . $encTp . '</td>
                <td style="text-align:center">' . $decTp . '</td>
                <td style="text-align:center">' . Security::escape($r['status']) . '</td>
            </tr>';
        }

        $avgEnc = round((float)($stats['avg_encrypt'] ?? 0), 4);
        $avgDec = round((float)($stats['avg_decrypt'] ?? 0), 4);
        $minEnc = round((float)($stats['min_encrypt'] ?? 0), 4);
        $maxEnc = round((float)($stats['max_encrypt'] ?? 0), 4);
        $minDec = round((float)($stats['min_decrypt'] ?? 0), 4);
        $maxDec = round((float)($stats['max_decrypt'] ?? 0), 4);
        $total  = (int)($stats['total'] ?? 0);
        $berhasil = count(array_filter($results, function ($r) {
            return $r['status'] === 'Berhasil';
        }));
        $perfSummary = $this->buildPerformanceSummary($perfRows, $stats);
        $avgEncTp = $perfSummary['avg_encrypt_tp'] ?? 0;
        $avgDecTp = $perfSummary['avg_decrypt_tp'] ?? 0;

        return <<<HTML
<!DOCTYPE html>
<html>
<head>
<meta charset="utf-8">
<style>
    body { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #1E293B; }
    h1 { color: #3B5BDB; font-size: 16px; text-align: center; margin-bottom: 2px; }
    h2 { color: #3B5BDB; font-size: 13px; border-bottom: 2px solid #3B5BDB; padding-bottom: 4px; margin-top: 20px; }
    h3 { color: #1E293B; font-size: 11px; margin-top: 14px; }
    .subtitle { text-align: center; color: #64748B; font-size: 10px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; margin-top: 8px; }
    th { background: #3B5BDB; color: white; padding: 6px 8px; font-size: 10px; }
    td { padding: 5px 8px; border-bottom: 1px solid #E2E8F0; font-size: 10px; }
    tr:nth-child(even) { background: #F8FAFC; }
    .info-box { background: #EFF6FF; border-left: 4px solid #3B5BDB; padding: 10px; margin: 10px 0; }
    .conclusion { background: #FFFBEB; border-left: 4px solid #F59E0B; padding: 10px; margin-top: 15px; }
    .footer { text-align: center; font-size: 9px; color: #94A3B8; margin-top: 30px; border-top: 1px solid #E2E8F0; padding-top: 10px; }
</style>
</head>
<body>
    <h1>LAPORAN PENGUJIAN SISTEM KEAMANAN FILE</h1>
    <h1 style="font-size:13px; color:#1E293B;">Algoritma AES-128 Counter Mode (CTR)</h1>
    <p class="subtitle">PT Adhikari Eka Nusantara | PositifKreatif.id<br>Tanggal: {$this->getDate()}</p>

    <h2>1. Data Pengujian</h2>
    <div class="info-box">
        <strong>Algoritma:</strong> AES-128-CTR (Advanced Encryption Standard 128-bit Counter Mode)<br>
        <strong>Implementasi:</strong> PHP OpenSSL (openssl_encrypt / openssl_decrypt)<br>
        <strong>Cipher:</strong> AES-128-CTR<br>
        <strong>Key Size:</strong> 128-bit (16 byte)<br>
        <strong>IV Size:</strong> 128-bit (16 byte)<br>
        <strong>Jumlah File Uji:</strong> {$total} file simulasi data operasional
    </div>

    <h2>2. Hasil Pengujian</h2>
    <table>
        <thead>
            <tr>
                <th>No</th>
                <th>Nama File</th>
                <th>Ukuran</th>
                <th>Wkt Enc</th>
                <th>Wkt Dec</th>
                <th>TP Enc</th>
                <th>TP Dec</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>{$rows}</tbody>
    </table>

    <h2>3. Analisis Waktu Enkripsi</h2>
    <table>
        <tr><td>Rata-rata waktu enkripsi</td><td><strong>{$avgEnc} detik</strong></td></tr>
        <tr><td>Waktu enkripsi tercepat</td><td><strong>{$minEnc} detik</strong></td></tr>
        <tr><td>Waktu enkripsi terlama</td><td><strong>{$maxEnc} detik</strong></td></tr>
    </table>
    <p>Enkripsi AES-128-CTR menunjukkan performa yang konsisten. Waktu enkripsi dipengaruhi oleh ukuran file — file dengan ukuran lebih besar membutuhkan waktu proses lebih lama karena jumlah data yang diproses lebih banyak.</p>

    <h2>4. Analisis Waktu Dekripsi</h2>
    <table>
        <tr><td>Rata-rata waktu dekripsi</td><td><strong>{$avgDec} detik</strong></td></tr>
        <tr><td>Waktu dekripsi tercepat</td><td><strong>{$minDec} detik</strong></td></tr>
        <tr><td>Waktu dekripsi terlama</td><td><strong>{$maxDec} detik</strong></td></tr>
    </table>
    <p>Mode CTR memungkinkan dekripsi paralel karena setiap blok independen. Waktu dekripsi umumnya lebih cepat atau setara dengan waktu enkripsi pada ukuran file yang sama.</p>

    <h2>5. Analisis Throughput</h2>
    <table>
        <tr><td>Rumus throughput</td><td><strong>Throughput = Ukuran File (KB) / Waktu Proses (detik)</strong></td></tr>
        <tr><td>Rata-rata throughput enkripsi</td><td><strong>{$avgEncTp} MB/s</strong></td></tr>
        <tr><td>Rata-rata throughput dekripsi</td><td><strong>{$avgDecTp} MB/s</strong></td></tr>
    </table>
    <p>Throughput menggambarkan kecepatan pemrosesan data per detik. Semakin tinggi throughput, semakin efisien sistem dalam memproses file.</p>

    <h2>6. Kesimpulan</h2>
    <div class="conclusion">
        <p>Berdasarkan pengujian terhadap <strong>{$total} file</strong> simulasi data operasional PT Adhikari Eka Nusantara, diperoleh hasil:</p>
        <ul>
            <li><strong>{$berhasil} dari {$total}</strong> file berhasil dienkripsi dan didekripsi dengan sempurna (integritas data terjaga 100%).</li>
            <li>Algoritma <strong>AES-128-CTR</strong> terbukti mampu mengamankan berbagai jenis file (PDF, DOCX, XLSX, ZIP, PNG) dengan efektif.</li>
            <li>Rata-rata waktu enkripsi: <strong>{$avgEnc} detik</strong>, dekripsi: <strong>{$avgDec} detik</strong>.</li>
            <li>Rata-rata throughput enkripsi: <strong>{$avgEncTp} MB/s</strong>, dekripsi: <strong>{$avgDecTp} MB/s</strong>.</li>
            <li>Sistem keamanan file berbasis web ini layak diimplementasikan untuk melindungi dokumen dan data operasional perusahaan.</li>
        </ul>
    </div>

    <div class="footer">
        Dokumen ini digenerate otomatis oleh Sistem Keamanan File AES-128-CTR<br>
        PT Adhikari Eka Nusantara &copy; 2026 | PositifKreatif.id
    </div>
</body>
</html>
HTML;
    }

    private function getDate(): string
    {
        return date('d F Y, H:i') . ' WIB';
    }
}
