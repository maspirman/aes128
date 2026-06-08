<?php

class EncryptionController extends BaseController
{
    private FileModel $fileModel;
    private EncryptionLog $encryptionLog;
    private ActivityLog $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->fileModel     = new FileModel();
        $this->encryptionLog = new EncryptionLog();
        $this->activityLog   = new ActivityLog();
    }

    public function encryptForm(): void
    {
        $this->requireAuth();

        $files = $this->fileModel->getByStatus('uploaded');

        $this->view('encryption/encrypt', [
            'pageTitle'   => 'Enkripsi File',
            'currentPage' => 'encrypt',
            'files'       => $files,
            'success'     => Session::flash('success'),
            'error'       => Session::flash('error'),
        ]);
    }

    public function encrypt(): void
    {
        $this->requireAuth();

        if (!$this->validateCsrf()) {
            $this->redirect('/encrypt');
        }

        $fileId = (int) ($_POST['file_id'] ?? 0);
        $file   = $this->fileModel->findById($fileId);

        if (!$file || $file['status'] !== 'uploaded') {
            Session::flash('error', 'File tidak ditemukan atau sudah terenkripsi.');
            $this->redirect('/encrypt');
        }

        $sourcePath = __DIR__ . '/../' . $file['lokasi_file'];
        if (!file_exists($sourcePath)) {
            Session::flash('error', 'File sumber tidak ditemukan di server.');
            $this->redirect('/encrypt');
        }

        if (!is_dir($this->config['encrypt_path'])) {
            mkdir($this->config['encrypt_path'], 0755, true);
        }

        $encryptedName = pathinfo($file['nama_file'], PATHINFO_FILENAME) . '.enc';
        $destPath      = $this->config['encrypt_path'] . $encryptedName;

        try {
            $result = AES::encryptFile($sourcePath, $destPath);
        } catch (RuntimeException $e) {
            Session::flash('error', $e->getMessage());
            $this->redirect('/encrypt');
        }

        $this->encryptionLog->create([
            'file_id'         => $fileId,
            'user_id'         => Session::userId(),
            'aes_key'         => $result['key'],
            'iv'              => $result['iv'],
            'encrypted_path'  => 'encrypted/' . $encryptedName,
            'original_size'   => $result['original_size'],
            'encrypted_size'  => $result['encrypted_size'],
            'encryption_time' => $result['encryption_time'],
        ]);

        $this->fileModel->updateStatus($fileId, 'encrypted');

        $this->activityLog->create(
            Session::userId(),
            'Enkripsi File',
            "Enkripsi file: {$file['nama_asli']} ({$result['encryption_time']} detik)"
        );

        Session::flash('success', sprintf(
            'File berhasil dienkripsi! Ukuran asli: %s, Ukuran terenkripsi: %s, Waktu: %s detik. Key: %s | IV: %s',
            Security::formatBytes($result['original_size']),
            Security::formatBytes($result['encrypted_size']),
            $result['encryption_time'],
            $result['key'],
            $result['iv']
        ));

        $this->redirect('/encrypt');
    }

    public function decryptForm(): void
    {
        $this->requireAuth();

        $encryptedFiles = $this->encryptionLog->getEncryptedFiles();

        $this->view('encryption/decrypt', [
            'pageTitle'      => 'Dekripsi File',
            'currentPage'    => 'decrypt',
            'encryptedFiles' => $encryptedFiles,
            'success'        => Session::flash('success'),
            'error'          => Session::flash('error'),
        ]);
    }

    public function decrypt(): void
    {
        $this->requireAuth();

        if (!$this->validateCsrf()) {
            $this->redirect('/decrypt');
        }

        $logId  = (int) ($_POST['log_id'] ?? 0);
        $keyB64 = trim($_POST['aes_key'] ?? '');
        $ivB64  = trim($_POST['iv'] ?? '');

        $log = $this->encryptionLog->findById($logId);

        if (!$log) {
            Session::flash('error', 'Data enkripsi tidak ditemukan.');
            $this->redirect('/decrypt');
        }

        $encryptedPath = __DIR__ . '/../' . $log['encrypted_path'];
        if (!file_exists($encryptedPath)) {
            Session::flash('error', 'File terenkripsi tidak ditemukan di server.');
            $this->redirect('/decrypt');
        }

        $decryptDir = $this->config['upload_path'] . 'decrypted/';
        if (!is_dir($decryptDir)) {
            mkdir($decryptDir, 0755, true);
        }

        $decryptedName = 'decrypted_' . $log['nama_asli'];
        $destPath      = $decryptDir . $decryptedName;

        try {
            $useKey = !empty($keyB64) ? $keyB64 : $log['aes_key'];
            $useIv  = !empty($ivB64) ? $ivB64 : $log['iv'];

            $result = AES::decryptFile($encryptedPath, $destPath, $useKey, $useIv);
        } catch (RuntimeException $e) {
            Session::flash('error', 'Dekripsi gagal: ' . $e->getMessage());
            $this->redirect('/decrypt');
        }

        $this->encryptionLog->updateDecryptionTime($logId, $result['decryption_time']);
        $this->fileModel->updateStatus($log['file_id'], 'decrypted');

        $this->activityLog->create(
            Session::userId(),
            'Dekripsi File',
            "Dekripsi file: {$log['nama_asli']} ({$result['decryption_time']} detik)"
        );

        Session::set('download_file', $destPath);
        Session::set('download_name', $log['nama_asli']);

        Session::flash('success', sprintf(
            'Dekripsi berhasil! Waktu: %s detik. <a href="%s/download" class="alert-link">Klik di sini untuk download</a>',
            $result['decryption_time'],
            rtrim($this->config['base_url'], '/')
        ));

        $this->redirect('/decrypt');
    }

    public function download(): void
    {
        $this->requireAuth();

        $filePath = Session::get('download_file');
        $fileName = Session::get('download_name');

        if (!$filePath || !file_exists($filePath)) {
            Session::flash('error', 'File download tidak tersedia.');
            $this->redirect('/decrypt');
        }

        $this->activityLog->create(
            Session::userId(),
            'Download File',
            "Download file: {$fileName}"
        );

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . basename($fileName) . '"');
        header('Content-Length: ' . filesize($filePath));
        header('Cache-Control: no-cache');

        readfile($filePath);
        exit;
    }
}
