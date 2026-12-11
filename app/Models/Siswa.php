<?php

declare(strict_types=1);

namespace App\Models;

use Config\Database;
use PDO;

class Siswa
{
    private PDO $db;

    public function __construct()
    {
        $this->db = Database::getConnection();
    }

    public function all(): array
    {
        $stmt = $this->db->query('SELECT id, nis, nama, kelas, nilai FROM siswa ORDER BY id DESC');
        return $stmt->fetchAll();
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, nis, nama, kelas, nilai FROM siswa WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $row = $stmt->fetch();

        return $row !== false ? $row : null;
    }

    public function create(string $nis, string $nama, string $kelas, int $nilai): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO siswa (nis, nama, kelas, nilai) VALUES (:nis, :nama, :kelas, :nilai)'
        );

        return $stmt->execute([
            ':nis' => trim($nis),
            ':nama' => trim($nama),
            ':kelas' => trim($kelas),
            ':nilai' => $nilai,
        ]);
    }

    public function update(int $id, string $nis, string $nama, string $kelas, int $nilai): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE siswa SET nis = :nis, nama = :nama, kelas = :kelas, nilai = :nilai WHERE id = :id'
        );

        return $stmt->execute([
            ':id' => $id,
            ':nis' => trim($nis),
            ':nama' => trim($nama),
            ':kelas' => trim($kelas),
            ':nilai' => $nilai,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM siswa WHERE id = :id');
        return $stmt->execute([':id' => $id]);
    }
}
