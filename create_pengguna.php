<?php
// Halaman form untuk menambahkan data pengguna baru

declare(strict_types=1);

require_once __DIR__ . '/helpers/functions.php';
require_once __DIR__ . '/config/Database.php';
require_once __DIR__ . '/models/PenggunaModel.php';

startSession();

$pageTitle = 'Tambah Pengguna';
$activePage = 'pengguna';

$formData = [
    'nama' => '',
    'email' => ''
];
$errors = [];
$inlineAlertScript = '';

// Memproses pengiriman form ketika metode HTTP POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $formData['nama'] = sanitizeInput($_POST['nama'] ?? '');
    $formData['email'] = sanitizeInput($_POST['email'] ?? '');

    $database = new Database();

    try {
        $db = $database->getConnection();
        $penggunaModel = new PenggunaModel($db);

        // Validasi data pengguna (Nama tidak kosong, Email valid & unik)
        $errors = validatePenggunaInput($formData, $penggunaModel);

        if (empty($errors)) {
            $saved = $penggunaModel->create($formData['nama'], $formData['email']);

            if ($saved) {
                setFlashAlert(
                    'success',
                    'Berhasil!',
                    "Data pengguna \"{$formData['nama']}\" berhasil disimpan."
                );
                redirectTo('index.php');
            } else {
                $inlineAlertScript = buildSweetAlertScript('error', 'Gagal!', 'Terjadi kesalahan saat menyimpan data pengguna.');
            }
        } else {
            $firstError = reset($errors);
            $inlineAlertScript = buildSweetAlertScript('error', 'Validasi Gagal', (string) $firstError);
        }
    } catch (mysqli_sql_exception $exception) {
        $inlineAlertScript = buildSweetAlertScript('error', 'Kesalahan Basis Data', 'Gagal menyimpan data ke basis data.');
    } finally {
        $database->closeConnection();
    }
}

require_once __DIR__ . '/includes/header.php';
?>

<div class="form-wrapper">
    <div class="mb-3">
        <a href="index.php" class="text-decoration-none small text-muted">
            <i class="bi bi-arrow-left me-1"></i>Kembali ke Beranda
        </a>
    </div>

    <div class="form-card">
        <div class="section-card-header">
            <h1 class="h6 fw-bold mb-0">Tambah Pengguna Baru</h1>
        </div>

        <div class="p-4">
            <form action="create_pengguna.php" method="post" novalidate>
                <div class="mb-3">
                    <label for="nama" class="form-label small fw-semibold">Nama Lengkap <span class="text-danger">*</span></label>
                    <input type="text"
                           class="form-control <?= isset($errors['nama']) ? 'is-invalid' : '' ?>"
                           id="nama"
                           name="nama"
                           maxlength="100"
                           value="<?= escapeHtml($formData['nama']) ?>"
                           placeholder="Contoh: Wawan"
                           required>
                    <?php if (isset($errors['nama'])): ?>
                        <div class="invalid-feedback"><?= escapeHtml($errors['nama']) ?></div>
                    <?php endif; ?>
                </div>

                <div class="mb-4">
                    <label for="email" class="form-label small fw-semibold">Alamat Email <span class="text-danger">*</span></label>
                    <input type="email"
                           class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                           id="email"
                           name="email"
                           maxlength="100"
                           value="<?= escapeHtml($formData['email']) ?>"
                           placeholder="Contoh: Wawan@Ipwija.ac.id"
                           required>
                    <?php if (isset($errors['email'])): ?>
                        <div class="invalid-feedback"><?= escapeHtml($errors['email']) ?></div>
                    <?php else: ?>
                        <div class="form-text">Gunakan alamat email aktif yang belum terdaftar.</div>
                    <?php endif; ?>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="index.php" class="btn btn-light border px-3">Batal</a>
                    <button type="submit" class="btn btn-primary px-4">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
