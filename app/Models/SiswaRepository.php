<?php
declare(strict_types=1);

namespace Lab11\Models;

use Lab11\Config\Database;
use PDO;

class SiswaRepository
{
    private PDO $pdo;

    public function __construct(Database $database)
    {
        $this->pdo = $database->getConnection();
    }

    public function findAll(): array
    {
        $stmt = $this->pdo->query(
            'SELECT id, nis, nama_lengkap, kelas, status_aktif, created_at FROM siswa ORDER BY id DESC'
        );
        return $stmt->fetchAll();
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->pdo->prepare(
            'SELECT id, nis, nama_lengkap, kelas, status_aktif FROM siswa WHERE id = :id'
        );
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'INSERT INTO siswa (nis, nama_lengkap, kelas, status_aktif)
             VALUES (:nis, :nama_lengkap, :kelas, :status_aktif)'
        );

        return $stmt->execute([
            ':nis'          => trim($data['nis']),
            ':nama_lengkap' => trim($data['nama_lengkap']),
            ':kelas'        => trim($data['kelas']),
            ':status_aktif' => trim($data['status_aktif'] ?? 'Aktif'),
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->pdo->prepare(
            'UPDATE siswa
             SET nis = :nis, nama_lengkap = :nama_lengkap, kelas = :kelas, status_aktif = :status_aktif
             WHERE id = :id'
        );

        return $stmt->execute([
            ':id'           => $id,
            ':nis'          => trim($data['nis']),
            ':nama_lengkap' => trim($data['nama_lengkap']),
            ':kelas'        => trim($data['kelas']),
            ':status_aktif' => trim($data['status_aktif'] ?? 'Aktif'),
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->pdo->prepare('DELETE FROM siswa WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
