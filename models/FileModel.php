<?php

class FileModel
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO files (nama_file, nama_asli, ukuran, tipe_file, lokasi_file, status)
             VALUES (?, ?, ?, ?, ?, ?)'
        );
        $stmt->execute([
            $data['nama_file'],
            $data['nama_asli'],
            $data['ukuran'],
            $data['tipe_file'],
            $data['lokasi_file'],
            $data['status'] ?? 'uploaded',
        ]);
        return (int) $this->db->lastInsertId();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM files WHERE id = ? LIMIT 1');
        $stmt->execute([$id]);
        $file = $stmt->fetch();
        return $file ?: null;
    }

    public function getAll(): array
    {
        $stmt = $this->db->query('SELECT * FROM files ORDER BY created_at DESC');
        return $stmt->fetchAll();
    }

    public function getByStatus(string $status): array
    {
        $stmt = $this->db->prepare('SELECT * FROM files WHERE status = ? ORDER BY created_at DESC');
        $stmt->execute([$status]);
        return $stmt->fetchAll();
    }

    public function updateStatus(int $id, string $status): bool
    {
        $stmt = $this->db->prepare('UPDATE files SET status = ? WHERE id = ?');
        return $stmt->execute([$status, $id]);
    }

    public function countAll(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM files')->fetchColumn();
    }

    public function countByStatus(string $status): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM files WHERE status = ?');
        $stmt->execute([$status]);
        return (int) $stmt->fetchColumn();
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM files WHERE id = ?');
        return $stmt->execute([$id]);
    }
}
