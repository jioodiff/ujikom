<?php
// Kumpulan fungsi bantu untuk validasi, sanitasi, format angka, dan notifikasi SweetAlert2
declare(strict_types=1);

define('APP_NAME', 'SIMASET');
define('APP_FULL_NAME', 'Sistem Manajemen Multi-Tabel Sederhana');
define('ALLOWED_TABLES', ['pengguna', 'produk']);

// Memulai session PHP jika belum aktif
function startSession(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
}

// Membersihkan spasi berlebih dan null-byte pada input user
function sanitizeInput($rawInput): string
{
    if (!is_scalar($rawInput)) {
        return '';
    }

    $cleaned = trim((string) $rawInput);
    return str_replace("\0", '', $cleaned);
}

// Mengamankan output HTML untuk mencegah serangan XSS
function escapeHtml($text): string
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

// Menghitung panjang karakter teks
function getStringLength(string $text): int
{
    return function_exists('mb_strlen') ? mb_strlen($text, 'UTF-8') : strlen($text);
}

// Mengecek format email valid dan memiliki domain bertitik
function validateEmailFormat(string $email): bool
{
    if ($email === '' || getStringLength($email) > 100) {
        return false;
    }

    if (filter_var($email, FILTER_VALIDATE_EMAIL) === false) {
        return false;
    }

    $parts = explode('@', $email);
    if (count($parts) !== 2 || strpos($parts[1], '.') === false) {
        return false;
    }

    return true;
}

// Memvalidasi input angka bulat >= 0 (menolak teks dan angka negatif)
function validateNonNegativeInt($rawValue, string $fieldLabel): array
{
    $textValue = sanitizeInput($rawValue);

    if ($textValue === '') {
        return ['valid' => false, 'value' => 0, 'message' => "{$fieldLabel} wajib diisi."];
    }

    if (preg_match('/^-\d+$/', $textValue) === 1) {
        return ['valid' => false, 'value' => 0, 'message' => "{$fieldLabel} tidak boleh bernilai negatif (harus >= 0)."];
    }

    if (preg_match('/^\d+$/', $textValue) !== 1) {
        return ['valid' => false, 'value' => 0, 'message' => "{$fieldLabel} harus berupa angka bulat yang valid."];
    }

    $intValue = filter_var($textValue, FILTER_VALIDATE_INT);
    if ($intValue === false || $intValue < 0 || $intValue > 2147483647) {
        return ['valid' => false, 'value' => 0, 'message' => "{$fieldLabel} melebihi batas maksimum INT (2.147.483.647)."];
    }

    return ['valid' => true, 'value' => (int) $intValue, 'message' => ''];
}

// Validasi data form pengguna (nama wajib isi, email valid & unik)
function validatePenggunaInput(array $data, PenggunaModel $model, ?int $excludeId = null): array
{
    $errors = [];
    $nama = sanitizeInput($data['nama'] ?? '');
    $email = sanitizeInput($data['email'] ?? '');

    if ($nama === '') {
        $errors['nama'] = 'Nama pengguna wajib diisi dan tidak boleh kosong.';
    } elseif (getStringLength($nama) > 100) {
        $errors['nama'] = 'Nama pengguna maksimal 100 karakter.';
    }

    if ($email === '') {
        $errors['email'] = 'Email wajib diisi dan tidak boleh kosong.';
    } elseif (!validateEmailFormat($email)) {
        $errors['email'] = 'Format email tidak valid (contoh: nama@domain.ac.id).';
    } elseif ($model->isEmailExists($email, $excludeId)) {
        $errors['email'] = 'Email sudah terdaftar. Gunakan alamat email lain.';
    }

    return $errors;
}

// Validasi data form produk (nama produk wajib isi, harga & stok angka >= 0)
function validateProdukInput(array $data): array
{
    $errors = [];
    $namaProduk = sanitizeInput($data['nama_produk'] ?? '');

    if ($namaProduk === '') {
        $errors['nama_produk'] = 'Nama produk wajib diisi dan tidak boleh kosong.';
    } elseif (getStringLength($namaProduk) > 100) {
        $errors['nama_produk'] = 'Nama produk maksimal 100 karakter.';
    }

    $hargaCheck = validateNonNegativeInt($data['harga'] ?? '', 'Harga');
    if (!$hargaCheck['valid']) {
        $errors['harga'] = $hargaCheck['message'];
    }

    $stokCheck = validateNonNegativeInt($data['stok'] ?? '', 'Stok');
    if (!$stokCheck['valid']) {
        $errors['stok'] = $stokCheck['message'];
    }

    return $errors;
}

// Mengubah angka nominal menjadi format mata uang Rupiah
function formatRupiah(int $amount): string
{
    return 'Rp ' . number_format($amount, 0, ',', '.');
}

// Menyimpan pesan notifikasi sementara ke dalam session
function setFlashAlert(string $icon, string $title, string $text): void
{
    startSession();
    $_SESSION['flash_alert'] = [
        'icon' => $icon,
        'title' => $title,
        'text' => $text
    ];
}

// Mengambil lalu menghapus pesan flash dari session
function consumeFlashAlert(): ?array
{
    startSession();
    if (!isset($_SESSION['flash_alert']) || !is_array($_SESSION['flash_alert'])) {
        return null;
    }

    $alertData = $_SESSION['flash_alert'];
    unset($_SESSION['flash_alert']);

    return $alertData;
}

// Mengarahkan halaman ke URL tujuan
function redirectTo(string $targetUrl): void
{
    header('Location: ' . $targetUrl);
    exit;
}

// Membuat script JavaScript SweetAlert2 untuk pesan alert langsung
function buildSweetAlertScript(string $icon, string $title, string $text): string
{
    $payload = json_encode([
        'icon' => $icon,
        'title' => $title,
        'text' => $text,
        'confirmButtonText' => 'OK',
        'confirmButtonColor' => '#2563eb'
    ], JSON_HEX_TAG | JSON_HEX_APOS | JSON_HEX_QUOT | JSON_HEX_AMP);

    return "<script>document.addEventListener('DOMContentLoaded', function() { Swal.fire({$payload}); });</script>";
}
