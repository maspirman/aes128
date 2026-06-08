<?php

class EncryptionLog
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO encryption_logs
             (file_id, user_id, aes_key, iv, encrypted_path, original_size, encrypted_size, encryption_time)
             VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['file_id'],
            $data['user_id'],
            $data['aes_key'],
            $data['iv'],
            $data['encrypted_path'] ?? null,
            $data['original_size'] ?? 0,
            $data['encrypted_size'] ?? 0,
            $data['encryption_time'] ?? null,
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findByFileId(int $fileId): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT el.*, f.nama_asli, f.nama_file
             FROM encryption_logs el
             JOIN files f ON f.id = el.file_id
             WHERE el.file_id = ?
             ORDER BY el.created_at DESC LIMIT 1'
        );
        $stmt->execute([$fileId]);
        $log = $stmt->fetch();
        return $log ?: null;
    }

    public function getAllByFileId(int $fileId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM encryption_logs WHERE file_id = ? ORDER BY created_at DESC'
        );
        $stmt->execute([$fileId]);
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT el.*, f.nama_asli, f.nama_file, f.lokasi_file
             FROM encryption_logs el
             JOIN files f ON f.id = el.file_id
             WHERE el.id = ? LIMIT 1'
        );
        $stmt->execute([$id]);
        $log = $stmt->fetch();
        return $log ?: null;
    }

    public function getEncryptedFiles(): array
    {
        $stmt = $this->db->query(
            'SELECT el.*, f.nama_asli, f.nama_file, f.ukuran, f.tipe_file, f.status
             FROM encryption_logs el
             JOIN files f ON f.id = el.file_id
             ORDER BY el.created_at DESC'
        );
        return $stmt->fetchAll();
    }

    public function updateDecryptionTime(int $id, float $time): bool
    {
        $stmt = $this->db->prepare('UPDATE encryption_logs SET decryption_time = ? WHERE id = ?');
        return $stmt->execute([$time, $id]);
    }

    public function getMonthlyEncryptionStats(): array
    {
        $stmt = $this->db->query(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan, COUNT(*) AS total
             FROM encryption_logs
             WHERE encryption_time IS NOT NULL
             GROUP BY bulan
             ORDER BY bulan ASC"
        );
        return $stmt->fetchAll();
    }

    public function getMonthlyDecryptionStats(): array
    {
        $stmt = $this->db->query(
            "SELECT DATE_FORMAT(created_at, '%Y-%m') AS bulan, COUNT(*) AS total
             FROM encryption_logs
             WHERE decryption_time IS NOT NULL
             GROUP BY bulan
             ORDER BY bulan ASC"
        );
        return $stmt->fetchAll();
    }
}
