<?php

class ActivityLog
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(int $userId, string $aktivitas, string $keterangan): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO activity_logs (user_id, aktivitas, keterangan, ip_address)
             VALUES (?, ?, ?, ?)'
        );
        $stmt->execute([
            $userId,
            $aktivitas,
            $keterangan,
            Security::getClientIp(),
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function getAll(int $limit = 100): array
    {
        $stmt = $this->db->prepare(
            'SELECT al.*, u.nama AS user_nama, u.username
             FROM activity_logs al
             JOIN users u ON u.id = al.user_id
             ORDER BY al.created_at DESC
             LIMIT ?'
        );
        $stmt->bindValue(1, $limit, PDO::PARAM_INT);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM activity_logs')->fetchColumn();
    }
}
