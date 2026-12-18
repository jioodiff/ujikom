<?php
// Model untuk mengelola operasi CRUD tabel pengguna
declare(strict_types=1);

class PenggunaModel
{
    private mysqli $db;

    // Menerima objek koneksi MySQLi dari class Database
    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // Mengambil seluruh data pengguna urut berdasarkan ID
    public function getAll(): array
    {
        $sql = 'SELECT id_pengguna, nama, email FROM pengguna ORDER BY id_pengguna ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute();
        $result = $statement->get_result();

        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    // Mengambil satu data pengguna berdasarkan id_pengguna
    public function getById(int $idPengguna): ?array
    {
        if ($idPengguna <= 0) {
            return null;
        }

        $sql = 'SELECT id_pengguna, nama, email FROM pengguna WHERE id_pengguna = ? LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bind_param('i', $idPengguna);
        $statement->execute();
        $result = $statement->get_result();
        $record = $result->fetch_assoc();
        $statement->close();

        return $record !== null ? $record : null;
    }

    // Cek apakah email sudah dipakai pengguna lain (untuk validasi unik)
    public function isEmailExists(string $email, ?int $excludeId = null): bool
    {
        if ($excludeId !== null && $excludeId > 0) {
            $sql = 'SELECT COUNT(*) AS total FROM pengguna WHERE LOWER(email) = LOWER(?) AND id_pengguna != ?';
            $statement = $this->db->prepare($sql);
            $statement->bind_param('si', $email, $excludeId);
        } else {
            $sql = 'SELECT COUNT(*) AS total FROM pengguna WHERE LOWER(email) = LOWER(?)';
            $statement = $this->db->prepare($sql);
            $statement->bind_param('s', $email);
        }

        $statement->execute();
        $result = $statement->get_result();
        $row = $result->fetch_assoc();
        $statement->close();

        return (int) ($row['total'] ?? 0) > 0;
    }

    // Menambahkan data pengguna baru dengan prepared statement
    public function create(string $nama, string $email): bool
    {
        $sql = 'INSERT INTO pengguna (nama, email) VALUES (?, ?)';
        $statement = $this->db->prepare($sql);
        $statement->bind_param('ss', $nama, $email);
        $success = $statement->execute();
        $statement->close();

        return $success;
    }

    // Memperbarui data pengguna berdasarkan id_pengguna
    public function update(int $idPengguna, string $nama, string $email): bool
    {
        if ($idPengguna <= 0) {
            return false;
        }

        $sql = 'UPDATE pengguna SET nama = ?, email = ? WHERE id_pengguna = ?';
        $statement = $this->db->prepare($sql);
        $statement->bind_param('ssi', $nama, $email, $idPengguna);
        $success = $statement->execute();
        $statement->close();

        return $success;
    }

    // Menghapus data pengguna berdasarkan id_pengguna
    public function delete(int $idPengguna): bool
    {
        if ($idPengguna <= 0) {
            return false;
        }

        $sql = 'DELETE FROM pengguna WHERE id_pengguna = ?';
        $statement = $this->db->prepare($sql);
        $statement->bind_param('i', $idPengguna);
        $statement->execute();
        $affected = $statement->affected_rows;
        $statement->close();

        return $affected > 0;
    }
}
