<?php
// Model untuk mengelola operasi CRUD tabel produk
declare(strict_types=1);

class ProdukModel
{
    private mysqli $db;

    // Menerima objek koneksi MySQLi dari class Database
    public function __construct(mysqli $db)
    {
        $this->db = $db;
    }

    // Mengambil seluruh data produk urut berdasarkan ID
    public function getAll(): array
    {
        $sql = 'SELECT id_produk, nama_produk, harga, stok FROM produk ORDER BY id_produk ASC';
        $statement = $this->db->prepare($sql);
        $statement->execute();
        $result = $statement->get_result();

        $rows = $result->fetch_all(MYSQLI_ASSOC);
        $statement->close();

        return $rows;
    }

    // Mengambil satu data produk berdasarkan id_produk
    public function getById(int $idProduk): ?array
    {
        if ($idProduk <= 0) {
            return null;
        }

        $sql = 'SELECT id_produk, nama_produk, harga, stok FROM produk WHERE id_produk = ? LIMIT 1';
        $statement = $this->db->prepare($sql);
        $statement->bind_param('i', $idProduk);
        $statement->execute();
        $result = $statement->get_result();
        $record = $result->fetch_assoc();
        $statement->close();

        return $record !== null ? $record : null;
    }

    // Menambahkan data produk baru dengan prepared statement
    public function create(string $namaProduk, int $harga, int $stok): bool
    {
        $sql = 'INSERT INTO produk (nama_produk, harga, stok) VALUES (?, ?, ?)';
        $statement = $this->db->prepare($sql);
        $statement->bind_param('sii', $namaProduk, $harga, $stok);
        $success = $statement->execute();
        $statement->close();

        return $success;
    }

    // Memperbarui data produk berdasarkan id_produk
    public function update(int $idProduk, string $namaProduk, int $harga, int $stok): bool
    {
        if ($idProduk <= 0) {
            return false;
        }

        $sql = 'UPDATE produk SET nama_produk = ?, harga = ?, stok = ? WHERE id_produk = ?';
        $statement = $this->db->prepare($sql);
        $statement->bind_param('siii', $namaProduk, $harga, $stok, $idProduk);
        $success = $statement->execute();
        $statement->close();

        return $success;
    }

    // Menghapus data produk berdasarkan id_produk
    public function delete(int $idProduk): bool
    {
        if ($idProduk <= 0) {
            return false;
        }

        $sql = 'DELETE FROM produk WHERE id_produk = ?';
        $statement = $this->db->prepare($sql);
        $statement->bind_param('i', $idProduk);
        $statement->execute();
        $affected = $statement->affected_rows;
        $statement->close();

        return $affected > 0;
    }
}
