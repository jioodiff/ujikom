<?php
// Pengaturan koneksi database MySQL menggunakan MySQLi
declare(strict_types=1);

class Database
{
    private string $DB_HOST = '127.0.0.1';
    private int $DB_PORT = 3306;
    private string $DB_USER = 'root';
    private string $DB_PASS = '';
    private string $DB_NAME = 'simaset';
    private ?mysqli $connection = null;

    // Membuka atau mengembalikan koneksi MySQLi yang aktif
    public function getConnection(): mysqli
    {
        // Gunakan kembali koneksi jika sudah terbuka
        if ($this->connection !== null) {
            return $this->connection;
        }

        // Aktifkan mode exception agar error database mudah ditangkap try-catch
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

        $mysqli = new mysqli(
            $this->DB_HOST,
            $this->DB_USER,
            $this->DB_PASS,
            $this->DB_NAME,
            $this->DB_PORT
        );

        // Set charset utf8mb4 agar mendukung semua karakter teks
        $mysqli->set_charset('utf8mb4');
        $this->connection = $mysqli;

        return $this->connection;
    }

    // Menutup koneksi database jika masih terbuka
    public function closeConnection(): void
    {
        if ($this->connection !== null) {
            $this->connection->close();
            $this->connection = null;
        }
    }
}
