<?php

class FileController extends BaseController
{
    private FileModel $fileModel;
    private EncryptionLog $encryptionLog;
    private ActivityLog $activityLog;

    public function __construct()
    {
        parent::__construct();
        $this->fileModel      = new FileModel();
        $this->encryptionLog  = new EncryptionLog();
        $this->activityLog    = new ActivityLog();
    }

    public function index(): void
    {
        $this->requireAuth();

        $files = $this->fileModel->getAll();

        $this->view('files/index', [
            'pageTitle'   => 'Manajemen File',
            'currentPage' => 'files',
            'files'       => $files,
            'success'     => Session::flash('success'),
            'error'       => Session::flash('error'),
        ]);
    }

    public function upload(): void
    {
        $this->requireAuth();

        if (!$this->validateCsrf()) {
            $this->redirect('/files');
        }

        if (!isset($_FILES['file']) || $_FILES['file']['error'] !== UPLOAD_ERR_OK) {
            Session::flash('error', 'Gagal upload file. Pastikan file dipilih.');
            $this->redirect('/files');
        }

        $file     = $_FILES['file'];
        $maxSize  = $this->config['max_upload'];
        $allowed  = $this->config['allowed_ext'];
        $mimes    = $this->config['allowed_mime'];

        if ($file['size'] > $maxSize) {
            Session::flash('error', 'Ukuran file melebihi batas maksimum 100 MB.');
            $this->redirect('/files');
        }

        $originalName = basename($file['name']);

        if (!Security::validateExtension($originalName, $allowed)) {
            Session::flash('error', 'Format file tidak diizinkan. Gunakan: PDF, DOCX, XLSX, JPG, PNG, ZIP.');
            $this->redirect('/files');
        }

        if (!Security::validateMime($file['tmp_name'], $mimes)) {
            Session::flash('error', 'Tipe MIME file tidak valid.');
            $this->redirect('/files');
        }

        $uniqueName = Security::generateUniqueFilename($originalName);
        $uploadPath = $this->config['upload_path'] . $uniqueName;

        if (!is_dir($this->config['upload_path'])) {
            mkdir($this->config['upload_path'], 0755, true);
        }

        if (!move_uploaded_file($file['tmp_name'], $uploadPath)) {
            Session::flash('error', 'Gagal menyimpan file ke server.');
            $this->redirect('/files');
        }

        $finfo = finfo_open(FILEINFO_MIME_TYPE);
        $mime  = finfo_file($finfo, $uploadPath);
        finfo_close($finfo);

        $fileId = $this->fileModel->create([
            'nama_file'   => $uniqueName,
            'nama_asli'   => $originalName,
            'ukuran'      => $file['size'],
            'tipe_file'   => $mime,
            'lokasi_file' => 'uploads/' . $uniqueName,
            'status'      => 'uploaded',
        ]);

        $this->activityLog->create(
            Session::userId(),
            'Upload File',
            "Upload file: {$originalName} (ID: {$fileId})"
        );

        Session::flash('success', "File \"{$originalName}\" berhasil diupload.");
        $this->redirect('/files');
    }

    public function delete(): void
    {
        $this->requireAuth();

        if (Session::userRole() !== 'Admin') {
            Session::flash('error', 'Hanya Admin yang dapat menghapus file.');
            $this->redirect('/files');
        }

        if (!$this->validateCsrf()) {
            $this->redirect('/files');
        }

        $id = (int) ($_POST['file_id'] ?? 0);
        $file = $this->fileModel->findById($id);

        if (!$file) {
            Session::flash('error', 'File tidak ditemukan.');
            $this->redirect('/files');
        }

        $basePath = __DIR__ . '/../';

        $fullPath = $basePath . $file['lokasi_file'];
        if (file_exists($fullPath)) {
            unlink($fullPath);
        }

        foreach ($this->encryptionLog->getAllByFileId($id) as $log) {
            if (!empty($log['encrypted_path'])) {
                $encPath = $basePath . $log['encrypted_path'];
                if (file_exists($encPath)) {
                    unlink($encPath);
                }
            }
        }

        $decryptedPath = $this->config['upload_path'] . 'decrypted/decrypted_' . $file['nama_asli'];
        if (file_exists($decryptedPath)) {
            unlink($decryptedPath);
        }

        $this->fileModel->delete($id);

        $this->activityLog->create(
            Session::userId(),
            'Upload File',
            "Hapus file: {$file['nama_asli']} (termasuk file terenkripsi jika ada)"
        );

        Session::flash('success', 'File berhasil dihapus.');
        $this->redirect('/files');
    }

    public function downloadEncrypted(): void
    {
        $this->requireAuth();

        $fileId = (int) ($_GET['file_id'] ?? 0);
        $file   = $this->fileModel->findById($fileId);

        if (!$file || $file['status'] !== 'encrypted') {
            Session::flash('error', 'File terenkripsi tidak ditemukan.');
            $this->redirect('/files');
        }

        $log = $this->encryptionLog->findByFileId($fileId);

        if (!$log || empty($log['encrypted_path'])) {
            Session::flash('error', 'Data enkripsi tidak ditemukan.');
            $this->redirect('/files');
        }

        $encryptedPath = __DIR__ . '/../' . $log['encrypted_path'];
        if (!file_exists($encryptedPath)) {
            Session::flash('error', 'File terenkripsi tidak ditemukan di server.');
            $this->redirect('/files');
        }

        $downloadName = pathinfo($file['nama_asli'], PATHINFO_FILENAME) . '.enc';

        $this->activityLog->create(
            Session::userId(),
            'Download File',
            "Download file terenkripsi: {$file['nama_asli']}"
        );

        header('Content-Description: File Transfer');
        header('Content-Type: application/octet-stream');
        header('Content-Disposition: attachment; filename="' . $downloadName . '"');
        header('Content-Length: ' . filesize($encryptedPath));
        header('Cache-Control: no-cache');

        readfile($encryptedPath);
        exit;
    }
}
