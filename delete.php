<?php
// Proses hapus data untuk tabel pengguna dan produk
declare(strict_types=1);

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/PenggunaModel.php';
require_once __DIR__ . '/models/ProdukModel.php';

startSession();

// Ambil parameter table dan id dari URL
$table = sanitizeInput($_GET['table'] ?? $_POST['table'] ?? '');
$rawId = $_GET['id'] ?? $_POST['id'] ?? '';
$id = filter_var($rawId, FILTER_VALIDATE_INT);

// Pastikan nama tabel valid dan ID bernilai lebih dari 0
if ($table === '' || !in_array($table, ALLOWED_TABLES, true) || $id === false || $id <= 0) {
    setFlashAlert(
        'error',
        'Permintaan Tidak Valid',
        'Parameter tabel atau ID tidak lengkap/tidak valid untuk operasi hapus.'
    );
    redirectTo('index.php');
}

$database = new Database();

try {
    $db = $database->getConnection();

    // Pilih model sesuai tabel target
    switch ($table) {
        case 'pengguna':
            $model = new PenggunaModel($db);
            $entityLabel = 'pengguna';
            break;

        case 'produk':
            $model = new ProdukModel($db);
            $entityLabel = 'produk';
            break;

        default:
            setFlashAlert('error', 'Tabel Tidak Dikenal', 'Entitas target tidak diizinkan.');
            redirectTo('index.php');
    }

    // Pastikan data ditemukan sebelum dihapus
    $existing = $model->getById((int) $id);
    if ($existing === null) {
        setFlashAlert(
            'error',
            'Data Tidak Ditemukan',
            "Data {$entityLabel} dengan ID #{$id} tidak ditemukan atau sudah dihapus."
        );
        redirectTo('index.php');
    }

    // Hapus data dari database menggunakan prepared statement
    $deleted = $model->delete((int) $id);
    if ($deleted) {
        setFlashAlert(
            'success',
            'Terhapus!',
            "Data {$entityLabel} berhasil dihapus dari basis data."
        );
    } else {
        setFlashAlert(
            'error',
            'Gagal Menghapus',
            "Tidak dapat menghapus data {$entityLabel}."
        );
    }
} catch (mysqli_sql_exception $exception) {
    setFlashAlert('error', 'Kesalahan Basis Data', 'Terjadi kesalahan saat menghapus data.');
} finally {
    $database->closeConnection();
}

redirectTo('index.php');
