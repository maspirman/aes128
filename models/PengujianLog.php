<?php

class PengujianLog
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO pengujian_logs (user_id, nama_file, ukuran, encryption_time, decryption_time, status)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['user_id'],
            $data['nama_file'],
            $data['ukuran'],
            $data['encryption_time'],
            $data['decryption_time'],
            $data['status'],
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function getAll(): array
    {
        $stmt = $this->db->query(
            'SELECT * FROM pengujian_logs ORDER BY created_at DESC'
        );
        return $stmt->fetchAll();
    }

    public function getLatest(int $userId): array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM pengujian_logs WHERE user_id = ? ORDER BY created_at DESC LIMIT 20'
        );
        $stmt->execute([$userId]);
        return $stmt->fetchAll();
    }

    public function clearByUser(int $userId): bool
    {
        $stmt = $this->db->prepare('DELETE FROM pengujian_logs WHERE user_id = ?');
        return $stmt->execute([$userId]);
    }

    public function getStats(): array
    {
        $stmt = $this->db->query(
            'SELECT
                COUNT(*) AS total,
                AVG(encryption_time) AS avg_encrypt,
                MIN(encryption_time) AS min_encrypt,
                MAX(encryption_time) AS max_encrypt,
                AVG(decryption_time) AS avg_decrypt,
                MIN(decryption_time) AS min_decrypt,
                MAX(decryption_time) AS max_decrypt
             FROM pengujian_logs WHERE status = "Berhasil"'
        );
        return $stmt->fetch() ?: [];
    }
}
